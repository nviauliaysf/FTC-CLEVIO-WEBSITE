@extends('layouts.app', ['title' => 'Dokumentasi — Festival Technopreneur Clevio 2026'])

@section('content')
<div id="top" class="ftc-gallery-page">
    <main class="ftc-gallery-main">
        <div class="ftc-gallery-backdrop" aria-hidden="true">
            <svg viewBox="0 0 1440 280" preserveAspectRatio="none" class="ftc-gallery-clouds-top">
                <path d="M0 115C65 115 80 30 160 34S280 125 350 100 430 48 510 80 585 165 670 145 770 58 860 83 975 154 1050 105 1150 16 1230 52 1350 115 1440 60V280H0Z" fill="#fff" fill-opacity=".48"/>
                <path d="M0 210C70 140 145 170 200 192S310 230 365 185 470 155 540 199 650 260 740 210 845 158 915 192 1030 240 1110 202 1200 145 1270 185 1370 235 1440 182V280H0Z" fill="#edf8ff" fill-opacity=".65"/>
            </svg>
            <span class="ftc-gallery-dots ftc-gallery-dots-a"></span>
            <span class="ftc-gallery-dots ftc-gallery-dots-b"></span>
            <span class="ftc-gallery-dots ftc-gallery-dots-c"></span>
            <svg viewBox="0 0 1440 180" preserveAspectRatio="none" class="ftc-gallery-clouds-bottom">
                <path d="M0 40C220 130 370 150 620 105S1120 5 1440 65V180H0Z" fill="#b9e4fc"/>
                <path d="M0 80C250 5 350 175 650 150S1170 5 1440 80V180H0Z" fill="#d5f777"/>
                <path d="M0 105C250 35 420 195 730 160S1210 30 1440 105V180H0Z" fill="#4ba6fb"/>
                <path d="M0 140C250 80 430 195 750 173S1200 80 1440 142V180H0Z" fill="#3187f4"/>
            </svg>
        </div>

        <section class="ftc-gallery-page-hero" aria-labelledby="gallery-title">
            <div class="ftc-gallery-hero-art" aria-hidden="true">
                <img src="{{ asset('documentation-hero-background.webp') }}" alt="">
                <img src="{{ asset('documentation-hero-background.webp') }}" alt="">
                <img src="{{ asset('documentation-hero-background.webp') }}" alt="">
            </div>
            <div class="ftc-gallery-hero-content">
                <img class="ftc-gallery-clevio-logo" src="{{ asset('clevio-logo-upload.webp') }}" alt="Clevio Innovator Camp">
                <h1 id="gallery-title">Dokumentasi</h1>
                <img class="ftc-gallery-wordmark" src="{{ asset('ftc-2026.webp') }}" alt="Festival Technopreneur Clevio 2026">
            </div>
        </section>

        <section class="ftc-gallery-grid-section" aria-label="Galeri dokumentasi Festival Technopreneur Clevio">
            <div class="ftc-gallery-masonry">
                @for($i = 1; $i <= 20; $i++)
                    @php
                        $galleryImage = $i < 10 ? 'ftc-shared-image.webp' : 'documentation/documentation-'.str_pad($i, 2, '0', STR_PAD_LEFT).'.jpg';
                        $galleryLightboxImage = $galleryImage;
                        $galleryRatio = ['.94', '1.38', '.76', '1.14', '.65', '1.08', '.82'][($i - 1) % 7];
                        $galleryLabel = 'Dokumentasi '.str_pad($i, 2, '0', STR_PAD_LEFT);
                    @endphp
                    <figure class="ftc-gallery-item" style="aspect-ratio: {{ $galleryRatio }};">
                        <img src="{{ asset($galleryImage) }}" alt="Ilustrasi We Are Clevio untuk {{ $galleryLabel }}">
                        <button type="button" data-gallery-photo="{{ asset($galleryLightboxImage) }}" data-gallery-label="{{ $galleryLabel }}" aria-label="Buka foto {{ $galleryLabel }}"></button>
                        <figcaption>{{ $galleryLabel }}</figcaption>
                    </figure>
                @endfor
            </div>
        </section>
    </main>

    <div class="ftc-gallery-page-end" aria-hidden="true"></div>
    <button type="button" class="ftc-gallery-floating-top" data-gallery-top hidden aria-label="Kembali ke atas"><span aria-hidden="true">↑</span></button>
    <a class="ftc-gallery-floating-home" href="{{ url('/') }}" aria-label="Kembali ke Homepage">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m3 11 9-8 9 8M6 9v11h5v-6h3v6h4V9" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </a>

    <div class="ftc-gallery-lightbox" data-gallery-lightbox hidden role="dialog" aria-modal="true" aria-labelledby="gallery-lightbox-title">
        <div class="ftc-gallery-lightbox-inner">
            <h2 id="gallery-lightbox-title" data-gallery-lightbox-title></h2>
            <div class="ftc-gallery-lightbox-frame">
                <img data-gallery-lightbox-image src="" alt="">
            </div>
        </div>
        <button type="button" class="ftc-gallery-lightbox-close" data-gallery-lightbox-close aria-label="Tutup pratinjau foto">×</button>
    </div>
</div>
@endsection
