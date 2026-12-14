<?php /** @var string $domain @var string $brand @var string $example @var string $home @var callable $fig @var callable $link */ ?>
<p>
  A <?= e($brand) ?> el web de la vostra cursa es crea en un minut, des de la portada de
  <a href="<?= e($home) ?>"><?= e($domain) ?></a>. No cal pagar res per començar: el web neix
  <strong>amagat</strong>, només el veieu vosaltres, i el podeu preparar amb calma. Només el
  dia que el vulgueu obrir al públic hi ha un pagament únic d'activació.
</p>

<h2>Omplir el formulari</h2>
<p>A la portada de <?= e($domain) ?>, baixeu fins a <strong>Crea el web de la teva cursa</strong> i ompliu:</p>
<?= $fig('alta-formulari.webp', 'El formulari per crear el web, amb el nom, l\'adreça, qui organitza i les dades de contacte', 'El formulari d\'alta, a la portada de ' . e($domain) . '.') ?>
<table>
  <thead><tr><th>Camp</th><th>Què hi poseu</th></tr></thead>
  <tbody>
    <tr><td><strong>Com es diu</strong></td><td>El nom de la cursa tal com voleu que surti al web. Es pot canviar després.</td></tr>
    <tr><td><strong>Població</strong></td><td>On es fa. Surt al web i al llistat de curses de <?= e($domain) ?>.</td></tr>
    <tr><td><strong>L'adreça que voleu</strong></td><td>
      La primera part de l'adreça del web: si hi escriviu <code>cros-de-la-granada</code>, el web serà
      <code><?= e($example) ?></code>. Lletres, xifres i guions. Mentre l'escriviu us diem si està lliure;
      si la deixeu buida, en fem una a partir del nom. Si hi ha més d'un domini per triar, el trieu al costat.
    </td></tr>
    <tr><td><strong>Qui organitza la prova</strong></td><td>
      Si sou una persona, una entitat (associació, AFA, club) o una empresa o administració. Serveix per
      fer bé la factura de l'activació. Es pot canviar més endavant.
    </td></tr>
    <tr><td><strong>Nom i cognoms</strong> i <strong>correu electrònic</strong></td><td>
      De la persona que administrarà el web. <strong>El correu ha de ser real</strong>: hi enviem el botó per entrar al panell.
    </td></tr>
    <tr><td><strong>Data prevista</strong></td><td>La data de la cursa, si ja la sabeu. Si no, deixeu-la en blanc.</td></tr>
  </tbody>
</table>
<p>Accepteu les condicions del servei i premeu <strong>Crear el web</strong>. En pocs segons el web ja existeix.</p>

<h2>Confirmar el correu i entrar per primera vegada</h2>
<?= $fig('alta-feta.webp', 'La pàgina «Ja teniu el vostre web», que demana mirar el correu', 'Després de crear-lo: ara toca mirar el correu.') ?>
<ol class="passos">
  <li>Obriu el correu que us hem enviat, amb l'assumpte del vostre web, i premeu
    <strong>Accedeix al teu Panell d'Administració</strong>. Aquest botó confirma que l'adreça és vostra.</li>
  <li>Entrareu directament al <strong>panell</strong> del vostre web, que és a
    <code><?= e($example) ?>/admin</code>. Apunteu-vos aquesta adreça: és on entrareu sempre.</li>
  <li>El panell us demanarà que us poseu una <strong>contrasenya</strong>. A partir d'aquí entrareu amb el
    correu i aquesta contrasenya.</li>
</ol>
<div class="nota">
  <strong>No us arriba el correu?</strong>
  Mireu la carpeta de correu brossa o de «Promocions». Si al cap d'uns minuts no hi és, a la mateixa pàgina
  on heu creat el web hi ha el botó <strong>No m'ha arribat: torneu-me'l a enviar</strong>. El botó del correu
  només serveix una vegada i caduca: si ja l'heu fet servir, entreu amb la contrasenya.
</div>

<h2>Què hi trobareu en entrar</h2>
<p>
  El web neix <strong>buit i amagat</strong>: hi ha el nom, la població i la data que heu posat, i l'avís
  «Aviat publicarem el web» per a qui hi arribi. No hi ha cap dada d'una altra cursa: tot el que hi
  surti ho haureu posat vosaltres.
</p>
<p>Mentre el web està amagat:</p>
<ul>
  <li><strong>Vosaltres el veieu sencer</strong> sempre que tingueu la sessió del panell oberta, com el veurà la gent el dia que el publiqueu.</li>
  <li>Qualsevol altra persona només veu l'avís, amb la data i el compte enrere.</li>
  <li>Google no l'indexa.</li>
  <li>Podeu preparar-ho tot (categories, recorreguts, dorsals, textos) i fer proves sense que ningú ho vegi.</li>
</ul>

<h2>L'ordre recomanat per preparar-lo</h2>
<ol class="passos">
  <li><?= $link('dades-i-aparenca', 'Les dades de la cursa i l\'aparença') ?>: data, hora, lloc, mapa, logotip i colors.</li>
  <li><?= $link('categories', 'Les categories') ?> i <?= $link('continguts', 'els recorreguts') ?>.</li>
  <li><?= $link('inscripcions', 'Les inscripcions') ?>: obertes en línia, o només informació.</li>
  <li><?= $link('dorsals', 'El disseny dels dorsals') ?>.</li>
  <li>Els textos de la portada, el reglament, els patrocinadors… i <?= $link('publicar', 'publicar-lo') ?>.</li>
</ol>
<div class="consell">
  <strong>Consell</strong>
  Quan falten menys de 45 dies per a la cursa, el <strong>Tauler</strong> del panell us fa un repàs del que
  encara no està a punt. És una bona llista de comprovació.
</div>
