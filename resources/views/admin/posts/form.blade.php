@extends('layouts.admin')

@php($isEditing = $post !== null)
@section('title', $isEditing ? 'Edit Berita' : 'Buat Berita')
@section('page_title', $isEditing ? 'Edit Berita' : 'Buat Berita')
@section('page_description', 'Isi informasi berita. Konten ditampilkan sebagai teks biasa pada halaman publik.')

@section('content')
    @if (session('status'))
        <p role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <div role="alert" class="rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
            <p class="font-bold">Periksa kembali formulir:</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ $isEditing ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
        enctype="multipart/form-data"
        class="grid gap-6 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7"
    >
        @csrf
        @if ($isEditing)
            @method('PUT')
        @endif

        <div class="grid gap-5 md:grid-cols-2">
            <div class="grid content-start gap-2">
                <label for="title" class="text-sm font-bold text-slate-800">Judul berita</label>
                <input id="title" name="title" type="text" value="{{ old('title', $post?->title) }}" required maxlength="255" class="min-h-12 rounded-xl border border-slate-300 px-4 text-sm focus:border-[#0757df] focus:outline-none focus:ring-2 focus:ring-[#0757df]/20">
                @error('title') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="grid content-start gap-2">
                <label for="category" class="text-sm font-bold text-slate-800">Kategori</label>
                <input id="category" name="category" type="text" value="{{ old('category', $post?->category) }}" required maxlength="100" placeholder="Contoh: Kegiatan Siswa" class="min-h-12 rounded-xl border border-slate-300 px-4 text-sm focus:border-[#0757df] focus:outline-none focus:ring-2 focus:ring-[#0757df]/20">
                @error('category') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-2">
            <label for="content" class="text-sm font-bold text-slate-800">Konten berita</label>
            <textarea id="content" name="content" rows="12" required maxlength="100000" class="rounded-xl border border-slate-300 px-4 py-3 text-sm leading-6 focus:border-[#0757df] focus:outline-none focus:ring-2 focus:ring-[#0757df]/20">{{ old('content', $post?->content) }}</textarea>
            <p class="text-xs text-slate-500">Gunakan baris baru untuk memisahkan paragraf.</p>
            @error('content') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 md:grid-cols-[minmax(0,1fr)_16rem]">
            <div class="grid content-start gap-2">
                <label for="thumbnail" class="text-sm font-bold text-slate-800">Foto thumbnail (opsional, maksimal 2 MB)</label>
                <input id="thumbnail" name="thumbnail" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-xl border border-slate-300 px-4 py-3 text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:font-semibold file:text-blue-700">
                @error('thumbnail') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
                @if ($isEditing && $thumbnailUrl)
                    <p class="text-xs text-slate-500">Thumbnail saat ini akan diganti ketika Anda mengunggah foto baru.</p>
                @endif
            </div>
            <div class="grid content-start gap-2">
                <span class="text-sm font-bold text-slate-800">Pratinjau</span>
                <img
                    id="thumbnail-preview"
                    src="{{ $thumbnailUrl ?? '' }}"
                    alt="Pratinjau thumbnail berita"
                    class="{{ $thumbnailUrl ? '' : 'hidden' }} aspect-video w-full rounded-xl bg-slate-100 object-contain"
                >
                <div id="thumbnail-placeholder" class="{{ $thumbnailUrl ? 'hidden' : '' }} grid aspect-video place-items-center rounded-xl bg-slate-100 text-sm text-slate-400">Belum ada thumbnail</div>
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="grid content-start gap-2">
                <label for="published_at" class="text-sm font-bold text-slate-800">Tanggal publikasi</label>
                <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $post?->published_at?->format('Y-m-d\TH:i')) }}" class="min-h-12 rounded-xl border border-slate-300 px-4 text-sm focus:border-[#0757df] focus:outline-none focus:ring-2 focus:ring-[#0757df]/20">
                <p class="text-xs text-slate-500">Jika dikosongkan saat berita dipublikasikan, waktu sekarang akan digunakan.</p>
                @error('published_at') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <label for="is_published" class="flex min-h-12 items-center gap-3 self-start rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-800">
                <input id="is_published" name="is_published" type="checkbox" value="1" @checked(old('is_published', $post?->is_published ?? false)) class="size-5 rounded border-slate-300 text-[#0757df] focus:ring-[#0757df]">
                Publikasikan berita
            </label>
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.posts.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#0757df] px-5 py-3 text-sm font-bold text-white hover:bg-[#0648bb]">Simpan berita</button>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        document.getElementById('thumbnail')?.addEventListener('change', (event) => {
            const file = event.target.files?.[0];
            const preview = document.getElementById('thumbnail-preview');
            const placeholder = document.getElementById('thumbnail-placeholder');

            if (!file || !preview || !placeholder) {
                return;
            }

            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        });
    </script>
@endpush
