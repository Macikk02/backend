<?php
require_once('../BaseEntity.php');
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
}