<?php
// Onderhoud aanzetten: verander false in true. Uitzetten: verander true in false.
// Bewerk dit bestand op de server; dit is geen openbaar beheerpaneel.
return [
    'enabled' => false,
    'title' => 'Even achter de schermen',
    'message' => 'Er wordt aan de website gewerkt. Binnenkort zijn we weer terug. Bedankt voor je geduld!',
    // Optionele mededeling, bijvoorbeeld: 'Verwacht terug rond 20:00 uur'.
    'update' => '',
    'en' => [
        'title' => 'A quick break behind the scenes',
        'message' => 'We’re working on the website and will be back soon. Thanks for your patience!',
        'update' => '',
    ],
    // Advies aan zoekmachines: probeer het na dit aantal seconden opnieuw.
    'retry_after' => 3600,
];
