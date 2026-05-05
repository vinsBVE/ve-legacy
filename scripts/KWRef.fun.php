<?php
/**
 * @addtotheme Gestion KWRef
 * Ce script, KWRef.fun.php regroupe des fonctions utile pour la gestion des KwRef.
 * ex: ListeKWRef,...
 */

require_once(Application::getPathBeginning()."/scripts/SQLFunc.inc.php");

/**
 * retourne un tableau des n premiers kwref kwref triés en fonction de parametres (rentabilit? pertinence...)
 * @param array tab_kwref
 * @param int num / le nombre d'éléments à retourner
 * @return array tab_kwref_trié
 */
function trieKWRef($tab_kwref,$num){
	$tab_kwref=trie($tab_kwref);
	if($num>count($tab_kwref)){
		$num=count($tab_kwref);
	}
	$tab_kwref_val=array_keys($tab_kwref);
	$tab_retour=array();
	$espace_ajout=false;
	for($i=0;$i<$num;$i++){
		if($i>=$num/2 && !$espace_ajout){
			$espace_ajout=true;
			$tab_kwref_val[$i]="<br>| ".$tab_kwref_val[$i];
		}
		$tab_retour[]=$tab_kwref_val[$i];

	}
	return $tab_retour;
}


/**
 * fonction de création d'un lien
 * @param	array	$tags	les tags (class, href, ...)
 * @param	string	$text	le text du lien, si vide=>href
 * @param	bool	$isJs	créer un lien javascript
 */
function makeLink($tags, $text = '', $isJs = FALSE)
{
    $textCleaningHelper = Application::getIocComponent('TextCleaningHelper');
	$allowedTags = array('class','href','hreflang','id','rel','title','onblur','onclick','ondblclick','onfocus','onmousedown','onmousemove','onmouseout','onmouseover','onmouseup');

    if(empty($text)) {
        $text = $tags['href'];
    }

	$a = '<a ';
	foreach($tags as $tag=>$value){
		if($tag!='href'){
			$a.=$tag.'="'.$value.'" ';
		}else{
			if($isJs){
				$a .= 'rel="'.LibUrl::getJsUrl($value).'" ';
			}else{
				$a.=$tag.'="'.$value.'" ';
			}
		}
	}

	$a .= '>' . $textCleaningHelper->ucFirst(trim($text)) . '</a>';
	return $a;
}

/**
 * VLR 20/05/08	Fonction qui créée le nuage de mot clef "BRUT" a afficher en bas d'une pages de recherche
 * dédoublonne
 */
function makeKeyWordsTag($tab_kwref){

	$exist = array();
	$final = array();
	foreach($tab_kwref as $i=>$lienArray){
		if(isset($lienArray['href'])){
			if(!in_array($lienArray['href'], $exist)){
				$exist[] = $lienArray['href'];
				$final[] = $lienArray;
			}
		}elseif(!in_array($lienArray['text'], $exist)){
			$exist[] = $lienArray['text'];
			$final[] = $lienArray;
		}
	}
	return $final;
}

/**
 * Fonction qui découpe un nuage de mot clef, qui met en <h2> les liens importants
 */

function splitCloud($cloud, $offset, $max_size, $alljs=false, $nosplit=false){

	$final = array_slice($cloud, $offset, $max_size);

	$cloudHtml = array();
	foreach($final as $i=>$lien){
		$text = $lien['text'];
		$isJs = ((isset($lien['js']) and $lien['js']==true) or $alljs);
		unset($lien['text']);
		unset($lien['js']);
		//si on affiche pas le lien en js => <h3>
		if($isJs){
			$lien = makeLink($lien, $text, $isJs);
		}else{
			$lien = '<span>'.makeLink($lien, $text, $isJs).'</span>';
		}
		$cloudHtml[] = $lien;
	}
	return implode('&nbsp;|&nbsp;', $cloudHtml);
}

