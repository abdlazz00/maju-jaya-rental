<?php

namespace App\Services;

use App\Models\ContractDocument;
use App\Models\RentalContract;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class DocumentService
{
    /** Max photos per type (pre-handover / post-return) */
    private const MAX_PHOTOS = 10;

    /**
     * Upload a guarantee document (KTP, SIM, etc.).
     * Only one is expected per contract, but multiple allowed.
     */
    public function uploadGuaranteeDoc(RentalContract $contract, UploadedFile $file, int $uploadedBy): ContractDocument
    {
        $path     = $file->store("contracts/{$contract->id}/documents", 'public');
        $fileName = $file->getClientOriginalName();

        return ContractDocument::create([
            'contract_id'   => $contract->id,
            'document_type' => 'guarantee_doc',
            'file_path'     => $path,
            'file_name'     => $fileName,
            'uploaded_by'   => $uploadedBy,
        ]);
    }

    /**
     * Upload pre-handover photos (vehicle condition before handover).
     * Max 10 photos per contract.
     */
    public function uploadPreHandoverPhoto(RentalContract $contract, UploadedFile $file, int $uploadedBy): ContractDocument
    {
        $this->enforcePhotoLimit($contract, 'pre_handover_photo');

        $path = $file->store("contracts/{$contract->id}/pre_handover", 'public');

        return ContractDocument::create([
            'contract_id'   => $contract->id,
            'document_type' => 'pre_handover_photo',
            'file_path'     => $path,
            'file_name'     => $file->getClientOriginalName(),
            'uploaded_by'   => $uploadedBy,
        ]);
    }

    /**
     * Upload post-return photos (vehicle condition after return).
     * Max 10 photos per contract.
     */
    public function uploadPostReturnPhoto(RentalContract $contract, UploadedFile $file, int $uploadedBy): ContractDocument
    {
        $this->enforcePhotoLimit($contract, 'post_return_photo');

        $path = $file->store("contracts/{$contract->id}/post_return", 'public');

        return ContractDocument::create([
            'contract_id'   => $contract->id,
            'document_type' => 'post_return_photo',
            'file_path'     => $path,
            'file_name'     => $file->getClientOriginalName(),
            'uploaded_by'   => $uploadedBy,
        ]);
    }

    /**
     * Delete a document and its file from storage.
     */
    public function deleteDocument(ContractDocument $document): void
    {
        Storage::disk('public')->delete($document->file_path);
        $document->delete();
    }

    /**
     * Get all documents of a contract grouped by type.
     */
    public function getGrouped(RentalContract $contract): array
    {
        $docs = $contract->documents()->orderBy('created_at')->get();

        return [
            'guarantee_docs'      => $docs->where('document_type', 'guarantee_doc')->values(),
            'pre_handover_photos' => $docs->where('document_type', 'pre_handover_photo')->values(),
            'post_return_photos'  => $docs->where('document_type', 'post_return_photo')->values(),
        ];
    }

    // ─── Private ─────────────────────────────────────────────────────────────

    private function enforcePhotoLimit(RentalContract $contract, string $type): void
    {
        $count = $contract->documents()->where('document_type', $type)->count();
        if ($count >= self::MAX_PHOTOS) {
            throw ValidationException::withMessages([
                'file' => "Batas maksimal {$type} adalah " . self::MAX_PHOTOS . " foto.",
            ]);
        }
    }
}
