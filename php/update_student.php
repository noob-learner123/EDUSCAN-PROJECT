<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once 'db_config.php';
if ($_SERVER['REQUEST_METHOD']!=='POST'){echo json_encode(['success'=>false,'message'=>'POST required']);exit;}
$sid=trim($_POST['sid']??'');if(!$sid){echo json_encode(['success'=>false,'message'=>'SID required']);exit;}
try{
    $db=getDB();
    $stmt=$db->prepare("UPDATE students SET name=?,age=?,gender=?,course=?,semester=?,phone=? WHERE sid=?");
    $stmt->execute([trim($_POST['name']??''),intval($_POST['age']??0),trim($_POST['gender']??''),
        trim($_POST['course']??''),intval($_POST['semester']??0),trim($_POST['phone']??''),$sid]);
    echo json_encode(['success'=>true]);
}catch(PDOException $e){echo json_encode(['success'=>false,'message'=>$e->getMessage()]);}
