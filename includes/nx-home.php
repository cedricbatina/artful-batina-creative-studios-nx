<?php
declare(strict_types=1);
$nx = [
'fr'=>[
'edition'=>'Entreprise individuelle · 2011 — aujourd’hui','headline'=>['Créer.','Concevoir.','Transmettre.'],'intro'=>'De la création visuelle à l’ingénierie des savoirs, une entreprise indépendante qui développe ses disciplines, ses œuvres et ses propres produits.','explore'=>'Explorer les disciplines','work'=>'Réalisations','founder'=>'Le fondateur','library'=>'Publications','index'=>'Index des disciplines','portfolio'=>'Sélection de réalisations','all'=>'Toutes les réalisations','case'=>'Étude de cas','visit'=>'Voir le produit','method'=>'Méthode','contact'=>'Parlons de votre projet','history'=>'Une pratique en constante évolution','bio'=>'Création graphique, développement, pédagogie, édition et recherche : un parcours qui relie les disciplines plutôt que de les opposer.','about'=>'Découvrir le parcours','legal'=>'Informations légales','poles'=>[
['Ingénierie numérique','Architecture, données, pipelines, APIs, systèmes d’information'],['Développement logiciel','Applications web, back-offices, plateformes SaaS, intégrations'],['Identité & UX/UI','Design, interfaces, parcours utilisateur, accessibilité'],['Édition numérique','Livres, PDF, InDesign JSX, papeterie, chaînes génératrices'],['Automatisation & IA','Workflows, agents, qualification, outils métiers'],['Audiovisuel & contenus','Vidéo, motion, contenus structurés, transmission'],['Recherche & innovation','Prototypage, R&D, expérimentation, veille']],'eras'=>['Création visuelle et web','Full-stack et formation','Plateformes et édition','Écosystème et systèmes']],
'en'=>[
'edition'=>'Independent business · 2011 — present','headline'=>['Create.','Design.','Transmit.'],'intro'=>'From visual creation to knowledge engineering, an independent business developing its disciplines, works and products.','explore'=>'Explore disciplines','work'=>'Selected work','founder'=>'The founder','library'=>'Publications','index'=>'Index of disciplines','portfolio'=>'Selected projects','all'=>'All projects','case'=>'Case study','visit'=>'View product','method'=>'Method','contact'=>'Discuss your project','history'=>'An evolving practice','bio'=>'Graphic design, development, education, publishing and research: a career connecting disciplines rather than separating them.','about'=>'Discover the background','legal'=>'Legal information','poles'=>[
['Digital engineering','Architecture, data, pipelines, APIs, information systems'],['Software development','Web apps, back-offices, SaaS platforms, integrations'],['Identity & UX/UI','Design, interfaces, user journeys, accessibility'],['Digital publishing','Books, PDF, InDesign JSX, stationery, generators'],['Automation & AI','Workflows, agents, qualification, business tools'],['Audiovisual & content','Video, motion, structured content, transmission'],['Research & innovation','Prototyping, R&D, experimentation, intelligence']],'eras'=>['Visual creation and web','Full-stack and education','Platforms and publishing','Ecosystem and systems']],
'pt'=>[
'edition'=>'Empresa individual · 2011 — presente','headline'=>['Criar.','Conceber.','Transmitir.'],'intro'=>'Da criação visual à engenharia do conhecimento, uma empresa independente que desenvolve as suas disciplinas, obras e produtos.','explore'=>'Explorar disciplinas','work'=>'Realizações','founder'=>'O fundador','library'=>'Publicações','index'=>'Índice das disciplinas','portfolio'=>'Seleção de realizações','all'=>'Todas as realizações','case'=>'Estudo de caso','visit'=>'Ver produto','method'=>'Método','contact'=>'Conversar sobre o seu projeto','history'=>'Uma prática em evolução','bio'=>'Design gráfico, desenvolvimento, formação, edição e investigação: um percurso que liga disciplinas.','about'=>'Conhecer o percurso','legal'=>'Informações legais','poles'=>[
['Engenharia digital','Arquitetura, dados, pipelines, APIs'],['Desenvolvimento de software','Apps web, back-offices, plataformas SaaS'],['Identidade & UX/UI','Design, interfaces, percursos, acessibilidade'],['Edição digital','Livros, PDF, InDesign JSX, papelaria'],['Automação & IA','Workflows, agentes, qualificação'],['Audiovisual & conteúdos','Vídeo, motion, conteúdos estruturados'],['Investigação & inovação','Prototipagem, I&D, experimentação']],'eras'=>['Criação visual e web','Full-stack e formação','Plataformas e edição','Ecossistema e sistemas']]
][artful_locale()];
function nx_icon(string $name): string {
 $paths = [
 'home'=>'<path d="m3 10 9-7 9 7v11h-6v-7H9v7H3z"/>',
 'grid'=>'<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/>',
 'work'=>'<rect x="3" y="7" width="18" height="14" rx="1"/><path d="M8 7V3h8v4M3 13h18"/>',
 'person'=>'<circle cx="12" cy="7" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/>',
 'book'=>'<path d="M12 5v16M3 4h5l4 2 4-2h5v16h-5l-4 1-4-1H3z"/>',
 'mail'=>'<rect x="3" y="5" width="18" height="14" rx="1"/><path d="m3 6 9 7 9-7"/>',
 'arrow'=>'<path d="M4 12h15m-6-6 6 6-6 6"/>',
 'external'=>'<path d="M7 17 17 7M7 7h10v10"/>',
 'network'=>'<rect x="9" y="2" width="6" height="6"/><rect x="2" y="16" width="6" height="6"/><rect x="16" y="16" width="6" height="6"/><path d="M12 8v4H5v4m7-4h7v4"/>',
 'code'=>'<path d="m8 5-7 7 7 7m8-14 7 7-7 7M14 3 10 21"/>',
 'pen'=>'<path d="m4 20 3-9 10-8 4 4-8 10zM7 11l6 6M4 20l6-6"/><circle cx="10" cy="14" r="1"/>',
 'edition'=>'<rect x="4" y="2" width="16" height="20"/><path d="M8 7h8M8 11h8M8 15h5"/>',
 'automation'=>'<circle cx="12" cy="12" r="4"/><path d="M12 1v4m0 14v4M1 12h4m14 0h4M4 4l3 3m10 10 3 3M4 20l3-3M17 7l3-3"/>',
 'film'=>'<rect x="3" y="3" width="18" height="18"/><path d="M7 3v18M17 3v18M3 9h4m-4 6h4m10-6h4m-4 6h4m-11-7 5 4-5 4z"/>',
 'research'=>'<circle cx="10" cy="10" r="6"/><path d="m15 15 6 6M10 7v6M7 10h6"/>'
 ]; return '<svg class="nx-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'.($paths[$name]??$paths['arrow']).'</svg>';
}
function nx_home_render(): void {
 global $nx;
 $icons=['network','code','pen','edition','automation','film','research'];
 $items=array_values(array_filter(artful_catalog()['items']??[],static fn(array $v):bool=>!empty($v['featured'])));
 $nav=[['home','home',(string)t('common.nav.home')],['studio','grid',(string)t('common.nav.studio')],['works','work',$nx['work']],['about','person',$nx['founder']],['library','book',$nx['library']],['contact','mail',(string)t('common.nav.contact')]];
 ?>
 <aside class="nx-rail">
 <a class="nx-brand" href="<?= artful_e(artful_route('home')) ?>"><img src="<?= artful_e(artful_logo_url()) ?>" width="56" height="56" alt=""><span><strong>@rtful Batina</strong><small>CREATIVE STUDIOS</small></span></a>
 <nav class="nx-nav" aria-label="<?= artful_e((string)t('common.language',[],'Navigation')) ?>"><?php foreach($nav as [$route,$icon,$label]): ?><a href="<?= artful_e(artful_route($route)) ?>"<?= $route==='home'?' aria-current="page"':'' ?>><?= nx_icon($icon) ?><span><?= artful_e($label) ?></span></a><?php endforeach; ?></nav>
 <div class="nx-rail-bottom"><a href="https://batina-media.com">Batina Media <?= nx_icon('external') ?></a><div class="nx-languages"><?php foreach(ARTFUL_SUPPORTED_LOCALES as $lang): ?><a href="<?= artful_e(artful_route('home',$lang)) ?>" lang="<?= $lang ?>" hreflang="<?= $lang ?>"<?= $lang===artful_locale()?' aria-current="true"':'' ?>><?= strtoupper($lang) ?></a><?php endforeach; ?></div></div>
 </aside>
 <main id="main-content" class="nx-main">
 <div class="nx-edition"><span><?= artful_e($nx['edition']) ?></span><span>ABCS / N.x.x</span></div>
 <section class="nx-front" aria-labelledby="nx-title">
 <div class="nx-manifest"><p class="nx-kicker">Création · Engineering · Innovation</p><h1 id="nx-title"><?php foreach($nx['headline'] as $line): ?><span><?= artful_e($line) ?></span><?php endforeach; ?></h1><p class="nx-intro"><?= artful_e($nx['intro']) ?></p><a class="nx-action" href="#disciplines"><?= artful_e($nx['explore']) ?> <?= nx_icon('arrow') ?></a></div>
 <div class="nx-discipline-index" id="disciplines"><h2><?= artful_e($nx['index']) ?></h2><?php foreach($nx['poles'] as $i=>[$label,$desc]): ?><details class="nx-discipline"<?= $i===0?' open':'' ?>><summary><span class="nx-number"><?= sprintf('%02d',$i+1) ?></span><?= nx_icon($icons[$i]) ?><span><?= artful_e($label) ?></span><span class="nx-plus" aria-hidden="true"></span></summary><p><?= artful_e($desc) ?></p></details><?php endforeach; ?></div>
 <div class="nx-spectrum" aria-hidden="true"><?php foreach($icons as $i=>$icon): ?><span><?= nx_icon($icon) ?></span><?php endforeach; ?></div>
 </section>
 <section class="nx-portfolio" aria-labelledby="nx-work"><header class="nx-section-header"><span class="nx-kicker">01 / Portfolio</span><h2 id="nx-work"><?= artful_e($nx['portfolio']) ?></h2><a href="<?= artful_e(artful_route('works')) ?>"><?= artful_e($nx['all']) ?> <?= nx_icon('arrow') ?></a></header>
 <div class="nx-project-grid"><?php foreach($items as $i=>$item): $title=artful_catalog_locale_text($item['title']??[]); $summary=artful_catalog_locale_text($item['summary']??[]); ?><article class="nx-project"><div class="nx-project-meta"><span><?= sprintf('%02d',$i+1) ?> / <?= artful_e($nx['case']) ?></span><?= nx_icon($icons[$i%7]) ?></div><h3><?= artful_e($title) ?></h3><p><?= artful_e($summary) ?></p><div class="nx-stack"><?= artful_e(implode(' / ',array_slice($item['stack']??[],0,4))) ?></div><?php if(!empty($item['productUrl'])): ?><a href="<?= artful_e($item['productUrl']) ?>" target="_blank" rel="noopener"><?= artful_e($nx['visit']) ?> <?= nx_icon('external') ?></a><?php endif; ?></article><?php endforeach; ?></div></section>
 <section class="nx-history"><header class="nx-section-header"><span class="nx-kicker">02 / 2011—2026</span><h2><?= artful_e($nx['history']) ?></h2></header><div class="nx-history-grid"><figure><?= artful_portrait_img('studio') ?><figcaption>Cédric Batina · @rtful Batina Creative Studios</figcaption></figure><div><p class="nx-bio"><?= artful_e($nx['bio']) ?></p><ol><?php foreach(['2011–2015','2016–2020','2020–2024','2025–2026'] as $i=>$era): ?><li><time><?= $era ?></time><span><?= artful_e($nx['eras'][$i]) ?></span></li><?php endforeach; ?></ol><a class="nx-action" href="<?= artful_e(artful_route('about')) ?>"><?= artful_e($nx['about']) ?> <?= nx_icon('arrow') ?></a></div></div></section>
 <footer class="nx-footer"><h2><?= artful_e($nx['contact']) ?></h2><a class="nx-action" href="<?= artful_e(artful_route('contact')) ?>"><?= artful_e((string)t('common.nav.contact')) ?> <?= nx_icon('mail') ?></a><nav><?php foreach(['method'=>$nx['method'],'press'=>(string)t('common.press'),'legal'=>(string)t('common.legal'),'privacy'=>(string)t('common.privacy')] as $route=>$label): ?><a href="<?= artful_e(artful_route($route)) ?>"><?= artful_e($label) ?></a><?php endforeach; ?></nav><small>© <?= date('Y') ?> @rtful Batina Creative Studios</small></footer>
 </main>
 <?php
}
