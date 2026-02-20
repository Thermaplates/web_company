<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;
use App\Models\Game;
use App\Models\News;
use App\Models\SiteSetting;
use App\Models\Story;

class HomeController extends Controller
{
    public function index()
    {
        $teamMembers = TeamMember::all();
        $games = Game::limit(6)->get();
        $newsItems = News::where('published', true)->latest('published_at')->limit(3)->get();
        $stories = Story::where('published', true)->latest('published_at')->limit(3)->get();
        $heroKicker = SiteSetting::getValue('home_hero_kicker', 'Independent Game Studio');
        $heroTitle = SiteSetting::getValue('home_hero_title', 'Zero Brain Studio');
        $heroSubtitle = SiteSetting::getValue('home_hero_subtitle', 'Crafting polished interactive experiences with a focused and modern creative direction.');
        $heroBackground = SiteSetting::getValue('home_hero_background');
        
        return view('home', compact('teamMembers', 'games', 'newsItems', 'stories', 'heroKicker', 'heroTitle', 'heroSubtitle', 'heroBackground'));
    }
}
