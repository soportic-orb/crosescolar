#!/usr/bin/env bash
#
# Trasllat de la plataforma a un altre servidor: la part del servidor d'abans.
#
# Fa un sol paquet amb tot el que no és codi: la base de dades de la plataforma
# i la de cada cros, la carpeta de cada cros (configuració, fitxers pujats,
# documents), els fitxers pujats de la plataforma i storage. Al servidor nou,
# tools/instalar-cloudpanel.sh --trasllat el desa al seu lloc.
#
#   sudo bash /var/www/crosescolar/tools/traslladar.sh
#
# Opcions:
#   --sortida FITXER  on es desa el paquet (per defecte, /root/esportweb-trasllat-<data>.tar.gz)
#   --amb-copies      hi posa també les còpies de seguretat (storage/backups), que pesen
#   --assaig          diu què faria, sense tocar res
#
# El paquet porta les contrasenyes de les bases de dades: es desa només per a
# root. Porteu-lo al servidor nou amb scp i esborreu-lo dels dos llocs en acabar.
#
# Feu-lo just abans de canviar el DNS: el que entri al servidor d'abans després
# de fer el paquet (una inscripció, un tiquet) no hi serà.
set -euo pipefail

ARREL=""
SORTIDA=""
COPIES=0
ASSAIG=0
while [ $# -gt 0 ]; do
    case "$1" in
        --sortida) SORTIDA="${2:-}"; shift 2 ;;
        --amb-copies) COPIES=1; shift ;;
        --assaig) ASSAIG=1; shift ;;
        -h|--ajuda) sed -n '2,22p' "$0" | sed 's/^# \{0,1\}//'; exit 0 ;;
        -*) echo "Opció desconeguda: $1" >&2; exit 1 ;;
        *) ARREL="$1"; shift ;;
    esac
done
ARREL="${ARREL:-$(cd "$(dirname "$0")/.." && pwd)}"
ARREL="${ARREL%/}"
SORTIDA="${SORTIDA:-/root/esportweb-trasllat-$(date +%Y%m%d-%H%M).tar.gz}"

if [ ! -f "$ARREL/tenants/platform.php" ]; then
    echo "A $ARREL no hi ha cap plataforma configurada (falta tenants/platform.php)." >&2
    exit 1
fi

if [ "$ASSAIG" = "1" ]; then
    echo "Faria el paquet $SORTIDA amb:"
    echo "  - la base de dades de la plataforma i la de cada cros (mysqldump)"
    echo "  - tenants/ (la carpeta de cada cros), uploads/ i storage/"
    [ "$COPIES" = "1" ] || echo "    (sense storage/backups: afegiu --amb-copies per portar-les)"
    exit 0
fi

if [ "$(id -u)" != "0" ]; then
    echo "Aquest guió l'ha d'executar root:  sudo bash $ARREL/tools/traslladar.sh" >&2
    exit 1
fi

USUARI_WEB="$(stat -c %U "$ARREL/storage" 2>/dev/null || echo www-data)"
case "$USUARI_WEB" in root|UNKNOWN|"") USUARI_WEB="www-data" ;; esac
MYSQLDUMP="$(command -v mariadb-dump || command -v mysqldump || true)"
MYSQL="$(command -v mariadb || command -v mysql || true)"
[ -n "$MYSQLDUMP" ] && [ -n "$MYSQL" ] || { echo "Falta mysqldump al servidor." >&2; exit 1; }

TEMP="$(mktemp -d)"
CNF="$(mktemp)"
chmod 600 "$CNF"
trap 'rm -rf "${TEMP:?}"; rm -f "$CNF"' EXIT
mkdir -p "$TEMP/trasllat/sql" "$TEMP/dades"

