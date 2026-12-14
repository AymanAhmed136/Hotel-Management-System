<?php
require_once 'config/database.php'; require_once 'includes/functions.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name=trim($_POST['name']??''); $email=trim($_POST['email']??'');
  $phone=trim($_POST['phone']??''); $password=$_POST['password']??'';
  if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || $phone==='' || strlen($password)<6) {
    $error='Enter a valid name, email, phone number and password (at least 6 characters).';
  } else {
    try {
      $stmt=$pdo->prepare("INSERT INTO customers(name,email,phone,password) VALUES(?,?,?,?)");
      $stmt->execute([$name,$email,$phone,password_hash($password,PASSWORD_DEFAULT)]);
      flash('Registration successful. Please log in.');
      header('Location: login.php'); exit;
    } catch(PDOException $ex) { $error='That email address is already registered.'; }
  }
}
$page_title='Customer registration'; $asset_prefix=''; include 'includes/header.php';
?>
<div class="panel form"><h2>Create Customer Account</h2>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post">
<label>Full name</label><input name="name" required maxlength="100" value="<?= e($_POST['name']??'') ?>">
<label>Email</label><input type="email" name="email" required value="<?= e($_POST['email']??'') ?>">
<label>Phone number</label><input name="phone" required maxlength="20" value="<?= e($_POST['phone']??'') ?>">
<label>Password</label><input type="password" name="password" required minlength="6">
<button type="submit">Register</button>
</form></div>
<?php include 'includes/footer.php'; ?>
