# Registre de canvis

El format segueix [Keep a Changelog](https://keepachangelog.com/ca/1.1.0/)
i el versionatge semàntic.

## [1.53.0] — 2026-12-14

### Afegit
- **Guia d'ús a `guia.esportweb.cat`**, per a qui organitza una cursa: com es
  crea el web, com es prepara (dades, categories, inscripcions, dorsals,
  cobraments, correus), què es fa el dia de la cursa (inscripcions a la taula,
  arribades, resultats, llistats per imprimir, punt de recàrrega) i després.
  Disset capítols amb captures de pantalla, cercador, índex de cada pàgina,
  versió sencera per imprimir o desar en PDF, mode fosc i adaptada al mòbil.
  - La serveix la mateixa plataforma al subdomini `guia` del domini principal
    (des dels altres dominis hi porta): no cal cap servidor, DNS ni
    certificat a part, i no toca la base de dades.
  - S'hi arriba des del menú del panell de cada web (**Guia d'ús**), del peu
    de les pàgines de la plataforma i de la pàgina «Ja teniu el vostre web».
  - `guia` i `guide` passen a ser subdominis reservats.
- Una inscripció nova feta des del panell sense categoria la rep segons l'any
  de naixement, com les del web. Abans quedava «Sense assignar» i, el dia de la
  cursa, el corredor no sortia a cap classificació.
- **La plataforma es pot instal·lar en un servidor amb CloudPanel**, i portar-hi
  des del servidor d'ara. Guia pas a pas a `docs/cloudpanel.md`.
  - `tools/instalar-cloudpanel.sh`: crea el web a CloudPanel (o fa servir el que
    hi hagi), hi copia el codi, prepara les bases de dades amb les credencials de
    CloudPanel, deixa els permisos com els seus, posa les feines automàtiques i
    escriu el vhost per enganxar-lo a CloudPanel. Amb `--trasllat` porta tot el
    que hi havia en un altre servidor.
  - `tools/traslladar.sh`: al servidor d'ara, fa un sol paquet amb la base de
    dades de la plataforma i la de cada cros, i les carpetes `tenants/`,
    `uploads/` i `storage/`.
  - El vhost atén tots els dominis i els seus subdominis des d'un sol web de
    CloudPanel, i cada cros troba els seus fitxers pujats.
  - `esportweb-certificat` demana el certificat de comodí per DNS de Cloudflare
    i l'instal·la al web de CloudPanel; es renova sol. Al tauler, l'ordre per
    renovar o ampliar el certificat és aquesta, i no `certbot --nginx`, que
    trencaria la configuració de CloudPanel.
- `tools/instalar-cron.sh --php` (el PHP que fa les feines) i `--cron-d` (les
  feines a `/etc/cron.d/esportweb`, que és on van sempre a CloudPanel: el
  crontab de l'usuari, CloudPanel el reescriu sencer).

### Seguretat
- La renovació del certificat, que corre com a root, ja no executa el guió de
  `tools/` (que el web pot reescriure en actualitzar-se) sinó una còpia de root a
  `/usr/local/sbin`, i desa el seu estat sense seguir enllaços que s'hi hagin
  pogut deixar. Torneu a executar `sudo bash tools/instalar-cron.sh` en els
  servidors que ja funcionen perquè el cron passi a la còpia de root.

### Canviat
- L'assistent d'instal·lació de la plataforma fa servir el sòcol de la base de
  dades que ha trobat l'instal·lador, també per als webs nous.
- Els avisos del panell ja no parlen de `www-data`: el cron i l'usuari del web
  depenen del servidor.
- **«Desenvolupat per Octavi Rodríguez»**, al peu de totes les pàgines de la
  plataforma i dels webs de les curses, enllaça a https://www.soportic.es (en
  una pestanya nova) en lloc d'obrir un correu. Als webs de les curses, el camp
  de Legal és ara «Web de qui ha fet el web».
- `esportweb.cat/admin` (i qualsevol camí a sota) porta al panell de
  superadministració, que és a `admin.<domini>`, en lloc de donar un 404.

### Corregit
- Els dies que falten per a la cursa (tauler del web, repàs de la preparació i
  llista de curses de la portada) en comptaven un de menys quan hi havia un
  canvi d'hora pel mig.

## [1.52.0] — 2026-10-13

### Corregit
- **Falsa alarma «Adreces que apunten a un altre servidor»** quan el servidor
  es diu com un dels dominis: l'`/etc/hosts` hi posa el nom apuntat a
  `127.0.1.1` i el resolutor local (systemd-resolved) el contesta abans de
  preguntar al DNS. Una resposta del mateix servidor ja no es pren per un altre
  servidor; `php tools/platform.php dns` la marca i diu com arreglar-ho, i si és
  el domini principal el tauler explica què cal tocar de l'`/etc/hosts`.

## [1.51.0] — 2026-10-13

### Corregit
- **Els enviaments programats no sortien als servidors instal·lats amb
  l'instal·lador**: no posava la feina dels enviaments al cron (només la
  vigilància, les còpies, el repàs i la purga), i el panell avisava que «el cron
  dels enviaments no passa». Ara l'hi posa.
- `tools/platform.php` acaba amb error, i no com si hagués anat bé, quan no hi
  ha cap plataforma configurada.

### Afegit
- **`tools/instalar-cron.sh`**: posa (o torna a posar) totes les feines
  automàtiques al cron amb una sola ordre, com a root:
  `sudo bash /var/www/crosescolar/tools/instalar-cron.sh`. No toca cap altra
  línia del cron, es pot repetir i, en acabar, fa la primera passada dels
  enviaments. Per als servidors que ja funcionen, és l'únic que cal fer.
- L'avís del panell quan el cron dels enviaments no passa dona aquesta ordre,
  amb la carpeta del servidor.
- **«Envia'l ara»** a l'editor d'un enviament programat: surt al moment, sense
  esperar l'hora ni el cron.

## [1.50.0] — 2026-10-13

### Afegit
- **On arriben els avisos de contacte nou**, al panell de superadministració,
  a Configuració → Contacte. Cada domini pot tenir la seva adreça; si es deixa
  buida, els missatges van a l'adreça d'avisos del correu d'aquell domini.

### Canviat
- **On arriben els avisos de tiquet nou** (Configuració → Opcions del suport)
  explica què hi arriba: cada tiquet nou i cada resposta d'un client. Un
  departament amb adreça pròpia continua tenint preferència.

### Corregit
- Les sol·licituds, els contactes i els tiquets que no tenien adreça pròpia
  anaven a l'adreça del fitxer de la instal·lació i no feien cas de la que es
  posa a Configuració → Correu → On arriben els avisos. Ara hi van.

## [1.49.0] — 2026-10-13

### Afegit
- **El menú lateral es pot plegar**, al panell de superadministració i al panell
  de cada web. El botó **Redueix el menú**, a baix de tot del menú, el deixa
  estret (72 px) amb només les icones; **Amplia el menú** el torna a obrir.
  També es fa amb **Ctrl+B** (⌘+B al Mac).
- Amb el menú plegat, passar per sobre d'una icona (o arribar-hi amb el
  teclat) en mostra el nom, els comptadors queden com un punt sobre la icona i
  els títols dels apartats passen a ser una ratlla.
- Cada panell recorda com el vau deixar, en aquell navegador, també en tornar a
  entrar. Al mòbil el menú funciona igual que abans.

## [1.48.0] — 2026-10-12

### Canviat
- **El correu dels webs de la plataforma el porta la plataforma.** Al panell de
  cada web, Configuració → Correu electrònic ja no deixa triar el mètode
  d'enviament, el servidor SMTP, el remitent ni els correus per tanda: només
  **Respondre a** i **Avisos a l'organització**. La pantalla explica per on
  surten els correus i amb quin remitent.
- Els correus d'un web de la plataforma surten sempre pel servidor de correu del
  seu domini, encara que el web en tingui un altre de desat d'abans, i el nom del
  remitent és sempre el nom del web (el de Configuració → General).
- Tampoc no es poden canviar enviant els camps a mà: el formulari només desa
  els que surten a la pantalla.
- **El límit de correus per hora de cada domini és de tots plegats**: compta
  els enviaments del panell i els que fan els webs dels clients a les seves
  inscripcions, que surten pel mateix servidor. Quan s'hi arriba, l'enviament
  d'un web s'espera i ho diu, i continua sol si es deixa la pantalla oberta,
  sense repetir cap correu. Les confirmacions i els avisos d'un en un no es
  paren mai.
- Els webs instal·lats tots sols, fora de la plataforma, ho conserven tot com
  fins ara.

## [1.47.0] — 2026-10-12

### Afegit
- **Editor visual de correus als Enviaments del Panell de Superadministració.**
  És el del Mailing del Tauler de Gestió: els blocs (capçalera, títol, text,
  imatge, botó, enllaç, requadre, columnes, imatge i text, separador, espai i
  peu) s'arrosseguen al correu, el text s'escriu a sobre i les opcions del
  bloc són a la dreta. Desfer i refer, historial de versions amb «Recupera»,
  previsualització a l'ordinador i al mòbil, i prova a la pròpia adreça.
  El correu surt bé a l'Outlook per a Windows, al Gmail i al mòbil.
- Dos blocs propis de la plataforma: **Cursa** (copia un web del directori) i
  **Novetat**.
- **Plantilles base** (Comunicat, Novetats, Recordatori) que agafen el logotip
  i els colors del domini que envia.
- **Camps personals** al text, a l'assumpte i als enllaços: `{{nom}}`,
  `{{entitat}}`, `{{correu}}`, `{{web}}`, `{{plataforma}}`, `{{any}}`.
- **Enviar ara o programar-lo** per a un dia i una hora. Estats nous:
  esborrany, programat, s'està enviant, en pausa, enviat i aturat, i es poden
  arxivar. Pàgina de seguiment amb el progrés, a qui ha arribat i a qui no, i
  com ha anat.
- **Des de quin domini surt**: el seu servidor de correu, el remitent i els
  colors. Les administradores i els clients, per defecte, només els del domini
  triat, amb l'opció d'enviar-lo als de tots els dominis.
- **Feina del cron `php tools/platform.php enviaments`**, cada cinc minuts:
  comença els programats i envia les tandes. El tauler avisa si no passa.
- **Límit de correus per hora** per a cada domini (Configuració → Correu).
- **Pausa automàtica** quan en una tanda no en surt cap, amb l'error.
- **La baixa dels enviaments**: un enllaç per persona al peu de cada correu i
  la capçalera `List-Unsubscribe` amb la baixa d'un sol clic. Qui es dona de
  baixa no rep cap més enviament del panell.
- **IA a l'editor** (Configuració → Intel·ligència artificial): textos amb
  Claude o OpenAI i imatges amb OpenAI, també a partir d'imatges de
  referència. Botó per provar les claus.

### Canviat
- Els enviaments d'abans es conserven; els esborranys passen a l'editor amb el
  seu text en un bloc.

### Tret
- L'editor de la capçalera i el peu en HTML (Enviaments → Plantilla): ara ho
  fan les plantilles base.

### Corregit
- Les peticions JSON del panell ja no es prenen per un formulari massa gran
  que el servidor ha descartat.

## [1.46.0] — 2026-10-06

### Canviat
- **L'avís de «fa dies que no es copia» diu per què.** El tauler del Panell de
  Superadministració distingeix els dos casos, que s'arreglen de manera
  diferent:
  - la feina de les còpies no passa (o no ha passat mai): cal mirar el cron de
    `www-data`;
  - la feina passa, però la còpia d'alguna instància falla: es diu de cada una
    quin error ha donat, amb l'enllaç a la seva fitxa.
