<?php
require_once "../auth.php";requireStudent();require_once "../config/database.php";$error="";
if($_SERVER['REQUEST_METHOD']==='POST'){
    $date=$_POST['journal_date'];$type=$_POST['journal_type'];$title=trim($_POST['title']);$activities=trim($_POST['activities']);$skills=trim($_POST['skills_learned']);$challenges=trim($_POST['challenges']);$reflection=trim($_POST['reflection']);
    if(!$date||!$title||!$activities){$error="Date, title and activities are required.";}else{
        $stmt=$conn->prepare("INSERT INTO journals(user_id,journal_date,journal_type,title,activities,skills_learned,challenges,reflection) VALUES(?,?,?,?,?,?,?,?)");$uid=$_SESSION['user_id'];$stmt->bind_param("isssssss",$uid,$date,$type,$title,$activities,$skills,$challenges,$reflection);
        if($stmt->execute()){header("Location: journal.php");exit;}else{$error="Unable to save journal.";}
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Add Journal</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body><div class="layout"><?php include "sidebar.php"; ?><main class="main-content"><header class="topbar"><h1>Add OJT Journal</h1></header><section class="content-card"><?php if($error):?><div class="alert error"><?=htmlspecialchars($error)?></div><?php endif;?><form method="POST">
<div class="form-row"><div class="form-group"><label>Date</label><input type="date" name="journal_date" required></div><div class="form-group"><label>Type</label><select name="journal_type"><option>Daily</option><option>Weekly</option></select></div></div>
<div class="form-group"><label>Title</label><input name="title" required></div><div class="form-group"><label>Activities</label><textarea name="activities" required></textarea></div><div class="form-group"><label>Skills Learned</label><textarea name="skills_learned"></textarea></div><div class="form-group"><label>Challenges</label><textarea name="challenges"></textarea></div><div class="form-group"><label>Reflection</label><textarea name="reflection"></textarea></div>
<button class="btn btn-primary">Save Journal</button> <a class="btn" href="journal.php">Cancel</a></form></section></main></div></body></html>