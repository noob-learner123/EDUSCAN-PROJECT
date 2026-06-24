<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once 'db_config.php';
require_once 'xml_helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success'=>false,'message'=>'POST required']); exit; }

$sid = strtoupper(trim($_POST['sid'] ?? ''));
if (!$sid) { echo json_encode(['success'=>false,'message'=>'No SID provided']); exit; }

try {
    $db = getDB();

    // Find student
    $s = $db->prepare("SELECT * FROM students WHERE sid = ?");
    $s->execute([$sid]);
    $student = $s->fetch();
    if (!$student) { echo json_encode(['success'=>false,'message'=>"Student '$sid' not found"]); exit; }

    // Get active day
    $day = $db->query("SELECT * FROM days WHERE active = 1 ORDER BY id DESC LIMIT 1")->fetch();
    if (!$day) { echo json_encode(['success'=>false,'message'=>'No active attendance session. Ask admin to start a new day.']); exit; }

    $timestamp = date('Y-m-d H:i:s');

    // Check already marked
    $chk = $db->prepare("SELECT scanned_at FROM attendance WHERE sid = ? AND day_id = ?");
    $chk->execute([$sid, $day['id']]);
    $existing = $chk->fetch();

    if ($existing) {
        echo json_encode([
            'success' => false,
            'already' => true,
            'time'    => date('h:i A', strtotime($existing['scanned_at'])),
            'message' => 'Already marked',
            'student' => ['sid'=>$student['sid'],'name'=>$student['name'],'course'=>$student['course'],
                          'semester'=>$student['semester'],'gender'=>$student['gender'],'photo'=>$student['photo']],
        ]);
        exit;
    }

    // Insert attendance record
    $ins = $db->prepare("INSERT INTO attendance (sid, day_id, col_name, scanned_at) VALUES (?, ?, ?, ?)");
    $ins->execute([$sid, $day['id'], $day['col_name'], $timestamp]);

    // Mirror to XML log
    xmlMarkAttendance($sid, (int)$day['id'], $day['col_name'], $timestamp);

    echo json_encode([
        'success' => true,
        'time'    => date('h:i A'),
        'student' => ['sid'=>$student['sid'],'name'=>$student['name'],'course'=>$student['course'],
                      'semester'=>$student['semester'],'gender'=>$student['gender'],'photo'=>$student['photo'],'age'=>$student['age']],
    ]);

} catch (PDOException $e) {
    echo json_encode(['success'=>false,'message'=>'DB error: '.$e->getMessage()]);
}
