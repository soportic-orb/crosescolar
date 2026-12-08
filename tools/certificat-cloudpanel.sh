#!/usr/bin/env bash
#
# El certificat de comodí a CloudPanel.
#
# Cada cros és un subdomini que neix quan es dona d'alta, de manera que cal un
# certificat de comodí (*.esportweb.cat). Let's Encrypt només en dona si es
# valida pel DNS, i el botó de CloudPanel valida pel web: no en pot demanar
# cap. Aquest guió el demana amb certbot i el connector de Cloudflare (on hi
# ha la zona dels dominis) i el posa al web de CloudPanel amb clpctl.
#
# El demana i l'instal·la, com a root:
#
#   sudo esportweb-certificat                        (els dominis de la instal·lació)
#   sudo esportweb-certificat esportweb.cat crosescolar.cat
#
# Opcions:
#   --posa          només el torna a posar al CloudPanel (ho fa sol en renovar-se)
#   --correu ADREÇA on Let's Encrypt avisa si alguna cosa va malament
#   --assaig        diu què faria, sense tocar res
#
# Es renova sol: certbot desa al certificat l'ordre que el torna a posar al
# CloudPanel, i el temporitzador de certbot (o el cron de la plataforma) el
# renova abans que caduqui.
#
# L'instal·lador en deixa una còpia de root a /usr/local/sbin/esportweb-certificat:
# és aquella la que s'ha de fer servir, no la de tools/, que és del web.
set -euo pipefail

CONF="${CROS_CONF_CLOUDPANEL:-/etc/esportweb/cloudpanel.conf}"
CREDENCIALS="${CROS_CLOUDFLARE_INI:-/root/.secrets/esportweb-cloudflare.ini}"
NOM_CERT="esportweb"
ASSAIG=0
NOMES_POSAR=0
CORREU=""
DOMINIS=()

while [ $# -gt 0 ]; do
    case "$1" in
        --posa) NOMES_POSAR=1; shift ;;
        --assaig) ASSAIG=1; shift ;;
        --correu) CORREU="${2:-}"; shift 2 ;;
        -h|--ajuda) sed -n '2,27p' "$0" | sed 's/^# \{0,1\}//'; exit 0 ;;
        -*) echo "Opció desconeguda: $1" >&2; exit 1 ;;
        *) DOMINIS+=("$1"); shift ;;
    esac
done

# Un valor de la configuració, llegit línia a línia (sense executar-la).
conf() {
    [ -r "$CONF" ] && sed -n "s/^$1=//p" "$CONF" | tail -1 || true
}

SITE="$(conf SITE)"
[ -n "$CORREU" ] || CORREU="$(conf CORREU)"
if [ ${#DOMINIS[@]} -eq 0 ]; then
    IFS=',' read -ra DOMINIS <<< "$(conf DOMINIS)"
fi

# Posa el certificat al web de CloudPanel. En una renovació, certbot diu on és
# amb RENEWED_LINEAGE.
posa() {
    local carpeta="${RENEWED_LINEAGE:-/etc/letsencrypt/live/$NOM_CERT}"
    if [ -z "$SITE" ]; then
        echo "No sé quin és el web de CloudPanel: falta SITE a $CONF." >&2
        return 1
    fi
    if [ "$ASSAIG" = "1" ]; then
        echo "clpctl site:install:certificate --domainName=$SITE --privateKey=$carpeta/privkey.pem --certificate=$carpeta/cert.pem --certificateChain=$carpeta/chain.pem"
        return 0
    fi
    clpctl site:install:certificate --domainName="$SITE" \
        --privateKey="$carpeta/privkey.pem" \
        --certificate="$carpeta/cert.pem" \
        --certificateChain="$carpeta/chain.pem"
}

if [ "$ASSAIG" = "0" ] && [ "$(id -u)" != "0" ]; then
    echo "Aquest guió l'ha d'executar root:  sudo esportweb-certificat" >&2
    exit 1
fi
if [ "$ASSAIG" = "0" ] && ! command -v clpctl >/dev/null 2>&1; then
    echo "Aquí no hi ha CloudPanel (falta clpctl)." >&2
    exit 1
fi

if [ "$NOMES_POSAR" = "1" ]; then
    posa
    exit $?
fi

# Els noms del certificat: cada domini i el seu comodí.
NOMS=()
for d in "${DOMINIS[@]}"; do
    d="$(echo "$d" | tr -d ' ' | tr '[:upper:]' '[:lower:]')"
    [ -n "$d" ] || continue
    [[ "$d" =~ ^[a-z0-9]([a-z0-9-]*[a-z0-9])?(\.[a-z0-9]([a-z0-9-]*[a-z0-9])?)+$ ]] || { echo "«$d» no és un domini." >&2; exit 1; }
    NOMS+=(-d "$d" -d "*.$d")
done
if [ ${#NOMS[@]} -eq 0 ]; then
    echo "Digueu-me els dominis:  sudo esportweb-certificat esportweb.cat crosescolar.cat" >&2
    exit 1
fi

# L'ordre que es desa amb el certificat i que certbot farà en cada renovació.
GANXO="/usr/local/sbin/esportweb-certificat --posa"
ORDRE=(certbot certonly --dns-cloudflare --dns-cloudflare-credentials "$CREDENCIALS"
    --dns-cloudflare-propagation-seconds 30 --cert-name "$NOM_CERT" --expand
    --agree-tos --non-interactive --keep-until-expiring --deploy-hook "$GANXO")
if [ -n "$CORREU" ]; then
    ORDRE+=(-m "$CORREU")
else
    ORDRE+=(--register-unsafely-without-email)
fi
ORDRE+=("${NOMS[@]}")

if [ "$ASSAIG" = "1" ]; then
    echo "${ORDRE[*]}"
    posa
    exit 0
fi

# certbot i el connector de Cloudflare.
if ! command -v certbot >/dev/null 2>&1 || ! certbot plugins 2>/dev/null | grep -q dns-cloudflare; then
    echo "Instal·lo certbot i el connector de Cloudflare…"
    DEBIAN_FRONTEND=noninteractive apt-get install -y -qq certbot python3-certbot-dns-cloudflare >/dev/null
fi

# El testimoni de Cloudflare: es demana una vegada i es desa només per a root.
if [ ! -s "$CREDENCIALS" ]; then
    echo "Cal un testimoni (API token) de Cloudflare que pugui editar el DNS dels dominis."
    echo "A Cloudflare: My Profile → API Tokens → Create Token → plantilla «Edit zone DNS»,"
    echo "i a «Zone Resources» trieu-hi totes les zones (${DOMINIS[*]})."
    read -rsp "   Testimoni: " TESTIMONI
    echo
    [ -n "$TESTIMONI" ] || { echo "Sense testimoni no es pot demanar el certificat." >&2; exit 1; }
    mkdir -p "$(dirname "$CREDENCIALS")"
    chmod 700 "$(dirname "$CREDENCIALS")"
    ( umask 077; printf 'dns_cloudflare_api_token = %s\n' "$TESTIMONI" > "$CREDENCIALS" )
fi
chmod 600 "$CREDENCIALS"

echo "Demano el certificat per a: ${DOMINIS[*]} (i els seus comodins)…"
"${ORDRE[@]}"
# Si ja n'hi havia un de vigent amb els mateixos noms, certbot no fa res i el
# ganxo no corre: es posa igualment, que així el web el té segur.
posa
echo "Fet. El certificat és al web $SITE de CloudPanel i es renovarà sol."
