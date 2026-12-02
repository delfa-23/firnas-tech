<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Post;
use App\Models\SchoolProfile;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublicPageController extends Controller
{
    /**
     * @return array<string, mixed>
     */
    private function defaultPrograms(): array
    {
        return [
            'preschool' => [
                'name' => 'Pre-School',
                'label' => '01 / EARLY YEARS',
                'description' => 'Pembelajaran motorik, sensorik, sosial-emosional, bahasa, dan kemandirian anak.',
            ],
            'sd' => [
                'name' => 'Sekolah Dasar',
                'label' => '02 / FOUNDATIONAL',
                'description' => 'Mengembangkan kemampuan akademik, kreativitas, karakter, dan keterampilan hidup.',
            ],
            'smp' => [
                'name' => 'SMP',
                'label' => '03 / DEVELOPMENT',
                'description' => 'Mengembangkan berpikir kritis, pemecahan masalah, dan kemandirian belajar.',
            ],
            'sma' => [
                'name' => 'SMA',
                'label' => '04 / FUTURE READY',
                'description' => 'Penguatan kompetensi, kreativitas, keterampilan digital, dan kesiapan masa depan.',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function profileData(?SchoolProfile $schoolProfile): array
    {
        $profile = $schoolProfile?->toArray() ?? [];
        $storedPrograms = is_array($profile['education_programs'] ?? null)
            ? $profile['education_programs']
            : [];
        $programs = array_replace_recursive($this->defaultPrograms(), $storedPrograms);

        return [
            'schoolProfile' => $schoolProfile,
            'schoolLogoUrl' => $schoolProfile?->logo_path
                ? $this->imageUrl($schoolProfile->logo_path)
                : null,
            'contactInfo' => array_merge([
                'phone' => '0812 6374 8812',
                'whatsapp' => '6281263748812',
                'contact_person' => 'Dinda Astuti',
                'email' => 'firnastechschool@gmail.com',
                'instagram' => '@firnastechschool',
                'instagram_url' => 'https://instagram.com/firnastechschool',
                'npsn' => 'P2971342',
            ], is_array($profile['contact_info'] ?? null) ? $profile['contact_info'] : []),
            'programs' => $programs,
        ];
    }

    public function home(): View
    {
        $schoolProfile = SchoolProfile::query()->first();
        $recentPosts = $this->publishedPosts()
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->limit(3)
            ->get()
            ->map(fn (Post $post): array => [
                'title' => $post->title,
                'slug' => $post->slug,
                'category' => $post->category,
                'content' => $post->content,
                'published_label' => ($post->published_at ?? $post->created_at)->translatedFormat('d M Y'),
                'thumbnail_url' => $post->thumbnail ? $this->imageUrl($post->thumbnail) : null,
                'is_example' => false,
            ]);

        if ($recentPosts->isEmpty()) {
            $recentPosts = collect([
                [
                    'title' => 'Belajar Melalui Proyek dan Presentasi Karya',
                    'slug' => null,
                    'category' => 'Kegiatan Siswa · Contoh',
                    'content' => 'Contoh artikel untuk mendokumentasikan proses belajar, kolaborasi, dan keberanian siswa berbagi ide.',
                    'published_label' => 'Contoh artikel',
                    'thumbnail_url' => asset('images/student-3.jpg'),
                    'is_example' => true,
                ],
                [
                    'title' => 'Mengembangkan Rasa Ingin Tahu Lewat Eksperimen',
                    'slug' => null,
                    'category' => 'Eksplorasi · Contoh',
                    'content' => 'Contoh ruang cerita kegiatan eksplorasi dan pembelajaran berbasis pengalaman.',
                    'published_label' => 'Contoh artikel',
                    'thumbnail_url' => asset('images/student-2.jpg'),
                    'is_example' => true,
                ],
                [
                    'title' => 'Kolaborasi dan Karakter dalam Setiap Proses',
                    'slug' => null,
                    'category' => 'Prestasi & Karakter · Contoh',
                    'content' => 'Contoh artikel untuk mengangkat pencapaian, proses, dan nilai positif yang tumbuh di sekolah.',
                    'published_label' => 'Contoh artikel',
                    'thumbnail_url' => asset('images/student-4.jpg'),
                    'is_example' => true,
                ],
            ]);
        }

        $recentGallery = Gallery::query()
            ->latest()
            ->limit(4)
            ->get()
            ->map(fn (Gallery $image): array => [
                'title' => $image->title,
                'category' => $image->category,
                'caption' => $image->caption,
                'src' => $this->imageUrl($image->image_path),
                'is_example' => false,
            ]);

        if ($recentGallery->isEmpty()) {
            $recentGallery = collect([
                ['title' => 'Project & Eksperimen', 'category' => 'Student Moments', 'caption' => 'Ilustrasi kegiatan siswa', 'src' => asset('images/student-1.jpg'), 'is_example' => true],
                ['title' => 'Eksplorasi Teknologi', 'category' => 'Student Moments', 'caption' => 'Ilustrasi kegiatan siswa', 'src' => asset('images/student-2.jpg'), 'is_example' => true],
                ['title' => 'Presentasi Proyek', 'category' => 'Student Moments', 'caption' => 'Ilustrasi kegiatan siswa', 'src' => asset('images/student-3.jpg'), 'is_example' => true],
                ['title' => 'Kolaborasi & Life Skills', 'category' => 'Student Moments', 'caption' => 'Ilustrasi kegiatan siswa', 'src' => asset('images/student-4.jpg'), 'is_example' => true],
            ]);
        }

        return view('public.home', [
            ...$this->profileData($schoolProfile),
            'recentPosts' => $recentPosts,
            'recentGallery' => $recentGallery,
        ]);
    }

    public function profile(): View
    {
        return view('public.profile', $this->profileData(SchoolProfile::query()->first()));
    }

    public function gallery(): View
    {
        $images = Gallery::query()->latest()->get()->map(fn (Gallery $image): array => [
            'id' => $image->id,
            'title' => $image->title,
            'category' => $image->category,
            'caption' => $image->caption,
            'src' => $this->imageUrl($image->image_path),
        ]);

        return view('public.gallery', [
            ...$this->profileData(SchoolProfile::query()->first()),
            'images' => $images,
        ]);
    }

    public function news(): View
    {
        $posts = $this->publishedPosts()
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->paginate(9);

        return view('public.news.index', [
            ...$this->profileData(SchoolProfile::query()->first()),
            'posts' => $posts,
        ]);
    }

    public function showPost(Post $post): View
    {
        abort_unless($this->isPostAvailable($post), 404);

        $schoolProfile = SchoolProfile::query()->first();
        $description = Str::limit(trim(strip_tags($post->content)), 160);

        return view('public.news.show', [
            ...$this->profileData($schoolProfile),
            'post' => $post,
            'seoDescription' => $description !== '' ? $description : $post->title,
            'thumbnailUrl' => $post->thumbnail ? $this->imageUrl($post->thumbnail) : null,
        ]);
    }

    public function spmb(): View
    {
        $schoolProfile = SchoolProfile::query()->first();
        $profile = $schoolProfile?->toArray() ?? [];

        return view('public.spmb', [
            ...$this->profileData($schoolProfile),
            'spmbInfo' => is_array($profile['spmb_info'] ?? null) ? $profile['spmb_info'] : [],
        ]);
    }

    private function publishedPosts(): Builder
    {
        return Post::query()
            ->where('is_published', true)
            ->where(fn (Builder $query) => $query
                ->whereNull('published_at')
                ->orWhere('published_at', '<=', now('Asia/Jakarta')));
    }

    private function isPostAvailable(Post $post): bool
    {
        $publishedAt = $post->published_at?->format('Y-m-d H:i:s');

        return $post->is_published
            && ($publishedAt === null || $publishedAt <= now('Asia/Jakarta')->toDateTimeString());
    }

    private function imageUrl(string $path): string
    {
        return filter_var($path, FILTER_VALIDATE_URL)
            ? $path
            : Storage::disk('public')->url($path);
    }
}
