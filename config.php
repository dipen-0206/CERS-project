<?php
session_start();
$db = new PDO('mysql:host=localhost;dbname=cers2;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
$root = in_array(basename(dirname($_SERVER['SCRIPT_NAME'])),['admin','customer','staff']) ? '../' : '';
function q($s,$p=[]){global $db;$x=$db->prepare($s);$x->execute($p);return $x;}
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function go($u){header("Location: $u");exit;}
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));
if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'],$_POST['csrf']??'')) exit('Form expired. Reload the page.');
function csrf(){return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';}
function user($role){return isset($_SESSION[$role])?q('SELECT * FROM users WHERE id=? AND role=? AND active=1',[$_SESSION[$role],$role])->fetch():false;}
function need($role){return user($role) ?: go('login.php');}
function login($role){
  $u=q('SELECT * FROM users WHERE email=? AND role=? AND active=1',[trim($_POST['email']),$role])->fetch();
  if($u && password_verify($_POST['password'],$u['password'])){session_regenerate_id(true);$_SESSION[$role]=$u['id'];return true;}
  return false;
}
function top($title,$area='public'){
  global $root;
  if($area==='admin') $nav=['index.php'=>'Requests','manage.php'=>'Manage','logout.php'=>'Log out'];
  elseif($area==='staff') $nav=['index.php'=>'My jobs','logout.php'=>'Log out'];
  else{
    $nav=[$root.'index.php'=>'Home',$root.'about.php'=>'About us',$root.'contact.php'=>'Contact'];
    $nav+=user('customer')?[$root.'customer/dashboard.php'=>'Dashboard',$root.'customer/logout.php'=>'Log out']:[$root.'customer/login.php'=>'Log in',$root.'customer/register.php'=>'Register'];
  }
  echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).' | Chandragiri Repair</title><link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,800&display=swap" rel="stylesheet"><link rel="stylesheet" href="'.$root.'assets/style.css"><script defer src="'.$root.'assets/app.js"></script></head><body><header><b>Chandragiri Repair'.($area==='admin'?' admin':'').'</b><button id="menu" aria-expanded="false">Menu</button><nav>';
  foreach($nav as $u=>$t) echo "<a href='$u'>$t</a>";
  echo '</nav></header><main>';
}
function bottom(){echo '</main><footer>Chandragiri Electronic Repair Service</footer></body></html>';}
function auth_form($title,$err){echo "<form method='post' class='card narrow'><h1>$title</h1><p class='error'>".e($err)."</p>".csrf()."<input name='email' type='email' placeholder='Email' required><input name='password' type='password' placeholder='Password' required><button>Log in</button></form>";}
