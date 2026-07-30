<?php
require_once "../auth.php";requireAdmin();require_once "../config/database.php";
$id=(int)($_GET['id']??0);$stmt=$conn->prepare("DELETE FROM users WHERE id=? AND role='student'");$stmt->bind_param("i",$id);$stmt->execute();header("Location: students.php");exit;
?>