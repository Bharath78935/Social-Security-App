<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'supervisor') {
    header("Location: ../login.php");
    exit();
}

$success = '';
$error = '';

// Get all flats with building info
$flats_query = "SELECT f.flat_id, f.flat_number, b.building_name, f.resident_name
                FROM flats f 
                JOIN buildings b ON f.building_id = b.building_id 
                ORDER BY b.building_name, f.flat_number";
$flats_result = mysqli_query($conn, $flats_query);

// Get current date and time for auto-fill
$current_date = date('Y-m-d');
$current_time = date('H:i');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $flat_id = intval($_POST['flat_id']);
    $visitor_name = mysqli_real_escape_string($conn, $_POST['visitor_name']);
    $visitor_phone = mysqli_real_escape_string($conn, $_POST['visitor_phone']);
    $purpose = mysqli_real_escape_string($conn, $_POST['purpose']);

    // Use current date and time automatically
    $visit_date = $current_date;
    $visit_time = $current_time;

    $query = "INSERT INTO visitors (flat_id, visitor_name, visitor_phone, purpose_of_visit, visit_date, visit_time, status) 
              VALUES ($flat_id, '$visitor_name', '$visitor_phone', '$purpose', '$visit_date', '$visit_time', 'pending')";

    if (mysqli_query($conn, $query)) {
        $success = 'Visitor added successfully! Resident will be notified for approval. Entry recorded at ' . date('d-M-Y h:i A');
    } else {
        $error = 'Error adding visitor: ' . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Add Visitor - SSS</title>
    <link rel='stylesheet' href='../assets/css/style.css'>
</head>
<body>
<div class='dashboard-container'>
    <div class='header'>
        <h1>Add New Visitor</h1>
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

        <h2>Visitor Information</h2>
        <p><strong>Current Date & Time:</strong> <?php echo date('d-M-Y h:i A'); ?> (Auto-recorded)</p>

        <form method="POST" action="">
            <div class="form-group">
                <label for="flat_id">Select Flat to Visit</label>
                <select id="flat_id" name="flat_id" required>
                    <option value="">-- Select Flat --</option>
                    <?php while ($flat = mysqli_fetch_assoc($flats_result)): ?>
                        <option value="<?php echo $flat['flat_id']; ?>">
                            <?php echo $flat['building_name'] . ' - ' . $flat['flat_number']; ?>
                            <?php echo $flat['resident_name'] ? ' (' . $flat['resident_name'] . ')' : ' (Vacant)'; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="visitor_name">Visitor Name</label>
                <input type="text" id="visitor_name" name="visitor_name" required>
            </div>

            <div class="form-group">
                <label for="visitor_phone">Visitor Phone</label>
                <input type="text" id="visitor_phone" name="visitor_phone" required>
            </div>

            <div class="form-group">
                <label for="purpose">Purpose of Visit</label>
                <textarea id="purpose" name="purpose" rows="3" required placeholder="e.g., Personal visit, Delivery, Business meeting"></textarea>
            </div>

            <div class="form-group">
                <p><strong>Note:</strong> Visit date and time will be automatically recorded as current date and time when you submit this form.</p>
            </div>

            <button type="submit" class="btn-primary">Add Visitor</button>
        </form>
    </div>
</div>
</body>
</html>