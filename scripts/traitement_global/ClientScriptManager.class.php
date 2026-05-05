<?php
class ClientScriptManager {

    protected $_cssVarArray = false;

    protected $_dependencies =	array(
		'/lib/jquery/plugins/jquery.formManipulator.js' => '/lib/jquery/plugins/jquery.hoverize.js',
		'/lib/jquery/plugins/jquery.formManipulator.js' => '/lib/jquery/plugins/jquery.hrefizer.js'
		);

        private $_Jquery                 = false;
        private $_JQueryAsMinified       = true;
		protected $_registeredJS 		 = array();				//Les scripts a inclure
		protected $_registeredCSS		 = array();				//Les css a inclure

		protected $_packsJs 			 = array();				//Les scripts a inclure
		protected $_packsCss			 = array();				//Les css a inclure

		protected $_styles 				 = array();				//Les css "en dur"
		protected $_headEvals			 = array();
		protected $_headVars 			 = array();				//Les variables globales
		protected $_headVarsNonEncode 	 = array();				//Les variables globales non encode (regex)
		protected $_headVarsRow 		 = array();				//Les variables globales empilables (array)
		protected $_headVarsRowNonEncode = array();				//Les variables globales empilables non encode (regex)
		protected $_startEvals 			 = array();				//Les instructions js juste apres le <body>
		protected $_endEvals 			 = array();				//Les instructions js juste avant le </body>


		public function __construct(){
		    $packsJS = array();
		    $packsCSS = array();
		    include Application::getPathBeginning().'/scripts/traitement_global/ClientScriptManager.inc.php';
		    $this->_packsJs = $packsJS;
		    $this->_packsCss = $packsCSS;
		}

		public function getCssVarArray(){
		    if(!$this->_cssVarArray){
		        $tpl = array();
		        include Application::getPathBeginning() . '/scripts/clientScriptManager/CssVars.php';
		        foreach ( $tpl as $key => $value ) {
		            $this->_cssVarArray[$key] = $value;
		        }
		    }
		    return $this->_cssVarArray;
		}

		public function filterFileName($fileName){
		    $fileName = str_replace('https://', '', $fileName);
		    $fileArray = explode('/', $fileName);
		    unset($fileArray[0]);
		    return '/'.implode('/', $fileArray);
		}

		public function getRenderedFileName($fileName, $css=false){
		    return ($css?self::renderCSSTag($fileName):self::renderJSTag($fileName));
		}

		/**
		 * @return $String le prefixe de l'url ou sont hébergé les js + css
		 * ex: https://static.directindustry.com
		 */
		public function getURLPrefix(){
		    return 'https://'.make_url_site(Application::getLanguage(), 'static');
		}


