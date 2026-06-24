<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once 'db_config.php';
try {
    $db    = getDB();
    $total = $db->query("SELECT COUNT(*) FROM students")->fetchColumn();
    $day   = $db->query("SELECT * FROM days WHERE active=1 ORDER BY id DESC LIMIT 1")->fetch();

    $present = 0;
    $recent  = [];
    if ($day) {
        $present = $db->prepare("SELECT COUNT(*) FROM attendance WHERE day_id=?");
        $present->execute([$day['id']]);
        $present = (int)$present->fetchColumn();

        $r = $db->prepare("
            SELECT a.sid, a.scanned_at, s.name, s.photo
            FROM attendance a JOIN students s ON s.sid=a.sid
            WHERE a.day_id=? ORDER BY a.scanned_at DESC LIMIT 6
        ");
        $r->execute([$day['id']]);
        $recent = array_map(fn($x)=>['sid'=>$x['sid'],'name'=>$x['name'],'photo'=>$x['photo'],'time'=>date('h:i A',strtotime($x['scanned_at']))], $r->fetchAll());
    }

    echo json_encode([
        'success'    => true,
        'total'      => $total,
        'present'    => $present,
        'absent'     => $total - $present,
        'day_number' => $day['day_number'] ?? '—',
        'day_date'   => $day ? date('M j, Y', strtotime($day['date'])) : '—',
        'recent'     => $recent,
    ]);
} catch (PDOException $e) {
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}