- Cada còpia fallida queda apuntada al registre de la instància, amb el motiu.
  Abans només sortia per la pantalla del cron.

## [1.45.0] — 2026-10-06

### Corregit
- **Correus que Microsoft (Outlook, Hotmail, Microsoft 365) rebutjava.** Un
  nom de remitent amb comes, parèntesis o punts (per exemple «Cros Escolar, La
  Granada») sortia sense cometes, i la capçalera semblava portar dues adreces.
  La majoria de servidors ho deixen passar, però Microsoft rebutja el correu
  (550 5.7.512). Ara aquests noms van entre cometes. Els noms amb accents van
  codificats sencers, amb comes incloses.
- Els assumptes llargs amb accents van partits en trossos de la mida que diu
  la norma, en comptes d'un sol bloc massa llarg.
- La còpia oculta (Bcc) ja no apareix a les capçaleres del missatge quan
  s'envia per SMTP: només la reben, sense que es vegi.
- L'identificador del missatge (Message-ID) porta el domini de qui envia.

### Afegit
- Proves de com es construeix un correu, línia per línia, amb un servidor SMTP
  de prova (`tests/mailer.php`).
- A la guia del correu (`docs/correu.md`), què fer quan no arriben a Microsoft:
  els codis de devolució més habituals i com resoldre'ls.

## [1.44.0] — 2026-10-06

