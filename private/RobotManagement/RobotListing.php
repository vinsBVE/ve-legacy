<?php

BackOffice::includeBFile('BPage/Robot/BPageRobotListing.class.php');
$page = new BPageRobotListing();
echo $page->getRenderedContent();
?>