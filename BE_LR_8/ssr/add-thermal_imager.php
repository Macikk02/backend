<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
if(!isset($_SESSION['user'])){
    header('Location: login.php');
}
require_once('../dbconnect.php');
require_once('../models/ThermalImagerList.php');
require_once('../models/FormFactorList.php');
require_once('../models/ImagerPropertyList.php');
$ffList=new FormFactorList();
$ffList->getAllFromDatabase($conn);
$tiList=new ThermalImagerList();
$tiList->getAllFromDatabase($conn);
$ipList=new ImagerPropertyList();
$ipList->getAllFromDatabase($conn);
$currentParams=array();
$idContent='';
$manufacturerContent='';
$modelContent='';
$form_factorContent='';
$propertiesContent='';
if(isset($_GET['id'])){
    $data=$tiList->getItemById($_GET['id']);
    $idContent=$data['id'];
    $manufacturerContent=$data['manufacturer'];
    $modelContent=$data['model'];
    $currentParams=$tiList->getPropertiesByImagerId($conn, $_GET['id']);
}
if(isset($_POST['manufacturer'])){
    $prodId = $tiList->addProducerToDatabase($conn, array('value' => $_POST['manufacturer']));
    $rangeVal = '0'; 
    $zoomVal = '0';
    $allProps = $ipList->exportAsAssocArrays();
    foreach($allProps as $prop) {
        $inputName = 'param' . $prop['id']; 
        if(isset($_POST[$inputName])) {
            if(trim($prop['name']) == 'Дальність') {
                $rangeVal = $_POST[$inputName];
            }
            else if(trim($prop['name']) == 'Збільшення') {
                $zoomVal = $_POST[$inputName];
            }
        }
    }
    $rangeId = $tiList->addMaxRangeToDatabase($conn, array('value' => $rangeVal));
    $zoomId = $tiList->addOpticExpanceToDatabase($conn, array('value' => $zoomVal));
    $dataArray = array(
        'model' => $_POST['model'],
        'producer_id' => $prodId,
        'form_factor_id' => $_POST['form_factor'],
        'max_range_id' => $rangeId,
        'optic_expance_id' => $zoomId
    );
    if($_POST['id'] == ''){
        $tiList->addToDatabase($conn, $dataArray);
    } else {
        $dataArray['id'] = $_POST['id'];
        $tiList->updateDatabaseRecord($conn, $dataArray);
    }
    header('Location: ./thermal_imagers-list.php');
}
?>
<html>
    <head>
        <title>Content Management System</title>
        <meta charset="utf-8"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link href="../assets/style.css" rel="stylesheet"/>
    </head>
    <body>
        <div class="container">
            <h2>Система керування контентом</h2>
            <h1>Додати тепловізор</h1>
            <nav class="navbar-nav d-flex flex-row">
                <li class="nav-item"><a class="nav-item" href="form_factors-list.php">Список категорій</a></li>
                <li class="nav-item"><a class="nav-item" href="add-category.php">Додати категорію</a></li>
                <li class="nav-item"><a class="nav-item" href="properties-list.php">Список характеристик</a></li>
                <li class="nav-item"><a class="nav-item" href="add-propertie.php">Додати характеристику</a></li>
                <li class="nav-item"><a class="nav-item" href="thermal_imagers-list.php">Список тепловізорів</a></li>
                <li class="nav-item"><a class="nav-item" href="add-thermal_imager.php">Додати тепловізор</a></li>
                <li class="nav-item"><a class="nav-item" href="logout.php">Вийти</a></li>
            </nav>
            <div class="mt-3">
                <form method="POST">
                    <p>
                    <input class="form-input" value="<?php echo $manufacturerContent;?>" name="manufacturer" type="text" placeholder="Виробник" required/>
                    </p>
                    <p>
                    <input class="form-input" value="<?php echo $modelContent;?>" name="model" type="text" placeholder="Модель" required/>
                    </p>
                    <p>
                        Виберіть категорію: <select name="form_factor" required>
                            <?php echo $ffList->exportAsDropdownItems();?>
                        </select>
                    </p>
                    <p>
                            <?php echo $ipList->exportAsInputs($currentParams);?>
                    </p>
                    <input type="hidden" name="id" value="<?php echo $idContent;?>"/>
                    <p>
                    <button class="btn btn-success" type="submit">Додати</button>
                    </p>
                </form>
            </div>
        </div>
    </body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</html>