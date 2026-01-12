
<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] != 'admin' && $_SESSION['user_role'] != 'supervisor')) {
    header("Location: ../login.php");
    exit();
}

$success = '';
$error = '';

// Get all buildings
$buildings_query = "SELECT * FROM buildings ORDER BY building_name";
$buildings_result = mysqli_query($conn, $buildings_query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $building_id = intval($_POST['building_id']);
    $flat_number = mysqli_real_escape_string($conn, $_POST['flat_number']);
    $floor_number = intval($_POST['floor_number']);
    $bhk_type = mysqli_real_escape_string($conn, $_POST['bhk_type']);
    $area_sqft = intval($_POST['area_sqft']);

    $query = "INSERT INTO flats (building_id, flat_number, floor_number, bhk_type, area_sqft) 
              VALUES ($building_id, '$flat_number', $floor_number, '$bhk_type', $area_sqft)";

    if (mysqli_query($conn, $query)) {
        $success = 'Flat added successfully! You can add residents to this flat from the Residents section.';
    } else {
        $error = 'Error adding flat: ' . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Add Flat - SSS</title>
    <link rel='stylesheet' href='../assets/css/style.css'>
</head>
<body>
<div class='dashboard-container'>
    <div class='header'>
        <h1>Add New Flat</h1>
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

        <h2>Flat Information</h2>
        <p><strong>Note:</strong> After adding the flat, you can add residents from the Residents management section.</p>

        <form method="POST" action="">
            <div class="form-group">
                <label for="building_id">Select Building</label>
                <select id="building_id" name="building_id" required>
                    <option value="">-- Select Building --</option>
                    <?php while ($building = mysqli_fetch_assoc($buildings_result)): ?>
                        <option value="<?php echo $building['building_id']; ?>">
                            <?php echo $building['building_name']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="flat_number">Flat Number</label>
                <input type="text" id="flat_number" name="flat_number" placeholder="e.g., A101, B202" required>
            </div>

            <div class="form-group">
                <label for="floor_number">Floor Number</label>
                <input type="number" id="floor_number" name="floor_number" min="0" placeholder="e.g., 0 for ground floor" required>
            </div>

            <div class="form-group">
                <label for="bhk_type">BHK Type</label>
                <select id="bhk_type" name="bhk_type" required>
                    <option value="1BHK">1BHK</option>
                    <option value="2BHK">2BHK</option>
                    <option value="3BHK">3BHK</option>
                    <option value="4BHK">4BHK</option>
                    <option value="5BHK">5BHK</option>
                </select>
            </div>

            <div class="form-group">
                <label for="area_sqft">Area (sq ft)</label>
                <input type="number" id="area_sqft" name="area_sqft" min="100" placeholder="e.g., 1200" required>
            </div>

            <button type="submit" class="btn-primary">Add Flat</button>
        </form>
    </div>
</div>
</body>
</html>