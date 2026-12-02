<?php

namespace App\Http\Controllers;

use App\Models\SchoolProfile;
use App\Services\PublicImageStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class AdminSchoolSettingsController extends Controller
{
    private const EDUCATION_LEVELS = ['preschool', 'sd', 'smp', 'sma'];

    public function edit(): View
    {
        $profile = SchoolProfile::query()->first();
        $contactInfo = $profile?->contact_info ?? [];
        $spmbInfo = $profile?->spmb_info ?? [];

        return view('admin.settings.edit', [
            'profile' => $profile,
            'programs' => $profile?->education_programs ?? [],
            'spmbText' => [
                'flow' => $this->itemsToText($spmbInfo['flow'] ?? []),
                'requirements' => $this->itemsToText($spmbInfo['requirements'] ?? []),
                'schedules' => $this->itemsToText($spmbInfo['schedules'] ?? []),
            ],
            'whatsapp' => $contactInfo['whatsapp'] ?? $contactInfo['phone'] ?? '6281263748812',
            'logoUrl' => $this->logoUrl($profile?->logo_path),
        ]);
    }

    public function update(Request $request, PublicImageStorage $images): RedirectResponse
    {
        $validated = $request->validate([
            'about' => ['nullable', 'string', 'max:10000'],
            'vision' => ['nullable', 'string', 'max:5000'],
            'mission' => ['nullable', 'string', 'max:5000'],
            'curriculum' => ['nullable', 'string', 'max:10000'],
            'education_programs.preschool.description' => ['nullable', 'string', 'max:5000'],
            'education_programs.sd.description' => ['nullable', 'string', 'max:5000'],
            'education_programs.smp.description' => ['nullable', 'string', 'max:5000'],
            'education_programs.sma.description' => ['nullable', 'string', 'max:5000'],
            'spmb_info.introduction' => ['nullable', 'string', 'max:5000'],
            'spmb_flow_text' => ['nullable', 'string', 'max:10000'],
            'spmb_requirements_text' => ['nullable', 'string', 'max:10000'],
            'spmb_schedules_text' => ['nullable', 'string', 'max:10000'],
            'contact_whatsapp' => [
                'required',
                'string',
                'max:30',
                'regex:/^\+?[0-9][0-9\s().-]{5,28}[0-9]$/',
            ],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'active_tab' => ['nullable', 'in:profile,programs,spmb'],
        ]);

        $profile = SchoolProfile::query()->firstOrNew([]);
        $educationPrograms = is_array($profile->education_programs) ? $profile->education_programs : [];

        foreach (self::EDUCATION_LEVELS as $level) {
            $program = is_array($educationPrograms[$level] ?? null) ? $educationPrograms[$level] : [];
            $program['description'] = trim(
                $validated['education_programs'][$level]['description'] ?? '',
            );
            $educationPrograms[$level] = $program;
        }

        $spmbInfo = is_array($profile->spmb_info) ? $profile->spmb_info : [];
        $spmbInfo['introduction'] = trim($validated['spmb_info']['introduction'] ?? '');
        $spmbInfo['flow'] = $this->textToItems($validated['spmb_flow_text'] ?? '');
        $spmbInfo['requirements'] = $this->textToItems($validated['spmb_requirements_text'] ?? '');
        $spmbInfo['schedules'] = $this->textToItems($validated['spmb_schedules_text'] ?? '');

        $contactInfo = is_array($profile->contact_info) ? $profile->contact_info : [];
        $contactInfo['whatsapp'] = $validated['contact_whatsapp'];
        $contactInfo['phone'] = $validated['contact_whatsapp'];

        $profile->fill([
            'about' => trim($validated['about'] ?? ''),
            'vision' => trim($validated['vision'] ?? ''),
            'mission' => trim($validated['mission'] ?? ''),
            'curriculum' => trim($validated['curriculum'] ?? ''),
            'education_programs' => $educationPrograms,
            'spmb_info' => $spmbInfo,
            'contact_info' => $contactInfo,
        ]);

        $oldLogo = $profile->logo_path;
        $newLogo = null;
        $logo = $validated['logo'] ?? null;

        if ($logo instanceof UploadedFile) {
            $newLogo = $images->store($logo, 'school');
            $profile->logo_path = $newLogo;
        }

        try {
            $saved = DB::transaction(fn (): bool => $profile->save());
        } catch (QueryException $exception) {
            $images->delete($newLogo, 'school');

            throw $exception;
        }

        if (! $saved) {
            $images->delete($newLogo, 'school');

            throw new RuntimeException('Pengaturan sekolah tidak dapat disimpan.');
        }

        if ($newLogo !== null && $oldLogo !== $newLogo) {
            $images->delete($oldLogo, 'school');
        }

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'Pengaturan konten sekolah berhasil diperbarui.');
    }

    private function logoUrl(?string $logoPath): ?string
    {
        if ($logoPath === null) {
            return null;
        }

        return filter_var($logoPath, FILTER_VALIDATE_URL)
            ? $logoPath
            : Storage::disk('public')->url($logoPath);
    }

    private function textToItems(string $text): array
    {
        return collect(preg_split('/\R/u', $text) ?: [])
            ->map(fn (string $item): string => trim($item))
            ->filter(fn (string $item): bool => $item !== '')
            ->values()
            ->all();
    }

    private function itemsToText(mixed $items): string
    {
        if (! is_array($items)) {
            return '';
        }

        return collect($items)
            ->map(function (mixed $item): string {
                if (is_string($item)) {
                    return $item;
                }

                if (! is_array($item)) {
                    return '';
                }

                $title = $item['title'] ?? $item['name'] ?? $item['wave'] ?? '';
                $description = $item['description'] ?? '';
                $dates = array_filter([
                    $item['start_date'] ?? null,
                    $item['end_date'] ?? null,
                ]);

                return implode(' - ', array_filter([
                    is_string($title) ? $title : '',
                    is_string($description) ? $description : '',
                    implode(' sampai ', $dates),
                ]));
            })
            ->filter(fn (string $item): bool => trim($item) !== '')
            ->implode(PHP_EOL);
    }
}
