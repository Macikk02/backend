<?php
require_once('../app/BaseList.php');
require_once('../app/ImagerProperty.php');
class ImagerPropertyList extends BaseList{
	public function add($params){
		$params['id']=$this->lastId;
		$newObj=new ImagerProperty($params);
		array_push($this->list,$newObj);
		$this->lastId++;
	}
	public function exportAsArray(){
		$result=array(['name','units']);
		foreach ($this->list as $item){
			array_push($result, $item->getAsArray());
		}
		return $result;
	}
	public function exportAsXML(){
		$result='<?xml version="1.0" encoding="UTF-8"?><properties>';
		foreach($this->list as $item) {
			$result.=$item->getAsXML();
		}
		$result.='</properties>';
		return $result;
	}
	public function readFromFile(){
		$row=0;
		if (($handle = fopen("../data/properties.csv", "r")) != FALSE) {
			while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
				if ($row>0){
					$dataArray=array('name'=>$data[0], 'units' => $data[1]);
					$this->add($dataArray);
				}
				$row++;
			}
			fclose($handle);
		}
	}
	public function saveToFile(){
		$fp = fopen('../data/properties.csv', 'w');
		foreach ($this->exportAsArray() as $row) {
			fputcsv($fp, $row, ';', '"', '');
		}
		fclose($fp);
	}
}