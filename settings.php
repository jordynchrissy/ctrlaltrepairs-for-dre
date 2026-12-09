<?php

echo 'SETTINGS PAGE TEST';
exit;

$page='Settings';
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
form('prefs');
echo '<label><input type="checkbox" name="animations" '.(($pref['animations']??1)?'checked':'').'> Animations</label><label><input type="checkbox" name="cursor" '.(($pref['cursor_effects']??1)?'checked':'').'> Cursor effects</label>';
btn('Save preferences');
?>
</section><?php
endif;
?>
</main><?php
require __DIR__.'/includes/footer.php';
require __DIR__.'/includes/navigation.php';
?>