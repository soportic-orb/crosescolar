# EsportWeb

Plataforma per a webs de curses i activitats esportives. El mateix codi serveix
tres coses:

- **El web d'una prova** —portada, recorreguts, categories, inscripcions,
  dorsals, resultats, cobraments i punt de recàrrega— a la seva adreça.
- **Les pàgines públiques de la plataforma**, una per domini: `esportweb.cat`
  parla d'esport en general i `crosescolar.cat`, de cros escolars. El text, la
  imatge i les preguntes de cadascuna s'editen des del panell.
- **El panell de superadministració**, a `admin.esportweb.cat`: clients,
  instàncies, facturació, suport, actualitzacions i enviaments de correu amb un
  editor visual de blocs, programats i amb ajuda de la IA (vegeu
  `docs/correu.md`).

Qui vol el seu web se'l fa ell mateix des de la portada i entra al panell amb el
botó que li arriba per correu. El web neix amagat i només es paga el dia que es
vol fer públic, un sol cop.

Va néixer com el web del **Cros Escolar de La Granada** (Alt Penedès), que encara
és la instal·lació de referència i d'on surten els exemples d'aquesta
documentació.

- **Dominis:** https://esportweb.cat · https://crosescolar.cat
- **Idioma:** català
- **Tecnologia:** PHP 8 + MySQL/MariaDB, **sense cap dependència externa** (ni Composer ni npm)
- **Allotjament:** VPS amb nginx + PHP-FPM

---

## Què inclou

### Web pública
| Pàgina | Adreça | Contingut |
|---|---|---|
| Portada | `/` | Banner configurable, compte enrere, blocs destacats, recorreguts, programa, galeria, preguntes freqüents, ubicació i patrocinadors |
| Recorreguts | `/recorreguts` | Fitxa de cada circuit amb mapa de Wikiloc i descàrrega del GPX |
| Categories i premis | `/categories-i-premis` | Taula de categories amb horaris, distàncies i premis |
| Punt de recàrrega | `/punt-de-recarrega` | El servei de bar de la cursa: informació i preus (opcionalment, venda en línia amb Stripe). L'adreça antiga `/esmorzar` hi redirigeix |
| Resultats | `/resultats` | Classificació per categories, amb descàrrega en PDF |
| Els meus tiquets | `/els-meus-tiquets` | Consulta dels tiquets comprats amb codi QR i versió imprimible |
| Inscripció | `/inscripcio` | Formulari d'inscripció a les curses |
| Les meves inscripcions | `/les-meves-inscripcions` | Les famílies hi entren amb un codi d'un sol ús que reben per correu i poden revisar i modificar les dades dels seus participants |
| Reglament de la cursa | `/reglament` | Text editable des del panell; cal acceptar-lo per inscriure-s'hi |
| Contacte, avís legal i privacitat | `/contacte`, `/avis-legal`, `/privacitat` | |

### Panell d'administració (`/admin`)
- **Tauler** amb recaptació, tiquets venuts, inscripcions i compte enrere.
- **Continguts**: banner i textos de totes les pàgines, blocs destacats, recorreguts
  (Wikiloc i GPX), categories, premis, programa, preguntes freqüents, galeria i documents.
- **Patrocinadors**: logotips agrupats (institucionals, principals, col·laboradors).
- **Punt de recàrrega**: tipus de tiquet amb preu i existències, comandes, venda manual a taquilla,
  devolucions per Stripe i **validació de tiquets amb lector de QR**.
- **Inscripcions**: llistat, filtres, edició i exportació a CSV, amb **número de dorsal**
  automàtic i descàrrega dels dorsals en PDF.
- **Dorsals**: maqueta en PDF pujada des del panell i col·locació del número, el nom i la
  categoria; les famílies el reben per correu.
