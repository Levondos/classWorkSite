<?php

ini_set('display_errors', '0');
error_reporting(E_ALL);

try {
    require_once 'application/bootstrap.php';
} catch (Throwable $e) {
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Ошибка</title><link rel="stylesheet" href="/css/style.css"></head><body><section class="container"><div class="login"><h1>Ошибка приложения</h1><div class="error">'.htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8').'</div></div></section></body></html>';
}
