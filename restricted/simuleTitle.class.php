<?php
/**
* Petite classe permettant de remplacer l'utilisation de la balise title (ou alt) par l'affichage d'une div
* flotant à coté de la souris.
* (Le principale interet est de pouvoir passer à la ligne... et du coup maintenant on peut mettre tout plein de choses en html)
*
* Utilisation: 4 étapes
*
*    1-Inclure ce fichier dans votre script et instancier la classe
         include_once("/home/dirind/www/".$SITE_NAME."/restricted/simuleTitle.class.php");
         $objSimuleTitle = new simuleTitle();
*    2-Inclure les fonctions javascript (si possible dans <head>)
         echo $objSimuleTitle->getJavascript();
*
*    3-Placer la div flottante (si possible pas tres loin apres le <body>
         echo $objSimuleTitle->getDiv();
*
*    4-Placer les fonctions dans l'element HTML pour lequel on veut simuler la div
*        exemple : <td id='totopipo' (...) <?=$objSimuleTitle->getMouseFunctions($codeHtmlAAfficher);?> (...) >
*
* Remarque: si l'elemnt HTML à déja un attribut title ou alt, les deux vont se cumuler...
* il suffit de supprimer le title pour l'éviter
*
* note: param création
* $objSimuleTitle = new simuleTitle("dégradé", '1px solid '.$SITE_FGCOLOR);
*
*/
class simuleTitle{

    var $couleurFond;
    var $epaisseurBord;
    var $typeBord;
    var $couleurBord;
    var $largeurDiv;
    var $enableLock;	//Permet de blocker le div pour scroller son contenu
    const cssClassMoveable 	= 'simuleTitleMoveable';
    const cssClassLocked 	= 'simuleTitleLocked';

    /**
     * @param string    $couleurFond       La couleur de fond du div
     * @param int       $epaisseurBord     Epaisseur de la bordure du div
     * @param string    $typeBord          Type de la bordure du div
     * @param string    $couleurBord       Couleur de la bordure du div
     * @param int       $largeurDiv        Largeur du div
     */
    function simuleTitle($couleurFond="#FFFFDD", $border='1px solid black', $largeurDiv=250, $enableLock=false){
        $this->couleurFond = $couleurFond;
        $this->largeurDiv = $largeurDiv;
        $this->tailleTexte = 11;
        $this->border = $border;
        $this->decalageDegrade = 21;
        $this->transparance = 99;
        $this->enableLock = $enableLock;
        if($this->couleurFond=='dégradé' || $this->couleurFond=='degrade'){
            $this->fondDegrade = true;
        }
        else{
            $this->fondDegrade = false;
        }
    }


	function set($attribut, $valeur){
		$this->$attribut = $valeur;
	}


