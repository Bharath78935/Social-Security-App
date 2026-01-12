<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] != 'admin' && $_SESSION['user_role'] != 'supervisor')) {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['id'])) {
    $flat_id = intval($_GET['id']);

    // Check if flat has residents
    $check_query = "SELECT COUNT(*) as resident_count FROM residents WHERE flat_id = $flat_id";
    $check_result = mysqli_query($conn, $check_query);
    $resident_count = mysqli_fetch_assoc($check_result)['resident_count'];

    if ($resident_count > 0) {
        $_SESSION['error'] = "Cannot delete flat. It has $resident_count residents associated with it.";
    } else {
        $delete_query = "DELETE FROM flats WHERE flat_id = $flat_id";
        if (mysqli_query($conn, $delete_query)) {
            $_SESSION['success'] = 'Flat deleted successfully!';
        } else {
            $_SESSION['error'] = 'Error deleting flat: ' . mysqli_error($conn);
        }
    }
}

header("Location: view_flats.php");
exit();
?>