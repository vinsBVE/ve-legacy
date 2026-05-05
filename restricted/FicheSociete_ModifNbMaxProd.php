<?
/*
	@param s : id societe
	@param w : mot de passe société
	@param maxprod : new NbProdMaxClient de la societe
*/
	include_once('/home/dirind/www/'.$SITE_NAME.'/restricted/restricted_auth.fun.php');
	if( !has_right($s,$w) ) {
		header("Location: /");
		die("");
	}
	
	if(is_numeric($maxprod))
	{
		$sql = "Update Societe Set NbProdMaxClient='".$maxprod."' Where ID='".$s."' ";
		$if = mysql_load_balanced_query($sql);
		echo ($if ? '1' : '0');
	}else{
		echo '0';
	}

?>
