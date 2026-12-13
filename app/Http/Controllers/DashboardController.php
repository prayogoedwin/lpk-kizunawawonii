<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Role;
use App\Models\SiteVisit;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'userCount' => User::query()->whereDoesntHave('roles', function ($query) {
                $query->where('name', Role::SUPER_ADMIN);
            })->count(),
            'postCount' => Post::query()->where('is_published', true)->count(),
            'draftCount' => Post::query()->where('is_published', false)->count(),
            'posts' => Post::query()->latest('updated_at')->limit(6)->get(),
            'visitorCount' => SiteVisit::query()->distinct()->count('visitor'),
            'visitorsToday' => SiteVisit::query()->whereDate('visited_on', today())->count(),
        ]);
    }
}
