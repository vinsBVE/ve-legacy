<?php
include_once(Application::getPathBeginning()."/scripts/cookies.fun.php");

function SeeThisIn($langue,$s=0,$w=0,$page_id="",$border="1px solid #FFFFFF",$droit=0,$complement=""){
	$html = '';
	$TabTexte = array (
						"En"=> Translate(305,"En"),
						"De"=> Translate(305,"De"),
						"Fr"=> Translate(305,"Fr"),
						"Es"=> Translate(305,"Es"),
						"It"=> Translate(305,"It")
				);
	while( list($la,$texte) = each($TabTexte) ){
		if ($la == $langue){
			$html .= '
						<img src="https://'.make_url_site($langue,"IMG").'/images_'.Application::getSiteId().'/2ai/flag-'.$la.'.gif" style="width:22px;height:14px;vertical-align:middle;border:'.$border.';margin-right: -4px;" alt="" />';
		}
		else{
			if($s && $w){
				$sw = "?s=".$s."&amp;w=".$w;
				if($droit){
					$sw .= "&amp;droit=".$droit;
				}
			}
			else{
				$sw = "";
			}
			$sw .= $complement;
			$sw .="&amp;l=$la";


			$sw = preg_replace ("/^&/", "?", $sw);

			$html .= '
						<a onmouseout="window.status=\'\'" onmousemove="window.status=\''.$texte.'\'" href="https://'.make_url_site($la).'/restricted/'.$page_id.'.php'.$sw.'" >
							<img src="https://'.make_url_site($langue,"IMG").'/images_'.Application::getSiteId().'/2ai/flag-'.$la.'.gif" style="border:0px;vertical-align:middle;width:22px;height:14px;margin-right: -8px;" alt="'.$texte.'" />
						</a>';
		}
		if( $la != "It" ){
			$html .= '&nbsp;&nbsp;';
		}
	}
	return $html;
}

function SeeThisInBO($langue,$s=0,$w=0,$page_id="",$border="1px solid #FFFFFF",$droit=0,$complement=""){
	$html = '';

	$html .= '<ul class="flags">';
	$TabTexte = array (
						"En"=> Translate(305,"En"),
						"De"=> Translate(305,"De"),
						"Fr"=> Translate(305,"Fr"),
						"Es"=> Translate(305,"Es"),
						"It"=> Translate(305,"It")
				);
	while( list($la,$texte) = each($TabTexte) ){
	    $flagImg = LibUrl::getBaseUrl('img',$langue).'/new-graphics/header/' . mb_strtolower($la, PROJECT_CHARSET) . '-flag.gif';
	    $html .= '<li>';
		if ($la == $langue){
			$html .= '
						<img class="' . mb_strtolower($la, PROJECT_CHARSET) . '_flag" src="'.$flagImg.'" width="17" height="17" alt="" />';
		}
		else{
			if($s && $w){
				$sw = "?s=".$s."&amp;w=".$w;
				if($droit){
					$sw .= "&amp;droit=".$droit;
				}
			}
			else{
				$sw = "";
			}
			$sw .= $complement;
			$sw .="&amp;l=$la";


			$sw = preg_replace ("/^&/", "?", $sw);

			$html .= '
						<a onmouseout="window.status=\'\'" onmousemove="window.status=\''.$texte.'\'" href="https://'.make_url_site($la).'/restricted/'.$page_id.'.php'.$sw.'" >
							<img src="'.$flagImg.'" alt="'.$texte.'" width="17" height="17"/>
						</a>';
		}
		$html .= '</li>';
	}
	$html .= '</ul>';
	return $html;
}
/**
 * La même fonction qu'au dessus mais qui retourne le résultat sous la forme d'une string
 * le but étant de pouvoir concatener tranquillement avec d'autres morceaux
 * Cette fonction permet d'obtenir des petits drapeaux pour changer la langue de la page en cours
 * (les images sont brutes non contenues dans un tableau, juste écrite à la suite)
 * Dans le cas ou on ne spécifie que le paramètre $langue, le resultat obtenu est un tableau de drapeau avec les liens associés de chaque langue et exactement le même script/paramêtre
 * @param string $langue la langue courante
 * @param int $s l'id de la société
 * @param string $w le mot de passe de la société
 * @param string $page_id le page_id (mais c'est quoi ce truc ?)
 * @param string $border la bordure du drapeau sélectionné
 * @param int $droit pour gérer les droit
 * @param string $complement morceaux d'url supplémentaires
 * @return string la représentation en xhtml du résultat
 */
