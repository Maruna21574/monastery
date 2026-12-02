<?php
/**
 * Kalkulačka "Zostavte si ponuku" – 4 kroky, orientačná cena, odoslanie dopytu.
 * Ceny a položky sa upravujú v inc/config.php ('calc').
 */
$calc  = cfg('calc', []);
$showP = !empty($calc['show_price']);
$minG  = (int) ($calc['min_guests'] ?? 10);
$maxG  = (int) ($calc['max_guests'] ?? 200);
$startG = max($minG, min($maxG, 50));
$cfgJson = [
    'showPrice' => $showP,
    'spread'    => (float) ($calc['spread'] ?? 0.1),
    'events'    => array_map(fn($e) => ['label' => $e['label'], 'type' => $e['type'], 'menu' => $e['menu']], $calc['events'] ?? []),
];
?>
<section class="sec sec--sand calc-sec" id="ponuka">
    <div class="wrap">
        <header class="sec-head" data-reveal>
            <p class="label">Zostavte si ponuku</p>
            <h2 class="sec-title">Vyskladajte si akciu <em>za minútu</em></h2>
            <p class="sec-head__text">Vyberte typ akcie, počet hostí a čo chcete zabezpečiť. Hneď uvidíte orientačnú cenu a jedným klikom nám pošlete nezáväzný dopyt.</p>
        </header>

        <div class="calc" data-calc data-reveal>
            <script type="application/json" data-calc-config><?= json_encode($cfgJson, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>

            <ol class="calc__steps" aria-label="Kroky">
                <li class="is-active" data-step-dot><span>1</span>Akcia</li>
                <li data-step-dot><span>2</span>Hostia</li>
                <li data-step-dot><span>3</span>Výber</li>
                <li data-step-dot><span>4</span>Ponuka</li>
            </ol>

            <!-- 1: typ akcie -->
            <div class="calc__panel is-active" data-panel="1">
                <h3 class="calc__q">Čo plánujete?</h3>
                <div class="calc__choices calc__choices--3">
                    <?php foreach (($calc['events'] ?? []) as $key => $ev): ?>
                        <label class="opt">
                            <input type="radio" name="ev" value="<?= e($key) ?>">
                            <span class="opt__body"><strong><?= e($ev['label']) ?></strong></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- 2: hostia a miesto -->
            <div class="calc__panel" data-panel="2">
                <h3 class="calc__q">Koľko hostí čakáte?</h3>
                <div class="calc__guests">
                    <button class="calc__step" type="button" data-g-minus aria-label="Menej hostí">−</button>
                    <div class="calc__gval"><output data-g-out><?= $startG ?></output><span>hostí</span></div>
                    <button class="calc__step" type="button" data-g-plus aria-label="Viac hostí">+</button>
                </div>
                <input class="calc__range" type="range" min="<?= $minG ?>" max="<?= $maxG ?>" step="5" value="<?= $startG ?>" data-g-range aria-label="Počet hostí">
                <h3 class="calc__q calc__q--sub">Kde to bude?</h3>
                <div class="calc__choices calc__choices--2">
                    <label class="opt">
                        <input type="radio" name="place" value="sala" checked>
                        <span class="opt__body"><strong>U nás v hostinci</strong><small>Spoločenská sála a naša obsluha.</small></span>
                    </label>
                    <label class="opt">
                        <input type="radio" name="place" value="dovoz">
                        <span class="opt__body"><strong>Catering k vám</strong><small>Jedlo pripravíme a privezieme.</small></span>
                    </label>
                </div>
            </div>

            <!-- 3: menu a doplnky -->
            <div class="calc__panel" data-panel="3">
                <h3 class="calc__q">Aké jedlo chcete?</h3>
                <div class="calc__choices calc__choices--2">
                    <?php foreach (($calc['menus'] ?? []) as $key => $m): ?>
                        <label class="opt">
                            <input type="radio" name="menu" value="<?= e($key) ?>" data-pp="<?= (float) $m['pp'] ?>">
                            <span class="opt__body">
                                <strong><?= e($m['name']) ?></strong>
                                <small><?= e($m['desc']) ?></small>
                                <?php if ($showP): ?><em>od <?= e(number_format((float) $m['pp'], 0, ',', ' ')) ?> € / osoba</em><?php endif; ?>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>
                <h3 class="calc__q calc__q--sub">Čo ešte zabezpečiť?</h3>
                <div class="calc__choices calc__choices--2">
                    <?php foreach (($calc['extras'] ?? []) as $key => $x): ?>
                        <label class="opt opt--check" data-where="<?= e($x['where'] ?? 'all') ?>">
                            <input type="checkbox" name="extra" value="<?= e($key) ?>"<?= isset($x['pp']) ? ' data-pp="' . (float) $x['pp'] . '"' : '' ?><?= isset($x['fixed']) ? ' data-fixed="' . (float) $x['fixed'] . '"' : '' ?> data-name="<?= e($x['name']) ?>">
                            <span class="opt__body">
                                <strong><?= e($x['name']) ?></strong>
                                <small><?= e($x['desc']) ?></small>
                                <?php if ($showP): ?><em><?= isset($x['pp']) ? '+ ' . e(number_format((float) $x['pp'], 0, ',', ' ')) . ' € / osoba' : '+ ' . e(number_format((float) $x['fixed'], 0, ',', ' ')) . ' €' ?></em><?php endif; ?>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- 4: ponuka a dopyt -->
            <div class="calc__panel" data-panel="4">
                <div class="calc__result">
                    <div class="calc__sum">
                        <p class="label label--gold">Vaša ponuka</p>
                        <h3 class="calc__title" data-r-title></h3>
                        <ul class="calc__lines" data-r-lines></ul>
                        <?php if ($showP): ?>
                            <div class="calc__total">
                                <small>Orientačná cena</small>
                                <strong data-r-total></strong>
                                <span data-r-pp></span>
                            </div>
                            <p class="calc__note">Cena je len orientačná. Presnú ponuku vám pripravíme po krátkom rozhovore – podľa dátumu, porcií a vašich želaní.</p>
                        <?php else: ?>
                            <p class="calc__note">Presnú cenu vám pripravíme po krátkom rozhovore – podľa dátumu, porcií a vašich želaní.</p>
                        <?php endif; ?>
                    </div>

                    <form class="inquiry calc__form" action="<?= e(url('odoslat.php')) ?>" method="post" novalidate data-inquiry>
                        <input type="hidden" name="token" value="<?= e(form_token()) ?>">
                        <input type="hidden" name="source" value="catering-kalkulacka">
                        <input type="hidden" name="type" value="">
                        <input type="hidden" name="guests" value="">
                        <input type="hidden" name="message" value="">
                        <div class="hp" aria-hidden="true"><label>Nechajte prázdne <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                        <div class="inquiry__status" role="status" aria-live="polite" data-status></div>
                        <div class="form-grid">
                            <div class="field field--full">
                                <label for="c-date">Dátum akcie</label>
                                <input id="c-date" type="date" name="date" min="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="field">
                                <label for="c-name">Meno a priezvisko *</label>
                                <input id="c-name" type="text" name="name" required autocomplete="name" maxlength="120">
                            </div>
                            <div class="field">
                                <label for="c-phone">Telefón *</label>
                                <input id="c-phone" type="tel" name="phone" required autocomplete="tel" maxlength="40">
                            </div>
                            <div class="field field--full">
                                <label for="c-email">E-mail</label>
                                <input id="c-email" type="email" name="email" autocomplete="email" maxlength="160">
                            </div>
                            <div class="field field--full">
                                <label for="c-note">Poznámka</label>
                                <textarea id="c-note" rows="3" maxlength="1500" placeholder="Alergie, čas začiatku, špeciálne priania…" data-note></textarea>
                            </div>
                            <div class="field field--full field--check">
                                <label class="check">
                                    <input type="checkbox" name="consent" value="1" required>
                                    <span>Súhlasím so spracovaním osobných údajov na vybavenie dopytu. <a href="<?= e(url('ochrana-osobnych-udajov')) ?>" target="_blank">Podrobnosti</a></span>
                                </label>
                            </div>
                        </div>
                        <div class="inquiry__foot">
                            <button class="submit" type="submit" data-submit>Odoslať nezáväzný dopyt <span aria-hidden="true">→</span></button>
                            <p>alebo volajte <a href="tel:<?= e(cfg('phone_href')) ?>"><?= e(cfg('phone')) ?></a></p>
                        </div>
                    </form>
                </div>
            </div>

            <div class="calc__nav">
                <button class="btn btn--ghost" type="button" data-back hidden>← Späť</button>
                <p class="calc__hint" data-hint>Vyberte typ akcie.</p>
                <button class="btn btn--gold" type="button" data-next disabled>Pokračovať →</button>
            </div>
        </div>
    </div>
</section>
