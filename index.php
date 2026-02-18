<?php
// ejercicio5/index.php

$controlador = isset($_GET['c']) ? $_GET['c'] : 'plan';
$accion = isset($_GET['a']) ? $_GET['a'] : 'index';

$nombreControlador = ucfirst($controlador) . 'Controller';
$rutaControlador = 'controlador/' . $nombreControlador . '.php';

if (file_exists($rutaControlador)) {
    require_once $rutaControlador;
    $controladorObj = new $nombreControlador();
    $controladorObj->$accion();
} else {
    header("HTTP/1.0 404 Not Found");
    echo "<h1>Error 404 - Controlador no encontrado</h1>";
    echo "<p><a href='index.php'>Volver al inicio</a></p>";
    exit;
}
?>