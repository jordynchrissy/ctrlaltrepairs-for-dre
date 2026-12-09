<?php
$page='Contact';
require __DIR__.'/includes/bootstrap.php';
require __DIR__.'/includes/header.php';
?>
<?php
if (!$db):
?>
<p>Connect the database to use this workspace.</p><?php
else:
?>
<section><small>CAR / <?=e(strtoupper($p))?></small>
<div class="contact-hero">
<h1>Let's<br><em>talk tech.</em>
</h1><img src="assets/network.svg" alt="">
</div>
<div class="strip">ESTABLISH CONNECTION</div>
<h2>We're <em>listening.</em>
</h2>
<?php
form('contact');
inp('name','Name','text',$me['name']??'');
inp('email','Email','email',$me['email']??'');
inp('subject','Subject');
echo '<label>Message<textarea required name="message"></textarea></label>';
btn('Send message');
?>
</section><?php
endif;
?>
</main><?php
require __DIR__.'/includes/footer.php';
require __DIR__.'/includes/navigation.php';
?>