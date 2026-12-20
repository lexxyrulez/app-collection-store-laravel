<?php

namespace Database\Seeders;

use App\Models\App;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /** Adds the first two apps. Change their links in Admin > Apps once they are hosted. */
    public function run(): void
    {
        $apps = [
            [
                'slug' => 'home-expenses', 'icon' => 'home-expenses-savings.svg',
                'name' => 'Home Expenses and Savings', 'category' => 'Money', 'color' => '#183c35', 'sort_order' => 1,
                'tagline' => 'Your household finances, together',
                'description' => "A shared tracker for what your household spends and saves.\nCreate an account for your home, sign in from any phone or computer, and pick up where your household left off.",
                'features' => "Track household expenses\nTrack savings\nShared by everyone in the household\nInstall it on your phone like an app",
                'url' => 'https://homeexpenses.empoweredmindslearning.co.tz',
            ],
            [
                'slug' => 'diary', 'icon' => 'my-diary.svg',
                'name' => 'My Diary', 'category' => 'Personal', 'color' => '#f5b800', 'sort_order' => 2,
                'tagline' => 'Your moments, memories, wishes and goals',
                'description' => "A private diary that works like a notes app on your phone.\nKeep events, unforgettable moments, new experiences, wishes, promises, to-do lists, goals and memories with photos. Women also get a period and cycle tracker, and men a wealth history.",
                'features' => "Events, moments, experiences and memories with photos\nWishes, promises, goals and to-do lists with confetti when you finish\nCycle tracker for women, wealth history for men\nOnly you can read it\nInstall it on your phone like an app",
                'url' => 'https://diary.empoweredmindslearning.co.tz',
            ],
        ];

        foreach ($apps as $data) {
            $icon = 'icons/'.$data['icon'];
            Storage::disk('public')->put($icon, file_get_contents(__DIR__.'/icons/'.$data['icon']));
            unset($data['icon']);
            App::updateOrCreate(['slug' => $data['slug']], $data + ['icon_path' => $icon, 'is_published' => true]);
        }
    }
}
