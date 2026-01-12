<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['id'])) {
    $resident_id = intval($_GET['id']);

    // Clear flat details linked to this resident
    $clear_flat = "UPDATE flats 
                   SET resident_id = NULL, 
                       resident_name = NULL, 
                       resident_phone = NULL 
                   WHERE resident_id = $resident_id";
    mysqli_query($conn, $clear_flat);

    // Now delete the resident
    $delete_query = "DELETE FROM residents WHERE resident_id = $resident_id";
    if (mysqli_query($conn, $delete_query)) {
        $_SESSION['success'] = 'Resident deleted successfully and flat cleared!';
    } else {
        $_SESSION['error'] = 'Error deleting resident: ' . mysqli_error($conn);
    }
}

header("Location: view_residents.php");
exit();
?>
