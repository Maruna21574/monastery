<?php
require __DIR__ . '/inc/bootstrap.php';
$menu = menu_load();
$minPrice = menu_min_price($menu) ?: '7 €';
$todayIdx = menu_today_index($menu);
$isCurrent = menu_is_current($menu);
$range = menu_range_label($menu);
$heroIdx = $todayIdx ?? 0;
$heroDay = $menu['days'][$heroIdx];

$page = [
    'slug'        => '',
    'description' => 'Hostinec Monastery v Kláštore pod Znievom – denné menu Po–Pi od ' . $minPrice . ', catering na oslavy a svadby a prenájom priestorov na rodinné aj firemné akcie. Volajte ' . cfg('phone') . '.',
];
include __DIR__ . '/inc/header.php';
?>

<!-- ===== HERO ===== -->
<section class="hero" data-hero>
    <div class="hero__slides" aria-hidden="true">
        <?php foreach (['oslava-15', 'oslava-02', 'oslava-16'] as $n => $img): ?>
            <div class="hero__slide<?= $n === 0 ? ' is-active' : '' ?>" data-slide><?= himg($img, $n !== 0) ?></div>
        <?php endforeach; ?>
    </div>
    <div class="hero__shade" aria-hidden="true"></div>

    <div class="wrap hero__inner">
        <div class="hero__content">
            <h1 class="hero__title" data-split="now">Vitajte v hostinci<br><em>Monastery</em></h1>
            <p class="hero__lead">Denné menu každý pracovný deň, catering na svadby a oslavy a priestory, kde sa dobre oslavuje.</p>
            <div class="btn-row">
                <a class="btn btn--gold btn--lg" href="tel:<?= e(cfg('phone_href')) ?>" data-reserve-open>Rezervovať stôl</a>
                <button class="btn btn--glass btn--lg" type="button" data-menu-open>Denné menu</button>
                <a class="btn btn--glass btn--lg" href="<?= e(url('oslavy-a-priestory')) ?>">Oslavy a svadby</a>
            </div>
        </div>

        <?php if (!$isCurrent): ?>
        <aside class="today-glass today-glass--info" aria-label="Denné menu">
            <div class="today-glass__head">
                <span class="today-glass__live"><span class="pulse" aria-hidden="true"></span>Denné menu</span>
                <span class="today-glass__date"><?= e(cfg('lunch.days')) ?></span>
            </div>
            <p class="today-glass__soup"><?= e(cfg('lunch.time')) ?></p>
            <p class="today-glass__note">Polievka a výber z dvoch jedál. Aktuálnu ponuku vám radi povieme na <a href="tel:<?= e(cfg('phone_href')) ?>"><?= e(cfg('phone')) ?></a>.</p>
            <div class="today-glass__foot">
                <div><small>Menu s polievkou</small><strong>od <?= e($minPrice) ?></strong></div>
                <button class="btn btn--light btn--sm" type="button" data-menu-open>Posledné menu</button>
            </div>
        </aside>
        <?php else: ?>
        <aside class="today-glass" aria-label="Denné menu">
                <div class="today-glass__head">
                    <span class="today-glass__live"><span class="pulse" aria-hidden="true"></span>Denné menu</span>
                    <span class="today-glass__date"><?= $todayIdx !== null ? e(MENU_DAYS[$todayIdx]) . ' ' . e(fmt_date_short(menu_day_date($menu, $todayIdx))) : e(MENU_DAYS[0]) . ' ' . e(fmt_date_short(menu_day_date($menu, 0))) ?></span>
                </div>
                <?php if ($heroDay['closed']): ?>
                    <p class="today-glass__soup"><?= e($heroDay['closed_note'] ?: 'Dnes nevaríme.') ?></p>
                <?php else: ?>
                    <p class="today-glass__soup"><?= e($heroDay['soup']) ?></p>
                    <ul class="today-glass__meals">
                        <?php foreach ($heroDay['meals'] as $m): ?><li><?= e($m['name']) ?></li><?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <div class="today-glass__foot">
                    <div><small>Menu s polievkou</small><strong><?= e(price($heroDay['price']) ?: $minPrice) ?></strong></div>
                    <button class="btn btn--light btn--sm" type="button" data-menu-open>Celý týždeň</button>
                </div>
            </aside>
        <?php endif; ?>
    </div>

    <div class="hero__dots" aria-hidden="true">
        <span class="is-active" data-dot></span><span data-dot></span><span data-dot></span>
    </div>
</section>



<!-- ===== ÚVODNÉ SLOVO ===== -->
<section class="sec sec--cream welcome">
    <div class="wrap welcome__inner" data-reveal>
        <img src="<?= e(url('assets/img/brand/logo-round-dark.png')) ?>" alt="" width="720" height="720" loading="lazy">
        <p class="welcome__text" data-lit>Hostinec v srdci Kláštora pod Znievom. Varíme poctivú domácu kuchyňu, čapujeme pivo a&nbsp;radi s&nbsp;vami oslávime aj tie najdôležitejšie chvíle.</p>
    </div>
