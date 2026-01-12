<?php
session_start();
require_once '../config/database.php';

// Check authorization
check_authorization('admin');

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Validate and sanitize inputs
        $building_name = sanitize_input($_POST['building_name'] ?? '', $conn);
        $building_address = sanitize_input($_POST['building_address'] ?? '', $conn);
        $total_floors = sanitize_int($_POST['total_floors'] ?? 0);
        $total_flats = sanitize_int($_POST['total_flats'] ?? 0);
        
        // Validation
        if (empty($building_name)) {
            throw new Exception('Building name is required');
        }
        
        if (strlen($building_name) < 3 || strlen($building_name) > 100) {
            throw new Exception('Building name must be between 3 and 100 characters');
        }
        
        if (empty($building_address)) {
            throw new Exception('Building address is required');
        }
        
        if ($total_floors < 1 || $total_floors > 100) {
            throw new Exception('Total floors must be between 1 and 100');
        }
        
        if ($total_flats < 1 || $total_flats > 1000) {
            throw new Exception('Total flats must be between 1 and 1000');
        }
        
        // Check for duplicate building name
        $check_query = "SELECT building_id FROM buildings WHERE building_name = ?";
        $stmt = execute_query($conn, $check_query, [$building_name], "s");
        
        if ($stmt) {
            $result = mysqli_stmt_get_result($stmt);
            if (mysqli_num_rows($result) > 0) {
                throw new Exception('A building with this name already exists');
            }
        }
        
        // Insert using prepared statement
        $insert_query = "INSERT INTO buildings (building_name, building_address, total_floors, total_flats, created_at) 
                        VALUES (?, ?, ?, ?, NOW())";
        
        $stmt = execute_query($conn, $insert_query, [$building_name, $building_address, $total_floors, $total_flats], "ssii");
        
        if ($stmt) {
            $success = '✅ Building added successfully!';
            log_activity($conn, $_SESSION['user_id'], 'add_building', "Added building: $building_name");
            
            // Clear form data
            $_POST = array();
        } else {
            throw new Exception('Failed to add building');
        }
        
    } catch (Exception $e) {
        $error = '❌ ' . $e->getMessage();
        error_log("Add Building Error: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🏗️ Add Building - SSS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="header">
            <h1>🏗️ Add New Building</h1>
            <div class="user-info">
                <span>Admin: <?php echo htmlspecialchars($_SESSION['username']); ?></span>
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

            <h2>🏢 Building Information</h2>
            
            <div class="navigation-menu" style="margin-bottom: 30px;">
                <a href="view_buildings.php" class="nav-link">📊 View All Buildings</a>
                <a href="add_flat.php" class="nav-link">➕ Add Flat</a>
            </div>
            
            <form method="POST" action="" id="buildingForm" onsubmit="return validateBuildingForm()">
                <div class="form-group">
                    <label for="building_name">🏗️ Building Name *</label>
                    <input type="text" id="building_name" name="building_name" 
                           placeholder="e.g., Tower A, Block 1" 
                           minlength="3" maxlength="100" 
                           value="<?php echo htmlspecialchars($_POST['building_name'] ?? ''); ?>" 
                           required>
                    <small style="color: var(--text-light); font-size: 12px;">Enter a unique building name (3-100 characters)</small>
                </div>

                <div class="form-group">
                    <label for="building_address">📍 Building Address *</label>
                    <textarea id="building_address" name="building_address" 
                              rows="4" 
                              placeholder="Enter complete address with landmarks" 
                              required><?php echo htmlspecialchars($_POST['building_address'] ?? ''); ?></textarea>
                    <small style="color: var(--text-light); font-size: 12px;">Include street, area, and nearby landmarks</small>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label for="total_floors">🏬 Total Floors *</label>
                        <input type="number" id="total_floors" name="total_floors" 
                               min="1" max="100" 
                               placeholder="e.g., 5" 
                               value="<?php echo htmlspecialchars($_POST['total_floors'] ?? ''); ?>" 
                               required>
                        <small style="color: var(--text-light); font-size: 12px;">Range: 1-100</small>
                    </div>

                    <div class="form-group">
                        <label for="total_flats">🚪 Total Flats *</label>
                        <input type="number" id="total_flats" name="total_flats" 
                               min="1" max="1000" 
                               placeholder="e.g., 20" 
                               value="<?php echo htmlspecialchars($_POST['total_flats'] ?? ''); ?>" 
                               required>
                        <small style="color: var(--text-light); font-size: 12px;">Range: 1-1000</small>
                    </div>
                </div>

                <div class="btn-group" style="margin-top: 30px;">
                    <button type="submit" class="btn-primary">✅ Add Building</button>
                    <button type="reset" class="btn-warning" onclick="return confirm('Are you sure you want to reset the form?')">🔄 Reset</button>
                    <a href="view_buildings.php" class="btn-info" style="text-decoration: none; display: inline-block;">👁️ View Buildings</a>
                </div>
            </form>
        </div>
    </div>
    
    <script src="../assets/js/script.js"></script>
    <script>
        function validateBuildingForm() {
            const buildingName = document.getElementById('building_name').value.trim();
            const address = document.getElementById('building_address').value.trim();
            const floors = parseInt(document.getElementById('total_floors').value);
            const flats = parseInt(document.getElementById('total_flats').value);
            
            if (buildingName.length < 3) {
                showToast('Building name must be at least 3 characters', 'error');
                return false;
            }
            
            if (address.length < 10) {
                showToast('Please enter a complete address', 'error');
                return false;
            }
            
            if (floors < 1 || floors > 100) {
                showToast('Total floors must be between 1 and 100', 'error');
                return false;
            }
            
            if (flats < 1 || flats > 1000) {
                showToast('Total flats must be between 1 and 1000', 'error');
                return false;
            }
            
            return true;
        }
        
        <?php if ($success): ?>
        setTimeout(function() {
            document.getElementById('buildingForm').reset();
        }, 100);
        <?php endif; ?>
    </script>
</body>
</html>
