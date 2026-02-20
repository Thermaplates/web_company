<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\News;
use App\Models\Story;
use App\Models\TeamMember;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'gamesCount' => Game::count(),
            'newsCount' => News::count(),
            'storiesCount' => Story::count(),
            'teamMembersCount' => TeamMember::count(),
            'latestGames' => Game::latest()->limit(5)->get(),
            'latestNews' => News::latest()->limit(5)->get(),
            'latestStories' => Story::latest()->limit(5)->get(),
        ]);
    }
}
