<?php 
session_start();
header('Content-Type: application/json');

if (empty($_SESSION["user_id"])) {
    echo json_encode([
        "success" => false,
        "message" => "Not logged in"
    ]);
    exit;
}

require("connDB.php");

$stn = $dbn->prepare("
    SELECT * 
    FROM session_trading s
    JOIN trading t ON s.id_session = t.id_session
    WHERE id_user = ?
");
$stn->execute([$_SESSION["user_id"]]);

$afficher = $stn->fetchAll(PDO::FETCH_OBJ);

echo json_encode($afficher);
?>