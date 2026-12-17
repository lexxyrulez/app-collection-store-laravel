<?php

return [
    'name' => env('STORE_NAME', 'App Collection Store'),
    'short_name' => env('STORE_SHORT_NAME', 'App Collection'),

    // Decides which day it is when the automatic theme is picked.
    'timezone' => env('STORE_TIMEZONE', 'Africa/Dar_es_Salaam'),

    // The first language is used when a visitor's phone asks for one that is not listed.
    'locales' => [
        'en' => 'English',
        'sw' => 'Kiswahili',
        'fr' => 'Français',
    ],

    /*
     * Themes a visitor can choose. "Automatic" uses the first theme whose dates include today, or classic.
     *   yearly: month-day ranges that repeat every year.
     *   dated:  full dates for holidays that move. Eid depends on the moon sighting, so check it each year
     *           and add new years before the list runs out.
     * Colours are in public/css/store.css and names are in lang/<language>/store.php.
     */
    'themes' => [
        'classic' => ['color' => '#0b5d3b', 'motifs' => []],
        'eid' => [
            'color' => '#0b5a5e',
            'motifs' => ['☾', '✦', '★'],
            'dated' => [
                ['2027-03-08', '2027-03-11'], ['2027-05-15', '2027-05-18'],
                ['2028-02-25', '2028-02-28'], ['2028-05-04', '2028-05-07'],
                ['2029-02-13', '2029-02-16'], ['2029-04-23', '2029-04-26'],
                ['2030-02-03', '2030-02-06'], ['2030-04-12', '2030-04-15'],
            ],
        ],
        'easter' => [
            'color' => '#5b4a9e',
            'motifs' => ['✿', '❀', '✦'],
            'dated' => [
                ['2027-03-26', '2027-03-29'], ['2028-04-14', '2028-04-17'],
                ['2029-03-30', '2029-04-02'], ['2030-04-19', '2030-04-22'],
            ],
        ],
        'new_year' => [
            'color' => '#1b1f5e',
            'motifs' => ['✦', '★', '✧'],
            'yearly' => [['12-27', '12-31'], ['01-01', '01-07']],
        ],
        'valentine' => [
            'color' => '#b3204f',
            'motifs' => ['♥', '♡', '♥'],
            'yearly' => [['02-08', '02-14']],
        ],
        'tanzania' => [
            'color' => '#005f9e',
            'motifs' => ['★', '✦', '★'],
            'yearly' => [['04-24', '04-26'], ['12-07', '12-09']], // Union Day and Independence Day
        ],
        'halloween' => [
            'color' => '#3b1a52',
            'motifs' => ['🎃', '🦇', '👻'],
            'yearly' => [['10-25', '10-31']],
        ],
        'christmas' => [
            'color' => '#a61b29',
            'motifs' => ['❄', '❅', '✦'],
            'yearly' => [['12-10', '12-26']],
        ],
    ],
];
