<?php
include_once("/home/dirind/www/".Application::getSiteName()."/scripts/cookies.fun.php");
include_once("/home/dirind/www/".Application::getSiteName()."/scripts/Translator.php");
include_once("/home/dirind/www/".Application::getSiteName()."/scripts/fonctions_date.php");
include_once("/home/dirind/www/".Application::getSiteName()."/scripts/load_balancer.php");
include_once("/home/dirind/www/".Application::getSiteName()."/private/facture/select_facture.inc.php");
include_once("/home/dirind/www/".Application::getSiteName()."/restricted/generique.inc.php");
include_once("/home/dirind/www/".Application::getSiteName()."/private/facture/InvoiceTool.class.php");
error_reporting(E_ALL^E_NOTICE);
$outilFacture = new InvoiceTool();
ini_set("max_execution_time","0");
// ENREGISTREMENT
if(Application::getRequestParameterValue('act', false) == 'enregistrement'){
	$today=date("Y-m-d");
	$today_full=date("Y-m-d H:i:s");
	$query_update[]="
		Update Facture
		set 	ValidDirCom=".(trim($ValidDirCom) ? '\''.transform_date($ValidDirCom).' 00:00:00\'' : 'NULL').",
				DateFa=".(trim($DateFA) ? '\''.transform_date($DateFA).' 00:00:00\'' : 'NULL').",
				AFacture=".(trim($AFacture) ? '\''.transform_date($AFacture).' 00:00:00\'' : 'NULL').",
				DelaiSupplementaire=".(trim($DelaiSupplementaire) ? $DelaiSupplementaire : 'NULL').",
				Reabon='".$Reabon."',

                CASuppReabo=".(trim($_POST["CASuppReabo"])==""?'NULL':"'".$_POST["CASuppReabo"]."'").",
                NumFactPrecedent=".(trim($_POST["NumFactPrecedent"])==""?'NULL':"'".$_POST["NumFactPrecedent"]."'").",
                CASuppReaboRem=".(trim(stripslashes($_POST["CASuppReaboRem"]))==""?'NULL':"'".addslashes(stripslashes($_POST["CASuppReaboRem"]))."'").",

				AssoCom='".$AssoCom."',
				NonReabo='".$NonReabo."',
				NonReaboAssoCom='".$NonReaboAssoCom."',
				DateNonReabo=".(trim($DateNonReabo) ? '\''.transform_date($DateNonReabo).' 00:00:00\'' : 'NULL').",
				NbProd='".$NbProd."',
				NbProdOffert='".$NbProdOffert."',
				Prix='".$Prix."',
				Remise='".$Remise."',
				ZoneGeoAbo='".$ZoneGeoAbo."',
				DateDebAbon=".(trim($DateDebAbon) ? '\''.transform_date($DateDebAbon).' 00:00:00\'' : 'NULL').",
				DateFinAbon=".(trim($DateFinAbon) ? '\''.transform_date($DateFinAbon).' 00:00:00\'' : 'NULL').",
				RemarqueAbo='".trim(addslashes(stripslashes($RemarqueAbo)))."',
				NbAfich='".$NbAfich."',
				PrixPub='".$PrixPub."',
				RemisePub='".$RemisePub."',
				EmplacePub='".$EmplacePub."',
				RubriquePub='".$RubriquePub."',
				RemarquePub='".trim(addslashes(stripslashes($RemarquePub)))."',
				RemarquesFactu='".trim(addslashes(stripslashes($RemarquesFactu)))."',
				PrixAutre='".$PrixAutre."',
				SociétéFact='".$SociétéFact."',
				PaysFact='".$PaysFact."',
				STVA='".$STVA."',
				NumTVA='".$NumTVA."',
				DateFacture=".(trim($DateFacture) ? '\''.transform_date($DateFacture).' 00:00:00\'' : 'NULL').",
				Language='".$Language."',
				ModeDeRegl='".trim(addslashes(stripslashes($ModeDeRegl)))."',
				DateEnvoiFacture=".(trim($DateEnvoiFacture) ? '\''.transform_date($DateEnvoiFacture).' 00:00:00\'' : 'NULL').",
				DateRapFacture=".(trim($DateRapFacture) ? '\''.transform_date($DateRapFacture).' 00:00:00\'' : 'NULL').",
				DateRapFacture_2=".(trim($DateRapFacture_2) ? '\''.transform_date($DateRapFacture_2).' 00:00:00\'' : 'NULL').",
				DateRapFacture_3=".(trim($DateRapFacture_3) ? '\''.transform_date($DateRapFacture_3).' 00:00:00\'' : 'NULL').",
				DateRapFacture_4=".(trim($DateRapFacture_4) ? '\''.transform_date($DateRapFacture_4).' 00:00:00\'' : 'NULL')."
		where NumPF='".$NumPF."'";
	$Montant = ($Prix * (100 - $Remise) / 100) + ($PrixPub * (100 - $RemisePub) / 100);
	if(!isset($NumEcheance)) $NumEcheance = 1;
	$Montant = floor($Montant / $NumEcheance) + ($Montant % $NumEcheance);
	$query_update[] = 'UPDATE Facture_Multipaiement SET '.
					  'DatePayement = '.(trim($DatePayement) ? '\''.transform_date($DatePayement).' 00:00:00\'' : 'NULL').', '.
					  'DateButoir = '.(trim($DateButoir) ? '\''.transform_date($DateButoir).' 00:00:00\'' : 'NULL').
					  ' WHERE NumPF = '.$NumPF.' AND NumEcheance = 1';
	echo var_export($query_update, true);
	$res_update=mysql_onlast_balanced_query($query_update);

    $queryAnnonceurs = "
            UPDATE " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
            SET StatuCom='".$_POST['StatuCom']."'
            WHERE RefFiche='".$_POST['RefFiche']."' ;
            ";
    $resAnnonceurs=mysql_load_balanced_query($queryAnnonceurs);


	$outilFacture->sendFeedback('Modification de la facture NumPF='.$NumPF.': '.$query_update, 'logDiscret');
	echo mysql_error();
	echo '
    <script type="text/javascript" src="/scripts/cookies.fun.js"></script>
	<script language="Javascript">
        var currentScrollLeft=window.opener.document.documentElement.scrollLeft;
        var currentScrollTop=window.opener.document.documentElement.scrollTop;
        SetCookie ("scrollLeftTop",currentScrollLeft+","+currentScrollTop);
		window.opener.document.location.reload();
		window.close();
	</script>';
}
//FIN ENREGISTREMENT
//AFFICHAGE DU FORMULAIRE
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
<meta http-equiv="Content-Language" content="fr" />
<title>Factures</title>
<script type="text/javascript" language="javascript" src="/scripts/win_utils.js"></script>
<style type="text/css">@import url(/private/css/select_facture.css);</style>
<style type="text/css">@import url(/lib/calendar/skins/aqua/theme.css);</style>
<script type="text/javascript" src="/lib/calendar/calendar.js"></script>
<script type="text/javascript" src="/lib/calendar/lang/calendar-fr.js"></script>
<script type="text/javascript" src="/lib/calendar/calendar-setup.js"></script>
<script type="text/javascript" src="/private/facture/modif_facture.js"></script>
<script type="text/javascript">
//<![CDATA[
function selected(cal, date) {
	cal.sel.value = date;
	if (cal.dateClicked && (cal.sel.id == "sel1" || cal.sel.id == "sel3")){
		cal.callCloseHandler();
	}
}
function closeHandler(cal) {
	// hide the calendar
	cal.hide();
	_dynarch_popupCalendar = null;
}
function showCalendar(id, format, showsTime, showsOtherMonths) {
	var el = document.getElementById(id);
	if (_dynarch_popupCalendar != null) {
		// so we hide it first.
		_dynarch_popupCalendar.hide();
	}
	else {
		var cal = new Calendar(1, null, selected, closeHandler);
		// uncomment the following line to hide the week numbers
		// cal.weekNumbers = false;
		if (typeof showsTime == "string") {
			cal.showsTime = true;
			cal.time24 = (showsTime == "24");
		}
		if (showsOtherMonths) {
			cal.showsOtherMonths = true;
		}
		// remember it in the global var
		_dynarch_popupCalendar = cal;
		// min/max year allowed.
		cal.setRange(2000, <?= date("Y")+5 ?>);
		cal.create();
	}
	// set the specified date format
	_dynarch_popupCalendar.setDateFormat(format);
	// try to parse the text in field
	_dynarch_popupCalendar.parseDate(el.value);
	// inform it what input field we use
	_dynarch_popupCalendar.sel = el;
	// the reference element that we pass to showAtElement is the button that
	// triggers the calendar.  In this example we align the calendar bottom-right
	// to the button.
	_dynarch_popupCalendar.showAtElement(el, "Br");        // show the calendar
	return false;
}
//]]>
</script>
<style type="text/css">
body{
	text-align:center;
	margin:auto;
}
table{
	color:#000088;
	font-family: Verdana;
	font-size:10px;
	border-bottom:1px solid #707B8E;
	border-right:1px solid #707B8E;
	width:460px;
}
td{
	border-top:1px solid #707B8E;
	border-left:1px solid #707B8E;
	height:25px;
	text-align:left;
}
input, textarea, select{
	font-family: Verdana;
	font-size:10px;
}
h4{
	color:#AAAAAA;
}
</style>
</head>
<body id="bodyInterfacePrincipale">
<form method="post" id="modif_facture" name="modif_facture" action="modif_facture.php">
	<h3 style="margin:10px;">Modification d'une facture / proposition commerciale</h3>
