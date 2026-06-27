<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class SettingService
{
    public function __construct(
        protected ActivityLogService $logger
    ) {}

    /**
     * Get all settings values.
     */
    public function getAll(): array
    {
        return [
            'company_name'     => Setting::getValue('company_name', 'Maju Jaya Rental'),
            'company_address'  => Setting::getValue('company_address', 'Bandung, Jawa Barat'),
            'company_phone'    => Setting::getValue('company_phone', '+62 812 3456 7890'),
            'late_fee_per_day' => (float) Setting::getValue('late_fee_per_day', 0),
            'dp_percentage'    => (float) Setting::getValue('dp_percentage', 50),
            'company_logo'     => Setting::getValue('company_logo', null),
        ];
    }

    /**
     * Update settings keys.
     */
    public function update(array $data, int $editorId): void
    {
        foreach ($data as $key => $value) {
            // Skip file uploads handled separately
            if ($key === 'company_logo' && $value instanceof UploadedFile) {
                continue;
            }
            Setting::setValue($key, $value);
        }

        $this->logger->log(
            $editorId, 
            'update_settings', 
            "Memperbarui pengaturan sistem"
        );
    }

    /**
     * Upload company logo.
     */
    public function uploadLogo(UploadedFile $file, int $editorId): string
    {
        // Delete old logo if exists
        $oldLogo = Setting::getValue('company_logo');
        if ($oldLogo) {
            Storage::disk('public')->delete($oldLogo);
        }

        $path = $file->store('settings', 'public');
        Setting::setValue('company_logo', $path);

        $this->logger->log(
            $editorId, 
            'upload_logo', 
            "Mengunggah logo perusahaan baru"
        );

        return $path;
    }
}
