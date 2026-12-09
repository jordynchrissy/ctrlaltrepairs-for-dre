<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Ctrl+Alt+Repairs</title><link rel="stylesheet" href="css/style.css"><script defer src="css/app.js"></script></head><body class="<?=isset($pref['animations'])&&!$pref['animations']?'still':''?>" data-cursor="<?=($pref['cursor_effects']??1)?'1':'0'?>">
<header><a class="brand" href="index.php"><svg class="identity" viewBox="0 0 64 64" width="36" height="36" stroke="currentColor" stroke-width="9"><path d="M32 3V61M3 32H61M11 11L53 53M53 11L11 53"/></svg>
<div>CTRL+ALT<br>REPAIRS.</div></a><time id="clock"></time>
</header>
<div class="ambient" aria-hidden="true"><i></i><i></i><i></i>
</div><?php
if ($p==='Home'):
?>
<div id="boot" hidden>
<div class="boot-inner"><small>CTRL+ALT+REPAIRS / SYSTEM INITIALIZATION</small>
<div class="boot-mark"><svg class="identity" viewBox="0 0 64 64" width="36" height="36" stroke="currentColor" stroke-width="9"><path d="M32 3V61M3 32H61M11 11L53 53M53 11L11 53"/></svg>
</div>
<h2>Ctrl<span>+</span>Alt<span>+</span>Repairs.</h2>
<p id="boot-status" aria-live="polite">Initializing interface…</p>
<div class="boot-track"><i id="boot-progress"></i>
</div>
<div class="boot-bottom"><span id="boot-percent">0%</span><button id="boot-enter" type="button">Skip intro</button>
</div>
</div>
</div><?php
endif;
?>
<main><?php
if ($error)echo '<aside class="notice">'.e($error).'</aside>';
if (isset($_SESSION['flash'])) {
    echo '<aside class="notice">'.e($_SESSION['flash']).'</aside>';
    unset($_SESSION['flash']);
}
?>
