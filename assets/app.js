const power = document.querySelector('#power'), dock = document.querySelector('#dock');
function toggle(open) { dock.hidden = !open; power.setAttribute('aria-expanded', String(open)); power.title = open ? 'Close navigation' : 'Open navigation'; power.setAttribute('aria-label', power.title); document.querySelector('#power-label').textContent = open ? 'CLOSE' : 'MENU'; document.body.classList.toggle('open', open); document.querySelector('main').inert = open; document.querySelector('footer').inert = open; if (open)
    dock.querySelector('a').focus();
else
    power.focus({ preventScroll: true }); }
power.onclick = () => toggle(dock.hidden);
document.addEventListener('keydown', e => { if (e.key === 'Escape' && !dock.hidden)
    toggle(false); });
function clock() { document.querySelector('#clock').textContent = new Date().toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' }); }
clock();
setInterval(clock, 1000);
document.querySelectorAll('[data-tab]').forEach(b => b.onclick = () => { document.querySelectorAll('[data-tab]').forEach(x => x.classList.toggle('active', x === b)); document.querySelectorAll('[data-pane]').forEach(x => x.hidden = x.dataset.pane !== b.dataset.tab); });
if (document.body.dataset.cursor === '1' && matchMedia('(pointer:fine)').matches) {
    const g = document.createElement('div');
    g.className = 'cursor-glow';
    document.body.append(g);
    document.addEventListener('pointermove', e => { g.style.left = e.clientX + 'px'; g.style.top = e.clientY + 'px'; });
}
const sx = document.querySelector('#sx');
if (sx) {
    const mods = ['Diagnostics', 'Hardware Explorer', 'REBOOT Assistant', 'Custom PC Builder', 'Repair Estimator', 'Before & After'];
    const prices = { 'Computer Repairs': 50, 'Hardware Upgrades': 120, 'Software Installation': 60, 'Virus Removal': 75, 'Network Support': 65, 'Computer Maintenance': 80 };
    function home() { sx.innerHTML = '<div class="sxgraph"><svg viewBox="0 0 300 60" width="90%" height="90"><path d="M0 10H70L100 50H180L210 10H300M0 50H40L70 10H140L170 50H300" fill="none" stroke="#527aff" stroke-width="2"><animate attributeName="stroke-dashoffset" from="0" to="-30" dur="2s" repeatCount="indefinite"/></path></svg></div><div class="grid">' + mods.map((n, i) => `<button class="tile" data-mod="${i}"><small>MODULE / 0${i + 1}</small><h3>${n}</h3></button>`).join('') + '</div>'; sx.querySelectorAll('[data-mod]').forEach(b => b.onclick = () => show(+b.dataset.mod)); }
    function show(i) { sx.innerHTML = `<button class="secondary" id="back">All modules</button><h3>${mods[i]}</h3><div id="module" class="panel"></div>`; sx.querySelector('#back').onclick = home; const m = sx.querySelector('#module'); function choices(o) { m.innerHTML = Object.keys(o).map(n => `<button class="option">${n}</button>`).join(' ') + '<p id="result">Select an option.</p>'; m.querySelectorAll('button').forEach(b => b.onclick = () => m.querySelector('#result').textContent = o[b.textContent]); } if (i === 0) {
        m.innerHTML = '<p>Simulated diagnostics, not a real device scan.</p><button class="primary">Run simulation</button><div id="result"></div>';
        m.querySelector('button').onclick = () => m.querySelector('#result').innerHTML = ['CPU', 'Memory', 'Storage', 'Network'].map((n, j) => `<p>${n} <progress max="100" value="${[24, 48, 65, 15][j]}"></progress> ${[24, 48, 65, 15][j]}%</p>`).join('');
    } if (i === 1)
        choices({ CPU: 'Processes instructions.', RAM: 'Temporary working memory.', SSD: 'Persistent file storage.', GPU: 'Processes graphics.', Motherboard: 'Connects components.' }); if (i === 2)
        choices({ 'Slow computer': 'Close unused apps and check available storage.', 'Wi-Fi issues': 'Reconnect to the network and check router status.', 'Software issues': 'Restart the application and check updates.' }); if (i === 3) {
        m.innerHTML = ['Processor|Intel|AMD', 'Memory|16 GB|32 GB|64 GB', 'Storage|512 GB SSD|1 TB SSD|2 TB SSD', 'Graphics|Integrated|Dedicated'].map(s => { const [n, ...v] = s.split('|'); return `<label>${n}<select>${v.map(x => `<option>${x}</option>`).join('')}</select></label>`; }).join('') + '<p id="result"></p>';
        const update = () => m.querySelector('#result').textContent = [...m.querySelectorAll('select')].map(x => x.value).join(' / ') + ' — compatibility not verified';
        m.onchange = update;
        update();
    } if (i === 4)
        choices(Object.fromEntries(Object.entries(prices).map(([n, v]) => [n, 'Starting at EC$' + v + '. Final quote after inspection.']))); if (i === 5) {
        m.innerHTML = '<div style="position:relative;height:180px;background:#163d9b;display:grid;place-items:center">RESTORED<div id="cover" style="position:absolute;inset:0 50% 0 0;background:#333;display:grid;place-items:center;border-right:2px solid white">BEFORE</div></div><input type="range" min="0" max="100" value="50" aria-label="Comparison"><p>Illustrative comparison, not actual repair photos.</p>';
        m.querySelector('input').oninput = e => m.querySelector('#cover').style.right = (100 - e.target.value) + '%';
    } }
    home();
}
const boot = document.querySelector('#boot');
if (boot && !sessionStorage.getItem('car-intro') && !document.body.classList.contains('still') && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    boot.hidden = false;
    document.body.classList.add('booting');
    const enter = boot.querySelector('#boot-enter');
    let timer;
    function finish() { clearInterval(timer); sessionStorage.setItem('car-intro', '1'); boot.hidden = true; document.body.classList.remove('booting'); }
    enter.onclick = finish;
    let start = performance.now();
    timer = setInterval(() => { let n = Math.min(100, Math.floor((performance.now() - start) / 24)); boot.querySelector('#boot-progress').style.width = n + '%'; boot.querySelector('#boot-percent').textContent = n + '%'; boot.querySelector('#boot-status').textContent = n < 35 ? 'Initializing interface…' : n < 75 ? 'Establishing connection…' : n < 100 ? 'Preparing workspace…' : 'Welcome to Ctrl+Alt+Repairs.'; if (n === 100) {
        clearInterval(timer);
        enter.textContent = 'Enter website';
    } }, 40);
    enter.focus();
}
const dc = document.querySelector('#dashboard-clock');
if (dc) {
    const tick = () => dc.textContent = new Date().toLocaleTimeString('en-GB', { timeZone: 'America/Grenada', hour12: false });
    tick();
    setInterval(tick, 1000);
}
// Replace native select presentation with accessible custom disclosure buttons; retain native form value.
function enhanceSelects() { document.querySelectorAll('select:not([data-enhanced])').forEach(s => { s.dataset.enhanced = '1'; const wrap = document.createElement('div'); wrap.className = 'custom-select'; s.before(wrap); wrap.append(s); const b = document.createElement('button'); b.type = 'button'; b.className = 'select-trigger'; b.textContent = s.options[s.selectedIndex]?.text || 'Choose'; b.setAttribute('aria-expanded', 'false'); const list = document.createElement('div'); list.className = 'select-options'; list.hidden = true; wrap.append(b, list); s.hidden = true; function close() { list.hidden = true; b.setAttribute('aria-expanded', 'false'); } for (const o of s.options) {
    const item = document.createElement('button');
    item.type = 'button';
    item.textContent = o.text;
    item.disabled = o.disabled;
    item.onclick = () => { s.value = o.value; b.textContent = o.text; s.dispatchEvent(new Event('change', { bubbles: true })); close(); b.focus(); };
    list.append(item);
} b.onclick = () => { list.hidden = !list.hidden; b.setAttribute('aria-expanded', String(!list.hidden)); if (!list.hidden)
    list.querySelector('button:not(:disabled)')?.focus(); }; wrap.addEventListener('keydown', e => { if (e.key === 'Escape') {
    close();
    b.focus();
} }); document.addEventListener('click', e => { if (!wrap.contains(e.target))
    close(); }); }); }
enhanceSelects();
