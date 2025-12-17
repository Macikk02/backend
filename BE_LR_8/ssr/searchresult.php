<?php
session_start();
if(!isset($_SESSION['user'])){
    header('Location: login.php');
}
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once('../dbconnect.php');
require_once('../models/ThermalImagerList.php');
$tiList=new ThermalImagerList();
if($_SERVER['REQUEST_METHOD'] == "GET" && isset($_GET['query'])){
    $tiList->getBySearchQuery($conn, $_GET['query']);
} else{
    $tiList->getAllFromDatabase($conn);
}
if((isset ($_GET['action']))&&$_GET['action']=='delete'){
    $tiList->deleteFromDatabaseById($conn, $_GET['id']);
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
            <h1>Результати пошуку</h1>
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
                <form action="./searchresult.php" method="GET">
                    <input type="search" name="query" required/>
                    <input type="submit" value="Пошук"/>
                </form>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Виробник</th>
                            <th>Модель</th>
                            <th>Категорія</th>
                            <th>Характеристики</th>
                            <th>Дії</th>
                        </tr>
                    </thead>
                    <tbody><?php echo $tiList->exportAsTableData();?></tbody>
                </table>
            </div>
        </div>
    </body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</html>