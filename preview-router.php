<?php
declare(strict_types=1);

// Routeur pour le serveur PHP intégré uniquement. Les règles de production
// restent dans .htaccess et .htaccess.production.
$root = __DIR__;
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$candidate = realpath($root . $path);

if (preg_match('~^/(?:\\.|includes/|locales/|data/|vendor/|logs/|src/|scripts/.*\\.ps1$)~i', $path) || preg_match('~\\.(?:sql|docx|log)$~i', $path)) { http_response_code(403); return; }
if ($path === '/sitemap.xml') { require $root . '/sitemap.php'; return; }
if ($path !== '/' && $candidate !== false && str_starts_with($candidate, $root . DIRECTORY_SEPARATOR) && is_file($candidate)) {
    return false;
}

$routes = [
    'fr' => ['index.php', 'a-propos' => 'about-me.php', 'presse' => 'presse.php', 'realisations' => 'realisations.php', 'le-studio' => 'studio.php', 'services' => 'services.php', 'partenaires' => 'partners.php', 'nos-actifs' => 'assets.php', 'bibliotheque' => 'library.php', 'ressources' => 'resources.php', 'technologies' => 'technologies.php', 'methode' => 'method.php', 'contact' => 'contact.php', 'legal/mentions-legales' => 'legal/mentions-legales.php', 'legal/confidentialite' => 'legal/confidentialite.php'],
    'en' => ['index.php', 'about' => 'about-me.php', 'press' => 'presse.php', 'work' => 'realisations.php', 'the-studio' => 'studio.php', 'services' => 'services.php', 'partners' => 'partners.php', 'our-assets' => 'assets.php', 'library' => 'library.php', 'resources' => 'resources.php', 'technologies' => 'technologies.php', 'method' => 'method.php', 'contact' => 'contact.php', 'legal/legal-notice' => 'legal/mentions-legales.php', 'legal/privacy' => 'legal/confidentialite.php'],
    'pt' => ['index.php', 'sobre' => 'about-me.php', 'imprensa' => 'presse.php', 'realizacoes' => 'realisations.php', 'o-estudio' => 'studio.php', 'servicos' => 'services.php', 'parceiros' => 'partners.php', 'nossos-ativos' => 'assets.php', 'biblioteca' => 'library.php', 'recursos' => 'resources.php', 'tecnologias' => 'technologies.php', 'metodo' => 'method.php', 'contacto' => 'contact.php', 'legal/aviso-legal' => 'legal/mentions-legales.php', 'legal/privacidade' => 'legal/confidentialite.php'],
];

$segments = explode('/', trim($path, '/'));
$language = $segments[0] ?? '';
$slug = implode('/', array_slice($segments, 1));
$script = $routes[$language][$slug] ?? null;

if ($path === '/') {
    require $root . '/language-router.php';
    return;
}

if ($script === null && $language !== '' && $slug === '') {
    $script = $routes[$language][0] ?? null;
}

if ($script === null) {
    require $root . '/404.php';
    return;
}

$_GET['lang'] = $language;
$_SERVER['SCRIPT_NAME'] = '/' . $script;
$_SERVER['PHP_SELF'] = '/' . $script;
require $root . '/' . $script;
