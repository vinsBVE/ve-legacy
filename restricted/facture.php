<?php
include(Application::getPathBeginning()."/restricted/restricted_auth.fun.php");
if( !has_right($s,$w,9) ) {
	header("Location: /");
	die("");
}

include(Application::getPathBeginning()."/scripts/Translator.php");
include(Application::getPathBeginning()."/scripts/cookies.fun.php");
include(Application::getPathBeginning()."/scripts/load_balancer.php");
include_once(Application::getPathBeginning()."/private/facture/InvoiceTool.class.php");
include_once(Application::getPathBeginning()."/restricted/commercial.class.php");
include_once(Application::getPathBeginning()."/restricted/lib/LibDate.class.php");
$page_width = 1100;
$page_height = 1384; // FORMAT A4
$siteId = Application::getSiteId();


if( !$NdeFacture ){
	$NdeFacture = "100";
}

$l = Application::getRequestParameterValue('l', Application::getLanguage());

$tabArgs = array($NdeFacture,null);
$invoice_proforma = false;
$facture = 'NdeFacture';
if ($copie === 'proforma' || $copie === 'proforma-essaipayant') {
    $invoice_proforma = true; $facture = 'NumPF';

}

$fact = Application::createObject('InvoiceTool', array($NdeFacture, false, false, $invoice_proforma));

