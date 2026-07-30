<?php
require_once "../auth.php"; requireStudent(); require_once "../config/database.php";
$id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?"); $stmt->bind_param("i",$id); $stmt->execute(); $user=$stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>My Profile</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body><div class="layout"><?php include "sidebar.php"; ?><main class="main-content"><header class="topbar"><h1>My Profile</h1><a class="btn btn-primary" href="edit_profile.php">Edit Profile</a></header>
<section class="content-card"><div class="info-grid">
<div><strong>Student ID</strong><p><?= htmlspecialchars($user['student_id']) ?></p></div>
<div><strong>Full Name</strong><p><?= htmlspecialchars($user['full_name']) ?></p></div>
<div><strong>Email</strong><p><?= htmlspecialchars($user['email']) ?></p></div>
<div><strong>Course</strong><p><?= htmlspecialchars($user['course']) ?></p></div>
<div><strong>Year Level</strong><p><?= htmlspecialchars($user['year_level']) ?></p></div>
<div><strong>Contact</strong><p><?= htmlspecialchars($user['contact_number']) ?></p></div>
<div><strong>Company</strong><p><?= htmlspecialchars($user['company_name'] ?: 'Not assigned') ?></p></div>
<div><strong>Supervisor</strong><p><?= htmlspecialchars($user['supervisor_name'] ?: 'Not assigned') ?></p></div>
<div><strong>Required OJT Hours</strong><p><?= number_format($user['required_hours'],2) ?></p></div>
</div></section></main></div></body></html>