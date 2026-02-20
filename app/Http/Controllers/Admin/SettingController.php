<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function editHero()
    {
        return view('admin.settings.hero', [
            'heroKicker' => SiteSetting::getValue('home_hero_kicker', 'Independent Game Studio'),
            'heroTitle' => SiteSetting::getValue('home_hero_title', 'Zero Brain Studio'),
            'heroSubtitle' => SiteSetting::getValue('home_hero_subtitle', 'Crafting polished interactive experiences with a focused and modern creative direction.'),
            'heroBackground' => SiteSetting::getValue('home_hero_background'),
            'navbarMiniLogo' => SiteSetting::getValue('navbar_mini_logo'),
        ]);
    }

    public function updateHero(Request $request)
    {
        $validated = $request->validate([
            'home_hero_kicker' => ['required', 'string', 'max:100'],
            'home_hero_title' => ['required', 'string', 'max:255'],
            'home_hero_subtitle' => ['required', 'string', 'max:500'],
            'home_hero_background' => ['nullable', 'image', 'max:4096'],
            'navbar_mini_logo' => ['nullable', 'image', 'max:2048'],
        ]);

        SiteSetting::setValue('home_hero_kicker', $validated['home_hero_kicker']);
        SiteSetting::setValue('home_hero_title', $validated['home_hero_title']);
        SiteSetting::setValue('home_hero_subtitle', $validated['home_hero_subtitle']);

        if ($request->hasFile('home_hero_background')) {
            $existing = SiteSetting::getValue('home_hero_background');
            if ($existing && Storage::disk('public')->exists($existing)) {
                Storage::disk('public')->delete($existing);
            }

            $path = $request->file('home_hero_background')->store('settings', 'public');
            SiteSetting::setValue('home_hero_background', $path);
        }

        if ($request->hasFile('navbar_mini_logo')) {
            $existing = SiteSetting::getValue('navbar_mini_logo');
            if ($existing && Storage::disk('public')->exists($existing)) {
                Storage::disk('public')->delete($existing);
            }

            $path = $request->file('navbar_mini_logo')->store('settings', 'public');
            SiteSetting::setValue('navbar_mini_logo', $path);
        }

        return redirect()->route('admin.settings.hero.edit')->with('success', 'Pengaturan hero berhasil disimpan.');
    }
}
