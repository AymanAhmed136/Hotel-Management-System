<?php
require_once 'config/database.php'; require_once 'includes/functions.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $stmt=$pdo->prepare("SELECT * FROM customers WHERE email=?"); $stmt->execute([trim($_POST['email']??'')]); $c=$stmt->fetch();
 if($c && password_verify($_POST['password']??'', $c['password'])){
   session_regenerate_id(true); $_SESSION['customer_id']=$c['customer_id']; $_SESSION['customer_name']=$c['name'];
   header('Location: index.php'); exit;
 } else $error='Incorrect email or password.';
}
$page_title='Customer login'; $asset_prefix=''; include 'includes/header.php';
?>
<div class="panel form"><h2>Customer Login</h2>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><label>Email</label><input type="email" name="email" required>
<label>Password</label><input type="password" name="password" required>
<button>Login</button></form><p class="muted">New customer? <a href="register.php">Register here</a>.</p></div>
<?php include 'includes/footer.php'; ?>
