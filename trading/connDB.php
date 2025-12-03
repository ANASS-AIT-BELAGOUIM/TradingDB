<?php 

    try{
        $dbn = new PDO("mysql:host=localhost;dbname=tradingDB","root","");
    }catch(PDOException $e){
        die("error connection ".$e->getMessage());
    }
?>