<?php
/**
 * Un capítol de la guia.
 *
 * @var string $slug
 * @var array{title:string,group:string,summary:string} $chapter
 * @var array<string,array{title:string,group:string,summary:string}> $chapters
 * @var string $body
 * @var string|null $previous
 * @var string|null $next
 */
$apartats = \Cros\Platform\Guide::sections($body);
?>
<div class="capitol">
  <article class="article">
    <p class="article__grup"><?= e($chapter['group']) ?></p>
    <h1><?= e($chapter['title']) ?></h1>
    <p class="article__entrada"><?= e($chapter['summary']) ?></p>

    <?php if (count($apartats) > 2): ?>
      <details class="index-mobil">
        <summary>En aquesta pàgina</summary>
        <ul>
          <?php foreach ($apartats as $apartat): ?>
            <li><a href="#<?= e($apartat['id']) ?>"><?= e($apartat['title']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </details>
    <?php endif; ?>

    <div class="text">
      <?= $body ?>
    </div>

    <nav class="segueix" aria-label="Capítol anterior i següent">
      <?php if ($previous !== null): ?>
        <a class="segueix__enllac" href="<?= e(url('/' . $previous)) ?>" rel="prev">
          <span>← Anterior</span><strong><?= e($chapters[$previous]['title']) ?></strong>
        </a>
      <?php else: ?><span></span><?php endif; ?>
      <?php if ($next !== null): ?>
        <a class="segueix__enllac segueix__enllac--seguent" href="<?= e(url('/' . $next)) ?>" rel="next">
          <span>Següent →</span><strong><?= e($chapters[$next]['title']) ?></strong>
        </a>
      <?php endif; ?>
    </nav>
  </article>

  <?php if (count($apartats) > 1): ?>
    <aside class="index-pagina" aria-label="En aquesta pàgina">
      <p>En aquesta pàgina</p>
      <ul>
        <?php foreach ($apartats as $apartat): ?>
          <li><a href="#<?= e($apartat['id']) ?>"><?= e($apartat['title']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </aside>
  <?php endif; ?>
</div>
