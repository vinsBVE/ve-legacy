<?php
/**
 * Test company ID constants
 * - DI : 1, 2, 3 et 36706 (pop factory)
 * - NE : 1, 2, 3 et 25881 (boatfactory)
 * - AE : 1, 2 et 49441 (pop ArchiExpo "test company")
 */
$mainTestCompanyIdBySite = array(
	'di' => 36706,
	'ne' => 25881,
	'ae' => 49441,
	'me' => 1,
    'ag' => 1,
    'ar' => 1
);
$allTestCompanyIdBySite = array(
	'di' => array(1, 2, 3, 36706),
	'ne' => array(1, 2, 3, 25881),
	'ae' => array(1, 2, 49441),
	'me' => array(1, 2, 3),
    'ag' => array(1),
    'ar' => array(1)
);
?>