<?php

namespace Database\Seeders;

use App\Models\App;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /** Adds the apps. Change their links in Admin > Apps once they are hosted. */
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
            [
                'slug' => 'pangisha', 'icon' => 'pangisha.svg',
                'name' => 'Pangisha', 'category' => 'Business', 'color' => '#d9541e', 'sort_order' => 3,
                'tagline' => 'Rent, tenants and houses for rent in Tanzania',
                'description' => "Simple property management for landlords, and free house-hunting for renters.\nLandlords keep their properties, tenants, rent payments, expenses and repairs in one place, and see who has paid, when the next rent is due and their real profit. Renters find empty houses, rooms, shops and offices in every region of Tanzania and contact the owner directly.",
                'features' => "Paid until, next rent due and arrears for every tenant\nReceipts and WhatsApp or SMS rent reminders\nExpenses, repairs and profit reports\nFree listings with photos in all regions and districts\nRenters call or WhatsApp the owner directly, no dalali\nSwahili and English, install it on your phone like an app",
                'url' => 'https://pangisha.empoweredmindslearning.co.tz',
            ],
            [
                'slug' => 'creatorbay', 'icon' => 'creatorbay.svg',
                'name' => 'CreatorBay', 'category' => 'Entertainment', 'color' => '#ffb020', 'sort_order' => 4,
                'tagline' => 'Tanzanian music and videos, straight from the creators',
                'description' => "Listen, watch and support Tanzanian artists, filmmakers and teachers directly.\nCreators upload songs, movies, comedy, lessons and sermons, set their own price and see how many people play their work. During the testing period everything plays for free.",
                'features' => "Play music and videos on your phone\nDownload when the creator allows it\nUploads carry on after a lost connection\nA studio for creators with plays, sales and balance\nGospel, Bongo Flava, Singeli, Taarab, movies, comedy and more\nSwahili and English, install it on your phone like an app",
                'url' => 'https://creatorbay.empoweredmindslearning.co.tz',
            ],
            [
                'slug' => 'shamra', 'icon' => 'shamra.svg',
                'name' => 'Shamra', 'category' => 'Events', 'color' => '#4a1237', 'sort_order' => 5,
                'tagline' => 'Invitation cards with every guest\'s own name',
                'description' => "Beautiful invitation cards for weddings, send-offs, kitchen parties, nikah, communion, birthdays, graduations and more.\nChoose a design, write the details and add your guests. Every guest gets a card with their own name and QR code, ready to send on WhatsApp. Shamra is free for now.",
                'features' => "Designs for every kind of celebration\nPaste your whole guest list at once\nSend each card on WhatsApp, or download them all\nGuests answer whether they are coming, without an account\nScan the QR codes at the door, so a card never lets in more people than it says\nSwahili and English, install it on your phone like an app",
                'url' => 'https://shamra.empoweredmindslearning.co.tz',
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
