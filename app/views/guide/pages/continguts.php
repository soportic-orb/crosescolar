<?php /** @var callable $fig @var callable $link */ ?>
<p>
  Els continguts són tot el que explica la cursa: els recorreguts, el programa del dia, els patrocinadors, les
  preguntes freqüents, les fotos, els documents i el reglament. Tots es fan des del grup <strong>Continguts</strong>
  del menú, amb el mateix sistema: una llista, el botó per afegir-ne i, a cada fila, editar, duplicar o esborrar.
  La casella <strong>Visible</strong> amaga un element sense esborrar-lo, i les files s'ordenen arrossegant-les.
</p>

<h2>Recorreguts amb Wikiloc</h2>
<p>A <span class="cami">Continguts → Recorreguts → Afegir</span>:</p>
<ul>
  <li><strong>Nom</strong>, <strong>distància</strong> (en metres), <strong>desnivell positiu</strong> i <strong>tipus de terreny</strong>.</li>
  <li><strong>URL de Wikiloc</strong>: enganxeu l'adreça de la ruta i el mapa apareix sol al web. No cal res més.</li>
  <li><strong>Fitxer GPX</strong>, opcional, perquè la gent se'l descarregui.</li>
  <li>Una <strong>imatge</strong>, una <strong>descripció</strong> i un <strong>color</strong> que l'identifiqui.</li>
</ul>
<p class="nota">
  Els mapes de Wikiloc es carreguen quan la persona hi fa clic: així la pàgina va més ràpida i no es comparteixen
  dades amb Wikiloc sense consentiment.
</p>
<p>Quines categories fan cada recorregut, i quantes voltes, es decideix a cada categoria: ho explica <?= $link('categories', 'Categories i premis') ?>.</p>

<h2>El programa del dia</h2>
<p>
  A <span class="cami">Continguts → Programa</span> hi poseu cada acte amb la seva <strong>hora</strong>: obertura de
  la recollida de dorsals, sortides, lliurament de premis, esmorzar… Surt a la portada en ordre.
</p>

<h2>Patrocinadors</h2>
<p>
  A <span class="cami">Continguts → Patrocinadors</span>: el <strong>nom</strong>, el <strong>logotip</strong> (millor en
  PNG o SVG amb fons transparent), el <strong>web</strong> i el <strong>tipus</strong> (institucional, principal o
  col·laborador). Surten a la portada i, si ho activeu, al peu dels PDF de resultats.
</p>

<h2>Blocs destacats, preguntes, galeria i documents</h2>
<ul>
  <li><strong>Blocs destacats</strong>: tres o quatre caixes amb icona a la portada (per exemple «Inscripció gratuïta», «Esmorzar per a tothom»).</li>
  <li><strong>Preguntes freqüents</strong>: les que us fan cada any. Google les pot ensenyar desplegades als resultats de cerca.</li>
  <li><strong>Galeria</strong>: les fotos, amb un peu de foto. Va bé després de la cursa.</li>
  <li><strong>Documents</strong>: PDF per descarregar (autoritzacions, cartell, reglament imprès…).</li>
</ul>

<h2>El menú del web</h2>
<p>
  A <span class="cami">Continguts → Menú del web</span> decidiu quins apartats surten al menú del web i en quin
  ordre. La casella <strong>Visible</strong> els mostra o els amaga, les fletxes <strong>↑ ↓</strong> els endrecen i a
  <strong>Nom al menú</strong> hi podeu posar un altre títol (per exemple «Parla amb nosaltres» en lloc de «Contacte»).
</p>
<p>
  Alguns apartats porten l'etiqueta <strong>«ara no es veu»</strong>: existeixen però depenen d'una altra cosa (els
  resultats, per exemple, només surten quan estan publicats). Deixeu-los marcats i apareixeran sols quan toqui.
  El botó <strong>Inscriu-te!</strong> és sempre al final del menú.
</p>

<h2>Avisos: la barra, el cartell i l'avís emergent</h2>
<p>A <span class="cami">Configuració → Avisos</span> hi ha tres maneres d'anunciar una cosa puntual. Totes venen apagades:</p>
<table>
  <thead><tr><th>Avís</th><th>On surt</th><th>Per a què</th></tr></thead>
  <tbody>
    <tr><td><strong>Barra d'avís</strong></td><td>A dalt de tot de totes les pàgines.</td><td>«Últims dies per inscriure-us», amb un botó opcional.</td></tr>
    <tr><td><strong>Cartell emergent</strong></td><td>Damunt de la portada, en obrir-la.</td><td>El cartell de l'edició (cal pujar-ne la imatge).</td></tr>
    <tr><td><strong>Avís emergent amb icona</strong></td><td>A qualsevol pàgina.</td><td>Un canvi d'horari o de lloc que ha de llegir tothom.</td></tr>
  </tbody>
</table>
<p>
  El cartell i l'avís es poden ensenyar <strong>un sol cop per visita</strong> (recomanat) i es tanquen amb la creu,
  clicant fora o amb la tecla <kbd>Esc</kbd>.
</p>

<h2>Reglament i textos legals</h2>
<ul>
  <li><span class="cami">Configuració → Reglament</span>: ja hi ha un reglament redactat amb dotze apartats. Llegiu-lo i
    adapteu-lo. Si activeu <strong>Demanar que s'accepti en inscriure's</strong>, el formulari d'inscripció hi afegeix una
    casella obligatòria.</li>
  <li><span class="cami">Configuració → Textos legals</span>: l'avís legal i la política de privacitat, també ja redactats.
    Fan servir marcadors com <code>{{entitat}}</code> o <code>{{correu}}</code>, que s'omplen sols amb les vostres dades.
    Feu-los llegir a algú de l'entitat abans de publicar el web.</li>
</ul>

<h2>Sortir bé a Google</h2>
<p>
  El web ja surt preparat per als cercadors i per compartir-lo per WhatsApp o xarxes. A
  <span class="cami">Configuració → SEO i cercadors</span> podeu afinar el títol i la descripció que surten a Google i
  la <strong>imatge</strong> que es veu en compartir un enllaç (apaïsada, de 1200×630 píxels). Per veure amb quines
  cerques us troben, doneu d'alta el web a Google Search Console i enganxeu-hi el codi de verificació en aquesta pantalla.
</p>