- **Resultats**: registre de les arribades a meta per dorsal, classificació per categories,
  publicació al web i exportació en PDF (per categoria o per ordre d'arribada) i CSV.
- **Menú del web**: quins apartats surten al menú públic, en quin ordre i amb quin nom.
- **Enviaments**: correus a les persones inscrites amb editor visual, selector de destinataris
  (totes, per categories o adreces a mà) i enviament per tandes que es pot reprendre.
- **Suport**: consultes a qui manté la plataforma des del panell mateix, amb departament,
  prioritat i el fil de la conversa (només als cros allotjats a la plataforma).
- **Configuració**: credencials de Stripe (xifrades), correu SMTP, colors, SEO i textos legals.
- **Sistema**: usuaris i rols, registre d'activitat, correus enviats, còpies de seguretat
  i **actualitzacions automàtiques (OTA)**.
- **Web en preparació**: amaga el web al públic amb un avís de «Aviat publicarem el web»
  mentre l'organització hi treballa; qui té la sessió iniciada continua veient-lo sencer.

---

## Instal·lació ràpida

1. Pugeu tot el contingut d'aquesta carpeta a l'arrel del lloc a CloudPanel
   (`/home/<usuari>/htdocs/cros.afalagranada.cat`).
2. Creeu una base de dades MySQL des de CloudPanel.
3. Obriu `https://cros.afalagranada.cat/install.php` i seguiu l'assistent.
4. **Esborreu `install.php`** quan acabi.

Instruccions detallades (nginx, permisos, Stripe, correu): [`docs/instalacio.md`](docs/instalacio.md).

---

## Documentació

| Document | Contingut |
|---|---|
| [`docs/instalacio.md`](docs/instalacio.md) | Instal·lació pas a pas a CloudPanel, nginx i permisos |
| [`docs/stripe.md`](docs/stripe.md) | Configuració de Stripe i del webhook |
| [`docs/actualitzacions.md`](docs/actualitzacions.md) | Sistema OTA, paquets i còpies de seguretat |
| [`docs/manual.md`](docs/manual.md) | Manual d'ús del panell per a l'AFA |
| [`docs/pagaments.md`](docs/pagaments.md) | Els dos sistemes de cobrament i les passarel·les |
| [`guia.esportweb.cat`](https://guia.esportweb.cat) | **Guia d'ús per als organitzadors** (la serveix la plataforma; els textos són a `app/views/guide/`) |
| [`docs/cloudpanel.md`](docs/cloudpanel.md) | La plataforma en un servidor amb **CloudPanel**, i com **traslladar-la-hi** des del servidor d'ara |
| [`docs/vps.md`](docs/vps.md) | Muntar la plataforma en un VPS, de zero, i **afegir-hi un domini nou** |
| [`docs/cloudflare-dns.md`](docs/cloudflare-dns.md) | Passar el DNS a Cloudflare i tenir el comodí renovant-se sol |
| [`docs/acme-dns.md`](docs/acme-dns.md) | El mateix sense moure el DNS, amb acme-dns al vostre servidor |
| [`docs/nginx.conf`](docs/nginx.conf) | Blocs de configuració per a nginx |

---

## Estructura del projecte

```
├── index.php              Controlador frontal (totes les peticions)
├── install.php            Assistent d'instal·lació (esborreu-lo després)
├── app/
│   ├── bootstrap.php      Arrencada: constants, autocàrrega, sessió, errors
│   ├── routes.php         Taula de rutes
│   ├── settings_schema.php Definició dels textos i opcions configurables
│   ├── resources.php      Definició dels continguts gestionables (CRUD genèric)
│   ├── version.php        Versió instal·lada (la fa servir l'actualitzador OTA)
│   ├── config.php         Generat per l'instal·lador (no es puja al repositori)
│   ├── core/              Nucli: Db, Router, View, Auth, Mailer, Stripe, Qr, Pdf, Updater…
│   ├── controllers/       Controladors públics i del panell (`admin/`)
│   ├── models/            Comandes, tiquets, inscripcions i continguts
│   ├── payments/          Les passarel·les del client (Stripe, PayPal, Redsys)
│   ├── platform/          La plataforma: instàncies, clients, altes, facturació
│   │                      i les seves pàgines públiques (una per domini)
│   ├── migrations/        Migracions SQL numerades
│   └── views/             Plantilles (públiques, panell i correus)
├── assets/                CSS i JavaScript (sense compilació)
├── uploads/               Imatges i documents pujats des del panell
├── storage/               Registres, còpies de seguretat i fitxers temporals
├── tests/                 Proves funcionals (SQLite) i de l'instal·lador (MySQL)
└── tools/build-release.php Generador de paquets d'actualització
```

---

## Desenvolupament i proves

Les proves funcionals aixequen l'aplicació sencera sobre SQLite, sense necessitat de MySQL:

```bash
CROS_TEST_FRESH=1 php tests/env.php             # crea la base de dades de proves
php -S 127.0.0.1:8123 -t . tests/server.php &   # servidor local
php tests/functional.php                        # web i panell
php tests/race.php                              # dorsals i resultats
php tests/account.php                           # «Les meves inscripcions»
php tests/migrations.php                        # migracions de continguts
php tests/pdf.php                               # motor de PDF i maquetes
```

Prova de l'assistent d'instal·lació contra un MySQL real (s'omet si no es configura):

```bash
CROS_DB_NAME=cros CROS_DB_USER=cros CROS_DB_PASS=secret php tests/installer.php
```

Accés de proves: `admin@example.test` / `provaprova`.

Generar un paquet d'actualització:

```bash
php tools/build-release.php --version=1.1.0 --url=https://cros.afalagranada.cat/actualitzacions
```

---

## Requisits del servidor

- PHP 8.0 o superior amb `pdo_mysql`, `mbstring`, `openssl` i `json`
- Recomanats: `gd` (redimensionat d'imatges), `zip` (actualitzacions) i `curl` (Stripe)
- MySQL 5.7+ o MariaDB 10.3+
- Permisos d'escriptura a `app/`, `uploads/` i `storage/`

---

## Imatge del web

- **Color**: verds del Penedès amb un accent càlid (`--green-*` i `--accent` a
  `assets/css/site.css`).
- **Tipografies**: titulars amb **Cabin Sketch** i textos amb **DM Sans**, servides des
  del mateix servidor (`assets/fonts`, `assets/css/fonts.css`). No es fa cap petició a
  Google, de manera que no s'envien les adreces IP dels visitants a tercers. Vegeu
  `assets/fonts/LLICENCIA.txt`.
- **Motius de vinya**: la fulla de parra i el carràs de raïm es dibuixen amb
  `Cros\Core\Vines` i decoren la franja inferior de la portada, les capçaleres
  interiors i els separadors. Les versions de traç són a `Cros\Core\Icons`
  (`leaf` i `grape`) i es poden triar als blocs de la portada des del panell.

---

## Llicència i crèdits

Desenvolupat per a l'AFA de l'Escola La Granada. Tots els textos i imatges pujats
són propietat de l'entitat organitzadora. Les tipografies incloses (Cabin Sketch i
DM Sans) es distribueixen amb la SIL Open Font License 1.1.
