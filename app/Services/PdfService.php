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
}