</section>

<!-- ===== SLUŽBY – BENTO ===== -->
<section class="sec sec--cream sec--flush-top">
    <div class="wrap">
        <div class="bento">
            <a class="tile tile--big" href="<?= e(url('oslavy-a-priestory')) ?>" data-reveal>
                <?= gimg('oslava-18', 'Svadobná tabuľa s ružovou výzdobou', '', '(max-width: 900px) 100vw, 50vw') ?>
                <span class="tile__body">
                    <span class="tile__kicker">Svadby · krstiny · jubileá</span>
                    <span class="tile__title">Oslavy a svadby</span>
                    <span class="tile__text">Sála, jedlo, výzdoba a obsluha. Vy sa venujete hosťom.</span>
                </span>
                <span class="tile__arrow" aria-hidden="true">→</span>
            </a>
            <button class="tile" type="button" data-menu-open data-reveal>
                <?= gimg('priestor-04', 'Reštaurácia hostinca Monastery', '', '(max-width: 900px) 100vw, 25vw') ?>
                <span class="tile__body">
                    <span class="tile__kicker">Po – Pi · <?= e(cfg('lunch.time')) ?></span>
                    <span class="tile__title">Denné menu</span>
                    <span class="tile__text">Polievka a výber z dvoch jedál od <?= e($minPrice) ?>.</span>
                </span>
                <span class="tile__arrow" aria-hidden="true">→</span>
            </button>
            <a class="tile" href="<?= e(url('catering')) ?>" data-reveal>
                <?= gimg('oslava-15', 'Studené predjedlo pre hostí oslavy', '', '(max-width: 900px) 100vw, 25vw') ?>
                <span class="tile__body">
                    <span class="tile__kicker">Pre vaše akcie</span>
                    <span class="tile__title">Catering</span>
                    <span class="tile__text">Misy, polievky a teplé jedlá na akciu kdekoľvek.</span>
                </span>
                <span class="tile__arrow" aria-hidden="true">→</span>
            </a>
            <a class="tile tile--wide" href="<?= e(url('oslavy-a-priestory#priestory')) ?>" data-reveal>
                <?= gimg('oslava-09', 'Spoločenská sála so slávnostnou tabuľou', '', '(max-width: 900px) 100vw, 50vw') ?>
                <span class="tile__body">
                    <span class="tile__kicker">Sála a reštaurácia</span>
                    <span class="tile__title">Prenájom priestorov</span>
                    <span class="tile__text">Svetlá sála aj útulná reštaurácia, ktoré sa dajú prepojiť.</span>
                </span>
                <span class="tile__arrow" aria-hidden="true">→</span>
            </a>
        </div>
    </div>
</section>

<!-- ===== OSLAVY ===== -->
<section class="sec sec--dark feature">
    <div class="wrap feature__grid">
        <div class="feature__media" data-reveal>
            <figure class="feature__img feature__img--main" data-parallax="-0.05"><?= gimg('oslava-16', 'Sála pripravená na svadbu', '', '(max-width: 900px) 90vw, 40vw') ?></figure>
            <figure class="feature__img feature__img--float" data-parallax="0.12"><?= gimg('oslava-04', 'Detail slávnostnej obrúsky', '', '(max-width: 900px) 50vw, 20vw') ?></figure>
        </div>
        <div class="feature__text" data-reveal>
            <p class="label label--gold">Oslavy a svadby</p>
            <h2 class="sec-title sec-title--light">Slávnostný stôl <em>presne podľa vás</em></h2>
            <p class="feature__lead">Svadba, krstiny, okrúhle jubileum či stretnutie rodiny. Postaráme sa o jedlo, obsluhu aj výzdobu a stoly zladíme presne podľa vašich predstáv.</p>
            <dl class="feature__facts">
                <div><dt>Priestor</dt><dd>Sála aj reštaurácia</dd></div>
                <div><dt>Jedlo</dt><dd>Menu na mieru</dd></div>
                <div><dt>Výzdoba</dt><dd>Podľa vašich predstáv</dd></div>
            </dl>
            <div class="btn-row">
                <a class="btn btn--gold" href="<?= e(url('oslavy-a-priestory')) ?>">Naplánovať oslavu</a>
                <a class="btn btn--glass" href="<?= e(url('galeria')) ?>">Pozrieť galériu</a>
            </div>
        </div>
    </div>
</section>

