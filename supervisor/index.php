
<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'supervisor') {
    header("Location: ../login.php");
    exit();
}

// Get statistics
$buildings_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM buildings"))['count'];
$flats_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM flats"))['count'];
$visitors_pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM visitors WHERE status='pending'"))['count'];
$staff_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM staff_details"))['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supervisor Dashboard - SSS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="header">
            <h1>Supervisor Dashboard</h1>
            <div class="user-info">
                <span>Welcome, <?php echo $_SESSION['username']; ?></span>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>

        <div class="dashboard-cards">
            <div class="card">
                <h3>Total Buildings</h3>
                <p><?php echo $buildings_count; ?></p>
            </div>
            <div class="card">
                <h3>Total Flats</h3>
                <p><?php echo $flats_count; ?></p>
            </div>
            <div class="card">
                <h3>Pending Visitors</h3>
                <p><?php echo $visitors_pending; ?></p>
            </div>
            <div class="card">
                <h3>Staff Members</h3>
                <p><?php echo $staff_count; ?></p>
            </div>
        </div>

        <div class="content-box">
            <h2>Quick Actions</h2>
            <div class="navigation-menu">
                <a href="add_resident.php" class="nav-link">Add Resident</a>
                <a href="view_buildings.php" class="nav-link">View Buildings</a>
                <a href="view_flats.php" class="nav-link">View Flats</a>
                <a href="add_visitor.php" class="nav-link">Add Visitor</a>
                <a href="add_regular_visitor.php" class="nav-link">Add Regular Visitor</a>
                <a href="add_staff.php" class="nav-link">Add Staff</a>
                <a href="view_staff.php" class="nav-link">View Staff</a>
                <a href="view_all_visitors.php" class="nav-link">Visitors History</a>
                <a href="maintenance.php" class="nav-link">Maintenance</a>
            </div>
        </div>
    </div>
</body>
</html>


