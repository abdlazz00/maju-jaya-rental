<?php

namespace App\Notifications;

use App\Models\RentalContract;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UnitOverdueNotification extends Notification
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
        return (new MailMessage)
            ->error()
            ->subject("PERINGATAN OVERDUE: Kontrak {$this->contract->contract_number}")
            ->greeting("Halo {$notifiable->name},")
            ->line("Kendaraan pada kontrak berikut terdeteksi terlambat dikembalikan.")
            ->line("Nomor Kontrak: {$this->contract->contract_number}")
            ->line("Penyewa: {$this->contract->booking->customer_name} ({$this->contract->booking->customer_phone})")
            ->line("Kendaraan: {$this->contract->booking->vehicle->brand} {$this->contract->booking->vehicle->model} ({$this->contract->booking->vehicle->license_plate})")
            ->line("Tanggal Seharusnya Kembali: {$this->contract->agreed_return_date->format('d M Y')}")
            ->line("Tarif Denda Harian: Rp " . number_format($this->contract->late_fee_per_day, 0, ',', '.'))
            ->action("Lihat Kontrak", url("/admin/contracts/{$this->contract->id}"))
            ->line("Mohon segera hubungi customer yang bersangkutan.");
    }

    public function toArray(object $notifiable): array
    {
        return [
            'contract_id'      => $this->contract->id,
            'contract_number'  => $this->contract->contract_number,
            'customer_name'    => $this->contract->booking->customer_name,
            'vehicle_name'     => $this->contract->booking->vehicle->brand . ' ' . $this->contract->booking->vehicle->model,
            'title'            => "Kendaraan Overdue",
            'message'          => "Kendaraan pada kontrak {$this->contract->contract_number} milik {$this->contract->booking->customer_name} belum dikembalikan melewati batas {$this->contract->agreed_return_date->format('d M Y')}.",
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
