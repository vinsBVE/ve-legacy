<?PHP
/**
* Utilisation (à priori dans l'ordre d'utilisation courant pour un document html normal):

1 INCLUSION:
include_once("/home/dirind/www/".$SITE_NAME."/restricted/waitSearch.class.php");

2 CONSTRUCTION:
$waitSearch = new waitSearch("Ici un petit message qui dit ce qu'on attend... Veuillez patienter");

3 DANS LA PARTIE HEAD DU DOC:
echo $waitSearch->getHtmlHead(); //renvoi les scripts utilisés par la div

4 DANS LA PARTIE BODY DU DOC:
echo $waitSearch->getHtmlBody(); //renvoi le code html de la div

5 POUR CACHER LA DIV:
echo $waitSearch->cacher();

( 4bis Optionnel)
echo $waitSearch->sortir('Logo: enregistrement de la "pp"...');  flush();
autre option
echo echo $waitSearch->afficher(false);

*/
class waitSearch
{
	public $texte;
	public $styleTop;
	public $transparance = 99;

	private $objGlob;

	function waitSearch($txt = FALSE) {
    	global $__GLOB__;
    	$this->objGlob= &$__GLOB__;
		if (FALSE === $txt) {
			$txt = Translate(1004, $this->objGlob->getVar('l'));
		}

		$this->texte = $txt;
		$this->styleTop = '0px';
	}

	/*
     * note: on peut définir ici un script par defaut (ie. éxécuté quand on appelle $this->cache() sans argument )
     * note2: mais on peut aussi ne rien définir ici et appeller $this->cache('avecUnScriptDedans') plus ponctuellement
	 */
	function getHtmlHead($javascriptSupplementaire = '')
    {
		$out = $this->getJS($javascriptSupplementaire);
		$out .= $this->getCSS();
		return $out;
	}

	public function getJS($javascriptSupplementaire = '') {
		return '<script type="text/javascript">' . $this->getJSCode($javascriptSupplementaire) . '</script>';
	}

    private function getJSCode($javascriptSupplementaire = '')
    {
		return '
			function hideWaitSearch() {
				document.getElementById("waitsearch").style.display = "none";
				' . $javascriptSupplementaire . '
			}

			function showWaitSearch() {
				with (document.getElementById("waitsearch")) {
					style.top = eval(style.top.replace("px", "")) + document.body.scrollTop + "px";
					style.display = "";
				}
			}
		';
	}

	public function getCSS()
    {
		return '<style type="text/css">' . $this->getCSSCode() . '</style>';
	}

	private function getCSSCode()
    {
		return '
			#waitsearchConsole {
				font-family: Verdana;
				color: #000000;
				font-size: 10px;
			}
		';
	}

	public function loadHeader($javascriptSupplementaire = '')
    {
		$this->objGlob->getCSM()->registerStartEval('waitSearch.loadHeader.js', $this->getJSCode($javascriptSupplementaire));
		$this->objGlob->getCSM()->registerStyle('waitSearch.loadHeader.css', $this->getCSSCode());
	}

	function getHtmlBody($afficher = TRUE, $position = 'absolute')
    {
		return '<div id="waitsearch"
				style="	position:' . $position . ';
						' . ($afficher ? '' : 'display:none;') . '
						left: 0px;
						top: ' . $this->styleTop . ';
						-moz-opacity: 0.' . $this->transparance . ';
		                FILTER: Alpha(Opacity=' . $this->transparance . ');
						width: 100%;
						height: 100%;
						z-index: 200;
						border: 0px none #000000" >

			<table border="0" style="width:100%; height:100%">
                <tr>
                    <td style="width:100%; height:100%;" align="center">
                        <table >
                            <tr>
                                <td style="padding:20px; border:2px solid #C0C0C0; background-color:#FFFFFF; color:blue; text-align:center">
                                    <p style="font-size:11px;">'.$this->texte.'</p>
                                    <p><img src="https://' . make_url_site($this->objGlob->LANGUAGE(), "img") . '/images_' . $this->objGlob->SITE_ID() . '/2ai/wait.gif" alt="progress bar"/></p>
                                    <p id="waitsearchConsole"></p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
		</div>';
	}

	function afficher($balisesScript = TRUE)
    {
		$retour = "if (document.getElementById('waitsearch')) showWaitSearch();";
		if ($balisesScript) {
			return "<script language='javascript'>" . $retour . '</script>';
		}

		return $retour;
	}

	function cacher($balisesScript = TRUE)
    {
		$retour = "if (document.getElementById('waitsearch')) hideWaitSearch();";
		if ($balisesScript) {
			return '<script type="text/javascript">' . $retour . '</script>';
		}

		return $retour;
	}

	function sortir($txt, $balisesScript = TRUE)
    {
		$retour = "if (document.getElementById('waitsearchConsole')) document.getElementById('waitsearchConsole').innerHTML = '" . addslashes($txt) . "';";
		if ($balisesScript) {
			return '<script type="text/javascript">' . $retour . '</script>';
		}

		return $retour;
	}

}

?>