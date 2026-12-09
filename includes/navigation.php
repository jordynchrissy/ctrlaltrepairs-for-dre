<div class="dock-control"><button id="power" aria-label="Open navigation" aria-expanded="false" title="Open navigation"><svg viewBox="0 0 32 32" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round"><path d="M16 3V15M8 7A12 12 0 1 0 24 7"/></svg></button><small id="power-label">MENU</small>
</div><nav id="dock" hidden><small>CAR / INTERFACE</small>
<h2>Control Dock.</h2>
<div class="dockgrid"><?php
foreach (array_merge(['Home','Services','Appointments','Dashboard','SYSTEM X','About','Contact','Settings','My Account'],$admin?['Admin']:[]) as $i=>$n)echo '<a href="'.e(page_url($n)).'"><span>'.(['⌂','▤','▦','▥','▣','ⓘ','✉','⚙','◎','◆'][$i]).'</span>'.e($n).'</a>';
?>
</div></nav></body></html>
