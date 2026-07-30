<?php
require_once "../auth.php";
// Ensure only administrators can access this page
requireAdmin(); 
require_once "../config/database.php";

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name  = trim($_POST['full_name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $password   = $_POST['password'] ?? '';
    $company_id = intval($_POST['company_id'] ?? 0);

    if (empty($full_name) || empty($email) || empty($password)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        // 1. Check if email already exists
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $checkStmt->bind_param("s", $email);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows > 0) {
            $error = "An account with this email already exists.";
        } else {
            // 2. Hash the password securely
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $role = 'supervisor';

            // 3. Insert the new supervisor user record
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $full_name, $email, $hashedPassword, $role);

            if ($stmt->execute()) {
                $supervisor_id = $stmt->insert_id;

                // Optional: Assign supervisor to a company if company_id is selected
                if ($company_id > 0) {
                    $compStmt = $conn->prepare("UPDATE companies SET supervisor_id = ? WHERE id = ?");
                    $compStmt->bind_param("ii", $supervisor_id, $company_id);
                    $compStmt->execute();
                    $compStmt->close();
                }

                $message = "Supervisor account successfully created!";
            } else {
                $error = "Failed to create supervisor account. Please try again.";
            }
            $stmt->close();
        }
        $checkStmt->close();
    }
}

// Fetch companies for the dropdown selector
$companies = $conn->query("SELECT id, company_name FROM companies ORDER BY company_name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Supervisor - OJT System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="layout">
    <?php include "sidebar.php"; ?>
    <main class="main-content">
        <header class="topbar">
            <h1>Add New Supervisor</h1>
        </header>

        <section class="content-card">
            <?php if ($message): ?>
                <div class="alert success" style="background-color: #DEF7EC; color: #03543F; padding: 12px; border-radius: 8px; margin-bottom: 15px;">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert error" style="background-color: #FDE8E8; color: #9B1C1C; padding: 12px; border-radius: 8px; margin-bottom: 15px;">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="auth-form">
                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" required placeholder="e.g. John Doe">
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required placeholder="supervisor@company.com">
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="password">Temporary Password</label>
                    <input type="password" id="password" name="password" required placeholder="••••••••">
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="company_id">Assign Host Company (Optional)</label>
                    <select id="company_id" name="company_id" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #CBD5E0;">
                        <option value="0">-- Select Company --</option>
                        <?php while ($c = $companies->fetch_assoc()): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['company_name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Create Supervisor Account</button>
            </form>
        </section>
    </main>
</div>
</body>
</html>