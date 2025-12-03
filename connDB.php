<?php 

    try{
        $dbn = new PDO("mysql:host=localhost;dbname=tradingdb","root","");
    }catch(PDOException $e){
        die("error connection ".$e->getMessage());
    }
    
define('GOOGLE_CLIENT_ID', '706134818290-4k3rl07vvqlupnsoha2ln8aba5t88gj6.apps.googleusercontent.com');
define('GOOGLE_CLIENT_SECRET', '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');
define('GOOGLE_REDIRECT_URI', 'http://localhost/trading/google-callback.php');
define('GOOGLE_OAUTH_URL', 'https://accounts.google.com/o/oauth2/auth');
define('GOOGLE_TOKEN_URL', 'https://oauth2.googleapis.com/token');
define('GOOGLE_USERINFO_URL', 'https://openidconnect.googleapis.com/v1/userinfo');

?>