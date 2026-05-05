<?php
/**
 * @theme Classe de creation d'un menu "dynamique" (utilisé sur clic droit)
 *
 * cree la div correspondante, ainsi que les fonctions nécessaires
 *
 */
class DivClicDroitDyn{
	var $Items;							//liste des Items du menu
	var $ID;							//id de la div
	var $JSID;							//id de l'instance de la classe Menu
	var $CSSClass = 'MenuClickDroit';	//class css de la div
	var $objGlobal;
	var $Width;			//largeur du menu
	var $BGColor;		//couleur de fond
	var $BorderStyle;	//style du border de la div
	var $BorderWidth;	//epaisseur du border
	var $BorderColor;	//couleur du border
	var $ClassItem;		//style des Items
	var $ClassItemON;	//style des Items activés
	var $declencheur;	//d ou g: click droit ou gauche
	/**
	 * @theme : constructeur de la classe
	 *
	 * @param string $id = id de la div
	 * @return DivClicDroit
	 */
	function DivClicDroitDyn($id,$w,$bg="#FFFFFF",$style="solid",$borderw="1",$bordercol="#9C9EA5",$classitem="itemMenu",$classitemon="itemMenuHover"){
		global $__GLOB__;
		$this->objGlobal = &$__GLOB__;

		$this->ID			= $id;
		$this->JSID			= $id.'_Menu';
		$this->Items		= array('all'=>array(), 'spec'=>array());

		/** style du menu **/
		$this->Width		= $w;
		$this->BGColor		= $bg;
		$this->BorderStyle	= $style;
		$this->BorderWidth	= $borderw;
		$this->BorderColor	= $bordercol;
		$this->ClassItem	= $classitem;
		$this->ClassItemON	= $classitemon;


	}
	/**
	 * @theme : Ajoute un item au menu
	 *
	 * @param string $contenu = texte de l'item
	 * @param string $action = action a executer en cas de sélection de l'item
	 */
	function AddItem($label,$action,$id,$param=false){
		$tmp["text"] 	= htmlentities($label, ENT_COMPAT, PROJECT_CHARSET);
		$tmp["action"] 	= $action;
		$tmp["id"]		= $id;
		if($param)	$tmp['param'] = $param;
		$this->Items['all'][$id]=$tmp;
	}

	function AddSpecificItem($label,$action,$id,$param=false,$group='unique'){
		if(!isset($this->Items["spec"][$group])){
			$this->Items["spec"][$group] = array();
		}
		$tmp["text"] 	= htmlentities($label, ENT_COMPAT, PROJECT_CHARSET);
		$tmp["action"] 	= $action;
		$tmp["id"]		= $id;
		if($param)	$tmp['param'] = $param;
		$this->Items['spec'][$group][$id]=$tmp;
	}


	/**
	 * @theme fonction de creation de la div
	 *
	 * @return string : code HTML correspondant
	 *
	 */
	function PrintDiv($printTag=true){
		return $this->renderCSS($printTag).$this->renderJS($printTag).$this->renderMenu().$this->initJS($printTag);
	}
	/**
	 * @theme : cree le code correspondant a l'ajout d'un menu sur clic droit d'un element HTML
	 *
	 * @return string
	 */
	function AddDivMenu($all=true, $spec=false){

		if($all===false)	$all = 'false';
		else				$all = '"'.$all.'"';

		if($spec===false)	$spec = 'false';
		else				$spec = '"'.$spec.'"';

		$html = " oncontextmenu='return $this->JSID.display($all, $spec);' ";

		return $html;
	}

