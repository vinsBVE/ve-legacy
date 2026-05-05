<?php
/**
 * Librairie de fonctions utilitaires
 */

if( !function_exists('remove_accents') ) {
	require_once Application::getPathBeginning() . '/lib/LogManager/LogManager.class.php';
	require_once Application::getPathBeginning() . '/restricted/lib/LibString.class.php';
	require_once Application::getPathBeginning() . '/scripts/Translator.php';
	require_once Application::getPathBeginning() . '/scripts/traitement_motcle.inc.php';
    /**
	 * Supprime les accents et les caractère spéciaux d'une chaîne de caractères en
	 * le remplacant par l'équivalent non accentué
	 *
	 * @param string $str : chaîne à traiter
	 * @return string : chaîne nettoyé des accents
	 */
    function remove_accents($str){
       return LibString::removeAccents($str, false, false);
    }

    /**
     * Supprime les mots courts que l'on trouve trop couramment les articles surtout "de la ..."
     * @param string $str : chaîne à traiter
     * @param string $l : la langue de la chaîne
     * @return string la chaine nettoyée
     */
    function remove_short_words($str, $l='En'){
    	global $ShortWordss;
    	if(!isset($ShortWordss) || empty($ShortWordss)){
    		$ShortWordss = array(
				'Fr'=>Translate(1141,'Fr'),
				'En'=>Translate(1141,'En'),
				'De'=>Translate(1141,'De'),
				'It'=>Translate(1141,'It'),
				'Es'=>Translate(1141,'Es')
			);
   	}
        $shortWordsPattern = preg_replace('/^\||\|$/', '', $ShortWordss[ucfirst($l) ]);
        str_replace(array('&#39;', "'"), ' ', $shortWordsPattern);
        $shortWordsPattern = ' '.trim(str_replace('|', ' | ', $shortWordsPattern)).' ';
        $shortWordsPattern = explode('|', $shortWordsPattern);
        $str = str_replace($shortWordsPattern, ' ', ' '.$str.' ');
        return preg_replace('/\s+/', ' ', trim($str));
    }

    /**
	 * Traduction de format HTML -> TEXT
	 *
	 * @param string $html HTML à rendre en TEXT
	 * @return string : format TEXT
	 */
    function html2txt($html){
        $txt = $html;

        $txt = str_replace("\t","",$txt);
        $txt = str_replace("\r","",$txt);

        // suppr du javascript et des styles
        $txt = preg_replace('/<script language="javascript" type="text\/javascript">.*<\/script>/',"",$txt);
        $txt = preg_replace('/<style type="text\/css">.*<\/style>/',"",$txt);

        // replace special <img src=''>
        $txt = str_replace(" alt='","¤",$txt);
        $txt = preg_replace("/<img[^¤]*¤([^']+)'[^>]*>/","\\1",$txt);
        // replace special <img src="">
        $txt = str_replace(' alt="',"¤",$txt);
        $txt = preg_replace('/<img[^¤]*¤([^"]+)"[^>]*>/',"\\1",$txt);

        // replace special <a href=''>
        $txt = str_replace(" href='","¤",$txt);
        while ( preg_match("/<a[^¤]*¤([^']+)'[^>]*>([^<]+)<\/a>/i",$txt,$regs)) {
            $href = trim($regs[1]);
            $content = trim($regs[2]);
            if( ($href == $content) || ($href=="mailto:".$content) || ($href=="http://".$content) || ($href=="http://".$content."/") || (strstr($href,"javascript:")) ) $txt = str_replace($regs[0],$content,$txt);
            else $txt = str_replace($regs[0],$content."\n".$href,$txt);
        }

        // replace special <a href="">
        $txt = str_replace(' href="',"¤",$txt);
        while ( preg_match('/<a[^¤]*¤([^"]+)"[^>]*>([^<]+)<\/a>/i',$txt,$regs)) {
            $href = trim($regs[1]);
            $content = trim($regs[2]);
            if( ($href == $content) || ($href=="mailto:".$content) || ($href=="http://".$content) || ($href=="http://".$content."/") || (strstr($href,"javascript:")) ) $txt = str_replace($regs[0],$content,$txt);
            else $txt = str_replace($regs[0],$content."\n".$href,$txt);
        }

        // replace special du </blockquote>
        $txt = str_replace("</blockquote>\n","\n",$txt);
        $txt = str_replace("</blockquote>","\n",$txt);

        // replace special du </p>
        $txt = str_replace("</p>\n","\n",$txt);
        $txt = str_replace("</p>","\n",$txt);

        // replace special du <br>
        $txt = str_replace("<br>\n","\n",$txt);
        $txt = str_replace("<br>","\n",$txt);
        $txt = str_replace("<br/>","\n",$txt);

        // pour tout le reste, je vire les balises
        $txt = preg_replace("/<[^>]+>/","",$txt);

        return $txt;
    }
    /**
     * fonction obsolete
     * la table VisiteurLog n'existe plus
     * on garde la declaration pour ne pas générer d'erreur au niveau des scripts qui l'utilisent
     */
    function trace($IDV, $cle){
       /* $q = "update VisiteurLog set Valeur=Valeur+1 where IDV = '$IDV' and Cle = '".$cle."' ";
        $r = mysql_load_balanced_query($q, "www");
        if( !$r || mysql_affected_rows()<1 ){
            $q = "insert into VisiteurLog (IDV, Cle, Valeur , Init ) values ('$IDV','$cle','1',now()) ";
            $r = mysql_load_balanced_query($q, "www");
        }*/
       //La table visiteur Log n'existe plus
    }

    /**
     * Le but : transformer un tableau PHP, en un tableau JS
     * Ce tableau ne doit pas contenir d'objet ou de ressource PHP !!! (pas de contrôle, mais le script JS plantera)
     *
     * @public
     * @param array $php_array => le tableau PHP à traduire en JS
     * @param string $js_array_name => le nom du tableau JS qui sera construit
     * @return string => le script JS permettant la construction du tableau
     * En cas d'errur : retourne FALSE et une erreur de type E_USER_NOTICE est generée
    */
    function php2js( $phpArray, $jsArrayName ) {
        // contrôle des parametres d'entrée
        if( !is_array( $phpArray ) ) {
            trigger_error( "php2js() => 'array' attendu en parametre 1, '".gettype($phpArray)."' fourni !?!");
            return false;
        }
        if( !is_string( $jsArrayName ) ) {
            trigger_error( "php2js() => 'string' attendu en parametre 2, '".gettype($jsArrayName)."' fourni !?!");
            return false;
        }
        // Création du tableau en JS
        $scriptJS = "var {$jsArrayName} = new Array();\n";
        // on rempli le tableau JS à partir des valeurs de son homologue PHP
        reset($phpArray);
        while( list($key, $value) = each($phpArray) ) {
            if( is_int($key) )  $scriptJS.= "{$jsArrayName}[{$key}] = '{$value}';\n";
            // sinon avec les guillemets
            else $scriptJS.= "{$jsArrayName}['{$key}'] = '{$value}';\n";
        }
        // Et retourn le script JS
        return $scriptJS;
    } // fin de la fonction php2js

    /**
     * Décode un string json sérialisé dans un fichier. Retourne le résultat dans un objet
     * par défaut ou dans un array associatif si le paramètre $asArray et TRUE. Si le fichier
     * n'existe pas ou ne contient pas un string json valide, la fonction retourne FALSE
     *
     * On retourne un objet par défaut pour rester en phase avec le fonctionnement de la fonction
     * json_decode native
     *
     * @param string $fullFilePath Chemin complet du fichier contenant le string à decoder
     * @param boolean $asArray Dit si on doit retourner le résultat comme objet ou array.
     * @return mixed FALSE ou StdClass ou array selon le cas
     */
    function jsonDecodeFromFile($fullFilePath, $asArray=false) {
        $decodedVariable = false;
        if (file_exists($fullFilePath)) {
            // On récupère le contenu du fichier
            $filePointer = fopen($fullFilePath, 'r');
            $jsonString = fread($filePointer, filesize($fullFilePath));
            fclose($filePointer);

            // On déserialise le contenu json
            $decodedVariable = json_decode($jsonString, $asArray);
        }

        // Si on a un null dans la variable, le décodage a foiré: on transforme en false
        if (is_null($decodedVariable)) {
        	$decodedVariable = false;
        }

        return $decodedVariable;
    }

    /**
	 * Fonction qui extrait les chaines entre ""
	 */
	function extractStrBetweenDoubleQuotes($str){
		if(preg_match_all("(\"[^\"]*\"(?:\n¤¤)?)", $str, $output)){
			foreach($output[0] as $n=>$mot){
				$retourLigne = mb_substr($mot, mb_strlen($mot, PROJECT_CHARSET)-2, 2, PROJECT_CHARSET)=="¤¤";
				if($retourLigne){
					$result[stripslashes(mb_substr($mot, 1, mb_strlen($mot, PROJECT_CHARSET)-4, PROJECT_CHARSET))] = str_replace("\n¤¤", "\n", $mot);
				}else{
					$result[stripslashes(mb_substr($mot, 1, mb_strlen($mot, PROJECT_CHARSET)-2, PROJECT_CHARSET))] = $mot;
				}
			}
		}else{
			$result = false;
		}
		return $result;
	}

    /**
     * Force le flush des Varnish.
     *
     * @param integer $companyId Id de la société.
     * @param string  $siteId    Site courant (di, ae ,ne, me).
     *
     * @return void
     */
    function updateForceFlushFlag($companyId, $siteId){
        $intCompanyId = TypeCaster::toInteger($companyId);

        /* @var $siteService SiteService */
        $siteService = Application::getIocComponent('SiteService');
        $siteBean = $siteService->getByName($siteId);

        /* @var $flushVarnishService FlushVarnishService */
        $flushVarnishService = Application::getIocComponent('FlushVarnishService');
        try{
            $flushVarnishService->forceFlushForCompanyId($siteBean, $intCompanyId, 'backoffice-php');
        }
        catch (RestRequestResultException $e) {
            require_once Application::getPathBeginning() . '/scripts/mail_multipart.fun.php';
            $to = 'dev-error-prod@virtual-expo.com';
            $subject = '[' . Application::getSiteId() . ']Erreur de flush varnish';
            $html = NULL;
            $text = 'Impossible de forcer le flush du cache varnish :\n
                Exception reçue : ' . $e->getMessage() . '\n
                StackTrace : ' . $e->getTraceAsString();
            $moreheader = NULL;
            $format = 'TXT';
            mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
        }
    }
}
?>
