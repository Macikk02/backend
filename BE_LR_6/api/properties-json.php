<?php
require_once('../app/dbconnect.php');
require_once('../app/ImagerPropertyList.php');
header('Content-Type: application/json; charset=utf-8');
session_start();
if(!isset($_SESSION['user'])){
  echo json_encode(array("login"=>false));
  die();
}
$ipList=new ImagerPropertyList();
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $ipData = json_decode(file_get_contents('php://input'), TRUE);
    $ipList->addToDatabase($conn, $ipData);

} else if($_SERVER['REQUEST_METHOD'] == "PUT"){
    $ipData = json_decode(file_get_contents('php://input'), TRUE);
    $ipList->updateDatabaseRecord($conn, $ipData);

} else if($_SERVER['REQUEST_METHOD'] == "DELETE"){
    $ipData = json_decode(file_get_contents('php://input'), TRUE);
    if(isset($ipData['id'])) {
        $ipList->deleteFromDatabaseById($conn, $ipData['id']);
    }
}
$ipList->getAllFromDatabase($conn);
echo $ipList->exportAsJSON();