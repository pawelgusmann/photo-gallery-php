<?php
require_once __DIR__ . '/../../vendor/autoload.php';

function get_db()
{
    $mongo = new MongoDB\Client(
        "mongodb://localhost:27017/wai",
        [
            'username' => 'YOUR_MONGODB_USER',
            'password' => 'YOUR_MONGODB_PASSWORD'
        ]
    );

    $db = $mongo->wai;
    return $db;
}

?>
