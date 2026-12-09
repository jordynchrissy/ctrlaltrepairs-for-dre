<?php
$page='Admin';
require __DIR__.'/includes/bootstrap.php';
require __DIR__.'/includes/header.php';
?>
<?php
if (!$db):
?>
<p>Connect the database to use this workspace.</p><?php
elseif(!$uid): require __DIR__.'/includes/guest.php';
elseif(!$admin): echo '<p>Access denied.</p>';
else:
?>
<section><small>CAR / <?=e(strtoupper($p))?></small>
<h2><?=e($p==='Home'?'Built to restore.':$p)?>
</h2>
<div class="tabs"><?php
foreach (['Repairs','Inbox','Bookings','Customers','Notifications'] as $t)echo '<button data-tab="'.$t.'">'.$t.'</button>';
?>
</div>
<div data-pane="Repairs"><?php
foreach (rows('SELECT r.*,u.name FROM service_requests r JOIN users u ON u.id=r.user_id ORDER BY r.id DESC') as $r) {
    echo '<article class="panel">';
    card($r['name'].' / '.$r['service'].' / '.$r['status'],$r['description'].' / '.$r['payment_preference']);
    form('admin_repair');
    ident($r['id']);
    select('status',['Pending','Ongoing','Completed','Cancelled']);
    inp('message','Customer update');
    btn('Update repair');
    foreach (rows('SELECT note FROM repair_notes WHERE request_id=?',[$r['id']]) as $n)card('Private note',$n['note']);
    form('admin_note');
    ident($r['id']);
    inp('note','Private note');
    btn('Save note');
    echo '</article>';
}
?>
</div>
<div data-pane="Inbox" hidden><?php
foreach (rows('SELECT * FROM messages ORDER BY id DESC') as $r) {
    card($r['subject'].' / '.$r['state'],$r['name'].' / '.$r['email'].' / '.$r['message']);
    form('admin_message');
    ident($r['id']);
    select('state',['read','unread','archived']);
    btn('Update message');
    if ($r['user_id']) {
        foreach (rows('SELECT * FROM message_replies WHERE message_id=?',[$r['id']]) as $reply)card('Reply',$reply['message']);
        form('admin_reply');
        ident($r['id']);
        inp('message','Reply');
        btn('Send reply');
    }
}
?>
</div>
<div data-pane="Bookings" hidden><?php
form('admin_schedule');
echo '<h3>Operating schedule</h3>';
$sch=q('SELECT * FROM business_schedule WHERE id=1')->fetch();
foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $i=>$day)echo '<label><input type="checkbox" name="days[]" value="'.($i+1).'" '.(in_array($i+1,explode(',',$sch['days']))?'checked':'').'> '.e($day).'</label>';
inp('start','Opening time','time',substr($sch['start_time'],0,5));
inp('end','Closing time','time',substr($sch['end_time'],0,5));
inp('duration','Slot minutes','number',$sch['duration']);
btn('Save schedule');
form('admin_slot');
inp('date','Date','date');
inp('time','Time','time');
btn('Add available slot');
foreach (rows('SELECT * FROM booking_slots ORDER BY appointment_date,appointment_time') as $r) {
    card($r['appointment_date'].' '.$r['appointment_time'],$r['blocked']?'Blocked':'Enabled');
    form('admin_block');
    ident($r['id']);
    btn('Toggle availability');
}
foreach (rows('SELECT a.*,u.name,s.appointment_date,s.appointment_time FROM appointments a JOIN users u ON u.id=a.user_id JOIN booking_slots s ON s.id=a.slot_id ORDER BY a.id DESC') as $r) {
    card($r['name'].' / '.$r['status'],$r['service'].' '.$r['appointment_date'].' '.$r['appointment_time']);
    if (in_array($r['status'],['Requested','Confirmed'])) {
        form('admin_booking');
        ident($r['id']);
        select('status',['Confirmed','Cancelled','Completed']);
        btn('Update booking');
    }
}
?>
</div>
<div data-pane="Customers" hidden><?php
foreach (rows('SELECT name,email,role FROM users ORDER BY name') as $r)card($r['name'],$r['email'].' / '.$r['role']);
?>
</div>
<div data-pane="Notifications" hidden><?php
form('admin_notify');
echo '<label>Recipient<select name="id"><option value="0">All customers</option>';
foreach (rows("SELECT id,name,email FROM users WHERE role='customer' ORDER BY name") as $u)echo '<option value="'.$u['id'].'">'.e($u['name'].' / '.$u['email']).'</option>';
echo '</select></label>';
inp('title','Title');
echo '<label>Message<textarea name="message" required></textarea></label>';
btn('Send notification');
foreach (rows('SELECT n.*,u.name FROM notifications n JOIN users u ON u.id=n.user_id ORDER BY n.id DESC LIMIT 100') as $n)card($n['name'].' / '.$n['title'],$n['message'].' / '.($n['read_at']?'Read':'Unread'));
?>
</div>
</section><?php
endif;
?>
</main><?php
require __DIR__.'/includes/footer.php';
require __DIR__.'/includes/navigation.php';
?>