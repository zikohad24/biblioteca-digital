<?php
spl_autoload_register(function ($class) {
    // Convertir namespace a ruta de archivo
    $class = str_replace('Biblioteca\\', '', $class);
    $class = str_replace('\\', '/', $class);
    
    $file = __DIR__ . '/' . $class . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});
?>