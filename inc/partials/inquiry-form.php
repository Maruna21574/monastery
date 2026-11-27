<?php
/** @var string|null $form_type predvolený typ akcie */
$form_type = $form_type ?? '';
$types = [
    'Svadba',
    'Rodinná oslava / narodeniny / jubileum',
    'Krstiny',
    'Firemná akcia / večierok',
    'Smútočné posedenie (kar)',
    'Catering – jedlo na vašu akciu',
    'Rezervácia stola',
    'Iné',
];
$sent = ($_GET['odoslane'] ?? '') === '1';
?>
<form class="inquiry" action="<?= e(url('odoslat.php')) ?>" method="post" novalidate data-inquiry>
    <input type="hidden" name="token" value="<?= e(form_token()) ?>">
    <input type="hidden" name="source" value="<?= e($page['slug'] ?? '') ?>">
    <div class="hp" aria-hidden="true">
        <label>Nechajte prázdne <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
    </div>

    <div class="inquiry__status<?= $sent ? ' is-success' : '' ?>" role="status" aria-live="polite" data-status>
        <?php if ($sent): ?>Ďakujeme! Váš dopyt sme prijali a čoskoro sa vám ozveme.<?php endif; ?>
    </div>

    <div class="form-grid">
        <div class="field field--full">
            <label for="f-type">O akú akciu ide</label>
            <select id="f-type" name="type">
                <?php foreach ($types as $t): ?>
                    <option<?= $t === $form_type ? ' selected' : '' ?>><?= e($t) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="f-date">Dátum</label>
            <input id="f-date" type="date" name="date" min="<?= date('Y-m-d') ?>">
        </div>
        <div class="field">
            <label for="f-guests">Počet hostí</label>
            <input id="f-guests" type="number" name="guests" min="1" max="1000" inputmode="numeric" placeholder="približne">
        </div>
        <div class="field">
            <label for="f-name">Meno a priezvisko *</label>
            <input id="f-name" type="text" name="name" required autocomplete="name" maxlength="120">
        </div>
        <div class="field">
            <label for="f-phone">Telefón *</label>
            <input id="f-phone" type="tel" name="phone" required autocomplete="tel" maxlength="40">
        </div>
        <div class="field field--full">
            <label for="f-email">E-mail</label>
            <input id="f-email" type="email" name="email" autocomplete="email" maxlength="160">
        </div>
        <div class="field field--full">
            <label for="f-msg">Vaša predstava</label>
            <textarea id="f-msg" name="message" rows="4" maxlength="4000" placeholder="Druh jedál, čas začiatku, špeciálne priania…"></textarea>
        </div>
        <div class="field field--full field--check">
            <label class="check">
                <input type="checkbox" name="consent" value="1" required>
                <span>Súhlasím so spracovaním osobných údajov na vybavenie dopytu. <a href="<?= e(url('ochrana-osobnych-udajov')) ?>" target="_blank">Podrobnosti</a></span>
            </label>
        </div>
    </div>

    <div class="inquiry__foot">
        <button class="submit" type="submit" data-submit>Odoslať dopyt <span aria-hidden="true">→</span></button>
        <p>alebo volajte <a href="tel:<?= e(cfg('phone_href')) ?>"><?= e(cfg('phone')) ?></a></p>
    </div>
</form>
