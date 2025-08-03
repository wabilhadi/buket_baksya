<?php

spl_autoload_register(function ($className) {

    $directories = [
        __DIR__ . '/../models/',
        __DIR__ . '/../config/'   
    ];

   
    foreach ($directories as $dir) {
        $file = $dir . $className . '.php';
        if (file_exists($file)) {
            require_once $file;
            return; 
        }
    }
});