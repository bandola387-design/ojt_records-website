<?php
require_once "../auth.php"; requireStudent(); require_once "../config/database.php";
$id=(int)($_GET['id']??0);$uid=$_SESSION['user_id'];
$stmt=$conn->prepare("DELETE FROM dtr_records WHERE id=? AND user_id=?");$stmt->bind_param("ii",$id,$uid);$stmt->execute();
header("Location: dtr.php");exit;
?>