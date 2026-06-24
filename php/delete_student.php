<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once 'db_config.php';
require_once 'xml_helper.php';
if ($_SERVER['REQUEST_METHOD']!=='POST'){echo json_encode(['success'=>false,'message'=>'POST required']);exit;}
$sid=trim($_POST['sid']??'');if(!$sid){echo json_encode(['success'=>false,'message'=>'SID required']);exit;}
try{
    $db=getDB();
    // Get photo filename to delete file
    $r=$db->prepare("SELECT photo FROM students WHERE sid=?"); $r->execute([$sid]);
    $row=$r->fetch();
    if($row && $row['photo']) {
        $f=UPLOAD_DIR.$row['photo'];
        if(file_exists($f)) unlink($f);
    }
    $db->prepare("DELETE FROM attendance WHERE sid=?")->execute([$sid]);
    $db->prepare("DELETE FROM students WHERE sid=?")->execute([$sid]);
    xmlRemoveStudent($sid);
    echo json_encode(['success'=>true]);
}catch(PDOException $e){echo json_encode(['success'=>false,'message'=>$e->getMessage()]);}
