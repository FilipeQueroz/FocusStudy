#!/usr/bin/env bash
# Envia FocusStudy/ para a pasta htdocs da hospedagem, por FTP com criptografia.
# Não apaga nada no servidor e nunca toca em conexao.local.php nem em uploads/.
set -euo pipefail

for nome in FTP_SERVIDOR FTP_USUARIO LFTP_PASSWORD; do
    if [ -z "${!nome:-}" ]; then
        echo "::error::Falta cadastrar os segredos FTP_SERVIDOR, FTP_USUARIO e FTP_SENHA no GitHub."
        exit 1
    fi
done
export LFTP_PASSWORD

lftp --norc --env-password -u "$FTP_USUARIO" "ftp://$FTP_SERVIDOR" <<'COMANDOS'
set cmd:fail-exit yes
set ftp:ssl-force yes
set ftp:ssl-protect-data yes
set ssl:verify-certificate yes
set net:timeout 30
set net:max-retries 3
set net:reconnect-interval-base 5
cd /htdocs
mirror --reverse --no-perms --verbose=1 --exclude ^config/conexao\.local --exclude ^uploads/ FocusStudy .
COMANDOS

echo "Site atualizado."
