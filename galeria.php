<?php
require __DIR__ . '/inc/bootstrap.php';
$page = [
    'slug'        => 'galeria',
    'title'       => 'Galéria – oslavy, svadby a priestory',
    'description' => 'Fotogaléria Hostinca Monastery v Kláštore pod Znievom – slávnostne prestreté stoly na svadby a oslavy, výzdoba v rôznych farbách a interiér reštaurácie.',
];

$photos = [
    ['oslava-02', 'stoly', 'Tyrkysová slávnostná tabuľa'],
    ['priestor-02', 'priestory', 'Reštaurácia s tehlovým barom'],
    ['oslava-03', 'stoly', 'Ružová výzdoba so saténovou štólou'],
    ['oslava-17', 'jedlo', 'Slávnostné predjedlo'],
    ['oslava-09', 'stoly', 'Strieborná výzdoba v sále'],
    ['oslava-04', 'stoly', 'Ružová obrúska na tanieri'],
    ['priestor-01', 'priestory', 'Prechod z reštaurácie do sály'],
    ['oslava-10', 'stoly', 'Tyrkysová čipková štóla'],
    ['oslava-13', 'jedlo', 'Prípitok na oslave'],
    ['oslava-01', 'stoly', 'Výzdoba v šampanských tónoch'],
    ['oslava-18', 'stoly', 'Ružové mašle na tanieroch'],
    ['priestor-04', 'priestory', 'Posedenie v reštaurácii'],
    ['oslava-05', 'stoly', 'Tyrkysová obrúska'],
    ['oslava-15', 'jedlo', 'Studené predjedlo'],
    ['oslava-06', 'stoly', 'Strieborno-biela výzdoba'],
    ['oslava-16', 'stoly', 'Dlhá svadobná tabuľa'],
    ['oslava-11', 'stoly', 'Detail tyrkysového prestretia'],
    ['priestor-03', 'priestory', 'Interiér reštaurácie'],
    ['oslava-08', 'stoly', 'Tyrkysová výzdoba v sále'],
    ['oslava-14', 'stoly', 'Prestretý stôl s limonádou'],
    ['oslava-07', 'stoly', 'Strieborná výzdoba – detail'],
    ['oslava-12', 'stoly', 'Tyrkysové obrúsky'],
];
$filters = ['all' => 'Všetko', 'stoly' => 'Slávnostné stoly', 'priestory' => 'Priestory', 'jedlo' => 'Jedlo'];

include __DIR__ . '/inc/header.php';

$hero = [
    'crumb' => 'Galéria',
    'label' => 'Galéria',
    'title' => 'Takto to u nás <em>vyzerá</em>',
    'lead'  => 'Slávnostné tabule, ktoré sme pripravili pre našich hostí, a priestory, kde oslavujú.',
    'image' => 'oslava-02',
];
include __DIR__ . '/inc/partials/page-hero.php';
?>

<section class="sec sec--cream">
    <div class="wrap">
        <div class="filters" role="toolbar" aria-label="Filter galérie" data-filters>
            <?php foreach ($filters as $key => $label):
                $count = $key === 'all' ? count($photos) : count(array_filter($photos, fn($p) => $p[1] === $key)); ?>
                <button type="button" class="chip chip--btn<?= $key === 'all' ? ' is-active' : '' ?>" data-filter="<?= e($key) ?>" aria-pressed="<?= $key === 'all' ? 'true' : 'false' ?>"><?= e($label) ?> <small><?= $count ?></small></button>
            <?php endforeach; ?>
        </div>

        <div class="masonry" data-gallery data-masonry>
            <?php foreach ($photos as [$img, $cat, $alt]): ?>
                <a class="masonry__item" href="<?= e(url('assets/img/gallery/' . $img . '.webp')) ?>" data-lightbox data-caption="<?= e($alt) ?>" data-cat="<?= e($cat) ?>">
                    <?= gimg($img, $alt, '', '(max-width: 640px) 50vw, (max-width: 1000px) 33vw, 25vw') ?>
                    <span class="masonry__cap"><?= e($alt) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
