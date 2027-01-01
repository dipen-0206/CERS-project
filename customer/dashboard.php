<?php require '../config.php'; $u=need('customer'); $err='';
if(isset($_POST['book'])){
  $t=strtotime($_POST['visit_at']);$map=trim($_POST['map_link']);
  $okmap=preg_match('~^https://(maps\.app\.goo\.gl/|goo\.gl/maps/|maps\.google\.com/|(www\.)?google\.com/maps)~',$map) && strlen($map)<=500;
  if(!$t||$t<time()||!trim($_POST['problem'])||!trim($_POST['address'])) $err='Fill every field and choose a future time.';
  elseif(!$okmap) $err='Paste a Google Maps link that starts with https://';
  else{q('INSERT INTO requests(customer_id,category_id,problem,address,map_link,visit_at) VALUES(?,?,?,?,?,?)',[$u['id'],$_POST['category'],trim($_POST['problem']),trim($_POST['address']),$map,date('Y-m-d H:i:s',$t)]);go('dashboard.php');}
}
if(isset($_POST['rate'])){
  q("INSERT IGNORE INTO feedback(request_id,rating,comment) SELECT id,?,? FROM requests WHERE id=? AND customer_id=? AND status='Completed'",[max(1,min(5,(int)$_POST['rating'])),trim($_POST['comment']),$_POST['id'],$u['id']]);go('dashboard.php');
}
top('Dashboard'); ?>
<h1>Hello, <?= e($u['name']) ?></h1>
<form method="post" class="card"><h2>Book a repair</h2><p class="error"><?= e($err) ?></p><?= csrf() ?>
<select name="category"><?php foreach(q('SELECT * FROM categories') as $c) echo "<option value='{$c['id']}'>".e($c['name'])."</option>"; ?></select>
<textarea name="problem" placeholder="What is wrong?" required></textarea><input name="address" placeholder="Home address" required>
<input name="map_link" id="map" type="url" placeholder="Google Maps link of your house" required>
<button type="button" id="locate">Use my current location</button><small id="locmsg">Only use this if you are at home now.</small>
<input name="visit_at" type="datetime-local" required><button name="book">Book repair</button></form>
<h2>Your requests</h2>
<?php foreach(q('SELECT r.*,c.name cat,f.rating FROM requests r JOIN categories c ON c.id=r.category_id LEFT JOIN feedback f ON f.request_id=r.id WHERE customer_id=? ORDER BY r.id DESC',[$u['id']]) as $r): ?>
<article class="card"><span class="badge"><?= $r['status'] ?></span><h3><?= e($r['cat']) ?></h3><p><?= e($r['problem']) ?><br>Visit: <?= e($r['visit_at']) ?><br><?= e($r['note']) ?></p>
<a href="<?= e($r['map_link']) ?>" target="_blank" rel="noopener">Open map location</a>
<?php if($r['rating']): ?>
<p>Your rating: <?= e($r['rating']) ?>/5</p>
<?php elseif($r['status']==='Completed'): ?>
<form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="number" name="rating" min="1" max="5" placeholder="Rating 1-5" required><input name="comment" placeholder="Comment"><button name="rate">Send feedback</button></form>
<?php endif; ?></article>
<?php endforeach; bottom();
