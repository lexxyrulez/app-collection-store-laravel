<?php

// Only the rules used by the public store. Anything else falls back to English.
return [
    'required' => 'Le champ :attribute est obligatoire.',
    'string' => 'Le champ :attribute doit être un texte.',
    'integer' => 'Le champ :attribute doit être un nombre entier.',
    'in' => 'Le choix du champ :attribute n’est pas valide.',
    'between' => ['numeric' => 'Le champ :attribute doit être compris entre :min et :max.'],
    'max' => ['string' => 'Le champ :attribute ne doit pas dépasser :max caractères.'],
    'attributes' => ['name' => 'nom', 'rating' => 'note', 'comment' => 'commentaire', 'locale' => 'langue', 'theme' => 'thème'],
];