### Afegit
- **Un servidor de correu per domini.** A Configuració → Correu del Panell de
  Superadministració, cada domini (crosescolar.cat, esportweb.cat…) té la seva
  pestanya amb el seu remitent, el seu servidor SMTP i on li arriben els avisos.
  Tot el que és d'un domini surt pel seu servidor:
  - la pàgina pública i els formularis d'aquell domini;
  - tots els webs de les curses que hi són (`*.crosescolar.cat` pel de
    crosescolar.cat, `*.esportweb.cat` pel d'esportweb.cat), amb el nom de
    cada web com a remitent;
  - el que el panell escriu als clients d'aquell domini: la benvinguda, els
    enllaços d'accés, les respostes de suport i les sol·licituds.
- **Guia per preparar el SPF, el DKIM i el DMARC** de cada domini
  (`docs/correu.md`).
- El registre de correus apunta també l'adreça de qui envia.

### Canviat
- Un domini que encara no té el correu escrit fa servir el que hi havia per a
  tota la plataforma, de manera que en actualitzar tot continua sortint com
  abans fins que es configura el segon servidor.
- El nom de qui envia, si es deixa en blanc, és el de la pàgina de cada domini.
- La prova de correu del panell diu per què ha fallat, si falla.

## [1.43.0] — 2026-10-06

### Afegit
- **El formulari d'alta diu al moment si l'adreça triada està lliure.** Mentre
  s'escriu el subdomini, a sota surt si es pot fer servir o si ja és d'un altre
  web (o està reservat, o no és vàlid), sense haver d'enviar el formulari. Si
  no està lliure, en proposa una de semblant (`-2`, `-3`… o amb l'any) que es
  posa amb un clic, i el formulari no s'envia fins que se'n tria una de bona.
  Si es deixa en blanc, diu quina sortirà del nom.

- **Tornar a enviar el correu de benvinguda.** Si no arriba, la pantalla que
  surt després de l'alta té el botó «No m'ha arribat: torneu-me'l a enviar»
  (un cop per minut, tres vegades com a molt). A la fitxa de la instància, al
  Panell de Superadministració, també hi ha el botó «Tornar a enviar el correu
  de benvinguda» mentre el correu no estigui validat.
- **La plataforma apunta els correus que envia** i si han sortit o no. A la
  fitxa de cada instància hi ha els últims que s'han enviat a qui l'administra,
  amb el motiu si n'hi ha cap que no ha sortit.
- Nou mètode d'enviament per als webs de les curses: **«El servidor de correu
  de la plataforma»**. Els correus surten pel servidor SMTP de la plataforma,
  amb el nom del web com a remitent, l'adreça de la plataforma i les respostes
  adreçades a qui organitza la cursa.

### Canviat
- Si es deixa l'adreça en blanc i la que surt del nom ja és d'un altre, l'alta
  fa servir una de semblant en comptes de tornar el formulari amb un error en
  un camp que no s'havia omplert.
- **Els webs nous envien pel servidor de correu de la plataforma.** Fins ara
  naixien amb la funció mail() del servidor i cap SMTP, i els correus que
  envia el mateix web (codis d'accés de les famílies, confirmacions
  d'inscripció, correus de prova…) podien no arribar o anar a parar al correu
  brossa. En actualitzar, els webs de la plataforma que encara tenien això de
  sèrie (mail() i cap servidor SMTP escrit) passen a fer servir el de la
  plataforma. Els que tenen el seu propi SMTP el conserven.
- Quan un correu no surt, el panell diu per què (la resposta del servidor de
  correu) en comptes d'un «reviseu la configuració» genèric. Això inclou l'alta
  d'un web nou, que abans donava el correu per enviat passés el que passés.

### Corregit
- El correu de benvinguda deia que, si l'enllaç caducava, se'n podia demanar
  un de nou a la pantalla d'accés, però allà no hi ha aquesta opció. Ara diu
  que ens escriguin.

## [1.42.0] — 2026-10-05

### Afegit
- **Les webs públiques de la plataforma, preparades per als cercadors i per als
  assistents d'IA** (ChatGPT, Claude, Perplexity…), a cada domini:
  - Dades estructurades a cada pàgina: l'organització, amb el correu i la pàgina
    de contacte; el web; el servei i el que fa; les curses del llistat com a
    esdeveniments esportius, amb data, poble i l'adreça real de cada web; i la
    pàgina de contacte com a tal.
  - **`/llms.txt`**: un resum de tot el web en text pla —què és, què fa, les
    preguntes freqüents, les curses publicades i on escriure—, en el format de
    llmstxt.org, que és el que llegeixen els assistents d'una tirada.
  - El `robots.txt` dona pas explícitament als assistents que busquen per
    respondre i als que llegeixen per aprendre, cadascun amb el seu grup, i diu
    on és el resum.
- A Configuració → SEO i cercadors: quins assistents hi poden entrar (tots,
  només els que busquen, o cap) i la **verificació de Bing Webmaster Tools**,
  que és l'índex on busca ChatGPT quan navega.

### Canviat
- En compartir l'enllaç, la targeta porta la imatge gran del banner en comptes
  del logotip, si n'hi ha.
- Els cercadors poden fer servir fragments sencers de les pàgines per citar-les.

## [1.41.0] — 2026-10-05

### Afegit
- **Pàgina de Contacte a les webs públiques de la plataforma**, a `/contacte`
  de cada domini. Formulari amb nom i cognoms, entitat, correu, telèfon,
  missatge, l'acceptació de la privadesa i, a part, la de rebre novetats. El
  menú i el peu hi porten, i també hi va al mapa del web.
- **Captcha propi**, sense cap servei de fora: una imatge amb cinc caràcters
  que dibuixa el mateix servidor i que serveix un sol cop, amb un enllaç per
  demanar-ne un altre. Al costat, un camp parany per als robots, un temps mínim
  per omplir el formulari i un màxim de cinc missatges per hora per adreça.
- **Apartat «Contacte» al Panell de Superadministració**, amb la xifra dels
  missatges per llegir al menú. Cada missatge diu de quin domini ve i es pot
  marcar com a respost, arxivar, cercar, esborrar i respondre per correu. Per
  cada missatge nou arriba també un avís a l'adreça d'avisos de la plataforma.
- Els textos de la pàgina es configuren per a cada domini, a Configuració →
  Contacte, on també es pot desactivar en un domini concret.

### Canviat
- El botó «Pregunta'ns el que et calgui» de la pàgina de funcionalitats porta
  ara a la pàgina de contacte, en comptes d'obrir el programa de correu.
- El text de privadesa de sèrie explica què es fa amb les dades del formulari
  de contacte.

## [1.40.0] — 2026-10-05

### Corregit
- **Al llistat de curses de la plataforma, tots els quadres portaven al domini
  principal.** La consulta del llistat no llegia el domini de cada web, de manera
  que una cursa de `crosescolar.cat` s'hi anunciava com a `esportweb.cat`, tant a
  l'enllaç com a l'adreça que s'hi llegeix. Ara cada quadre porta a l'adreça real
  del seu web.
- Les instàncies d'abans que la plataforma tingués més d'un domini no en tenien
  cap d'apuntat a la fitxa. En repassar-les, el domini s'agafa ara de la
  configuració del mateix web, que és qui ho sap de cert.

### Afegit
- **La imatge de fons de la portada de cada cursa, al seu quadre del llistat.**
  La serveix el web del client, retallada perquè ompli el quadre sense
  deformar-se i amb una ombra perquè l'etiqueta es llegeixi a sobre. Sense
  imatge, o si ja no hi és, hi queda el verd de sempre. Tots els quadres fan la
  mateixa alçada, en tinguin o no.
- Quan el client canvia la imatge de la portada des del seu panell, la
  plataforma ho sap al moment; no cal esperar el repàs de la nit.

## [1.39.0] — 2026-10-05

### Afegit
- **Tornar a donar d'alta una instància donada de baixa**, amb un botó a la
  seva fitxa del panell de superadministració. Donar de baixa un web no
  n'esborra les dades fins al cap de 90 dies: mentre hi siguin, es pot desfer i
  el web es torna a servir tal com estava, amb les inscripcions i els resultats
  que tenia. Passats els 90 dies ja no hi ha res a recuperar i el botó no surt.
- **Importar les dades d'un altre web a sobre d'una instància que ja existeix.**
  És el mateix paquet que serveix per donar d'alta un web a partir d'un que ja
  hi era, però ara es pot buidar en una instància feta: el web es queda amb la
  seva adreça, la seva base de dades i la seva configuració, i les dades passen
  a ser les del paquet. Els enllaços que apuntaven a l'adreça d'origen es
  canvien per la d'aquest web.
  - Cal escriure l'adreça de la instància per confirmar-ho, com en donar de
    baixa: el que hi havia es perd.
  - **Abans de tocar res se'n fa una còpia de seguretat.** Si la còpia falla, no
    s'importa res.
  - Qui consta com a administrador de la instància hi continua constant encara
    que el paquet no el porti, de manera que no es queda ningú fora de casa.

## [1.38.0] — 2026-10-03

### Afegit
- **Avís emergent amb icona**, a Configuració → Avisos. Una finestra de fons
  blanc amb una icona dins d'un cercle gris clar i el text que s'hi escrigui.
  Es tanca com el cartell de la portada —amb la creu, clicant a fora o amb la
  tecla d'escapada— i, a diferència d'aquell, surt a qualsevol pàgina del web i
  no demana cap imatge.
- Sis icones per triar: **alerta, informació, perill, important, calendari i
  bandera**, amb el color del dibuix a gust de cadascú. Al panell es trien d'un
  mosaic on es veuen dibuixades, no d'una llista de noms.

### Canviat
- Les finestres emergents del web van **en cua**: si hi ha el cartell i l'avís
  alhora, se'n veu una de sola i la següent s'obre en tancar-se l'anterior. Dos
  diàlegs oberts al mateix temps s'amagaven l'un a l'altre.

## [1.37.0] — 2026-10-03

### Afegit
- **Vista prèvia dels resultats.** Qui té la sessió iniciada pot obrir la pàgina
  pública de resultats abans de publicar-la, i també descarregar-ne els PDF, per
  provar el sistema de cap a cap. Als visitants la pàgina continua sense existir
  i els cercadors no la indexen. A sobre hi surt una franja que ho recorda, amb
  un botó per publicar-la des d'allà mateix, i al panell hi ha el botó **Vista
  prèvia** al costat de **Publicar al web**.
- **Logotips dels patrocinadors al peu del PDF dels resultats**, amb una casella
  a Configuració → Resultats. Hi surten tots els patrocinadors actius que tinguin
  logotip, al peu de cada full, en una sola línia i tots a la mateixa alçada:
  l'amplada de cadascun la mana la seva proporció, de manera que no se'n deforma
  cap, i si n'hi ha molts s'empetiteixen tots alhora perquè la línia hi càpiga.

### Corregit
- El motor de PDF incrustava una còpia de la mateixa imatge cada vegada que es
  dibuixava. Amb un peu de pàgina repetit a vint fulls, el fitxer duia vint
  còpies de cada logotip. Ara cada imatge hi va un sol cop.
- Les dates del cros d'exemple eren fixes i, en passar el dia, les inscripcions i
  la venda de tiquets quedaven tancades en una instal·lació de demostració
  acabada de fer. Ara es compten des del dia que es munta.

## [1.36.0] — 2026-09-29

### Corregit
- **Un web acabat de crear ensenyava les dades del Cros Escolar La Granada.**
  El nom de la cursa, el lloc, l'entitat organitzadora, els textos legals i fins
  i tot el punt del mapa venien de fàbrica amb els d'aquell cros, que és el que
  va estrenar aquest codi. Un client que es donava d'alta es trobava el web d'un
  altre. Ara els valors de fàbrica són buits i aquelles dades han passat als
  continguts d'exemple, que només es creen si es demanen.
- La pàgina de «web en preparació» diu només que s'està preparant i el nom que
  el client ha indicat en registrar-se; si encara no hi ha cap text escrit, se'n
  diu un de sol que val per a qualsevol cursa.
- Les migracions de continguts ja no omplen els textos legals ni el punt del
  mapa d'una instal·lació que encara no té res escrit: només hi toquen quan hi
  ha el text antic a substituir.
- Al peu de pàgina i a les «dades pràctiques» de la portada ja no hi surten
  files buides, i el copyright porta l'entitat del client (o, si no n'hi ha, el
  nom del seu web).
- Arreu del codi, quan no hi havia nom de web hi sortia «Cros Escolar La
  Granada»: ara hi ha una sola funció, `site_name()`, que no anomena cap cursa.

### Canviat
- En donar d'alta un web, se li escriu el **poble i l'entitat del client** (les
  úniques dades que en sabem del registre) i el nom de qui envia els correus,
  que passa a ser el nom del web.
- La sanefa de vinyes ve apagada de sèrie: és del Penedès, no de tothom.
- Els textos de fàbrica que parlaven de l'AFA, de l'escola o de la zona
  esportiva ara parlen de l'organització i del lloc de sortida.

## [1.35.1] — 2026-09-29

### Corregit
- **L'avís de Stripe de la plataforma es descartava si el pagament s'havia fet
  des del panell.** Només entenia els esdeveniments de `checkout.session`, i el
  formulari de la targeta en fa servir de `payment_intent`. Era just el cas que
  el webhook ha de tapar: qui paga i tanca la pestanya abans de tornar. Ara
  entén els dos i l'adreça del cobrament es troba també pel PaymentIntent.
- **La pantalla d'accés al panell sortia amb la lletra del navegador.** La
  tipografia era només a `body.admin` i aquella pantalla no porta la classe;
  també li faltava treure el marge del navegador, que li deixava barra de
  desplaçament.
- Als correus de la plataforma hi sortia el nom del domini que s'hagués servit
  l'últim. Ara hi surt sempre la marca del domini principal, que és com es diu
  la plataforma.

### Afegit
- La pantalla d'accés al panell porta de fons la **imatge de la portada de la
  plataforma**, amb el vel verd a sobre. Es va a buscar un cop al dia i es desa;
  si la plataforma no respon, la pantalla es queda amb el degradat de sempre.
- `docs/stripe.md` explica el **Stripe de la plataforma** a part del de cada
  client: les claus, el webhook amb els sis esdeveniments que cal escoltar, com
  provar-ho i una taula de símptomes.

## [1.35.0] — 2026-09-29

### Afegit
- **La retenció d'IRPF només s'aplica a qui ha de retenir.** Qui reté és qui
  paga, i només ho fan les persones jurídiques (entitats, clubs, AFA, empreses).
  A un **particular** no se li reté mai: encara que la retenció estigui activada
  al panell, la seva factura és base + IVA i el total que paga és més gran.
- **Al registre es diu quina mena de client s'és**: entitat (persona jurídica) o
  particular (persona física). Queda a la seva fitxa i és el que decideix la
  retenció. El superadministrador ho pot corregir a la fitxa del web, i tant el
  llistat de clients com la fitxa de cada cobrament ho diuen.
- La decisió **es congela al cobrament**: `payer_kind`, `irpf_rate` i
  `irpf_cents` guarden el que valia aquell dia, de manera que corregir la fitxa
  d'un client no toca cap factura ja emesa.
- La configuració del plà ensenya els **dos totals**, el d'una entitat i el d'un
  particular, mentre s'escriu el preu.

### Canviat
- Els clients que ja hi eren neixen com a entitat, que és el que se'ls estava
  aplicant fins ara.

## [1.34.3] — 2026-09-29

### Corregit
- **Els guions de consola perdien el permís d'execució a cada actualització.**
  L'actualitzador posava `0644` a tot, de manera que després d'actualitzar el
  cron de root ja no podia executar `tools/renovar-certificat.sh` i el
  certificat deixava de renovar-se sense que ho digués ningú. Ara els `.sh` es
  copien amb `0755`.

## [1.34.2] — 2026-09-29

### Corregit
- **L'ordre per renovar el certificat comodí deixava dominis fora.** Amb més
  d'un domini a la plataforma, només hi posava el principal: seguir-la hauria
  deixat l'altre domini sense cobrir. Ara hi van tots, amb el seu comodí, i
  demana el `--cert-name` en comptes d'endevinar-lo —encertar-lo malament
  crearia un certificat nou al costat del bo i l'nginx continuaria servint el
  vell.
- **`tools/platform.php certificat` ja no diu de renovar a mà un certificat que
  es renova sol.** Mira com va anar l'última renovació automàtica i només
  ensenya l'ordre manual si de debò cal.

## [1.34.1] — 2026-09-29

### Corregit
- **Un domini afegit més endavant ja no s'endú el text del web que hi havia.**
  L'herència dels textos de sempre és una sola vegada, quan s'actualitza i
  encara no hi ha cap domini escrit. Abans es mirava només si el domini era el
  primer de la llista, de manera que posar `esportweb.cat` al davant li donava
  la portada del cros en comptes de la seva.

## [1.34.0] — 2026-09-29

### Afegit
- **EsportWeb.** El nucli de la plataforma passa a dir-se així i parla de curses
  i activitats esportives en general, no només de cros escolars. Les
  funcionalitats són exactament les mateixes.
- **Una pàgina pública per cada domini.** `esportweb.cat` i `crosescolar.cat`
  són dos webs amb el seu nom, el seu text, la seva imatge i les seves
  preguntes, servits pel mateix codi i editats des del mateix panell: els grups
  de configuració que fan la pàgina pública porten a dalt les pestanyes dels
  dominis. La resta —clients, facturació, correu, suport— és la mateixa per a
  tots, i el panell de superadministració és un de sol, al domini principal.
- **Registre lliure.** Qui vol un web l'omple des de la portada i el té fet al
  moment, triant el subdomini i el domini. No cal que ningú l'aprovi.
- **El correu com a porta.** L'única manera d'entrar al panell acabat de crear
  és el botó «Accedeix al teu Panell d'Administració» que s'hi envia: en
  prémer-lo s'hi entra, es tria contrasenya i l'adreça queda validada. Al panell
  de superadministració, qui encara no l'hagi premut surt com a «Correu per
  validar».
- **Avís de web no publicat** a dalt de tot del panell del client, amb el preu i
  el botó per publicar-lo.
- **Pagament amb targeta sense sortir del web.** La pantalla de publicar porta
  el desglossament i el formulari de la targeta allà mateix, dibuixat per
  Stripe.js a partir d'un PaymentIntent. El número de la targeta no passa mai
  pel nostre servidor.
- **IVA i IRPF al cobrament d'activació**, cadascun activable a part. El preu
  del plà passa a ser la base imposable: l'IVA s'hi suma i la retenció d'IRPF
  (15 % per defecte) s'hi resta. El desglossament surt a la configuració, a la
  fitxa del cobrament, al panell del client i a la factura, que explica qui
  ingressa la retenció.
- **Icones d'esport al lloc del logotip.** A l'Aparença del client es pot triar
  una de les 26 icones en comptes de pujar un logotip; la que es tria surt al
  web públic i al panell.

### Canviat
- Un domini secundari ja no mena al principal: és un altre web i s'hi queda.
  Només es continua traient el «www».
- El preu d'activació que ve de fàbrica és de 300 € de base.
- L'apartat «Sol·licituds» de la configuració passa a dir-se «Altes».
- El tauler del client ja no repeteix l'avís de web amagat: ara és a la barra de
  dalt de tot.

## [1.33.0] — 2026-09-29

### Afegit
- **Cobraments al cros, amb la passarel·la que es vulgui.** Stripe, PayPal o el
  TPV de **Redsys**, cadascuna un mòdul que s'activa i es configura a part.
  Només se'n pot tenir una d'activa: tenir-ne dues obertes alhora acaba amb
  mitja comptabilitat en un lloc i mitja en un altre.
- **Les inscripcions es poden cobrar**: tipus d'inscripció amb preu, tria al
  formulari públic i pagament abans de quedar confirmat. Fins llavors la
  inscripció neix pendent, no s'avisa ningú i al llistat del panell hi surt
  marcada.
- **Rebuts i factures del cros, a nom de l'entitat organitzadora**, de les
  inscripcions i dels tiquets. Per emetre factura calen totes les dades
  fiscals; si en falta cap s'emet un rebut. Sèries i numeració pròpies, sense
  forats, i un document emès no canvia mai més.
- **Apartat de cobraments al panell**: llistat amb filtres, fitxa de cada
  cobrament, cobrament en mà, devolucions i descàrrega dels documents. Les
  famílies veuen els seus pagaments i se'n descarreguen els comprovants des de
  «Les meves inscripcions».
- **Pagament d'activació de la plataforma**: donar-se d'alta i preparar el cros
  no costa res, i el pagament arriba el dia de publicar el web. El preu i el
  Stripe es posen al panell de superadministració, que també hi porta els
  pagaments i les factures; el client ho veu i s'ho descarrega des del seu.
- **Pàgina pública de funcionalitats** (`/funcionalitats`), amb la llista
  editable des del panell.

> **Són dos sistemes de facturació separats i no es toquen mai.** El que cobra
> la plataforma va amb les seves dades fiscals i la seva numeració a la seva
> base de dades; el que cobra cada cros, amb les seves i a la seva. A un rebut
> d'un cros no hi surt mai cap dada de la plataforma. Hi ha proves que ho
> comproven llegint el text dels PDF, i `docs/pagaments.md` ho explica.

### Corregit
- Un camp de preu de la configuració es desava tal com s'escrivia («30,00») en
  comptes de convertir-lo a cèntims, de manera que 30 euros es quedaven en 30
  cèntims.

## [1.32.0] — 2026-09-29

### Afegit
- **Suport per tiquets.** Els clients tenen un apartat de **Suport** al seu
  panell: obren una consulta triant departament i prioritat, la conversa
  continua al mateix lloc i les respostes els arriben també per correu. Al
  panell de superadministració hi ha la safata de tots els tiquets, amb
  pestanyes per estat, filtre per departament i cercador; es contesta, s'hi
  deixen **notes internes** que el client no veu mai, i se'n canvia l'estat, la
  prioritat i el departament. Els **departaments** es creen des del panell i
  cadascun pot tenir la seva adreça d'avisos.

> Els tiquets viuen a la base de dades de la plataforma i no a la de cada
> client: qui els ha d'atendre els vol tots en una safata i no anar-los a buscar
> web per web. El panell d'un client hi escriu obrint la connexió de la
> plataforma, que és la mateixa via que el panell ja feia servir per mirar dins
> d'una instància, només que al revés.

- **Enviaments de correu de la plataforma**: als contactes dels clients, a les
  administradores de cada web, a una llista de correu o a adreces escrites a mà.
  S'envien per tandes, amb barra de progrés, i es poden reprendre sense repetir
  cap correu.
- **Llistes de correu** amb nom i entitat. S'hi enganxen adreces una per línia i
  s'accepten les tres maneres com la gent les té apuntades: l'adreça sola, la
  forma `Nom <adreça>` i les columnes d'un full de càlcul. Les repetides no es
  dupliquen i una adreça es pot donar de baixa sense esborrar-la.
- **Editor de plantilla del correu**: la capçalera i el peu en HTML, amb vista
  prèvia i marcadors (`{{nom}}`, `{{entitat}}`, `{{correu}}`, `{{assumpte}}`,
  `{{plataforma}}`, `{{web}}`, `{{any}}`), que també valen a l'assumpte i al cos.

> El marc del correu —la taula que fa que es vegi centrat i s'adapti al mòbil—
> no s'edita a posta: n'hi ha prou amb una etiqueta mal tancada perquè mig món
> el vegi escapçat.

### Canviat
- La plantilla base dels correus ja no ensenya dades de cursa que la plataforma
  no té: cada línia del peu només surt si hi ha què dir-hi.

## [1.31.1] — 2026-09-28

### Corregit
- **La imatge de la portada de la plataforma no es desava.** Hi havia dues
  coses, totes dues del servidor i no del programa:
  - PHP ve de sèrie amb 8 MB per petició i qualsevol foto de mòbil els passa.
    Quan això passa, PHP no es queixa: llença el cos de la petició sencer. Com
    que el testimoni del formulari hi anava a dins, el que sortia era «la
    sessió ha caducat», que despistava del tot. Ara es diu el que passa de
    debò, amb el límit real del servidor, i el camp d'imatge ja avisa abans
    d'enviar res.
  - L'nginx buscava **totes** les pujades dins la carpeta d'un client, i les de
    la plataforma no en pengen de cap: el logotip i la imatge del banner
    donaven 404 encara que fossin al disc. Ara hi ha un `map $host
    $cros_uploads` que distingeix la plataforma dels cros.

### Canviat
- L'instal·lador deixa els límits de PHP a 32 MB per fitxer i 40 MB per
  petició, i escriu el `map` nou de les pujades. Als servidors ja muntats,
  `docs/vps.md` porta les dues ordres per posar-ho al dia.

## [1.31.0] — 2026-09-28

### Afegit
- **La portada de la plataforma es personalitza des del panell**
  (Configuració → La portada): imatge de fons del banner amb l'opacitat del vel,
  la frase de sobre i la de sota el títol, i els tres passos de «Com funciona»,
  que també es poden amagar.
- **Mòdul de preguntes freqüents**: una llista de parelles pregunta i resposta
  que surten a la portada desplegables, sense cap script, i que s'envien als
  cercadors com a `FAQPage` perquè Google les pugui ensenyar obertes al
  resultat.
- **Pàgines legals de la plataforma**: condicions del servei (`/condicions`),
  política de privadesa (`/privadesa`) i política de galetes (`/galetes`), amb
  un esborrany de partida escrit a partir del que fa de debò la plataforma,
  enllaçades al peu i al mapa del web. Admeten els marcadors `{{entitat}}`,
  `{{nif}}`, `{{adreca}}`, `{{correu}}` i `{{web}}`.
- **Avís de galetes**, configurable i sense llibreries de tercers, que es
  recorda al navegador mateix.

> L'avís informa i no bloqueja res perquè el web només fa servir la galeta
> tècnica de sessió, i per a les necessàries la normativa europea demana
> informar, no demanar permís. El dia que s'hi posi analítica, l'avís i la
> política s'han de refer: aleshores caldrà consentiment de debò.

## [1.30.0] — 2026-09-28

### Afegit
- **El panell repassa el DNS.** El que més importa és el **comodí**: sense ell
  els cros que ja hi són funcionen, però cada cros nou necessitaria que li
  creessin el subdomini a mà i, fins llavors, el seu web no existiria per a
  ningú —una avaria que no es veu fins que es dona d'alta el client següent.
  Al tauler hi surt un avís quan no hi ha comodí (amb el registre a punt de
  copiar), quan alguna adreça no existeix al DNS i quan alguna apunta a un
  altre servidor.
- `php tools/platform.php dns` diu a quina IP resol el domini, si hi ha comodí
  i on va a parar cada adreça de la plataforma.

> Les preguntes es fan al DNS de debò i no al sistema: l'`/etc/hosts` del
> servidor sol tenir el seu propi nom apuntat a `127.0.1.1`, i això ha fet
> perdre més d'una tarda.

## [1.29.0] — 2026-09-28

### Afegit
- **El panell vigila el certificat del servidor.** La feina de vigilància obre
  una connexió TLS als dominis de la plataforma i en llegeix la caducitat i els
  noms que cobreix. Al tauler hi surt un avís a partir dels 21 dies, i un altre
  quan hi ha webs de clients que el certificat no cobreix —el cas típic d'haver
  donat d'alta un cros nou amb un certificat per noms. La superadministració
  rep un correu als 21, 7, 3 i 1 dies, amb l'ordre exacta per renovar-lo; quan
  es renova, els avisos es tornen a armar sols.
- `php tools/platform.php certificat` diu quan caduca, qui l'emet, quins noms
  cobreix i què cal executar per renovar-lo o ampliar-lo.
- **Guies per tenir el comodí renovant-se sol**: passant el DNS a Cloudflare
  ([`docs/cloudflare-dns.md`](docs/cloudflare-dns.md), la via recomanada) o amb
  acme-dns muntat al vostre propi servidor
  ([`docs/acme-dns.md`](docs/acme-dns.md)), per si no voleu moure la zona.
- **`tools/renovar-certificat.sh`**, per al cron de root: fa `certbot renew`,
  recarrega l'nginx si cal i deixa escrit com ha anat perquè el panell ho pugui
  ensenyar. Detecta els certificats de validació manual, que no es poden
  renovar sense una persona al davant, i no s'hi entreté. L'instal·lador ja
  deixa la línia posada al cron de root.

> El panell no renova cap certificat ni ho farà: per renovar-ne un cal ser
> root, i el servidor web no ho és ni ho ha de ser. El que fa el panell és
> vigilar i avisar; qui renova és el cron de root.

## [1.28.3] — 2026-09-28

### Corregit
- **Les peticions HEAD es responen com un GET**, sense cos, en comptes de
  contestar que el mètode no val. És el que fan els monitors de disponibilitat
  i eines com `curl -I`, i abans rebien un 400 encara que el web anés bé.

### Canviat
- **L'instal·lador del servidor deixa triar com vol el certificat**: un per a
  cada nom amb `certbot --nginx` (es valida sol, es renova sol i configura
  l'nginx ell mateix) o un de comodí per DNS (cobreix tots els cros, però la
  renovació és manual). Si no se'n posa cap, ara ho diu ben clar —el web
  quedaria sense xifrar— i dona l'ordre exacta per posar-hi el certificat més
  tard, sense haver de tornar a executar l'instal·lador.

## [1.28.2] — 2026-09-28

### Corregit
- **La línia per retallar surt a tots els fulls de dos dorsals**, no només al
  PDF que es descarrega la família: també quan s'imprimeixen els dorsals des del
  panell, encara que els dos dorsals siguin de persones diferents, i també a
  l'últim full si ha quedat a mitges.
- **El dorsal de prova ensenya el full sencer.** Amb «dos dorsals per full»
  activat, la prova mostrava un sol dorsal i mig full en blanc, que semblava que
  el full de dos no funcionés. Ara en porta dos, amb la línia de retallar, tal
  com sortirà de la impressora.

## [1.28.1] — 2026-09-28

### Corregit
- **Dos dorsals per full amb qualsevol disseny.** Fins ara els dos dorsals només
  cabien en un full si el dorsal era apaïsat (un A5 horitzontal): amb un dorsal
  vertical se'n feia un per full, sense línia de retallar. Ara, si el dorsal és
  vertical, el full A4 es posa apaïsat i els dos dorsals van l'un al costat de
  l'altre, amb la línia de punts i les tisores verticals. Això és el que passava
  en canviar un disseny per un altre de forma diferent sense tocar «Gir de la
  maqueta»: el dorsal quedava vertical i el full de dos desapareixia.
- L'avís abans de descarregar el dorsal i el correu de confirmació diuen ara si
  el full va vertical o apaïsat i si els dorsals van un sobre l'altre o un a
  cada banda.
- **El panell explica què sortirà**: a Configuració → Dorsals hi diu quants
  dorsals portarà cada full i de quina mida serà, i avisa quan l'orientació o el
  gir deixen el dorsal de la forma contrària a la maqueta.

### Afegit
- El motor de PDF sap escriure text girat, que és el que fa falta per a
  l'etiqueta «Retalleu per aquí» de la línia de retallar vertical.

## [1.28.0] — 2026-09-27

### Afegit
- **Apartat de SEO al panell del cros** (Configuració → SEO i cercadors): títol i
  descripció per als cercadors, paraules clau, imatge destacada per a xarxes
  socials amb el seu text alternatiu, compte d'X, dades estructurades,
  «demanar que no s'indexi» i els codis de verificació de Google Search Console
  i de Bing. Els textos legals passen a tenir el seu propi apartat
  (Configuració → Textos legals).
- **Cada pàgina diu la seva adreça canònica** i porta les etiquetes d'Open Graph
  i la targeta d'X completes (títol, descripció, imatge amb mida i descripció),
  de manera que compartir un enllaç ensenya la imatge gran.
- **Dades estructurades (schema.org)**: la portada s'explica com una cursa
  (`SportsEvent`) amb el dia, l'hora, el lloc, les coordenades i qui l'organitza;
  les pàgines internes porten el camí de molles de pa, i les preguntes freqüents,
  les preguntes i respostes en el format que Google pot ensenyar desplegades.
- **El mapa del web es fa sol** amb el que hi ha publicat de debò —si els
  resultats no s'han publicat o el reglament és buit, aquelles adreces no hi
  surten— i cada adreça porta la data de l'últim canvi.
- **La plataforma també té `sitemap.xml` i `robots.txt`**, amb el web de cada cros
  publicat, perquè els cercadors els trobin sense esperar que algú els enllaci, i
  un apartat de SEO propi al panell de superadministració.

### Corregit
- **Una pàgina, una adreça**: `/recorreguts/` i `/index.php/recorreguts` ensenyaven
  el mateix que `/recorreguts` sense dir-ho, i per a un cercador això eren tres
  pàgines iguals competint entre elles. Ara hi menen amb un 301.
- Els PDF dels resultats i dels dorsals i les imatges dels codis QR surten dels
  cercadors (`X-Robots-Tag`): el que s'ha d'indexar és la pàgina, i un dorsal és
  d'una persona.
- El `robots.txt` no tancava «Les meves inscripcions», els dorsals ni els tiquets
  de cadascú; ara sí, i en canvi deixa veure els fulls d'estil i les imatges, que
  Google necessita per comprovar que el web va bé al mòbil.
- L'idioma triat en donar d'alta un cros es desava i no es feia servir enlloc: ara
  va a l'etiqueta `<html lang>` i a Open Graph.
- El robots del web en preparació ja no deixava indexar res, però el mapa del web
  s'hi continuava servint. Ara també desapareix.

## [1.27.0] — 2026-09-24

### Afegit
- **El panell de la plataforma s'actualitza sol** (Sistema → Actualitzacions):
  comprova si hi ha versió nova, la instal·la fent còpia abans, deixa pujar un
  paquet a mà i guarda les còpies del sistema, que es poden descarregar. Mentre
  dura l'actualització, tots els webs que serveix diuen que tornen de seguida, i
  en acabar només es posa al dia la base de dades de la plataforma: les dels
  clients es fan a part, amb el botó d'actualitzar-les totes.
- **La plataforma té configuració pròpia**, editable des del seu panell i desada
  a la seva base de dades: nom del servei, frase i presentació de la portada,
  logotip, icona i colors, correu sencer (inclòs SMTP, amb un botó per enviar-se
  una prova), si s'accepten sol·licituds noves i què es diu quan no, si es mostra
  el llistat de cros, la vigilància i quantes còpies es guarden de cada client.
- Els colors i el logotip es veuen tant al panell com a la pàgina pública, i les
  sol·licituds tancades no s'accepten ni que algú enviï el formulari pel seu compte.
- El que continua al fitxer `tenants/platform.php` —dominis i bases de dades— surt
  a la pantalla de configuració perquè se sàpiga on és, però no s'hi edita.

### Corregit
- **Una vista podia quedar-se en blanc si rebia una variable que es deia `file`**:
  el nom xocava amb el que fa servir el renderitzador per obrir la plantilla. Ara
  no es poden trepitjar.
- L'esquema de configuració de la plataforma podia quedar-se actiu en treballar
  amb la base de dades d'un client i escriure-hi camps que no són seus. Cada base
  de dades torna a tenir el seu.
- En actualitzar, els valors per defecte de la plataforma ja no trepitgen el que
  va escriure qui la va instal·lar (el correu, per exemple).

## [1.26.1] — 2026-09-24

### Corregit
- **L'script d'instal·lació es moria en silenci en arribar a les bases de dades.**
  Les contrasenyes es generaven amb `tr … | head`, i `head` tanca el tub tan bon
  punt en té prou: `tr` rep un SIGPIPE i, amb les opcions estrictes que fa servir
  l'script, allò n'hi havia prou per aturar-ho tot sense dir ni piu, just després
  d'haver instal·lat el programari i copiat el codi. Ara es generen d'una manera
  que no pot fallar així.
- El sòcol del PHP es buscava amb el mateix parany; ara es mira la carpeta
  directament.
- Bateria de proves nova (`tests/instalador.sh`) que executa les funcions de
  l'script amb les mateixes opcions estrictes i comprova que l'assaig arriba al
  final: és la que hauria destapat tot això.

## [1.26.0] — 2026-09-24

### Afegit
- **Instal·lació guiada en un servidor nou**, en dues peces que es passen la
  feina. `sudo bash tools/instalar-vps.sh` deixa el VPS a punt: pregunta els
  dominis, instal·la nginx, MariaDB i PHP, crea les bases de dades i els usuaris
  amb contrasenyes generades, copia el codi amb els permisos que toquen, escriu la
  configuració de l'nginx amb els vostres dominis, mira que el DNS hi apunti,
  demana el certificat comodí, deixa el cron parat i obre l'assistent web.
- **L'assistent web** (`install-plataforma.php`) acaba la part d'aplicació: repassa
  el servidor, deixa revisar els dominis, prova les dues connexions a la base de
  dades —inclòs que l'usuari d'altes pugui crear-ne de noves—, configura el correu
  amb un botó per enviar-se una prova, crea el compte de superadministració, engega
  la plataforma i diu què queda per fer. Hi entra qui porta la clau d'un sol ús que
  dona l'script, i en tancar-lo esborra la clau i les dades que aquell havia deixat.
- L'script es pot provar abans amb `--assaig`, que diu què faria sense tocar res
  —i que no demana ser root, justament perquè no en toca cap—,
  i porta opcions per a servidors que ja tenen part de la feina feta
  (`--sense-paquets`, `--sense-certificat`, `--dominis`, `--arrel`).
- Bateria de proves nova (`tests/setup.php`) que recorre l'assistent sencer contra
  un MySQL real, com ho faria qui instal·la: des de la clau fins a la plataforma en
  marxa i l'assistent tancat.

## [1.25.1] — 2026-09-24

### Canviat
- **El codi d'un web que forma part d'una plataforma ja no el pot actualitzar el
  client**: la còpia del codi és compartida per tots els cros i, si l'actualitzés
  un, l'actualitzaria a tothom. L'apartat d'actualitzacions desapareix del seu
  panell i, si s'hi arriba a mà, contesta que d'això se n'encarrega qui administra
  la plataforma. Una instal·lació d'un sol web continua actualitzant-se com sempre.

### Corregit
- La configuració d'nginx de la plataforma deia que l'arrel del web era una carpeta
  `public/` que aquest projecte no té. Ara diu la bona i, de passada, tanca també
  `tools/`, `docs/` i l'instal·lador, que en una plataforma no pinten res.

### Afegit
- Guia per muntar la plataforma en un VPS acabat de crear
  ([`docs/vps.md`](docs/vps.md)): servidor, bases de dades, certificat comodí per
  als dos dominis, feines del cron i com portar-hi un cros que ja existia.

## [1.25.0] — 2026-09-24

### Afegit
- **Un mateix codi pot servir molts cros**: el sistema mira per on entra la petició
  i decideix què hi ha de sortir. `granada.crosescolar.com` és el web d'aquell cros,
  amb la seva configuració, les seves dades i els seus fitxers; el domini sol és la
  pàgina pública de la plataforma; `admin.` n'és el panell; i un subdomini que no és
  de ningú contesta que aquella adreça no existeix, sense ensenyar el web d'un altre.
- Una instància es pot **aturar temporalment** (un fitxer `suspended` a la seva
  carpeta): el web diu que no està disponible i torna quan s'esborra.
- Els subdominis es comproven abans de donar-los: lletres, números i guions, ni
  massa curts ni massa llargs, i mai un dels reservats (`www`, `admin`, `correu`,
  `api`, `cdn`…). Un nom que vulgui sortir de la seva carpeta no arriba enlloc.
- Configuració d'nginx per al servidor de la plataforma
  ([`docs/nginx-plataforma.conf`](docs/nginx-plataforma.conf)), amb el domini comodí
  i els fitxers pujats de cada instància.
- Sense el fitxer `tenants/platform.php`, res d'això s'engega: una instal·lació de
  sempre continua funcionant exactament igual.
- **La plataforma té la seva pròpia base de dades**, a part de les dels clients, amb
  els clients, les seves instàncies, les sol·licituds, els comptes de
  superadministració i el registre d'activitat. Les dades de cada cros no hi són:
  la plataforma només sap quins webs existeixen i de qui són.
- Una instància es pot **aturar, tornar a engegar i donar de baixa** des del codi, i
  quan es dona de baixa es guarda la data en què s'esborraran les dades (90 dies).
- La plataforma es pot **posar al dia llegint cada instància**: com es diu el web,
  quan és la cursa, quanta gent hi ha inscrita i si ja l'han publicat. Mentre ho fa
  no perd la seva pròpia connexió.
- **El llistat públic de cros** surt d'aquí: només els que ja han publicat el web i
  volen sortir-hi, amb les curses que vénen primer i les passades al final.
- **La pàgina pública de la plataforma** (`crosescolar.cat`): el llistat dels cros que
  ja hi corren —cada targeta porta al seu subdomini—, com funciona i el formulari per
  demanar-ne un de nou, amb el botó **«Crea la web per al teu cros»** al menú.
- En enviar el formulari, la sol·licitud queda desada amb un número i surten **dos
  correus**: la confirmació a qui l'ha demanada i l'avís a la superadministració.
- El formulari comprova el subdomini abans d'acceptar-lo, no deixa que una adreça
  n'enviï més de tres al dia i té un parany per a robots.
- **La plataforma pot tenir més d'un domini** (`crosescolar.cat` i
  `crosescolar.com`, per exemple): qui demana un cros tria en quin el vol, i des de
  la seva fitxa se li pot canviar després sense tocar res més. Tots els dominis
  serveixen tot, però cada web té una adreça bona i prou: les altres hi menen amb
  una redirecció permanent, i el mateix fan el `www` i els dominis secundaris de la
  pàgina pública i del panell. Un subdomini és d'un sol client encara que hi hagi
  dos dominis, de manera que equivocar-se de terminació porta igualment al cros que
  es buscava.
- **El panell de superadministració** (`admin.crosescolar.cat`), amb els seus propis
  comptes, a part dels administradors de cada cros: tauler amb les instàncies i les
  sol·licituds pendents, llistes de sol·licituds, instàncies i clients, la fitxa de
  cadascuna i el registre d'activitat.
- **Una instància es crea amb un botó**: el panell li fa la base de dades, un usuari
  de base de dades que només hi pot entrar a ella, la carpeta, la instal·lació del
  cros i el correu amb les claus per a qui el gestionarà. Triga menys d'un segon.
  Si alguna cosa falla pel camí no queda res a mitges: es desfà el que s'hagi fet.
- El web d'un client **neix amagat**: el publica ell quan ho té a punt, i llavors
  surt al llistat de la portada.
- **D'una sol·licitud a una instància sense tornar a escriure res**: des de la fitxa
  de la sol·licitud s'obre el formulari d'alta ja omplert, i en crear-la queden
  lligades la sol·licitud, la fitxa del client i la instància.
- Una sol·licitud es pot **desestimar amb un motiu**, que s'envia per correu a qui
  la va enviar.
- Des de la fitxa d'una instància es pot **aturar, tornar a engegar, donar de baixa**
  (escrivint-ne el nom, perquè no passi sense voler) i **actualitzar-ne les dades**
  llegint el seu web.
- **Actualitzar totes les instàncies d'un cop**: el panell avisa de quantes no tenen
  l'última versió i les posa totes al dia amb un botó (o una per una, des de la seva
  fitxa). Només aplica els canvis d'estructura pendents; no toca cap dada.
