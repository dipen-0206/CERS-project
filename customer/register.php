<?php require '../config.php'; $err='';
if($_POST){
  $n=trim($_POST['name']);$m=trim($_POST['email']);$p=trim($_POST['phone']);$pw=$_POST['password'];
  if(!$n||!filter_var($m,FILTER_VALIDATE_EMAIL)||!preg_match('/^\d{10}$/',$p)||strlen($pw)<8) $err='Enter a name, valid email, 10-digit phone and 8+ character password.';
  elseif(q('SELECT 1 FROM users WHERE email=?',[$m])->fetch()) $err='That email is already registered.';
  else{q('INSERT INTO users(name,email,phone,password) VALUES(?,?,?,?)',[$n,$m,$p,password_hash($pw,PASSWORD_DEFAULT)]);go('login.php');}
}
top('Register'); ?>
<form method="post" class="card narrow"><h1>Create account</h1><p class="error"><?= e($err) ?></p><?= csrf() ?>
<input name="name" placeholder="Full name" required>
<input name="email" type="email" placeholder="Email" required>
<input name="phone" placeholder="Phone (10 digits)" required>
<input name="password" type="password" placeholder="Password (8+ characters)" minlength="8" required>
<button>Register</button>
</form>
<?php bottom();
