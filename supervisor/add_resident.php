<?php
session_start();
require_once '../config/database.php';

// Ensure supervisor-only access
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'supervisor') {
    header("Location: ../login.php");
    exit();
}

$success = '';
$error = '';

// Fetch flats with building info
$flats_query = "SELECT f.flat_id, f.flat_number, b.building_name 
                FROM flats f 
                JOIN buildings b ON f.building_id = b.building_id 
                ORDER BY b.building_name, f.flat_number";
$flats_result = mysqli_query($conn, $flats_query);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $flat_id = intval($_POST['flat_id']);
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $is_owner = isset($_POST['is_owner']) ? 1 : 0;

    // Check if username exists in users table
    $user_check = mysqli_query($conn, "SELECT user_id FROM users WHERE username = '$username' LIMIT 1");
    
    if (mysqli_num_rows($user_check) > 0) {
        $user = mysqli_fetch_assoc($user_check);
        $user_id = $user['user_id'];

        // Insert into residents table
        $query = "INSERT INTO residents (flat_id, user_id, full_name, phone, email, is_owner)
                  VALUES ($flat_id, $user_id, '$full_name', '$phone', '$email', $is_owner)";

        if (mysqli_query($conn, $query)) {
            
            // Update user's flat_id in users table
            $update_user = "UPDATE users SET flat_id = $flat_id WHERE user_id = $user_id";
            mysqli_query($conn, $update_user);

            // Update flat with resident info
            $update_flat = "UPDATE flats 
                            SET resident_name = '$full_name', resident_phone = '$phone' 
                            WHERE flat_id = $flat_id";
            mysqli_query($conn, $update_flat);

            $success = 'Resident added successfully and flat assigned!';
        } else {
            $error = 'Error adding resident: ' . mysqli_error($conn);
        }
    } else {
        $error = 'Error: Username not found in users table. Please create the user account first.';
    }
}
?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Add Resident - Supervisor</title>
    <link rel='stylesheet' href='../assets/css/style.css'>
</head>
<body>
<div class='dashboard-container'>
    <div class='header'>
        <h1>Add New Resident</h1>
        <div class='user-info'>
            <a href='index.php' class='logout-btn'>Back</a>
            <a href='../logout.php' class='logout-btn'>Logout</a>
        </div>
    </div>

    <div class='content-box'>
        <?php if ($success): ?>
            <div class="success-message"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>

        <h2>Resident Information</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label for="flat_id">Select Flat</label>
                <select id="flat_id" name="flat_id" required>
                    <option value="">-- Select Flat --</option>
                    <?php while ($flat = mysqli_fetch_assoc($flats_result)): ?>
                        <option value="<?php echo $flat['flat_id']; ?>">
                            <?php echo htmlspecialchars($flat['building_name'] . ' - ' . $flat['flat_number']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="username">Username (must already exist in users table)</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="text" id="phone" name="phone" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address (Optional)</label>
                <input type="email" id="email" name="email">
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_owner" value="1" checked> 
                    Is Owner (uncheck if tenant)
                </label>
            </div>

            <button type="submit" class="btn-success">Add Resident</button>
        </form>
    </div>
</div>
</body>
</html>
