<?php /** @var string $domain @var string $brand @var string $example @var callable $fig @var callable $link */ ?>
<p>
  El <strong>panell</strong> és la part privada del vostre web, des d'on es fa tot: els textos, les
  inscripcions, els dorsals, les arribades i els resultats. Funciona amb qualsevol navegador, a
  l'ordinador, a la tauleta i al mòbil.
</p>

<h2>Entrar al panell</h2>
<p>
  El panell és a l'adreça del vostre web acabada amb <code>/admin</code>, per exemple
  <code><?= e($example) ?>/admin</code>. Entreu-hi amb el vostre <strong>correu</strong> i la
  <strong>contrasenya</strong>. Al menú hi ha <strong>Veure el web</strong>, que l'obre en una pestanya nova.
</p>
<div class="consell">
  <strong>Consell</strong>
  Deseu l'adreça del panell a les adreces d'interès del navegador, i també al mòbil: el dia de la cursa
  hi entrareu des de la línia d'arribada.
</div>

<h2>El tauler</h2>
<p>
  És la primera pantalla. Hi teniu les xifres del moment (inscripcions, tiquets, compte enrere) i, quan
  falten menys de 45 dies per a la cursa, un <strong>repàs del que encara no està a punt</strong>: la data i
  l'hora, el lloc i el mapa, les categories, els recorreguts, si el web encara està amagat, si la inscripció es
  tanca després de la cursa, la maqueta del dorsal… Cada línia porta un botó per anar-hi. No és cap obligació:
  si ja ho teniu decidit així, no en feu cas. Quan passa la cursa, desapareix.
</p>
<?= $fig('panell-tauler.webp', 'El tauler del panell amb les xifres de la cursa i el repàs del que falta', 'El tauler, amb el repàs de la preparació.') ?>
<p>
  Mentre el web és amagat, a dalt de tot de cada pantalla hi ha una franja que ho recorda, amb el botó
  <strong>Publicar web</strong>.
</p>

<h2>El menú</h2>
<p>El menú de l'esquerra està agrupat per feines:</p>
<table>
  <thead><tr><th>Grup</th><th>Què hi ha</th></tr></thead>
  <tbody>
    <tr><td><strong>Punt de recàrrega</strong></td><td>Comandes, tipus de tiquet i validar tiquets amb el mòbil.</td></tr>
    <tr><td><strong>Participants</strong></td><td>Inscripcions, resultats i enviaments de correu.</td></tr>
    <tr><td><strong>Cobraments</strong></td><td>Els cobraments i els rebuts i factures (si cobreu amb targeta).</td></tr>
    <tr><td><strong>Continguts</strong></td><td>El menú del web, patrocinadors, recorreguts, categories, premis, programa, preguntes, galeria, documents…</td></tr>
    <tr><td><strong>Configuració</strong></td><td>Dades de la cursa, portada, avisos, inscripcions, dorsals, resultats, aparença, textos legals, SEO…</td></tr>
    <tr><td><strong>Sistema</strong></td><td>Usuaris, correus enviats, les vostres dades i el registre de canvis.</td></tr>
  </tbody>
</table>
<p>
  El menú es pot fer estret, només amb les icones, amb el botó <strong>Redueix el menú</strong> de baix de
  tot o amb <kbd>Ctrl</kbd>+<kbd>B</kbd>. Passant per sobre de cada icona en surt el nom. Al mòbil, el menú
  s'obre amb el botó de dalt a l'esquerra.
</p>

<h2>La vostra contrasenya i les vostres dades</h2>
<p>
  A dalt a la dreta hi ha el vostre nom: premeu-lo per canviar el <strong>nom</strong>, el
  <strong>correu</strong> o la <strong>contrasenya</strong>. Feu servir una contrasenya llarga que no
  feu servir enlloc més. Al costat hi ha <strong>Sortir</strong>, per tancar la sessió en un ordinador
  compartit.
</p>
<div class="compte">
  <strong>Si oblideu la contrasenya</strong>
  Si al vostre web hi ha una altra persona administradora, us la pot canviar des de
  <span class="cami">Sistema → Usuaris</span>. Si no, escriviu-nos des de la pàgina de
  <a href="https://<?= e($domain) ?>/contacte">contacte</a> de <?= e($domain) ?> indicant l'adreça del
  web: us enviarem un enllaç per entrar, d'un sol ús, i us en podreu posar una de nova.
</div>

<h2>Treballar en equip: més usuaris</h2>
<p>
  Una cursa la porta més d'una persona. A <span class="cami">Sistema → Usuaris → Nou</span> doneu accés a
  qui calgui, cadascú amb el seu correu i la seva contrasenya (no compartiu la vostra):
</p>
<table>
  <thead><tr><th>Rol</th><th>Què pot fer</th></tr></thead>
  <tbody>
    <tr><td><strong>Administrador</strong></td><td>Tot.</td></tr>
    <tr><td><strong>Editor</strong></td><td>El dia a dia: continguts, la major part de la configuració, inscripcions, dorsals, comandes,
      arribades, resultats i validar tiquets. No pot tocar els cobraments, la facturació, el correu, els usuaris ni
      l'activació, ni descarregar totes les dades. És el que convé per als voluntaris del dia de la cursa.</td></tr>
  </tbody>
</table>
<div class="consell">
  <strong>Consell per al dia de la cursa</strong>
  Doneu un usuari <strong>Editor</strong> a cada persona que apuntarà arribades o validarà tiquets. Quan
  acabi la cursa el podeu esborrar. A <span class="cami">Sistema → Registre</span> hi queda apuntat qui ha fet cada canvi.
</div>

<h2>L'editor de textos</h2>
<p>
  Tots els textos llargs (la portada, el reglament, les categories, els correus…) s'escriuen amb el mateix
  editor visual: el que veieu mentre escriviu és com quedarà al web. Hi ha negreta, cursiva, títols, llistes i
  enllaços. Si enganxeu un text d'un altre lloc (un Word, un correu), entra net, sense formats estranys.
</p>
<p>Les llistes del panell (patrocinadors, categories, preguntes…) es poden <strong>reordenar arrossegant</strong> les files.</p>