/**
 * testof
 */
function traitementDesLiensFooter($tabLien){
	$liens=implode(" | ",$tabLien);
	$liens=str_replace("<a href","<a class='nav_footer' href",$liens);
	$liens = preg_replace("/\s{2,}/"," ",$liens);
	return $liens;
}


/**
 * fonction de tri sur un tableau (pour l'instant juste sur le nombre d'occurrence, avec peut etre un systeme de pondération a venir
 * @param array tab_kwref
 * @return array tab_kwref_trié
 */

function trie ($tab) {
    $tab_trie=array();
	foreach($tab as $key => $value){
    	if(!empty($value)){
			if(!isset($tab_trie[$value])){
	    		$tab_trie[$value]=1;
	    	}
	    	else{
				$tab_trie[$value]++;
	    	}
    	}
    }
    array_multisort($tab_trie,SORT_DESC, SORT_NUMERIC);
	return $tab_trie;
}

function compare($a, $b){
    if ($a == $b) {
      return 0;
    }
    return ($a > $b) ? -1 : 1;
}


/**
 * retourne sql correspondant au select pour les KWRef par lang
 * ex: IDKWref, FrPl, FrSing, IDCat, IDSousCat, url
 * @param string $lg langue
 */
function getKWRefSelectByLang($lg,$replace=true){
    if($replace){
        $q = "
        				REPLACE(KWRef.".$lg."Pl, '§', '') AS ".$lg."Pl,
        				REPLACE(KWRef.".$lg."Sing, '§', '') AS ".$lg."Sing, ";
    }
    else{
        $q = "
        				KWRef.".$lg."Pl AS ".$lg."Pl,
        				KWRef.".$lg."Sing AS ".$lg."Sing, ";
    }

    $desc = "
    					KWRef.".$lg."Desc AS Description, ";

    $query = "
    			SELECT
    					KWRef.ID as IDKWRef,
    					".$q."
    					".$desc."
    					KWRef.CatGenerique AS IDCat,
    					KWRef.SousCatGenerique AS IDSousCat
    			FROM
    					KWRef ";

    return $query;

}

/**
 * retourne sql correspondant au select pour les KWRef par lang, préparée pour etre triée par nombre de produits
 * @param string $lg langue
 */
function getKWRefSelectByProdLang($lg){
    $query = '
    			SELECT
                    count(1) as nb,
                    KWRef.ID as IDKWRef,
                    REPLACE(KWRef.'.$lg.'Pl, "§", "") AS '.$lg.'Pl,
                    REPLACE(KWRef.'.$lg.'Sing, "§", "") AS '.$lg.'Sing,
                    KWRef.'.$lg.'Desc AS Description,
                    KWRef.CatGenerique AS IDCat,
                    KWRef.SousCatGenerique AS IDSousCat
    			FROM
                    KWRef
				INNER JOIN ScenarioKwRef
                    ON ScenarioKwRef.kwRefId = KWRef.ID
                INNER JOIN
                    DefinitionLight ON ScenarioKwRef.scenarioId = DefinitionLight.scenarioId
                INNER JOIN
                    Produit ON Produit.scenarioId = DefinitionLight.scenarioId';

    return $query;
}


/**
 * fonction qui retourne des kwref, tout simplement
 * @param $id	int ou array d'id KWREF
 */
function getKWRef($id, $lg){
	$sql = getKWRefSelectByLang($lg);
	if(is_array($id))	$id = implode(', ', $id);
	$sql .= 'WHERE KWRef.ID IN ('.$id.')';
	$res = mysql_load_balanced_query($sql);
	$final = array();
	while($row = mysql_fetch_assoc($res)){
		$final[$row['IDKWRef']] = $row;
	}
	return $final;
}

/**
 * fonction qui construit le code html du nuage de kwrefs $liste_kw passé en parametre
 * @param $liste_kw	  tableau contenant les infos du nuage de kwrefs
 * @param $l          langue
 * @param $displayAll affiche tous les resultats en un fois ou pas
 *  * @return string (html)
 */
