<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once 'db_config.php';
try {
    $db  = getDB();
    $day = $db->query("SELECT * FROM days WHERE active=1 ORDER BY id DESC LIMIT 1")->fetch();
    if (!$day) { echo json_encode(['success'=>true,'records'=>[]]); exit; }

    $rows = $db->prepare("
        SELECT a.sid, a.scanned_at, s.name, s.photo
        FROM attendance a
        JOIN students s ON s.sid = a.sid
        WHERE a.day_id = ?
        ORDER BY a.scanned_at DESC
    ");
    $rows->execute([$day['id']]);
    $records = $rows->fetchAll();

    $out = array_map(fn($r) => [
        'sid'   => $r['sid'],
        'name'  => $r['name'],
        'photo' => $r['photo'],
        'time'  => date('h:i A', strtotime($r['scanned_at'])),
    ], $records);

    echo json_encode(['success'=>true,'records'=>$out]);
} catch (PDOException $e) {
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}
