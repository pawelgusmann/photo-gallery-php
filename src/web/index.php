<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../router.php';

$router = new router();
$router->route($_SERVER['REQUEST_URI']);
?>