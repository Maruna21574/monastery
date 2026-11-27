<?php
declare(strict_types=1);

mb_internal_encoding('UTF-8');
date_default_timezone_set('Europe/Bratislava');

define('ROOT', dirname(__DIR__));
define('DATA_DIR', ROOT . '/data');

$CONFIG = require __DIR__ . '/config.php';

/* ---------- Cesty a URL ---------- */

/** Relatívna cesta projektu voči document rootu (funguje v podpriečinku aj v roote). */
function base_path(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    $doc  = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
    $root = str_replace('\\', '/', (string) realpath(ROOT));
    $base = ($doc !== '' && str_starts_with(strtolower($root), strtolower($doc)))
        ? substr($root, strlen($doc))
        : '';
    $base = rtrim($base, '/');
    return $base;
}

/** URL v rámci webu: url('denne-menu') → /denne-menu */
function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    return base_path() . '/' . $path;
}

/** Statický súbor s verziou podľa času zmeny (cache busting). */
function asset(string $path): string
{
    $path = ltrim($path, '/');
    $file = ROOT . '/' . $path;
    $v = is_file($file) ? (string) filemtime($file) : '1';
    return url($path) . '?v=' . $v;
}

function site_url(): string
{
    global $CONFIG;
    if (!empty($CONFIG['site_url'])) {
        return rtrim($CONFIG['site_url'], '/');
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $host = preg_replace('/[^a-z0-9.\-:]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    return ($https ? 'https' : 'http') . '://' . $host . base_path();
}

function abs_url(string $path = ''): string
{
    return site_url() . '/' . ltrim($path, '/');
}

/* ---------- Pomocníci ---------- */

function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function cfg(string $key, mixed $default = null): mixed
{
    global $CONFIG;
    $val = $CONFIG;
    foreach (explode('.', $key) as $k) {
        if (!is_array($val) || !array_key_exists($k, $val)) {
            return $default;
        }
        $val = $val[$k];
    }
    return $val;
}

function full_address(): string
{
    $a = cfg('address');
    return $a['street'] . ', ' . $a['zip'] . ' ' . $a['city'];
}

function maps_link(): string
{
    return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('Hostinec Monastery, ' . full_address());
}

/** Inline SVG ikona zo sady v inc/icons.php */
function icon(string $name, string $class = ''): string
{
    static $icons = null;
    if ($icons === null) {
        $icons = require __DIR__ . '/icons.php';
    }
    $paths = $icons[$name] ?? '';
    $cls = 'icon' . ($class ? ' ' . $class : '');
    return '<svg class="' . $cls . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths . '</svg>';
}

/** Obrázok z galérie – vracia <img> so srcset. */
function gimg(string $name, string $alt, string $class = '', string $sizes = '(max-width: 700px) 100vw, 50vw', bool $lazy = true): string
{
    $sm  = 'assets/img/gallery/' . $name . '-sm.webp';
    $big = 'assets/img/gallery/' . $name . '.webp';
    [$w, $h] = gallery_size($name);
    $smW = str_starts_with($name, 'priestor') ? 520 : 600;
    return sprintf(
        '<img src="%s" srcset="%s %dw, %s %dw" sizes="%s" width="%d" height="%d" alt="%s"%s%s decoding="async">',
        e(url($sm)),
        e(url($sm)), $smW,
        e(url($big)), $w,
        e($sizes), $w, $h, e($alt),
        $class ? ' class="' . e($class) . '"' : '',
        $lazy ? ' loading="lazy"' : ' fetchpriority="high"'
    );
}

/** Obrázok do hero sekcie – ak existuje vo vyššom rozlíšení (-hero.webp), použije sa ten. */
function himg(string $name, bool $lazy = true): string
{
    $hero = 'assets/img/gallery/' . $name . '-hero.webp';
    if (!is_file(__DIR__ . '/../' . $hero)) {
        return gimg($name, '', '', '100vw', $lazy);
    }
    [$w, $h] = gallery_size($name);
    $sm = 'assets/img/gallery/' . $name . '-sm.webp';
    return sprintf(
        '<img src="%s" srcset="%s 600w, %s 1536w" sizes="100vw" width="1536" height="2048" alt=""%s decoding="async">',
        e(url($hero)), e(url($sm)), e(url($hero)),
        $lazy ? ' loading="lazy"' : ' fetchpriority="high"'
    );
}

function gallery_size(string $name): array
{
    return str_starts_with($name, 'priestor') ? [736, 1000] : [1200, 1600];
}

/* ---------- Bezpečnosť formulárov (bez cookies) ---------- */

function form_token(): string
{
    $ts = (string) time();
    return $ts . '.' . hash_hmac('sha256', $ts, (string) cfg('secret'));
}

function form_token_valid(string $token, int $minAge = 3, int $maxAge = 7200): bool
{
    $parts = explode('.', $token, 2);
    if (count($parts) !== 2 || !ctype_digit($parts[0])) {
        return false;
    }
    [$ts, $sig] = $parts;
    if (!hash_equals(hash_hmac('sha256', $ts, (string) cfg('secret')), $sig)) {
        return false;
    }
    $age = time() - (int) $ts;
    return $age >= $minAge && $age <= $maxAge;
}

require __DIR__ . '/menu.php';
