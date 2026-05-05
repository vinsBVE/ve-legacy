<?php
$excelContent = $_POST["contents-excel"];
$dateTime = date("Ymd_His");
$filename ="salonExcel$dateTime.csv";
header('Content-type: application/ms-excel');
header('Content-Disposition: attachment; filename='.$filename);
echo $excelContent;
?>
