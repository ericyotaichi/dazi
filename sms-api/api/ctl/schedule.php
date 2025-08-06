<?php
ini_set('display_errors',true);
//載入Composer套件
include __DIR__."/../config/config_inc.php";

$oControllerCTL = new ControllerCTL();
$oControllerCTL->schedule();




