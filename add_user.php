<?php
session_start();
require_once 'config/database.php';

$message = '';
$message_type = '';

// Fetch flats with building info for residents
$flats_query = "SELECT f.flat_id, f.flat_number, b.building_name 
                FROM flats f 
                JOIN buildings b ON f.building_id = b.building_id 
                ORDER BY b.building_name, f.flat_number";
$flats_result = mysqli_query($conn, $flats_query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = md5($_POST['password']); // same encryption as login
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    // Optional flat id - required for residents
    $flat_id = !empty($_POST['flat_id']) ? (int) $_POST['flat_id'] : null;
    
    // For residents, flat is required
    if ($role == 'resident' && empty($flat_id)) {
        $message = "Flat assignment is required for residents!";
        $message_type = "error-message";
    } else {
        // Check if user already exists
        $check_query = "SELECT * FROM users WHERE username = '$username'";
        $result = mysqli_query($conn, $check_query);

        if (mysqli_num_rows($result) > 0) {
            $message = "Username already exists!";
            $message_type = "error-message";
        } else {
            // Insert user with flat_id (NULL for admin/supervisor, flat_id for resident)
            $flat_value = ($flat_id) ? $flat_id : 'NULL';
            $insert_query = "INSERT INTO users (username, password, user_role, flat_id)
                             VALUES ('$username', '$password', '$role', $flat_value)";
            
            if (mysqli_query($conn, $insert_query)) {
                $new_user_id = mysqli_insert_id($conn);
                
                // If resident, also create resident record with basic info
                if ($role == 'resident' && $flat_id) {
                    $resident_name = mysqli_real_escape_string($conn, $_POST['full_name']);
                    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
                    $email = mysqli_real_escape_string($conn, $_POST['email']);
                    
                    $resident_query = "INSERT INTO residents (user_id, flat_id, full_name, phone, email, is_owner)
                                      VALUES ($new_user_id, $flat_id, '$resident_name', '$phone', '$email', 1)";
                    mysqli_query($conn, $resident_query);
                    
                    // Update flat with resident info
                    $update_flat = "UPDATE flats 
                                   SET resident_name = '$resident_name', resident_phone = '$phone' 
                                   WHERE flat_id = $flat_id";
                    mysqli_query($conn, $update_flat);
                }
                
                $message = "User added successfully! You can now login with the credentials.";
                $message_type = "success-message";
            } else {
                $message = "Error: " . mysqli_error($conn);
                $message_type = "error-message";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User - Society Security Solution</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h1>Society Security Solution</h1>
            <h2>Add User</h2>

            <?php if ($message): ?>
                <div class="<?php echo $message_type; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <form action="" method="POST" id="addUserForm">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" id="username" required 
                           placeholder="Enter username" 
                           pattern="[a-zA-Z0-9_]{3,20}"
                           title="3-20 characters (letters, numbers, underscore only)">
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" id="password" required 
                           placeholder="Enter password" minlength="6">
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <select name="role" id="role" required onchange="toggleResidentFields()">
                        <option value="">-- Select Role --</option>
                        <option value="admin">Admin</option>
                        <option value="supervisor">Supervisor</option>
                        <option value="resident">Resident</option>
                    </select>
                </div>

                <!-- Resident-specific fields (hidden by default) -->
                <div id="residentFields" style="display: none;">
                    <div class="form-group">
                        <label>Select Flat <span style="color: red;">*</span></label>
                        <select name="flat_id" id="flat_id">
                            <option value="">-- Select Flat --</option>
                            <?php 
                            mysqli_data_seek($flats_result, 0);
                            while ($flat = mysqli_fetch_assoc($flats_result)): 
                            ?>
                                <option value="<?php echo $flat['flat_id']; ?>">
                                    <?php echo htmlspecialchars($flat['building_name'] . ' - ' . $flat['flat_number']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Full Name <span style="color: red;">*</span></label>
                        <input type="text" name="full_name" id="full_name" placeholder="Enter full name">
                    </div>

                    <div class="form-group">
                        <label>Phone Number <span style="color: red;">*</span></label>
                        <input type="text" name="phone" id="phone" placeholder="10-digit phone number" 
                               pattern="[6-9][0-9]{9}" title="Enter valid 10-digit phone number">
                    </div>

                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" id="email" placeholder="Enter email (optional)">
                    </div>
                </div>

                <button type="submit" class="btn-primary">✅ Add User</button>

                <div style="margin-top: 15px;">
                    <a href="login.php" class="btn-secondary">⬅ Back to Login</a>
                </div>
            </form>

            <script>
                function toggleResidentFields() {
                    const role = document.getElementById('role').value;
                    const residentFields = document.getElementById('residentFields');
                    const flatId = document.getElementById('flat_id');
                    const fullName = document.getElementById('full_name');
                    const phone = document.getElementById('phone');
                    
                    if (role === 'resident') {
                        residentFields.style.display = 'block';
                        flatId.required = true;
                        fullName.required = true;
                        phone.required = true;
                    } else {
                        residentFields.style.display = 'none';
                        flatId.required = false;
                        fullName.required = false;
                        phone.required = false;
                    }
                }
                
                // Initialize on page load
                document.addEventListener('DOMContentLoaded', function() {
                    toggleResidentFields();
                });
            </script>
        </div>
    </div>
</body>
</html>
