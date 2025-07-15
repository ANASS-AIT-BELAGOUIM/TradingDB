<?php 
session_start();
    if(empty($_SESSION["nom"])){
        header("location:page1.php");
        exit;
    }
    require("connDB.php");

    $stn = $dbn->prepare("select * from session_trading s,trading t where 
                                s.id_session = t.id_session");
    $stn->execute();

    $afficher = $stn->fetchAll(PDO::FETCH_OBJ);

    echo json_encode($afficher)



?>