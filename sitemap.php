<?php
require __DIR__ . '/inc/bootstrap.php';
header('Content-Type: application/xml; charset=utf-8');

$menuMtime = is_file(menu_file()) ? filemtime(menu_file()) : time();
$pages = [
    ''                        => [filemtime(__DIR__ . '/index.php'), '1.0', 'weekly'],
    'denne-menu'              => [$menuMtime, '0.9', 'daily'],
    'catering'                => [filemtime(__DIR__ . '/catering.php'), '0.8', 'monthly'],
    'oslavy-a-priestory'      => [filemtime(__DIR__ . '/oslavy-a-priestory.php'), '0.8', 'monthly'],
    'galeria'                 => [filemtime(__DIR__ . '/galeria.php'), '0.6', 'monthly'],
    'kontakt'                 => [filemtime(__DIR__ . '/kontakt.php'), '0.7', 'yearly'],
    'ochrana-osobnych-udajov' => [filemtime(__DIR__ . '/ochrana-osobnych-udajov.php'), '0.2', 'yearly'],
];

echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
foreach ($pages as $slug => [$mtime, $prio, $freq]) {
    echo "  <url>\n";
    echo '    <loc>' . e(abs_url($slug)) . "</loc>\n";
    echo '    <lastmod>' . date('Y-m-d', $mtime) . "</lastmod>\n";
    echo "    <changefreq>$freq</changefreq>\n";
    echo "    <priority>$prio</priority>\n";
    echo "  </url>\n";
}
echo '</urlset>';
