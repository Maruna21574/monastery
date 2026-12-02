</main>

<footer class="footer">
    <div class="wrap">
        <div class="footer__top">
            <div class="footer__brand">
                <img src="<?= e(url('assets/img/brand/logo-light.png')) ?>" alt="<?= e(cfg('name')) ?>" width="640" height="386" loading="lazy">
                <p>Domáca kuchyňa, čapované pivo a priestory na oslavy v Kláštore pod Znievom.</p>
            </div>
            <div class="footer__call">
                <p>Rezervácie, oslavy a catering</p>
                <a href="tel:<?= e(cfg('phone_href')) ?>"><?= e(cfg('phone')) ?></a>
            </div>
        </div>

        <div class="footer__cols">
            <div>
                <h2>Adresa</h2>
                <p><?= e(cfg('address.street')) ?><br><?= e(cfg('address.zip') . ' ' . cfg('address.city')) ?></p>
                <a class="footer__link" href="<?= e(maps_link()) ?>" target="_blank" rel="noopener">Navigovať</a>
            </div>
            <div>
                <h2>Otváracie hodiny</h2>
                <dl class="hours">
                    <?php foreach (cfg('hours') as $h): ?><dt><?= e($h['days']) ?></dt><dd><?= e($h['time']) ?></dd><?php endforeach; ?>
                </dl>
                <a class="footer__link" href="tel:<?= e(cfg('phone_href')) ?>" data-reserve-open>Rezervovať stôl</a>
            </div>
            <div>
                <h2>Denné menu</h2>
                <p><?= e(cfg('lunch.days')) ?><br><?= e(cfg('lunch.time')) ?></p>
                <button class="footer__link" type="button" data-menu-open>Zobraziť menu</button>
            </div>
            <div>
                <h2>Hostinec</h2>
                <ul class="footer__nav">
                    <li><a href="<?= e(url('catering')) ?>">Catering</a></li>
                    <li><a href="<?= e(url('oslavy-a-priestory')) ?>">Oslavy a svadby</a></li>
                    <li><a href="<?= e(url('galeria')) ?>">Galéria</a></li>
                    <li><a href="<?= e(url('kontakt')) ?>">Kontakt</a></li>
                    <?php if (cfg('facebook')): ?><li><a href="<?= e(cfg('facebook')) ?>" target="_blank" rel="noopener">Facebook</a></li><?php endif; ?>
                    <?php if (cfg('instagram')): ?><li><a href="<?= e(cfg('instagram')) ?>" target="_blank" rel="noopener">Instagram</a></li><?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="footer__bottom">
            <p>© <?= date('Y') ?> <?= e(cfg('operator') ?: cfg('name')) ?></p>
            <a href="<?= e(url('ochrana-osobnych-udajov')) ?>">Ochrana osobných údajov</a>
        </div>
    </div>
</footer>

<div class="float-cta" data-float>
    <a class="float-cta__call" href="tel:<?= e(cfg('phone_href')) ?>">Zavolať</a>
    <button class="float-cta__menu" type="button" data-menu-open><span class="pulse" aria-hidden="true"></span>Denné menu</button>
</div>

<?php include __DIR__ . '/partials/menu-modal.php'; ?>
<?php include __DIR__ . '/partials/reserve-modal.php'; ?>

<script src="<?= e(asset('assets/js/main.js')) ?>" defer></script>
</body>
</html>
