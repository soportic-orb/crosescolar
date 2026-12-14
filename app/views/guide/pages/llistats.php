<?php /** @var callable $fig @var callable $link */ ?>
<p>
  Tot el que es pot imprimir surt en <strong>PDF</strong> (a punt per a la impressora) o en <strong>CSV</strong> (un full de
  càlcul que s'obre amb Excel, LibreOffice o Google Sheets). Aquest és el resum de què es pot treure i d'on.
</p>
<table>
  <thead><tr><th>Què</th><th>On</th><th>Format</th></tr></thead>
  <tbody>
    <tr><td>Tots els dorsals, o els d'una categoria</td><td><span class="cami">Inscripcions → Dorsals en PDF</span></td><td>PDF</td></tr>
    <tr><td>Un dorsal sol</td><td>La fitxa de la inscripció</td><td>PDF</td></tr>
    <tr><td>La llista de participants</td><td><span class="cami">Inscripcions → CSV</span></td><td>Full de càlcul</td></tr>
    <tr><td>La classificació de totes les categories</td><td><span class="cami">Resultats → Imprimir → Totes les categories</span></td><td>PDF</td></tr>
    <tr><td>La classificació d'una categoria</td><td><span class="cami">Resultats → Imprimir</span>, o <strong>PDF d'aquesta categoria</strong></td><td>PDF</td></tr>
    <tr><td>Tothom per ordre d'arribada</td><td><span class="cami">Resultats → PDF per ordre d'arribada</span></td><td>PDF</td></tr>
    <tr><td>Els resultats, amb totes les dades</td><td><span class="cami">Resultats → CSV</span></td><td>Full de càlcul</td></tr>
    <tr><td>Les comandes del punt de recàrrega</td><td><span class="cami">Comandes → CSV</span></td><td>Full de càlcul</td></tr>
    <tr><td>Rebuts i factures</td><td><span class="cami">Cobraments → Rebuts i factures</span></td><td>PDF</td></tr>
    <tr><td>Tot el web (llistes, configuració i fitxers)</td><td><span class="cami">Sistema → Les meves dades</span></td><td>ZIP</td></tr>
  </tbody>
</table>

<h2>Dorsals</h2>
<p>
  A <span class="cami">Participants → Inscripcions</span>, trieu una <strong>categoria</strong> al filtre i premeu <strong>Dorsals en PDF</strong>:
  surten tots els d'aquella categoria, un per full o dos per full si ho teniu activat. Sense filtre, surten tots. Les inscripcions anul·lades
  no hi surten. Com es dissenyen, a <?= $link('dorsals', 'Dorsals') ?>.
</p>

<h2>Llistes de participants</h2>
<p>
  El botó <strong>CSV</strong> de la llista d'inscripcions descarrega totes les inscripcions amb el dorsal, el nom, l'any, el gènere, la
  categoria, l'escola, el contacte, l'estat i els consentiments. Per fer-ne llistes per imprimir (per exemple, una per categoria per a la
  taula de recollida de dorsals):
</p>
<ol class="passos">
  <li>Obriu el fitxer amb Excel, LibreOffice Calc o Google Sheets. S'obre directament, amb els accents bé.</li>
  <li>Amagueu o esborreu les columnes que no calen (correu, telèfon, consentiments…).</li>
  <li>Activeu el <strong>filtre</strong> de la primera fila i ordeneu per <strong>Categoria</strong> i després per <strong>Cognoms</strong>
    (o pel <strong>Dorsal</strong>).</li>
  <li>Filtreu per una categoria i imprimiu-la; repetiu-ho per a cada categoria. Afegiu-hi una columna buida per marcar qui ha recollit el dorsal.</li>
</ol>
<div class="compte">
  <strong>Dades personals</strong>
  La llista porta correus i telèfons de les famílies. Imprimiu només les columnes que calen i no la deixeu oblidada a la taula.
</div>

<h2>Classificacions</h2>
<p>A <span class="cami">Participants → Resultats</span>, a la barra de la classificació:</p>
<ul>
  <li><strong>Imprimir</strong>: trieu una categoria o totes i premeu <strong>PDF</strong>. Cada categoria surt amb el nom ben gran a dalt,
    els anys de naixement i el gènere, i quanta gent hi ha classificada. El nom del fitxer també diu quina és, per no confondre-les.</li>
  <li><strong>PDF d'aquesta categoria</strong>, al costat del títol de cada categoria.</li>
  <li><strong>PDF per ordre d'arribada</strong>: tothom, del primer a l'últim a creuar la meta.</li>
  <li><strong>CSV</strong>: totes les dades, per treballar-les en un full de càlcul.</li>
</ul>
<p>
  Si a <span class="cami">Configuració → Resultats</span> ho activeu, els PDF porten al peu els <strong>logotips dels patrocinadors</strong>
  (els que tinguin logotip en PNG o JPEG).
</p>
<div class="consell">
  <strong>Per al lliurament de premis</strong>
  Imprimiu cada categoria per separat: al full hi ha el nom de la categoria ben visible, les medalles i el premi local marcat.
  Qui llegeix els noms al micròfon només ha d'anar passant fulls.
</div>

<h2>Imprimir des del mòbil</h2>
<p>
  Els PDF s'obren al navegador. Des del mòbil els podeu compartir per correu o WhatsApp a qui tingui la impressora, o desar-los i
  imprimir-los més tard. Des de l'ordinador, feu <strong>Imprimir</strong> al visor de PDF i comproveu que la mida del paper sigui A4 i
  l'escala, «mida real» o 100%, perquè els dorsals surtin a la mida bona.
</p>
