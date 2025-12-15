<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once('./BaseList.php');
require_once('./FormFactorList.php');
require_once('./ImagerPropertyList.php');
require_once('./ThermalImagerList.php');

$ffList=new FormFactorList();
$row=0;
if (($handle = fopen("./data/form_factors.csv", "r")) != FALSE) {
	while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
		if ($row>0){
			$dataArray=array('name'=>$data[0]);
			$ffList->add($dataArray);
		}
		$row++;
	}
	fclose($handle) ;
}
$ffList->display();

$ipList=new ImagerPropertyList();
$row=0;
if (($handle = fopen("./data/properties.csv", "r")) != FALSE) {
	while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
		if ($row>0){
			$dataArray=array('name'=>$data[0], 'units' => $data[1]);
			$ipList->add($dataArray);
		}
		$row++;
	}
	fclose($handle) ;
}
$ipList->display();

$tiList=new ThermalImagerList();
$row=0;
if (($handle = fopen("./data/thermal_imagers.csv", "r")) != FALSE) {
	while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
		if ($row>0){
			$dataArray=array('manufacturer'=>$data[0], 'model' => $data[1], 'form_factor' => $data[2], 'properties' => $data[3]);
			$tiList->add($dataArray);
		}
		$row++;
	}
	fclose($handle) ;
}
$tiList->display();

$fp = fopen('./data/form_factors.csv', 'w');
foreach ($ffList->exportAsArray() as $row) {
    fputcsv($fp, $row, ';', '"', '');
}
fclose($fp);

$fp = fopen('./data/properties.csv', 'w');
foreach ($ipList->exportAsArray() as $row) {
    fputcsv($fp, $row, ';', '"', '');
}
fclose($fp);

$fp = fopen('./data/thermal_imagers.csv', 'w');
foreach ($tiList->exportAsArray() as $row) {
    fputcsv($fp, $row, ';', '"', '');
}
fclose($fp);

/*$a=new ImagerProperty(1, "Дальність", "м");
$a->display();
$a=new ThermalImager(1,"Voyage LRF", "AGM","бінокль", '{"Дальність":"2600 м", "Зум":"3.5 x"}');
$a->display();*/

/*$a=new FormFactor(1,"Бінокль");
$b=new FormFactor(2,"Монокуляр");
$a->display();
$b->display();
$a->update(1,"Приціл");
$a->display();*/

/*$a=new FormFactorList();
$a->add(['name'=>'Бінокль']);
$a->add(['name'=>'Монокуляр']);
$a->display();
$a->update([
	'id'=>'1',
	'name'=>'Приціл'
]);
$a->delete(1);
$a->display();*/

/*$b=new ImagerPropertyList();
$b->add(
	['name'=>'Дальність', 'units'=>'м']
);
$b->add(
	['name'=>'Збільшення', 'units'=>'x']
);
$b->display();
$b->update(
	['id'=>'1', 'name'=>'Дистанція', 'units'=>'км']
);
$b->display();
$b->delete(1);
$b->display();*/

/*$c=new ThermalImagerList();
$c->add(
	[
		'model'=>'Voyage LRF TB50-640',
		'manufacturer'=>'AGM',
		'form_factor'=>'бінокль',
		'properties'=>'{"Дальність":"2600 м", "Збільшення":"3.5 x"}'
	]
);
$c->add(
	[
		'model'=>'Lynx LE15S',
		'manufacturer'=>'Hikmicro',
		'form_factor'=>'монокуляр',
		'properties'=>'{"Дальність":"750 м", "Збільшення":"2.5 x"}'
	]
);
$c->display();
$c->update(
	[
		'id'=>'2',
		'model'=>'Lynx LE15S PRO', 
		'manufacturer'=>'Hikmicro',
		'form_factor'=>'монокуляр',
		'properties'=>'{"Дальність":"800 м", "Збільшення":"2.5 x"}' 
	]
);
$c->display();
$c->delete(1);
$c->display();*/
?>