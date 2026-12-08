#!/usr/bin/env bash
#
# Proves de l'script d'instal·lació del servidor.
#
# No instal·la res: comprova la sintaxi, que l'assaig arribi al final i que les
# funcions que fan feina de debò no es morin amb les opcions estrictes de bash
# («set -euo pipefail»), que és el que fa que un error passi desapercebut.
set -uo pipefail

SCRIPT="$(cd "$(dirname "$0")/.." && pwd)/tools/instalar-vps.sh"
CORRECTES=0
ERRORS=0

check() {
    if [ "$2" = "0" ]; then
        CORRECTES=$((CORRECTES + 1)); echo "  OK   $1"
    else
        ERRORS=$((ERRORS + 1)); echo "  FALLA $1${3:+ → $3}"
    fi
}

echo
echo "== L'script d'instal·lació =="

bash -n "$SCRIPT" >/dev/null 2>&1
check "La sintaxi és correcta" "$?"

# Les funcions, amb les mateixes opcions estrictes que fa servir l'script.
FUNCIONS="$(sed -n '/^clau()/,/^}/p' "$SCRIPT")"
SORTIDA="$(bash -euo pipefail -c "$FUNCIONS
CLAU=\"\$(clau)\"
LLARGA=\"\$(clau 24)\"
echo \"\${#CLAU} \${#LLARGA} \$CLAU\"" 2>&1)"
ESTAT=$?
check "Les contrasenyes es generen sense matar l'script" "$ESTAT" "$SORTIDA"

if [ "$ESTAT" = "0" ]; then
    set -- $SORTIDA
    [ "${1:-0}" -ge 24 ] && [ "${2:-0}" -ge 40 ]
    check "I tenen la llargada que toca" "$?" "${1:-?} i ${2:-?} caràcters"
    [[ "${3:-}" =~ ^[a-zA-Z0-9]+$ ]]
    check "Sense caràcters que despistin la línia d'ordres" "$?" "${3:-}"

    UNA="$(bash -euo pipefail -c "$FUNCIONS
clau")"
    ALTRA="$(bash -euo pipefail -c "$FUNCIONS
clau")"
    [ "$UNA" != "$ALTRA" ]
    check "I dues seguides no són iguals" "$?"
fi

# L'assaig ha d'arribar al final sense tocar res.
TEMP="$(mktemp -d)"
bash "$SCRIPT" --assaig --sense-paquets --sense-certificat \
    --dominis crosescolar.test,crosescolar.example --arrel "$TEMP/cros" > "$TEMP/assaig.log" 2>&1
check "L'assaig acaba bé" "$?" "$(tail -3 "$TEMP/assaig.log" 2>/dev/null)"

grep -q "8/8" "$TEMP/assaig.log" 2>/dev/null
check "I arriba a l'últim pas" "$?"

[ ! -d "$TEMP/cros" ]
check "Sense haver tocat res" "$?"

# Un domini mal escrit s'ha de notar abans de començar.
bash "$SCRIPT" --assaig --sense-paquets --dominis 'aixo no val' >/dev/null 2>&1
[ "$?" != "0" ]
check "Un domini que no ho és atura l'script" "$?"

# El pas del certificat ha d'oferir les dues vies i, si no se'n posa cap, ha
# d'avisar ben clar que el web quedarà sense xifrar: és el que separa un web
# publicat a mitges d'un web publicat malament.
grep -q 'certbot --nginx' "$SCRIPT"
check "Ofereix el certificat automàtic" "$?"

grep -q "certonly --manual --preferred-challenges dns" "$SCRIPT"
check "I el de comodí per DNS" "$?"

grep -q 'sense xifrar' "$SCRIPT"
check "Sense certificat, avisa que el web va sense xifrar" "$?"

# Les feines automàtiques: les posa tools/instalar-cron.sh, també en un
# servidor que ja funciona. Hi ha de ser la dels enviaments de correu, que
# va faltar als servidors instal·lats abans de la 1.51.
CRONSH="$(dirname "$SCRIPT")/instalar-cron.sh"
bash -n "$CRONSH" >/dev/null 2>&1
check "El guió del cron té la sintaxi correcta" "$?"

FEINES="$(bash "$CRONSH" --assaig --usuari www-data /var/www/prova 2>&1)"
check "I l'assaig ensenya les feines sense tocar res" "$?" "$FEINES"
for FEINA in enviaments vigilar copies repassar purgar; do
    echo "$FEINES" | grep -q "cd /var/www/prova && php tools/platform.php $FEINA"
    check "Hi ha la feina «$FEINA», amb la carpeta del servidor" "$?"
done
echo "$FEINES" | grep -q '^\*/5 .*enviaments'
check "Els enviaments, cada cinc minuts" "$?"
echo "$FEINES" | grep -q "/usr/local/sbin/esportweb-renovar-certificat /var/www/prova"
check "I la renovació del certificat, al cron de root i amb una còpia de root" "$?"
echo "$FEINES" | grep -q "tools/renovar-certificat"
[ "$?" != "0" ]
check "Root no executa cap fitxer de tools/, que és del web" "$?"

# A CloudPanel les feines van a /etc/cron.d, amb l'usuari del web i el PHP
# de la seva versió: CloudPanel reescriu el crontab de l'usuari sencer.
FEINES_D="$(CROS_CONF_CLOUDPANEL=/dev/null bash "$CRONSH" --assaig --cron-d --usuari esportweb --php /usr/bin/php8.3 /home/esportweb/htdocs/esportweb.cat 2>&1)"
echo "$FEINES_D" | grep -q '^\*/5 \* \* \* \*  esportweb cd /home/esportweb/htdocs/esportweb.cat && /usr/bin/php8.3 tools/platform.php enviaments'
check "Amb --cron-d, cada feina porta l'usuari del web i el seu PHP" "$?" "$FEINES_D"
echo "$FEINES_D" | grep -q '^17 4 \* \* \*   root /usr/local/sbin/esportweb-renovar-certificat '
check "I la del certificat, com a root" "$?"
echo "$FEINES_D" | grep -q '^PATH='
check "Amb el PATH posat, que el cron.d no en dona" "$?"

