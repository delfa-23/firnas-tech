@extends('layouts.admin')

@section('title', 'Kelola Berita')
@section('page_title', 'Kelola Berita')
@section('page_description', 'Buat, perbarui, dan atur status publikasi berita sekolah.')

@section('content')
    @if (session('status'))
        <p role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800">{{ session('status') }}</p>
    @endif

    <section class="grid gap-5 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-[#122b53]">Daftar berita</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $posts->total() }} berita tersimpan</p>
            </div>
            <a href="{{ route('admin.posts.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#0757df] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#0648bb]">
                Buat berita
            </a>
        </div>

        @if ($posts->isEmpty())
            <p class="rounded-2xl bg-slate-50 px-5 py-8 text-center text-sm text-slate-600">Belum ada berita. Buat berita pertama untuk ditampilkan di website.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-left text-sm">
                    <thead class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th scope="col" class="px-3 py-3 font-bold">Berita</th>
                            <th scope="col" class="px-3 py-3 font-bold">Kategori</th>
                            <th scope="col" class="px-3 py-3 font-bold">Status</th>
                            <th scope="col" class="px-3 py-3 font-bold">Tanggal publikasi</th>
                            <th scope="col" class="px-3 py-3 font-bold"><span class="sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($posts as $post)
                            <tr>
                                <td class="px-3 py-4">
                                    <div class="flex items-center gap-3">
                                        @if ($post->thumbnail)
                                            <img
                                                src="{{ filter_var($post->thumbnail, FILTER_VALIDATE_URL) ? $post->thumbnail : Illuminate\Support\Facades\Storage::disk('public')->url($post->thumbnail) }}"
                                                alt=""
                                                class="size-14 shrink-0 rounded-xl bg-slate-100 object-contain"
                                                loading="lazy"
                                            >
                                        @else
                                            <div aria-hidden="true" class="grid size-14 shrink-0 place-items-center rounded-xl bg-slate-100 text-xs font-bold text-slate-400">FTS</div>
                                        @endif
                                        <span class="grid gap-1">
                                            <span class="font-bold text-slate-900">{{ $post->title }}</span>
                                            <span class="text-xs text-slate-500">/{{ $post->slug }}</span>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-3 py-4 text-slate-600">{{ $post->category }}</td>
                                <td class="px-3 py-4">
                                    @if ($post->is_published)
                                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">Published</span>
                                    @else
                                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">Draft</span>
                                    @endif
                                </td>
                                <td class="px-3 py-4 text-slate-600">
                                    {{ $post->published_at?->translatedFormat('d M Y') ?? 'Belum dijadwalkan' }}
                                </td>
                                <td class="px-3 py-4">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('admin.posts.edit', $post) }}" class="font-semibold text-[#0757df] hover:underline">Edit</a>
                                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Hapus berita ini beserta thumbnail-nya?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-semibold text-red-700 hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $posts->links() }}
        @endif
    </section>
@endsection
