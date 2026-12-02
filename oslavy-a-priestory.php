<?php
require __DIR__ . '/inc/bootstrap.php';
$page = [
    'slug'        => 'oslavy-a-priestory',
    'title'       => 'Oslavy, svadby a prenájom priestorov',
    'description' => 'Prenájom priestorov na svadby, oslavy, krstiny, jubileá, kary a firemné akcie v Kláštore pod Znievom. Jedlo, výzdoba stolov aj obsluha – Hostinec Monastery.',
];
$form_type = 'Rodinná oslava / narodeniny / jubileum';

include __DIR__ . '/inc/header.php';

$hero = [
    'crumb'   => 'Oslavy a priestory',
    'title'   => 'Oslávte to <em>u nás</em>',
    'lead'    => 'Poskytneme priestor, uvaríme, prestrieme a obslúžime – vy sa venujete hosťom.',
    'image'   => 'oslava-16',
    'actions' => '<a class="btn btn--gold" href="#dopyt">Overiť voľný termín</a><a class="btn btn--glass" href="' . e(url('catering')) . '#ponuka">Zostaviť ponuku</a><a class="btn btn--glass" href="tel:' . e(cfg('phone_href')) . '">' . e(cfg('phone')) . '</a>',
];
include __DIR__ . '/inc/partials/page-hero.php';
?>

<section class="sec sec--cream">
    <div class="wrap">
        <header class="sec-head" data-reveal>
            <p class="label">Všetko na jednom mieste</p>
            <h2 class="sec-title">Postaráme sa <em>o celú oslavu</em></h2>
        </header>
        <div class="cards cards--4">
            <article class="card" data-reveal><h3>Priestor</h3><p>Spoločenská sála a reštaurácia, ktoré sa dajú podľa veľkosti akcie prepojiť.</p></article>
            <article class="card" data-reveal><h3>Jedlo</h3><p>Menu na mieru z našej kuchyne – predjedlá, polievky, hlavné jedlá.</p></article>
            <article class="card" data-reveal><h3>Výzdoba</h3><p>Prestretie, obrúsky, štóly a dekorácie zladené podľa vašich predstáv.</p></article>
            <article class="card" data-reveal><h3>Nápoje a obsluha</h3><p>Čapované pivo, víno, nealko – a obsluha počas celej akcie.</p></article>
        </div>
    </div>
</section>

<section class="sec sec--cream" id="priestory">
    <div class="wrap">
        <header class="sec-head" data-reveal>
            <p class="label">Prenájom priestorov</p>
            <h2 class="sec-title">Naše <em>priestory</em></h2>
            <p class="sec-head__text">Kapacitu, usporiadanie stolov aj časový rozsah prispôsobíme vašej akcii. Radi vám priestory ukážeme osobne.</p>
        </header>

        <article class="space" data-reveal>
            <div class="space__photos" data-gallery>
                <a href="<?= e(url('assets/img/gallery/oslava-09.webp')) ?>" data-lightbox data-caption="Spoločenská sála"><?= gimg('oslava-09', 'Spoločenská sála s dlhou tabuľou', '', '(max-width: 900px) 60vw, 30vw') ?></a>
                <a href="<?= e(url('assets/img/gallery/oslava-08.webp')) ?>" data-lightbox data-caption="Slávnostné prestretie v sále"><?= gimg('oslava-08', 'Slávnostné prestretie v sále', '', '(max-width: 900px) 40vw, 20vw') ?></a>
            </div>
            <div class="space__text">
                <p class="label">Pre väčšie spoločnosti</p>
                <h3>Spoločenská sála</h3>
                <p>Svetlá sála s veľkými oknami a čalúneným sedením pozdĺž stien. Na svadby, jubileá, krstiny a väčšie rodinné či firemné oslavy. Stoly zostavíme do dlhej slávnostnej tabule alebo podľa vášho želania.</p>
            </div>
        </article>

        <article class="space space--reverse" data-reveal>
            <div class="space__photos" data-gallery>
                <a href="<?= e(url('assets/img/gallery/priestor-02.webp')) ?>" data-lightbox data-caption="Reštaurácia"><?= gimg('priestor-02', 'Reštaurácia s tehlovým barom', '', '(max-width: 900px) 60vw, 30vw') ?></a>
                <a href="<?= e(url('assets/img/gallery/priestor-01.webp')) ?>" data-lightbox data-caption="Prechod z reštaurácie do sály"><?= gimg('priestor-01', 'Prechod z reštaurácie do sály', '', '(max-width: 900px) 40vw, 20vw') ?></a>
            </div>
            <div class="space__text">
                <p class="label">Pre menšie oslavy</p>
                <h3>Reštaurácia</h3>
                <p>Drevené stoly, tehlový bar s čapovaným pivom a teplé svetlo. Na menšie oslavy, posedenia s priateľmi, firemné obedy či smútočné posedenia. Dá sa prepojiť so sálou.</p>
            </div>
        </article>
    </div>
</section>

<section class="sec sec--sand sec--tight">
    <div class="wrap">
        <p class="label label--center">U nás sa oslavovali</p>
        <div class="chips chips--center chips--lg" data-reveal>
            <span class="chip">Svadby</span><span class="chip">Krstiny</span><span class="chip">Narodeniny</span><span class="chip">Jubileá</span><span class="chip">Firemné večierky</span><span class="chip">Stužkové</span><span class="chip">Stretávky spolužiakov</span><span class="chip">Prvé sväté prijímania</span><span class="chip">Zásnuby</span><span class="chip">Smútočné posedenia</span>
        </div>
    </div>
</section>

<?php include __DIR__ . '/inc/partials/reviews.php'; ?>

<?php
$inq = [
    'label' => 'Rezervácia termínu',
    'title' => 'Overte si <em>voľný termín</em>',
    'text'  => 'Napíšte nám dátum, približný počet hostí a typ akcie. Ozveme sa s ponukou a radi vám priestory ukážeme.',
    'image' => 'oslava-18',
    'bg'    => 'sand',
];
include __DIR__ . '/inc/partials/inquiry-section.php';
?>

<?php include __DIR__ . '/inc/footer.php'; ?>
