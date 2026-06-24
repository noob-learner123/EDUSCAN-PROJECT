<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once 'db_config.php';
try {
    $db    = getDB();
    $total = (int)$db->query("SELECT COUNT(*) FROM students")->fetchColumn();
    $days  = $db->query("SELECT * FROM days ORDER BY day_number DESC")->fetchAll();
    $out   = [];
    foreach ($days as $d) {
        $p = $db->prepare("SELECT COUNT(*) FROM attendance WHERE day_id=?"); $p->execute([$d['id']]);
        $present = (int)$p->fetchColumn();
        $out[] = [
            'day_number' => $d['day_number'],
            'date'       => date('D, M j Y', strtotime($d['date'])),
            'present'    => $present,
            'absent'     => $total - $present,
            'total'      => $total,
            'active'     => $d['active'],
        ];
    }
    echo json_encode(['success'=>true,'days'=>$out]);
} catch (PDOException $e) {
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}
