<?php
include_once("/home/dirind/www/".$SITE_NAME."/restricted/simuleTitle.class.php");
class simuleTitlePicture extends simuleTitle{
    /**
     * @param string    $couleurFond       La couleur de fond du div
     * @param int       $epaisseurBord     Epaisseur de la bordure du div
     * @param string    $typeBord          Type de la bordure du div
     * @param string    $couleurBord       Couleur de la bordure du div
     * @param int       $largeurDiv        Largeur du div
     */
    function simuleTitlePicture(){
		parent::simuleTitle();
    }
	/**
	 * Piece of javascript to display a picture
	 * The picture is center and resize to fill the browser screen
	 */
     function getJavascript(){
		global $__GLOB__;
		$js="
		//<![CDATA[
		var width=".$this->largeurDiv.";
		var memWidth = 0;
		var st = false;
		var gpto = false;
		window.size = function() {
			var w = 0;
			var h = 0;
			//IE
			if(!window.innerWidth) {
				//strict mode
				if(!(document.documentElement.clientWidth == 0)) {
					w = document.documentElement.clientWidth;
					h = document.documentElement.clientHeight;
				}
				//quirks mode
				else {
					w = document.body.clientWidth;
					h = document.body.clientHeight;
				}
			}
			//w3c
			else {
				w = window.innerWidth;
				h = window.innerHeight;
			}
			return {width:w,height:h};
		}
		window.center = function() {
			var hWnd = (arguments[0] != null) ? arguments[0] : {width:0,height:0};
			var _x = 0;
			var _y = 0;
			var offsetX = 0;
			var offsetY = 0;
			//IE
			if(!window.pageYOffset) {
				//strict mode
				if(!(document.documentElement.scrollTop == 0)) {
					offsetY = document.documentElement.scrollTop;
					offsetX = document.documentElement.scrollLeft;
				}
				//quirks mode
				else {
					offsetY = document.body.scrollTop;
					offsetX = document.body.scrollLeft;
				}
			}
			//w3c
			else {
				offsetX = window.pageXOffset;
				offsetY = window.pageYOffset;
			}
			_x = ((this.size().width-hWnd.width)/2)+offsetX;
			_y = ((this.size().height-hWnd.height)/2)+offsetY;
			return{x:_x,y:_y};
		}
		function afficheTitlePicture(txt, e){
			try{
				var re = new RegExp(/grandephoto_[0-9]{1,10}/);
	  			var grabName = re.exec(txt);
	  			var nameOfBigPicture=grabName[0];
				if(nameOfBigPicture!='') {
					st = document.getElementById('simuleTitlePicture');
					st.style.width = 'auto';
					st.style.display = '';
					st.style.overflow = 'visible';
					st.innerHTML = txt;
					gpto = document.getElementById(nameOfBigPicture);
					ClientScreenSize=window.size();
					if(gpto.width>ClientScreenSize.width){
						gpto.style.width=ClientScreenSize.width-50+'px';
						gpto.style.height='auto';
					}
					if(gpto.height>ClientScreenSize.height){
						gpto.style.height=ClientScreenSize.height-50+'px';
						gpto.style.width='auto';
					}
					point = window.center({width:gpto.offsetWidth,height:gpto.offsetHeight});
					st.style.top = point.y + 'px';
					st.style.left = point.x + 'px';
				}
			}
			catch(e){}
		}
		function forceCacheTitlePicture(){
			if(document.getElementById('MenuDroit').style.visibility=='hidden') {
				st = document.getElementById('simuleTitlePicture');
				st.className='".self::cssClassMoveable."';
				st.style.display = 'none';
			}
		}
		var toggleLockDiv = function(e){
			st = document.getElementById('simuleTitlePicture');
			if(st.className=='".self::cssClassMoveable."'){
				st.className='".self::cssClassLocked."';
			}
			else{
				st.className='".self::cssClassMoveable."';
			}
		}
		//]]>";
		ob_start();
		$__GLOB__->getCSM()->registerScriptFile('/scripts/win_utils.js');
		$__GLOB__->getCSM()->registerStartEval('simuleTitlePicture.getJavascript', $js);	
		$return = ob_get_clean();
        return $return;
    }
    function getDiv(){
        global $SITE_ID;
        $out = '
            <div id="simuleTitlePicture" onmouseout="forceCacheTitlePicture();" style="position:absolute;display:none;overflow:auto;padding:3px;color:black;-moz-opacity:0.'.$this->transparance.';FILTER: Alpha(Opacity='.$this->transparance.');text-align:left;z-index:20;border:'.$this->border.';width:'.$this->largeurDiv.'px;';
        if($this->fondDegrade){
            $out.= 'background: #FFFFFF url(/images_'.$SITE_ID.'/2ai/degrade.png) repeat-x 0 -25px;';
        }
        else{
            $out.= 'background: '.$this->couleurFond.';';
        }
        $out.= '" class="'.self::cssClassMoveable.'">
            </div>';
        return $out;
    }

    function getMouseFunctions($txt, $discretWidth = false, $nettoyage=true){
		if(trim($txt)!=''){
			$txt = htmlentities(str_replace(array("\n","\r"),array('',''),nl2br($txt)), ENT_COMPAT, PROJECT_CHARSET);
			$out = ' onmouseover="afficheTitlePicture(\''.addslashes(stripslashes($txt)).'\', event);"';
			$out .= ' onmousemove="afficheTitlePicture(\''.addslashes(stripslashes($txt)).'\', event);"';
			if($this->enableLock){
				$out.= ' ondblclick="toggleLockDiv(event);" onselectstart="return false;" ';
			}
			return $out;
		}
		return '';
    }
    
    function getClickFunctions($txt){
    	if(trim($txt)!=''){
			$txt = htmlentities(str_replace(array("\n","\r"),array('',''),nl2br($txt)), ENT_COMPAT, PROJECT_CHARSET);
			$out = ' onclick="afficheTitlePicture(\''.addslashes(stripslashes($txt)).'\', event);"';
			if($this->enableLock){
				$out.= ' ondblclick="toggleLockDiv(event);" onselectstart="return false;" ';
			}
			return $out;
		}
		return '';
    }
}
?>