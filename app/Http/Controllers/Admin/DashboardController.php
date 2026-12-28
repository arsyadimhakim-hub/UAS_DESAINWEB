<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Program;
use App\Models\Startup;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'news' => News::count(),
                'announcements' => Announcement::count(),
                'programs' => Program::count(),
                'facilities' => Facility::count(),
                'startups' => Startup::count(),
                'users' => User::count(),
            ],
            'recentStartups' => Startup::query()->latest()->take(5)->get(),
            'recentNews' => News::query()->latest()->take(5)->get(),
        ]);
    }
}
