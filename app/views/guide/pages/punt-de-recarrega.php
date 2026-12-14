<?php /** @var callable $fig @var callable $link */ ?>
<p>
  El <strong>punt de recàrrega</strong> és el bar de la cursa: esmorzars, begudes, entrepans. El web pot només informar-ne
  (què hi ha i quant val) o vendre'n els tiquets per endavant. El dia de la cursa, els tiquets es validen amb el mòbil
  llegint-ne el codi QR.
</p>

<h2>Què es ven</h2>
<p>
  A <span class="cami">Punt de recàrrega → Tipus de tiquet</span>, cada producte: <strong>nom</strong>, <strong>descripció</strong>,
  <strong>preu</strong>, <strong>existències</strong> (deixeu-ho buit per no limitar-les), <strong>màxim per comanda</strong> i una imatge.
  La casella <strong>A la venda</strong> el treu de la venda sense esborrar-lo.
</p>

<h2>Informar o vendre en línia</h2>
<p>A <span class="cami">Configuració → Punt de recàrrega i tiquets</span>, a <strong>Què es mostra al web</strong>:</p>
<ul>
  <li><strong>Només informació</strong>: el web explica el punt de recàrrega i els preus, i els tiquets es venen allà mateix.</li>
  <li><strong>Informació i venda en línia</strong>: la gent els compra amb targeta (cal tenir <?= $link('cobraments', 'els cobraments') ?> configurats)
    i els rep per correu amb un codi QR. Amb la <strong>data límit de venda</strong> la venda es tanca sola.</li>
</ul>

<h2>Vendre a la taula</h2>
<p>
  A <span class="cami">Punt de recàrrega → Comandes → Venda manual</span> hi apunteu una venda pagada en efectiu o per transferència. Si marqueu
  <strong>Marcar com a pagada</strong>, els tiquets es generen a l'instant. Així el recompte del que s'ha venut és sencer.
</p>

<h2>Validar els tiquets amb el mòbil</h2>
<?= $fig('validar-tiquets.webp', 'La pantalla de validació de tiquets amb el botó per activar la càmera', 'Punt de recàrrega → Validar tiquets, al mòbil.', true) ?>
<ol class="passos">
  <li>Al mòbil, obriu <span class="cami">Punt de recàrrega → Validar tiquets</span> i premeu <strong>Activar la càmera</strong> (el navegador us demanarà permís).</li>
  <li>Enfoqueu el codi QR del tiquet (al mòbil de qui el porta o imprès).</li>
  <li>El resultat surt a l'instant:
    <ul>
      <li><strong>Verd</strong>: tiquet bo. Queda marcat com a fet servir.</li>
      <li><strong>Groc</strong>: ja s'havia validat abans, i diu quan.</li>
      <li><strong>Vermell</strong>: no existeix, està anul·lat o la comanda no està pagada.</li>
    </ul>
  </li>
</ol>
<p>
  Si la càmera no va, escriviu el codi del tiquet (comença per <code>T</code>) al camp <strong>Codi del tiquet</strong>. Amb
  <strong>Només consultar</strong> el comproveu sense gastar-lo. Si us equivoqueu, el tiquet es pot <strong>restablir</strong> des de la fitxa de la comanda.
</p>

<h2>Les comandes</h2>
<p><span class="cami">Punt de recàrrega → Comandes</span> mostra totes les compres i el seu estat:</p>
<table>
  <thead><tr><th>Estat</th><th>Què vol dir</th></tr></thead>
  <tbody>
    <tr><td><strong>Pendent</strong></td><td>S'ha començat a pagar, però encara no s'ha confirmat.</td></tr>
    <tr><td><strong>Pagada</strong></td><td>Cobrada. Els tiquets ja s'han enviat.</td></tr>
    <tr><td><strong>Cancel·lada</strong></td><td>Anul·lada a mà, o el pagament no es va acabar.</td></tr>
    <tr><td><strong>Retornada</strong></td><td>S'han tornat els diners.</td></tr>
  </tbody>
</table>
<p>Des de la fitxa d'una comanda podeu <strong>reenviar el correu</strong> amb els tiquets, <strong>marcar-la com a pagada</strong> o <strong>cancel·lar-la</strong>.</p>
