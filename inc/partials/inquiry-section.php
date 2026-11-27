<?php
/**
 * Sekcia s dopytom: tmavý panel s kontaktom + formulár v jednej karte.
 * @var array $inq ['label','title'(HTML),'text','image','bg']
 */
$inq += ['label' => 'Nezáväzný dopyt', 'title' => 'Napíšte <em>nám</em>', 'text' => '', 'image' => 'oslava-08', 'bg' => 'sand'];
?>
<section class="sec sec--<?= e($inq['bg']) ?>" id="dopyt">
    <div class="wrap">
        <div class="inquiry-card" data-reveal>
            <aside class="inquiry-card__side">
                <div class="inquiry-card__bg" aria-hidden="true"><?= gimg($inq['image'], '', '', '(max-width: 900px) 100vw, 40vw') ?></div>
                <div class="inquiry-card__intro">
                    <p class="label label--gold"><?= e($inq['label']) ?></p>
                    <h2 class="inquiry-card__title"><?= $inq['title'] ?></h2>
                    <?php if ($inq['text']): ?><p class="inquiry-card__text"><?= e($inq['text']) ?></p><?php endif; ?>
                </div>
                <dl class="inquiry-card__contacts">
                    <div>
                        <dt>Telefón</dt>
                        <dd><a class="inquiry-card__phone" href="tel:<?= e(cfg('phone_href')) ?>"><?= e(cfg('phone')) ?></a></dd>
                    </div>
                    <?php if (cfg('email')): ?>
                        <div><dt>E-mail</dt><dd><a href="mailto:<?= e(cfg('email')) ?>"><?= e(cfg('email')) ?></a></dd></div>
                    <?php endif; ?>
                    <div>
                        <dt>Adresa</dt>
                        <dd><a href="<?= e(maps_link()) ?>" target="_blank" rel="noopener"><?= e(full_address()) ?></a></dd>
                    </div>
                    <div>
                        <dt>Denné menu</dt>
                        <dd><?= e(cfg('lunch.days')) ?>, <?= e(cfg('lunch.time')) ?></dd>
                    </div>
                </dl>
            </aside>
            <div class="inquiry-card__form">
                <?php include __DIR__ . '/inquiry-form.php'; ?>
            </div>
        </div>
    </div>
</section>
