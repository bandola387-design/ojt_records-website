<?php
require_once "../auth.php";requireAdmin();require_once "../config/database.php";
$search=trim($_GET['search']??'');
if($search){
    $like="%".$search."%";$stmt=$conn->prepare("SELECT u.*,COALESCE((SELECT SUM(total_hours) FROM dtr_records d WHERE d.user_id=u.id),0) total_hours FROM users u WHERE u.role='student' AND (u.student_id LIKE ? OR u.full_name LIKE ? OR u.email LIKE ? OR u.course LIKE ? OR u.company_name LIKE ?) ORDER BY u.full_name");
    $stmt->bind_param("sssss",$like,$like,$like,$like,$like);$stmt->execute();$result=$stmt->get_result();
}else{$result=$conn->query("SELECT u.*,COALESCE((SELECT SUM(total_hours) FROM dtr_records d WHERE d.user_id=u.id),0) total_hours FROM users u WHERE u.role='student' ORDER BY u.full_name");}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Student Records</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body><div class="layout"><?php include "sidebar.php"; ?><main class="main-content"><header class="topbar"><h1>Student Records</h1></header><section class="content-card">
<form class="search-form" method="GET"><input name="search" placeholder="Search ID, name, course, company..." value="<?=htmlspecialchars($search)?>"><button class="btn btn-primary">🔍 Search</button><a class="btn" href="students.php">Clear</a></form><br>
<div class="table-container"><table><thead><tr><th>Student ID</th><th>Name</th><th>Course</th><th>Company</th><th>Hours</th><th>Action</th></tr></thead><tbody>
<?php while($s=$result->fetch_assoc()):?><tr><td><?=htmlspecialchars($s['student_id'])?></td><td><?=htmlspecialchars($s['full_name'])?></td><td><?=htmlspecialchars($s['course'])?></td><td><?=htmlspecialchars($s['company_name']?:'Not assigned')?></td><td><?=number_format($s['total_hours'],2)?></td><td><a class="btn btn-small" href="view_student.php?id=<?=$s['id']?>">View</a> <a class="btn btn-danger btn-small" onclick="return confirm('Delete this student and all related records?')" href="delete_student.php?id=<?=$s['id']?>">Delete</a></td></tr><?php endwhile;?>
</tbody></table></div></section></main></div></body></html>