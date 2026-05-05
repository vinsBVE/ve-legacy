<?php
	include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php";
	include("/home/dirind/www/".$SITE_NAME."/restricted/DivClicDroit.class.php");
	
	// Les demandes de modifications ont leur menus : les actives
	$objMenuM = new DivClicDroit("MenuEnJeu",'420px;',"#545454","solid","1","#6f7f6f","itemMenuType","itemMenuTypeOn");
	$objMenuM->AddItem("Editer les informations","editer_information_gazette","edit_info");
	$objMenuM->AddItem("Editer en tant que developpeur","editer_automate_gazette","edit_autom");
	$objMenuM->AddItem("Supprimer définitivement la requête","DemandeSuppRequete","demande_supp");

	// Les demandes de modifications ont leur menus : les INactives
	$objMenuA = new DivClicDroit("MenuHorsJeu",'420px;',"#545454","solid","1","#6f7f6f","itemMenuType","itemMenuTypeOn");
	$objMenuA->AddItem("Editer les informations","editer_information_gazette","edit_info");
	$objMenuA->AddItem("Editer en tant que developpeur","editer_automate_gazette","edit_autom");
	$objMenuA->AddItem("Supprimer définitivement la requête","DemandeSuppRequete","demande_supp");
	$objMenuA->AddItem("Réactiver la dérive","remise_en_jeu","retour_play");
	
	// Les demandes de modifications ont leur menus : les Inactives en création n'ayant ni script ni automate
	$objMenuS = new DivClicDroit("MenuHorsJeuSansScript",'420px;',"#545454","solid","1","#6f7f6f","itemMenuType","itemMenuTypeOn");
	$objMenuS->AddItem("Editer les informations","editer_information_gazette","edit_info");
	$objMenuS->AddItem("Editer en tant que developpeur","editer_automate_gazette","edit_autom");
	$objMenuS->AddItem("Supprimer définitivement la requête","DemandeSuppRequete","demande_supp");
?>
<html>
	<head>
		<title>Création, Modification en cours et Requêtes en Attente</title>
		<link href="/private/InterfaceAdmin.css.php" rel="StyleSheet" type="text/css">
		<style type="text/css">
			a.opePop,a.opePop:visited {
				font-size: 11px;
				color:<?=$SITE_FGCOLOR?>;
				text-decoration:none;
			}
			a.opePop:hover {
				text-decoration:underline;
				color:#FEFEFE;
			}
			.etiquette {
				position: absolute; 
				left: 100px;
				margin-top:15px;
				width: 500px;
				padding: 4px;
				border: 1px solid <?= $SITE_FGCOLOR ?>;
				background-color: #FFF6CC;
				color: #323232;
				font-size: 10px;
				text-align: left;
				line-height: 14px;
			}
			.MenuEnJeu,.MenuHorsJeu {  padding:2px; font-size:11px; font-weight: bold;	}
			.itemMenuType { color: #EFEFEF; cursor: pointer; font-size:10px; padding:2px; }
			.itemMenuTypeOn { color: <?= $SITE_FGCOLOR ?>; text-decoration:underline; cursor: pointer; font-size:11px; padding:2px; }
			#contenu td {
				color: #EFEFEF;
			}
			
			#contenu td a ,#contenu td a:visited{
				color: #EFEFEF;
				text-decoration:none;
			}
			#contenu td a:hover {
				color:<?= $SITE_FGCOLOR ?>;
				text-decoration: underline;
			}
		</style>
		<script type="text/javascript" src="/scripts/win_utils.js"></script>
		<script type="text/javascript" src="/restricted/XmlHttpGen.js"></script>
		<script type="text/javascript">
			var requete_en_cours = false;
		<? include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.util.js"; ?>
		</script>
		<? include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.js.php"; ?>
		<?php echo $objMenuA->PrintDiv(); ?>
		<?php echo $objMenuM->PrintDiv(); ?>
        <?php echo $objMenuS->PrintDiv(); ?>
	</head>
	<body onload="window.focus(); " style="margin-bottom:150px;">
	<?php $NoteDebug->Calque(); ?>
		<div id="title">Création, Modification en cours et Requêtes en Attente</div>
		<div style="text-align:center; padding:8px;">
			<input type="button" onclick="WinAjout = window.open('http://<?=make_url_site($l,'admin')?>/private/exceptionsDetection/detecter_derives.popup_ajout.php','AjoutDerive_<?=$SITE_ID?>','menubar=no, location=no, scrollbars=no, statusbar=no , resizable = yes , '+centered_param(350,250)); WinAjout.focus(); return false;" value="Créer une nouvelle requête" />
		</div>
