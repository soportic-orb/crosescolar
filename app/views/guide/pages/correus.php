<?php /** @var callable $fig @var callable $link */ ?>
<p>
  Des de <span class="cami">Participants → Enviaments</span> escriviu a tothom qui s'ha inscrit: el recordatori de la
  setmana abans, un canvi d'horari, l'avís que ja hi ha els resultats… Cada família rep un sol correu amb els noms i els
  dorsals dels seus participants.
</p>

<h2>Fer un enviament</h2>
<ol class="passos">
  <li><strong>Nou enviament</strong>. Poseu-hi el <strong>tema</strong> (el que es llegeix a la safata d'entrada) i escriviu el
    <strong>cos</strong> amb l'editor: negreta, títols, llistes i enllaços.</li>
  <li>Trieu els <strong>destinataris</strong>: totes les persones inscrites, només algunes categories, o unes adreces escrites a mà
    (per al voluntariat, per exemple). També si hi entren només les inscripcions confirmades o també les pendents. Les anul·lades
    no reben mai res.</li>
  <li><strong>Reviseu-lo</strong>: la <strong>vista prèvia</strong> el mostra amb les dades d'una família real, i
    <strong>Enviar-ne una prova</strong> us l'envia a vosaltres.</li>
  <li><strong>Preparar l'enviament</strong> fixa la llista de destinataris. A partir d'aquí el correu ja no es pot canviar, però encara no ha sortit res.</li>
  <li><strong>Enviar ara</strong>. Els correus surten per tandes, amb una barra de progrés. Si es talla (tanqueu el navegador, cau la
    connexió), torneu-hi i continueu: <strong>no es repeteix cap correu</strong>.</li>
</ol>
<?= $fig('enviament-nou.webp', 'El formulari d\'un enviament nou amb el tema, el cos i els destinataris', 'Un enviament nou.') ?>

<h2>Personalitzar el correu</h2>
<p>Al cos del correu hi podeu escriure aquests marcadors, que s'omplen per a cada família:</p>
<table>
  <thead><tr><th>Marcador</th><th>Què hi posa</th></tr></thead>
  <tbody>
    <tr><td><code>{{tutor}}</code></td><td>El nom de la persona de contacte.</td></tr>
    <tr><td><code>{{participants}}</code></td><td>Els noms dels seus participants.</td></tr>
    <tr><td><code>{{dorsals}}</code></td><td>Els seus números de dorsal.</td></tr>
    <tr><td><code>{{cursa}}</code></td><td>El nom de la cursa.</td></tr>
    <tr><td><code>{{data}}</code></td><td>La data de la cursa.</td></tr>
  </tbody>
</table>
<p>Per exemple: «Hola, {{tutor}}! Us recordem que {{participants}} (dorsal {{dorsals}}) corre aquest diumenge.»</p>

<h2>Els que s'inscriuen després</h2>
<p>
  Quan un enviament s'ha acabat, el botó <strong>Enviar-lo a les inscripcions noves</strong> l'envia només a qui s'ha inscrit
  després, sense repetir-lo a ningú. Va bé per al correu d'informació pràctica, que haurien de rebre tots.
</p>

<h2>D'on surten i on arriben les respostes</h2>
<p>
  Els correus surten pel servidor de correu de <?= e($brand) ?>, preparat perquè arribin bé i no vagin a parar al correu brossa.
  El remitent és el <strong>nom del vostre web</strong>. A <span class="cami">Configuració → Correu electrònic</span> hi decidiu:
</p>
<ul>
  <li><strong>Respondre a</strong>: on arriben les respostes de les famílies (si el deixeu buit, al correu de contacte).</li>
  <li><strong>Avisos a l'organització</strong>: l'adreça que rep una còpia de cada inscripció i comanda.</li>
</ul>
<div class="consell">
  <strong>Abans del primer enviament de debò</strong>
  Envieu-vos-en una prova i mireu-la al mòbil. Si n'heu d'enviar molts, sortiran a poc a poc: el servidor en limita quants
  surten per hora perquè no es prenguin per correu brossa. No cal fer res: l'enviament continua sol.
</div>
