<?php
/**
 * JULED TOYS - E-Commerce Platform
 * Punto de entrada principal de la aplicación
 */

// Iniciar sesión
session_start();

// Establecer zona horaria
date_default_timezone_set('America/Lima');

// Manejo de errores (desactivar en producción)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cargar configuración
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../config/security.php';

// Autoload de clases
spl_autoload_register(function($class) {
    $paths = [
        '../app/controllers/',
        '../app/models/'
    ];
    
    foreach($paths as $path) {
        $file = $path . $class . '.php';
        if(file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Obtener la URL solicitada
$url = isset($_GET['url']) ? $_GET['url'] : 'home/index';
$url = explode('/', filter_var(rtrim($url, '/'), FILTER_SANITIZE_URL));

// Determinar controlador y método
$controllerName = ucfirst($url[0]) . 'Controller';
$method = isset($url[1]) ? $url[1] : 'index';

// Verificar si existe el controlador
$controllerFile = '../app/controllers/' . $controllerName . '.php';

if(file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();
    
    if(method_exists($controller, $method)) {
        // Pasar parámetros adicionales si existen
        $params = array_slice($url, 2);
        call_user_func_array([$controller, $method], $params);
    } else {
        http_response_code(404);
        echo "Método no encontrado";
    }
} else {
    http_response_code(404);
    echo "Página no encontrada";
} 
?>