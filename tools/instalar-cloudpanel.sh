#!/usr/bin/env bash
#
# EsportWeb — instal·lació en un servidor amb CloudPanel.
#
# CloudPanel ja posa l'nginx, el PHP, la base de dades i el tallafoc. Aquest
# guió hi crea el web de la plataforma (o en fa servir un que ja hi sigui), hi
# copia el codi, prepara les bases de dades, deixa les feines automàtiques i el
# certificat de comodí, i escriu el vhost que cal enganxar a CloudPanel.
#
# Instal·lació nova (acaba a l'assistent web):
#   sudo bash tools/instalar-cloudpanel.sh --dominis esportweb.cat,crosescolar.cat
#
# Trasllat des del servidor d'abans (el paquet el fa tools/traslladar.sh):
#   sudo bash tools/instalar-cloudpanel.sh --dominis esportweb.cat,crosescolar.cat \
#        --trasllat /root/esportweb-trasllat-20261208.tar.gz
#
# Opcions:
#   --dominis a.cat,b.cat  els dominis; el primer és el principal (el web de CloudPanel)
#   --usuari NOM           l'usuari del web a CloudPanel (per defecte, el nom del domini)
#   --php 8.3              la versió de PHP del web
#   --trasllat FITXER      porta les dades d'un altre servidor en lloc de començar de zero
#   --correu ADREÇA        on Let's Encrypt avisa del certificat
#   --sense-certificat     no demana el certificat (es pot fer després)
#   --assaig               diu què faria, sense tocar res
#
# Ha de córrer com a root al servidor de CloudPanel, des del codi descomprimit.
set -euo pipefail

DOMINIS=""
USUARI=""
PHP_VER="8.3"
TRASLLAT=""
CORREU=""
CERTIFICAT=1
ASSAIG=0
CONSOLA="admin"
# On van les coses de root (les proves les canvien per no tocar el sistema).
ETC="${CROS_ETC_ESPORTWEB:-/etc/esportweb}"
SBIN="${CROS_SBIN:-/usr/local/sbin}"
HOMES="${CROS_HOMES:-/home}"

while [ $# -gt 0 ]; do
    case "$1" in
        --dominis) DOMINIS="${2:-}"; shift 2 ;;
        --usuari) USUARI="${2:-}"; shift 2 ;;
        --php) PHP_VER="${2:-}"; shift 2 ;;
        --trasllat) TRASLLAT="${2:-}"; shift 2 ;;
        --correu) CORREU="${2:-}"; shift 2 ;;
        --sense-certificat) CERTIFICAT=0; shift ;;
        --assaig) ASSAIG=1; shift ;;
        -h|--ajuda) sed -n '2,27p' "$0" | sed 's/^# \{0,1\}//'; exit 0 ;;
        *) echo "Opció desconeguda: $1" >&2; exit 1 ;;
    esac
done

verd()  { printf '\033[32m%s\033[0m\n' "$*"; }
groc()  { printf '\033[33m%s\033[0m\n' "$*"; }
roig()  { printf '\033[31m%s\033[0m\n' "$*"; }
titol() { printf '\n\033[1m── %s ─────────────────────────────\033[0m\n' "$*"; }
# Una clau llarga i a l'atzar (vegeu instalar-vps.sh: res de «tr | head»).
clau() { od -An -tx1 -N "${1:-21}" /dev/urandom | tr -d ' \n'; }
# Un text dins d'una cadena SQL entre cometes simples.
sql_text() { printf '%s' "$1" | sed -e 's/\\/\\\\/g' -e "s/'/''/g"; }

if [ "$(id -u)" != "0" ] && [ "$ASSAIG" = "0" ]; then
    roig "Executeu-ho com a root: sudo bash $0"
    exit 1
fi

ORIGEN="$(cd "$(dirname "$0")/.." && pwd)"
[ -f "$ORIGEN/index.php" ] && [ -d "$ORIGEN/app/platform" ] || {
    roig "No trobo el codi. Descomprimiu el paquet i executeu el guió des de dins."
    exit 1
}

