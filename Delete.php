<?php
session_start();
    if(empty($_SESSION["user_id"])){
        header("location:page1.php");
        exit;
    }
    require("connDB.php");
    if(isset($_GET["id"])){
        $stn = $dbn->prepare("delete from trading where id_trading = ?");
        $stn->execute([$_GET["id"]]);
        header("location:index.php");
    }



?>