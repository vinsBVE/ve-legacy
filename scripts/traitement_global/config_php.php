<?php
/**
 * configuration php
 */

/*
//On définit le niveau de error_reporting
if(Application::getContext() != 'DEV'){
	if(preg_match("/62\.147\.173\.58/", Application::getServerValue('REMOTE_ADDR')) == '1'){
		error_reporting(E_ALL ^ E_NOTICE);
	}
	else{
		//sur la partie publique on n'affiche aucune erreur
		error_reporting(0);
	}
}
else{
	error_reporting(E_ALL ^ E_NOTICE);
}
*/

if(Application::isTestConfig()){
	//pour allow_url_fopen (par ex) on n'a pas le droit de le modifier ici... mais on regarde si la valeur est correcte...
	//si c'est pas le cas on fait rien pour éviter les problemes
	$config_php_verif = array('allow_url_fopen' => 1, 'max_execution_time' => 0, 'memory_limit' => '3072M' /*,'upload_max_filesize' => '15M'*/);
	$tab_config = ini_get_all();
    $config_ok = true;
	foreach($config_php_verif as $nom_var => $val_voulue){
		$val_reelle = $tab_config[$nom_var]['local_value'];
		if($val_reelle == ''){
			$val_reelle = 0;
		}
		if($val_voulue != $val_reelle){
			echo '<br> - <font color="red"><b>'.$nom_var.'</b></font> doit etre a '.$val_voulue.' or on a '.$val_reelle.'!!';
			$config_ok = false;
		}
	}
	if(!$config_ok){
		die('<br>configuration PHP non OK !!</br>');
	}
}
?>
