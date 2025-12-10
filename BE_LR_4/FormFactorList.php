<?php
require_once('../BaseList.php');
require_once('../FormFactor.php');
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
}