<!-- ===== CATERING ===== -->
<section class="sec sec--cream">
    <div class="wrap">
        <div class="split-card" data-reveal>
            <figure class="split-card__img"><?= gimg('oslava-13', 'Prípitok na oslave', '', '(max-width: 900px) 100vw, 50vw') ?></figure>
            <div class="split-card__body">
                <p class="label">Catering</p>
                <h2 class="sec-title">Catering <em>na vašu akciu</em></h2>
                <p class="split-card__lead">Oslava doma, v kultúrnom dome alebo vo firme. Pripravíme studené misy, polievky aj teplé jedlá v množstve a čase, aký potrebujete.</p>
                <ol class="flow">
                    <li><strong>Zavoláte</strong><span>Poviete nám, čo oslavujete a pre koľko ľudí.</span></li>
                    <li><strong>Navrhneme</strong><span>Menu, porcie a cenu doladíme spolu.</span></li>
                    <li><strong>Uvaríme</strong><span>V deň akcie všetko čerstvé a načas.</span></li>
                </ol>
                <div class="btn-row">
                    <a class="btn btn--gold" href="#ponuka">Zostaviť ponuku a cenu</a>
                    <a class="btn btn--dark" href="<?= e(url('catering')) ?>">Viac o cateringu</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== KALKULAČKA PONUKY ===== -->
<?php include __DIR__ . '/inc/partials/calculator.php'; ?>

<!-- ===== PREČO K NÁM ===== -->
<section class="sec sec--dark why-sec">
    <div class="wrap">
        <header class="sec-head" data-reveal>
            <p class="label label--gold">Prečo k nám</p>
            <h2 class="sec-title sec-title--light">Čo si u nás hostia <em>pochvaľujú</em></h2>
        </header>
        <ol class="why">
            <li class="why__row" data-reveal><span class="why__num">01</span><h3 class="why__title">Veľké porcie</h3><p class="why__text">Poctivé porcie a prijateľné ceny, ako nám to radi píšu hostia.</p></li>
            <li class="why__row" data-reveal><span class="why__num">02</span><h3 class="why__title">Domáce žemle</h3><p class="why__text">Vlastné domáce žemle, ktoré si hostia pravidelne pochvaľujú.</p></li>
            <li class="why__row" data-reveal><span class="why__num">03</span><h3 class="why__title">Milá obsluha</h3><p class="why__text">Ochotný personál od denného obeda až po veľkú svadbu.</p></li>
            <li class="why__row" data-reveal><span class="why__num">04</span><h3 class="why__title">Dosť miesta na parkovanie</h3><p class="why__text">Pri hostinci zaparkujete bez hľadania a stresu.</p></li>
        </ol>
    </div>
</section>

<!-- ===== GALÉRIA ===== -->
<section class="sec sec--cream sec--flush-top">
    <div class="wrap">
        <header class="sec-head sec-head--split" data-reveal>
            <div>
                <p class="label">Galéria</p>
                <h2 class="sec-title">Takto to u nás <em>vyzerá</em></h2>
            </div>
            <div class="sec-head__side">
                <a class="btn btn--outline btn--sm" href="<?= e(url('galeria')) ?>">Všetky fotografie</a>
            </div>
        </header>
        <div class="mosaic" data-gallery>
            <?php
            $mosaic = [
                ['oslava-02', 'Tyrkysová slávnostná tabuľa'],
                ['priestor-02', 'Reštaurácia s tehlovým barom'],
                ['oslava-03', 'Ružová výzdoba'],
                ['oslava-06', 'Strieborno-biela výzdoba'],
                ['oslava-01', 'Výzdoba v šampanských tónoch'],
            ];
            foreach ($mosaic as $n => [$img, $alt]): ?>
                <a class="mosaic__item" href="<?= e(url('assets/img/gallery/' . $img . '.webp')) ?>" data-lightbox data-caption="<?= e($alt) ?>" data-reveal>
                    <?= gimg($img, $alt, '', $n === 0 ? '(max-width: 900px) 100vw, 40vw' : '(max-width: 900px) 50vw, 20vw') ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== RECENZIE ===== -->
<?php include __DIR__ . '/inc/partials/reviews.php'; ?>

<!-- ===== ČASTÉ OTÁZKY ===== -->
<?php include __DIR__ . '/inc/partials/faq.php'; ?>

<!-- ===== KDE NÁS NÁJDETE ===== -->
<?php include __DIR__ . '/inc/partials/find-us.php'; ?>

<!-- ===== VÝZVA ===== -->
<section class="sec sec--cream sec--flush-top">
    <div class="wrap">
        <div class="cta" data-reveal>
            <div class="cta__bg" aria-hidden="true"><?= gimg('oslava-08', '', '', '100vw') ?></div>
            <div class="cta__body">
                <p class="label label--gold">Rezervácie a dopyty</p>
                <h2 class="cta__title">Plánujete oslavu <em>alebo akciu?</em></h2>
                <p>Zavolajte nám alebo pošlite nezáväzný dopyt. Termín, menu aj výzdobu doladíme spolu.</p>
                <div class="btn-row">
                    <a class="btn btn--gold btn--lg" href="tel:<?= e(cfg('phone_href')) ?>"><?= e(cfg('phone')) ?></a>
                    <a class="btn btn--glass btn--lg" href="#ponuka">Zostaviť ponuku</a>
                    <a class="btn btn--glass btn--lg" href="<?= e(url('kontakt#dopyt')) ?>">Napísať dopyt</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