- **«Les meves dades»** al panell de cada cros: qui el gestiona es descarrega tot el
  que hi ha en un ZIP —un full de càlcul per cada llista, una còpia completa de la
  base de dades i els fitxers pujats—, tantes vegades com vulgui i sense demanar-ho
  a ningú. El fitxer no es queda al servidor.
- **Enllaços d'accés d'un sol ús**: la plataforma no desa cap contrasenya de ningú.
  Qui estrena un cros rep un enllaç (val set dies) per entrar i triar-se la seva; des
  de la fitxa se'n pot enviar un de nou si es perd (dues hores) i qui manté la
  plataforma pot entrar a donar suport amb un que val vint minuts. Serveixen una sola
  vegada, caduquen i al web del client només se'n desa l'empremta.
- Entrar a donar suport **queda apuntat al registre del web del client**: sempre pot
  veure que algú de la plataforma hi ha entrat, quan i per què.
- **Vigilància de les instàncies** (`php tools/platform.php vigilar`, cada quart
  d'hora al cron): mira que la base de dades de cada cros respongui i que la pàgina
  s'obri. Quan un cau —o quan torna— surt un correu, una sola vegada, i el panell ho
  ensenya a dalt de tot amb el motiu i des de quina hora.
- **Un cros que ja existia es pot portar a la plataforma sencer**: el ZIP de «Les
  meves dades» és alhora el paquet de migració —porta una fitxa (`migracio.json`)
  que diu què és, de quina versió i de quin web, amb l'empremta de la còpia de la
  base de dades— i, en crear una instància, es puja al panell i la instància neix
  amb tot a dins: inscripcions, resultats, textos, configuració, fitxers i comptes
  del panell amb les seves contrasenyes. Els enllaços que apuntaven a l'adreça
  antiga es canvien per la nova i el web d'origen no es toca.
- Un paquet d'una versió antiga es posa al dia sol en importar-lo, perquè la còpia
  porta també per quina versió anava el cros.
- Els paquets grossos, que no passen pel navegador, es poden deixar a
  `storage/imports/` del servidor i importar-los pel nom. Amb
  `php tools/platform.php paquet <fitxer.zip>` es pot mirar què porta abans de
  tocar res.
- **Còpies de seguretat de cada client** (`php tools/platform.php copies`, de
  matinada al cron): el mateix ZIP que el client es pot descarregar, desat al servidor
  a la carpeta del seu subdomini i guardant-ne les set últimes. A la fitxa surten amb
  data i mida, se'n pot fer una a l'instant i descarregar-ne qualsevol; si una
  instància fa tres dies que no es copia, el tauler ho avisa.
- **Repàs abans de la cursa** al panell de cada cros: quan falten menys de 45 dies,
  el tauler ensenya què encara no està a punt —data i hora, lloc i mapa, categories,
  recorreguts, web publicat, correus que surten de debò, tancament de la inscripció i
  maqueta del dorsal—, amb un botó per anar a cada cosa. Desapareix sol quan passa la
  cursa o quan no queda res.
- **Eina de consola de la plataforma** (`php tools/platform.php`): posar al dia la
  base de dades, crear superadministradors, llistar i repassar instàncies i esborrar
  les baixes que ja han passat els 90 dies, actualitzar-les totes, vigilar-les i
  fer-ne les còpies.
- **L'instal·lador es pot cridar des del codi**: tota la feina de posar en marxa un
  web (escriure la configuració, crear les taules, el compte d'administració, la
  configuració inicial i els continguts d'exemple) passa a la classe
  `Cros\Core\Installer`. El formulari d'`install.php` només és una manera de
  cridar-la; el panell de la plataforma en podrà cridar una altra per donar d'alta
  la instància d'un client sense cap formulari pel mig.
- Cada instal·lació pot tenir el seu fitxer de configuració i la seva carpeta de
  treball on convingui, i qui crea una instància no perd la connexió ni la
  configuració amb què estava treballant.
- **Les carpetes de dades es poden posar fora del codi**: amb les variables
  d'entorn `CROS_UPLOADS` i `CROS_STORAGE` s'indica on van els fitxers pujats i el
  que el sistema escriu mentre funciona (registres, còpies i temporals). Sense
  indicar res, tot continua exactament on era, de manera que cap instal·lació
  existent no nota el canvi.
- És el primer pas perquè diverses instal·lacions puguin compartir la mateixa còpia
  del codi, cadascuna amb les seves dades i el seu subdomini.
- Bateria de proves nova (`tests/tenants.php`) que comprova que dues instal·lacions
  amb el mateix codi no es trepitgen els fitxers ni els registres.
- La còpia de la base de dades es parteix caràcter a caràcter en comptes de per
  punt i coma: un text amb un punt i coma a final de línia, amb una ratlla que
  comenci per dos guions o amb línies en blanc arriba exactament igual.
- Bateria de proves nova (`tests/readiness.php`) per al repàs previ a la cursa.
- Bateria de proves nova (`tests/console.php`) que dona d'alta instàncies de debò
  contra un MySQL real i les serveix: accés al panell, alta, enllaços d'un sol ús,
  publicació, actualització, vigilància, còpies de seguretat, descàrrega de dades,
  aturada, baixa i esborrat definitiu.

## [1.24.0] — 2026-09-23

### Afegit
- **Barra d'avís a dalt de tot**: nou apartat *Configuració → Avisos*. S'activa quan
  convingui, s'hi escriu el missatge i es trien el **color de fons** i el **color del
  text**. Pot portar un enllaç amb el text que vulgueu —una pàgina del web o una de fora—
  que s'obre en una finestra nova, i els visitants la poden tancar amb una creu: un cop
  tancada no torna a sortir fins que canvieu el missatge. Surt a totes les pàgines, sobre
  el menú. Una barra sense missatge no es mostra.
- **Cartell emergent a la portada**: al mateix apartat es puja una **imatge** que surt
  damunt de la portada en obrir-la. En clicar-la pot obrir l'**enllaç** que li poseu, en
  una finestra nova. Es tanca amb la creu, clicant-hi fora o amb Esc, i per defecte només
  es veu **un cop per visita**. Sense imatge no surt res, i la descripció de la imatge es
  pot escriure per a qui no la pugui veure.
- Els apartats de configuració poden tenir **títols que separen els blocs**, i el d'avisos
  ja els porta.

### Seguretat
- Les adreces dels dos avisos es comproven abans de publicar-les: una que no sigui una
  adreça de debò (per exemple `javascript:…`) no arriba mai a l'enllaç.

## [1.23.0] — 2026-09-21

### Canviat
- **Tots els textos del panell s'editen amb l'editor visual**, el mateix dels enviaments de
  correu: el que s'escriu es veu tal com quedarà, amb negreta, cursiva, títols, llistes i
  enllaços a la barra de dalt. Fins ara calia escriure-hi etiquetes HTML a mà. Afecta els
  22 camps de text amb format del panell: la portada, el punt de recàrrega, les categories
  i premis, el reglament, les inscripcions (introducció, requadre «Recorda», text de
  tancament i de confirmació), els resultats, l'avís legal, la privacitat, el text del web
  en preparació i les descripcions dels recorreguts, els premis, els blocs destacats i les
  preguntes freqüents.
- El botó **&lt;/&gt; HTML** de cada camp continua deixant veure i editar el codi, i sense
  JavaScript el camp segueix sent la casella de text de sempre, de manera que res no depèn
  del navegador. El text enganxat d'un altre web entra sense format i el que es desa passa
  pel mateix filtre de seguretat d'abans.
- Cada camp manté l'alçada que tenia configurada (el reglament surt alt; una introducció
  curta, baixa) i clicar-ne el títol porta directament a on s'escriu.

## [1.22.0] — 2026-09-21

### Afegit
- **Avís abans de descarregar el dorsal**: en prémer «Descarregar el dorsal» (a la
  confirmació de la inscripció i a *Les meves inscripcions*) surt un quadre que explica com
  s'ha d'imprimir el document —en un full **DIN A4** vertical i a mida real— i que hi ha
  **dos dorsals iguals** que cal separar **retallant el full per la línia de punts**. El
  text es redacta sol segons el disseny configurat: si el dorsal no es pot partir en dos,
  diu que són dues còpies en dos fulls i no parla de retallar. El correu de confirmació
  porta la mateixa explicació.

### Corregit
- **Els botons ja no es toquen**: les files de botons del web públic (les meves
  inscripcions, confirmació de la inscripció, resultats, categories, contacte…) es
  dibuixaven sense separació perquè l'estil `.flex` només existia al panell. Ara hi ha
  aire entre els botons i també entre les files quan n'hi ha més d'una.

## [1.21.0] — 2026-09-21

### Afegit
- **Les famílies poden anul·lar una inscripció**: a *Les meves inscripcions*, cada
  participant té el botó **Anul·lar la inscripció**, que demana confirmació abans de fer
  res. La inscripció **no s'esborra**: es queda al panell amb l'estat **Anul·lada**, amb
  el dia i l'hora de la baixa i amb qui la va fer (la família o l'organització), i
  **conserva el seu número de dorsal**, que ja no es donarà mai a ningú altre —així un
  dorsal imprès no pot acabar en dues mans diferents. La família en rep un correu de
  confirmació i l'organització, l'avís corresponent.
