<aside class="sidebar">
    <h2>OJT Admin</h2>
    <p class="sidebar-user"><?= htmlspecialchars($_SESSION['full_name'] ?? 'Administrator') ?></p>
    <nav>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="students.php">👥 Student Records</a>
        <a href="../logout.php">🚪 Logout</a>
    </nav>
</aside>