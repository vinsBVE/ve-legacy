<?php

/**
 * constantes pour encryptage des données
 */


define("ENCRYPT_CIPHER",MCRYPT_RIJNDAEL_256);
define("ENCRYPT_MODE",MCRYPT_MODE_ECB);

$iv_size = mcrypt_get_iv_size(ENCRYPT_CIPHER, ENCRYPT_MODE);
$iv = mcrypt_create_iv($iv_size,MCRYPT_RAND);

define("ENCRYPT_IV",$iv);
define("ENCRYPT_KEY","ve encrypt pass");


?>
