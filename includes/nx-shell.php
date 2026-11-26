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
 'research'=>'<circle cx="10" cy="10" r="6"/><path d="m15 15 6 6M10 7v6M7 10h6"/>'
 ]; return '<svg class="nx-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'.($paths[$name]??$paths['arrow']).'</svg>';
}
function nx_rail(): void {
 $labels=['fr'=>['Cédric Batina','Publications','Navigation principale'],'en'=>['Cédric Batina','Publications','Main navigation'],'pt'=>['Cédric Batina','Publicações','Navegação principal']][artful_locale()];
 $nav=[['home','home',(string)t('common.nav.home')],['studio','grid',(string)t('common.nav.studio')],['works','work',(string)t('common.nav.works')],['about','person',$labels[0]],['library','book',$labels[1]],['contact','mail',(string)t('common.nav.contact')]];
 ?>
 <aside class="nx-rail">
 <a class="nx-brand" href="<?= artful_e(artful_route('home')) ?>"><img src="<?= artful_e(artful_logo_url()) ?>" width="56" height="56" alt=""><span><strong>@rtful Batina</strong><small>CREATIVE STUDIOS</small></span></a>
 <nav class="nx-nav" aria-label="<?= artful_e((string)$labels[2]) ?>"><?php foreach($nav as [$route,$icon,$label]): ?><a href="<?= artful_e(artful_route($route)) ?>"<?= $route===artful_route_name()?' aria-current="page"':'' ?>><?= nx_icon($icon) ?><span><?= artful_e($label) ?></span></a><?php endforeach; ?></nav>
 <div class="nx-rail-bottom"><a href="https://batina-media.com">Batina Media <?= nx_icon('external') ?></a><div class="nx-languages"><?php foreach(ARTFUL_SUPPORTED_LOCALES as $lang): ?><a href="<?= artful_e(artful_route(artful_route_name(),$lang)) ?>" lang="<?= $lang ?>" hreflang="<?= $lang ?>"<?= $lang===artful_locale()?' aria-current="true"':'' ?>><?= strtoupper($lang) ?></a><?php endforeach; ?></div></div>
 </aside>
<?php
}
