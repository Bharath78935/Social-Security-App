
<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'resident') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch flat_id for the logged-in resident
$flat_query = mysqli_query($conn, "SELECT flat_id FROM residents WHERE user_id = $user_id LIMIT 1");
$flat_data = mysqli_fetch_assoc($flat_query);

if (!$flat_data || empty($flat_data['flat_id'])) {
    die("<h3>Error: No flat assigned to your account. Please contact your supervisor.</h3>");
}

$flat_id = intval($flat_data['flat_id']);

// Get regular visitors with latest check-in info
$query = "
SELECT 
    rv.*,
    (
        SELECT e.entry_time 
        FROM regular_visitor_entries e 
        WHERE e.regular_visitor_id = rv.regular_visitor_id 
          AND e.entry_type = 'checkin'
        ORDER BY e.entry_time DESC 
        LIMIT 1
    ) AS last_checkin,
    (
        SELECT e.entry_time 
        FROM regular_visitor_entries e 
        WHERE e.regular_visitor_id = rv.regular_visitor_id 
          AND e.entry_type = 'checkout'
        ORDER BY e.entry_time DESC 
        LIMIT 1
    ) AS last_checkout
FROM regular_visitors rv
WHERE rv.flat_id = $flat_id
ORDER BY rv.visitor_name;
";

$result = mysqli_query($conn, $query);
if (!$result) {
    die("<h3>Database query failed: " . mysqli_error($conn) . "</h3><pre>$query</pre>");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Regular Visitors - SSS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="header">
            <h1>Regular Visitors & Vendors</h1>
            <div class="user-info">
                <a href="index.php" class="logout-btn">Back to Dashboard</a>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>

        <div class="content-box">
            <h2>Your Regular Visitors (House Help, Vendors)</h2>

            <?php if (mysqli_num_rows($result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Type</th>
                            <th>Security Code</th>
                            <th>Last Check-in</th>
                            <th>Last Check-out</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($visitor = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $visitor['visitor_name']; ?></td>
                            <td><?php echo $visitor['visitor_phone']; ?></td>
                            <td><?php echo ucfirst(str_replace('_', ' ', $visitor['visitor_type'])); ?></td>
                            <td><strong><?php echo $visitor['security_code']; ?></strong></td>
                            <td>
                                <?php 
                                echo $visitor['last_checkin'] ? 
                                     date('d-M-Y h:i A', strtotime($visitor['last_checkin'])) : 
                                     'No check-ins yet';
                                ?>
                            </td>
                            <td>
                                <?php 
                                echo $visitor['last_checkout'] ? 
                                     date('d-M-Y h:i A', strtotime($visitor['last_checkout'])) : 
                                     'Not checked out';
                                ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No regular visitors registered for your flat.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>