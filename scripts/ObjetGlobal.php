<?php
if(!$SITE_NAME) {
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
}
if( !isset($__GLOB__) ) {
	include_once('/home/dirind/www/'.Application::getSiteName().'/restricted/GlobalVar.class.php');
	/**
	 * @theme : formulaire nécessaire a toutes les pages pour la gestion des redirections
	 * la soumission du formulaire permet de ne pas perdre le referrer contrairement a un document.location = ...
	 */
	$tab_inc["form_goto_page_direct"] = '
			<form name="form_goto_page_direct" id="form_goto_page_direct" method="post" action="">
				<input type="hidden" name="insert_recherche_position_input" value="">
			</form>'."\n";
	$DEBUG = Application::getDebug();
	$tabGlobal = array(	"SITE_ID"=>(isset($SITE_ID)?$SITE_ID:false),
						"SITE_NAME"=>(isset($SITE_NAME)?$SITE_NAME:false),
						"MOTEUR_DE_RECHERCHE"=>(isset($MOTEUR_DE_RECHERCHE)?$MOTEUR_DE_RECHERCHE:false),
						"SITE_BGCOLOR"=>(isset($SITE_BGCOLOR)?$SITE_BGCOLOR:false),
						"SITE_FGCOLOR"=>(isset($SITE_FGCOLOR)?$SITE_FGCOLOR:false),
						"SITE_LNKCOLOR"=>(isset($SITE_LNKCOLOR)?$SITE_LNKCOLOR:false),
						"SITE_LABEL"=>(isset($SITE_LABEL)?$SITE_LABEL:false),
						"SCRIPT_URI"=>(isset($SCRIPT_URI)?$SCRIPT_URI:false),
						"QUERY_STRING"=>(isset($QUERY_STRING)?$QUERY_STRING:false),
						"HOSTNAME"=>(isset($HOSTNAME)?$HOSTNAME:false),
						"CONTEXT"=>(isset($CONTEXT)?$CONTEXT:false),
						"c"=>(isset($c)?$c:false),
						"l"=>(isset($l)?$l:false),
						"DEBUG"=>($DEBUG?$DEBUG:false),
						"LOG_PATH"=>"/home/dirind/www/logs",
						"FunJS" => array(),
						"IncJS" => (isset($tab_inc)?$tab_inc:false)
		);		
		$__GLOB__ = new GlobalVar($tabGlobal);
		if( isset($NoteDebug) ) {
			$__GLOB__->NoteDebug =& $NoteDebug;
		}
        unset($tab_inc["form_goto_page_direct"]);
	}
?>
