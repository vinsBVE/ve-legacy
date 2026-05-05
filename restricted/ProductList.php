<?php
/***
 * Cette page n'existe plus les IDP sont gérés dans FicheSociete maintenant
 * => on redirige vers FicheSociete
 */
if( !has_right($s,$w,2) ) {
    //si pas les bons droits on va a l'acceuil quand meme
	header("Location: /");
	die("");
}
else{
    $fp = fopen("/home/dirind/www/logs/redirect_ProductList.log","a+");
    fwrite($fp,"on a redirigé de ProductList => FicheSociete: ".var_export($_SERVER,true));
    fclose($fp);
    header("Location: /restricted/FicheSociete.php?s=".$s."&w=".$w);
}
?>
