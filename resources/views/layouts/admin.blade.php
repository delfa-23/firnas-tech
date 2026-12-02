<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Dashboard Admin') | Firnas Tech School</title>
        @vite(['resources/css/app.css', 'resources/js/app.jsx'])
    </head>
    <body class="min-h-screen bg-slate-100 font-sans text-slate-900 antialiased">
        <div class="min-h-screen lg:grid lg:grid-cols-[17rem_minmax(0,1fr)]">
            <aside class="flex flex-col gap-7 border-b border-slate-200 bg-white px-5 py-6 lg:sticky lg:top-0 lg:h-screen lg:border-b-0 lg:border-r lg:px-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/firnas-emblem.png') }}" alt="" width="48" height="48" class="size-12 object-contain">
                    <span class="grid gap-1">
                        <span class="text-sm font-extrabold tracking-wide text-[#122b53]">FIRNAS TECH SCHOOL</span>
                        <span class="text-[10px] font-bold tracking-[0.18em] text-slate-500">ADMINISTRATOR</span>
                    </span>
                </a>

                <nav aria-label="Navigasi admin" class="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-1">
                    <a
                        href="{{ route('admin.dashboard') }}"
                        @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif
                        class="rounded-xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#eaf1ff] text-[#0757df]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-950' }}"
                    >
                        Dashboard Ringkasan
                    </a>
                    <a
                        href="{{ route('admin.registrations.index') }}"
                        @if (request()->routeIs('admin.registrations.*')) aria-current="page" @endif
                        class="rounded-xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs('admin.registrations.*') ? 'bg-[#eaf1ff] text-[#0757df]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-950' }}"
                    >
                        Data Pendaftar SPMB
                    </a>
                    <a
                        href="{{ route('admin.posts.index') }}"
                        @if (request()->routeIs('admin.posts.*')) aria-current="page" @endif
                        class="rounded-xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs('admin.posts.*') ? 'bg-[#eaf1ff] text-[#0757df]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-950' }}"
                    >
                        Kelola Berita
                    </a>
                    <a
                        href="{{ route('admin.gallery.index') }}"
                        @if (request()->routeIs('admin.gallery.*')) aria-current="page" @endif
                        class="rounded-xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs('admin.gallery.*') ? 'bg-[#eaf1ff] text-[#0757df]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-950' }}"
                    >
                        Kelola Galeri
                    </a>
                    <a
                        href="{{ route('admin.settings.edit') }}"
                        @if (request()->routeIs('admin.settings.*')) aria-current="page" @endif
                        class="rounded-xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs('admin.settings.*') ? 'bg-[#eaf1ff] text-[#0757df]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-950' }}"
                    >
                        Pengaturan Konten Sekolah
                    </a>
                </nav>

                <div class="grid gap-3 border-t border-slate-100 pt-5 lg:mt-auto">
                    <p class="truncate text-xs font-medium text-slate-500">{{ auth()->user()->name }}</p>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-left text-sm font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700"
                        >
                            Logout
                        </button>
                    </form>
                </div>
            </aside>

            <main id="admin-main-content" class="min-w-0">
                <header class="border-b border-slate-200 bg-white px-5 py-6 sm:px-8 lg:px-10">
                    <div class="mx-auto flex max-w-7xl flex-col gap-2">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#0757df]">Firnas Tech School · Admin</p>
                        <h1 class="text-2xl font-extrabold tracking-tight text-[#122b53] sm:text-3xl">@yield('page_title', 'Dashboard Admin')</h1>
                        @hasSection('page_description')
                            <p class="max-w-3xl text-sm leading-6 text-slate-600">@yield('page_description')</p>
                        @endif
                    </div>
                </header>

                <div class="mx-auto grid max-w-7xl gap-6 px-5 py-7 sm:px-8 lg:px-10 lg:py-10">
                    @yield('content')
                </div>
            </main>
        </div>
        @stack('scripts')
    </body>
</html>
