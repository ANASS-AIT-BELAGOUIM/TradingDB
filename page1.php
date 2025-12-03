<?php
    session_start();
    require("connDB.php");
    $stn = $dbn->prepare("select * from session_trading");
    $stn->execute();
    $session = $stn->fetchAll(PDO::FETCH_OBJ);
    if(empty($_SESSION["user_email"])){
        header("location:login.php");
        exit;
    }

    if(isset($_POST['nom']) and isset($_POST['prix_A']) and isset($_POST['prix_B']) and isset($_POST['Lot']) and isset($_POST['session'])and isset($_POST['pip'])){
        // $_SESSION["user_id"] = $_SESSION['user_id'];
        $id = $stn->fetch(PDO::FETCH_OBJ);
        setcookie("user_id", $_SESSION['user_id'],time() + (86400 * 30), "/");
        $stn = $dbn->prepare("insert into trading(nom_trading,prix_A,prix_B,lot,id_session,date_trading,pip,id_user) value (?,?,?,?,?,?,?,?)");
        $stn->execute([$_POST["nom"],$_POST["prix_A"],$_POST["prix_B"],$_POST["Lot"],$_POST['session'],date("y-m-d"),$_POST['pip'],$_SESSION["user_id"]]);
        header("location:index.php");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trading Form - Professional</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="form-header">
            <h1 class="form-title">Trading Entry</h1>
            <p class="form-subtitle">Enter your trading information</p>
        </div>
        
        <form method="post" class="trading-form">
            <div class="form-group">
                <label for="nom">Trading Name</label>
                <input type="text" name="nom" id="nom" required placeholder="Enter trading name">
            </div>
            
            <div class="form-group">
                <label for="prix_A">Entry Price</label>
                <div class="price-input">
                    <input type="number" name="prix_A" id="prix_A" min="0" step="0.01" required placeholder="0.00">
                </div>
            </div>
            
            <div class="form-group">
                <label for="prix_B">Exit Price</label>
                <div class="price-input">
                    <input type="number" name="prix_B" id="prix_B" min="0" step="0.01" required placeholder="0.00">
                </div>
            </div>
            
            <div class="form-group">
                <label for="Lot">Lot Size</label>
                <div class="lot-input">
                    <input type="number" name="Lot" id="Lot" step="0.01" min="0" required placeholder="0.01">
                </div>
            </div>
            <div class="form-group">
                <label for="pip">Pip</label>
                <div class="pip-input">
                    <input type="number" name="pip" id="pip" step="0.01" required placeholder="0.00">
                </div>
            </div>

            <div class="form-group">
                <label for="session">Trading Session</label>
                <select name="session" id="session" required>
                    <option value="">Select a session</option>
                    <?php foreach($session as $e): ?>
                        <option value="<?php echo $e->id_session ?>"><?php echo $e->nom_session?></option>
                    <?php endforeach?>    
                </select>
            </div>
            
            <button type="submit" class="btn-submit">
                Add Trade
            </button>
        </form>
    </div>

    <script src="js/script_ajoute.js"></script>
</body>
</html>