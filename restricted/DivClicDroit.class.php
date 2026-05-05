<?php
/**
 * @addtotheme menu_clic_droit Menu clic droit
 *
 * Classe de creation d'un menu "dynamique" (utilisé sur clic droit)
 * 
 * cree la div correspondante, ainsi que les fonctions nécessaires
 * 
 */
class DivClicDroit{
	var $Items;			//liste des Items du menu
	var $ID;			//id de la div
	var $Width;			//largeur du menu
	var $BGColor;		//couleur de fond
	var $BorderStyle;	//style du border de la div
	var $BorderWidth;	//epaisseur du border
	var $BorderColor;	//couleur du border
	var $ClassItem;		//style des Items
	var $ClassItemON;		//style des Items activés
	/**
	 * @theme : constructeur de la classe
	 *
	 * @param string $id = id de la div 
	 * @return DivClicDroit
	 */
	function DivClicDroit($id,$w,$bg,$style,$borderw,$bordercol,$classitem,$classitemon){
		$this->ID			= $id;		
		$this->Items		= array();	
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
	function AddItem($contenu, $action, $id){
		$tmp["LABEL"] 	= $contenu;
		$tmp["ACTION"] 	= $action;
		$tmp["ID"]		= $id;
		
		array_push($this->Items, $tmp);
	}
	/**
	 * @theme fonction de creation de la div
	 * 
	 * @return string : code HTML correspondant
	 *
	 */
	function PrintDiv(){
		
		global $__GLOB__;
		
		
		$js  = '		

			var '.$this->ID.';
			var x; // Position en x du curseur
			var y; // position en y du curseur
			var funcOnclic; // fonction onclick du body
			var valeurclickdroit; // reccup de la valeur du clic droit sur le oncontextmenu

			function get_position(e) {
  				var DocRef;
  				if (e && e.target) { 
					x = e.pageX;
					y = e.pageY;
				} 
				else{
					if(document.documentElement && document.documentElement.clientWidth){
						DocRef = document.documentElement;
					} 
					else{
						DocRef = document.body;
					}
					x = event.clientX + DocRef.scrollLeft - 2; 
					y = event.clientY + DocRef.scrollTop - 2;
				}
			}

			try { 
				if(document.documentElement){
					//document.documentElement.onmousemove=get_position;
					surchargerEvenement(document.documentElement, "mousemove", get_position);
				} else {
					//document.body.onmousemove=get_position;
					surchargerEvenement(document.body, "mousemove", get_position);
				}
			} 
			catch(e) {
			}
			function '.$this->ID.'displayMenu(elem) {
				funcOnclic = document.body.onclick;		
				document.body.onclick = function() {
											document.getElementById("'.$this->ID.'").style.visibility = "hidden";
											document.body.onclick=funcOnclic;
										};
				'.$this->ID.' = elem;
				oMenu = document.getElementById("'.$this->ID.'");
				oMenu.style.left = x + "px";
	   			oMenu.style.top = y+"px";
	  			oMenu.style.visibility = "visible";
	  		}';
			
		ob_start();
		$__GLOB__->getCSM()->registerScriptFile('/scripts/win_utils.js');
		$__GLOB__->getCSM()->registerStartEval('DivClicDroit::pour_'.$this->ID, $js);
		$html = ob_get_clean();
			
		$html.= '			
		<div 	id="'.$this->ID.'" 
				style="	position:absolute;
						 z-index:100;
						 visibility:hidden;
						 width:'.$this->Width.'px;
						 background-color:'.$this->BGColor.';
						 border:'.$this->BorderStyle.' '.$this->BorderWidth.'px '.$this->BorderColor.'">';
		
		/** creation des différents items du menu **/
		foreach ($this->Items as $key => $val) {
			$html.= '			
			<div 	class="'.$this->ClassItem.'" 
					onclick="'.$val["ACTION"].'('.$this->ID.');" 
					onmouseover="this.className=\''.$this->ClassItemON.'\'" 
					onmouseout="this.className=\''.$this->ClassItem.'\'" 
					id="'.$val["ID"].'" 
					style="cursor:pointer; width:'.(($this->Width)-4).'px;">
				'.$val["LABEL"].'
			</div>';
		}
		$html .= '
		</div>';
		return $html;
		
	}
	/**
	 * @theme : cree le code correspondant a l'ajout d'un menu sur clic droit d'un element HTML
	 *
	 * @return string
	 */
	function AddDivMenu($id="",$quote=false){
		if ($id) {
			if ($quote) {
				$html = " oncontextmenu=\"".$this->ID."displayMenu('$id'); return false;\" ";
			} else {
				$html = " oncontextmenu=\"".$this->ID."displayMenu($id); return false;\" ";
			}
		} else {
			$html = " oncontextmenu=\"".$this->ID."displayMenu(this); return false;\" ";
		}
		return $html;
	}
}
?>
