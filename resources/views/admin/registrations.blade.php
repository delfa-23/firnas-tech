@extends('layouts.admin')

@section('title', 'Data Pendaftar SPMB')
@section('page_title', 'Data Pendaftar SPMB')
@section('page_description', 'Cari, tinjau, dan verifikasi pendaftaran siswa baru. Data pribadi hanya tersedia untuk admin yang sudah masuk.')

@section('content')
    <div
        id="admin-registration-manager-root"
        data-list-endpoint="{{ route('admin.registrations.api.index') }}"
        data-detail-template="{{ route('admin.registrations.api.show', ['registration' => '__ID__']) }}"
        data-update-template="{{ route('admin.registrations.api.update', ['registration' => '__ID__']) }}"
        data-export-endpoint="{{ route('admin.registrations.api.export') }}"
    ></div>
@endsection
