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
                'slug' => 'home-expenses', 'icon' => 'expenses.svg',
                'name' => 'Home Expenses', 'category' => 'Money', 'color' => '#0f7a4f', 'sort_order' => 1,
                'tagline' => 'Know where your household money goes',
                'description' => "Record what the household spends on food, rent, school fees, transport, airtime and more.\nSee the total for each month and which categories take the most, so budgeting gets easier.",
                'features' => "Add an expense in seconds\nMonthly totals and comparison with last month\nBreakdown by category\nShillings or any other currency",
                'url' => url('expenses/index.html'),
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
