<?php /** @var callable $link */ ?>
<p>
  Si la inscripció té preu, o veneu tiquets d'esmorzar o de beguda, el web pot cobrar amb targeta. Els diners van
  <strong>directament al vostre compte</strong> i de cada venda s'emet un <strong>rebut o una factura a nom vostre</strong>.
  Si la cursa és gratuïta, no cal fer res d'aquest capítol.
</p>
<div class="nota">
  <strong>Qui pot fer-ho</strong>
  Els cobraments i la facturació només els poden configurar els usuaris amb rol d'<strong>Administrador</strong>.
</div>

<h2>1. Triar com cobreu</h2>
<p>A <span class="cami">Configuració → Cobraments</span> trieu una passarel·la (només una d'activa alhora):</p>
<table>
  <thead><tr><th>Passarel·la</th><th>Què us cal</th></tr></thead>
  <tbody>
    <tr><td><strong>Stripe</strong></td><td>Un compte d'Stripe: la clau pública, la secreta i el secret del webhook.</td></tr>
    <tr><td><strong>PayPal</strong></td><td>Un compte de PayPal Business: l'identificador del client i la clau secreta.</td></tr>
    <tr><td><strong>Redsys</strong> (el TPV del vostre banc)</td><td>Les dades que us dona el banc: codi de comerç (FUC), terminal i clau secreta.</td></tr>
  </tbody>
</table>
<div class="compte">
  <strong>Proveu-ho sempre en mode de proves</strong>
  Cada passarel·la té un mode de proves amb targetes de mentida. Feu-hi una inscripció sencera abans de posar el mode real.
</div>

<h2>2. Posar els preus</h2>
<ul>
  <li><strong>Inscripcions</strong>: activeu <strong>Cobrar la inscripció</strong> a <span class="cami">Configuració → Inscripcions</span>
    i poseu els preus a <span class="cami">Continguts → Tipus d'inscripció</span> (per exemple «Infantil 5 €», «Adult 10 €»).
    Qui s'inscriu tria el seu. Si no n'hi ha cap d'actiu, o tots valen 0, la inscripció torna a ser gratuïta.</li>
  <li><strong>Tiquets</strong>: a <span class="cami">Punt de recàrrega → Tipus de tiquet</span> (vegeu <?= $link('punt-de-recarrega', 'Punt de recàrrega') ?>).</li>
</ul>
<p>Els preus s'escriuen <strong>amb l'IVA inclòs</strong>, que és com es diuen; al rebut o la factura, l'impost se'n desglossa sol.</p>

<h2>3. Les vostres dades fiscals</h2>
<p>
  A <span class="cami">Configuració → Facturació</span> trieu si voleu emetre <strong>rebuts</strong> o <strong>factures</strong>.
  Per a factures calen el nom fiscal, el NIF i l'adreça completa; si en falta cap, s'emet un rebut. Cada mena de document
  té la seva numeració, sense salts, i un cop emès no canvia mai.
</p>
<p class="nota">
  Moltes activitats esportives d'entitats sense ànim de lucre estan exemptes d'IVA. Si és el vostre cas, poseu l'IVA a 0 i
  expliqueu-ho a la nota. Si no ho teniu clar, pregunteu-ho a qui us porta la comptabilitat.
</p>

<h2>El dia a dia</h2>
<ul>
  <li><span class="cami">Cobraments → Cobraments</span>: tot el que s'ha cobrat, amb filtres i cercador. De cada cobrament en podeu
    descarregar el rebut o la factura, <strong>donar-lo per pagat</strong> (si us han pagat en mà o per transferència) o
    <strong>tornar els diners</strong>, sencers o en part (amb Stripe i PayPal; amb Redsys, des del portal del banc).</li>
  <li><span class="cami">Cobraments → Rebuts i factures</span>: la llista de tot el que s'ha emès, per a qui porta els números.</li>
  <li>Una inscripció que s'ha començat a pagar però no s'ha cobrat surt com a <strong>Pendent de pagament</strong> i no compta com a confirmada.</li>
  <li>Les famílies veuen els seus pagaments i es descarreguen els comprovants a <strong>Les meves inscripcions → Els meus pagaments</strong>.</li>
</ul>

<div class="compte">
  <strong>No ho confongueu amb l'activació</strong>
  L'activació del web és el que pagueu vosaltres a <?= e($brand) ?> per publicar-lo (vegeu <?= $link('publicar', 'Publicar el web') ?>).
  El que cobreu als participants és vostre, va al vostre compte i es factura amb les vostres dades. Són dues coses separades.
</div>
