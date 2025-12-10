<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

abstract class BaseEntity{
    protected $id;
    public abstract function display();
	public abstract function update($params);
	public function getId(){
		return $this->id;
	}
}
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
}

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
}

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
}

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
}

class FormFactorList extends BaseList{
	public function add($params){
		$params['id']=$this->lastId;
		$newObj=new FormFactor($params);
		array_push($this->list,$newObj);
		$this->lastId++;
	}
}
class ImagerPropertyList extends BaseList{
	public function add($params){
		$params['id']=$this->lastId;
		$newObj=new ImagerProperty($params);
		array_push($this->list,$newObj);
		$this->lastId++;
	}
}
class ThermalImagerList extends BaseList{
	public function add($params){
		$params['id']=$this->lastId;
		$newObj=new ThermalImager($params);
		array_push($this->list,$newObj);
		$this->lastId++;
	}
}

/*$a=new ImagerProperty(1, "Дальність", "м");
$a->display();
$a=new ThermalImager(1,"Voyage LRF", "AGM","бінокль", '{"Дальність":"2600 м", "Зум":"3.5 x"}');
$a->display();*/

/*$a=new FormFactor(1,"Бінокль");
$b=new FormFactor(2,"Монокуляр");
$a->display();
$b->display();
$a->update(1,"Приціл");
$a->display();*/

/*$a=new FormFactorList();
$a->add(['name'=>'Бінокль']);
$a->add(['name'=>'Монокуляр']);
$a->display();
$a->update([
	'id'=>'1',
	'name'=>'Приціл'
]);
$a->delete(1);
$a->display();*/

/*$b=new ImagerPropertyList();
$b->add(
	['name'=>'Дальність', 'units'=>'м']
);
$b->add(
	['name'=>'Збільшення', 'units'=>'x']
);
$b->display();
$b->update(
	['id'=>'1', 'name'=>'Дистанція', 'units'=>'км']
);
$b->display();
$b->delete(1);
$b->display();*/

$c=new ThermalImagerList();
$c->add(
	[
		'model'=>'Voyage LRF TB50-640',
		'manufacturer'=>'AGM',
		'form_factor'=>'бінокль',
		'properties'=>'{"Дальність":"2600 м", "Збільшення":"3.5 x"}'
	]
);
$c->add(
	[
		'model'=>'Lynx LE15S',
		'manufacturer'=>'Hikmicro',
		'form_factor'=>'монокуляр',
		'properties'=>'{"Дальність":"750 м", "Збільшення":"2.5 x"}'
	]
);
$c->display();
$c->update(
	[
		'id'=>'2',
		'model'=>'Lynx LE15S PRO', 
		'manufacturer'=>'Hikmicro',
		'form_factor'=>'монокуляр',
		'properties'=>'{"Дальність":"800 м", "Збільшення":"2.5 x"}' 
	]
);
$c->display();
$c->delete(1);
$c->display();
?>