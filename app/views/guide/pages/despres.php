<?php /** @var callable $fig @var callable $link */ ?>
<p>La cursa ha acabat, els resultats són al web. Queden unes quantes coses per tancar bé l'edició i deixar-ho tot a punt per a la propera.</p>

<h2>El mateix dia o l'endemà</h2>
<ul class="llista-ok">
  <li><strong>Resultats publicats</strong> i revisats (<?= $link('resultats', 'Resultats i classificacions') ?>).</li>
  <li><strong>Correu a tots els inscrits</strong> amb l'enllaç als resultats i les gràcies (<?= $link('correus', 'Correus als inscrits') ?>).</li>
  <li><strong>Venda de tiquets tancada</strong>, si en veníeu en línia: <span class="cami">Configuració → Punt de recàrrega i tiquets</span>.</li>
  <li><strong>Usuaris dels voluntaris</strong> esborrats a <span class="cami">Sistema → Usuaris</span>, si ja no els calen.</li>
</ul>

<h2>Les fotos</h2>
<p>
  Pugeu les fotos de la jornada a <span class="cami">Continguts → Galeria</span>, amb un peu de foto si voleu. Surten a la portada del web.
  Penseu en el <strong>consentiment d'imatge</strong>: a la fitxa de cada inscripció i al CSV hi veieu qui l'ha donat. Si en una foto hi surt
  clarament algú que no l'ha donat, no la pugeu.
</p>
<p>
  Si la galeria és molt gran (centenars de fotos), val més pujar-les a un àlbum compartit (Google Fotos, Flickr) i posar-ne l'enllaç amb un
  <strong>avís</strong> o un <strong>bloc destacat</strong> a la portada.
</p>

<h2>Guardar-ne una còpia: les vostres dades</h2>
<p>
  A <span class="cami">Sistema → Les meves dades</span> descarregueu <strong>tot el que hi ha al web</strong> en un sol fitxer ZIP: un full de
  càlcul per cada llista (inscripcions, resultats, categories, comandes, configuració…), les imatges i documents que heu pujat i una còpia
  completa de la base de dades. Ho podeu fer tantes vegades com vulgueu. Feu-ne una en acabar cada edició i guardeu-la en un lloc segur.
</p>
<div class="compte">
  <strong>Compte on el deseu</strong>
  El fitxer porta les dades personals de les famílies inscrites. Guardeu-lo on només hi tingui accés la gent de l'organització.
</div>

<h2>Preparar la propera edició</h2>
<p>El mateix web serveix any rere any. Per a la propera edició:</p>
<ol class="passos">
  <li>Feu la còpia de <strong>Les meves dades</strong> de l'edició que acaba.</li>
  <li>Canvieu la <strong>data</strong> a <span class="cami">Configuració → Dades de la cursa</span> i reviseu els anys de naixement de les
    <strong>categories</strong>: cada any s'han de moure un any endavant.</li>
  <li>Deixeu de publicar els resultats (<span class="cami">Participants → Resultats → Deixar de publicar</span>).</li>
  <li>Actualitzeu la portada, el cartell, els patrocinadors i el programa.</li>
  <li>Abans de tornar a obrir les inscripcions, cal treure les <strong>inscripcions</strong> i les <strong>arribades</strong> de l'any passat.
    Des del panell s'esborren d'una en una: si en teniu moltes, demaneu-nos-ho des de <strong>Suport</strong> i us deixem el web net,
    amb tota la configuració, els textos i els dissenys tal com els teníeu.</li>
</ol>
<p class="nota">
  No esborreu res fins que tingueu la còpia de <strong>Les meves dades</strong> desada: és l'únic registre de l'edició que s'acaba.
</p>
