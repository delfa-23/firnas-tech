@extends('layouts.app')

@section('title', 'Profil & Kurikulum')
@section('meta_description', 'Pelajari sejarah, visi, misi, kurikulum, dan program Preschool, SD, SMP, serta SMA di Firnas Tech School.')

@section('content')
    <section class="relative overflow-hidden border-b border-slate-200 bg-white">
        <div class="absolute -right-32 -top-32 size-96 rounded-full bg-[#0757df]/10 blur-3xl"></div>
        <div class="relative mx-auto grid max-w-7xl gap-5 px-5 py-16 sm:px-8 sm:py-20 lg:px-10 lg:py-24">
            <span class="text-[10px] font-extrabold tracking-[0.2em] text-[#0757df]">ABOUT FIRNAS</span>
            <h1 class="max-w-4xl text-4xl font-bold leading-tight tracking-[-0.05em] text-[#102d5c] sm:text-6xl">Setiap anak punya potensi. Kami hadir untuk mengembangkannya.</h1>
            <p class="max-w-2xl text-base leading-8 text-[#52637e]">Kenali perjalanan, arah pendidikan, kurikulum, dan program belajar FIRNAS TECH SCHOOL.</p>
        </div>
    </section>

    <section id="tentang" class="mx-auto grid max-w-7xl gap-10 px-5 py-16 sm:px-8 lg:grid-cols-[0.7fr_1.3fr] lg:px-10 lg:py-24">
        <div class="grid content-start gap-4">
            <span class="text-[10px] font-extrabold tracking-[0.19em] text-[#0757df]">OUR STORY</span>
            <h2 class="text-3xl font-bold tracking-[-0.04em] text-[#102d5c] sm:text-4xl">Tentang & Sejarah Sekolah</h2>
        </div>
        <div class="grid gap-5">
            @if ($schoolProfile?->about)
                <p class="whitespace-pre-line text-base leading-8 text-[#52637e]">{{ $schoolProfile->about }}</p>
            @else
                <p class="text-base leading-8 text-[#52637e]">Firnas Tech School merupakan lembaga pendidikan yang berkomitmen menghadirkan pengalaman belajar yang menyenangkan, bermakna, dan relevan dengan kebutuhan perkembangan anak.</p>
                <p class="text-base leading-8 text-[#52637e]">Kami percaya setiap anak memiliki potensi, karakter, dan cara belajar yang berbeda. Karena itu, pendekatan personal melalui kelas berukuran kecil menjadi bagian penting agar setiap anak mendapatkan perhatian dan pendampingan yang optimal.</p>
            @endif
            <div class="flex flex-wrap gap-2 pt-2">
                @foreach (['Personal Attention', 'Experiential Learning', 'Project-Based Learning', 'Life Skills Development'] as $value)
                    <span class="rounded-r-xl border border-l-4 border-l-[#9be52a] border-y-[#e3ebf5] border-r-[#e3ebf5] bg-[#f7f9fc] px-4 py-3 text-xs font-bold text-[#344866]">{{ $value }}</span>
                @endforeach
            </div>
        </div>
    </section>

    <section id="visi-misi" class="bg-[#f3f7fc]">
        <div class="mx-auto grid max-w-7xl gap-8 px-5 py-14 sm:px-8 lg:grid-cols-[0.8fr_1.2fr] lg:items-center lg:px-10 lg:py-20">
            <div class="grid gap-4">
                <span class="text-[10px] font-extrabold tracking-[0.19em] text-[#0757df]">OUR DIRECTION</span>
                <h2 class="max-w-md text-3xl font-bold leading-tight tracking-[-0.04em] text-[#102d5c] sm:text-4xl">Belajar hari ini, siap menghadapi dunia esok.</h2>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <article class="grid content-start gap-4 rounded-[26px] border border-[#e1e9f2] bg-white p-6 sm:p-8">
                    <span class="text-[10px] font-extrabold tracking-[0.18em] text-[#0757df]">OUR VISION</span>
                    <p class="whitespace-pre-line text-lg font-semibold leading-8 text-[#102d5c]">{{ $schoolProfile?->vision ?: 'Raising global learners with faith, character, and technology.' }}</p>
                </article>
                <article class="grid content-start gap-4 rounded-[26px] bg-[#0b3479] p-6 text-white sm:p-8">
                    <span class="text-[10px] font-extrabold tracking-[0.18em] text-lime-300">OUR MISSION</span>
                    <p class="whitespace-pre-line text-lg font-semibold leading-8">{{ $schoolProfile?->mission ?: 'Building faith-driven, tech-savvy learners with strong character to thrive in a global society.' }}</p>
                </article>
            </div>
        </div>
    </section>

    <section id="kurikulum" class="mx-auto grid max-w-7xl gap-8 px-5 py-16 sm:px-8 lg:px-10 lg:py-24">
        <div class="grid max-w-3xl gap-4">
            <span class="text-[10px] font-extrabold tracking-[0.19em] text-[#0757df]">HOW WE LEARN</span>
            <h2 class="text-3xl font-bold tracking-[-0.04em] text-[#102d5c] sm:text-4xl">Kurikulum yang bermakna</h2>
            @if ($schoolProfile?->curriculum)
                <p class="whitespace-pre-line text-base leading-8 text-[#52637e]">{{ $schoolProfile->curriculum }}</p>
            @else
                <p class="text-base leading-8 text-[#52637e]">Pembelajaran dirancang agar anak belajar melalui pengalaman dan proyek, bereksplorasi dengan teknologi, serta mengembangkan karakter dan kecakapan hidup.</p>
            @endif
        </div>
        <div class="grid gap-4 md:grid-cols-3">
            @foreach ([
                ['number' => '01', 'title' => 'Project-Based Learning', 'description' => 'Belajar melalui pengalaman dan proyek yang menumbuhkan kreativitas serta rasa percaya diri.'],
                ['number' => '02', 'title' => 'Eksplorasi Teknologi', 'description' => 'Mengenali keterampilan dan wawasan yang relevan dengan perkembangan masa depan.'],
                ['number' => '03', 'title' => 'Karakter & Life Skills', 'description' => 'Membangun kemandirian, karakter, dan kemampuan menghadapi tantangan.'],
            ] as $feature)
                <article class="grid content-start gap-8 rounded-[26px] border border-[#e1e9f2] bg-white p-6 sm:p-8">
                    <span class="grid size-10 place-items-center rounded-full bg-lime-300 text-xs font-extrabold text-[#102d5c]">{{ $feature['number'] }}</span>
                    <div class="grid gap-3">
                        <h3 class="text-xl font-bold text-[#102d5c]">{{ $feature['title'] }}</h3>
                        <p class="text-sm leading-7 text-[#52637e]">{{ $feature['description'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section id="program" class="bg-[#071e4b] text-white">
        <div class="mx-auto grid max-w-7xl gap-8 px-5 py-16 sm:px-8 lg:px-10 lg:py-24">
            <div class="grid gap-4">
                <span class="text-[10px] font-extrabold tracking-[0.19em] text-lime-300">LEARNING PATHWAYS</span>
                <h2 class="text-3xl font-bold tracking-[-0.04em] sm:text-4xl">Program Pendidikan</h2>
                <p class="max-w-xl text-sm leading-7 text-blue-100/80">Pendampingan belajar sesuai tahap tumbuh kembang dan kebutuhan setiap jenjang.</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($programs as $level => $program)
                    <article class="grid min-h-56 content-between gap-8 rounded-[26px] border border-white/10 bg-white/[0.05] p-6 transition hover:border-lime-300/60 hover:bg-white/[0.08]">
                        <span class="text-[10px] font-extrabold tracking-[0.18em] text-lime-300">{{ $program['label'] ?? 'PROGRAM PENDIDIKAN' }}</span>
                        <div class="grid gap-3">
                            <h3 class="text-2xl font-bold tracking-tight">{{ $program['name'] ?? 'Program Pendidikan' }}</h3>
                            <p class="text-sm leading-6 text-blue-100/80">{{ $program['description'] ?? '' }}</p>
                            <a href="{{ route('registrations.create', ['jenjang' => $level === 'preschool' ? 'Preschool' : strtoupper($level)]) }}" class="mt-2 inline-flex w-fit items-center gap-2 text-sm font-bold text-lime-300 hover:text-lime-200">
                                Daftar jenjang ini <span aria-hidden="true">↗</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
            <a href="{{ route('spmb') }}" class="inline-flex w-fit items-center gap-2 rounded-full bg-lime-300 px-5 py-3 text-sm font-extrabold text-[#102d5c] hover:bg-lime-200">Tanya tentang program <span aria-hidden="true">↗</span></a>
        </div>
    </section>
@endsection
