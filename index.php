<?php 
session_start();
    if($_COOKIE['nom']){
        $_SESSION["nom"]=$_COOKIE["nom"];
    }
    if(empty($_SESSION["nom"])){
        header("location:page1.php");
        exit;
    }
    require("connDB.php");

    $stn = $dbn->prepare("SELECT * FROM trading");
    $stn->execute();

    $x = $stn->fetchAll(PDO::FETCH_OBJ);

    if (empty($x)) {
        header("Location: page1.php");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style_index.css">
</head>
<body>
    <nav id="nav">
        <div class="nav-left">
            <div class="nav-title">Trading Dashboard</div>
        </div>
        <div class="nav-buttons">
            <button id="ajouter" class="btn btn-success" >
                <span>➕</span> Add Trade
            </button>

            <!-- <a  class="btn btn-success" id="ajouter">
                <span>➕</span> Add Trade
            </a> -->
            <button id="chart" class="btn btn-secondary">
                <span>📊</span> Chart
            </button>
        </div>
    </nav>

    <!-- Statistics Cards -->
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-value stat-positive" id="totalTrades"></div>
            <div class="stat-label">Total Trades</div>
        </div>
        <div class="stat-card">
            <div class="stat-value stat-positive" id="profitableTrades"></div>
            <div class="stat-label">Profitable Trades</div>
        </div>
        <div class="stat-card">
            <div class="stat-value stat-negative" id="losingTrades"></div>
            <div class="stat-label">Losing Trades</div>
        </div>
        <div class="stat-card">
            <div class="stat-value stat-neutral" id="winRate"></div>
            <div class="stat-label">Win Rate</div>
        </div>
    </div>

    <div class="table-container">
        <div class="table-header">
            <h2 class="table-title">Trading History</h2>
        </div>

        <div id="parent_table">
            <table class="trading-table" id="parent">
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Date</th>
                        <th>Trading Name</th>
                        <th>Entry Price</th>
                        <th>Exit Price</th>
                        <th>Profit/Loss %</th>
                        <th>Lot Size</th>
                        <th>Session</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                   
                </tbody>
            </table>
        </div>
    </div>

    <script src="js/script.js">
     
    </script>
</body>
</html>