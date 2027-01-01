<?php require '../config.php'; need('admin'); $msg='';
if($_POST){
  $a=$_POST['action'];$id=$_POST['id']??0;
  try{
    if($a==='addtech') q("INSERT INTO users(name,email,phone,password,role) VALUES(?,?,?,?,'staff')",[trim($_POST['name']),trim($_POST['email']),trim($_POST['phone']),password_hash($_POST['password'],PASSWORD_DEFAULT)]);
    if($a==='toggle') q("UPDATE users SET active=1-active WHERE id=? AND role<>'admin'",[$id]);
    if($a==='addcat') q('INSERT INTO categories(name) VALUES(?)',[trim($_POST['name'])]);
    if($a==='delcat') q('DELETE FROM categories WHERE id=?',[$id]);
    go('manage.php');
  }catch(PDOException $x){$msg='Not saved: it already exists or is in use.';}
}
function h($a,$id=0){return csrf()."<input type='hidden' name='action' value='$a'><input type='hidden' name='id' value='$id'>";}
top('Manage','admin'); echo '<p class="error">'.e($msg).'</p>';
echo "<form method='post' class='card narrow'><h2>Add technician</h2>".h('addtech')."<input name='name' placeholder='Name' required><input name='email' type='email' placeholder='Email' required><input name='phone' placeholder='Phone' required><input name='password' type='password' minlength='8' placeholder='Password' required><button>Add technician</button></form><h2>Accounts</h2>";
echo '<div class="cols">';
foreach(['customer'=>'Customers','staff'=>'Staff'] as $role=>$heading){
  echo "<div><h3>$heading</h3>";
  foreach(q('SELECT * FROM users WHERE role=? ORDER BY name',[$role]) as $p) echo "<form method='post' class='card'>".h('toggle',$p['id']).'<b>'.e($p['name']).'</b><br>'.e($p['phone']).'<br>'.e($p['email']).'<br><button data-confirm="Change this account?">'.($p['active']?'Deactivate':'Activate').'</button></form>';
  echo '</div>';
}
echo '</div>';
echo "<h2>Service categories</h2><form method='post' class='card'>".h('addcat')."<input name='name' placeholder='New category' required><button>Add category</button></form>";
foreach(q('SELECT * FROM categories') as $c) echo "<form method='post' class='card'>".h('delcat',$c['id']).e($c['name'])."<button data-confirm='Delete this category?' style='margin-left:10px;'>Delete</button></form>";
echo '<h2>Contact messages</h2>';
foreach(q('SELECT * FROM messages ORDER BY id DESC') as $m) echo '<div class="card"><b>'.e($m['name']).'</b> '.e($m['email']).'<p>'.e($m['message']).'</p></div>';
bottom();
