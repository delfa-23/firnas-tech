<?php

namespace Tests\Feature;

use App\Models\Gallery;
use App\Models\Post;
use App\Models\Registration;
use App\Models\SchoolProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_homepage_renders_the_school_sections_and_public_content(): void
    {
        Post::query()->create([
            'title' => 'Belajar Bersama',
            'slug' => 'belajar-bersama',
            'category' => 'Kegiatan',
            'content' => 'Siswa belajar dan berkolaborasi.',
            'is_published' => true,
        ]);
        Gallery::query()->create([
            'title' => 'Kegiatan kelas',
            'category' => 'Pembelajaran',
            'image_path' => 'kelas.jpg',
        ]);

        $response = $this->get(route('home'))
            ->assertOk()
            ->assertSee('Masa depan')
            ->assertSee('dimulai')
            ->assertSee('rasa ingin tahu.')
            ->assertSee('Program Pendidikan')
            ->assertSee(route('registrations.create', ['jenjang' => 'SD']))
            ->assertSee('Belajar Bersama')
            ->assertSee('Kegiatan kelas')
            ->assertSee('<section id="kontak"', false);

        $this->assertSame(1, substr_count($response->getContent(), 'id="kontak"'));
    }

    public function test_homepage_shows_the_most_recent_news_first(): void
    {
        foreach (range(1, 4) as $postNumber) {
            Post::query()->create([
                'title' => "Kabar {$postNumber}",
                'slug' => "kabar-{$postNumber}",
                'category' => 'Kegiatan',
                'content' => "Isi kabar {$postNumber}.",
                'is_published' => true,
                'published_at' => now()->subHours($postNumber),
            ]);
        }

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Kabar 1')
            ->assertDontSee('Kabar 4');
    }

    public function test_homepage_shows_news_published_in_jakarta_local_time(): void
    {
        $post = Post::query()->create([
            'title' => 'Berita baru WIB',
            'slug' => 'berita-baru-wib',
            'category' => 'Kegiatan',
            'content' => 'Berita yang dijadwalkan dalam waktu Jakarta.',
            'is_published' => true,
            'published_at' => now('Asia/Jakarta')->subMinute(),
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($post->title);

        $this->get(route('news.show', $post->slug))
            ->assertOk()
            ->assertSee($post->title);
    }

    public function test_profile_page_displays_persisted_school_content(): void
    {
        SchoolProfile::query()->create([
            'about' => 'Sejarah Firnas dari data profil.',
            'vision' => 'Visi yang disimpan di database.',
            'mission' => 'Misi yang disimpan di database.',
            'curriculum' => 'Kurikulum berbasis proyek.',
            'education_programs' => [
                'sma' => [
                    'name' => 'Firnas SMA',
                    'description' => 'Program SMA dari database.',
                ],
            ],
        ]);

        $this->get(route('profile'))
            ->assertOk()
            ->assertSee('Sejarah Firnas dari data profil.')
            ->assertSee('Visi yang disimpan di database.')
            ->assertSee('Kurikulum berbasis proyek.')
            ->assertSee('Firnas SMA')
            ->assertSee('Program SMA dari database.');
    }

    public function test_gallery_page_mounts_the_react_viewer_with_gallery_data(): void
    {
        Gallery::query()->create([
            'title' => 'Pameran karya',
            'category' => 'Project',
            'image_path' => 'pameran.jpg',
            'caption' => 'Karya siswa dipamerkan.',
        ]);

        $this->get(route('gallery'))
            ->assertOk()
            ->assertSee('gallery-viewer-root')
            ->assertSee('Pameran karya')
            ->assertSee('Project');
    }

    public function test_news_pages_only_show_published_posts_that_are_not_scheduled_for_the_future(): void
    {
        $publishedPost = Post::query()->create([
            'title' => 'Kabar terbaru',
            'slug' => 'kabar-terbaru',
            'category' => 'Kegiatan',
            'content' => 'Berita sekolah yang sudah terbit.',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);

        $draftPost = Post::query()->create([
            'title' => 'Berita draft',
            'slug' => 'berita-draft',
            'category' => 'Informasi',
            'content' => 'Berita yang belum terbit.',
            'is_published' => false,
        ]);

        $scheduledPost = Post::query()->create([
            'title' => 'Berita terjadwal',
            'slug' => 'berita-terjadwal',
            'category' => 'Informasi',
            'content' => 'Berita masa depan.',
            'is_published' => true,
            'published_at' => now()->addDay(),
        ]);

        $this->get(route('news.index'))
            ->assertOk()
            ->assertSee('Kabar terbaru')
            ->assertDontSee('Berita draft')
            ->assertDontSee('Berita terjadwal');

        $this->get(route('news.show', $publishedPost->slug))
            ->assertOk()
            ->assertSee('property="og:type" content="article"', false)
            ->assertSee('Berita sekolah yang sudah terbit.');

        $this->get(route('news.show', $draftPost->slug))->assertNotFound();
        $this->get(route('news.show', $scheduledPost->slug))->assertNotFound();
    }

    public function test_news_index_paginates_published_posts(): void
    {
        foreach (range(1, 10) as $postNumber) {
            Post::query()->create([
                'title' => "Berita {$postNumber}",
                'slug' => "berita-{$postNumber}",
                'category' => 'Kegiatan',
                'content' => "Isi berita {$postNumber}.",
                'is_published' => true,
                'published_at' => now()->subMinutes($postNumber),
            ]);
        }

        $this->get(route('news.index'))
            ->assertOk()
            ->assertSee('Berita 1')
            ->assertDontSee('Berita 10')
            ->assertSee('rel="next"', false);

        $this->get(route('news.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Berita 10');
    }

    public function test_spmb_page_includes_dynamic_information_and_an_online_registration_form(): void
    {
        SchoolProfile::query()->create([
            'spmb_info' => [
                'flow' => [
                    ['title' => 'Isi formulir', 'description' => 'Lengkapi data calon siswa.'],
                ],
                'requirements' => ['Kartu keluarga'],
                'schedules' => [
                    ['name' => 'Gelombang 1', 'start_date' => '2026-01-01', 'end_date' => '2026-02-01'],
                ],
            ],
        ]);

        $this->get(route('spmb'))
            ->assertOk()
            ->assertSee('Isi formulir')
            ->assertSee('Kartu keluarga')
            ->assertSee('Gelombang 1')
            ->assertSee('id="formulir"', false)
            ->assertSee(route('registrations.create'))
            ->assertSee(route('registrations.store'));
    }

    public function test_a_valid_online_registration_is_saved_with_a_pending_status_and_unique_code(): void
    {
        $this->post(route('registrations.store'), [
            'education_level' => 'SMP',
            'student_name' => 'Alya Firnas',
            'birth_place' => 'Bandung',
            'birth_date' => '2014-06-15',
            'gender' => 'female',
            'parent_guardian_name' => 'Orang Tua Alya',
            'phone' => '081234567890',
            'email' => 'orangtua@example.com',
            'address' => 'Jl. Pendidikan No. 1',
            'previous_school' => 'SD Firnas',
        ])->assertRedirect(route('spmb').'#formulir');

        $registration = Registration::query()->sole();

        $this->assertSame('Alya Firnas', $registration->student_name);
        $this->assertSame('pending', $registration->status);
        $this->assertMatchesRegularExpression('/^FTS-\d{4}-[A-Z0-9]{4}$/', $registration->registration_code);
    }

    public function test_invalid_online_registration_returns_validation_errors_without_saving(): void
    {
        $this->from(route('spmb').'#formulir')
            ->post(route('registrations.store'), [
                'education_level' => 'University',
                'student_name' => '',
            ])
            ->assertRedirect(route('spmb').'#formulir')
            ->assertSessionHasErrors([
                'education_level',
                'student_name',
                'birth_place',
                'birth_date',
                'gender',
                'parent_guardian_name',
                'phone',
                'email',
                'address',
            ]);

        $this->assertDatabaseCount('registrations', 0);
    }
}
