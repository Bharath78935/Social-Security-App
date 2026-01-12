
<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] != 'admin' && $_SESSION['user_role'] != 'supervisor')) {
    header("Location: ../login.php");
    exit();
}

$query = "SELECT r.*, f.flat_number, b.building_name 
          FROM residents r
          JOIN flats f ON r.flat_id = f.flat_id
          JOIN buildings b ON f.building_id = b.building_id
          ORDER BY b.building_name, f.flat_number";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>View All Residents - SSS</title>
    <link rel='stylesheet' href='../assets/css/style.css'>
</head>
<body>
<div class='dashboard-container'>
    <div class='header'>
        <h1>All Residents</h1>
        <div class='user-info'>
            <a href='index.php' class='logout-btn'>Back to Dashboard</a>
            <a href='logout.php' class='logout-btn'>Logout</a>
        </div>
    </div>

    <div class='content-box'>
        <h2>Resident Details</h2>
        <?php if ($_SESSION['user_role'] == 'admin'): ?>
            <!-- <div class="navigation-menu">
                <a href="add_resident.php" class="nav-link">Add New Resident</a>
            </div> -->
        <?php endif; ?>

        <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Building</th>
                    <th>Flat</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Owner</th>
                    <?php if ($_SESSION['user_role'] == 'admin'): ?>
                    <th>Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php while ($resident = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $resident['resident_id']; ?></td>
                    <td><?php echo $resident['full_name']; ?></td>
                    <td><?php echo $resident['building_name']; ?></td>
                    <td><?php echo $resident['flat_number']; ?></td>
                    <td><?php echo $resident['phone']; ?></td>
                    <td><?php echo $resident['email'] ?: 'N/A'; ?></td>
                    <td><?php echo $resident['is_owner'] ? 'Yes' : 'No'; ?></td>
                    <?php if ($_SESSION['user_role'] == 'admin'): ?>
                    <td>
                        <a href="edit_resident.php?id=<?php echo $resident['resident_id']; ?>" class="btn-warning" style="padding: 5px 10px; margin: 2px;">Edit</a>
                        <a href="delete_resident.php?id=<?php echo $resident['resident_id']; ?>" class="btn-danger" style="padding: 5px 10px; margin: 2px;" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>No residents found in the system.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>