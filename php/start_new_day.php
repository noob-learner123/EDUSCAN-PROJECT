<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once 'db_config.php';
require_once 'xml_helper.php';

if ($_SERVER['REQUEST_METHOD']!=='POST'){echo json_encode(['success'=>false,'message'=>'POST required']);exit;}
try {
    $db = getDB();
    // Deactivate all
    $db->exec("UPDATE days SET active=0");
    $num = (int)$db->query("SELECT COUNT(*) FROM days")->fetchColumn() + 1;
    $col = 'day_'.date('Ymd').'_'.$num;
    $ins = $db->prepare("INSERT INTO days (day_number,date,col_name,active) VALUES (?,CURDATE(),?,1)");
    $ins->execute([$num, $col]);
    $newId = $db->lastInsertId();
    // Sync XML
    syncXmlFromMySQL();
    echo json_encode(['success'=>true,'day_number'=>$num,'col_name'=>$col,'id'=>$newId]);
} catch (PDOException $e) {
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}
