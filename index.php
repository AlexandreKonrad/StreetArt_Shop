<?php

require_once __DIR__ . '/config/config.php';
spl_autoload_register(function($class){
    $paths = [
        'config/',
        'controller/',
        'model/',
        'tools/',
        'tools/dto/',
        'tools/enum/'
    ];

    foreach($paths as $path){
        $file = __DIR__ . '/' . $path . $class . '.php';
        if(!file_exists($file)) continue;

        require_once $file;
        return;
    }
});

$module = preg_replace('/[^a-zA-Z0-9_]/', '', $_GET['module'] ?? 'product');
$action = preg_replace('/[^a-zA-Z0-9_]/', '', $_GET['action'] ?? 'list');

Logger::log($module, $action, "Query: " . ($_SERVER['QUERY_STRING'] ?? 'home'));

$controllerName = ucfirst($module) . "Controller";
if (!class_exists($controllerName)) {
    Logger::log($module, $action, "ER0002");
    http_response_code(404);
    echo "<h1>404 - Módulo não encontrado!</h1>";   
} else{
    $controller = new $controllerName();

    if (!method_exists($controller, $action)) {
        Logger::log($module, $action, "ER0003");
        http_response_code(404);
        echo "<h1>404 - Ação não encontrada!</h1>";
    } else {
        $controller->$action();
    }
}