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
                'slug' => 'diary', 'icon' => 'diary.svg',
                'name' => 'Diary', 'category' => 'Personal', 'color' => '#5b3fd6', 'sort_order' => 2,
                'tagline' => 'A private place to write about your day',
                'description' => "Write down what happened each day and how you felt.\nYour entries are private to your account, searchable, and safe on any phone or computer you sign in from.",
                'features' => "Dated entries with a mood\nSearch old entries\nEdit or delete any time\nOnly you can read it",
                'url' => url('diary/index.html'),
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
