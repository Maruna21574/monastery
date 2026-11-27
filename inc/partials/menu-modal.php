<?php
/**
 * Vyskakovacie okno „Denné menu“ – dostupné na každej stránke.
 */
$mm = menu_load();
$mmToday = menu_today_index($mm);
$mmActive = $mmToday ?? 0;
$mmRange = menu_range_label($mm);
?>
<dialog class="mmodal" id="menu-modal" aria-labelledby="mm-title" data-menu-modal>
    <div class="mmodal__panel">
        <button class="mmodal__close" type="button" aria-label="Zavrieť" data-menu-close>
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
        <aside class="mmodal__side">
            <img class="mmodal__logo" src="<?= e(url('assets/img/brand/logo-light.png')) ?>" alt="" width="640" height="386">
            <h2 class="mmodal__title" id="mm-title">Denné menu</h2>
            <p class="mmodal__meta"><?= e(cfg('lunch.days')) ?><br><?= e(cfg('lunch.time')) ?></p>

            <div class="mmodal__days" role="tablist" aria-label="Dni v týždni">
                <?php foreach (MENU_DAYS as $i => $name): ?>
                    <button type="button" role="tab" id="mm-tab-<?= $i ?>" aria-controls="mm-day-<?= $i ?>" aria-selected="<?= $i === $mmActive ? 'true' : 'false' ?>" class="mmodal__day-btn<?= $i === $mmActive ? ' is-active' : '' ?>" data-mm-tab="<?= $i ?>">
                        <span class="mmodal__day-name"><span class="long"><?= e($name) ?></span><span class="short"><?= e(MENU_DAYS_SHORT[$i]) ?></span></span>
                        <span class="mmodal__day-date"><?= $i === $mmToday ? 'dnes' : e(fmt_date_short(menu_day_date($mm, $i))) ?></span>
                    </button>
                <?php endforeach; ?>
            </div>

            <p class="mmodal__range"><?= $mmRange ? 'Platí ' . e($mmRange) : '' ?><?php if (!menu_is_current($mm)): ?><br><span>Aktuálnu ponuku vám povieme telefonicky.</span><?php endif; ?></p>
        </aside>

        <div class="mmodal__main">
            <?php foreach ($mm['days'] as $i => $day): ?>
                <section class="mmodal__menu" id="mm-day-<?= $i ?>" role="tabpanel" aria-labelledby="mm-tab-<?= $i ?>"<?= $i === $mmActive ? '' : ' hidden' ?> data-mm-day="<?= $i ?>">
                    <header class="mmodal__menu-head">
                        <h3><?= e(MENU_DAYS[$i]) ?></h3>
                        <span><?= e(fmt_date_short(menu_day_date($mm, $i))) ?></span>
                    </header>
                    <?php if ($day['closed']): ?>
                        <p class="mmodal__closed"><?= e($day['closed_note'] ?: 'V tento deň nevaríme.') ?></p>
                    <?php else: ?>
                        <div class="mmodal__dish mmodal__dish--soup">
                            <small>Polievka</small>
                            <p><?= e($day['soup']) ?></p>
                        </div>
                        <?php foreach ($day['meals'] as $n => $m): ?>
                            <div class="mmodal__dish">
                                <small>Hlavné jedlo</small>
                                <p><?= e($m['name']) ?></p>
                            </div>
                        <?php endforeach; ?>
                        <?php if ($day['price'] !== ''): ?>
                            <div class="mmodal__price">
                                <span>Menu s polievkou</span>
                                <strong><?= e(price($day['price'])) ?></strong>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </section>
            <?php endforeach; ?>

            <?php if ($mm['weekly']): ?>
                <div class="mmodal__weekly">
                    <h4>Týždenná ponuka <span>· každý deň</span></h4>
                    <ul>
                        <?php foreach ($mm['weekly'] as $g): foreach ($g['items'] as $it): ?>
                            <li><span><?= e($it['name']) ?></span><b><?= e(price($g['price'])) ?></b></li>
                        <?php endforeach; endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <footer class="mmodal__foot">
                <a class="btn btn--gold btn--sm" href="tel:<?= e(cfg('phone_href')) ?>">Rezervovať stôl</a>
                <a class="mmodal__link" href="<?= e(url('denne-menu')) ?>">Alergény a celé menu →</a>
            </footer>
        </div>
    </div>
</dialog>
