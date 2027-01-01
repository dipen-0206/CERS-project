<?php require 'config.php'; top('Home'); ?>
<section class="hero"><div><h1>Your appliance stays home. We come to it.</h1>
<p>Book a technician, share your map location and follow the job until it is done.</p>
<a class="btn" href="customer/dashboard.php">Book a repair</a></div>
<ol class="ticket"><li>Request booked</li><li>Technician assigned</li><li>Repair at your home</li><li>Job completed</li></ol></section>
<h2>What we repair</h2><div class="grid"><?php foreach(q('SELECT name FROM categories') as $c) echo '<div class="card"><h3>'.e($c['name']).'</h3></div>'; ?></div>
<?php bottom();
