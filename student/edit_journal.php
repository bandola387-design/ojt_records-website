<?php
require_once "../auth.php";requireStudent();require_once "../config/database.php";
$id=(int)($_GET['id']??0);$uid=$_SESSION['user_id'];$error="";
$stmt=$conn->prepare("SELECT * FROM journals WHERE id=? AND user_id=?");$stmt->bind_param("ii",$id,$uid);$stmt->execute();$row=$stmt->get_result()->fetch_assoc();if(!$row)die("Journal not found.");
if($_SERVER['REQUEST_METHOD']==='POST'){
    $date=$_POST['journal_date'];$type=$_POST['journal_type'];$title=trim($_POST['title']);$activities=trim($_POST['activities']);$skills=trim($_POST['skills_learned']);$challenges=trim($_POST['challenges']);$reflection=trim($_POST['reflection']);
    $stmt=$conn->prepare("UPDATE journals SET journal_date=?,journal_type=?,title=?,activities=?,skills_learned=?,challenges=?,reflection=? WHERE id=? AND user_id=?");$stmt->bind_param("sssssssii",$date,$type,$title,$activities,$skills,$challenges,$reflection,$id,$uid);
    if($stmt->execute()){header("Location: journal.php");exit;}else{$error="Unable to update journal.";}
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edit Journal</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body><div class="layout"><?php include "sidebar.php"; ?><main class="main-content"><header class="topbar"><h1>Edit Journal</h1></header><section class="content-card"><?php if($error):?><div class="alert error"><?=htmlspecialchars($error)?></div><?php endif;?><form method="POST">
<div class="form-row"><div class="form-group"><label>Date</label><input type="date" name="journal_date" value="<?=htmlspecialchars($row['journal_date'])?>" required></div><div class="form-group"><label>Type</label><select name="journal_type"><option <?=($row['journal_type']=='Daily'?'selected':'')?>>Daily</option><option <?=($row['journal_type']=='Weekly'?'selected':'')?>>Weekly</option></select></div></div>
<div class="form-group"><label>Title</label><input name="title" value="<?=htmlspecialchars($row['title'])?>" required></div><div class="form-group"><label>Activities</label><textarea name="activities" required><?=htmlspecialchars($row['activities'])?></textarea></div><div class="form-group"><label>Skills Learned</label><textarea name="skills_learned"><?=htmlspecialchars($row['skills_learned'])?></textarea></div><div class="form-group"><label>Challenges</label><textarea name="challenges"><?=htmlspecialchars($row['challenges'])?></textarea></div><div class="form-group"><label>Reflection</label><textarea name="reflection"><?=htmlspecialchars($row['reflection'])?></textarea></div>
<button class="btn btn-primary">Update Journal</button> <a class="btn" href="journal.php">Cancel</a></form></section></main></div></body></html>