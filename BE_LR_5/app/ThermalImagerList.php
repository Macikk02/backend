<?php
require_once('../app/BaseList.php');
require_once('../app/ThermalImager.php');
class ThermalImagerList extends BaseList{
	public function add($params){
		$params['id']=$this->lastId;
		$newObj=new ThermalImager($params);
		array_push($this->list,$newObj);
		$this->lastId++;
	}
	public function exportAsArray(){
		$result=array(['manufacturer','model','form_factor','properties']);
		foreach ($this->list as $item){
			array_push($result, $item->getAsArray());
		}
		return $result;
	}
	public function exportAsXML(){
		$result='<?xml version="1.0" encoding="UTF-8"?><thermal_imagers>';
		foreach($this->list as $item) {
			$result.=$item->getAsXML();
		}
		$result.='</thermal_imagers>';
		return $result;
	}
	public function readFromFile(){
		$row=0;
		if (($handle = fopen("../data/thermal_imagers.csv", "r")) != FALSE) {
			while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
				if ($row>0){
					$dataArray=array('manufacturer'=>$data[0], 'model' => $data[1], 'form_factor' => $data[2], 'properties' => $data[3]);
					$this->add($dataArray);
				}
				$row++;
			}
			fclose($handle);
		}
	}
	public function saveToFile(){
		$fp = fopen('../data/thermal_imagers.csv', 'w');
		foreach ($this->exportAsArray() as $row) {
			fputcsv($fp, $row, ';', '"', '');
		}
		fclose($fp);
	}
}