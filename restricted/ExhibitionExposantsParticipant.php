<?php
if(!isset($idSalon)) die('identification salon manquante');

include_once '/home/dirind/www/' . $__GLOB__->SITE_NAME() . '/private/salon/libSalon.class.php';
include_once '/home/dirind/www/' . $__GLOB__->SITE_NAME() . '/private/salon/Salon.class.php';
include_once "/home/dirind/www/" . $__GLOB__->SITE_NAME() . "/restricted/lib/LibAssoTech.class.php";
include_once "/home/dirind/www/" . $__GLOB__->SITE_NAME() . "/restricted/waitSearch.class.php";
$waitSearch = new waitSearch();

//premier jet html
echo '
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
    <link href="/restricted/FicheSociete_Style.css" rel="stylesheet" type="text/css"/>
	<link href="/restricted/ExhibitionExposantsParticipant.css" rel="stylesheet" type="text/css"/>
';
?>

<script>
	function displayAssoCom(id) {
    	var getParam = '';
   		if (id != '') {
       		getParam = '&assoCom='+id;
   		}
   		window.location = 'ExhibitionExposantsParticipant.php?idSalon='+ <?=$idSalon;?> + getParam;
   	return;
	}
</script>

<?php
echo $waitSearch->getHtmlHead().'
    <title>'.$SITE_LABEL.'</title>
</head>
<body style="background-color:'.$SITE_BGCOLOR.';">
	'.$waitSearch->getHtmlBody();
flush();

//construction de la classe outil
$libSalon = new LibSalon();
$libSalon->l->w('/r/ExhibitionExposantsParticipant.php ');

$salon = new Salon();
$salon->init($idSalon, $l);

//Récupere la liste des exposants a afficher
if(isset($assoCom)){
	$listeExposants = $salon->getAnnonceursParticipants($assoCom);
}

else {
	$listeExposants = $salon->getAnnonceursParticipants();
}

$salesPerson = new LibAssoTech();

//génération du tableau des exposants
$html=$libSalon->getHtmlTableExposants($listeExposants);

echo '
	<form name="recherche" id="recherche" action="'.$_SERVER['PHP_SELF'].'" method="post">
		<div id="titreListeExposants">
			<table border="0" valign="center" height="60px" width="500px">
				<tr>
					<td align="left">Liste des exposant associés au salon<br /><b>'.$salon->nom.'</b>
					</td>
					<td align="right">Filtrer par commercial<br />
						<select name="salesPerson" id="salesPerson" onchange="displayAssoCom(this.options[this.selectedIndex].value)"><option value="" selected>- Tous -</option>'.(isset($assoCom) ? $salesPerson->getAssoComOptions($assoCom) : $salesPerson->getAssoComOptions(0)).'</select>
					</td>
				</tr>
			</table>
		</div>
		<div id="listeExposants">
			'.$html.'
		</div>
		<input type="hidden" name="idSalon" id="idSalon" value="'.$idSalon.'"/>
	</form>
	'.$waitSearch->cacher().'
</body>
</html>';
?>
