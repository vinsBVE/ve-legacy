<?php
require_once('/home/dirind/www/'.$SITE_NAME.'/restricted/lib/LibProduct.class.php');
if ($action=='DELETE'){
	if($p!='' & preg_match("/^[0-9]+$/",$p)){ //voir si on peut pas sortir (remonter) le test
		LibProduct::del($p);
	}
}

?>