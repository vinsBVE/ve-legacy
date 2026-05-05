<? 
//if( $Service && $CatVis && $ZoneGeo){
if( $SITE_ID=="di" && $Service ) {
	$se = join(",",$Service);
	setcookie("se",$se,time()+31536000,"/",".".preg_replace("/(www|di.|ne.|admin)\./","",$_SERVER['HTTP_HOST']));
}
else{
	setcookie("se","",time()-1,"/",".".preg_replace("/(www|di.|ne.|admin)\./","",$_SERVER['HTTP_HOST']));
}

if( $CatVis ) {
	$ct = join(",",$CatVis);
	setcookie("ct",$ct,time()+31536000,"/",".".preg_replace("/(www|di.|ne.|admin)\./","",$_SERVER['HTTP_HOST']));
}
else{
	$ct = "";
	setcookie("ct","",time()-1,"/",".".preg_replace("/(www|di.|ne.|admin)\./","",$_SERVER['HTTP_HOST']));
}

if( $ZoneGeo ) {
	$cy = $ZoneGeo;
	setcookie("cy",$cy,time()+31536000,"/",".".preg_replace("/(www|di.|ne.|admin)\./","",$_SERVER['HTTP_HOST']));
}
else{
	$cy = "";
	setcookie("cy","",time()-1,"/",".".preg_replace("/(www|di.|ne.|admin)\./","",$_SERVER['HTTP_HOST']));
}

// }
include("/home/dirind/www/".$SITE_NAME."/scripts/Translator.php");
?>

<html>
<head>
<title><?= Translate(451,$l) ?></title>
</head>

<body>
<font face='arial, helvetica,sans-serif' color='#000000' size='2'>
<?= Translate(451,$l) ?>
</font>

<?
echo str_repeat(" ",300);
print ("\n");

flush();

include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include("/home/dirind/www/".$SITE_NAME."/scripts/UpCountry.fun.php");

echo "<!--";
print_r($_POST);
$q = "select LocationVisiteur.ID as ID , LocationVisiteur.Email as TO_ADR, LocationVisiteur.Langue as LG  from LocationVisiteur where 1 ";
if(!$NBMail) {
	if($LgVis && $Service && $Fonction && $Salarie && $Secteur && $ZoneGeo && $CatVis){ 
		if(!in_array("ALL",$LgVis))
			$q .= " and LocationVisiteur.Langue in ('".join("','",$LgVis)."') \n";
		if(!in_array("ALL",$Service)){
			if( in_array("324",$Service) ) $plus = " , NULL";
			else $plus = "";
			$q .= " and LocationVisiteur.Service in ('".join("','",$Service)."' $plus) \n";	
		}
		if(!in_array("ALL",$Salarie)){
			if( in_array("20 - 49",$Salarie) ) $plus = " , NULL";
			else $plus = "";
			$q .= " and LocationVisiteur.Effectif in ('".join("','",$Salarie)."' $plus) \n";
		}
		if(!in_array("ALL",$CatVis)){
			$q .= " and ( 0  ";
			for($i=0;$i<count($CatVis);$i++)
				$q .= " or INSTR(LocationVisiteur.Cat,'#".$CatVis[$i]."#') \n";
			$q .= " ) ";
		}
		$ZoneGeoTab = explode(",",$ZoneGeo);
		if(!in_array("8318",$ZoneGeoTab)){
			$q .= " and ( 0  ";
			for($i=0;$i<count($ZoneGeoTab);$i++)
				$q .= " or INSTR(LocationVisiteur.ZoneGeo,'#".$ZoneGeoTab[$i]."#') \n";
			$q .= " ) ";
		}

		echo "$q\n";
	
		$nb_email=0;
		$r = mysql_load_balanced_query($q,"www");
		if($r) $nb_email = mysql_num_rows($r);
			
		echo "nb_email = " . $nb_email . "\n";
	}
	else {
		echo "Pas assez de critere\n";
		$nb_email=0;
	}
}
else
	$nb_email = $NBMail;
echo "-->\n";

// Calcul du prix total et du prix à l'unité
include("/home/dirind/www/".$SITE_NAME."/private/GrilleTarifLocation.inc.php");
$TotalEuro = 0;
$NBRestant = $nb_email;
foreach ($Tarif as $value) {
	$NBMax = $value[0];
	$PrixUnite = $value[1];
	$NBACePalier = Min($NBMax,$NBRestant);
	$TotalEuro += $NBACePalier * $PrixUnite;
	$NBRestant -= $NBACePalier;
}
$TotalDollar = number_format($CombienDeDollarsPourUnEuro * $TotalEuro, 0, '.', ' ');
$CoutUnitaireEuro = number_format(((float) $TotalEuro) / $nb_email, 3, '.', ' ');
$CoutUnitaireDollar = number_format($CombienDeDollarsPourUnEuro * ((float) $TotalEuro) / $nb_email, 3, '.', ' ');
$TotalEuro = number_format($TotalEuro, 0, '.', ' ');

echo "<script language='Javascript' type='text/javascript'>\n";
echo "window.opener.set_nb_email('".$nb_email."','".$TotalEuro."','".$TotalDollar."','".$CoutUnitaireEuro."','".$CoutUnitaireDollar."','".$ZoneGeo."','" . rawurlencode($q) . "','".(($SITE_ID=="di")?("se=".$se."&"):(""))."ct=".$ct."&cy=".$cy."');\n";
echo "window.close();\n";
echo "</script>\n";

echo "</body>";
echo "</html>";

?>
