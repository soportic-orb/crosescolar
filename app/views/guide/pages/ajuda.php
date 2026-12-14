<?php /** @var string $domain @var string $brand @var callable $fig @var callable $link */ ?>
<h2>Demanar ajuda: l'apartat Suport</h2>
<p>
  Al menú del panell hi ha <strong>Suport</strong>. Serveix per escriure directament a l'equip de <?= e($brand) ?>, sense buscar cap adreça
  i sense perdre el fil del que ja us hem contestat.
</p>
<ol class="passos">
  <li>Premeu <strong>Nova consulta</strong>. Trieu el <strong>departament</strong> (si no ho teniu clar, deixeu-lo com està), quina
    <strong>pressa</strong> corre i un <strong>assumpte</strong> d'una línia.</li>
  <li>Expliqueu què passa. Com més concret, abans us podrem ajudar: on éreu, què heu clicat i què ha sortit. Si hi ha un participant pel mig, digueu-ne el nom i el dorsal.</li>
  <li>Envieu-la. Rebreu un número de consulta (per exemple <code>S-2026-014</code>) i la resposta us arribarà <strong>per correu i al mateix apartat</strong>, on podeu continuar la conversa.</li>
  <li>Quan estigui resolta, <strong>tanqueu-la</strong>. Si torna a passar, obriu-ne una de nova i digueu-hi el número de l'antiga.</li>
</ol>
<?= $fig('suport-nou.webp', 'El formulari per obrir una consulta nova a l\'apartat de suport', 'Suport → Nova consulta.') ?>
<p>
  Un distintiu al costat de <strong>Suport</strong>, al menú, vol dir que hi ha respostes que encara no heu llegit. Les consultes són del
  web, no de la persona: qualsevol administradora del vostre web les veu i hi pot contestar.
</p>
<p>
  Si no podeu entrar al panell (heu perdut la contrasenya, per exemple), escriviu-nos des de la pàgina de
  <a href="https://<?= e($domain) ?>/contacte">contacte</a> de <?= e($domain) ?> i digueu-nos l'adreça del vostre web.
</p>

<h2>Preguntes freqüents</h2>

<h3>Quant costa?</h3>
<p>
  Crear el web i preparar-lo no costa res. Hi ha un pagament únic d'<strong>activació</strong> quan el voleu publicar: el preu i el que
  inclou els veieu a <span class="cami">Activació del web</span>, dins del panell, abans de pagar res. Vegeu <?= $link('publicar', 'Publicar el web') ?>.
</p>

<h3>Puc tenir el web amb el meu propi domini?</h3>
<p>
  El web és a una adreça de <?= e($domain) ?> (per exemple <code>cros-de-la-granada.<?= e($domain) ?></code>). Si teniu un domini propi,
  hi podeu posar un enllaç o una redirecció cap a aquesta adreça. Si en voleu parlar, escriviu-nos des de Suport.
</p>

<h3>Algú diu que no li ha arribat el correu de confirmació</h3>
<p>
  Que miri la carpeta de correu brossa o de «Promocions». Al panell, a <span class="cami">Sistema → Correus</span>, hi veieu tots els correus
  que ha enviat el web i si han sortit bé. Si l'adreça estava mal escrita, corregiu-la a la inscripció. La família també pot entrar a
  <strong>Les meves inscripcions</strong> amb el seu correu i veure-hi la inscripció i el dorsal.
</p>

<h3>Una família s'ha inscrit dues vegades</h3>
<p>Esborreu la inscripció repetida (la que tingui el dorsal més alt, per no deixar forats a la numeració impresa).</p>

<h3>Un participant ha quedat sense categoria</h3>
<p>
  Vol dir que el seu any de naixement no entra a cap categoria. Obriu la inscripció i trieu-la a mà, o reviseu els anys de les
  <?= $link('categories', 'categories') ?> perquè no quedi cap forat.
</p>

<h3>He apuntat malament una arribada</h3>
<p>Esborreu-la a <span class="cami">Participants → Resultats</span>, o moveu-la amb les fletxes: vegeu <?= $link('arribades', 'Arribades a meta', 'corregir-errors') ?>.</p>

<h3>El dorsal surt mogut o de costat</h3>
<p>
  A <span class="cami">Configuració → Dorsals</span>, reviseu l'<strong>orientació</strong> i el <strong>gir de la maqueta</strong>, i les posicions
  en mil·límetres. Premeu <strong>Veure un dorsal de prova</strong> després de cada canvi. Vegeu <?= $link('dorsals', 'Dorsals') ?>.
</p>

<h3>Puc fer servir el panell des del mòbil?</h3>
<p>
  Sí: tot el panell funciona al mòbil, i les pantalles del dia de la cursa (arribades, validar tiquets, inscripcions) estan pensades per fer-les
  servir de peu amb una sola mà.
</p>

<h3>On és la guia sencera per imprimir?</h3>
<p>A <a href="<?= e(url('/sencera')) ?>">Tota la guia en una pàgina</a>: feu Imprimir al navegador, o «Desa com a PDF».</p>
