<?php
include_once(Application::getPathBeginning().'/restricted/BackOffice/BPage/BPage.class.php');

/**
1- Gestion des produits
2- Gestion des catalogues
3- Gestion des communiqués
4- Gestion des salons
5- Gestion des demandes
6- Gestion des bannieres
7- Statistiques
*/

function restricted_header($page_id, $droit, $s, $w, $l){ //$TABLE_PUB

	global 	$SITE_ID, $SITE_LABEL, $SITE_NAME, $SITE_FGCOLOR, $w2ai, // ici les variable sures
	 		$vignette_not_w2ai, $NomSociete;							//ici les variables en isset() plus bas

	$statutCom = getIdStatut($s);
	$bloqueAdminPress = 'false';
	$w2ai = makeW2aiSoc($w);	//on forme le mot de passe semi-magique
	$interne = ( $w==$w2ai );	//si le mot de passe fourni est magique: on est en interne (stag, comm ou droit on)

	//initialisations diverses:
	//menu
	$PAGE_ID_TO_DICO = BPage::getItemMenu($TABLE_PUB);

	if(isStatutAbonneBranding($statutCom) && !$interne) $bloqueAdminPress = 'true';
	if(isStatutEssaiDefinitif($statutCom) && !$interne) $bloqueAdminPress = 'true';
	//répertoire images
	$dirImg = 'https://'.make_url_site($l,'IMG').'/images_'.$SITE_ID.'/2ai';


	$html = '
	<table style="width:750px;border:0px" cellspacing="0" cellpadding="15">
	<tr>
		<td style="width:160px;">
			<table cellspacing="0" cellpadding="0" style="border:0px;">
				<tr>
					<td>
						<a href="/" target="_blank">
							<img src="'.$dirImg.'/logo.gif"  style="display:inline;border:0px;" alt="'.$SITE_LABEL.'" />
						</a>
					</td>
				</tr>
				<tr>
					<td>
						'.SeeThisIn($l,$s,$w,$page_id,"1px solid #FFFFFF",$droit,"&amp;TABLE_PUB=".$TABLE_PUB).'
					</td>
				</tr>
			</table>
		</td>
		<td align="center">';
	//cas particuliers index
	if($page_id=="index"){
		$html.= '
		<span style="font-size:30px;font-family:arial,helvetica,sans-serif;color:#FFFFFF;font-weight:bold;">
			'.Translate(866).'
		</span>';
	}
	else{
	//si pas index
	$html.= '
		<!-- menu restricted -->
	';
	//ajouté pour ne pas afficher le menu si l'on est avec le mot de passe classique sur la page des vignettes
	if(isset($vignette_not_w2ai) && !$vignette_not_w2ai){
		$html.= '
			<table style="border:0px;" cellpadding="0" cellspacing="0"">
			<tr>
				<td><img src="'.$dirImg.'/arond-mg.gif" alt=""/></td>
				<td align="center" bgcolor="'.$SITE_FGCOLOR.'" style="width:200px;color:#FFFFFF;size:12px;font-weight:bold;">
				  '.Translate(394,$l).'
				</td>
				<td><img src="'.$dirImg.'arond-md.gif" alt=""/></td>
			</tr>
			</table>
		';
	}
	//on affiche le menu
	else{
		//si pas mot de passe magique
		if (mb_strlen($w, PROJECT_CHARSET) == 8) { // c'est pas la longueur normale du mot de passe alors on est bloqué sur cette page
			$html.= '
			<table style="border:0px" cellpadding="0" cellspacing="0"">
			<tr>
				<td><img src="'.$dirImg.'/arond-mg.gif" alt=""/></td>
				<td style="text-align:center;background-color:'.$SITE_FGCOLOR.';width:200px;font-size:12px;font-color:#FFFFFF;font-weight:bold;">
					'.Translate($PAGE_ID_TO_DICO[$page_id],$l).'
				</td>
				<td><img src="'.$dirImg.'/arond-md.gif" alt="" /></td>
			</tr>
			</table>
			';
		}
		//si mot de passe magique
		else{
			$html.= '
				<table cellpadding="0" cellspacing="1" style="border:0px;font-family:arial;font-size:13px;color:#FFFFFF;">
			';

			$html .= BPage::getHTMLMenu($page_id, $TABLE_PUB);

			$html.= '
					</table>
			';
			}
		}
		$html.= '
			<!-- fin menu restricted -->
		';
	}
	$html.= '
		</td>
		<td width="10">
			<!-- logo societe -->
			<table cellspacing="0" cellpadding="0" style="background-color:#FFFFFF;border:0px;">
				<tr>
					<td><img src="'.$dirImg.'/arond-4.gif" style="width:7px;height:7px" alt="" /></td>
					<td></td>
					<td><img src="'.$dirImg.'/arond-1.gif" style="width:7px;height:7px;" alt="" /></td>
				</tr>
				<tr>
					<td></td>
					<td><table style="border:0px" cellspacing="0" cellpadding="7"><tr><td>
						<a href="javascript:open_societe(\''.$s.'\');">
							<img 	src="https://'.make_url_site($l,'IMG').'/images_'.$SITE_ID.'/logo-p/L'.$s.'.gif"
									style="border:0px"
									alt="'.(isset($NomSociete)?$NomSociete:"").'"/>
						</a></td></tr></table></td>
					<td></td>
				</tr>
				<tr>
					<td><img src="'.$dirImg.'/arond-3.gif" style="width:7px;height:7px;" alt="" /></td>
					<td></td>
					<td><img src="'.$dirImg.'/arond-2.gif" style="width:7px;height:7px;" alt="" /></td>
				</tr>
			</table>
			<!-- fin logo societe -->
		</td>
	</tr>
	</table>


	<script type="text/javascript">
	//<![CDATA[
	function open_societe(s){
		var societe_win = window.open("/?f=1&s="+s+"&l='.$l.'", "societe");
		societe_win.focus();
	}
	function go_to_page(new_page){
        document.location="/restricted/"+new_page+".php?s='.$s.'&w='.(($w=='presslink')?$w2ai:$w).((isset($droit)&&($droit!=""))?'&droit='.$droit:'').'";
	}
	//]]>
	</script>
	';

	//si on est pas sur l'index
	if($page_id!='index') {
		$html.= '
		<br /><br />
		<div style="font-size:16px; font-weight:bold; color:#FFFFFF;">
		'.Translate($PAGE_ID_TO_DICO[$page_id]).'</div>
		<br />
		';
	}

	return $html;
}
