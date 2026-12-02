<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="@yield('meta_description', 'Kenali Firnas Tech School: program Preschool, SD, SMP, SMA, kegiatan siswa, dan informasi SPMB.')">
        <meta name="robots" content="@yield('robots', 'index,follow')">
        <meta property="og:type" content="@yield('og_type', 'website')">
        <meta property="og:title" content="@yield('og_title', trim($__env->yieldContent('title', 'Firnas Tech School')))">
        <meta property="og:description" content="@yield('meta_description', 'Kenali Firnas Tech School: program Preschool, SD, SMP, SMA, kegiatan siswa, dan informasi SPMB.')">
        @hasSection('og_image')
            <meta property="og:image" content="@yield('og_image')">
        @endif
        <link rel="canonical" href="@yield('canonical', url()->current())">
        <title>@yield('title', 'Firnas Tech School') | Firnas Tech School</title>
        @vite(['resources/css/app.css', 'resources/js/app.jsx'])
        @stack('head')
    </head>
    <body class="bg-white font-sans text-slate-950 antialiased selection:bg-lime-200 selection:text-slate-950">
        <a href="#main-content" class="sr-only z-50 rounded-full bg-lime-300 px-5 py-3 font-semibold focus:not-sr-only focus:fixed focus:left-4 focus:top-4">
            Lewati ke konten
        </a>

        <header class="sticky top-0 z-40 border-b border-slate-100 bg-white">
            <div class="mx-auto flex max-w-[1440px] items-center justify-between gap-4 px-5 py-4 sm:px-8 lg:px-12">
                <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3" aria-label="Firnas Tech School, Beranda">
                    <img src="{{ $schoolLogoUrl ?? asset('images/firnas-emblem.png') }}" alt="Logo FIRNAS" width="62" height="62" class="size-12 object-contain sm:size-[62px]">
                    <span class="leading-tight">
                        <span class="block text-sm font-extrabold tracking-[0.08em] text-[#122b53] sm:text-lg">FIRNAS TECH SCHOOL</span>
                        <span class="mt-1 block text-[10px] font-bold tracking-[0.23em] text-[#70809a] sm:text-xs">LEARN · GROW · LEAD</span>
                    </span>
                </a>

                <nav aria-label="Navigasi utama" class="hidden items-center gap-4 md:flex lg:gap-4 xl:gap-[34px]">
                    <a href="{{ route('home') }}#tentang" class="whitespace-nowrap text-xs font-semibold text-[#344866] transition hover:text-[#0757df] lg:text-[15px]">Tentang</a>
                    <a href="{{ route('profile') }}#visi-misi" class="whitespace-nowrap text-xs font-semibold text-[#344866] transition hover:text-[#0757df] lg:text-[15px]">Visi & Misi</a>
                    <a href="{{ route('profile') }}#program" class="whitespace-nowrap text-xs font-semibold text-[#344866] transition hover:text-[#0757df] lg:text-[15px]">Program</a>
                    <a href="{{ route('gallery') }}" class="whitespace-nowrap text-xs font-semibold text-[#344866] transition hover:text-[#0757df] lg:text-[15px]">Kegiatan Siswa</a>
                    <a href="{{ route('home') }}#kontak" class="whitespace-nowrap text-xs font-semibold text-[#344866] transition hover:text-[#0757df] lg:text-[15px]">Kontak</a>
                </nav>

                <div class="flex items-center gap-3">
                    <a href="{{ route('spmb') }}" class="hidden items-center gap-2 whitespace-nowrap rounded-[30px] bg-[#0757df] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#0648bb] sm:inline-flex lg:px-7 lg:py-[17px]">
                        Info Pendaftaran <span aria-hidden="true">↗</span>
                    </a>
                    <details class="relative md:hidden">
                        <summary class="grid size-11 cursor-pointer list-none place-items-center rounded-full border border-slate-300 text-slate-900 hover:bg-white" aria-label="Buka menu navigasi">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5" aria-hidden="true">
                                <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round"/>
                            </svg>
                        </summary>
                        <nav aria-label="Navigasi seluler" class="absolute right-0 top-14 grid w-64 gap-1 rounded-2xl border border-slate-200 bg-white p-3 shadow-xl">
                            <a href="{{ route('home') }}#tentang" class="rounded-xl px-4 py-3 text-sm font-medium hover:bg-slate-50">Tentang</a>
                            <a href="{{ route('profile') }}#visi-misi" class="rounded-xl px-4 py-3 text-sm font-medium hover:bg-slate-50">Visi & Misi</a>
                            <a href="{{ route('profile') }}#program" class="rounded-xl px-4 py-3 text-sm font-medium hover:bg-slate-50">Program</a>
                            <a href="{{ route('gallery') }}" class="rounded-xl px-4 py-3 text-sm font-medium hover:bg-slate-50">Kegiatan Siswa</a>
                            <a href="{{ route('home') }}#kontak" class="rounded-xl px-4 py-3 text-sm font-medium hover:bg-slate-50">Kontak</a>
                            <a href="{{ route('spmb') }}" class="mt-1 rounded-xl bg-[#0757df] px-4 py-3 text-sm font-bold text-white">Info Pendaftaran ↗</a>
                        </nav>
                    </details>
                </div>
            </div>
        </header>

        <main id="main-content">
            @yield('content')
        </main>

        <footer class="bg-[#071e4b] text-white">
            <div class="mx-auto grid max-w-7xl gap-12 px-5 py-14 sm:px-8 md:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr] lg:px-10 lg:py-16">
                <div class="grid content-start gap-5">
                    <a href="{{ route('home') }}" class="flex w-fit items-center gap-3">
                        <img src="{{ $schoolLogoUrl ?? asset('images/firnas-emblem.png') }}" alt="" width="62" height="62" class="size-12 object-contain sm:size-[62px]">
                        <span>
                            <span class="block text-sm font-extrabold tracking-[0.12em]">FIRNAS TECH SCHOOL</span>
                            <span class="mt-1 block text-[9px] font-semibold tracking-[0.24em] text-slate-400">LEARN · GROW · LEAD</span>
                        </span>
                    </a>
                    <p class="max-w-sm text-sm leading-7 text-slate-400">Small Class, Bigger Attention. Belajar · Bertumbuh · Berkarya.</p>
                    <p class="text-xs font-medium tracking-wide text-lime-300">FAITH · CHARACTER · TECHNOLOGY</p>
                </div>

                <div class="grid content-start gap-4 text-sm">
                    <h2 class="text-xs font-bold tracking-[0.18em] text-slate-400">HUBUNGI KAMI</h2>
                    <div class="grid gap-3 text-slate-300">
                        @if (! empty($contactInfo['address']))
                            <p>{{ $contactInfo['address'] }}</p>
                        @else
                            <p>Alamat sekolah dapat dikonfirmasi melalui tim kami.</p>
                        @endif
                        @if (! empty($contactInfo['phone']))
                            <a href="https://wa.me/{{ preg_replace('/\\D+/', '', $contactInfo['whatsapp'] ?? $contactInfo['phone']) }}" class="w-fit hover:text-lime-300">{{ $contactInfo['phone'] }} · {{ $contactInfo['contact_person'] ?? 'WhatsApp sekolah' }}</a>
                        @endif
                        @if (! empty($contactInfo['email']))
                            <a href="mailto:{{ $contactInfo['email'] }}" class="w-fit hover:text-lime-300">{{ $contactInfo['email'] }}</a>
                        @endif
                        @if (! empty($contactInfo['opening_hours']))
                            <p>{{ $contactInfo['opening_hours'] }}</p>
                        @else
                            <p>Jam operasional dapat dikonfirmasi melalui WhatsApp.</p>
                        @endif
                        @if (! empty($contactInfo['npsn']))
                            <p class="text-xs text-slate-500">NPSN {{ $contactInfo['npsn'] }}</p>
                        @endif
                    </div>
                </div>

                <div class="grid content-start gap-4 text-sm">
                    <h2 class="text-xs font-bold tracking-[0.18em] text-slate-400">TAUTAN CEPAT</h2>
                    <nav aria-label="Tautan cepat" class="grid grid-cols-2 gap-3 text-slate-300">
                        <a href="{{ route('profile') }}" class="hover:text-lime-300">Profil Sekolah</a>
                        <a href="{{ route('profile') }}#program" class="hover:text-lime-300">Program</a>
                        <a href="{{ route('gallery') }}" class="hover:text-lime-300">Galeri</a>
                        <a href="{{ route('news.index') }}" class="hover:text-lime-300">Berita</a>
                        <a href="{{ route('spmb') }}" class="hover:text-lime-300">Info SPMB</a>
                        @if (! empty($contactInfo['instagram_url']))
                            <a href="{{ $contactInfo['instagram_url'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-lime-300">Instagram ↗</a>
                        @endif
                    </nav>
                </div>
            </div>

            <div class="border-t border-white/10">
                <div class="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-5 text-xs text-slate-500 sm:px-8 md:flex-row md:items-center md:justify-between lg:px-10">
                    <span>© {{ now()->year }} Firnas Tech School. All rights reserved.</span>
                    <span>Small Class, Bigger Attention.</span>
                </div>
            </div>
        </footer>
        @stack('scripts')
    </body>
</html>
