<?php

include_once(Application::getPathBeginning()."/restricted/FicheSociete_DroitDI.php");
include_once(Application::getPathBeginning()."/restricted/FicheSociete.func.php");
include_once(Application::getPathBeginning()."/restricted/SocieteRestricted.class.php");
include_once(Application::getPathBeginning().'/restricted/Items/Visitor/ItemVisitorCollection.class.php');
include_once(Application::getPathBeginning()."/restricted/nifty/divArrondie.class.php");

if( ! function_exists("applique_degrade") ) {

     /**
      * Dit si on doit appliquer le statut de dégradé à une société
      *
      * @param int $statutcom StatutCom de la société
      * @param boolean $interface_di Est-on sur une interface Admin DI ?
      * @param string $droit Droit supplémentaires à appliquer (on, stagiaire, commercial etc...)
      * @return boolean TRUE s'il faut appliquer le statut dégradé, FALSE sinon
      */
	function applique_degrade($statutcom,$interface_di=false,$droit=""){

		$statutcom_abs=abs($statutcom);

		return ( (		$statutcom_abs == 4
					|| 	$statutcom_abs == 5
					|| 	$statutcom_abs == 6
					|| 	$statutcom_abs == 7
					|| 	$statutcom_abs == 8
					|| 	$statutcom_abs == 9
					|| 	$statutcom_abs == 15
					|| 	$statutcom_abs == 16
				 )
				 && !$interface_di
				 && !droit_di($droit)
				 && !droit_stag($droit));

	}
	/**
	 * Retourne un morceau de SQL a mettre dans une clause where pour sélectionner les sociétés
	 * dégradées ou non
	 *
	 * @param Boolean $bool TRUE si on veux les dégradées, FALSE si on veux les non dégradées
	 * @param string $complement Complément de valeur statutCom à vérifier.
	 * @return string Un bout de SQL avec une fonction IN à insérer dans une clause WHERE
	 */
	function sql_degrade($bool,$complement=""){
		if($bool){
			if($complement == ""){
				return " Societe.StatutCom in (4,-4,5,-5,6,-6,7,-7,8,-8,9,-9,15,-15,16,-16) ";
			}
			else{
				return " Societe.StatutCom in (4,-4,5,-5,6,-6,7,-7,8,-8,9,-9,15,-15,16,-16,$complement) ";
			}
		}
		else{
			if($complement == ""){
				return " Societe.StatutCom not in (4,-4,5,-5,6,-6,7,-7,8,-8,9,-9,15,-15,16,-16) ";
			}
			else{
				return " Societe.StatutCom not in (4,-4,5,-5,6,-6,7,-7,8,-8,9,-9,15,-15,16,-16,$complement) ";
			}
		}
	}

	/**
	 * showDownGraded() returns the message to tell the customer he has been downgraded
	 * @param int $companyID
	 * @param string $password
	 * @param string $companyName
	 * @param string $language
	 * @param string $AssoCom, ID (COMMERCIAL name)
	 * @param array $visitors if null => popup
	 * @param int $nbVisitors
	 * @return HTML
	*/
	function showDownGraded($companyID,$password,$companyName,$language,$AssoCom,$visitors=null,$nbVisitors=0){
		global $__GLOB__;
		$divArr = new divArrondie(array('divDownGraded'));
		$__GLOB__->getCSM()->registerHeadComplement('showDownGraded::divArr',$divArr->getHtmlHead());
		$__GLOB__->getCSM()->registerStyle("Degrade.func.php::showDownGraded()",'
			.visitorTable td{
				background-color: #FFFFFF;
				padding: 6px 16px;
				text-align: center;
				font-family: verdana, arial, sans-serif;
				font-size:12px;
			}
			.visitorTable a{
				color: #0000FF;
			}
			.visitorTable a:hover{
				color: #8888FF;
			}
			.downGradedDiv div{
				padding: 8px;
				text-align: center;
			}
		');
		$html = '
			<div class="downGradedDiv" style="padding: 20px 0px; width: 890px; text-align: center; font-family:verdana; font-size:12px;font-family : verdana,Arial;">
		';
		if( is_array($visitors) ){
			$html .= '
				<div style="font-size: 16px; font-weight: bold;">
					'.Translate(1794,$language).'
				</div>
			';
			if( count($visitors) > 0 ){
				$html .= '
					<div style="text-align: justify;">
						'.str_replace("§§nbVisitors§§",$nbVisitors,Translate(1795,$language)).'
					</div>
					<table class="visitorTable" cellspacing="1" style="width: 100%; display: table; color: #000000; margin: 8px auto;border-collapse:separate;border : 1px solid transparent;border-spacing:2px;">
				';
				foreach( $visitors as $visitor ){
					$url = str_replace('http://','',$visitor['WebSite']);
					$html .= '
						<tr>
							<td style="font-weight: bold;">
								'.$visitor['Company'].'
							</td>
							<td>
								'.$visitor['Country'].'
							</td>
							<td>
								<a href="http://'.$url.'" target="_blank">
									'.$url.'
								</a>
							</td>
						</tr>
					';
				}
				$html .= '
						<tr>
							<td colspan="3">
								&nbsp;
							</td>
						</tr>
					</table>
					<div style="width: 100%; text-align: justify; padding: 0; margin-top: 8px;">
						'.str_replace("§§company§§",$companyName,Translate(1796,$language)).'
					</div>
				';
			}
		}
		else{
			$html .= '
				<div style="width: 890px; text-align: center; padding: 0; margin-top: 8px;">
					'.Translate(1797,$language).'
				</div>
			';
		}
		$html .= '
				<div id="divDownGraded" style="background: #FFFFFF; color: #000000; padding: 16px; margin: 16px auto; width: 50%;">
					'.recup_signature($AssoCom).'
				</div>
			</div>
		';
		return $html;
	}

	function old_showDownGraded($s,$w,$l,$params,$ismail){
		global $SITE_ID;
		$html = Translate(1699,$l);
		if( $ismail ){
			$html=str_replace('%%popupcode%%','<a href="https://'.make_url_site($l).'/restricted/FicheSociete.php?s='.$s.'&w='.$w.'">'.Translate(1706,$l).'</a>',$html);
		}
		else{
			$sr = new SocieteRestricted();
			$sr->initFromBD($s);
			$contact = $sr->getContactPrincipalRerouting();
			$contactgender = $contact->getMrMme();
			$contactname = $contact->getPrenom()." ".$contact->getNom();
			if( preg_match("/(Frau|Melle|Mme|Ms|Señora|Sig.ra|Sra|Srta).*/",$contactgender) ){
				$male = '';
				$female = 'checked';
			}
			else{
				$male = 'checked';
				$female = '';
			}
			$html = '
				<center>
					'.str_replace('%%popupcode%%','',$html).'
					<form method="get" action="https://'.make_url_site($l).'/restricted/acknowledge.php">';
			$params = array_merge($params,array('trackSoc'=>$s,'w'=>$w));
			foreach( $params as $name=>$value ){
				$html .= '<input type="hidden" name="'.$name.'" value="'.$value.'">';
			}
			$html .= '
					<table style="margin-bottom:32px;color:#393D63;font-family:verdana,arial;font-weight: bold; background: white; border: 2px solid black; width: 550px;">
					<tr>
						<td colspan="3" style="padding:8px;font-size:14px;">
							'.Translate(1676,$l).'
						</td>
					</tr>
					<tr>
						<td style="padding-bottom:8px;vertical-align:bottom; text-align: center;">
							'.Translate(1677,$l).'
						</td>
						<td style="padding-bottom:4px;text-align:left;">
							<input type="radio" name="contactgender" value="'.Translate(255,$l).'" '.$male.'>
							'.Translate(255,$l).'
							<input type="radio" name="contactgender" value="'.Translate(256,$l).'" '.$female.'>
							'.Translate(256,$l).'
							<br>
							<input type="text" name="contactname" value="'.$contactname.'" style="width:200px;border:1px solid #393D63;color:#393D63;padding:2px;font-weight:bold;margin-top:4px;">
						</td>
						<td style="padding-bottom:2px;vertical-align: bottom;">
							<input type="image" src="https://'.make_url_site($l).'/images_'.$SITE_ID.'/2ai/send-'.$l.'.gif" width="110" height="23"" alt="submit request">
						</td>
					</tr>
				</table>
				</center>
				</form>';
		}
		return $html;
	}
}
?>
