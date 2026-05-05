<?php
/*
 * these are array of all interfaces in restricted area
 * divided into sub-array based on user's group
 */

	$interfaceList = array(
							"supervisors" =>array(
													array('Title'=>'QualifContact','URL'=>'OutsourcersContactQualification.php','Params'=>'','Visible'=>true),
													array('Title'=>'VerifContact','URL'=>'OutsourcersContactVerification.php','Params'=>'','Visible'=>true),
													array('Title'=>'outsourceursRecupContactAjax','URL'=>'outsourceursRecupContact.ajax.php','Params'=>'','Visible'=>false),
													array('Title'=>'OutsourcerStatistic','URL'=>'OutsourcerStatistic.php','Params'=>'','Visible'=>true)
		  										 ),
							"operators" 	 => array(
													array('Title'=>'QualifContact','URL'=>'OutsourcersContactQualification.php','Params'=>'','Visible'=>true),
													array('Title'=>'VerifContact','URL'=>'OutsourcersContactVerification.php','Params'=>'','Visible'=>true),
													array('Title'=>'outsourceursRecupContactAjax','URL'=>'outsourceursRecupContact.ajax.php','Params'=>'','Visible'=>false),
													array('Title'=>'List','URL'=>'listeOutSourceurs.php','Params'=>'','Visible'=>true)
													//array('Title'=>'OutsourcerStatistic','URL'=>'OutsourcerStatistic.php','Params'=>'')
		  										 ),
							"AdminVE" 	 => array(
													array('Title'=>'QualifContact','URL'=>'OutsourcersContactQualification.php','Params'=>'','Visible'=>true),
													array('Title'=>'VerifContact','URL'=>'OutsourcersContactVerification.php','Params'=>'','Visible'=>true),
													array('Title'=>'outsourceursRecupContactAjax','URL'=>'outsourceursRecupContact.ajax.php','Params'=>'','Visible'=>false),
													array('Title'=>'OutsourcerStatistic','URL'=>'OutsourcerStatistic.php','Params'=>'','Visible'=>true)
		  										 ),
							"direction" 	 => array(
													array('Title'=>'QualifContact','URL'=>'OutsourcersContactQualification.php','Params'=>'','Visible'=>true),
													array('Title'=>'VerifContact','URL'=>'OutsourcersContactVerification.php','Params'=>'','Visible'=>true),
													array('Title'=>'outsourceursRecupContactAjax','URL'=>'outsourceursRecupContact.ajax.php','Params'=>'','Visible'=>false),
													array('Title'=>'OutsourcerStatistic','URL'=>'OutsourcerStatistic.php','Params'=>'','Visible'=>true)
		  										 ),
		  				"outsourceurs" => array(
		  										 )
					);
?>