	function renderCSS($printTag=false){
		$cs = $this->objGlobal->GetVar('ClientScript');
		if(!$cs['css']){
			$css = '
			.'.$this->CSSClass.'{
				border:'.$this->BorderStyle.' '.$this->BorderWidth.'px '.$this->BorderColor.';
				position:absolute;
				z-index: 8000;
				display:none;
				width:'.$this->Width.'px;
				background-color:'.$this->BGColor.';
				cursor:pointer;
				filter: progid:DXImageTransform.Microsoft.shadow ( color=#8C8E8C,direction=135 );
				color:black;

			}
			.'.$this->CSSClass.' hr{
				margin:0px;
				padding:0px;

			}
			.'.$this->ClassItem.'{
				margin:3px;
				text-align:left;
				font:12px Verdana;
			}

			.'.$this->ClassItemON.'{
				margin:3px;
				font:12px Verdana;
				background-color:#B5B6BD;
				text-align:left;
			}
			';
			if($printTag){
				$css = '<style type="text/css">'."\n".$css."\n".'</style>';
			}
			$cs['css']=true;
		}else{
			$css = '';
		}
		$this->objGlobal->SetVar('ClientScript', $cs);
		return $css;
	}

	/**
	 * La classe Javascript du menu
	 */
	function renderJS($printTag=false){
		$cs = $this->objGlobal->GetVar('ClientScript');
		if(!$cs['js']){
			$class = '
				function Menu(_items, _id, _classItem, _classItemHover) {
					var _this = this;
					this.id = _id;
					this.classItem = _classItem;
					this.classItemHover = _classItemHover;

					//Les items
			        this.items = _items;
					this.activeAll  = null;
					this.activeSpec = null;
					//Les coordonnées
					this.x = -1;
					this.y = -1;

					//Les conteneurs
					this.container = document.getElementById(this.id);
					this.container_all = document.getElementById(this.id+"_all");
					this.container_spec = document.getElementById(this.id+"_spec");

					//on declare le onmousemove
					//IE
					if (document.layers || document.all)
						document.attachEvent("onmousemove",
							function(e){
								var DocRef;

								if(document.documentElement && document.documentElement.clientWidth) DocRef = document.documentElement;
								else DocRef = document.body;

								x = event.clientX +DocRef.scrollLeft-2;
								y = event.clientY +DocRef.scrollTop-2;

								_this.x = x;
								_this.y = y;

							}, true);
					//FF
					if (document.addEventListener)
						document.addEventListener("mousemove",
							function(e){
								if( e && e.target){
									x = e.pageX;
									y = e.pageY;
								}
								_this.x = x;
								_this.y = y;

							}, true);


					//on declare le onclick sur le body
					//IE
					if (document.body.layers || document.all)
						document.body.attachEvent("onclick", function(e){
							_this.container.style.display="none";
						}, false);

					//FF
					if (document.body.addEventListener)
						document.body.addEventListener("click", function(e){
							_this.container.style.display="none";
						}, false);

					//on remplit le all
					this.fill("all");

					}


					Menu.prototype.clear=function(_type){
						if(_type=="all"){
							if ( this.container_all.hasChildNodes() ){
							    while ( this.container_all.childNodes.length >= 1 )    {
							        this.container_all.removeChild( this.container_all.firstChild );
							    }
							}
						}else{
							if ( this.container_spec.hasChildNodes() ){
							    while ( this.container_spec.childNodes.length >= 1 )    {
							        this.container_spec.removeChild( this.container_spec.firstChild );
							    }
							}
						}

					}

					Menu.prototype.fill=function(_type){
						if(_type=="all"){
							for (var i in this.items[_type]) {
								this.container_all.appendChild(this.createItem(this.items[_type][i], this.activeAll));
							}
						}else{
							for (var i in this.items[_type][this.activeSpec]) {
								this.container_spec.appendChild(this.createItem(this.items[_type][this.activeSpec][i]));
							}
						}
					}

					Menu.prototype.createItem=function(_data, _param){

						var _this = this;
						var _item = document.createElement("div");
						if(_data["param"]){
							if(_param){
								var _onclick = _data["action"]+"(\'"+_data["param"]+"\', \'"+_param+"\');";
							}else{
								var _onclick = _data["action"]+"(\'"+_data["param"]+"\');";
							}						
						}else if(_param){
							var _onclick = _data["action"]+"(\'"+_param+"\');";
						}else{
							var _onclick = _data["action"]+"();"
						}
						_item.className = this.classItem;
						_item.innerHTML=_data["text"];
						_item.onclick = function(){
							eval(_onclick);
							_this.container.style.display="none";
						}
						_item.onmouseover = function(){
							_item.className = _this.classItemHover;
						}
						_item.onmouseout = function(){
							_item.className = _this.classItem;
						}
						return _item;
					}

					Menu.prototype.display=function (_all, _spec) {

						if(_all){
							this.activeAll = _all;
							this.clear("all");
							this.fill("all");
							this.container_all.style.display="block";
						}else{
							this.container_all.style.display="none";
						}
						if(_spec){
							this.activeSpec = _spec;
							this.clear("spec");
							this.fill("spec");
							this.container_spec.style.display="block";
						}else{
							this.container_spec.style.display="none";
						}

						this.container.style.left=this.x+"px";
		   				this.container.style.top=this.y+"px";

						this.container.style.display="block";
						return false;
					}


			';
			if($printTag)	$class = '<script type="text/javascript">'."\n".$class."\n".'</script>';
			$cs['js']=true;
		}else{
			$class = '';
		}
		$this->objGlobal->SetVar('ClientScript', $cs);
		return $class;
	}


	function renderMenu(){
		$borderStyle = 'border:'.$this->BorderStyle.' '.$this->BorderWidth.'px '.$this->BorderColor;
		$html = '
			<div id="'.$this->ID.'" class="'.$this->CSSClass.'">
				<div id="'.$this->ID.'_all" class="'.$this->CSSClass.'_all"></div>';
		if(count($this->Items['all'])>0 and count($this->Items['spec'])>0)	$html.='			<hr />';
		$html.='			<div id="'.$this->ID.'_spec" class="'.$this->CSSClass.'_spec"></div>
				 </div>';
		return $html;
	}

	function initJS($printTag=false){
		$js = 'var '.$this->JSID.' = new Menu('.json_encode($this->Items).', "'.$this->ID.'", "'.$this->ClassItem.'", "'.$this->ClassItemON.'");'."\n";
		if($printTag)	$js = '<script type="text/javascript">'."\n".$js."\n".'</script>';
		return $js;
	}


}
?>
