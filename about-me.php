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
$profileUrl=artful_absolute_route('about',artful_locale());
$jsonLd=artful_schema_graph([artful_breadcrumb_jsonld([['name'=>'@rtful Batina Creative Studios','url'=>artful_absolute_route('home',artful_locale())],['name'=>'Cédric Batina','url'=>$profileUrl]]),['@type'=>'ProfilePage','@id'=>$profileUrl.'#profile','url'=>$profileUrl,'name'=>$meta['title'],'description'=>$meta['description'],'inLanguage'=>artful_locale(),'mainEntity'=>['@id'=>rtrim(artful_base_url(),'/').'/#person']]]);
$copy=[
'fr'=>['Consultant numérique · Développeur full-stack','Un parcours multidisciplinaire','Depuis 2011, mon activité relie création visuelle, logiciels, pédagogie, édition, langues et recherche.','Télécharger mon CV','Domaines d’expertise','Chronologie','Conférences, médias et collaborations','Proposer une collaboration','Création visuelle et web','Développement full-stack et formation','Plateformes, cours et édition','Produits et systèmes de connaissances'],
'en'=>['Digital consultant · Full-stack developer','A multidisciplinary career','Since 2011, my work connects visual creation, software, education, publishing, languages and research.','Download my CV','Areas of expertise','Timeline','Speaking, media and collaborations','Discuss a collaboration','Visual creation and web','Full-stack and education','Platforms, courses and publishing','Products and knowledge systems'],
'pt'=>['Consultor digital · Programador full-stack','Um percurso multidisciplinar','Desde 2011, o meu trabalho liga criação visual, software, formação, edição, línguas e investigação.','Descarregar o CV','Áreas de competência','Cronologia','Conferências, media e colaborações','Propor uma colaboração','Criação visual e web','Full-stack e formação','Plataformas, cursos e edição','Produtos e sistemas de conhecimento']
][artful_locale()];
?><!doctype html><html lang="<?= artful_locale() ?>"><head><?php artful_render_head($meta,$jsonLd); ?></head><body class="nx"><a class="skip" href="#main-content"><?= artful_e((string)t('common.skip')) ?></a><?php nx_rail(); ?><main id="main-content" class="nx-main" tabindex="-1"><header class="nx-profile"><div><p class="nx-kicker"><?= artful_e($copy[0]) ?></p><h1>Cédric<br>Batina</h1><p class="nx-bio"><?= artful_e($copy[1]) ?></p><p><?= artful_e($copy[2]) ?></p><a class="nx-action" href="<?= artful_e(artful_asset(artful_locale()==='en' && is_file(__DIR__.'/cv-en.pdf')?'cv-en.pdf':'cv-recto-verso.pdf')) ?>"><?= artful_e($copy[3]) ?> <span class="nx-file-type">PDF · <?= artful_locale()==='en' && is_file(__DIR__.'/cv-en.pdf')?'EN':'FR' ?></span> <?= nx_icon('external') ?></a></div><figure><?= artful_portrait_img('audience',['priority'=>true]) ?><figcaption>Déclics Numériques</figcaption></figure></header><section class="nx-history"><header class="nx-section-header"><h2><?= artful_e($copy[5]) ?></h2></header><ol><?php foreach(['2011–2015','2016–2020','2020–2024','2025–2026'] as $i=>$era): ?><li><time><?= $era ?></time><span><?= artful_e($copy[8+$i]) ?></span></li><?php endforeach; ?></ol></section><section class="nx-expertise"><header class="nx-section-header"><h2><?= artful_e($copy[4]) ?></h2></header><?= artful_expertise_cards() ?></section><?php nx_footer($copy[6],$copy[7],'?motif=partenariat'); ?></main></body></html>