<!-- 	<h4>Modifications courantes</h4> -->
<?php
// calcul des valeurs possibles pour le champs NonReabo
$query="SELECT NonReabo FROM Facture GROUP BY NonReabo;";
$result=mysql_load_balanced_query($query);
$choixNonReabo=array();
$choixNonReabo['']='---';
while($result && $row=mysql_fetch_array($result)){
	if(!is_null($row["NonReabo"]) && !empty($row["NonReabo"])){
		$choixNonReabo[$row["NonReabo"]]=$row["NonReabo"];
	}
}
// calcul de la liste des commerciaux
$tabRemplirAssocom = getCommerciaux();
$tabRemplirAssocom = array(''=>'---') + $tabRemplirAssocom;
// calcul des data combo langue
$choixLangue=array(''=>'---','Fr'=>'Fr','De'=>'De','En'=>'En','Es'=>'Es','It'=>'It');
// calcul des choix pour STVA
$choixSTVA=array(''=>'---',-1=>'oui',0=>'non');
// calcul du choix de pays possible
$choixPays=array(''=>'---');
$query_paysmm='SELECT Country.C_Fr FROM common.Country ORDER BY C_Fr';
$res_paysmm=mysql_load_balanced_query($query_paysmm);
while ($res_paysmm && $row_paysmm=mysql_fetch_assoc($res_paysmm)){
	$choixPays[trim($row_paysmm['C_Fr'])]=trim($row_paysmm['C_Fr']);
}
$query = "
			SELECT *
			FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
			INNER JOIN Facture ON Facture.RefFiche = Annonceurs.RefFiche
			INNER JOIN Facture_Multipaiement ON Facture_Multipaiement.NumPF = Facture.NumPF AND Facture_Multipaiement.NumEcheance = 1
			INNER JOIN common.Country ON Annonceurs.RefPaysMM = Country.ID
			WHERE Facture.NumPF='".$NumdePF."'";
