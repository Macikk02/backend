<?php
require_once('../FormFactorList.php');
header('Content-Type: application/json; charset=utf-8');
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
echo $ffList->exportAsJSON();