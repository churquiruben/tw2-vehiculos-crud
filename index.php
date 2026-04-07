<?php
session_start();

// Configuración de idioma
$idioma = isset($_SESSION['idioma']) ? $_SESSION['idioma'] : 'es';
$traducciones = include "lang/$idioma.php";

// Función global para traducir
function __($texto) {
    global $traducciones;
    return isset($traducciones[$texto]) ? $traducciones[$texto] : $texto;
}

// Autocargador de clases
spl_autoload_register(function ($clase) {
    $rutas = [
        "controllers/$clase.php",
        "models/$clase.php"
    ];
    foreach ($rutas as $ruta) {
        if (file_exists($ruta)) {
            require_once $ruta;
            return;
        }
    }
});

// Enrutamiento simple
$accion = isset($_GET['accion']) ? $_GET['accion'] : 'login';
$controlador = isset($_GET['c']) ? $_GET['c'] : 'auth';

if ($controlador == 'auth') {
    $auth = new AuthController();
    switch($accion) {
        case 'login':
            $auth->login();
            break;
        case 'logout':
            $auth->logout();
            break;
        case 'register':
            $auth->register();
            break;
        default:
            $auth->login();
    }
} elseif ($controlador == 'vehiculos') {
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php?c=auth&accion=login");
        exit();
    }
    $vehiculo = new VehiculoController();
    switch($accion) {
        case 'index':
            $vehiculo->index();
            break;
        case 'crear':
            $vehiculo->crear();
            break;
        case 'editar':
            $vehiculo->editar();
            break;
        case 'eliminar':
            $vehiculo->eliminar();
            break;
        default:
            $vehiculo->index();
    }
}
?>