printf '\n\033[1mInstal·lació d'"'"'EsportWeb a CloudPanel\033[0m\n'
[ "$ASSAIG" = "1" ] && groc "Assaig: només es diu què es faria, no es toca res."

# ------------------------------------------------------------------ dominis

titol "1/8 · Els dominis"
if [ -z "$DOMINIS" ]; then
    if [ "$ASSAIG" = "1" ]; then
        roig "Digueu els dominis amb --dominis."
        exit 1
    fi
    echo "El primer és el principal: serà el web de CloudPanel i hi viurà el panell."
    read -rp "   Dominis (separats per comes): " DOMINIS
fi
IFS=',' read -ra LLISTA <<< "$DOMINIS"
NETS=(); NOMS=""; PATRO=""
for d in "${LLISTA[@]}"; do
    d="$(echo "$d" | tr -d ' ' | tr '[:upper:]' '[:lower:]')"
    [ -n "$d" ] || continue
    [[ "$d" =~ ^[a-z0-9]([a-z0-9-]*[a-z0-9])?(\.[a-z0-9]([a-z0-9-]*[a-z0-9])?)+$ ]] || { roig "«$d» no és un domini."; exit 1; }
    NETS+=("$d")
    NOMS="$NOMS $d *.$d"
    PATRO="$PATRO|${d//./\\.}"
