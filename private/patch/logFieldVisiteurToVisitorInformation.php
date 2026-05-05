<?php
include_once('/home/dirind/www/'.$__GLOB__->SITE_NAME().'/lib/SQLClass/SQLBigImport.class.php');

$all = isset($all) ? $all : false;

if($all) {
	mysql_load_balanced_query('TRUNCATE TABLE VisitorInformation');
	$result = mysql_load_balanced_query('SELECT ID, Log FROM Visiteur');
}
else {
	$result = mysql_load_balanced_query('SELECT
	V.ID,
	V.Log
FROM Visiteur V
LEFT JOIN VisitorInformation VI
ON VI.IDV = V.ID
WHERE
	VI.IDV IS NULL
	AND V.ID > 0');
}

$csvArray = array();
$count = 0;
while($result && ($data = mysql_fetch_assoc($result))) {
	$info = explode(' - ', $data['Log']);
	if(($pos = mb_strrpos($data['Log'], ' - ', 0, PROJECT_CHARSET)) !== false) {
		$userAgent = trim(mb_substr($data['Log'], 0, $pos, PROJECT_CHARSET));
		$ip = sprintf('%u', ip2long(mb_substr($data['Log'], $pos+3, NULL, PROJECT_CHARSET)));
	}
	else {
		$userAgent = trim($data['Log']);
		$ip = 0;
	}
	$csvArray[$data['ID']] = array(
		'IDV' => $data['ID'],
		'VisInfIp' => $ip,
		'VisInfUserAgent' => $userAgent
	);
	$count++;
}

$SQLBigImport = new SQLBigImport('VisitorInformation', $__GLOB__->SITE_ID());
$SQLBigImport->importData($csvArray, array('IDV', 'VisInfIp', 'VisInfUserAgent'));
?>