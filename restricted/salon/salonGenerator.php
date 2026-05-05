<?php

require_once(Application::getPathBeginning()."/restricted/salon/salonContent.class.php");

$RefFicheList = $_GET["RefFicheList"];

$salonContent = new SalonContent();
$content = $salonContent->getPDFContent($RefFicheList);
echo $content;
?>