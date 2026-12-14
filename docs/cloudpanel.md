# La plataforma a CloudPanel

Com instal·lar EsportWeb sencer (la pàgina pública, el panell de
superadministració i tots els webs de les curses) en un servidor amb
[CloudPanel](https://www.cloudpanel.io), i com portar-hi la plataforma des del
servidor d'ara sense perdre res.

> Aquesta guia és per a la **plataforma**. Per posar un sol web de cursa
> independent en un CloudPanel, vegeu [instalacio.md](instalacio.md).

## Què canvia respecte d'un servidor muntat a mà

| | Servidor a mà ([vps.md](vps.md)) | CloudPanel |
|---|---|---|
| On és el codi | `/var/www/crosescolar` | `/home/<usuari>/htdocs/<domini>` |
| Qui executa el PHP | `www-data` | l'usuari del web a CloudPanel |
| nginx | un fitxer a `/etc/nginx` | el **Vhost** del web, dins de CloudPanel |
| Certificat | `certbot --nginx` | comodí per DNS de Cloudflare, instal·lat amb `clpctl` |
| Feines automàtiques | `crontab -u www-data` | `/etc/cron.d/esportweb` |
| Base de dades | MariaDB amb root sense contrasenya | la de CloudPanel (credencials amb `clpctl`) |

Tot això ho fa `tools/instalar-cloudpanel.sh`. L'aplicació és la mateixa:
s'actualitza des del panell igual que ara.

**No feu servir mai `certbot --nginx` en un servidor amb CloudPanel**: li
reescriuria la configuració. Ni poseu les feines a la pestanya *Cron Jobs* del
web: CloudPanel reescriu aquell crontab sencer i les esborraria.

## Abans de començar

- Un servidor amb **CloudPanel**, amb accés per SSH com a root. Si encara està
  per instal·lar, trieu **MariaDB 11.4** com a base de dades (és amb la que es
  proven totes les versions): a la [guia d'instal·lació de
  CloudPanel](https://www.cloudpanel.io/docs/v2/getting-started/), l'ordre
  porta `DB_ENGINE=MARIADB_11.4`. Amb MySQL també ha de funcionar.
- Els dominis a **Cloudflare** (ja hi són), en mode *DNS only* (núvol gris).
- Un **testimoni de l'API de Cloudflare** per al certificat: a Cloudflare,
  *My Profile → API Tokens → Create Token*, plantilla **Edit zone DNS**, i a
  *Zone Resources* les zones de tots els dominis (esportweb.cat,
  crosescolar.cat…). El guió el demana una vegada i el desa només per a root.
- Un **servidor SMTP** per al correu: CloudPanel no envia correu. Els correus de
  la plataforma ja surten per SMTP (*Configuració → Correu*, a cada domini), així
  que no cal fer res més si ja ho teniu així.

## Trasllat des del servidor d'ara

És el camí que toca: tot el que hi ha (clients, webs de les curses,
inscripcions, fitxers pujats, configuració) passa al servidor nou tal com és.

### 1. Al servidor d'ara

1. Actualitzeu-lo a l'última versió des del panell (*Sistema → Actualitzacions*):
   així hi arriba `tools/traslladar.sh`.
2. Unes hores abans, a Cloudflare, abaixeu el **TTL** dels registres A dels
   dominis i del `*` a 5 minuts (*Auto* ja ho és). El canvi de DNS es notarà de
   seguida.
3. Feu el paquet, com a root:

   ```bash
   sudo bash /var/www/crosescolar/tools/traslladar.sh
   ```

   Fa un sol fitxer, `/root/esportweb-trasllat-<data>.tar.gz`, amb la base de
   dades de la plataforma, la de cada cros i les carpetes `tenants/`, `uploads/`
   i `storage/`. No hi posa les còpies de seguretat (afegiu `--amb-copies` si
   les voleu portar). **Porta les contrasenyes de les bases de dades**: es desa
   només per a root i s'ha d'esborrar en acabar.

   El que entri a la plataforma després de fer el paquet (una inscripció, un
   tiquet de suport) no hi serà: feu-lo just abans de canviar el DNS, en una
   hora tranquil·la.

4. Porteu-lo al servidor nou:

   ```bash
   scp /root/esportweb-trasllat-*.tar.gz root@IP-DEL-SERVIDOR-NOU:/root/
   ```

### 2. Al servidor nou

1. Descarregueu i descomprimiu l'última versió (la mateixa que el servidor
   d'ara):

   ```bash
   mkdir -p /root/esportweb && cd /root/esportweb
   curl -LO https://github.com/soportic-orb/crosescolar/releases/download/vX.Y.Z/cros-escolar-X.Y.Z.zip
   unzip cros-escolar-X.Y.Z.zip
   ```

2. Executeu l'instal·lador amb el paquet:

   ```bash
   sudo bash tools/instalar-cloudpanel.sh \
       --dominis esportweb.cat,crosescolar.cat \
       --trasllat /root/esportweb-trasllat-<data>.tar.gz \
       --correu el-vostre@correu.cat
   ```

   El primer domini és el principal: serà el web de CloudPanel. L'usuari del web
   es diu com el domini (`esportweb`; es pot triar amb `--usuari`) i el PHP és el
   8.3 (`--php`). El guió:

   - crea el web a CloudPanel (o fa servir el que ja hi hagi);
   - hi copia el codi i les dades del paquet;
   - importa totes les bases de dades i en torna a crear els usuaris amb les
     mateixes contrasenyes, que són les que tenen escrites els webs;
   - deixa els permisos com els de CloudPanel;
   - posa les feines automàtiques a `/etc/cron.d/esportweb`;
   - escriu el vhost a `/root/esportweb-vhost.conf`;
   - us ofereix demanar el certificat de comodí. Digueu-hi que sí: es valida
     pel DNS de Cloudflare i no cal que els dominis apuntin encara aquí.

   Si en acabar us dona la contrasenya de l'usuari del web (per a SSH/SFTP),
   apunteu-la.

3. **El vhost.** A CloudPanel, *Sites → esportweb.cat → Vhost*: esborreu tot el
   que hi ha, enganxeu-hi el contingut de `/root/esportweb-vhost.conf`
   (`cat /root/esportweb-vhost.conf`) i deseu. És el que fa que un sol web
   atengui els dos dominis i tots els seus subdominis, i que cada cros trobi els
   seus fitxers pujats.

4. **El PHP.** A *Sites → esportweb.cat → Settings → PHP Settings*:
   `memory_limit` 256M, `max_execution_time` 120, `post_max_size` 40M,
   `upload_max_filesize` 32M. Deseu.

### 3. Provar-ho abans de canviar el DNS

Al fitxer `hosts` del vostre ordinador (a Windows,
`C:\Windows\System32\drivers\etc\hosts`; a Mac i Linux, `/etc/hosts`), afegiu
una línia amb la IP del servidor nou i uns quants noms:

```
IP-NOVA  esportweb.cat admin.esportweb.cat crosescolar.cat lagranada.crosescolar.cat
```

Obriu-los: la pàgina pública, el panell (entreu-hi amb el vostre usuari de
sempre) i un parell de webs de curses, amb les seves imatges. Quan tot vagi bé,
traieu la línia del fitxer `hosts`.

### 4. Canviar el DNS

A Cloudflare, a cada zona, canvieu la IP dels registres **A** del domini (`@`)
i del comodí (`*`) per la del servidor nou. Deixeu-los en *DNS only*.

En pocs minuts tothom anirà al servidor nou. Llavors:

- Al panell nou, el **tauler** ha de dir que el DNS, el certificat i les feines
  automàtiques van bé (la primera vigilància passa en un quart d'hora).
- Feu un enviament de prova a vosaltres mateixos (*Enviaments*) per veure que el
  correu surt.
- Al servidor d'ara, mireu si hi ha entrat alguna inscripció o tiquet durant el
  trasllat, i atureu-ne les feines automàtiques perquè no enviï res pel seu
  compte: `crontab -u www-data -r`. Deixeu-lo uns dies apagat abans de donar-lo
  de baixa, per si de cas.
- Esborreu el paquet de trasllat dels dos servidors.

## Instal·lació nova

Si no hi ha res a portar, el mateix guió sense `--trasllat`:

```bash
sudo bash tools/instalar-cloudpanel.sh --dominis esportweb.cat,crosescolar.cat --correu el-vostre@correu.cat
```

Crea les bases de dades i, en acabar, dona l'adreça de l'**assistent**
(`https://esportweb.cat/install-plataforma.php?clau=…`), que demana el correu i
el superadministrador. Abans d'obrir-lo cal enganxar el vhost i posar el PHP
com als punts 3 i 4 de dalt, i que el DNS apunti al servidor.

## El certificat

Cada cros és un subdomini que neix quan es dona d'alta, i per això cal un
certificat de **comodí** (`*.esportweb.cat`). Let's Encrypt només en dona si es
valida pel DNS, i el botó de CloudPanel valida pel web: no en pot demanar cap.
Ho fa `esportweb-certificat` (una còpia de root de `tools/certificat-cloudpanel.sh`):

```bash
sudo esportweb-certificat esportweb.cat crosescolar.cat
```

Demana el certificat amb certbot i el connector de Cloudflare i l'instal·la al
web amb `clpctl site:install:certificate`. **Es renova sol**: certbot hi desa
l'ordre que el torna a posar al CloudPanel. Si algun dia s'afegeix un domini a
la plataforma, torneu-lo a executar amb tots els dominis: és l'ordre que dona el
tauler del panell quan un web no queda cobert.

## La guia d'ús

`guia.esportweb.cat` la serveix la mateixa plataforma: el comodí del DNS, el del
certificat i el `server_name` del vhost ja la cobreixen, i no cal fer-hi res.

## Les feines automàtiques

Són a `/etc/cron.d/esportweb`, com a usuari del web i amb el PHP de la seva
versió: enviaments cada cinc minuts, vigilància cada quart, còpies a les 3,
repàs a les 4:30 i purga els dilluns. La renovació del certificat hi va com a
root.

Si s'han de tornar a posar (per exemple, si es canvia la versió de PHP del web):

```bash
sudo bash /home/esportweb/htdocs/esportweb.cat/tools/instalar-cron.sh --php /usr/bin/php8.4
```

## Actualitzacions

Igual que ara: *Sistema → Actualitzacions* al panell. L'usuari del web és
l'amo de tots els fitxers i les pot instal·lar sense permisos especials.

## Si alguna cosa no va

| Què passa | Per què sol ser | Què cal fer |
|---|---|---|
| CloudPanel no deixa desar el vhost | Una línia tocada en enganxar-lo | Torneu-lo a enganxar sencer des de `/root/esportweb-vhost.conf` |
| L'nginx diu que `http2` no és vàlid o avisa que està obsolet | Versions diferents d'nginx | L'avís es pot deixar; si dona error, deixeu `listen 443 ssl;` |
| *502 Bad Gateway* | El PHP del web no està en marxa | *Sites → el web → Settings*: comproveu la versió de PHP i deseu |
| Els webs de les curses no mostren les imatges | El vhost no és el nostre | Enganxeu el vhost de `/root/esportweb-vhost.conf` |
| «Aquesta adreça no existeix» en un domini | El domini no és a `tenants/platform.php` | Afegiu-lo al fitxer, al vhost (`server_name`) i al certificat |
| Els correus no arriben | CloudPanel no envia correu | *Configuració → Correu* de cada domini, amb SMTP |
| El tauler diu que el cron no passa | Falta `/etc/cron.d/esportweb` | `sudo bash …/tools/instalar-cron.sh` |

## Còpies de seguretat

La plataforma continua fent les seves còpies de cada cros cada nit
(`storage/backups/`). A més, CloudPanel pot copiar el web sencer i les bases de
dades a un emmagatzematge de fora (*Admin Area → Backups*): val la pena activar-ho,
que les còpies de dins el mateix servidor no serveixen si el servidor falla.