- **Filtre d'estat al llistat d'inscripcions**: *Sense les anul·lades* (com es veu per
  defecte), *Totes* o *Només les anul·lades*. Les anul·lades hi surten marcades i
  apagades, i la capçalera en diu quantes n'hi ha.

### Canviat
- Un participant anul·lat no surt als **dorsals per imprimir** del panell, la seva família
  ja no en pot descarregar el PDF, no entra als **correus massius** i no compta als
  totals de participants per categoria ni als comptadors del tauler.
- **A meta**, passar un dorsal anul·lat ja no apunta cap arribada: el panell avisa que la
  inscripció està anul·lada i recorda que, si finalment corre, cal tornar-la a activar.
- Les dades d'una inscripció anul·lada ja no es poden modificar des del web.
- La fitxa del panell explica la diferència entre **anul·lar** (el dorsal queda reservat) i
  **esborrar** (treu la fila i el número pot tornar a circular), i en permet la
  reactivació posant l'estat a *Confirmada*.
- L'exportació CSV d'inscripcions porta una columna nova, **Anul·lada el**.

## [1.20.0] — 2026-09-21

Aquesta versió recull tot el que s'ha fet des de la 1.15.1.

### Afegit
- **Menú del web configurable**: nou apartat *Continguts → Menú del web*. S'hi tria quins
  apartats surten al menú públic, s'endrecen amb fletxes i se'ls pot canviar el nom. Els
  que depenen d'una altra cosa —els *Resultats* fins que no es publiquen, *Els meus
  tiquets* sense venda en línia— hi surten marcats com a «ara no es veu» i apareixen sols
  quan toca. El botó «Inscriu-te!» continua sempre al final. Els apartats que abans no hi
  eren (*Reglament*, *Punt de recàrrega*, *Preguntes freqüents*, *Contacte*, *Inscripció*)
  ara s'hi poden afegir sense tocar codi. En actualitzar, el menú queda exactament com estava.
