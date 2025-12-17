<?php
require_once('../models/BaseList.php');
require_once('../models/ImagerProperty.php');
class ImagerPropertyList extends BaseList{
	public function add($params){
		if(isset($params['id'])){
			$this->lastId++;
		} else{
			$this->lastId++;
			$params['id']=$this->lastId;
		}
		$newObj=new ImagerProperty($params);
		array_push($this->list,$newObj);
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
	public function getAllFromDatabase($conn){
            $sql = "SELECT property_id AS id, property_name AS name, units FROM properties";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $this->add($row);
                }
            }
    }
	public function deleteFromDatabaseById($conn, $id){
		$stmt = $conn->prepare("DELETE FROM properties WHERE property_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
		return true;
	}
	public function addToDatabase($conn, $params){
        $stmt = $conn->prepare("INSERT INTO properties (property_name, units) VALUES (?, ?)");
        $name = $params['name'];
        $units = $params['units'];
        $stmt->bind_param("ss", $name, $units);
        $stmt->execute();
        return true;
    }
	public function updateDatabaseRecord($conn, $params){
        $stmt = $conn->prepare("UPDATE properties SET property_name = ?, units = ? WHERE property_id = ?");
        $name = $params['name'];
        $units = $params['units'];
        $id = $params['id'];
        $stmt->bind_param("ssi", $name, $units, $id);
        $stmt->execute();
        return true;
    }
	public function exportAsInputs($currentParams = array()) {
        $result = '';
        if (count($currentParams) == 0) {
            foreach ($this->list as $item) {
                $itemData = $item->getAsAssocArray();
                $result .= '<p><input type="text" name="param'.$itemData['id'].'" placeholder="'.$itemData['name'].' ('.$itemData['units'].')"/></p>';
            }
        } 
        else {
            foreach ($this->list as $item) {
                $itemData = $item->getAsAssocArray();
                $propName = trim($itemData['name']);
                $val = '';
                if(isset($currentParams[$propName])) {
                    $val = $currentParams[$propName];
                    $val = str_replace([' м', 'м', 'x', 'x', 'X', 'X'], '', $val);
                    $val = trim($val);
                }
                $result .= '<p><input type="text" value="'.$val.'" name="param'.$itemData['id'].'" placeholder="'.$itemData['name'].' ('.$itemData['units'].')"/></p>';
            }
        }
        return $result;
    }
}