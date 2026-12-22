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
            [
                'slug' => 'ujenzi', 'icon' => 'ujenzi.svg',
                'name' => 'Ujenzi', 'category' => 'Tools', 'color' => '#c2590a', 'sort_order' => 6,
                'tagline' => 'Know your building materials before you buy',
                'description' => "Work out how many blocks, bags of cement, sand, aggregate, steel bars, tiles, paint and roofing sheets your building needs.\nSave each project with its parts, add your local prices and get one list of materials for the whole building with the total cost.",
                'features' => "8 calculators: concrete, walls, plaster, tiles, paint, roof, steel bars and digging\nSave several projects, each with its own parts\nAdd your own prices to see the total cost\nOne list of materials to take to the hardware shop\nSwahili and English, install it on your phone like an app",
                'url' => 'https://ujenzi.empoweredmindslearning.co.tz',
            ],
            [
                'slug' => 'matokeo', 'icon' => 'matokeo.svg',
                'name' => 'Matokeo', 'category' => 'Education', 'color' => '#1d4fb8', 'sort_order' => 7,
                'tagline' => 'School results in NECTA format, without the stress',
                'description' => "Enter your students' marks and Matokeo works out grades, points, divisions and positions the NECTA way.\nGet a full results sheet, a summary of girls and boys, and a private link each parent can open to see their child's results.",
                'features' => "Grades, points, divisions and positions worked out for you\nPrimary, O-level and A-level\nPaste a whole class list at once\nSubject and division summary by girls and boys\nA private results link for each parent\nSwahili and English, install it on your phone like an app",
                'url' => 'https://matokeo.empoweredmindslearning.co.tz',
            ],
            [
                'slug' => 'viwanja', 'icon' => 'viwanja.svg',
                'name' => 'Viwanja', 'category' => 'Business', 'color' => '#2f7d32', 'sort_order' => 8,
                'tagline' => 'Sell plots and follow every instalment',
                'description' => "For anyone selling plots: add your projects and plots, sell for cash or by instalments and record every payment with a receipt.\nSee who is behind with payments, remind them on WhatsApp, and share a public page of the plots still free.",
                'features' => "Add many plots at once, for example 1-20\nSell by instalments and see who is behind\nA receipt for every payment\nReminders on WhatsApp\nA private statement link for each buyer\nA public page with the plots still for sale\nSwahili and English, install it on your phone like an app",
                'url' => 'https://viwanja.empoweredmindslearning.co.tz',
            ],
            [
                'slug' => 'kanisa', 'icon' => 'kanisa.svg',
                'name' => 'Kanisa', 'category' => 'Faith', 'color' => '#6a3fa0', 'sort_order' => 9,
                'tagline' => 'Your church records in one place',
                'description' => "One app for any church: members, tithes and offerings, expenses, service attendance and events.\nSee whose birthday is coming and print a clear report for the month or the year, with the balance carried over.",
                'features' => "Members list, paste the whole list at once\nTithes, offerings and other giving with receipts\nExpenses and the balance\nAttendance of men, women and children at each service\nEvents and upcoming birthdays\nA printable report for the month or the year\nSwahili and English, install it on your phone like an app",
                'url' => 'https://kanisa.empoweredmindslearning.co.tz',
            ],
            [
                'slug' => 'easybulk', 'icon' => 'easybulk.svg',
                'name' => 'EasyBulk', 'category' => 'Business', 'color' => '#0b7a75', 'sort_order' => 10,
                'tagline' => 'One SMS to all your customers',
                'description' => "Send one SMS to all your customers, members or students at once.\nKeep your contacts in groups, see how many SMS a message uses and what it costs before you send, and buy SMS packages when you need them.",
                'features' => "Contacts in groups, paste a whole list at once\nSee the SMS count and cost before sending\nYour own sender name\nSMS packages from 100 SMS\nSee which messages were sent and which failed\nSwahili and English, install it on your phone like an app",
                'url' => 'https://easybulk.empoweredmindslearning.co.tz',
            ],
            [
                'slug' => 'fundigari', 'icon' => 'fundigari.svg',
                'name' => 'Fundi Gari', 'category' => 'Tools', 'color' => '#0b2259', 'sort_order' => 11,
                'tagline' => 'Car service where your car is',
                'description' => "Book an oil change, brake pads, tyres and more, and the mechanic comes to your home or office.\nPick a free day and time, no account needed. A private link shows every step of your booking until the work is done.",
                'features' => "Book in a minute, no account needed\nThe mechanic comes to your home or office\nPick a free day, morning or afternoon\nFollow each step of your booking on one link\nCall or WhatsApp the workshop in one tap\nSwahili and English, install it on your phone like an app",
                'url' => 'https://fundigari.empoweredmindslearning.co.tz',
            ],
            [
                'slug' => 'akili', 'icon' => 'akili.svg',
                'name' => 'Akili', 'category' => 'Education', 'color' => '#3730a3', 'sort_order' => 12,
                'tagline' => 'Quiz games for NECTA, Cambridge and IB',
                'description' => "Play quizzes in 12 subjects for your syllabus and class, from primary to advanced level, with more than 6,700 questions.\nPlay alone, live with the whole class using a PIN, or challenge a friend. Weekly rankings, winners and badges, plus printable worksheets.",
                'features' => "12 subjects, more than 500 questions in each\nNECTA, Cambridge and IB, primary to advanced level\nLive class games with a PIN, no account needed to join\nChallenge a friend to the same questions\nWeekly challenge, rankings and winners\nPrint worksheets with the answers on a separate page\nSwahili and English, install it on your phone like an app",
                'url' => 'https://akili.empoweredmindslearning.co.tz',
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
