<?php
require __DIR__ . '/inc/bootstrap.php';
$page = [
    'slug'        => 'kontakt',
    'title'       => 'Kontakt a rezervácie',
    'description' => 'Kontakt na Hostinec Monastery: ' . full_address() . ', tel. ' . cfg('phone') . '. Rezervácie stolov, dopyty na oslavy, svadby a catering.',
];
$form_type = $_GET['typ'] ?? '';
include __DIR__ . '/inc/header.php';

$hero = [
    'crumb'   => 'Kontakt',
    'label'   => 'Kontakt',
    'title'   => 'Tešíme sa <em>na vás</em>',
    'lead'    => 'Rezervácia stola, oslava, svadba alebo catering – najrýchlejšie to vybavíme telefonicky.',
    'image'   => 'priestor-03',
    'soft'    => true,
    'actions' => '<a class="btn btn--gold" href="tel:' . e(cfg('phone_href')) . '">' . e(cfg('phone')) . '</a>',
];
include __DIR__ . '/inc/partials/page-hero.php';
?>

<section class="sec sec--cream">
    <div class="wrap">
        <div class="info-cards">
            <a class="info-card info-card--dark" href="tel:<?= e(cfg('phone_href')) ?>" data-reveal>
                <p class="label label--gold">Telefón</p>
                <strong><?= e(cfg('phone')) ?></strong>
                <span>Rezervácie, oslavy, catering</span>
            </a>
            <a class="info-card" href="<?= e(maps_link()) ?>" target="_blank" rel="noopener" data-reveal>
                <p class="label">Adresa</p>
                <strong><?= e(cfg('address.street')) ?></strong>
                <span><?= e(cfg('address.zip') . ' ' . cfg('address.city')) ?> · Navigovať →</span>
            </a>
            <div class="info-card" data-reveal>
                <p class="label">Otváracie hodiny</p>
                <dl class="hours hours--card">
                    <?php foreach (cfg('hours') as $h): ?><dt><?= e($h['days']) ?></dt><dd><?= e($h['time']) ?></dd><?php endforeach; ?>
                    <dt>Denné menu</dt><dd><?= e(cfg('lunch.time')) ?></dd>
                </dl>
            </div>
        </div>

        <div class="map" data-map data-reveal>
            <iframe title="Mapa – Hostinec Monastery" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://maps.google.com/maps?q=<?= e(rawurlencode(full_address())) ?>&amp;z=16&amp;output=embed"></iframe>
        </div>
    </div>
</section>

<section class="sec sec--sand">
    <div class="wrap">
        <header class="sec-head" data-reveal>
            <h2 class="sec-title">Naše <em>priestory</em></h2>
        </header>
        <div class="themes__panel photos-grid" data-gallery>
            <?php foreach ([['priestor-02', 'Reštaurácia s tehlovým barom'], ['oslava-09', 'Spoločenská sála'], ['priestor-04', 'Posedenie v reštaurácii'], ['oslava-08', 'Slávnostné prestretie v sále']] as [$img, $cap]): ?>
                <a href="<?= e(url('assets/img/gallery/' . $img . '.webp')) ?>" data-lightbox data-caption="<?= e($cap) ?>" data-reveal><?= gimg($img, $cap, '', '(max-width: 700px) 50vw, 25vw') ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
$inq = [
    'label' => 'Napíšte nám',
    'title' => 'Nezáväzný <em>dopyt</em>',
    'text'  => 'Oslava, svadba, catering alebo rezervácia – vyplňte pár údajov a ozveme sa vám.',
    'image' => 'priestor-02',
];
include __DIR__ . '/inc/partials/inquiry-section.php';
?>

<?php include __DIR__ . '/inc/footer.php'; ?>
