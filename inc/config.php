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


    // ===== Kalkulačka cateringu a osláv ("Zostavte si ponuku") =====
    // !!! CENY SÚ ZÁSTUPNÉ – PRED ZVEREJNENÍM ICH UPRAVTE NA SKUTOČNÉ !!!
    // pp = cena na osobu (€), fixed = jednorazová cena (€). 'show_price' => false cenu skryje
    // (návštevník potom len zostaví výber a odošle dopyt).
    'calc' => [
        'show_price' => true,
        'min_guests' => 10,
        'max_guests' => 200,
        'spread'     => 0.10,   // odhad sa zobrazí ako rozpätie ±10 %
        'events' => [
            'svadba'   => ['label' => 'Svadba',               'type' => 'Svadba',                                  'menu' => 'slavnostne'],
            'oslava'   => ['label' => 'Narodeniny / jubileum','type' => 'Rodinná oslava / narodeniny / jubileum',  'menu' => 'zaklad'],
            'krstiny'  => ['label' => 'Krstiny',              'type' => 'Krstiny',                                 'menu' => 'zaklad'],
            'firma'    => ['label' => 'Firemná akcia',        'type' => 'Firemná akcia / večierok',                'menu' => 'bufet'],
            'kar'      => ['label' => 'Smútočné posedenie',   'type' => 'Smútočné posedenie (kar)',                'menu' => 'zaklad'],
            'ine'      => ['label' => 'Iná akcia',            'type' => 'Iné',                                     'menu' => 'zaklad'],
        ],
        'menus' => [
            'zaklad'     => ['name' => 'Domáce menu',        'desc' => 'Polievka, hlavné jedlo s prílohou a domáci dezert.', 'pp' => 14],
            'slavnostne' => ['name' => 'Slávnostné menu',    'desc' => 'Predjedlo, polievka, hlavné jedlo, dezert a večerný chod.', 'pp' => 24],
            'bufet'      => ['name' => 'Teplý a studený bufet', 'desc' => 'Výber teplých jedál a studených misiek, hostia sa obslúžia sami.', 'pp' => 18],
            'misy'       => ['name' => 'Studené misy',       'desc' => 'Obložené misy, predjedlá a šaláty na pohostenie.', 'pp' => 9],
        ],
        'extras' => [
            'napoje'  => ['name' => 'Nápojový balíček',        'desc' => 'Nealko a čapované pivo počas akcie.',              'pp' => 10,  'where' => 'sala'],
            'obsluha' => ['name' => 'Obsluha počas akcie',     'desc' => 'Čašníci, ktorí sa starajú o hostí.',               'pp' => 4,   'where' => 'sala'],
            'vyzdoba' => ['name' => 'Výzdoba stolov',          'desc' => 'Prestretie, obrúsky, štóly a dekorácie podľa predstáv.', 'pp' => 3, 'where' => 'all'],
            'sala'    => ['name' => 'Prenájom spoločenskej sály', 'desc' => 'Priestor na celú akciu.',                       'fixed' => 150, 'where' => 'sala'],
            'dovoz'   => ['name' => 'Dovoz a donáška',         'desc' => 'Jedlo privezieme na vaše miesto.',                 'fixed' => 30, 'where' => 'dovoz'],
        ],
    ],
    // Administrácia denného menu: /admin
    // Heslo zmeníte takto: php -r "echo password_hash('NOVE_HESLO', PASSWORD_DEFAULT);"
    'admin_password_hash' => '$2y$12$4ZqoDJQv3EZojkZv1rqK0eEdgfhgzs46yM.VdUhzy5HtGUeBW6z.K',

    // Tajný kľúč na ochranu formulárov (náhodný reťazec).
    'secret' => 'bf37ab975f4389c3a62389427a0d6984fdb5ef3b31ea1eea',
];
