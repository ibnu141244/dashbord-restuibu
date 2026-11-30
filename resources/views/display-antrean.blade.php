<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f4f8f7">
    <title>Display Informasi — RS Restu Ibu</title>
    <link rel="stylesheet" href="{{ asset('assets/css/display.css') }}?v=10">
</head>
<body>
<div class="display-shell">
    <header class="topbar">
        <div class="clock-block">
            <span class="clock-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
            <div class="clock-copy"><div class="clock-line"><time id="digital-clock">00:00:00</time><span class="timezone">WIB</span></div><div class="date-line" id="date-line">Memuat tanggal…</div></div>
        </div>
        <div class="hospital-brand">
            <div class="brand-copy"><span class="brand-label">RUMAH SAKIT UMUM</span><h1>RS RESTU IBU</h1><p>Melayani Dengan Kasih &amp; Sepenuh Hati</p></div>
            <div class="brand-logo" aria-label="Logo medis RS Restu Ibu"><svg viewBox="0 0 48 48" aria-hidden="true"><path d="M18 5h12v13h13v12H30v13H18V30H5V18h13z"/></svg></div>
        </div>
    </header>

    <main class="dashboard-grid">
        <section class="queue-column" aria-label="Informasi antrean">
            <article class="queue-card">
                <header class="queue-card-head teal-head"><div class="head-title"><span class="small-icon"><svg viewBox="0 0 24 24"><path d="M5 5h14v14H5zM9 9h6M9 12h6M9 15h3"/></svg></span><h2>NOMOR ANTREAN</h2></div><span class="recall" aria-label="Panggil ulang"><svg viewBox="0 0 24 24"><path d="M20 7v5h-5M4 17v-5h5"/><path d="M5.6 9a7 7 0 0 1 11.7-2L20 9M4 15l2.7 2a7 7 0 0 0 11.7-2"/></svg></span></header>
                <div class="queue-card-body"><p class="service-label">SEDANG DILAYANI</p><div class="queue-number">A-015</div><div class="counter-line"><span class="status-dot"></span>Silakan menuju loket pelayanan</div></div>
            </article>
            <article class="queue-card customer-card">
                <header class="queue-card-head navy-head"><div class="head-title"><span class="small-icon"><svg viewBox="0 0 24 24"><path d="M4 13v-2a8 8 0 0 1 16 0v2M4 13H3v4h4v-5H4zm16 0h1v4h-4v-5h3M17 19c-1 1-2.5 1.5-5 1.5"/></svg></span><h2>CUSTOMER SERVICE</h2></div><span class="recall" aria-label="Panggil ulang"><svg viewBox="0 0 24 24"><path d="M20 7v5h-5M4 17v-5h5"/><path d="M5.6 9a7 7 0 0 1 11.7-2L20 9M4 15l2.7 2a7 7 0 0 0 11.7-2"/></svg></span></header>
                <div class="queue-card-body"><p class="service-label">LAYANAN INFORMASI &amp; BPJS</p><div class="queue-number">CS-004</div><div class="counter-line"><span class="status-dot navy-dot"></span>Silakan menuju meja informasi</div></div>
            </article>
            <div class="queue-footnote"><span class="live-dot"></span>Informasi antrean diperbarui secara berkala</div>
        </section>

        <section class="promo-panel panel" aria-label="Promosi rumah sakit">
            <div class="promo-slides" id="promo-slides" aria-live="polite"></div>
            <div class="promo-shade"></div>
            <div class="promo-caption"><span class="caption-kicker">INFORMASI &amp; LAYANAN</span><h2>Sehat Bersama,<br>Nyaman Terlayani</h2><p>RS Restu Ibu hadir untuk Anda dan keluarga.</p></div>
            <div class="slide-indicators" id="slide-indicators" aria-label="Pilih foto promosi"></div>
            <span class="promo-label"><span class="caption-star">✦</span> RS RESTU IBU</span>
        </section>

        <section class="media-panel panel" aria-labelledby="media-title">
            <header class="media-heading"><span class="media-mark"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m10 9 5 3-5 3z"/></svg></span><h2 id="media-title">MEDIA EDUKASI &amp; INFORMASI</h2></header>
            <div class="video-screen" id="video-screen"><video id="education-video" autoplay loop playsinline preload="auto" aria-label="Video edukasi dan informasi rumah sakit"></video><button class="video-toggle" id="video-toggle" type="button" aria-label="Putar video" title="Putar video"><svg class="play-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m8 5 12 7-12 7z"/></svg><svg class="pause-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5h3v14H8zM15 5h3v14h-3z"/></svg></button></div>
        </section>
    </main>

    <footer class="info-footer" aria-label="Informasi rumah sakit">
        <div class="ticker-viewport"><div class="ticker-track" id="news-ticker"></div></div>
    </footer>
</div>
<script>window.DISPLAY_ASSET_BASE = @json(asset('assets') . '/');</script>
<script src="{{ asset('assets/js/display.js') }}?v=7" defer></script>
</body>
</html>
