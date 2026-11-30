<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#A0D6B4">
    <title>Antrian Poli — RS Restu Ibu</title>
    <link rel="stylesheet" href="{{ asset('assets/css/antrianpoli.css') }}?v=4">
</head>
<body>
@php
    $serviceCards = $services ?? [
        ['code' => 'K', 'name' => 'KASIR', 'description' => 'Loket Pembayaran 1 & 2', 'status' => null, 'number' => null, 'waiting' => null, 'icon' => 'cashier'],
        ['code' => 'F', 'name' => 'FARMASI', 'description' => 'Pengambilan Obat & Resep', 'status' => null, 'number' => null, 'waiting' => null, 'icon' => 'pharmacy'],
        ['code' => 'P', 'name' => 'POLI UMUM', 'description' => 'Ruang Pemeriksaan 1', 'status' => null, 'number' => null, 'waiting' => null, 'icon' => 'medical'],
    ];
@endphp
<main class="queue-dashboard">
    <header class="queue-header">
        <a class="hospital-identity" href="{{ url('/') }}" aria-label="Kembali ke Dashboard Utama">
            <span class="hospital-logo" aria-hidden="true"><svg viewBox="0 0 48 48"><path d="M18 5h12v13h13v12H30v13H18V30H5V18h13z"/></svg></span>
            <span class="hospital-name"><strong>RS RESTU IBU</strong><span>Sistem Informasi Antrean Terpadu</span></span>
        </a>
        <div class="header-right">
            <div class="datetime" aria-label="Tanggal dan waktu WIB"><time id="poli-clock">--:--:--</time><span id="poli-date">Memuat tanggal…</span></div>
            <button class="take-ticket" type="button" disabled aria-disabled="true" title="Fitur pengambilan antrean belum terhubung dengan sistem">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg><span>Ambil Antrean</span>
            </button>
        </div>
    </header>

    <section class="welcome-row">
        <div><span class="eyebrow">PANTAUAN LAYANAN</span><h1>Antrean Poliklinik</h1><p>Informasi antrean layanan rumah sakit hari ini.</p></div>
        <div class="connection-state"><span></span>Menunggu koneksi data antrean</div>
    </section>

    <section class="service-grid" aria-label="Daftar antrean layanan">
        @foreach ($serviceCards as $service)
            <article class="service-card service-{{ strtolower($service['code']) }}">
                <div class="service-topline">
                    <span class="service-icon" aria-hidden="true">
                        @if (($service['icon'] ?? '') === 'cashier')
                            <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18m-13 5h3m3 0h2"/></svg>
                        @elseif (($service['icon'] ?? '') === 'pharmacy')
                            <svg viewBox="0 0 24 24"><path d="M10.5 3.5a5 5 0 0 1 7.1 7.1l-7 7.1a5 5 0 0 1-7.1-7.1z"/><path d="m7 7 7 7"/><path d="M14 3h7v7"/></svg>
                        @else
                            <svg viewBox="0 0 24 24"><path d="M6 4v5a6 6 0 0 0 12 0V4M4 4h4m8 0h4M12 15v2a4 4 0 0 0 8 0v-1"/><circle cx="20" cy="14" r="1"/></svg>
                        @endif
                    </span>
                    <span class="service-status {{ !empty($service['status']) ? 'is-live' : 'is-pending' }}">
                        <i></i>{{ $service['status'] ?? 'DATA BELUM TERSEDIA' }}
                    </span>
                </div>
                <h2>{{ $service['name'] }}</h2>
                <p class="service-description">{{ $service['description'] }}</p>

                <div class="queue-number-panel">
                    <span class="queue-label">NOMOR ANTREAN</span>
                    <strong>{{ $service['number'] ?? (($service['code'] ?? '') . '—') }}</strong>
                    @if (empty($service['number']))<small>Menunggu data dari sistem antrean</small>@endif
                </div>

                <div class="service-metrics">
                    <div><span class="metric-icon"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2m3-9a3 3 0 0 0 0-6m3 15v-2a6 6 0 0 0-3-5"/></svg></span><span class="metric-copy"><small>MENUNGGU</small><strong>{{ isset($service['waiting']) ? $service['waiting'] . ' pasien' : '— pasien' }}</strong></span></div>
                </div>
            </article>
        @endforeach
    </section>

    <footer class="queue-footer"><span class="footer-hospital-mark">+</span><span><strong>RS RESTU IBU</strong><small>Sistem Informasi Antrean Terpadu</small></span><span class="footer-note">Data antrean akan tampil setelah sistem terhubung.</span><a href="{{ url('/') }}">Dashboard Utama <b>↗</b></a></footer>
</main>
<script src="{{ asset('assets/js/antrianpoli.js') }}?v=1" defer></script>
</body>
</html>
