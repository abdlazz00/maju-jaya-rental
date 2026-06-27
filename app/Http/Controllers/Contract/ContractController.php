<?php

namespace App\Http\Controllers\Contract;

use App\Http\Controllers\Controller;
use App\Models\ContractDocument;
use App\Models\RentalContract;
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
     * Generate and stream/download the contract PDF.
     */
    public function exportPdf(RentalContract $contract)
    {
        $pdf      = $this->pdfService->generateContract($contract);
        $filename = $this->pdfService->contractFilename($contract);

        return $pdf->download($filename);
    }
}
