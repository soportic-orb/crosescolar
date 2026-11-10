<?php
/** @var string $content */
$siteName = (string) site_name();
$pageTitle = isset($title) && $title !== '' ? $title : $siteName;
$fullTitle = $pageTitle === $siteName ? $siteName . ' — ' . setting('site_tagline', '') : $pageTitle . ' · ' . $siteName;
// A la portada, qui gestiona el web pot escriure el títol que vol que surti a
// Google en comptes del nom més el lema.
if (($currentPath ?? '/') === '/' && trim((string) setting('meta_title', '')) !== '') {
    $fullTitle = trim((string) setting('meta_title', ''));
}
$metaDescription = $description ?? setting('meta_description', '');
$logo = (string) setting('logo', '');
$favicon = (string) setting('favicon', '');
$eventDate = (string) setting('event_date', '');
$path = $currentPath ?? '/';
// Metadades per als cercadors i per a qui comparteix la pàgina: la classe Seo
// les treu de la configuració del web (apartat «SEO i cercadors»).
$seoImage = \Cros\Core\Seo::image();
$canonical = \Cros\Core\Seo::canonical($path);
$seoKeywords = \Cros\Core\Seo::keywords();
$twitterSite = \Cros\Core\Seo::twitterSite();
// Camí de molles de pa per a les dades estructurades. Si la pàgina no en diu
// res, n'hi ha prou amb «Inici → aquesta pàgina».
$breadcrumbs = $breadcrumbs ?? ($path === '/' ? [] : [[$pageTitle, $path]]);
// Idioma del web: el que es va triar en donar-lo d'alta. Va a l'etiqueta <html>
// perquè els cercadors i els lectors de pantalla sàpiguen en quina llengua
// estan escrits els textos del web.
$siteLang = in_array((string) setting('site_language', 'ca'), ['ca', 'es'], true)
    ? (string) setting('site_language', 'ca')
    : 'ca';
// Quins apartats surten al menú i en quin ordre es configura al panell,
// a Continguts → Menú del web.
$navItems = \Cros\Models\Menu::visible();
?>
<!doctype html>
<html lang="<?= e($siteLang) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($fullTitle) ?></title>
<?php if ($metaDescription !== ''): ?>
<meta name="description" content="<?= e($metaDescription) ?>">
<?php endif; ?>
<?php if ($seoKeywords !== []): ?>
<meta name="keywords" content="<?= e(implode(', ', $seoKeywords)) ?>">
<?php endif; ?>
<meta name="robots" content="<?= e(\Cros\Core\Seo::robots(!empty($noindex))) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta property="og:type" content="<?= $path === '/' ? 'website' : 'article' ?>">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:site_name" content="<?= e($siteName) ?>">
<meta property="og:locale" content="<?= e($siteLang) ?>_ES">
<meta property="og:url" content="<?= e($canonical) ?>">
<?php if ($metaDescription !== ''): ?><meta property="og:description" content="<?= e($metaDescription) ?>"><?php endif; ?>
<?php if ($seoImage['url'] !== ''): ?>
<meta property="og:image" content="<?= e($seoImage['url']) ?>">
<?php if (str_starts_with($seoImage['url'], 'https://')): ?><meta property="og:image:secure_url" content="<?= e($seoImage['url']) ?>"><?php endif; ?>
<?php if ($seoImage['width'] > 0): ?>
<meta property="og:image:width" content="<?= (int) $seoImage['width'] ?>">
<meta property="og:image:height" content="<?= (int) $seoImage['height'] ?>">
<?php endif; ?>
<?php if ($seoImage['alt'] !== ''): ?><meta property="og:image:alt" content="<?= e($seoImage['alt']) ?>"><?php endif; ?>
<?php endif; ?>
<meta name="twitter:card" content="<?= $seoImage['url'] !== '' ? 'summary_large_image' : 'summary' ?>">
<meta name="twitter:title" content="<?= e($pageTitle) ?>">
<?php if ($metaDescription !== ''): ?><meta name="twitter:description" content="<?= e($metaDescription) ?>"><?php endif; ?>
<?php if ($seoImage['url'] !== ''): ?><meta name="twitter:image" content="<?= e($seoImage['url']) ?>"><?php endif; ?>
<?php if ($seoImage['alt'] !== ''): ?><meta name="twitter:image:alt" content="<?= e($seoImage['alt']) ?>"><?php endif; ?>
<?php if ($twitterSite !== ''): ?><meta name="twitter:site" content="<?= e($twitterSite) ?>"><?php endif; ?>
<?php if (trim((string) setting('google_verification', '')) !== ''): ?>
<meta name="google-site-verification" content="<?= e(trim((string) setting('google_verification', ''))) ?>">
<?php endif; ?>
<?php if (trim((string) setting('bing_verification', '')) !== ''): ?>
<meta name="msvalidate.01" content="<?= e(trim((string) setting('bing_verification', ''))) ?>">
<?php endif; ?>
<meta name="theme-color" content="<?= e(setting('color_primary', '#2f6b3c')) ?>">
<?= \Cros\Core\Seo::tags($path, $breadcrumbs ?? []) ?>
<?php if ($favicon !== ''): ?>
<link rel="icon" href="<?= e(upload_url($favicon)) ?>">
<?php else: ?>
<link rel="icon" href="data:image/svg+xml,<?= rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><rect width="32" height="32" rx="8" fill="' . setting('color_primary', '#2f6b3c') . '"/><text x="16" y="22" font-size="16" font-family="sans-serif" fill="#fff" text-anchor="middle">C</text></svg>') ?>">
<?php endif; ?>
<link rel="preload" href="<?= e(asset('fonts/dm-sans-latin.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= e(asset('fonts/cabin-sketch-700-latin.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= e(asset('css/fonts.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
<style>
:root{
  --green-700: <?= e(setting('color_primary', '#2f6b3c')) ?>;
  --green-300: <?= e(setting('color_secondary', '#7ba05b')) ?>;
  --accent: <?= e(setting('color_accent', '#c8552b')) ?>;
  --overlay: <?= max(0, min(95, (int) setting('hero_overlay', '55'))) / 100 ?>;
}
</style>
</head>
<body>
<a class="visually-hidden" href="#contingut">Salta al contingut principal</a>