- **L'escola al dorsal**: a *Configuració → Dorsals* hi ha un quart camp, l'**escola o
  club** que la família escriu a la inscripció, amb les mateixes opcions que el número, el
  nom i la categoria (posició, mida, color, alineació i negreta). Ve desactivat: en
  activar-lo, apareixen les posicions i es pot col·locar amb el botó «Dorsal de prova».
  Si una inscripció no porta escola, al seu dorsal no s'hi dibuixa res.
- **Imprimir els resultats d'una categoria**: a *Resultats* hi ha un selector **Imprimir**
  que genera el PDF de la categoria triada (o de totes) directament, sense haver de
  filtrar abans la pantalla. El selector **Veure**, que filtra el llistat, queda a part i
  ara va etiquetat.
- **Confeti en confirmar la inscripció**: en acabar d'inscriure algú, la pàgina de
  confirmació celebra el moment amb una pluja de confeti dels colors del web. Dura uns
  segons i desapareix sola. Es pot apagar a *Configuració → Inscripcions*, i qui tingui
  activat «reduir el moviment» al seu dispositiu no el veu mai. Fet sense cap llibreria
  externa: no afegeix cap pes ni cap connexió a tercers.
- El motor de PDF sap dibuixar **línies de punts i cercles**, que és el que fa falta per a
  la marca de retallar.

