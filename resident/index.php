
<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'resident') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get flat_id for this resident
$flat_result = mysqli_query($conn, "SELECT r.flat_id, f.flat_number, b.building_name 
                                     FROM residents r 
                                     LEFT JOIN flats f ON r.flat_id = f.flat_id 
                                     LEFT JOIN buildings b ON f.building_id = b.building_id 
                                     WHERE r.user_id = $user_id LIMIT 1");
$flat_row = mysqli_fetch_assoc($flat_result);

$flat_assigned = false;
$flat_id = null;
$flat_info = '';

if ($flat_row && $flat_row['flat_id']) {
    $flat_assigned = true;
    $flat_id = $flat_row['flat_id'];
    $flat_info = $flat_row['flat_number'] . ' - ' . $flat_row['building_name'];
}

// Initialize statistics
$pending_visitors = 0;
$approved_visitors = 0;
$regular_visitors = 0;
$maintenance_due = 0;

// Get statistics only if flat is assigned
if ($flat_assigned) {
    $pending_visitors = mysqli_fetch_assoc(mysqli_query($conn, 
        "SELECT COUNT(*) as count FROM visitors WHERE flat_id=$flat_id AND status='pending'"))['count'];
    
    $approved_visitors = mysqli_fetch_assoc(mysqli_query($conn, 
        "SELECT COUNT(*) as count FROM visitors WHERE flat_id=$flat_id AND status='approved'"))['count'];
    
    $regular_visitors = mysqli_fetch_assoc(mysqli_query($conn, 
        "SELECT COUNT(*) as count FROM regular_visitors WHERE flat_id=$flat_id"))['count'];
    
    $maintenance_due = mysqli_fetch_assoc(mysqli_query($conn, 
        "SELECT COUNT(*) as count FROM maintenance_details WHERE flat_id=$flat_id AND status='due'"))['count'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🏠 Resident Dashboard - SSS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="header">
            <h1>🏠 Resident Dashboard</h1>
            <div class="user-info">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>
                <?php if ($flat_assigned): ?>
                    <span style="color: var(--primary); font-weight: 700;"> • <?php echo htmlspecialchars($flat_info); ?></span>
                <?php endif; ?>
                </span>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>

        <?php if (!$flat_assigned): ?>
            <!-- No Flat Assigned Message -->
            <div class="content-box" style="text-align: center; padding: 60px 40px;">
                <div style="font-size: 80px; margin-bottom: 20px;">🏘️</div>
                <h2 style="color: var(--primary); margin-bottom: 20px; border: none; padding: 0;">No Flat Assigned Yet</h2>
                <p style="font-size: 18px; color: var(--gray-600); margin-bottom: 30px; line-height: 1.8;">
                    Your account has been created successfully, but you haven't been assigned a flat yet.<br>
                    Please contact the <strong style="color: var(--primary);">Administrator</strong> or <strong style="color: var(--secondary);">Supervisor</strong> to get a flat assigned to your account.
                </p>
                
                <div style="background: linear-gradient(135deg, rgba(255, 107, 53, 0.08), rgba(255, 182, 39, 0.08)); padding: 30px; border-radius: 20px; margin-top: 30px; border: 2px solid rgba(255, 107, 53, 0.2);">
                    <h3 style="color: var(--gray-700); margin-bottom: 15px; font-size: 18px;">📞 What to do next?</h3>
                    <ul style="text-align: left; display: inline-block; color: var(--gray-600); font-size: 16px; line-height: 2;">
                        <li>Contact the society administrator</li>
                        <li>Provide your flat details (Building & Flat Number)</li>
                        <li>Wait for flat assignment confirmation</li>
                        <li>Once assigned, you'll have full access to all features</li>
                    </ul>
                </div>

                <div style="margin-top: 30px;">
                    <p style="font-size: 14px; color: var(--gray-500);">User ID: <strong><?php echo $user_id; ?></strong></p>
                </div>
            </div>
        <?php else: ?>
            <!-- Normal Dashboard with Flat Assigned -->
            <div class="dashboard-cards">
                <div class="card">
                    <h3>Pending Approvals</h3>
                    <p><?php echo $pending_visitors; ?></p>
                </div>
                <div class="card">
                    <h3>Approved Visitors</h3>
                    <p><?php echo $approved_visitors; ?></p>
                </div>
                <div class="card">
                    <h3>Regular Visitors</h3>
                    <p><?php echo $regular_visitors; ?></p>
                </div>
                <div class="card">
                    <h3>Maintenance Due</h3>
                    <p><?php echo $maintenance_due; ?></p>
                </div>
            </div>

            <div class="content-box">
                <h2>⚡ Quick Actions</h2>
                <div class="navigation-menu">
                    <a href="pending_approvals.php" class="nav-link">📋 Pending Approvals (<?php echo $pending_visitors; ?>)</a>
                    <a href="view_regular_visitors.php" class="nav-link">👥 View Regular Visitors</a>
                    <a href="view_maintenance.php" class="nav-link">💰 View Maintenance</a>
                    <a href="visitor_history.php" class="nav-link">📜 Visitor History</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <script src="../assets/js/script.js"></script>
</body>
</html>
