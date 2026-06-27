<?php

namespace App\Http\Controllers\Contract;

use App\Http\Controllers\Controller;
use App\Models\ContractDocument;
use App\Models\RentalContract;
use App\Models\Setting;
use App\Services\ContractService;
use App\Services\DocumentService;
use App\Services\PdfService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ContractController extends Controller
{
    public function __construct(
        protected ContractService  $contractService,
        protected DocumentService  $documentService,
        protected PdfService       $pdfService
    ) {}

    /**
     * List all contracts with filters.
     */
    public function index(Request $request): Response
    {
        $filters   = $request->only(['status', 'search']);
        $contracts = $this->contractService->list($filters, 15);

        return Inertia::render('contracts/pages/ContractList', [
            'contracts' => $contracts,
            'filters'   => $filters,
        ]);
    }

    /**
     * Show contract detail with all documents.
     */
    public function show(RentalContract $contract): Response
    {
        $contract = $this->contractService->find($contract->id);
        $grouped  = $this->documentService->getGrouped($contract);

        return Inertia::render('contracts/pages/ContractDetail', [
            'contract'       => $contract,
            'documents'      => $grouped,
        ]);
    }

    /**
     * Update contract status (pending → confirmed → returned → closed).
     */
    public function updateStatus(Request $request, RentalContract $contract): RedirectResponse
    {
        $data = $request->validate([
            'status'             => 'required|in:confirmed,returned,closed',
            'actual_return_date' => 'nullable|date',
        ]);

        if ($data['status'] === 'closed' && !$contract->final_paid) {
            return back()->with('error', 'Kontrak hanya bisa ditutup setelah pelunasan berhasil dicatat.');
        }

        $updatedContract = $this->contractService->updateStatus($contract, $data['status'], $data);

        if ($data['status'] === 'closed') {
            try {
                $recipients = \App\Models\User::role(['owner', 'admin'])->get();
                if ($updatedContract->booking->user) {
                    $recipients->push($updatedContract->booking->user);
                }
                \Illuminate\Support\Facades\Notification::send($recipients->unique('id'), new \App\Notifications\ContractClosedNotification($updatedContract));
            } catch (\Throwable $e) {
                // Silence mailer/websocket errors
            }
        }

        return back()->with('success', 'Status kontrak berhasil diperbarui.');
    }

    /**
     * Upload a guarantee document.
     */
    public function uploadDocument(Request $request, RentalContract $contract): RedirectResponse
    {
        $request->validate([
            'file'          => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'document_type' => 'required|in:guarantee_doc,pre_handover_photo,post_return_photo',
        ]);

        $file = $request->file('file');
        $type = $request->input('document_type');

        match ($type) {
            'guarantee_doc'       => $this->documentService->uploadGuaranteeDoc($contract, $file, auth()->id()),
            'pre_handover_photo'  => $this->documentService->uploadPreHandoverPhoto($contract, $file, auth()->id()),
            'post_return_photo'   => $this->documentService->uploadPostReturnPhoto($contract, $file, auth()->id()),
        };

        return back()->with('success', 'Dokumen berhasil diunggah.');
    }

    /**
     * Delete a contract document.
     */
    public function destroyDocument(ContractDocument $document): RedirectResponse
    {
        $this->documentService->deleteDocument($document);
        return back()->with('success', 'Dokumen berhasil dihapus.');
    }

    /**
     * Public shareable contract view — no auth required.
     * Accessible via /kontrak/{shareToken}
     */
    public function publicView(string $shareToken): Response
    {
        $contract = RentalContract::with([
            'booking.vehicle.photos',
            'documents',
        ])->where('share_token', $shareToken)->firstOrFail();

        $grouped  = $this->documentService->getGrouped($contract);

        return Inertia::render('contracts/pages/ContractPublicView', [
            'contract'  => $contract->only([
                'id', 'contract_number', 'share_token', 'status',
                'agreed_return_date', 'actual_return_date',
                'late_days', 'late_fee_per_day', 'total_late_fee',
                'signed_at', 'closed_at', 'created_at',
            ]) + [
                'booking' => $contract->booking ? [
                    'booking_number' => $contract->booking->booking_number,
                    'customer_name'  => $contract->booking->customer_name,
                    'customer_phone' => $contract->booking->customer_phone,
                    'customer_email' => $contract->booking->customer_email,
                    'start_date'     => $contract->booking->start_date,
                    'end_date'       => $contract->booking->end_date,
                    'total_days'     => $contract->booking->total_days,
                    'price_per_day'  => $contract->booking->price_per_day,
                    'total_price'    => $contract->booking->total_price,
                    'vehicle'        => $contract->booking->vehicle ? [
                        'brand'         => $contract->booking->vehicle->brand,
                        'model'         => $contract->booking->vehicle->model,
                        'year'          => $contract->booking->vehicle->year,
                        'color'         => $contract->booking->vehicle->color,
                        'license_plate' => $contract->booking->vehicle->license_plate,
                        'transmission'  => $contract->booking->vehicle->transmission,
                        'seat_capacity' => $contract->booking->vehicle->seat_capacity,
                        'photos'        => $contract->booking->vehicle->photos->map(fn($p) => [
                            'photo_path' => $p->photo_path,
                        ]),
                    ] : null,
                ] : null,
            ],
            'documents' => $grouped,
            'settings'  => [
                'company_name'    => Setting::getValue('company_name', 'Maju Jaya Rental'),
                'company_phone'   => Setting::getValue('company_phone', '-'),
                'company_address' => Setting::getValue('company_address', 'Bandung, Jawa Barat'),
            ],
        ]);
    }

    /**
     * Record DP (down payment) for a contract.
     */
    public function recordDpPayment(Request $request, RentalContract $contract): RedirectResponse
    {
        $data = $request->validate([
            'payment_method' => 'required|in:cash,transfer,qris',
        ]);

        if ($contract->dp_paid) {
            return back()->with('error', 'DP sudah tercatat sebelumnya.');
        }

        $this->contractService->recordDpPayment($contract, $data['payment_method']);

        return back()->with('success', 'Pembayaran DP berhasil dicatat.');
    }

    /**
     * Record final payment (pelunasan) for a returned contract.
     * Auto-closes the contract if status is 'returned'.
     */
    public function recordFinalPayment(Request $request, RentalContract $contract): RedirectResponse
    {
        $data = $request->validate([
            'payment_method' => 'required|in:cash,transfer,qris',
        ]);

        if ($contract->final_paid) {
            return back()->with('error', 'Pelunasan sudah tercatat sebelumnya.');
        }

        if (!in_array($contract->status, ['returned', 'closed'])) {
            return back()->with('error', 'Pelunasan hanya bisa dicatat setelah unit dikembalikan.');
        }

        $this->contractService->recordFinalPayment($contract, $data['payment_method']);

        return back()->with('success', 'Pelunasan berhasil dicatat. Kontrak telah ditutup.');
    }

    /**
     * Download DP receipt PDF.
     */
    public function receiptDp(RentalContract $contract)
    {
        if (!$contract->dp_paid) {
            abort(404, 'DP belum dicatat.');
        }

        return $this->pdfService->generateReceipt($contract, 'dp')
            ->download("Kwitansi-DP-{$contract->contract_number}.pdf");
    }

    /**
     * Download final payment receipt PDF.
     */
    public function receiptFinal(RentalContract $contract)
    {
        if (!$contract->final_paid) {
            abort(404, 'Pelunasan belum dicatat.');
        }

        return $this->pdfService->generateReceipt($contract, 'final')
            ->download("Kwitansi-Pelunasan-{$contract->contract_number}.pdf");
    }

    /**
     * Generate and stream/download the contract PDF.
     */
    public function exportPdf(RentalContract $contract)
    {
        $pdf      = $this->pdfService->generateContract($contract);
        $filename = $this->pdfService->contractFilename($contract);

        return $pdf->download($filename);
    }
}
