<?php
declare(strict_types=1);
$GLOBALS['artful_route_name']='about';
require_once __DIR__.'/includes/site.php';
require_once __DIR__.'/includes/content.php';
require_once __DIR__.'/includes/catalog.php';
$meta=artful_page_meta([
    'title'=>(string)t('about.title'),
    'description'=>(string)t('about.description'),
    'type'=>'profile',
    'portrait'=>'audience',
]);
require_once __DIR__.'/includes/nx-shell.php';
$copy=[
'fr'=>['Concepteur · Développeur · Auteur · Formateur','Un parcours multidisciplinaire','Depuis 2011, mon activité relie création visuelle, logiciels, pédagogie, édition, langues et recherche.','Télécharger mon CV','Domaines d’expertise','Chronologie','Conférences, médias et collaborations','Proposer une collaboration','Création visuelle et web','Développement full-stack et formation','Plateformes, cours et édition','Produits et systèmes de connaissances'],
'en'=>['Designer · Developer · Author · Educator','A multidisciplinary career','Since 2011, my work connects visual creation, software, education, publishing, languages and research.','Download my CV','Areas of expertise','Timeline','Speaking, media and collaborations','Discuss a collaboration','Visual creation and web','Full-stack and education','Platforms, courses and publishing','Products and knowledge systems'],
'pt'=>['Designer · Programador · Autor · Formador','Um percurso multidisciplinar','Desde 2011, o meu trabalho liga criação visual, software, formação, edição, línguas e investigação.','Descarregar o CV','Áreas de competência','Cronologia','Conferências, media e colaborações','Propor uma colaboração','Criação visual e web','Full-stack e formação','Plataformas, cursos e edição','Produtos e sistemas de conhecimento']
][artful_locale()];
?><!doctype html><html lang="<?= artful_locale() ?>"><head><?php artful_render_head($meta,artful_schema_graph()); ?></head><body class="nx"><a class="skip" href="#main-content"><?= artful_e((string)t('common.skip')) ?></a><?php nx_rail(); ?><main id="main-content" class="nx-main"><div class="nx-edition"><span>ABCS / Cédric Batina</span></div><header class="nx-profile"><div><p class="nx-kicker"><?= artful_e($copy[0]) ?></p><h1>Cédric<br>Batina</h1><p class="nx-bio"><?= artful_e($copy[1]) ?></p><p><?= artful_e($copy[2]) ?></p><a class="nx-action" href="<?= artful_e(artful_asset('cv-recto-verso.pdf')) ?>"><?= artful_e($copy[3]) ?> <?= nx_icon('external') ?></a></div><figure><?= artful_portrait_img('audience',['priority'=>true]) ?><figcaption>Déclics Numériques</figcaption></figure></header><section class="nx-history"><header class="nx-section-header"><h2><?= artful_e($copy[5]) ?></h2></header><ol><?php foreach(['2011–2015','2016–2020','2020–2024','2025–2026'] as $i=>$era): ?><li><time><?= $era ?></time><span><?= artful_e($copy[8+$i]) ?></span></li><?php endforeach; ?></ol></section><section class="nx-expertise"><header class="nx-section-header"><h2><?= artful_e($copy[4]) ?></h2></header><?= artful_expertise_cards() ?></section><footer class="nx-footer"><h2><?= artful_e($copy[6]) ?></h2><a class="nx-action" href="<?= artful_e(artful_route('contact').'?motif=partenariat') ?>"><?= artful_e($copy[7]) ?> <?= nx_icon('mail') ?></a><nav><a href="<?= artful_e(artful_route('works')) ?>"><?= artful_e((string)t('common.nav.works')) ?></a><a href="<?= artful_e(artful_route('library')) ?>">Éditions Longoka</a><a href="<?= artful_e(artful_route('press')) ?>"><?= artful_e((string)t('common.press')) ?></a></nav></footer></main></body></html>
