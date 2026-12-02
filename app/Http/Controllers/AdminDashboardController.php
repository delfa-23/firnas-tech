<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Post;
use App\Models\Registration;
use Illuminate\Contracts\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $educationLevels = ['Preschool', 'SD', 'SMP', 'SMA'];
        $educationCounts = array_fill_keys($educationLevels, 0);
        $statusCounts = array_fill_keys(['pending', 'verified', 'rejected'], 0);

        $registrationCounts = Registration::query()
            ->selectRaw('education_level, status, COUNT(*) AS aggregate')
            ->groupBy('education_level', 'status')
            ->get();

        foreach ($registrationCounts as $registrationCount) {
            $count = (int) $registrationCount->aggregate;
            $educationCounts[$registrationCount->education_level] = (
                $educationCounts[$registrationCount->education_level] ?? 0
            ) + $count;
            $statusCounts[$registrationCount->status] = (
                $statusCounts[$registrationCount->status] ?? 0
            ) + $count;
        }

        $statistics = [
            'total_registrations' => array_sum($statusCounts),
            'education_levels' => $educationCounts,
            'pending' => $statusCounts['pending'],
            'verified' => $statusCounts['verified'],
            'rejected' => $statusCounts['rejected'],
            'posts' => Post::query()->count(),
            'galleries' => Gallery::query()->count(),
        ];

        return view('admin.dashboard', [
            'statistics' => $statistics,
        ]);
    }
}