function getHtmlMovingDiv($liste_kw, $l, $displayAll=false, $displayMoreDefinition=true){
	$liste_kw=makeKeyWordsTag($liste_kw);

	if ($displayAll) {
		$liste1 = splitCloud($liste_kw, 0, 1000, false, true);
	}
	else {
		$liste1 = splitCloud($liste_kw, 0, 20, false, true);
		$liste1 = "<ul class='kwrefListFooter'><li>".str_replace("|", "</li><li>|</li><li>", $liste1)."</li></ul>";

		$liste2 = splitCloud($liste_kw, 20, 40, true, true);
		$liste2 = "<ul class='kwrefListFooter'><li>".$liste2."</li></ul>";
	}
	$out = '
	<div>
		<div id="kwreflink_topcontainer_little" class="footer_tag_cloud">
			'.$liste1.'';
	if(isset($liste2) and (mb_strlen($liste2, PROJECT_CHARSET) > 42) and $liste2!='|  |' and $displayMoreDefinition){
		$out.='
            <a href="javascript:void(null);"
               onclick="this.style.display=\'none\';document.getElementById(\'kwreflink_topcontainer_big\').style.display=\'inline-block\';" >
	    	   '.Translate(1432, $l).'
            </a>';
	}
	if ($displayAll or !$displayMoreDefinition) {
		$out.='
			</div>
			<br/>
		</div>';
	}
	else{
		$out.='
			</div>
			<div id="kwreflink_topcontainer_big" style="display:none;" class="footer_tag_cloud">
				'.$liste2.'
			</div>
			<br/>
		</div>';
	}
	return $out;
}
/**
 * function that retrieves Keywords of Keyword Refs, then, sorts list of at most 10 Keywords according to
 * the number of Products associated to a keyword
 * @param $idKWRef string ID of the Element KWRef
 * @param $langue string language used by KWRef
 * @return string list of sorted KW
 */

function getSortedKWList($idKWRef, $langue) {
	$kwIdList = array();
	$kwCountList = array();
	$kwList = array();
	$kw10List = array();
	$listDesc = "";
	$query = "
            SELECT
                DefinitionLight.content AS " . $langue . "Sing,
                MAX(DefinitionLight.id) AS KWID
            FROM  KWRef
            INNER JOIN ScenarioKwRef
                ON ScenarioKwRef.kwRefId = KWRef.ID
            INNER JOIN DefinitionLight
                ON ScenarioKwRef.scenarioId = DefinitionLight.scenarioId
            WHERE KWRef.ID = " . $idKWRef . "
                AND DefinitionLight.language = '" . $langue . "'
                AND DefinitionLight.numberType = 'S'
            GROUP BY DefinitionLight.content";

	$result = mysql_load_balanced_query($query);
	if($result) {
		while($rows = mysql_fetch_assoc($result)){
			array_push($kwIdList, $rows["KWID"]);
		}
	}

	foreach($kwIdList as $kwID) {
        // Attention c'est débile :D
        // Mais je pense que ce n'est plus utilisé...
		$query = "SELECT
                    COUNT(DefinitionLight.id),
                    DefinitionLight.content AS KW
                FROM DefinitionLight
                WHERE DefinitionLight.id = " . $kwID . ";";
		$result = mysql_load_balanced_query($query);
		if($result){
			$rows = mysql_fetch_row($result);
			array_push($kwCountList,$rows[0]);
			array_push($kwList,$rows[1]);
		}
	}
	array_multisort($kwCountList, SORT_DESC, $kwList);

	for($i = 0; $i < 10; $i++){
		if(isset($kwList[$i])){
			array_push($kw10List, $kwList[$i]);
		}
	}

	$listDesc = implode("<br />", $kw10List);

	return $listDesc;
}

?>