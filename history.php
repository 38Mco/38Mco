
<?php
// Include db.php to get user data and transactions
include 'db.php';

// Check for success or error messages
if (isset($_SESSION['success'])) {
    echo "<p style='color: green;'>" . htmlspecialchars($_SESSION['success']) . "</p>";
    unset($_SESSION['success']);
}
if (isset($_SESSION['errors'])) {
    foreach ($_SESSION['errors'] as $error) {
        echo "<p style='color: red;'>" . htmlspecialchars($error) . "</p>";
    }
    unset($_SESSION['errors']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600&family=Roboto:wght@400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style1.css">
</head>
<body>
    <div class="container">
        <main>
            <h1>Transaction History</h1>
            <?php if (empty($transactions)): ?>
                <p>No transactions found.</p>
            <?php else: ?>
                <table class="transaction-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Amount (XAF)</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $transaction): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($transaction['transaction_id']); ?></td>
                                <td><?php echo htmlspecialchars(number_format($transaction['amount'], 2)); ?></td>
                                <td><?php echo htmlspecialchars(ucfirst($transaction['type'])); ?></td>
                                <td class="status-<?php echo strtolower($transaction['status']); ?>">
                                    <?php echo htmlspecialchars(ucfirst($transaction['status'])); ?>
                                </td>
                                <td><?php echo htmlspecialchars(date('Y-m-d H:i:s', strtotime($transaction['created_at']))); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
            <p><a href="profile.php">Back to Profile</a></p>
        </main>
    </div>
</body>
</html>