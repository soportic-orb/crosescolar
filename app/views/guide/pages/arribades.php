<?php /** @var callable $fig @var callable $link */ ?>
<p>
  A la línia d'arribada, una persona apunta els <strong>dorsals</strong> a mesura que arriben. No cal cronòmetre:
  el panell posa cada participant a la seva <strong>categoria</strong> i li dona la <strong>posició</strong> per ordre
  d'arribada. Quan s'acaba, la classificació ja està feta.
</p>

<h2>Preparar-ho</h2>
<ol class="passos">
  <li>Obriu el panell al mòbil o a la tauleta i aneu a <span class="cami">Participants → Resultats</span>.</li>
  <li>Comproveu que no hi hagi arribades de proves. Si n'hi ha, esborreu-les (vegeu més avall).</li>
  <li>Poseu-vos on vegeu bé els dorsals quan creuen la línia. Si arriben molts de cop, aneu en parella: un diu els números en veu alta i l'altre els escriu.</li>
</ol>

<h2>Apuntar les arribades</h2>
<?= $fig('arribades.webp', 'La pantalla de resultats amb el camp per escriure el dorsal i les últimes arribades', 'Participants → Resultats, al mòbil: escriviu el dorsal i premeu Retorn.', true) ?>
<ol class="passos">
  <li>Escriviu el <strong>número de dorsal</strong> i premeu <kbd>Retorn</kbd> (o el botó). Amb el teclat numèric del mòbil va de pressa.</li>
  <li>Surt el nom, la categoria i la posició que ha fet. El camp queda buit per al següent.</li>
  <li>Just a sota (a la dreta, en una pantalla gran) hi teniu les <strong>últimes arribades</strong>, per comprovar que va bé.</li>
</ol>
<p>Si un dorsal dona un avís, el panell us diu què passa:</p>
<table>
  <thead><tr><th>Avís</th><th>Què vol dir</th><th>Què cal fer</th></tr></thead>
  <tbody>
    <tr><td>«No hi ha cap participant amb el dorsal…»</td><td>Aquest número no és de ningú.</td><td>Mireu bé el número. Si és d'algú inscrit a la taula sense dorsal, afegiu-li a la seva inscripció i torneu-lo a apuntar.</td></tr>
    <tr><td>«…està anul·lat»</td><td>La inscripció es va donar de baixa.</td><td>Si al final ha corregut, torneu-la a <strong>Confirmada</strong> i apunteu-lo.</td></tr>
    <tr><td>«…ja constava a meta en la posició…»</td><td>Ja s'havia apuntat.</td><td>No cal fer res: no es compta dues vegades.</td></tr>
  </tbody>
</table>

<h2>Corregir errors</h2>
<ul>
  <li><strong>Un número equivocat</strong>: a la llista, esborreu aquella arribada. Les posicions de la categoria es recalculen soles.</li>
  <li><strong>L'ordre no és bo</strong> (dos van arribar a l'inrevés): a la classificació, feu servir les <strong>fletxes</strong> per pujar o baixar
    el participant. Les posicions es recalculen.</li>
  <li><strong>Algú s'ha quedat sense apuntar</strong>: apunteu-lo quan us n'adoneu i després pugeu-lo amb les fletxes fins on li tocava.</li>
</ul>
<div class="consell">
  <strong>Si es talla la connexió</strong>
  Continueu apuntant els dorsals en un paper, en ordre. Quan torni la connexió, escriviu-los al panell en el mateix ordre: les posicions
  sortiran bé. Si ho apunten dues persones des de dos mòbils, que ho faci una sola: l'ordre és el d'arribada al panell.
</div>

<h2>Diverses curses alhora</h2>
<p>
  Cada participant va a la classificació de la seva categoria, de manera que si surten diverses categories alhora no cal separar res:
  apunteu tots els dorsals tal com arriben. El selector <strong>Veure</strong> filtra la pantalla per una categoria si en voleu mirar només una.
</p>
<p>Quan ja s'han apuntat tots, passeu a <?= $link('resultats', 'Resultats i classificacions') ?>.</p>
