<?php
$page='Home';
require __DIR__.'/includes/bootstrap.php';
require __DIR__.'/includes/header.php';
?>
<section class="hero">
<div><small>CAR / INDEPENDENT TECH STUDIO</small>
<h1>Tech.<br><em>Reimagined.</em><br>Restored.</h1>
<p>Give your technology a second life.<br>Hit reset on your tech troubles.</p><a class="primary" href="services.php">Explore services</a> <a class="secondary" href="appointments.php">Book appointment</a>
</div>
<div class="ribbon" aria-hidden="true"><svg viewBox="0 0 480 480"><defs><linearGradient id="metal" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#001039"/><stop offset=".2" stop-color="#527aff"/><stop offset=".32" stop-color="#dce6ff"/><stop offset=".43" stop-color="#0047ff"/><stop offset=".62" stop-color="#00174e"/><stop offset=".8" stop-color="#7297ff"/><stop offset="1" stop-color="#050505"/></linearGradient></defs><path d="M95 130C310 -35 490 225 275 360C60 490 -50 215 155 155C355 95 455 390 225 420" fill="none" stroke="url(#metal)" stroke-width="65" stroke-linecap="round"/></svg>
</div>
</section>
<div class="strip">DIAGNOSE + REPAIR + RESTORE</div>
<section><small>CAR / <?=e(strtoupper($p))?></small>
<h2><?=e($p==='Home'?'Built to restore.':$p)?>
</h2>
<div class="grid"><?php
foreach ($prices as $n=>$v):
?><a class="tile" href="<?=e(strtolower(str_replace(' ','-',$n)))?>.php"><small>STARTING AT EC$<?=$v?></small>
<h3><?=e($n)?>
</h3><span>Request service</span></a><?php
endforeach;
?>
</div>
</section>
</main><?php
require __DIR__.'/includes/footer.php';
require __DIR__.'/includes/navigation.php';
?>