<?php

/**
 * @addtotheme detection_derives detection des derives
 * @section 134_verif_images 134 lien vers l'interface de derive des images
 *
 * - fichier :  derive_verif_images.php
 *
 */

include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$tout_ok = true;
$ID = 134;
$requete_derive="";
$req_access="";

include("/home/dirind/www/".$SITE_NAME."/private/DeriveImages.inc.php");

include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");


?>
