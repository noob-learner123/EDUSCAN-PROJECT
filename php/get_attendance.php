<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once 'db_config.php';

$course   = trim($_GET['course']   ?? '');
$semester = trim($_GET['semester'] ?? '');
$view     = trim($_GET['view']     ?? 'today');

try {
    $db  = getDB();
    $day = $db->query("SELECT * FROM days WHERE active=1 ORDER BY id DESC LIMIT 1")->fetch();

    // Build student query
    $where = []; $params = [];
    if ($course)   { $where[] = 's.course=?';   $params[] = $course;   }
    if ($semester) { $where[] = 's.semester=?'; $params[] = $semester; }
    $sql = "SELECT s.sid,s.name,s.course,s.semester,s.gender FROM students s";
    if ($where) $sql .= ' WHERE '.implode(' AND ',$where);
    $sql .= ' ORDER BY s.course,s.semester,s.name';
    $stmt = $db->prepare($sql); $stmt->execute($params);
    $students = $stmt->fetchAll();

    // Total days
    $totalDays = (int)$db->query("SELECT COUNT(*) FROM days")->fetchColumn();

    $results = [];
    foreach ($students as $s) {
        $sid = $s['sid'];

        // Today's status
        $todayStatus = 'Absent'; $todayTime = '';
        if ($day) {
            $chk = $db->prepare("SELECT scanned_at FROM attendance WHERE sid=? AND day_id=?");
            $chk->execute([$sid, $day['id']]);
            $row = $chk->fetch();
            if ($row) { $todayStatus = 'Present'; $todayTime = date('h:i A', strtotime($row['scanned_at'])); }
        }

        // Overall %
        $presentCount = (int)$db->prepare("SELECT COUNT(*) FROM attendance WHERE sid=?")->execute([$sid]) ? 0 : 0;
        $pc = $db->prepare("SELECT COUNT(*) FROM attendance WHERE sid=?"); $pc->execute([$sid]);
        $presentCount = (int)$pc->fetchColumn();
        $pct = $totalDays > 0 ? round(($presentCount / $totalDays) * 100) : 0;

        $results[] = [
            'sid'          => $sid,
            'name'         => $s['name'],
            'course'       => $s['course'],
            'semester'     => $s['semester'],
            'gender'       => $s['gender'],
            'status'       => $todayStatus,
            'today_status' => $todayStatus,
            'time'         => $todayTime,
            'present'      => $presentCount,
            'total'        => $totalDays,
            'pct'          => $pct,
        ];
    }

    echo json_encode(['success'=>true,'records'=>$results]);
} catch (PDOException $e) {
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}
