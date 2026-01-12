
<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'resident') {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['id']) && isset($_GET['action'])) {
    $visitor_id = intval($_GET['id']);
    $action = $_GET['action'];
    $user_id = $_SESSION['user_id'];

$user_id = $_SESSION['user_id'];

// Fetch flat_id for the logged-in resident
$flat_query = mysqli_query($conn, "SELECT flat_id FROM residents WHERE user_id = $user_id LIMIT 1");
$flat_data = mysqli_fetch_assoc($flat_query);

if (!$flat_data || empty($flat_data['flat_id'])) {
    die("<h3>Error: No flat assigned to your account. Please contact your supervisor.</h3>");
}

$flat_id = intval($flat_data['flat_id']);
    $check_query = "SELECT * FROM visitors WHERE visitor_id = $visitor_id AND flat_id = $flat_id";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        if ($action == 'approve') {
            $status = 'approved';
        } else {
            $status = 'rejected';
        }

        $update_query = "UPDATE visitors 
                        SET status = '$status', approved_by = $user_id 
                        WHERE visitor_id = $visitor_id";

        if (mysqli_query($conn, $update_query)) {
            $_SESSION['message'] = "Visitor request " . $status . " successfully!";
        } else {
            $_SESSION['error'] = "Error updating visitor status.";
        }
    }
}

header("Location: pending_approvals.php");
exit();
?>