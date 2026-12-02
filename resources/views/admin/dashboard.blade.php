@extends('layouts.admin')

@section('title', 'Dashboard Ringkasan')
@section('page_title', 'Dashboard Ringkasan')
@section('page_description', 'Pantau pendaftaran siswa baru dan konten sekolah dari satu tempat.')

@section('content')
    <section aria-labelledby="registration-stats-title" class="grid gap-4">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div class="grid gap-1">
                <h2 id="registration-stats-title" class="text-lg font-bold text-[#122b53]">Pendaftaran SPMB</h2>
                <p class="text-sm text-slate-600">Ringkasan pendaftar berdasarkan jenjang dan status verifikasi.</p>
            </div>
            <a href="{{ route('admin.registrations.index') }}" class="w-fit rounded-xl bg-[#0757df] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#0648bb]">
                Lihat data pendaftar
            </a>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('admin.registrations.index') }}" class="grid gap-3 rounded-2xl bg-[#071e4b] p-5 text-white shadow-sm transition hover:-translate-y-0.5">
                <span class="text-sm font-semibold text-blue-100">Total Pendaftar SPMB</span>
                <span class="text-4xl font-extrabold">{{ number_format($statistics['total_registrations'], 0, ',', '.') }}</span>
                <span class="text-xs text-blue-100">Lihat dan kelola pendaftaran <span aria-hidden="true">↗</span></span>
            </a>

            @foreach (['Preschool', 'SD', 'SMP', 'SMA'] as $educationLevel)
                <a href="{{ route('admin.registrations.index') }}" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-200">
                    <span class="text-sm font-semibold text-slate-600">Jenjang {{ $educationLevel }}</span>
                    <span class="text-4xl font-extrabold text-[#122b53]">{{ number_format($statistics['education_levels'][$educationLevel], 0, ',', '.') }}</span>
                    <span class="text-xs text-slate-500">Pendaftar terdaftar</span>
                </a>
            @endforeach
        </div>
    </section>

    <section aria-labelledby="verification-stats-title" class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="grid gap-1">
            <h2 id="verification-stats-title" class="text-lg font-bold text-[#122b53]">Status Verifikasi</h2>
            <p class="text-sm text-slate-600">Periksa pendaftar yang masih membutuhkan tindak lanjut.</p>
        </div>
        <div class="grid gap-3 sm:grid-cols-3">
            <div class="grid gap-2 rounded-xl bg-amber-50 p-4">
                <span class="text-sm font-semibold text-amber-900">Menunggu verifikasi</span>
                <span class="text-3xl font-extrabold text-amber-950">{{ number_format($statistics['pending'], 0, ',', '.') }}</span>
            </div>
            <div class="grid gap-2 rounded-xl bg-emerald-50 p-4">
                <span class="text-sm font-semibold text-emerald-900">Terverifikasi</span>
                <span class="text-3xl font-extrabold text-emerald-950">{{ number_format($statistics['verified'], 0, ',', '.') }}</span>
            </div>
            <div class="grid gap-2 rounded-xl bg-rose-50 p-4">
                <span class="text-sm font-semibold text-rose-900">Ditolak</span>
                <span class="text-3xl font-extrabold text-rose-950">{{ number_format($statistics['rejected'], 0, ',', '.') }}</span>
            </div>
        </div>
    </section>

    <section aria-labelledby="content-stats-title" class="grid gap-4">
        <div class="grid gap-1">
            <h2 id="content-stats-title" class="text-lg font-bold text-[#122b53]">Konten Sekolah</h2>
            <p class="text-sm text-slate-600">Jumlah konten yang tersimpan di situs.</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="flex items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="grid gap-1">
                    <span class="text-sm font-semibold text-slate-600">Total berita</span>
                    <span class="text-3xl font-extrabold text-[#122b53]">{{ number_format($statistics['posts'], 0, ',', '.') }}</span>
                </div>
                <span aria-hidden="true" class="grid size-12 place-items-center rounded-xl bg-blue-50 text-lg font-bold text-blue-700">B</span>
            </div>
            <div class="flex items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="grid gap-1">
                    <span class="text-sm font-semibold text-slate-600">Foto galeri</span>
                    <span class="text-3xl font-extrabold text-[#122b53]">{{ number_format($statistics['galleries'], 0, ',', '.') }}</span>
                </div>
                <span aria-hidden="true" class="grid size-12 place-items-center rounded-xl bg-lime-50 text-lg font-bold text-lime-700">G</span>
            </div>
        </div>
    </section>
@endsection
