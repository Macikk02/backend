<?php
require_once('../models/BaseEntity.php');
class ImagerProperty extends BaseEntity{
    private $name;
    private $units;
    public function __construct($params){
        $this->id=$params['id'];
        $this->name=$params['name'];
		$this->units=$params['units'];
    }
    public function display(){
        echo $this->id.". ".$this->name." <i>(".$this->units.")</i></br>";
    }
    public function update($params){
        $this->id=$params['id'];
        $this->name=$params['name'];
		$this->units=$params['units'];
    }
    public function __destruct(){
        $this->id=null;
        $this->name=null;
        $this->units=null;
    }
    public function getId(){
		return $this->id;
	}
    public function getAsArray(){
		return array($this->name, $this->units);
	}
    public function getAsAssocArray(){
		return array('id'=>$this->id, 'name'=>$this->name, 'units'=>$this->units);
	}
    public function getAsXML(){
        return '<properties>
                    <id>'.$this->id.'</id>
                    <name>'. $this->name. '</name>
                    <units>'. $this->units. '</units>
                </properties>';
    }
    public function getAsTableRow(){
        return '<tr>
                    <td>'.$this->id.'</td>
                    <td>'. $this->name. '</td>
                    <td>'. $this->units. '</td>
                    <td><a href="add-propertie.php?id='.$this->id.'">Редагувати</a><a href="properties-list.php?action=delete&id='.$this->id.'">Видалити</a></td>
                </tr>';
    }
}