@extends('layouts.admin')

@section('title', 'Pengaturan Konten Sekolah')
@section('page_title', 'Pengaturan Konten Sekolah')
@section('page_description', 'Perbarui profil, program pendidikan, dan informasi SPMB tanpa mengubah kode website.')

@section('content')
    @php($activeTab = old('active_tab', 'profile'))

    @if (session('status'))
        <p role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <div role="alert" class="rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
            <p class="font-bold">Pengaturan belum tersimpan. Periksa kembali:</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        @csrf
        @method('PUT')
        <input id="active-settings-tab" type="hidden" name="active_tab" value="{{ $activeTab }}">

        <div class="overflow-x-auto border-b border-slate-200 px-5 pt-4 sm:px-7">
            <div role="tablist" aria-label="Pengaturan konten sekolah" class="flex min-w-max gap-2">
                <button
                    id="tab-button-profile"
                    type="button"
                    role="tab"
                    aria-controls="tab-panel-profile"
                    aria-selected="true"
                    tabindex="0"
                    data-settings-tab="profile"
                    class="rounded-t-xl border-b-2 border-[#0757df] px-4 py-3 text-sm font-bold text-[#0757df]"
                >Profil Sekolah</button>
                <button
                    id="tab-button-programs"
                    type="button"
                    role="tab"
                    aria-controls="tab-panel-programs"
                    aria-selected="false"
                    tabindex="-1"
                    data-settings-tab="programs"
                    class="rounded-t-xl border-b-2 border-transparent px-4 py-3 text-sm font-semibold text-slate-500 hover:text-slate-900"
                >Program & Kurikulum</button>
                <button
                    id="tab-button-spmb"
                    type="button"
                    role="tab"
                    aria-controls="tab-panel-spmb"
                    aria-selected="false"
                    tabindex="-1"
                    data-settings-tab="spmb"
                    class="rounded-t-xl border-b-2 border-transparent px-4 py-3 text-sm font-semibold text-slate-500 hover:text-slate-900"
                >Informasi SPMB</button>
            </div>
        </div>

        <section id="tab-panel-profile" role="tabpanel" aria-labelledby="tab-button-profile" data-settings-panel="profile" class="grid gap-6 p-5 sm:p-7">
            <div class="grid gap-2">
                <label for="about" class="text-sm font-bold text-slate-800">Tentang sekolah</label>
                <textarea id="about" name="about" rows="5" maxlength="10000" class="rounded-xl border border-slate-300 px-4 py-3 text-sm leading-6 focus:border-[#0757df] focus:outline-none focus:ring-2 focus:ring-[#0757df]/20">{{ old('about', $profile?->about) }}</textarea>
                @error('about') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div class="grid content-start gap-2">
                    <label for="vision" class="text-sm font-bold text-slate-800">Visi</label>
                    <textarea id="vision" name="vision" rows="4" maxlength="5000" class="rounded-xl border border-slate-300 px-4 py-3 text-sm leading-6 focus:border-[#0757df] focus:outline-none focus:ring-2 focus:ring-[#0757df]/20">{{ old('vision', $profile?->vision) }}</textarea>
                    @error('vision') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <div class="grid content-start gap-2">
                    <label for="mission" class="text-sm font-bold text-slate-800">Misi</label>
                    <textarea id="mission" name="mission" rows="4" maxlength="5000" class="rounded-xl border border-slate-300 px-4 py-3 text-sm leading-6 focus:border-[#0757df] focus:outline-none focus:ring-2 focus:ring-[#0757df]/20">{{ old('mission', $profile?->mission) }}</textarea>
                    @error('mission') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-[minmax(0,1fr)_12rem]">
                <div class="grid content-start gap-2">
                    <label for="logo" class="text-sm font-bold text-slate-800">Logo sekolah (JPG, PNG, WebP; maksimal 2 MB)</label>
                    <input id="logo" name="logo" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-xl border border-slate-300 px-4 py-3 text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:font-semibold file:text-blue-700">
                    <p class="text-xs text-slate-500">Logo saat ini tetap digunakan jika tidak memilih file baru.</p>
                    @error('logo') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <div class="grid content-start gap-2">
                    <span class="text-sm font-bold text-slate-800">Pratinjau logo</span>
                    <img
                        id="logo-preview"
                        src="{{ $logoUrl ?? asset('images/firnas-emblem.png') }}"
                        alt="Pratinjau logo sekolah"
                        class="size-36 rounded-2xl border border-slate-200 bg-white p-3 object-contain"
                    >
                </div>
            </div>
        </section>

        <section id="tab-panel-programs" role="tabpanel" aria-labelledby="tab-button-programs" data-settings-panel="programs" class="hidden gap-6 p-5 sm:p-7" hidden>
            <div>
                <h2 class="text-base font-bold text-[#122b53]">Deskripsi program per jenjang</h2>
                <p class="mt-1 text-sm text-slate-500">Konten ini ditampilkan di halaman Profil & Program Pendidikan.</p>
            </div>
            <div class="grid gap-2">
                <label for="curriculum" class="text-sm font-bold text-slate-800">Kurikulum umum</label>
                <textarea id="curriculum" name="curriculum" rows="4" maxlength="10000" class="rounded-xl border border-slate-300 px-4 py-3 text-sm leading-6 focus:border-[#0757df] focus:outline-none focus:ring-2 focus:ring-[#0757df]/20">{{ old('curriculum', $profile?->curriculum) }}</textarea>
                @error('curriculum') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            @foreach (['preschool' => 'Preschool', 'sd' => 'Sekolah Dasar (SD)', 'smp' => 'Sekolah Menengah Pertama (SMP)', 'sma' => 'Sekolah Menengah Atas (SMA)'] as $level => $label)
                <div class="grid gap-2">
                    <label for="program-{{ strtolower($level) }}" class="text-sm font-bold text-slate-800">{{ $label }}</label>
                    <textarea
                        id="program-{{ strtolower($level) }}"
                        name="education_programs[{{ $level }}][description]"
                        rows="4"
                        maxlength="5000"
                        class="rounded-xl border border-slate-300 px-4 py-3 text-sm leading-6 focus:border-[#0757df] focus:outline-none focus:ring-2 focus:ring-[#0757df]/20"
                    >{{ old("education_programs.$level.description", $programs[$level]['description'] ?? '') }}</textarea>
                    @error("education_programs.$level.description") <p class="text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
            @endforeach
        </section>

        <section id="tab-panel-spmb" role="tabpanel" aria-labelledby="tab-button-spmb" data-settings-panel="spmb" class="hidden gap-6 p-5 sm:p-7" hidden>
            <div class="grid gap-2">
                <label for="spmb-introduction" class="text-sm font-bold text-slate-800">Pengantar SPMB</label>
                <textarea id="spmb-introduction" name="spmb_info[introduction]" rows="3" maxlength="5000" class="rounded-xl border border-slate-300 px-4 py-3 text-sm leading-6 focus:border-[#0757df] focus:outline-none focus:ring-2 focus:ring-[#0757df]/20">{{ old('spmb_info.introduction', $profile?->spmb_info['introduction'] ?? '') }}</textarea>
                @error('spmb_info.introduction') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div class="grid content-start gap-2">
                    <label for="spmb-flow" class="text-sm font-bold text-slate-800">Alur pendaftaran</label>
                    <textarea id="spmb-flow" name="spmb_flow_text" rows="6" placeholder="Satu langkah per baris" class="rounded-xl border border-slate-300 px-4 py-3 text-sm leading-6 focus:border-[#0757df] focus:outline-none focus:ring-2 focus:ring-[#0757df]/20">{{ old('spmb_flow_text', $spmbText['flow']) }}</textarea>
                    <p class="text-xs text-slate-500">Masukkan satu langkah pada setiap baris.</p>
                    @error('spmb_flow_text') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <div class="grid content-start gap-2">
                    <label for="spmb-requirements" class="text-sm font-bold text-slate-800">Persyaratan berkas</label>
                    <textarea id="spmb-requirements" name="spmb_requirements_text" rows="6" placeholder="Satu persyaratan per baris" class="rounded-xl border border-slate-300 px-4 py-3 text-sm leading-6 focus:border-[#0757df] focus:outline-none focus:ring-2 focus:ring-[#0757df]/20">{{ old('spmb_requirements_text', $spmbText['requirements']) }}</textarea>
                    <p class="text-xs text-slate-500">Masukkan satu persyaratan pada setiap baris.</p>
                    @error('spmb_requirements_text') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid gap-2">
                <label for="spmb-schedules" class="text-sm font-bold text-slate-800">Jadwal gelombang pendaftaran</label>
                <textarea id="spmb-schedules" name="spmb_schedules_text" rows="5" placeholder="Contoh: Gelombang 1: Januari – Maret 2026" class="rounded-xl border border-slate-300 px-4 py-3 text-sm leading-6 focus:border-[#0757df] focus:outline-none focus:ring-2 focus:ring-[#0757df]/20">{{ old('spmb_schedules_text', $spmbText['schedules']) }}</textarea>
                <p class="text-xs text-slate-500">Masukkan satu gelombang pada setiap baris.</p>
                @error('spmb_schedules_text') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-2">
                <label for="contact-whatsapp" class="text-sm font-bold text-slate-800">Nomor WhatsApp admin SPMB</label>
                <input id="contact-whatsapp" name="contact_whatsapp" type="tel" value="{{ old('contact_whatsapp', $whatsapp) }}" required maxlength="30" placeholder="Contoh: 6281234567890" class="min-h-12 rounded-xl border border-slate-300 px-4 text-sm focus:border-[#0757df] focus:outline-none focus:ring-2 focus:ring-[#0757df]/20">
                <p class="text-xs text-slate-500">Nomor ini digunakan pada informasi kontak website.</p>
                @error('contact_whatsapp') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
        </section>

        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 p-5 sm:flex-row sm:justify-end sm:px-7">
            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#0757df] px-5 py-3 text-sm font-bold text-white hover:bg-[#0648bb]">Simpan pengaturan</button>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        const tabButtons = [...document.querySelectorAll('[data-settings-tab]')];
        const tabPanels = [...document.querySelectorAll('[data-settings-panel]')];
        const activeTabInput = document.getElementById('active-settings-tab');

        function activateSettingsTab(tabName, focus = false) {
            tabButtons.forEach((button) => {
                const isActive = button.dataset.settingsTab === tabName;
                button.setAttribute('aria-selected', String(isActive));
                button.tabIndex = isActive ? 0 : -1;
                button.classList.toggle('border-[#0757df]', isActive);
                button.classList.toggle('text-[#0757df]', isActive);
                button.classList.toggle('font-bold', isActive);
                button.classList.toggle('border-transparent', !isActive);
                button.classList.toggle('text-slate-500', !isActive);
                button.classList.toggle('font-semibold', !isActive);
            });

            tabPanels.forEach((panel) => {
                const isActive = panel.dataset.settingsPanel === tabName;
                panel.hidden = !isActive;
                panel.classList.toggle('hidden', !isActive);
                panel.classList.toggle('grid', isActive);
            });

            if (activeTabInput) {
                activeTabInput.value = tabName;
            }

            if (focus) {
                tabButtons.find((button) => button.dataset.settingsTab === tabName)?.focus();
            }
        }

        tabButtons.forEach((button, index) => {
            button.addEventListener('click', () => activateSettingsTab(button.dataset.settingsTab));
            button.addEventListener('keydown', (event) => {
                if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) {
                    return;
                }

                event.preventDefault();
                const nextIndex = event.key === 'Home'
                    ? 0
                    : event.key === 'End'
                        ? tabButtons.length - 1
                        : (index + (event.key === 'ArrowRight' ? 1 : -1) + tabButtons.length) % tabButtons.length;

                activateSettingsTab(tabButtons[nextIndex].dataset.settingsTab, true);
            });
        });

        const requestedTab = activeTabInput?.value;
        const initialTab = tabButtons.some((button) => button.dataset.settingsTab === requestedTab)
            ? requestedTab
            : 'profile';

        activateSettingsTab(initialTab);

        document.getElementById('logo')?.addEventListener('change', (event) => {
            const file = event.target.files?.[0];
            const preview = document.getElementById('logo-preview');

            if (file && preview) {
                preview.src = URL.createObjectURL(file);
            }
        });
    </script>
@endpush
