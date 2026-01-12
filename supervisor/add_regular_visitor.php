
<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'supervisor') {
    header("Location: ../login.php");
    exit();
}

$success = '';
$error = '';

$flats_query = "SELECT f.flat_id, f.flat_number, b.building_name 
                FROM flats f 
                JOIN buildings b ON f.building_id = b.building_id 
                ORDER BY b.building_name, f.flat_number";
$flats_result = mysqli_query($conn, $flats_query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $flat_id = intval($_POST['flat_id']);
    $visitor_name = mysqli_real_escape_string($conn, $_POST['visitor_name']);
    $visitor_phone = mysqli_real_escape_string($conn, $_POST['visitor_phone']);
    $visitor_type = mysqli_real_escape_string($conn, $_POST['visitor_type']);
    $security_code = mysqli_real_escape_string($conn, $_POST['security_code']);

    $query = "INSERT INTO regular_visitors (flat_id, visitor_name, visitor_phone, visitor_type, security_code) 
              VALUES ($flat_id, '$visitor_name', '$visitor_phone', '$visitor_type', '$security_code')";

    if (mysqli_query($conn, $query)) {
        $success = 'Regular visitor/vendor added successfully!';
    } else {
        $error = 'Error adding regular visitor: ' . mysqli_error($conn);
    }
}

$security_code = strtoupper(substr(md5(time()), 0, 8));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Regular Visitor - SSS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="header">
            <h1>Add Regular Visitor/Vendor</h1>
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

            <h2>Regular Visitor Information</h2>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="flat_id">Select Flat</label>
                    <select id="flat_id" name="flat_id" required>
                        <option value="">-- Select Flat --</option>
                        <?php while ($flat = mysqli_fetch_assoc($flats_result)): ?>
                            <option value="<?php echo $flat['flat_id']; ?>">
                                <?php echo $flat['building_name'] . ' - ' . $flat['flat_number']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="visitor_name">Name</label>
                    <input type="text" id="visitor_name" name="visitor_name" required>
                </div>

                <div class="form-group">
                    <label for="visitor_phone">Phone Number</label>
                    <input type="text" id="visitor_phone" name="visitor_phone" required>
                </div>

                <div class="form-group">
                    <label for="visitor_type">Type</label>
                    <select id="visitor_type" name="visitor_type" required>
                        <option value="house_help">House Help</option>
                        <option value="vendor">Vendor</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="security_code">Security Code (Auto-generated)</label>
                    <input type="text" id="security_code" name="security_code" 
                           value="<?php echo $security_code; ?>" required readonly>
                </div>

                <button type="submit" class="btn-primary">Add Regular Visitor</button>
            </form>
        </div>
    </div>
</body>
</html>