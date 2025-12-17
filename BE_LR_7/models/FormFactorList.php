<?php
require_once('../models/BaseList.php');
require_once('../models/FormFactor.php');
class FormFactorList extends BaseList{
	public function add($params){
		if(isset($params['id'])){
			$this->lastId++;
		} else{
			$this->lastId++;
			$params['id']=$this->lastId;
		}
		$newObj=new FormFactor($params);
		array_push($this->list,$newObj);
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
	public function exportAsDropdownItems() {
        $result = '';
        foreach ($this->list as $item) {
            $itemData = $item->getAsAssocArray();
            $result .= '<option value="' . $itemData['id'] . '">' . $itemData['name'] . '</option>';
        }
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
	public function getAllFromDatabase($conn){
            $sql = "SELECT form_factor_id AS id, form_factor_name AS name FROM form_factors";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $this->add($row);
                }
            }
    }
	public function deleteFromDatabaseById($conn, $id){
		$stmt = $conn->prepare("DELETE FROM form_factors WHERE form_factor_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return true;
	}
	public function addToDatabase($conn, $params){
        $stmt = $conn->prepare("INSERT INTO form_factors (form_factor_name) VALUES (?)");
        $name = $params['name']; 
        $stmt->bind_param("s", $name);
        $stmt->execute();
        return true;
    }
	public function updateDatabaseRecord($conn, $params){
        $stmt = $conn->prepare("UPDATE form_factors SET form_factor_name = ? WHERE form_factor_id = ?");
        $name = $params['name'];
        $id = $params['id'];
        $stmt->bind_param("si", $name, $id);
        $stmt->execute();
        return true;
    }
}