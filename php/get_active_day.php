<?php
// get_active_day.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once 'db_config.php';
try {
    $db  = getDB();
    $day = $db->query("SELECT * FROM days WHERE active=1 ORDER BY id DESC LIMIT 1")->fetch();
    if ($day) {
        echo json_encode([
            'success'    => true,
            'label'      => 'Day '.$day['day_number'].' — '.date('l, F j Y', strtotime($day['date'])),
            'date'       => $day['date'],
            'col_name'   => $day['col_name'],
            'day_number' => $day['day_number'],
        ]);
    } else {
        echo json_encode(['success'=>false,'message'=>'No active day']);
    }
} catch (PDOException $e) {
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}
