<?php
session_start();
require_once '../config/database.php';

// Handle adding new maintenance record
if (isset($_POST['add_maintenance'])) {
    $flat_id = $_POST['flat_id'];
    $amount = $_POST['amount'];
    $due_date = $_POST['due_date'];

    $stmt = $conn->prepare("INSERT INTO maintenance_details (flat_id, amount, due_date, status) VALUES (?, ?, ?, 'due')");
    $stmt->bind_param("ids", $flat_id, $amount, $due_date);
    $stmt->execute();

    $success_msg = "Maintenance added successfully!";
}

// Fetch all maintenance details (can have multiple per flat)
$query = "
    SELECT 
        b.building_name,
        f.flat_number,
        r.full_name AS resident_name,
        m.amount,
        m.due_date,
        m.payment_date,
        m.payment_mode,
        m.status
    FROM maintenance_details m
    JOIN flats f ON m.flat_id = f.flat_id
    JOIN buildings b ON f.building_id = b.building_id
    LEFT JOIN residents r 
        ON f.flat_id = r.flat_id AND r.is_owner = 1
    ORDER BY b.building_name, f.flat_number, m.due_date DESC;
";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Maintenance Management - Supervisor</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="dashboard-container">
    <div class="header">
        <h1>Maintenance Management</h1>
        <div class="user-info">
            <a href="index.php" class="logout-btn">← Back to Dashboard</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="content-box">
        <?php if (isset($success_msg)) echo "<p style='color:green; text-align:center; font-weight:bold;'>$success_msg</p>"; ?>

        <h2>All Flats - Maintenance Records</h2>
        <table>
            <thead>
                <tr>
                    <th>Building</th>
                    <th>Resident Name</th>
                    <th>Flat No</th>
                    <th>Amount (₹)</th>
                    <th>Due Date</th>
                    <th>Payment Date</th>
                    <th>Payment Mode</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $statusClass = ($row['status'] == 'paid') ? 'status-paid' : 'status-due';
                        echo "<tr>
                                <td>{$row['building_name']}</td>
                                <td>{$row['resident_name']}</td>
                                <td>{$row['flat_number']}</td>
                                <td>₹" . number_format($row['amount'], 2) . "</td>
                                <td>" . date('d-M-Y', strtotime($row['due_date'])) . "</td>
                                <td>" . (!empty($row['payment_date']) ? date('d-M-Y', strtotime($row['payment_date'])) : '-') . "</td>
                                <td>" . ($row['payment_mode'] ?: '-') . "</td>
                                <td class='{$statusClass}'>" . ucfirst($row['status']) . "</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='8' class='no-data'>No maintenance records found</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <h2 style="margin-top: 30px;">Add Monthly Maintenance</h2>
        <form method="POST" class="form-box">
            <label for="flat_id">Select Flat:</label>
            <select name="flat_id" required>
                <option value="" disabled selected>Select Flat</option>
                <?php
                // Fetch only owner residents per flat for dropdown
$flats = $conn->query("
    SELECT f.flat_id, f.flat_number, r.full_name, b.building_name
    FROM flats f
    JOIN buildings b ON f.building_id = b.building_id
    LEFT JOIN residents r 
        ON f.flat_id = r.flat_id AND r.is_owner = 1
    ORDER BY b.building_name, f.flat_number;
");

while ($f = $flats->fetch_assoc()) {
    $resident_name = $f['full_name'] ?: 'Not Assigned';
    echo "<option value='{$f['flat_id']}'>{$f['building_name']} - Flat {$f['flat_number']} ({$resident_name})</option>";
}
?>

            </select>

            <label for="amount">Amount (₹):</label>
            <input type="number" name="amount" step="0.01" required>

            <label for="due_date">Due Date:</label>
            <input type="date" name="due_date" required>

            <button type="submit" name="add_maintenance" class="action-btn"> Add Maintenance</button>
        </form>
    </div>
</div>
</body>
</html>
