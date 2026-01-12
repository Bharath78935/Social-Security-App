<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] != 'admin' && $_SESSION['user_role'] != 'supervisor')) {
    header("Location: ../login.php");
    exit();
}

$success = '';
$error = '';
$building = null;

if (isset($_GET['id'])) {
    $building_id = intval($_GET['id']);
    $query = "SELECT * FROM buildings WHERE building_id = $building_id";
    $result = mysqli_query($conn, $query);
    $building = mysqli_fetch_assoc($result);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['building_id'])) {
    $building_id = intval($_POST['building_id']);
    $building_name = mysqli_real_escape_string($conn, $_POST['building_name']);
    $building_address = mysqli_real_escape_string($conn, $_POST['building_address']);
    $total_floors = intval($_POST['total_floors']);
    $total_flats = intval($_POST['total_flats']);

    $update_query = "UPDATE buildings SET 
                     building_name = '$building_name',
                     building_address = '$building_address',
                     total_floors = $total_floors,
                     total_flats = $total_flats
                     WHERE building_id = $building_id";

    if (mysqli_query($conn, $update_query)) {
        $success = 'Building updated successfully!';
        // Refresh building data
        $query = "SELECT * FROM buildings WHERE building_id = $building_id";
        $result = mysqli_query($conn, $query);
        $building = mysqli_fetch_assoc($result);
    } else {
        $error = 'Error updating building: ' . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Edit Building - SSS</title>
    <link rel='stylesheet' href='../assets/css/style.css'>
</head>
<body>
<div class='dashboard-container'>
    <div class='header'>
        <h1>Edit Building</h1>
        <div class='user-info'>
            <a href='view_buildings.php' class='logout-btn'>Back to Buildings</a>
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

        <?php if ($building): ?>
        <h2>Edit Building Details</h2>
        <form method="POST" action="">
            <input type="hidden" name="building_id" value="<?php echo $building['building_id']; ?>">

            <div class="form-group">
                <label for="building_name">Building Name</label>
                <input type="text" id="building_name" name="building_name" value="<?php echo htmlspecialchars($building['building_name']); ?>" required>
            </div>

            <div class="form-group">
                <label for="building_address">Building Address</label>
                <textarea id="building_address" name="building_address" rows="3" required><?php echo htmlspecialchars($building['building_address']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="total_floors">Total Floors</label>
                <input type="number" id="total_floors" name="total_floors" value="<?php echo $building['total_floors']; ?>" min="1" required>
            </div>

            <div class="form-group">
                <label for="total_flats">Total Flats</label>
                <input type="number" id="total_flats" name="total_flats" value="<?php echo $building['total_flats']; ?>" min="1" required>
            </div>

            <button type="submit" class="btn-primary">Update Building</button>
        </form>
        <?php else: ?>
            <p>Building not found.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>