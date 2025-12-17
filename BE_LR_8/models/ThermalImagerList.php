<?php
require_once('../models/BaseList.php');
require_once('../models/ThermalImager.php');
class ThermalImagerList extends BaseList{
	public function add($params){
		if(isset($params['id'])){
			$this->lastId++;
		} else{
			$this->lastId++;
			$params['id']=$this->lastId;
		}
		$newObj=new ThermalImager($params);
		array_push($this->list,$newObj);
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
	public function getPropertiesByImagerId($conn, $id) {
        $sql = "SELECT mr.max_range_name, oe.optic_expance_name
                FROM imager_models im
                JOIN max_ranges mr ON im.max_range_id = mr.max_range_id
                JOIN optic_expances oe ON im.optic_expance_id = oe.optic_expance_id
                WHERE im.imager_model_id = " . $id;

        $result = $conn->query($sql);
        $propsArray = array();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $rawRange = $row['max_range_name'];
            $cleanRange = str_replace([' м', 'м'], '', $rawRange);
            $propsArray['Дальність'] = $cleanRange . ' м';
            $rawZoom = $row['optic_expance_name'];
            $cleanZoom = str_replace(['x', 'х'], '', $rawZoom);
            $propsArray['Збільшення'] = $cleanZoom . 'x';
        }
        return $propsArray;
    }
	public function getAllFromDatabase($conn){
            $sql = "SELECT 
                    im.imager_model_id AS id,
                    p.producer_name AS manufacturer,
                    im.imager_model AS model,
                    ff.form_factor_name AS form_factor
                FROM imager_models im
                JOIN producers p ON im.producer_id = p.producer_id
                JOIN form_factors ff ON im.form_factor_id = ff.form_factor_id
				ORDER BY im.imager_model_id ASC";

            $result = $conn->query($sql);

			if ($result->num_rows > 0) {
				while($row = $result->fetch_assoc()) {
					$row['properties'] =json_encode($this->getPropertiesByImagerId($conn, $row['id']), JSON_UNESCAPED_UNICODE);
					$this->add($row);
				}
			}
    }
    public function getBySearchQuery($conn, $query) {
        $stmt = $conn->prepare("SELECT i.imager_model_id, i.imager_model, 
                       p.producer_name, f.form_factor_name, 
                       mr.max_range_name, oe.optic_expance_name
                FROM imager_models i
                JOIN producers p ON i.producer_id = p.producer_id
                JOIN form_factors f ON i.form_factor_id = f.form_factor_id
                JOIN max_ranges mr ON i.max_range_id = mr.max_range_id
                JOIN optic_expances oe ON i.optic_expance_id = oe.optic_expance_id
                WHERE i.imager_model LIKE CONCAT('%',?,'%') OR p.producer_name LIKE CONCAT('%',?,'%');");
        $stmt->bind_param("ss", $query, $query);
        $stmt->execute();
        $stmt->store_result();

        $stmt->bind_result($id, $model, $producer, $category, $range, $zoom);
        if ($stmt->num_rows > 0) {
            while ($stmt->fetch()) {
                $row = array();
                $row['id'] = $id;                 
                $row['model'] = $model;
                $row['manufacturer'] = $producer;
                $row['form_factor'] = $category;
                $propsArray = [
                    ['name' => 'Дальність', 'value' => $range, 'units' => ''],
                    ['name' => 'Збільшення', 'value' => $zoom, 'units' => '']
                ];
                $row['properties'] = json_encode($propsArray);
                $this->add($row);
            }
        }
    }
	public function deleteFromDatabaseById($conn, $id) {
        $stmt = $conn->prepare("DELETE FROM imager_models WHERE imager_model_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return true;
    }
    public function addToDatabase($conn, $params){
        $stmt = $conn->prepare("INSERT INTO `imager_models` VALUES (DEFAULT, ?, ?, ?, ?, ?)");
        $stmt->bind_param("siiii", $model, $producer, $formFactor, $range, $zoom);
        $model = $params['model'];
        $producer = $params['producer_id'];
        $formFactor = $params['form_factor_id'];
        $range = $params['max_range_id'];
        $zoom = $params['optic_expance_id'];
        $stmt->execute();
        return true;
    }
	public function updateDatabaseRecord($conn, $params){
        $stmt = $conn->prepare("UPDATE `imager_models` SET `imager_model`=?, `producer_id`=?, `form_factor_id`=?, `max_range_id`=?, `optic_expance_id`=? WHERE `imager_model_id`=?");
        $stmt->bind_param("siiiii", $model, $producer, $formFactor, $range, $zoom, $id);
        $model = $params['model'];
        $producer = $params['producer_id'];
        $formFactor = $params['form_factor_id'];
        $range = $params['max_range_id'];
        $zoom = $params['optic_expance_id'];
        $id = $params['id'];
        $stmt->execute();
        return true;

    }
	public function addProducerToDatabase($conn, $params){
        $stmt = $conn->prepare("INSERT INTO `producers` (producer_name) VALUES (?) ON DUPLICATE KEY UPDATE producer_id=LAST_INSERT_ID(producer_id)");
        $stmt->bind_param("s", $value);
        $value = $params['value'];
        $stmt->execute();
        return $conn->insert_id; 
    }
    public function addMaxRangeToDatabase($conn, $params){
        $stmt = $conn->prepare("INSERT INTO `max_ranges` (max_range_name) VALUES (?) ON DUPLICATE KEY UPDATE max_range_id=LAST_INSERT_ID(max_range_id)");
        $stmt->bind_param("s", $value);
        $value = $params['value'];
        $stmt->execute();
        return $conn->insert_id;
    }
    public function addOpticExpanceToDatabase($conn, $params){
        $stmt = $conn->prepare("INSERT INTO `optic_expances` (optic_expance_name) VALUES (?) ON DUPLICATE KEY UPDATE optic_expance_id=LAST_INSERT_ID(optic_expance_id)");
        $stmt->bind_param("s", $value);
        
        $value = $params['value'];
        
        $stmt->execute();
        return $conn->insert_id;
    }
}