<?php
session_start();

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['jour_b']) && isset($data['tr_trading'])) {
    $_SESSION['jour_b'] = $data['jour_b'];
    $_SESSION['tr_trading'] = $data['tr_trading'];
    http_response_code(200);
} else {
    http_response_code(400);
}

?>
