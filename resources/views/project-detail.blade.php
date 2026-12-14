@php
    $valid = is_array($project);
    $title = $valid ? $project['title'] : null;
    $hasGameplay = $valid && !empty($project['gameplay']);
    $hasVideo = $valid && !empty($project['video']);
    $backSchool = request()->query('school');
    $backUrl = url('/projects');
    if (is_string($backSchool) && preg_match('/^(?:all|[0-7])$/', $backSchool)) {
        $backUrl .= '?school='.rawurlencode($backSchool);
    }
    $relatedProjects = [];
    if ($valid) {
        $allProjects = \App\Support\ProjectCatalog::all();
        $projectIndex = array_search($project['id'], array_column($allProjects, 'id'), true);
        if ($projectIndex !== false && count($allProjects) > 1) {
            $totalProjects = count($allProjects);
            for ($offset = 1; $offset <= 2; $offset++) {
                $relatedProjects[] = $allProjects[($projectIndex + $offset) % $totalProjects];
            }
        }
    }
@endphp

@extends('layouts.app', ['title' => $title ? $title.' — Festival Technopreneur Clevio 2026' : 'Karya tidak ditemukan'])

@section('content')
@if (!$valid)
    <main class="ftc-detail-not-found">
        <div>
            <h1>Karya tidak ditemukan</h1>
            <p>Karya ini belum tersedia atau alamatnya tidak sesuai.</p>
            <a href="{{ $backUrl }}" class="ftc-detail-control">Kembali ke Semua Karya</a>
        </div>
    </main>
