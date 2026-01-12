<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'supervisor') {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['id'])) {
    $staff_id = intval($_GET['id']);

    $delete_query = "DELETE FROM staff_details WHERE staff_id = $staff_id";
    if (mysqli_query($conn, $delete_query)) {
        $_SESSION['success'] = 'Staff member deleted successfully!';
    } else {
        $_SESSION['error'] = 'Error deleting staff member: ' . mysqli_error($conn);
    }
}

header("Location: view_staff.php");
exit();
?>