<?php
try {
    $c=require (is_file(dirname(__DIR__).'/config.php')?dirname(__DIR__).'/config.php':dirname(__DIR__).'/config.example.php');
    foreach (['host','port','name','user','password','ca'] as $k) {
        $v=getenv('DB_'.strtoupper($k));
        if ($v!==false)$c[$k]=$v;
    }
    $opts=[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false];
    if ($c['ca']) {
        $opts[PDO::MYSQL_ATTR_SSL_CA]=$c['ca'];
        $opts[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT]=true;
    }
    $db=new PDO('mysql:host='.$c['host'].';port='.$c['port'].';dbname='.$c['name'].';charset=utf8mb4',$c['user'],$c['password'],$opts);
    $db->exec("SET time_zone = '-04:00'");
    if (isset($_SESSION['uid']))$me=q('SELECT id,name,email,role FROM users WHERE id=?',[$_SESSION['uid']])->fetch(PDO::FETCH_ASSOC);
}catch(Throwable $x) {
    $error='Database unavailable. Check the setup instructions and configuration.';
    $db=null;
}
