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
