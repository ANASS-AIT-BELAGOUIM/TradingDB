<?php

require 'connDB.php';
session_start();

if (!isset($_GET['state']) || $_GET['state'] !== ($_SESSION['oauth2state'] ?? null)) {
  die('Invalid state parameter');
}
unset($_SESSION['oauth2state']); 

if (!isset($_GET['code'])) {
  die('No code provided');
}


$postFields = [
  'code'          => $_GET['code'],
  'client_id'     => "706134818290-4k3rl07vvqlupnsoha2ln8aba5t88gj6.apps.googleusercontent.com",
  'client_secret' => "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",
  'redirect_uri'  => "http://localhost/trading/google-callback.php",
  'grant_type'    => 'authorization_code',
];

$ch = curl_init(GOOGLE_TOKEN_URL);
curl_setopt_array($ch, [
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_POST => true,
  CURLOPT_POSTFIELDS => http_build_query($postFields),
  CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
]);
$tokenResponse = curl_exec($ch);
if ($tokenResponse === false) { die('cURL error: '.curl_error($ch)); }
curl_close($ch);

$tokens = json_decode($tokenResponse, true);
if (!isset($tokens['access_token'])) {
  
  // var_dump($tokens);
  die('Failed to get access token');
}

$ch = curl_init(GOOGLE_USERINFO_URL);
curl_setopt_array($ch, [
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $tokens['access_token']],
]);
$userinfoResponse = curl_exec($ch);
if ($userinfoResponse === false) { die('cURL error: '.curl_error($ch)); }
curl_close($ch);

$user = json_decode($userinfoResponse, true);

$google_id = $user['sub'] ?? null;
$email     = $user['email'] ?? null;
$name      = $user['name'] ?? '';
$avatar    = $user['picture'] ?? '';

if (!$google_id || !$email) {
  die('Missing user info from Google');
}


$stmt = $dbn->prepare("SELECT id FROM users WHERE google_id=? OR email=? LIMIT 1");
$stmt->execute([$name, $email]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row ) {
  $upd = $dbn->prepare("UPDATE users SET name=?, avatar=? WHERE id=?");
  $upd->execute([$name, $avatar, $row['id']]);
  $user_id = $row['id'];
} else {
  $ins = $dbn->prepare("INSERT INTO users (google_id, email, name, avatar) VALUES (?,?,?,?)");
  $ins->execute([$google_id, $email, $name, $avatar]);
  $user_id = $ins->insert_id;
}

$_SESSION['user_id']    = $user_id;
$_SESSION['user_email'] = $email;
$_SESSION['user_name']  = $name;
$_SESSION['user_avatar']= $avatar;

header('Location: index.php');
exit;
