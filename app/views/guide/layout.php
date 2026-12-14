<?php
/**
 * El format de la guia d'ús: el menú dels capítols a l'esquerra, el text al
 * mig i, en pantalles amples, l'índex de la pàgina a la dreta.
 *
 * @var string $content
 * @var string $title
 * @var string $description
 * @var string $brand
 * @var string $domain
 * @var array<string,array{title:string,group:string,summary:string}> $chapters
 * @var string $slug
 * @var bool $noindex
 */
$grups = [];
foreach ($chapters as $clau => $capitol) {
    $grups[$capitol['group']][$clau] = $capitol;
}
$titol = $slug === '' && $title === 'Guia d\'ús' ? 'Guia d\'ús · ' . $brand : $title . ' · Guia d\'ús de ' . $brand;
$canonica = url($slug === '' ? '/' : '/' . $slug);
?>
<!doctype html>
<html lang="ca">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titol) ?></title>
<?php if ($description !== ''): ?><meta name="description" content="<?= e($description) ?>"><?php endif; ?>
<?php if (!empty($noindex)): ?><meta name="robots" content="noindex"><?php endif; ?>
<link rel="canonical" href="<?= e($canonica) ?>">
<meta property="og:type" content="article">
<meta property="og:title" content="<?= e($titol) ?>">
<?php if ($description !== ''): ?><meta property="og:description" content="<?= e($description) ?>"><?php endif; ?>
<meta property="og:url" content="<?= e($canonica) ?>">
<meta property="og:locale" content="ca_ES">
<meta name="theme-color" content="#2f6b3c">
<link rel="icon" href="data:image/svg+xml,<?= rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><rect width="32" height="32" rx="8" fill="#2f6b3c"/><path d="M10 9h9a3 3 0 0 1 3 3v11H13a3 3 0 0 1-3-3z" fill="none" stroke="#fff" stroke-width="2"/><path d="M14 14h5M14 18h5" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg>') ?>">
<link rel="stylesheet" href="<?= e(asset('css/fonts.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/guia.css')) ?>">
</head>
<body>
<a class="salta" href="#contingut">Salta al contingut</a>

<header class="capcal">
  <div class="capcal__dins">
    <button class="capcal__menu" type="button" aria-controls="menu-guia" aria-expanded="false" data-obre-menu>
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
      <span class="visualment-amagat">Capítols</span>
    </button>
    <a class="marca" href="<?= e(url('/')) ?>">
      <span class="marca__icona" aria-hidden="true">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5a2 2 0 0 1 2-2h12v18H6a2 2 0 0 1-2-2z"/><path d="M8 7h6M8 11h6"/></svg>
      </span>
      <span><strong><?= e($brand) ?></strong> <span class="marca__guia">Guia d'ús</span></span>
    </a>
    <form class="cerca" role="search" action="<?= e(url('/')) ?>" data-cerca="<?= e(url('/cerca.json')) ?>">
      <label class="visualment-amagat" for="cerca-guia">Cerca a la guia</label>
      <svg class="cerca__icona" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
      <input id="cerca-guia" type="search" name="q" placeholder="Cerca: dorsals, resultats, contrasenya…" autocomplete="off">
      <div class="cerca__resultats" role="listbox" hidden></div>
    </form>
    <a class="capcal__crida" href="https://<?= e($domain) ?>/#formulari">Crea el web</a>
  </div>
</header>

<div class="pagina">
  <nav class="menu" id="menu-guia" aria-label="Capítols de la guia">
    <a class="menu__inici<?= $slug === '' ? ' es-actiu' : '' ?>" href="<?= e(url('/')) ?>">Inici de la guia</a>
    <?php foreach ($grups as $grup => $llista): ?>
      <p class="menu__grup"><?= e($grup) ?></p>
      <ul>
        <?php foreach ($llista as $clau => $capitol): ?>
          <li><a href="<?= e(url('/' . $clau)) ?>"<?= $slug === $clau ? ' class="es-actiu" aria-current="page"' : '' ?>><?= e($capitol['title']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    <?php endforeach; ?>
    <p class="menu__grup">Tota la guia</p>
    <ul>
      <li><a href="<?= e(url('/sencera')) ?>"<?= $slug === 'sencera' ? ' class="es-actiu"' : '' ?>>En una pàgina, per imprimir</a></li>
    </ul>
  </nav>

  <main id="contingut" class="contingut" tabindex="-1">
    <?= $content ?>
  </main>
</div>

<footer class="peu">
  <div class="peu__dins">
    <span><?= e($brand) ?> · Guia d'ús</span>
    <span>
      <a href="https://<?= e($domain) ?>">Portada</a> ·
      <a href="https://<?= e($domain) ?>/contacte">Contacte</a> ·
      <a href="https://<?= e($domain) ?>/condicions">Condicions</a>
    </span>
  </div>
</footer>
<script src="<?= e(asset('js/guia.js')) ?>" defer></script>
</body>
</html>
