<?php
require_once "../auth.php";
requireStudent();
require_once "../config/database.php";

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT full_name, student_id, course, year_level, company_name, supervisor_name, required_hours FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

$stmt = $conn->prepare("SELECT COALESCE(SUM(total_hours),0) total_hours FROM dtr_records WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$total_hours = (float)$stmt->get_result()->fetch_assoc()['total_hours'];

$required = (float)$student['required_hours'];
$progress = $required > 0 ? min(100, ($total_hours / $required) * 100) : 0;
$remaining = max(0, $required - $total_hours);

$stmt = $conn->prepare("SELECT COUNT(*) total FROM journals WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$journal_count = $stmt->get_result()->fetch_assoc()['total'];

$stmt = $conn->prepare("SELECT COUNT(*) total FROM documents WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$document_count = $stmt->get_result()->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="layout">
    <?php include "sidebar.php"; ?>
    <main class="main-content">
        <header class="topbar">
            <div>
                <h1>Welcome, <?= htmlspecialchars($student['full_name']) ?>!</h1>
                <p class="muted">OJT Records Management Dashboard</p>
            </div>
        </header>

        <div class="cards">
            <div class="stat-card"><span>⏱️ Total OJT Hours</span><strong><?= number_format($total_hours, 2) ?></strong></div>
            <div class="stat-card"><span>🎯 Required Hours</span><strong><?= number_format($required, 2) ?></strong></div>
            <div class="stat-card"><span>📌 Remaining Hours</span><strong><?= number_format($remaining, 2) ?></strong></div>
            <div class="stat-card"><span>📈 Progress</span><strong><?= number_format($progress, 1) ?>%</strong></div>
        </div>

        <section class="content-card">
            <h2>OJT Progress</h2>
            <div class="progress"><div style="width: <?= $progress ?>%"></div></div>
            <p><?= number_format($total_hours, 2) ?> of <?= number_format($required, 2) ?> hours completed.</p>
        </section>

        <div class="cards">
            <div class="stat-card"><span>📓 Journal Entries</span><strong><?= $journal_count ?></strong></div>
            <div class="stat-card"><span>📁 Documents</span><strong><?= $document_count ?></strong></div>
            <div class="stat-card"><span>🏢 Company</span><strong class="small-text"><?= htmlspecialchars($student['company_name'] ?: 'Not assigned') ?></strong></div>
            <div class="stat-card"><span>👨‍💼 Supervisor</span><strong class="small-text"><?= htmlspecialchars($student['supervisor_name'] ?: 'Not assigned') ?></strong></div>
        </div>
    </main>
</div>
</body>
</html>