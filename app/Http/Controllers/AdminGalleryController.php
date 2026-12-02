<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Services\PublicImageStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AdminGalleryController extends Controller
{
    public function index(): View
    {
        return view('admin.gallery.index', [
            'galleries' => Gallery::query()->latest('created_at')->paginate(12),
            'categories' => Gallery::query()
                ->select('category')
                ->distinct()
                ->orderBy('category')
                ->pluck('category'),
        ]);
    }

    public function store(Request $request, PublicImageStorage $images): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'caption' => ['nullable', 'string', 'max:1000'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $image = $validated['image'];
        unset($validated['image']);
        $imagePath = $images->store($image, 'gallery');
        $validated['image_path'] = $imagePath;

        try {
            DB::transaction(fn (): Gallery => Gallery::query()->create($validated));
        } catch (QueryException $exception) {
            $images->delete($imagePath, 'gallery');

            throw $exception;
        }

        return redirect()
            ->route('admin.gallery.index')
            ->with('status', 'Foto berhasil ditambahkan ke galeri.');
    }

    public function destroy(Gallery $gallery, PublicImageStorage $images): RedirectResponse
    {
        $imagePath = $gallery->image_path;

        DB::transaction(function () use ($gallery): void {
            if (! $gallery->delete()) {
                throw new RuntimeException('Foto galeri tidak dapat dihapus.');
            }
        });

        $images->delete($imagePath, 'gallery');

        return redirect()
            ->route('admin.gallery.index')
            ->with('status', 'Foto berhasil dihapus.');
    }

}
