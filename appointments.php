<?php
$page='Appointments';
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
<h2><?=e($p==='Home'?'Built to restore.':$p)?>
</h2>
<?php
$date=$_GET['date']??date('Y-m-d');
$dt=DateTimeImmutable::createFromFormat('!Y-m-d',$date);
if (!$dt||$dt->format('Y-m-d')!==$date||$date<date('Y-m-d')||$date>date('Y-m-d',strtotime('+90 days')))$date=date('Y-m-d');
$schedule=q('SELECT * FROM business_schedule WHERE id=1')->fetch();
if ($schedule&&in_array(date('N',strtotime($date)),explode(',',$schedule['days']))) {
    $start=strtotime($date.' '.$schedule['start_time']);
    $end=strtotime($date.' '.$schedule['end_time']);
    $step=max(15,(int)$schedule['duration'])*60;
    for ($t=$start;$t+$step<=$end;$t+=$step)if($t>time())q('INSERT IGNORE INTO booking_slots(appointment_date,appointment_time) VALUES(?,?)',[$date,date('H:i:s',$t)]);
}
?>
<form method="get"><input type="hidden" name="reschedule" value="<?= (int)($_GET['reschedule']??0) ?>"><label>Choose a date<input type="date" name="date" min="<?=date('Y-m-d')?>" max="<?=date('Y-m-d',strtotime('+90 days'))?>" value="<?=e($date)?>" required></label><button class="primary">Show available times</button>
</form><?php
$slots=rows('SELECT * FROM booking_slots WHERE appointment_date=? AND blocked=0 AND TIMESTAMP(appointment_date,appointment_time)>NOW() AND id NOT IN (SELECT active_slot_id FROM appointments WHERE active_slot_id IS NOT NULL) ORDER BY appointment_time',[$date]);
if (!$slots)echo '<p>No available times for this date.</p>';
else {
    form(isset($_GET['reschedule'])&&(int)$_GET['reschedule']?'reschedule':'book');
    ident($_GET['reschedule']??0);
    echo '<div class="times">';
    foreach ($slots as $s)echo '<label class="panel"><input type="radio" name="slot" required value="'.$s['id'].'"> '.e(date('g:i A',strtotime($s['appointment_time']))).'</label>';
    echo '</div><label>Service';
    select('service',array_keys($prices));
    echo '</label>';
    btn('Confirm appointment request');
}
?>
</section><?php
endif;
?>
</main><?php
require __DIR__.'/includes/footer.php';
require __DIR__.'/includes/navigation.php';
?>