<?php
/**
 * Denné menu – načítanie a pomocné funkcie.
 * Dáta sú v data/menu.json a upravujú sa cez /admin.
 */

const MENU_DAYS = ['Pondelok', 'Utorok', 'Streda', 'Štvrtok', 'Piatok'];
const MENU_DAYS_SHORT = ['Po', 'Ut', 'St', 'Št', 'Pi'];

const ALLERGENS = [
    1  => 'Obilniny obsahujúce lepok',
    2  => 'Kôrovce a výrobky z nich',
    3  => 'Vajcia a výrobky z nich',
    4  => 'Ryby a výrobky z nich',
    5  => 'Arašidy a výrobky z nich',
    6  => 'Sójové zrná a výrobky z nich',
    7  => 'Mlieko a výrobky z neho',
    8  => 'Orechy',
    9  => 'Zeler a výrobky z neho',
    10 => 'Horčica a výrobky z nej',
    11 => 'Sezamové semená',
    12 => 'Oxid siričitý a siričitany',
    13 => 'Vlčí bôb (lupina)',
    14 => 'Mäkkýše a výrobky z nich',
];

function menu_file(): string
{
    return DATA_DIR . '/menu.json';
}

function menu_load(): array
{
    $raw = is_file(menu_file()) ? file_get_contents(menu_file()) : '';
    $data = json_decode((string) $raw, true);
    if (!is_array($data)) {
        $data = [];
    }
    $data += [
        'valid_from'  => '',
        'valid_to'    => '',
        'soup_info'   => 'Polievka 0,33 l podľa dennej ponuky',
        'soup_price'  => '2,50',
        'days'        => [],
        'weekly'      => [],
        'note'        => '',
        'updated_at'  => '',
    ];
    for ($i = 0; $i < 5; $i++) {
        $d = $data['days'][$i] ?? [];
        $data['days'][$i] = [
            'soup'           => (string) ($d['soup'] ?? ''),
            'soup_allergens' => (string) ($d['soup_allergens'] ?? ''),
            'meals'          => array_values(array_filter($d['meals'] ?? [], fn($m) => trim((string) ($m['name'] ?? '')) !== '')),
            'price'          => (string) ($d['price'] ?? ''),
            'closed'         => (bool) ($d['closed'] ?? false),
            'closed_note'    => (string) ($d['closed_note'] ?? ''),
        ];
    }
    $data['weekly'] = array_values(array_filter($data['weekly'], function ($g) {
        return !empty(array_filter($g['items'] ?? [], fn($m) => trim((string) ($m['name'] ?? '')) !== ''));
    }));
    foreach ($data['weekly'] as &$g) {
        $g['items'] = array_values(array_filter($g['items'] ?? [], fn($m) => trim((string) ($m['name'] ?? '')) !== ''));
        $g['title'] = (string) ($g['title'] ?? 'Týždenná ponuka');
        $g['price'] = (string) ($g['price'] ?? '');
    }
    unset($g);
    return $data;
}

function menu_save(array $data): bool
{
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0755, true);
    }
    $data['updated_at'] = date('c');
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $tmp = menu_file() . '.tmp';
    if (file_put_contents($tmp, $json, LOCK_EX) === false) {
        return false;
    }
    return rename($tmp, menu_file());
}

/** Dátum dňa v týždni (0 = pondelok) podľa začiatku platnosti menu. */
function menu_day_date(array $menu, int $i): ?DateTimeImmutable
{
    if (!$menu['valid_from']) {
        return null;
    }
    try {
        $monday = new DateTimeImmutable($menu['valid_from']);
    } catch (Exception) {
        return null;
    }
    // zarovnať na pondelok daného týždňa
    $monday = $monday->modify('-' . ((int) $monday->format('N') - 1) . ' days');
    return $monday->modify("+$i days");
}

/** Je dnešok v rozsahu platnosti menu? */
function menu_is_current(array $menu): bool
{
    if (!$menu['valid_from'] || !$menu['valid_to']) {
        return false;
    }
    $today = date('Y-m-d');
    return $today >= $menu['valid_from'] && $today <= $menu['valid_to'];
}

/** Index dnešného dňa (0–4) ak platí menu a je pracovný deň, inak null. */
function menu_today_index(array $menu): ?int
{
    $n = (int) date('N');
    if ($n > 5 || !menu_is_current($menu)) {
        return null;
    }
    return $n - 1;
}

function menu_range_label(array $menu): string
{
    if (!$menu['valid_from'] || !$menu['valid_to']) {
        return '';
    }
    $f = strtotime($menu['valid_from']);
    $t = strtotime($menu['valid_to']);
    return date('j. n.', $f) . ' – ' . date('j. n. Y', $t);
}

function fmt_date_short(?DateTimeImmutable $d): string
{
    return $d ? $d->format('j. n.') : '';
}

/** Cena "7" → "7 €", "7,5" → "7,50 €" */
function price(string $p): string
{
    $p = trim(str_replace(['€', ' '], '', $p));
    if ($p === '') {
        return '';
    }
    $num = (float) str_replace(',', '.', $p);
    $dec = fmod($num, 1.0) == 0.0 ? 0 : 2;
    return number_format($num, $dec, ',', ' ') . ' €';
}

/** Najnižšia cena menu v týždni (na "od X €"). */
function menu_min_price(array $menu): string
{
    $prices = [];
    foreach ($menu['days'] as $d) {
        if (!$d['closed'] && $d['price'] !== '') {
            $prices[] = (float) str_replace(',', '.', $d['price']);
        }
    }
    return $prices ? price((string) min($prices)) : '';
}

/** Alergény "1,3,7" → HTML s tooltipmi */
function allergens_html(string $list): string
{
    $list = trim($list);
    if ($list === '') {
        return '';
    }
    $nums = array_filter(array_map('trim', preg_split('/[,;\s]+/', $list)), 'strlen');
    $titles = [];
    foreach ($nums as $n) {
        $titles[] = $n . ' – ' . (ALLERGENS[(int) $n] ?? '?');
    }
    return '<span class="allergens" title="' . e('Alergény: ' . implode(', ', $titles)) . '">' . e(implode(', ', $nums)) . '</span>';
}

/** "streda 25. novembra 2026" */
function sk_date_long(?int $ts = null): string
{
    $ts ??= time();
    $days = ['nedeľa', 'pondelok', 'utorok', 'streda', 'štvrtok', 'piatok', 'sobota'];
    $months = ['januára', 'februára', 'marca', 'apríla', 'mája', 'júna', 'júla', 'augusta', 'septembra', 'októbra', 'novembra', 'decembra'];
    return $days[(int) date('w', $ts)] . ' ' . date('j', $ts) . '. ' . $months[(int) date('n', $ts) - 1] . ' ' . date('Y', $ts);
}

/** Rímske číslice pre rubriky */
function roman(int $n): string
{
    $map = ['X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1];
    $r = '';
    foreach ($map as $s => $v) { while ($n >= $v) { $r .= $s; $n -= $v; } }
    return $r;
}
