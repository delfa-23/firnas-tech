<?php

namespace Tests\Feature;

use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_registration_page_preselects_a_valid_education_level_from_the_query(): void
    {
        $this->get(route('registrations.create', ['jenjang' => 'SD']))
            ->assertOk()
            ->assertSee('registration-form-root')
            ->assertSee('data-initial-level="SD"', false);
    }

    public function test_registration_page_does_not_preselect_an_unsupported_education_level(): void
    {
        $this->get(route('registrations.create', ['jenjang' => 'University']))
            ->assertOk()
            ->assertSee('data-initial-level=""', false);
    }

    public function test_valid_api_registration_creates_a_record_and_returns_its_receipt(): void
    {
        $payload = $this->validRegistrationPayload();
        $payload['registration_code'] = 'FTS-2026-FAKE';
        $payload['status'] = 'verified';

        $response = $this->postJson(
            route('registrations.api.store'),
            $payload,
        );

        $response
            ->assertCreated()
            ->assertJsonPath('registration.student_name', 'Alya Firnas')
            ->assertJsonPath('registration.education_level', 'SMP')
            ->assertJsonPath('registration.status', 'pending')
            ->assertJsonMissingPath('registration.student_identifier');

        $registration = Registration::query()->sole();

        $this->assertMatchesRegularExpression(
            '/^FTS-\d{4}-[A-Z0-9]{4}$/',
            $registration->registration_code,
        );
        $this->assertSame('1234567890', $registration->student_identifier);
        $this->assertNotSame('1234567890', $registration->getRawOriginal('student_identifier'));
        $this->assertSame('pending', $registration->status);
        $response->assertJsonPath('registration.registration_code', $registration->registration_code);
    }

    public function test_api_registration_returns_422_for_missing_required_fields_without_creating_a_record(): void
    {
        $this->postJson(route('registrations.api.store'), [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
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

    public function test_api_registration_rejects_an_invalid_student_identifier(): void
    {
        $payload = $this->validRegistrationPayload();
        $payload['student_identifier'] = 'not-a-number';

        $this->postJson(route('registrations.api.store'), $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('student_identifier');

        $this->assertDatabaseCount('registrations', 0);
    }

    /**
     * @return array<string, string>
     */
    private function validRegistrationPayload(): array
    {
        return [
            'education_level' => 'SMP',
            'student_name' => 'Alya Firnas',
            'student_identifier' => '1234567890',
            'birth_place' => 'Bandung',
            'birth_date' => '2014-06-15',
            'gender' => 'female',
            'parent_guardian_name' => 'Orang Tua Alya',
            'phone' => '081234567890',
            'email' => 'orangtua@example.com',
            'address' => 'Jl. Pendidikan No. 1',
            'previous_school' => 'SD Firnas',
        ];
    }
}
