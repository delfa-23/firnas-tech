<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminRegistrationController extends Controller
{
    public function index(): View
    {
        return view('admin.registrations');
    }

    public function data(Request $request): JsonResponse
    {
        $filters = $this->validateFilters($request);
        $registrations = $this->filteredRegistrations($filters)
            ->select([
                'id',
                'registration_code',
                'education_level',
                'student_name',
                'status',
                'created_at',
            ])
            ->latest('created_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return response()->json($registrations);
    }

    public function show(Registration $registration): JsonResponse
    {
        return response()->json([
            'data' => $this->registrationDetails($registration),
        ]);
    }

    public function update(Request $request, Registration $registration): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:verified,rejected'],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $updates = [
            'status' => $validated['status'],
        ];

        if (array_key_exists('admin_notes', $validated)) {
            $updates['admin_notes'] = $validated['admin_notes'];
        }

        $registration->update($updates);
        $registration->refresh();

        return response()->json([
            'message' => 'Status pendaftaran berhasil diperbarui.',
            'data' => $this->registrationDetails($registration),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->validateFilters($request);
        $registrations = $this->filteredRegistrations($filters);

        return response()->streamDownload(function () use ($registrations): void {
            $handle = fopen('php://output', 'wb');

            if ($handle === false) {
                throw new RuntimeException('File ekspor CSV tidak dapat dibuat.');
            }

            try {
                if (fwrite($handle, "\xEF\xBB\xBF") === false) {
                    throw new RuntimeException('Header ekspor CSV tidak dapat ditulis.');
                }

                $this->writeCsvRow($handle, [
                    'Kode Registrasi',
                    'Jenjang',
                    'Nama Siswa',
                    'NIK / NISN',
                    'Tempat Lahir',
                    'Tanggal Lahir',
                    'Jenis Kelamin',
                    'Nama Orang Tua / Wali',
                    'WhatsApp',
                    'Email',
                    'Alamat',
                    'Asal Sekolah',
                    'Status',
                    'Catatan Admin',
                    'Waktu Pendaftaran',
                ]);

                $registrations->chunkById(500, function ($chunk) use ($handle): void {
                    foreach ($chunk as $registration) {
                        $this->writeCsvRow($handle, [
                            $registration->registration_code,
                            $registration->education_level,
                            $registration->student_name,
                            $registration->student_identifier,
                            $registration->birth_place,
                            $registration->birth_date->format('Y-m-d'),
                            $registration->gender === 'female' ? 'Perempuan' : 'Laki-laki',
                            $registration->parent_guardian_name,
                            $registration->phone,
                            $registration->email,
                            $registration->address,
                            $registration->previous_school,
                            $registration->status,
                            $registration->admin_notes,
                            $registration->created_at?->format('Y-m-d H:i:s'),
                        ]);
                    }
                });
            } finally {
                fclose($handle);
            }
        }, 'pendaftar-spmb-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    /**
     * @return array<string, string|null>
     */
    private function validateFilters(Request $request): array
    {
        return $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'education_level' => ['nullable', 'in:Preschool,SD,SMP,SMA'],
            'status' => ['nullable', 'in:pending,verified,rejected'],
        ]);
    }

    /**
     * @param  array<string, string|null>  $filters
     */
    private function filteredRegistrations(array $filters): Builder
    {
        return Registration::query()
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('student_name', 'like', '%'.$search.'%')
                        ->orWhere('registration_code', 'like', '%'.$search.'%');
                });
            })
            ->when(
                $filters['education_level'] ?? null,
                fn (Builder $query, string $educationLevel) => $query->where('education_level', $educationLevel),
            )
            ->when(
                $filters['status'] ?? null,
                fn (Builder $query, string $status) => $query->where('status', $status),
            );
    }

    /**
     * @return array<string, int|string|null>
     */
    private function registrationDetails(Registration $registration): array
    {
        return [
            'id' => $registration->id,
            'registration_code' => $registration->registration_code,
            'education_level' => $registration->education_level,
            'student_name' => $registration->student_name,
            'student_identifier' => $registration->student_identifier,
            'birth_place' => $registration->birth_place,
            'birth_date' => $registration->birth_date->format('Y-m-d'),
            'gender' => $registration->gender,
            'previous_school' => $registration->previous_school,
            'parent_guardian_name' => $registration->parent_guardian_name,
            'phone' => $registration->phone,
            'email' => $registration->email,
            'address' => $registration->address,
            'status' => $registration->status,
            'admin_notes' => $registration->admin_notes,
            'created_at' => $registration->created_at?->toIso8601String(),
        ];
    }

    /**
     * @param  resource  $handle
     * @param  array<int, string|null>  $values
     */
    private function writeCsvRow($handle, array $values): void
    {
        $safeValues = array_map(
            fn (?string $value): string => $this->escapeCsvFormula($value),
            $values,
        );

        if (fputcsv($handle, $safeValues, ',', '"', '') === false) {
            throw new RuntimeException('Data ekspor CSV tidak dapat ditulis.');
        }
    }

    private function escapeCsvFormula(?string $value): string
    {
        if ($value === null) {
            return '';
        }

        if (preg_match('/^[\x00-\x20]*[=+\-@]/', $value) === 1) {
            return "'".$value;
        }

        return $value;
    }
}
