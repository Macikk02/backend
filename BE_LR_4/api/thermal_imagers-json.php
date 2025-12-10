<?php
require_once('../ThermalImagerList.php');
header('Content-Type: application/json; charset=utf-8');
$tiList=new ThermalImagerList();
$row=0;
if (($handle = fopen("../data/thermal_imagers.csv", "r")) != FALSE) {
	while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
		if ($row>0){
			$dataArray=array('manufacturer'=>$data[0], 'model' => $data[1], 'form_factor' => $data[2], 'properties' => $data[3]);
			$tiList->add($dataArray);
		}
		$row++;
	}
	fclose($handle) ;
}
echo $tiList->exportAsJSON();