<?php
/**
 * Plantilla de la pàgina pública de la plataforma.
 * @var string $content
 */
use Cros\Platform\Platform;
use Cros\Platform\Site;

// Cada domini és una pàgina pública diferent, amb el seu nom i el seu text.
$domain = Site::current();
$name = (string) setting('site_name', 'EsportWeb');
$crida = (string) setting('platform_cta_label', 'Crea el web de la teva cursa');
$llistat = (string) setting('platform_nav_directory', 'Curses');
?>
<!doctype html>
<html lang="ca">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(($title ?? $name) . ' · ' . $domain) ?></title>
<?php if (!empty($description)): ?><meta name="description" content="<?= e($description) ?>"><?php endif; ?>
<?php // Fragments sencers: és el que fan servir els cercadors i els assistents per citar la pàgina. ?>
<meta name="robots" content="<?= !empty($noindex) ? 'noindex, nofollow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' ?>">
<?php
// Adreça canònica: la d'aquest domini. Cada pàgina pública és un web seu,
// amb el seu text, i no competeix amb la de l'altre domini.
$canonical = 'https://' . $domain . rtrim((string) ($currentPath ?? '/'), '/');
if ($canonical === 'https://' . $domain) {
    $canonical .= '/';
}
$platformLogo = (string) setting('platform_logo', '');
// La imatge que surt en compartir l'enllaç o al costat d'una resposta: la del
// banner de la portada, que és gran; si no n'hi ha, el logotip.
$shareImage = trim((string) setting('platform_hero_image', '')) ?: $platformLogo;
$bigImage = trim((string) setting('platform_hero_image', '')) !== '';
?>
<link rel="canonical" href="<?= e($canonical) ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($title ?? $name) ?>">
<meta property="og:site_name" content="<?= e($name) ?>">
<meta property="og:locale" content="ca_ES">
<meta property="og:url" content="<?= e($canonical) ?>">
<?php if (!empty($description)): ?><meta property="og:description" content="<?= e($description) ?>"><?php endif; ?>
<?php if ($shareImage !== ''): ?>
<meta property="og:image" content="<?= e(upload_url($shareImage)) ?>">
<meta property="og:image:alt" content="<?= e($name) ?>">
<?php endif; ?>
<meta name="twitter:card" content="<?= $bigImage ? 'summary_large_image' : 'summary' ?>">
<meta name="twitter:title" content="<?= e($title ?? $name) ?>">
<?php if (!empty($description)): ?><meta name="twitter:description" content="<?= e($description) ?>"><?php endif; ?>
<?php if (trim((string) setting('google_verification', '')) !== ''): ?>
<meta name="google-site-verification" content="<?= e(trim((string) setting('google_verification', ''))) ?>">
<?php endif; ?>
<?php if (trim((string) setting('bing_verification', '')) !== ''): ?>
<meta name="msvalidate.01" content="<?= e(trim((string) setting('bing_verification', ''))) ?>">
<?php endif; ?>
<?php if (empty($noindex)): ?>
<?= \Cros\Platform\Seo::jsonLd((array) ($jsonLd ?? [])) ?>
<?php endif; ?>
<link rel="stylesheet" href="<?= e(asset('css/fonts.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/platform.css')) ?>">
<?php $favicon = (string) setting('platform_favicon', ''); ?>
<?php if ($favicon !== ''): ?>
  <link rel="icon" href="<?= e(upload_url($favicon)) ?>">
<?php else: ?>
  <link rel="icon" href="data:image/svg+xml,<?= rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><rect width="32" height="32" rx="8" fill="#2f6b3c"/><text x="16" y="22" font-size="16" font-family="sans-serif" fill="#fff" text-anchor="middle">' . htmlspecialchars(mb_strtoupper(mb_substr($name, 0, 1)), ENT_QUOTES) . '</text></svg>') ?>">
<?php endif; ?>
<style>
  :root{
    --platform-dark: <?= e(setting('platform_color_dark', '#16303d')) ?>;
    --platform-main: <?= e(setting('color_primary', '#1f4f5f')) ?>;
    --platform-accent: <?= e(setting('platform_color_accent', '#2f7d84')) ?>;
  }
</style>
</head>
<body>
<a class="visually-hidden" href="#contingut">Salta al contingut principal</a>

