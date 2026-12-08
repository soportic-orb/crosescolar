#!/usr/bin/env bash
#
# Posa les feines automàtiques de la plataforma al cron.
#
# El panell no pot tocar el cron: ho ha de fer root, una vegada. Aquest guió hi
# deixa les feines que toquen, amb la carpeta d'aquest servidor:
#
#   sudo bash /var/www/crosescolar/tools/instalar-cron.sh
#
# Es pot tornar a fer tantes vegades com calgui: treu les línies de la
# plataforma que ja hi havia i hi posa les d'ara, sense tocar-ne cap altra.
# Serveix per als servidors instal·lats abans que hi hagués alguna feina nova
# (els enviaments de correu, per exemple).
#
# En un servidor amb CloudPanel les feines van a /etc/cron.d/esportweb i no al
# crontab de l'usuari: CloudPanel reescriu aquell crontab sencer cada vegada
# que es toca una tasca des del seu panell, i les nostres desapareixerien.
#
# Opcions:
#   --assaig        només ensenya què hi posaria, sense tocar res
#   --usuari NOM    l'usuari del servidor web (si no, el de la carpeta storage)
#   --php CAMÍ      el PHP que ha de fer les feines (si no, «php»; a CloudPanel,
#                   el de la versió del web)
#   --cron-d        les feines a /etc/cron.d/esportweb (a CloudPanel, sempre)
#   --sense-provar  no fa la primera passada dels enviaments en acabar
set -euo pipefail

ASSAIG=0
PROVAR=1
CRON_D=0
ARREL=""
PHP_BIN=""
USUARI_WEB="${CROS_USUARI_WEB:-}"
# On van les coses de root. Les proves les canvien per no tocar el sistema.
FITXER_CRON_D="${CROS_CRON_D:-/etc/cron.d/esportweb}"
SBIN="${CROS_SBIN:-/usr/local/sbin}"
CONF_CLOUDPANEL="${CROS_CONF_CLOUDPANEL:-/etc/esportweb/cloudpanel.conf}"
while [ $# -gt 0 ]; do
    case "$1" in
        --assaig) ASSAIG=1; shift ;;
        --sense-provar) PROVAR=0; shift ;;
        --cron-d) CRON_D=1; shift ;;
        --usuari) USUARI_WEB="${2:-}"; shift 2 ;;
        --php) PHP_BIN="${2:-}"; shift 2 ;;
        -h|--help) sed -n '2,25p' "$0" | sed 's/^# \{0,1\}//'; exit 0 ;;
        *) ARREL="$1"; shift ;;
    esac
done
ARREL="${ARREL:-$(cd "$(dirname "$0")/.." && pwd)}"
ARREL="${ARREL%/}"

# Un valor de la configuració de CloudPanel que va escriure l'instal·lador.
# Es llegeix línia a línia, sense «source»: no s'executa res del fitxer.
conf() {
    [ -r "$CONF_CLOUDPANEL" ] && sed -n "s/^$1=//p" "$CONF_CLOUDPANEL" | tail -1 || true
}
if [ -r "$CONF_CLOUDPANEL" ] || command -v clpctl >/dev/null 2>&1; then
    CRON_D=1
fi
if [ -z "$USUARI_WEB" ]; then
    USUARI_WEB="$(conf USUARI)"
fi
if [ -z "$USUARI_WEB" ]; then
    USUARI_WEB="$(stat -c %U "$ARREL/storage" 2>/dev/null || echo www-data)"
    case "$USUARI_WEB" in root|UNKNOWN|"") USUARI_WEB="www-data" ;; esac
fi
if [ -z "$PHP_BIN" ]; then
    PHP_BIN="$(conf PHP)"
fi
PHP_BIN="${PHP_BIN:-php}"

# La renovació del certificat la fa root, i root no ha d'executar mai un fitxer
# que el web pot reescriure (tools/ és del web: les actualitzacions hi
# escriuen). Se'n fa una còpia de root i el cron crida aquella.
RENOVAR="$SBIN/esportweb-renovar-certificat"

# Les feines del servidor web. Si se n'afegeix una, va aquí i prou: l'instal·lador
# també fa servir aquest guió. Al cron.d hi va l'usuari al davant.
feines_web() {
    local qui="${1:-}"
    cat <<EOF
*/5 * * * *  ${qui}cd $ARREL && $PHP_BIN tools/platform.php enviaments >/dev/null 2>&1
*/15 * * * * ${qui}cd $ARREL && $PHP_BIN tools/platform.php vigilar >/dev/null 2>&1
0 3 * * *    ${qui}cd $ARREL && $PHP_BIN tools/platform.php copies >/dev/null 2>&1
30 4 * * *   ${qui}cd $ARREL && $PHP_BIN tools/platform.php repassar >/dev/null 2>&1
15 5 * * 1   ${qui}cd $ARREL && $PHP_BIN tools/platform.php purgar --de-veritat >/dev/null 2>&1
EOF
}

