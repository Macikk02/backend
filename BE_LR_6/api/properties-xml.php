<?php
require_once('../app/ImagerPropertyList.php');
header('Content-Type: text/xml; charset=utf-8');
session_start();
if(!isset($_SESSION['user'])){
  echo json_encode(array("login"=>false));
  die();
}
$ipList=new ImagerPropertyList();
$row=0;
if (($handle = fopen("../data/properties.csv", "r")) != FALSE) {
	while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
		if ($row>0){
			$dataArray=array('name'=>$data[0], 'units' => $data[1]);
			$ipList->add($dataArray);
		}
		$row++;
	}
	fclose($handle) ;
}
echo $ipList->exportAsXML();