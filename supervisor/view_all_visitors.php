<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'supervisor') {
    header("Location: ../login.php");
    exit();
}

$query = "SELECT v.*, f.flat_number, b.building_name, u.username as approved_by_username
          FROM visitors v
          JOIN flats f ON v.flat_id = f.flat_id
          JOIN buildings b ON f.building_id = b.building_id
          LEFT JOIN users u ON v.approved_by = u.user_id
          ORDER BY v.created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>All Visitors - Supervisor</title>
    <link rel='stylesheet' href='../assets/css/style.css'>
</head>
<body>
<div class='dashboard-container'>
    <div class='header'>
        <h1>All Visitors</h1>
        <div class='user-info'>
            <a href='index.php' class='logout-btn'>Back to Dashboard</a>
            <a href='logout.php' class='logout-btn'>Logout</a>
        </div>
    </div>

    <div class='content-box'>
        <h2>Complete Visitor List</h2>
        <div class="navigation-menu">
            <a href="add_visitor.php" class="nav-link">Add New Visitor</a>
        </div>

        <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Building</th>
                    <th>Flat</th>
                    <th>Purpose</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Approved By</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($visitor = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $visitor['visitor_id']; ?></td>
                    <td><?php echo $visitor['visitor_name']; ?></td>
                    <td><?php echo $visitor['visitor_phone']; ?></td>
                    <td><?php echo $visitor['building_name']; ?></td>
                    <td><?php echo $visitor['flat_number']; ?></td>
                    <td><?php echo substr($visitor['purpose_of_visit'], 0, 30) . '...'; ?></td>
                    <td><?php echo date('d-M-Y', strtotime($visitor['visit_date'])); ?></td>
                    <td><?php echo date('h:i A', strtotime($visitor['visit_time'])); ?></td>
                    <td>
                        <span class='badge badge-<?php echo $visitor['status']; ?>'>
                            <?php echo ucfirst($visitor['status']); ?>
                        </span>
                    </td>
                    <td><?php echo $visitor['approved_by_username'] ?: 'N/A'; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>No visitors found in the system.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>