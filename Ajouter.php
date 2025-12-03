<?php
session_start();
if (empty($_SESSION["user_id"])) {
    header("location:page1.php");
    exit;
}
require("connDB.php");

$stn = $dbn->prepare("SELECT * FROM session_trading");
$stn->execute();
$session = $stn->fetchAll(PDO::FETCH_OBJ);

if (
    isset($_POST['nom']) &&
    isset($_POST['prix_A']) &&
    isset($_POST['prix_B']) &&
    isset($_POST['Lot']) &&
    isset($_POST['session']) &&
    isset($_POST['date'])&&
    isset($_POST["pip"])
) {
    $stn = $dbn->prepare("INSERT INTO trading(nom_trading, prix_A, prix_B, lot, id_session, date_trading,pip,id_user) VALUES (?, ?, ?, ?, ?, ?,?,?)");
    $stn->execute([
        $_POST["nom"],
        $_POST["prix_A"],
        $_POST["prix_B"],
        $_POST["Lot"],
        $_POST["session"],
        $_POST["date"],
        $_POST["pip"],
        $_SESSION["user_id"]
    ]);
    header("location:index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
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
                <label for="date">Date</label>
                <input type="date" name="date" required value="<?php echo date('Y-m-d'); ?>">
            </div>

            <div class="form-group">
                <label for="prix_A">Entry Price</label>
                <input type="number" name="prix_A" id="prix_B" min="0" step="0.01" required placeholder="0.00" value="<?php echo htmlspecialchars($_GET["prix"] ?? 0); ?>">
            </div>


            <div class="form-group">
                <label for="prix_B">Exit Price</label>
                <input type="number" name="prix_B" id="prix_B" min="0" step="0.01" required placeholder="0.00">
            </div>
            
            <div class="form-group">
                <label for="Lot">Lot Size</label>
                <input type="number" name="Lot" id="Lot" step="0.01" min="0" required placeholder="0.01">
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
                    <?php foreach ($session as $e): ?>
                        <option value="<?php echo $e->id_session; ?>"><?php echo htmlspecialchars($e->nom_session); ?></option>
                    <?php endforeach; ?>    
                </select>
            </div>
            
            <button type="submit" class="btn-submit">Add Trade</button>
        </form>
    </div>
    <script src="js/script_ajoute.js"></script>
</body>
</html>
