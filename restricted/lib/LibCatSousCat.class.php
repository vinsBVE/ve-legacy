<?php 
/**
* mini classe utilitaire concernant les Categorie
*/
include_once("/home/dirind/www/".$SITE_NAME."/restricted/CommentTool.class.php");

class LibCatSousCat{
	
	public static function getHtmlSelectCategorie($id, $name, $l, $checkedID, $event='', $style='', $complementListe = array('0'=>'----')){
		return '
		<select name="'.$name.'" id="'.$id.'" size="1" '.$event.' style="'.$style.'">
			'.LibCatSousCat::getHtmlOptionsCategorie($l, $checkedID, $complementListe).'
		</select>';
	}	
	
	public static function getHtmlOptionsCategorie($l, $checkedID, $complementListe = array('0'=>'----')){
		$q = "	SELECT ID, Cat".$l." as nom 
				FROM Cat 
				WHERE Verrouille = '0' order by Ordre";
		$r = mysql_load_balanced_query($q);
		
		$out = '';
		
		//ajout des elements complémentaires
		foreach($complementListe as $v=>$l){
			$out.='
			<option value="'.$v.'" '.($v==$checkedID ? 'selected="selected"' : '').'>'.$l.'</option>';
		}
		
		//Pour chaque Cat
		while($d=mysql_fetch_assoc($r)){
		
			//le champs courant est-il selectionné ?
			$selected='';
			if($d["ID"]==$checkedID) $selected = 'selected="selected"';
			
			//la valeur courante est-elle significative ? (ie. pas de cat de séparation)
			$value='0';
			$label='';
			if(!preg_match('/^-+$/', $d["nom"])){
				$value = $d["ID"];
				$label = $d["nom"];
			}
			
			//accumulation sortie
			$out .= '
			<option value="'.$value.'" '.$selected.'>'.$label.'</option>';
		}
		
		return $out;
	}
	
	/*
	 * return the HTML code to display line of Category and Sub Category
	 */
	public static function getHtmlCatSubCatDetail($idKW, $subCatID, $language, $tableWidth, & $idCat, $divinfo=false, $linkParam='', $displayOnce){
		
		global $SITE_NAME;

        include_once("/home/dirind/www/".$SITE_NAME."/restricted/helpZone/helpZoneAffichage.class.php");
        
        if(!$tableWidth){
        	$tableWidth = 100;
        }
        $arrCatDetails = getCatFromSousCatFromBdd($subCatID, $language);
        $linkParam = str_replace("&","&amp;",$linkParam);
        
        $html = '';

        if($displayOnce){
            $objHelpZone = new helpZoneAffichage('tradlot', 'entetecatsouscat', '2px solid red');
        }
        $html .= '
	        <table style="width:'.$tableWidth.'%; border: none; background-color: #E0E0E0;">
	            <tr>';
        foreach($arrCatDetails as $data) {
        	$idCat = $data['IDCat'];
        	if($divinfo) {
        		$objComment = new CommentTool();
				//details cat
	            $catContent = $objComment->getCommentContent($data['IDCat'], 'cat');
	            $catDiv = $objComment->getIconInfo($catContent, 'on', $data['IDCat'], 'cat');
	            $catMouseOver = ' onclick="try{lance_form(\''.$data['IDCat'].'\')}catch(e){}" oncontextmenu="MenuDroitCatdisplayMenu(document.getElementById(\'div_ligne_'.$data['IDCat'].'\'));return false;"';
				//details sousCat
	            $subCatContent = $objComment->getCommentContent($subCatID, 'sscat');
	            $subCatDiv = $objComment->getIconInfo($subCatContent, 'on', $subCatID, 'sscat');
	            $subCatMouseOver = ' onclick="try{lance_form(\''.$subCatID.'\')}catch(e){}" oncontextmenu="MenuDroitSousCatdisplayMenu(document.getElementById(\'div_ligne_'.$subCatID.'\'));return false;"';
        	}
        	else {
        		$catMouseOver = '';
        		$subCatMouseOver = '';
        	}
        	if($data['Cat']){
        		$html .= '
        			<td'.($displayOnce && isset($objHelpZone) ? ' '.$objHelpZone->inTheBalise() : '').' style="font-color: #000000;font-weight: bold; text-align:left;">
        				<font style="color:#000000;">
        					&nbsp;&nbsp;'.$data['Cat'].'
        				</font>
        				'.$catDiv.'
        				<font style="color:#000000;">
        					&nbsp;&nbsp;'.$data['SousCat'].'
        				</font>
        				'.$subCatDiv.'
        			</td>';	
        	}
        	else{
        		$html .= '
        			<td>&nbsp;</td>';
        	}
	    	$html .= '
	    		</tr>
	    	</table>';
		
        	return $html;
    	}
	}

}
?>
