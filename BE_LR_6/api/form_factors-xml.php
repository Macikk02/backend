<?php
require_once('../app/FormFactorList.php');
header('Content-Type: text/xml; charset=utf-8');
session_start();
if(!isset($_SESSION['user'])){
  echo json_encode(array("login"=>false));
  die();
}
$ffList=new FormFactorList();
$row=0;
if (($handle = fopen("../data/form_factors.csv", "r")) != FALSE) {
	while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
		if ($row>0){
			$dataArray=array('name'=>$data[0]);
			$ffList->add($dataArray);
		}
		$row++;
	}
	fclose($handle) ;
}
echo $ffList->exportAsXML();