<?php
session_start();
date_default_timezone_set('America/Grenada');
$prices=['Computer Repairs'=>50,'Hardware Upgrades'=>120,'Software Installation'=>60,'Virus Removal'=>75,'Network Support'=>65,'Computer Maintenance'=>80];
function e($v) {
    return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
}
function page_url($p) {
    return (['Home'=>'index.php','Services'=>'services.php','About'=>'about.php','SYSTEM X'=>'systemx.php','Contact'=>'contact.php','Request'=>'request.php','Appointments'=>'appointments.php','Dashboard'=>'dashboard.php','My Account'=>'account.php','Settings'=>'settings.php','Admin'=>'admin.php','Sign In'=>'login.php','Register'=>'register.php'])[$p]??'index.php';
}
function go($p) {
    header('Location: '.page_url($p));
    exit;
}
// Execute a prepared SQL statement with bound parameters.
function q($sql, $parameters = []) {
    global $db;

    $statement = $db->prepare($sql);
    $statement->execute($parameters);

    return $statement;
}
function field($n) {
    return trim($_POST[$n]??'');
}
function csrf() {
    return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">';
}
function form($a) {
    echo '<form method="post">'.csrf().'<input type="hidden" name="action" value="'.e($a).'">';
}
function inp($n,$label,$type='text',$value='') {
    echo '<label>'.e($label).'<input required name="'.e($n).'" type="'.e($type).'" value="'.e($value).'"></label>';
}
function select($n,$values) {
    echo '<select name="'.e($n).'">';
    foreach ($values as $v)echo '<option>'.e($v).'</option>';
    echo '</select>';
}
function btn($s) {
    echo '<button class="primary">'.e($s).'</button>
</form>';
}
function notify($u,$t,$m) {
    q('INSERT INTO notifications(user_id,title,message) VALUES(?,?,?)',[$u,$t,$m]);
}
$_SESSION['csrf']??=bin2hex(random_bytes(32));

/* =========================================
   APPLICATION INITIALIZATION
========================================= */

$db = null;
$error = '';
$me = null;
$p = $page ?? 'Home';

// Establish database connection
require __DIR__ . '/db.php';


/* =========================================
   USER AUTHENTICATION
========================================= */

// Retrieve the signed-in user's information
if ($db && !empty($_SESSION['uid'])) {

    $statement = $db->prepare(
        'SELECT id, name, email, role, created_at
         FROM users
         WHERE id = ?'
    );

    $statement->execute([
        $_SESSION['uid']
    ]);

    $me = $statement->fetch(PDO::FETCH_ASSOC) ?: null;

    // Remove invalid sessions
    if (!$me) {
        unset($_SESSION['uid']);
    }
}

// Initialize user permissions
$uid = (int) ($me['id'] ?? 0);
$admin = ($me['role'] ?? '') === 'admin';

require __DIR__.'/actions.php';
$pref=$uid&&$db?q('SELECT * FROM user_preferences WHERE user_id=?',[$uid])->fetch():null;
// Return all matching database records.
function rows($sql, $parameters = []) {
    return q($sql, $parameters)->fetchAll(PDO::FETCH_ASSOC);
}
function card($title,$body) {
    echo '<article class="panel">
<h3>'.e($title).'</h3>
<p>'.e($body).'</p>
</article>';
}
function ident($id) {
    echo '<input type="hidden" name="id" value="'.(int)$id.'">';
}
