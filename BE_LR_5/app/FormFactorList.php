<?php
require_once('../app/BaseList.php');
require_once('../app/FormFactor.php');
class FormFactorList extends BaseList{
	public function add($params){
		$params['id']=$this->lastId;
		$newObj=new FormFactor($params);
		array_push($this->list,$newObj);
		$this->lastId++;
	}
	public function exportAsArray(){
		$result=array(['name']);
		foreach ($this->list as $item){
			array_push($result, $item->getAsArray());
		}
		return $result;
	}
	public function exportAsXML(){
		$result='<?xml version="1.0" encoding="UTF-8"?><categories>';
		foreach($this->list as $item) {
			$result.=$item->getAsXML();
		}
		$result.='</categories>';
		return $result;
	}
	public function readFromFile(){
		$row=0;
		if (($handle = fopen("../data/form_factors.csv", "r")) != FALSE) {
			while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
				if ($row>0){
					$dataArray=array('name'=>$data[0]);
					$this->add($dataArray);
				}
				$row++;
			}
			fclose($handle);
		}
	}
	public function saveToFile(){
		$fp = fopen('../data/form_factors.csv', 'w');
		foreach ($this->exportAsArray() as $row) {
			fputcsv($fp, $row, ';', '"', '');
		}
		fclose($fp);
	}
}