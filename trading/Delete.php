<?php
    require("connDB.php");
    if(isset($_GET["id"])){
        $stn = $dbn->prepare("delete from trading where id_trading = ?");
        $stn->execute([$_GET["id"]]);
        header("location:index.php");
    }



?>