<?
		// tableau de script et info deriv a completer si on rajoute des dérives
		include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.spec.php";
		
		// Préparation des requetes
		$date_traitement = array();
		$range_derive = array();
		$deriv_comm = array();
		$info_deriv = array();
		PrepaRequetes();
		
		list( $liste , $Nb ) = ListeNews('modif');
		if($liste && $Nb) {
?>	<br />
		<table id="contenu" cellpadding="0" cellspacing="0" width="100%">
            <col width="40"><col width="80"><col><col width="200">
            <thead>
    			<tr>
                    <th colspan="4" style="background-color:<?= $SITE_FGCOLOR ?>; color:#FEFEFE;">Requêtes Actives <span style="font-size:10px;">(Modifications)</span></th>
                </tr>
    			<tr>
                    <th>ID</th><th>Section</th><th>Nom</th><th>Modification demandée le</th>
                </tr>
            </thead>
            <tbody>

<?php
        while( $liste && $data = mysql_fetch_array($liste) ) {
			echo '<tr><td>'.$data['ID'].'</td><td>'.$data['Section'].'</td>'."\n";
			echo "\t".'<td><a href="#" onclick="'."editer_information_gazette(this); return false;".'" onmousemove="'."montre_etiquette('bubulle_".$data['ID']."',1);".'" onmouseout="'."montre_etiquette('bubulle_".$data['ID']."',0);".'" id="'.$data['Section'].'_'.$data['ID'].'_'.$data['Ordre'].'" '.$objMenuM->AddDivMenu().' >'.($data['NomDerive']?stripslashes($data['NomDerive']):'---').'</a>'."\n";
			echo "\t\t".'<div id="bubulle_'.$data['ID'].'" style="display:none;" class="etiquette">'.str_replace("\n","<br />",$data['Commentaire']).'</div>'."\n";
			echo "\t".'</td>'."\n";
			echo "\t".'<td><span onmouseout="'."montre_etiquette('bulle_".$data['ID']."',0);".'" onmousemove="'."montre_etiquette('bulle_".$data['ID']."',1);".'">'.($data['DateModif']?$data['DateModif']:'---').'</span>'."\n";
			echo "\t\t".'<div id="bulle_'.$data['ID'].'" style="display:none;" class="etiquette">'.str_replace("\n","<br />",stripslashes($data['RequeteAccess'])).'</div>'."\n";
			echo "\t".'</td>'."\n";
			echo '</tr>'."\n";
		}
?>
            </tbody>
    	</table>
<?	}
		list( $liste , $Nb ) = ListeNews('hsmodif');
		if($liste && $Nb) {
?>
		<br /><br />
		<table id="contenu" cellpadding="0" cellspacing="0" width="100%">
            <col width="40"><col width="80"><col>
            <thead>
                <tr>
                    <th colspan="3" style="background-color:<?= $SITE_FGCOLOR ?>; color:#FEFEFE;">Requêtes en attente <span style="font-size:10px;">(Modifications)</span></th>
                </tr>
    			<tr>
                    <th>ID</th><th>Section</th><th>Nom</th>
                </tr>
            </thead>
            <tbody>
<?		while( $liste && $data = mysql_fetch_array($liste) ) {
            $NoteDebug->Comment( "Requetes HS/modif ".$data['ID']." ; script = '".$script_deriv[$data['ID']]."' ; auto = '".$data['AutoRequete']."' ; champs = '".$data['ListeChamps']."' ");
		    if( (!empty($data['AutoRequete']) && !empty($data['ListeChamps'])) || (isset($script_deriv[$data['ID']])&&!empty($script_deriv[$data['ID']]) && file_exists("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/".$script_deriv[$data['ID']])) ) {
		        $objMenu = $objMenuA;
		        $NoteDebug->Comment(" cette dérive peut être réactiver ");
		        $balise = false;
		    }
		    else {
		        $objMenu = $objMenuS;
		        $balise = 'i';
		    }
			echo '<tr><td>'.$data['ID'].'</td><td>'.$data['Section'].'</td>'."\n";
			echo "\t".'<td><a href="#" onclick="'."editer(".$data['ID'].",'".$data['Section']."',".$data['Ordre'].",'gazet'); return false;".'" onmousemove="'."montre_etiquette('bubulle_".$data['ID']."',1);".'" onmouseout="'."montre_etiquette('bubulle_".$data['ID']."',0);".'" id="'.$data['Section'].'_'.$data['ID'].'_'.$data['Ordre'].'" '.$objMenu->AddDivMenu().' >';
			if($balise) {
			    echo '<'.$balise.' title="cette requête n\'a ni script associé ni automate configuré">';
			}
			echo ($data['NomDerive']?stripslashes($data['NomDerive']):'---');
			if($balise) {
			    echo '</'.$balise.'>';
			}
			echo '</a>'."\n";
			echo "\t\t".'<div id="bubulle_'.$data['ID'].'" style="display:none;" class="etiquette">'.str_replace("\n","<br />",$data['Commentaire']).'</div>'."\n";
			echo "\t\t".'<div id="bulle_'.$data['ID'].'" style="display:none;" class="etiquette">'.str_replace("\n","<br />",stripslashes($data['RequeteAccess'])).'</div>'."\n";
			echo "\t".'</td>'."\n";
			echo '</tr>'."\n";
        } ?>

            <tbody>
	    </table>
<?	}
		list( $liste , $Nb ) = ListeNews('hs');
		if($liste && $Nb) {   ?>
		<br /><br />
		<table id="contenu" cellpadding="0" cellspacing="0" width="100%">
			<col width="40"><col width="80"><col>
			<tr><th colspan="3" style="background-color:<?= $SITE_FGCOLOR ?>; color:#FEFEFE;">Requêtes en attente <span style="font-size:10px;">(Créations)</span></th></tr>
			<tr><th>ID</th><th>Section</th><th>Nom</th></tr>
<?		while( $liste && $data = mysql_fetch_array($liste) ) {
            $NoteDebug->Comment( "Requetes HS/crea ".$data['ID']." ; script = '".$script_deriv[$data['ID']]."' ; auto = '".$data['AutoRequete']."' ; champs = '".$data['ListeChamps']."' ");
		    if( (!empty($data['AutoRequete']) && !empty($data['ListeChamps'])) || (isset($script_deriv[$data['ID']]) && file_exists("/home/dirind/www/".$SITE_NAME."/private/".$script_deriv[$data['ID']])) ) {
		        $objMenu = $objMenuA;
		        $NoteDebug->Comment(" cette dérive peut être réactiver ");
                $balise = false;
		    }
		    else {
		        $objMenu = $objMenuS;
		        $balise = 'i';
		    }
			echo '<tr><td>'.$data['ID'].'</td><td>'.$data['Section'].'</td>'."\n";
			echo "\t".'<td><a href="#" onclick="'."editer(".$data['ID'].",'".$data['Section']."',".$data['Ordre'].",'gazet'); return false;".'" onmousemove="'."montre_etiquette('bubulle_".$data['ID']."',1);".'" onmouseout="'."montre_etiquette('bubulle_".$data['ID']."',0);".'" id="'.$data['Section'].'_'.$data['ID'].'_'.$data['Ordre'].'" '.$objMenu->AddDivMenu().' >';
			if($balise) {
			    echo '<'.$balise.' title="cette requête n\'a ni script associé ni automate configuré">';
			}
			echo ($data['NomDerive']?stripslashes($data['NomDerive']):'---');
			if($balise) {
			    echo '</'.$balise.'>';
			}
			echo '</a>'."\n";
			echo "\t\t".'<div id="bubulle_'.$data['ID'].'" style="display:none;" class="etiquette">'.str_replace("\n","<br />",stripslashes($data['Commentaire'])).'</div>'."\n";
			echo "\t\t".'<div id="bulle_'.$data['ID'].'" style="display:none;" class="etiquette">'.str_replace("\n","<br />",stripslashes($data['RequeteAccess'])).'</div>'."\n";
			echo "\t".'</td>'."\n";
			echo '</tr>'."\n";
		}
?>
	</table>
<?	}	?>
	<script type="text/javascript" language="javascript">
		setTimeout("VerifInfo(1)", 20000);
		window.opener.VerifInfo(0);
	</script>
<?php   $NoteDebug->Affiche();  ?>
	</body>
</html>
