
<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] != 'admin' && $_SESSION['user_role'] != 'supervisor')) {
    header("Location: ../login.php");
    exit();
}

$success = '';
$error = '';
$flat = null;

// Get all buildings for dropdown
$buildings_query = "SELECT * FROM buildings ORDER BY building_name";
$buildings_result = mysqli_query($conn, $buildings_query);

if (isset($_GET['id'])) {
    $flat_id = intval($_GET['id']);
    $query = "SELECT f.*, b.building_name FROM flats f JOIN buildings b ON f.building_id = b.building_id WHERE f.flat_id = $flat_id";
    $result = mysqli_query($conn, $query);
    $flat = mysqli_fetch_assoc($result);

    // Get residents for this flat
    $residents_query = "SELECT * FROM residents WHERE flat_id = $flat_id";
    $residents_result = mysqli_query($conn, $residents_query);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['flat_id'])) {
    $flat_id = intval($_POST['flat_id']);
    $building_id = intval($_POST['building_id']);
    $flat_number = mysqli_real_escape_string($conn, $_POST['flat_number']);
    $floor_number = intval($_POST['floor_number']);
    $bhk_type = mysqli_real_escape_string($conn, $_POST['bhk_type']);
    $area_sqft = intval($_POST['area_sqft']);

    $update_query = "UPDATE flats SET 
                     building_id = $building_id,
                     flat_number = '$flat_number',
                     floor_number = $floor_number,
                     bhk_type = '$bhk_type',
                     area_sqft = $area_sqft
                     WHERE flat_id = $flat_id";

    if (mysqli_query($conn, $update_query)) {
        $success = 'Flat updated successfully!';
        // Refresh flat data
        $query = "SELECT f.*, b.building_name FROM flats f JOIN buildings b ON f.building_id = b.building_id WHERE f.flat_id = $flat_id";
        $result = mysqli_query($conn, $query);
        $flat = mysqli_fetch_assoc($result);

        // Refresh residents
        $residents_query = "SELECT * FROM residents WHERE flat_id = $flat_id";
        $residents_result = mysqli_query($conn, $residents_query);
    } else {
        $error = 'Error updating flat: ' . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Edit Flat - SSS</title>
    <link rel='stylesheet' href='../assets/css/style.css'>
</head>
<body>
<div class='dashboard-container'>
    <div class='header'>
        <h1>Edit Flat</h1>
        <div class='user-info'>
            <a href='view_flats.php' class='logout-btn'>Back to Flats</a>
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

        <?php if ($flat): ?>
        <h2>Edit Flat Details</h2>
        <form method="POST" action="">
            <input type="hidden" name="flat_id" value="<?php echo $flat['flat_id']; ?>">

            <div class="form-group">
                <label for="building_id">Select Building</label>
                <select id="building_id" name="building_id" required>
                    <?php mysqli_data_seek($buildings_result, 0); ?>
                    <?php while ($building = mysqli_fetch_assoc($buildings_result)): ?>
                        <option value="<?php echo $building['building_id']; ?>" <?php echo ($building['building_id'] == $flat['building_id']) ? 'selected' : ''; ?>>
                            <?php echo $building['building_name']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="flat_number">Flat Number</label>
                <input type="text" id="flat_number" name="flat_number" value="<?php echo htmlspecialchars($flat['flat_number']); ?>" required>
            </div>

            <div class="form-group">
                <label for="floor_number">Floor Number</label>
                <input type="number" id="floor_number" name="floor_number" value="<?php echo $flat['floor_number']; ?>" min="0" required>
            </div>

            <div class="form-group">
                <label for="bhk_type">BHK Type</label>
                <select id="bhk_type" name="bhk_type" required>
                    <option value="1BHK" <?php echo ($flat['bhk_type'] == '1BHK') ? 'selected' : ''; ?>>1BHK</option>
                    <option value="2BHK" <?php echo ($flat['bhk_type'] == '2BHK') ? 'selected' : ''; ?>>2BHK</option>
                    <option value="3BHK" <?php echo ($flat['bhk_type'] == '3BHK') ? 'selected' : ''; ?>>3BHK</option>
                    <option value="4BHK" <?php echo ($flat['bhk_type'] == '4BHK') ? 'selected' : ''; ?>>4BHK</option>
                    <option value="5BHK" <?php echo ($flat['bhk_type'] == '5BHK') ? 'selected' : ''; ?>>5BHK</option>
                </select>
            </div>

            <div class="form-group">
                <label for="area_sqft">Area (sq ft)</label>
                <input type="number" id="area_sqft" name="area_sqft" value="<?php echo $flat['area_sqft']; ?>" min="100" required>
            </div>

            <button type="submit" class="btn-primary">Update Flat</button>
        </form>

        <?php if (isset($residents_result) && mysqli_num_rows($residents_result) > 0): ?>
        <h3 style="margin-top: 30px;">Current Residents in this Flat</h3>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Owner</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($resident = mysqli_fetch_assoc($residents_result)): ?>
                <tr>
                    <td><?php echo $resident['full_name']; ?></td>
                    <td><?php echo $resident['phone']; ?></td>
                    <td><?php echo $resident['email'] ?: 'N/A'; ?></td>
                    <td><?php echo $resident['is_owner'] ? 'Yes' : 'No'; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p style="margin-top: 20px;"><em>No residents currently registered for this flat. Add residents from the Residents section.</em></p>
        <?php endif; ?>

        <?php else: ?>
            <p>Flat not found.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>