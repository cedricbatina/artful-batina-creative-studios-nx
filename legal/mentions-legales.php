<?php
declare(strict_types=1);
$GLOBALS['artful_route_name']='legal';
require_once dirname(__DIR__).'/includes/site.php';
$title=(string)t('legal.notice');
$meta=artful_page_meta(['title'=>$title.' — @rtful Batina Creative Studios','description'=>$title,'robots'=>'noindex, follow']);
$sections=[
    'fr' => [
        '(\'Éditeur\', \'Le site est édité par Cédric Batina, entrepreneur individuel exerçant sous le nom commercial @rtful Batina Creative Studios. SIRET : 911 940 070 00012.\')',
        '(\'Hébergement\', \'Infomaniak Network SA — rue Eugène-Marziano 25, 1227 Les Acacias (GE), Suisse.\')',
        '(\'Propriété intellectuelle\', \'Les contenus et créations restent protégés par les droits applicables.\')'
    ],
    'en' => [
        '(\'Publisher\', \'This website is published by Cédric Batina, an independent entrepreneur trading as @rtful Batina Creative Studios. SIRET: 911 940 070 00012.\')',
        '(\'Hosting\', \'Infomaniak Network SA — rue Eugène-Marziano 25, 1227 Les Acacias (GE), Switzerland.\')',
        '(\'Intellectual property\', \'Content and creative work remain protected by applicable rights.\')'
    ],
    'pt' => [
        '(\'Editor\', \'Este site é editado por Cédric Batina, empreendedor individual que exerce sob o nome comercial @rtful Batina Creative Studios. SIRET: 911 940 070 00012.\')',
        '(\'Alojamento\', \'Infomaniak Network SA — rue Eugène-Marziano 25, 1227 Les Acacias (GE), Suíça.\')',
        '(\'Propriedade intelectual\', \'Os conteúdos e criações permanecem protegidos pelos direitos aplicáveis.\')'
    ]
][artful_locale()];
?><!doctype html><html lang="<?= artful_locale() ?>"><head><?php artful_render_head($meta); ?></head><body><?php require dirname(__DIR__).'/includes/header.php'; ?><main id="main-content" tabindex="-1"><header class="page-hero"><div class="site-shell"><h1><?= artful_e($title) ?></h1></div></header><section class="section section--surface"><div class="site-shell legal-content"><?php foreach($sections as $s): ?><h2><?= artful_e($s[0]) ?></h2><p><?= artful_e($s[1]) ?></p><?php endforeach; ?><p>Email: contact@artfulbatinacreativestudios.fr · Gradignan, France.</p></div></section></main><?php require dirname(__DIR__).'/includes/footer.php'; ?></body></html>