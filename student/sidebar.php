<aside class="sidebar">
    <h2>OJT Records</h2>
    <p class="sidebar-user"><?= htmlspecialchars($_SESSION['full_name'] ?? '') ?></p>
    <nav>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="profile.php">👤 My Profile</a>
        <a href="dtr.php">📝 Daily Time Record</a>
        <a href="journal.php">📓 OJT Journal</a>
        <a href="documents.php">📁 Documents</a>
        <a href="evaluation.php">⭐ Evaluation</a>
        <a href="progress.php">📈 Progress</a>
        <a href="../logout.php">🚪 Logout</a>
    </nav>
</aside>