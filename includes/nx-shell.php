<?php
declare(strict_types=1);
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
 'education'=>'<path d="m2 9 10-5 10 5-10 5zM6 11v6c4 3 8 3 12 0v-6M22 9v7"/>',
 'database'=>'<ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v14c0 4 16 4 16 0V5M4 12c0 4 16 4 16 0"/>',
 'globe'=>'<circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><path d="M3 12h18"/>',
 'payment'=>'<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h5"/>',
 'game'=>'<path d="M7 7h10c3 0 4 3 5 8 1 4-2 5-5 2l-2-2H9l-2 2c-3 3-6 2-5-2 1-5 2-8 5-8zM7 10v4m-2-2h4M16 11h.1M19 13h.1"/>',
 'layers'=>'<path d="m12 3 10 5-10 5L2 8zM2 12l10 5 10-5M2 16l10 5 10-5"/>',
 'check'=>'<circle cx="12" cy="12" r="9"/><path d="m7 12 3 3 7-7"/>',
 'download'=>'<path d="M12 3v12m-5-5 5 5 5-5M3 16v5h18v-5"/>',
 'shield'=>'<path d="m12 2 9 4v6c0 5-5 8-9 10-4-2-9-5-9-10V6zM8 12l3 3 5-6"/>',
 'research'=>'<circle cx="10" cy="10" r="6"/><path d="m15 15 6 6M10 7v6M7 10h6"/>'
 ]; return '<svg class="nx-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'.($paths[$name]??$paths['arrow']).'</svg>';
}
function nx_route_icon(string $route): string {
 return nx_icon(['home'=>'home','studio'=>'grid','works'=>'work','about'=>'person','library'=>'book','contact'=>'mail','method'=>'layers','technologies'=>'code','resources'=>'download','partners'=>'network','press'=>'film','legal'=>'shield','privacy'=>'shield','services'=>'work','assets'=>'database'][$route]??'grid');
}
function nx_rail(): void {
 $labels=['fr'=>['Cédric Batina','Publications','Navigation principale'],'en'=>['Cédric Batina','Publications','Main navigation'],'pt'=>['Cédric Batina','Publicações','Navegação principal']][artful_locale()];
 $nav=[['home','home',(string)t('common.nav.home')],['studio','grid',(string)t('common.nav.studio')],['works','work',(string)t('common.nav.works')],['about','person',$labels[0]],['library','book',$labels[1]],['contact','mail',(string)t('common.nav.contact')]];
 ?>
 <aside class="nx-rail" aria-label="<?= artful_e($labels[2]) ?>">
 <a class="nx-brand" href="<?= artful_e(artful_route('home')) ?>"><img src="<?= artful_e(artful_logo_url()) ?>" width="65" height="70" alt=""><span><strong>@rtful Batina</strong><small>CREATIVE STUDIOS</small></span></a>
 <nav class="nx-nav" aria-label="<?= artful_e((string)$labels[2]) ?>"><?php foreach($nav as [$route,$icon,$label]): ?><a href="<?= artful_e(artful_route($route)) ?>"<?= $route===artful_route_name()?' aria-current="page"':'' ?>><?= nx_icon($icon) ?><span><?= artful_e($label) ?></span></a><?php endforeach; ?></nav>
 <div class="nx-rail-bottom"><div class="nx-clock"><span><?= artful_locale()==='pt'?'França':'France' ?> · Europe/Paris</span><time data-nx-clock datetime="<?= (new DateTimeImmutable('now',new DateTimeZone('Europe/Paris')))->format('c') ?>"><?= (new DateTimeImmutable('now',new DateTimeZone('Europe/Paris')))->format('d/m/Y H:i') ?></time></div><details class="nx-more"><summary><?= nx_icon('grid') ?> <?= artful_e(['fr'=>'Informations & ressources','en'=>'Information & resources','pt'=>'Informações e recursos'][artful_locale()]) ?></summary><?php foreach(['method','technologies','resources','partners','press'] as $route): ?><a href="<?= artful_e(artful_route($route)) ?>"<?= $route===artful_route_name()?' aria-current="page"':'' ?>><?= nx_route_icon($route) ?> <?= artful_e(['method'=>(string)t('common.footer_method'),'technologies'=>(string)t('common.footer_technologies'),'resources'=>['fr'=>'Ressources','en'=>'Resources','pt'=>'Recursos'][artful_locale()],'partners'=>['fr'=>'Partenaires','en'=>'Partners','pt'=>'Parceiros'][artful_locale()],'press'=>(string)t('common.press')][$route]) ?></a><?php endforeach; ?></details><a href="https://batina-media.com">Batina Media <?= nx_icon('external') ?></a><nav class="nx-languages" aria-label="<?= artful_e((string)t('common.language')) ?>"><?php foreach(ARTFUL_SUPPORTED_LOCALES as $lang): ?><a href="<?= artful_e(artful_route(artful_route_name(),$lang)) ?>" lang="<?= $lang ?>" hreflang="<?= $lang ?>" aria-label="<?= ['fr'=>'Français','en'=>'English','pt'=>'Português'][$lang] ?>"<?= $lang===artful_locale()?' aria-current="true"':'' ?>><?= strtoupper($lang) ?></a><?php endforeach; ?></nav></div>
 </aside>
 <script src="<?= artful_e(artful_asset('scripts/nx-clock.js')) ?>" defer></script>
<?php
}