# La renovació del certificat va al cron de root, no al del servidor web:
# renovar demana permisos que el web no ha de tenir mai.
feina_root() {
    local qui="${1:-}"
    echo "17 4 * * *   ${qui}$RENOVAR $ARREL >/dev/null 2>&1"
}

fitxer_cron_d() {
    echo "# Feines de la plataforma EsportWeb. L'escriu tools/instalar-cron.sh:"
    echo "# no ho toqueu a mà, que es reescriu sencer en tornar-lo a executar."
    echo "SHELL=/bin/sh"
    echo "PATH=/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin"
    echo
    feines_web "$USUARI_WEB "
    feina_root "root "
}

if [ "$ASSAIG" = "1" ]; then
    if [ "$CRON_D" = "1" ]; then
        echo "A $FITXER_CRON_D:"
        fitxer_cron_d
    else
        echo "Al cron de $USUARI_WEB:"
        feines_web
        echo
        echo "Al cron de root:"
        feina_root
    fi
    exit 0
fi

if [ "$(id -u)" != "0" ]; then
    echo "Aquest guió l'ha d'executar root:  sudo bash $ARREL/tools/instalar-cron.sh" >&2
    exit 1
fi
if [ ! -f "$ARREL/tools/platform.php" ]; then
    echo "A $ARREL no hi ha la plataforma. Digueu-me la carpeta:  bash instalar-cron.sh /var/www/crosescolar" >&2
    exit 1
fi
if ! id "$USUARI_WEB" >/dev/null 2>&1; then
    echo "L'usuari $USUARI_WEB no existeix. Digueu quin és el del servidor web amb --usuari." >&2
    exit 1
fi
if [ "$CRON_D" = "0" ] && ! command -v crontab >/dev/null 2>&1; then
    echo "Aquest servidor no té cron. Instal·leu-lo (apt install cron) i torneu-ho a provar." >&2
    exit 1
fi

# La còpia de root del guió de renovació.
mkdir -p "$SBIN"
install -m 0755 -o root -g root "$ARREL/tools/renovar-certificat.sh" "$RENOVAR" 2>/dev/null \
    || { cp "$ARREL/tools/renovar-certificat.sh" "$RENOVAR"; chmod 0755 "$RENOVAR"; }

CRON="$(mktemp)"
trap 'rm -f "$CRON"' EXIT

if [ "$CRON_D" = "1" ]; then
    mkdir -p "$(dirname "$FITXER_CRON_D")"
    fitxer_cron_d > "$CRON"
    install -m 0644 "$CRON" "$FITXER_CRON_D" 2>/dev/null || { cp "$CRON" "$FITXER_CRON_D"; chmod 0644 "$FITXER_CRON_D"; }
    # Les que hi hagués d'abans als crontabs farien la feina dues vegades.
    if command -v crontab >/dev/null 2>&1; then
        if crontab -u "$USUARI_WEB" -l 2>/dev/null | grep -q 'tools/platform.php'; then
            crontab -u "$USUARI_WEB" -l 2>/dev/null | grep -v 'tools/platform.php' > "$CRON" || true
            crontab -u "$USUARI_WEB" "$CRON"
        fi
        if crontab -l 2>/dev/null | grep -q 'renovar-certificat'; then
            crontab -l 2>/dev/null | grep -v 'renovar-certificat' > "$CRON" || true
            crontab "$CRON"
        fi
    fi
    echo "Fet. A $FITXER_CRON_D hi ha $(grep -c 'tools/platform.php' "$FITXER_CRON_D") feines de la plataforma, com a $USUARI_WEB:"
else
    crontab -u "$USUARI_WEB" -l 2>/dev/null | grep -v 'tools/platform.php' > "$CRON" || true
    feines_web >> "$CRON"
    crontab -u "$USUARI_WEB" "$CRON"

    crontab -l 2>/dev/null | grep -v 'renovar-certificat' > "$CRON" || true
    feina_root >> "$CRON"
    crontab "$CRON"
    echo "Fet. Al cron de $USUARI_WEB hi ha $(crontab -u "$USUARI_WEB" -l | grep -c 'tools/platform.php') feines de la plataforma:"
fi
echo "  enviaments cada 5 minuts, vigilància cada quart, còpies a les 3,"
echo "  repàs a les 4:30 i purga els dilluns. La renovació del certificat, com a root."

# La primera passada dels enviaments, ara mateix: el que estigui programat i ja
# toqui surt sense esperar el cron, i el panell deixa d'avisar.
if [ "$PROVAR" = "1" ]; then
    echo
    echo "Primera passada dels enviaments:"
    if su -s /bin/sh -c "cd '$ARREL' && $PHP_BIN tools/platform.php enviaments -v" "$USUARI_WEB"; then
        echo "D'ara endavant ho fa el cron sol."
    else
        echo "No ha anat bé. Proveu-ho a mà per veure l'error:" >&2
        echo "  cd $ARREL && sudo -u $USUARI_WEB $PHP_BIN tools/platform.php enviaments -v" >&2
    fi
fi