@else
    <div id="top" class="ftc-detail-page" data-project-detail data-game-enabled="{{ $hasGameplay ? 'true' : 'false' }}" data-initial-tab="{{ $hasGameplay ? 'game' : ($hasVideo ? 'video' : 'game') }}">
        <div class="ftc-detail-background" aria-hidden="true">
            <img class="ftc-detail-background-image" src="{{ asset('project-detail-mobile-background.webp') }}" alt="">
        </div>
        <main class="ftc-detail-main">
            <div class="ftc-detail-kicker">LEVEL: {{ $project['level'] ?: 'Level belum dicantumkan' }}</div>
            <h1>{{ $title }}</h1>
            <div class="ftc-detail-heading-row">
                <div class="ftc-detail-project-info">
                    <div class="ftc-detail-school"><strong>Sekolah:</strong> {{ $project['school_display'] }}</div>
                    <div class="ftc-detail-school"><strong>Peserta:</strong> {{ $project['participants_display'] }}</div>
                </div>
                @if ($hasGameplay)
                    <div class="ftc-detail-tabs ftc-detail-tabs-desktop" role="tablist" aria-label="Pilih konten karya">
                        @if ($hasGameplay)
                            <button type="button" id="detail-tab-game-desktop" role="tab" aria-controls="detail-media-panel" aria-selected="true" tabindex="0" data-detail-tab="game" class="ftc-detail-tab">Gameplay</button>
                        @endif
                        @if ($hasVideo && $hasGameplay)
                            <button type="button" id="detail-tab-video-desktop" role="tab" aria-controls="detail-media-panel" aria-selected="{{ $hasGameplay ? 'false' : 'true' }}" tabindex="{{ $hasGameplay ? '-1' : '0' }}" data-detail-tab="video" class="ftc-detail-tab">Video</button>
                        @endif
                    </div>
                @endif
            </div>

            <div id="detail-media-panel" class="ftc-detail-media-panel" role="region" aria-label="Media project" data-detail-panel>
                <div class="ftc-detail-mobile-info">
                    <div class="ftc-detail-kicker">LEVEL: {{ $project['level'] ?: 'Level belum dicantumkan' }}</div>
                    <h1>{{ $title }}</h1>
                    <div class="ftc-detail-school"><strong>Sekolah:</strong> {{ $project['school_display'] }}</div>
                    <div class="ftc-detail-school"><strong>Peserta:</strong> {{ $project['participants_display'] }}</div>
                </div>
                @if ($hasGameplay)
                    <div class="ftc-detail-tabs ftc-detail-tabs-mobile" role="tablist" aria-label="Pilih konten karya">
                        <button type="button" id="detail-tab-game-mobile" role="tab" aria-controls="detail-media-panel" aria-selected="true" tabindex="0" data-detail-tab="game" class="ftc-detail-tab">Gameplay</button>
                        @if ($hasVideo)
                            <button type="button" id="detail-tab-video-mobile" role="tab" aria-controls="detail-media-panel" aria-selected="false" tabindex="-1" data-detail-tab="video" class="ftc-detail-tab">Video</button>
                        @endif
                    </div>
                @endif
                <div class="ftc-playable-demo" data-game-panel @if ($hasVideo && !$hasGameplay) hidden @endif>
                    <div class="ftc-game-status-row">
                        <span>{{ $title }}</span>
                        <div role="status" aria-live="polite"><span>{{ $hasGameplay ? 'Gameplay tersedia' : 'Gameplay belum tersedia' }}</span></div>
                    </div>
                    <div class="ftc-game-shell" data-game-shell>
                        @if ($hasGameplay)
                            <iframe class="ftc-game-frame" title="Gameplay {{ $title }}" src="{{ asset($project['gameplay']) }}" sandbox="allow-scripts allow-same-origin allow-forms allow-pointer-lock"></iframe>
                            <div class="ftc-game-mobile-note" role="note">
                                <strong>Gameplay dimainkan di desktop</strong>
                                <span>Gunakan laptop atau komputer untuk memainkan game ini.</span>
                            </div>
                        @else
                            <div class="ftc-game-board" tabindex="0" role="group" aria-label="Gameplay untuk project ini belum tersedia" data-game-board>
                                <div class="ftc-game-overlay">
                                    <h2>Gameplay belum tersedia</h2>
                                    <p>Area gameplay untuk project ini belum tersedia.</p>
                                </div>
                            </div>
                        @endif
                        @if ($hasGameplay)
                            <div class="ftc-game-controls" data-game-controls>
                                <button type="button" class="ftc-game-fullscreen" data-game-fullscreen aria-label="Layar penuh gameplay" aria-pressed="false">Layar penuh</button>
                            </div>
                        @endif
                    </div>
                </div>
                @if ($hasVideo)
                    <div class="ftc-video-player" data-video-panel @if ($hasGameplay) hidden @endif>
                    <div class="ftc-video-shell" data-video-shell>
                        <h2 class="ftc-detail-sr" id="project-video-title">Video {{ $title }}</h2>
                        <div class="ftc-video-frame">
                    <video data-video tabindex="0" preload="metadata" playsinline aria-label="Video {{ $title }}. Spasi untuk putar atau jeda, F untuk layar penuh, M untuk suara.">
                        <source src="{{ route('media.gameplay', ['filename' => basename($project['video'])]) }}" type="video/{{ pathinfo($project['video'], PATHINFO_EXTENSION) }}">
                        Browser Anda tidak mendukung pemutar video.
                    </video>
                    <div class="ftc-video-controls" role="group" aria-label="Kontrol pemutar video">
                        <div class="ftc-video-control-row">
                            <button type="button" data-video-play aria-label="Putar video"></button>
                            <span data-video-time>0:00 / 0:00</span>
                            <span class="ftc-video-spacer"></span>
                            <button type="button" data-video-mute aria-label="Bisukan video"></button>
                            <button type="button" data-video-fullscreen aria-label="Layar penuh video"></button>
                        </div>
                        <input type="range" min="0" max="1" step="0.001" value="0" aria-label="Posisi video" data-video-seek>
                    </div>
                        </div>
                    </div>
                    <p class="ftc-detail-sr" data-video-notice role="status"></p>
                    </div>
                @endif
            </div>

            @if (count($relatedProjects))
                <section class="ftc-related-projects" aria-labelledby="related-projects-title">
                    <h2 id="related-projects-title">Lihat Karya Lainnya</h2>
                    <div class="ftc-related-grid">
                        @foreach ($relatedProjects as $relatedProject)
                            @php
                                $relatedUrl = url('/projects/'.$relatedProject['id']);
                                if (is_string($backSchool) && preg_match('/^(?:all|[0-7])$/', $backSchool)) {
                                    $relatedUrl .= '?school='.rawurlencode($backSchool);
                                }
                            @endphp
                            <a class="ftc-related-card" href="{{ $relatedUrl }}" aria-label="Buka {{ $relatedProject['title'] }}">
                                <span class="ftc-related-thumbnail">
                                    <img src="{{ asset($relatedProject['thumbnail'] ?? 'ftc-shared-image.webp') }}" alt="Thumbnail {{ $relatedProject['title'] }}">
                                </span>
                                <span class="ftc-related-content">
                                    <span class="ftc-related-level">{{ $relatedProject['level'] ?: 'Level belum dicantumkan' }}</span>
                                    <strong>{{ $relatedProject['title'] }}</strong>
                                    <span>{{ $relatedProject['school_display'] }}</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

            <img class="ftc-detail-mobile-ornament" src="{{ asset('karya-code-bubble.webp') }}" alt="" aria-hidden="true">
        </main>

        <div class="ftc-detail-page-end" aria-hidden="true"></div>
        <a class="ftc-detail-floating-home" href="{{ $backUrl }}" aria-label="Kembali ke Halaman Karya">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4 11 8-7 8 7v9H4z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M9 20v-6h6v6" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
        </a>
    </div>
@endif
@endsection
