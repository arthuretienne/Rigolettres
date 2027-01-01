<?php
// Exécuter avec PHP en ligne de commande, sans WordPress ni base de données.
if (PHP_SAPI !== 'cli') {
    exit;
}
define('ABSPATH', __DIR__ . '/');
$actions = $styles = [];
$priceOverride = null;

function add_action($name, $callback, ...$args) {
    global $actions;
    $actions[$name][] = $callback;
}
function apply_filters($name, $value) {
    global $priceOverride;
    return $name === 'rigo_shipping_from_price' ? ($priceOverride ?? $value) : $value;
}
function esc_html($text) { return htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); }
function get_template_directory_uri() { return '/parent'; }
function get_stylesheet_directory_uri() { return '/child'; }
// Isoler le bootstrap des modules WooCommerce, qui nécessitent WordPress.
function get_stylesheet_directory() { return __DIR__; }
function get_template() { return 'blocksy'; }
function wp_get_theme($name) {
    return new class {
        public function get($key) { return '1.0'; }
    };
}
function wp_enqueue_style($handle, $url, $deps, $version) {
    global $styles;
    $styles[$handle] = [$url, $deps];
}
function check_theme($condition, $message) {
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$theme = dirname(__DIR__) . '/blocksy-child';
require $theme . '/functions.php';
check_theme(preg_match('/^Template:\h+blocksy\h*\r?$/mi', file_get_contents($theme . '/style.css')), 'Thème parent incorrect');
foreach ($actions['wp_enqueue_scripts'] ?? [] as $callback) {
    $callback();
}
check_theme(($styles['blocksy-parent'][0] ?? null) === '/parent/style.css', 'Style parent absent');
check_theme(($styles['blocksy-child'] ?? null) === ['/child/style.css', ['blocksy-parent']], 'Dépendance du thème enfant incorrecte');
$priceOverride = 1234.5;
check_theme(rigo_shipping_from_label() === '<span class="nowrap">1 234,50&nbsp;€</span>', 'Filtre ou format du prix incorrect');
echo "OK\n";
