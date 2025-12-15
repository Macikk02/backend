<?php
session_start();
if(!isset($_SESSION['user'])){
    header('Location: login.php');
}
require_once('../app/ThermalImagerList.php');
$tiList=new ThermalImagerList();
$tiList->readFromFile();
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
    $form_factorContent=$data['form_factor'];
    $propertiesContent=$data['properties'];
}
if(isset($_POST['manufacturer'])){
    if($_POST['id']==''){
        $tiList->add(array('manufacturer'=>$_POST['manufacturer'], 
        'model'=>$_POST['model'], 
        'form_factor'=>$_POST['form_factor'], 
        'properties'=>$_POST['properties']));
    } else{
        $tiList->add(array(
        'id'=>$_POST['id'], 
        'manufacturer'=>$_POST['manufacturer'], 
        'model'=>$_POST['model'], 
        'form_factor'=>$_POST['form_factor'], 
        'properties'=>$_POST['properties']));
    }
    $tiList->saveToFile();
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
                    <input class="form-input" value="<?php echo $form_factorContent;?>" name="form_factor" type="text" placeholder="Категорія" required/>
                    </p>
                     <p>
                    <input class="form-input" value="<?php echo $propertiesContent;?>" name="properties" type="text" placeholder="Характеристики" required/>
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