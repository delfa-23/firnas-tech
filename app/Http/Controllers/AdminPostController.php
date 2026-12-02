<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Services\PublicImageStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use RuntimeException;

class AdminPostController extends Controller
{
    public function index(): View
    {
        return view('admin.posts.index', [
            'posts' => Post::query()->latest('created_at')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.form', [
            'post' => null,
            'thumbnailUrl' => null,
        ]);
    }

    public function store(Request $request, PublicImageStorage $images): RedirectResponse
    {
        $validated = $request->validate($this->validationRules());
        $thumbnail = $validated['thumbnail'] ?? null;
        unset($validated['thumbnail']);

        $isPublished = $request->boolean('is_published');
        $validated['slug'] = $this->uniqueSlug($validated['title']);
        $validated['is_published'] = $isPublished;
        $validated['published_at'] = $this->publicationDate(
            $validated['published_at'] ?? null,
            $isPublished,
        );
        $validated['thumbnail'] = null;
        $thumbnailPath = null;

        if ($thumbnail instanceof UploadedFile) {
            $thumbnailPath = $images->store($thumbnail, 'news');
            $validated['thumbnail'] = $thumbnailPath;
        }

        try {
            DB::transaction(fn (): Post => Post::query()->create($validated));
        } catch (QueryException $exception) {
            $images->delete($thumbnailPath, 'news');

            throw $exception;
        }

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Berita berhasil dibuat.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', [
            'post' => $post,
            'thumbnailUrl' => $this->thumbnailUrl($post->thumbnail),
        ]);
    }

    public function update(Request $request, Post $post, PublicImageStorage $images): RedirectResponse
    {
        $validated = $request->validate($this->validationRules());
        $thumbnail = $validated['thumbnail'] ?? null;
        unset($validated['thumbnail']);

        $oldThumbnail = $post->thumbnail;
        $newThumbnail = null;
        $isPublished = $request->boolean('is_published');
        $validated['slug'] = $post->slug;
        $validated['is_published'] = $isPublished;
        $validated['published_at'] = $this->publicationDate(
            $validated['published_at'] ?? null,
            $isPublished,
        );

        if ($thumbnail instanceof UploadedFile) {
            $newThumbnail = $images->store($thumbnail, 'news');
            $validated['thumbnail'] = $newThumbnail;
        }

        try {
            DB::transaction(function () use ($post, $validated): void {
                $post->update($validated);
            });
        } catch (QueryException $exception) {
            $images->delete($newThumbnail, 'news');

            throw $exception;
        }

        if ($newThumbnail !== null && $oldThumbnail !== $newThumbnail) {
            $images->delete($oldThumbnail, 'news');
        }

        return redirect()
            ->route('admin.posts.edit', $post)
            ->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(Post $post, PublicImageStorage $images): RedirectResponse
    {
        $thumbnail = $post->thumbnail;

        DB::transaction(function () use ($post): void {
            if (! $post->delete()) {
                throw new RuntimeException('Berita tidak dapat dihapus.');
            }
        });

        $images->delete($thumbnail, 'news');

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Berita berhasil dihapus.');
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function validationRules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'content' => ['required', 'string', 'max:100000'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['sometimes', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    private function uniqueSlug(string $title): string
    {
        $baseSlug = Str::slug($title) ?: 'berita';
        $slug = $baseSlug;
        $suffix = 2;

        while (Post::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    private function publicationDate(?string $publishedAt, bool $isPublished): ?string
    {
        if ($publishedAt !== null && $publishedAt !== '') {
            return Carbon::parse($publishedAt)->toDateTimeString();
        }

        return $isPublished ? now('Asia/Jakarta')->toDateTimeString() : null;
    }

    private function thumbnailUrl(?string $thumbnail): ?string
    {
        if ($thumbnail === null) {
            return null;
        }

        return filter_var($thumbnail, FILTER_VALIDATE_URL)
            ? $thumbnail
            : Storage::disk('public')->url($thumbnail);
    }
}
