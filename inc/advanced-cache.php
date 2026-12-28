<?php
/* Garuda /stat page cache drop-in: sajikan HTML anonim dari file cache
 * sebelum WordPress dimuat penuh. Diaktifkan WP_CACHE di wp-config.php.
 * Login/admin/pencarian/query selain lang tidak pernah dilayani cache. */
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET'
    && empty($_COOKIE['wordpress_logged_in_' . md5('https://stat.garuda.website')])
    && strpos($_SERVER['REQUEST_URI'] ?? '', '/wp-admin') !== 0
    && strpos($_SERVER['REQUEST_URI'] ?? '', '/wp-login') !== 0) {
    $query = $_GET;
    unset($query['lang']);
    $logged = false;
    foreach (array_keys($_COOKIE ?? []) as $name) {
        if (strpos($name, 'wordpress_logged_in_') === 0) { $logged = true; break; }
    }
    if (!$logged && !$query) {
        $file = __DIR__ . '/cache/garuda-stat/' . md5($_SERVER['REQUEST_URI'] ?? '/') . '.html';
        if (is_file($file) && (time() - filemtime($file)) < 3600) {
            header('Content-Type: text/html; charset=UTF-8');
            header('Cache-Control: public, max-age=0, s-maxage=3600, stale-while-revalidate=86400, no-transform');
            header('X-GStat-Cache: HIT-EARLY');
            readfile($file);
            exit;
        }
    }
}
