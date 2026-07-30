<?php
require_once "../auth.php"; requireStudent(); require_once "../config/database.php";
$id=$_SESSION['user_id']; $error=""; $success="";
if($_SERVER['REQUEST_METHOD']==='POST'){
    $full_name=trim($_POST['full_name']??''); $course=trim($_POST['course']??''); $year_level=trim($_POST['year_level']??'');
    $contact=trim($_POST['contact_number']??''); $company=trim($_POST['company_name']??''); $supervisor=trim($_POST['supervisor_name']??'');
    if(!$full_name||!$course||!$year_level){$error="Please complete the required fields.";}else{
        $stmt=$conn->prepare("UPDATE users SET full_name=?,course=?,year_level=?,contact_number=?,company_name=?,supervisor_name=? WHERE id=?");
        $stmt->bind_param("ssssssi",$full_name,$course,$year_level,$contact,$company,$supervisor,$id);
        if($stmt->execute()){$success="Profile updated successfully.";$_SESSION['full_name']=$full_name;}else{$error="Unable to update profile.";}
    }
}
$stmt=$conn->prepare("SELECT * FROM users WHERE id=?");$stmt->bind_param("i",$id);$stmt->execute();$user=$stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edit Profile</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body><div class="layout"><?php include "sidebar.php"; ?><main class="main-content"><header class="topbar"><h1>Edit Profile</h1></header><section class="content-card">
<?php if($error):?><div class="alert error"><?=htmlspecialchars($error)?></div><?php endif;?><?php if($success):?><div class="alert success"><?=htmlspecialchars($success)?></div><?php endif;?>
<form method="POST"><div class="form-row"><div class="form-group"><label>Full Name</label><input name="full_name" value="<?=htmlspecialchars($user['full_name'])?>" required></div><div class="form-group"><label>Course</label><input name="course" value="<?=htmlspecialchars($user['course'])?>" required></div></div>
<div class="form-row"><div class="form-group"><label>Year Level</label><input name="year_level" value="<?=htmlspecialchars($user['year_level'])?>" required></div><div class="form-group"><label>Contact Number</label><input name="contact_number" value="<?=htmlspecialchars($user['contact_number'])?>"></div></div>
<div class="form-row"><div class="form-group"><label>Company Name</label><input name="company_name" value="<?=htmlspecialchars($user['company_name'])?>"></div><div class="form-group"><label>Supervisor Name</label><input name="supervisor_name" value="<?=htmlspecialchars($user['supervisor_name'])?>"></div></div>
<button class="btn btn-primary">Save Changes</button> <a class="btn" href="profile.php">Cancel</a></form></section></main></div></body></html>