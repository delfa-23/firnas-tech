@extends('layouts.app')

@section('title', 'Beranda')
@section('meta_description', 'Kenali Firnas Tech School: program Preschool, SD, SMP, dan SMA yang menumbuhkan iman, karakter, rasa ingin tahu, dan kesiapan masa depan.')

@section('content')
    <section id="beranda" class="hero-section relative isolate overflow-hidden text-white">
        <div class="hero-orbits pointer-events-none absolute -right-36 -top-32 size-[52rem] rounded-full opacity-70"></div>
        <div class="relative mx-auto grid max-w-[1440px] gap-12 px-5 pb-16 pt-16 sm:px-8 sm:pb-20 lg:grid-cols-2 lg:items-center lg:gap-0 lg:px-12 lg:pb-[88px] lg:pt-[110px] xl:gap-12">
            <div class="relative z-10 grid justify-items-start gap-7">
                <p class="inline-flex items-center gap-2 text-[11px] font-extrabold tracking-[0.17em] text-lime-300 sm:text-sm">
                    <span class="size-3 rounded-full bg-lime-400 shadow-[0_0_16px_rgba(155,229,42,0.7)]"></span>
                    PUSAT INFORMASI RESMI SEKOLAH
                </p>
                <div class="grid gap-5">
                    <h1 class="max-w-[570px] text-[2.8rem] font-bold leading-[1.03] tracking-[-0.045em] sm:text-6xl lg:text-5xl xl:text-[3.55rem] 2xl:text-[4.2rem]">
                        <span class="block">Masa depan</span>
                        <span class="block">dimulai</span>
                        <span class="block">dari <span class="text-[#9be52a]">rasa ingin tahu.</span></span>
                    </h1>
                    <p class="max-w-[570px] text-base leading-8 text-blue-50/90 sm:text-lg">
                        Kenali FIRNAS TECH SCHOOL melalui informasi program pendidikan, kegiatan, fasilitas, dan penerimaan peserta didik baru dalam satu pusat informasi digital.
                    </p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('profile') }}#program" class="inline-flex items-center gap-3 rounded-full bg-[#9be52a] px-6 py-4 text-sm font-extrabold text-[#102d5c] shadow-lg shadow-blue-950/20 transition hover:bg-[#b2f457]">
                        Jelajahi Program <span aria-hidden="true">↗</span>
                    </a>
                    <a href="{{ route('profile') }}#tentang" class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/[0.04] px-6 py-4 text-sm font-bold text-white transition hover:bg-white/10">
                        Tentang Sekolah
                    </a>
                </div>
            </div>

            <div class="relative mx-auto grid aspect-square w-full max-w-[540px] place-items-center">
                <div class="hero-orbits absolute inset-0 rounded-full"></div>
                <div class="absolute size-[90%] rounded-full bg-gradient-to-br from-[#0757df]/55 via-[#116cc8]/45 to-[#9be52a]/25 blur-sm"></div>
                <div class="absolute size-[76%] rounded-full border border-white/10 bg-[#1264b1]/30"></div>
                <div class="absolute size-[58%] rounded-full border border-white/10 bg-[#1a8bc1]/50"></div>
                <div class="relative z-10 grid size-[44%] place-items-center overflow-hidden rounded-full bg-gradient-to-br from-[#34b8d5] via-[#14b8bd] to-[#a5dc36] shadow-[0_20px_100px_rgba(5,20,66,0.35)]">
                    <img
                        src="{{ asset('images/firnas-emblem.png') }}"
                        alt="Emblem FIRNAS Tech School"
                        width="275"
                        height="270"
                        class="size-[58%] object-contain brightness-0 invert"
                    >
                </div>
                <span class="absolute left-[12%] top-[29%] size-3 rounded-full bg-lime-300 shadow-[0_0_18px_rgba(155,229,42,.9)]"></span>
                <span class="absolute right-[8%] top-[41%] size-2 rounded-full bg-sky-300"></span>
                <span class="absolute bottom-[18%] right-[22%] size-2 rounded-full bg-white/80"></span>

                <div class="absolute left-0 top-[20%] z-20 max-w-[220px] rounded-[26px] bg-white px-6 py-5 text-[#102d5c] shadow-[0_18px_55px_rgba(4,17,51,.24)] sm:left-[2%] sm:px-7">
                    <strong class="block text-sm font-extrabold sm:text-base">Pendidikan & Karakter</strong>
                    <span class="mt-2 block text-xs font-semibold text-slate-500 sm:text-sm">Belajar · Bertumbuh · Berkarya</span>
                </div>
                <div class="absolute bottom-[9%] right-0 z-20 max-w-[220px] rounded-[26px] bg-white px-6 py-5 text-[#102d5c] shadow-[0_18px_55px_rgba(4,17,51,.24)] sm:right-[1%] sm:px-7">
                    <strong class="block text-sm font-extrabold sm:text-base">Informasi Terpadu</strong>
                    <span class="mt-2 block text-xs font-semibold text-slate-500 sm:text-sm">Program · Kegiatan · PPDB</span>
                </div>
            </div>
        </div>
    </section>

    <section aria-label="Keunggulan Firnas Tech School" class="relative z-10 -mt-8 border-b border-slate-100 bg-white">
        <div class="mx-auto grid max-w-[1440px] gap-4 px-5 py-8 sm:grid-cols-3 sm:px-8 lg:px-12 lg:py-10">
            <article class="grid gap-2 rounded-[24px] bg-white px-6 py-5 shadow-[0_12px_42px_rgba(16,45,92,0.12)]">
                <strong class="text-base font-extrabold text-[#176d9c]">Small Class</strong>
                <p class="text-sm leading-6 text-slate-500">Pendampingan belajar yang lebih personal.</p>
            </article>
            <article class="grid gap-2 rounded-[24px] bg-white px-6 py-5 shadow-[0_12px_42px_rgba(16,45,92,0.12)]">
                <strong class="text-base font-extrabold text-[#176d9c]">Project-Based</strong>
                <p class="text-sm leading-6 text-slate-500">Belajar melalui pengalaman dan proyek.</p>
            </article>
            <article class="grid gap-2 rounded-[24px] bg-white px-6 py-5 shadow-[0_12px_42px_rgba(16,45,92,0.12)]">
                <strong class="text-base font-extrabold text-[#176d9c]">Future-Ready</strong>
                <p class="text-sm leading-6 text-slate-500">Karakter, kreativitas, dan keterampilan hidup.</p>
            </article>
        </div>
    </section>

    <section id="tentang" class="mx-auto grid max-w-[1440px] gap-10 px-5 py-16 sm:px-8 lg:grid-cols-2 lg:items-center lg:gap-16 lg:px-12 lg:py-24">
        <figure class="group relative overflow-hidden rounded-[30px] bg-slate-200">
            <img src="{{ asset('images/firnas-campus.jpg') }}" alt="Tampak depan gedung sekolah FIRNAS Tech School" width="1448" height="1086" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-700 group-hover:scale-[1.02]">
            <figcaption class="absolute bottom-5 left-5 rounded-full bg-[#071e4b]/90 px-4 py-2 text-[10px] font-extrabold tracking-[0.15em] text-white backdrop-blur sm:bottom-7 sm:left-7">FIRNAS TECH SCHOOL · CAMPUS</figcaption>
        </figure>
        <div class="grid gap-5">
            <span class="text-[10px] font-extrabold tracking-[0.2em] text-[#0757df]">ABOUT THE SCHOOL</span>
            <h2 class="max-w-xl text-3xl font-bold leading-tight tracking-[-0.04em] text-[#102d5c] sm:text-4xl">Setiap Anak Punya Potensi. Kami Hadir untuk Mengembangkannya.</h2>
            @if ($schoolProfile?->about)
                <p class="whitespace-pre-line text-sm leading-7 text-[#52637e] sm:text-base sm:leading-8">{{ $schoolProfile->about }}</p>
            @else
                <p class="text-sm leading-7 text-[#52637e] sm:text-base sm:leading-8">Firnas Tech School merupakan lembaga pendidikan yang berkomitmen menghadirkan pengalaman belajar yang menyenangkan, bermakna, dan relevan dengan kebutuhan perkembangan anak.</p>
                <p class="text-sm leading-7 text-[#52637e] sm:text-base sm:leading-8">Kami percaya setiap anak memiliki potensi, karakter, dan cara belajar yang berbeda. Karena itu, pendekatan personal melalui kelas berukuran kecil menjadi bagian penting agar setiap anak mendapatkan perhatian dan pendampingan yang optimal.</p>
            @endif
            <div class="flex flex-wrap gap-2 pt-1">
                @foreach (['Personal Attention', 'Experiential Learning', 'Project-Based Learning', 'Life Skills Development'] as $value)
                    <span class="rounded-r-xl border border-l-4 border-l-[#9be52a] border-y-[#e3ebf5] border-r-[#e3ebf5] bg-[#f7f9fc] px-4 py-3 text-xs font-bold text-[#344866]">{{ $value }}</span>
                @endforeach
            </div>
        </div>
    </section>

    <section id="visi-misi" class="bg-[#f3f7fc]">
        <div class="mx-auto grid max-w-[1440px] gap-8 px-5 py-16 sm:px-8 lg:grid-cols-[0.8fr_1.2fr] lg:items-center lg:px-12 lg:py-20">
            <div class="grid gap-4">
                <span class="text-[10px] font-extrabold tracking-[0.2em] text-[#0757df]">OUR DIRECTION</span>
                <h2 class="max-w-md text-3xl font-bold leading-tight tracking-[-0.04em] text-[#102d5c] sm:text-4xl">Belajar Hari Ini, Siap Menghadapi Dunia Esok.</h2>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <article class="grid content-start gap-4 rounded-[26px] border border-[#e1e9f2] bg-white p-6 sm:p-8">
                    <span class="text-[10px] font-extrabold tracking-[0.18em] text-[#0757df]">OUR VISION</span>
                    <p class="text-base font-semibold leading-8 text-[#102d5c]">“{{ $schoolProfile?->vision ?: 'Raising global learners with faith, character, and technology.' }}”</p>
                </article>
                <article class="grid content-start gap-4 rounded-[26px] bg-[#0b3479] p-6 text-white sm:p-8">
                    <span class="text-[10px] font-extrabold tracking-[0.18em] text-lime-300">OUR MISSION</span>
                    <p class="text-base font-semibold leading-8">“{{ $schoolProfile?->mission ?: 'Building faith-driven, tech-savvy learners with strong character to thrive in a global society.' }}”</p>
                </article>
            </div>
        </div>
    </section>

    <section id="program" class="mx-auto grid max-w-[1440px] gap-8 px-5 py-16 sm:px-8 lg:px-12 lg:py-24">
        <div class="grid gap-4">
            <span class="text-[10px] font-extrabold tracking-[0.2em] text-[#0757df]">LEARNING PATHWAYS</span>
            <h2 class="text-3xl font-bold tracking-[-0.04em] text-[#102d5c] sm:text-4xl">Program Pendidikan</h2>
            <p class="max-w-xl text-sm leading-7 text-[#52637e] sm:text-base">Pendampingan belajar sesuai tahap tumbuh kembang dan kebutuhan setiap jenjang.</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($programs as $level => $program)
                <article class="group grid min-h-56 content-between gap-8 rounded-[26px] border border-[#dce5f0] bg-white p-6 transition hover:-translate-y-1 hover:border-[#9be52a] hover:shadow-xl hover:shadow-[#102d5c]/10">
                    <span class="text-[10px] font-extrabold tracking-[0.18em] text-[#52637e]">{{ $program['label'] ?? 'PROGRAM PENDIDIKAN' }}</span>
                    <div class="grid gap-3">
                        <h3 class="text-2xl font-bold tracking-tight text-[#102d5c]">{{ $program['name'] ?? 'Program Pendidikan' }}</h3>
                        <p class="text-sm leading-6 text-[#52637e]">{{ $program['description'] ?? '' }}</p>
                        <a href="{{ route('registrations.create', ['jenjang' => $level === 'preschool' ? 'Preschool' : strtoupper($level)]) }}" class="mt-2 inline-flex w-fit items-center gap-2 text-sm font-bold text-[#0757df] hover:text-[#0648bb]">
                            Daftar jenjang ini <span aria-hidden="true">↗</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto grid max-w-[1440px] gap-8 px-5 py-16 sm:px-8 lg:px-12 lg:py-20">
            <div class="grid gap-4">
                <span class="text-[10px] font-extrabold tracking-[0.2em] text-[#0757df]">LIFE AT FIRNAS</span>
                <h2 class="text-3xl font-bold tracking-[-0.04em] text-[#102d5c] sm:text-4xl">Ruang untuk Bereksplorasi & Bertumbuh.</h2>
                <p class="max-w-xl text-sm leading-7 text-[#52637e] sm:text-base">Pengalaman belajar melalui proyek, eksplorasi, dan pengembangan keterampilan hidup.</p>
            </div>
            <div class="grid gap-4 md:grid-cols-[1.3fr_1fr_1fr]">
                @foreach ([
                    ['icon' => '✳︎', 'label' => 'EXPLORE · CREATE · SHARE', 'title' => 'Project-Based Learning', 'description' => 'Belajar melalui pengalaman dan proyek yang membantu anak mengembangkan kreativitas serta rasa percaya diri.', 'card_class' => 'bg-gradient-to-br from-[#11689f] to-[#0784bd]', 'icon_class' => 'text-white', 'label_class' => 'text-white/85', 'title_class' => 'text-white', 'description_class' => 'text-white/90'],
                    ['icon' => '⌘', 'label' => 'DISCOVER', 'title' => 'Eksplorasi Teknologi', 'description' => 'Mengenali keterampilan dan wawasan yang relevan dengan perkembangan masa depan.', 'card_class' => 'bg-gradient-to-br from-[#def1c9] to-[#a8d877]', 'icon_class' => 'text-[#102d5c]', 'label_class' => 'text-[#435a62]', 'title_class' => 'text-[#102d5c]', 'description_class' => 'text-[#435a62]'],
                    ['icon' => '◎', 'label' => 'GROW TOGETHER', 'title' => 'Karakter & Life Skills', 'description' => 'Membangun kemandirian, karakter, dan kemampuan menghadapi tantangan.', 'card_class' => 'bg-gradient-to-br from-[#e0f2f8] to-[#b7dfea]', 'icon_class' => 'text-[#102d5c]', 'label_class' => 'text-[#435a62]', 'title_class' => 'text-[#102d5c]', 'description_class' => 'text-[#435a62]'],
                ] as $feature)
                    <article class="grid min-h-[310px] content-between gap-6 rounded-[26px] p-6 sm:p-8 {{ $feature['card_class'] }}">
                        <span class="grid size-8 place-items-center text-2xl {{ $feature['icon_class'] }}" aria-hidden="true">{{ $feature['icon'] }}</span>
                        <span class="text-[10px] font-extrabold tracking-[0.17em] {{ $feature['label_class'] }}">{{ $feature['label'] }}</span>
                        <div class="grid gap-2">
                            <h3 class="text-xl font-bold {{ $feature['title_class'] }}">{{ $feature['title'] }}</h3>
                            <p class="text-sm leading-7 {{ $feature['description_class'] }}">{{ $feature['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="kegiatan" class="mx-auto grid max-w-[1440px] gap-8 px-5 py-16 sm:px-8 lg:px-12 lg:py-24">
        <div class="grid gap-4 sm:grid-cols-[1fr_auto] sm:items-end">
            <div class="grid gap-3">
                <span class="text-[10px] font-extrabold tracking-[0.2em] text-[#0757df]">STUDENT MOMENTS</span>
                <h2 class="text-3xl font-bold tracking-[-0.04em] text-[#102d5c] sm:text-4xl">Galeri Kegiatan Siswa</h2>
                <p class="max-w-xl text-sm leading-7 text-[#52637e] sm:text-base">Cuplikan visual aktivitas belajar, eksplorasi teknologi, dan kolaborasi siswa.</p>
                @if ($recentGallery->contains('is_example', true))
                    <p class="text-xs font-medium text-[#74839a]">Foto ilustrasi sementara · bukan dokumentasi resmi FIRNAS</p>
                @endif
            </div>
            <a href="{{ route('gallery') }}" class="inline-flex w-fit items-center gap-2 text-sm font-bold text-[#102d5c] hover:text-[#0757df]">Lihat semua kegiatan <span aria-hidden="true">↗</span></a>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($recentGallery as $image)
                <a href="{{ route('gallery') }}" class="group relative aspect-[4/3] overflow-hidden rounded-[24px] bg-slate-200">
                    <img src="{{ $image['src'] }}" alt="{{ $image['caption'] ?: $image['title'] }}" loading="lazy" class="size-full object-contain">
                    <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#071e4b]/90 via-[#071e4b]/35 to-transparent p-5 pt-14 text-sm font-bold text-white">{{ $image['title'] }}</span>
                </a>
            @endforeach
        </div>
    </section>

    <section id="berita" class="bg-[#f3f7fc]">
        <div class="mx-auto grid max-w-[1440px] gap-8 px-5 py-16 sm:px-8 lg:px-12 lg:py-24">
            <div class="grid gap-4 sm:grid-cols-[1fr_auto] sm:items-end">
                <div class="grid gap-3">
                    <span class="text-[10px] font-extrabold tracking-[0.2em] text-[#0757df]">NEWS & ACHIEVEMENTS</span>
                    <h2 class="text-3xl font-bold tracking-[-0.04em] text-[#102d5c] sm:text-4xl">Cerita, Kegiatan & Inspirasi Siswa</h2>
                    <p class="max-w-xl text-sm leading-7 text-[#52637e] sm:text-base">Ruang publikasi untuk kabar kegiatan, karya, pengumuman, dan prestasi siswa FIRNAS.</p>
                    @if ($recentPosts->contains('is_example', true))
                        <p class="text-xs font-medium text-[#74839a]">Contoh tampilan artikel · isi menunggu materi resmi sekolah</p>
                    @endif
                </div>
                <a href="{{ route('news.index') }}" class="inline-flex w-fit items-center gap-2 text-sm font-bold text-[#102d5c] hover:text-[#0757df]">Semua berita <span aria-hidden="true">↗</span></a>
            </div>
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($recentPosts as $post)
                    <article class="overflow-hidden rounded-[26px] border border-[#e1e9f2] bg-white">
                        <a href="{{ $post['slug'] ? route('news.show', $post['slug']) : route('news.index') }}" class="group block">
                            @if ($post['thumbnail_url'])
                                <img src="{{ $post['thumbnail_url'] }}" alt="{{ $post['is_example'] ? 'Foto ilustrasi: '.$post['title'] : $post['title'] }}" loading="lazy" class="aspect-[16/10] w-full bg-slate-100 object-contain">
                            @else
                                <div class="grid aspect-[16/10] place-items-center bg-[#0b3479] text-lime-300">
                                    <img src="{{ asset('images/firnas-emblem.png') }}" alt="" class="size-16 object-contain brightness-0 invert">
                                </div>
                            @endif
                            <div class="grid gap-3 p-5">
                                <span class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#0757df]">{{ $post['category'] }} · {{ $post['published_label'] }}</span>
                                <h3 class="text-xl font-bold leading-snug tracking-tight text-[#102d5c] group-hover:underline decoration-[#9be52a] decoration-2 underline-offset-4">{{ $post['title'] }}</h3>
                                <p class="line-clamp-2 text-sm leading-6 text-[#52637e]">{{ \Illuminate\Support\Str::limit(strip_tags($post['content']), 130) }}</p>
                                @if ($post['is_example'])
                                    <span class="text-xs font-semibold text-[#74839a]">Konten contoh — belum dipublikasikan</span>
                                @endif
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="ppdb" class="mx-auto max-w-[1440px] px-5 py-14 sm:px-8 lg:px-12 lg:py-20">
        <div class="relative overflow-hidden rounded-[30px] bg-[#0b3479] px-6 py-10 text-white sm:px-10 sm:py-14 lg:px-16">
            <div class="pointer-events-none absolute -right-16 -top-48 size-[34rem] rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -right-4 -top-36 size-[28rem] rounded-full border border-white/10"></div>
            <div class="relative grid gap-8 md:grid-cols-[1fr_auto] md:items-center">
                <div class="grid max-w-2xl gap-4">
                    <span class="text-[10px] font-extrabold tracking-[0.2em] text-lime-300">PENERIMAAN PESERTA DIDIK BARU</span>
                    <h2 class="text-3xl font-bold leading-tight tracking-[-0.04em] sm:text-4xl">Langkah awal menuju perjalanan belajar berikutnya.</h2>
                    <p class="text-sm leading-7 text-blue-50/90">Ingin mengetahui program dan proses pendaftaran Pre-School, SD, SMP, atau SMA? Hubungi tim FIRNAS untuk mendapatkan informasi terbaru. Jadwal dan persyaratan resmi akan ditampilkan setelah dikonfirmasi sekolah.</p>
                </div>
                <a href="{{ route('spmb') }}" class="inline-flex w-fit items-center gap-3 rounded-full bg-[#9be52a] px-6 py-4 text-sm font-extrabold text-[#102d5c] transition hover:bg-[#b2f457]">
                    Tanya PPDB <span aria-hidden="true">↗</span>
                </a>
            </div>
        </div>
    </section>

    <section id="kontak" class="border-t border-slate-100 bg-white">
        <div class="mx-auto grid max-w-[1440px] gap-8 px-5 py-14 sm:px-8 md:grid-cols-2 md:items-center lg:px-12 lg:py-16">
            <div class="grid gap-4">
                <span class="text-[10px] font-extrabold tracking-[0.2em] text-[#0757df]">GET IN TOUCH</span>
                <h2 class="text-3xl font-bold tracking-[-0.04em] text-[#102d5c]">Mari Kenali FIRNAS Lebih Dekat.</h2>
                <p class="max-w-lg text-sm leading-7 text-[#52637e]">Hubungi tim FIRNAS Tech School untuk informasi lebih lanjut mengenai program pendidikan dan pendaftaran.</p>
                @if (! empty($contactInfo['phone']))
                    <a href="https://wa.me/{{ preg_replace('/\\D+/', '', $contactInfo['whatsapp'] ?? $contactInfo['phone']) }}" class="inline-flex w-fit items-center gap-2 rounded-full bg-[#0757df] px-5 py-3 text-sm font-bold text-white hover:bg-[#0648bb]">
                        WhatsApp {{ $contactInfo['contact_person'] ?? 'FIRNAS' }} <span aria-hidden="true">↗</span>
                    </a>
                @endif
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                @if (! empty($contactInfo['phone']))
                    <a href="https://wa.me/{{ preg_replace('/\\D+/', '', $contactInfo['whatsapp'] ?? $contactInfo['phone']) }}" class="grid gap-2 rounded-2xl border border-[#dce5f0] p-5 transition hover:border-[#0757df] hover:bg-[#f7f9fc]">
                        <span class="text-xs font-bold text-[#70809a]">WHATSAPP</span>
                        <span class="font-semibold text-[#102d5c]">{{ $contactInfo['phone'] }} · {{ $contactInfo['contact_person'] ?? 'Hubungi kami' }}</span>
                    </a>
                @endif
                @if (! empty($contactInfo['instagram']))
                    <a href="{{ $contactInfo['instagram_url'] ?? 'https://instagram.com/firnastechschool' }}" target="_blank" rel="noopener noreferrer" class="grid gap-2 rounded-2xl border border-[#dce5f0] p-5 transition hover:border-[#0757df] hover:bg-[#f7f9fc]">
                        <span class="text-xs font-bold text-[#70809a]">INSTAGRAM</span>
                        <span class="font-semibold text-[#102d5c]">{{ $contactInfo['instagram'] }}</span>
                    </a>
                @endif
                @if (! empty($contactInfo['email']))
                    <a href="mailto:{{ $contactInfo['email'] }}" class="grid gap-2 rounded-2xl border border-[#dce5f0] p-5 transition hover:border-[#0757df] hover:bg-[#f7f9fc]">
                        <span class="text-xs font-bold text-[#70809a]">EMAIL</span>
                        <span class="break-all font-semibold text-[#102d5c]">{{ $contactInfo['email'] }}</span>
                    </a>
                @endif
                @if (! empty($contactInfo['npsn']))
                    <div class="grid gap-2 rounded-2xl border border-[#dce5f0] p-5">
                        <span class="text-xs font-bold text-[#70809a]">NPSN</span>
                        <span class="font-semibold text-[#102d5c]">{{ $contactInfo['npsn'] }}</span>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
