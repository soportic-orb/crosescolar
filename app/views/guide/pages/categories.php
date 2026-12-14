<?php /** @var callable $fig @var callable $link */ ?>
<p>
  Les categories són el cor de la cursa: decideixen a quina sortida va cadascú, quin recorregut fa, com surt al
  dorsal i a quina classificació entra. En inscriure's, a cada participant se li assigna la categoria sola, a partir de
  l'<strong>any de naixement</strong> i, si cal, del <strong>gènere</strong>.
</p>

<h2>Crear una categoria</h2>
<p>A <span class="cami">Continguts → Categories → Afegir</span>:</p>
<?= $fig('categoria-editar.webp', 'El formulari d\'una categoria amb els anys de naixement, l\'hora de sortida i els recorreguts', 'Una categoria, amb els seus recorreguts i les medalles.') ?>
<table>
  <thead><tr><th>Camp</th><th>Què hi poseu</th></tr></thead>
  <tbody>
    <tr><td><strong>Nom</strong> i <strong>codi</strong></td><td>«Aleví», «Infantil»… El codi és una abreviatura curta (ALE, INF).</td></tr>
    <tr><td><strong>Any de naixement (des de / fins a)</strong></td><td>
      Els anys que hi entren. Si és d'un sol any, poseu el mateix als dos camps: sortirà «2020» i no «2020–2020».</td></tr>
    <tr><td><strong>Gènere</strong></td><td>Mixta, masculina o femenina. Si feu classificacions separades, feu dues categories amb els mateixos anys.</td></tr>
    <tr><td><strong>Hora de sortida</strong></td><td>Surt al web i al llistat de categories.</td></tr>
    <tr><td><strong>Distància</strong></td><td>Si la deixeu en blanc, el web la calcula a partir dels recorreguts i les voltes.</td></tr>
    <tr><td><strong>Premis de la categoria</strong> i <strong>observacions</strong></td><td>Text lliure que surt al web.</td></tr>
  </tbody>
</table>
<div class="consell">
  <strong>Consell</strong>
  Comproveu que <strong>cap any de naixement quedi sense categoria</strong> i que no n'hi hagi cap a dues categories del
  mateix gènere. Si algú s'inscriu amb un any que no és de cap categoria, la inscripció queda sense categoria i l'haureu
  d'assignar a mà.
</div>

<h2>Recorreguts i voltes</h2>
<p>
  Una categoria pot fer més d'un recorregut, per exemple <strong>1 volta al circuit A i 2 voltes al circuit B</strong>.
  A l'apartat <strong>Recorreguts i voltes</strong> de la categoria:
</p>
<ol class="passos">
  <li>Premeu <strong>+ Afegir un recorregut</strong> i trieu-lo (els recorreguts es creen abans, a <?= $link('continguts', 'Continguts → Recorreguts') ?>).</li>
  <li>Poseu-hi les <strong>voltes</strong>.</li>
  <li>Ordeneu-los amb les fletxes <strong>↑ ↓</strong>: la primera fila és el primer tram. El botó <strong>×</strong> el treu.</li>
</ol>
<p>Al web, cada categoria diu «1 volta a Circuit mitjà + 2 voltes a Circuit llarg», i cada recorregut enllaça amb la seva fitxa.</p>

<h2>Medalles i premiats</h2>
<p>
  Les medalles es decideixen <strong>a cada categoria</strong>. Amb <strong>Marcar els guanyadors amb medalla</strong>
  activat, poseu a <strong>Participants premiats</strong> quants en reben premi (els tres primers, els cinc primers…).
  A la classificació, les tres primeres posicions surten amb or, plata i bronze, i les següents premiades en verd.
  Així podeu premiar tres corredors a les categories petites i cinc a les grans, o cap a la cursa de famílies.
</p>

<h2>El premi «Primer local»</h2>
<p>
  Cada categoria pot premiar també el <strong>primer classificat del poble</strong> (o de l'escola del poble).
  S'activa a la categoria amb <strong>Premi «Primer local»</strong>, i el nom del premi i quina escola compta com a local
  es configuren a <span class="cami">Configuració → Categories i premis</span>. El guanyador el marqueu vosaltres a mà
  quan teniu la classificació: ho explica <?= $link('resultats', 'Resultats', 'el-premi-primer-local') ?>.
</p>

<h2>Premis generals i la pàgina de categories</h2>
<p>
  A <span class="cami">Continguts → Premis</span> hi poseu els premis que es mostren a la pàgina de categories (trofeus,
  sorteig, obsequi per a tothom…). El títol, la introducció i les notes finals d'aquesta pàgina són a
  <span class="cami">Configuració → Categories i premis</span>.
</p>
