<?php
/** @var array $page */
$page += [
    'title'       => '',
    'description' => 'Hostinec Monastery v Kláštore pod Znievom – denné menu od pondelka do piatku, catering na oslavy a svadby, prenájom priestorov na rodinné a firemné akcie.',
    'slug'        => '',
    'og_image'    => 'assets/img/og-image.jpg',
    'body_class'  => '',
];
$fullTitle = $page['title'] ? $page['title'] . ' | ' . cfg('name') : cfg('name') . ' Kláštor pod Znievom – denné menu a oslavy';
$canonical = abs_url($page['slug']);

$nav = [
    ''                  => 'Domov',
    'denne-menu'        => 'Denné menu',
    'catering'          => 'Catering',
    'oslavy-a-priestory'=> 'Oslavy & priestory',
    'galeria'           => 'Galéria',
    'kontakt'           => 'Kontakt',
];

$addr = cfg('address');
$schema = [
    '@context'      => 'https://schema.org',
    '@type'         => 'Restaurant',
    'name'          => cfg('name'),
    'slogan'        => cfg('tagline'),
    'url'           => abs_url(),
    'logo'          => abs_url('assets/img/brand/icon-512.png'),
    'image'         => abs_url('assets/img/og-image.jpg'),
    'telephone'     => cfg('phone_href'),
    'servesCuisine' => ['Slovenská', 'Domáca kuchyňa'],
    'priceRange'    => '€',
    'hasMenu'       => abs_url('denne-menu'),
    'acceptsReservations' => true,
    'address'       => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => $addr['street'],
        'postalCode'      => $addr['zip'],
        'addressLocality' => $addr['city'],
        'addressCountry'  => 'SK',
    ],
    'geo' => ['@type' => 'GeoCoordinates', 'latitude' => cfg('geo.lat'), 'longitude' => cfg('geo.lng')],
];
if (cfg('email')) { $schema['email'] = cfg('email'); }
foreach ((array) cfg('hours_schema') as $hs) {
    $schema['openingHoursSpecification'][] = ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $hs['days'], 'opens' => $hs['opens'], 'closes' => $hs['closes']];
}
$same = array_values(array_filter([cfg('facebook'), cfg('instagram')]));
if ($same) { $schema['sameAs'] = $same; }
?><!doctype html>
<html lang="sk">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($fullTitle) ?></title>
<meta name="description" content="<?= e($page['description']) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta name="theme-color" content="#1c120d">

<meta property="og:type" content="website">
<meta property="og:locale" content="sk_SK">
<meta property="og:site_name" content="<?= e(cfg('name')) ?>">
<meta property="og:title" content="<?= e($fullTitle) ?>">
<meta property="og:description" content="<?= e($page['description']) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e(abs_url($page['og_image'])) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">

<link rel="icon" href="<?= e(url('favicon.ico')) ?>" sizes="32x32">
<link rel="icon" type="image/png" href="<?= e(url('assets/img/brand/icon-192.png')) ?>" sizes="192x192">
<link rel="apple-touch-icon" href="<?= e(url('apple-touch-icon.png')) ?>">
<link rel="manifest" href="<?= e(url('site.webmanifest')) ?>">

<link rel="preload" href="<?= e(url('assets/fonts/dm-serif-display-regular.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= e(url('assets/fonts/dm-sans-regular.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
<script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
</head>
<body class="<?= e(trim('page-' . ($page['slug'] ?: 'home') . ' ' . $page['body_class'])) ?>">
<a class="skip-link" href="#obsah">Preskočiť na obsah</a>

<header class="header" data-header>
    <div class="wrap header__inner">
        <a class="header__logo" href="<?= e(url()) ?>" aria-label="<?= e(cfg('name')) ?> – úvod">
            <img src="<?= e(url('assets/img/brand/logo-light.png')) ?>" alt="<?= e(cfg('name')) ?>" width="640" height="386">
        </a>

        <nav class="header__nav" id="hlavne-menu" aria-label="Hlavné menu" data-nav>
            <ul class="header__links">
                <?php foreach ($nav as $slug => $label): if ($slug === '') continue; ?>
                    <li><a href="<?= e(url($slug)) ?>"<?= $page['slug'] === $slug ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
                <?php endforeach; ?>
            </ul>
            <div class="header__mobile">
                <a class="btn btn--gold" href="tel:<?= e(cfg('phone_href')) ?>" data-reserve-open>Rezervovať stôl</a>
                <a class="btn btn--glass" href="<?= e(($page['slug'] ?? '') === 'catering' || ($page['slug'] ?? '') === '' ? '#ponuka' : url('catering') . '#ponuka') ?>">Zostaviť ponuku</a>
                <button class="btn btn--glass" type="button" data-menu-open>Denné menu</button>
                <a class="btn btn--glass" href="tel:<?= e(cfg('phone_href')) ?>"><?= e(cfg('phone')) ?></a>
                <p><?= e(full_address()) ?></p>
            </div>
        </nav>

        <div class="header__actions">
            <a class="header__phone" href="tel:<?= e(cfg('phone_href')) ?>"><?= icon('phone') ?><?= e(cfg('phone')) ?></a>
            <a class="btn btn--gold btn--sm header__menu-btn" href="<?= e(($page['slug'] ?? '') === 'catering' ? '#ponuka' : (($page['slug'] ?? '') === '' ? '#ponuka' : url('catering') . '#ponuka')) ?>">Zostaviť ponuku</a>
            <button class="burger" type="button" aria-controls="hlavne-menu" aria-expanded="false" aria-label="Otvoriť navigáciu" data-burger><span></span><span></span></button>
        </div>
    </div>
</header>

<main id="obsah">
