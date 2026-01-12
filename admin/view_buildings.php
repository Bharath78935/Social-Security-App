
<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] != 'admin' && $_SESSION['user_role'] != 'supervisor')) {
    header("Location: ../login.php");
    exit();
}

// Handle session messages
$success = isset($_SESSION['success']) ? $_SESSION['success'] : '';
$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';
unset($_SESSION['success'], $_SESSION['error']);

$query = "SELECT * FROM buildings ORDER BY building_name";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🏗️ View All Buildings - SSS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="dashboard-container">
    <div class="header">
        <h1>🏗️ All Buildings</h1>
        <div class="user-info">
            <span><?php echo htmlspecialchars($_SESSION['user_role']); ?>: <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="index.php" class="btn-info" style="padding: 10px 20px; text-decoration: none;">← Dashboard</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="content-box">
        <?php if ($success): ?>
            <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <h2>🏢 Building Management</h2>
        
        <div class="navigation-menu" style="margin-bottom: 25px;">
            <?php if ($_SESSION['user_role'] == 'admin'): ?>
            <a href="add_building.php" class="nav-link">➕ Add New Building</a>
            <?php endif; ?>
            <a href="view_flats.php" class="nav-link">🚪 View Flats</a>
            <a href="#" onclick="exportTableToCSV('buildingTable', 'buildings.csv'); return false;" class="nav-link">💾 Export to CSV</a>
            <a href="#" onclick="printTable('buildingTable'); return false;" class="nav-link">🖨️ Print</a>
        </div>
        
        <?php if (mysqli_num_rows($result) > 0): ?>
        
        <!-- Search Bar -->
        <div class="search-container">
            <input type="text" id="searchInput" class="search-input" 
                   onkeyup="searchTable('searchInput', 'buildingTable')" 
                   placeholder="🔍 Search buildings by name, address, or ID...">
        </div>
        
        <div class="table-container">
            <table id="buildingTable">
                <thead>
                    <tr>
                        <th>🆔 Building ID</th>
                        <th>🏗️ Building Name</th>
                        <th>📍 Address</th>
                        <th>🏬 Floors</th>
                        <th>🚪 Flats</th>
                        <th>📅 Created Date</th>
                        <?php if ($_SESSION['user_role'] == 'admin'): ?>
                        <th>⚙️ Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    mysqli_data_seek($result, 0); // Reset result pointer
                    while ($row = mysqli_fetch_assoc($result)): 
                    ?>
                    <tr>
                        <td><strong>#<?php echo htmlspecialchars($row['building_id']); ?></strong></td>
                        <td><strong><?php echo htmlspecialchars($row['building_name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['building_address']); ?></td>
                        <td><?php echo htmlspecialchars($row['total_floors']); ?></td>
                        <td><?php echo htmlspecialchars($row['total_flats']); ?></td>
                        <td><?php echo date('d M Y, H:i', strtotime($row['created_at'])); ?></td>
                        <?php if ($_SESSION['user_role'] == 'admin'): ?>
                        <td>
                            <a href="edit_building.php?id=<?php echo $row['building_id']; ?>" 
                               class="action-btn action-btn-edit" 
                               title="Edit Building">✏️ Edit</a>
                            <a href="delete_building.php?id=<?php echo $row['building_id']; ?>" 
                               class="action-btn action-btn-delete" 
                               title="Delete Building">🗑️ Delete</a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <div style="margin-top: 20px; padding: 15px; background: var(--very-light-orange); border-radius: 12px; text-align: center;">
            <strong>📊 Total Buildings: <?php echo mysqli_num_rows($result); ?></strong>
        </div>
        
        <?php else: ?>
            <div class="no-data">
                💭 No buildings found in the system.
                <?php if ($_SESSION['user_role'] == 'admin'): ?>
                <div style="margin-top: 20px;">
                    <a href="add_building.php" class="btn-primary" style="text-decoration: none; display: inline-block;">➕ Add Your First Building</a>
                </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="../assets/js/script.js"></script>
</body>
</html>
