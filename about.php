<?php
$page='About';
require __DIR__.'/includes/bootstrap.php';
require __DIR__.'/includes/header.php';
?>
<section class="editorial"><small>THE PEOPLE BEHIND THE TECHNOLOGY</small>
<h1>More than<br><em>a quick fix.</em>
</h1>
<p>Technology connects us to what matters.</p>
</section>
<div class="strip">DON’T REPLACE IT. RESTORE IT.</div>
<section>
<h2>Who we are.</h2>
<p>Ctrl+Alt+Repairs is a computer repair business concept developed in Grenada, focused on accessible technology support for individuals and small organizations.</p>
<div class="split">
<article>
<h3>Our mission</h3>
<p>Provide reliable, understandable and customer-focused computer support.</p>
</article>
<article>
<h3>Our vision</h3>
<p>Become a trusted local technology support provider known for professionalism and reliability.</p>
</article>
</div>
<h2>Our principles.</h2>
<div class="grid"><?php
foreach (['Transparency'=>'Clear communication and pricing.','Reliability'=>'Practical solutions and attention to detail.','Customer first'=>'Support centred on your needs.','Responsible technology'=>'Extend the useful life of computers.'] as $k=>$v)card($k,$v);
?>
</div>
<h2>Behind the project.</h2>
<p>Created as an educational website project combining web development, database management, interface design and computer technology.</p>
<h2>Good to <em>know.</em>
</h2><?php
foreach (['What services do you offer?'=>'Computer repairs, hardware upgrades, software installation, virus removal, network support and maintenance.','How do I request a repair?'=>'Choose a service and complete its dedicated request form.','When do I pay?'=>'Payment is arranged after repair; cash on collection is available.','Can I track my repair?'=>'Your dashboard displays repair updates.','Can I reschedule?'=>'Manage your appointments in your dashboard.','What is SYSTEM X?'=>'An interactive educational technology laboratory.'] as $k=>$v):
?><details><summary><?=e($k)?></summary>
<p><?=e($v)?>
</p></details><?php
endforeach;
?>
</section>
</main><?php
require __DIR__.'/includes/footer.php';
require __DIR__.'/includes/navigation.php';
?>