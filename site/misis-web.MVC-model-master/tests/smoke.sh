#!/usr/bin/env bash
set -euo pipefail

find . -name '*.php' -print0 | xargs -0 -n1 php -l >/tmp/project_lint.log
php -S 127.0.0.1:8091 index.php >/tmp/project_smoke_server.log 2>&1 &
server_pid=$!
trap 'kill "$server_pid" 2>/dev/null || true' EXIT
sleep 1
curl -fsS http://127.0.0.1:8091/ >/tmp/project_home.html
curl -fsS http://127.0.0.1:8091/users/register >/tmp/project_register.html
status=$(curl -s -o /tmp/project_404.html -w '%{http_code}' http://127.0.0.1:8091/no-page)
test "$status" = "404"
grep -q 'Войти в личный кабинет' /tmp/project_home.html
grep -q 'Регистрация' /tmp/project_register.html
