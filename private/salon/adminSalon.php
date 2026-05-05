<?php
session_start();


/*
 * Interface d'administration des salons
 */
// Inclusion de la classe de librairie de fonctions de gestions des salons
include_once 'libSalon.class.php';

include_once Application::getPathBeginning() . '/restricted/waitSearch.class.php';
include_once Application::getPathBeginning() . '/restricted/nifty/divArrondie.class.php';
// Inclusion de la classe de librairie de fonctions pour l'autocomplete du non de salon (samir)
include_once Application::getPathBeginning() . '/private/salon/libSalon.class.php';
include_once Application::getPathBeginning() . '/const/salon.const.php';
// déclaration des aides sur les cellules du bandeau haut de recherche (samir)
include_once Application::getPathBeginning() . '/restricted/helpZone/helpZoneAffichage.class.php';
$helpzone1=new helpZoneAffichage("adminsalon", "tabrecher", "1px solid red");
// Mise en place du div arrondi
$divArr = new divArrondie(array('divArrondie'));
$divArr->setDegrade('divArrondie', TRUE);


// écran de chargement
$waitSearch= new waitSearch();

// On recupère le selecteur de rubrique :
$_ARGS = ${'_' . $_SERVER['REQUEST_METHOD']};

$_COM = $_ARGS['com'];

$alertMessage= '';

// Par défaut : accueil de l'admin salon : liste des catégories
if (empty($_COM ))
    $_COM = '';

// On instancie la librairie de fonctions de gestion des salons
$libSalon = new LibSalon();
$libSalon->l->w('/private/salon/adminSalon.php', "PARAMETRES:\n----------\n\$_COM=$_COM ");

// On recupere les valeurs a mettre dans les champs du formulaire de recherche
$searchParams = $libSalon->getSearchParams($_ARGS);

if($searchParams === FALSE){
	$searchParams = array(); //bugfix: leave empty since the method (getHtmlSalonEdit) is called several times below
}

switch ($_COM) {
	// Liste des salons après moteur de recherche
	default:
 	case 'search':
		if($searchParams !== FALSE) {
 			$contentHtml = $libSalon->getHtmlListeSalon($searchParams, $pageTitle, $pageSubTitle);
        }
		break;

	// Ajout d'un nouveau salon
	case 'addSalon':
 		$contentHtml = $libSalon->getHtmlSalonEdit($monIDSalon, $pageTitle, $pageSubTitle, $searchParams);
		break;

	// Creation d'un nouveau salon par copie d'un autre
	case 'copySalon':
		$idOrigin= (int)$_ARGS['origin'];
    	if( empty($idOrigin ) ) { $pageError= 'Impossible de trouver le salon à copier'; }
		else $idSalon = $libSalon->addSalonFromCopy($idOrigin);

		if ($idSalon) {
			$contentHtml = $libSalon->getHtmlSalonEdit($idSalon, $pageTitle, $pageSubTitle, $searchParams);
		} else {
			$pageError= $libSalon->getErrorString;
	 		$contentHtml = $libSalon->getHtmlListeSalon($searchParams, $pageTitle, $pageSubTitle);
		}
		break;

	// Formulaire d'edition d'un salon
	case 'editSalon':
 		$idSalon= (int)$_ARGS['salon'];
 		$contentHtml = $libSalon->getHtmlSalonEdit($idSalon, $pageTitle, $pageSubTitle, $searchParams);
		break;

	// Modification d'un salon
 	case 'doeditSalon':
 		$libSalon->saveSalon($_ARGS);
		// On positionne l'année du salon pour retomber sur une liste qui le contient
 		$contentHtml = $libSalon->getHtmlListeSalon($searchParams, $pageTitle, $pageSubTitle);
 		break;

 	// Suppression d'un salon
 	case 'deleteSalon':
 		$libSalon->deleteSalon($_ARGS['salon']);
 		$contentHtml = $libSalon->getHtmlListeSalon($searchParams, $pageTitle, $pageSubTitle);
 		break;
}


?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
	<?=$waitSearch->getHtmlHead()?>
	<?=$divArr->getHtmlHead()?>
	<title><?=$pageTitle?></title>
	<link rel="stylesheet" type="text/css" href="adminSalon.css?t=<?=time()?>" />
	<script type="text/javascript" src="customPopup.js"></script>
	<script type="text/javascript" src="adminSalon.js?t=<?=time()?>"></script>
	<!-- Inclusion des fonctions pour l'autocomplete du non de salon (samir) -->
<script language="javascript" type="text/javascript" src="/lib/jquery/jquery.js" ></script>
<script language="javascript" type="text/javascript" src="/lib/jquery/plugins/jquery.autocomplete.hack/jquery.autocomplete.js"></script>
<script type="text/javascript" src="/lib/jquery/releases/jquery.ui/1.7.2/ui/ui.datepicker.js"></script>
<script>
    $(document).ready(function () {
        $('input[id$=debutSalon]').datepicker({minDate: new Date(), dateFormat: "yy-mm-dd",
			onSelect:function(selectedDate){
			$('input[id$=finSalon]').val('');
			$('input[id$=finSalon]').datepicker("option","minDate",selectedDate);
		}});
		$('input[id$=finSalon]').datepicker({minDate: new Date(), dateFormat: "yy-mm-dd",
			onSelect:function(selectedDate){
			$('input[id$=debutSalon]').datepicker("option","maxDate",selectedDate);
		}});    });
