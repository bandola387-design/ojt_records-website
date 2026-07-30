<?php
require_once "config/database.php";
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student_id = trim($_POST['student_id'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $year_level = trim($_POST['year_level'] ?? '');
    $contact_number = trim($_POST['contact_number'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!$student_id || !$full_name || !$email || !$course || !$year_level || !$password) {
        $error = "Please complete all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ? OR student_id = ? LIMIT 1");
        $check->bind_param("ss", $email, $student_id);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {
            $error = "Email or Student ID is already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (student_id, full_name, email, password, role, course, year_level, contact_number) VALUES (?, ?, ?, ?, 'student', ?, ?, ?)");
            $stmt->bind_param("sssssss", $student_id, $full_name, $email, $hash, $course, $year_level, $contact_number);

            if ($stmt->execute()) {
                $success = "Registration successful. You can now log in.";
            } else {
                $error = "Registration failed.";
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - OJT Records</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-card wide">
        <h1>Student Registration</h1>
        <p class="muted">Create your OJT account</p>

        <?php if ($error): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Student ID *</label>
                    <input name="student_id" required>
                </div>
                <div class="form-group">
                    <label>Full Name *</label>
                    <input name="full_name" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Contact Number</label>
                    <input name="contact_number">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Course *</label>
                    <input name="course" required>
                </div>
                <div class="form-group">
                    <label>Year Level *</label>
                    <input name="year_level" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-group">
                    <label>Confirm Password *</label>
                    <input type="password" name="confirm_password" required>
                </div>
            </div>

            <button class="btn btn-primary full" type="submit">Create Account</button>
        </form>

        <p class="auth-link">Already registered? <a href="login.php">Login here</a></p>
    </div>
</body>
</html>