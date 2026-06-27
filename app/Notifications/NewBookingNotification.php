<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewBookingNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected Booking $booking
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'broadcast', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Booking Baru: {$this->booking->booking_number}")
            ->greeting("Halo {$notifiable->name},")
            ->line("Ada booking baru yang terkonfirmasi dalam sistem.")
            ->line("Nomor Booking: {$this->booking->booking_number}")
            ->line("Penyewa: {$this->booking->customer_name}")
            ->line("Kendaraan: {$this->booking->vehicle->brand} {$this->booking->vehicle->model}")
            ->line("Periode: {$this->booking->start_date->format('d M Y')} s/d {$this->booking->end_date->format('d M Y')}")
            ->line("Total Biaya: Rp " . number_format($this->booking->total_price, 0, ',', '.'))
            ->action("Lihat Detail Booking", url("/admin/bookings/{$this->booking->id}"))
            ->line("Terima kasih telah menggunakan layanan kami.");
    }

    public function toArray(object $notifiable): array
    {
        return [
            'booking_id'     => $this->booking->id,
            'booking_number' => $this->booking->booking_number,
            'customer_name'  => $this->booking->customer_name,
            'vehicle_name'   => $this->booking->vehicle->brand . ' ' . $this->booking->vehicle->model,
            'title'          => "Booking Baru",
            'message'        => "Booking baru {$this->booking->booking_number} oleh {$this->booking->customer_name} untuk kendaraan {$this->booking->vehicle->brand} {$this->booking->vehicle->model}.",
            'url'            => "/admin/bookings/{$this->booking->id}",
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