function SeeThisInStr($langue,$s=0,$w=0,$page_id="",$border="1px solid #FFFFFF",$droit=0,$complement=""){
	$result="";
	$TabTexte = array ("En"=> Translate(305,"En"),"De"=> Translate(305,"De"),"Fr"=> Translate(305,"Fr"),"Es"=> Translate(305,"Es"),"It"=> Translate(305,"It"));
	while(list($la,$texte)=each($TabTexte)){
		if ($la==$langue){
			$result.="<img src=\"https://".make_url_site($langue, 'img')."/images_".Application::getSiteId()."/2ai/flag-".$la.".gif\" style=\"width:22px;height:14px;vertical-align:middle;border:".$border.";\" alt=\"\" />";
		}
		else{
			if($s==0 && $w==0 && $page_id=="" && $droit==0){
			// dns le cas ou on file que la langue on veut juste changer le $langue dans l'url =>
				$result.="<a onmouseout=\"window.status=''\" onmousemove=\"window.status='".$texte."'\" href=\"https://".make_url_site($la).$_SERVER['REQUEST_URI']."\" ><img src=\"https://".make_url_site($langue,"IMG")."/images_".Application::getSiteId()."/2ai/flag-".$la.".gif\" style=\"border:0px;vertical-align:middle;width:22px;height:14px;\" alt=\"".$texte."\" /></a>";
			}
			else{
				if($s && $w){
					$sw = "?s=".$s."&amp;w=".$w;
					if($droit){
						$sw .= "&amp;droit=".$droit;
					}
				}
				else{
					$sw = "";
				}
				$sw .= $complement;
				$sw .="&amp;l=$la";
				$sw = preg_replace ("/^&/", "?", $sw);
				$result.="<a onmouseout=\"window.status=''\" onmousemove=\"window.status='".$texte."'\" href=\"https://".make_url_site($la)."/restricted/".$page_id.".php".$sw."\" ><img src=\"https://".make_url_site($langue, 'img')."/images_".Application::getSiteId()."/2ai/flag-".$la.".gif\" style=\"border:0px;vertical-align:middle;width:22px;height:14px;\" alt=\"".$texte."\" /></a>";
			}
		}
		if($la!="It"){
			$result.="&nbsp;&nbsp;";
		}
	}
	return $result;
}


/**
 * The new flag images for new design header
 * @param $langue
 * @param $s
 * @param $w
 * @param $page_id
 * @param $border
 * @param $droit
 * @param $complement
 * @return unknown_type
 */

function SeeThisInNewStr($langue,$s=0,$w=0,$page_id="",$border="1px solid #FFFFFF",$droit=0,$complement=""){
	global $SITE_ID;
	$result="";
	$TabTexte = array ("En"=> Translate(305,"En"),"De"=> Translate(305,"De"),"Fr"=> Translate(305,"Fr"),"Es"=> Translate(305,"Es"),"It"=> Translate(305,"It"));
	while(list($la,$texte)=each($TabTexte)){
		if ($la==$langue){
			$result.="<img src=\"https://".make_url_site($langue, 'img')."/images_".$SITE_ID."/layout/flag-" . mb_strtolower($la, PROJECT_CHARSET).".gif\" style=\"width:16px;height:11px;vertical-align:middle;border:".$border.";\" alt=\"\" />";
		}
		else{
			if($s==0 && $w==0 && $page_id=="" && $droit==0){
			// dns le cas ou on file que la langue on veut juste changer le $langue dans l'url =>
				$result.="<a onmouseout=\"window.status=''\" onmousemove=\"window.status='".$texte."'\" href=\"https://".make_url_site($la).$_SERVER['REQUEST_URI']."\" ><img src=\"https://".make_url_site($langue,"IMG")."/images_".$SITE_ID."/layout/flag-" . mb_strtolower($la, PROJECT_CHARSET).".gif\" style=\"border:0px;vertical-align:middle;width:16px;height:11px;\" alt=\"".$texte."\" /></a>";
			}
			else{
				if($s && $w){
					$sw = "?s=".$s."&amp;w=".$w;
					if($droit){
						$sw .= "&amp;droit=".$droit;
					}
				}
				else{
					$sw = "";
				}
				$sw .= $complement;
				$sw .="&amp;l=$la";
				$sw = preg_replace ("/^&/", "?", $sw);
				$result.="<a onmouseout=\"window.status=''\" onmousemove=\"window.status='".$texte."'\" href=\"https://".make_url_site($la)."/restricted/".$page_id.".php".$sw."\" ><img src=\"https://".make_url_site($langue, 'img')."/images_".$SITE_ID."/layout/flag-" . mb_strtolower($la, PROJECT_CHARSET) . ".gif\" style=\"border:0px;vertical-align:middle;width:16px;height:11px;\" alt=\"".$texte."\" /></a>";
			}
		}
		if($la!="It"){
			$result.="&nbsp;&nbsp;";
		}
	}
	return $result;
}
?>
