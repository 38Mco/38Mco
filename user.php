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

// Get user data
$stmt = $con->prepare("SELECT * FROM users WHERE Phone = ?");
$stmt->bind_param("s", $phone);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    echo json_encode(['success' => false, 'message' => 'User not found.']);
    exit();
}

// get machine counts
$stmt = $con->prepare("SELECT machine_id, quantity FROM machines WHERE Phone = ?");
$stmt->bind_param("s", $phone);
$stmt->execute();
$result = $stmt->get_result();
$machines_counts = [
    'miner01' => 0,
    'miner02' => 0,
    'miner03' => 0,
    'miner04' => 0,
    'miner05' => 0,
    'miner06' => 0
];
while ($row = $result->fetch_assoc()) {
    if(isset($machines_counts[$row['machine_id']])){
        $machines_counts[$row['machine_id']] = (int)$row['quantity'];
    }
}
$stmt->close();

echo json_encode([
    'balance' => $user['actbalance'],
    'name' => $user['Fnames'],
    'ref' => $user['refferrals'],
    'count_M1' => $machines_counts['miner01'],
    'count_M2' => $machines_counts['miner02'],
    'count_M3' => $machines_counts['miner03'],
    'count_M4' => $machines_counts['miner04'],
    'count_M5' => $machines_counts['miner05'],
    'count_M6' => $machines_counts['miner06']

]);

