<?php

namespace App\Services;

use App\Models\RentalContract;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfService
{
    /**
     * Generate rental contract PDF.
     * Returns the DomPDF instance — caller can call ->download() or ->stream().
     */
    public function generateContract(RentalContract $contract): \Barryvdh\DomPDF\PDF
    {
        $contract->loadMissing(['booking.vehicle', 'booking.user', 'booking.admin']);

        $settings = [
            'company_name'    => Setting::getValue('company_name', 'Maju Jaya Rental'),
            'company_address' => Setting::getValue('company_address', 'Bandung, Jawa Barat'),
            'company_phone'   => Setting::getValue('company_phone', '-'),
            'late_fee_per_day'=> Setting::getValue('late_fee_per_day', 0),
        ];

        $pdf = Pdf::loadView('pdf.contract', [
            'contract' => $contract,
            'booking'  => $contract->booking,
            'vehicle'  => $contract->booking->vehicle,
            'customer' => $contract->booking->customer_name,
            'settings' => $settings,
        ])->setPaper('a4', 'portrait');

        return $pdf;
    }

    /**
     * Filename for the PDF download.
     */
    public function contractFilename(RentalContract $contract): string
    {
        return "Kontrak-{$contract->contract_number}.pdf";
    }

    /**
     * Generate payment receipt PDF (DP or final).
     * $type: 'dp' | 'final'
     */
    public function generateReceipt(RentalContract $contract, string $type): \Barryvdh\DomPDF\PDF
    {
        $contract->loadMissing(['booking.vehicle']);

        $settings = [
            'company_name'    => Setting::getValue('company_name', 'Maju Jaya Rental'),
            'company_address' => Setting::getValue('company_address', 'Bandung, Jawa Barat'),
            'company_phone'   => Setting::getValue('company_phone', '-'),
        ];

        // Always recalculate in-memory — stored values may be wrong for contracts
        // that went through status transitions before payment columns were fully populated.
        $dpPct = (float) ($contract->dp_percentage ?: Setting::getValue('dp_percentage', 50));
        $contract->dp_percentage = $dpPct;
        $contract->dp_amount     = round((float) ($contract->booking?->total_price ?? 0) * $dpPct / 100);

        if ($type === 'final') {
            $total   = (float) ($contract->booking?->total_price ?? 0);
            $lateFee = (float) ($contract->total_late_fee ?? 0);
            $contract->final_amount = max(0, $total - (float) $contract->dp_amount + $lateFee);
        }

        return Pdf::loadView('pdf.receipt', [
            'contract' => $contract,
            'booking'  => $contract->booking,
            'vehicle'  => $contract->booking?->vehicle,
            'settings' => $settings,
            'type'     => $type,
        ])->setPaper('a4', 'portrait');
    }
}
