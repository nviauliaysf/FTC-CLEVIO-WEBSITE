@extends('layouts.app', ['title' => 'Karya Kreatif — Festival Technopreneur Clevio 2026'])

@section('content')
@php
    $projects = \App\Support\ProjectCatalog::all();
    $schools = ['ASB', 'Weekly', 'Global Sevilla', 'Kinderfield', 'SMM SD', 'SMM SMP/A', 'Highscope KG', 'KLIS'];
    $requestedSchool = request()->query('school');
    $selectedSchool = is_string($requestedSchool)
        && ($requestedSchool === 'all' || in_array($requestedSchool, array_map('strval', array_keys($schools)), true))
        ? $requestedSchool
        : 'all';
@endphp
<div id="top" class="site-shell inner-page projects-page ftc-projects-page">
    <main>
        <section class="ftc-projects-page-hero" aria-labelledby="projects-title">
            <div class="ftc-projects-hero-art" aria-hidden="true">
                <img src="{{ asset('subpage-hero-bg.jpg') }}" alt="">
                <img src="{{ asset('subpage-hero-bg.jpg') }}" alt="">
                <img src="{{ asset('subpage-hero-bg.jpg') }}" alt="">
            </div>
            <div class="ftc-projects-hero-content">
                <img src="{{ asset('clevio-logo-upload.png') }}" alt="Clevio Innovator Camp" class="ftc-projects-clevio-logo">
                <h1 id="projects-title">Karya Kreatif</h1>
                <img src="{{ asset('ftc-2026-tema.png') }}" alt="Festival Technopreneur Clevio 2026 — Tema Integritas" class="ftc-projects-wordmark">
                <p class="sr-only">Jelajahi 66 karya peserta berdasarkan delapan kelompok sekolah.</p>
            </div>
        </section>

        <section class="ftc-all-projects" aria-label="Daftar karya peserta">
            <div class="ftc-projects-container">
                <div class="ftc-school-nav-origin" aria-hidden="true"></div>
                <nav class="ftc-school-nav" aria-label="Filter karya berdasarkan sekolah" role="tablist" data-school-nav>
                    <button type="button" role="tab" id="filter-school-all" aria-selected="{{ $selectedSchool === 'all' ? 'true' : 'false' }}" aria-controls="filtered-projects" tabindex="{{ $selectedSchool === 'all' ? '0' : '-1' }}" data-school-filter="all">Lihat Semua</button>
                    @foreach($schools as $schoolIndex => $schoolName)
                        <button type="button" role="tab" id="filter-school-{{ $schoolIndex }}" aria-selected="{{ $selectedSchool === (string) $schoolIndex ? 'true' : 'false' }}" aria-controls="filtered-projects" tabindex="{{ $selectedSchool === (string) $schoolIndex ? '0' : '-1' }}" data-school-filter="{{ $schoolIndex }}">{{ $schoolName }}</button>
                    @endforeach
                </nav>

                <div class="ftc-filtered-projects" id="filtered-projects" role="tabpanel" aria-labelledby="{{ $selectedSchool === 'all' ? 'filter-school-all' : 'filter-school-'.$selectedSchool }}" aria-busy="false" data-project-grid>
                    @foreach($projects as $index => $project)
                        @php
                            $colors = ['lime', 'yellow', 'cyan', 'purple'];
                            $color = $colors[$index % 4];
                            $projectId = 'school-'.($project['filter'] + 1).'-project-'.$project['number'];
                            $thumbnailClass = $project['thumbnail'] ? 'ftc-project-thumbnail' : '';
                            $thumbnailSource = $project['thumbnail'] ? asset($project['thumbnail']) : asset('ftc-shared-image.jpg');
                        @endphp
                        <article class="ftc-project-card {{ $color }}" data-school="{{ $project['filter'] }}" data-project-card @if($selectedSchool !== 'all' && (string) $project['filter'] !== $selectedSchool) hidden @endif>
                            <a class="ftc-project-card-link" href="{{ url('/projects/'.$projectId) }}">
                                <span class="sr-only">Buka detail {{ $project['title'] }} — {{ $project['school'] }}</span>
                            </a>
                            <div class="ftc-project-image">
                                <img class="{{ $thumbnailClass }}" src="{{ $thumbnailSource }}" alt="Thumbnail karya peserta — {{ $project['title'] }}">
                                @if ($project['level'])
                                    <span class="ftc-project-category">{{ $project['level'] }}</span>
                                @endif
                            </div>
                            <div class="ftc-project-content">
                                <h3>{{ $project['title'] }}</h3>
                                <span class="ftc-project-creator">{{ $project['school_display'] }}</span>
                                <span class="ftc-project-creator">Peserta: {{ $project['participants_display'] }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    <div class="ftc-projects-page-end" aria-hidden="true"></div>
    <button type="button" class="ftc-projects-floating-top" data-projects-top hidden aria-label="Kembali ke atas"><span aria-hidden="true">↑</span></button>
    <a class="ftc-projects-floating-home" href="{{ url('/') }}" aria-label="Kembali ke Homepage">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4 11 8-7 8 7v9H4z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M9 20v-6h6v6" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
    </a>
</div>
@endsection
