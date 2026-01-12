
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

// Get pending visitors
$query = "SELECT v.*, f.flat_number, b.building_name 
          FROM visitors v
          JOIN flats f ON v.flat_id = f.flat_id
          JOIN buildings b ON f.building_id = b.building_id
          WHERE v.flat_id = $flat_id AND v.status = 'pending'
          ORDER BY v.visit_date DESC, v.visit_time DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Approvals - SSS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="header">
            <h1>Pending Visitor Approvals</h1>
            <div class="user-info">
                <a href="index.php" class="logout-btn">Back to Dashboard</a>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>

        <div class="content-box">
            <h2>Visitors Awaiting Your Approval</h2>

            <?php if (mysqli_num_rows($result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Visitor Name</th>
                            <th>Phone</th>
                            <th>Purpose</th>
                            <th>Visit Date</th>
                            <th>Visit Time</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($visitor = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $visitor['visitor_name']; ?></td>
                            <td><?php echo $visitor['visitor_phone']; ?></td>
                            <td><?php echo $visitor['purpose_of_visit']; ?></td>
                            <td><?php echo date('d-M-Y', strtotime($visitor['visit_date'])); ?></td>
                            <td><?php echo date('h:i A', strtotime($visitor['visit_time'])); ?></td>
                            <td>
                                <a href="approve_visitor.php?id=<?php echo $visitor['visitor_id']; ?>&action=approve" 
                                   class="btn-success" style="padding: 5px 10px; margin: 2px;">Approve</a>
                                <a href="approve_visitor.php?id=<?php echo $visitor['visitor_id']; ?>&action=reject" 
                                   class="btn-danger" style="padding: 5px 10px; margin: 2px;">Reject</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No pending visitor approvals.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>