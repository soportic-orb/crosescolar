<?php /** @var callable $fig @var callable $link */ ?>
<p>
  Cada inscripció rep sola un <strong>número de dorsal</strong>. El dorsal en PDF es fa sobre la <strong>vostra maqueta</strong>
  (el disseny amb els logotips) i hi va imprès el número, el nom, la categoria i, si voleu, l'escola. Els podeu imprimir
  vosaltres o deixar que cada família s'imprimeixi el seu.
</p>

<h2>La numeració</h2>
<ul>
  <li>Els números s'assignen en ordre (001, 002, 003…), tant si la inscripció arriba pel web com si la feu vosaltres.</li>
  <li>Per canviar-ne un: obriu la inscripció i escriviu-lo a <strong>Número de dorsal</strong>. S'admet qualsevol número que no
    tingui ningú altre; si ja és d'algú, el formulari avisa i no desa res. Si el buideu, se n'hi posa un de nou.</li>
  <li>Quantes xifres té el número (001 o 0001) es tria a <span class="cami">Configuració → Dorsals</span>.</li>
  <li>El botó <strong>Assignar dorsals</strong> de la llista d'inscripcions dona número a les que no en tinguin (per exemple, si les heu importat).</li>
</ul>
<div class="consell">
  <strong>Si teniu dorsals ja impresos</strong>
  Si feu servir dorsals de material amb el número imprès, no cal la maqueta: apunteu a cada inscripció el número del dorsal
  que li doneu, i el dia de la cursa les arribades funcionaran igual.
</div>

<h2>Dissenyar el dorsal</h2>
<p>A <span class="cami">Configuració → Dorsals</span>:</p>
<?= $fig('dorsals-config.webp', 'La configuració del dorsal amb la maqueta, l\'orientació i la posició del número, el nom i la categoria', 'Configuració → Dorsals.') ?>
<ol class="passos">
  <li>Pugeu la <strong>maqueta en PDF</strong>: el disseny fet amb Canva, Illustrator, Word… Si té més d'una pàgina, digueu quina.</li>
  <li>Trieu l'<strong>orientació</strong>. Amb «la mateixa que la maqueta» surt tal com és el PDF, que és el més habitual. Si surt
    de costat o del revés, corregiu-ho amb <strong>Gir de la maqueta</strong>. A dalt del formulari hi diu quina mida té la maqueta i
    quina tindrà el dorsal.</li>
  <li>Col·loqueu el <strong>número</strong>, el <strong>nom</strong>, la <strong>categoria</strong> i l'<strong>escola</strong>: posició X i Y
    en mil·límetres des de la cantonada de dalt a l'esquerra, mida de la lletra, color, alineació i negreta. Qualsevol es pot amagar.
    Amb <strong>Només el nom, sense cognoms</strong> hi surt «Laia» en lloc de «Laia Ferrer Miró».</li>
  <li>Premeu <strong>Veure un dorsal de prova</strong> i ajusteu fins que quedi bé. Comproveu que res no se surti del dorsal.</li>
</ol>
<p>
  Sense maqueta, el dorsal surt sobre fons blanc amb la mida que trieu a <strong>Mida quan no hi ha maqueta</strong>. També va bé.
</p>

<h2>Dos dorsals per full</h2>
<p>Amb <strong>Dos dorsals per full A4</strong> es gasta la meitat de paper. El full es posa sol de la manera que cal:</p>
<table>
  <thead><tr><th>Com és el dorsal</th><th>Com surt el full</th></tr></thead>
  <tbody>
    <tr><td>Apaïsat, fins a mig A4 (210×148 mm)</td><td>A4 vertical, un dorsal a dalt i un a baix.</td></tr>
    <tr><td>Vertical, fins a mig A4 (148×210 mm)</td><td>A4 apaïsat, un dorsal a cada banda.</td></tr>
    <tr><td>Més gran que mig A4</td><td>Un dorsal per full.</td></tr>
  </tbody>
</table>
<p>Cada full de dos porta una línia de punts amb unes tisores per on s'ha de tallar.</p>

<h2>Imprimir-los vosaltres</h2>
<p>
  A <span class="cami">Participants → Inscripcions</span>, el botó <strong>Dorsals en PDF</strong> fa un sol PDF amb tots els dorsals,
  a punt per imprimir. Si abans filtreu per una <strong>categoria</strong>, només surten els d'aquella categoria: va bé per
  imprimir-los i fer-ne paquets per categories. Les inscripcions anul·lades no hi surten.
</p>
<p>Per imprimir-ne un de sol (una inscripció de l'últim moment), obriu la inscripció i premeu el botó del dorsal.</p>

<h2>Que cada família s'imprimeixi el seu</h2>
<p>
  Amb <strong>Les famílies poden descarregar el dorsal</strong> activat (a <span class="cami">Configuració → Dorsals</span>), el
  correu de confirmació i «Les meves inscripcions» porten l'enllaç per descarregar-lo. El que es descarrega la família porta
  <strong>dues còpies del mateix dorsal</strong> en un full (una per davant i una de recanvi), i abans de baixar-lo els surt un avís
  que explica com imprimir-lo i retallar-lo.
</p>
<p>Si els voleu repartir vosaltres el dia de la cursa, desactiveu l'opció: el número es continua veient, però el PDF no.</p>
