<?php
require_once "../auth.php"; requireStudent(); require_once "../config/database.php";
$id=(int)($_GET['id']??0);$uid=$_SESSION['user_id'];$error="";
$stmt=$conn->prepare("SELECT * FROM dtr_records WHERE id=? AND user_id=?");$stmt->bind_param("ii",$id,$uid);$stmt->execute();$row=$stmt->get_result()->fetch_assoc();
if(!$row){die("DTR record not found.");}
if($_SERVER['REQUEST_METHOD']==='POST'){
    $date=$_POST['record_date'];$in=$_POST['time_in'];$out=$_POST['time_out'];$break=(float)$_POST['break_hours'];$remarks=trim($_POST['remarks']);
    $hours=(strtotime($out)-strtotime($in))/3600-$break;
    if($hours<0){$error="Time out must be later than time in.";}else{
        $stmt=$conn->prepare("UPDATE dtr_records SET record_date=?,time_in=?,time_out=?,break_hours=?,total_hours=?,remarks=? WHERE id=? AND user_id=?");
        $stmt->bind_param("sssddsii",$date,$in,$out,$break,$hours,$remarks,$id,$uid);
        if($stmt->execute()){header("Location: dtr.php");exit;}else{$error="Unable to update.";}
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edit DTR</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body><div class="layout"><?php include "sidebar.php"; ?><main class="main-content"><header class="topbar"><h1>Edit DTR</h1></header><section class="content-card"><?php if($error):?><div class="alert error"><?=htmlspecialchars($error)?></div><?php endif;?>
<form method="POST"><div class="form-row"><div class="form-group"><label>Date</label><input type="date" name="record_date" value="<?=htmlspecialchars($row['record_date'])?>" required></div><div class="form-group"><label>Break Hours</label><input type="number" name="break_hours" step="0.25" value="<?=htmlspecialchars($row['break_hours'])?>"></div></div>
<div class="form-row"><div class="form-group"><label>Time In</label><input type="time" name="time_in" value="<?=htmlspecialchars($row['time_in'])?>" required></div><div class="form-group"><label>Time Out</label><input type="time" name="time_out" value="<?=htmlspecialchars($row['time_out'])?>" required></div></div>
<div class="form-group"><label>Remarks</label><textarea name="remarks"><?=htmlspecialchars($row['remarks'])?></textarea></div><button class="btn btn-primary">Update DTR</button> <a class="btn" href="dtr.php">Cancel</a></form></section></main></div></body></html>