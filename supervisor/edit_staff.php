<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'supervisor') {
    header("Location: ../login.php");
    exit();
}

$success = '';
$error = '';
$staff = null;

if (isset($_GET['id'])) {
    $staff_id = intval($_GET['id']);
    $query = "SELECT * FROM staff_details WHERE staff_id = $staff_id";
    $result = mysqli_query($conn, $query);
    $staff = mysqli_fetch_assoc($result);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['staff_id'])) {
    $staff_id = intval($_POST['staff_id']);
    $staff_name = mysqli_real_escape_string($conn, $_POST['staff_name']);
    $staff_type = mysqli_real_escape_string($conn, $_POST['staff_type']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $shift_timing = mysqli_real_escape_string($conn, $_POST['shift_timing']);
    $salary = floatval($_POST['salary']);
    $joining_date = mysqli_real_escape_string($conn, $_POST['joining_date']);

    $update_query = "UPDATE staff_details SET 
                     staff_name = '$staff_name',
                     staff_type = '$staff_type',
                     phone = '$phone',
                     shift_timing = '$shift_timing',
                     salary = $salary,
                     joining_date = '$joining_date'
                     WHERE staff_id = $staff_id";

    if (mysqli_query($conn, $update_query)) {
        $success = 'Staff member updated successfully!';
        // Refresh staff data
        $query = "SELECT * FROM staff_details WHERE staff_id = $staff_id";
        $result = mysqli_query($conn, $query);
        $staff = mysqli_fetch_assoc($result);
    } else {
        $error = 'Error updating staff member: ' . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Edit Staff - Supervisor</title>
    <link rel='stylesheet' href='../assets/css/style.css'>
</head>
<body>
<div class='dashboard-container'>
    <div class='header'>
        <h1>Edit Staff Member</h1>
        <div class='user-info'>
            <a href='view_staff.php' class='logout-btn'>Back to Staff List</a>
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

        <?php if ($staff): ?>
        <h2>Edit Staff Details</h2>
        <form method="POST" action="">
            <input type="hidden" name="staff_id" value="<?php echo $staff['staff_id']; ?>">

            <div class="form-group">
                <label for="staff_name">Staff Name</label>
                <input type="text" id="staff_name" name="staff_name" value="<?php echo htmlspecialchars($staff['staff_name']); ?>" required>
            </div>

            <div class="form-group">
                <label for="staff_type">Staff Type</label>
                <select id="staff_type" name="staff_type" required>
                    <option value="security" <?php echo ($staff['staff_type'] == 'security') ? 'selected' : ''; ?>>Security</option>
                    <option value="cleaning" <?php echo ($staff['staff_type'] == 'cleaning') ? 'selected' : ''; ?>>Cleaning Staff</option>
                    <option value="gardener" <?php echo ($staff['staff_type'] == 'gardener') ? 'selected' : ''; ?>>Gardener</option>
                    <option value="temple" <?php echo ($staff['staff_type'] == 'temple') ? 'selected' : ''; ?>>Temple Staff</option>
                    <option value="clubhouse" <?php echo ($staff['staff_type'] == 'clubhouse') ? 'selected' : ''; ?>>Clubhouse Staff</option>
                    <option value="other" <?php echo ($staff['staff_type'] == 'other') ? 'selected' : ''; ?>>Other</option>
                </select>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($staff['phone']); ?>" required>
            </div>

            <div class="form-group">
                <label for="shift_timing">Shift Timing</label>
                <input type="text" id="shift_timing" name="shift_timing" value="<?php echo htmlspecialchars($staff['shift_timing']); ?>" required>
            </div>

            <div class="form-group">
                <label for="salary">Salary (₹)</label>
                <input type="number" id="salary" name="salary" value="<?php echo $staff['salary']; ?>" step="0.01" required>
            </div>

            <div class="form-group">
                <label for="joining_date">Joining Date</label>
                <input type="date" id="joining_date" name="joining_date" value="<?php echo $staff['joining_date']; ?>" required>
            </div>

            <button type="submit" class="btn-primary">Update Staff Member</button>
        </form>
        <?php else: ?>
            <p>Staff member not found.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>