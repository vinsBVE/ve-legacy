<?php
include_once(Application::getPathBeginning() . '/scripts/traitement_global/ClientScriptManager.class.php');

class ClientScriptManagerBackoffice extends ClientScriptManager{

	public $enabled = false;
	protected $_headComplement = array();
	protected $_packedScriptsBasePath = '/static/js/';	//Le path des js packés
	protected $_packedCssBasePath = '/static/css/';	//Le path des css packés
	public $forbiddens = array(				//Les scripts non-minifiables
		'prototype',
		'scriptaculous',
		'fckeditor'
	);
	protected $_priorScripts = array(		//Les scripts a inclure en priorité
		'prototype',
		'scriptaculous'
	);

    public function __construct($script, $parametres=false) {
		//est-ce-que ce script doit utiliser le CSM (est-ce-que son url est contenu dans la liste /scripts/traitement_global/listeInterfaces.inc.php)
		//modif pour le lien symbolique
		$script = str_replace(array('/p/', '/r/'), array('/private/', '/restricted/'), $script);
		include('/home/dirind/www/' . Application::getSiteName() . '/scripts/traitement_global/listeInterfaces.inc.php');
		$identifiant = $script;
		$this->enabled = in_array($identifiant, $listeInterfaces);

		//appel parent
		parent::__construct();
		$this->_packsJS = array();
		$this->_packsCSS = array();
	}
	public function getFileUrl($fileName, $css=false){
		$fileName = explode('/', $fileName);
		$fileName = $fileName[count($fileName)-1];
		$siteLanguage = Application::getLanguage();
		$siteIdPreffix= '';
		if($css){
			if($this->isCssTemplate($fileName)){
				$siteIdPreffix .= Application::getSiteId().'.';
			}
			$fileName = str_replace(array('.css', '.tpl'), '', $fileName);
		}
		else{
			$fileName = str_replace('.js', '', $fileName);
		}
		$extension=($css?'css':'js');
		return (($css?$this->_packedCssBasePath:$this->_packedScriptsBasePath).$fileName.'.'.$siteLanguage.'.m.'.$siteIdPreffix.$extension);
	}

	public function minifyFile($fileName, $css=false){
		$finalName = $this->getFileUrl($fileName, $css);
		$data = file_get_contents(Application::getPathBeginning().$fileName);
		$outputString = '';
		if(!$this->isCssTemplate($fileName)){
			$outputString .= $data."\n";
		}
		//Mais si on a un template, il faut tout remplacer
		else{
			$cssVars = $this->getCssVarArray();
			foreach($cssVars as $key=>$translate){
				$data = str_replace('['.$key.']', $translate, $data);
			}
			$outputString .= $data."\n\n";
		}

		$finalPathName = Application::getPathBeginning().$finalName;
		@unlink($finalPathName);
		if('PROD' == Application::getContext()){
			file_put_contents($finalPathName, $this->getMinified($outputString, $css));
		}else{
			file_put_contents($finalPathName, $outputString);
		}
		clearstatcache();
		return $finalPathName;
	}
	//fonction temporaire, pour mettre de "registrer" rapidement du code en vrac (au hasard le helpzone qu'il faudra modifier rapidement)
	//l'idée de ces deux fonctions est bien d'accélérer l'adaptation des interfaces existantes, elle *** NE DOIT PAS *** perdurer
	public function registerHeadComplement($key, $hc){
		$this->_headComplement[$key] = $hc;
		if(!$this->enabled) echo $this->renderHeadComplement();
	}
	public function renderHeadComplement(){
		$out = false;
		if(count($this->_headComplement)>0){
			$out = "\n<!-- HeadComplement -->";
			foreach($this->_headComplement as $k=>$eval) $out.= "\n\t".$eval;
			$this->_headComplement = array();
		}
		return $out;
	}

	//surcharge pour neutraliser les fonctions register
	public function registerCssVar($varName, $varValue){
		parent::registerCssVar($varName, $varValue);
		if(!$this->enabled) echo $this->renderCssVars();
	}
    public function registerHeadVar($varName, $varValue, $encode=true){
		parent::registerHeadVar($varName, $varValue, $encode);
		if(!$this->enabled) echo $this->renderHeadVars();
	}
	public function registerHeadVarRow($varName, $rowKey, $rowValue, $encode=true){
		parent::registerHeadVarRow($varName, $rowKey, $rowValue, $encode);
		if(!$this->enabled) echo $this->renderHeadVars();
	}
	public function registerScriptFile($fileNames){
		if( is_array( $fileNames ) ) {
			foreach( $fileNames as $cur ) $cur= preg_replace( "/\/lib\/jquery\/ui\/(.*)\.js/", '/lib/jquery/ui_bo/$1_bo.js', $cur );
		}
		else {
			$fileNames= preg_replace( "/\/lib\/jquery\/ui\/(.*)\.js/", '/lib/jquery/ui_bo/$1_bo.js', $fileNames );
		}

		parent::registerScriptFile($fileNames);
		if(!$this->enabled) echo $this->renderScriptFiles();
	}
	public function registerStartEval($key, $script, $context = 'inline'){
		parent::registerStartEval($key, $script, $context);
		if(!$this->enabled) echo $this->renderStartEvals();
	}
	public function registerEndEval($key, $script, $context = 'inline'){
		parent::registerEndEval($key, $script, $context);
		if(!$this->enabled) echo $this->renderEndEvals();
	}
	public function registerCssFile($fileNames){
		parent::registerCssFile($fileNames);
		if(!$this->enabled) echo $this->renderCssFiles();
	}
	public function registerStyle($key, $style){
		parent::registerStyle($key, $style);
		if(!$this->enabled) echo $this->renderStyles();
	}
	/**
	 * fonction de rendu des scripts enregistrés
	 */


