@extends('layouts.app')

@section('title', 'Berita & Informasi')
@section('meta_description', 'Berita, kegiatan, karya, pengumuman, dan kabar terbaru dari Firnas Tech School.')

@section('content')
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto grid max-w-7xl gap-5 px-5 py-16 sm:px-8 sm:py-20 lg:px-10 lg:py-24">
            <span class="text-[10px] font-extrabold tracking-[0.2em] text-[#0757df]">NEWS & ACHIEVEMENTS</span>
            <h1 class="text-4xl font-bold tracking-[-0.05em] text-[#102d5c] sm:text-6xl">Cerita dari FIRNAS.</h1>
            <p class="max-w-2xl text-base leading-8 text-[#52637e]">Kabar kegiatan, karya, pengumuman, dan inspirasi dari komunitas sekolah.</p>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-8 px-5 py-12 sm:px-8 lg:px-10 lg:py-16">
        @if ($posts->isNotEmpty())
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <article class="overflow-hidden rounded-[26px] border border-[#e1e9f2] bg-white">
                        <a href="{{ route('news.show', $post->slug) }}" class="group block">
                            @if ($post->thumbnail)
                                @php
                                    $thumbnailUrl = filter_var($post->thumbnail, FILTER_VALIDATE_URL)
                                        ? $post->thumbnail
                                        : \Illuminate\Support\Facades\Storage::disk('public')->url($post->thumbnail);
                                @endphp
                                <img src="{{ $thumbnailUrl }}" alt="{{ $post->title }}" loading="lazy" class="aspect-[16/10] w-full bg-slate-100 object-contain">
                            @else
                                <div class="grid aspect-[16/10] place-items-center bg-[#0b3479] text-lime-300">
                                    <img src="{{ asset('images/firnas-emblem.png') }}" alt="" class="size-16 object-contain brightness-0 invert">
                                </div>
                            @endif
                            <div class="grid gap-3 p-5">
                                <span class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#0757df]">{{ $post->category }} · {{ ($post->published_at ?? $post->created_at)->translatedFormat('d M Y') }}</span>
                                <h2 class="text-xl font-bold leading-snug tracking-tight text-[#102d5c] group-hover:underline decoration-[#9be52a] decoration-2 underline-offset-4">{{ $post->title }}</h2>
                                <p class="line-clamp-3 text-sm leading-6 text-[#52637e]">{{ \Illuminate\Support\Str::limit(strip_tags($post->content), 160) }}</p>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
            <nav aria-label="Navigasi halaman berita" class="pt-3">
                {{ $posts->links() }}
            </nav>
        @else
            <div class="grid min-h-56 place-items-center rounded-[26px] border border-dashed border-[#dce5f0] bg-white px-6 text-center">
                <div class="grid max-w-md justify-items-center gap-3">
                    <span class="grid size-12 place-items-center rounded-2xl bg-[#e8f4ff] text-xl text-[#0757df]" aria-hidden="true">✳</span>
                    <h2 class="text-lg font-bold text-[#102d5c]">Belum ada berita untuk ditampilkan</h2>
                    <p class="text-sm leading-6 text-[#52637e]">Kunjungi kembali untuk membaca kabar dan kegiatan terbaru dari sekolah.</p>
                </div>
            </div>
        @endif
    </section>
@endsection