<?= \Cros\Core\View::partial('partials/topbar') ?>
<?= \Cros\Core\View::partial('partials/alert') ?>

<?php if (\Cros\Core\Settings::bool('coming_soon') && \Cros\Core\Auth::check()): ?>
  <div class="preview-bar">
    <span><?= \Cros\Core\Icons::svg('eye', 'icon', 18) ?>
      <strong>Web en preparació:</strong> els visitants veuen l'avís «<?= e(setting('coming_soon_title', 'Aviat publicarem el web')) ?>». Vós el veieu sencer perquè teniu la sessió iniciada.</span>
    <form method="post" action="<?= e(url('/admin/properament')) ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="enable" value="0">
      <button type="submit">Publicar el web ara</button>
    </form>
  </div>
<?php endif; ?>

<header class="site-header">
  <div class="container site-header__inner">
    <a class="brand" href="<?= e(url('/')) ?>">
      <?php if (\Cros\Core\Brand::usesLogo()): ?>
        <img src="<?= e(upload_url($logo)) ?>" alt="<?= e($siteName) ?>">
      <?php else: ?>
        <span class="brand__mark"><?= \Cros\Core\Brand::mark(24) ?></span>
      <?php endif; ?>
      <span class="brand__text">
        <small><?= e(setting('event_town', 'La Granada')) ?></small>
        <span><?= e($siteName) ?></span>
      </span>
    </a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu-principal" aria-label="Obre el menú">
      <?= \Cros\Core\Icons::svg('menu') ?>
    </button>
    <nav class="nav" id="menu-principal" aria-label="Menú principal">
      <?php foreach ($navItems as $item): ?>
        <a href="<?= e(url($item['url'])) ?>"<?= $path === $item['url'] ? ' class="is-active"' : '' ?>><?= e($item['title']) ?></a>
      <?php endforeach; ?>
      <a class="btn btn--accent btn--sm" href="<?= e(url('/inscripcio')) ?>">
        <?= \Cros\Core\Icons::svg(\Cros\Core\Brand::icon(), 'icon', 18) ?> Inscriu-te!
      </a>
    </nav>
  </div>
</header>

<main id="contingut">
  <?php $messages = flash(); ?>
  <?php if ($messages): ?>
    <div class="container" style="margin-top:1.5rem">
      <?php foreach ($messages as $message): ?>
        <div class="alert alert--<?= e($message['type']) ?>">
          <span><?= e($message['message']) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <?= $content ?>
</main>

