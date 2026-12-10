@extends('layouts.app', ['title' => 'Festival Technopreneur Clevio 2026'])

@section('content')
@php
    $featuredProjectIds = [
        'school-4-project-2',
        'school-2-project-9',
        'school-6-project-2',
        'school-7-project-1',
    ];
    $featuredProjects = [];
    foreach (\App\Support\ProjectCatalog::all() as $catalogProject) {
        $catalogProjectId = 'school-'.($catalogProject['filter'] + 1).'-project-'.$catalogProject['number'];
        if (in_array($catalogProjectId, $featuredProjectIds, true)) {
            $featuredProjects[$catalogProjectId] = $catalogProject;
        }
    }
@endphp
<div id="top" class="site-shell ftc-home">
    <header class="nav-wrap smart-nav" data-smart-nav>
        <nav class="navbar" aria-label="Navigasi utama">
            <a class="logo logo-empty" href="#top" aria-label="FTC Clevio home">
                <img src="{{ asset('clevio-logo.webp') }}" alt="Clevio Innovator Camp">
            </a>
            <div class="nav-links" data-nav-links>
                <a href="#tentang">Tentang</a>
                <a href="#informasi">Timeline</a>
                <a href="#galeri">Dokumentasi</a>
                <a href="#karya">Karya</a>
                <a class="nav-mobile-cta" href="#kontak">Hubungi Kami</a>
            </div>
            <a class="button button-small nav-cta" href="#kontak">Hubungi Kami <span aria-hidden="true">→</span></a>
            <button class="menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false" data-menu-toggle>
                <span></span><span></span><span></span>
            </button>
        </nav>
    </header>

    <main>
        <section class="hero hero-wide ftc-home-hero" aria-label="Festival Technopreneur Clevio 2026">
            <div class="hero-poster-frame">
                <div class="hero-poster-canvas">
                    <img class="hero-poster-original" src="{{ asset('home-hero-integrity-lowered.webp') }}" alt="Festival Technopreneur Clevio — Tema Integritas">
                    <div class="container hero-poster-actions">
                        <div class="hero-actions">
                            <a class="ftc-poster-cta" href="#karya" data-scroll-target="#karya" aria-label="Jelajahi Karya">
                                <span class="ftc-poster-cta-clip"><img src="{{ asset('jelajahi-karya-button.webp') }}" alt="Jelajahi Karya"></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="partners ftc-partners" aria-label="Mitra acara">
            <h2>Our Partners</h2>
            <div class="ftc-partner-viewport">
                <div class="ftc-partner-track" data-partner-track>
                    <div class="ftc-partner-copy">
                    @foreach([
                        ['highscope-uploaded.webp', 'HighScope Indonesia'],
                        ['kinderfield-uploaded.webp', 'Kinderfield School'],
                        ['klis-uploaded.webp', 'Knowledge Link Intercultural School'],
                        ['global-sevilla-uploaded.webp', 'Global Sevilla School'],
                        ['sekolah-murid-merdeka-uploaded.webp', 'Sekolah Murid Merdeka'],
                        ['al-azhar-syifa-budi-uploaded.webp', 'Al-Azhar Syifa Budi Cibubur'],
                    ] as [$logo, $name])
                        <div class="ftc-partner-slot"><img src="{{ asset('partners/'.$logo) }}" alt="Logo {{ $name }}"></div>
                    @endforeach
                    </div>
                    <div class="ftc-partner-copy" aria-hidden="true">
                    @foreach([
                        ['highscope-uploaded.webp', 'HighScope Indonesia'],
                        ['kinderfield-uploaded.webp', 'Kinderfield School'],
                        ['klis-uploaded.webp', 'Knowledge Link Intercultural School'],
                        ['global-sevilla-uploaded.webp', 'Global Sevilla School'],
                        ['sekolah-murid-merdeka-uploaded.webp', 'Sekolah Murid Merdeka'],
                        ['al-azhar-syifa-budi-uploaded.webp', 'Al-Azhar Syifa Budi Cibubur'],
                    ] as [$logo, $name])
                        <div class="ftc-partner-slot"><img src="{{ asset('partners/'.$logo) }}" alt=""></div>
                    @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section id="tentang" class="about" aria-label="Tentang Festival Technopreneur Clevio">
            <div class="ftc-about-clouds" aria-hidden="true">
                <svg viewBox="0 0 1920 820" preserveAspectRatio="none">
                    <defs><linearGradient id="about-cloud" x2="0" y2="1"><stop stop-color="white"/><stop offset="1" stop-color="#c2e9ff"/></linearGradient></defs>
                    <path d="M0 45Q80-20 155 60Q245 0 320 90Q400 85 445 150Q520 120 555 205L0 340Z" fill="url(#about-cloud)"/>
                    <path d="M1060 290Q1015 225 1080 175Q1060 100 1145 70Q1230 20 1295 135Q1340 95 1410 150Q1510 75 1580 130Q1670 50 1760 150Q1850 95 1920 130V380Z" fill="url(#about-cloud)"/>
                    <path d="M0 620Q20 540 100 570Q135 510 205 560Q275 540 290 650Q375 610 420 705Q490 670 555 740L650 820H0Z" fill="url(#about-cloud)"/>
                    <path d="M1510 820Q1550 730 1640 750Q1680 650 1770 690Q1830 590 1920 660V820Z" fill="url(#about-cloud)"/>
                    <path d="M0 410q40-30 70 12l-14 16 34 12-13 24 34 15-23 24 25 22-20 35 16 31L0 645Z M1920 90q-55 5-40 45l-25 10 15 30-28 18 15 32-26 22 25 35-15 30 79 35Z" fill="#7bdc93" fill-opacity=".5"/>
                    <path d="M0 195Q75 105 125 215Q185 245 125 300Q55 325 0 285Z M1920 195Q1840 180 1825 250Q1760 310 1840 345L1920 330Z" fill="#c4eaff"/>
                    <path d="M0 45Q80-20 155 60Q245 0 320 90Q400 85 445 150Q520 120 555 205L0 340Z" fill="url(#about-cloud)" opacity=".45"/>
                </svg>
                <span class="ftc-about-dots ftc-about-dots-a"></span><span class="ftc-about-dots ftc-about-dots-b"></span><span class="ftc-about-dots ftc-about-dots-c"></span>
            </div>
            <div class="ftc-about-code" aria-hidden="true"><img src="{{ asset('karya-code-bubble.webp') }}" alt=""></div>
            <div class="about-content container">
                <div class="about-copy">
                    <h2>Apa itu Festival<br>Technopreneur <em>Clevio?</em></h2>
                    <div class="about-description">
                    <p class="lead">Festival Technopreneur Clevio adalah ajang tahunan yang diselenggarakan oleh Clevio Innovator Camp sebagai wadah bagi siswa-siswi untuk <strong>menampilkan karya digital, berinovasi, dan menumbuhkan jiwa technopreneur</strong> dengan menjunjung tinggi nilai integritas.</p>
                    <ul class="about-points">
                        <li><span class="about-point-icon about-point-icon-shield" aria-hidden="true"><svg viewBox="0 0 40 40"><path d="m20 3 14 5v12c0 9-14 17-14 17S6 29 6 20V8Z" fill="#ffd21a" stroke="white" stroke-width="2"/><path d="m12 19 6 6 11-13" fill="none" stroke="white" stroke-width="4" stroke-linecap="round"/></svg></span><b>Integritas</b></li>
                        <li><span class="about-point-icon" aria-hidden="true"><svg viewBox="0 0 40 40"><path d="M13 27c0-6-5-7-5-15a12 12 0 0 1 24 0c0 8-5 9-5 15Z" fill="#ffd21a" stroke="white" stroke-width="2"/><path d="M15 29h10v6H15Z" fill="#0863e4"/><path d="m16 16 4 4 4-4m-4 4v9" fill="none" stroke="white" stroke-width="2"/></svg></span><b>Inovasi</b></li>
                        <li><span class="about-point-icon" aria-hidden="true"><img src="{{ asset('karya-rocket.webp') }}" alt=""></span><b>Kreativitas</b></li>
                    </ul>
                    </div>
                </div>
                <div class="about-visual-wrap">
                    <img src="{{ asset('about-photo-single-frame.webp') }}" alt="Dua kreator muda Clevio belajar bersama menggunakan laptop">
                    <img class="ftc-about-visual-rocket" src="{{ asset('karya-rocket.webp') }}" alt="">
                </div>
            </div>
            <div class="ftc-stat-panel" data-stats>
                <h3>Jumlah Partisipan</h3>
                <dl>
                    <div><dd data-count="80" data-suffix="+">80+</dd><dt>Coder</dt></div>
                    <div><dd data-count="80" data-suffix="+">80+</dd><dt>Orang Tua</dt></div>
                    <div><dd data-count="10" data-suffix="">10</dd><dt>Keluarga</dt></div>
                    <div><dd data-count="6" data-suffix="">6</dd><dt>Sekolah</dt></div>
                </dl>
            </div>
        </section>

        <section id="informasi" class="ftc-timeline-source" aria-label="Jadwal Kegiatan">
            <div class="ftc-flow-background ftc-timeline-background" style="background-image:url('{{ asset('timeline-background-clean.webp') }}')" aria-hidden="true"></div>
            <div class="ftc-timeline-foreground">
                <svg class="ftc-timeline-ribbon" data-timeline-ribbon viewBox="0 0 1440 28" preserveAspectRatio="none" aria-hidden="true">
                    <defs><linearGradient id="timeline-ribbon-yellow"><stop stop-color="#a6df59"/><stop offset=".12" stop-color="#f3e62b"/><stop offset=".27" stop-color="#ffe629"/><stop offset=".4" stop-color="#b7df28"/><stop offset=".54" stop-color="#ffe62c"/><stop offset=".68" stop-color="#bedf28"/><stop offset=".82" stop-color="#ffe52a"/><stop offset="1" stop-color="#a6df59"/></linearGradient></defs>
                    <path class="ftc-timeline-ribbon-fill" d="M-10 10 C110 -3 170 -3 280 10 S450 25 560 10 S730 -3 840 10 S1010 25 1120 10 S1320 -3 1450 10 L1450 23 C1320 5 1230 5 1120 22 S950 35 840 22 S670 5 560 22 S390 35 280 22 S110 5 -10 23Z" fill="url(#timeline-ribbon-yellow)"/>
                    <path class="ftc-timeline-ribbon-fill" d="M-10 10 C45 20 85 18 125 12 C75 25 35 27 -10 23Z M1315 12 C1370 20 1415 17 1450 10 V23 C1405 27 1360 23 1315 12Z" fill="#87d74d" fill-opacity=".65"/>
                    <path class="ftc-timeline-ribbon-fill" d="m399 17 18-3-10 7Zm283-7 18-2-11 6Zm286 7 18-3-10 7Zm275-8 18-2-11 6Z" fill="#fffbd5"/>
                    <path class="ftc-timeline-ribbon-mobile" d="M412 26 C450 2 543 2 636 2 C680 26 776 26 870 26 C915 2 990 2 1034 2 C1055 8 1080 20 1080 20" fill="none" stroke="url(#timeline-ribbon-yellow)" stroke-width=".7" stroke-linecap="round"/>
                </svg>
                <h2 class="ftc-timeline-mobile-heading">Jadwal Kegiatan</h2>
                <img class="ftc-timeline-title" src="{{ asset('timeline-title-layer.webp') }}" alt="Jadwal Kegiatan: Explore & Discover; Seleksi Administrasi; Build & Improve; Promote & Present; Showcase & Celebrate.">
                <div class="ftc-timeline-stages" aria-hidden="true">
                    @foreach([1,2,3,4,5] as $stage)
                        <div data-timeline-card><img src="{{ asset('timeline-stage-'.$stage.'.webp') }}" alt=""></div>
                    @endforeach
                </div>
                <div class="ftc-timeline-depth-layer" aria-hidden="true">
                    <div class="ftc-timeline-depth-shield" data-timeline-depth="0.65">
                        <svg viewBox="0 0 100 110"><path d="m50 14 32 12v27c0 23-32 41-32 41S18 76 18 53V26Z" fill="#ffd21a" stroke="white" stroke-width="7" stroke-linejoin="round"/><path d="m50 24 23 9v20c0 15-23 29-23 29S27 68 27 53V33Z" fill="#ffbf16" stroke="#ffe779" stroke-width="3"/><path d="m36 51 10 10 19-24" fill="none" stroke="white" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"/><path d="m8 9 6 9M28 3l2 10M3 30l10 2" stroke="#ffda24" stroke-width="5" stroke-linecap="round"/></svg>
                    </div>
                    <div class="ftc-timeline-depth-cube ftc-timeline-depth-cube-a" data-timeline-depth="1.2"></div>
                    <div class="ftc-timeline-depth-cube ftc-timeline-depth-cube-b" data-timeline-depth="0.5"></div>
                </div>
                <img class="ftc-timeline-laptop" src="{{ asset('karya-laptop.webp') }}" alt="">
                <img class="ftc-timeline-rocket" src="{{ asset('karya-rocket.webp') }}" alt="">
                <img class="ftc-timeline-code" src="{{ asset('karya-code-bubble.webp') }}" alt="">
            </div>
        </section>

        <section id="galeri" class="gallery section" aria-label="Galeri dokumentasi Festival Technopreneur Clevio">
            <div class="ftc-flow-background" style="background-image:url('{{ asset('bg-dokum.webp') }}');background-color:#dff2ff;background-blend-mode:multiply" aria-hidden="true"></div>
            <div class="container">
                <div class="gallery-top">
                    <div class="ftc-gallery-camera" aria-hidden="true"><svg viewBox="0 0 120 100"><defs><linearGradient id="gallery-camera" x2=".5" y2="1"><stop stop-color="#8c89ff"/><stop offset="1" stop-color="#1330c7"/></linearGradient></defs><path d="m10 30 15-4 4-12 27-4 12 12 31-3 10 61-89 12Z" fill="url(#gallery-camera)" stroke="white" stroke-width="5" stroke-linejoin="round"/><circle cx="57" cy="52" r="23" fill="#0b269f" stroke="#c0e5ff" stroke-width="5"/><circle cx="57" cy="52" r="14" fill="#197beb" stroke="#667dff" stroke-width="4"/><rect x="77" y="39" width="37" height="36" rx="7" fill="#b9e5ff" stroke="white" stroke-width="5"/><path d="m80 69 12-17 10 10 7-5v14Z" fill="#a5d81b"/><circle cx="102" cy="48" r="5" fill="#ffda1b"/><path d="m91 18 4-12m8 16 9-8" stroke="#ffdb21" stroke-width="6" stroke-linecap="round"/></svg></div>
                    <div>
                        <h2>Momen-Momen</h2>
                        <img src="{{ asset('ftc-wordmark-tight.webp') }}" alt="Festival Technopreneur Clevio">
                    </div>
                    <p>Lihat berbagai momen seru dari para peserta, booth inovatif, sesi presentasi karya, hingga keseruan di sepanjang rangkaian festival.</p>
                </div>
                @php
                    $homeDocumentationPhotos = [
                        'IMG_3966_converted.webp',
                        'IMG_3945_converted.webp',
                        'IMG_3977_converted.webp',
                        'IMG_3978.webp',
                        'IMG_3936_converted.webp',
                        'IMG_3990_converted.webp',
                        'IMG_3904_converted.webp',
                    ];
                @endphp
                <div class="gallery-grid">
                    @foreach($homeDocumentationPhotos as $index => $photo)
                        @php($photoUrl = asset('documentation/'.$photo))
                        <figure class="gallery-item"><img src="{{ $photoUrl }}" alt="Dokumentasi FTC {{ $index + 1 }}"><button type="button" aria-label="Buka foto Dokumentasi {{ $index + 1 }}" data-lightbox-src="{{ $photoUrl }}"></button></figure>
                    @endforeach
                    <div class="gallery-sticker">Sampai jumpa<br>di FTC!</div>
                    <img class="ftc-gallery-rocket" src="{{ asset('karya-rocket.webp') }}" alt="">
                    <img class="ftc-gallery-code" src="{{ asset('karya-code-bubble.webp') }}" alt="">
                    <svg class="ftc-gallery-cubes" viewBox="0 0 120 100" aria-hidden="true"><defs><linearGradient id="gallery-cubes" x2=".5" y2="1"><stop stop-color="#c9f51c"/><stop offset="1" stop-color="#65bc14"/></linearGradient></defs><g stroke="white" stroke-width="3" stroke-linejoin="round"><path d="m40 18 23-12 26 13-24 15Z" fill="#9ee20c"/><path d="m40 18 25 16v29L40 47Z" fill="#9ee20c"/><path d="m65 34 24-15v29L65 63Z" fill="#9ee20c"/><path d="m6 60 23-12 26 13-24 15Z" fill="#a8e422"/><path d="m6 60 25 16v29L6 89Z" fill="#a8e422"/><path d="m31 76 24-15v29L31 105Z" fill="#a8e422"/><path d="m64 63 23-12 26 13-24 15Z" fill="#ffd52c"/><path d="m64 63 25 16v29L64 92Z" fill="#ffd52c"/><path d="m89 79 24-15v29L89 108Z" fill="#ffd52c"/></g></svg>
                    <img class="ftc-gallery-laptop" src="{{ asset('laptop-ornament-no-glow.webp') }}" alt="">
                </div>
                <div class="section-action"><a class="button button-blue" href="{{ url('/gallery') }}">Lihat Semua Dokumentasi <span aria-hidden="true">→</span></a></div>
            </div>
        </section>

        <section id="karya" class="projects" aria-labelledby="karya-title">
            <div class="ftc-flow-background ftc-karya-flow" style="background-image:url('{{ asset('karya-background-repaired.webp') }}')" aria-hidden="true"></div>
            <div class="projects-heading container">
                <h2 id="karya-title" class="sr-only">Karya-Karya Dari Peserta</h2>
            </div>
            <div class="ftc-karya-board container">
                <svg class="ftc-karya-ribbon" viewBox="0 0 1440 64" preserveAspectRatio="none" aria-hidden="true"><defs><linearGradient id="karya-ribbon-blue" x2="0" y2="1"><stop stop-color="#069dff"/><stop offset="1" stop-color="#0074ed"/></linearGradient><linearGradient id="karya-ribbon-lime"><stop stop-color="#d7ed00"/><stop offset=".45" stop-color="#ffd600"/><stop offset="1" stop-color="#bde300"/></linearGradient></defs><path d="M0 0 C180 36 440 42 720 42 C900 42 940 13 1080 11 S1340 8 1440 0 V64 H0Z" fill="white"/><path d="M0 3 C180 39 440 45 720 45 C900 45 940 16 1080 14 S1340 11 1440 3 V11 C1340 19 1220 21 1080 22 S900 53 720 53 C440 53 180 45 0 11Z" fill="url(#karya-ribbon-lime)"/><path d="M0 17 C180 49 440 57 720 57 C900 57 940 28 1080 26 S1340 25 1440 17 V64 H0Z" fill="url(#karya-ribbon-blue)"/></svg>
                <div class="ftc-karya-mobile-title" aria-hidden="true"><img src="{{ asset('konten-karya-brand.webp') }}" alt=""></div>
                <div class="ftc-karya-content"><img src="{{ asset('konten-karya-brand.webp') }}" alt="Karya peserta FTC Clevio" class="ftc-karya-background"></div>
                <img src="{{ asset('karya-karakter.webp') }}" alt="Dua kreator muda menggunakan laptop dan tablet" class="ftc-karya-character">
                <?php foreach ($featuredProjectIds as $cardIndex => $projectId): ?>
                    <?php
                        $project = $featuredProjects[$projectId];
                        $thumbnailSource = asset($project['thumbnail'] ?? 'ftc-shared-image.webp');
                    ?>
                    <a class="ftc-karya-card ftc-karya-card-{{ $cardIndex + 1 }}" href="{{ url('/projects/'.$projectId) }}" aria-label="Buka {{ $project['title'] }} — {{ $project['participants_display'] }} — {{ $project['school_display'] }}">
                        <span class="ftc-karya-card-shell"><span class="ftc-karya-card-surface"><span class="ftc-karya-card-media"><img src="{{ $thumbnailSource }}" alt="Thumbnail {{ $project['title'] }}"><span class="ftc-karya-card-category">{{ $project['level'] ?: 'Level belum dicantumkan' }}</span></span><span class="ftc-karya-card-data"><strong class="ftc-karya-card-title">{{ $project['title'] }}</strong><span class="ftc-karya-card-school">{{ $project['school_display'] }}</span><span class="ftc-karya-card-participants">Peserta: {{ $project['participants_display'] }}</span></span></span><?php if ($cardIndex === 0): ?><img class="ftc-karya-card-cubes" src="{{ asset('karya-cubes.webp') }}" alt=""><?php endif; ?> <?php if ($cardIndex === 3): ?><img class="ftc-karya-card-laptop" src="{{ asset('karya-laptop-repaired.webp') }}" alt=""><?php endif; ?></span>
                    </a>
                <?php endforeach; ?>
                <img src="{{ asset('karya-rocket.webp') }}" alt="" class="ftc-karya-rocket">
                <img src="{{ asset('karya-code-bubble.webp') }}" alt="" class="ftc-karya-code">
                <img src="{{ asset('karya-code-bubble.webp') }}" alt="" class="ftc-karya-code-left">
            </div>
                <div class="section-action"><a class="button button-blue" href="{{ url('/projects') }}">Lihat Semua Karya <span aria-hidden="true">→</span></a></div>
        </section>
    </main>

    <footer id="kontak" class="poster-footer ftc-site-footer">
        <img class="poster-footer-reference" src="{{ asset('bg-footer.webp') }}" data-parallax-ornament data-parallax-distance="6" alt="" aria-hidden="true">
        <div class="poster-footer-surface">
            <section class="poster-footer-brand">
                <a class="logo" href="#top" aria-label="Clevio — kembali ke Homepage"><img src="{{ asset('footer-clevio-logo.webp') }}" alt="Clevio Innovator Camp"></a>
            </section>
            <div class="poster-footer-grid">
                <section class="poster-footer-column">
                    <h3>Navigasi</h3>
                    <nav aria-label="Navigasi footer">
                        <a href="#tentang">Tentang</a><a href="#informasi">Timeline</a><a href="#galeri">Dokumentasi</a><a href="#karya">Karya Peserta</a>
                    </nav>
                </section>
                <section class="poster-footer-column">
                    <h3>Informasi</h3>
                    <a href="https://www.google.com/maps/search/?api=1&query=Bukit+Golf+Cibubur" target="_blank" rel="noreferrer">Lokasi</a>
                    <a href="https://clev.io/chat" target="_blank" rel="noreferrer">WhatsApp</a>
                    <a href="https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to=admin@clev.io" target="_blank" rel="noopener noreferrer">E-Mail</a>
                </section>
                <section class="poster-footer-column poster-footer-follow">
                    <h3>Ikuti Kami</h3>
                    <div class="poster-footer-social">
                        @foreach(['Instagram' => 'https://www.instagram.com/cleviocamp/', 'Facebook' => 'https://web.facebook.com/ClevioCamp/', 'TikTok' => 'https://www.tiktok.com/@clevio.camp', 'YouTube' => 'https://www.youtube.com/channel/UC3yrhO99ghiLjUfXnX5O1YA'] as $social => $socialUrl)
                            <a href="{{ $socialUrl }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social }} @cleviocamp" title="{{ $social }}">
                                <span class="ftc-social-icon" aria-hidden="true">
                                    @if($social === 'Instagram')<svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="18" cy="6" r="1.2" fill="currentColor"/></svg>
                                    @elseif($social === 'Facebook')<svg viewBox="0 0 24 24"><path d="M14 22v-9h3l.5-4H14V7c0-1 .4-2 2-2h2V1h-3c-4 0-6 2.5-6 6v2H6v4h3v9Z" fill="currentColor"/></svg>
                                    @elseif($social === 'TikTok')<svg viewBox="0 0 24 24"><path d="M14 2h4c0 3 2 5 5 5v4a11 11 0 0 1-5-2v7a7 7 0 1 1-7-7v4a3 3 0 1 0 3 3Z" fill="currentColor"/></svg>
                                    @else<svg viewBox="0 0 24 24"><rect x="1" y="4" width="22" height="16" rx="5" fill="currentColor"/><path d="m10 8 7 4-7 4Z" fill="white"/></svg>@endif
                                </span><span>@cleviocamp</span>
                            </a>
                        @endforeach
                    </div>
                    <p class="poster-footer-notice" data-social-notice role="status"></p>
                </section>
                <div class="poster-footer-art" aria-hidden="true">
                    <img src="{{ asset('karya-rocket.webp') }}" alt="">
                    <img src="{{ asset('ftc-hero-scene.webp') }}" alt="">
                    <span><svg viewBox="0 0 64 64"><path d="M14 12h36v30H14z" fill="#fff" stroke="#06368e" stroke-width="4"/><path d="m8 47 6-5h36l6 5-3 5H11z" fill="#7df218" stroke="#06368e" stroke-width="4" stroke-linejoin="round"/><path d="m27 23-6 5 6 5m10-10 6 5-6 5m-5-13-3 16" fill="none" stroke="#7d45e7" stroke-width="4" stroke-linecap="round"/></svg></span>
                </div>
            </div>
        </div>
        <p class="ftc-footer-copy">@Clevio Innovator Camp 2026</p>
        <div class="poster-footer-bottom"><a href="#top" aria-label="Kembali ke atas"><span aria-hidden="true">↑</span></a></div>
    </footer>
</div>

<div class="ftc-lightbox" data-lightbox hidden role="dialog" aria-modal="true" aria-label="Pratinjau foto">
    <button type="button" class="ftc-lightbox-close" data-lightbox-close aria-label="Tutup pratinjau">×</button>
    <img data-lightbox-image src="" alt="">
</div>
@endsection
