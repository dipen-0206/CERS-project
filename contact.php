<?php require 'config.php'; $msg='';
if($_POST){
  $n=trim($_POST['name']);$m=trim($_POST['email']);$t=trim($_POST['message']);
  if($n && $t && filter_var($m,FILTER_VALIDATE_EMAIL)){q('INSERT INTO messages(name,email,message) VALUES(?,?,?)',[$n,$m,$t]);$msg='Message sent.';}
  else $msg='Enter your name, a valid email and a message.';
}
top('Contact'); ?>
<form method="post" class="card narrow"><h1>Contact us</h1><p><?= e($msg) ?></p><?= csrf() ?>
<input name="name" placeholder="Name" required><input name="email" type="email" placeholder="Email" required><textarea name="message" placeholder="Message" rows="5" required></textarea><button>Send message</button></form>
<?php bottom();
