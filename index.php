<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$idiomaActual = $_SESSION['lang'] ?? 'es';
$rutaLang = "lang/" . $idiomaActual . ".php";


$GLOBALS['lang'] = file_exists($rutaLang) ? include $rutaLang : include "lang/es.php";


require_once 'config/database.php';
require_once 'controllers/InmuebleController.php';

$controller = new InmuebleController();
$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

if (method_exists($controller, $action)) {
    $id ? $controller->$action($id) : $controller->$action();
} else {
    $controller->index();
}