<?php
/**
 * footer a inclure dans tous les scripts // gérée en TG pour include auto
 */
require_once('/home/dirind/www/'.Application::getSiteName().'/scripts/traitement_global/libGoogleAnalytics.php');


//Si on est bien dans le cas de l'affichage du cadre
if($traitement) {
	// footer ou pied de page
	if(!function_exists('make_url_footer') && (!isset($NoFooter) || !$NoFooter || !$NoFooterJS) ) {
		$NoteDebug->InitBlock( "TG_footer" , "TG/footer.php" );
		include_once "/home/dirind/www/".$SITE_NAME."/scripts/footer.php";
		//pour la recuperation des fonctions js utiles 
		include_once "/home/dirind/www/".$SITE_NAME."/scripts/footer_global.inc.php";
		$NoteDebug->EndBlock("TG_footer");
		$NoteDebug->InitBlock('TG_objet' , 'Liste des objets');
		$NoteDebug->ListeElem( &$__GLOB__->tabGlobals );
		$NoteDebug->EndBlock("TG_objet");

		//$timeDebutScript est declaree au debut de TraitementGlobal
		$timeFinScript = time();
		$dureeScript = $timeFinScript - $timeDebutScript;
		
		$warningTemps = false;
		if($dureeScript > 5){
		    $warningTemps = true;
		}
		$NoteDebug->Comment("<b><font style=\"color:red\">Duree du Script</font></b>: ".$dureeScript." s",$warningTemps);
		$memoireScript = memory_get_usage();
		$warningPoids = false;
		if($memoireScript > 15000000){
		    $warningPoids = true;
		}
		$NoteDebug->Comment("<b><font style=\"color:red\">Mémoire utilisée</font></b>: ".$memoireScript." o",$warningPoids);
		// Si on a des infos , on les remplis dans les calques InfoDebug
		$NoteDebug->Affiche();
		// Nouvelle version, appel un peu plus propre
		$gg_js = '
		    //Google Analytics
		    var s = document.createElement("script");
		    s.src = (document.location.protocol == "https:"? "https://ssl." : "http://www.")+"google-analytics.com/ga.js";
		    s.type = "text/javascript";
		    $("gg_analytics").appendChild(s);
		    surchargerEvenement(window, "load", function(){
		    	var pageTracker = _gat._getTracker("'.get_analytics_param($l).'");
		    	pageTracker._initData();
				pageTracker._setDomainName(".'.make_fin_url($l, $SITE_ID).'");
		    	pageTracker._trackPageview();
		    });
		';
		$__GLOB__->getCSM()->registerEndEval('googleAnalytics', $gg_js);
		// VLR L'affichage de la pub est maintenant géré en ajax, donc dans le fichier de cache
		if((!isset($MOTEUR_DE_RECHERCHE) or !$MOTEUR_DE_RECHERCHE) and (!isset($download_press) or !$download_press) and (!isset($NoPub) or !$NoPub)){
			$NoteDebug->Comment('<a style="cursor: pointer;" onclick="affichage(&#39;PubInfoDebug&#39;); return false;">__ <b>TG/GestionPub.inc.php</b> __</a><div id="PubInfoDebug" style="display:none; margin-left: 8px;">',false,'TG_pub');
	        $TrueContexte=$objUrl->getKey();
	        $pub_js = '
		        xmlhttp_ref = xmlhttp_gen();
		        if(typeof(ProdCatPrincipale)!=\'undefined\'){
		        	var idcatprod=ProdCatPrincipale;
		        }
		        else{
		        	var idcatprod="";		        	
		        }
		        if(typeof(socCatPrincipale)!=\'undefined\'){
		        	var idcatsoc=socCatPrincipale;
		        }
		        else{
		        	var idcatsoc="";
		        }
	            urlAjax = "/scripts/GestionPub.inc.php?_r="+Math.random()+"&Contexte='.$Contexte.'&TrueContexte='.$TrueContexte.'&idcatprod="+idcatprod+"&idcatsoc="+idcatsoc;
	            xmlhttp_ref.open("GET",urlAjax);
	            xmlhttp_ref.onreadystatechange=function(){
	                if( xmlhttp_ref.readyState==4) {
	                    if(xmlhttp_ref.responseText){
	                        $("pub2").innerHTML = xmlhttp_ref.responseText;
							var AllScripts=$("pub2").getElementsByTagName("script");
				            for (var i=0; i<AllScripts.length; i++) {
				                var s=AllScripts[i];
				                eval(s.innerHTML);
				            }
							affiche_pub();
	                    }
	                }
	            }
				xmlhttp_ref.send(null);
			';
			$__GLOB__->getCSM()->registerEndEval('pub', $pub_js);
			$NoteDebug->Comment("</div>");
		}
		echo '
				<div id="gg_analytics"></div>
			</div>
			<!-- JSEndEvalContainer -->'."\n";

		flush();
	}
}

?>
