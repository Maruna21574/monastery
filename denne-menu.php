<?php
require __DIR__ . '/inc/bootstrap.php';
$menu = menu_load();
$todayIdx = menu_today_index($menu);
$isCurrent = menu_is_current($menu);
$range = menu_range_label($menu);
$page = [
    'slug'        => 'denne-menu',
    'title'       => 'Denné menu' . ($range ? ' ' . $range : ''),
    'description' => 'Denné menu Hostinca Monastery v Kláštore pod Znievom' . ($range ? ' (' . $range . ')' : '') . ' – polievka a hlavné jedlo od ' . (menu_min_price($menu) ?: '7 €') . ', týždenná ponuka, alergény.',
];
include __DIR__ . '/inc/header.php';

$hero = [
    'crumb'   => 'Denné menu',
    'label'   => cfg('lunch.days') . ' · ' . cfg('lunch.time'),
    'title'   => 'Denné <em>menu</em>',
    'lead'    => $range ? 'Platí ' . e($range) . '. Polievka 0,33 l je v cene menu, samostatná polievka stojí ' . e(price($menu['soup_price']) ?: '2,50 €') . '.' : '',
    'image'   => 'priestor-04',
    'soft'    => true,
    'actions' => '<a class="btn btn--gold" href="tel:' . e(cfg('phone_href')) . '" data-reserve-open>Rezervovať stôl</a><button class="btn btn--glass" type="button" data-print>Vytlačiť menu</button>',
];
include __DIR__ . '/inc/partials/page-hero.php';
?>

<section class="sec sec--sand">
    <div class="wrap">
        <?php if (!$isCurrent): ?>
            <p class="notice">Zobrazujeme posledné zverejnené menu. Aktuálnu ponuku vám povieme na <a href="tel:<?= e(cfg('phone_href')) ?>"><?= e(cfg('phone')) ?></a>.</p>
        <?php endif; ?>

        <h2 class="sr-only">Menu na týždeň</h2>
        <?php $cardsIds = true; include __DIR__ . '/inc/partials/day-cards.php'; ?>

        <?php if ($menu['weekly']): ?>
            <div class="weekly-box" id="tyzdenna-ponuka">
                <div class="weekly-box__head">
                    <h3>Týždenná ponuka</h3>
                    <p>Dá sa objednať každý deň počas celého týždňa.</p>
                </div>
                <ul class="weekly-box__list">
                    <?php foreach ($menu['weekly'] as $g): foreach ($g['items'] as $it): ?>
                        <li><span><?= e($it['name']) ?> <?= allergens_html($it['allergens'] ?? '') ?></span><b><?= e(price($g['price'])) ?></b></li>
                    <?php endforeach; endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($menu['note']): ?><p class="fineprint"><?= e($menu['note']) ?> Čísla v zátvorkách označujú alergény.</p><?php endif; ?>
    </div>
</section>

<section class="sec sec--cream">
    <div class="wrap">
        <header class="sec-head" data-reveal>
            <p class="label">Pre alergikov</p>
            <h2 class="sec-title">Zoznam <em>alergénov</em></h2>
        </header>
        <ol class="allergens-grid" data-reveal>
            <?php foreach (ALLERGENS as $n => $label): ?>
                <li><span><?= $n ?></span><?= e($label) ?></li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
