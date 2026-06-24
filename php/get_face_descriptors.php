<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once 'db_config.php';

try {
    $db = getDB();
    $rows = $db->query("SELECT sid, name, course, semester, gender, age, photo FROM students WHERE photo != '' ORDER BY name")->fetchAll();
    echo json_encode(['success' => true, 'students' => $rows]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