<header class="site-header">
  <div class="container site-header__inner">
    <a class="brand" href="<?= e(url('/')) ?>">
      <?php $logo = (string) setting('platform_logo', ''); ?>
      <span class="brand__mark">
        <?php if ($logo !== ''): ?>
          <img src="<?= e(upload_url($logo)) ?>" alt="<?= e($name) ?>" style="max-width:28px;max-height:28px">
        <?php else: ?>
          <?= \Cros\Core\Icons::svg('run', 'icon', 24) ?>
        <?php endif; ?>
      </span>
      <span class="brand__text">
        <small>Plataforma</small>
        <span><?= e($name) ?></span>
      </span>
    </a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu-plataforma" aria-label="Obre el menú">
      <?= \Cros\Core\Icons::svg('menu') ?>
    </button>
    <?php $funcionalitats = \Cros\Core\Settings::bool('features_enabled', true); ?>
    <?php $contacte = \Cros\Core\Settings::bool('contact_enabled', true); ?>
    <nav class="nav" id="menu-plataforma" aria-label="Menú principal">
      <a href="<?= e(url('/')) ?>#cros"><?= e($llistat) ?></a>
      <?php if ($funcionalitats): ?><a href="<?= e(url('/funcionalitats')) ?>">Funcionalitats</a><?php endif; ?>
      <a href="<?= e(url('/')) ?>#com-va">Com funciona</a>
      <?php if ($contacte): ?><a href="<?= e(url('/contacte')) ?>">Contacte</a><?php endif; ?>
      <a class="btn btn--accent btn--sm" href="<?= e(url('/')) ?>#formulari"><?= e($crida) ?></a>
    </nav>
  </div>
</header>

<main id="contingut">
  <?php $messages = flash(); ?>
  <?php if ($messages): ?>
    <div class="container" style="margin-top:1.5rem">
      <?php foreach ($messages as $message): ?>
        <div class="alert alert--<?= e($message['type']) ?>"><span><?= e($message['message']) ?></span></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <?= $content ?>
</main>

<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <h4><?= e($name) ?></h4>
        <p style="font-size:.95rem"><?= e(setting('platform_footer_text', 'La plataforma per a curses i activitats esportives: inscripcions, dorsals, resultats i cobraments, cadascú a la seva adreça.')) ?></p>
      </div>
      <div>
        <h4>La plataforma</h4>
        <ul class="footer-links">
          <li><a href="<?= e(url('/')) ?>#cros"><?= e($llistat) ?></a></li>
          <?php if ($funcionalitats): ?><li><a href="<?= e(url('/funcionalitats')) ?>">Funcionalitats</a></li><?php endif; ?>
          <li><a href="<?= e(url('/')) ?>#com-va">Com funciona</a></li>
          <li><a href="<?= e(url('/')) ?>#formulari"><?= e($crida) ?></a></li>
          <?php if (($guia = \Cros\Platform\Guide::url()) !== ''): ?><li><a href="<?= e($guia) ?>">Guia d'ús</a></li><?php endif; ?>
        </ul>
      </div>
      <div>
        <h4>Contacte</h4>
        <ul class="footer-links">
          <?php if ($contacte): ?><li><a href="<?= e(url('/contacte')) ?>">Formulari de contacte</a></li><?php endif; ?>
          <li><a href="mailto:<?= e(Platform::notifyEmail()) ?>"><?= e(Platform::notifyEmail()) ?></a></li>
        </ul>
      </div>
      <div>
        <h4>Legal</h4>
        <ul class="footer-links">
          <li><a href="<?= e(url('/condicions')) ?>">Condicions del servei</a></li>
          <li><a href="<?= e(url('/privadesa')) ?>">Política de privadesa</a></li>
          <li><a href="<?= e(url('/galetes')) ?>">Política de galetes</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <?= date('Y') ?> <?= e($name) ?></span>
      <span>Desenvolupat per <a href="https://www.soportic.es" target="_blank" rel="noopener">Octavi Rodríguez</a></span>
    </div>
  </div>
</footer>

<?= \Cros\Core\View::partial('platform/partials/cookie-notice') ?>

<script src="<?= e(asset('js/site.js')) ?>" defer></script>
</body>
</html>