</script>
</script>
<link rel="stylesheet" type="text/css" href="/lib/jquery/plugins/jquery.autocomplete.hack/jquery.autocomplete.css" />

	<?php
    //Ajout du javascript pour afficher l'aide
    echo(jsAide());
?>

</head>
<body onload="runDisable();" style="background-color:<?php echo $__GLOB__->SITE_BGCOLOR();?>;margin-left:0;margin-top:0">
    	<?php
		// affichage du bouton activer / désactiver l'aide
		echo helpZoneAffichage::getHtmlBoutonsOnOff();
		?>
<?=$waitSearch->getHtmlBody(); $waitSearch->afficher(); ?>

<?php
if( !empty($alertMessage ) ) { echo "<script>alert('".$alertMessage."');</script>"; } ?>
<div id="infos" style="left:50%; padding:3px; background:#FFFBCF; width:400px; margin-left:-200px; position: absolute; z-index:100; border:1px solid #000000; display:none">
	<p>Important !!!! d'une année sur l'autre il ne faut pas changer la date du salon ... mais dupliquer ce salon
Si on duplique un salon mais on ne connais pas encore la date exacte on le passe en en statu "DateValidating"
( ce salon s'affiche exactement comme si il était en statu "online" ... sauf que les date n'affiche pas le jour mais que le mois+année )
Si on ne veut plus travailler avec un salon dans le futur on le passe en statu "Abandon"
Quand un salon "Online" à sa date de fin salon < a date du jours : il est automatiquement plus visible
Le statu "Offline" ne doit être utiliser que pour supprimer un salon temporairement du listing
2 Filtre :</p>
<p>"Salon à renouveler" salon qui na pas été renouvelé et aucune des salon de ce groupe n'est en statu "Abandon"</p>
<p>"DateValidating" salons dont il faut rentrer la date exacte ... puis passer en statu Online</p>
</div>
<form method="get" action="" name="formulaire">
	<input type="hidden" name="com" value="search" />
    <table style="width:900px;">
    <tr>
        <td style="width:25%; text-align:right; margin-right:10px;">
            <img 	src="http://<?=make_url_site($__GLOB__->getVar('l'), 'img'); ?>/images_<?=$__GLOB__->SITE_ID(); ?>/2ai/contact/info1.png"
                    border="0"
                    onmouseover="document.getElementById('infos').style.display='block';"
                    onmouseout="document.getElementById('infos').style.display='none';"
                    alt="info"/></td>
        <td style="width:50%;">
            <div style="text-align:left; width:500px; padding:3px; margin:auto; background:#FFFFFF; border:1px solid #000000">
                <ul id="searchList">
                    <li>Recherche de salon : <br /><br />
                    <div <?php if (isset($helpzone1)) echo $helpzone1->inTheBalise().'style="padding: 2px; width: 96%;"' ;?>>
                        <table style="border:solid 1px #000000; margin:1px; text-align:left;" >
                        <tr>
                            <td>- Nom contient : </td>
                            <td><input type="text" name="searchName" value="<?php echo stripslashes($searchParams['searchName']) ?>" /></td>
                            <td rowspan="3"><input type="submit" value="Go" /></td></tr>
                        <tr>
                            <td>- Status est : </td>
                            <td><?=$libSalon->getSelectOnlineStatus($searchParams['searchStatus'],'searchStatus', false, true); ?></td>
                        </tr>
                        <tr>
                            <td>- Tri:</td>
                            <td><?php echo($libSalon->getSelectTri($searchParams['triSelon'])); ?></td>
                        </tr>
                        </table></div></li>
                    <li><a href="https://<?=make_url_site($__GLOB__->getVar('l')); ?>/private/salon/adminSalon.php?com=search&amp;toRenew=1">
                            Voir les salons à renouveler
                        </a>
                    </li>
                    <li><a href="https://<?=make_url_site($__GLOB__->getVar('l')); ?>/private/salon/adminSalon.php?com=search&amp;searchStatus=-2">
                            Voir les salons en DateValidating
                        </a>
                    </li>
                    <li><a href="https://<?=make_url_site($__GLOB__->getVar('l')); ?>/private/salon/adminSalon.php?com=search&amp;searchLogoExists=0">
                            Voir les salons sans logo
                        </a>
                    </li>
                    <li><a href="https://<?=make_url_site($__GLOB__->getVar('l')); ?>/private/salon/adminSalon.php?com=search&amp;searchDuplicates=1">
                            Voir les salons en doublon
                        </a>
                    </li>
                </ul>
       		</div></td>
        <td style="width:25%">&nbsp;</td>
    </tr>
    </table>
</form>
<h1 id="titrepage"><?=$pageTitle; ?></h1>
<div id="divArrondie" align="center" style="width:900px; padding:30px; margin:auto; text-align:center">
	<?=($pageSubTitle ? '<h3>'.$pageSubTitle.'</h3>' : '')?>
	<?=$contentHtml?>
</div>
<?=$waitSearch->cacher()?>
<?php
	//Fermeture du script de la zone d'aide
	echo initAide(FALSE);
// Appliquer le principe d'autocomplete sur le input de id=nomSalon (samir)
?>
<?=$libSalon->getFooterExhibitionListAdd("nomSalonRecherche")?>
<?=$libSalon->getFooterExhibitionListAdd("nomSalon")?>

</body>
</html>
