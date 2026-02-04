<?php
session_start();

// Configuración
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/autoload.php';
require_once __DIR__ . '/vendor/autoload.php';



// Controller y action
$controller = isset($_GET['controller']) ? $_GET['controller'] : 'home';
$action     = isset($_GET['action']) ? $_GET['action'] : 'index';

$controllerClass = ucfirst($controller) . 'Controller';
$controllerFile  = __DIR__ . '/controllers/' . $controllerClass . '.php';

if (!file_exists($controllerFile)) {
    die("No existe el controlador: $controllerClass");
}

require_once $controllerFile;

$controlador = new $controllerClass();

if (!method_exists($controlador, $action)) {
    die("No existe la acción: $action");
}

$controlador->$action();