$res = mysql_load_balanced_query($query);
if($res){
	$data=mysql_fetch_assoc($res);
	$optionsNbProd=getTabInt(0, 300);
	$optionsNbProd[995]=995;
	$optionsNbProd[997]=997;
	$optionsNbProd[998]=998;
	$optionsNbProd[999]=999;

	echo '	<table cellpadding="2" cellspacing="0" style="background-color:#C0CBDE;">
		<tr title="table Facture, champs RefFiche">
            <td>Réf Fiche : </td>
            <td>'.$data["RefFiche"].'</td>
        </tr>
        <tr title="table Annonceurs, champs NomSociete et Pays (C_Fr de la table country associée)">
            <td>Société abonnée : </td>
            <td>'.$data["NomSociete"].' ('.$data["C_Fr"].')</td>
        </tr>
        <tr title="table Annonceurs, champs AssoComFr">
            <td>AssoComFr </td>
            <td>'.$data['AssoComFr'].'</td>
        </tr>
        <tr title="table Annonceurs, champs StatuCom">
            <td>StatuCom </td>
            <td>'.getComboBox('StatuCom','StatuCom',array('---'=>'---','Abandon'=>'Abandon','Abonné'=>'Abonné','Dégradé'=>'Dégradé','DégradéDéfinitif'=>'DégradéDéfinitif','Essai'=>'Essai','EssaiPayant'=>'EssaiPayant','Retiré'=>'Retiré'),$data['StatuCom']).'</td>
        </tr>
        <tr title="table Facture, champs AssoCom">
            <td>AssoCom </td>
            <td>'.getComboBox('AssoCom','AssoCom', $tabRemplirAssocom, $data['AssoCom']).'</td>
        </tr>
        <tr title="table Facture, champs DateFA">
            <td>FA du : </td>
            <td><input type="text" name="DateFA" id="DateFA" value="'.transform_date($data['DateFA']).'" /></td>
        </tr>
        <tr title="table Facture, champs AFacture">
            <td>A facturer au </td>
            <td><input type="text" name="AFacture" id="AFacture" value="'.transform_date($data['AFacture']).'" /></td>
        </tr>
        <tr title="table Facture, champs DateButoir">
            <td>Echéance Paiement : </td>
            <td><input type="text" name="DateButoir" id="DateButoir" value="'.transform_date($data['DateButoir']).'" /></td>
        </tr>
        <tr title="table Facture, champs DelaiSupplementaire">
            <td>Délai Supplémentaire : </td>
            <td><input type="text" name="DelaiSupplementaire" id="DelaiSupplementaire" value="'.$data['DelaiSupplementaire'].'" /></td>
        </tr>
        <tr title="table Facture, champs NumPF">
            <td>Réf Propal : </td>
            <td>'.$data["NumPF"].'</td>
        </tr>
        <tr title="table Facture, champs Reabon">
            <td>Abo Reabo : </td>
            <td>'.getComboBox('Reabon','Reabon',array('Abo'=>'Abo','Autres'=>'Autres','FA'=>'FA','FA6mois'=>'FA6mois','Réabo'=>'Réabo','0'=>'0','1'=>'1','???'=>'???'),$data["Reabon"]).'</td>
        </tr>

        <tr title="table Facture, champs CASuppReabo">
            <td>CASuppReabo </td>
            <td><input type="text" name="CASuppReabo" value="'.$data['CASuppReabo'].'" /></td>
        </tr>
        <tr title="table Facture, champs NumFactPrecedent">
            <td>NumFactPrecedent </td>
            <td><input type="text" name="NumFactPrecedent" value="'.$data['NumFactPrecedent'].'" /></td>
        </tr>
        <tr title="table Facture, champs CASuppReaboRem">
            <td>CASuppReaboRem</td>
            <td><textarea name="CASuppReaboRem" cols="50" rows="2">'.$data['CASuppReaboRem'].'</textarea></td>
        </tr>




        <tr title="table Facture, champs ZoneGeoAbo">
            <td>Zone geo abo </td>
            <td><input type="text" name="ZoneGeoAbo" value="'.$data['ZoneGeoAbo'].'" /></td>
        </tr>
        <tr title="table Facture, champs NbProd">
            <td>Nombre de produits : </td>
            <td>'.getComboBox('NbProd','NbProd', $optionsNbProd, (int)$data['NbProd']).'</td>
        </tr>
        <tr title="table Facture, champs NbProdOffert">
            <td>Nombre de produits offerts: </td>
            <td>'.getComboBox('NbProdOffert','NbProdOffert', getTabInt(0, 100), (int)$data['NbProdOffert']).'</td>
        </tr>
        <tr title="table Facture, champs DateDebAbon">
            <td>Date Debut</td>
            <td><input type="text" name="DateDebAbon" id="DateDebAbon" value="'.transform_date($data['DateDebAbon']).'"  /></td>
        </tr>
        <tr title="table Facture, champs DateFinAbon">
            <td>Date Fin </td>
            <td><input type="text" name="DateFinAbon" id="DateFinAbon" value="'.transform_date($data['DateFinAbon']).'"  /></td>
        </tr>
        <tr title="table Facture, champs RemarqueAbo">
            <td>Remarque abo</td>
            <td><textarea name="RemarqueAbo" cols="50" rows="2">'.$data['RemarqueAbo'].'</textarea></td>
        </tr>
        <tr title="table Facture, champs Prix">
            <td>Prix : </td>
            <td><input type="text" name="Prix" value="'.$data['Prix'].'" /></td>
        </tr>
        <tr title="table Facture, champs Remise">
            <td>Remise : </td>
            <td><input type="text" name="Remise" value="'.$data['Remise'].'" /></td>
        </tr>
        ';
	$totalAbonnementEtDevise = ($data["Prix"]*(100-$data["Remise"]))/100;
	$totalAbonnementEtDevise += ($data["PrixPub"]*(100-$data["RemisePub"]))/100;
	$totalAbonnementEtDevise += $data["PrixAutre"];
	    echo '
        <tr title="valeur calculée">
            <td>Total abonnement et devise : </td>
            <td>'.$totalAbonnementEtDevise.'&nbsp;'.$data['EuroDolar'].'</td>
        </tr>
        <tr title="table Facture, champs NumPF">
            <td>Réf Propal : </td>
            <td>'.$data["NumPF"].'</td>
        </tr>
        <tr title="table Facture, champs NbAfich">
            <td>Nombre d\'affichages : </td>
            <td><input type="text" name="NbAfich" value="'.$data['NbAfich'].'" /></td>
        </tr>
        <tr title="table Facture, champs RemisePub">
            <td>Remise Pub : </td>
            <td><input type="text" name="RemisePub" value="'.$data['RemisePub'].'" /></td>
        </tr>
        <tr title="table Facture, champs PrixPub">
            <td>Prix Pub : </td>
            <td><input type="text" name="PrixPub" value="'.$data['PrixPub'].'" /></td>
        </tr>
        <tr title="table Facture, champs EmplacePub">
            <td>Pub emplacement </td>
            <td><input type="text" name="EmplacePub" value="'.$data['EmplacePub'].'" /></td>
        </tr>
        <tr title="table Facture, champs RubriquePub">
            <td>Pub rubrique  </td>
            <td><input type="text" name="RubriquePub" value="'.$data['RubriquePub'].'" /></td>
        </tr>
        <tr title="table Facture, champs RemarquesFactu">
            <td>Remarques factu: </td>
            <td><textarea name="RemarquesFactu" cols="50" rows="10">'.$data['RemarquesFactu'].'</textarea></td>
        </tr>
        <tr title="table Facture, champs PrixAutre">
            <td>Prix Autre : </td>
            <td><input type="text" name="PrixAutre" value="'.$data['PrixAutre'].'" /></td>
        </tr>
        ';

	if(isset($data["NdeFacture"]) && !empty($data["NdeFacture"])) {
        echo '
        <tr title="table Facture, champs NdeFacture">
            <td>Numéro de Facture : </td>
            <td>'.$data["NdeFacture"].'&nbsp;</td>
        </tr>';
    }
	echo '
		<tr title="table Facture, champs ValidDirCom">
			<td>Validé par le Dir Com le : </td>
			<td><input type="text" name="ValidDirCom" id="ValidDirCom" value="'.transform_date($data['ValidDirCom']).'"  /></td>
		</tr>
        <tr title="table Facture, champs DateFacture">
            <td>Date Facture : </td>
            <td><input type="text" name="DateFacture" id="DateFacture" value="'.transform_date($data['DateFacture']).'" /></td>
        </tr>
        <tr title="table Facture, champs DateEnvoiFacture">
            <td>Date envoi facture : </td>
            <td><input type="text" name="DateEnvoiFacture" id="DateEnvoiFacture" value="'.transform_date($data['DateEnvoiFacture']).'" /></td>
        </tr>
        <tr title="table Facture, champs DatePayement">
            <td>Soldé au : </td>
            <td><input type="text" name="DatePayement" id="DatePayement" value="'.transform_date($data['DatePayement']).'" /></td>
        </tr>
        <tr title="table Facture, champs ModeDeRegl">
            <td>Réglement : </td>
            <td><textarea name="ModeDeRegl" cols="50" rows="2">'.$data['ModeDeRegl'].'</textarea></td>
        </tr>
        <tr title="table Facture, champs SociétéFact">
            <td>Société à facturer : </td>
            <td><input type="text" name="SociétéFact" size="50" value="'.$data['SociétéFact'].'" /></td>
        </tr>
        <tr title="table Facture, champs PaysFact">
            <td>Pays de facturation : </td>
            <td>'.getComboBox('PaysFact','PaysFact',$choixPays,trim($data["PaysFact"])).'</td>
        </tr>
        <tr title="table Facture, champs STVA">
            <td>Sans TVA : </td>
            <td>'.getComboBox('STVA','STVA', $choixSTVA,(int)$data['STVA']).'</td>
        </tr>
        <tr title="table Facture, champs NumTVA">
            <td>Num de TVA : </td>
            <td><input type="text" name="NumTVA" value="'.$data['NumTVA'].'" /></td>
        </tr>
        <tr title="table Facture, champs Language">
            <td>Langue : </td>
            <td>'.getComboBox('Language','Language',$choixLangue,$data["Language"]).'</td>
        </tr>
        <tr title="table Facture, champs DateRapFacture">
            <td>Date du premier rappel : </td>
            <td><input type="text" name="DateRapFacture" id="DateRapFacture" value="'.transform_date($data['DateRapFacture']).'" /></td>
        </tr>
        <tr title="table Facture, champs DateRapFacture_2">
            <td>Date du second rappel : </td>
            <td><input type="text" name="DateRapFacture_2" id="DateRapFacture_2" value="'.transform_date($data['DateRapFacture_2']).'" /></td>
        </tr>
        <tr title="table Facture, champs DateRapFacture_3">
            <td>Date du troisieme rappel : </td>
            <td><input type="text" name="DateRapFacture_3" id="DateRapFacture_3" value="'.transform_date($data['DateRapFacture_3']).'" /></td>
        </tr>
        <tr title="table Facture, champs DateRapFacture_4">
            <td>Date du quatrieme rappel : </td>
            <td><input type="text" name="DateRapFacture_4" id="DateRapFacture_4" value="'.transform_date($data['DateRapFacture_4']).'" /></td>
        </tr>
        <tr title="table Facture, champs NonReabo">
            <td>Non Réabo : </td>
            <td>'.getComboBox('NonReabo','NonReabo',$choixNonReabo,$data["NonReabo"]).'</td>
        </tr>
        <tr title="table Facture, champs NonReaboAssoCom">
            <td>NonReaboAssoCom</td>
            <td>'.getComboBox('NonReaboAssoCom','NonReaboAssoCom', $tabRemplirAssocom, $data['NonReaboAssoCom']).'</td>
        </tr>
        <tr title="table Facture, champs DateNonReabo">
            <td>DateNonReabo</td>
            <td><input type="text" name="DateNonReabo" id="DateNonReabo" value="'.transform_date($data['DateNonReabo']).'"  /></td>
        </tr>

		<tr title="Enregistre les valeurs des deux tableaux de cette page">
			<td colspan="2" style="text-align:center;"><input type="button" onclick="checkFormatDates();return false;" value="Valider" /></td>
		</tr>
	</table>
<!--
	<br/>
	<h4>Modifications rares</h4>
	<table cellpadding="2" cellspacing="0" style="background-color:#D0DBFE;">
		<tr title="Enregistre les valeurs des deux tableaux de cette page">
			<td colspan="2" style="text-align:center"><input type="button" onclick="document.modif_facture.submit();" value="Valider" /></td>
		</tr>
	</table> -->
';

}
else {
	echo("Err: ".mysql_error());
}
?>
	<input type="hidden" name="NumPF" value="<?php echo $NumdePF;?>" />
    <input type="hidden" name="RefFiche" value="<?php echo($data["RefFiche"]);?>" />
	<input type="hidden" name="act" value="enregistrement" />
</form>
</body>
</html>
