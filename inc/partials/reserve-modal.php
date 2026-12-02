<?php
/**
 * Vyskakovacie okno „Rezervovať stôl“ – dostupné na každej stránke.
 * Odosiela sa cez rovnaký formulár ako dopyty (odoslat.php, typ „Rezervácia stola“).
 */
?>
<dialog class="rmodal" id="reserve-modal" aria-labelledby="rm-title" data-reserve-modal>
    <div class="rmodal__panel">
        <button class="rmodal__close" type="button" aria-label="Zavrieť" data-reserve-close>
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>

        <aside class="rmodal__side">
            <img class="rmodal__logo" src="<?= e(url('assets/img/brand/logo-light.png')) ?>" alt="" width="640" height="386">
            <p class="label label--gold">Rezervácia</p>
            <h2 class="rmodal__title" id="rm-title">Rezervovať <em>stôl</em></h2>
            <p class="rmodal__text">Vyplňte pár údajov a ozveme sa vám. Rezerváciu potvrdíme my, preto počítajte s tým, že termín je záväzný až po našom potvrdení.</p>
            <dl class="rmodal__facts">
                <div>
                    <dt>Rýchlejšie telefonicky</dt>
                    <dd><a href="tel:<?= e(cfg('phone_href')) ?>"><?= e(cfg('phone')) ?></a></dd>
                </div>
                <div>
                    <dt>Otvorené</dt>
                    <dd>
                        <?php foreach (cfg('hours') as $h): ?>
                            <span><?= e($h['days']) ?> <b><?= e($h['time']) ?></b></span>
                        <?php endforeach; ?>
                    </dd>
                </div>
            </dl>
        </aside>

        <div class="rmodal__main">
            <form class="inquiry rform" action="<?= e(url('odoslat.php')) ?>" method="post" novalidate data-inquiry>
                <input type="hidden" name="token" value="<?= e(form_token()) ?>">
                <input type="hidden" name="source" value="<?= e(($page['slug'] ?? '') ?: 'domov') ?>">
                <input type="hidden" name="type" value="Rezervácia stola">
                <input type="hidden" name="email" value="">
                <div class="hp" aria-hidden="true">
                    <label>Nechajte prázdne <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="inquiry__status" role="status" aria-live="polite" data-status></div>

                <div class="form-grid">
                    <div class="field">
                        <label for="r-date">Dátum</label>
                        <input id="r-date" type="date" name="date" min="<?= date('Y-m-d') ?>" data-reserve-date>
                    </div>
                    <div class="field">
                        <label for="r-time">Čas (orientačne)</label>
                        <input id="r-time" type="time" name="time" step="900">
                    </div>
                    <div class="field">
                        <label for="r-guests">Počet osôb</label>
                        <input id="r-guests" type="number" name="guests" min="1" max="1000" inputmode="numeric" placeholder="napr. 4">
                    </div>
                    <div class="field">
                        <label for="r-phone">Telefón *</label>
                        <input id="r-phone" type="tel" name="phone" required autocomplete="tel" maxlength="40">
                    </div>
                    <div class="field field--full">
                        <label for="r-name">Meno a priezvisko *</label>
                        <input id="r-name" type="text" name="name" required autocomplete="name" maxlength="120">
                    </div>
                    <div class="field field--full">
                        <label for="r-msg">Poznámka</label>
                        <textarea id="r-msg" name="message" rows="2" maxlength="1000" placeholder="Napríklad detská stolička, výročie, alergie…"></textarea>
                    </div>
                    <div class="field field--full field--check">
                        <label class="check">
                            <input type="checkbox" name="consent" value="1" required>
                            <span>Súhlasím so spracovaním osobných údajov na vybavenie rezervácie. <a href="<?= e(url('ochrana-osobnych-udajov')) ?>" target="_blank">Podrobnosti</a></span>
                        </label>
                    </div>
                </div>

                <div class="inquiry__foot">
                    <button class="submit" type="submit" data-submit>Odoslať rezerváciu <span aria-hidden="true">→</span></button>
                </div>
            </form>
        </div>
    </div>
</dialog>
