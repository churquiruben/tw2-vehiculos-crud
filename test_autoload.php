<?php
session_start();

function autoloadClasses($className) {
    $paths = [
        __DIR__ . '/models/' . $className . '.php',
        __DIR__ . '/controllers/' . $className . '.php'
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path)) {
            echo "Cargando: $path\n";
            require_once $path;
            return true;
        }
    }
    echo "No se encontró: " . $className . "\n";
    return false;
}

spl_autoload_register('autoloadClasses');

$controller = $_GET['controller'] ?? 'vehiculos';
$action = $_GET['action'] ?? 'index';

$controllerName = ucfirst($controller) . 'Controller';
echo "Buscando controlador: $controllerName\n";

if (class_exists($controllerName)) {
    echo "✅ Clase $controllerName encontrada\n";
    $controllerInstance = new $controllerName();
    echo "✅ Instancia creada\n";
} else {
    echo "❌ Clase $controllerName NO encontrada\n";
}
?>
