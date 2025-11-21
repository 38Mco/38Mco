<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

include('db.php');

if (!isset($_SESSION['Phone'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
    exit();
}

$phone = $_SESSION['Phone'];

$machine_btn = $_POST['machineType'] ?? '';
$price = intval($_POST['price'] ?? 0);

// Get user balance
$stmt = $con->prepare("SELECT actbalance FROM users WHERE Phone = ?");
$stmt->bind_param("s", $phone);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    echo json_encode(['success' => false, 'message' => 'User not found.']);
    exit();
}

$actbalance = $user['actbalance'];
if ($actbalance >= $price) {

 // Deduct balance
$new_balance = $actbalance - $price;
$stmt = $con->prepare("UPDATE users SET actbalance = ? WHERE Phone = ?");
$stmt->bind_param("is", $new_balance, $phone);
$stmt->execute();
$stmt->close();

// Update machines table (increment count)
$stmt = $con->prepare("INSERT INTO machines (Phone, machine_id, quantity) VALUES (?, ?, 1) ON DUPLICATE KEY UPDATE quantity = quantity + 1");
$stmt->bind_param("ss", $phone, $machine_btn);
$stmt->execute();
$stmt->close();
 echo json_encode(['success' => true, 'message' => 'Machine purchased successfully!']);
    exit();
} else {
    echo json_encode(['success' => false, 'message' => 'Insufficient balance.']);
}
