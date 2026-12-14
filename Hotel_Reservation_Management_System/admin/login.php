<?php
require_once '../config/database.php'; require_once '../includes/functions.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $stmt=$pdo->prepare("SELECT * FROM admins WHERE username=?"); $stmt->execute([trim($_POST['username']??'')]); $a=$stmt->fetch();
 if($a && password_verify($_POST['password']??'', $a['password'])){
  session_regenerate_id(true); $_SESSION['admin_id']=$a['admin_id']; $_SESSION['admin_username']=$a['username'];
  header('Location: dashboard.php'); exit;
 } else $error='Incorrect admin username or password.';
}
$page_title='Admin login'; $asset_prefix='../'; $home_link='../index.php'; include '../includes/header.php';
?>
<div class="panel form"><h2>Administrator Login</h2>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><label>Username</label><input name="username" required><label>Password</label><input type="password" name="password" required><button>Login</button></form>
<p class="muted">Demo login: admin / password</p></div>
<?php include '../includes/footer.php'; ?>
