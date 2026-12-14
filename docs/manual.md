# Manual del panell d'administració

Guia pràctica per a l'equip de l'AFA. Accés: `https://cros.afalagranada.cat/admin`

> Els webs de la plataforma tenen la guia d'ús pública a **https://guia.esportweb.cat**,
> amb captures i el dia de la cursa explicat pas a pas. S'hi arriba des del menú del panell.

El menú lateral es pot plegar amb **Redueix el menú** (a baix de tot) o amb **Ctrl+B**:
queda estret, només amb les icones, i passant-hi per sobre surt el nom de cada apartat.
El panell ho recorda la propera vegada.

## Rols

| Rol | Pot fer |
|---|---|
| **Administrador** | Tot, incloent-hi credencials de Stripe, correu, usuaris i actualitzacions |
| **Editor** | Continguts, comandes, inscripcions i validació de tiquets |

## Web en preparació («Aviat publicarem el web»)

Mentre prepareu els continguts podeu mantenir el web amagat:

1. **Configuració → Web en preparació** i activeu *Amagar el web al públic*.
2. Personalitzeu el títol, el text i, si voleu, una imatge de fons.

A partir d'aquell moment:

- Qualsevol visitant veu només l'avís, amb la data de la cursa, el compte enrere i
  el contacte (podeu amagar aquests dos blocs).
- **Vosaltres continueu veient el web sencer** sempre que tingueu la sessió iniciada
  al panell. A dalt de tot del panell hi ha una barra que ho recorda a cada pantalla,
  amb el botó **Publicar web**.
- El panell, la validació de tiquets i el webhook de Stripe continuen funcionant.
- El web no s'indexa als cercadors mentre estigui amagat.

Per publicar-lo, premeu **Publicar web** a la barra de dalt. Si publicar-lo té un
pagament d'activació, el botó us hi porta i el podeu fer allà mateix amb la targeta;
si no en té, el web queda públic a l'instant.

## Abans de la cursa

### 0. Dades de la cursa i mapa de la sortida
**Configuració → Dades de la cursa**
- *Lloc de sortida*, *adreça* i *població*: surten al web, als correus i als llistats.
- *Latitud* i *longitud de la sortida*: el punt exacte que marca el mapa. La manera més
  senzilla d'omplir-los és anar a [openstreetmap.org](https://www.openstreetmap.org),
  buscar el lloc, fer-hi **clic dret → «Mostra l'adreça»** i copiar els dos números.
  També podeu **enganxar directament un enllaç** d'OpenStreetMap o de Google Maps a
  qualsevol dels dos camps: el panell en treu les coordenades i omple tots dos.
- *Enllaç del mapa*: opcional, per si feu servir un mapa propi.
- Si deixeu les coordenades i l'enllaç **buits**, el botó «Obre el mapa» cerca l'adreça
  que hi ha escrita més amunt.

Amb les coordenades posades, a la portada hi surt el mapa amb el punt marcat (només es
connecta a OpenStreetMap quan el visitant hi fa clic) i el botó obre el mapa centrat
sobre la sortida.

### 1. El menú del web
**Menú del web** (al menú del panell, dins de *Continguts*) decideix **quins apartats
surten al menú** del web i **en quin ordre**:

- La casella **Visible** els fa sortir o els amaga.
- Les fletxes **↑ ↓** els endrecen. Si hi canvieu un nom o una casella i premeu una
  fletxa, no es perd res: es desa tot alhora.
- A **Nom al menú** hi podeu posar un altre títol (per exemple, *Contacte* → *Parla amb
  nosaltres*). Si el deixeu buit, s'hi posa el de sempre.

Alguns apartats porten l'etiqueta **«ara no es veu»**: existeixen, però depenen d'una
altra cosa — els *Resultats* només surten quan estan publicats, i *Els meus tiquets*
només amb la venda en línia activada. Podeu deixar-los marcats i apareixeran sols quan
toqui.

El botó **«Inscriu-te!»** hi és sempre, al final del menú, i no es pot treure des d'aquí.

### 2. La marca: icona o logotip

A **Configuració → Aparença** trieu què surt al costat del nom del web:

- **Una icona d'esport.** Hi ha un mosaic amb 26 icones —cursa a peu, ciclisme,
  natació, bàsquet, patinatge…— i en trieu la que us vagi. No cal dissenyar res.
- **El vostre logotip**, si en teniu. Si trieu aquesta opció i no n'heu pujat cap,
  es fa servir la icona.

Al mateix apartat hi ha els colors del web i el text del peu.

### 3. Personalitzar la portada
**Configuració → Portada**
- *Imatge del banner*: fotografia horitzontal (1920×1080). Si no n'hi ha cap es mostra
  el fons il·lustrat de vinyes.
- *Etiqueta superior*, *títol* i *subtítol* del banner.
- Botons principals i compte enrere.
- Textos de cada secció: introducció, recorreguts, programa, galeria, ubicació i patrocinadors.

### 3.1. Avisos: la barra de dalt, el cartell i l'avís emergent
**Configuració → Avisos**

Tres maneres d'anunciar una cosa puntual —un canvi d'horari, l'últim dia per
inscriure-s'hi, el cartell de l'edició— sense tocar la resta del web. Totes venen
apagades i es poden engegar i apagar quan convingui.

**La barra d'avís** surt a dalt de tot, sobre el menú, a **totes les pàgines**:

- *Missatge*: el text que es llegeix. Si el deixeu buit no surt res, encara que la barra
  estigui activada.
- *Enllaç* i *text de l'enllaç* (opcionals): fan sortir un botó a la barra que porta on
  digueu —una pàgina d'aquest web (`/inscripcio`) o una de fora (`https://…`)— i s'obre
  en una finestra nova.
