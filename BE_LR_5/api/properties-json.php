<?php
header('Content-Type: application/json; charset=utf-8');
session_start();
if(!isset($_SESSION['user'])){
  echo json_encode(array("login"=>false));
  die();
}
require_once('../app/ImagerPropertyList.php');
$ipList=new ImagerPropertyList();
$ipList->readFromFile();
if($_SERVER['REQUEST_METHOD']=="POST"){
    $ipData=json_decode(file_get_contents('php://input'), TRUE);
    $ipList->add($ipData);
    $ipList->saveToFile();
} else if($_SERVER['REQUEST_METHOD']=="PUT"){
    $ipData=json_decode(file_get_contents('php://input'), TRUE);
    $ipList->update($ipData);
    $ipList->saveToFile();
}else if($_SERVER['REQUEST_METHOD']=="DELETE"){
    $ipData=json_decode(file_get_contents('php://input'), TRUE);
    $ipList->delete($ipData['id']);
    $ipList->saveToFile();
}
echo $ipList->exportAsJSON();