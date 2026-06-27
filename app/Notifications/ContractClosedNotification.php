<?php

namespace App\Notifications;

use App\Models\RentalContract;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContractClosedNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected RentalContract $contract
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'broadcast', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $dendaSection = "";
        if ($this->contract->total_late_fee > 0) {
            $dendaSection = " Dengan keterlambatan {$this->contract->late_days} hari dan total denda Rp " . number_format($this->contract->total_late_fee, 0, ',', '.') . ".";
        }

        return (new MailMessage)
            ->subject("Kontrak Selesai & Ditutup: {$this->contract->contract_number}")
            ->greeting("Halo {$notifiable->name},")
            ->line("Kontrak rental kendaraan berikut telah resmi ditutup.")
            ->line("Nomor Kontrak: {$this->contract->contract_number}")
            ->line("Penyewa: {$this->contract->booking->customer_name}")
            ->line("Kendaraan: {$this->contract->booking->vehicle->brand} {$this->contract->booking->vehicle->model}")
            ->line("Tanggal Pengembalian Aktual: {$this->contract->actual_return_date->format('d M Y')}")
            ->line($dendaSection)
            ->action("Lihat Detail Kontrak", url("/admin/contracts/{$this->contract->id}"))
            ->line("Terima kasih atas kerja samanya.");
    }

    public function toArray(object $notifiable): array
    {
        $dendaMsg = "";
        if ($this->contract->total_late_fee > 0) {
            $dendaMsg = " dengan denda " . number_format($this->contract->total_late_fee, 0, ',', '.');
        }

        return [
            'contract_id'      => $this->contract->id,
            'contract_number'  => $this->contract->contract_number,
            'customer_name'    => $this->contract->booking->customer_name,
            'vehicle_name'     => $this->contract->booking->vehicle->brand . ' ' . $this->contract->booking->vehicle->model,
            'title'            => "Kontrak Ditutup",
            'message'          => "Kontrak {$this->contract->contract_number} milik {$this->contract->booking->customer_name} telah resmi ditutup{$dendaMsg}.",
            'url'              => "/admin/contracts/{$this->contract->id}",
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'id'         => $this->id,
            'data'       => $this->toArray($notifiable),
            'read_at'    => null,
            'created_at' => now()->diffForHumans(),
        ]);
    }
}
