<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] != 'admin' && $_SESSION['user_role'] != 'supervisor')) {
    header("Location: ../login.php");
    exit();
}

$query = "SELECT * FROM buildings ORDER BY building_name";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>View All Buildings - SSS</title>
    <link rel='stylesheet' href='../assets/css/style.css'>
</head>
<body>
<div class='dashboard-container'>
    <!-- Header Section -->
    <div class='header'>
        <h1>All Buildings</h1>
        <div class='user-info'>
            <a href='index.php' class='logout-btn'>Back to Dashboard</a>
            <a href='logout.php' class='logout-btn'>Logout</a>
        </div>
    </div>

    <!-- Content Section -->
    <div class='content-box'>
        <h2>All Building Details</h2>

        <!-- Success / Error Messages -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="success-message"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="error-message"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <!--  Add New Building -->
        <!-- <div class="navigation-menu" style="margin-bottom: 15px;">
            <a href="add_building.php" class="nav-link btn-primary">Add New Building</a>
        </div> -->

        <!-- Building Table -->
        <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Building Name</th>
                    <th>Address</th>
                    <th>Total Floors</th>
                    <th>Total Flats</th>
                    <th>Created At</th>
                    <!-- <th>Actions</th> -->
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['building_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['building_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['building_address']); ?></td>
                    <td><?php echo $row['total_floors']; ?></td>
                    <td><?php echo $row['total_flats']; ?></td>
                    <td><?php echo date('d-M-Y', strtotime($row['created_at'])); ?></td>
                    <!-- <td>
                        <a href="edit_building.php?id=<?php echo $row['building_id']; ?>" class="btn-warning" style="padding:5px 10px; margin:2px;">Edit</a>
                        <a href="delete_building.php?id=<?php echo $row['building_id']; ?>" class="btn-danger" style="padding:5px 10px; margin:2px;" onclick="return confirm('Are you sure you want to delete this building?')">Delete</a>
                    </td> -->
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>No buildings found in the system.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
