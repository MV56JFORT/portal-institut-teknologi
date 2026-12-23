<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Publication;
use App\Models\Researcher;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'posts' => Post::count(),
            'researchers' => Researcher::count(),
            'publications' => Publication::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
