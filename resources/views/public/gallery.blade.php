@extends('layouts.app')

@section('title', 'Kegiatan & Galeri')
@section('meta_description', 'Jelajahi dokumentasi kegiatan, pembelajaran, proyek, dan kebersamaan siswa Firnas Tech School.')

@section('content')
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto grid max-w-7xl gap-5 px-5 py-16 sm:px-8 sm:py-20 lg:px-10 lg:py-24">
            <span class="text-[10px] font-extrabold tracking-[0.2em] text-[#0757df]">STUDENT MOMENTS</span>
            <h1 class="text-4xl font-bold tracking-[-0.05em] text-[#102d5c] sm:text-6xl">Ruang untuk bereksplorasi & bertumbuh.</h1>
            <p class="max-w-2xl text-base leading-8 text-[#52637e]">Cerita kegiatan dan pengalaman belajar siswa Firnas Tech School.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-12 sm:px-8 lg:px-10 lg:py-16">
        <div
            id="gallery-viewer-root"
            data-images="{{ json_encode($images, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) }}"
        ></div>
    </section>
@endsection
