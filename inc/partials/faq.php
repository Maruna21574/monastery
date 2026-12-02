<?php
/**
 * Časté otázky na hlavnej stránke. Odpovede vychádzajú len z údajov, ktoré web už obsahuje
 * (otváracie hodiny, denné menu, adresa, catering, rezervácie, odpovede z podstránky Catering).
 *
 * Ďalšie otázky pridajte do poľa $faq nižšie, každá je [otázka, odpoveď v HTML].
 * Odporúčame doplniť to, čo viete len vy – napríklad:
 *   platba kartou, kapacita sály a reštaurácie, detské menu, parkovanie, psy.
 * Odpovede sa automaticky pridajú aj do údajov pre Google (FAQPage).
 */
$fm = $menu ?? menu_load();
$fMin = menu_min_price($fm) ?: '';
$fSoup = price($fm['soup_price'] ?? '') ?: '';
$fPhone = '<a href="tel:' . e(cfg('phone_href')) . '">' . e(cfg('phone')) . '</a>';

$fHours = [];
foreach (cfg('hours') as $h) { $fHours[] = $h['days'] . ': ' . $h['time']; }

$faq = [
    [
        'Kedy máte otvorené?',
        e(implode('. ', $fHours)) . '.',
    ],
    [
        'Kedy je denné menu a koľko stojí?',
        'Denné menu podávame ' . e(mb_strtolower(cfg('lunch.days'))) . ' ' . e(cfg('lunch.time')) . '.'
            . ($fMin ? ' Menu s polievkou je od ' . e($fMin) . '.' : '')
            . ($fSoup ? ' Polievka 0,33 l je v cene menu, samostatná polievka stojí ' . e($fSoup) . '.' : ''),
    ],
    [
        'Kde nájdem aktuálne denné menu?',
        'Na tejto stránke cez tlačidlo <button class="faq__link" type="button" data-menu-open>Denné menu</button> alebo na stránke <a href="' . e(url('denne-menu')) . '">Denné menu</a>. Ak práve nie je zverejnené, ponuku vám radi povieme telefonicky na ' . $fPhone . '.',
    ],
    [
        'Ako si rezervujem stôl?',
        'Zavolajte na ' . $fPhone . ' alebo vyplňte <a href="tel:' . e(cfg('phone_href')) . '" data-reserve-open>rezerváciu na webe</a>. Ozveme sa vám a termín potvrdíme.',
    ],
    [
        'Ako naplánujem oslavu alebo svadbu?',
        'Poskytneme priestor (spoločenskú sálu aj reštauráciu), uvaríme, prestrieme a obslúžime. Napíšte nám dátum, približný počet hostí a typ akcie cez <a href="' . e(url('oslavy-a-priestory#dopyt')) . '">nezáväzný dopyt</a> alebo zavolajte na ' . $fPhone . '.',
    ],
    [
        'Ako dlho vopred sa treba ozvať?',
        'Čím skôr, tým lepšie – najmä pri svadbách a víkendových termínoch. Pri menších akciách sa vieme dohodnúť aj na kratšom termíne.',
    ],
    [
        'Robíte catering aj mimo hostinca?',
        'Áno. Jedlo pripravíme na oslavu doma, v kultúrnom dome alebo vo firme, v množstve a čase, aký potrebujete. Viac na stránke <a href="' . e(url('catering')) . '">Catering</a>.',
    ],
    [
        'Koľko catering stojí?',
        'Závisí od počtu hostí a zvoleného menu. Po krátkom rozhovore vám pripravíme nezáväznú ponuku.',
    ],
    [
        'Uvádzate alergény a viete pripraviť jedlá pre alergikov?',
        'Áno, pri jedlách v dennom menu sú v zátvorkách čísla alergénov. Pri cateringu vieme pripraviť jedlá pre alergikov aj vegetariánov – napíšte nám, koľko hostí má špeciálne požiadavky, a menu prispôsobíme.',
    ],
];

// Údaje pre Google (bez HTML)
$faqSchema = [
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(fn($f) => [
        '@type'          => 'Question',
        'name'           => $f[0],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(html_entity_decode(strip_tags($f[1]), ENT_QUOTES, 'UTF-8'))],
    ], $faq),
];
?>
<section class="sec sec--cream" id="otazky">
    <div class="wrap faq-layout">
        <header data-reveal>
            <p class="label">Časté otázky</p>
            <h2 class="sec-title">Dobré <em>vedieť</em></h2>
            <p class="faq__lead">Základné veci o hostinci na jednom mieste. Nenašli ste, čo hľadáte? Zavolajte nám na <?= $fPhone ?>.</p>
        </header>
        <div class="faq" data-reveal>
            <?php foreach ($faq as [$q, $a]): ?>
                <details name="faq"><summary><?= e($q) ?></summary><p><?= $a ?></p></details>
            <?php endforeach; ?>
        </div>
    </div>
    <script type="application/ld+json"><?= json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
</section>
