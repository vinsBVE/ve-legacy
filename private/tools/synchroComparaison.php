<?php
error_reporting(E_NONE);
include_once("/home/dirind/www/".$SITE_NAME."/restricted/waitSearch.class.php");
$waitSearch = new waitSearch("Comparaison des fichiers... Veuillez patienter");

include_once("/home/dirind/www/".$SITE_NAME."/restricted/nifty/divArrondie.class.php");
$divArr = new divArrondie(array('divComparaison', 'divSuppression'));
$divArr->setDegrade('divComparaison', true);
$divArr->setDegrade('divSuppression', true);

include_once("/home/dirind/www/".$SITE_NAME."/restricted/simuleTitle.class.php");
$objSimuleTitle = new simuleTitle("dégradé", '1px solid '.$SITE_FGCOLOR, 600);
$objSimuleTitle->tailleTexte = '10'; //sinon defaut de la class simuleTitle

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>" />
	<title>Synchronisation</title>
	<link href="synchro.css" type="text/css" rel="stylesheet" />
	<link href="/scripts/global.css.php" rel="stylesheet" type="text/css"/>
	<?php
	echo $waitSearch->getHtmlHead(); //renvoi les scripts utilisés par la div
	echo $divArr->getHtmlHead();
	echo $objSimuleTitle->getJavascript();

	include_once "/home/dirind/www/".$SITE_NAME."/restricted/ajax.js.php";
	?>

	<script language="javascript">
		function selectAll(elem,filtre){
			for (var i=0; i<document.destinations.elements.length; i++){
				if (document.destinations.elements[i].name==filtre){
					document.destinations.elements[i].checked = elem.checked;
				}
			}
		}

		function supprimerFichier(nomFichier){
			nomFichier = escape(nomFichier); //placé là pour les fichier contenant un espace...
			//gestion pas terrible des caractères bizarres... peu mieux faire
			url = 'synchro.ajax.php?action=supprimerFichier&parametres='+nomFichier;
			r = sjaxIt(url);
			if (r!='1') {
				alert(r);
				document.getElementById(nomFichier).style.color='red';

			}
			else{
				document.getElementById(nomFichier).style.display='none';
			}
		}

		function visualiserFichier(e, nomFichier){
			nomFichier = escape(nomFichier); //placé là pour les fichier contenant un espace...
			url = 'synchro.ajax.php?action=visualiserFichier&parametres='+nomFichier;
			r = sjaxIt(url);
			if (r!='-1') {
				//alert(r);
				afficheTitle(e,r,0);
			}
			else{
				alert('Erreur: fichier absent!');
			}
		}


		function nettoyerRepertoire(nomRepertoire, nomsFichiers){
			if(confirm('Effacer tous les fichiers absent du référentiel pour '+nomRepertoire+'?')){
				var r='';
				var erreur = '';
				tabNomFichier = nomsFichiers.split(/§§§/);
				for(i=0; i<tabNomFichier.length; i++){
					url = 'synchro.ajax.php?action=supprimerFichier&parametres='+nomRepertoire+tabNomFichier[i];
					r=sjaxIt(url);
					if (r!='1') {
						erreur += r+"\n";
						document.getElementById(nomRepertoire+tabNomFichier[i]).style.color='red';
					}
					else{
						document.getElementById(nomRepertoire+tabNomFichier[i]).style.display='none';
					}
				}
				if (erreur!='') {
					alert(erreur);
				}
				else{
					document.getElementById(nomRepertoire).style.display='none';
				}
			}
		}


	</script>
</head>

<body>
	<?php
		echo $waitSearch->getHtmlBody(); //renvoi le code html de la div
        echo $objSimuleTitle->getDiv();

		flush();
		include_once("synchro.func.php");

		/////////////////////////////////////////////////////////////////////////////////////////////////////////////
		//Si action = copie
		if ($action=='copie') {

			?>
			<b>Copie des Fichiers</b>
			<hr />
			<div id='sortie' style="width:100%;" ></div><?php
			//on compte combien il y a de fichiers
			$nb=0;
			foreach($tabChemBaseDest as $cbd) $nb += sizeof($$cbd);
			//if ($nb > 2000) echo "<br>$nb fichiers non synchronisés ??? Ludo ? c'est toi ?<br>";
			//on copie
			foreach($tabChemBaseDest as $cbd){
				foreach ($$cbd as $origDest){
					$nb--;
					$tmp = explode("²²²",$origDest);
					if (count($tmp)!=2) {
						echo "erreur dans la récupération de la source et de la destination";
						die();
					}else{
						$from = $tmp[0];
						$to = $tmp[1];
						if ($from!='' && $to!=''){
							copyForce($from, $to);
						}
					}
				}
			}
			echo sortie("Synchronisation terminée ! <br><br><br><div align='center' ><a href='synchro.php'>Retour</a></div><br><br><br>");
			echo $waitSearch->cacher();
		}
		else{
			//Si action != copie
			afficheComparaison($ListeRepOrig, $repCourant, $tabChemBaseDest, $masque);
		}
		/////////////////////////////////////////////////////////////////////////////////////////////////////////////

		echo $waitSearch->cacher();

	?>
	<div style="height:800px;"></div>
</body>
</html>
