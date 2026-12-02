@extends('layouts.app')

@section('title', 'Pendaftaran Siswa Baru')
@section('meta_description', 'Daftarkan calon siswa Firnas Tech School secara online untuk jenjang Preschool, SD, SMP, atau SMA.')

@section('content')
    <section class="relative overflow-hidden border-b border-[#e1e9f2] bg-white">
        <div class="absolute -right-32 -top-32 size-96 rounded-full bg-[#0757df]/10 blur-3xl"></div>
        <div class="relative mx-auto grid max-w-7xl gap-5 px-5 py-14 sm:px-8 sm:py-18 lg:px-10 lg:py-20">
            <span class="text-[10px] font-extrabold tracking-[0.2em] text-[#0757df]">PENERIMAAN PESERTA DIDIK BARU</span>
            <h1 class="max-w-3xl text-4xl font-bold leading-tight tracking-[-0.05em] text-[#102d5c] sm:text-5xl">Formulir pendaftaran siswa</h1>
            <p class="max-w-2xl text-base leading-8 text-[#52637e]">Isi data calon siswa dan orang tua/wali. Anda dapat meninjau kembali data sebelum mengirim pendaftaran.</p>
        </div>
    </section>

    <section class="mx-auto max-w-5xl px-5 py-10 sm:px-8 sm:py-14 lg:px-10">
        <div
            id="registration-form-root"
            data-initial-level="{{ $initialEducationLevel }}"
            data-endpoint="{{ route('registrations.api.store') }}"
        ></div>
    </section>
@endsection
