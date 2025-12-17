<?php
require_once('../models/FormFactorList.php');
header('Content-Type: application/json; charset=utf-8');
if(!isset($_SESSION['user'])){
  echo json_encode(array("login"=>false));
  die();
}
$ffList=new FormFactorList();
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $ffData = json_decode(file_get_contents('php://input'), TRUE);
    $ffList->addToDatabase($conn, $ffData);
    
} else if($_SERVER['REQUEST_METHOD'] == "PUT"){
    $ffData = json_decode(file_get_contents('php://input'), TRUE);
    $ffList->updateDatabaseRecord($conn, $ffData);
    
} else if($_SERVER['REQUEST_METHOD'] == "DELETE"){
    $ffData = json_decode(file_get_contents('php://input'), TRUE);
    if(isset($ffData['id'])) {
        $ffList->deleteFromDatabaseById($conn, $ffData['id']);
    }
}
$ffList->getAllFromDatabase($conn); 
echo $ffList->exportAsJSON();
