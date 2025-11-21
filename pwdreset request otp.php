<?php
include ('db.php');
date_default_timezone_set('Africa/Douala');

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = $_POST['email'];
    $token = bin2hex(random_bytes(32));
    $expiry = date('Y-m-d H:i:s', strtotime('+5 minutes'));


    $stmt = $con->prepare("UPDATE users SET token = ? , token_expiry = ? WHERE Email = ?");
    $stmt->bind_param("sss", $token, $expiry, $email);
    $stmt->execute();


}