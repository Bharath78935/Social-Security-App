<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'supervisor') {
    header("Location: ../login.php");
    exit();
}

// Handle session messages
$success = isset($_SESSION['success']) ? $_SESSION['success'] : '';
$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';
unset($_SESSION['success'], $_SESSION['error']);

$query = "SELECT * FROM staff_details ORDER BY staff_name";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>View Staff - Supervisor</title>
    <link rel='stylesheet' href='../assets/css/style.css'>
</head>
<body>
<div class='dashboard-container'>
    <div class='header'>
        <h1>All Staff Members</h1>
        <div class='user-info'>
            <a href='index.php' class='logout-btn'>Back to Dashboard</a>
            <a href='logout.php' class='logout-btn'>Logout</a>
        </div>
    </div>

    <div class='content-box'>
        <?php if ($success): ?>
            <div class="success-message"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>

        <h2>Staff Details</h2>
        <div class="navigation-menu">
            <a href="add_staff.php" class="nav-link">Add New Staff</a>
        </div>

        <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Phone</th>
                    <th>Shift</th>
                    <th>Salary (₹)</th>
                    <th>Joining Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($staff = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $staff['staff_id']; ?></td>
                    <td><?php echo $staff['staff_name']; ?></td>
                    <td><?php echo ucfirst($staff['staff_type']); ?></td>
                    <td><?php echo $staff['phone']; ?></td>
                    <td><?php echo $staff['shift_timing']; ?></td>
                    <td>₹<?php echo number_format($staff['salary'], 2); ?></td>
                    <td><?php echo date('d-M-Y', strtotime($staff['joining_date'])); ?></td>
                    <td>
                        <a href="edit_staff.php?id=<?php echo $staff['staff_id']; ?>" class="btn-warning" style="padding: 5px 10px; margin: 2px;">Edit</a>
                        <a href="delete_staff.php?id=<?php echo $staff['staff_id']; ?>" class="btn-danger" style="padding: 5px 10px; margin: 2px;" onclick="return confirm('Are you sure you want to delete this staff member?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>No staff members found in the database.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>