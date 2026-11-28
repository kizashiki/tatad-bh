<?php

// Boarding house details shown on the website. Change them here or in .env.
return [
    'name' => env('TATAD_NAME', 'Tatad Boarding House'),
    'owner_name' => env('TATAD_OWNER_NAME', 'Mr. Tatad'),
    'phone' => env('TATAD_PHONE', '0917 123 4567'),
    'email' => env('TATAD_EMAIL', 'tatadboardinghouse@gmail.com'),
    'address' => env('TATAD_ADDRESS', 'Brgy. Cavinitan, Virac, Catanduanes'),
    // What the map pins. For the exact spot, put the house's coordinates here as 'latitude,longitude'
    // (in Google Maps: right-click the house → click the numbers to copy them).
    'map_query' => env('TATAD_MAP_QUERY', '13.581932,124.205975'),
    // The owner's own Google Maps share link (opens the exact pin).
    'map_link' => env('TATAD_MAP_LINK', 'https://maps.app.goo.gl/1Y1ghfquc59ksswCA'),
    'office_hours' => env('TATAD_OFFICE_HOURS', 'Mon–Sat, 8:00 AM – 6:00 PM'),
];
