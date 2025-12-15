<?php
header('Content-Type: application/json; charset=utf-8');
session_start();
if(!isset($_SESSION['user'])){
  echo json_encode(array("login"=>false));
  die();
}
require_once('../app/ThermalImagerList.php');
$tiList=new ThermalImagerList();
$tiList->readFromFile();
if($_SERVER['REQUEST_METHOD']=="POST"){
    $tiData=json_decode(file_get_contents('php://input'), TRUE);
    $tiList->add($tiData);
    $tiList->saveToFile();
} else if($_SERVER['REQUEST_METHOD']=="PUT"){
    $tiData=json_decode(file_get_contents('php://input'), TRUE);
    $tiList->update($tiData);
    $tiList->saveToFile();
}else if($_SERVER['REQUEST_METHOD']=="DELETE"){
    $tiData=json_decode(file_get_contents('php://input'), TRUE);
    $tiList->delete($tiData['id']);
    $tiList->saveToFile();
}
echo $tiList->exportAsJSON();