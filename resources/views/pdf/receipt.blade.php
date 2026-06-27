<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
* { margin: 0; padding: 0; }
body {
  font-family: 'DejaVu Sans', Arial, sans-serif;
  font-size: 10px;
  color: #111;
  line-height: 1.55;
}
</style>
</head>
<body>
<div style="padding: 32px 44px;">

  {{-- ── Header ── --}}
  <table style="width: 100%; border-collapse: collapse;">
    <tr>
      <td style="width: 58%; vertical-align: top; padding-bottom: 12px;">
        <p style="font-size: 15px; font-weight: 900; text-transform: uppercase; letter-spacing: 1px;">{{ $settings['company_name'] }}</p>
        <p style="font-size: 8.5px; color: #444; margin-top: 3px;">{{ $settings['company_address'] }}</p>
        <p style="font-size: 8.5px; color: #444;">Telp: {{ $settings['company_phone'] }}</p>
      </td>
      <td style="width: 42%; vertical-align: top; text-align: right; padding-bottom: 12px;">
        @php
          $paidAt = $type === 'dp' ? $contract->dp_paid_at : $contract->final_paid_at;
        @endphp
        <p style="font-size: 15px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.5px;">
          {{ $type === 'dp' ? 'Kwitansi DP' : 'Kwitansi Pelunasan' }}
        </p>
        <p style="font-size: 8.5px; color: #555; margin-top: 4px;">No. {{ $contract->contract_number }}</p>
        <p style="font-size: 8.5px; color: #555;">
          Tgl: {{ $paidAt ? \Carbon\Carbon::parse($paidAt)->locale('id')->isoFormat('D MMMM YYYY') : '-' }}
        </p>
      </td>
    </tr>
    <tr>
      <td colspan="2" style="border-top: 3px solid #111; padding: 0; font-size: 0; line-height: 0;">&nbsp;</td>
    </tr>
  </table>

  {{-- ── Telah Diterima Dari ── --}}
  <div style="margin-top: 14px; margin-bottom: 12px;">
    <p style="font-size: 8px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #555; border-bottom: 1px solid #ccc; padding-bottom: 2px; margin-bottom: 6px;">Telah Diterima Dari</p>
    <table style="width: 100%; border-collapse: collapse;">
      <tr>
        <td style="width: 36%; color: #555; padding: 2px 0; vertical-align: top;">Nama Penyewa</td>
        <td style="width: 4%; padding: 2px 0; vertical-align: top;">:</td>
        <td style="font-weight: 600; padding: 2px 0; vertical-align: top;">{{ $booking?->customer_name ?? '-' }}</td>
      </tr>
      <tr>
        <td style="width: 36%; color: #555; padding: 2px 0; vertical-align: top;">No. WhatsApp</td>
        <td style="width: 4%; padding: 2px 0; vertical-align: top;">:</td>
        <td style="font-weight: 600; padding: 2px 0; vertical-align: top;">{{ $booking?->customer_phone ?? '-' }}</td>
      </tr>
    </table>
  </div>

  {{-- ── Detail Sewa ── --}}
  <div style="margin-bottom: 12px;">
    <p style="font-size: 8px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #555; border-bottom: 1px solid #ccc; padding-bottom: 2px; margin-bottom: 6px;">Detail Sewa Kendaraan</p>
    <table style="width: 100%; border-collapse: collapse;">
      <tr>
        <td style="width: 36%; color: #555; padding: 2px 0; vertical-align: top;">No. Kontrak</td>
        <td style="width: 4%; padding: 2px 0; vertical-align: top;">:</td>
        <td style="font-weight: 600; padding: 2px 0; vertical-align: top;">{{ $contract->contract_number }}</td>
      </tr>
      <tr>
        <td style="width: 36%; color: #555; padding: 2px 0; vertical-align: top;">No. Booking</td>
        <td style="width: 4%; padding: 2px 0; vertical-align: top;">:</td>
        <td style="font-weight: 600; padding: 2px 0; vertical-align: top;">{{ $booking?->booking_number ?? '-' }}</td>
      </tr>
      <tr>
        <td style="width: 36%; color: #555; padding: 2px 0; vertical-align: top;">Kendaraan</td>
        <td style="width: 4%; padding: 2px 0; vertical-align: top;">:</td>
        <td style="font-weight: 600; padding: 2px 0; vertical-align: top;">
          @if ($vehicle)
            {{ $vehicle->brand }} {{ $vehicle->model }} ({{ $vehicle->year }}) &mdash; {{ $vehicle->license_plate }}
          @else
            -
          @endif
        </td>
      </tr>
      <tr>
        <td style="width: 36%; color: #555; padding: 2px 0; vertical-align: top;">Periode Sewa</td>
        <td style="width: 4%; padding: 2px 0; vertical-align: top;">:</td>
        <td style="font-weight: 600; padding: 2px 0; vertical-align: top;">
          @if ($booking)
            {{ \Carbon\Carbon::parse($booking->start_date)->locale('id')->isoFormat('D MMM YYYY') }}
            s/d
            {{ \Carbon\Carbon::parse($booking->end_date)->locale('id')->isoFormat('D MMM YYYY') }}
            ({{ $booking->total_days }} hari)
          @else
            -
          @endif
        </td>
      </tr>
    </table>
  </div>

  {{-- ── Rincian Pembayaran ── --}}
  <div style="margin-bottom: 12px;">
    <p style="font-size: 8px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #555; border-bottom: 1px solid #ccc; padding-bottom: 2px; margin-bottom: 8px;">Rincian Pembayaran</p>

    <div style="border: 2.5px solid #111; padding: 14px 18px; background: #fafafa; text-align: center;">
      @if ($type === 'dp')
        <p style="font-size: 9px; color: #555; margin-bottom: 4px;">
          Uang Muka (DP {{ number_format((float)$contract->dp_percentage, 0) }}%)
        </p>
        <p style="font-family: 'DejaVu Sans Mono', monospace; font-weight: 900; font-size: 20px;">
          Rp {{ number_format((float)($contract->dp_amount ?? 0), 0, ',', '.') }}
        </p>
        @if ($contract->late_days === null || $contract->late_days == 0)
        <p style="font-size: 8px; color: #888; margin-top: 5px;">
          Sisa pelunasan dibayarkan saat pengembalian unit.
        </p>
        @endif
      @else
        <p style="font-size: 9px; color: #555; margin-bottom: 4px;">
          Pelunasan Sewa
          @if ($contract->late_days > 0)
            <span style="color: #cc0000;">&nbsp;&middot;&nbsp;Termasuk denda {{ $contract->late_days }} hari</span>
          @endif
        </p>
        <p style="font-family: 'DejaVu Sans Mono', monospace; font-weight: 900; font-size: 20px;">
          Rp {{ number_format((float)($contract->final_amount ?? 0), 0, ',', '.') }}
        </p>
      @endif
    </div>
  </div>

  {{-- ── Metode Pembayaran ── --}}
  <div style="margin-bottom: 16px;">
    <p style="font-size: 8px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #555; border-bottom: 1px solid #ccc; padding-bottom: 2px; margin-bottom: 6px;">Metode Pembayaran</p>
    @php
      $methodMap   = ['cash' => 'Tunai (Cash)', 'transfer' => 'Transfer Bank', 'qris' => 'QRIS'];
      $method      = $type === 'dp' ? $contract->dp_payment_method : $contract->final_payment_method;
      $methodLabel = $methodMap[$method] ?? strtoupper($method ?? '-');
    @endphp
    <div style="border: 1.5px solid #111; padding: 5px 12px; margin-top: 4px; font-weight: 700; font-size: 10px;">
      {{ $methodLabel }}
    </div>
  </div>

  {{-- ── Tanda Tangan ── --}}
  <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
    <tr>
      <td style="width: 50%; vertical-align: top; text-align: left; padding-right: 20px;">
        <p style="font-size: 8px; color: #555; margin-bottom: 4px;">Penyewa,</p>
        <div style="height: 44px;"></div>
        <div style="border-top: 1.5px solid #111; padding-top: 4px;">
          <p style="font-weight: 700; font-size: 9px;">( {{ $booking?->customer_name ?? '_______________' }} )</p>
        </div>
      </td>
      <td style="width: 50%; vertical-align: top; text-align: right; padding-left: 20px;">
        @php $sigDate = $type === 'dp' ? $contract->dp_paid_at : $contract->final_paid_at; @endphp
        <p style="font-size: 8px; color: #555; margin-bottom: 4px;">
          {{ $settings['company_name'] }},<br>
          {{ $sigDate ? \Carbon\Carbon::parse($sigDate)->locale('id')->isoFormat('D MMMM YYYY') : '_______________' }}
        </p>
        <div style="height: 44px;"></div>
        <div style="border-top: 1.5px solid #111; padding-top: 4px;">
          <p style="font-weight: 700; font-size: 9px;">( Petugas )</p>
          <p style="font-size: 8px; color: #555;">{{ $settings['company_name'] }}</p>
        </div>
      </td>
    </tr>
  </table>

  {{-- ── Footer ── --}}
  <div style="margin-top: 20px; border-top: 1px solid #ddd; padding-top: 6px; text-align: center; font-size: 7.5px; color: #aaa;">
    Kwitansi ini merupakan bukti pembayaran yang sah &mdash; {{ $settings['company_name'] }}
  </div>

</div>
</body>
</html>
