<?php
require_once('../BaseList.php');
require_once('../ThermalImager.php');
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
}