<?php 

require 'connDB.php'; 
header('Content-Type: application/json');
session_start();

$password = $_POST['password'] ?? '';
$email = $_POST["email"] ?? "";

if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Email ou mot de passe vide']);
    exit;
}


$stmt = $dbn->prepare("SELECT id, password FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo json_encode(['success' => false, 'message' => 'Utilisateur introuvable']);
    exit;
}


if (password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION["user_email"] = $email;
    setcookie("user_id", $user['id'], time() + (86400 * 7), "/");
    setcookie("user_email", $email, time() + (86400 * 7), "/");
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Mot de passe incorrect']);
}
?>
