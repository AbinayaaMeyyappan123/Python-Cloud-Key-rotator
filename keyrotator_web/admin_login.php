<?php
session_start();
$ADMIN_USER="admin"; $ADMIN_PASS="admin123";
$msg="";

if(isset($_POST['login'])){
  if($_POST['username']===$ADMIN_USER && $_POST['password']===$ADMIN_PASS){
    $_SESSION['admin']=true;
    header("Location: admin.php"); exit;
  } else $msg="Invalid admin credentials";
}
?>
<!DOCTYPE html><html><head>
<title>Admin Login</title><link rel="stylesheet" href="style.css">
</head><body><div class="page">
<div class="navbar"><div class="nav-title">Cloud Key Rotator</div></div>
<div class="card" style="max-width:420px;margin:auto;">
<div class="card-header">Admin Login</div>

<?php if($msg): ?><div class="msg error"><?=$msg?></div><?php endif; ?>

<form method="post">
<label>Username</label><input type="text" name="username" required>
<label>Password</label><input type="password" name="password" required>
<input type="submit" name="login" value="Login">
</form>
</div></div></body></html>
