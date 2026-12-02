@extends('layouts.admin')

@section('title', 'Kelola Galeri')
@section('page_title', 'Kelola Galeri')
@section('page_description', 'Unggah dokumentasi kegiatan sekolah dan kelola foto yang ditampilkan di website.')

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

    <section class="grid gap-5 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <h2 class="text-lg font-bold text-[#122b53]">Unggah foto kegiatan</h2>
        <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" class="grid gap-5 md:grid-cols-2">
            @csrf
            <div class="grid content-start gap-2">
                <label for="title" class="text-sm font-bold text-slate-800">Judul foto</label>
                <input id="title" name="title" type="text" value="{{ old('title') }}" required maxlength="255" class="min-h-12 rounded-xl border border-slate-300 px-4 text-sm focus:border-[#0757df] focus:outline-none focus:ring-2 focus:ring-[#0757df]/20">
                @error('title') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div class="grid content-start gap-2">
                <label for="category" class="text-sm font-bold text-slate-800">Kategori kegiatan</label>
                <input id="category" name="category" type="text" value="{{ old('category') }}" list="gallery-categories" required maxlength="100" placeholder="Pilih atau ketik kategori baru" class="min-h-12 rounded-xl border border-slate-300 px-4 text-sm focus:border-[#0757df] focus:outline-none focus:ring-2 focus:ring-[#0757df]/20">
                <datalist id="gallery-categories">
                    @foreach ($categories as $category)
                        <option value="{{ $category }}">
                    @endforeach
                </datalist>
                <p class="text-xs text-slate-500">Pilih kategori yang sudah ada atau ketik kategori baru.</p>
                @error('category') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div class="grid content-start gap-2">
                <label for="caption" class="text-sm font-bold text-slate-800">Keterangan singkat (opsional)</label>
                <textarea id="caption" name="caption" rows="3" maxlength="1000" class="rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#0757df] focus:outline-none focus:ring-2 focus:ring-[#0757df]/20">{{ old('caption') }}</textarea>
                @error('caption') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div class="grid content-start gap-2">
                <label for="image" class="text-sm font-bold text-slate-800">File foto (JPG, PNG, WebP; maksimal 2 MB)</label>
                <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" required class="block w-full rounded-xl border border-slate-300 px-4 py-3 text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:font-semibold file:text-blue-700">
                @error('image') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
                <img id="gallery-preview" alt="Pratinjau foto" class="hidden aspect-video w-full rounded-xl bg-slate-100 object-contain">
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#0757df] px-5 py-3 text-sm font-bold text-white hover:bg-[#0648bb]">Unggah foto</button>
            </div>
        </form>
    </section>

    <section class="grid gap-5">
        <div>
            <h2 class="text-lg font-bold text-[#122b53]">Foto galeri</h2>
            <p class="mt-1 text-sm text-slate-500">{{ $galleries->total() }} foto tersimpan</p>
        </div>

        @if ($galleries->isEmpty())
            <p class="rounded-2xl border border-slate-200 bg-white px-5 py-8 text-center text-sm text-slate-600">Belum ada foto kegiatan.</p>
        @else
            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($galleries as $gallery)
                    <article class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                        <img
                            src="{{ filter_var($gallery->image_path, FILTER_VALIDATE_URL) ? $gallery->image_path : Illuminate\Support\Facades\Storage::disk('public')->url($gallery->image_path) }}"
                            alt="{{ $gallery->title }}"
                            class="aspect-[4/3] w-full bg-slate-100 object-contain"
                            loading="lazy"
                        >
                        <div class="grid gap-3 p-5">
                            <div class="grid gap-1">
                                <h3 class="font-bold text-slate-900">{{ $gallery->title }}</h3>
                                <p class="text-xs font-semibold text-[#0757df]">{{ $gallery->category }}</p>
                                @if ($gallery->caption)
                                    <p class="text-sm leading-6 text-slate-600">{{ $gallery->caption }}</p>
                                @endif
                            </div>
                            <form method="POST" action="{{ route('admin.gallery.destroy', $gallery) }}" onsubmit="return confirm('Hapus foto ini dari galeri?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-red-200 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">Hapus foto</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
            {{ $galleries->links() }}
        @endif
    </section>
@endsection

@push('scripts')
    <script>
        document.getElementById('image')?.addEventListener('change', (event) => {
            const file = event.target.files?.[0];
            const preview = document.getElementById('gallery-preview');

            if (!file || !preview) {
                return;
            }

            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        });
    </script>
@endpush
