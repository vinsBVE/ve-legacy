<?php


//Include the static class Application ("ex-global")
include_once('./traitement_global/Application.class.php');
include_once(Application::getPathBeginning().'/const/application.const.php');

function new_random_letter(){
    $letter = ApplicationConst::$letter;
    srand((float) microtime()*1000000);
    $randletter = rand(0,25);
    return $letter[$randletter];
}


?>