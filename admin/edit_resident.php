<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$success = '';
$error = '';
$resident = null;

// Get all flats with building info
$flats_query = "SELECT f.flat_id, f.flat_number, b.building_name 
                FROM flats f 
                JOIN buildings b ON f.building_id = b.building_id 
                ORDER BY b.building_name, f.flat_number";
$flats_result = mysqli_query($conn, $flats_query);

if (isset($_GET['id'])) {
    $resident_id = intval($_GET['id']);
    $query = "SELECT r.*, f.flat_number, b.building_name 
              FROM residents r
              JOIN flats f ON r.flat_id = f.flat_id
              JOIN buildings b ON f.building_id = b.building_id
              WHERE r.resident_id = $resident_id";
    $result = mysqli_query($conn, $query);
    $resident = mysqli_fetch_assoc($result);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['resident_id'])) {
    $resident_id = intval($_POST['resident_id']);
    $flat_id = intval($_POST['flat_id']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $is_owner = isset($_POST['is_owner']) ? 1 : 0;

    $update_query = "UPDATE residents SET 
                     flat_id = $flat_id,
                     full_name = '$full_name',
                     phone = '$phone',
                     email = '$email',
                     is_owner = $is_owner
                     WHERE resident_id = $resident_id";

    if (mysqli_query($conn, $update_query)) {
        $success = 'Resident updated successfully!';
        // Refresh resident data
        $query = "SELECT r.*, f.flat_number, b.building_name 
                  FROM residents r
                  JOIN flats f ON r.flat_id = f.flat_id
                  JOIN buildings b ON f.building_id = b.building_id
                  WHERE r.resident_id = $resident_id";
        $result = mysqli_query($conn, $query);
        $resident = mysqli_fetch_assoc($result);
    } else {
        $error = 'Error updating resident: ' . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Edit Resident - SSS</title>
    <link rel='stylesheet' href='../assets/css/style.css'>
</head>
<body>
<div class='dashboard-container'>
    <div class='header'>
        <h1>Edit Resident</h1>
        <div class='user-info'>
            <a href='view_residents.php' class='logout-btn'>Back to Residents</a>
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

        <?php if ($resident): ?>
        <h2>Edit Resident Details</h2>
        <form method="POST" action="">
            <input type="hidden" name="resident_id" value="<?php echo $resident['resident_id']; ?>">

            <div class="form-group">
                <label for="flat_id">Select Flat</label>
                <select id="flat_id" name="flat_id" required>
                    <?php mysqli_data_seek($flats_result, 0); ?>
                    <?php while ($flat = mysqli_fetch_assoc($flats_result)): ?>
                        <option value="<?php echo $flat['flat_id']; ?>" <?php echo ($flat['flat_id'] == $resident['flat_id']) ? 'selected' : ''; ?>>
                            <?php echo $flat['building_name'] . ' - ' . $flat['flat_number']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($resident['full_name']); ?>" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($resident['phone']); ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address (Optional)</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($resident['email']); ?>">
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_owner" value="1" <?php echo $resident['is_owner'] ? 'checked' : ''; ?>> 
                    Is Owner (uncheck if tenant)
                </label>
            </div>

            <button type="submit" class="btn-primary">Update Resident</button>
        </form>
        <?php else: ?>
            <p>Resident not found.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>