<?php
require_once('../BaseList.php');
require_once('../ImagerProperty.php');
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
}