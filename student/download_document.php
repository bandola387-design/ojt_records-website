<?php
require_once "../auth.php";requireStudent();require_once "../config/database.php";
$id=(int)($_GET['id']??0);$uid=$_SESSION['user_id'];$stmt=$conn->prepare("SELECT original_name,file_path FROM documents WHERE id=? AND user_id=?");$stmt->bind_param("ii",$id,$uid);$stmt->execute();$row=$stmt->get_result()->fetch_assoc();if(!$row)die("Document not found.");
$path=__DIR__.'/../'.$row['file_path'];if(!is_file($path))die("File not found.");
header('Content-Type: application/octet-stream');header('Content-Disposition: attachment; filename="'.basename($row['original_name']).'"');header('Content-Length: '.filesize($path));readfile($path);exit;
?>