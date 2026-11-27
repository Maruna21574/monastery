<?php
/**
 * Päť kariet – menu na každý deň v týždni.
 * @var array $menu
 * @var bool  $cardsIds  pridať kotvy #den-1 … (podstránka menu)
 */
$cardsIds = $cardsIds ?? false;
$todayIdx = menu_today_index($menu);
?>
<div class="days" data-days>
    <?php foreach ($menu['days'] as $i => $day):
        $isToday = $todayIdx === $i; ?>
        <article class="day<?= $isToday ? ' day--today' : '' ?><?= $day['closed'] ? ' day--closed' : '' ?>"<?= $cardsIds ? ' id="den-' . ($i + 1) . '"' : '' ?>>
            <header class="day__head">
                <h3><?= e(MENU_DAYS[$i]) ?></h3>
                <?php if ($isToday): ?><span class="day__badge">Dnes</span><?php else: ?><span class="day__date"><?= e(fmt_date_short(menu_day_date($menu, $i))) ?></span><?php endif; ?>
            </header>
            <?php if ($day['closed']): ?>
                <p class="day__closed"><?= e($day['closed_note'] ?: 'Zatvorené') ?></p>
            <?php else: ?>
                <p class="day__soup"><?= e($day['soup']) ?> <?= allergens_html($day['soup_allergens']) ?></p>
                <ul class="day__meals">
                    <?php foreach ($day['meals'] as $m): ?>
                        <li><?= e($m['name']) ?> <?= allergens_html($m['allergens'] ?? '') ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php if ($day['price'] !== ''): ?><p class="day__price"><?= e(price($day['price'])) ?></p><?php endif; ?>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</div>
