<?php 

try {
    $dbn = new PDO("mysql:host=localhost;dbname=tradingdb", "root", "");
} catch (PDOException $e) {
    die("error connection " . $e->getMessage());
}


require __DIR__ . '/config_local.php';
