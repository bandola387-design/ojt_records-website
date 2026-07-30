<?php
require_once "../auth.php";requireAdmin();require_once "../config/database.php";
$students=$conn->query("SELECT COUNT(*) total FROM users WHERE role='student'")->fetch_assoc()['total'];
$docs=$conn->query("SELECT COUNT(*) total FROM documents")->fetch_assoc()['total'];
$journals=$conn->query("SELECT COUNT(*) total FROM journals")->fetch_assoc()['total'];
$hours=$conn->query("SELECT COALESCE(SUM(total_hours),0) total FROM dtr_records")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="layout">
    <?php include "sidebar.php"; ?>
    <main class="main-content">
        <header class="topbar">
            <div>
                <h1>Admin Dashboard</h1>
                <p class="muted">Manage OJT student records</p>
            </div>
        </header>

        <div class="cards">
            <div class="stat-card"><span>👥 Students</span><strong><?= $students ?></strong></div>
            <div class="stat-card"><span>⏱️ Total Hours</span><strong><?= number_format($hours, 2) ?></strong></div>
            <div class="stat-card"><span>📓 Journals</span><strong><?= $journals ?></strong></div>
            <div class="stat-card"><span>📁 Documents</span><strong><?= $docs ?></strong></div>
        </div>

        <section class="content-card">
            <h2>Quick Actions</h2>
            <p>Use the student management tools to review records, documents, journals, and evaluations.</p>
            <a class="btn btn-primary" href="students.php">Manage Student Records</a>
        </section>
    </main>
</div>
</body>
</html>