# Les bases de dades i qui hi pot entrar, dels fitxers de configuració. Els
# llegeix PHP com a usuari del web, no com a root.
COMPTES="$(su -s /bin/sh "$USUARI_WEB" -c "cd '$ARREL' && php -r '
    \$p = require \"tenants/platform.php\";
    echo \"plataforma\t\", \$p[\"db\"][\"name\"] ?? \"\", \"\n\";
    \$a = (array) (\$p[\"provision\"] ?? []);
    echo \"admin\t\", \$a[\"admin_user\"] ?? \"\", \"\t\", base64_encode((string) (\$a[\"admin_pass\"] ?? \"\")), \"\n\";
    foreach (glob(\"tenants/*/config.php\") as \$f) { \$c = require \$f; echo \"web\t\", \$c[\"db\"][\"name\"] ?? \"\", \"\n\"; }
'")"

# Entrar a la base de dades: com a root pel sòcol, o amb l'usuari que crea les
# dels clients, que les pot llegir totes.
if "$MYSQL" -u root -e "SELECT 1" >/dev/null 2>&1; then
    printf '[client]\nuser=root\n' > "$CNF"
else
    ADMIN="$(printf '%s\n' "$COMPTES" | awk -F'\t' '$1=="admin"{print $2}')"
    CLAU="$(printf '%s\n' "$COMPTES" | awk -F'\t' '$1=="admin"{print $3}' | base64 -d 2>/dev/null || true)"
    printf '[client]\nuser=%s\npassword="%s"\n' "$ADMIN" "$(printf '%s' "$CLAU" | sed 's/[\\"]/\\&/g')" > "$CNF"
    "$MYSQL" --defaults-extra-file="$CNF" -e "SELECT 1" >/dev/null 2>&1 || {
        echo "No puc entrar a la base de dades ni com a root ni amb l'usuari de tenants/platform.php." >&2
        exit 1
    }
fi

BASES=()
while IFS=$'\t' read -r tipus nom _; do
    [ "$tipus" = "plataforma" ] || [ "$tipus" = "web" ] || continue
    [[ "$nom" =~ ^[A-Za-z0-9_]{1,64}$ ]] || { echo "  Me salto una base de dades amb un nom estrany: «$nom»" >&2; continue; }
    echo "  Bolcant $nom…"
    "$MYSQLDUMP" --defaults-extra-file="$CNF" --single-transaction --quick --routines --triggers \
        --hex-blob --no-tablespaces --default-character-set=utf8mb4 "$nom" > "$TEMP/trasllat/sql/$nom.sql"
    BASES+=("$nom")
done <<< "$COMPTES"

echo "  Copiant tenants/, uploads/ i storage/…"
for carpeta in tenants uploads storage; do
    [ -d "$ARREL/$carpeta" ] || continue
    EXCLOU=(--exclude=./instal-plataforma.token --exclude=./certificat.json)
    [ "$COPIES" = "1" ] || EXCLOU+=(--exclude=./backups)
    mkdir -p "$TEMP/dades/$carpeta"
    tar -C "$ARREL/$carpeta" "${EXCLOU[@]}" -cf - . | tar -C "$TEMP/dades/$carpeta" -xf -
done

VERSIO="$(sed -n "s/.*'version' => '\([^']*\)'.*/\1/p" "$ARREL/app/version.php" | head -1)"
cat > "$TEMP/trasllat/MANIFEST" <<EOF
EsportWeb — paquet de trasllat
data: $(date '+%Y-%m-%d %H:%M:%S')
servidor: $(hostname)
arrel: $ARREL
versio: $VERSIO
bases: ${BASES[*]}
EOF

( umask 077; tar -C "$TEMP" -czf "$SORTIDA" trasllat dades )
chmod 600 "$SORTIDA"
echo
echo "Fet: $SORTIDA ($(du -h "$SORTIDA" | cut -f1), ${#BASES[@]} bases de dades)."
echo "Porteu-lo al servidor nou (scp $SORTIDA root@SERVIDOR-NOU:/root/) i allà:"
echo "  sudo bash tools/instalar-cloudpanel.sh --dominis ... --trasllat /root/$(basename "$SORTIDA")"
echo "Porta contrasenyes: esborreu-lo dels dos servidors quan hagueu acabat."
