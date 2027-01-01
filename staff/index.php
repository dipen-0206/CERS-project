<?php require '../config.php'; $u=need('staff');
if($_POST && in_array($_POST['status'],['In Progress','Rescheduled','Completed'],true)){q("UPDATE requests SET status=?,note=? WHERE id=? AND technician_id=? AND status<>'Completed'",[$_POST['status'],trim($_POST['note']),$_POST['id'],$u['id']]);go('index.php');}
top('My jobs','staff'); echo '<h1>Assigned jobs</h1>';
foreach(q('SELECT r.*,c.name cat,x.name cust,x.phone FROM requests r JOIN categories c ON c.id=r.category_id JOIN users x ON x.id=r.customer_id WHERE technician_id=? ORDER BY visit_at',[$u['id']]) as $r){
  echo '<article class="card"><span class="badge">'.$r['status'].'</span><h3>'.e($r['cat']).'</h3><p>'.e($r['problem']).'<br>'.e("{$r['cust']}, {$r['phone']}, {$r['address']}").'<br>'.e($r['visit_at']).'</p><a target="_blank" rel="noopener" href="'.e($r['map_link']).'">Open map</a>';
  if($r['status']!=='Completed') echo "<form method='post'>".csrf()."<input type='hidden' name='id' value='{$r['id']}'><select name='status'><option>In Progress</option><option>Rescheduled</option><option>Completed</option></select><input name='note' placeholder='Progress note'><button>Update job</button></form>";
  echo '</article>';
}
bottom();
