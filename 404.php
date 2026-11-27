<?php
require __DIR__ . '/inc/bootstrap.php';
http_response_code(404);
$page = [
    'slug'        => '404',
    'title'       => 'Stránka sa nenašla',
    'description' => 'Hľadaná stránka neexistuje.',
];
include __DIR__ . '/inc/header.php';
?>

<section class="phero phero--plain phero--center">
    <div class="wrap phero__inner">
        <p class="label label--gold">Chyba 404</p>
        <h1 class="phero__title">Táto stránka <em>tu nie je</em></h1>
        <p class="phero__lead">Možno bola presunutá. Denné menu a oslavy sú však stále na svojom mieste.</p>
        <div class="btn-row"><a class="btn btn--gold" href="<?= e(url()) ?>">Na úvod</a><button class="btn btn--glass" type="button" data-menu-open>Denné menu</button></div>
    </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
