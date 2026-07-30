<?php
require_once "../auth.php"; requireStudent(); require_once "../config/database.php";
$error="";
if($_SERVER['REQUEST_METHOD']==='POST'){
    $date=$_POST['record_date']??'';$in=$_POST['time_in']??'';$out=$_POST['time_out']??'';$break=(float)($_POST['break_hours']??0);$remarks=trim($_POST['remarks']??'');
    if(!$date||!$in||!$out){$error="Date, time in and time out are required.";}else{
        $start=strtotime($in);$end=strtotime($out);$hours=($end-$start)/3600-$break;
        if($hours<0){$error="Time out must be later than time in.";}else{
            $stmt=$conn->prepare("INSERT INTO dtr_records(user_id,record_date,time_in,time_out,break_hours,total_hours,remarks) VALUES(?,?,?,?,?,?,?)");
            $uid=$_SESSION['user_id'];$stmt->bind_param("isssdds",$uid,$date,$in,$out,$break,$hours,$remarks);
            if($stmt->execute()){header("Location: dtr.php");exit;}else{$error="Unable to save DTR.";}
        }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Add DTR</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body><div class="layout"><?php include "sidebar.php"; ?><main class="main-content"><header class="topbar"><h1>Add Daily Time Record</h1></header><section class="content-card"><?php if($error):?><div class="alert error"><?=htmlspecialchars($error)?></div><?php endif;?>
<form method="POST"><div class="form-row"><div class="form-group"><label>Date</label><input type="date" name="record_date" required></div><div class="form-group"><label>Break Hours</label><input type="number" name="break_hours" min="0" step="0.25" value="1"></div></div>
<div class="form-row"><div class="form-group"><label>Time In</label><input type="time" name="time_in" required></div><div class="form-group"><label>Time Out</label><input type="time" name="time_out" required></div></div>
<div class="form-group"><label>Remarks</label><textarea name="remarks"></textarea></div><button class="btn btn-primary">Save DTR</button> <a class="btn" href="dtr.php">Cancel</a></form></section></main></div></body></html>