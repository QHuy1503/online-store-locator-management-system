<?php

session_start();

require './core/Database.php';
require './app/Models/BaseModel.php';
require './app/Controllers/BaseController.php';

$controller = $_REQUEST['controller'] ?? 'Login';
$action = $_REQUEST['action'] ?? 'index';

$controllerName = ucfirst(strtolower($controller) . 'Controller');
$actionName = strtolower($action);

$controllerPath = "./app/Controllers/${controllerName}.php";
if (file_exists($controllerPath)) {
    require $controllerPath;

    $controllerObject = new $controllerName;

    if (method_exists($controllerObject, $actionName)) {
        $controllerObject->$actionName();
    } else {
        echo "Error: Action '$actionName' does not exist in controller '$controllerName'.";
    }
} else {
    echo "Error: Controller '$controllerName' does not exist.";
}