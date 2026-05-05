<?php
/**
 * Permet d'écrire la ligne javscript avec les appels aux librairies utilisées
 */
function jsAide(){
	global $__GLOB__;
	ob_start();
	$__GLOB__->getCSM()->registerScriptFile('/restricted/fckeditor/fckeditor.js');
	$__GLOB__->getCSM()->registerScriptFile('/restricted/helpZone/helpZone.js');
	$__GLOB__->getCSM()->registerStyle('hellZoneStyle', '#ladivhelp p{margin:0px;padding:0px;}');
	return ob_get_clean();
}
/**
 * écrit les morceaux de javascript permettant de générer les ? et de gérer
 * l'affichage de l'aide
 *
 * @param boolean $affichage détermine si l'aide est affichée par défaut'
 * @return string
 */
function initAide($affichage, $hideModif=false, $pack_in_function=false){

    // préparation du tableau des attributs de style pour helpZone
    // en contexte "Afficher l'aide"
    global $arHelpZoneStyle, $__GLOB__;
    $jsStr = "
        var arStyle = new Array(
    ";
    $virgule = '';
	if(isset($arHelpZoneStyle)){
		foreach( $arHelpZoneStyle as $zid=>$info ) {
			$cplt = '';
			if(isset($info['cpltStyle'])){
				$cplt = "\n new Array(\n";
				$sep = '';
				foreach($info['cpltStyle'] AS $att=>$val){
					$cplt .= $sep." new Array('$att','$val')";
					$sep = ',';
				}
				$cplt .= ")";
			}
			else{
				$cplt = "''";
			}
			$jsStr .= $virgule." new Array('$zid', '".$info['deco']."',$cplt)\n";
			$virgule = ',';
		}
	}
    $jsStr .= "
                    );
    ";

    $result='';
    $result.=$jsStr."\n";
	if($pack_in_function){
		$result.="function ".$pack_in_function."(){\n";
	}
    if($hideModif){
    	$result.="createAllDiv(true);\n";
    }
    else{
    	$result.="createAllDiv();\n";
    }
    $result.='
    document.body.onmousemove=get_position;
	var oldonresize = window.onresize;
	if (typeof window.onresize != "function"){
		window.onresize = resizeAide;
	}
	else{
		window.onresize = function(){
			oldonresize();
			resizeAide();
		}
	}
	resizeAide();';
	if (!$affichage){
		$result.="afficher=false;\n";
		$result.="cacherBulles();\n";
	}
	if($pack_in_function){
		$result.="}\n";
	}

	if($__GLOB__){
		ob_start();
		$__GLOB__->getCSM()->registerEndEval('hellZoneAffichage', $result);
		$return = ob_get_clean();
	}
	else{
		$return = '<script language="javascript" type="text/javascript">'.$result.'</script>';
	}
	return $return;
}


/**
 * Génère les boutons "cacher" et afficher de l'aide'
 *
 * @return string
 */
function btnAide($lgtrad=false) {
	if($lgtrad){
	    $valueAfficherAide = "Show help";
        $valueCacherAide = "Hide help";
	}
	else{
        $valueAfficherAide = "afficher l'aide";
        $valueCacherAide = "cacher l'aide";
	}
    $result="<input type=\"button\" value=\"$valueAfficherAide\" onclick=\"afficherBulles();\"/>\n";
	$result.="<input type=\"button\" value=\"$valueCacherAide\" onclick=\"cacherBulles()\"/>";
	return $result;

}


/**
 * Classe permettant de gérer l'affichage et la déclaration d'une helpzone
 *
 */
