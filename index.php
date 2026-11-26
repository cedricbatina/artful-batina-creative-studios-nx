<?php
declare(strict_types=1);
$GLOBALS['artful_route_name'] = 'home';
require_once __DIR__.'/includes/site.php';
require_once __DIR__.'/includes/catalog.php';
require_once __DIR__.'/includes/nx-home.php';
$meta = artful_page_meta(['title'=>'@rtful Batina Creative Studios — Cédric Batina','description'=>$nx['intro'],'portrait'=>'studio']);
unset($meta['preload_image']);
?><!doctype html>
<html lang="<?= artful_e(artful_locale()) ?>"><head><?php artful_render_head($meta,artful_schema_graph()); ?></head>
<body class="nx"><a class="skip" href="#main-content"><?= artful_e((string)t('common.skip')) ?></a>
<?php nx_home_render(); ?>
</body></html>
