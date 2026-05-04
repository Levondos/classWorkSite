<?php

spl_autoload_register(function ($className) {
    $paths = [
        'application/models/'.$className.'.php',
        'application/controllers/'.strtolower($className).'.php',
        'application/core/'.strtolower($className).'.php',
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});
