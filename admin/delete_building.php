<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] != 'admin' && $_SESSION['user_role'] != 'supervisor')) {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['id'])) {
    $building_id = intval($_GET['id']);

    // Check if building has flats
    $check_query = "SELECT COUNT(*) as flat_count FROM flats WHERE building_id = $building_id";
    $check_result = mysqli_query($conn, $check_query);
    $flat_count = mysqli_fetch_assoc($check_result)['flat_count'];

    if ($flat_count > 0) {
        $_SESSION['error'] = "Cannot delete building. It has $flat_count flats associated with it.";
    } else {
        $delete_query = "DELETE FROM buildings WHERE building_id = $building_id";
        if (mysqli_query($conn, $delete_query)) {
            $_SESSION['success'] = 'Building deleted successfully!';
        } else {
            $_SESSION['error'] = 'Error deleting building: ' . mysqli_error($conn);
        }
    }
}

header("Location: view_buildings.php");
exit();
?>