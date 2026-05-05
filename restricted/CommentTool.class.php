<?php
include_once(Application::getPathBeginning()."/restricted/DivClicDroit.class.php");
include_once(Application::getPathBeginning()."/restricted/FicheSociete_DroitDI.php");

/**
 * Classe chargée de gérer les affichages et les actions qui sont associées aux éléments de commentaires.
 * Fonction d'affichage :
 *      -obtenir le code html des éléments necessaire à la modification (menu,
 *      fonction JS).
 *      -obtenir le code html affichant le commentaire pour une élément donnés
 *      -obtenir le code permettant l'utilisation de FCKEditor dans la page de
 *      modification.
 *
 *  Utilisation :
 *  include_once("/home/dirind/www/".$SITE_NAME."/restricted/CommentTool.class.php");
 *  dans les fichier utilisant la classe :
 *  le script affichant les éléments sur lesquels porte les commentaires (ex: FicheSociete_RechercheSousCat.php),
 *  pour utiliser $objComment->printDivMenu(); (utilisant DivClicDroit)
 */
class CommentTool {

    var $objGlobal;
    var $imgInfoPath;
    /*
     * La langue choisie pour l'interface
     */
    var $langueInterface="Fr";
    /**
     * Constructeur
     * @param string $langue la langue choisie pour l'interface utilisateur
     */
    function __construct($langue="Fr") {
        global $__GLOB__;
        $this->objGlobal = &$__GLOB__;
        $this->imgInfoPath = 'https://'.make_url_site($this->objGlobal->LANGUAGE(),'img').'/images_'.$this->objGlobal->SITE_ID().'/2ai/lienwww-p.gif';
        $this->langueInterface=$langue;
    }
    /**
     * Retourne le code fournissant le menu de modifier un élément.
     * @param string $text libellé de l'action
     * @param string $action nom de la fonction a lancer
     * @param string $id identifiant de l'élément de menu.
     * @param mixed type(s) d'element sur lequel porte les commentaires.
     * @param string $droit
     * @return string
     */
    function getDivMenuClicDroit($text = "Modifier", $action = "menu_modifier", $id = "itemModif", $tmp_type='', $droit='') {
    	if(empty($tmp_type)){
            $tmp_type = 'SousCat';
            $type_vide = TRUE;
        }
        $type = array();
        if (!is_array($tmp_type) ) {
            $type[] = $tmp_type;
        }
        else{
            $type = $tmp_type;
        }
        foreach($type AS $i=>$val) {
            $objMenu = new DivClicDroit("MenuDroit$val",100,"#FF0000","dashed","2","#000000","itemMenu","itemMenuOn");
            $objMenu->AddItem($text,$action.'_'.$val,$id.'_'.$val);
            echo $objMenu->PrintDiv();
        }
        $this->printMenuAction($droit, $type);
    }
    /**
     * Ecrit le code retourné par getDivMenu()
     */
    function printDivMenuClicDroit($text = "Modifier", $action = "menu_modifier", $id = "itemModif", $type='SousCat', $droit='', $echo=true) {
        if($echo){
			echo $this->getDivMenuClicDroit($text, $action, $id, $type, $droit);
		}
		else{
			return $this->getDivMenuClicDroit($text, $action, $id, $type, $droit);
		}
    }
    /**
     *
     */
    function AddItemMenuClicDroit($objMenu, $text = "Modifier", $action = "menu_modifier", $id = "itemModif") {
        $objMenu->AddItem($text,$action,$id);
    }
    /**
     * Retourne le code js à inclure dans la page pour definir les fonctions
     * modifier et menu_modifier pour ouvrir la popup de modification.
     * Ainsi que le code de la fonction ouvrant la pop up vers le detail.
     *
     * @return string
     */
    function getMenuAction($droit, $tmp_type='') {
		global $__GLOB__;

        ob_start();
		$type_vide = false;
        if(empty($tmp_type)){
            $tmp_type = 'SousCat';
            $type_vide = TRUE;
        }
        $type = array();
        if (!is_array($tmp_type) ) {
            $type[] = $tmp_type;
        }
        else{
            $type = $tmp_type;
        }
        foreach( $type as $i=>$val) {
            if($type_vide===TRUE) {
                $sfx = '';
            }
            else{
                $sfx = '_'.$val;
            }
			$js = '
			    //GESTION DU MENU SUR LE CLIC DROIT ====================================
                function modifier'.$sfx.'(id){
                    var id_cat = id.split("div_ligne_");
                    url = "FicheSociete_ModifDescrTechCat.php?idcat="+id_cat[1]+"&droit='.$droit.'&action=modif&type_cat='.$val.'";
                    var fenetre = window.open(url,"modifie_desc_tech_cat_'.$val.'_"+id_cat[1],"scrollbars=no,menu=no,location=no, "+centered_param(950,900));
                    fenetre.focus();
                }

                function menu_modifier'.$sfx.'(elem) {
                    modifier'.$sfx.'(elem.id);
                }
			';
			$__GLOB__->getCSM()->registerEndEval('commentTool::getMenuAction()_pour'.$sfx, $js);
        }
        $this->printJsPopUp();
        return ob_get_clean();
    }
    /**
     * Ecrit le code retourné par getMenuAction()
     */
    function printMenuAction($droit, $type='') {
        echo $this->getMenuAction($droit, $type);
    }
    /**
     * Ecrit le code de la fonction js destinée à afficher le detail d'un commentaire en pop up
     */
    function printJsPopUp(){
		global $__GLOB__;
        $url = "'/restricted/detailComment.php?id='+id+'&type='+type+'&langue_interface=".$this->langueInterface."'+moreQuery";
		$js = '
		function showCommentDetail(id,type,moreQuery){
			if(moreQuery == null) moreQuery = "";
			window.open('.$url.', "Detail", "location=no,directories=no,menubar=no,status=no,scrollbars=yes,toolbar=no,resizable=yes "+centered_param(950,900));
		}';
		$__GLOB__->getCSM()->registerStartEval('commentTool::printJsPopUp()', $js);
    }
    /**
     *
     */
    function printFckEditorJsInit($textAreaId){
        ?>
        <script type="text/javascript" src="/restricted/fckeditor/fckeditor.js"></script>
        <script type="text/javascript">
            //<![CDATA[
            function initFCKeditor(){
				/*
                var widthfck=document.getElementById('<?=$textAreaId?>').offsetWidth;
                var heightfck=document.getElementById('<?=$textAreaId?>').offsetHeight;

				CKEDITOR.replace( '<?=$textAreaId?>',
					{
						skin : 'v2',
						toolbar : 'ToolbarDI',
						width : widthfck,
						height : heightfck,
						basePath : '/restricted/fckeditor/'
					});

				*/
                var widthfck=document.getElementById('<?=$textAreaId?>').offsetWidth;
                var heightfck=document.getElementById('<?=$textAreaId?>').offsetHeight;
                oFCKeditor = new FCKeditor('<?=$textAreaId?>');
                oFCKeditor.CheckBrowser = false; // because js packer remove /*@cc_on!@*/ pattern used to detect MSIE
                oFCKeditor.BasePath	= "/restricted/fckeditor/";
                //on taille le FCKeditor à la taille du textarea
                oFCKeditor.Width=widthfck;
                oFCKeditor.Height=heightfck;
                //une barre d\'outils personnalisée
                oFCKeditor.ToolbarSet = "ToolbarDI";
                oFCKeditor.ReplaceTextarea();
            }
            //]]>
        </script>
        <?php
    }
    /**
     *
     */
    function printOnContextMenu($elemId='') {
        echo 'oncontextmenu="MenuDroitdisplayMenu($elemId);return false;"';
    }
    /**
     * Retourne le contenu (code html) du commentaire dans une div cachée.
     *
     * @param string $content code html du commentaire
     * @param string $droit
     * @param string $id suffix pour rendre unique l'id de la div
     */
    function getComment($content, $droit, $id) {
        $res = '';
        if( (droit_stag($droit) || droit_di($droit) || $droit=="comp") && $content!="" ) {

            $res = '<div id="div_'.$id.'" style="display:none;border: 0px none #000000;position:absolute;overflow:auto;z-index:150;width:850px;">
                        <table style="width:100%;text-align:justify;border-style:solid;border-width:1px;border-color:black;background-color:#ffffdd;">
                            <tr>
                                <td>
                                    <font size="1">
                                        '. $content .'
                                    </font>
                                </td>
                            </tr>
                        </table>
                    </div>';
        }
        return $res;
    }

