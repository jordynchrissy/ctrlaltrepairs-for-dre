<?php
$page='Dashboard';
require __DIR__.'/includes/bootstrap.php';
require __DIR__.'/includes/header.php';
?>
<?php
if (!$db):
?>
<p>Connect the database to use this workspace.</p><?php
elseif(!$uid): require __DIR__.'/includes/guest.php';
else:
?>
<section><small>CAR / <?=e(strtoupper($p))?></small>
<h2>Your tech. <em>Your space.</em>
</h2>
<h3>Welcome, <?=e($me['name'])?>.</h3>
<div class="big-clock" id="dashboard-clock">
</div><small>GRENADA / LOCAL TIME</small>
<div class="tip"><small>DAILY TECH TIP</small>
<p><?=e(['Back up important files regularly.','Keep your operating system updated.','Restart your computer regularly.','Keep ventilation openings clear.','Use unique passwords for important accounts.','Review your available storage.','Check links before opening them.'][date('N')-1])?>
</p>
</div>
<h3>Notifications</h3><?php
foreach (rows('SELECT * FROM notifications WHERE user_id=? ORDER BY id DESC LIMIT 10',[$uid]) as $n)card(($n['read_at']?'':'New / ').$n['title'],$n['message']);
form('read');
btn('Mark all as read');
?>
<h3>My conversations</h3><?php
foreach (rows('SELECT * FROM messages WHERE user_id=? ORDER BY id DESC',[$uid]) as $m) {
    card($m['subject'],$m['message']);
    foreach (rows('SELECT * FROM message_replies WHERE message_id=?',[$m['id']]) as $r)card('Ctrl+Alt+Repairs reply',$r['message']);
}
?>
<?php
echo '<div class="split">
<div>
<h3>Repair activity</h3>';
foreach (rows('SELECT * FROM service_requests WHERE user_id=? ORDER BY id DESC',[$uid]) as $r) {
    card($r['service'].' / '.$r['status'],$r['description']);
    foreach (rows('SELECT * FROM repair_updates WHERE request_id=? ORDER BY id DESC',[$r['id']]) as $u)card($u['status'],$u['message']);
}
echo '</div>
<div>
<h3>Appointments</h3>';
foreach (rows('SELECT a.*,s.appointment_date,s.appointment_time FROM appointments a JOIN booking_slots s ON s.id=a.slot_id WHERE a.user_id=? ORDER BY a.id DESC',[$uid]) as $r) {
    card($r['service'].' / '.$r['status'],$r['appointment_date'].' '.$r['appointment_time']);
    if (in_array($r['status'],['Requested','Confirmed'])) {
        form('cancel');
        ident($r['id']);
        btn('Cancel booking');
        echo '<a class="secondary" href="appointments.php?reschedule='.$r['id'].'">Reschedule</a>';
    }
}
echo '</div>
</div>';
?>
</section><?php
endif;
?>
</main><?php
require __DIR__.'/includes/footer.php';
require __DIR__.'/includes/navigation.php';
?>