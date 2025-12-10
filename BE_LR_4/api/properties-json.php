<?php
require_once('../ImagerPropertyList.php');
header('Content-Type: application/json; charset=utf-8');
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
echo $ipList->exportAsJSON();