	public function setWiki($idWiki){
		$out = '
		$(
			function () {
				$("#wikiBandeau")
					.css("cursor", "pointer")
					.click(
						function(){
							window.open("http://trac.popfactory.fr/directindustry.com/wiki/'.$idWiki.'", "InfoWiki", centered_param(1000,900)+", status=no, toolbar=no, location=no, menubar=no, scrollbars=yes, resizable=yes ");
						}
					);
				}
		)';
		$this->registerStartEval('wiki_'.$idWiki, $out);
	}

	function renderHTMLForEmail($html){
		return preg_replace('/\t/', '  ','
			<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
				<html>
					<head>
						<meta http-equiv="Content-Type" content="text/html; charset=' . PROJECT_CHARSET . '">
						'.$this->renderCssFiles().'
						'.$this->renderStyles().'
						'.$this->renderHeadComplement().'
					</head>
					<body style="padding:0px; margin:0px;">
						'.$html.'
					</body>
				</html>
		');
	}

	/**
	 * fonction de rendu des scripts enregistrés
	 */
	public function renderScriptFiles(){
		$html = '';
		if( count($this->_registeredJS) > 0){
			$html.="\n".'<!-- Script Files -->'."\n";

				//1 - On fait d'abord in rendu des scripts prioritaire
				foreach($this->_registeredJS as $k=>$script){
					$scriptJS = explode('/', $script);
					$scriptJS = end($scriptJS);
					foreach($this->_priorScripts as $coeff=>$prior){
						if (mb_strpos($scriptJS, $prior, 0, PROJECT_CHARSET)!==false){
							$finalName = $this->getFileUrl($script);
							//Remarque, inutile de verifier la date du fichier, puisqu'ils sont rendus en direct
							if(!is_file(Application::getPathBeginning().$finalName)){
								$this->minifyFile($script);
							}
							$html .= $this->getRenderedFileName($this->getURLPrefix('js').$finalName);
							unset($this->_registeredJS[$k]);
						}
					}
				}

				//2 - Enfin, les scripts qui reste
				$nbreScriptNotInPack = count($this->_registeredJS);
				if($nbreScriptNotInPack){
					foreach($this->_registeredJS as $i=>$script){
						$finalName = $this->getFileUrl($script);
						if(!is_file(Application::getPathBeginning().$finalName)){
							$this->minifyFile($script);
						}
						elseif(Application::getContext()=='DEV'){
							if(filemtime(Application::getPathBeginning().$finalName)<filemtime(Application::getPathBeginning().$script)){
								$this->minifyFile($script);
							}
						}
						$html .= $this->getRenderedFileName($this->getURLPrefix('js'). $this->_registerScriptAndCssUrl('js', $finalName));
					}

				}

				//On remet a zéro, au cas ou on doivent refaire un autre rendu plus tard dans la page
				$this->_registeredJS = array();
			}

		return $html;
	}

	/**
	 * fonction de rendu des fichiers css
	 */
	public function renderCssFiles(){
		$html = '';
		if(count($this->_registeredCSS) > 0){
			$html.="\n".'<!-- Css Files -->'."\n";

			$nbreScriptNotInPack = count($this->_registeredCSS);
			if($nbreScriptNotInPack){
				foreach($this->_registeredCSS as $i => $script){
					//Si on a des variable a evaluer, on le fait et on fait le rendu depuis le bon dossier
					$packedScriptUrl = $this->getFileUrl($script, true);
					if(!file_exists(Application::getPathBeginning().$packedScriptUrl)){
						$this->minifyFile($script, true);
					}
					elseif(Application::getContext()=='DEV'){
						if(filemtime(Application::getPathBeginning().$packedScriptUrl) < filemtime(Application::getPathBeginning().$script)){
							$this->minifyFile($script, true);
						}
					}
					$html .= $this->getRenderedFileName($this->getURLPrefix('css').  $this->_registerScriptAndCssUrl('css', $packedScriptUrl), true);
				}

			}
		}
		//On remet a zéro, au cas ou on doivent refaire un autre rendu plus tard dans la page
		$this->_registeredCSS = array();
		return $html;
	}

    /**
     * Permet d'ajouter le timestamp définit dans la conf afin de rafraiche le
     * cache navigateur en cas d'une modification des fichiers sur le serveur.
     *
     * @param string $strTypeScript Le type de script : css ou js
     * @param string $strUrl L'url du script ou de la css.
     *
     * @return string L'url de script ou de la css avec le timestamp définit
     * dans la conf.
     */
    private function _registerScriptAndCssUrl($strTypeScript, $strUrl) {
        if ('js' == $strTypeScript) {
            $strTimestampBackOfficeFile = Application::getPathBeginning() . ApplicationConst::$jsTimestampBackOfficeFile;
        } else if ('css' == $strTypeScript) {
            $strTimestampBackOfficeFile = Application::getPathBeginning() . ApplicationConst::$cssTimestampBackOfficeFile;
        }

        $timestampPreffixContent = @file_get_contents($strTimestampBackOfficeFile);
        if (FALSE !== $timestampPreffixContent && FALSE === mb_strpos($strUrl, '?', 0, PROJECT_CHARSET)) {
            $strUrl .= '?t=' . str_replace("\n", '', trim($timestampPreffixContent));
        } else if (FALSE !== $timestampPreffixContent && FALSE !== mb_strpos($strUrl, '?', 0, PROJECT_CHARSET)) {
            $strUrl .= '&t=' . str_replace("\n", '', trim($timestampPreffixContent));
        }

        return $strUrl;
    }
}
?>
