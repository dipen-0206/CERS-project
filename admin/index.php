<?php require '../config.php'; need('admin');
if($_POST){q("UPDATE requests SET technician_id=?,status='Assigned' WHERE id=? AND status<>'Completed'",[$_POST['tech'],$_POST['id']]);go('index.php');}
top('Requests','admin');
$techs=q("SELECT id,name FROM users WHERE role='staff' AND active=1")->fetchAll();
echo '<h1>Customers and requested services</h1><div class="grid">';
foreach(['Pending','Assigned','In Progress','Completed'] as $s) echo "<div class='card stat'><strong>".q('SELECT COUNT(*) FROM requests WHERE status=?',[$s])->fetchColumn()."</strong>$s</div>";
echo '</div><input id="search" placeholder="Search name, phone, service or status"><div class="scroll"><table><tr><th>Customer<th>Service<th>Address<th>Visit<th>Status<th>Technician</tr>';
foreach(q('SELECT r.*,c.name cat,u.name cust,u.phone,u.email,t.name tech FROM requests r JOIN categories c ON c.id=r.category_id JOIN users u ON u.id=r.customer_id LEFT JOIN users t ON t.id=r.technician_id ORDER BY r.id DESC') as $r){
  echo '<tr class="item"><td><b>'.e($r['cust']).'</b><br>'.e($r['phone']).'<br>'.e($r['email']).'<td><b>'.e($r['cat']).'</b><br>'.e($r['problem']).'<td>'.e($r['address']).'<br><a target="_blank" rel="noopener" href="'.e($r['map_link']).'">Open map</a><td>'.e($r['visit_at']).'<td><span class="badge">'.$r['status'].'</span><td>'.e($r['tech']??'None');
  if($r['status']!=='Completed'){echo "<form method='post'>".csrf()."<input type='hidden' name='id' value='{$r['id']}'><select name='tech' required>";foreach($techs as $t) echo "<option value='{$t['id']}'>".e($t['name']).'</option>';echo '</select><button>Assign</button></form>';}
}
echo '</table></div>'; bottom();
