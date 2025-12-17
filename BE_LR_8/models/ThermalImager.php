<?php
require_once('../models/BaseEntity.php');
class ThermalImager extends BaseEntity{
    private $model;
    private $manufacturer; 
    private $form_factor; 
    private $properties; 
    
    public function __construct($params){
        $this->id=$params['id'];
        $this->model=$params['model'];
		$this->manufacturer=$params['manufacturer'];
        $this->form_factor=$params['form_factor'];
		$this->properties=$params['properties'];
    }
    
    public function display(){
        echo $this->id.". ".$this->manufacturer." ".$this->model."</br>";
        echo "Форм-фактор: <i>".$this->form_factor."</i></br>";
        echo "<b>Характеристики:</b></br>";
        foreach (json_decode($this->properties) as $propertyName => $propertyValue) {
            echo $propertyName . ": " . $propertyValue . "</br>";
        }
    }

    public function update($params){
        $this->id=$params['id'];
        $this->model=$params['model'];
		$this->manufacturer=$params['manufacturer'];
        $this->form_factor=$params['form_factor'];
		$this->properties=$params['properties'];
    }

    public function __destruct(){
        $this->id=null;
        $this->model=null;
        $this->manufacturer=null;
        $this->form_factor=null;
        $this->properties=null;
    }

    public function getId(){
		return $this->id;
	}

    public function getAsArray(){
		return array($this->manufacturer, $this->model, $this->form_factor, $this->properties);
	}

     public function getAsAssocArray(){
		return array('id'=>$this->id, 'manufacturer'=>$this->manufacturer, 'model'=>$this->model, 'form_factor'=>$this->form_factor, 'properties'=>$this->properties);
	}

    public function getAsXML(){
        $tiData=json_decode($this->properties, true);
        $tiString='';
        foreach($tiData as $key => $value){
                $tiString.='<property><name>'. $key.'</name><value>'. $value.'</value></property>';
            }
        return '<property>
                    <id>'.$this->id.'</id>
                    <manufacturer>'. $this->manufacturer. '</manufacturer>
                    <model>'. $this->model. '</model>
                    <form_factor>'. $this->form_factor. '</form_factor>
                    <properties>'. $tiString. '</properties>
                </property>';
    }

    public function getAsTableRow(){
        $tiData=json_decode($this->properties, true) ?? [];
        $tiString='';
        foreach($tiData as $key => $value){
            if (is_array($value)) {
                $tiString .= "<b>" . $value['name'] . ":</b> " . $value['value'] . " " . ($value['units'] ?? '') . "<br>";
            } 
            else {
                $tiString .= $key . ": " . $value . "<br>";
            }
        }
        return '<tr>
                    <td>'.$this->id.'</td>
                    <td>'. $this->manufacturer. '</td>
                    <td>'. $this->model. '</td>
                    <td>'. $this->form_factor. '</td>
                    <td>'. $tiString. '</td>
                    <td><a href="add-thermal_imager.php?id='.$this->id.'">Редагувати</a><a href="thermal_imagers-list.php?action=delete&id='.$this->id.'">Видалити</a></td>
                </tr>';
    }
}