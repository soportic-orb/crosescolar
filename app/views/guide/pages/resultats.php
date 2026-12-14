<?php /** @var callable $fig @var callable $link */ ?>
<p>
  Quan s'acaba la cursa, a <span class="cami">Participants → Resultats</span> hi teniu la classificació de cada categoria,
  amb les medalles. Abans de penjar-la al web la podeu repassar, marcar el premi local i mirar com quedarà. Després, la
  publiqueu i la podeu imprimir per al lliurament de premis.
</p>

<h2>Repassar la classificació</h2>
<p>
  Les classificacions surten per categories, de la primera a l'última posició. Les posicions premiades porten la medalla segons el que hàgiu
  posat a cada categoria (<?= $link('categories', 'Categories i premis', 'medalles-i-premiats') ?>). Si cal corregir l'ordre, feu servir les
  fletxes; si sobra una arribada, esborreu-la. Les posicions es recalculen soles.
</p>

<h2>El premi «Primer local»</h2>
<p>
  A les categories que el donen, cada fila de la classificació té el botó <strong>Marcar</strong>. Les persones de l'escola o el poble que
  heu configurat porten l'etiqueta <strong>local</strong> perquè les trobeu de seguida. Marqueu la primera que li correspongui: només en pot
  tenir una per categoria (si en marqueu una altra, la primera el perd). El premi surt al costat del nom a la classificació pública, al PDF i al CSV.
</p>

<h2>Mirar-ho abans que ningú</h2>
<p>
  El botó <strong>Vista prèvia</strong> obre la pàgina de resultats tal com la veurà la gent: les classificacions, les medalles i els PDF.
  Només la veieu vosaltres, perquè teniu la sessió oberta; a dalt hi ha una franja que ho recorda, amb un botó per publicar-la des d'allà mateix.
</p>

<h2>Publicar-los</h2>
<p>
  Premeu <strong>Publicar al web</strong>. Els resultats apareixen a la pàgina <strong>Resultats</strong> del web i al seu menú, ordenats per
  categoria. Si cal corregir alguna cosa després, ho feu al panell i el web s'actualitza sol. Amb <strong>Deixar de publicar</strong> els
  amagueu.
</p>
<?= $fig('resultats-web.webp', 'La pàgina pública de resultats amb la classificació per categories i les medalles', 'Els resultats publicats al web.') ?>
<p>A <span class="cami">Configuració → Resultats</span> podeu decidir:</p>
<ul>
  <li>el <strong>títol</strong>, la <strong>introducció</strong> i una <strong>nota final</strong> de la pàgina (per exemple, per agrair el voluntariat);</li>
  <li>si es mostra el <strong>número de dorsal</strong>;</li>
  <li>si la gent pot <strong>descarregar els resultats en PDF</strong>;</li>
  <li>si el PDF porta els <strong>logotips dels patrocinadors</strong> al peu.</li>
</ul>

<h2>Avisar que ja hi són</h2>
<p>
  Feu un enviament a tots els inscrits amb l'enllaç a la pàgina de resultats (<?= $link('correus', 'Correus als inscrits') ?>). És el correu
  que més s'obre de tot l'any.
</p>

<h2>Imprimir les classificacions</h2>
<p>Per al lliurament de premis o per penjar-les al tauler, vegeu <?= $link('llistats', 'Imprimir llistats', 'classificacions') ?>.</p>