    /**
     * Ecrit le contenu (code html) du commentaire retourné par getComment.
     *
     * @param string $content code html du commentaire
     * @param string $droit
     * @param string $id suffix pour rendre unique l'id de la div
     * @param string $type cat, sscat ... type d'elem sur lequel porte le commentaire.
     */
    function printComment($content, $droit, $id, $type,$showIcon=true) {
    	echo $this->getComment($content, $droit, $id);
    	if($showIcon){
    	    $this->printIconInfo($content, $droit, $id, $type);
        }
    }

    /**
     * @param string $content code html du commentaire
     * @param string $droit
     * @param string $id suffix pour rendre unique l'id de l'image
     * @param string $type cat, sscat ... type d'elem sur lequel porte le commentaire.
     */
    function getIconInfo($content, $droit, $id, $type='cat') {
        $res = '';
        if( (droit_stag($droit) || droit_di($droit) || $droit=="comp") && $content!="" ) {
        	$res = '<a onclick="showCommentDetail( \''.$id.'\', \''.$type.'\'); return false;">';
        	$res .= '<img style="cursor:pointer;" id="imgInfo_'.$id.'" src="'.$this->imgInfoPath.'" alt="" /></a>'."\n";
        }
        return $res;
    }
    /**
     * @param string $content code html du commentaire
     * @param string $droit
     * @param string $id suffix pour rendre unique l'id de l'image
     * @param string $type cat, sscat ... type d'elem sur lequel porte le commentaire.
     */
    function printIconInfo($content, $droit, $id, $type, $echo=true) {
        if($echo){
			echo $this->getIconInfo($content, $droit, $id, $type);
		}
		else{
			return $this->getIconInfo($content, $droit, $id, $type);
		}
    }
    /**
     * Retourne le code html d'un lien qui pointe vers la description d'une etiquette dans laquelle tous les liens casses sont entourés
     * ou une chaine vide si :
     *  - il n'y a pas de liens cassés
     *  - on a pas les droits necessaires pour afficher ce lien
     *
     * @param $droit
     * @param $id de la Cat/SousCat
     * @param $type 'cat' ou 'sscat'
     * @return unknown_type le code html du lien vers la description des ettiquettes
     */
    function getIconBrokenLinks($droit, $id, $type) {
    	$html = '';
    	if(droit_stag($droit) || droit_di($droit) || droit_comp($droit)) {
	    	$sql = 'SELECT * FROM EtiquetteBrokenLinks WHERE Ref="'.$id.'" AND RefType="'.$type.'"';
	    	$results = mysql_load_balanced_query($sql);
	    	$ids = array();
	    	while($results && ($result = mysql_fetch_object($results))) $ids[] = $result->ID;
	    	if(!count($ids)) return '';
	    	$idBrokenlinks = '&amp;idBrokenLink[]='.implode('&amp;idBrokenLink[]=', $ids);
	    	$src = 'https://'.make_url_site($this->objGlobal->GetVar('l'), 'img').'/images_'.$this->objGlobal->SITE_ID().'/2ai/lienbroken-p.gif';
	    	$html .= '<a onclick="showCommentDetail( \''.$id.'\', \''.$type.'\', \''.$idBrokenlinks.'\');" style="cursor: pointer">'.
	    	         '<img src="'.$src.'" alt="" style="border: none;"/>'.
	    	         '</a>';
    	}
    	return $html;
    }
    /**
     * Affiche le résultat de getIconBrokenLinks
     * @see getIconBrokenLinks
     */
    function printIconBrokenLinks($droit, $id, $type, $echo=true) {
    	if($echo){
			echo ''.$this->getIconBrokenLinks($droit, $id, $type);
		}
		else{
			return $this->getIconBrokenLinks($droit, $id, $type);
		}
    }
    /**
     * Récupère en base le contenu du commentaire portant sur l'élément
     * dont le type et l'id sont passés en paramètre.
     *
     * @param string $id
     * @param string $type
     * @return string le commentaire formaté en html
     */
    function getCommentContent($id, $type){
        $content = '';
        $tabColonneNomSelonLangue=array( "Fr" => "SubCatFr",
                                     "En" => "SubCatEn",
                                     "De" => "SubCatDe",
                                     "Es" => "SubCatEs",
                                     "It" => "SubCatIt" );

        //Par défaut, on choisit le nom en anglais
        if( !in_array( $this->langueInterface , array_keys( $tabColonneNomSelonLangue ) ) ) {
            $nomColonne="SubCatEn";
        } else {
        	$nomColonne=$tabColonneNomSelonLangue[$this->langueInterface];
        }

        switch($type) {
            case 'sscat':
            	$sql='SELECT
                	      Cat.AssoTech,
                		  SousCat.DescriptionTechnique,
                		  SousCat.'.$nomColonne.' as NomSousCat
                	  FROM
                		  SousCat,
                		  LienCatSousCat,
                    	  Cat
                      WHERE
                    	  Cat.ID = LienCatSousCat.RefCat
                    	  AND SousCat.ID = LienCatSousCat.RefSousCat
                    	  AND SousCat.ID = \''.$id.'\';';
            	$res = mysql_load_balanced_cache_query($sql);
                $ssCat = mysql_fetch_array($res);
                //Si description vide on ne retoune rien
                $description = trim($ssCat["DescriptionTechnique"]);
                if("" != $description)
                {
	                $nomSousCat = '<div align="center"><font face="Verdana" size="1"><b>'.$ssCat['NomSousCat'].'</b></font></div><br/>';
	                $assotech = '<div align="center"><strong><font face="Verdana" size="2">== ' . mb_strtoupper(trim($ssCat["AssoTech"]), PROJECT_CHARSET) . ' ==</font></strong></div><br/>';
	                $content .= $nomSousCat.$assotech.$description;
                }
                else
                {
                	$content = "";
                }
                break;
            case 'cat':
                $sql = 'SELECT
                    	Cat.AssoTech,
                    	Cat.DescriptionTechnique
                    FROM
                    	Cat
                    WHERE
                    	Cat.ID = \''.$id.'\';';
                $res = mysql_load_balanced_cache_query($sql);
                $cat = mysql_fetch_array($res);
                $description = trim($cat["DescriptionTechnique"]);
                //Si description vide on ne retoune rien
                if("" != $description)
                {
	                $assotech = '<div align="center"><strong><font face="Verdana" size="2">== ' . mb_strtoupper(trim($cat["AssoTech"]), PROJECT_CHARSET) . ' ==</font></strong></div><br/>';
	                $content .= $assotech.$description;
                }
                else
                {
                	$content = "";
                }
                break;
            default :
                $content .= '<b>Le type d\'élément sur lequel porte le commentaire n\'a pas été reconnue</b>';
                break;
        }
        return $content;
    }
}
?>
