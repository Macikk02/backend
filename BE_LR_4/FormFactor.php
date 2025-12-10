<?php
require_once('../BaseEntity.php');
class FormFactor extends BaseEntity{
    private $name;
    public function __construct($params){
        $this->id=$params['id'];
        $this->name=$params['name'];
    }
    public function display(){
        echo $this->id.". ".$this->name."</br>";
    }
    public function update($params){
        $this->id=$params['id'];
        $this->name=$params['name'];
    }
    public function __destruct(){
        $this->id=null;
        $this->name=null;
    }
    public function getId(){
		return $this->id;
	}
    public function getAsArray(){
		return array($this->name);
	}
    public function getAsAssocArray(){
		return array('id'=>$this->id, 'name'=>$this->name);
	}
    public function getAsXML(){
        return '<form_factor>
                    <id>'.$this->id.'</id>
                    <name>'. $this->name. '</name>
                </form_factor>';
    }
}