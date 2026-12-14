<?php
/**
 * La portada de la guia.
 *
 * @var array<string,array{title:string,group:string,summary:string}> $chapters
 * @var string $brand
 * @var string $domain
 */
$grups = [];
foreach ($chapters as $clau => $capitol) {
    $grups[$capitol['group']][$clau] = $capitol;
}
$passos = [
    ['crear-el-web', 'Creeu el web', 'Un formulari curt a ' . $domain . ' i un correu per confirmar l\'adreça.'],
    ['dades-i-aparenca', 'Poseu-hi les dades', 'La data, el lloc, el mapa, el logotip i la portada.'],
    ['categories', 'Prepareu la cursa', 'Categories, recorreguts, inscripcions i dorsals.'],
    ['publicar', 'Publiqueu-lo', 'Quan tot és a punt, l\'obriu a tothom.'],
    ['arribades', 'El dia de la cursa', 'Apunteu les arribades i publiqueu els resultats.'],
];
?>
<div class="portada">
  <section class="portada__cap">
    <p class="article__grup">Guia d'ús</p>
    <h1>Tot el que cal per portar el web de la vostra cursa</h1>
    <p class="article__entrada">
      Des de l'alta del web fins als resultats penjats, passant per les inscripcions, els dorsals
      i el dia de la cursa. Escrita per a qui organitza, no per a informàtics: no cal saber res de webs.
    </p>
    <div class="portada__botons">
      <a class="boto" href="<?= e(url('/crear-el-web')) ?>">Comença per aquí</a>
      <a class="boto boto--fluix" href="<?= e(url('/sencera')) ?>">Tota la guia per imprimir</a>
    </div>
  </section>

  <section class="ruta" aria-labelledby="ruta-titol">
    <h2 id="ruta-titol">De zero a la línia d'arribada</h2>
    <ol class="ruta__passos">
      <?php foreach ($passos as $i => [$clau, $titol, $text]): ?>
        <li>
          <a href="<?= e(url('/' . $clau)) ?>">
            <span class="ruta__num"><?= $i + 1 ?></span>
            <strong><?= e($titol) ?></strong>
            <span><?= e($text) ?></span>
          </a>
        </li>
      <?php endforeach; ?>
    </ol>
  </section>

  <?php foreach ($grups as $grup => $llista): ?>
    <section class="grup" aria-labelledby="grup-<?= e(\Cros\Platform\Guide::anchor($grup)) ?>">
      <h2 id="grup-<?= e(\Cros\Platform\Guide::anchor($grup)) ?>"><?= e($grup) ?></h2>
      <div class="targetes">
        <?php foreach ($llista as $clau => $capitol): ?>
          <a class="targeta" href="<?= e(url('/' . $clau)) ?>">
            <strong><?= e($capitol['title']) ?></strong>
            <span><?= e($capitol['summary']) ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endforeach; ?>

  <section class="ajuda-final">
    <h2>No trobeu el que busqueu?</h2>
    <p>
      Feu servir el cercador de dalt de tot, o escriviu-nos des de l'apartat <strong>Suport</strong>
      del panell del vostre web: hi contestem per correu i allà mateix.
      Si encara no teniu web, des de la pàgina de <a href="https://<?= e($domain) ?>/contacte">contacte</a>.
    </p>
  </section>
</div>
