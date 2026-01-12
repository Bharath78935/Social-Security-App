<?php
session_start();
require_once 'config/database.php';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $security_code = strtoupper(mysqli_real_escape_string($conn, $_POST['security_code']));
    $entry_type = mysqli_real_escape_string($conn, $_POST['entry_type']);

    // Check if security code exists
    $query = "SELECT rv.*, f.flat_number, b.building_name 
              FROM regular_visitors rv
              JOIN flats f ON rv.flat_id = f.flat_id
              JOIN buildings b ON f.building_id = b.building_id
              WHERE rv.security_code = '$security_code'";

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $visitor = mysqli_fetch_assoc($result);

        // Insert entry record
        $insert_query = "INSERT INTO regular_visitor_entries (regular_visitor_id, security_code, entry_type) 
                        VALUES ({$visitor['regular_visitor_id']}, '$security_code', '$entry_type')";

        if (mysqli_query($conn, $insert_query)) {
            $action = ($entry_type == 'checkin') ? 'Check-in' : 'Check-out';
            $message = "$action successful for {$visitor['visitor_name']} ({$visitor['visitor_type']}) - {$visitor['building_name']} {$visitor['flat_number']}";
            $message_type = 'success';
        } else {
            $message = 'Error recording entry: ' . mysqli_error($conn);
            $message_type = 'error';
        }
    } else {
        $message = 'Invalid security code. Please check and try again.';
        $message_type = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Regular Visitor Entry - SSS</title>
    <link rel='stylesheet' href='assets/css/style.css'>
</head>
<body>
<div class='dashboard-container'>
    <div class='header'>
        <h1>Regular Visitor Entry System</h1>
        <div class='user-info'>
            <a href='login.php' class='logout-btn'>Login to Dashboard</a>
        </div>
    </div>

    <div class='content-box'>
        <h2>Enter Your Security Code</h2>
        <p>For House Help, Vendors, and Regular Visitors</p>

        <?php if ($message): ?>
            <div class="<?php echo $message_type == 'success' ? 'success-message' : 'error-message'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="security_code">Security Code</label>
                <input type="text" id="security_code" name="security_code" 
                       placeholder="Enter your security code (e.g., HELP001)" 
                       style="text-transform: uppercase;" required>
            </div>

            <div class="form-group">
                <label for="entry_type">Entry Type</label>
                <select id="entry_type" name="entry_type" required>
                    <option value="checkin">Check In (Entering)</option>
                    <option value="checkout">Check Out (Leaving)</option>
                </select>
            </div>

            <button type="submit" class="btn-primary">Submit Entry</button>
        </form>

        <div class="login-info">
            <p><strong>Instructions:</strong></p>
            <p>1. Enter your assigned security code</p>
            <p>2. Select Check In when entering the society</p>
            <p>3. Select Check Out when leaving the society</p>
            <p>4. Contact supervisor if you don't have a security code</p>
        </div>
    </div>
</div>

<script>
// Auto uppercase security code input
document.getElementById('security_code').addEventListener('input', function(e) {
    e.target.value = e.target.value.toUpperCase();
});
</script>
</body>
</html>