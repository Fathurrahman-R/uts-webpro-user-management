<?php
session_start();
require_once __DIR__ . '/config.php';

$controller = $_GET['controller'] ?? $_SESSION['controller'] ?? 'auth';
$action = $_GET['action'] ?? $_SESSION['action'] ?? 'login';

$controllerName = ucfirst($controller) . 'Controller';
require_once __DIR__ . "/app/controllers/{$controllerName}.php";

$obj = new $controllerName();
$obj->$action();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="app/views/products/style.css">
</head>

<body>

</body>

</html>