<?php
// Initialize session with secure configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
session_start();

require_once "config/database.php";

// Redirect if already authenticated
if (isset($_SESSION['user_id'])) {
    $redirect = ($_SESSION['role'] === 'admin') ? "admin/dashboard.php" : "student/dashboard.php";
    header("Location: " . $redirect);
    exit;
}

$error = "";
$email = ""; // Preserve email input on error

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        // Secure prepared statement
        $stmt = $conn->prepare("SELECT id, student_id, full_name, email, password, role FROM users WHERE email = ? LIMIT 1");
        
        if ($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();

            // Verify password using modern hashing verification
            if ($user && password_verify($password, $user['password'])) {
                // Prevent session fixation attacks
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['student_id'] = $user['student_id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];

                // Role-based redirection
                $target_page = ($user['role'] === 'admin') ? "admin/dashboard.php" : "student/dashboard.php";
                header("Location: " . $target_page);
                exit;
            } else {
                $error = "Invalid email address or password.";
            }
        } else {
            $error = "A system error occurred. Please try again later.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">

    <main class="auth-container">
        <div class="auth-card">
            
            <!-- School Header & Logo -->
            <div class="brand-header">
                <h1 class="brand-title">Colegio De Santo Cristo De Burgos</h1>
                <p class="brand-subtitle"></p>
                <div class="divider"></div>
                <h2 class="portal-title">OJT Portal Login</h2>
            </div>

            <!-- Error Feedback -->
            <?php if (!empty($error)): ?>
                <div class="alert alert-error" role="alert">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" class="auth-form" autocomplete="off">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="<?= htmlspecialchars($email) ?>" 
                        placeholder="student email" 
                        required 
                        autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="********" 
                        required>
                </div>

                <button class="btn btn-primary full" type="submit">Sign In</button>
            </form>

            <!-- Footer Links -->
            <footer class="auth-footer">
                <p>Don't have an account? <a href="register.php">Register here</a></p>
            </footer>

        </div>
    </main>

</body>
</html>