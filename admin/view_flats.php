<?php
session_start();
require_once '../config/database.php';

// Check session
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] != 'admin' && $_SESSION['user_role'] != 'supervisor')) {
    header("Location: ../login.php");
    exit();
}

// Handle messages
$success = isset($_SESSION['success']) ? $_SESSION['success'] : '';
$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';
unset($_SESSION['success'], $_SESSION['error']);

// Fetch flats and their owners (or show vacant ones)
$query = "
    SELECT 
        f.flat_id, f.flat_number, f.floor_number, f.bhk_type, f.area_sqft,
        b.building_name,
        r.full_name AS resident_name, r.phone AS resident_phone
    FROM flats f
    JOIN buildings b ON f.building_id = b.building_id
    LEFT JOIN residents r ON f.flat_id = r.flat_id AND r.is_owner = 1
    ORDER BY b.building_name, f.flat_number
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>View All Flats - SSS</title>
    <link rel='stylesheet' href='../assets/css/style.css'>
    <!-- <style>
        table {
            border-collapse: collapse;
            width: 100%;
            background: #fff;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background-color: #222;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f8f8f8;
        }
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .logout-btn {
            background: #007BFF;
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
        }
        .logout-btn:hover {
            background: #0056b3;
        }
    </style> -->
</head>
<body>
<div class='dashboard-container'>
    <div class='header'>
        <h1>View All Flats</h1>
        <div class='user-info'>
            <a href='index.php' class='logout-btn'>Back to Dashboard</a>
            <a href='logout.php' class='logout-btn'>Logout</a>
        </div>
    </div>

    <div class='content-box'>
        <?php if ($success): ?>
            <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <h2>All Flats & Owners</h2>

        <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Flat ID</th>
                    <th>Building Name</th>
                    <th>Flat Number</th>
                    <th>Floor Number</th>
                    <th>BHK Type</th>
                    <th>Area (sq ft)</th>
                    <th>Owner Name</th> 
                    <th>Owner Phone</th>
                    <th> Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($flat = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($flat['flat_id']); ?></td>
                    <td><?php echo htmlspecialchars($flat['building_name']); ?></td>
                    <td><?php echo htmlspecialchars($flat['flat_number']); ?></td>
                    <td><?php echo htmlspecialchars($flat['floor_number']); ?></td>
                    <td><?php echo htmlspecialchars($flat['bhk_type']); ?></td>
                    <td><?php echo htmlspecialchars($flat['area_sqft']); ?></td>
                    <td><?php echo $flat['resident_name'] ? htmlspecialchars($flat['resident_name']) : '<em>Vacant</em>'; ?></td>
                    <td><?php echo $flat['resident_phone'] ? htmlspecialchars($flat['resident_phone']) : 'N/A'; ?></td>
                    <td>
                        <a href="edit_flat.php?id=<?php echo $flat['flat_id']; ?>" class="btn-warning" style="padding: 5px 10px; margin: 2px;">Edit</a>
                        <a href="delete_flat.php?id=<?php echo $flat['flat_id']; ?>" class="btn-danger" style="padding: 5px 10px; margin: 2px;" onclick="return confirm('Are you sure you want to delete this flat?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>No flats found in the system.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
