<?php
/**
 * Hostinec Monastery – hlavná konfigurácia webu.
 * Tu upravíte kontakty, otváracie hodiny, e-mail pre formuláre a heslo do administrácie.
 */

return [
    'name'      => 'Hostinec Monastery',
    'short'     => 'Monastery',
    'tagline'   => 'Domáca kuchyňa a čapované pivo',

    // Plná adresa webu BEZ lomky na konci, napr. 'https://www.monastery.sk'.
    // Ak ostane prázdne, zistí sa automaticky.
    'site_url'  => '',

    'phone'      => '0908 547 560',
    'phone_href' => '+421908547560',

    // E-mail, ktorý sa zobrazí na webe (prázdne = nezobrazí sa).
    'email'     => '',

    // Kam budú chodiť dopyty z formulárov. !!! DOPLŇTE pred spustením !!!
    'form_to'   => '',
    // Odosielateľ e-mailov – na Websupporte musí byť z vašej domény, napr. 'web@monastery.sk'.
    // Ak ostane prázdne, použije sa 'web@<vaša-doména>'.
    'form_from' => '',

    'address' => [
        'street'  => 'Dr. M. Korauša 330',
        'zip'     => '038 43',
        'city'    => 'Kláštor pod Znievom',
        'country' => 'Slovensko',
    ],
    'geo' => ['lat' => 48.967, 'lng' => 18.800],

    // Prevádzkovateľ (zobrazí sa v Ochrane osobných údajov), napr. 'XY s.r.o., IČO: 12345678, sídlo ...'
    'operator'  => '',

    'facebook'  => 'https://www.facebook.com/p/Monastery-100038914162609/?locale=sk_SK',   // napr. 'https://www.facebook.com/...'
    'instagram' => '',

    // !!! OVERIŤ – otváracie hodiny (zobrazujú sa na webe aj v Google údajoch) !!!
    'hours' => [
        ['days' => 'Pondelok – Štvrtok', 'time' => '11:00 – 15:00'],
        ['days' => 'Piatok – Sobota',    'time' => '11:00 – 21:00'],
        ['days' => 'Nedeľa',             'time' => 'Zatvorené'],
    ],
    // Rovnaké hodiny pre Google (strojovo čitateľné). Dni: Monday…Sunday. Pri zmene hodín upravte aj zoznam vyššie.
    'hours_schema' => [
        ['days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday'], 'opens' => '11:00', 'closes' => '15:00'],
        ['days' => ['Friday', 'Saturday'],                          'opens' => '11:00', 'closes' => '21:00'],
    ],
    'lunch' => ['days' => 'Pondelok – Piatok', 'time' => '11:00 – 14:00'],

    // Administrácia denného menu: /admin
    // Heslo zmeníte takto: php -r "echo password_hash('NOVE_HESLO', PASSWORD_DEFAULT);"
    'admin_password_hash' => '$2y$12$dtY93bJjgSAfV0/E92AoeOXPnWrayq/U2fqDy2myIoWY6amN0Oo5C',

    // Tajný kľúč na ochranu formulárov (náhodný reťazec).
    'secret' => 'bf37ab975f4389c3a62389427a0d6984fdb5ef3b31ea1eea',
];
