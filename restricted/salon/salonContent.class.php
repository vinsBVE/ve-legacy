<?php

class SalonContent
{

	public function getPDFContent($RefFicheList)
	{
		//error_reporting(0);
		if(empty($RefFicheList))
		exit;

		require_once(Application::getPathBeginning()."/restricted/restricted_auth.fun.php");

		// Create RefFiche string
		$refFiches = explode("|", $RefFicheList);

		$content = '
		<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
		"http://www.w3.org/TR/html4/loose.dtd">
		<html>
		<head>
		<meta http-equiv="Content-Type" content="text/html; charset=' . PROJECT_CHARSET . '">
		<title>Document sans nom</title>
		<style type="text/css">
		<!--
		.Style1 {
			color: #FFFFFF;
			font-weight: bold;
		}
		.Style3 {font-size: 14px}
		.Style5 {color: #FFFFFF}
		.Style10 {font-size: 12px; color: #FFFFFF; }
		.Style11 {font-size: 12px; font-weight: bold; color: #FFFFFF; }
		.Style12 {color: #3333FF}
		.Style13 {color: #CC3300}
		.Style15 {color: #CC3300; font-weight: bold; }
		.Style17 {color: #FFFFFF; font-size: 10px; }
		.Style18 {font-size: 10px}
		.Style20 {font-size: 10px; font-weight: bold; }
		.Style22 {font-size: 10px; color: #FF0000; }
		.Style25 {
			font-size: 14px;
			font-weight: bold;
			font-style: italic;
			color: #FFFFFF;
		}
		.Style26 {font-size: 10px; font-weight: bold; color: #FFFFFF; }
		.Style29 {
			font-style: italic;
			color: #FFFFFF;
			font-size: 10px;
		}
		-->
		</style>
		</head>

		<body>';


		// For each RefFiche, generate the pdf
		foreach($refFiches as $refFiche)
		{
			unset($AnnonceursResult);
			unset($actionco_result);


		 $db   = Application::getSiteLabel().'Donnees';


		 $query = 'SELECT a.*,b.*,
				 DATE_FORMAT(DateCostumerNeeds_CommercialRemark, "%d-%m-%Y") AS DateCostumerNeeds,
				 DATE_FORMAT(DateCompetitors_CommercialRemark, "%d-%m-%Y") AS DateCompetitors,
				 DATE_FORMAT(DateWebPresence_CommercialRemark, "%d-%m-%Y") AS DateWebPresence,
				 DATE_FORMAT(DateContentInstructions_CommercialRemark, "%d-%m-%Y") AS DateContentInstructions,
				 DATE_FORMAT(DateRemarqueCom_Annonceurs, "%d-%m-%Y") AS DateRemarqueCom,
				 DATE_FORMAT(DerniereMAJContenu, "%d-%m-%Y") AS Formatted_DerniereMAJContenu,
				 DATE_FORMAT(DateVisite, "%d-%m-%Y") AS Formatted_DateVisite
				 from '.$db.'.Annonceurs a
				 LEFT OUTER JOIN '.$db.'.CommercialRemark b
				 On b.`#RefFiche_CommercialRemark` = a.RefFiche
				 WHERE a.RefFiche = ' . $refFiche;

		 $AnnonceursResult = mysql_load_balanced_query($query);

	 	if(!$AnnonceursResult){
	 		die(mysql_error().$query);
	 	}
	 	// Part 7
	 	// Action Co

	 	$sql1 = 'SELECT a.*,
				DATE_FORMAT(a.DateActionCo, "%d-%m-%Y")  as formated_DateActionCo ,
				DATE_FORMAT(a.heureActionCo, "%H:%i:%S") as formated_heureActionCo
				FROM '.$db.'.`Action co` a
				WHERE a.RefFiche = '.$refFiche.'
				order by a.DateActionCo desc LIMIT 4';


	 	// echo "sql1:".$sql1;
	 	$actionco_result = mysql_load_balanced_query($sql1);
	 	if(!$actionco_result){
	 		die(mysql_error().$sql1);
	 	}

	 	while($row = mysql_fetch_array($AnnonceursResult))
	 	{
	 		// For Header

	 		// For Language Checkboxes
	 		$SiteWebEn = ($row['SiteWebEn'] == '-1')?'checked':'';
	 		$SiteWebDe = ($row['SiteWebDe'] == '-1')?'checked':'';
	 		$SiteWebFr = ($row['SiteWebFr'] == '-1')?'checked':'';
	 		$SiteWebEs = ($row['SiteWebEs'] == '-1')?'checked':'';
	 		$SiteWebIt = ($row['SiteWebIt'] == '-1')?'checked':'';

	 		// For On/Off Checkbox
	 		$PublicationWeb = ($row['PublicationWeb'] == '-1')?'checked':'';



	 		$sales 	= ($row['SalesNeed_CommercialRemark'] == '-1')?'checked':'';
	 		$brand 	= ($row['BrandNeed_CommercialRemark'] == '-1')?'checked':'';
	 		$web	    = ($row['WebNeed_CommercialRemark'] == '-1')?'checked':'';

	 		$fontion4 	= ($row['ContactActif4'] == '-1')?'checked':'';
	 		$fontion5 	= ($row['ContactActif5'] == '-1')?'checked':'';
	 		$fontion6	= ($row['ContactActif6]'] == '-1')?'checked':'';

	 		$NomSociete  = $row['NomSociete']?$row['NomSociete']:'';
	 		$SiteWeb 	= $row['SiteWeb']?$row['SiteWeb']:'';

	 		// For Part 1
	 		$FabriRevend = $row['FabriRevend']?$row['FabriRevend']:'';
	 		$ApGroupe 	= $row['ApGroupe']?$row['ApGroupe']:'';
	 		$division = $row['division']?$row['division']:'';
	 		$CptGroup  = $row['CptGroup']?$row['CptGroup']:'';
	 		$CptDivision = $row['CptDivision']?$row['CptDivision']:'';

	 		$MrMme4 = $row['MrMme4']?$row['MrMme4']:'';
	 		$Prenom4 = $row['Prenom4']?$row['Prenom4']:'';
	 		$Nom4 = $row['Nom4']?$row['Nom4']:'';
	 		$Fontion4 = $row['Fontion4']?$row['Fontion4']:'';
	 		$Email = $row['Email']?$row['Email']:'';
	 		$Telephone4 = $row['Telephone4']?$row['Telephone4']:'';
	 		$TelPortable = $row['TelPortable']?$row['TelPortable']:'';

	 		$MrMme5 = $row['MrMme5']?$row['MrMme5']:'';
	 		$Prenom5 = $row['Prenom5']?$row['Prenom5']:'';
	 		$Nom5 = $row['Nom4']?$row['Nom5']:'';
	 		$Fontion5 = $row['Fontion5']?$row['Fontion5']:'';
	 		$Email5 = $row['Email5']?$row['Email5']:'';
	 		$Telephone5 = $row['Telephone5']?$row['Telephone5']:'';
	 		$TelPortable5 = $row['TelPortable5']?$row['TelPortable5']:'';

	 		$MrMme6 = $row['MrMme6']?$row['MrMme6']:'';
	 		$Prenom6 = $row['Prenom6']?$row['Prenom6']:'';
	 		$Nom6 = $row['Nom4']?$row['Nom6']:'';
	 		$Fontion6 = $row['Fontion6']?$row['Fontion6']:'';
	 		$Email6 = $row['Email6']?$row['Email6']:'';
	 		$Telephone6 = $row['Telephone6']?$row['Telephone6']:'';
	 		$TelPortable6 = $row['TelPortable6']?$row['TelPortable6']:'';

	 		$adresse1 = $row['adresse1']?$row['adresse1']:'';
	 		$adresse2 = $row['adresse2']?$row['adresse2']:'';
	 		$adresse3 = $row['adresse3']?$row['adresse3']:'';

	 		$CP = $row['CP']?$row['CP']:'';
	 		$Ville = $row['Ville']?$row['Ville']:'';

	 		$RefPaysMM = $row['RefPaysMM']?$row['RefPaysMM']:'';
	 		$Language = $row['Language']?$row['Language']:'';
	 		$AssoComFr = $row['AssoComFr']?$row['AssoComFr']:'';

	 		$CatDef =  $row['CatDef']?$row['CatDef']:'';
	 		$SubCatDef =  $row['SubCatDef']?$row['SubCatDef']:'';


	 		// For Part 2
	 		$ContactPrincipalReroutMrMme =  $row['ContactPrincipalReroutMrMme']?$row['ContactPrincipalReroutMrMme']:'';
	 		$ContactPrincipalReroutPrenom = $row['ContactPrincipalReroutPrenom']?$row['ContactPrincipalReroutPrenom']:'';
	 		$ContactPrincipalReroutNom = $row['ContactPrincipalReroutNom']?$row['ContactPrincipalReroutNom']:'';
	 		$ContactPrincipalReroutEmail = $row['ContactPrincipalReroutEmail']?$row['ContactPrincipalReroutEmail']:'';

	 		$ContactPresseMrMme = $row['ContactPresseMrMme']?$row['ContactPresseMrMme']:'';
	 		$ContactPressePrenom = $row['ContactPressePrenom']?$row['ContactPressePrenom']:'';
	 		$ContactPresseNom = $row['ContactPresseNom']?$row['ContactPresseNom']:'';

	 		$ContactPresseEmail =$row['ContactPresseEmail']?$row['ContactPresseEmail']:'';
	 		$ContactPresseTelephone = $row['ContactPresseTelephone']?$row['ContactPresseTelephone']:'';

	 		$ContactTechniqueMrMme = $row['ContactTechniqueMrMme']?$row['ContactTechniqueMrMme']:'';
	 		$ContactTechniquePrenom = $row['ContactTechniquePrenom']?$row['ContactTechniquePrenom']:'';
	 		$ContactTechniqueNom = $row['ContactTechniqueNom']?$row['ContactTechniqueNom']:'';

	 		// Part 3
	 		$StatuCom = $row['StatuCom']?$row['StatuCom']:'';
	 		$resubscribeFailureReason =  $row['resubscribeFailureReason']?$row['resubscribeFailureReason']:'';
	 		$SocPrioritair =  $row['SocPrioritair']?$row['SocPrioritair']:'';
	 		$ListeZoneGeo =  $row['ListeZoneGeo']?$row['ListeZoneGeo']:'';
	 		if (mb_strlen($ListeZoneGeo, PROJECT_CHARSET) > 25) {
	 			$ListeZoneGeo = mb_substr($ListeZoneGeo, 0, 25, PROJECT_CHARSET) . "...";
	 		}

	 		// Part 4
	 		$MAJ2010 = $row['MAJ2010']?$row['MAJ2010']:'';
	 		$StatuTech = $row['StatuTech']?$row['StatuTech']:'';
	 		$AssoTech = $row['AssoTech']?$row['AssoTech']:'';
	 		$NbDeProd = $row['NbDeProd']?$row['NbDeProd']:'';
	 		$DerniereMAJContenu = $row['Formatted_DerniereMAJContenu']?$row['Formatted_DerniereMAJContenu']:'';
	 		$DerniereMAJContenu = str_replace('-', '/', $DerniereMAJContenu);

	 		$NbDeIDP = $row['NbDeIDP']?$row['NbDeIDP']:'';
	 		$NbDePresse = $row['NbDePresse']?$row['NbDePresse']:'';
	 		$NbDeIDPTxt = $row['NbDeIDPTxt']?$row['NbDeIDPTxt']:'';
	 		$NbDeSalon = $row['NbDeSalon']?$row['NbDeSalon']:'';
	 		$NbDePDF = $row['NbDePDF']?$row['NbDePDF']:'';
	 		$NbGrandePhoto = $row['NbGrandePhoto']?$row['NbGrandePhoto']:'';
	 		$NbDeVideo = $row['NbDeVideo']?$row['NbDeVideo']:'';


	 		$NbDeRerout = $row['NbDeRerout']?$row['NbDeRerout']:'';

	 		// Part 5
	 		$DateVisite = $row['Formatted_DateVisite']?$row['Formatted_DateVisite']:'';
	 		$DateVisite = str_replace('-', '/', $DateVisite);
	 		$NbVisibiliteGlobale = $row['NbVisibiliteGlobale']?$row['NbVisibiliteGlobale']:'';
	 		$NbDeWeb = $row['NbDeWeb']?$row['NbDeWeb']:'';
	 		$NbDeDemande = $row['NbDeDemande']?$row['NbDeDemande']:'';
	 		$NbVisiteurIdentifStand = $row['NbVisiteurIdentifStand']?$row['NbVisiteurIdentifStand']:'';
	 		$NbVisiteurIdentifClickThrough = $row['NbVisiteurIdentifClickThrough']?$row['NbVisiteurIdentifClickThrough']:'';
	 		$NbVisiteurIdentifDemandes = $row['NbVisiteurIdentifDemandes']?$row['NbVisiteurIdentifDemandes']:'';

	 		// Part 6
	 		$CostumerNeeds_CommercialRemark = '';
	 		$CostumerNeeds_CommercialRemark    = mb_substr($CostumerNeeds_CommercialRemark, 0, 400, PROJECT_CHARSET);
	 		$BudgetPeriod_CommercialRemark = $row['BudgetPeriod_CommercialRemark']?$row['BudgetPeriod_CommercialRemark']:'';
	 		$BudgetPeriod_CommercialRemark    = mb_substr($BudgetPeriod_CommercialRemark, 0, 140, PROJECT_CHARSET);
	 		$Competitors_CommercialRemark = $row['Competitors_CommercialRemark']?$row['Competitors_CommercialRemark']:'';
	 		$Competitors_CommercialRemark    = mb_substr($Competitors_CommercialRemark, 0, 140, PROJECT_CHARSET);
	 		$WebPresence_CommercialRemark = $row['WebPresence_CommercialRemark']?$row['WebPresence_CommercialRemark']:'';
	 		$WebPresence_CommercialRemark    = mb_substr($WebPresence_CommercialRemark, 0, 140, PROJECT_CHARSET);
	 		$DateCostumerNeeds_CommercialRemark  = $row['DateCostumerNeeds']?$row['DateCostumerNeeds']:'';
	 		$DateCostumerNeeds_CommercialRemark = str_replace('-', '/', $DateCostumerNeeds_CommercialRemark);
	 		$DateBudgetPeriod_CommercialRemark    = $row['DateBudgetPeriod']?$row['DateBudgetPeriod']:'';
	 		$DateBudgetPeriod_CommercialRemark = str_replace('-', '/', $DateBudgetPeriod_CommercialRemark);
	 		$DateCompetitors_CommercialRemark   = $row['DateCompetitors']?$row['DateCompetitors']:'';
	 		$DateCompetitors_CommercialRemark = str_replace('-', '/', $DateCompetitors_CommercialRemark);
	 		$DateWebPresence_CommercialRemark = $row['DateWebPresence']?$row['DateWebPresence']:'';
	 		$DateWebPresence_CommercialRemark = str_replace('-', '/', $DateWebPresence_CommercialRemark);
	 		$ContentInstructions_CommercialRemark = $row['ContentInstructions_CommercialRemark']?$row['ContentInstructions_CommercialRemark']:'';
	 		$ContentInstructions_CommercialRemark    = mb_substr($ContentInstructions_CommercialRemark, 0, 160, PROJECT_CHARSET);
	 		$DateContentInstructions_CommercialRemark = $row['DateContentInstructions_CommercialRemark']?$row['DateContentInstructions_CommercialRemark']:'';
	 		$DateContentInstructions_CommercialRemark = str_replace('-', '/', $DateContentInstructions_CommercialRemark);
	 		$RemarqueCom = $row['RemarqueCom']?$row['RemarqueCom']:'';
	 		$RemarqueCom    = mb_substr($RemarqueCom, 0, 300, PROJECT_CHARSET);
	 		$DateRemarqueCom_Annonceurs = $row['DateRemarqueCom']?$row['DateRemarqueCom']:'';
	 		$DateRemarqueCom_Annonceurs = str_replace('-', '/', $DateRemarqueCom_Annonceurs);
	 		//
	 		$RefFiche = $row['RefFiche']?$row['RefFiche']:'';
	 		$PWD = $row['PWD']?$row['PWD']:'';
	 	}

	 	// SELECT FROM SOCIETE from DI database


	 	$query4 = " SELECT a.*, b.C_Fr from Societe a, common.Country b

	 WHERE a.ID = $refFiche
	 AND b.ID = $RefPaysMM";

	 	unset($SocieteResult);
	 	$SocieteResult = mysql_load_balanced_query($query4);

	 	// echo "query4:".$query4;
	 	if(!$SocieteResult){
	 		die(mysql_error().$query4);
	 	}

	 	while($row = mysql_fetch_array($SocieteResult))
	 	{
	 		$C_Fr = $row['C_Fr']?$row['C_Fr']:'';
	 	}

	 	$content .='
	<table width="100%"  border="0" cellspacing="2" cellpadding="0">
	  <tr>
	    <td width="50%" valign="top"><strong>'.$NomSociete.'</strong></td>
	    <td width="50%" valign="top"><div align="right"><strong>'.$SiteWeb.'</strong></div></td>
	  </tr>
	</table>
	<table width="100%"  border="0" cellspacing="2" cellpadding="0">
	  <tr>
	    <td width="45%" rowspan="4" valign="top" bgcolor="#CCCCCC"><table width="100%"  border="0" cellspacing="2" cellpadding="0">
	      <tr>
	        <td width="5%">&nbsp;</td>
	        <td width="12%"><div align="right"><strong>
	              <input name="A-SiteWebEn" type="checkbox" id="A-SiteWebEn" value="A-SiteWebEn" '.$SiteWebEn.'>
	          EN</strong></div></td>
	        <td width="12%"><div align="right"><strong>
	              <input name="A-SiteWebDe" type="checkbox" id="A-SiteWebDe" value="A-SiteWebDe"  '.$SiteWebDe.'>
	          DE</strong></div></td>
	        <td width="12%"><div align="right"><strong>
	              <input name="A-SiteWebFr" type="checkbox" id="A-SiteWebFr" value="A-SiteWebFr"  '.$SiteWebFr.'>
	          FR</strong></div></td>
	        <td width="12%"><div align="right"><strong>
	              <input name="A-SiteWebEs" type="checkbox" id="A-SiteWebEs" value="A-SiteWebEs"  '.$SiteWebEs.'>
	          ES</strong></div></td>
	        <td width="12%"><div align="right"><strong>
	              <input name="A-SiteWebIt" type="checkbox" id="A-SiteWebIt" value="A-SiteWebIt"  '.$SiteWebIt.'>
	          IT</strong></div></td>
	      </tr>
	      <tr>
	        <td width="23%"><div align="right" class="Style5">Type</div></td>
	        <td colspan="5">'.$FabriRevend.'</td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">Marques</div></td>
	        <td colspan="5">'.$Marques.'</td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">Groupe</div></td>
	        <td colspan="5">
	          <table width="100%"  border="0" cellspacing="0" cellpadding="0">
	            <tr>
	              <td width="75%">'.$ApGroupe.'</td>
	              <td width="25%" bgcolor="#C3C3C3"><div align="right">'.$CptGroup.'</div></td>
	            </tr>
	          </table></td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">Division</div></td>
	        <td colspan="5">
	          <table width="100%"  border="0" cellspacing="0" cellpadding="0">
	            <tr>
	              <td width="75%">'.$division.'</td>
	              <td width="25%" bgcolor="#C3C3C3"><div align="right">'.$CptDivision.'</div></td>
	            </tr>
	          </table></td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">NOM</div></td>
	        <td colspan="5"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
	          <tr>
	            <td>'.$MrMme4.'</td>
	            <td>'.$Prenom4.'</td>
	            <td><strong>'.$Nom4.'</strong></td>
	          </tr>
	        </table></td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">
	          <input name="A-ContactActif4" type="checkbox" id="A-ContactActif4" value="A-ContactActif4" '.$fontion4.'>
	        </div></td>
	        <td colspan="5">'.$Fontion4.'</td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">e-mail</div></td>
	        <td colspan="5"><span class="Style12">'.$Email.'</span></td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">Tel</div></td>
	        <td colspan="5">'.$Telephone4.'</td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">Port</div></td>
	        <td colspan="5">'.$TelPortable.'</td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">NOM</div></td>
	        <td colspan="5"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
	          <tr>
	            <td>'.$MrMme5.'</td>
	            <td>'.$Prenom5.'</td>
	            <td><strong>'.$Nom5.'</strong></td>
	          </tr>
	        </table></td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">
	          <input name="A-ContactActif5" type="checkbox" id="A-ContactActif5" value="A-ContactActif5" '.$fontion5.'>
	        </div></td>
	        <td colspan="5">'.$Fontion5.'</td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">e-mail</div></td>
	        <td colspan="5"><span class="Style12">'.$Email5.'</span></td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">Tel</div></td>
	        <td colspan="5">'.$Telephone5.'</td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">Port</div></td>
	        <td colspan="5">'.$TelPortable5.'</td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">NOM</div></td>
	        <td colspan="5"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
	          <tr>
	            <td>'.$MrMme6.'</td>
	            <td>'.$Prenom6.'</td>
	            <td><strong>'.$Nom6.'</strong></td>
	          </tr>
	        </table></td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">
	          <input name="A-ContactActif6" type="checkbox" id="A-ContactActif6" value="A-ContactActif6" '.$fontion6.'>
	        </div></td>
	        <td colspan="5">'.$Fontion6.'</td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">e-mail</div></td>
	        <td colspan="5"><span class="Style12">'.$Email6.'</span></td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">Tel</div></td>
	        <td colspan="5"><strong>'.$Telephone6.'</strong></td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">Port</div></td>
	        <td colspan="5">'.$TelPortable6.'</td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">Adresse 1 </div></td>
	        <td colspan="5">'.$adresse1.'</td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">Adresse 2 </div></td>
	        <td colspan="5">'.$adresse2.'</td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">Adresse 3 </div></td>
	        <td colspan="5">'.$adresse3.'</td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">CP/Ville</div></td>
	        <td colspan="5"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
	          <tr>
	            <td width="23%">'.$CP.'</td>
	            <td width="14%"><div align="center">/</div></td>
	            <td width="63%">'.$Ville.'</td>
	          </tr>
	        </table></td>
	      </tr>
	      <tr>
	        <td><div align="right"><span class="Style5"></span></div></td>
	        <td colspan="5"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
	          <tr>
	            <td><span class="Style15">'.$C_Fr.'</span></td>
	            <td><span class="Style15">'.$Language.'</span></td>
	            <td><span class="Style13">'.$AssoComFr.'</span></td>
	          </tr>
	        </table></td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">Cat</div></td>
	        <td colspan="5">'.$CatDef.'</td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">SubCat</div></td>
	        <td colspan="5">'.$SubCatDef.'</td>
	      </tr>
	    </table></td>
	    <td width="55%" valign="top" bgcolor="#CCCCCC"><table width="100%"  border="0" cellspacing="2" cellpadding="0">
	      <tr>
	        <td width="14%" height="38"><div align="right" class="Style5">REROUT</div></td>
	        <td width="28%"><p>'.$ContactPrincipalReroutMrMme.'</p>
	          </td>
	        <td width="28%">'.$ContactPrincipalReroutPrenom.'</td>
	        <td width="30%">'.$ContactPrincipalReroutNom.'</td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">e-mail</div></td>
	        <td colspan="3"><span class="Style12">'.$ContactPrincipalReroutEmail.'</span></td>
	        </tr>
	      <tr>
	        <td><div align="right" class="Style5">PRESS</div></td>
	        <td>'.$ContactPresseMrMme.'</td>
	        <td>'.$ContactPressePrenom.'</td>
	        <td>'.$ContactPresseNom.'</td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">e-mail</div></td>
	        <td colspan="3"><span class="Style12">'.$ContactPresseEmail.'</span></td>
	        </tr>
	      <tr>
	        <td><div align="right" class="Style5">Tel</div></td>
	        <td colspan="3">'.$ContactPresseTelephone.'</td>
	        </tr>
	      <tr>
	        <td><div align="right" class="Style5">TECH</div></td>
	        <td><p>'.$ContactTechniqueMrMme.'</p>
	          </td>
	        <td>'.$ContactTechniquePrenom.'</td>
	        <td>'.$ContactTechniqueNom.'</td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style5">e-mail</div></td>
	        <td colspan="3"><span class="Style12">'.$ContactTechniqueEmail.'</span></td>
	        </tr>
	    </table></td>
	  </tr>
	  <tr>
	    <td height="120" valign="top" bgcolor="#CCCCCC"><table width="100%"  border="0" cellspacing="2" cellpadding="0">
	      <tr>
	        <td width="33%" height="44" valign="top" bgcolor="#FFFFFF"><strong>'.$StatuCom.'</strong></td>
	        <td width="17%" valign="top"><div align="right">
	            <span class="Style18">On/Off<span class="Style5">
	            <input name="A-PublicationWeb" type="checkbox" id="A-PublicationWeb" value="A-PublicationWeb" '.$PublicationWeb.'>
	          </span></span><span class="Style5">          </span></div></td>
	        <td width="50%" rowspan="3" valign="top">&nbsp;</td>
	      </tr>
	      <tr>
	        <td height="38" valign="top" bgcolor="#FFFFFF">'.$resubscribeFailureReason.'</td>
	        <td><p class="Style20">'.$SocPrioritaire.'</p>
	          </td>
	      </tr>
	      <tr>
	        <td colspan="2" valign="top" bgcolor="#FFFFFF">'.$ListeZoneGeo.'</td>
	        </tr>
	    </table></td>
	  </tr>
	  <tr>
	    <td height="137" valign="top" bgcolor="#CCCCCC"><table width="100%"  border="0" cellspacing="2" cellpadding="0">
	      <tr>
	        <td width="32%"><span class="Style1">MAJ full :&nbsp;</span><span class="Style17"> '.$MAJ2010.' </span></td>
	        <td width="34%"><span class="Style5">'.$StatuTech.'</span></td>
	        <td width="34%"><span class="Style5">'.$AssoTech.'</span></td>
	      </tr>
	      <tr>
	        <td><div align="right" class="Style1">'.$NbDeProd.'</div></td>
	        <td><div align="center" class="Style5">produits MAJ le</div></td>
	        <td><span class="Style5">'.$DerniereMAJContenu.'</span></td>
	      </tr>
	      <tr>
	        <td valign="top"><table width="100%"  border="0" cellspacing="1" cellpadding="0">
	          <tr bgcolor="#FF9900">
	            <td><div align="right" class="Style10">Liens IDP :&nbsp; </div></td>
	            <td><span class="Style11">'.$NbDeIDP.'</span></td>
	          </tr>
	          <tr bgcolor="#FF9900">
	            <td><div align="right" class="Style10">IDP Txt :&nbsp; </div></td>
	            <td><span class="Style11">'.$NbDeIDPTxt.'</span></td>
	          </tr>
	          <tr bgcolor="#FF9900">
	            <td><div align="right" class="Style10">Catalogues :&nbsp;</div></td>
	            <td><span class="Style11">'.$NbDePDF.'</span></td>
	          </tr>
	          <tr bgcolor="#FF9900">
	            <td><div align="right" class="Style10">Vid&eacute;os :&nbsp;</div></td>
	            <td><span class="Style11">'.$NbDeVideo.'</span></td>
	          </tr>
	        </table></td>
	        <td valign="top"><table width="99%"  border="0" cellspacing="1" cellpadding="0">
	          <tr bgcolor="#FF9900">
	            <td><div align="right" class="Style10">Com Presse :&nbsp;</div></td>
	            <td><span class="Style11">'.$NbDePresse.'</span></td>
	          </tr>
	          <tr bgcolor="#FF9900">
	            <td><div align="right" class="Style10">Salon :&nbsp;</div></td>
	            <td><span class="Style11">'.$NbDeSalon.'</span></td>
	          </tr>
	          <tr bgcolor="#FF9900">
	            <td><div align="right" class="Style10">Gde image :&nbsp;</div></td>
	            <td><span class="Style11">'.$NbGrandePhoto.'</span></td>
	          </tr>
	        </table></td>
	        <td valign="top"><table width="99%"  border="0" cellspacing="1" cellpadding="0">
	          <tr bgcolor="#FF9900">
	            <td><div align="right" class="Style10">Banni&egrave;res :&nbsp;</div></td>
	            <td><span class="Style11">&nbsp;</span></td>
	          </tr>
	          <tr bgcolor="#FF9900">
	            <td><div align="right" class="Style10">Vignettes :&nbsp;</div></td>
	            <td><span class="Style11">&nbsp;</span></td>
	          </tr>
	        </table></td>
	      </tr>
	      <tr>
	        <td height="20" valign="top">&nbsp;</td>
	        <td valign="top"><div align="right" class="Style5">Reroutage:</div></td>
	        <td valign="top"><span class="Style1">'.$NbDeRerout.'</span></td>
	      </tr>
	    </table></td>
	  </tr>
	  <tr>
	    <td height="134" valign="top" bgcolor="#CCCCCC">
	    <table width="100%"  border="0" cellspacing="2" cellpadding="0">
	      <tr>
	        <td width="14%"><span class="Style18"></span></td>
	        <td width="22%"><span class="Style18"></span></td>
	        <td width="5%"><span class="Style18"></span></td>
	        <td colspan="4"><div align="right" class="Style18">'.$DateVisite.'</div></td>
	        </tr>
	      <tr valign="top">
	        <td width="22%"><div align="right"><span class="Style18">Affichages Logo :&nbsp; </span></div></td>
	        <td width="12%"><span class="Style20">'.$NbVisibiliteGlobale.'</span></td>
	        <td><span class="Style18"></span></td>
	        <td width="22%"><span class="Style18"></span></td>
	        <td width="10%"><span class="Style18"></span></td>
	        <td width="8%"><span class="Style18"></span></td>
	        <td width="19%"><span class="Style18"></span></td>
	      </tr>
	      <tr valign="top">
	        <td><div align="right"><span class="Style18">Visites :&nbsp;</span></div></td>
	        <td><span class="Style20">&nbsp;</span></td>
	        <td><span class="Style18">dont</span></td>
	        <td><span class="Style20" style="width:20%;">'.$NbVisiteurIdentifStand.'</span></td>
	        <td><span class="Style18">identifi&eacute;s</span></td>
	        <td><span class="Style18"></span></td>
	        <td><span class="Style18"></span></td>
	      </tr>
	      <tr valign="top">
	        <td><div align="right"><span class="Style18">Clics site Web :&nbsp;</span></div></td>
	        <td><span class="Style20">'.$NbDeWeb.'</span></td>
	        <td><span class="Style18">dont</span></td>
	        <td><span class="Style20" style="width:20%;">'.$NbVisiteurIdentifClickThrough.'</span></td>
	        <td><span class="Style18">identifi&eacute;s</span></td>
	        <td><div align="right"><span class="Style18">DNT :&nbsp; </span></div></td>
	        <td><span class="Style20"></span></td>
	      </tr>
	      <tr valign="top">
	        <td><div align="right"><span class="Style18">Demandes :&nbsp;</span></div></td>
	        <td><span class="Style20">'.$NbDeDemande.'</span></td>
	        <td><span class="Style18">dont</span></td>
	        <td><span class="Style20" style="width:20%;">'.$NbVisiteurIdentifDemandes.'</span></td>
	        <td><span class="Style18">identifi&eacute;s</span></td>
	        <td><div align="right"><span class="Style18">DT :&nbsp; </span></div></td>
	        <td><span class="Style20"></span></td>
	      </tr>
	    </table></td>
	  </tr>
	</table>
	<table width="100%"  border="2" cellpadding="0" cellspacing="0" bordercolor="#999999">
	  <tr bgcolor="#D3D2C2">
	    <td width="14%" valign="top"><span class="Style3">BESOINS CLIENTS</span></td>
	    <td width="15%" valign="top" bgcolor="#E7E7DC"><div align="center">
	        <input name="CR-SalesNeed_CommercialRemark" type="checkbox" id="CR-SalesNeed_CommercialRemark" value="CR-SalesNeed_CommercialRemark" '.$sales.'>
	      Sales    </div></td>
	    <td width="15%" valign="top" bgcolor="#E7E7DC"><div align="center">
	        <input name="CR-BrandNeed_CommercialRemark" type="checkbox" id="CR-BrandNeed_CommercialRemark" value="CR-BrandNeed_CommercialRemark" '.$brand.'>
	      Brand</div></td>
	    <td width="18%" valign="top" bgcolor="#E7E7DC"><div align="center">
	        <input name="CR-WebNeed_CommercialRemark" type="checkbox" id="CR-WebNeed_CommercialRemark" value="CR-WebNeed_CommercialRemark" '.$web.'>
	      Web </div></td>
	    <td width="38%" valign="top" class="Style3"><div align="center">INSTRUCTIONS CONTENU</div></td>
	  </tr>
	  <tr bgcolor="#D3D2C2">
	    <td height="';

	 	// ADD MORE SPACE
	 	if(empty($CostumerNeeds_CommercialRemark))
			$height = '80';
			else
			$height = '40';

			$content .= $height.'" colspan="4" valign="top" bgcolor="#E7E7DC">'.$CostumerNeeds_CommercialRemark.'
	    <table width="100%"  border="0" cellspacing="0" cellpadding="0">
	      <tr>
	        <td width="67%">&nbsp;</td>
	        <td width="33%" bgcolor="#DCDCCD"><div align="right" class="Style18">'.$DateCostumerNeeds_CommercialRemark.'</div></td>
	      </tr>
	    </table>
	    </td>
	    <td valign="top" bgcolor="#E7E7DC">'.$ContentInstructions_CommercialRemark.'<br>
		<table width="100%"  border="0" cellspacing="0" cellpadding="0">
	      <tr>
	        <td width="44%">&nbsp;</td>
	        <td width="56%" bgcolor="#DCDCCD"><div align="right" class="Style18">'.$DateContentInstructions_CommercialRemark.'</div></td>
	      </tr>
	    </table>
		</td>
	  </tr>
	  <tr bgcolor="#D3D2C2" height= "';
			// ADD MORE SPACE
			if(empty($BudgetPeriod_CommercialRemark))
			$height = '60';
			else
			$height = '30';

			$content .= $height.'">
	    <td valign="top"><span class="Style3">PERIODE BUDGET</span></td>
	    <td colspan="3" valign="top" bgcolor="#E7E7DC">'.$BudgetPeriod_CommercialRemark.'
		<table width="100%"  border="0" cellspacing="0" cellpadding="0">
	      <tr>
	        <td width="57%">&nbsp;</td>
	        <td width="43%" bgcolor="#DCDCCD"><div align="right" class="Style18">'.$DateBudgetPeriod_CommercialRemark.'</div></td>
	      </tr>
	    </table>
		</td>
	    <td valign="top" class="Style3">AUTRES REMARQUES</td>
	  </tr>
	  <tr bgcolor="#D3D2C2" height= "';
			// ADD MORE SPACE
			if(empty($Competitors_CommercialRemark))
			$height = '60';
			else
			$height = '30';

			$content .= $height.'">
	    <td valign="top" class="Style3">CONCURRENTS</td>
	    <td colspan="3" valign="top" bgcolor="#E7E7DC">'.$Competitors_CommercialRemark.'
		<table width="100%"  border="0" cellspacing="0" cellpadding="0">
	      <tr>
	        <td width="57%">&nbsp;</td>
	        <td width="43%" bgcolor="#DCDCCD"><div align="right" class="Style18">'.$DateCompetitors_CommercialRemark.'</div></td>
	      </tr>
	    </table>
		</td>
	    <td rowspan="2" valign="top" bgcolor="#E7E7DC">'.$RemarqueCom.'
		<table width="100%"  border="0" cellspacing="0" cellpadding="0">
	      <tr>
	        <td width="44%">&nbsp;</td>
	        <td width="56%" bgcolor="#DCDCCD"><div align="right" class="Style18">'.$DateRemarqueCom_Annonceurs.'</div></td>
	      </tr>
	    </table>
		</td>
	  </tr>
	  <tr bgcolor="#D3D2C2"height= "';
			// ADD MORE SPACE
			if(empty($WebPresence_CommercialRemark))
			$height = '60';
			else
			$height = '30';

			$content .= $height.'">
	    <td valign="top" class="Style3">PRESENCE WEB</td>
	    <td colspan="3" valign="top" bgcolor="#E7E7DC">'.$WebPresence_CommercialRemark.'
		<table width="100%"  border="0" cellspacing="0" cellpadding="0">
	      <tr>
	        <td width="57%">&nbsp;</td>
	        <td width="43%" bgcolor="#DCDCCD"><div align="right" class="Style18">'.$DateWebPresence_CommercialRemark.'</div></td>
	      </tr>
	    </table>
		</td>
	  </tr>
	</table>
	<table width="100%"  border="2" cellpadding="0" cellspacing="0" bordercolor="#E5E5E5">';
			// Action result set
			while($row = mysql_fetch_array($actionco_result))
			{
				// For Header
				$Titre  		= $row['Titre']?$row['Titre']:'';
				//remove HTML tags and truncate comment
				$Comentaires  	= $row['Comentaires']?$row['Comentaires']:'';
				$Comentaires    = strip_tags($Comentaires);
				$Comentaires    = mb_substr($Comentaires, 0, 180, PROJECT_CHARSET);
				$DateActionCo  	= $row['formated_DateActionCo']?$row['formated_DateActionCo']:'';
				$DateActionCo   = str_replace('-', '/', $DateActionCo);
				$IdentifCom  	= $row['IdentifCom']?$row['IdentifCom']:'';
				$heureActionCo  = $row['formated_heureActionCo']?$row['formated_heureActionCo']:'';
				$Mail  			= $row['Mail'] ? mb_substr($row['Mail'], 0, 50, PROJECT_CHARSET) : '';

				$dateCheck = ($row['priority']=='-1')?'checked':'';
				$idenCheck = ($row['Validation']=='-1')?'checked':'';

				$content .= '
	  <tr>
	    <td width="74%" rowspan="3" valign="top" bgcolor="#CCCCCC"><span class="Style1">'.$Titre.'</span><br>
	    '.$Comentaires.'</td>
	    <td height="21" colspan="2" valign="top" bgcolor="#CCCCCC">'.$DateActionCo.'</td>
	    <td width="12%" valign="top" bgcolor="#CCCCCC">'.$IdentifCom.'</td>
	  </tr>
	  <tr>
	    <td width="5%" valign="top" bgcolor="#CCCCCC">
	      <input name="AC-priority" type="checkbox" id="AC-priority" value="AC-priority" '.$dateCheck.' >
	    </td>
	    <td width="9%" valign="top" bgcolor="#CCCCCC">'.$heureActionCo.'</td>
	    <td valign="top" bgcolor="#CCCCCC">
	      <input name="AC-Validation" type="checkbox" id="AC-Validation" value="AC-Validation" '.$idenCheck.'>
	    </td>
	  </tr>
	  <tr>
	    <td colspan="3" valign="top" bgcolor="#CCCCCC">'.$Mail.'</td>
	  </tr>';
			}


			$content .= '</table>

	<table width="100%"  border="0" cellspacing="2" cellpadding="0">
	  <tr>
	    <td><div align="right" class="Style18"><strong>'.$RefFiche.'</strong> /'.$PWD.'</div></td>
	  </tr>
	</table>';

		} // end foreach refFiche


		$content .='</body>
	</html>';


		return $content;
	}// end method



} // end class