function nx_footer(?string $heading = null, ?string $action = null, string $query = ''): void {
 $locale=artful_locale();
 $labels=['fr'=>['Explorer','Informations','Réseaux','Publications','Ressources','Partenaires'],'en'=>['Explore','Information','Networks','Publications','Resources','Partners'],'pt'=>['Explorar','Informações','Redes','Publicações','Recursos','Parceiros']][$locale];
 $groups=[[$labels[0],['studio'=>(string)t('common.nav.studio'),'works'=>(string)t('common.nav.works'),'about'=>'Cédric Batina','library'=>$labels[3],'method'=>(string)t('common.footer_method')]],[$labels[1],['resources'=>$labels[4],'technologies'=>(string)t('common.footer_technologies'),'partners'=>$labels[5],'press'=>(string)t('common.press'),'legal'=>(string)t('common.legal'),'privacy'=>(string)t('common.privacy')]]];
 ?>
 <footer class="nx-footer nx-footer-common">
 <?php if($heading!==null): ?><div class="nx-footer-cta"><h2><?= artful_e($heading) ?></h2><a class="nx-action" href="<?= artful_e(artful_route('contact').$query) ?>"><?= artful_e($action??(string)t('common.nav.contact')) ?> <?= nx_icon('mail') ?></a></div><?php endif; ?>
 <div class="nx-footer-grid"><div class="nx-footer-identity"><img src="<?= artful_e(artful_logo_url()) ?>" width="64" height="69" alt=""><strong>@rtful Batina Creative Studios</strong><a href="mailto:contact@artfulbatinacreativestudios.fr">contact@artfulbatinacreativestudios.fr</a><span>Gradignan · France</span></div>
 <?php foreach($groups as [$title,$links]): ?><div><h3><?= artful_e($title) ?></h3><ul><?php foreach($links as $route=>$label): ?><li><a href="<?= artful_e(artful_route($route)) ?>"><?= artful_e($label) ?></a></li><?php endforeach; ?></ul></div><?php endforeach; ?>
 <div><h3><?= artful_e($labels[2]) ?></h3><ul><?php foreach(['Batina Media'=>'https://batina-media.com','LinkedIn'=>'https://linkedin.com/in/cedric-batina-6b17b31a7/','GitHub'=>'https://github.com/cedricbatina'] as $label=>$url): ?><li><a href="<?= artful_e($url) ?>"><?= artful_e($label) ?> <?= nx_icon('external') ?></a></li><?php endforeach; ?></ul></div></div>
 <div class="nx-footer-bottom"><small>© <?= date('Y') ?> @rtful Batina Creative Studios</small><a href="<?= artful_e(artful_route('contact')) ?>"><?= artful_e((string)t('common.nav.contact')) ?></a></div>
 </footer>
 <?php
}

function nx_project_mark(array $item, string $fallback='work'): string {
 $src=$item['brandImage']??'';
 if(!is_string($src)||$src==='')return nx_icon($fallback);
 if(str_starts_with($src,'images/projects/'))$src=artful_asset($src);
 elseif(!str_starts_with($src,'https://'))return nx_icon($fallback);
 return '<img class="nx-project-logo" data-brand="'.artful_e((string)($item['id']??'')).'" src="'.artful_e($src).'" alt="" width="180" height="72" loading="lazy" decoding="async">';
}
function nx_project_category(array $item): string {
 $key=($item['relationship']??'')==='client'?'client':(in_array($item['id']??'', ['editorial-pipeline','longoka-games-engines','kikongo-language-engines'],true)?'creation':'digital');
 $labels=['fr'=>['client'=>'Réalisation client','creation'=>'Ingénierie & édition','digital'=>'Application & plateforme'],'en'=>['client'=>'Client project','creation'=>'Engineering & publishing','digital'=>'Application & platform'],'pt'=>['client'=>'Projeto de cliente','creation'=>'Engenharia e edição','digital'=>'Aplicação e plataforma']];
 return $labels[artful_locale()][$key];
}
