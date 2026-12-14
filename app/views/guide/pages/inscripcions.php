<?php /** @var callable $fig @var callable $link */ ?>
<p>
  Les inscripcions es poden fer en línia, des del web, o fer-les vosaltres (en paper, a l'escola, amb un altre servei)
  i fer servir el web només per informar. Tant en un cas com en l'altre, al panell hi teniu la llista de participants,
  amb el seu dorsal, que és la que farà servir tot el dia de la cursa.
</p>

<h2>Obrir les inscripcions en línia</h2>
<p>A <span class="cami">Configuració → Inscripcions</span>:</p>
<ul>
  <li><strong>Formulari d'inscripció en línia actiu</strong>: amb aquesta opció, la pàgina d'inscripció mostra el formulari
    i les inscripcions arriben soles al panell. Sense, la pàgina mostra només el <strong>text informatiu</strong> que hi escriviu,
    amb un botó opcional (per exemple, cap a un PDF amb el full d'inscripció o cap a un formulari d'un altre servei).</li>
  <li><strong>Data de tancament del formulari</strong>: a partir d'aquell dia el formulari es tanca sol. Deixeu-la buida per tancar-lo a mà.</li>
  <li>El <strong>títol</strong>, la <strong>introducció</strong> i el <strong>requadre de recordatoris</strong> («Recorda») que hi ha al costat del formulari.</li>
  <li>El <strong>text de confirmació</strong> que es veu en acabar d'inscriure's (amb confeti, si el deixeu activat).</li>
  <li><strong>Avisar per correu de cada inscripció</strong>: us arriba una còpia a l'adreça d'avisos (a <span class="cami">Configuració → Correu electrònic</span>).</li>
  <li>Els textos dels <strong>consentiments</strong> de dades i d'imatge.</li>
</ul>
<?= $fig('web-inscripcio.webp', 'El formulari d\'inscripció del web públic, amb el requadre «Recorda» al costat', 'La pàgina d\'inscripció, tal com la veuen les famílies.') ?>

<h2>Què passa quan algú s'inscriu</h2>
<ol class="passos">
  <li>Omple el formulari: nom i cognoms, any de naixement, gènere, escola o club, persona de contacte, correu i telèfon.
    La <strong>categoria</strong> s'assigna sola a partir de l'any de naixement.</li>
  <li>Rep un <strong>número de dorsal</strong> (001, 002, 003…) i un <strong>correu de confirmació</strong> amb totes les dades
    i, si ho permeteu, l'enllaç per descarregar el dorsal en PDF.</li>
  <li>La inscripció apareix a <span class="cami">Participants → Inscripcions</span> del panell.</li>
</ol>
<p>Si la inscripció es paga, el procés és el mateix, però no queda confirmada fins que s'ha cobrat: vegeu <?= $link('cobraments', 'Cobrar inscripcions') ?>.</p>

<h2>«Les meves inscripcions»: les famílies es corregeixen soles</h2>
<p>
  Al web hi ha l'apartat <strong>Les meves inscripcions</strong>. Qui s'ha inscrit hi escriu el seu correu, rep un
  <strong>codi de sis xifres</strong> i hi veu tots els participants que ha inscrit amb aquella adreça. De cadascun pot:
</p>
<ul>
  <li>corregir el nom, l'any de naixement (la categoria es torna a calcular sola), el gènere, l'escola, el contacte i les observacions;</li>
  <li>descarregar-ne el dorsal;</li>
  <li><strong>anul·lar la inscripció</strong> si finalment no corre (us arriba un avís per correu).</li>
</ul>
<p>
  No poden canviar el correu de contacte ni el número de dorsal: això ho feu vosaltres. Si preferiu que ningú no toqui
  les seves dades, desactiveu <strong>«Les meves inscripcions» actiu</strong> a <span class="cami">Configuració → Inscripcions</span>.
</p>
<div class="consell">
  <strong>Us estalvia feina</strong>
  La majoria de correus del tipus «m'he equivocat d'any» o «no podrà venir» se'ls resolen ells mateixos. Digueu-ho al
  text de confirmació i al requadre «Recorda».
</div>

<h2>La llista d'inscripcions</h2>
<p><span class="cami">Participants → Inscripcions</span> és la llista de tothom qui s'ha inscrit:</p>
<?= $fig('inscripcions-llista.webp', 'La llista d\'inscripcions amb el dorsal, el participant, l\'any, la categoria i l\'escola', 'La llista d\'inscripcions, amb el cercador i els filtres.') ?>
<ul>
  <li>El <strong>cercador</strong> troba per nom, correu o escola.</li>
  <li>Els filtres per <strong>categoria</strong> i per <strong>estat</strong> (sense les anul·lades, totes, només les anul·lades).</li>
  <li>Cada fila s'obre per veure-la i corregir-la, i porta el botó per descarregar-ne el dorsal.</li>
  <li><strong>Afegir</strong> crea una inscripció a mà (vegeu <?= $link('dia-de-la-cursa', 'el dia de la cursa', 'inscripcions-a-la-taula') ?>).</li>
  <li><strong>CSV</strong> descarrega totes les inscripcions en un full de càlcul (s'obre amb Excel o LibreOffice).</li>
  <li><strong>Dorsals en PDF</strong> i <strong>Assignar dorsals</strong>: vegeu <?= $link('dorsals', 'Dorsals') ?>.</li>
</ul>

<h3>Anul·lar no és el mateix que esborrar</h3>
<table>
  <thead><tr><th></th><th>Anul·lar</th><th>Esborrar</th></tr></thead>
  <tbody>
    <tr><td>Com es fa</td><td>A la fitxa, <strong>Estat → Anul·lada</strong> (o la família des de «Les meves inscripcions»).</td><td>Botó <strong>Esborrar</strong> de la fitxa.</td></tr>
    <tr><td>La inscripció</td><td>Es queda al panell, amb la data de la baixa.</td><td>Desapareix del tot.</td></tr>
    <tr><td>El número de dorsal</td><td>Queda reservat: no es dona mai a ningú més.</td><td>Queda lliure i el pot rebre algú altre.</td></tr>
    <tr><td>Dorsals, correus i totals</td><td>No surt als dorsals per imprimir ni rep correus, i no compta als totals.</td><td>—</td></tr>
    <tr><td>A meta</td><td>Si passa per meta, el panell avisa que està anul·lada.</td><td>El dorsal no és de ningú.</td></tr>
  </tbody>
</table>
<p>
  Per recuperar una inscripció anul·lada, obriu-la, poseu l'estat a <strong>Confirmada</strong> i deseu: torna a ser normal
  amb el mateix dorsal. Feu servir <strong>Esborrar</strong> només per a proves o inscripcions repetides.
</p>
