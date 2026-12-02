<?php

namespace Tests\Feature;

use App\Models\Gallery;
use App\Models\Post;
use App\Models\SchoolProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_from_cms_pages(): void
    {
        $this->get(route('admin.posts.index'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.gallery.index'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.settings.edit'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_render_cms_management_screens(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.posts.index'))
            ->assertOk()
            ->assertSee('Daftar berita');

        $this->get(route('admin.posts.create'))
            ->assertOk()
            ->assertSee('Konten berita');

        $this->get(route('admin.gallery.index'))
            ->assertOk()
            ->assertSee('Unggah foto kegiatan');

        $this->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('Informasi SPMB')
            ->assertSee('Nomor WhatsApp admin SPMB');
    }

    public function test_gallery_category_dropdown_lists_existing_categories_and_accepts_new_values(): void
    {
        Gallery::query()->create([
            'title' => 'Eksperimen',
            'category' => 'Eksperimen Sains',
            'image_path' => 'gallery/experiment.jpg',
        ]);

        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.gallery.index'))
            ->assertOk()
            ->assertSee('list="gallery-categories"', false)
            ->assertSee('<option value="Eksperimen Sains">', false);

        Storage::fake('public');

        $this->actingAs($admin)
            ->post(route('admin.gallery.store'), [
                'title' => 'Kegiatan Baru',
                'category' => 'Kategori Manual',
                'image' => UploadedFile::fake()->image('manual-category.jpg'),
            ])
            ->assertRedirect(route('admin.gallery.index'));

        $this->assertDatabaseHas('galleries', [
            'title' => 'Kegiatan Baru',
            'category' => 'Kategori Manual',
        ]);
    }

    public function test_admin_can_create_a_published_post_and_public_content_is_escaped(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.posts.store'), [
                'title' => 'Kabar Kegiatan Sekolah',
                'category' => 'Kegiatan',
                'content' => '<script>alert("unsafe")</script>',
                'is_published' => '1',
                'thumbnail' => UploadedFile::fake()->image('thumbnail.jpg'),
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->sole();

        $this->assertModelExists($post);
        $this->assertTrue($post->is_published);
        $this->assertSame('kabar-kegiatan-sekolah', $post->slug);
        Storage::disk('public')->assertExists($post->thumbnail);

        $this->get(route('news.show', $post->slug))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(&quot;unsafe&quot;)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert("unsafe")</script>', false);
    }

    public function test_updating_a_post_thumbnail_removes_the_previous_managed_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('news/old.jpg', 'old image');
        $admin = User::factory()->create();
        $post = Post::query()->create([
            'title' => 'Berita Lama',
            'slug' => 'berita-lama',
            'category' => 'Kegiatan',
            'content' => 'Isi berita.',
            'thumbnail' => 'news/old.jpg',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.posts.update', $post), [
                'title' => 'Berita Diperbarui',
                'category' => 'Informasi',
                'content' => 'Isi yang diperbarui.',
                'is_published' => '0',
                'thumbnail' => UploadedFile::fake()->image('new.jpg'),
            ])
            ->assertRedirect(route('admin.posts.edit', $post));

        $post->refresh();

        $this->assertSame('berita-lama', $post->slug);
        $this->assertFalse($post->is_published);
        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Berita Diperbarui',
        ]);
        Storage::disk('public')->assertMissing('news/old.jpg');
        Storage::disk('public')->assertExists($post->thumbnail);
    }

    public function test_deleting_a_post_removes_its_managed_thumbnail(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('news/delete-me.jpg', 'image');
        $admin = User::factory()->create();
        $post = Post::query()->create([
            'title' => 'Berita Hapus',
            'slug' => 'berita-hapus',
            'category' => 'Kegiatan',
            'content' => 'Isi berita.',
            'thumbnail' => 'news/delete-me.jpg',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.posts.destroy', $post))
            ->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        Storage::disk('public')->assertMissing('news/delete-me.jpg');
    }

    public function test_admin_can_upload_and_delete_a_gallery_photo(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.gallery.store'), [
                'title' => 'Eksperimen Sains',
                'category' => 'Pembelajaran',
                'caption' => 'Siswa mencoba eksperimen.',
                'image' => UploadedFile::fake()->image('science.webp'),
            ])
            ->assertRedirect(route('admin.gallery.index'));

        $gallery = Gallery::query()->sole();
        $this->assertModelExists($gallery);
        $this->assertSame('Eksperimen Sains', $gallery->title);
        Storage::disk('public')->assertExists($gallery->image_path);

        $this->actingAs($admin)
            ->delete(route('admin.gallery.destroy', $gallery))
            ->assertRedirect(route('admin.gallery.index'));

        $this->assertDatabaseMissing('galleries', ['id' => $gallery->id]);
        Storage::disk('public')->assertMissing($gallery->image_path);
    }

    public function test_gallery_upload_rejects_images_larger_than_two_megabytes(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.gallery.index'))
            ->post(route('admin.gallery.store'), [
                'title' => 'Foto Terlalu Besar',
                'category' => 'Kegiatan',
                'image' => UploadedFile::fake()->image('large.jpg')->size(2049),
            ])
            ->assertRedirect(route('admin.gallery.index'))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('galleries', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('gallery'));
    }

    public function test_admin_can_save_profile_program_spmb_and_logo_content(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('school/old-logo.png', 'old logo');
        $admin = User::factory()->create();
        SchoolProfile::query()->create([
            'about' => 'Tentang lama.',
            'logo_path' => 'school/old-logo.png',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'about' => 'Sejarah Firnas Tech School.',
                'vision' => 'Menjadi sekolah berkarakter.',
                'mission' => 'Belajar dan bertumbuh.',
                'curriculum' => 'Kurikulum berbasis proyek.',
                'education_programs' => [
                    'preschool' => ['description' => 'Program Preschool terbaru.'],
                    'sd' => ['description' => 'Program SD terbaru.'],
                    'smp' => ['description' => 'Program SMP terbaru.'],
                    'sma' => ['description' => 'Program SMA terbaru.'],
                ],
                'spmb_info' => [
                    'introduction' => 'Pendaftaran tahun ajaran baru.',
                ],
                'spmb_flow_text' => "Isi formulir\nVerifikasi berkas",
                'spmb_requirements_text' => "Kartu keluarga\nAkta kelahiran",
                'spmb_schedules_text' => "Gelombang 1: Januari 2027\nGelombang 2: Maret 2027",
                'contact_whatsapp' => '6281234567890',
                'logo' => UploadedFile::fake()->image('school-logo.png'),
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $profile = SchoolProfile::query()->sole();
        $this->assertModelExists($profile);
        $this->assertSame('Sejarah Firnas Tech School.', $profile->about);
        $this->assertSame('Program SD terbaru.', $profile->education_programs['sd']['description']);
        $this->assertSame(['Isi formulir', 'Verifikasi berkas'], $profile->spmb_info['flow']);
        $this->assertSame(['Kartu keluarga', 'Akta kelahiran'], $profile->spmb_info['requirements']);
        $this->assertSame('6281234567890', $profile->contact_info['whatsapp']);
        Storage::disk('public')->assertMissing('school/old-logo.png');
        Storage::disk('public')->assertExists($profile->logo_path);

        $this->get(route('profile'))
            ->assertOk()
            ->assertSee('Sejarah Firnas Tech School.')
            ->assertSee('Program Preschool terbaru.')
            ->assertSee('/storage/'.$profile->logo_path, false);

        $this->get(route('registrations.create'))
            ->assertOk()
            ->assertSee('/storage/'.$profile->logo_path, false);

        $this->get(route('spmb'))
            ->assertOk()
            ->assertSee('Gelombang 1: Januari 2027')
            ->assertSee('Akta kelahiran')
            ->assertSee('href="https://wa.me/6281234567890"', false);
    }

    public function test_profile_settings_validate_whatsapp_contact_before_saving(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.settings.edit'))
            ->put(route('admin.settings.update'), [
                'contact_whatsapp' => 'not-a-phone-number',
            ])
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHasErrors('contact_whatsapp');

        $this->assertDatabaseCount('school_profiles', 0);
    }
}
