<?php
session_start();
require_once 'config/database.php';

// If already logged in, redirect to appropriate dashboard
if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['user_role'];
    header("Location: $role/index.php");
    exit();
}

$error = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']); // Using MD5 for simplicity

    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        // Set session variables
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_role'] = $user['user_role'];
        $_SESSION['flat_id'] = $user['flat_id'];

        // Redirect based on role
        header("Location: " . $user['user_role'] . "/index.php");
        exit();
    } else {
        $error = 'Invalid username or password';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SSS - Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" type="image/x-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🏢</text></svg>">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h1>🏢 Society Security Solution</h1>
            <h2>Welcome Back</h2>

            <?php if ($error): ?>
                <div class="error-message">❌ <?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if (isset($_GET['timeout']) && $_GET['timeout'] == 1): ?>
                <div class="warning-message">⚠️ Your session has expired. Please login again.</div>
            <?php endif; ?>
            
            <?php if (isset($_GET['error']) && $_GET['error'] == 'unauthorized'): ?>
                <div class="error-message">❌ Unauthorized access. Please login with proper credentials.</div>
            <?php endif; ?>

            <form method="POST" action="" id="loginForm" onsubmit="return validateLoginForm()">
                <div class="form-group">
                    <label for="username">👤 Username</label>
                    <input type="text" id="username" name="username" required 
                           placeholder="Enter your username" autocomplete="username"
                           pattern="[a-zA-Z0-9_]{3,20}" 
                           title="Username must be 3-20 characters (letters, numbers, underscore only)">
                </div>

                <div class="form-group">
                    <label for="password">🔒 Password</label>
                    <input type="password" id="password" name="password" required 
                           placeholder="Enter your password" autocomplete="current-password"
                           minlength="6">
                </div>

                <button type="submit" class="btn-login">🚀 Login</button>
            </form>
            
            <div class="btn-group" style="margin-top: 20px;">
                <a href="add_user.php" class="btn-success">➕ Add New User</a>
                <a href="regular_visitor_entry.php" class="btn-info">👥 Visitor Entry</a>
            </div>

            <div class="login-info" style="margin-top: 30px; padding: 25px; background: linear-gradient(135deg, rgba(255, 107, 53, 0.08), rgba(255, 182, 39, 0.08)); border-radius: 16px; border: 2px solid rgba(255, 107, 53, 0.2); box-shadow: 0 4px 15px rgba(255, 107, 53, 0.1);">
                <p style="font-weight: 700; font-size: 15px; color: var(--primary); margin-bottom: 15px; text-transform: uppercase; letter-spacing: 1px;">🔐 Test Login Credentials</p>
                
                <div style="background: white; padding: 15px; border-radius: 12px; margin-bottom: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    <p style="font-weight: 700; color: #FF6B35; margin-bottom: 8px; font-size: 14px;">👨‍💼 Administrator</p>
                    <p style="margin: 4px 0; font-size: 13px; color: #374151;"><strong>Username:</strong> <code style="background: #FFF7ED; padding: 4px 10px; border-radius: 6px; color: #E85A2A; font-weight: 600;">admin</code></p>
                    <p style="margin: 4px 0; font-size: 13px; color: #374151;"><strong>Password:</strong> <code style="background: #FFF7ED; padding: 4px 10px; border-radius: 6px; color: #E85A2A; font-weight: 600;">admin123</code></p>
                </div>

                <div style="background: white; padding: 15px; border-radius: 12px; margin-bottom: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    <p style="font-weight: 700; color: #FFB627; margin-bottom: 8px; font-size: 14px;">👮 Supervisor</p>
                    <p style="margin: 4px 0; font-size: 13px; color: #374151;"><strong>Username:</strong> <code style="background: #FFF7ED; padding: 4px 10px; border-radius: 6px; color: #E85A2A; font-weight: 600;">supervisor</code></p>
                    <p style="margin: 4px 0; font-size: 13px; color: #374151;"><strong>Password:</strong> <code style="background: #FFF7ED; padding: 4px 10px; border-radius: 6px; color: #E85A2A; font-weight: 600;">super123</code></p>
                </div>

                <div style="background: white; padding: 15px; border-radius: 12px; margin-bottom: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    <p style="font-weight: 700; color: #10B981; margin-bottom: 8px; font-size: 14px;">🏠 Resident 1 - John Doe (Flat A101)</p>
                    <p style="margin: 4px 0; font-size: 13px; color: #374151;"><strong>Username:</strong> <code style="background: #FFF7ED; padding: 4px 10px; border-radius: 6px; color: #E85A2A; font-weight: 600;">johndoe</code></p>
                    <p style="margin: 4px 0; font-size: 13px; color: #374151;"><strong>Password:</strong> <code style="background: #FFF7ED; padding: 4px 10px; border-radius: 6px; color: #E85A2A; font-weight: 600;">john123</code></p>
                </div>

                <div style="background: white; padding: 15px; border-radius: 12px; margin-bottom: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    <p style="font-weight: 700; color: #10B981; margin-bottom: 8px; font-size: 14px;">🏠 Resident 2 - Sarah Smith (Flat A201)</p>
                    <p style="margin: 4px 0; font-size: 13px; color: #374151;"><strong>Username:</strong> <code style="background: #FFF7ED; padding: 4px 10px; border-radius: 6px; color: #E85A2A; font-weight: 600;">sarahsmith</code></p>
                    <p style="margin: 4px 0; font-size: 13px; color: #374151;"><strong>Password:</strong> <code style="background: #FFF7ED; padding: 4px 10px; border-radius: 6px; color: #E85A2A; font-weight: 600;">sarah123</code></p>
                </div>

                <div style="background: white; padding: 15px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    <p style="font-weight: 700; color: #10B981; margin-bottom: 8px; font-size: 14px;">🏠 Resident 3 - Mike Johnson (Flat B101)</p>
                    <p style="margin: 4px 0; font-size: 13px; color: #374151;"><strong>Username:</strong> <code style="background: #FFF7ED; padding: 4px 10px; border-radius: 6px; color: #E85A2A; font-weight: 600;">mikejohnson</code></p>
                    <p style="margin: 4px 0; font-size: 13px; color: #374151;"><strong>Password:</strong> <code style="background: #FFF7ED; padding: 4px 10px; border-radius: 6px; color: #E85A2A; font-weight: 600;">mike123</code></p>
                </div>

                <p style="margin-top: 15px; font-size: 12px; color: #6B7280; text-align: center; font-style: italic;">💡 Copy and paste credentials to test the system</p>
            </div>
        </div>
    </div>
    
    <script src="assets/js/script.js"></script>
    <script>
        function validateLoginForm() {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value;
            
            if (username.length < 3) {
                showToast('Username must be at least 3 characters long', 'error');
                return false;
            }
            
            if (password.length < 6) {
                showToast('Password must be at least 6 characters long', 'error');
                return false;
            }
            
            return true;
        }
        
        // Show success message if redirected with success parameter
        <?php if (isset($_GET['registered']) && $_GET['registered'] == 1): ?>
        showToast('Registration successful! Please login with your credentials.', 'success');
        <?php endif; ?>
    </script>
</body>
</html>