### Canviat
- **El dorsal que es descarrega la família porta dues còpies**: un full A4 vertical amb el
  mateix dorsal a dalt i a baix, apaïsats, separats per una línia de punts amb unes
  tisores i el text «Retalleu per aquí». Cada còpia se centra dins de la seva meitat i la
  línia passa per una franja en blanc, de manera que els dos dorsals queden ben separats
  encara que el disseny arribi fins a la vora. Amb un sol full en tenen un per al pit i un
  de recanvi. Si hi ha més d'un participant, cadascun té el seu full. Si el dorsal ocupa un
  A4 sencer i no es pot partir el full, se'n fan dues còpies en dos fulls.
- El que s'imprimeix des del panell no canvia: un dorsal per pàgina, o dos de diferents
  per full amb l'opció «Dos dorsals per full A4».
- **El PDF de resultats diu clarament de quina categoria és**: la categoria surt a la
  franja verda de dalt i com a títol gran, amb el gènere i els anys de naixement quan en
  té («Aleví femení (2016–2017)»), i just a sota hi consta quanta gent hi ha
  classificada. També a les pàgines de continuació.
- El nom del fitxer PDF dels resultats porta el nom de la categoria en lloc del seu número
  intern.

## [1.15.1] — 2026-09-21

### Afegit
- Al peu de pàgina, al costat de l'avís legal i la privacitat, hi surt **«Desenvolupat per
  Octavi Rodríguez»**, amb el nom enllaçat al seu correu. El nom i l'adreça es canvien a
  *Configuració → SEO i legal*; si es deixa el nom buit, la línia no es mostra.

## [1.15.0] — 2026-09-21

### Corregit
- **La categoria automàtica no mirava el gènere.** En inscriure's triant «assignar
  automàticament», el sistema agafava la primera categoria que quadrava amb l'any de
  naixement, de manera que amb categories separades per gènere una participant podia
  acabar a la categoria masculina. Ara s'hi busca primer la categoria del seu gènere; si
  no n'hi ha cap, una de mixta; i si tampoc, la inscripció queda per assignar en lloc de
  posar-hi la que no toca. En modificar la inscripció, canviar el gènere també recalcula
  la categoria.
- **Després d'inscriure algú, «Les meves inscripcions» hi entra directament**, sense
  demanar cap codi: qui acaba d'omplir el formulari pot corregir-hi el que calgui. Només
  s'hi veu el que s'ha inscrit des d'aquell navegador; per veure la resta d'inscripcions
  de l'adreça continua fent falta el codi, perquè escriure una adreça en un formulari no
  demostra que sigui teva.

### Afegit
- **Dos dorsals per full A4**: nova opció a *Configuració → Dorsals*. Cada full vertical
  porta dos dorsals apaïsats, un a dalt i un a baix, i es gasta la meitat de paper. Només
  s'aplica quan el dorsal hi cap (un A5 apaïsat o més petit).

### Canviat
- La pàgina de confirmació d'inscripció ja no té el botó del punt de recàrrega.

## [1.14.0] — 2026-09-21

### Canviat
- **La categoria del dorsal porta els anys**: on abans hi deia només «Infantil», ara hi
  surten el nom, el gènere (si la categoria no és mixta) i els anys de naixement —
  *Infantil masculí (2013–2014)*, *Prebenjamí femení (2020)*. Si el nom de la categoria ja
  diu el gènere, no es repeteix, i si ja acaba amb un parèntesi els anys hi van a
  continuació amb un punt volat, per no encadenar dos parèntesis.
- **Categories d'un sol any**: quan l'any inicial i el final són el mateix, ara es mostra
  un cop (*2020*) en lloc de repetir-lo (*2020–2020*). Val per a la pàgina de categories,
  el formulari d'inscripció, el llistat del panell i el dorsal.

## [1.13.0] — 2026-09-21

### Afegit
- **Dorsals amb el nom sol**: a *Configuració → Dorsals* hi ha la casella **«Només el nom,
  sense cognoms»**. Amb ella activada, al dorsal hi surt «Laia» en lloc de «Laia Ferrer
  Miró»; va bé quan el dorsal és petit o quan es vol que s'hi llegeixi de lluny.
- **Correus a les persones inscrites**: nou apartat **Enviaments** al panell. S'hi escriu
  el tema i el cos amb un **editor visual** (negreta, cursiva, títols, llistes i enllaços,
  amb un botó per veure i tocar l'HTML) i es tria a qui va: totes les persones inscrites,
  només algunes categories o unes adreces escrites a mà. També es pot limitar a les
  inscripcions confirmades; les anul·lades no en reben mai cap.
- **Una adreça, un correu**: una família amb diversos fills inscrits rep un sol missatge.
  Al cos s'hi poden escriure els marcadors `{{tutor}}`, `{{participants}}`, `{{dorsals}}`,
  `{{cursa}}` i `{{data}}`, que se substitueixen a cada enviament.
- **Enviament per tandes** amb barra de progrés, pensat per a allotjaments compartits: si
  es talla, es continua des d'on era i no es repeteix cap correu. En acabar, el botó
  «Enviar-lo a les inscripcions noves» escriu només a qui s'ha inscrit després.
- **Vista prèvia i correu de prova** abans d'enviar-lo a ningú, i llistat de destinataris
  amb l'estat de cadascun.
- **Mode d'assaig del correu** (*Configuració → Correu electrònic → Mètode d'enviament*):
  no surt res del servidor però tot queda registrat com si s'hagués enviat, per poder
  assajar un enviament sencer sense escriure a ningú.
- **Correus per tanda** configurable (20 per defecte), per si l'allotjament en limita el
  nombre per hora.

## [1.12.0] — 2026-09-21

### Afegit
- **Reglament de la cursa**: nou apartat *Configuració → Reglament* amb el text del
  reglament, que es publica a `/reglament` i s'enllaça des del peu de pàgina. Al
  formulari d'inscripció hi ha la casella **«Accepto el reglament de la cursa»**, el text
  de la qual obre el reglament en una pestanya nova; l'acceptació queda desada amb la
  inscripció. Es pot deixar de demanar sense retirar la pàgina.
- **Premi «Primer local»**: cada categoria pot premiar el primer classificat de l'escola
  del poble. S'activa a *Categories → editar* i el guanyador es marca a mà des de
  *Resultats*, un per categoria; el panell assenyala amb l'etiqueta *local* qui hi pot
  optar. El premi surt a la classificació pública, al CSV i al PDF de la categoria. El
  nom del premi i quina és l'escola del poble es configuren a *Configuració → Categories
  i premis*.
- **Avís legal i política de privacitat redactats**: textos complets a partir del que fa
  realment aquest web (qui organitza, quines dades es demanen, qui hi accedeix, quant es
  guarden i quins drets hi ha). Hi admeten marcadors — `{{entitat}}`, `{{cursa}}`,
  `{{poble}}`, `{{correu}}`, `{{telefon}}` i `{{web}}` — que se substitueixen sols, de
  manera que no es queden antics quan canvia el contacte.

### Corregit
- El **botó «Inscriu-te!»** de la capçalera tenia el text gairebé negre sobre el fons
  vermell, perquè el color del menú li passava al davant. Ara el text és blanc i, en
  passar-hi per sobre, el botó enfosqueix el vermell en comptes de tornar-se verd clar.

### Canviat
- El formulari d'inscripció ja no demana **la talla de samarreta** ni **el curs**. Els
  camps desapareixen del web, de «Les meves inscripcions», de la fitxa del panell, dels
  correus i de les exportacions.
- L'entitat responsable per defecte passa a ser l'**AFA Jacint Verdaguer de La Granada**,
  i la política de privacitat ja no parla de pagaments amb Stripe: aquest web no en fa cap.

## [1.11.0] — 2026-09-21

### Corregit
- **El mapa de la ubicació no obria el punt correcte.** L'enllaç del mapa era un text fix
  que no tenia res a veure amb l'adreça configurada a *Dades de la cursa*, i els camps de
  latitud i longitud no s'utilitzaven enlloc: canviéssiu el que canviéssiu, el mapa
  sempre obria el mateix lloc. Ara el punt surt de les coordenades configurades i
  l'enllaç el marca amb `mlat`/`mlon` i hi centra el mapa.

### Afegit
- **El punt del mapa es pot enganxar.** Als camps de latitud i longitud s'hi pot posar un
  enllaç d'OpenStreetMap o de Google Maps, una adreça `geo:` o les dues coordenades
  juntes: el panell en treu el punt i omple els dos camps. També s'hi accepta la coma
  decimal i la lletra de l'hemisferi (`1,7135 E`).
- **Mapa a la portada**: amb les coordenades posades, a «Com arribar-hi» hi surt el mapa
  amb el punt marcat. Com el de Wikiloc, no es connecta a OpenStreetMap fins que el
  visitant hi fa clic.
- **Sense coordenades, el mapa cerca l'adreça** de la cursa, de manera que el botó «Obre
  el mapa» sempre porta on toca. A la pàgina de contacte l'adreça també hi fa d'enllaç.
- **El requadre «Recorda» de la pàgina d'inscripció és editable**: a Configuració →
  Inscripcions s'hi canvia el títol i el contingut (amb HTML bàsic) i es pot amagar.

### Canviat
- Els camps del mapa han passat de *Portada* a **Dades de la cursa**, al costat de
  l'adreça a què corresponen.
- En actualitzar, les **opcions noves** d'una versió s'inicialitzen soles amb el seu
  valor per defecte; les que ja estaven escrites no es toquen.
- L'adreça d'exemple apuntava a un carrer que no existeix al mapa: ara és la del camp
  municipal. Només canvia si encara teníeu el text d'exemple.

## [1.10.0] — 2026-09-21

### Afegit
- **La descàrrega del dorsal es pot desactivar**: a Configuració → Dorsals hi ha
  l'interruptor «Les famílies poden descarregar el dorsal». Si es desactiva, l'enllaç
  desapareix de la pàgina de confirmació, de «Les meves inscripcions» i dels correus, i
  les adreces de descàrrega deixen de respondre. El número del dorsal es continua veient
  i, des del panell, els dorsals es poden imprimir igualment.

## [1.9.2] — 2026-09-20

### Canviat
- El **codi de la categoria** (BEN, ALE…) ja no surt a la pàgina pública de categories:
  és una referència interna i es continua veient al panell.

## [1.9.1] — 2026-09-20

### Canviat
- A la pàgina de categories, les **voltes sempre s'indiquen**, també quan només n'hi ha
  una: «1 volta a Circuit petit». Abans, amb un sol recorregut, només hi sortia el nom.
- La fitxa d'un recorregut diu, a cada categoria que hi corre, quantes voltes hi fa.

## [1.9.0] — 2026-09-20

### Afegit
- **Diversos recorreguts per categoria, amb voltes**: una cursa pot ser, per exemple,
  1 volta al circuit A i 2 voltes al circuit B. A Categories → editar s'hi afegeixen els
  recorreguts que calgui, s'hi indiquen les voltes de cadascun i s'ordenen amb les
  fletxes. El web en mostra la composició i la fitxa de cada recorregut llista totes les
  categories que hi passen. En actualitzar, cada categoria manté el recorregut que tenia
  amb una volta.
- Si la **distància** d'una categoria es deixa en blanc, al web s'hi calcula la suma dels
  recorreguts per les seves voltes.

## [1.8.1] — 2026-09-20

### Corregit
- Les inscripcions fetes **des del panell** no rebien número de dorsal ni enllaç privat
  per descarregar-lo: calia assignar-los després. Ara el número s'assigna sol, com a
  les inscripcions del web, agafant el següent lliure.
