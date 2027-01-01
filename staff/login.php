<?php require '../config.php'; $err='';
if($_POST){ if(login('staff')) go('index.php'); $err='Wrong email or password.'; }
top('Log in','staff'==='customer'?'public':'login'); auth_form('Staff log in',$err); bottom();
