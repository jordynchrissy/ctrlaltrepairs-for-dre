<?php
$page='My Account';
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
<h2>Make it <em>yours.</em>
</h2>
<div class="panel">
<div class="avatar"><?=e(strtoupper(substr($me['name'],0,1)))?>
</div><small>PERSONAL WORKSPACE / CAR-<?=str_pad($uid,4,'0',STR_PAD_LEFT)?></small>
<h3>Welcome, <?=e($me['name'])?>.</h3>
<div class="grid"><?php
foreach (['service_requests'=>'Repairs','appointments'=>'Appointments','notifications'=>'Notifications'] as $t=>$label)card($label,q("SELECT COUNT(*) FROM $t WHERE user_id=?",[$uid])->fetchColumn());
?>
</div>
</div>
<div class="tabs"><?php
foreach (['Profile','Security','Notifications'] as $t)echo '<button data-tab="'.e($t).'">'.e($t).'</button>';
?>
</div>
<div data-pane="Profile" class="panel"><?php
form('profile');
inp('name','Name','text',$me['name']);
inp('email','Email','email',$me['email']);
btn('Save profile');
?>
</div>
<div data-pane="Security" class="panel" hidden><?php
form('password');
inp('old','Current password','password');
inp('password','New password','password');
btn('Change password');
?>
</div>
<div data-pane="Notifications" class="panel" hidden><?php
foreach (rows('SELECT * FROM notifications WHERE user_id=? ORDER BY id DESC',[$uid]) as $r)card(($r['read_at']?'':'Unread / ').$r['title'],$r['message']);
form('read');
btn('Mark all as read');
?>
</div><?php
form('logout');
btn('Sign out');
?>
</section><?php
endif;
?>
</main><?php
require __DIR__.'/includes/footer.php';
require __DIR__.'/includes/navigation.php';
?>