<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <h4><?= e($siteName) ?></h4>
        <p style="font-size:.95rem"><?= nl(setting('footer_text', '')) ?></p>
        <?php
        $social = array_filter([
            'instagram' => setting('social_instagram', ''),
            'facebook' => setting('social_facebook', ''),
            'whatsapp' => setting('social_whatsapp', ''),
        ]);
        ?>
        <?php if ($social): ?>
          <div class="social-links">
            <?php foreach ($social as $network => $link): ?>
              <a href="<?= e($link) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst($network)) ?>">
                <?= \Cros\Core\Icons::svg($network, 'icon', 20) ?>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
      <div>
        <h4>La cursa</h4>
        <ul class="footer-links">
          <li><a href="<?= e(url('/recorreguts')) ?>">Recorreguts</a></li>
          <li><a href="<?= e(url('/categories-i-premis')) ?>">Categories i premis</a></li>
          <li><a href="<?= e(url('/inscripcio')) ?>">Inscripció</a></li>
          <li><a href="<?= e(url('/reglament')) ?>"><?= e(setting('rules_title', 'Reglament de la cursa')) ?></a></li>
          <li><a href="<?= e(url('/punt-de-recarrega')) ?>">Punt de recàrrega</a></li>
          <?php if (\Cros\Controllers\AccountController::enabled()): ?>
            <li><a href="<?= e(url('/les-meves-inscripcions')) ?>">Les meves inscripcions</a></li>
          <?php endif; ?>
          <?php if (\Cros\Controllers\TicketsController::saleMode()): ?>
            <li><a href="<?= e(url('/els-meus-tiquets')) ?>">Els meus tiquets</a></li>
          <?php endif; ?>
          <?php if (\Cros\Core\Settings::bool('results_published')): ?>
            <li><a href="<?= e(url('/resultats')) ?>">Resultats</a></li>
          <?php endif; ?>
        </ul>
      </div>
      <?php
      // D'un web acabat de crear no se'n sap encara ni el dia ni el lloc: val
      // més no dir res que ensenyar una llista de ratlles buides.
      $eventTime = trim((string) setting('event_time', ''));
      $eventPlace = trim((string) setting('event_place', ''));
      $eventAddress = trim((string) setting('event_address', ''));
      ?>
      <?php if ($eventDate !== '' || $eventTime !== '' || $eventPlace !== '' || $eventAddress !== ''): ?>
        <div>
          <h4>Quan i on</h4>
          <ul class="footer-links">
            <?php if ($eventDate !== ''): ?>
              <li><?= e(ca_date($eventDate, true)) ?></li>
            <?php endif; ?>
            <?php if ($eventTime !== '' || $eventPlace !== ''): ?>
              <li><?= $eventTime !== '' ? e($eventTime) . ' h' : '' ?><?= $eventTime !== '' && $eventPlace !== '' ? ' · ' : '' ?><?= e($eventPlace) ?></li>
            <?php endif; ?>
            <?php if ($eventAddress !== ''): ?>
              <li><?= e($eventAddress) ?></li>
            <?php endif; ?>
          </ul>
        </div>
      <?php endif; ?>
      <div>
        <h4>Contacte</h4>
        <ul class="footer-links">
          <?php if (setting('contact_email', '')): ?>
            <li><a href="mailto:<?= e(setting('contact_email')) ?>"><?= e(setting('contact_email')) ?></a></li>
          <?php endif; ?>
          <?php if (setting('contact_phone', '')): ?>
            <li><a href="tel:<?= e(preg_replace('/\s+/', '', (string) setting('contact_phone'))) ?>"><?= e(setting('contact_phone')) ?></a></li>
          <?php endif; ?>
          <li><a href="<?= e(url('/contacte')) ?>">Formulari de contacte</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <?php $owner = trim((string) setting('legal_entity', '')) ?: trim((string) setting('organizer', '')) ?: $siteName; ?>
      <span>© <?= date('Y') ?> <?= e($owner) ?>. Tots els drets reservats.</span>
      <span>
        <a href="<?= e(url('/avis-legal')) ?>">Avís legal</a> ·
        <a href="<?= e(url('/privacitat')) ?>">Privacitat</a> ·
        <?php $credits = trim((string) setting('credits_label', '')); ?>
        <?php if ($credits !== ''): ?>
          <?php $creditsUrl = trim((string) setting('credits_url', '')); ?>
          <?php if (preg_match('#^https?://#i', $creditsUrl)): ?>
            Desenvolupat per <a href="<?= e($creditsUrl) ?>" target="_blank" rel="noopener"><?= e($credits) ?></a> ·
          <?php else: ?>
            Desenvolupat per <?= e($credits) ?> ·
          <?php endif; ?>
        <?php endif; ?>
        <a href="<?= e(url('/admin')) ?>">Gestió</a>
      </span>
    </div>
  </div>
</footer>

<script src="<?= e(asset('js/site.js')) ?>" defer></script>
<?php if ($analytics = (string) setting('analytics_id', '')): ?>
  <?php if (preg_match('/^G-[A-Z0-9]+$/i', $analytics)): ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($analytics) ?>"></script>
    <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?= e($analytics) ?>');</script>
  <?php endif; ?>
<?php endif; ?>
</body>
</html>
