<?php
/**
* petitee classe d'utilisation de nifty:
* UTILISATION:
* ------------
*    - 1 inclusion de la classe : 
            include_once("/home/dirind/www/".$SITE_NAME."/restricted/nifty/divArrondie.class.php");
*    - 2 Construction de l'objet : (notez que c'est ici qu'on fourni la liste des id des div qui devront etre arrondies
            $divArr = new divArrondie(array('box', 'toto', 'pipo, 'bingo', 'etc...));
*    - 3 Appel de la fonction getHtmlHead() qui retourne le code qui doit être présent dans le head du html
            echo $divArr->getHtmlHead();
- 4 optionel: 
on peut mettre un degradé aux couleurs du site
$divArr->setDegrade('toto', true);
on peut regler la hauteur de ce dégradé en jouant sur le décalage de l'image dégradée
$divArr->setDecallage(5);

            
note importante: 
-ici pour les problème d'utilisation de radius sur certain navigateur
-je n'ai intégré nifty que pour les div, je crois qu'il peut faire mieux que ça => http://www.html.it/articoli/niftycube/index.html

*/
class divArrondie{
    
    var $tabId = array();
	var $decallage = 5;
	var $transparenceGlobale = false;
     
    function divArrondie($tabId){
        foreach($tabId as $v){
            $this->tabId[$v]['degrade'] = false;
            $this->tabId[$v]['transparence'] = 100;			
        }
    }
        
    public static function getJavascript(){
		/*
        $out = '
            <link rel="stylesheet" type="text/css" href="/restricted/nifty/niftyCorners.css" media="screen" />
            <script type="text/javascript" src="/restricted/nifty/niftycube.js" ></script>
            <script type="text/javascript" src="/scripts/win_utils.js" ></script>';
        return $out;
		*/
    	$CSM = Application::getPage()->getClientScriptManager();
		ob_start();
		$CSM->registerCssFile('/restricted/nifty/niftyCorners.css');		
		$CSM->registerScriptFile('/restricted/nifty/niftycube.js');		
		$CSM->registerScriptFile('/scripts/win_utils.js');		
		$out = ob_get_clean();
		return $out;
    }

    public function setDegrade($divId, $bool){
        $this->tabId[$divId]['degrade'] = $bool;
    }
	public function setTransparence($divId, $int){
        $this->tabId[$divId]['transparence'] = $int;
    }
    public function setDecallage($int){
        $this->decallage = $int;
    }

    public function getHtmlHead($color="#FFFFFF"){
        global $SITE_ID, $l;
        $CSM = Application::getPage()->getClientScriptManager();
        
		$out = divArrondie::getJavascript();
		
		$tmp = '';
        foreach($this->tabId as $id=>$infos){
            //dégradé en fond (ou pas)
            if ($infos['degrade']){
                $codeTrans1 = ' url(https://'.make_url_site($l, 'img').'/images_'.$SITE_ID.'/2ai/degrade.png) repeat-x 0 -'.$this->decallage.'px';
            }
            else{
                $codeTrans1 = "";
            }
			if(!$this->transparenceGlobale){
				if ($infos['transparence']<100){
					$codeTransparence = '
						-moz-opacity:0.'.$infos['transparence'].';
						FILTER: Alpha(Opacity='.$infos['transparence'].');';
				}
				else{
					$codeTransparence = "";
				}
			}
			else{
				if ($this->transparenceGlobale<100){
					$codeTransparence = '
						-moz-opacity:0.'.$this->transparenceGlobale.';
						FILTER: Alpha(Opacity='.$this->transparenceGlobale.');';
				}
				else{
					$codeTransparence = "";
				}
			}
            $tmp.="\n".'div#'.$id.'{ background: '.$color.$codeTrans1.'; '.$codeTransparence.'}';
        }
		ob_start();
		$CSM->registerStyle('divArrondie::getHtmlHead().style', $tmp);
		$out.= ob_get_clean();

        $tmp = 'function codeNifty(){';
        foreach($this->tabId as $id=>$infos){
            $tmp.= 'Nifty("div#'.$id.'","'.($infos['degrade'] ? 'transparent' : 'big').'"); ';
        }
        $tmp.='} surchargerEvenement(window, "load", codeNifty);';
		
		ob_start();
		$CSM->registerStartEval('divArrondie::getHtmlHead().js', $tmp);
		$out.= ob_get_clean();

        return $out;
    }
}
?>
