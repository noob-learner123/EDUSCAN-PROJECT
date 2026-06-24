<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success'=>false,'message'=>'POST required']); exit; }

$name     = trim($_POST['name']     ?? '');
$age      = intval($_POST['age']    ?? 0);
$gender   = trim($_POST['gender']   ?? '');
$course   = trim($_POST['course']   ?? '');
$semester = intval($_POST['semester'] ?? 0);
$email    = trim($_POST['email']    ?? '');
$phone    = trim($_POST['phone']    ?? '');
$city     = trim($_POST['city']     ?? '');
$street   = trim($_POST['street']   ?? '');
$country  = trim($_POST['country']  ?? 'Nepal');

if (!$name || !$gender || !$course || !$semester) {
    echo json_encode(['success'=>false,'message'=>'Required fields missing']); exit;
}

try {
    $db = getDB();

    // Generate unique SID
    do {
        $sid = 'S' . str_pad(rand(10000, 99999), 5, '0', STR_PAD_LEFT);
        $exists = $db->prepare("SELECT COUNT(*) FROM students WHERE sid = ?");
        $exists->execute([$sid]);
    } while ($exists->fetchColumn() > 0);

    // Handle photo upload
    $photoFilename = '';
    if (!empty($_FILES['photo']['tmp_name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','webp'])) {
            $photoFilename = $sid . '_face.' . $ext;
            $dest = UPLOAD_DIR . $photoFilename;
            if (!move_uploaded_file($_FILES['photo']['tmp_name'], $dest)) {
                $photoFilename = '';
            }
        }
    }

    $stmt = $db->prepare("
        INSERT INTO students (sid, name, age, gender, course, semester, email, phone, city, street, country, photo)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$sid, $name, $age, $gender, $course, $semester, $email, $phone, $city, $street, $country, $photoFilename]);

    echo json_encode([
        'success'  => true,
        'sid'      => $sid,
        'name'     => $name,
        'age'      => $age,
        'gender'   => $gender,
        'course'   => $course,
        'semester' => $semester,
        'photo'    => $photoFilename,
    ]);

} catch (PDOException $e) {
    echo json_encode(['success'=>false,'message'=>'DB error: '.$e->getMessage()]);
}