include(Application::getPathBeginning()."/restricted/helpZone/helpZone.class.php");
class helpZoneAffichage {
	var $helpzone;
	var $texteaide;
	var $idaide;
	var $ecranaide;
	var $uniqueId;
	var $deco="";
	/**
	 * Constructeur de la classe
	 * @param string ecranaide nom de l'écran sur lequel se trouve l'aide
	 * @param string $idaide id de la zone d'aide dans l'écran
	 * @param string $deco permet de donner un style à la bordure d'encadrement
	 */
	function helpZoneAffichage($ecranaide,$idaide,$deco="",$cpltStyle="") {
        global $arHelpZoneStyle;

		$this->ecranaide=$ecranaide;
		$this->idaide=$idaide;
		if(isset($uniqueId))
			$this->uniqueId = '_'.$uniqueId;
			
		if (!empty($deco))
		{
            $this->deco="border:".$deco.";";
            $arHelpZoneStyle['helpzone_'.$ecranaide.'_'.$idaide.$this->uniqueId]['deco'] = $deco;
            // le complément de style est affecté à l'élément à l'initialisation en js
            if(is_array($cpltStyle)){
                $arHelpZoneStyle['helpzone_'.$ecranaide.'_'.$idaide.$this->uniqueId]['cpltStyle'] =$cpltStyle;
            }
		}
		$this->helpzone=new helpZone($ecranaide,$idaide);
		$this->helpzone->calculerAide();
		$this->texteaide=$this->helpzone->calculerAide();
    }


	/**
	 * Ouverture de l'"encapsulation", génère la première balise div
	 * permet de faire de l'encapsulation en entourant le contenu de balises
	 * @param string $position selon les cas l'affichage est dégradé selon la position'
	 */
	function ouvre($position="relative") {
		return "<div id=\"".$this->getID()."\" style=\"position:$position;\" onmouseout=\"cacherAide(true);\" onmouseover=\"afficherAide('".$this->getID()."');\" onmousemove=\"get_position;afficheDetailAide('ladivhelp');\">";
    }


	/**
	 * Fermeture de la pseudo encapsulation
	 * @return $string balise div fermante
	 */
	function ferme() {
		return "</div>";
    }


	/**
	 * Retourne un id formaté à insérer dans une balise
	 * @return string id formaté
	 */
	function getID() {
		return "helpzone_".$this->ecranaide."_".$this->idaide.$this->uniqueId;
    }


	/**
	 * équivalent de ouvre() + ferme(), mais prends du contenu en html
	 * @param string $html texte en html
	 */
    function encadreHTML($html) {
		return "<div id=\"".$this->getID()."\" style=\"cursor:pointer;\" onmouseout=\"cacherAide(true);\" onmouseover=\"afficherAide(\'".$this->getID()."\');\" onmousemove=\"get_position;afficherAide(\'".$this->getID()."\');\">".$html."</div>";
    }


	/**
	 * Permet de générer l'id, la bordure et les events directement dans une balise
	 * utile pour les td, div déjà faites, etc etc
	 */
	function inTheBalise() {
		//return "id=\"".$this->getID()."\" style=\"cursor:pointer;".$this->deco."\" onmouseout=\"cacherAide(true);\" onmouseover=\"afficherAide('".$this->getID()."');\" onmousemove=\"get_position;afficheDetailAide('ladivhelp');\"";
		return "id=\"".$this->getID()."\" onmouseout=\"cacherAide(true);\" onmouseover=\"afficherAide('".$this->getID()."');\" onmousemove=\"get_position;afficheDetailAide('ladivhelp');\"";
    }

	public static function getHtmlBoutonsOnOff(){
		global $SITE_ID;
		return '
		<div style="position:absolute;left:5px;top:0px;width:40px;z-index:150;">
			<input 	type="image" 
					src="/images_'.$SITE_ID.'/2ai/picto_aide_open.gif" 
					value="afficher l\'aide" 
					onclick="afficherBulles();" 
					alt="Activer l\'aide" 
					title="Activer l\'aide"/>
			<input 	type="image" 
					src="/images_'.$SITE_ID.'/2ai/picto_aide_close.gif" 
					value="cacher l\'aide" onclick="cacherBulles()" 
					alt="Fermer l\'aide" 
					title="Fermer l\'aide"/>
		</div>
	';

	}

}// class

?>