- *Color de fons* i *color del text*: trieu-los amb el selector de color perquè es
  llegeixi bé. Recordeu que un text blanc sobre un fons clar no es veu.
- *Els visitants la poden tancar*: hi surt una creu a la dreta. Un cop tancada no torna a
  sortir fins que canvieu el missatge o el visitant torni a obrir el navegador.

**El cartell emergent** surt damunt de la portada en obrir-la, i només a la portada:

- *Imatge del cartell*: la que pugeu. **Sense imatge no surt res.** Es veu sencera, sense
  retallar; qualsevol format habitual va bé (JPG, PNG o WEBP).
- *Descripció de la imatge*: el que llegeix qui no la pot veure. Val la pena escriure-la.
- *Enllaç en clicar la imatge* (opcional): s'obre en una finestra nova. Sense enllaç, la
  imatge només es mostra.
- *Ensenyar-lo un sol cop per visita*: recomanat, perquè qui torni a la portada durant la
  mateixa visita no se'l torni a trobar. Si el desactiveu, surt cada vegada.

El cartell es tanca amb la creu, clicant-hi fora o amb la tecla Esc.

**L'avís emergent amb icona** és una finestra blanca amb una icona dins d'un cercle gris
i el text que hi escriviu. A diferència del cartell, no demana cap imatge i surt **a
qualsevol pàgina** del web, no només a la portada: va bé per a un avís que s'ha de llegir
tant si s'entra per la portada com si s'arriba de Google a la pàgina d'inscripció.

- *Icona*: n'hi ha sis per triar —**alerta**, **informació**, **perill**, **important**,
  **calendari** i **bandera**— i les veieu dibuixades al panell, no cal endevinar-les pel
  nom.
- *Color de la icona*: el que vulgueu. El cercle de darrere sempre és gris clar, de manera
  que qualsevol color fosc s'hi llegeix bé.
- *Títol* (opcional) i *text*: el text s'escriu amb l'editor visual, igual que la resta de
  textos del web. **Sense títol ni text, l'avís no surt** encara que estigui activat.
- *Enllaç* i *text del botó* (opcionals): un botó que porta on digueu. Una adreça d'aquest
  web s'obre a la mateixa pestanya; una de fora, en una de nova.
- *Ensenyar-lo un sol cop per visita*: recomanat. Si no, surt a cada pàgina que s'obri.

Es tanca igual que el cartell: amb la creu, clicant-hi fora o amb la tecla Esc. Si en
teniu dos de posats alhora —el cartell i l'avís—, no se superposen: surt primer l'avís i,
en tancar-lo, el cartell.

### 4. Recorreguts amb Wikiloc
**Recorreguts → Afegir**
- Enganxeu l'**URL de Wikiloc** de la ruta (per exemple
  `https://ca.wikiloc.com/rutes-senderisme/cros-la-granada-123456789`). El número
  s'extreu automàticament i el mapa apareix al web.
- Opcionalment pugeu el **fitxer GPX** perquè la gent se'l pugui descarregar.
- Indiqueu distància (en metres), desnivell i tipus de terreny.

> Els mapes de Wikiloc només es carreguen quan la persona hi fa clic: així la pàgina
> va més ràpida i no es comparteixen dades amb tercers sense consentiment.

### 5. Categories i premis
**Categories** — nom, anys de naixement, hora de sortida, distància i recorregut assignat.
Si la categoria és d'un sol any, poseu el mateix any als dos camps: al web i als dorsals
hi sortirà una sola vegada (*2020*, no *2020–2020*).
**Premis** — targetes que es mostren a la pàgina de categories.

### 6. Patrocinadors
**Patrocinadors → Afegir**: nom, logotip (PNG o SVG amb fons transparent), enllaç i tipus
(institucional, principal, col·laborador). Arrossegueu les files per canviar-ne l'ordre.

### 7. Inscripcions: amb formulari o només informació

**Configuració → Inscripcions** decideix què veu la gent a la pàgina d'inscripció:

- **Formulari d'inscripció en línia actiu**: es mostra el formulari complet i les
  inscripcions arriben a **Inscripcions** del panell (amb exportació a CSV).
