<?php
require_once "../auth.php";requireStudent();require_once "../config/database.php";
$id=(int)($_GET['id']??0);$uid=$_SESSION['user_id'];$stmt=$conn->prepare("SELECT file_path FROM documents WHERE id=? AND user_id=?");$stmt->bind_param("ii",$id,$uid);$stmt->execute();$row=$stmt->get_result()->fetch_assoc();
if($row){$path=__DIR__.'/../'.$row['file_path'];if(is_file($path))unlink($path);$stmt=$conn->prepare("DELETE FROM documents WHERE id=? AND user_id=?");$stmt->bind_param("ii",$id,$uid);$stmt->execute();}
header("Location: documents.php");exit;
?>