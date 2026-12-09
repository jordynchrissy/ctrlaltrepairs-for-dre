<?php
if ($_SERVER['REQUEST_METHOD']==='POST'&&$db) {
    try {
        if (!hash_equals($_SESSION['csrf'],field('csrf')))throw new Exception('Session expired. Refresh and retry.');
        $a=field('action');
        if (!in_array($a,['register','login','contact'])&&!$uid)throw new Exception('Sign in first.');
        if (str_starts_with($a,'admin_')&&!$admin)throw new Exception('Access denied.');
        $id=(int)field('id');
        $service=field('service');
        if (in_array($a,['repair','book','reschedule'])&&!isset($prices[$service]))throw new Exception('Choose a valid service.');
        switch ($a) {
            case 'register':
                if (!filter_var(field('email'),FILTER_VALIDATE_EMAIL)||strlen(field('password'))<8||!field('name'))throw new Exception('Enter a valid email, name and password of at least 8 characters.');
            q('INSERT INTO users(name,email,password) VALUES(?,?,?)',[field('name'),field('email'),password_hash(field('password'),PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['uid']=$db->lastInsertId();
            go('My Account');
            case 'login':
                $u=q('SELECT * FROM users WHERE email=?',[field('email')])->fetch();
            if (!$u||!password_verify(field('password'),$u['password']))throw new Exception('Incorrect email or password.');
            session_regenerate_id(true);
            $_SESSION['uid']=$u['id'];
            go('My Account');
            case 'logout':
                session_destroy();
            go('Home');
            case 'contact':
                if (!filter_var(field('email'),FILTER_VALIDATE_EMAIL)||!field('message'))throw new Exception('Enter a valid email and message.');
            q('INSERT INTO messages(user_id,name,email,subject,message) VALUES(?,?,?,?,?)',[$uid?:null,field('name'),field('email'),field('subject'),field('message')]);
            break;
            case 'repair':
                if (!field('description')||!in_array(field('payment'),['pay_after_repair','cash_on_collection']))throw new Exception('Complete the request.');
            q('INSERT INTO service_requests(user_id,service,description,payment_preference) VALUES(?,?,?,?)',[$uid,$service,field('description'),field('payment')]);
            notify($uid,'Repair request received','Your repair reference is CAR-'.date('Y').'-'.str_pad($db->lastInsertId(),4,'0',STR_PAD_LEFT));
            go('Dashboard');
            case 'profile':
                if (!filter_var(field('email'),FILTER_VALIDATE_EMAIL)||!field('name'))throw new Exception('Invalid profile.');
            q('UPDATE users SET name=?,email=? WHERE id=?',[field('name'),field('email'),$uid]);
            break;
            case 'password':
                $hash=q('SELECT password FROM users WHERE id=?',[$uid])->fetchColumn();
            if (!password_verify(field('old'),$hash)||strlen(field('password'))<8)throw new Exception('Check current password and use at least 8 characters.');
            q('UPDATE users SET password=? WHERE id=?',[password_hash(field('password'),PASSWORD_DEFAULT),$uid]);
            break;
            case 'prefs':
                q('INSERT INTO user_preferences(user_id,theme,animations,cursor_effects) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE theme=VALUES(theme),animations=VALUES(animations),cursor_effects=VALUES(cursor_effects)',[$uid,'dark',isset($_POST['animations'])?1:0,isset($_POST['cursor'])?1:0]);
            break;
            case 'read':
                q('UPDATE notifications SET read_at=NOW() WHERE user_id=?',[$uid]);
            break;
            case 'book':
            case 'reschedule':
                $db->beginTransaction();
            $slot=q('SELECT * FROM booking_slots WHERE id=? AND blocked=0 AND TIMESTAMP(appointment_date,appointment_time)>NOW() FOR UPDATE',[(int)field('slot')])->fetch();
            if (!$slot)throw new Exception('Slot unavailable.');
            if ($a==='reschedule') {
                if (!q("UPDATE appointments SET status='Cancelled' WHERE id=? AND user_id=? AND status IN ('Requested','Confirmed')",[$id,$uid])->rowCount())throw new Exception('Booking unavailable.');
            }
            q('INSERT INTO appointments(user_id,slot_id,service) VALUES(?,?,?)',[$uid,$slot['id'],$service]);
            notify($uid,'Appointment requested','Your booking is awaiting confirmation.');
            $db->commit();
            go('Dashboard');
            case 'cancel':
                q("UPDATE appointments SET status='Cancelled' WHERE id=? AND user_id=? AND status IN ('Requested','Confirmed')",[$id,$uid]);
            break;
            case 'admin_schedule':
                $start=field('start');
            $end=field('end');
            $duration=(int)field('duration');
            $days=array_map('intval',$_POST['days']??[]);
            if (!preg_match('/^\d{2}:\d{2}$/',$start)||!preg_match('/^\d{2}:\d{2}$/',$end)||$start>=$end||$duration<15||$duration>240||!$days)throw new Exception('Invalid schedule.');
            q('DELETE FROM booking_slots WHERE appointment_date>=CURDATE() AND blocked=0 AND id NOT IN (SELECT slot_id FROM appointments)');
            q('INSERT INTO business_schedule(id,days,start_time,end_time,duration) VALUES(1,?,?,?,?) ON DUPLICATE KEY UPDATE days=VALUES(days),start_time=VALUES(start_time),end_time=VALUES(end_time),duration=VALUES(duration)',[implode(',',$days),$start,$end,$duration]);
            break;
            case 'admin_notify':
                if (!field('title')||!field('message'))throw new Exception('Enter a title and message.');
            $targets=$id? q("SELECT id FROM users WHERE id=? AND role='customer'",[$id])->fetchAll(PDO::FETCH_COLUMN):q("SELECT id FROM users WHERE role='customer'")->fetchAll(PDO::FETCH_COLUMN);
            $db->beginTransaction();
            foreach ($targets as $target)notify($target,field('title'),field('message'));
            $db->commit();
            break;
            case 'admin_reply':
                $owner=q('SELECT user_id FROM messages WHERE id=?',[$id])->fetchColumn();
            if (!$owner||!field('message'))throw new Exception('Only registered customer replies are supported here.');
            $db->beginTransaction();
            q('INSERT INTO message_replies(message_id,author_id,message) VALUES(?,?,?)',[$id,$uid,field('message')]);
            notify($owner,'New reply','You have a reply to your contact message.');
            $db->commit();
            break;
            case 'admin_slot':
                q('INSERT INTO booking_slots(appointment_date,appointment_time) VALUES(?,?)',[field('date'),field('time')]);
            break;
            case 'admin_block':
                q('UPDATE booking_slots SET blocked=NOT blocked WHERE id=?',[$id]);
            break;
            case 'admin_repair':
                $s=field('status');
            if (!in_array($s,['Pending','Ongoing','Completed','Cancelled']))throw new Exception('Invalid status.');
            $db->beginTransaction();
            $u=q('SELECT user_id FROM service_requests WHERE id=? FOR UPDATE',[$id])->fetchColumn();
            q('UPDATE service_requests SET status=? WHERE id=?',[$s,$id]);
            q('INSERT INTO repair_updates(request_id,status,message) VALUES(?,?,?)',[$id,$s,field('message')]);
            notify($u,'Repair update',$s.' — '.field('message'));
            $db->commit();
            break;
            case 'admin_note':
                q('INSERT INTO repair_notes(request_id,author_id,note) VALUES(?,?,?)',[$id,$uid,field('note')]);
            break;
            case 'admin_message':
                if (in_array(field('state'),['read','unread','archived']))q('UPDATE messages SET state=? WHERE id=?',[field('state'),$id]);
            break;
            case 'admin_booking':
                if (!in_array(field('status'),['Confirmed','Cancelled','Completed']))throw new Exception('Invalid status.');
            $db->beginTransaction();
            $u=q("SELECT user_id FROM appointments WHERE id=? AND status IN ('Requested','Confirmed') FOR UPDATE",[$id])->fetchColumn();
            if (!$u)throw new Exception('Booking no longer active.');
            q('UPDATE appointments SET status=? WHERE id=?',[field('status'),$id]);
            notify($u,'Appointment update',field('status'));
            $db->commit();
            break;
        }
        $_SESSION['flash']='Saved successfully.';
        go($p);
    }catch(Throwable $x) {
        if ($db->inTransaction())$db->rollBack();
        $error=$x instanceof PDOException?'Unable to save. The email or appointment slot may already be in use.':$x->getMessage();
    }
}
