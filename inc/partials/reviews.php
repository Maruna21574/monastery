<?php
/** Recenzie hostí z Google (slider). */
$reviews = [
    ['Michaela Risianova', 5, 'Už 3× som mala možnosť cateringu a slávnostného obeda a bola som nadmieru spokojná. Určite využijem aj v budúcnosti!'],
    ['Matej Samuhel', 5, 'Môžeme len odporučiť. Veľké porcie, prijateľné ceny a hlavne, čo chválime – vlastné domáce žemle. Samozrejme nemôžme zabudnúť na milú obsluhu.'],
    ['Mária Budiská', 5, 'Atmosfére by som pridal ešte aspoň 4 ďalšie hviezdičky. Som veľmi rád, že som tam bol. Jedlo výborné, atmosféra úžasná.'],
    ['Juraj Plž', 4, 'Robia dobré burgery, catering majú veľmi dobrý. Škoda tej lokality, ale kto chce, pôjde tam.'],
    ['Alena Cerhanova', 5, 'Naprosto skvělé jídlo! Jedli jsme tady 3 dny obědy a bylo to naprosto super. Cena k tomu jako bonus.'],
    ['Martin Nejedlík', 5, 'Vynikajúce jedlo, skvelé ceny, milá obsluha, veľa parkovacích miest. Určite sa vrátim.'],
    ['Radek Zizka', 5, 'Výborné pivo, výborná pizza, výborná obsluha. Obří palec nahoru!'],
    ['Imelda Nováková', 5, 'Veľmi milá obsluha. Chutné jedlo, veľké porcie. Všetko, čo si môžete priať.'],
    ['Monika Golubović', 5, 'Dobré jedlo, veľmi ochotný a príjemný personál. Určite sa sem vrátim.'],
];
$gLogo = '<svg viewBox="0 0 18 18" width="18" height="18" aria-label="Google" role="img"><path fill="#4285F4" d="M17.64 9.2c0-.64-.06-1.25-.16-1.84H9v3.48h4.84a4.14 4.14 0 0 1-1.8 2.72v2.26h2.92c1.7-1.57 2.68-3.88 2.68-6.62z"/><path fill="#34A853" d="M9 18c2.43 0 4.47-.8 5.96-2.18l-2.92-2.26c-.8.54-1.84.86-3.04.86-2.34 0-4.33-1.58-5.04-3.7H.96v2.33A9 9 0 0 0 9 18z"/><path fill="#FBBC05" d="M3.96 10.72A5.41 5.41 0 0 1 3.68 9c0-.6.1-1.18.28-1.72V4.95H.96A9 9 0 0 0 0 9c0 1.45.35 2.83.96 4.05l3-2.33z"/><path fill="#EA4335" d="M9 3.58c1.32 0 2.5.45 3.44 1.35l2.58-2.58C13.46.89 11.43 0 9 0A9 9 0 0 0 .96 4.95l3 2.33C4.67 5.16 6.66 3.58 9 3.58z"/></svg>';
?>
<section class="sec sec--cream reviews" data-reviews>
    <div class="wrap">
        <header class="sec-head sec-head--split" data-reveal>
            <div>
                <p class="label">Recenzie hostí</p>
                <h2 class="sec-title">Čo o nás <em>hovoria hostia</em></h2>
            </div>
            <div class="reviews__nav">
                <button type="button" class="reviews__btn" data-rev-prev aria-label="Predchádzajúce recenzie">←</button>
                <button type="button" class="reviews__btn" data-rev-next aria-label="Ďalšie recenzie">→</button>
            </div>
        </header>
        <div class="reviews__track" data-rev-track tabindex="0" aria-label="Recenzie hostí z Google">
            <?php foreach ($reviews as [$name, $stars, $text]): ?>
                <figure class="review">
                    <div class="review__top">
                        <span class="review__avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($name, 0, 1))) ?></span>
                        <div>
                            <figcaption class="review__name"><?= e($name) ?></figcaption>
                            <span class="review__src"><?= $gLogo ?> Recenzia z Google</span>
                        </div>
                    </div>
                    <div class="review__stars" role="img" aria-label="<?= (int)$stars ?> z 5 hviezdičiek"><?= str_repeat('★', $stars) ?><span><?= str_repeat('★', 5 - $stars) ?></span></div>
                    <blockquote><p><?= e($text) ?></p></blockquote>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
