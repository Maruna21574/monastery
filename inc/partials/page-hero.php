<?php
/**
 * Úvodný obrázkový blok podstránky.
 * @var array $hero ['crumb','label','title'(HTML),'lead'(HTML),'image','soft','actions'(HTML)]
 */
$hero += ['crumb' => '', 'label' => '', 'title' => '', 'lead' => '', 'image' => '', 'soft' => false, 'actions' => ''];
?>
<section class="phero<?= $hero['image'] ? '' : ' phero--plain' ?>">
    <?php if ($hero['image']): ?>
        <div class="phero__bg<?= $hero['soft'] ? ' phero__bg--soft' : '' ?>" aria-hidden="true"><?= himg($hero['image'], false) ?></div>
    <?php endif; ?>
    <div class="wrap phero__inner">
        <nav class="phero__crumb" aria-label="Omrvinková navigácia"><a href="<?= e(url()) ?>">Domov</a><span aria-hidden="true">/</span><span aria-current="page"><?= e($hero['crumb']) ?></span></nav>
        <h1 class="phero__title"><?= $hero['title'] ?></h1>
        <?php if ($hero['lead']): ?><p class="phero__lead"><?= $hero['lead'] ?></p><?php endif; ?>
        <?php if ($hero['actions']): ?><div class="btn-row"><?= $hero['actions'] ?></div><?php endif; ?>
    </div>
</section>
