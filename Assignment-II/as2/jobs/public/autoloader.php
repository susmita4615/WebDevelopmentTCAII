<?php

spl_autoload_register(function ($className) {
    $className = str_replace('Jobs\\', '', $className);
    
    $paths = [
        __DIR__ . '/classes/' . $className . '.php',
        __DIR__ . '/controllers/' . $className . '.php'
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require $path;
            return;
        }
    }
});