<?php

// Only the rules used by the public store. Anything else falls back to English.
return [
    'required' => 'Tafadhali jaza :attribute.',
    'string' => 'Sehemu ya :attribute lazima iwe maandishi.',
    'integer' => 'Sehemu ya :attribute lazima iwe namba kamili.',
    'in' => 'Chaguo la :attribute si sahihi.',
    'between' => ['numeric' => 'Sehemu ya :attribute lazima iwe kati ya :min na :max.'],
    'max' => ['string' => 'Sehemu ya :attribute isizidi herufi :max.'],
    'attributes' => ['name' => 'jina', 'rating' => 'nyota', 'comment' => 'maoni', 'locale' => 'lugha', 'theme' => 'mandhari'],
];
