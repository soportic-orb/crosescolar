<?php /** @var string $domain @var callable $fig @var callable $link */ ?>
<p>
  El primer que cal posar són les dades bàsiques de la cursa: surten a la portada, als correus de confirmació,
  als dorsals i als llistats. Després, l'aparença (logotip i colors) i la portada.
</p>

<h2>Dades de la cursa</h2>
<p>A <span class="cami">Configuració → Dades de la cursa</span>:</p>
<?= $fig('config-dades.webp', 'La pantalla «Dades de la cursa» amb el nom, la data, l\'hora i el lloc', 'Configuració → Dades de la cursa.') ?>
<ul>
  <li><strong>Nom del web</strong> i <strong>lema</strong>: el nom surt a tot arreu, també com a remitent dels correus.</li>
  <li><strong>Data de la cursa</strong> i <strong>hora d'inici</strong>: alimenten el compte enrere de la portada i el repàs del tauler.</li>
  <li><strong>Lloc de sortida</strong>, <strong>adreça</strong> i <strong>població</strong>.</li>
  <li><strong>Organitza</strong> i <strong>Amb la col·laboració de</strong>: l'entitat i qui us dona un cop de mà.</li>
  <li><strong>Correu</strong> i <strong>telèfon de contacte</strong>: on la gent us pot escriure. Surten al web i als textos legals.</li>
  <li><strong>Instagram</strong>, <strong>Facebook</strong> i el <strong>grup de WhatsApp</strong>, si en teniu.</li>
</ul>

<h3>El mapa de la sortida</h3>
<p>
  Amb la <strong>latitud</strong> i la <strong>longitud de la sortida</strong>, la portada mostra un mapa amb el
  punt marcat i un botó per obrir-lo al mòbil. La manera més fàcil d'omplir-les:
</p>
<ol class="passos">
  <li>Busqueu el lloc a <a href="https://www.openstreetmap.org" target="_blank" rel="noopener">OpenStreetMap</a> o a Google Maps.</li>
  <li>Copieu l'enllaç de la pàgina (o, a OpenStreetMap, feu clic dret al punt → «Mostra l'adreça» i copieu els dos números).</li>
  <li>Enganxeu-lo a qualsevol dels dos camps: el panell en treu les coordenades i omple tots dos.</li>
</ol>
<p class="nota">
  Si deixeu les coordenades buides, el botó «Obre el mapa» busca l'adreça escrita més amunt. El mapa no es carrega
  fins que el visitant hi fa clic: la pàgina va més ràpida i no es comparteixen dades sense permís.
</p>

<h2>Aparença: logotip, icona i colors</h2>
<p>A <span class="cami">Configuració → Aparença</span>:</p>
<ul>
  <li><strong>Què surt al costat del nom</strong>: una <strong>icona d'esport</strong> (n'hi ha 26: cursa, ciclisme,
    natació, bàsquet, patinatge…) o el <strong>vostre logotip</strong>. No cal dissenyar res: amb la icona ja queda bé.</li>
  <li><strong>Icona del navegador</strong>: la petita imatge de la pestanya. Si no en poseu, se'n fa servir una de genèrica.</li>
  <li><strong>Color principal</strong>, <strong>secundari</strong> i <strong>d'accent</strong>: els de la vostra entitat. Trieu-los
    amb el selector i comproveu que el text blanc es llegeixi bé a sobre del color principal.</li>
  <li><strong>Text del peu</strong> de totes les pàgines.</li>
</ul>
<?= $fig('config-aparenca.webp', 'La pantalla d\'aparença amb el mosaic d\'icones d\'esport i els colors', 'Configuració → Aparença: la icona i els colors.') ?>

<h2>La portada del web</h2>
<p>A <span class="cami">Configuració → Portada</span> hi ha tot el que es veu en obrir el web:</p>
<ul>
  <li>La <strong>imatge del banner</strong>: una foto horitzontal, de 1920×1080 píxels si pot ser. Una foto de l'edició anterior és ideal.</li>
  <li>L'<strong>etiqueta superior</strong>, el <strong>títol</strong> i el <strong>subtítol</strong> del banner.</li>
  <li>Dos <strong>botons</strong> (per exemple, «Inscriu-te» i «Recorreguts») amb el text i on porten.</li>
  <li>El <strong>compte enrere</strong> fins al dia de la cursa.</li>
  <li>Els títols i textos de cada secció: introducció, recorreguts, programa, galeria, ubicació i patrocinadors.</li>
</ul>
<?= $fig('web-portada.webp', 'La portada d\'un web de cursa amb el banner, el compte enrere i els botons', 'Així queda la portada del web.') ?>
<div class="consell">
  <strong>Per veure com queda</strong>
  Feu servir <strong>Veure el web</strong> del menú: s'obre en una pestanya nova. Mentre el web és amagat, vosaltres
  el veieu sencer perquè teniu la sessió oberta. Deseu al panell i recarregueu la pestanya del web.
</div>

<h2>Web en preparació</h2>
<p>
  Mentre el web no està publicat, qui hi arriba veu un avís. A <span class="cami">Configuració → Web en preparació</span>
  en podeu canviar el <strong>títol</strong>, el <strong>text</strong> i la <strong>imatge de fons</strong>, i decidir si
  hi surten la data amb el compte enrere i el contacte. Com es publica, ho explica
  <?= $link('publicar', 'Publicar el web') ?>.
</p>
