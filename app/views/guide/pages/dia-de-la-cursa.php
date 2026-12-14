<?php /** @var callable $fig @var callable $link */ ?>
<p>
  El dia de la cursa tot es fa des del panell, amb el mòbil, una tauleta o un portàtil: inscriure qui arriba a última
  hora, corregir dades, donar de baixa qui no corre, apuntar les arribades i publicar els resultats. Amb una mica de
  preparació la setmana abans, el matí va sol.
</p>

<h2>La setmana abans</h2>
<ul class="llista-ok">
  <li><strong>Tanqueu les inscripcions en línia</strong> quan toqui: amb la <strong>data de tancament</strong> de
    <span class="cami">Configuració → Inscripcions</span>, o desactivant el formulari. Deixeu clar al web si es podrà fer inscripció el mateix dia.</li>
  <li>Envieu el <strong>correu de recordatori</strong> amb l'horari i el lloc (<?= $link('correus', 'Correus als inscrits') ?>).</li>
  <li><strong>Imprimiu els dorsals</strong>, per categories, i també uns quants de <strong>reserva en blanc</strong> per a les inscripcions del dia (<?= $link('dorsals', 'Dorsals') ?>).</li>
  <li>Imprimiu les <strong>llistes de participants</strong> per a la taula de recollida de dorsals (<?= $link('llistats', 'Imprimir llistats') ?>).</li>
  <li>Doneu un <strong>usuari Editor</strong> a cada voluntari que apuntarà arribades o validarà tiquets, i que hi entri un cop per provar-ho (<?= $link('el-panell', 'Treballar en equip', 'treballar-en-equip-mes-usuaris') ?>).</li>
  <li>Feu una <strong>prova d'arribades</strong>: apunteu-ne dues o tres de mentida i esborreu-les després (<?= $link('arribades', 'Arribades a meta') ?>).</li>
</ul>

<h2>El matí de la cursa: què cal portar</h2>
<ul>
  <li>Un mòbil o una tauleta <strong>carregats</strong> per a la línia d'arribada, amb el panell obert, i una bateria externa.</li>
  <li><strong>Connexió a internet</strong>: les dades del mòbil van bé. Si a la zona hi ha poca cobertura, mireu-ho abans; si cal, compartiu la connexió d'un altre mòbil.</li>
  <li>Les llistes impreses i els dorsals per categories.</li>
  <li>Un full i un bolígraf a meta, per si de cas: si es talla la connexió, s'apunten els dorsals en ordre i es passen al panell després.</li>
</ul>

<h2>Inscripcions a la taula</h2>
<p>Per inscriure algú que arriba el mateix dia:</p>
<ol class="passos">
  <li>A <span class="cami">Participants → Inscripcions</span>, premeu <strong>Afegir</strong>.</li>
  <li>Ompliu el <strong>nom</strong> i els <strong>cognoms</strong>, l'<strong>any de naixement</strong> i el <strong>gènere</strong>. Si deixeu la
    categoria a «Segons l'any de naixement», el panell la posa sola en desar. Si podeu, apunteu també el correu de contacte, que així rebrà els resultats.</li>
  <li><strong>Número de dorsal</strong>: el formulari diu quin tocarà. Si li doneu un dorsal ja imprès (de reserva o de material), escriviu-hi el seu número.</li>
  <li>Deseu. Si el dorsal s'ha d'imprimir, obriu la inscripció i premeu el botó del dorsal per treure'l en PDF.</li>
</ol>
<?= $fig('inscripcio-nova.webp', 'El formulari per afegir una inscripció des del panell, amb el número de dorsal que tocarà', 'Una inscripció nova des del panell.') ?>
<div class="consell">
  <strong>Amb molta gent a la taula</strong>
  Poden fer inscripcions dues o tres persones alhora, cadascuna amb el seu usuari: el sistema no repeteix mai un número de dorsal.
</div>

<h2>Recollida de dorsals</h2>
<p>
  Si els dorsals els repartiu vosaltres, feu servir les llistes per categories que heu imprès i marqueu-hi qui l'ha recollit. Per trobar
  algú de pressa, el <strong>cercador</strong> de la llista d'inscripcions troba per nom, correu o escola, i el panell funciona bé al mòbil.
</p>

<h2>Canvis d'última hora</h2>
<ul>
  <li><strong>S'ha equivocat d'any o de categoria</strong>: obriu la inscripció i canvieu l'any o la categoria directament.</li>
  <li><strong>Un dorsal canviat</strong> (n'ha agafat un altre, se li ha fet malbé): obriu la inscripció i escriviu-hi el número nou. Si ja és d'algú, el panell avisa.</li>
  <li><strong>No correrà</strong>: poseu l'estat a <strong>Anul·lada</strong>. El seu dorsal queda reservat i, si algú el passa per meta, el panell avisa.</li>
  <li><strong>Al final sí que corre</strong>: torneu l'estat a <strong>Confirmada</strong>.</li>
</ul>
<p class="nota">
  Si canvieu la categoria d'algú que ja ha arribat a meta, reviseu la classificació d'aquella categoria a
  <span class="cami">Participants → Resultats</span> i, si cal, esborreu-ne l'arribada i torneu-la a apuntar.
</p>

<h2>Esmorzar i begudes</h2>
<p>Si teniu punt de recàrrega, la venda a la taula i la validació dels tiquets amb el mòbil s'expliquen a <?= $link('punt-de-recarrega', 'Punt de recàrrega i tiquets') ?>.</p>
