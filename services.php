<?php
$page='Services';
require __DIR__.'/includes/bootstrap.php';
require __DIR__.'/includes/header.php';
?>
<section class="editorial"><small>TECHNOLOGY, RECONSIDERED.</small>
<h1>Made to work<br><em>again.</em>
</h1>
<p>Six specialized services. One purpose.</p>
<div class="exhibition"><?php
$icons=['monitor','cpu','software','shield','network','fan'];
$i=0;
foreach ($prices as $n=>$v):
?><a class="exhibit exhibit-<?=$i?>" href="<?=e(strtolower(str_replace(' ','-',$n)))?>.php"><small>0<?=$i+1?> / SERVICE</small><img src="assets/<?=$icons[$i]?>.svg" alt="">
<div>
<h3><?=e($n)?>.</h3><small>FROM EC$<?=$v?></small>
</div></a><?php
$i++;
endforeach;
?>
</div>
<h2>Explore the <em>possibilities.</em>
</h2><a class="secondary" href="systemx.php">Explore SYSTEM X</a>
<p>Starting prices are estimates; final pricing depends on diagnosis and parts.</p>
</section>
</main><?php
require __DIR__.'/includes/footer.php';
require __DIR__.'/includes/navigation.php';
?>