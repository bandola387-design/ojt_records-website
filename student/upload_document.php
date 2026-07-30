<?php
require_once "../auth.php";requireStudent();require_once "../config/database.php";$error="";
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!isset($_FILES['document'])||$_FILES['document']['error']!==UPLOAD_ERR_OK){$error="Please select a valid file.";}else{
        $file=$_FILES['document'];$original=basename($file['name']);$ext=strtolower(pathinfo($original,PATHINFO_EXTENSION));$allowed=['pdf','doc','docx','jpg','jpeg','png'];$max=5*1024*1024;
        if(!in_array($ext,$allowed))$error="Allowed files: PDF, DOC, DOCX, JPG, JPEG, PNG.";
        elseif($file['size']>$max)$error="Maximum file size is 5 MB.";
        else{
            $new=uniqid('ojt_',true).'.'.$ext;$dir=__DIR__.'/../uploads/';if(!is_dir($dir))mkdir($dir,0775,true);
            $path=$dir.$new;
            if(move_uploaded_file($file['tmp_name'],$path)){
                $dbpath='uploads/'.$new;$stmt=$conn->prepare("INSERT INTO documents(user_id,document_name,original_name,file_path,file_type,file_size) VALUES(?,?,?,?,?,?)");$uid=$_SESSION['user_id'];$stmt->bind_param("issssi",$uid,$new,$original,$dbpath,$file['type'],$file['size']);
                if($stmt->execute()){header("Location: documents.php");exit;}else{unlink($path);$error="Unable to save document.";}
            }else{$error="Upload failed.";}
        }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Upload Document</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body><div class="layout"><?php include "sidebar.php"; ?><main class="main-content"><header class="topbar"><h1>Upload OJT Document</h1></header><section class="content-card"><?php if($error):?><div class="alert error"><?=htmlspecialchars($error)?></div><?php endif;?><form method="POST" enctype="multipart/form-data"><div class="form-group"><label>Select File</label><input type="file" name="document" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required></div><p class="muted">Maximum file size: 5 MB.</p><button class="btn btn-primary">Upload</button> <a class="btn" href="documents.php">Cancel</a></form></section></main></div></body></html>