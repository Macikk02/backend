<?php
header('Content-Type: application/json; charset=utf-8');
session_start();
if(!isset($_SESSION['user'])){
  echo json_encode(array("login"=>false));
  die();
}
require_once('../app/FormFactorList.php');
$ffList=new FormFactorList();
$ffList->readFromFile();
if($_SERVER['REQUEST_METHOD']=="POST"){
    $ffData=json_decode(file_get_contents('php://input'), TRUE);
    $ffList->add($ffData);
    $ffList->saveToFile();
} else if($_SERVER['REQUEST_METHOD']=="PUT"){
    $ffData=json_decode(file_get_contents('php://input'), TRUE);
    $ffList->update($ffData);
    $ffList->saveToFile();
}else if($_SERVER['REQUEST_METHOD']=="DELETE"){
    $ffData=json_decode(file_get_contents('php://input'), TRUE);
    $ffList->delete($ffData['id']);
    $ffList->saveToFile();
}
echo $ffList->exportAsJSON();