    function getJavascript(){
		global $__GLOB__;
		$js = "
		//<![CDATA[
		var width=" . $this->largeurDiv . ";
		var memWidth = 0;
		var st = false;
		var gp = false;

		function afficheTitle(txt, discretWidth)
        {
            memWidth = width;

			if (discretWidth!=0) {
				width = discretWidth;
			}

            if (txt.length>0) {
				st = document.getElementById('simuleTitle');
				if (st.style.display=='none') {
					st.style.width = width+'px';
					if (width == 1) {
						st.style.width = 'auto';
						st.style.display = '';
						st.style.overflow = 'visible';
					}

					var croix = '<div id=\"croixFermeture\" style=\"position:absolute; top:0px; right:18px; padding:3px; background-color:#EEEEEE; border:1px groove #333333; cursor:pointer; display:none;\" onclick=\"javascript:forceCacheTitle();\"><b>X<\/b><\/div>';
					if (st.className=='" . self::cssClassLocked . "') {
						document.getElementById('croixFermeture').style.display = '';
					}

					st.style.display = '';
					st.innerHTML = croix+txt;
				}"

                . /*check if image is bigger than browser width*/"
				gp = document.getElementById('grandephoto');
				if (gp && gp.width>innerWidth) {
					gp.width='500';
				}
			}
		}

		function cacheTitle(){
			st = document.getElementById('simuleTitle');
			if (st.className == '" . self::cssClassMoveable . "') {
				forceCacheTitle();
			}

			st.style.overflow = 'auto';
			st.style.width = '" . $this->largeurDiv . "px';
		}

		function forceCacheTitle(){
			st = document.getElementById('simuleTitle');
			st.className = '" . self::cssClassMoveable . "';
			st.style.display = 'none';
			st.style.width = memWidth + 'px';
		}

		var toggleLockDiv = function(e) {
			st = document.getElementById('simuleTitle');
			if(st.className == '" . self::cssClassMoveable . "') {
				document.getElementById('croixFermeture').style.display = '';
				st.className = '" . self::cssClassLocked . "';
			} else {
				document.getElementById('croixFermeture').style.display = 'none';
				st.className = '" . self::cssClassMoveable . "';
			}
			monOnmousemove(e);
		}

		var monOnmousemove = function(e) {
			if (document.getElementById('simuleTitle')) {
				st = document.getElementById('simuleTitle');
				//Récupération de l'evenement et des positions de la souris
				if(e == undefined) e = event;
				if(document.documentElement){
					var x = e.clientX + ( document.documentElement.scrollLeft || document.body.scrollLeft);
					var y = e.clientY + ( document.documentElement.scrollTop || document.body.scrollTop);
				}else{
					var x = e.clientX + document.body.scrollLeft;
					var y = e.clientY + document.body.scrollTop;
				}

				if(st.className=='".self::cssClassMoveable."'){			//Le div suit la souris
					var cw = document.body.offsetWidth + document.body.scrollLeft;
					if(cw==0)	cw = document.documentElement.offsetWidth + document.documentElement.scrollLeft;
					if((cw - x)>(width + 15)){
						var offset_x = 15;
					}else{
						var offset_x = -(width + 15);
					}
					st.style.top = ''+(y + 10)+'px';
					if(!gp)
					{
						st.style.left = ''+(x + offset_x)+'px';
					}
					else if(gp)"./*for image*/"
					{
						st.style.left = ''+(x-(gp.width/2))+'px';
					}
					st.style.height = 'auto';
				}
				else if(st.className=='".self::cssClassLocked."'){		//Le div est bloqué
					var ch = windowHeight();
					var _scrollTop = document.body.scrollTop;
					if(_scrollTop==0)	_scrollTop = document.documentElement.scrollTop;
					ch = ch + _scrollTop;

					if (document.all){
						hDiv = st.offsetHeight;
					}else{
						hDiv = document.defaultView.getComputedStyle(st, null).height;
					}
					var hDiv = parseInt(hDiv);

					if((y+hDiv)>ch && st.style.height=='auto'){
						if((ch - y - 40)>0) st.style.height = (ch - y - 40)+'px';
					}
				}
			}
		};

		surchargerEvenement(document, 'mousemove', monOnmousemove);
		//]]>";
		//ok c'est pas évident: on renvoi le js AVEC les balises si le CSM est désactivé (il écrit directement le js fourni).
		//S'il est activé, on enregistre normalement le js
		ob_start();
		$__GLOB__->getCSM()->registerScriptFile('/scripts/win_utils.js');
		$__GLOB__->getCSM()->registerStartEval('simuleTitle.getJavascript', $js);
		$return = ob_get_clean();
        return $return;
    }

    function getDiv(){
        global $SITE_ID;
        $out = '
            <div id="simuleTitle"
                 style="position:absolute;
                        display:none;
						overflow:auto;
						word-wrap: break-word;
                        padding:3px;
						color:black;
						-moz-opacity:0.'.$this->transparance.';
		                FILTER: Alpha(Opacity='.$this->transparance.');
                        font-family:Verdana;
                        font-size:'.$this->tailleTexte.'px;
						text-align:left;
                        z-index:20;
                        border:'.$this->border.';
                        width:'.$this->largeurDiv.'px;
        ';
        if($this->fondDegrade){
            $out.= '    background: #FFFFFF url(/images_'.$SITE_ID.'/2ai/degrade.png) repeat-x 0 -25px;';
        }
        else{
            $out.= '    background: '.$this->couleurFond.';';
        }
        $out.= '
                "
				class="'.self::cssClassMoveable.'"
				>
            </div>';
        return $out;
    }

        function getMouseFunctions($txt, $discretWidth = FALSE, $nettoyage = TRUE)
    {
        if (trim($txt) != '') {
            if (!$discretWidth) {
                $discretWidth = $this->largeurDiv;
            }

            if ($nettoyage) {
                nl2br($txt);
            }
            $txt = str_replace(array("\n","\r"),array('',''),  htmlentities($txt,ENT_COMPAT, PROJECT_CHARSET));

            $out = ' onmouseover = "afficheTitle(\'' . addslashes(stripslashes($txt)) . '\', ' . $discretWidth . ');" onmouseout = "cacheTitle();"';

            if ($this->enableLock) {
                $out .= ' ondblclick = "toggleLockDiv(event);" onselectstart = "return false;"';
            }

            return $out;
        }

        return '';
    }
}
?>
