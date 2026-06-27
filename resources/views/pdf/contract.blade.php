<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Kontrak Rental {{ $contract->contract_number }}</title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'DejaVu Sans', sans-serif;
    font-size: 9.5px;
    color: #1a1a1a;
    background: #fff;
    line-height: 1.45;
  }

  .page { padding: 20px 30px; }

  /* ── Letterhead ── */
  .lh-logo    { font-size: 18px; font-weight: 900; letter-spacing: -0.5px; }
  .lh-tagline { font-size: 7.5px; color: #666; text-transform: uppercase; letter-spacing: 1.5px; margin-top: 1px; }
  .lh-right   { text-align: right; font-size: 8px; color: #555; line-height: 1.6; }
  .lh-divider { border: none; border-top: 3px solid #000; margin: 7px 0 2px; }
  .lh-thin    { border: none; border-top: 1px solid #000; margin: 2px 0 10px; }

  /* ── Title ── */
  .title-block  { text-align: center; margin-bottom: 10px; }
  .title-main   { font-size: 11.5px; font-weight: 900; text-transform: uppercase; letter-spacing: 2px; }
  .title-num    { font-size: 9px; font-weight: 700; margin-top: 2px; }
  .title-sub    { font-size: 8px; color: #666; margin-top: 1px; }

  /* ── Preamble ── */
  .preamble { font-size: 9px; color: #333; line-height: 1.6; margin-bottom: 8px; text-align: justify; }

  /* ── Pasal ── */
  .pasal       { margin-bottom: 8px; }
  .pasal-title {
    font-weight: 900; font-size: 8px; text-transform: uppercase;
    letter-spacing: 1px; background: #1a1a1a; color: #fff; padding: 3px 8px;
  }
  .pasal-body  { border: 1px solid #ccc; border-top: none; }

  /* ── Data table ── */
  table.dt { width: 100%; border-collapse: collapse; font-size: 9px; }
  table.dt td { padding: 2.5px 7px; vertical-align: top; }
  table.dt tr:not(:last-child) td { border-bottom: 1px solid #eee; }
  table.dt td.lbl { font-weight: 700; color: #444; width: 38%; }

  /* ── Two-col ── */
  .col-l { vertical-align: top; padding-right: 6px; }
  .col-r { vertical-align: top; padding-left:  6px; }

  /* ── Total box ── */
  .total-box    { border: 2.5px solid #000; margin: 8px 0; padding: 7px 14px; }
  .total-label  { font-size: 7.5px; text-transform: uppercase; letter-spacing: 1.5px; color: #666; }
  .total-amount { font-size: 18px; font-weight: 900; letter-spacing: -0.5px; margin-top: 1px; }

  /* ── Terms ── */
  .terms-list   { font-size: 8.5px; color: #333; line-height: 1.6; padding: 6px 8px; border: 1px solid #ccc; border-top: none; }
  .terms-list p { margin-bottom: 1px; }

  /* ── Closing ── */
  .closing { font-size: 8.5px; color: #444; line-height: 1.6; text-align: justify; margin: 8px 0 6px; }

  /* ── Signature ── */
  .sig-title { text-align: center; font-size: 8px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #555; margin-bottom: 3px; }
  .sig-space { height: 38px; }
  .sig-line  { border-top: 1.5px solid #000; padding-top: 4px; text-align: center; font-size: 9px; font-weight: 700; }
  .sig-role  { text-align: center; font-size: 8px; color: #666; }

  /* ── Footer ── */
  .footer-rule { border: none; border-top: 1px solid #ddd; margin-top: 10px; margin-bottom: 4px; }
  .footer-text { text-align: center; font-size: 7px; color: #aaa; }
</style>
</head>
<body>
<div class="page">

  <!-- LETTERHEAD -->
  <table width="100%" cellspacing="0" cellpadding="0">
    <tr>
      <td style="vertical-align: bottom; width: 55%">
        <div class="lh-logo">{{ $settings['company_name'] }}</div>
        <div class="lh-tagline">Perusahaan Rental Kendaraan</div>
      </td>
      <td class="lh-right" style="vertical-align: bottom; width: 45%">
        {{ $settings['company_address'] }}<br>
        Telp / WA: {{ $settings['company_phone'] }}<br>
        <strong>Bandung, {{ now()->format('d F Y') }}</strong>
      </td>
    </tr>
  </table>
  <hr class="lh-divider">
  <hr class="lh-thin">

  <!-- TITLE -->
  <div class="title-block">
    <div class="title-main">Surat Perjanjian Sewa Kendaraan</div>
    <div class="title-num">Nomor: {{ $contract->contract_number }}</div>
    <div class="title-sub">Berdasarkan Booking No. {{ $booking->booking_number }}</div>
  </div>

  <!-- PREAMBLE -->
  <div class="preamble">
    Pada hari ini, <strong>{{ now()->isoFormat('dddd, D MMMM Y') }}</strong>, telah disetujui Surat Perjanjian Sewa Kendaraan antara:
  </div>

  <table width="100%" cellspacing="0" cellpadding="0" style="margin-bottom: 8px; font-size: 9px;">
    <tr>
      <td style="width: 4%; vertical-align: top; font-weight: 900;">I.</td>
      <td style="vertical-align: top;">
        <strong>Pihak Pertama (Penyewa)</strong> &mdash;
        Nama: <strong>{{ $booking->customer_name }}</strong>,
        Telp: {{ $booking->customer_phone }}@if($booking->customer_email), Email: {{ $booking->customer_email }}@endif
        @if($booking->customer_nik), NIK: {{ $booking->customer_nik }}@endif
      </td>
    </tr>
    <tr><td colspan="2" style="height: 4px;"></td></tr>
    <tr>
      <td style="width: 4%; vertical-align: top; font-weight: 900;">II.</td>
      <td style="vertical-align: top;">
        <strong>Pihak Kedua (Pengelola)</strong> &mdash;
        <strong>{{ $settings['company_name'] }}</strong>,
        {{ $settings['company_address'] }}, Telp: {{ $settings['company_phone'] }}
      </td>
    </tr>
  </table>

  <div class="preamble" style="margin-bottom: 10px;">
    Kedua belah pihak sepakat mengikatkan diri dalam perjanjian sewa kendaraan dengan ketentuan sebagai berikut:
  </div>

  <!-- PASAL 1 & 2 — side by side -->
  <table width="100%" cellspacing="0" cellpadding="0" style="margin-bottom: 8px;">
    <tr>
      <td class="col-l" width="49%">
        <div class="pasal">
          <div class="pasal-title">Pasal 1 — Data Kendaraan</div>
          <div class="pasal-body" style="padding: 0">
            <table class="dt">
              <tr><td class="lbl">Merek / Model</td><td><strong>{{ $vehicle->brand }} {{ $vehicle->model }}</strong></td></tr>
              <tr><td class="lbl">Tahun / Warna</td><td>{{ $vehicle->year }} / {{ $vehicle->color }}</td></tr>
              <tr><td class="lbl">No. Plat</td><td><strong>{{ $vehicle->license_plate }}</strong></td></tr>
              <tr><td class="lbl">Transmisi</td><td>{{ $vehicle->transmission === 'manual' ? 'Manual' : 'Otomatis' }}</td></tr>
              <tr><td class="lbl">Kapasitas</td><td>{{ $vehicle->seat_capacity }} penumpang</td></tr>
            </table>
          </div>
        </div>
      </td>
      <td width="2%"></td>
      <td class="col-r" width="49%">
        <div class="pasal">
          <div class="pasal-title">Pasal 2 — Periode Sewa</div>
          <div class="pasal-body" style="padding: 0">
            <table class="dt">
              <tr><td class="lbl">Mulai Sewa</td><td><strong>{{ \Carbon\Carbon::parse($booking->start_date)->isoFormat('D MMMM Y') }}</strong></td></tr>
              <tr><td class="lbl">Selesai Sewa</td><td><strong>{{ \Carbon\Carbon::parse($contract->agreed_return_date)->isoFormat('D MMMM Y') }}</strong></td></tr>
              <tr><td class="lbl">Durasi</td><td>{{ $booking->total_days }} hari</td></tr>
              @if($contract->actual_return_date)
              <tr><td class="lbl">Dikembalikan</td><td>{{ \Carbon\Carbon::parse($contract->actual_return_date)->isoFormat('D MMMM Y') }}</td></tr>
              @endif
              @if($contract->signed_at)
              <tr><td class="lbl">Tgl TTD</td><td>{{ \Carbon\Carbon::parse($contract->signed_at)->isoFormat('D MMMM Y') }}</td></tr>
              @endif
            </table>
          </div>
        </div>
      </td>
    </tr>
  </table>

  <!-- PASAL 3 — BIAYA -->
  <div class="pasal">
    <div class="pasal-title">Pasal 3 — Biaya Sewa &amp; Denda</div>
    <div class="pasal-body" style="padding: 0">
      <table class="dt">
        <tr><td class="lbl">Harga per Hari</td><td>Rp {{ number_format($booking->price_per_day, 0, ',', '.') }}</td></tr>
        <tr><td class="lbl">Durasi</td><td>{{ $booking->total_days }} hari</td></tr>
        <tr><td class="lbl">Total Biaya Sewa</td><td><strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong></td></tr>
        <tr><td class="lbl">Tarif Denda / Hari</td><td>Rp {{ number_format($contract->late_fee_per_day, 0, ',', '.') }}</td></tr>
        @if($contract->actual_return_date && $contract->late_days > 0)
        <tr><td class="lbl" style="color:#dc2626">Hari Terlambat</td><td style="color:#dc2626">{{ $contract->late_days }} hari</td></tr>
        <tr><td class="lbl" style="color:#dc2626">Total Denda</td><td style="color:#dc2626"><strong>Rp {{ number_format($contract->total_late_fee, 0, ',', '.') }}</strong></td></tr>
        @endif
      </table>
    </div>
  </div>

  <!-- TOTAL -->
  <div class="total-box">
    <table width="100%" cellspacing="0" cellpadding="0">
      <tr>
        <td style="vertical-align: middle">
          <div class="total-label">Total Tagihan</div>
          <div class="total-amount">Rp {{ number_format($booking->total_price + ($contract->total_late_fee ?? 0), 0, ',', '.') }}</div>
        </td>
        <td style="text-align: right; vertical-align: middle; font-size: 8px; color: #666; line-height: 1.6">
          Biaya Sewa: Rp {{ number_format($booking->total_price, 0, ',', '.') }}<br>
          @if(($contract->total_late_fee ?? 0) > 0)
          Denda: Rp {{ number_format($contract->total_late_fee, 0, ',', '.') }}<br>
          @endif
          <strong>{{ $booking->total_days }} hari &times; Rp {{ number_format($booking->price_per_day, 0, ',', '.') }}/hari</strong>
        </td>
      </tr>
    </table>
  </div>

  <!-- PASAL 4 — KETENTUAN -->
  <div class="pasal">
    <div class="pasal-title">Pasal 4 — Ketentuan &amp; Kewajiban</div>
    <div class="terms-list">
      <p>1. Penyewa wajib mengembalikan kendaraan dalam kondisi baik sesuai tanggal yang telah disepakati.</p>
      <p>2. Keterlambatan pengembalian dikenakan denda <strong>Rp {{ number_format($contract->late_fee_per_day, 0, ',', '.') }}</strong> per hari.</p>
      <p>3. Kerusakan akibat kelalaian atau kecelakaan menjadi tanggung jawab penuh Pihak Pertama.</p>
      <p>4. Penyewa dilarang menyewakan kembali kendaraan kepada pihak lain tanpa izin Pihak Kedua.</p>
      <p>5. Penyewa wajib menggunakan kendaraan sesuai kapasitas dan peruntukan yang tercantum.</p>
      <p>6. Perjanjian ini sah dan mengikat sejak ditandatangani oleh kedua belah pihak.</p>
    </div>
  </div>

  <!-- PENUTUP -->
  <div class="closing">
    Demikian Surat Perjanjian ini dibuat dengan penuh kesadaran dan tanpa paksaan dari pihak manapun,
    dibuat rangkap dua, masing-masing bermaterai cukup dan memiliki kekuatan hukum yang sama.
  </div>

  <!-- TANDA TANGAN -->
  <table width="100%" cellspacing="0" cellpadding="0" style="margin-top: 8px;">
    <tr>
      <td width="38%" style="text-align: center; vertical-align: top;">
        <div class="sig-title">Pihak Pertama (Penyewa)</div>
        <div class="sig-space"></div>
        <div class="sig-line">{{ $booking->customer_name }}</div>
        <div class="sig-role">Penyewa</div>
      </td>
      <td width="24%" style="text-align: center; vertical-align: top; padding-top: 12px;">
        <div style="border: 1.5px dashed #bbb; width: 54px; height: 54px; margin: 0 auto; font-size: 7.5px; color: #bbb; text-align: center; padding-top: 16px; line-height: 1.5;">
          Materai<br>Rp 10.000
        </div>
      </td>
      <td width="38%" style="text-align: center; vertical-align: top;">
        <div class="sig-title">Pihak Kedua (Pengelola)</div>
        <div class="sig-space"></div>
        <div class="sig-line">{{ $settings['company_name'] }}</div>
        <div class="sig-role">Pengelola / Admin</div>
      </td>
    </tr>
  </table>

  <!-- FOOTER -->
  <hr class="footer-rule">
  <div class="footer-text">
    Diterbitkan secara digital oleh {{ $settings['company_name'] }}
    &bull; {{ $contract->contract_number }}
    &bull; Dicetak: {{ now()->format('d/m/Y H:i') }}
    &bull; Sah tanpa stempel apabila dicetak dari sistem resmi.
  </div>

</div>
</body>
</html>
