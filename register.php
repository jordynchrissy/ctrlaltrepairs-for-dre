<?php
$page='Register';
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
<h2><?=e($p==='Home'?'Built to restore.':$p)?>
</h2>
<div class="split">
<article class="panel">
<h3>Sign in</h3><?php
form('login');
inp('email','Email','email');
inp('password','Password','password');
btn('Sign in');
?>
</article>
<article class="panel">
<h3>Create account</h3><?php
form('register');
inp('name','Full name');
inp('email','Email','email');
inp('password','Password (8+ characters)','password');
btn('Register');
?>
</article>
</div>
</section><?php
endif;
?>
</main><?php
require __DIR__.'/includes/footer.php';
require __DIR__.'/includes/navigation.php';
?>