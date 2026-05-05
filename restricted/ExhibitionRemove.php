<?php
//parametre attendu : id du salon à supprimer
if(!isset($salon)){
	die('<script type="text/javascript">alert("id manquant");window.close();</script>');
}
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/waitSearch.class.php");
include_once '/home/dirind/www/'.$__GLOB__->SITE_NAME().'/restricted/nifty/divArrondie.class.php';	
include_once '/home/dirind/www/'.$__GLOB__->SITE_NAME().'/private/salon/Salon.class.php';
include_once '/home/dirind/www/'.$__GLOB__->SITE_NAME().'/private/salon/libSalon.class.php';
$libSalon = new libSalon();
$reloadAndClose = '
<script type="text/javascript">
	window.opener.location.reload();
	window.close();
</script>';
//actions du formulaire de suppression
$act = $_POST['act'] ? $_POST['act'] : false;
if($act){
	//act SUPPRIMER + TRANSFERER les exposants
	if($act=='supprimerTransferer'){
		$libSalon->l->w('/r/ExhibitionRemove.php (methode '.$_SERVER['REQUEST_METHOD'].") $_COM", "COMMENTAIRES:\n----------\non supprime $salon et on redirige vers $salonPourTransfert");
		Salon::supprimerTransferer($salon, $salonPourTransfert);
	}
	//act SUPPRIMER + SUPPRIMER les exposants
	elseif($act=='supprimerSupprimer'){
		$libSalon->l->w('/r/ExhibitionRemove.php (methode '.$_SERVER['REQUEST_METHOD'].") $_COM", "PARAMETRES:\n----------\non supprime $salon et on supprime ses liaison avec des exposants");
		Salon::supprimer($salon);
	}
	die($reloadAndClose);
}
//appel initial de la page
else{
	//s'il n'y a pas de salons associés, on vire
	$objSalon = new Salon();
	$objSalon->init($salon);
	if(count($objSalon->getAnnonceursParticipants())==0){
		$libSalon->l->w('/r/ExhibitionRemove.php (methode '.$_SERVER['REQUEST_METHOD'].") $_COM", "COMMENTAIRE:\n----------\nil n'y a aucun annonceurs participants, donc on supprime et on ferme");
		$objSalon->delete();
		die($reloadAndClose);		
	}
	//s'il y a des salons associés, on demande ce qu'il faut faire (transférer? supprimer?)
	else{
		$libSalon->l->w('/r/ExhibitionRemove.php (methode '.$_SERVER['REQUEST_METHOD'].") $_COM", "COMMENTAIRE:\n----------\nil y a des annonceurs participants, donc on supprime et on redirige");

		$waitSearch = new waitSearch();
		$divArr = new divArrondie(array('principale'));
		$divArr->setDegrade('principale', true);

		//rendu html
		$html = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
		<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
		<head>
			<meta http-equiv="Page-Exit" content="blendTrans(Duration=0.5)" />
			<link href="/restricted/FicheSociete_Style.css" rel="stylesheet" type="text/css"/>
			'.$waitSearch->getHtmlHead().'
			<title>'.$SITE_LABEL.'</title>
			<style>
			body{
				font-size:12px;
			}
			.puce{
				float:left;
				font-weight:bold;
				font-size:20px;
			}
			.apresPuce{
				float:left;
				padding:2px;
				padding-top:9px;
				margin-left:5px;
				width:630px;
			}
			#message{
				padding:10px;
				padding-left:0px;
			}
			#titreMessage{
				text-align:center; 
				font-weight:bold;
				padding:15px;
			}
			#principale{
				padding:10px;
			}
			</style>
			'.$divArr->getHtmlHead().'
		</head>
		
		<body style="background-color:'.$SITE_BGCOLOR.';">
		
			'.$waitSearch->getHtmlBody().'
			<form id="formSupprimeSalon" name="formSupprimeSalon" action="" method="post">
				<input type="hidden" id="salon" name="salon" value="'.$salon.'" />
				<input type="hidden" id="act" name="act" value="'.$act.'" />
				<div id="principale">
				
					<div id="message">
						<div id="titreMessage">
							Vous ne pouvez pas supprimer ce salon car il a des exposants associés !
						</div>
						Vous avez le choix entre:
					</div>
					
					<div style="margin-left:10px;">
						<div class="puce">1</div>
						<div class="apresPuce">
							Supprimer quand meme ce salon et <b>TRANSFERER</b> les exposants <br/>vers le salon ci dessous:<br/><br/>
							<div style="text-align:center">
								'.$libSalon->getSelectSalonActifs('salonPourTransfert', $salon).'<br />
								<input 	type="button" 
										name="suptrans" 
										value="Supprimer le salon + TRANSFERER les exposants" style="height:25px;" 
										onclick="document.formSupprimeSalon.act.value=\'supprimerTransferer\'; document.formSupprimeSalon.submit();"/>
							</div>
						</div> 
						<div style="clear:both"> </div>
						<div style="padding:0px; padding-top:10px; padding-bottom:10px;">ou</div>
						<div class="puce">2</div>
						<div class="apresPuce">
							Supprimer ce salon + <b>supprimer</b> les liens exposants<br /><br/>
							<div style="text-align:center">
								<input 	type="button" 
										name="supsup" 
										value="Supprimer le salon + Supprimer liens exposants" style="height:25px;"
										onclick="document.formSupprimeSalon.act.value=\'supprimerSupprimer\'; document.formSupprimeSalon.submit();"/>
							</div>
						</div>
						<div style="clear:both"> </div>
					</div>
					
				</div>
			</form>
			'.$waitSearch->cacher().'	
		</body>
		</html>';
		echo $html;
	}
}
?>
