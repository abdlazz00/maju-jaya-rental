<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Kontrak Rental {{ $contract->contract_number }}</title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #111; background: #fff; }

  /* Letterhead */
  .header { border-bottom: 4px solid #000; padding-bottom: 14px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: flex-start; }
  .brand  { font-size: 22px; font-weight: 900; letter-spacing: -0.5px; }
  .brand-sub { font-size: 10px; color: #555; text-transform: uppercase; letter-spacing: 1px; }
  .company-info { text-align: right; font-size: 10px; color: #555; line-height: 1.5; }

  /* Title block */
  .doc-title { text-align: center; margin-bottom: 20px; }
  .doc-title h1 { font-size: 16px; font-weight: 900; text-transform: uppercase; letter-spacing: 2px; border: 3px solid #000; padding: 8px 24px; display: inline-block; }
  .doc-title .doc-number { font-size: 11px; color: #555; margin-top: 4px; }

  /* Sections */
  .section { margin-bottom: 16px; }
  .section-title { font-weight: 900; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; padding: 4px 8px; background: #000; color: #fff; margin-bottom: 8px; }

  /* Table */
  table.data { width: 100%; border-collapse: collapse; font-size: 11px; margin-bottom: 8px; }
  table.data td { padding: 5px 8px; border: 1px solid #ddd; vertical-align: top; }
  table.data td.label { font-weight: 700; color: #444; width: 35%; background: #f9f9f9; }

  /* Highlight box */
  .total-box { border: 3px solid #000; padding: 12px 16px; margin: 16px 0; }
  .total-box .total-label { font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #555; }
  .total-box .total-value { font-size: 20px; font-weight: 900; letter-spacing: -0.5px; }

  /* Signature */
  .signatures { display: flex; justify-content: space-between; margin-top: 40px; }
  .sig-block { width: 42%; text-align: center; }
  .sig-line  { border-top: 2px solid #000; margin-top: 60px; padding-top: 6px; font-size: 11px; font-weight: 700; }
  .sig-role  { font-size: 10px; color: #555; }

  /* Footer */
  .footer { border-top: 2px solid #ddd; margin-top: 30px; padding-top: 10px; font-size: 9px; color: #aaa; text-align: center; }

  .badge { display: inline-block; padding: 2px 8px; border: 2px solid #000; font-size: 10px; font-weight: 700; text-transform: uppercase; }
  .badge-yellow { background: #facc15; color: #000; }
  .badge-green  { background: #16a34a; color: #fff; }
  .badge-blue   { background: #2563eb; color: #fff; }
  .badge-gray   { background: #6b7280; color: #fff; }
</style>
</head>
<body>

  <!-- Letterhead -->
  <div class="header">
    <div>
      <div class="brand">{{ $settings['company_name'] }}</div>
      <div class="brand-sub">Perusahaan Rental Kendaraan</div>
    </div>
    <div class="company-info">
      {{ $settings['company_address'] }}<br>
      Telp: {{ $settings['company_phone'] }}<br>
      <strong>Tanggal: {{ now()->format('d F Y') }}</strong>
    </div>
  </div>

  <!-- Document Title -->
  <div class="doc-title">
    <h1>Kontrak Rental Kendaraan</h1>
    <div class="doc-number">No. {{ $contract->contract_number }}</div>
    <div class="doc-number">Berdasarkan Booking: {{ $booking->booking_number }}</div>
  </div>

  <!-- Contract Status -->
  <div style="text-align: center; margin-bottom: 16px;">
    @php
      $statusColors = ['pending'=>'badge-yellow','confirmed'=>'badge-blue','returned'=>'badge-green','closed'=>'badge-gray'];
      $statusLabels = ['pending'=>'Pending','confirmed'=>'Aktif','returned'=>'Kendaraan Dikembalikan','closed'=>'Closed'];
    @endphp
    <span class="badge {{ $statusColors[$contract->status] ?? 'badge-gray' }}">
      {{ $statusLabels[$contract->status] ?? $contract->status }}
    </span>
  </div>

  <!-- Data Kendaraan -->
  <div class="section">
    <div class="section-title">Data Kendaraan</div>
    <table class="data">
      <tr><td class="label">Merek / Model</td><td>{{ $vehicle->brand }} {{ $vehicle->model }}</td></tr>
      <tr><td class="label">Tahun</td><td>{{ $vehicle->year }}</td></tr>
      <tr><td class="label">Warna</td><td>{{ $vehicle->color }}</td></tr>
      <tr><td class="label">Plat Nomor</td><td>{{ $vehicle->license_plate }}</td></tr>
      <tr><td class="label">Transmisi</td><td>{{ ucfirst($vehicle->transmission) }}</td></tr>
    </table>
  </div>

  <!-- Data Penyewa -->
  <div class="section">
    <div class="section-title">Data Penyewa</div>
    <table class="data">
      <tr><td class="label">Nama Lengkap</td><td>{{ $booking->customer_name }}</td></tr>
      <tr><td class="label">No. Telepon</td><td>{{ $booking->customer_phone }}</td></tr>
      @if($booking->customer_email)
      <tr><td class="label">Email</td><td>{{ $booking->customer_email }}</td></tr>
      @endif
      @if($booking->customer_nik)
      <tr><td class="label">NIK</td><td>{{ $booking->customer_nik }}</td></tr>
      @endif
      @if($booking->customer_address)
      <tr><td class="label">Alamat</td><td>{{ $booking->customer_address }}</td></tr>
      @endif
    </table>
  </div>

  <!-- Periode Sewa -->
  <div class="section">
    <div class="section-title">Periode & Biaya Sewa</div>
    <table class="data">
      <tr><td class="label">Tanggal Mulai</td><td>{{ \Carbon\Carbon::parse($booking->start_date)->format('d F Y') }}</td></tr>
      <tr><td class="label">Tanggal Selesai (Kontrak)</td><td>{{ \Carbon\Carbon::parse($contract->agreed_return_date)->format('d F Y') }}</td></tr>
      <tr><td class="label">Durasi Sewa</td><td>{{ $booking->total_days }} hari</td></tr>
      <tr><td class="label">Harga per Hari</td><td>Rp {{ number_format($booking->price_per_day, 0, ',', '.') }}</td></tr>
      <tr><td class="label">Total Biaya Sewa</td><td><strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong></td></tr>
      <tr><td class="label">Tarif Denda per Hari</td><td>Rp {{ number_format($contract->late_fee_per_day, 0, ',', '.') }}</td></tr>
    </table>
  </div>

  <!-- Denda (jika ada) -->
  @if($contract->actual_return_date && $contract->late_days > 0)
  <div class="section">
    <div class="section-title">Perhitungan Denda</div>
    <table class="data">
      <tr><td class="label">Tanggal Dikembalikan</td><td>{{ \Carbon\Carbon::parse($contract->actual_return_date)->format('d F Y') }}</td></tr>
      <tr><td class="label">Keterlambatan</td><td>{{ $contract->late_days }} hari</td></tr>
      <tr><td class="label">Total Denda</td><td><strong style="color:#dc2626">Rp {{ number_format($contract->total_late_fee, 0, ',', '.') }}</strong></td></tr>
    </table>
  </div>
  @endif

  <!-- Total Box -->
  <div class="total-box">
    <div class="total-label">Total Tagihan</div>
    <div class="total-value">
      Rp {{ number_format($booking->total_price + ($contract->total_late_fee ?? 0), 0, ',', '.') }}
    </div>
    <div style="font-size: 10px; color: #555; margin-top: 4px;">
      Biaya sewa + denda keterlambatan
    </div>
  </div>

  <!-- Ketentuan -->
  <div class="section">
    <div class="section-title">Ketentuan Sewa</div>
    <div style="font-size: 10px; color: #444; line-height: 1.7; padding: 0 4px;">
      <p>1. Penyewa wajib mengembalikan kendaraan dalam kondisi baik sesuai tanggal yang disepakati.</p>
      <p>2. Keterlambatan pengembalian dikenakan denda sebesar <strong>Rp {{ number_format($contract->late_fee_per_day, 0, ',', '.') }}</strong>/hari.</p>
      <p>3. Kerusakan di luar kondisi normal menjadi tanggung jawab penyewa.</p>
      <p>4. Penyewa dilarang menyewakan kembali kendaraan kepada pihak ketiga.</p>
      <p>5. Kontrak ini sah dan mengikat sejak ditandatangani kedua belah pihak.</p>
    </div>
  </div>

  <!-- Signatures -->
  <div class="signatures">
    <div class="sig-block">
      <div class="sig-role">Penyewa</div>
      <div class="sig-line">{{ $booking->customer_name }}</div>
    </div>
    <div class="sig-block">
      <div class="sig-role">Pengelola / Admin</div>
      <div class="sig-line">{{ $settings['company_name'] }}</div>
    </div>
  </div>

  <!-- Footer -->
  <div class="footer">
    Dokumen ini diterbitkan secara digital oleh sistem {{ $settings['company_name'] }} &bull;
    {{ $contract->contract_number }} &bull; Dicetak pada {{ now()->format('d/m/Y H:i') }}
  </div>

</body>
</html>
