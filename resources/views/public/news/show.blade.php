@extends('layouts.app')

@section('title', $post->title)
@section('meta_description', $seoDescription)
@section('og_type', 'article')
@section('og_title', $post->title)
@section('canonical', route('news.show', $post->slug))
@if ($thumbnailUrl)
    @section('og_image', $thumbnailUrl)
@endif

@section('content')
    <article class="mx-auto grid max-w-4xl gap-8 px-5 py-12 sm:px-8 sm:py-16 lg:px-10 lg:py-20">
        <a href="{{ route('news.index') }}" class="inline-flex w-fit items-center gap-2 text-sm font-semibold text-[#52637e] hover:text-[#0757df]">
            <span aria-hidden="true">←</span> Kembali ke berita
        </a>
        <header class="grid gap-5">
            <span class="w-fit rounded-full border border-[#dce5f0] bg-[#f7f9fc] px-4 py-2 text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#0757df]">{{ $post->category }} · {{ ($post->published_at ?? $post->created_at)->translatedFormat('d M Y') }}</span>
            <h1 class="text-4xl font-bold leading-tight tracking-[-0.05em] text-[#102d5c] sm:text-6xl">{{ $post->title }}</h1>
            <p class="text-sm text-[#52637e]">Firnas Tech School</p>
        </header>
        @if ($thumbnailUrl)
            <img src="{{ $thumbnailUrl }}" alt="{{ $post->title }}" class="max-h-[34rem] w-full rounded-3xl bg-slate-100 object-contain">
        @endif
        <div class="whitespace-pre-line text-base leading-8 text-[#344866] sm:text-lg sm:leading-9">{{ $post->content }}</div>
        <a href="{{ route('news.index') }}" class="inline-flex w-fit items-center gap-2 text-sm font-bold text-[#102d5c] underline decoration-[#9be52a] decoration-2 underline-offset-4">Lihat berita lainnya <span aria-hidden="true">↗</span></a>
    </article>
@endsection
