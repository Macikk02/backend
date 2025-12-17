<?php
session_start();
if(!isset($_SESSION['user'])){
    header('Location: login.php');
}
require_once('../app/dbconnect.php');
require_once('../app/ImagerPropertyList.php');
$ipList=new ImagerPropertyList();
$ipList->getAllFromDatabase($conn);
$idContent='';
$nameContent='';
$unitsContent='';
if(isset($_GET['id'])){
    $data=$ipList->getItemById($_GET['id']);
    $idContent=$data['id'];
    $nameContent=$data['name'];
    $unitsContent=$data['units'];
}
if(isset($_POST['name'])){
    if($_POST['id']==''){
        $ipList->addToDatabase($conn, array('name'=>$_POST['name'], 'units'=>$_POST['units']));
    } else{
        $ipList->updateDatabaseRecord($conn, array('id'=>$_POST['id'],'name'=>$_POST['name'], 'units'=>$_POST['units']));
    }
    header('Location: ./properties-list.php');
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
            <h1>Додати характеристику</h1>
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
                    <input class="form-input" value="<?php echo $nameContent;?>" name="name" type="text" placeholder="Назва характеристики" required/>
                    </p>
                    <p>
                    <input class="form-input" value="<?php echo $unitsContent;?>" name="units" type="text" placeholder="Одиниці вимірювання" required/>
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