done
[ ${#NETS[@]} -gt 0 ] || { roig "Cal almenys un domini."; exit 1; }
NOMS="${NOMS# }"
PATRO="${PATRO#|}"
PRINCIPAL="${NETS[0]}"
DOMINIS_COMES="$(IFS=','; echo "${NETS[*]}")"
if [ -z "$USUARI" ]; then
    # L'usuari de CloudPanel: lletres, xifres i guions, i curt.
    USUARI="$(echo "${PRINCIPAL%%.*}" | tr -cd 'a-z0-9-' | cut -c1-24)"
fi
[[ "$USUARI" =~ ^[a-z][a-z0-9-]{1,31}$ ]] || { roig "«$USUARI» no serveix d'usuari de CloudPanel (lletres minúscules, xifres i guions)."; exit 1; }
ARREL="$HOMES/$USUARI/htdocs/$PRINCIPAL"
PHP_BIN="/usr/bin/php$PHP_VER"
echo "   Principal: $PRINCIPAL · tots: ${NETS[*]}"
echo "   Usuari de CloudPanel: $USUARI · carpeta: $ARREL · PHP $PHP_VER"

if [ -n "$TRASLLAT" ] && [ ! -f "$TRASLLAT" ]; then
    roig "No trobo el paquet de trasllat: $TRASLLAT"
    exit 1
fi

# ---------------------------------------------------------------- CloudPanel

titol "2/8 · CloudPanel"
if command -v clpctl >/dev/null 2>&1; then
    verd "   CloudPanel hi és."
elif [ "$ASSAIG" = "1" ]; then
    groc "   (assaig) aquí no hi ha CloudPanel; en un servidor de debò caldria."
else
    roig "Aquí no hi ha CloudPanel (falta clpctl). Instal·leu-lo primer: docs/cloudpanel.md."
    exit 1
fi
MYSQL="$(command -v mariadb || command -v mysql || true)"
if [ -n "$MYSQL" ]; then
    echo "   Base de dades: $("$MYSQL" --version 2>/dev/null | head -1)"
    if "$MYSQL" --version 2>/dev/null | grep -qi mariadb; then
        verd "   MariaDB: és la que fan servir les proves de la plataforma."
    else
        groc "   És MySQL. Ha de funcionar, però les proves es fan amb MariaDB: si el"
        groc "   servidor encara és nou, val més instal·lar CloudPanel amb MariaDB."
    fi
elif [ "$ASSAIG" = "0" ]; then
    roig "No hi ha cap client de base de dades."
    exit 1
fi

if [ -d "$ARREL" ]; then
    echo "   El web $PRINCIPAL ja existeix a CloudPanel: el faig servir."
    CLAU_USUARI=""
elif [ "$ASSAIG" = "1" ]; then
    echo "   (assaig) clpctl site:add:php --domainName=$PRINCIPAL --phpVersion=$PHP_VER --vhostTemplate='Generic' --siteUser=$USUARI"
    CLAU_USUARI="(assaig)"
else
    CLAU_USUARI="$(clau 12)"
    clpctl site:add:php --domainName="$PRINCIPAL" --phpVersion="$PHP_VER" \
        --vhostTemplate='Generic' --siteUser="$USUARI" --siteUserPassword="$CLAU_USUARI"
    verd "   Web $PRINCIPAL creat a CloudPanel."
fi
# Els permisos que CloudPanel dona a la carpeta del web, abans de copiar-hi
# res (la còpia els canviaria).
MODE_DIR="$(stat -c %a "$ARREL" 2>/dev/null || echo 755)"
if [ "$ASSAIG" = "0" ] && [ ! -x "$PHP_BIN" ]; then
    PHP_BIN="$(command -v php)"
    groc "   No hi ha $PHP_BIN de la versió $PHP_VER; les feines faran servir $PHP_BIN."
fi

# --------------------------------------------------------------------- codi

titol "3/8 · El codi"
if [ "$ASSAIG" = "1" ]; then
    echo "   (assaig) copiaria el codi a $ARREL i en deixaria els permisos com els de CloudPanel"
else
    if [ "$ORIGEN" != "$ARREL" ]; then
        # El codi, sense tocar les dades si n'hi ha d'una instal·lació anterior.
        tar -C "$ORIGEN" --exclude=./.git --exclude=./storage --exclude=./uploads --exclude=./tenants \
            -cf - . | tar -C "$ARREL" -xf -
        [ -f "$ARREL/tenants/platform.php.example" ] || { mkdir -p "$ARREL/tenants"; cp "$ORIGEN/tenants/platform.php.example" "$ARREL/tenants/"; }
    fi
    # La pàgina de benvinguda que posa CloudPanel en crear el web.
    rm -f "$ARREL/index.html"
    mkdir -p "$ARREL/storage/logs" "$ARREL/storage/backups" "$ARREL/storage/imports" "$ARREL/uploads" "$ARREL/tenants"
    verd "   Codi a $ARREL"
fi

# ----------------------------------------------------------- base de dades

titol "4/8 · Les bases de dades"
CNF=""
if [ "$ASSAIG" = "0" ]; then
    CNF="$(mktemp)"
    chmod 600 "$CNF"
    trap 'rm -f "$CNF"' EXIT
    if "$MYSQL" -u root -e "SELECT 1" >/dev/null 2>&1; then
        printf '[client]\nuser=root\n' > "$CNF"
    else
        # Les credencials mestres de CloudPanel. La taula que treu clpctl té
        # una capçalera: es busca la columna de cada camp pel seu nom.
        clpctl db:show:master-credentials 2>/dev/null | awk -F'|' '
            function net(s) { gsub(/^[ \t]+|[ \t]+$/, "", s); return s }
            NF > 3 && !cap { for (i = 1; i <= NF; i++) c[tolower(net($i))] = i; if (c["user"]) cap = 1; next }
            NF > 3 && cap && net($(c["user"])) != "" {
                printf "[client]\nuser=%s\npassword=%s\nhost=%s\nport=%s\n",
                    net($(c["user"])), net($(c["password"])), net($(c["host"])), net($(c["port"])); exit
            }' > "$CNF"
        "$MYSQL" --defaults-extra-file="$CNF" -e "SELECT 1" >/dev/null 2>&1 || {
            roig "No puc entrar a la base de dades ni com a root ni amb les credencials de CloudPanel."
            echo "   Mireu-les amb «clpctl db:show:master-credentials» i torneu-ho a provar."
            exit 1
        }
    fi
    db() { "$MYSQL" --defaults-extra-file="$CNF" "$@"; }
    SOCOL="$(db -Nse 'SELECT @@socket' 2>/dev/null || true)"
    echo "   Connectat. Sòcol: ${SOCOL:-(cap)}"
else
    db() { echo "   (assaig) mysql $*"; }
    SOCOL="/run/mysqld/mysqld.sock"
fi

BD="cros_platform"; U_BD="cros_platform"; U_ADMIN="cros_admin"
CLAU_BD=""; CLAU_ADMIN=""

if [ -z "$TRASLLAT" ]; then
    if [ "$ASSAIG" = "1" ]; then
        echo "   (assaig) crearia $BD, l'usuari $U_BD i $U_ADMIN, que crearà les dels clients"
    else
        CLAU_BD="$(clau)"; CLAU_ADMIN="$(clau)"
        db <<SQL
CREATE DATABASE IF NOT EXISTS \`$BD\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '$U_BD'@'localhost' IDENTIFIED BY '$CLAU_BD';
ALTER USER '$U_BD'@'localhost' IDENTIFIED BY '$CLAU_BD';
GRANT ALL PRIVILEGES ON \`$BD\`.* TO '$U_BD'@'localhost';
CREATE USER IF NOT EXISTS '$U_ADMIN'@'localhost' IDENTIFIED BY '$CLAU_ADMIN';
ALTER USER '$U_ADMIN'@'localhost' IDENTIFIED BY '$CLAU_ADMIN';
GRANT ALL PRIVILEGES ON *.* TO '$U_ADMIN'@'localhost' WITH GRANT OPTION;
FLUSH PRIVILEGES;
SQL
        verd "   Base de dades «$BD», el seu usuari i el que crearà les dels clients."
    fi
else
    # ------------------------------------------------------------ trasllat
    echo "   Porto les dades de $TRASLLAT"
    if [ "$ASSAIG" = "1" ]; then
        echo "   (assaig) desaria les dades (tenants, uploads, storage), importaria cada"
        echo "   base de dades del paquet i tornaria a crear els seus usuaris amb les"
        echo "   mateixes contrasenyes, que són les que tenen escrites els webs."
    else
        TEMP="$(mktemp -d)"
        trap 'rm -f "$CNF"; rm -rf "${TEMP:?}"' EXIT
        tar -C "$TEMP" -xzf "$TRASLLAT"
        [ -f "$TEMP/trasllat/MANIFEST" ] || { roig "El paquet no és d'un trasllat d'EsportWeb (falta trasllat/MANIFEST)."; exit 1; }
        for carpeta in tenants uploads storage; do
            if [ -d "$TEMP/dades/$carpeta" ]; then
                mkdir -p "$ARREL/$carpeta"
                tar -C "$TEMP/dades/$carpeta" -cf - . | tar -C "$ARREL/$carpeta" -xf -
            fi
        done
        # Fora el que era de l'altre servidor i aquí no val.
        rm -f "$ARREL/storage/instal-plataforma.token" "$ARREL/storage/certificat.json"
        chown -R "$USUARI:$USUARI" "$ARREL"

        # Els usuaris i contrasenyes de cada base de dades són als fitxers de
        # configuració. Els llegeix PHP com a usuari del web (no com a root:
        # són fitxers que venen d'un altre servidor) i en treu només text.
        COMPTES="$(su -s /bin/sh "$USUARI" -c "cd '$ARREL' && '$PHP_BIN' -r '
            \$p = require \"tenants/platform.php\";
            \$fila = function (\$tipus, \$c) { echo \$tipus, \"|\", \$c[\"name\"] ?? \"\", \"|\", \$c[\"user\"] ?? \"\", \"|\", base64_encode((string) (\$c[\"pass\"] ?? \"\")), \"\n\"; };
            \$fila(\"plataforma\", (array) (\$p[\"db\"] ?? []));
            \$a = (array) (\$p[\"provision\"] ?? []);
            echo \"admin||\", \$a[\"admin_user\"] ?? \"\", \"|\", base64_encode((string) (\$a[\"admin_pass\"] ?? \"\")), \"\n\";
            foreach (glob(\"tenants/*/config.php\") as \$f) { \$c = require \$f; \$fila(\"web\", (array) (\$c[\"db\"] ?? [])); }
        '")"

        # Separats amb «|»: amb tabuladors, read ajuntaria dos camps buits seguits.
        while IFS='|' read -r tipus nom usuari clau64; do
            [ -n "$tipus" ] || continue
            clau_bd="$(printf '%s' "$clau64" | base64 -d 2>/dev/null || true)"
            if [ "$tipus" = "admin" ]; then
                # L'usuari que crea les bases de dades dels clients. Si a l'altre
                # servidor era root, aquí se'n fa un de propi.
                if [[ "$usuari" =~ ^[A-Za-z0-9_]{1,32}$ ]] && [ "$usuari" != "root" ] && [ -n "$clau_bd" ]; then
                    U_ADMIN="$usuari"; CLAU_ADMIN="$clau_bd"
                else
                    CLAU_ADMIN="$(clau)"
                fi
                db <<SQL
CREATE USER IF NOT EXISTS '$U_ADMIN'@'localhost' IDENTIFIED BY '$(sql_text "$CLAU_ADMIN")';
ALTER USER '$U_ADMIN'@'localhost' IDENTIFIED BY '$(sql_text "$CLAU_ADMIN")';
GRANT ALL PRIVILEGES ON *.* TO '$U_ADMIN'@'localhost' WITH GRANT OPTION;
SQL
                continue
            fi
            if ! [[ "$nom" =~ ^[A-Za-z0-9_]{1,64}$ ]] || ! [[ "$usuari" =~ ^[A-Za-z0-9_]{1,32}$ ]]; then
                groc "   Me salto una base de dades amb un nom estrany: «$nom» / «$usuari»"
                continue
            fi
            if [ -f "$TEMP/trasllat/sql/$nom.sql" ]; then
                db -e "CREATE DATABASE IF NOT EXISTS \`$nom\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
                db "$nom" < "$TEMP/trasllat/sql/$nom.sql"
            else
                groc "   El paquet no porta la base de dades $nom: es queda buida."
                db -e "CREATE DATABASE IF NOT EXISTS \`$nom\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
            fi
            db <<SQL
CREATE USER IF NOT EXISTS '$usuari'@'localhost' IDENTIFIED BY '$(sql_text "$clau_bd")';
ALTER USER '$usuari'@'localhost' IDENTIFIED BY '$(sql_text "$clau_bd")';
GRANT ALL PRIVILEGES ON \`$nom\`.* TO '$usuari'@'localhost';
SQL
            echo "   $nom ($tipus) importada."
        done <<< "$COMPTES"
        db -e "FLUSH PRIVILEGES"

        # La configuració de la plataforma: el sòcol d'aquí i l'usuari que crea
        # les bases de dades, per si ha canviat. La reescriu PHP com a usuari del web.
        # Els valors van per l'entorn (su el conserva), no dins de l'ordre.
        CROS_SOCOL="$SOCOL" CROS_ADMIN="$U_ADMIN" CROS_ADMIN_PASS="$CLAU_ADMIN" \
        su -s /bin/sh "$USUARI" -c "cd '$ARREL' && '$PHP_BIN' -r '
            \$f = \"tenants/platform.php\"; \$p = require \$f;
            \$socol = (string) getenv(\"CROS_SOCOL\");
            if (\$socol !== \"\" && in_array(\$p[\"db\"][\"host\"] ?? \"localhost\", [\"localhost\", \"\"], true)) { \$p[\"db\"][\"socket\"] = \$socol; }
            \$p[\"provision\"][\"admin_user\"] = (string) getenv(\"CROS_ADMIN\");
            \$p[\"provision\"][\"admin_pass\"] = (string) getenv(\"CROS_ADMIN_PASS\");
            if (\$socol !== \"\") { \$p[\"provision\"][\"db_socket\"] = \$socol; }
            \$p[\"provision\"][\"tenant_from\"] = \"localhost\";
            \$p[\"server\"] = \"cloudpanel\";
            file_put_contents(\$f, \"<?php\n// Traslladada a CloudPanel el \" . date(\"d/m/Y H:i\") . \".\nreturn \" . var_export(\$p, true) . \";\n\");
        '"
        verd "   Dades i bases de dades traslladades."

        # Que cada web arribi a la seva base de dades, ara que són aquí.
        echo "   Comprovo que cada web arriba a la seva base de dades:"
        su -s /bin/sh "$USUARI" -c "cd '$ARREL' && '$PHP_BIN' tools/platform.php vigilar --sense-web" 2>&1 \
            | grep -E "instàncies mirades|responen|caigut" | sed 's/^ */     /' || groc "     No s'ha pogut comprovar."
    fi
fi

# --------------------------------------------------------------- permisos

titol "5/8 · Permisos"
if [ "$ASSAIG" = "1" ]; then
    echo "   (assaig) tot de $USUARI, amb els permisos que fa servir CloudPanel"
else
    # Els mateixos que CloudPanel dona a la carpeta del web: si la carpeta és
    # 770, els fitxers 660; si és 755, 644.
    case "$MODE_DIR" in
        770) MODE_FITXER=660 ;; 775) MODE_FITXER=664 ;; 750) MODE_FITXER=640 ;; *) MODE_DIR=755; MODE_FITXER=644 ;;
    esac
    chown -R "$USUARI:$USUARI" "$ARREL"
    find "$ARREL" -type d -exec chmod "$MODE_DIR" {} +
    find "$ARREL" -type f -exec chmod "$MODE_FITXER" {} +
    chmod "$MODE_DIR" "$ARREL"/tools/*.sh 2>/dev/null || true
    verd "   De $USUARI, carpetes $MODE_DIR i fitxers $MODE_FITXER."
fi

# ---------------------------------------------------------- configuració

titol "6/8 · Configuració"
if [ "$ASSAIG" = "1" ]; then
    echo "   (assaig) escriuria $ETC/cloudpanel.conf i, si és nova, les pistes per a l'assistent"
else
    # El que necessiten els guions de root, en un lloc que el web no pot tocar.
    mkdir -p "$ETC"
    chmod 755 "$ETC"
    cat > "$ETC/cloudpanel.conf" <<EOF
# EsportWeb a CloudPanel. L'escriu tools/instalar-cloudpanel.sh.
SITE=$PRINCIPAL
ARREL=$ARREL
USUARI=$USUARI
PHP=$PHP_BIN
DOMINIS=$DOMINIS_COMES
CORREU=$CORREU
EOF
    chmod 644 "$ETC/cloudpanel.conf"
    # Les eines de root, en còpies de root.
    install -m 0755 -o root -g root "$ARREL/tools/certificat-cloudpanel.sh" "$SBIN/esportweb-certificat"

    if [ -z "$TRASLLAT" ]; then
        TESTIMONI="$(clau 24)"
        cat > "$ARREL/tenants/instalacio.json" <<EOF
{
    "servidor": "cloudpanel",
    "arrel": "$ARREL",
    "php": "$PHP_VER",
    "dominis": [$(printf '"%s",' "${NETS[@]}" | sed 's/,$//')],
    "db": {
        "host": "localhost", "port": 3306, "name": "$BD",
        "user": "$U_BD", "pass": "$CLAU_BD", "socket": "$SOCOL"
    },
    "provision": {
        "admin_user": "$U_ADMIN", "admin_pass": "$CLAU_ADMIN",
        "db_socket": "$SOCOL", "tenant_from": "localhost"
    }
}
EOF
        echo -n "$TESTIMONI" > "$ARREL/storage/instal-plataforma.token"
        chown "$USUARI:$USUARI" "$ARREL/tenants/instalacio.json" "$ARREL/storage/instal-plataforma.token"
        chmod 600 "$ARREL/tenants/instalacio.json" "$ARREL/storage/instal-plataforma.token"
    fi
    verd "   Fet."
fi

# ---------------------------------------------------------------- vhost

titol "7/8 · El vhost"
VHOST="${CROS_VHOST_SORTIDA:-/root/esportweb-vhost.conf}"
CONTINGUT="$(sed -e "s#@NOMS@#$NOMS#g" -e "s#@ARREL@#$ARREL#g" -e "s#@CONSOLA@#$CONSOLA#g" \
    -e "s#@PATRO@#$(printf '%s' "$PATRO" | sed 's/[\\&#]/\\&/g')#g" "$ORIGEN/tools/cloudpanel-vhost.conf")"
if [ "$ASSAIG" = "1" ] && [ -z "${CROS_VHOST_SORTIDA:-}" ]; then
    echo "   (assaig) escriuria $VHOST amb server_name $NOMS"
else
    printf '%s\n' "$CONTINGUT" > "$VHOST"
    chmod 600 "$VHOST" 2>/dev/null || true
    verd "   Escrit a $VHOST"
fi
echo "   A CloudPanel: Sites → $PRINCIPAL → Vhost. Esborreu-ho tot, enganxeu-hi"
echo "   el contingut d'aquest fitxer (cat $VHOST) i deseu."
echo "   I a Settings → PHP Settings: memory_limit 256M, max_execution_time 120,"
echo "   post_max_size 40M i upload_max_filesize 32M."

# ------------------------------------------------- feines i certificat

titol "8/8 · Feines automàtiques i certificat"
if [ "$ASSAIG" = "1" ]; then
    CROS_CONF_CLOUDPANEL=/dev/null bash "$ORIGEN/tools/instalar-cron.sh" --assaig --cron-d --usuari "$USUARI" --php "$PHP_BIN" "$ARREL" | sed 's/^/   /'
    CONF_ASSAIG="$(mktemp)"
    printf 'SITE=%s\n' "$PRINCIPAL" > "$CONF_ASSAIG"
    CROS_CONF_CLOUDPANEL="$CONF_ASSAIG" bash "$ORIGEN/tools/certificat-cloudpanel.sh" --assaig "${NETS[@]}" | sed 's/^/   /' || true
    rm -f "$CONF_ASSAIG"
else
    bash "$ARREL/tools/instalar-cron.sh" --sense-provar --cron-d --usuari "$USUARI" --php "$PHP_BIN" "$ARREL" | sed 's/^/   /'
    if [ "$CERTIFICAT" = "1" ]; then
        echo
        echo "   Ara es pot demanar el certificat de comodí per a ${NETS[*]}."
        echo "   Es valida pel DNS de Cloudflare: no cal que el DNS apunti encara aquí."
        read -rp "   El demano ara? [S/n]: " RESPOSTA
        case "${RESPOSTA:-s}" in
            [sS]*) "$SBIN/esportweb-certificat" ${CORREU:+--correu "$CORREU"} "${NETS[@]}" \
                     || groc "   No ha acabat. Torneu-hi quan vulgueu amb: sudo esportweb-certificat" ;;
            *) echo "   D'acord. Quan vulgueu: sudo esportweb-certificat" ;;
        esac
    else
        echo "   El certificat, quan vulgueu: sudo esportweb-certificat"
    fi
fi

# ------------------------------------------------------------------ final

IP="$(hostname -I 2>/dev/null | awk '{print $1}' || true)"
printf '\n'
verd "Gairebé a punt. Queda:"
echo "  1. Enganxar el vhost a CloudPanel (pas 7) i posar els límits de PHP."
if [ -n "$TRASLLAT" ]; then
    echo "  2. Provar-ho abans de canviar el DNS: al fitxer hosts del vostre ordinador,"
    echo "     «$IP $PRINCIPAL admin.$PRINCIPAL» (i algun subdomini de cros), i obrir-los."
    echo "  3. Canviar el DNS a Cloudflare: el registre A de cada domini i el de «*»"
    echo "     cap a $IP. Mireu al panell vell si hi ha entrat res mentre traslladàveu."
else
    echo "  2. Fer apuntar el DNS (A de cada domini i de «*») cap a $IP, i obrir:"
    if [ "$ASSAIG" = "0" ]; then
        printf '\n     \033[1mhttps://%s/install-plataforma.php?clau=%s\033[0m\n\n' "$PRINCIPAL" "$TESTIMONI"
    else
        echo "     https://$PRINCIPAL/install-plataforma.php?clau=…"
    fi
    echo "     L'assistent us demanarà el correu i el superadministrador."
fi
if [ -n "$CLAU_USUARI" ] && [ "$CLAU_USUARI" != "(assaig)" ]; then
    echo
    echo "  L'usuari $USUARI de CloudPanel (SSH/SFTP) té la contrasenya: $CLAU_USUARI"
    echo "  Apunteu-la o canvieu-la a CloudPanel: no es torna a ensenyar."
fi
