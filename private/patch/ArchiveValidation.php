<?

/** recupere les infos contenues dans les archives d'une societe et tranforme les données en requete pour recuperation 
* des infos...
*
* @param : $s = id de la societe 
* 
* recupere le dernier fichier archives pour cette societe et transforme les données en requete pour reinsertion 
* dans la base
*/
error_reporting(E_ALL ^E_NOTICE);

// seulement les warnings en direct
	
	function addslash(&$mot){
		$mot = addslashes(stripslashes($mot));
	}

$basedir = array();
$basedir[] = "/home/dirind/www/logs/".$SITE_ID."/archives_validation";
$basedir[] = "/home/dirind/www/logs_OLD/".$SITE_ID."/archives_validation";
$basedir[] = "/home/dirind/www/logs/".$SITE_ID."/archives_comparaison";

$tab_file = array();
foreach( $basedir as $bdir ) {
	$dir = opendir($bdir);
	while ($file = readdir($dir)) {
		if(preg_match("/etat_".$s."_([0-9]{4})([0-9]{2})([0-9]{2})[-]([0-9]{2})([0-9]{2})([0-9]{2}).php/",$file,$tok)){
			preg_match("/home\/dirind\/www\/logs(_OLD)?\/".$SITE_ID."\/archives_([a-z]+)/",$bdir,$tokk);
			$date_tmp = $tok[1]." ".$tok[2]." ".$tok[3]." à ".$tok[4]."h ".$tok[5]."m ".$tok[6];
			$tab_file[ $tok[1].$tok[2].$tok[3].$tok[4].$tok[5].$tok[6] ] = array($bdir."/".$file,$tokk[2], $date_tmp);
			
		
			$contenu = file($bdir."/".$file);
			if(!preg_match("/\<\?php/",$contenu[0])){
			    $fpFile = fopen($bdir."/".$file,"w+");
			    fwrite($fpFile,"<?php\n");
		
			    foreach($contenu as $ligne){
			        fwrite($fpFile,$ligne);
			    }
		
			    fwrite($fpFile,"?>\n");
			}
		}
	}
}
?>
<html>
	<head>
		<title>Récupération d'archives (Validation ou Comparaison) et en un click faire une remise en base</title>
		<script type="text/javascript" language="javascript">
				function affichage(num) {	
					var item = null;
					if(document.getElementById) {
						item = document.getElementById(num);
					}else {
						if(document.all) {
							item = document.all[num];
						}else {
							if(document.layers) {
								item = document.layers[num];
							}
						}
					}
					if(item) {
						if(item.style) {
							if(item.style.display == '') {	
								item.style.display = 'none';
							}else { 
								item.style.display = ''; 
							}
						}else {
							if(item.visibility == 'show') {	
								item.visibility = 'hidden';
							}else {	
								item.visibility = 'show';
							}
						}
					}
				}
				
				function confirme(typ) {
					if( confirm(" Voulez vous vraiment écraser le contenu de la base par les requêtes ci dessus ? \n\n Pas de retour POSSIBLE !") ) {
						document.location.href = document.location.href+typ;
					}
					return false;
				}
		</script>
		<style type="text/css">
			a,a:visited {
				cursor: pointer;
				color: #AFAFAF;
				text-decoration: none;
			}
			a:hover {
				color: <?= $SITE_FGCOLOR ?>;
				text-decoration: underline;
			}
			.div_req {
				width:100%;
				padding: 5px;
				border: 1px solid #999999;
				text-align:left;
			}
		</style>
	</head>
	<body bgcolor="<?= $SITE_BGCOLOR ?>" style="text-align:center;"><font color="#FFFFFF">
		<center><?= $NoteDebug->Wiki('archives_serveur',2) ?></center>
		<br><br>
<?
	$NoteDebug->Calque();
if( count($tab_file) && !empty($tab_file) ) {
	krsort($tab_file);
	flush();
	
	foreach ($tab_file as $ref => $tab){
		$do_it = isset($type)&&isset($faire)?($type == $tab[1] && $faire == $ref):false;
		if( (!isset($type) && !isset($faire)) || $do_it ) {
			echo "<br><center><b>";
			if( !isset($type) ) {
				echo "<a style=\"cursor: pointer;\" onclick=\"affichage('".$ref."');\">";
			}
			echo $tab[1]." du ".$tab[2]." (".$do_it.")";
			if( !isset($type) ) {
				echo "</a>";
			}
			echo "</b></center>\n";

			include($tab[0]);
			
			
			foreach($data["Produit"] as $id => $infos){
			    $sqlProd = "REPLACE INTO Produit SET ID = '".$id."'";
			    foreach($infos as $nomChamp => $valChamp){
			        if($nomChamp != "ID"){
			            $sqlProd .= " ,".$nomChamp." = '".addslashes(stripslashes($valChamp))."'";
			        }
			    }
			    
			    echo $sqlProd.";<br><br>";
			}
		}
	}
}elseif( isset($s) ) {
	echo  "<center>AUCUN RESULTAT</center>\n";
}
if( isset($type)&&isset($faire) || isset($s) ) {
	echo "<center><a href=\"/private/patch/ArchiveValidation.php\">Autre société</a></center>\n";
}else {
	echo "<form action='?' method='get' />Societe : <input type='text' value='".$s."' name='s' /></form>\n";
}
	$NoteDebug->Affiche();
?>
		</font>
	</body>
</html>