		/**
		 * Retourne un chaine minifiée
		 * NE FONCTIONNE PAS AVEC scriptaculous
		 * car scriptaculous teste le path ou se trouve le script
		 *      var path = s.src.replace(/scriptaculous\.js(\?.*)?$/,'');
		 *      var includes = s.src.match(/\?.*load=([a-z,]*)/);
		 *      (includes ? includes[1] : 'builder,effects,dragdrop,controls,slider,sound').split(',').each(
		 *      function(include) { Scriptaculous.require(path+include+'.js') });
		 * et cherche scriptaculous.js alors de la pack se nomme prototype.m.js
		 */
		public function getMinified($input, $css = false){
		    if(!$css){
		        include_once Application::getPathBeginning() . '/scripts/clientScriptManager/JSMin.class.php';
		        $JSMin = new JSMin($input);
		        $minified = $JSMin->pack();
		    }
		    else{
		        $minified = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $input);
		        // la suppression de la chaine '  ' provoque des erreurs sur certaines CSS
		        $minified = str_replace(array("\r\n", "\r", "\n", "\t", '    ', '    '), '', $minified);
		        // On s'assure de ne pas avoir d'url en di46 / di6 qui trainent
		        $minified = preg_replace('/https?:\/\/(ae|di|ne|me)4?6\./','https://img.', $minified);
		    }
		    return $minified;
		}



		public function isCssTemplate($script){
		    return(mb_strpos($script, '.tpl.css', 0, PROJECT_CHARSET)!==false);
		}


		///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		//							 				LES FONCTIONS DE REGISTER												 //
		///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


		//CSS ---------------------------------------------------------------

		public function registerCssVar($varName, $varValue){
		    $this->getCssVarArray(); //To ensure the cssVar attribute is initiated
		    $this->_cssVarArray[$varName] = $varValue;
		}

		public function registerCssFile($fileNames){
		    if(!is_array($fileNames)){
		        $fileNames = array($fileNames);
		    }
		    foreach($fileNames as $fileName){
		        $this->_registeredCSS[$fileName] = $fileName;
		    }
		}

		public function unregisterCssFile($fileName){
		    if(isset($this->_registeredCSS[$fileName])) {
		        unset($this->_registeredCSS[$fileName]);
		    }
		}

		public function registerStyle($key, $style){
		    $this->_styles[$key] = $style;
		}

		//JS ---------------------------------------------------------------

		public function registerHeadVar($varName, $varValue, $encode=true){
		    if($encode){
		        $this->_headVars[$varName] = $varValue;
		    }
		    else{
		        $this->_headVarsNonEncode[$varName] = $varValue;
		    }
		}

		public function registerHeadVarRow($varName, $rowKey, $rowValue, $encode=true){
		    if($encode){
		        $tempHeadVars = $this->_headVarsRow;
		    }
		    else{
		        $tempHeadVars = $this->_headVarsRowNonEncode;
		    }
		    if(!isset($tempHeadVars[$varName])){
		        $tempHeadVars[$varName] = array();
		    }
		    $tempHeadVars[$varName][$rowKey] = $rowValue;
		    if($encode){
		        $this->_headVarsRow = $tempHeadVars;
		    }
		    else{
		        $this->_headVarsRowNonEncode = $tempHeadVars;
		    }
		}

		/**
		 * 3 - Fonction d'enregistrement d'un script
		 * en dev, le script est inclut directement
		 * en prod, on stocke son url pour le packer
		 */
		public function registerScriptFile($fileNames){
		    if(!is_array($fileNames)){
		        $fileNames = array($fileNames);
		    }
		    foreach($fileNames as $fileName){
		        if(!isset($this->_registeredJS[$fileName])){
		            $this->checkDependencies($fileName);
		            $this->_registeredJS[$fileName] = $fileName;
		        }
		    }
		}

		public function registerHeadEval($key, $headEval){
		    $this->_headEvals[$key] = $headEval;
		}


		public function registerStartEval($key, $script, $context = 'document'){
		    $context = mb_strtolower($context, PROJECT_CHARSET);
		    if(!in_array($context, array('document', 'window', 'inline'), true)) {
		        $context = 'document';
		    }
		    $script = preg_replace('/^\s+|[\s;]+$/', '', $script).';';
		    $this->_startEvals[$context][$key] = $script;
		}


		public function registerEndEval($key, $script, $context = 'document'){
		    $context = mb_strtolower($context, PROJECT_CHARSET);
		    if(!in_array($context, array('document', 'window', 'inline'), true)) {
		        $context = 'document';
		    }
		    $script = preg_replace('/^\s+|[\s;]+$/', '', $script).';';
		    $this->_endEvals[$context][$key] = $script;
		}


		private function checkDependencies($currentScript){
		    foreach($this->_dependencies as $neededScript=>$needingScript){
		        if(preg_match('/^'.str_replace('/', '\/', $needingScript).'$/', $currentScript) && ($currentScript!=$neededScript)){
		            $this->registerScriptFile($neededScript);
		        }
		    }
		}
		///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		//							 				LES FONCTIONS DE RENDU													 //
		///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		public function checkPack($packName, $css=false){
		    $isComplete = true;
		    $nbreScriptNotInPack = 0;
		    if(!$css){
		        if(count($this->_packsJs[$packName])>0){
		            foreach($this->_packsJs[$packName] as $script){
		                if(!isset($this->_registeredJS[$script])){
		                    $nbreScriptNotInPack++;
		                }
		            }
		            if ($nbreScriptNotInPack > (count($this->_packsJs[$packName])*.8)) {
		                $isComplete = false;
		            }
		        }
		        else{
		            $isComplete = false;
		        }
		    }
		    else{
		        if(count($this->_packsCss[$packName])>0){
		            foreach($this->_packsCss[$packName] as $script){
		                if(!isset($this->_registeredCSS[$script])){
		                    $nbreScriptNotInPack++;
		                }
		            }
		            if ($nbreScriptNotInPack >= (count($this->_packsCss[$packName])*.6)) {
		                $isComplete = false;
		            }
		        }
		        else{
		            $isComplete = false;
		        }
		    }

		    return $isComplete;
		}

		public function getPackedFilePath($type){
		    return '/home/dirind/www/www/static/'.$type.'/'.Application::getCurrentUrlTool()->getRenderFilename().'.'.Application::getSiteId().'.'.Application::getLanguage().'.m.'.$type;
		}

		public function getPackedCdnFilePath($type){
		    return '/static/'.$type.'/'.Application::getCurrentUrlTool()->getRenderFilename().'.'.Application::getSiteId().'.'.Application::getLanguage().'.m.'.$type;
		}

		protected function transformPathToUrl($path, $packedFileTime = false){
		    $url = str_replace(Application::getPathBeginning(), $this->getURLPrefix(), $path);
		    /** Rajout du timestamp pour forcer la maj du navigateur */
		    if($packedFileTime) {
		        $url = $url."?maj=$packedFileTime";
		    }
		    return $url;
		}

		/**
		 * registerScriptJquery
		 * Definir si la page en cours doit charger JQuery
		 * @param bool $minified Definir la version de JQuery à utiliser (minified (par defaut) ou non)
		 */
		public function registerScriptJquery($minified=true) {
		    if(!$minified) {
		       $this->_JQueryAsMinified = false;
		    }
		    $this->_Jquery = true;
		}

		/**
		 * getJQuery
		 * Verifier si il faut charger JQuery
		 */
		private function getJQuery() {
		    return $this->_Jquery;
		}

		/**
		 * renderJQueryScriptCommon
		 * Fournir la balise à insérer pour charger JQuery dans sa version
		 * minifé ou non
		 */
		private function renderJQueryScriptCommon() {
		    $minified = "";
		    if($this->_JQueryAsMinified) {
		        $minified = "min.";
		    }
                    // Hack en attendant la nouvelle page stand produit.
                    if ('standListOtherProduct' == Application::getCurrentUrlTool()->getKey()) {
                        return "<script type='text/javascript' src='https://" . make_url_site(Application::getLanguage(), 'static') . "/lib/jquery/jquery-ng." . $minified . "js'></script>";
                    } else {
                        return "<script type='text/javascript' src='https://" . make_url_site(Application::getLanguage(), 'static') . "/lib/jquery/jquery." . $minified . "js'></script>";
                    }
		}


		/**
		 * fonction de rendu des scripts enregistrés
		 *
		 * Ticket 5639: Improvement
		 * renderScriptFiles will create a pack of js script file per page
		 * from all the registered scripts and packs and
		 * to be named with the page urlKey
		 * @KCG
		 */
		public function renderScriptFiles(){
		    $html = '';

		    if(count($this->_registeredJS)){
		        $html.="\n".'<!-- Script Files -->'."\n";
		        $packedFilePath = $this->getPackedFilePath('js');

		        $fileExist = file_exists($packedFilePath);
		        $rebuildPackedFile = (!$fileExist or Application::getDebug());
		        //final packed file modification time
		        $packedFilePathTime=0;
		        if($fileExist){
		            $packedFilePathTime = filemtime($packedFilePath);
		        }

		        //In dev, ensure the packed script is up to date compared to the scripts it contains
		        if(!$rebuildPackedFile or Application::getContext()=='DEV'){

		            //Check the pack contents
		            foreach($this->_packsJs as $packName=>$packScripts){
		                if($this->checkPack($packName, false)){
		                    foreach($packScripts as $script){
		                        $script=Application::getPathBeginning().$script;
		                        if(filemtime($script)>$packedFilePathTime){
		                            $rebuildPackedFile = true;
		                            break;
		                        }
		                    }
		                    if($rebuildPackedFile){
		                        break;
		                    }
		                }
		            }

		            //Check the remaining scripts (not in packs)
		            if(!$rebuildPackedFile){
		                foreach($this->_registeredJS as $key=>$scriptPath){
		                    $scriptPath = Application::getPathBeginning().$scriptPath;
		                    if(filemtime($scriptPath)>$packedFilePathTime){
		                        $rebuildPackedFile = true;
		                        break;
		                    }
		                }
		            }
		        }

		        if($rebuildPackedFile || Application::isSetRequestParameter('setcache')){
		            $data = '';
		            //fill missing packs scripts
		            foreach($this->_packsJs as $packName=>$packScripts){
		                if($this->checkPack($packName, false)){
		                    $this->registerScriptFile($packScripts);
		                }
		            }
		            //keep the pack order
		            foreach($this->_packsJs as $packName=>$packScripts){
		                foreach ($packScripts as $scriptPath){
		                    if(isset($this->_registeredJS[$scriptPath])){
		                        unset($this->_registeredJS[$scriptPath]);
		                        $scriptContent = file_get_contents(Application::getPathBeginning().$scriptPath);
		                        if(Application::getContext()=='DEV'){
		                            $data.="\n".'/* '.$scriptPath.' */'."\n".$scriptContent;
		                        }else{
		                            $data.="\n".'/* '.$scriptPath.' */'."\n".$this->getMinified($scriptContent, false);
		                        }
		                    }
		                }
		            }
		            foreach($this->_registeredJS as $key=>$scriptPath){
		                $scriptContent = file_get_contents(Application::getPathBeginning().$scriptPath);
		                if( Application::getContext()=='DEV'){
		                    $data.="\n".'/* '.$scriptPath.' */'."\n".$scriptContent;
		                }else{
		                    $data.="\n".'/* '.$scriptPath.' */'."\n".$this->getMinified($scriptContent, false);
		                }
		            }

		            if($fileExist)
		            {
		                unlink($packedFilePath);
		            }
		            file_put_contents($packedFilePath, $data);
		            clearstatcache($packedFilePath);
		        }

		        // Rajout du $packedFilePathTime pour gestion du timestamp dans l'url pour gerer la MAJ du navigateur
		        $html .= self::renderJSTag($this->transformPathToUrl($packedFilePath, $packedFilePathTime));

		        //On remet a zéro, au cas ou on doivent refaire un autre rendu plus tard dans la page
		        $this->_registeredJS = array();

		    }
		    if($this->getJQuery()) {
		        $html = $this->renderJQueryScriptCommon() . $html;
		    }
		    return $html;
		}

		/**
		 * fonction de rendu des fichiers css
		 *
		 * Ticket 5639: Improvement
		 * renderScriptFiles will create a pack of css file per page
		 * from all the registered css files and packs and
		 * to be named with the page urlKey
		 * @KCG
		 */
		public function renderCssFiles(){
		    $html = '';
		    if(count($this->_registeredCSS)){
		        $html.="\n".'<!-- Css Files -->'."\n";
		        $packedFilePath = $this->getPackedFilePath('css');
		        $fileExist = file_exists($packedFilePath);
		        $rebuildPackedFile = (!$fileExist or Application::getDebug());

		        //final packed file modification time
		        $packedFilePathTime=0;
		        if($fileExist){
		            $packedFilePathTime = filemtime($packedFilePath);
		        }

		        //In dev, ensure the packed script is up to date compared to the scripts it contains
		        if(!$rebuildPackedFile or Application::getContext()=='DEV'){

		            //Check the pack contents
		            foreach($this->_packsCss as $packName=>$packScripts){
		                if($this->checkPack($packName, true)){
		                    foreach($packScripts as $script){
		                        $script=Application::getPathBeginning().$script;
		                        if(filemtime($script)>$packedFilePathTime){
		                            $rebuildPackedFile = true;
		                            break;
		                        }
		                    }
		                    if($rebuildPackedFile){
		                        break;
		                    }
		                }
		            }

		            //Check the remaining scripts (not in packs)
		            if(!$rebuildPackedFile){
		                foreach($this->_registeredCSS as $key=>$scriptPath){
		                    $scriptPath = Application::getPathBeginning().$scriptPath;
		                    if(filemtime($scriptPath)>$packedFilePathTime){
		                        $rebuildPackedFile = true;
		                        break;
		                    }
		                }
		            }
		        }

		        if($rebuildPackedFile || Application::isSetRequestParameter('setcache')){
		            $cssVars = $this->getCssVarArray();
		            $data = '';
		            //fill missing packs scripts
		            foreach($this->_packsCss as $packName=>$packScripts){
		                if($this->checkPack($packName, true)){
		                    $this->registerCssFile($packScripts);
		                }
		            }
		            //keep the pack order
		            foreach($this->_packsCss as $packName=>$packScripts){
		                foreach ($packScripts as $scriptPath){
		                    if(isset($this->_registeredCSS[$scriptPath])){
		                        unset($this->_registeredCSS[$scriptPath]);
		                        $scriptContent = file_get_contents(Application::getPathBeginning().$scriptPath);
		                        if($this->isCssTemplate($scriptPath)){
		                            foreach($cssVars as $key=>$translate){
		                                $scriptContent = str_replace('['.$key.']', $translate, $scriptContent);
		                            }
		                        }
		                        if(Application::getContext()=='DEV'){
		                            $data.="\n".'/* '.$scriptPath.' */'."\n".$scriptContent;
		                        }else{
		                            $data.="\n".'/* '.$scriptPath.' */'."\n".$this->getMinified($scriptContent, true);
		                        }
		                    }
		                }
		            }
                            $fp = fopen('/tmp/test', 'a+');
                            fwrite($fp, 'Hello');
                            fclose($fp);
		            foreach($this->_registeredCSS as $key=>$scriptPath){
		                $scriptContent = file_get_contents(Application::getPathBeginning().$scriptPath);
		                foreach($cssVars as $key=>$translate){
		                    $scriptContent = str_replace('['.$key.']', $translate, $scriptContent);
		                }
		                if( Application::getContext()=='DEV'){
		                    $data.="\n".'/* '.$scriptPath.' */'."\n".$scriptContent;
		                }else{
		                    $data.="\n".'/* '.$scriptPath.' */'."\n".$this->getMinified($scriptContent, true);
		                }
		            }

		            if($fileExist) {
		                unlink($packedFilePath);
		            }
		            file_put_contents($packedFilePath, $data);
		            clearstatcache($packedFilePath);

		            // Rajout du timestamp dans le cas ou le fichier n'est pas présent
		            $packedFilePathTime = filemtime($packedFilePath);

		        }

		        // Rajout du $packedFilePathTime pour gestion du timestamp dans l'url pour gerer la MAJ du navigateur
		        $html .= self::renderCSSTag($this->transformPathToUrl($packedFilePath, $packedFilePathTime));

		        //On remet a zéro, au cas ou on doivent refaire un autre rendu plus tard dans la page
		        $this->_registeredCSS = array();

		    }
		    return $html;
		}


		/**
		 * Methode permettant d'encode au format json des chaines non encodé en UTF8
		 */
		public function json_encodeNonUtf8($a=false, $encodeString = true){
		    if(is_null($a)){
		        return 'null';
		    }
		    if($a === false){
		        return 'false';
		    }
		    if($a === true){
		        return 'true';
		    }
		    if(is_scalar($a)){
		        if(is_float($a)){
		            // Always use "." for floats.
		            return floatval(str_replace(",", ".", strval($a)));
		        }
		        if(is_string($a) and $encodeString){
		            static $jsonReplaces = array(array("\\", "/", "\n", "\t", "\r", "\b", "\f", '"'), array('\\\\', '\\/', '\\n', '\\t', '\\r', '\\b', '\\f', '\"'));
		            return '"' . str_replace($jsonReplaces[0], $jsonReplaces[1], $a) . '"';
		        }
		        else{
		            return $a;
		        }
		    }
		    $isList = true;
		    for ($i = 0, reset($a); $i < count($a); $i++, next($a)) {
		        if (key($a) !== $i) {
		            $isList = false;
		            break;
		        }
		    }
		    $result = array();
		    if($isList){
		        foreach ($a as $v) $result[] = $this->json_encodeNonUtf8($v, $encodeString);
		        return '[' . join(',', $result) . ']';
		    }
		    else{
		        foreach ($a as $k => $v) $result[] = $this->json_encodeNonUtf8($k, true) . ':' . $this->json_encodeNonUtf8($v, $encodeString);
		        return '{' . join(',', $result) . '}';
		    }
		}

		/**
		 * Le rendu des variables javascript dynamiques utilisés dans les js de la page (ex:traduction, langue courante, ...)
		 * la sérialisation est faite avec json
		 * Note: c'est une petite refonte du HeadGlobalJsVar d'olivier.c
		 * @param array $headVars
		 * @param array $headVarsNonEncode
		 * @param bool $renderTag [optional]
		 * @param bool $renderCdata [optional]
		 * @return string
		 */
		protected function renderHeadVarsGeneric(&$headVars, &$headVarsNonEncode, $renderTag = true, $renderCdata = true){
		    $jsvars = '';
		    if((count($headVars) or count($headVarsNonEncode))){
		        if($renderTag){
		            $jsvars .= "\n".'<!-- HeadVars -->'."\n";
		            $jsvars .= '<script type="text/javascript">'."\n";
		        }
		        if($renderCdata){
		            $jsvars.= '//<![CDATA['."\n";
		        }
		        $tab = ($renderTag?"\t":'');
		        if(count($headVars)>0){
		            foreach($headVars as $varName=>$value){
		                $jsvars.= $tab.$varName.' = '.$this->json_encodeNonUtf8($value).';'."\n";
		            }
		        }
		        if(count($headVarsNonEncode)>0){
		            foreach($headVarsNonEncode as $varName=>$value){
		                $jsvars.= $tab.$varName.' = '.$this->json_encodeNonUtf8($value, false).';'."\n";
		            }
		        }
		        if($renderCdata){
		            $jsvars.= '//]]>'."\n";
		        }
		        if($renderTag){
		            $jsvars .= '</script>'."\n";
		        }
		        $headVars = array();
		        $headVarsNonEncode = array();
		    }
		    return $jsvars;
		}

		/**
		 * @param bool $renderTag [optional]
		 * @param bool $renderCdata [optional]
		 * @return string
		 */
		public function renderHeadVars($renderTag = true, $renderCdata = true){
		    return $this->renderHeadVarsGeneric($this->_headVars, $this->_headVarsNonEncode, $renderTag, $renderCdata);
		}

		/**
		 * @param bool $renderTag [optional]
		 * @param bool $renderCdata [optional]
		 * @return string
		 */
		public function renderHeadVarsRow($renderTag = true, $renderCdata = true){
		    return $this->renderHeadVarsGeneric($this->_headVarsRow, $this->_headVarsRowNonEncode, $renderTag, $renderCdata);
		}

		/**
		 * function to initialize javascript on <head>
		 * @param bool $renderTag [optional]
		 * @return string
		 */
		public function renderHeadEvals($renderTag=true){
		    $headEvals = '';
		    if(count($this->_headEvals)>0){
		        if($renderTag){
		            $headEvals.="\n".'<!-- HeadEvals -->'."\n";
		        }
		        $tab = ($renderTag?"\t":'');
		        if($renderTag){
		            $headEvals.= '<script type="text/javascript">'."\n";
		        }
		        foreach($this->_headEvals as $k => $js){
		            $headEvals.= $tab.$js."\n";
		        }
		        if($renderTag){
		            $headEvals.= '</script>'."\n";
		        }
		        $this->_headEvals = array();
		    }
		    return $headEvals;
		}

		/**
		 * fonction de rendu des appel javascript d'initialisation, ces appels sont rendus apres le <body>
		 * et les quelques conteneurs principaux (page_navigation_div, page_pub_div, page_search_div, page_content_div)
		 * @param bool $renderTag [optional]
		 * @param bool $renderCdata [optional]
		 * @return string
		 */
		public function renderStartEvals($renderTag=true, $renderCdata = true, $isAjax = false){
		    $jsevals = '';
		    if(count($this->_startEvals)){
		        if($renderTag){
		            $jsevals.= "\n".'<!-- StartEvals -->'."\n";
		            $jsevals.= '<script type="text/javascript">'."\n";
		        }
		        if($renderCdata){
		            $jsevals.= '//<![CDATA['."\n";
		        }
		        $tab = ($renderTag?"\t":'');
		        if($isAjax === true) {
		            if(!isset($this->_startEvals['inline'])) {
		                $this->_startEvals['inline'] = array();
		            }
		            if(isset($this->_startEvals['document'])) {
		                $this->_startEvals['inline'] = array_merge($this->_startEvals['inline'], $this->_startEvals['document']);
		                unset($this->_startEvals['document']);
		            }
		            if(isset($this->_startEvals['window'])) {
		                $this->_startEvals['inline'] = array_merge($this->_startEvals['inline'], $this->_startEvals['window']);
		                unset($this->_startEvals['window']);
		            }
		        }
		        if(isset($this->_startEvals['document'])) {
		            $document = '';
		            foreach($this->_startEvals['document'] as $key => $value) {
		                $document .= $tab.'/*'.str_replace('*/','',$key)." */\n".$tab.$value;
		            }
		            if(mb_strlen($document, PROJECT_CHARSET)) {
		                $jsevals .= '/***** $(document).ready *****/'."\n$tab".'$(document).ready( function(){'."\n$tab".$document."\n".'});'."\n";
		            }
		        }
		        if(isset($this->_startEvals['window'])) {
		            $window = '';
		            foreach($this->_startEvals['window'] as $key => $value) {
		                $window .= $tab.'/*'.str_replace('*/','',$key)." */\n".$tab.$value;
		            }
		            if(mb_strlen($window, PROJECT_CHARSET)) {
		                $jsevals .= '/***** $(window).load *****/'."\n$tab".'$(window).load(function() {'."\n$tab".$window."\n".'});'."\n";
		            }
		        }
		        if(isset($this->_startEvals['inline'])) {
		            $inline = '';
		            foreach($this->_startEvals['inline'] as $key => $value) {
		                $inline .= $tab.'/*'.str_replace('*/','',$key)." */\n".$tab.$value."\n";
		            }
		            if(mb_strlen($inline, PROJECT_CHARSET)) {
		                $jsevals .= "\n$tab".$inline;
		            }
		        }
		        if($renderCdata){
		            $jsevals.= '//]]>'."\n";
		        }
		        if($renderTag){
		            $jsevals.= '</script>'."\n";
		        }
		        $this->_startEvals = array();
		    }
		    return $jsevals;
		}

		/**
		 * Meme principe que renderStartEvals, mais rendu juste avant le </body>
		 * @param bool $renderTag [optional]
		 * @param bool $renderCdata [optional]
		 * @return string
		 */
		public function renderEndEvals($renderTag=true, $renderCdata = true, $isAjax = false){
		    $jsevals = '';
		    if(count($this->_endEvals)){

		        if($renderTag){
		            $jsevals.="\n".'<!-- EndEvals -->'."\n";
		            $jsevals.= '<script type="text/javascript">'."\n";
		        }
		        if($renderCdata){
		            $jsevals.= '//<![CDATA['."\n";
		        }
		        $tab = ($renderTag?"\t":'');
		        if($isAjax === true) {
		            if(!isset($this->_endEvals['inline'])) {
		                $this->_endEvals['inline'] = array();
		            }
		            if(isset($this->_endEvals['document'])) {
		                $this->_endEvals['inline'] = array_merge($this->_endEvals['inline'], $this->_endEvals['document']);
		                unset($this->_endEvals['document']);
		            }
		            if(isset($this->_endEvals['window'])) {
		                $this->_endEvals['inline'] = array_merge($this->_endEvals['inline'], $this->_endEvals['window']);
		                unset($this->_endEvals['window']);
		            }
		        }
		        if(isset($this->_endEvals['document'])) {
		            $document = '';
		            foreach($this->_endEvals['document'] as $key => $value) {
		                $document .= $tab.'/*'.str_replace('*/','',$key)." */\n".$tab.$value;
		            }
		            if(mb_strlen($document, PROJECT_CHARSET)) {
		                $jsevals .= '/***** $(document).ready *****/'."\n$tab".'$(document).ready( function(){'."\n$tab".$document."\n".'});'."\n";
		            }
		        }
		        if(isset($this->_endEvals['window'])) {
		            $window = '';
		            foreach($this->_endEvals['window'] as $key => $value) {
		                $window .= $tab.'/*'.str_replace('*/','',$key)." */\n".$tab.$value;
		            }
		            if(mb_strlen($window, PROJECT_CHARSET)) {
		                $jsevals .= '/***** $(window).load *****/'."\n$tab".'$(window).load(function() {'."\n$tab".$window."\n".'});'."\n";
		            }
		        }
		        if(isset($this->_endEvals['inline'])) {
		            $inline = '';
		            foreach($this->_endEvals['inline'] as $key => $value) {
		                $inline .= $tab.'/*'.str_replace('*/','',$key)." */\n".$tab.$value."\n";
		            }
		            if(mb_strlen($inline, PROJECT_CHARSET)) {
		                $jsevals .= "\n$tab".$inline;
		            }
		        }
		        if($renderCdata){
		            $jsevals.= '//]]>'."\n";
		        }
		        if($renderTag){
		            $jsevals.= '</script>'."\n";
		        }
		        $this->_endEvals = array();
		    }
		    return $jsevals;
		}

		/**
		 * Rendu des style en block
		 * @param bool $renderTag [optional]
		 * @return string
		 */
		public function renderStyles($renderTag=true){
		    $cssevals = '';
		    if(count($this->_styles)>0){
		        if($renderTag){
		            $cssevals.="\n".'<!-- Styles -->'."\n";
		        }
		        $tab = ($renderTag?"\t":'');
		        if($renderTag){
		            $cssevals.= '<style type="text/css">'."\n";
		        }
		        foreach($this->_styles as $k=>$style){
		            $cssevals.= $tab.$style."\n";
		        }
		        if($renderTag){
		            $cssevals.= '</style>'."\n";
		        }
		        $this->_styles = array();
		    }
		    return $cssevals;
		}



		/**
		 * fonction static de rendu d'une balise d'insertion js/css
		 * @param string
		 * @return string
		 */
		public static function renderJSTag($scriptUrl){
		    return '<script src="'.$scriptUrl.'" type="text/javascript"></script>'."\n";
		}

		/**
		 * @param string $fileName
		 * @return string
		 */
		public static function renderCSSTag($scriptUrl){
		    return '<link href="'.$scriptUrl.'" type="text/css" rel="stylesheet"/>'."\n";
		}

		/**
		 * Retourne les includes JS et CSS à ajouter au header pour intégrer la barre de progression d'upload de fichier
		 * => Utilisé aussi dans restricted, donc pour l'instant on ne peut pas s'en servir avec le système de rendu dynamique
		 * @return string
		 */
		public static function renderHeaderFileUploadProgressBar(){
		    $baseUrl = 'https://'.make_url_site(Application::getLanguage());
		    $render  = self::renderJSTag($baseUrl.'/scripts/item_id.js');
		    $render .= self::renderJSTag($baseUrl.'/scripts/win_utils.js');
		    $render .= self::renderJSTag($baseUrl.'/restricted/XmlHttpGen.js');
		    $render .= self::renderJSTag($baseUrl.'/restricted/ProgressBar/progressBar.class.js');
		    $render .= self::renderJSTag($baseUrl.'/restricted/ProgressBar/progressBarEvent.class.js');
		    $render .= self::renderJSTag($baseUrl.'/restricted/ProgressBar/fileUploadProgressBar.class.js');
		    $render .= self::renderCSSTag($baseUrl.'/restricted/ProgressBar/progressBarOut.css');
		    return $render;
		}

		/**
		 * Retourne le code JS à ajouter au body pour intégrer la barre de progression d'upload de fichier
		 * @return string
		 */
		public static function renderBodyJSFileUploadProgressBar(){
            $urlPart = explode('.', Application::getServerValue('SERVER_ADDR'));
		    $serverNum = end($urlPart);
		    $progressKey = uniqid().'_'.$serverNum;
		    $baseUrlProgressBar = 'https://'.make_url_site(Application::getLanguage()).'/restricted/ProgressBar';
		    $render  = '<script type="text/javascript">'."\n";
		    $render .= '    //<![CDATA['."\n";
		    $render .= '    var launchFileUploadProgressBarInit = function(){'."\n";
		    $render .= '        fileUploadProgressBar = new FileUploadProgressBar("'.$progressKey.'", "'.$baseUrlProgressBar.'");'."\n";
		    $render .= '        fileUploadProgressBar.init();'."\n";
		    $render .= '    };'."\n";
		    $render .= '    surchargerEvenement(window, "load", launchFileUploadProgressBarInit );'."\n";
		    $render .= '    //]]>'."\n";
		    $render .= '</script>'."\n";
		    return $render;
		}

		/**
		 * Return true if nothing has been registered, else false
		 * @return bool
		 */
		public function isEmpty(){
		    $isEmpty = empty($this->_cssVarArray)
		    && empty($this->_registeredJS)
		    && empty($this->_registeredCSS)
		    && empty($this->_styles)
		    && empty($this->_headVars)
		    && empty($this->_headVarsNonEncode)
		    && empty($this->_startEvals)
		    && empty($this->_endEvals);
		    return $isEmpty;
		}

        /**
         * Retourne une variable JS préalablement stocké.
         *
         * @param string $varName
         *
         * @return mixed|null
         */
        public function getHeadVarsRow($varName) {
            if (TRUE === isset($this->_headVarsRow[$varName]) ) {
                return $this->_headVarsRow[$varName];
            } else {
                return NULL;
            }
        }
}
?>
