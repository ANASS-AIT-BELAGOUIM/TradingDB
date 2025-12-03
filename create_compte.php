<?php
require("connDB.php");

header('Content-Type: application/json'); 
session_start();
if (!isset($_POST["email"], $_POST["password"], $_POST["name"])) {
    echo json_encode(["success" => false, "message" => "Champs manquants"]);
    exit; 
}

if (empty($_POST["email"]) || empty($_POST["password"]) || empty($_POST["name"])) {
    echo json_encode(["success" => false, "message" => "Champs vides"]);
    exit; 
}

$email = $_POST["email"];
$pwd = $_POST["password"];
$name = $_POST["name"];
$stn = $dbn->prepare("select * from users where email = ?");
$stn->execute([$email]);
$id = $stn->fetch(PDO::FETCH_ASSOC);
if($id){
    echo json_encode(["success" => false, "message" => "Erreur: This email address already exists" ]);
    exit;
}
$hashedPwd = password_hash($pwd, PASSWORD_DEFAULT);

try {
    $stn = $dbn->prepare("INSERT INTO users (email, name, password,created_at) VALUES (?, ?,?, ?)");
    $stn->execute([$email, $name, $hashedPwd,date('Y-m-d H:i:s')]);
    echo json_encode(["success" => true]);

} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Erreur: " . $e->getMessage()]);
}
