<?php
$page='Request';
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
$s=$_GET['service']??'';
if (isset($prices[$s])) {
    echo '<h3>'.e($s).' / EC$'.$prices[$s].'+</h3>';
    form('repair');
    echo '<input type="hidden" name="service" value="'.e($s).'"><label>Describe your device, model (if known), and the issue<textarea required name="description"></textarea></label><label>Payment preference';
    select('payment',['pay_after_repair','cash_on_collection']);
    echo '</label>';
    btn('Submit repair request');
}else echo '<a href="services.php">Choose a service</a>';
?>
</section><?php
endif;
?>
</main><?php
require __DIR__.'/includes/footer.php';
require __DIR__.'/includes/navigation.php';
?>