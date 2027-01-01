<?php require '../config.php'; $err='';
if($_POST){ if(login('customer')) go('dashboard.php'); $err='Wrong email or password.'; }
top('Log in','customer'==='customer'?'public':'login'); auth_form('Customer log in',$err); bottom();
