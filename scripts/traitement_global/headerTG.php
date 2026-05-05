<?php
/**
 * On génére les headers correspondants à la page si demandé
 */
$NoteDebug->InitBlock( 'TG_header'.$NpasseTG , 'TG/headerTG.php '.$NpasseTG );
if($traitement){
	//	Header HTML géré par URLSite.class
	if( !$NoHeaderTag ) {
		include("/home/dirind/www/".$SITE_NAME."/scripts/header_tags.inc.php");
	}
}

if($traitement){
	// Cadre (nav + pub + recherche + wait) demandé
	if(!$NoCadre) {
		$REQURI = $_SERVER['REQUEST_URI'];
		$MotCle = preg_replace("/[-_]/"," ",$MotCle);
		$MDR = $MOTEUR_DE_RECHERCHE;
		$wait = 1;
		include("/home/dirind/www/".$SITE_NAME."/scripts/header.php");
		flush();
	}
}
$NoteDebug->EndBlock('TG_header'.$NpasseTG);

// Les infos de DEBUG
if( $NpasseTG == 1 ) {
	if( $__VISITEUR__->debug ) {
		$NoteDebug->InitBlock('TG_cookie'.$NpasseTG , "enregistrement cookie effectué");
		$NoteDebug->Comment( $print_cookie );
		$NoteDebug->EndBlock('TG_cookie'.$NpasseTG );
		$NoteDebug->InitBlock('TG_visiteur'.$NpasseTG , "Action dans Visiteur");
		$NoteDebug->Comment( '<br />'.$__VISITEUR__->debug );
		$NoteDebug->EndBlock('TG_visiteur'.$NpasseTG );
	}
}
?>
