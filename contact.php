<?php
declare(strict_types=1);
$GLOBALS['artful_route_name']='contact';
require_once __DIR__.'/includes/site.php';
require_once __DIR__.'/includes/nx-shell.php';
if(empty($_SESSION['artful_csrf']))$_SESSION['artful_csrf']=bin2hex(random_bytes(32));
$a=random_int(2,9);$b=random_int(1,6);$_SESSION['captcha']=$a+$b;
$allowed=['presse','conference','partenariat','mission','formation','autre'];$selected=in_array($_GET['motif']??'',$allowed,true)?$_GET['motif']:'';
$meta=artful_page_meta(['title'=>(string)t('contact.title'),'description'=>(string)t('contact.description'),'portrait'=>'studio']);
$jsonLd=artful_schema_graph([
    artful_breadcrumb_jsonld([
        ['name'=>'@rtful Batina Creative Studios','url'=>artful_absolute_route('home',artful_locale())],
        ['name'=>(string)t('common.nav.contact'),'url'=>artful_absolute_route('contact',artful_locale())],
    ]),
    [
        '@type'=>'ContactPage',
        '@id'=>artful_absolute_route('contact',artful_locale()).'#contact',
        'url'=>artful_absolute_route('contact',artful_locale()),
        'name'=>(string)t('contact.title'),
        'description'=>(string)t('contact.description'),
    ],
]);
?><!doctype html><html lang="<?= artful_locale() ?>"><head><?php artful_render_head($meta,$jsonLd); ?></head><body class="nx"><a class="skip" href="#main-content"><?= artful_e((string)t('common.skip')) ?></a><?php nx_rail(); ?><main id="main-content" class="nx-main"><div class="nx-edition"><span>ABCS / <?= artful_e((string)t('common.nav.contact')) ?></span></div><header class="nx-work-head nx-contact-head"><div><p class="nx-kicker">@rtful Batina Creative Studios</p><h1><?= artful_e((string)t('contact.heading')) ?></h1><p class="nx-bio"><?= artful_e((string)t('contact.lead')) ?></p></div><?= nx_icon('mail') ?></header><section class="nx-contact-layout"><aside><h2><?= artful_e((string)t('contact.entries')) ?></h2><ul><?php foreach((array)t('contact.types') as $v=>$l): ?><li><a href="<?= artful_e(artful_route('contact').'?motif='.rawurlencode($v)) ?>"><?= nx_icon('arrow') ?> <?= artful_e((string)$l) ?></a></li><?php endforeach; ?></ul><p><a href="<?= artful_e(artful_route('press')) ?>"><?= artful_e((string)t('common.press')) ?> <?= nx_icon('external') ?></a></p><p class="nx-email"><a href="mailto:contact@artfulbatinacreativestudios.fr">contact@artfulbatinacreativestudios.fr</a></p></aside><form id="contact-form" class="form-card" action="<?= artful_e(artful_asset('contact_handler.php')) ?>" method="post"><input type="hidden" name="csrf_token" value="<?= artful_e($_SESSION['artful_csrf']) ?>"><input type="hidden" name="lang" value="<?= artful_locale() ?>"><div class="honeypot"><input name="website" tabindex="-1" autocomplete="off"></div>
<div class="field"><label for="motif"><?= artful_e((string)t('contact.labels.type')) ?> *</label><select id="motif" name="motif" required><option value=""><?= artful_e((string)t('contact.labels.choose')) ?></option><?php foreach((array)t('contact.types') as $v=>$l): ?><option value="<?= artful_e($v) ?>"<?= $selected===$v?' selected':'' ?>><?= artful_e((string)$l) ?></option><?php endforeach; ?></select></div>
<div class="grid grid-2"><div class="field"><label for="name"><?= artful_e((string)t('contact.labels.name')) ?> *</label><input id="name" name="name" required maxlength="120"></div><div class="field"><label for="organisation"><?= artful_e((string)t('contact.labels.organisation')) ?></label><input id="organisation" name="organisation" maxlength="160"></div></div>
<div class="grid grid-2"><div class="field"><label for="email"><?= artful_e((string)t('contact.labels.email')) ?> *</label><input id="email" name="email" type="email" required maxlength="190"></div><div class="field"><label for="phone"><?= artful_e((string)t('contact.labels.phone')) ?></label><input id="phone" name="phone" type="tel" maxlength="40"></div></div>
<div class="field"><label for="subject"><?= artful_e((string)t('contact.labels.subject')) ?> *</label><input id="subject" name="subject" required maxlength="180"></div><div class="field"><label for="message"><?= artful_e((string)t('contact.labels.message')) ?> *</label><textarea id="message" name="message" required maxlength="4000"></textarea></div>
<div class="field"><label for="captcha"><?= $a ?> + <?= $b ?> = ? *</label><input id="captcha" name="captcha" required inputmode="numeric"></div><div class="field"><label><input type="checkbox" name="rgpd" value="1" required> <?= artful_e((string)t('contact.labels.consent')) ?></label></div><div id="form-status" class="form-status" aria-live="polite"></div><button class="button button-primary" type="submit"><?= artful_e((string)t('contact.labels.send')) ?></button></form></section><footer class="nx-footer"><a href="<?= artful_e(artful_route('privacy')) ?>"><?= artful_e((string)t('common.privacy')) ?></a><a href="<?= artful_e(artful_route('legal')) ?>"><?= artful_e((string)t('common.legal')) ?></a></footer></main>
<script>document.getElementById('contact-form').addEventListener('submit',async function(e){e.preventDefault();const s=document.getElementById('form-status'),b=this.querySelector('button');s.className='form-status is-visible';s.textContent=<?= json_encode(t('contact.sending'),JSON_UNESCAPED_UNICODE) ?>;b.disabled=true;try{const r=await fetch(this.action,{method:'POST',body:new FormData(this),headers:{'X-Requested-With':'XMLHttpRequest'}}),d=await r.json();if(!r.ok||!d.success)throw new Error((d.errors||[]).join(' ')||<?= json_encode(t('contact.error'),JSON_UNESCAPED_UNICODE) ?>);s.className='form-status is-visible is-success';s.textContent=d.message;this.reset()}catch(x){s.className='form-status is-visible is-error';s.textContent=x.message}finally{b.disabled=false}});</script></body></html>
