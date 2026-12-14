<?php
/**
 * Tota la guia en una pàgina: per imprimir-la o desar-la en PDF.
 *
 * @var array<string,array{title:string,group:string,summary:string}> $chapters
 * @var string $brand
 */
?>
<article class="article article--sencera">
  <h1>Guia d'ús de <?= e($brand) ?></h1>
  <p class="article__entrada">
    Tota la guia en una sola pàgina. Per tenir-la en paper o en PDF, feu
    <strong>Imprimir</strong> al navegador (<kbd>Ctrl</kbd>+<kbd>P</kbd>, o <kbd>⌘</kbd>+<kbd>P</kbd> al Mac)
    i, si la voleu en PDF, trieu «Desa com a PDF».
  </p>
  <p class="nomes-pantalla"><button class="boto" type="button" data-imprimeix>Imprimir la guia</button></p>

  <nav class="sumari" aria-label="Sumari">
    <h2>Sumari</h2>
    <ol>
      <?php foreach ($chapters as $clau => $capitol): ?>
        <li><a href="#capitol-<?= e($clau) ?>"><?= e($capitol['title']) ?></a></li>
      <?php endforeach; ?>
    </ol>
  </nav>

  <?php foreach ($chapters as $clau => $capitol): ?>
    <section class="capitol-sencer" id="capitol-<?= e($clau) ?>">
      <p class="article__grup"><?= e($capitol['group']) ?></p>
      <h1><?= e($capitol['title']) ?></h1>
      <p class="article__entrada"><?= e($capitol['summary']) ?></p>
      <div class="text">
        <?= preg_replace('#<h2 id="#', '<h2 id="' . e($clau) . '-', \Cros\Platform\Guide::body($clau)) ?>
      </div>
    </section>
  <?php endforeach; ?>
</article>
