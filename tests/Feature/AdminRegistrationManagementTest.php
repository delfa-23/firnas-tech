<?php

namespace Tests\Feature;

use App\Models\Gallery;
use App\Models\Post;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRegistrationManagementTest extends TestCase
{
    use RefreshDatabase;

    private int $registrationCounter = 0;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_cannot_open_registration_management_or_its_api(): void
    {
        $registration = $this->createRegistration();

        $this->get(route('admin.registrations.index'))
            ->assertRedirect(route('admin.login'));

        $this->getJson(route('admin.registrations.api.index'))
            ->assertUnauthorized();

        $this->patchJson(route('admin.registrations.api.update', $registration), [
            'status' => 'verified',
        ])->assertUnauthorized();
    }

    public function test_admin_dashboard_summarizes_registrations_posts_and_gallery_photos(): void
    {
        $admin = User::factory()->create();
        $this->createRegistration(['education_level' => 'Preschool', 'status' => 'pending']);
        $this->createRegistration(['education_level' => 'SD', 'status' => 'verified']);
        $this->createRegistration(['education_level' => 'SD', 'status' => 'rejected']);
        Post::query()->create([
            'title' => 'Kegiatan Sekolah',
            'slug' => 'kegiatan-sekolah',
            'category' => 'Kegiatan',
            'content' => 'Berita kegiatan sekolah.',
        ]);
        Gallery::query()->create([
            'title' => 'Kelas Sains',
            'category' => 'Pembelajaran',
            'image_path' => 'gallery/kelas-sains.jpg',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('statistics', fn (array $statistics): bool => (
                $statistics['total_registrations'] === 3
                && $statistics['education_levels']['Preschool'] === 1
                && $statistics['education_levels']['SD'] === 2
                && $statistics['education_levels']['SMP'] === 0
                && $statistics['education_levels']['SMA'] === 0
                && $statistics['pending'] === 1
                && $statistics['verified'] === 1
                && $statistics['rejected'] === 1
                && $statistics['posts'] === 1
                && $statistics['galleries'] === 1
            ));
    }

    public function test_admin_can_search_and_filter_registrations_without_receiving_sensitive_fields_in_the_list(): void
    {
        $admin = User::factory()->create();
        $matchingRegistration = $this->createRegistration([
            'registration_code' => 'FTS-2026-ALYA',
            'education_level' => 'SD',
            'student_name' => 'Alya Firnas',
            'student_identifier' => '1234567890',
            'status' => 'pending',
        ]);
        $this->createRegistration([
            'registration_code' => 'FTS-2026-OTHER',
            'education_level' => 'SMP',
            'student_name' => 'Nadia Firnas',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->getJson(route('admin.registrations.api.index', [
                'search' => 'ALYA',
                'education_level' => 'SD',
                'status' => 'pending',
            ]))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.registration_code', $matchingRegistration->registration_code)
            ->assertJsonMissingPath('data.0.student_identifier');
    }

    public function test_search_treats_sql_syntax_as_a_literal_value(): void
    {
        $admin = User::factory()->create();
        $this->createRegistration();

        $this->actingAs($admin)
            ->getJson(route('admin.registrations.api.index', [
                'search' => "' OR 1=1 --",
            ]))
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_admin_can_view_a_registration_detail_with_the_full_student_and_parent_profile(): void
    {
        $admin = User::factory()->create();
        $registration = $this->createRegistration([
            'student_identifier' => '1234567890',
            'admin_notes' => 'Perlu konfirmasi dokumen.',
        ]);

        $this->actingAs($admin)
            ->getJson(route('admin.registrations.api.show', $registration))
            ->assertOk()
            ->assertJsonPath('data.student_identifier', '1234567890')
            ->assertJsonPath('data.parent_guardian_name', 'Orang Tua Alya')
            ->assertJsonPath('data.phone', '081234567890')
            ->assertJsonPath('data.email', 'orangtua@example.com')
            ->assertJsonPath('data.address', 'Jl. Pendidikan No. 1')
            ->assertJsonPath('data.admin_notes', 'Perlu konfirmasi dokumen.');
    }

    public function test_admin_can_update_registration_status_and_notes(): void
    {
        $admin = User::factory()->create();
        $registration = $this->createRegistration();

        $this->actingAs($admin)
            ->patchJson(route('admin.registrations.api.update', $registration), [
                'status' => 'verified',
                'admin_notes' => 'Dokumen sudah lengkap.',
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'verified')
            ->assertJsonPath('data.admin_notes', 'Dokumen sudah lengkap.');

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'status' => 'verified',
            'admin_notes' => 'Dokumen sudah lengkap.',
        ]);
    }

    public function test_admin_cannot_submit_pending_as_a_verification_action(): void
    {
        $admin = User::factory()->create();
        $registration = $this->createRegistration();

        $this->actingAs($admin)
            ->patchJson(route('admin.registrations.api.update', $registration), [
                'status' => 'pending',
                'admin_notes' => 'Tidak boleh mengubah status ini.',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('status');

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'status' => 'pending',
            'admin_notes' => null,
        ]);
    }

    public function test_csv_export_applies_filters_and_neutralizes_spreadsheet_formulas(): void
    {
        $admin = User::factory()->create();
        $this->createRegistration([
            'registration_code' => 'FTS-2026-CSV1',
            'student_name' => '=1+2',
            'education_level' => 'SD',
            'status' => 'pending',
        ]);
        $this->createRegistration([
            'registration_code' => 'FTS-2026-CSV2',
            'student_name' => 'Siswa Lain',
            'education_level' => 'SMP',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.registrations.api.export', [
                'search' => '1+2',
                'education_level' => 'SD',
                'status' => 'pending',
            ]))
            ->assertOk();

        $this->assertStringContainsString('text/csv', $response->headers->get('content-type'));
        $this->assertStringContainsString("'=1+2", $response->streamedContent());
        $this->assertStringContainsString('FTS-2026-CSV1', $response->streamedContent());
        $this->assertStringNotContainsString('FTS-2026-CSV2', $response->streamedContent());
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createRegistration(array $attributes = []): Registration
    {
        $this->registrationCounter++;

        return Registration::query()->create([
            'registration_code' => 'FTS-2026-TEST'.str_pad((string) $this->registrationCounter, 3, '0', STR_PAD_LEFT),
            'education_level' => 'SD',
            'student_name' => 'Alya Firnas',
            'birth_place' => 'Bandung',
            'birth_date' => '2014-06-15',
            'gender' => 'female',
            'parent_guardian_name' => 'Orang Tua Alya',
            'phone' => '081234567890',
            'email' => 'orangtua@example.com',
            'address' => 'Jl. Pendidikan No. 1',
            'previous_school' => 'TK Firnas',
            'status' => 'pending',
            ...$attributes,
        ]);
    }
}
