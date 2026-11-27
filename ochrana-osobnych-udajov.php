<?php
require __DIR__ . '/inc/bootstrap.php';
$page = [
    'slug'        => 'ochrana-osobnych-udajov',
    'title'       => 'Ochrana osobných údajov',
    'description' => 'Informácie o spracúvaní osobných údajov na webe Hostinca Monastery.',
];
$operator = cfg('operator') ?: cfg('name') . ', ' . full_address();
include __DIR__ . '/inc/header.php';

$hero = ['crumb' => 'Ochrana osobných údajov', 'title' => 'Ochrana <em>osobných údajov</em>'];
include __DIR__ . '/inc/partials/page-hero.php';
?>

<section class="sec sec--cream">
    <div class="wrap prose">
        <h2>Prevádzkovateľ</h2>
        <p><?= e($operator) ?><br>Telefón: <a href="tel:<?= e(cfg('phone_href')) ?>"><?= e(cfg('phone')) ?></a><?php if (cfg('email')): ?>, e-mail: <a href="mailto:<?= e(cfg('email')) ?>"><?= e(cfg('email')) ?></a><?php endif; ?></p>

        <h2>Aké údaje spracúvame a prečo</h2>
        <p>Ak nám pošlete dopyt cez formulár na tomto webe, spracúvame údaje, ktoré do neho vyplníte – meno, telefón, prípadne e-mail, termín a podrobnosti o akcii. Používame ich výlučne na to, aby sme vám mohli odpovedať a pripraviť ponuku (predzmluvné vzťahy podľa čl. 6 ods. 1 písm. b) GDPR a váš súhlas podľa čl. 6 ods. 1 písm. a) GDPR).</p>

        <h2>Ako dlho údaje uchovávame</h2>
        <p>Údaje z dopytu uchovávame len po dobu potrebnú na vybavenie vašej požiadavky, najdlhšie však 1 rok, pokiaľ z nej nevznikne objednávka. V prípade objednávky ich uchovávame po dobu vyžadovanú účtovnými a daňovými predpismi.</p>

        <h2>Komu údaje poskytujeme</h2>
        <p>Vaše údaje nepredávame ani neposkytujeme tretím stranám na marketingové účely. Prístup k nim môže mať iba poskytovateľ webhostingu a e-mailových služieb, ktorý ich spracúva v našom mene.</p>

        <h2>Cookies a mapa</h2>
        <p>Tento web nepoužíva analytické ani reklamné cookies. Na stránke Kontakt je vložená mapa Google Maps, ktorá sa načíta spolu so stránkou – spoločnosť Google môže pri jej zobrazení spracúvať údaje (napr. IP adresu) a ukladať cookies podľa vlastných <a href="https://policies.google.com/privacy?hl=sk" target="_blank" rel="noopener">zásad ochrany súkromia</a>.</p>

        <h2>Vaše práva</h2>
        <p>Máte právo na prístup k svojim údajom, ich opravu, vymazanie, obmedzenie spracúvania, prenosnosť a právo kedykoľvek odvolať súhlas. Stačí nás kontaktovať telefonicky alebo osobne. Máte tiež právo podať sťažnosť na Úrad na ochranu osobných údajov SR (<a href="https://dataprotection.gov.sk" target="_blank" rel="noopener">dataprotection.gov.sk</a>).</p>
    </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
