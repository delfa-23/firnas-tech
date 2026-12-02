<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\SchoolProfile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    public function create(Request $request): View
    {
        $requestedLevel = $request->query('jenjang');
        $educationLevels = ['Preschool', 'SD', 'SMP', 'SMA'];
        $initialEducationLevel = is_string($requestedLevel) && in_array($requestedLevel, $educationLevels, true)
            ? $requestedLevel
            : '';

        return view('public.registration', [
            'initialEducationLevel' => $initialEducationLevel,
            'schoolLogoUrl' => $this->schoolLogoUrl(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $registration = $this->createRegistration(
            $request->validate($this->registrationRules(), $this->validationMessages()),
        );

        return redirect()
            ->route('spmb')
            ->withFragment('formulir')
            ->with('registration_code', $registration->registration_code);
    }

    public function storeApi(Request $request): JsonResponse
    {
        $registration = $this->createRegistration(
            $request->validate($this->registrationRules(), $this->validationMessages()),
        );

        return response()->json([
            'message' => 'Pendaftaran berhasil dikirim.',
            'registration' => [
                'registration_code' => $registration->registration_code,
                'student_name' => $registration->student_name,
                'education_level' => $registration->education_level,
                'status' => $registration->status,
            ],
        ], 201);
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function registrationRules(): array
    {
        return [
            'education_level' => ['required', 'in:Preschool,SD,SMP,SMA'],
            'student_name' => ['required', 'string', 'max:255'],
            'student_identifier' => ['nullable', 'regex:/^(?:[0-9]{10}|[0-9]{16})$/'],
            'birth_place' => ['required', 'string', 'max:255'],
            'birth_date' => ['required', 'date', 'before_or_equal:today'],
            'gender' => ['required', 'in:male,female'],
            'parent_guardian_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:5000'],
            'previous_school' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function validationMessages(): array
    {
        return [
            'education_level.required' => 'Pilih jenjang pendidikan.',
            'education_level.in' => 'Pilih jenjang pendidikan yang tersedia.',
            'student_name.required' => 'Nama lengkap calon siswa wajib diisi.',
            'student_identifier.regex' => 'NIK harus berisi 16 angka atau NISN 10 angka.',
            'birth_place.required' => 'Tempat lahir wajib diisi.',
            'birth_date.required' => 'Tanggal lahir wajib diisi.',
            'birth_date.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'gender.required' => 'Pilih jenis kelamin.',
            'parent_guardian_name.required' => 'Nama orang tua/wali wajib diisi.',
            'phone.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'email.required' => 'Email orang tua/wali wajib diisi.',
            'address.required' => 'Alamat lengkap wajib diisi.',
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function createRegistration(array $validated): Registration
    {
        do {
            $registrationCode = 'FTS-'.now()->format('Y').'-'.Str::upper(Str::random(4));
        } while (Registration::query()->where('registration_code', $registrationCode)->exists());

        return Registration::query()->create([
            ...$validated,
            'registration_code' => $registrationCode,
            'status' => 'pending',
        ]);
    }

    private function schoolLogoUrl(): ?string
    {
        $logoPath = SchoolProfile::query()->value('logo_path');

        if (! is_string($logoPath) || $logoPath === '') {
            return null;
        }

        return filter_var($logoPath, FILTER_VALIDATE_URL)
            ? $logoPath
            : Storage::disk('public')->url($logoPath);
    }
}
