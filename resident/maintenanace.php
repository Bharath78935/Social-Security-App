<!-- <?php
session_start();
include '../includes/db_connect.php';

// Make sure resident is logged in
if (!isset($_SESSION['resident_id'])) {
    header("Location: ../login_form.php");
    exit();
}

$resident_id = $_SESSION['resident_id'];

// Fetch resident's flat_id automatically
$stmt = $conn->prepare("SELECT flat_id, name FROM resident WHERE resident_id = ?");
$stmt->bind_param("i", $resident_id);
$stmt->execute();
$resident = $stmt->get_result()->fetch_assoc();

$flat_id = $resident['flat_id'];
$resident_name = $resident['name'];

// Handle payment action
if (isset($_POST['pay_now'])) {
    $maintenance_id = $_POST['maintenance_id'];
    $payment_mode = $_POST['payment_mode'];

    $update = $conn->prepare("UPDATE maintenance 
                              SET status='Paid', payment_date=CURDATE(), payment_mode=? 
                              WHERE maintenance_id=? AND flat_id=?");
    $update->bind_param("sii", $payment_mode, $maintenance_id, $flat_id);
    $update->execute();

    echo "<p style='color:green; text-align:center; font-weight:bold;'>Payment successful!</p>";
}

// Fetch pending and paid records for this resident
$pending = $conn->query("SELECT * FROM maintenance WHERE flat_id=$flat_id AND status='Due' ORDER BY due_date ASC");
$history = $conn->query("SELECT * FROM maintenance WHERE flat_id=$flat_id AND status='Paid' ORDER BY payment_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Maintenance Payment Portal</title> </head>
<body>
<div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($resident_name); ?>! <br> Maintenance Payment Portal</h2>
     <div class="top-bar">
            <p><a href="resident_dashboard.php">← Back to Dashboard</a></p>
            
        </div>

    <h3>Pending Dues</h3>
    <table>
        <tr><th>Due Date</th><th>Amount (₹)</th><th>Status</th><th>Payment Mode</th><th>Action</th></tr>
        <?php
        if ($pending && $pending->num_rows > 0) {
            while ($row = $pending->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['due_date']}</td>
                        <td>₹{$row['amount']}</td>
                        <td class='status-due'>{$row['status']}</td>
                        <td>
                            <form method='POST' style='display:inline;'>
                                <input type='hidden' name='maintenance_id' value='{$row['maintenance_id']}'>
                                <select name='payment_mode' required>
                                    <option value='' disabled selected>Select</option>
                                    <option value='Online'>Online</option>
                                    <option value='Cash'>Cash</option>
                                </select>
                        </td>
                        <td><button type='submit' name='pay_now'>Pay Now</button></form></td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5' style='text-align:center;'>No pending dues</td></tr>";
        }
        ?>
    </table>

    <h3>Payment History</h3>
    <table>
        <tr><th>Due Date</th><th>Amount (₹)</th><th>Status</th><th>Payment Date</th><th>Payment Mode</th></tr>
        <?php
        if ($history && $history->num_rows > 0) {
            while ($row = $history->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['due_date']}</td>
                        <td>₹{$row['amount']}</td>
                        <td class='status-paid'>{$row['status']}</td>
                        <td>{$row['payment_date']}</td>
                        <td>{$row['payment_mode']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5' style='text-align:center;'>No payment records</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html> -->