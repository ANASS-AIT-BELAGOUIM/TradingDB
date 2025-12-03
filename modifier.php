<?php
session_start();
    if(empty($_SESSION["user_id"])){
        header("location:page1.php");
        exit;
    }
    require("connDB.php");
    if(isset($_GET["id"])){
        $stn = $dbn->prepare("select * from session_trading s,trading t where 
                                s.id_session = t.id_session and t.id_trading=?");
        $stn->execute([$_GET["id"]]);
        $tra = $stn->fetch(PDO::FETCH_OBJ); 
    }
    $stn = $dbn->prepare("select * from session_trading");
    $stn->execute();
    $session = $stn->fetchAll(PDO::FETCH_OBJ);
    if(isset($_POST['nom']) and isset($_POST['prix_B']) and isset($_POST['Lot']) and isset($_POST['session']) and isset($_POST['pip']) and isset($_POST['prix_A'])){
        $stn = $dbn->prepare("update trading set nom_trading=?,prix_B=?,lot=?,id_session=? ,prix_A=? ,pip = ?where id_trading=?");
        $stn->execute([$_POST["nom"],$_POST["prix_B"],$_POST["Lot"],$_POST['session'],$_POST["prix_A"],$_POST["pip"],$_POST["id"]]);
        $stn = $dbn->prepare("select id_trading from trading");
        $stn->execute();
        $id = $stn->fetchAll(PDO::FETCH_ASSOC);
        if(end($id)==$_POST["id"]){
            header("location:index.php");
            exit;
        }
        $stn = $dbn->prepare("update trading set prix_A=?where id_trading=?");
        $id = intval($_POST["id"]);
        $stn->execute([$_POST["prix_B"],$id+1]);
        header("location:index.php");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Trading Entry - Professional</title>
    <link rel="stylesheet" href="css/style_update.css">
</head>
<body>
    <div class="container">
        <div class="form-header">
            <h1 class="form-title">Edit Trading Entry</h1>
            <p class="form-subtitle">Modify your trading information</p>
            <div class="edit-badge">Edit Mode</div>
        </div>
        
        <form method="post" class="trading-form">
            <!-- Hidden ID field -->
            <input type="hidden" value="<?php echo $_GET["id"]?>" name="id">
            
            <div class="form-group">
                <label for="nom">Trading Name</label>
                <input type="text" name="nom" id="nom" required value="<?php echo $tra->nom_trading ?>">
            </div>
            
            <div class="form-group">
                <label for="prix_A">Exit Price</label>
                <div class="price-input">
                    <input type="number" name="prix_A" id="prix_B" min="0" step="0.01" required value="<?php echo $tra->prix_A?>">
                </div>
            </div>
            
            <div class="form-group">
                <label for="prix_B">Exit Price</label>
                <div class="price-input">
                    <input type="number" name="prix_B" id="prix_A" min="0" step="0.01" required value="<?php echo $tra->prix_B?>">
                </div>
            </div>
            
            <div class="form-group">
                <label for="Lot">Lot Size</label>
                <div class="lot-input">
                    <input type="number" name="Lot" id="Lot" step="0.01" min="0" required value="<?php echo $tra->lot?>">
                </div>
            </div>
             <div class="form-group">
                <label for="Lot">Lot Size</label>
                <div class="lot-input">
                    <input type="number" name="pip" id="Lot" step="0.01" min="0" required value="<?php echo $tra->lot?>">
                </div>
            </div>
            
            <div class="form-group">
                <label for="session">Trading Session</label>
                <select name="session" id="session" required>
                    <?php foreach($session as $e): ?>
                        <option value="<?php echo $e->id_session ?>" <?php if($e->id_session==$tra->id_session){echo "selected";}?>>
                            <?php echo $e->nom_session?>
                        </option>
                    <?php endforeach?>    
                </select>
            </div>
            
            <div class="action-buttons">
                <button type="button" class="btn-cancel" onclick="window.history.back()">
                    Cancel
                </button>
                <button type="submit" class="btn-submit">
                    Update Trade
                </button>
            </div>
        </form>
    </div>

    <script>
        
    </script>
</body>
</html>