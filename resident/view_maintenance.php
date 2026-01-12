<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'resident') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get flat_id for the logged-in resident
$flat_query = mysqli_query($conn, "SELECT flat_id FROM residents WHERE user_id = $user_id LIMIT 1");
$flat_data = mysqli_fetch_assoc($flat_query);

if (!$flat_data || empty($flat_data['flat_id'])) {
    die("<div class='dashboard-container'><h3 style='text-align:center; color:red;'>Error: No flat assigned to your account. Please contact your supervisor.</h3></div>");
}

$flat_id = intval($flat_data['flat_id']);

//  Handle payment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['maintenance_id'])) {
    $maintenance_id = intval($_POST['maintenance_id']);
    $payment_mode = mysqli_real_escape_string($conn, $_POST['payment_mode']);
    $payment_date = date('Y-m-d');

    $update_query = "
        UPDATE maintenance_details 
        SET status = 'paid', payment_mode = '$payment_mode', payment_date = '$payment_date'
        WHERE maintenance_id = $maintenance_id AND flat_id = $flat_id
    ";

    if (mysqli_query($conn, $update_query)) {
        $message = " Payment marked as completed successfully!";
    } else {
        $message = " Error updating payment: " . mysqli_error($conn);
    }
}

// Fetch maintenance details
$query = "
SELECT 
    m.maintenance_id,
    m.amount, 
    m.due_date, 
    m.payment_date, 
    m.payment_mode, 
    m.status,
    f.flat_number, 
    b.building_name
FROM maintenance_details m
JOIN flats f ON m.flat_id = f.flat_id
JOIN buildings b ON f.building_id = b.building_id
WHERE m.flat_id = $flat_id
ORDER BY m.due_date DESC;
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Maintenance Details - SSS</title>
    <link rel='stylesheet' href='../assets/css/style.css'>
    <style>
        .pay-btn {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
        }
        .pay-btn:hover {
            background-color: #0056b3;
        }
        .payment-select {
            padding: 5px;
            border-radius: 4px;
        }
        .message {
            margin: 10px 0;
            padding: 10px;
            border-radius: 6px;
            font-weight: bold;
        }
        .success-message {
            background-color: #e0f9e0;
            color: #107010;
        }
        .error-message {
            background-color: #fce4e4;
            color: #a30000;
        }
    </style>
</head>
<body>
<div class='dashboard-container'>
    <div class='header'>
        <h1>Maintenance Details</h1>
        <div class='user-info'>
            <a href='index.php' class='logout-btn'>Back to Dashboard</a>
            <a href='../logout.php' class='logout-btn'>Logout</a>
        </div>
    </div>

    <div class='content-box'>
        <h2>Your Maintenance Payment History</h2>

        <?php if (isset($message)): ?>
            <div class="message <?php echo (strpos($message, '✅') !== false) ? 'success-message' : 'error-message'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Amount (₹)</th>
                        <th>Due Date</th>
                        <th>Payment Date</th>
                        <th>Payment Mode</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($m = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>₹<?php echo number_format($m['amount'], 2); ?></td>
                        <td><?php echo date('d-M-Y', strtotime($m['due_date'])); ?></td>
                        <td><?php echo $m['payment_date'] ? date('d-M-Y', strtotime($m['payment_date'])) : '-'; ?></td>
                        <td><?php echo $m['payment_mode'] ? ucfirst($m['payment_mode']) : '-'; ?></td>
                        <td>
                            <span class="badge badge-<?php echo strtolower($m['status']); ?>">
                                <?php echo ucfirst($m['status']); ?>
                            </span>
                        </td>
                        <td>
                            <?php if (strtolower($m['status']) == 'due'): ?>
                                <form method="POST" style="display:flex; gap:5px; align-items:center;">
                                    <input type="hidden" name="maintenance_id" value="<?php echo $m['maintenance_id']; ?>">
                                    <select name="payment_mode" class="payment-select" required>
                                        <option value="" disabled selected>Select</option>
                                        <option value="cash">Cash</option>
                                        <option value="online">Online</option>
                                        <option value="upi">UPI</option>
                                        <option value="cheque">Cheque</option>
                                    </select>
                                    <button type="submit" class="pay-btn">Pay</button>
                                </form>
                            <?php else: ?>
                                <span style="color:green;">✔ Paid</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No maintenance records found.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
