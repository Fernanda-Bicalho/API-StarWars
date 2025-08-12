<//?php
// router.php — serve arquivos estáticos, senão passa para index.php

if (php_sapi_name() === 'cli-server') {
    $url  = parse_url($_SERVER['REQUEST_URI']);
    $file = __DIR__ . $url['path'];
    if (is_file($file)) {
        return false; // serve o arquivo estático (imagem, CSS, JS...)
    }
}

require_once __DIR__ . '/index.php';
    