- Escriure a mà un dorsal que ja tenia un altre participant donava un error del
  servidor. Ara el formulari avisa («El dorsal 007 ja és d'un altre participant») i no
  desa res. Si es buida el camp, se n'hi posa un de nou.

## [1.8.0] — 2026-09-19

### Canviat
- Les **medalles dels guanyadors** es configuren ara **a cada categoria** i no en
  general: a Categories → editar hi ha l'interruptor de medalles i el nombre de
  **participants premiats**. Així es poden premiar tres corredors a unes categories i
  cinc a unes altres, o no posar-ne a cap. En actualitzar, totes les categories reben
  els valors que hi havia a la configuració general, de manera que el web es veu igual.
- El llistat de categories del panell mostra una columna **Premiats**.

## [1.7.0] — 2026-09-19

### Afegit
- **Medalles dels guanyadors**: a Configuració → Categories i premis es pot activar o
  desactivar que les primeres posicions de cada categoria surtin marcades amb una
  medalla a la classificació, i indicar **quants guanyadors** n'hi ha (els tres
  primers, els quatre primers…). Les tres primeres porten els colors d'or, plata i
  bronze; de la quarta en endavant, el verd de la cursa.
- Els formularis del panell admeten camps que només apareixen quan n'hi ha un altre
  d'activat, com el nombre de guanyadors.

## [1.6.1] — 2026-09-19

### Canviat
- Nova **icona del cros**: el corredor amb les línies de velocitat que es veu al
  distintiu de la capçalera, al botó d'inscripció, al panell i a la pàgina d'avís.

## [1.6.0] — 2026-09-19

### Canviat
- **Motius de vinya**: les ratlles i rodones que decoraven la franja inferior de la
  portada i les capçaleres interiors són ara **fulles de parra i carrassos de raïm**,
  dibuixats a mida. S'hi afegeix un separador de fulles entre seccions de la portada i
  dues icones noves (`leaf` i `grape`) que es poden triar als blocs de la portada.
- **Tipografies noves**: titulars amb **Cabin Sketch** i textos amb **DM Sans**. Els
  fitxers s'inclouen al web i se serveixen des del mateix servidor: no es fa cap
  petició a Google i el web funciona igual sense connexió a internet. El panell manté
  la tipografia de text, però no la dels titulars, per llegir-s'hi millor.

## [1.5.0] — 2026-09-19

### Canviat
- L'**esmorzar popular** passa a dir-se **punt de recàrrega**: és el servei de bar on
  els participants recuperen l'energia gastada durant la cursa. Canvien els textos del
  web, del panell i dels correus, i la pàgina passa a ser `/punt-de-recarrega`;
  l'adreça antiga `/esmorzar` hi redirigeix perquè els enllaços ja publicats continuïn
  funcionant. Els textos que l'organització ja hagi redactat es respecten: només es
  reescriuen els que encara tenien el valor per defecte.
- Al menú principal, el botó destacat ara diu **«Inscriu-te!»**, s'hi afegeix
  **«Les meves inscripcions»** i **«Contacte»** queda només al peu de pàgina.

## [1.4.0] — 2026-09-19

### Afegit
- **«Les meves inscripcions»**: les famílies hi entren escrivint la seva adreça
  electrònica i el **codi de sis xifres** que hi reben, sense cap contrasenya. Hi veuen
  tots els participants que han inscrit amb aquella adreça, en poden **modificar les
  dades** (nom, any de naixement —que recalcula la categoria—, gènere, escola, curs,
  talla, contacte, observacions i consentiment d'imatge) i descarregar-ne els dorsals.
  El codi val 15 minuts, només serveix un cop i a la base de dades només se'n desa el
  resum. L'apartat es pot desactivar des de Configuració → Inscripcions.

- **Orientació del dorsal**: a Configuració → Dorsals es pot dir si el dorsal és
  vertical o horitzontal. Amb «la mateixa que la maqueta» surt amb la mida del PDF
  pujat; si en marqueu una altra, la maqueta es gira per omplir la pàgina (per als
  dissenys apaïsats desats en un PDF vertical). Hi ha també un **gir de la maqueta**
  (90°, 180°, 270°) per quan surt de costat o del revés, i el panell indica quina mida
  té la maqueta i quina tindrà el dorsal.

### Canviat
- Al formulari d'inscripció, el **gènere** només ofereix femení i masculí, i el **curs**
  es tria d'una llista amb els nou cursos de l'escola (Infantil 1er–3r i Primària
  1er–6è) en comptes d'escriure'l a mà. El panell fa servir les mateixes opcions i, si
  una inscripció antiga en porta una altra, la manté per no perdre-la en desar.
- El menú ja no repeteix l'enllaç **«Inscripció»**: el botó destacat del menú hi porta.

### Corregit
- La integració contínua no tenia poppler instal·lat i les comprovacions que llegeixen
  el text dels PDF generats se saltaven en silenci.

## [1.3.0] — 2026-09-18

### Afegit
- **Dorsals dels participants**: cada inscripció rep un número enter (001, 002…) i un
  enllaç privat per descarregar el dorsal en PDF, que s'inclou al correu de confirmació
  (amb l'opció de baixar en un sol fitxer tots els dorsals d'una mateixa família).
- **Disseny dels dorsals**: es puja una maqueta en PDF i es col·loquen el número, el nom
  i la categoria indicant posició en mil·límetres, mida, color, alineació i negreta, amb
  un botó per generar un dorsal de prova.
- **Resultats de la cursa**: pantalla de registre d'arribades per número de dorsal que
  assigna la posició dins de cada categoria, amb correcció manual de l'ordre.
- **Pàgina pública de resultats** per categories (publicable amb un clic) i exportacions
  en **PDF per categoria, PDF per ordre d'arribada i CSV**.
- **Motor de PDF propi**, sense dependències externes, que també sap fer servir un PDF
  existent com a fons dels dorsals.

### Canviat
- El web públic ja no ven tiquets de l'esmorzar: la pàgina passa a ser informativa amb
  els preus. La venda en línia es pot tornar a activar des de Configuració → Esmorzar, i
  el panell manté tota la gestió de tiquets, comandes i validació.
- El botó destacat del menú és ara **«Inscripcions al cros»** i porta a la pàgina
  d'inscripció.

## [1.2.0] — 2026-09-17

### Canviat
- **Inscripcions**: quan el formulari en línia està desactivat (o s'ha passat la data
  de tancament), la pàgina mostra **només el text informatiu**, sense el formulari ni
  els blocs laterals que hi feien referència.
- L'opció del panell es diu ara «Formulari d'inscripció en línia actiu» i explica què
  passa en desactivar-la; el text informatiu té el seu propi camp ben identificat.
- La portada adapta els enllaços: el botó diu «Com inscriure-s'hi» i la fitxa de dades
  pràctiques enllaça amb la pàgina d'inscripció.

### Afegit
- Botó opcional sota el text informatiu (text i enllaç configurables) per apuntar a un
  PDF, a un formulari extern o a qualsevol altra pàgina.

## [1.1.1] — 2026-09-17

### Corregit
- **Comprovar actualitzacions donava «El servidor d'actualitzacions ha respost amb el
  codi 404»** quan el dipòsit encara no tenia cap versió publicada: l'API de GitHub
  respon 404 a `releases/latest` en aquest cas. Ara el panell consulta la llista de
  versions i ho mostra com un avís informatiu amb les instruccions per publicar-ne una.
- Missatges d'error entenedors segons el problema real: dipòsit no trobat, accés
  denegat, límit de consultes superat, manifest inexistent o resposta que no és JSON.
- La pàgina d'actualitzacions mostra l'origen configurat i un resum d'estat correcte
  («Cap versió publicada a l'origen», «Esteu al dia», «Versió X disponible»).

### Afegit
- Suport per descarregar paquets de dipòsits privats de GitHub amb token (fa servir
  l'adreça de l'API i no envia el token al servidor de fitxers).
- `tests/updates.php`: 17 comprovacions del sistema d'actualitzacions, incloses les
  respostes reals de l'API de GitHub.

## [1.1.0] — 2026-09-17

### Afegit
- **Mode «web en preparació»**: una opció amaga el web al públic i hi mostra l'avís
  «Aviat publicarem el web» (títol, text i imatge de fons configurables, amb data,
  compte enrere i dades de contacte opcionals).
  - Les persones amb sessió iniciada al panell continuen veient el web complet, amb
    una barra superior que recorda l'estat i permet publicar-lo amb un sol clic.
  - El panell, la validació de tiquets i el webhook de Stripe no queden bloquejats.
  - Mentre està actiu, el web no s'indexa (`noindex` i `robots.txt` restrictiu).
- Botó de publicació ràpida al tauler del panell.

### Corregit
- El menú de navegació ja no es parteix en dues línies en pantalles d'entre 960 i
  1240 píxels.

## [1.0.1] — 2026-09-17

### Corregit
- **L'assistent es quedava aturat en prémer «Instal·lar»**: com que els formularis
  s'enviaven a una adreça que ja contenia `?pas=2`, el pas de l'URL tenia prioritat
  sobre el del formulari i l'assistent tornava a mostrar la mateixa pantalla un cop
  i un altre. Ara mana sempre el pas enviat pel formulari i els formularis apunten
  explícitament a `install.php`.
- Els continguts d'exemple tornen a estar marcats per defecte i es respecta la
  decisió de l'usuari si els desmarca.
- L'instal·lador executa la feina en sis fases curtes i independents, de manera que
  no pot excedir el temps màxim d'execució del servidor ni quedar-se aturat.
- L'instal·lador ja no fa servir la sessió: un doble clic al botó «Instal·lar» no pot
  bloquejar la petició esperant el fitxer de sessió (el botó també es desactiva sol).
- Totes les fases són repetibles: una instal·lació interrompuda es pot reprendre
  sense duplicar dades.
- Els errors fatals durant la instal·lació es mostren per pantalla i es registren a
  `storage/logs/install-AAAA-MM-DD.log`, amb la durada de cada fase.
- Les connexions a la base de dades tenen un temps d'espera de 10 s a l'instal·lador
  i de 15 s a l'aplicació, en comptes d'esperar indefinidament.

### Afegit
- Camp per indicar el sòcol Unix de MySQL i pista automàtica quan falla la connexió.
- El pas 2 mostra la versió del servidor i avisa si l'usuari no pot crear taules.
- El pas 1 mostra els límits de PHP (temps d'execució, memòria i mida de pujada).

## [1.0.0] — 2026-09-17

Primera versió del web del Cros Escolar La Granada.

### Afegit
- Portada amb banner configurable, compte enrere, blocs destacats, programa,
  galeria, preguntes freqüents i ubicació.
- Recorreguts amb mapes de Wikiloc (càrrega diferida) i descàrrega de GPX.
- Pàgina de categories i premis amb horaris de sortida.
- Venda de tiquets de l'esmorzar amb Stripe Checkout, webhook signat,
  generació de tiquets amb codi QR i correu de confirmació.
- Consulta pública dels tiquets comprats i versió imprimible.
- Formulari d'inscripció a les curses amb assignació automàtica de categoria.
- Panell d'administració complet: continguts, patrocinadors, comandes,
  inscripcions, validació de tiquets per QR, usuaris i configuració.
- Instal·lador automàtic amb comprovació de requisits i continguts d'exemple.
- Sistema d'actualitzacions OTA amb verificació SHA-256, còpies de seguretat
  i migracions de base de dades.
- Proves funcionals automatitzades (45 comprovacions) sobre SQLite.
