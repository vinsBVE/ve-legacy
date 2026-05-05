<?php
/**
 * footer pour la recuperation des fonctions js utiles
 */
if( !isset($NoFooterJS) || !$NoFooterJS ) {
	if( isset($__GLOB__) ) {

        /*
         * Ancienne version du ClientScriptManager
         * conservé pour compatibilité avec l'ancien syteme
         * a NE PLUS UTILISER
        */
		foreach ($__GLOB__->tabGlobals["IncJS"] as $key => $val){
			echo $val;
		}
		if(count($__GLOB__->tabGlobals["FunJS"])){
			echo '<script language="javascript" type="text/javascript">'."\n";
			foreach ($__GLOB__->tabGlobals["FunJS"] as $key => $val) {
				echo $val;
			}
			echo '</script>'."\n";
		}

        /*
         * Fin ancienne version
         */
	}
	$footerJS='';
	if($gere_cache && Application::getPage()->getLowerCacheFileName() && !$NoCadre){
		$footerJS = 'hide_waitsearch()'."\n";
	}

	if($footerJS)
    {
        $__GLOB__->getCSM()->registerEndEval('End', $footerJS);
    }
}
?>
