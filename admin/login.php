<?php require '../config.php'; $err='';
if($_POST){ if(login('admin')) go('index.php'); $err='Wrong email or password.'; }
top('Log in','admin'==='customer'?'public':'login'); auth_form('Admin log in',$err); bottom();