if(is_object($fact) && $fact->get($facture) == $NdeFacture) {
	$euroDollar = $fact->EuroDolar;
	if(($euroDollar == 'USD') || ($euroDollar == '$')) {
		$euroDollar = 'USD';
	}
	else {
		$euroDollar = '&euro;';
	}

	$objCommercial = new commercial("assocom",$fact->AssoCom);
	$invoiceHeader = Translate(930,$l);
	if(preg_match("/Tel. ([^<]+)<br\/>/",$invoiceHeader,$token)){
		$invoiceHeader = str_replace($token[1],$objCommercial->getTelephone(),$invoiceHeader);
	}
	if(preg_match("/Fax. ([^<]+)<br\/>/",$invoiceHeader,$token)){
		$invoiceHeader = str_replace($token[1],$objCommercial->getFax(),$invoiceHeader);
	}
	if(preg_match("/(Email: |Email : )([^<]+)$/",$invoiceHeader,$token)){
		$invoiceHeader = str_replace($token[2],$objCommercial->getTrueEmail(Application::getSiteId()),$invoiceHeader);
	}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
	<title><?php echo Application::getSiteLabel()?></title>
	<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>" />
	<meta http-equiv="imagetoolbar" content="false" />
	<style type='text/css'>
	table{
		font-family:arial;
		font-size:16px;
	}
	</style>
</head>
<body <?php
 if ($copie=='copie') echo 'background="/images_'.Application::getSiteId().'/2ai/copie-'.strtolower($l).'.jpg" ';
 else if ($copie === 'proforma' || $copie === 'proforma-essaipayant') echo 'background="/images_'.Application::getSiteId().'/2ai/proforma.jpg" '; ?> >
<br/><br/>
<table border="0" align="center" style="width: <?=$page_width?>px; height:<?=$page_height?>px; padding: 0 70px 50px; background: url(/images_<?=$siteId?>/2ai/Signature<?=mb_strtoupper($siteId, PROJECT_CHARSET)?>.jpg) no-repeat bottom right;" cellpadding="20">
<tr>
	<td valign="top" width="40%">
	   <img src="http://<?=make_url_site($l, 'img')?>/images_<?=Application::getSiteId()?>/2ai/<?=mb_strtoupper(Application::getSiteId(), PROJECT_CHARSET)?>-270x85.jpg" alt="logo"/>
	   <br/><?=$invoiceHeader?>
	</td>
	<td valign="top" width="60%">
	<table cellpadding="4" border="0" width="99%" style="margin-top:8px;border-collapse:collapse;">
	<tr>
	    <td align="center" width="30%" style="border:1px solid #000000;"><b><?=Translate(8,$l)?></b></td>
	    <?php if ($copie!='proforma') { ?>
	    <td align="center" style="border-top:1px solid #000000;border-right:1px solid #000000;border-bottom:1px solid #000000"><b><?=Translate(931,$l)?></b></td>
	    <?php } ?>
	</tr>
	<tr>
	    <td align="center" style="border-left:1px solid #000000;border-bottom:1px solid #000000;border-right:1px solid #000000">
	    	<?php
	    		//if ($copie!='proforma') echo $fact->dateFormat($fact->DateFacture,$l,$fact->EuroDolar);
	    		//else echo $fact->dateFormat(date("Y-m-d"),$l,$fact->EuroDolar);
	    		if ($copie !== 'proforma' && $copie !== 'proforma-essaipayant') {
                    echo LibDate::simpleTranslatedDate($fact->DateFacture, $fact->language);
                } else {
                    echo LibDate::simpleTranslatedDate(date("Y-m-d"), $fact->language);
                }
	    	?>
	    </td>
	    <?php if ($copie!='proforma') { ?>
	    <td align="center" style="border-bottom:1px solid #000000;border-right:1px solid #000000">
			<?php if ($copie === 'proforma-essaipayant') {
                echo mb_strtoupper(Application::getSiteId(), PROJECT_CHARSET) . ' ' . $fact->RefFiche;
            } else {
                echo mb_strtoupper(Application::getSiteId(), PROJECT_CHARSET) . ' ' . $fact->NdeFacture;
            } ?>
		</td>
		<?php } ?>
	</tr>
	</table>
	<br/>
	<br/>

	<table align="right" width="85%">
		<tr>
		<td>
		<b><big><?=str_replace("&","&amp;",$fact->SociétéFact);?></big></b><br/>
		<i><?=Translate(934,$l)?></i><br/>
		<?php echo $fact->EnvoiFactureNomContact . "<br />";?>
		<?php echo str_replace("\\","",$fact->adressefact1);?><br/>
		<?php
		if($fact->adressefact2){
			echo $fact->adressefact2."<br/>";
		}
		if($fact->adressefact3){
			echo $fact->adressefact3."<br/>";
		}
		?>
		<?=$fact->VILLESFact?><br/>
		<i><?=$fact->PaysLangueTraduit?></i><br/>
		</td>
		</tr>
	</table>

	</td>
</tr>

<tr><td colspan="2" valign="top">

	<?php
		if( $fact->DateRapFacture || $fact->ObjetImpayer ) {
	?>
	<table width="80%" align="center" cellpadding="0">
	<?php
			if( $fact->DateRapFacture ) {
	?>
	<tr><td><i><b><big><big><?=Translate(933,$l)?></big></big></b></i></td></tr>
	<?php
			}
			if( $fact->ObjetImpayer ) {
	?>
	<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;<b><?=$fact->ObjetImpayer?></b></td></tr>
	<?php
			}
	?>
	</table>
	<br/>
	<?php
	 	}
	/////////////////////////// Tableau Central /////////////////////////// ?>
	<table border="0" width="80%" align="center" cellpadding="4" style="border-collapse:collapse;border:1px solid #000000">
		<tr>
		  <td align="right" width="20%" style="border-right:1px solid #000000"><i><?=Translate(111,$l)?></i>&nbsp;</td>
		  <td>&nbsp;<b><?=str_replace("&","&amp;",$fact->NomSocieteAbon);?></b></td>
		  <td></td>
		</tr>
		<tr>
		  <td align="right" width="20%" style="border-bottom:1px solid #000000;border-right:1px solid #000000;"><i><?=Translate(5,$l)?></i>&nbsp;</td>
		  <td style="border-bottom:1px solid #000000">&nbsp;<?=$fact->NomContactAbon ?></td>
		  <td align="right" style="border-bottom:1px solid #000000"><?php
		  if($fact->NumTVA){
		  	echo Translate(935,$l)." ".$fact->NumTVA;
		  }
		  ?></td>
		</tr>

		<?php
		if( $fact->NbProd > 0 ){
		?>
		<tr><td colspan="2" valign="top" style="border-right:1px solid #000000;padding-left:10px;padding-top:4px"><?php
			$txt = Translate(936,$l);
			if($fact->NbProd == 994) {
			     $txt = str_replace("STAND", "VISIBILITY MEMBERSHIP", $txt);
			}
			elseif($fact->NbProd==995){
				$txt = str_replace("STAND","ELITE LOUNGE MEMBERSHIP",$txt);
			}
			elseif($fact->NbProd==998){
				$txt = str_replace("STAND","EXTRA-VISIBILITY MEMBERSHIP",$txt);
			}
			elseif($fact->NbProd==999){
				$txt = str_replace("STAND","STANDARD MEMBERSHIP",$txt);
			}
		    elseif($fact->NbProd==997){
				$txt = str_replace("STAND","CATEGORY LEADER MEMBERSHIP",$txt);
			}
			$txt = str_replace("%%NbProd%%",$fact->NbProd,$txt);
			$txt = str_replace("%%ZoneGeoAbo%%",$fact->ZoneGeoAbo,$txt);
			$txt = str_replace("%%DateDebAbon%%",$fact->dateFormat($fact->DateDebAbon,$l,$fact->EuroDolar),$txt);
			$txt = str_replace("%%DateFinAbon%%",$fact->dateFormat($fact->DateFinAbon,$l,$fact->EuroDolar),$txt);
			$txt = str_replace("%%RemarqueAbo%%",nl2br($fact->RemarqueAbo),$txt);
			echo $txt;
		?></td><td align="right" valign="top" width="180" style="padding-right:20px;padding-top:4px"><b><?=$fact->prixFormat($fact->Prix,$l,$fact->EuroDolar)?>&nbsp;<?=$euroDollar?></b></td></tr>
		<?php
		}
		if( $fact->PackDiscount > 0 ){
		?>
		<tr>
		  <td colspan="2" valign="top" style="border-right:1px solid #000000;padding-left:10px;"><?=$fact->PackDiscount." % ".Translate(1867,$l)?></td>
		  <td align="right" valign="top" width="180" style="padding-right:20px;"><?=$fact->prixFormat(-$fact->Prix*$fact->PackDiscount/100,$l,$fact->EuroDolar)?>&nbsp;<?=$euroDollar?></td>
		</tr>
		<?php
		}
		if( $fact->FixedDiscount > 0 ){
		?>
		<tr>
		  <td colspan="2" valign="top" style="border-right:1px solid #000000;padding-left:10px;"><?=$fact->FixedDiscount." % ".$fact->CauseRemiseAbo." "?></td>
		  <td align="right" valign="top" width="180" style="padding-right:20px;"><?=$fact->prixFormat(-$fact->Prix*$fact->FixedDiscount/100,$l,$fact->EuroDolar)?>&nbsp;<?=$euroDollar?></td>
		</tr>
		<?php
		}
		if( $fact->ExceptionalDiscount > 0 ){
		?>
		<tr>
		  <td colspan="2" valign="top" style="border-right:1px solid #000000;padding-left:10px;"><?=$fact->ExceptionalDiscount." % ".$fact->CauseRemiseExceptionnelle ?></td>
		  <td align="right" valign="top" width="180" style="padding-right:20px;"><?=$fact->prixFormat(-$fact->Prix*$fact->ExceptionalDiscount/100,$l,$fact->EuroDolar)?>&nbsp;<?=$euroDollar?></td>
		</tr>
		<?php
		}
		if( ($fact->NbProd>0) || ($fact->Remise>0)) {
		?>
		<tr><td colspan="2" style="border-right:1px solid #000000;">&nbsp;</td><td></td></tr>
		<?php
		}
		if( $fact->NbAfich ){
		?>
		<tr><td colspan="2" valign="top" style="border-right:1px solid #000000;padding-left:10px;padding-top:4px"><?php

			if( $fact->NbAfich == "Vignette" ) {
				$txt = Translate(946,$l);
			}
			elseif( $fact->NbAfich == "Créa Bannière" ) {
				$txt = Translate(947,$l);
			}
			elseif( $fact->NbAfich == "Bannière annuelle" ) {
				$txt = Translate(2023,$l);
			}
			elseif( $fact->NbAfich == "Evaluation 4 mois" ) {
				$txt = Translate(2022,$l);
			}
			elseif( $fact->NbAfich == "Periode" ) {
				$txt = Translate(2507,$l);
			}
			else{
				$txt = Translate(937,$l);
			}
			$txt = str_replace("%%DateDebAbon%%",LibDate::simpleTranslatedDate($fact->DateDebAbon,$l),$txt);
			$txt = str_replace("%%DateFinAbon%%",LibDate::simpleTranslatedDate($fact->DateFinAbon,$l),$txt);
			$txt = str_replace("%%NbAfich%%",$fact->NbAfich,$txt);
			$txt = str_replace("%%EmplacePub%%",$fact->EmplacePub,$txt);
			$txt = str_replace("%%RubriquePub%%",$fact->RubriquePub,$txt);
			$txt = str_replace("%%RemarquePub%%",$fact->RemarquePub,$txt);
			echo $txt;
		?></td><td align="right" valign="top" width="180" style="padding-right:20px;padding-top:4px"><?=$fact->prixFormat($fact->PrixPub,$l,$fact->EuroDolar)?>&nbsp;<?=$euroDollar?></td></tr>
		<?php
		}
		if( $fact->RemisePub > 0 ){
		?>
		<tr>
		  <td colspan="2" valign="top" style="border-right:1px solid #000000;padding-left:10px;"><?=$fact->CauseRemisePub." ".$fact->RemisePub." %"?></td>
		  <td align="right" valign="top" width="180" style="padding-right:20px;"><?=$fact->prixFormat(-$fact->PrixPub*$fact->RemisePub/100,$l,$fact->EuroDolar)?>&nbsp;<?=$euroDollar?></td></tr>
		<?php
		}
		if($fact->NbAfich || ($fact->RemisePub>0)) {
		?>
		<tr><td colspan="2" style="border-right:1px solid #000000;">&nbsp;</td><td></td></tr>
		<?php
		}
		if( $fact->PreviousInvoiceAmount > 0 ){
		?>
		<tr>
		  <td colspan="2" valign="top" style="border-right:1px solid #000000;padding-left:10px;"><?=Translate(1888,$l)?></td>
		  <td align="right" valign="top" width="180" style="padding-right:20px;"><?=$fact->prixFormat(-$fact->PreviousInvoiceAmount,$l,$fact->EuroDolar)?>&nbsp;<?=$euroDollar?></td>
		</tr>
		<?php
		}
		if( $fact->TexteAutre && $fact->PrixAutre ){
		?>
		<tr>
		  <td colspan="2" valign=top style="border-right:1px solid #000000;padding-left:10px;padding-top:4px"><?=nl2br($fact->TexteAutre)?></td>
		  <td align="right" width="180" style="padding-right:20px;padding-top:4px" valign=top><?=$fact->prixFormat($fact->PrixAutre,$l,$fact->EuroDolar)?>&nbsp;<?=$euroDollar?></td></tr>
		<?php
		}
		if( $fact->TexteAutre && $fact->PrixAutre ) {
		?>
		<tr><td colspan="2" style="border-right:1px solid #000000">&nbsp;</td><td></td></tr>
		<?php
		}
		?>
		<tr><td colspan="2" style="border-right:1px solid #000000">&nbsp;</td><td></td></tr>
		<?php
		if( $fact->STVA=="-1" ) {
		?>
		<tr>
		  <td height="35" colspan="2" align="right" valign="middle" style="border-right:1px solid #000000;padding-right:10px;"><b><?=Translate(938,$l)?></b></td>
		  <td align="right" width="180" valign="middle" style="padding-right:20px;border-top:1px solid #C0C0C0"><b><?php
            $GTotalHT = $fact->getGTotalHt();
			echo $fact->prixFormat($GTotalHT,$l,$fact->EuroDolar)."&nbsp;".$euroDollar;
		?></b></td></tr>
		<?php
		}
		else{
		?>

		<tr>
		  <td height="30" colspan="2" align="right" valign="middle" style="border-right:1px solid #000000;padding-right:10px;"><?=Translate(938,$l)?></td>
		  <td align="right" width="180" valign="middle" style="padding-right:20px"><?php
            $GTotalHT = $fact->getGTotalHt();
			echo $fact->prixFormat($GTotalHT,$l,$fact->EuroDolar)."&nbsp;".$euroDollar;
		?></td></tr>

		<tr>
		  <td height="30" colspan="2" align="right" valign="middle" style="border-right:1px solid #000000;padding-right:10px;"><?=str_replace('§TauxTVA§', $fact->TauxTVA * 100, Translate(2753,$l))?></td>
		  <td align="right" width="180" valign="middle" style="padding-right:20px;"><?php
			$TVA = ($GTotalHT * $fact->TauxTVA);
			echo $fact->prixFormat($TVA,$l,$fact->EuroDolar)."&nbsp;".$euroDollar;
		?></td></tr>

		<tr>
		  <td height="35" colspan="2" align="right" valign="middle" style="border-right:1px solid #000000;padding-right:10px;"><b><?=Translate(940,$l)?></b></td>
		  <td align="right" width="180" valign="middle" style="padding-right:20px;border-top:1px solid #C0C0C0">
		  <b><?=$fact->prixFormat($GTotalHT+$TVA,$l,$fact->EuroDolar)?>&nbsp;<?=($euroDollar)?></b>
		  </td>
	    </tr>
		<?php
		}
		?>
	</table>
	<br/>
	<table width="80%" align="center" border="0" cellpadding="0">
	<tr><td><i><small><?=Translate(941,$l)?></small></i></td></tr>
	<tr><td align="center" style="padding:8px;border:1px solid #000000"><b><?=str_replace('', '&euro;', $fact->ModeDeRegl)?></b></td></tr>
	</table>
	<br/>
	<table width="80%" align="center" border="0" cellpadding="0" cellspacing="0">
	<tr>
	   <td colspan="2"><i><small><?php echo Translate(942,$l);?></small></i></td>
	</tr>
	<tr>
	   <td width="70%" valign="top" style="padding:8px;border-top:1px solid #000000;border-left:1px solid #000000;border-bottom:1px solid #000000">
	       <i>
	       <?php
	       		echo Translate(1274,$l)."<br />";
	       		if($fact->Language == 'Fr'){
	       			echo Translate(1656,$l);
	       		}
	       		else{
	       			echo Translate(943,$l);
	       		}
	       	?>
	       	</font>
	       </i>
	   </td>
	   <td width="30%" valign="top" align="center" style="padding:8px;padding-right:0;border-top:1px solid #000000;border-right:1px solid #000000;border-bottom:1px solid #000000"><?php
		if( $l=="En" ) {
		?>
		<i><?=Translate(944,$l)?></i>
		<?php
		}
		else{
			echo "&nbsp;";
		}
		?></td></tr>
	</table>
	<br/>
	<div align="center" style="color:red;">
	<b>
	<?php
        if ($copie !== 'proforma') {
            if ($copie === 'proforma-essaipayant') {
                if ($fact->isChina) {
                    echo '<img src="https://' . make_url_site($l, 'img') . '/images_' . Application::getSiteId() . '/2ai/Translate_1321_CN.gif"/> '
                            . mb_strtoupper(Application::getSiteId(), PROJECT_CHARSET) . '-' . $fact->RefFiche;
                } else {
                    if (TRUE === $fact->getEuropeanCountry()) {
                        echo Translate(1892,$l);
                    }

                    echo str_replace('%%RefFiche%%', $fact->RefFiche, Translate(2729,$l));
                }
            } else {
                if ($fact->isChina) {
                    echo '<img src="https://' . make_url_site($l, 'img') . '/images_' . Application::getSiteId() . '/2ai/Translate_1321_CN.gif"/> '
                            . mb_strtoupper(Application::getSiteId(), PROJECT_CHARSET) . '-' . $fact->NdeFacture;
                } else {
                    if (TRUE === $fact->getEuropeanCountry()) {
                        echo Translate(1892,$l);
                    }

                    echo str_replace('%%NumDeFacture%%', $fact->NdeFacture, Translate(1321,$l));
                }
            }
        }
	?>
	</b></div>
</td></tr>
<tr>
    <td colspan="2" align="center" valign="bottom" style="padding:0px;">
        <small><?php echo Translate(1273,$l);?></small><br /><br />
        <img src="http://www.directindustry.com/images_<?=Application::getSiteId()?>/2ai/LOGOS-Factures.gif" alt="logo"/>
        <br />
        <small><small><?=str_replace("","&euro;",Translate(945,$l))?></small></small>
    </td>
</tr>
</table>
</body>
</html>
<?php
}
else {
	header('Status: HTTP/1.1 400 Bad Request', true, 400); die();
}
?>
