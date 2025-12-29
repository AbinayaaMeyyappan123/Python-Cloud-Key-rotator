<?php
session_start();
require "db.php";

if(!isset($_SESSION['admin'])) { header("Location: admin_login.php"); exit; }

$res=$conn->query("SELECT * FROM access_log ORDER BY id DESC LIMIT 100");
?>
<!DOCTYPE html><html><head>
<title>Admin Logs</title><link rel="stylesheet" href="style.css"></head>
<body><div class="page">

<div class="navbar">
  <div class="nav-title">Cloud Key Rotator – Admin</div>
  <div class="nav-links"><a href="index.php">User Portal</a><a href="admin_logout.php">Logout</a></div>
</div>

<div class="card">
<div class="card-header">Access Log Records</div>
<table>
<tr><th>ID</th><th>User</th><th>Status</th><th>Key</th><th>Login</th><th>Logout</th></tr>
<?php while($r=$res->fetch_assoc()): ?>
<tr>
<td><?=$r["id"]?></td>
<td><?=$r["username"]?></td>
<td>
<?php if($r["status"]==="SUCCESS") echo "<span class='badge badge-success'>SUCCESS</span>";
elseif($r["status"]==="FAILED_INVALID") echo "<span class='badge badge-invalid'>FAILED_INVALID</span>";
else echo "<span class='badge badge-reused'>FAILED_REUSED</span>"; ?>
</td>
<td><?=$r["api_key"]?></td>
<td><?=$r["login_time"]?></td>
<td><?=$r["logout_time"]?:"-"?></td>
</tr>
<?php endwhile; ?>
</table>
</div></div></body></html>
