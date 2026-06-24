<?php
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="attendance_'.date('Ymd_His').'.csv"');
require_once 'db_config.php';

$course   = trim($_GET['course']   ?? '');
$semester = trim($_GET['semester'] ?? '');
$view     = trim($_GET['view']     ?? 'today');

try {
    $db  = getDB();
    $day = $db->query("SELECT * FROM days WHERE active=1 ORDER BY id DESC LIMIT 1")->fetch();
    $days = $db->query("SELECT * FROM days ORDER BY day_number ASC")->fetchAll();

    $where=[]; $params=[];
    if ($course)   { $where[]='s.course=?';   $params[]=$course; }
    if ($semester) { $where[]='s.semester=?'; $params[]=$semester; }
    $sql = "SELECT s.* FROM students s";
    if ($where) $sql .= ' WHERE '.implode(' AND ',$where);
    $sql .= ' ORDER BY s.course,s.semester,s.name';
    $stmt=$db->prepare($sql); $stmt->execute($params);
    $students=$stmt->fetchAll();

    $out = fopen('php://output','w');
    $headers = ['SID','Name','Course','Semester','Gender','Age'];
    if ($view==='today') { $headers[]='Today Status'; $headers[]='Time'; }
    else { foreach($days as $d) $headers[]='Day '.$d['day_number'].' ('.$d['date'].')'; $headers[]='Present'; $headers[]='Total'; $headers[]='%'; }
    fputcsv($out,$headers);

    foreach ($students as $s) {
        $row = [$s['sid'],$s['name'],$s['course'],$s['semester'],$s['gender'],$s['age']];
        if ($view==='today') {
            $st='Absent'; $tm='';
            if ($day) {
                $chk=$db->prepare("SELECT scanned_at FROM attendance WHERE sid=? AND day_id=?"); $chk->execute([$s['sid'],$day['id']]);
                $r=$chk->fetch(); if($r){$st='Present';$tm=date('h:i A',strtotime($r['scanned_at']));}
            }
            $row[]=$st; $row[]=$tm;
        } else {
            $pc=$db->prepare("SELECT COUNT(*) FROM attendance WHERE sid=?"); $pc->execute([$s['sid']]);
            $present=(int)$pc->fetchColumn();
            foreach($days as $d){
                $chk=$db->prepare("SELECT scanned_at FROM attendance WHERE sid=? AND day_id=?"); $chk->execute([$s['sid'],$d['id']]);
                $r=$chk->fetch(); $row[]=$r?date('h:i A',strtotime($r['scanned_at'])):'Absent';
            }
            $tot=count($days); $row[]=$present; $row[]=$tot; $row[]=$tot>0?round($present/$tot*100).'%':'0%';
        }
        fputcsv($out,$row);
    }
    fclose($out);
} catch (Exception $e) { echo 'Error: '.$e->getMessage(); }