# --- CloudPanel ---------------------------------------------------------------
echo
echo "== CloudPanel =="
DIR_TOOLS="$(dirname "$SCRIPT")"
for G in instalar-cloudpanel.sh certificat-cloudpanel.sh traslladar.sh; do
    bash -n "$DIR_TOOLS/$G" >/dev/null 2>&1
    check "$G té la sintaxi correcta" "$?"
done

VHOST="$TEMP/vhost.conf"
PLA="$(CROS_HOMES=/home CROS_VHOST_SORTIDA="$VHOST" bash "$DIR_TOOLS/instalar-cloudpanel.sh" --assaig \
    --dominis esportweb.cat,crosescolar.cat --usuari esportweb 2>&1)"
check "L'assaig de l'instal·lador de CloudPanel acaba bé" "$?" "$(echo "$PLA" | tail -3)"
echo "$PLA" | grep -q "clpctl site:add:php --domainName=esportweb.cat --phpVersion=8.3 --vhostTemplate='Generic' --siteUser=esportweb"
check "Crearia el web a CloudPanel amb clpctl" "$?"
grep -q 'server_name esportweb.cat \*.esportweb.cat crosescolar.cat \*.crosescolar.cat;' "$VHOST"
check "El vhost atén els dos dominis i tots els seus subdominis" "$?"
grep -q 'set $cros_uploads /home/esportweb/htdocs/esportweb.cat/tenants/$1/uploads;' "$VHOST"
check "Les pujades de cada cros, de la seva carpeta" "$?"
grep -q '(esportweb\\.cat|crosescolar\\.cat)' "$VHOST"
check "Amb els dominis ben escapats a l'expressió" "$?" "$(grep -n 'cros_uploads' "$VHOST" | head -2)"
grep -q 'fastcgi_pass 127.0.0.1:{{php_fpm_port}};' "$VHOST" && grep -q '{{ssl_certificate}}' "$VHOST" && grep -q '{{root}}' "$VHOST"
check "Deixa a CloudPanel el PHP, el certificat i la carpeta ({{…}})" "$?"
grep -qE '^\s*map ' "$VHOST"
[ "$?" != "0" ]
check "Sense «map», que hauria d'anar fora del server" "$?"
for C in app storage tenants tools docs; do
    grep -q "location ^~ /$C/ *{ deny all; return 404; }" "$VHOST"
    check "Tanca /$C/" "$?"
done
grep -q '@[A-Z]*@' "$VHOST"
[ "$?" != "0" ]
check "No hi queda cap marcador sense omplir" "$?"
echo "$PLA" | grep -q "esportweb cd /home/esportweb/htdocs/esportweb.cat && /usr/bin/php8.3 tools/platform.php enviaments"
check "Les feines, amb el PHP de la versió del web" "$?"

CERT="$(CROS_CONF_CLOUDPANEL=/dev/null bash "$DIR_TOOLS/certificat-cloudpanel.sh" --assaig esportweb.cat crosescolar.cat 2>&1 || true)"
echo "$CERT" | grep -q -- "--dns-cloudflare " && echo "$CERT" | grep -q -- "-d esportweb.cat -d \*.esportweb.cat -d crosescolar.cat -d \*.crosescolar.cat"
check "El certificat és de comodí, per DNS de Cloudflare i amb tots els dominis" "$?" "$CERT"
echo "$CERT" | grep -q -- "--deploy-hook /usr/local/sbin/esportweb-certificat --posa"
check "I en renovar-se es torna a posar sol al CloudPanel" "$?"
CONF_PROVA="$TEMP/cloudpanel.conf"
printf 'SITE=esportweb.cat\nDOMINIS=esportweb.cat,crosescolar.cat\n' > "$CONF_PROVA"
POSA="$(CROS_CONF_CLOUDPANEL="$CONF_PROVA" bash "$DIR_TOOLS/certificat-cloudpanel.sh" --assaig 2>&1)"
echo "$POSA" | grep -q "clpctl site:install:certificate --domainName=esportweb.cat --privateKey=/etc/letsencrypt/live/esportweb/privkey.pem"
check "Sense dominis, fa servir els de la instal·lació i el posa al web amb clpctl" "$?" "$POSA"
bash "$DIR_TOOLS/certificat-cloudpanel.sh" --assaig 'no val' >/dev/null 2>&1
[ "$?" != "0" ]
check "Un domini mal escrit atura el guió del certificat" "$?"

mkdir -p "$TEMP/vell/tenants"
echo '<?php return [];' > "$TEMP/vell/tenants/platform.php"
bash "$DIR_TOOLS/traslladar.sh" --assaig "$TEMP/vell" | grep -q "base de dades de la plataforma i la de cada cros"
check "L'assaig del trasllat diu què s'emportarà" "$?"
bash "$DIR_TOOLS/traslladar.sh" --assaig "$TEMP" >/dev/null 2>&1
[ "$?" != "0" ]
check "Sense plataforma configurada, el trasllat no fa res" "$?"

grep -q 'tools/instalar-cron.sh' "$SCRIPT"
check "L'instal·lador posa les feines amb aquest mateix guió" "$?"

rm -rf "$TEMP"

echo
echo "== Resultat =="
echo "  $CORRECTES proves correctes, $ERRORS errors"
echo
[ "$ERRORS" = "0" ]
