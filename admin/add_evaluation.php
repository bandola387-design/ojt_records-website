<?php
require_once "../auth.php";
requireAdmin();
require_once "../config/database.php";

$uid = (int)($_GET['id'] ?? 0);
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $supervisor = trim($_POST['supervisor_name']);
    $date = $_POST['evaluation_date'];
    $attendance = (int)$_POST['attendance'];
    $punctuality = (int)$_POST['punctuality'];
    $work = (int)$_POST['work_quality'];
    $communication = (int)$_POST['communication'];
    $teamwork = (int)$_POST['teamwork'];
    $professionalism = (int)$_POST['professionalism'];
    $comments = trim($_POST['comments']);
    $overall = ($attendance + $punctuality + $work + $communication + $teamwork + $professionalism) / 6;

    $stmt = $conn->prepare("INSERT INTO evaluations(user_id,supervisor_name,attendance,punctuality,work_quality,communication,teamwork,professionalism,overall_rating,comments,evaluation_date) VALUES(?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("isiiiiiidss", $uid, $supervisor, $attendance, $punctuality, $work, $communication, $teamwork, $professionalism, $overall, $comments, $date);

    if ($stmt->execute()) {
        header("Location: student_evaluation.php?id=" . $uid);
        exit;
    } else {
        $error = "Unable to save evaluation.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Evaluation</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="layout">
    <?php include "sidebar.php"; ?>
    <main class="main-content">
        <header class="topbar">
            <div>
                <h1>Add Supervisor Evaluation</h1>
                <p class="muted">Record the student’s performance feedback in a clear, structured format.</p>
            </div>
        </header>

        <section class="content-card">
            <?php if ($error): ?>
                <div class="alert error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-section">
                    <h3>Basic Information</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Supervisor Name</label>
                            <input name="supervisor_name" required>
                        </div>
                        <div class="form-group">
                            <label>Date</label>
                            <input type="date" name="evaluation_date" value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3>Performance Ratings</h3>
                    <div class="rating-grid">
                        <?php foreach(['attendance'=>'Attendance','punctuality'=>'Punctuality','work_quality'=>'Work Quality','communication'=>'Communication','teamwork'=>'Teamwork','professionalism'=>'Professionalism'] as $name=>$label): ?>
                            <div class="form-group">
                                <label><?= $label ?></label>
                                <select name="<?= $name ?>">
                                    <?php for($i=1;$i<=5;$i++): ?>
                                        <option value="<?= $i ?>"><?= $i ?> - <?= ['','Poor','Fair','Good','Very Good','Excellent'][$i] ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="form-section">
                    <h3>Additional Comments</h3>
                    <div class="form-group">
                        <label>Comments</label>
                        <textarea name="comments" placeholder="Add remarks about the student's performance..."></textarea>
                        <p class="helper-text">Keep comments clear, professional, and specific.</p>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Save Evaluation</button>
                    <a class="btn btn-secondary" href="student_evaluation.php?id=<?= $uid ?>">Cancel</a>
                </div>
            </form>
        </section>
    </main>
</div>
</body>
</html>