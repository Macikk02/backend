<?php
require_once('../dbconnect.php');
session_start();
if(str_ends_with($_SERVER['REQUEST_URI'], 'form_factors')){
    require_once('../controllers/FormFactorController.php');
} else if(str_ends_with($_SERVER['REQUEST_URI'], 'properties')){
    require_once('../controllers/PropertyController.php');
} else if(str_ends_with($_SERVER['REQUEST_URI'], 'thermal_imagers')){
    require_once('../controllers/ThermalImagerController.php');
} else if(str_ends_with($_SERVER['REQUEST_URI'], 'profile')){
    require_once('../controllers/ProfileController.php');
}
?>