@extends('layouts.app')

@section('title', 'Informasi SPMB')
@section('meta_description', 'Informasi penerimaan peserta didik baru Firnas Tech School: alur, persyaratan, dan pendaftaran online.')

@section('content')
    <section class="relative overflow-hidden border-b border-slate-200 bg-white">
        <div class="absolute -right-32 -top-32 size-96 rounded-full bg-[#0757df]/10 blur-3xl"></div>
        <div class="relative mx-auto grid max-w-7xl gap-6 px-5 py-16 sm:px-8 sm:py-20 lg:grid-cols-[1fr_auto] lg:items-end lg:px-10 lg:py-24">
            <div class="grid max-w-3xl gap-5">
                <span class="inline-flex w-fit items-center gap-2 rounded-full border border-[#dce5f0] bg-[#f7f9fc] px-4 py-2 text-[10px] font-extrabold tracking-[0.18em] text-[#344866]">
                    <span class="size-2 rounded-full bg-[#9be52a]"></span>
                    PENERIMAAN PESERTA DIDIK BARU
                </span>
                <h1 class="text-4xl font-bold leading-tight tracking-[-0.05em] text-[#102d5c] sm:text-6xl">Langkah awal menuju perjalanan belajar berikutnya.</h1>
                <p class="max-w-2xl text-base leading-8 text-[#52637e]">Temukan informasi penerimaan siswa baru untuk jenjang Preschool, SD, SMP, dan SMA di Firnas Tech School.</p>
            </div>
            <a href="{{ route('registrations.create') }}" class="inline-flex w-fit items-center gap-3 rounded-full bg-[#0757df] px-6 py-4 text-sm font-extrabold text-white transition hover:bg-[#0648bb]">Mulai pendaftaran <span aria-hidden="true">↓</span></a>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-12 px-5 py-14 sm:px-8 lg:grid-cols-[0.85fr_1.15fr] lg:px-10 lg:py-20">
        <div class="grid content-start gap-4">
            <span class="text-[10px] font-extrabold tracking-[0.19em] text-[#0757df]">INFORMASI PENDAFTARAN</span>
            <h2 class="text-3xl font-bold tracking-[-0.04em] text-[#102d5c]">Alur & persyaratan SPMB</h2>
            @if (! empty($spmbInfo['introduction']))
                <p class="text-sm leading-7 text-[#52637e]">{{ $spmbInfo['introduction'] }}</p>
            @else
                <p class="text-sm leading-7 text-[#52637e]">Informasi alur, dokumen, dan jadwal pendaftaran dapat berbeda pada setiap jenjang. Hubungi tim pendaftaran untuk mendapatkan informasi resmi dan terbaru.</p>
            @endif
            @if (! empty($contactInfo['phone']))
                <a href="https://wa.me/{{ preg_replace('/\\D+/', '', $contactInfo['whatsapp'] ?? $contactInfo['phone']) }}" class="inline-flex w-fit items-center gap-2 rounded-full border border-[#dce5f0] bg-white px-5 py-3 text-sm font-bold text-[#102d5c] hover:border-[#0757df]">
                    Tanya tim pendaftaran <span aria-hidden="true">↗</span>
                </a>
            @endif
        </div>

        <div class="grid gap-8">
            <section class="grid gap-4">
                <h2 class="text-lg font-bold text-[#102d5c]">Alur pendaftaran</h2>
                @if (! empty($spmbInfo['flow']) && is_array($spmbInfo['flow']))
                    <ol class="grid gap-3">
                        @foreach ($spmbInfo['flow'] as $index => $step)
                            @php
                                $stepTitle = is_array($step) ? ($step['title'] ?? null) : $step;
                                $stepDescription = is_array($step) ? ($step['description'] ?? null) : null;
                            @endphp
                            <li class="flex gap-4 rounded-2xl border border-[#e1e9f2] bg-white p-5">
                                <span class="grid size-8 shrink-0 place-items-center rounded-full bg-lime-300 text-xs font-extrabold text-[#102d5c]">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="grid gap-1">
                                    <span class="font-semibold">{{ $stepTitle }}</span>
                                    @if ($stepDescription)
                                        <span class="text-sm leading-6 text-[#52637e]">{{ $stepDescription }}</span>
                                    @endif
                                </span>
                            </li>
                        @endforeach
                    </ol>
                @else
                    <p class="rounded-2xl border border-dashed border-[#dce5f0] bg-white p-5 text-sm leading-7 text-[#52637e]">Hubungi tim pendaftaran untuk memperoleh alur resmi yang sesuai dengan jenjang pilihan Anda.</p>
                @endif
            </section>

            <section class="grid gap-4">
                <h2 class="text-lg font-bold text-[#102d5c]">Persyaratan dokumen</h2>
                @if (! empty($spmbInfo['requirements']) && is_array($spmbInfo['requirements']))
                    <ul class="grid gap-3 sm:grid-cols-2">
                        @foreach ($spmbInfo['requirements'] as $requirement)
                            <li class="flex items-start gap-3 rounded-2xl border border-[#e1e9f2] bg-white p-4 text-sm leading-6 text-[#344866]">
                                <span class="mt-1 grid size-5 shrink-0 place-items-center rounded-full bg-[#e8f4ff] text-[10px] font-bold text-[#0757df]">✓</span>
                                {{ is_array($requirement) ? ($requirement['name'] ?? '') : $requirement }}
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="rounded-2xl border border-dashed border-[#dce5f0] bg-white p-5 text-sm leading-7 text-[#52637e]">Daftar dokumen mengikuti ketentuan tiap jenjang. Silakan konfirmasi kepada tim pendaftaran sebelum menyiapkan berkas.</p>
                @endif
            </section>

            <section class="grid gap-4">
                <h2 class="text-lg font-bold text-[#102d5c]">Jadwal pendaftaran</h2>
                @if (! empty($spmbInfo['schedules']) && is_array($spmbInfo['schedules']))
                    <div class="grid gap-3">
                        @foreach ($spmbInfo['schedules'] as $schedule)
                            <article class="grid gap-2 rounded-2xl border border-[#e1e9f2] bg-white p-5 sm:grid-cols-[1fr_auto] sm:items-center">
                                <div class="grid gap-1">
                                    <h3 class="font-semibold">{{ is_array($schedule) ? ($schedule['name'] ?? $schedule['wave'] ?? 'Gelombang Pendaftaran') : $schedule }}</h3>
                                    @if (is_array($schedule) && ! empty($schedule['description']))
                                        <p class="text-sm leading-6 text-[#52637e]">{{ $schedule['description'] }}</p>
                                    @endif
                                </div>
                                @if (is_array($schedule) && (! empty($schedule['start_date']) || ! empty($schedule['end_date'])))
                                    <p class="text-sm font-medium text-[#52637e]">
                                        {{ $schedule['start_date'] ?? '—' }} <span aria-hidden="true">→</span> {{ $schedule['end_date'] ?? '—' }}
                                    </p>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="rounded-2xl border border-dashed border-[#dce5f0] bg-white p-5 text-sm leading-7 text-[#52637e]">Jadwal gelombang akan diinformasikan oleh tim sekolah.</p>
                @endif
            </section>
        </div>
    </section>

    <section id="formulir" class="scroll-mt-24 bg-[#071e4b] text-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-5 py-14 sm:px-8 lg:grid-cols-[0.7fr_1.3fr] lg:px-10 lg:py-20">
            <div class="grid content-start gap-4">
                <span class="text-[10px] font-extrabold tracking-[0.19em] text-lime-300">ONLINE REGISTRATION</span>
                <h2 class="text-3xl font-bold tracking-[-0.04em] sm:text-4xl">Formulir pendaftaran siswa</h2>
                <p class="text-sm leading-7 text-blue-100/80">Isi data calon siswa dan orang tua/wali dengan benar. Tim sekolah akan menghubungi Anda untuk langkah berikutnya.</p>
                <p class="text-xs leading-6 text-slate-400">Pengiriman formulir belum berarti pendaftaran telah terverifikasi.</p>
            </div>

            <div class="rounded-3xl bg-white p-5 text-slate-950 sm:p-8">
                @if (session('registration_code'))
                    <div role="status" class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
                        <h3 class="font-semibold text-emerald-900">Formulir berhasil dikirim</h3>
                        <p class="mt-1 text-sm leading-6 text-emerald-800">Simpan kode pendaftaran Anda: <strong>{{ session('registration_code') }}</strong>. Tim sekolah akan menghubungi Anda.</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5">
                        <p class="font-semibold text-red-900">Periksa kembali data yang diisi.</p>
                        <p class="mt-1 text-sm text-red-800">Beberapa kolom perlu diperbaiki sebelum formulir dapat dikirim.</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('registrations.store') }}" class="grid gap-5 sm:grid-cols-2">
                    @csrf
                    <div class="grid gap-2">
                        <label for="education_level" class="text-sm font-semibold">Jenjang yang dipilih</label>
                        <select id="education_level" name="education_level" required class="rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-slate-950 focus:outline-none focus:ring-2 focus:ring-lime-300">
                            <option value="">Pilih jenjang</option>
                            @foreach (['Preschool', 'SD', 'SMP', 'SMA'] as $level)
                                <option value="{{ $level }}" @selected(old('education_level') === $level)>{{ $level === 'Preschool' ? 'Pre-School' : $level }}</option>
                            @endforeach
                        </select>
                        @error('education_level') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-2">
                        <label for="student_name" class="text-sm font-semibold">Nama lengkap calon siswa</label>
                        <input id="student_name" name="student_name" value="{{ old('student_name') }}" required maxlength="255" autocomplete="name" class="rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-slate-950 focus:outline-none focus:ring-2 focus:ring-lime-300">
                        @error('student_name') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-2">
                        <label for="birth_place" class="text-sm font-semibold">Tempat lahir</label>
                        <input id="birth_place" name="birth_place" value="{{ old('birth_place') }}" required maxlength="255" autocomplete="address-level2" class="rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-slate-950 focus:outline-none focus:ring-2 focus:ring-lime-300">
                        @error('birth_place') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-2">
                        <label for="birth_date" class="text-sm font-semibold">Tanggal lahir</label>
                        <input id="birth_date" name="birth_date" type="date" value="{{ old('birth_date') }}" max="{{ now()->toDateString() }}" required class="rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-slate-950 focus:outline-none focus:ring-2 focus:ring-lime-300">
                        @error('birth_date') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <fieldset class="grid gap-2">
                        <legend class="text-sm font-semibold">Jenis kelamin</legend>
                        <div class="flex flex-wrap gap-4 pt-1">
                            <label class="inline-flex items-center gap-2 text-sm">
                                <input type="radio" name="gender" value="male" required @checked(old('gender') === 'male') class="accent-slate-950">
                                Laki-laki
                            </label>
                            <label class="inline-flex items-center gap-2 text-sm">
                                <input type="radio" name="gender" value="female" required @checked(old('gender') === 'female') class="accent-slate-950">
                                Perempuan
                            </label>
                        </div>
                        @error('gender') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    </fieldset>

                    <div class="grid gap-2">
                        <label for="parent_guardian_name" class="text-sm font-semibold">Nama orang tua/wali</label>
                        <input id="parent_guardian_name" name="parent_guardian_name" value="{{ old('parent_guardian_name') }}" required maxlength="255" autocomplete="name" class="rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-slate-950 focus:outline-none focus:ring-2 focus:ring-lime-300">
                        @error('parent_guardian_name') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-2">
                        <label for="phone" class="text-sm font-semibold">Nomor WhatsApp/telepon</label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required maxlength="30" autocomplete="tel" class="rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-slate-950 focus:outline-none focus:ring-2 focus:ring-lime-300">
                        @error('phone') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-2">
                        <label for="email" class="text-sm font-semibold">Email orang tua/wali</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email" class="rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-slate-950 focus:outline-none focus:ring-2 focus:ring-lime-300">
                        @error('email') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-2 sm:col-span-2">
                        <label for="address" class="text-sm font-semibold">Alamat lengkap</label>
                        <textarea id="address" name="address" rows="3" required maxlength="5000" autocomplete="street-address" class="rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-slate-950 focus:outline-none focus:ring-2 focus:ring-lime-300">{{ old('address') }}</textarea>
                        @error('address') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-2 sm:col-span-2">
                        <label for="previous_school" class="text-sm font-semibold">Asal sekolah sebelumnya <span class="font-normal text-slate-500">(opsional)</span></label>
                        <input id="previous_school" name="previous_school" value="{{ old('previous_school') }}" maxlength="255" class="rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-slate-950 focus:outline-none focus:ring-2 focus:ring-lime-300">
                        @error('previous_school') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="inline-flex w-fit items-center gap-3 rounded-full bg-[#0757df] px-6 py-4 text-sm font-extrabold text-white transition hover:bg-[#0648bb] sm:col-span-2">
                        Kirim formulir <span class="text-lime-300" aria-hidden="true">↗</span>
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
