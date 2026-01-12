<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$buildings_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM buildings"))['count'];
$flats_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM flats"))['count'];
$residents_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM residents"))['count'];
$staff_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM staff_details"))['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SSS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
        <div class="dashboard-container">
        <div class="header">
            <h1>Administrator Dashboard</h1>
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
                <h3>Total Residents</h3>
                <p><?php echo $residents_count; ?></p>
            </div>
            <div class="card">
                <h3>Staff Members</h3>
                <p><?php echo $staff_count; ?></p>
            </div>
        </div>

        <div class="content-box">
            <h2>Management Options</h2>
            <div class="navigation-menu">
                <a href="add_building.php" class="nav-link">Add Building</a>
                <a href="view_buildings.php" class="nav-link">View All Buildings</a>
                <a href="add_flat.php" class="nav-link">Add Flat</a>
                <a href="view_flats.php" class="nav-link">View All Flats</a>
                <a href="view_residents.php" class="nav-link">View All Residents</a>
            </div>
        </div>
    </div>
</body>
</html>