- **Desactivat**: la pàgina mostra **només el text informatiu** que hi escriviu, sense
  cap formulari. És l'opció per fer les inscripcions a l'escola, en paper o amb un
  altre servei. Opcionalment podeu afegir-hi un botó (per exemple cap a un PDF amb el
  full d'inscripció o cap a un formulari extern).

El formulari també es tanca sol quan es passa la **data de tancament**; deixeu la data
buida si no en voleu posar cap. En tots dos casos, si algú prova d'enviar el formulari
tot i estar tancat, la inscripció es rebutja.

Quan algú acaba d'inscriure's, la pàgina de confirmació fa un **efecte de confeti** per
celebrar-ho. Es pot apagar amb *Confeti en confirmar la inscripció*; qui tingui activat
«reduir el moviment» al mòbil o a l'ordinador no el veu, encara que estigui activat.

Al costat del formulari hi ha el **requadre de recordatoris** («Recorda»), amb el que
convé tenir present abans d'inscriure's. El títol i el contingut s'editen a
**Configuració → Inscripcions** (*Títol del requadre* i *Contingut del requadre*, amb
l'editor visual: llistes, negretes i enllaços), i l'interruptor *Mostrar el requadre de
recordatoris* el treu de la pàgina si no el voleu.

### 7.1. «Les meves inscripcions»

Les famílies poden revisar i corregir les dades que van posar sense haver d'escriure-us.
A **Les meves inscripcions** del web escriuen la seva adreça electrònica, reben un
**codi de sis xifres** i, un cop escrit, veuen tots els participants que han inscrit amb
aquella adreça. De cadascun poden canviar el nom, l'any de naixement (la categoria es
torna a calcular sola), el gènere, l'escola, el contacte, les observacions i el
consentiment d'imatge, descarregar-ne el dorsal i, si cal, anul·lar la inscripció.

El codi val 15 minuts i només serveix un cop. **No** es poden canviar des del web
l'adreça de contacte ni el número de dorsal: aquestes coses les feu vosaltres des del
panell.

#### Anul·lar una inscripció

Amb el botó **Anul·lar la inscripció** una família pot donar de baixa un participant
que finalment no correrà. Abans de fer-ho el web els demana que ho confirmin i, un cop
fet, en rebeu un avís per correu (si teniu posada l'adreça d'avisos).

La inscripció **no s'esborra**: es queda al panell amb l'estat **Anul·lada**, amb el dia
i l'hora de la baixa i amb el seu **número de dorsal**, que d'aquesta manera no es donarà
mai a ningú altre. Un participant anul·lat no surt als dorsals per imprimir, la seva
família ja no en pot descarregar el PDF, no rep els correus massius i, si algú li passa
el dorsal per meta, el panell avisa que està anul·lat en comptes d'apuntar l'arribada.
Tampoc es compta als totals de participants per categoria.

Al llistat d'inscripcions el filtre **Sense les anul·lades / Totes / Només les anul·lades**
decideix quines veieu; per defecte queden amagades. Per recuperar-ne una, obriu la fitxa,
poseu l'estat a **Confirmada** i deseu: torna a ser una inscripció normal amb el mateix
dorsal de sempre.

> Anul·lar no és el mateix que **Esborrar**. Esborrar treu la fila de la base de dades i
> el número de dorsal pot acabar sent d'algú altre; anul·lar el reserva per sempre.

Si preferiu que ningú no pugui tocar les seves dades, desactiveu
**Configuració → Inscripcions → «Les meves inscripcions» actiu** i la pàgina desapareix
(amb ella, també la possibilitat d'anul·lar-se).

### 7.2. Recorreguts i voltes de cada categoria

Una cursa pot fer més d'un recorregut: per exemple, **1 volta al circuit A i 2 voltes al
circuit B**. A **Categories → editar → Recorreguts i voltes** s'hi afegeixen tants
recorreguts com calgui amb el botó **«+ Afegir un recorregut»**, s'hi posen les voltes
de cadascun i s'ordenen amb les fletxes ↑ ↓ (la primera fila és el primer tram). El
botó **×** el treu.

Al web, la columna **Recorregut** de la pàgina de categories mostra la composició
(«1 volta a Circuit mitjà + 2 voltes a Circuit llarg») i cada recorregut enllaça amb la
seva fitxa, on ara hi surten totes les categories que hi passen amb les voltes que hi
fan. Les voltes sempre s'hi indiquen, també quan només n'hi ha una. Si deixeu la
**distància** de la categoria en blanc, al web s'hi calcula la suma dels recorreguts per
les voltes.

### 8. Dorsals dels participants

Cada inscripció rep automàticament un **número de dorsal** (001, 002, 003…) i les
famílies el poden descarregar en PDF des del correu de confirmació.

Si els dorsals els voleu imprimir i repartir vosaltres, desactiveu **«Les famílies poden
descarregar el dorsal»** a Configuració → Dorsals: l'enllaç desapareix del web, de «Les
meves inscripcions» i dels correus de confirmació, i qui provi d'obrir un enllaç antic
es trobarà que ja no existeix. El número del dorsal es continua veient, i des del panell
els podeu imprimir igualment.

**Configuració → Dorsals** permet dissenyar-los:

1. Pugeu la **maqueta en PDF** (el disseny amb els logotips, fet amb Canva, Illustrator,
   Word…). Si el PDF té més d'una pàgina, indiqueu quina voleu.
2. Digueu si el dorsal és **vertical o horitzontal**. Amb «la mateixa que la maqueta»
   surt amb la mida i l'orientació del PDF que heu pujat, que és el més habitual. Si en
   marqueu una altra, la maqueta es gira per omplir la pàgina: serveix per als dissenys
   apaïsats que el programa de disseny ha desat en un PDF vertical. Si la maqueta surt
   de costat o del revés, corregiu-ho amb **Gir de la maqueta**. A dalt del formulari hi
   diu quina mida té la maqueta i quina tindrà el dorsal.
3. Indiqueu on van el **número**, el **nom**, la **categoria** i l'**escola**: posició X i
   Y en mil·límetres des de la cantonada superior esquerra, mida de lletra, color,
   alineació i negreta. Qualsevol dels quatre camps es pot amagar; l'escola ve
   desactivada. Si canvieu
   l'orientació, reviseu aquestes posicions: el dorsal ja no té la mateixa forma.
   Amb **«Només el nom, sense cognoms»** al dorsal hi surt «Laia» en lloc de «Laia
   Ferrer Miró»: va bé quan el dorsal és petit o quan voleu que s'hi llegeixi de lluny.
   A la línia de la categoria hi surten el nom, el gènere (si la categoria no és mixta) i
   els anys de naixement: *Infantil masculí (2013–2014)*, *Prebenjamí femení (2020)*.
4. Premeu **«Veure un dorsal de prova»** per comprovar com queda abans d'imprimir.

Amb **«Dos dorsals per full A4»** cada full en porta dos i es gasta la meitat de paper. El
full es posa de la manera que calgui segons com sigui el dorsal:

| Com és el dorsal | Com surt el full |
|---|---|
| Apaïsat, fins a 210×148 mm (un A5 horitzontal) | A4 **vertical**, un dorsal a dalt i un a baix, línia de retallar horitzontal |
| Vertical, fins a 148×210 mm (un A5 vertical) | A4 **apaïsat**, un dorsal a cada banda, línia de retallar vertical |
| Més gran que mig A4 de qualsevol de les dues maneres | Un dorsal per full |

Cada full que porta dos dorsals duu la **línia de punts amb les tisores** per on s'ha de
partir, també quan són de dues persones diferents i també a l'últim full si ha quedat a
mitges.

El botó **«Veure un dorsal de prova»** ensenya el full sencer tal com sortirà de la
impressora: si al full hi van dos dorsals, la prova en porta dos amb la línia de retallar.
Comproveu-hi que el número, el nom i la categoria quedin dins del dorsal: si alguna
posició se'n surt, al full de dos es ficaria dins de l'altre dorsal.

**El dorsal que es descarrega la família** és diferent del que imprimiu vosaltres: porta
**dues còpies del mateix dorsal** en un sol full A4, amb una línia de punts i unes tisores
al mig, seguint la mateixa taula d'aquí sobre. Així, amb un sol full, en tenen un per al
pit i un de recanvi (o un per davant i un per darrere). Si tenen més d'un fill inscrit,
cada participant té el seu full. Quan el dorsal és massa gran per partir el full (un A4
sencer), se'n fan dues còpies en dos fulls, sense línia de retallar.

> **Si canvieu el disseny i deixeu de veure els dos dorsals per full**, mireu
> «Orientació del dorsal» i «Gir de la maqueta»: un gir que havíeu posat per a un disseny
> vertical deixa de tenir sentit amb un de nou que ja és apaïsat, i el dorsal acaba
> sortint de costat. A dalt del formulari hi diu de quina mida és la maqueta, de quina
> mida sortirà el dorsal i quants n'anirà a cada full, i avisa quan la maqueta i el
> dorsal no tenen la mateixa forma.

En prémer **«Descarregar el dorsal»**, abans de baixar-se'l, la família veu un avís que
explica com s'ha d'imprimir: la mida del full, que hi ha dos dorsals iguals i que cal
retallar el full per la línia de punts. L'avís es redacta sol segons com tingueu
configurat el dorsal: si el disseny no es pot partir en dos, diu que són dues còpies en
dos fulls i no parla de retallar. El mateix text surt al correu de confirmació.

Per imprimir-los tots: **Inscripcions → Dorsals en PDF** (es pot filtrar per categoria).
Aquí sí que va un dorsal per pàgina, o dos de diferents per full si heu activat l'opció. Cada fitxa d'inscripció també té el seu botó de descàrrega.

El número s'assigna **sol** en inscriure's, tant si ho fa la família pel web com si el
feu vosaltres des de **Inscripcions → Nova**: el sistema agafa el següent lliure (001,
002, 003…). Al formulari del panell hi diu quin tocarà; si hi escriviu un número, es
respecta.

Per canviar-ne un, **Inscripcions → editar → Número de dorsal**: s'admet qualsevol
número que no tingui cap altre participant; si ja és d'algú, el formulari avisa i no
desa res. Si buideu el camp, se n'hi posa un de nou automàticament. El botó
**«Assignar dorsals»** dona número a les inscripcions antigues que encara no en
tinguin.

### 9. Punt de recàrrega (tiquets)
**Tipus de tiquet**: nom, descripció, preu, existències i màxim per comanda.
Deixeu les existències en blanc per no limitar-les.
El **punt de recàrrega** és el servei de bar de la cursa: on els participants recuperen
l'energia gastada corrent. **Configuració → Punt de recàrrega** decideix què es veu al web:

- **Només informació** (opció per defecte): el web explica el punt de recàrrega i els preus, però
  no s'hi pot comprar. Els tiquets es venen presencialment.
- **Informació i venda en línia**: s'activa la botiga amb pagament per targeta.

En tots dos casos, el panell manté la gestió de tiquets, comandes, venda manual i
validació amb codi QR.

## Durant la venda

**Comandes** mostra totes les compres amb el seu estat:

| Estat | Significat |
|---|---|
| Pendent | S'ha iniciat el pagament però encara no s'ha confirmat |
| Pagada | Pagament confirmat; els tiquets ja s'han enviat |
| Cancel·lada | Anul·lada manualment o per caducitat de la sessió de pagament |
| Retornada | S'ha fet la devolució per Stripe |

Des de la fitxa d'una comanda podeu **reenviar el correu**, **marcar com a pagada**
(vendes en efectiu), **cancel·lar** o **fer la devolució**.

**Venda manual**: per registrar tiquets pagats en efectiu o per transferència.
Si marqueu «Marcar com a pagada» es generen els tiquets a l'instant.

## El dia de la cursa

### Resultats: arribades a meta

**Resultats** és la pantalla per anar registrant qui va arribant (va bé en una tauleta
o un mòbil):

1. Escriviu el **número de dorsal** i premeu Retorn. No cal cronometrar: el sistema
   assigna la posició dins de la categoria del participant per ordre d'arribada.
2. A la dreta hi veureu les últimes arribades; si us equivoqueu, podeu esborrar-les.
3. A la classificació podeu **pujar o baixar** qualsevol participant amb les fletxes si
   cal corregir l'ordre. Les posicions es recalculen soles.

Quan els resultats siguin definitius, premeu **«Publicar al web»**: apareixeran a
`/resultats`, ordenats per categoria, i al menú del web.

**Mirar-ho abans de publicar-ho.** Al costat d'aquell botó n'hi ha un altre, **«Vista
prèvia»**, que obre la pàgina pública tal com quedarà: les classificacions, les medalles,
els PDF, tot. Només la veieu vós, perquè teniu la sessió iniciada; els visitants, mentre
no la publiqueu, continuen sense tenir-hi pàgina i els cercadors no la indexen. A dalt
de tot hi surt una franja que us ho recorda, amb un botó per publicar-la des d'allà
mateix quan ja us agradi. Serveix per provar el sistema de cap a cap sense ensenyar res
a ningú.

Les medalles es decideixen **a cada categoria**, no en general: a **Categories →
editar** hi ha l'interruptor **«Marcar els guanyadors amb medalla»** i, si l'activeu, el
camp **«Participants premiats»** (els tres primers, els quatre primers…). Així podeu
premiar tres corredors a les categories petites i cinc a les grans, o no posar medalles
a la cursa de famílies. Les tres primeres posicions porten els colors d'or, plata i
bronze, i de la quarta en endavant, el verd de la cursa. Al llistat de categories hi ha
una columna **Premiats** que ho resumeix.

#### Premi «Primer local»

A més de les medalles, cada categoria pot donar un premi al **primer classificat de
l'escola del poble**. S'activa a **Categories → editar → «Premi «Primer local»»**, i el
nom del premi i quina és l'escola del poble es configuren a **Configuració → Categories i
premis**.

Aquest premi **el marqueu vosaltres a mà**, perquè qui és «del poble» no sempre es
dedueix del nom que s'ha escrit a la inscripció. A **Resultats**, dins de cada categoria
que el dona, hi ha una columna amb un botó **Marcar** a cada fila; les persones de
l'escola configurada porten l'etiqueta *local* per trobar-les de seguida. Només el pot
tenir una persona per categoria: si en marqueu una altra, la primera el perd. El premi
surt al costat del seu nom a la classificació pública, al CSV i al peu del PDF de la
categoria.

**Imprimir una categoria.** A la barra de la classificació hi ha dos selectors: **Veure**
filtra el que es mostra a la pantalla, i **Imprimir** tria què va al PDF — una categoria
o totes. El PDF s'obre en una pestanya nova i porta la categoria **ben visible a dalt**:
a la franja verda i com a títol gran, amb els anys de naixement i el gènere si la
categoria en té («Aleví femení (2016–2017)»), i just a sota quanta gent hi ha
classificada. El nom del fitxer també ho diu, per no confondre'ls a l'hora d'imprimir.

**Els logotips dels patrocinadors al peu.** A **Configuració → Resultats** hi ha la
casella **«Posar els logotips dels patrocinadors al peu del PDF»**. Amb l'opció activada,
tots els patrocinadors actius que tinguin logotip surten al peu de cada full, en una sola
línia i tots a la mateixa alçada: l'amplada de cadascun la mana la seva pròpia proporció,
de manera que no se'n deforma cap. Si n'hi ha molts, s'empetiteixen tots alhora perquè la
línia hi càpiga. Els fitxers han de ser PNG o JPEG; els d'altres formats no s'hi posen.

**Exportacions** (botons de la mateixa pantalla):

| Botó | Què genera |
|---|---|
| PDF per categories | Un llistat per categoria, de la primera a l'última posició |
| PDF d'aquesta categoria | Només la categoria escollida |
| PDF per ordre d'arribada | Tots els participants, del primer al últim a creuar la meta |
| CSV | Full de càlcul amb totes les dades |


### Validació de tiquets
**Validar tiquets** (funciona bé en un mòbil):
1. Premeu *Activar la càmera* i enfoqueu el codi QR del tiquet.
2. El resultat es mostra a l'instant:
   - **Verd**: tiquet vàlid, ja queda marcat com a utilitzat.
   - **Groc**: el tiquet ja s'havia validat abans (mostra quan).
   - **Vermell**: codi inexistent, anul·lat o comanda no pagada.
3. Si no hi ha càmera disponible, escriviu el codi (comença per `T`) al formulari.

Si us equivoqueu, des de la fitxa de la comanda podeu **restablir** un tiquet.

### Llistes de participants
**Inscripcions → CSV** genera un full de càlcul amb totes les inscripcions
(compatible amb Excel i LibreOffice) per imprimir les llistes de sortida.

## Després de la cursa

- **Galeria**: pugeu les fotografies de la jornada.
- **Configuració → Punt de recàrrega**: tanqueu la venda de tiquets.
- **Sistema → Actualitzacions**: feu una còpia de seguretat per arxivar l'edició.

## Correus a les persones inscrites

**Enviaments** (al menú, dins de *Participants*) serveix per escriure a tothom qui s'ha
inscrit: recordatoris abans de la cursa, canvis d'horari, l'avís que ja hi ha els
resultats…

1. **Nou enviament**. Poseu-hi el **tema** (el que es llegeix a la safata d'entrada) i
   escriviu el **cos** amb l'editor visual: negreta, cursiva, títols, llistes i enllaços.
   El botó **&lt;/&gt; HTML** deixa veure i tocar el codi per a qui s'hi vulgui posar.
2. **Trieu els destinataris**: totes les persones inscrites, només algunes categories, o
   unes adreces escrites a mà (útil per al voluntariat). També podeu decidir si hi entren
   només les inscripcions confirmades o també les pendents; les anul·lades no reben mai res.
3. **Reviseu-lo**: la **vista prèvia** mostra com quedarà amb les dades d'una família real,
   i **enviar-ne una prova** us el fa arribar a vosaltres.
4. **Preparar l'enviament** fixa la llista de destinataris. A partir d'aquí el correu ja no
   es pot editar, però encara no s'ha enviat res.
5. **Enviar ara**. Els correus surten per tandes, amb una barra de progrés. Si es talla
   (tanqueu el navegador, cau la connexió), torneu-hi i continueu des d'on era: **no es
   repeteix cap correu**.

**Una adreça, un correu.** Una família amb tres fills inscrits rep un sol missatge, amb els
tres noms. Al cos del correu hi podeu escriure marcadors que se substitueixen a cada enviament:

| Marcador | Què hi posa |
|---|---|
| `{{tutor}}` | El nom de la persona de contacte |
| `{{participants}}` | Els noms dels participants d'aquella família |
| `{{dorsals}}` | Els seus números de dorsal |
| `{{cursa}}` | El nom de la cursa |
| `{{data}}` | La data de la cursa |

Quan s'acaba, el botó **«Enviar-lo a les inscripcions noves»** busca qui s'ha inscrit
després i només escriu a aquestes adreces.

**D'on surten els correus.** Si el web és a la plataforma (EsportWeb, Cros Escolar),
els correus surten pel servidor de correu de la plataforma, que és el que té el domini
preparat perquè arribin bé, i el remitent és el **nom del web** (Configuració →
General). A **Configuració → Correu electrònic** només hi ha:

- **Respondre a**: on arriben les respostes de qui rep els correus (si és buit, a
  l'adreça de contacte);
- **Avisos a l'organització**: l'adreça que rep una còpia de cada comanda i inscripció.

> **Abans del primer enviament de debò**, envieu-vos una prova des de **Sistema →
> Correus** i feu un enviament a una sola adreça vostra (per exemple, amb una categoria
> on només hi sigueu vosaltres).

Si el web està instal·lat tot sol, fora de la plataforma, a la mateixa pantalla també
hi ha el **Mètode d'enviament** (amb l'opció **«Assaig: no enviar res»** per fer-ne una
prova sencera sense que surti res), el remitent, el servidor SMTP i **Correus per
tanda**, per si l'allotjament limita quants correus es poden enviar per hora.

## Cobrar amb targeta

El web pot cobrar les **inscripcions** i els **tiquets del punt de recàrrega**, i de cada
venda n'emet un rebut o una factura **a nom vostre**.

### 1. Triar la passarel·la

**Configuració → Cobraments.** Només se'n pot tenir una d'activa: tenir-ne dues obertes
alhora acaba amb mitja comptabilitat en un lloc i mitja en un altre.

| Passarel·la | Què us cal |
|---|---|
| **Stripe** | El mode (proves o producció), la clau pública, la secreta i el secret del webhook |
| **PayPal** | El mode (sandbox o live), l'identificador del client i la clau secreta |
| **Redsys** (TPV del banc) | El codi de comerç (FUC), el terminal, la clau secreta en base64 i el nom del comerç |

En triar-ne una, hi surten només les seves dades. Les de les altres es queden desades per
si algun dia torneu enrere.

> **Proveu-ho sempre en mode de proves abans.** Amb Stripe i PayPal cada passarel·la té el
> seu entorn de proves; amb Redsys, el banc us dona unes dades de prova a part de les bones.

### 2. Posar els preus

- **Tiquets**: a *Continguts → Tipus de tiquet*, com sempre.
- **Inscripcions**: activeu **Configuració → Inscripcions → Cobrar la inscripció** i poseu
  els preus a *Continguts → Tipus d'inscripció*. Si no n'hi ha cap d'actiu, o si tots
  valen 0, la inscripció torna a ser gratuïta.

Els preus s'escriuen **amb l'impost inclòs**, que és com els diu tothom qui ven un tiquet
d'esmorzar. Al document, l'impost se'n desglossa cap enrere.

### 3. Les vostres dades fiscals

**Configuració → Facturació.** Trieu si de cada venda voleu un **rebut** o una **factura**.
Per poder emetre factura calen el nom fiscal, el NIF, l'adreça, la població i el codi
postal; si en falta cap, s'emet un rebut. Val més un rebut correcte que una factura que no
ho és.

Cada mena de document té la seva sèrie (`R-2026-0001`, `F-2026-0001`) i el número no salta
mai cap. **Un cop emès, un document no canvia mai més**: encara que després modifiqueu les
dades de l'entitat, el que ja s'havia lliurat es queda com estava.

Moltes activitats esportives d'entitats sense ànim de lucre estan exemptes d'IVA. Si és el
vostre cas, deixeu l'IVA a 0 i expliqueu-ho a la nota; si no ho teniu clar, pregunteu-ho a
qui us porti la comptabilitat.

### 4. El dia a dia

**Cobraments** (al menú) mostra tot el que s'ha cobrat, amb filtres i cercador. De cada
cobrament podeu:

- **Descarregar-ne el rebut o la factura** en PDF.
- **Donar-lo per pagat** si algú us ha pagat en mà o per transferència: s'emet el document
  igual i s'entrega el que s'hagi comprat.
- **Tornar els diners**, sencers o en part (amb Stripe i PayPal; les devolucions del TPV de
  Redsys es fan des del portal del banc).

**Rebuts i factures** és el llistat de tot el que heu emès, per a qui us porti els números.

Una inscripció que s'ha començat a pagar i encara no s'ha cobrat surt marcada com
**«Pendent de pagament»** al llistat d'inscripcions, i no compta com a confirmada.

Les famílies veuen els seus pagaments a **Les meves inscripcions → Els meus pagaments** i
se'n poden descarregar els comprovants. Per veure-hi diners cal haver entrat amb el codi
que s'envia al correu: amb la sessió del navegador no n'hi ha prou.

## Demanar ajuda: l'apartat de Suport

Si el vostre cros va allotjat a la plataforma, al menú hi teniu **Suport**. Serveix per
escriure directament a qui manté el servei, sense buscar cap adreça de correu i sense
perdre el fil del que ja us han contestat.

1. **Nova consulta**. Trieu el **departament** (si no ho teniu clar, deixeu-ho com està:
   ja ho encaminarem nosaltres), digueu **quina pressa corre** i poseu-hi un assumpte
   d'una línia.
2. **Expliqueu què passa** amb l'editor de sempre. Com més concret, abans us podrem
   contestar: on éreu, què heu clicat i què us ha sortit.
3. **Envieu-la**. Rebreu un número (per exemple `S-2026-014`) i la resposta us arribarà
   **per correu i al mateix apartat**, on podeu continuar la conversa.
4. Quan estigui resolta, **tanqueu-la**. Si hi torna a haver res, obriu-ne una de nova i
   digueu-hi el número de l'antiga.

Al menú, el distintiu verd al costat de **Suport** vol dir que hi ha respostes que encara
no heu llegit.

> Les consultes són del **web**, no de la persona: qualsevol administradora del vostre
> cros les veu i hi pot contestar. En canvi, ningú d'un altre cros no les pot llegir.

## Publicar el web: l'activació

Si el vostre cros va allotjat a la plataforma, pot ser que publicar el web tingui un
**pagament únic d'activació**. Preparar-ho tot —categories, recorreguts, dorsals, textos—
no costa res i podeu trastejar tant com calgui; el pagament només cal el dia que vulgueu
que el web es vegi al públic.

A **Activació del web** (al menú) hi teniu el preu, què inclou i el botó per pagar-ho. El
botó **Publicar web** de la barra de dalt hi porta igualment.

El pagament es fa **sense sortir del panell**: a la mateixa pantalla hi veieu el
desglossament —base, IVA i, si escau, la retenció d'IRPF— i el formulari de la targeta.
Les dades de la targeta van directament al proveïdor de pagaments; aquest web no les veu
mai. Un cop fet, podeu publicar i despublicar el web les vegades que vulgueu sense tornar
a pagar res, i us podeu descarregar la factura des d'aquella mateixa pantalla.

> **No ho confongueu amb els vostres cobraments.** L'activació és el que pagueu vosaltres a
> qui manté la plataforma. El que cobreu vosaltres als participants és una altra cosa, va a
> **Cobraments**, i es factura amb les vostres dades fiscals i la vostra numeració. Els dos
> sistemes són separats i no es barregen mai.

## Reglament de la cursa

**Configuració → Reglament** conté el text del reglament, que es publica a `/reglament` i
s'enllaça des del peu de pàgina (**La cursa**). Hi trobareu un reglament ja redactat amb
dotze apartats —participació, inscripcions, dorsals, horaris, recorregut, premis,
acompanyants, salut, canvis i suspensió, dades i acceptació—: llegiu-lo i adapteu-lo a com
feu la cursa.

Amb **«Demanar que s'accepti en inscriure's»** activat, al formulari d'inscripció hi
apareix la casella **«Accepto el reglament de la cursa»** (el text es pot canviar), que
és obligatòria i que enllaça al reglament: qui hi faci clic l'obre en una pestanya nova
sense perdre el que ja ha escrit. L'acceptació queda desada amb la inscripció i la veieu a
la fitxa del participant i a l'exportació CSV.

Si desactiveu la casella, la pàgina del reglament continua publicada i enllaçada, però no
es demana acceptar-lo. El text admet els mateixos marcadors que els textos legals
(`{{entitat}}`, `{{cursa}}`, `{{poble}}`, `{{correu}}`, `{{telefon}}`, `{{web}}`).

> Les inscripcions fetes abans d'activar la casella queden marcades com a acceptades: es
> van fer quan encara no existia.

## SEO: sortir bé a Google

**Configuració → SEO i cercadors** és on es diu com ha de sortir el web als cercadors i
què es veu quan algú el comparteix per WhatsApp, Facebook o X.

| Camp | Per a què serveix |
|---|---|
| **Títol per a cercadors** | El títol de la portada als resultats de Google. Si es deixa buit, s'hi posa el nom del web i el lema. Entre 50 i 60 lletres. |
| **Descripció per a cercadors** | Les dues línies que Google ensenya sota el títol. Entre 120 i 160 lletres. |
| **Imatge destacada per a xarxes socials** | La foto que surt quan es comparteix un enllaç del web. Apaisada i de 1200×630 píxels. Si no n'hi ha, es fa servir la del banner de la portada. |
| **Descripció de la imatge destacada** | Què es veu a la foto, per a qui no la pot veure. |
| **Paraules clau** | Separades per comes. Google fa anys que no les té en compte per posicionar; s'envien a les dades estructurades i encara les llegeixen alguns cercadors. |
| **Compte d'X** | Amb arrova. Surt a la targeta que es veu quan es comparteix una pàgina. |
| **Enviar dades estructurades** | Explica a Google, en el format que entén (schema.org), que això és una cursa, quin dia és i on. És el que fa que pugui sortir a la fitxa d'esdeveniments. |
| **Demanar que no s'indexi** | Amaga el web de tots els cercadors sense treure'l de circulació. Per a còpies de proves. |
| **Verificació de Google Search Console / Bing** | El codi que donen aquestes eines per demostrar que el web és vostre. |

Cada pàgina del web ja porta, sense haver de fer res:

- el **títol** i la **descripció** propis (els d'aquell apartat, no els de la portada);
- l'**adreça canònica**, que evita que la mateixa pàgina compti dues vegades;
- les etiquetes d'**Open Graph** i la **targeta d'X** per compartir-la;
- el **camí de molles de pa** (Inici → apartat) que Google ensenya sobre el títol;
- a les **preguntes freqüents**, les preguntes i respostes en el format que Google pot
  ensenyar desplegades al resultat.

### El mapa del web i el robots.txt

- `/sitemap.xml` es fa sol amb les pàgines que hi ha publicades: si els resultats no
  s'han publicat o el reglament és buit, aquelles adreces no hi surten. Cada adreça
  porta la data de l'últim canvi.
- `/robots.txt` deixa fora el panell, les pàgines que demanen un codi per correu i els
  dorsals i tiquets de cadascú, i diu on és el mapa.
- Amb **«Demanar que no s'indexi»** marcat, o amb el web **en preparació**, el mapa
  desapareix i el `robots.txt` tanca el web sencer.

### Per donar-lo d'alta a Google

1. Entreu a [Google Search Console](https://search.google.com/search-console), afegiu-hi
   el domini del web i trieu la verificació per **etiqueta HTML**.
2. Enganxeu el codi al camp **Verificació de Google Search Console** i deseu.
3. Torneu a Search Console i premeu **Verificar**.
4. A **Sitemaps**, afegiu-hi `sitemap.xml`.

Els webs de la plataforma ja s'enllacen des del llistat de `crosescolar.cat` i surten al
seu mapa del web, de manera que Google els acaba trobant igualment; amb Search Console,
però, sabreu amb quines cerques us troba la gent.

> El web no porta cap galeta de seguiment ni cap analítica per defecte. Si en voleu,
> ompliu **Identificador d'analítica** a **Dades de la cursa** i reviseu la política de
> privacitat, que ara diu que no n'hi ha.

## Textos legals

**Configuració → Textos legals** conté l'**avís legal** i la **política de privacitat** que
es publiquen a `/avis-legal` i `/privacitat`. Hi trobareu uns textos ja redactats a partir
del que fa aquest web: qui organitza la cursa, quines dades es demanen a la inscripció,
qui hi té accés, quant de temps es guarden i quins drets té la gent.

Dins d'aquests dos textos podeu escriure marcadors, que se substitueixen sols en
publicar-se:

| Marcador | Què hi posa |
|---|---|
| `{{entitat}}` | L'entitat responsable |
| `{{cursa}}` | El nom del web |
| `{{poble}}` | La població |
| `{{correu}}` | El correu de contacte, ja enllaçat |
| `{{telefon}}` | El telèfon de contacte |
| `{{web}}` | L'adreça del web |

Així, quan canvieu el correu o el telèfon a **Dades de la cursa**, els textos legals no es
queden antics.

> Els textos diuen que el web **no fa cap cobrament en línia**. Si algun dia activeu el
> pagament amb targeta a **Configuració → Pagaments (Stripe)**, reviseu-los: caldrà
> explicar-hi quines dades hi intervenen. I, com qualsevol text legal, val la pena que el
> llegeixi algú de l'entitat abans de publicar-lo.

## Consells

- **Els textos amb format s'escriuen amb l'editor visual** (el mateix dels enviaments de
  correu): el que veieu mentre escriviu és com quedarà al web. La barra de dalt té
  negreta, cursiva, títols, llistes i enllaços; el botó **&lt;/&gt; HTML** deixa veure i
  tocar el codi per a qui s'hi vulgui posar, i el text enganxat d'un altre lloc entra
  sense format. Hi són tots: la portada, el punt de recàrrega, les categories, el
  reglament, les inscripcions, els resultats, l'avís legal i la privacitat, i també les
  descripcions dels recorreguts, els premis, els blocs destacats i les preguntes
  freqüents. Es desa com a HTML senzill —`<p>`, `<strong>`, `<em>`, `<ul>`, `<li>`,
  `<a>`, `<h2>`, `<h3>`— i qualsevol codi perillós s'elimina automàticament.
- Totes les llistes es poden **reordenar arrossegant** les files.
- **Sistema → Registre** mostra qui ha fet cada canvi.
- **Sistema → Correus** mostra els correus enviats i permet fer una prova d'enviament.
- Quan falten menys de 45 dies per a la cursa, el **tauler** us ensenya un repàs del
  que encara no està a punt: la data i l'hora, el lloc i el mapa, les categories i els
  recorreguts, si el web encara està amagat, si els correus estan en mode d'assaig, si
  la inscripció es tanca més tard que el mateix dia de la cursa i si heu pujat la
  maqueta del dorsal. No és cap obligació: cada línia porta un botó per mirar-s'ho i,
  si ja ho teniu decidit així, no cal fer-ne cas. Quan passa la cursa, desapareix.
- Si perdeu la contrasenya, qui manté la plataforma us pot enviar un **enllaç per
  entrar** al correu: serveix un sol cop, caduca en un parell d'hores i en prémer-lo
  us podreu posar una contrasenya nova. Si algun dia hi entren des de la plataforma
  per donar-vos suport, ho veureu a **Sistema → Registre**.
- **Sistema → Les meves dades** us descarrega **tot el que hi ha al web** en un sol
  fitxer ZIP: un full de càlcul per cada llista (inscripcions, resultats, categories,
  comandes, configuració…), una còpia completa de la base de dades per si algun dia
  voleu muntar el web en un altre servidor, i les imatges i documents que heu pujat.
  Ho podeu fer tantes vegades com vulgueu i no cal demanar-ho a ningú. Compte on el
  deseu: hi ha dades personals de les famílies inscrites.
- Aquest mateix fitxer serveix per **traslladar el cros a un altre servidor**: qui
  el rebi només l'ha de pujar en crear la instal·lació nova i hi arriba tot, també
  els comptes del panell amb les seves contrasenyes. El web d'origen no es toca.
