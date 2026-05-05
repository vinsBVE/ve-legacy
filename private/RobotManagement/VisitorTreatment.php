<?php
/**
 * Created on: October 27, 2010
 * ~ BW ~
 */
error_reporting(E_ALL^E_NOTICE);

BackOffice::includeBFile('BPage/Robot/BPageRobotTreatment.class.php');
$page = new BPageRobotTreatment();
echo $page->getRenderedContent();
?>