<?php
// ── get_students.php ──────────────────────────────────────────
// Route all simple endpoints through one file using ?action=
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once 'db_config.php';
require_once 'xml_helper.php';

try { $db = getDB(); }
catch (Exception $e) { echo json_encode(['success'=>false,'message'=>$e->getMessage()]); exit; }

$rows = $db->query("SELECT sid,name,age,gender,course,semester,email,phone,city,street,country,photo FROM students ORDER BY name")->fetchAll();
echo json_encode(['success'=>true,'students'=>$rows]);
