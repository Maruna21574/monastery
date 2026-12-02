<?php
/** Sekcia „Ako sa k nám dostanete“ – adresa, hodiny a mapa (načíta sa až po kliknutí). */
$mapSrc = 'https://maps.google.com/maps?q=' . rawurlencode(full_address()) . '&z=16&output=embed';
?>
<section class="sec sec--cream findus" id="kde-sme">
    <div class="wrap">
        <header class="sec-head" data-reveal>
            <p class="label">Kde nás nájdete</p>
            <h2 class="sec-title">Ako sa <em>k nám dostanete</em></h2>
        </header>

        <div class="findus__grid">
            <div class="findus__card" data-reveal>
                <dl class="findus__facts">
                    <div>
                        <dt>Adresa</dt>
                        <dd><?= e(cfg('address.street')) ?><br><?= e(cfg('address.zip') . ' ' . cfg('address.city')) ?></dd>
                    </div>
                    <div>
                        <dt>Otváracie hodiny</dt>
                        <dd>
                            <?php foreach (cfg('hours') as $h): ?>
                                <span class="findus__row"><span><?= e($h['days']) ?></span><b><?= e($h['time']) ?></b></span>
                            <?php endforeach; ?>
                            <span class="findus__row"><span>Denné menu</span><b><?= e(cfg('lunch.time')) ?></b></span>
                        </dd>
                    </div>
                    <div>
                        <dt>Telefón</dt>
                        <dd><a href="tel:<?= e(cfg('phone_href')) ?>"><?= e(cfg('phone')) ?></a></dd>
                    </div>
                </dl>
                <div class="btn-row">
                    <a class="btn btn--gold" href="<?= e(maps_link()) ?>" target="_blank" rel="noopener">Navigovať</a>
                    <a class="btn btn--glass" href="tel:<?= e(cfg('phone_href')) ?>" data-reserve-open>Rezervovať stôl</a>
                </div>
            </div>

            <div class="map findus__map" data-map data-reveal>
                <iframe title="Mapa – Hostinec Monastery" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="<?= e($mapSrc) ?>"></iframe>
            </div>
        </div>
    </div>
</section>
