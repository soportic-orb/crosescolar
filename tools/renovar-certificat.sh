#!/usr/bin/env bash
#
# Renovació del certificat, per al cron de root.
#
# El panell no pot renovar res: per renovar un certificat cal ser root, i el
# servidor web no ho és ni ho ha de ser. Això ho fa aquest guió, que va al cron
# de root i que després deixa el resultat en un fitxer que el panell llegeix.
#
#   17 4 * * *  /usr/local/sbin/esportweb-renovar-certificat /var/www/crosescolar
#
# El cron crida una còpia de root (la posa tools/instalar-cron.sh), no aquest
# fitxer: tools/ és del web i root no ha d'executar res que el web pugui canviar.
#
# Funciona amb qualsevol certificat que certbot pugui renovar sol: els de
# «certbot --nginx» i els de comodí amb connector de DNS o amb acme-dns. Un
# comodí amb validació manual no es pot renovar sense una persona al davant;
# en aquest cas el guió no s'hi entreté i ho diu, i el panell avisa pel seu
# compte quan s'acosta la data.
set -uo pipefail

ARREL="${1:-$(cd "$(dirname "$0")/.." && pwd)}"
ESTAT="$ARREL/storage/certificat.json"
# L'usuari del web: el de la carpeta storage (a CloudPanel, cada web té el seu).
USUARI_WEB="${CROS_USUARI_WEB:-$(stat -c %U "$ARREL/storage" 2>/dev/null || echo www-data)}"
case "$USUARI_WEB" in root|UNKNOWN|"") USUARI_WEB="www-data" ;; esac

if [ "$(id -u)" != "0" ]; then
    echo "Aquest guió l'ha d'executar root (va al cron de root)." >&2
    exit 1
fi

apunta() {
    # Es desa com ha anat perquè el panell ho pugui ensenyar. La carpeta és del
    # web: s'escriu en un fitxer nou i es posa al seu lloc amb mv, que canvia
    # l'entrada sense seguir-la. Si s'hi hagués deixat un enllaç cap a un
    # fitxer del sistema, root no l'escriuria.
    mkdir -p "$(dirname "$ESTAT")"
    local nou
    nou="$(mktemp "$(dirname "$ESTAT")/.certificat.XXXXXX")" || return 0
    cat > "$nou" <<JSON
{
    "quan": "$(date '+%Y-%m-%d %H:%M:%S')",
    "resultat": "$1",
    "detall": $(printf '%s' "$2" | tail -c 400 | python3 -c 'import json,sys; print(json.dumps(sys.stdin.read()))' 2>/dev/null || echo '""')
}
JSON
    chown "$USUARI_WEB:$USUARI_WEB" "$nou" 2>/dev/null || true
    chmod 640 "$nou" 2>/dev/null || true
    mv -f "$nou" "$ESTAT"
}

if ! command -v certbot >/dev/null; then
    apunta "sense-certbot" "El servidor no té certbot instal·lat."
    echo "No hi ha certbot en aquest servidor." >&2
    exit 1
fi

# Els certificats amb validació manual demanen posar registres TXT a mà: no es
# poden renovar des d'un cron i no val la pena ni intentar-ho.
if grep -rqs 'authenticator = manual' /etc/letsencrypt/renewal/ \
   && ! grep -rqs 'manual_auth_hook' /etc/letsencrypt/renewal/; then
    apunta "manual" "El certificat es va demanar amb validació manual: s'ha de renovar a mà."
    echo "El certificat és de validació manual: renoveu-lo a mà abans que caduqui." >&2
    exit 0
fi

# A CloudPanel, el certificat de comodí porta desat el seu propi «deploy hook»
# (el posa tools/certificat-cloudpanel.sh), que el torna a instal·lar al
# CloudPanel en renovar-se. Recarregar l'nginx no hi fa cap mal.
SORTIDA="$(certbot renew --quiet --deploy-hook 'systemctl reload nginx' 2>&1)"
CODI=$?
if [ "$CODI" = "0" ]; then
    apunta "ok" "${SORTIDA:-Res a renovar encara.}"
else
    apunta "error" "$SORTIDA"
    echo "$SORTIDA" >&2
fi
exit "$CODI"
