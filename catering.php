<?php
require __DIR__ . '/inc/bootstrap.php';
$page = [
    'slug'        => 'catering',
    'title'       => 'Catering na oslavy, svadby a firemné akcie',
    'description' => 'Catering z Hostinca Monastery – jedlo na svadby, oslavy, krstiny, kary a firemné akcie v Kláštore pod Znievom a okolí. Menu na mieru, nezáväzný dopyt na ' . cfg('phone') . '.',
];
$form_type = 'Catering – jedlo na vašu akciu';
include __DIR__ . '/inc/header.php';

$hero = [
    'crumb'   => 'Catering',
    'label'   => 'Catering',
    'title'   => 'Catering <em>na vašu akciu</em>',
    'lead'    => 'Domáca kuchyňa z nášho hostinca na vašej oslave, svadbe či firemnej akcii. Menu zostavíme spolu – podľa počtu hostí, chuti aj rozpočtu.',
    'image'   => 'oslava-15',
    'actions' => '<a class="btn btn--gold" href="#ponuka">Zostaviť ponuku</a><a class="btn btn--glass" href="#dopyt">Nezáväzný dopyt</a><a class="btn btn--glass" href="tel:' . e(cfg('phone_href')) . '">' . e(cfg('phone')) . '</a>',
];
include __DIR__ . '/inc/partials/page-hero.php';
?>

<section class="sec sec--cream">
    <div class="wrap">
        <header class="sec-head" data-reveal>
            <p class="label">Pre koho varíme</p>
            <h2 class="sec-title">Na každú <em>príležitosť</em></h2>
        </header>
        <div class="cards cards--3">
            <article class="card" data-reveal><h3>Svadby</h3><p>Slávnostné menu pre novomanželov a hostí, od predjedla po večerný chod.</p></article>
            <article class="card" data-reveal><h3>Narodeniny a jubileá</h3><p>Okrúhle výročia a oslavy s rodinou a priateľmi.</p></article>
            <article class="card" data-reveal><h3>Krstiny</h3><p>Pohostenie pre rodinu po obrade.</p></article>
            <article class="card" data-reveal><h3>Firemné akcie</h3><p>Večierky, porady, školenia a stretnutia s partnermi.</p></article>
            <article class="card" data-reveal><h3>Smútočné posedenia</h3><p>Dôstojné pohostenie pre rodinu a blízkych po rozlúčke.</p></article>
            <article class="card" data-reveal><h3>Stužkové a stretávky</h3><p>Stretnutia spolužiakov, rodákov a spolkov.</p></article>
        </div>
    </div>
</section>

<section class="sec sec--cream sec--flush-top">
    <div class="wrap">
        <div class="split-card split-card--dark" data-reveal>
            <figure class="split-card__img"><?= gimg('oslava-17', 'Slávnostné predjedlo', '', '(max-width: 900px) 100vw, 50vw') ?></figure>
            <div class="split-card__body">
                <p class="label label--gold">Čo pripravíme</p>
                <h2 class="sec-title sec-title--light">Menu <em>na mieru</em></h2>
                <p class="split-card__lead">Nemáme jedno univerzálne menu. Každú akciu riešime zvlášť – podľa toho, koľko hostí čakáte a čo im chcete ponúknuť.</p>
                <ul class="menu-ideas">
                    <li><strong>Studené misy a predjedlá</strong><span>Obložené misy, syrové a mäsové predjedlá, šaláty.</span></li>
                    <li><strong>Polievky</strong><span>Slávnostný vývar, kapustnica, gulášová a ďalšie podľa dohody.</span></li>
                    <li><strong>Teplé hlavné jedlá</strong><span>Pečené mäsá, rezne a domáce prílohy.</span></li>
                    <li><strong>Bezmäsité a špeciálne jedlá</strong><span>Pamätáme na vegetariánov aj hostí s alergiami.</span></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="sec sec--sand">
    <div class="wrap">
        <header class="sec-head" data-reveal>
            <p class="label">Ako to prebieha</p>
            <h2 class="sec-title">Jednoducho <em>a bez starostí</em></h2>
        </header>
        <ol class="flow flow--cards">
            <li data-reveal><strong>Ozvete sa</strong><span>Zavolajte na <a href="tel:<?= e(cfg('phone_href')) ?>"><?= e(cfg('phone')) ?></a> alebo vyplňte formulár nižšie.</span></li>
            <li data-reveal><strong>Navrhneme menu</strong><span>Podľa počtu hostí, typu akcie a vašich predstáv, aj s cenou.</span></li>
            <li data-reveal><strong>Doladíme detaily</strong><span>Termín, čas, porcie a vyzdvihnutie alebo dovoz podľa dohody.</span></li>
            <li data-reveal><strong>Uvaríme</strong><span>Všetko čerstvé na dohodnutý čas. Vy sa venujete hosťom.</span></li>
        </ol>
    </div>
</section>

<section class="sec sec--cream">
    <div class="wrap faq-layout">
        <header data-reveal>
            <p class="label">Časté otázky</p>
            <h2 class="sec-title">Čo vás <em>zaujíma</em></h2>
        </header>
        <div class="faq" data-reveal>
            <details><summary>Ako dlho vopred sa treba ozvať?</summary><p>Čím skôr, tým lepšie – najmä pri svadbách a víkendových termínoch. Pri menších akciách sa vieme dohodnúť aj na kratšom termíne.</p></details>
            <details><summary>Dá sa catering spojiť s prenájmom vašich priestorov?</summary><p>Áno. Oslavu môžete usporiadať priamo u nás. <a href="<?= e(url('oslavy-a-priestory')) ?>">Pozrite si priestory.</a></p></details>
            <details><summary>Viete pripraviť jedlá pre alergikov či vegetariánov?</summary><p>Áno. Napíšte nám, koľko hostí má špeciálne požiadavky, a menu prispôsobíme.</p></details>
            <details><summary>Koľko catering stojí?</summary><p>Závisí od počtu hostí a zvoleného menu. Po krátkom rozhovore vám pripravíme nezáväznú ponuku.</p></details>
        </div>
    </div>
</section>

<?php include __DIR__ . '/inc/partials/calculator.php'; ?>

<?php
$inq = [
    'label' => 'Catering',
    'title' => 'Radšej <em>napísať</em>?',
    'text'  => 'Napíšte nám, čo oslavujete a pre koľko ľudí. Ozveme sa s návrhom menu a cenou.',
    'image' => 'oslava-15',
];
include __DIR__ . '/inc/partials/inquiry-section.php';
?>

<?php include __DIR__ . '/inc/footer.php'; ?>
