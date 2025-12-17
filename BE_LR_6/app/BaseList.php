<?php
abstract class BaseList{
	protected $lastId;
	protected $list;
	public function __construct(){
		$this->lastId=1;
		$this->list=array();
	}
	public abstract function add($params);
	public function display(){
		for($i=0;$i<count($this->list);$i++){
			$this->list[$i]->display();
		}
	}
	public function update($params){
		for($i=0;$i<count($this->list);$i++){
			if($this->list[$i]->getId()==$params['id']){
				$this->list[$i]->update($params);
				break;
			}
		}
	}
	public function delete($id){
		for($i=0;$i<count($this->list);$i++){
			if($this->list[$i]->getId()==$id){
				array_splice($this->list,$i,1);
				break;
			}
		}
	}
	public function exportAsJSON(){
		$result=array();
		foreach ($this->list as $item){
			array_push($result, $item->getAsAssocArray());
		}
		return json_encode($result, JSON_UNESCAPED_UNICODE);
	}
	public function exportAsAssocArrays(){
		$result=array();
		foreach ($this->list as $item){
			array_push($result, $item->getAsAssocArray());
		}
		return $result;
	}
	public function exportAsTableData(){
		$result='';
		foreach($this->list as $item) {
			$result.=$item->getAsTableRow();
		}
		return $result;
	}
	public function getItemById($id){
		foreach($this->list as $item) {
			if($item->getId()==$id){
				return $item->getAsAssocArray();
			}
		}
	}
}