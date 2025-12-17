<?php
require_once('../models/ThermalImagerList.php');
require_once('../models/ImagerPropertyList.php');
header('Content-Type: application/json; charset=utf-8');
if(!isset($_SESSION['user'])){
  echo json_encode(array("login"=>false));
  die();
}
$tiList=new ThermalImagerList();
$ipList=new ImagerPropertyList();
if ($_SERVER['REQUEST_METHOD'] == "GET" && isset($_GET['query'])) {
    $tiList->getBySearchQuery($conn, $_GET['query']);
    echo $tiList->exportAsJSON();
    die(); 
}
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $prodId = $tiList->addProducerToDatabase($conn, array('value' => $tiData['manufacturer']));
    $rangeVal = '0'; $zoomVal = '0';
    $allProps = $ipList->exportAsAssocArrays();
    
    foreach($allProps as $prop) {
        $inputName = 'param' . $prop['id']; 
        if(isset($tiData[$inputName])) {
            if(trim($prop['name']) == 'Дальність') $rangeVal = $tiData[$inputName];
            elseif(trim($prop['name']) == 'Збільшення') $zoomVal = $tiData[$inputName];
        }
    }
    $rangeId = $tiList->addMaxRangeToDatabase($conn, array('value' => $rangeVal));
    $zoomId = $tiList->addOpticExpanceToDatabase($conn, array('value' => $zoomVal));
    $newData = array(
        'model' => $tiData['model'],
        'producer_id' => $prodId,
        'form_factor_id' => $tiData['form_factor'],
        'max_range_id' => $rangeId,
        'optic_expance_id' => $zoomId
    );
    $tiList->addToDatabase($conn, $newData);

} else if($_SERVER['REQUEST_METHOD'] == "PUT"){
    $prodId = $tiList->addProducerToDatabase($conn, array('value' => $tiData['manufacturer']));
    
    $rangeVal = '0'; $zoomVal = '0';
    $allProps = $ipList->exportAsAssocArrays();
    foreach($allProps as $prop) {
        $inputName = 'param' . $prop['id']; 
        if(isset($tiData[$inputName])) {
            if(trim($prop['name']) == 'Дальність') $rangeVal = $tiData[$inputName];
            elseif(trim($prop['name']) == 'Збільшення') $zoomVal = $tiData[$inputName];
        }
    }
    
    $rangeId = $tiList->addMaxRangeToDatabase($conn, array('value' => $rangeVal));
    $zoomId = $tiList->addOpticExpanceToDatabase($conn, array('value' => $zoomVal));
    
    $updateData = array(
        'id' => $tiData['id'],
        'model' => $tiData['model'],
        'producer_id' => $prodId,
        'form_factor_id' => $tiData['form_factor'],
        'max_range_id' => $rangeId,
        'optic_expance_id' => $zoomId
    );
    $tiList->updateDatabaseRecord($conn, $updateData);

} else if($_SERVER['REQUEST_METHOD'] == "DELETE"){
    if(isset($_GET['id'])){
        $tiList->deleteFromDatabaseById($conn, $_GET['id']);
    } elseif(isset($tiData['id'])){
        $tiList->deleteFromDatabaseById($conn, $tiData['id']);
    }
}
$tiList->getAllFromDatabase($conn);
echo $tiList->exportAsJSON();