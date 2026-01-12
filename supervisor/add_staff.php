
<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'supervisor') {
    header("Location: ../login.php");
    exit();
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $staff_name = mysqli_real_escape_string($conn, $_POST['staff_name']);
    $staff_type = mysqli_real_escape_string($conn, $_POST['staff_type']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $shift_timing = mysqli_real_escape_string($conn, $_POST['shift_timing']);
    $salary = floatval($_POST['salary']);
    $joining_date = mysqli_real_escape_string($conn, $_POST['joining_date']);

    $query = "INSERT INTO staff_details (staff_name, staff_type, phone, shift_timing, salary, joining_date) 
              VALUES ('$staff_name', '$staff_type', '$phone', '$shift_timing', $salary, '$joining_date')";

    if (mysqli_query($conn, $query)) {
        $success = 'Staff member added successfully!';
    } else {
        $error = 'Error adding staff: ' . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Staff - SSS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="header">
            <h1>Add Staff Member</h1>
            <div class="user-info">
                <a href="index.php" class="logout-btn">Back to Dashboard</a>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>

        <div class="content-box">
            <?php if ($success): ?>
                <div class="success-message"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>

            <h2>Staff Information</h2>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="staff_name">Staff Name</label>
                    <input type="text" id="staff_name" name="staff_name" required>
                </div>

                <div class="form-group">
                    <label for="staff_type">Staff Type</label>
                    <select id="staff_type" name="staff_type" required>
                        <option value="security">Security</option>
                        <option value="cleaning">Cleaning Staff</option>
                        <option value="gardener">Gardener</option>
                        <option value="temple">Temple Staff</option>
                        <option value="clubhouse">Clubhouse Staff</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone" required>
                </div>

                <div class="form-group">
                    <label for="shift_timing">Shift Timing</label>
                    <input type="text" id="shift_timing" name="shift_timing" 
                           placeholder="e.g., 9 AM - 5 PM" required>
                </div>

                <div class="form-group">
                    <label for="salary">Salary (₹)</label>
                    <input type="number" id="salary" name="salary" step="0.01" required>
                </div>

                <div class="form-group">
                    <label for="joining_date">Joining Date</label>
                    <input type="date" id="joining_date" name="joining_date" required>
                </div>

                <button type="submit" class="btn-primary">Add Staff Member</button>
            </form>
        </div>
    </div>
</body>
</html>