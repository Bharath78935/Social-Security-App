<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'resident') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch flat_id for the logged-in resident
$flat_query = mysqli_query($conn, "SELECT flat_id FROM residents WHERE user_id = $user_id LIMIT 1");
$flat_data = mysqli_fetch_assoc($flat_query);

if (!$flat_data || empty($flat_data['flat_id'])) {
    die("<h3>Error: No flat assigned to your account. Please contact your supervisor.</h3>");
}

$flat_id = intval($flat_data['flat_id']);

// Retrieve all approved/rejected visitors for the resident flat
$query = "SELECT v.*, u.username AS approved_by_username
          FROM visitors v
          LEFT JOIN users u ON v.approved_by = u.user_id
          WHERE v.flat_id = $flat_id AND v.status != 'pending'
          ORDER BY v.visit_date DESC, v.visit_time DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Visitor History - Resident</title>
    <link rel='stylesheet' href='../assets/css/style.css'>
</head>
<body>
<div class='dashboard-container'>
    <div class='header'>
        <h1>Visitor History</h1>
        <div class='user-info'>
            <a href='index.php' class='logout-btn'>Back to Dashboard</a>
            <a href='logout.php' class='logout-btn'>Logout</a>
        </div>
    </div>

    <div class='content-box'>
        <h2>Visitors Approved or Rejected</h2>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Visitor Name</th>
                        <th>Phone</th>
                        <th>Purpose</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Approved/Rejected By</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['visitor_name']; ?></td>
                        <td><?php echo $row['visitor_phone']; ?></td>
                        <td><?php echo $row['purpose_of_visit']; ?></td>
                        <td><?php echo date('d-M-Y', strtotime($row['visit_date'])); ?></td>
                        <td><?php echo date('h:i A', strtotime($row['visit_time'])); ?></td>
                        <td><span class='badge badge-<?php echo $row['status']; ?>'><?php echo ucfirst($row['status']); ?></span></td>
                        <td><?php echo $row['approved_by_username'] ? $row['approved_by_username'] : 'Auto or Unknown'; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No past visitor records found.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>