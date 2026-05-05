<?php
/**
 * @addtotheme Facturation Gestion de la facturation
 * <h1>Interface de sélection des factures et propositions commerciales</h1>
 *
 * Nom du script: select_facture.php
 * Appel: http://www.directindustry.com/private/facture/select_facture.php
 *
 * Cette interace est composée de:
 * - un tableau de résultat affichant facture et FA
 * - un tableau qui calcul le montant des factures affichées
 * - une serie de panneau correspondant à différents filtres de requetes
 * .
 *
 * Elle permet de filtrer, de selectionner et d'effectuer différentes opérations sur les FA et les factures.
 *
 * Les FA sont des propositions commerciales (Formulaire d'Abonnement je crois...) et peuvent etre transformées en factures ici.
 * Les factures peuvent etre envoyées par mail (à partir de l'interface) ou par courrier (impression du pdf à partir de l'interface)
 *
 * Pour toutes selection de factures destinées a partir par mail ou par courrier il y a la possibilité de lancer une impression
 * pdf du document par le biais du script voir_facture.pdf (fonction js visualiser_pdf())
 *
 * Deux techniques sont utilisée pour envoyer des mails pour test, çad partant à copiefacture@directindustry.com et eventuellement en
 * BCC au developpeur. il sagit du param envoi_mail = test ou bien de faire comporté "Test" dans le typeFacture,
 * par exemple 'TestFacture'.
 *
 * Il est possible de changer la valeur des filtres utilisés directement dans l'en-tête du premier tableau.
 *
 * <small>
 * <b>Annexes tehcniques: </b> type_recharge possibles:
 * 	- reinitialiserTout
 * 	- propal_rouge_a_valider
 * 	- propal_a_valider
 * 	- identification_non_reabo
 * 	- identification_non_reabo_abonnes
 * 	- FADeffectueux
 * 	- mail
 * 	- poste
 * 	- visualiser
 * 	- relance_niveau_1
 * 	- relance_niveau_2
 * 	- relance_niveau_3
 * 	- relance_niveau_4
 * 	- relance_apres_niveau_4
 * 	- requeteRapide_1
 * .
 * </small>
 *
 */
include_once("/home/dirind/www/".Application::getSiteName()."/scripts/Filtre/GestionFiltre.class.php");
include_once("/home/dirind/www/".Application::getSiteName()."/scripts/cookies.fun.php");
include_once("/home/dirind/www/".Application::getSiteName()."/scripts/Translator.php");
include_once("/home/dirind/www/".Application::getSiteName()."/scripts/load_balancer.php");
include_once("/home/dirind/www/".Application::getSiteName()."/scripts/fonctions_date.php");
include_once("/home/dirind/www/".Application::getSiteName()."/restricted/DivClicDroit.class.php");
include_once("/home/dirind/www/".Application::getSiteName()."/restricted/waitSearch.class.php");
include_once("/home/dirind/www/".Application::getSiteName()."/restricted/nifty/divArrondie.class.php");
include_once("/home/dirind/www/".Application::getSiteName()."/restricted/simuleTitle.class.php");
include_once("/home/dirind/www/".Application::getSiteName()."/restricted/generique.inc.php");
include_once("/home/dirind/www/".Application::getSiteName()."/private/facture/select_facture.const.php");
include_once("/home/dirind/www/".Application::getSiteName()."/private/facture/select_facture.inc.php");
include_once("/home/dirind/www/".Application::getSiteName()."/private/facture/InvoiceTool.class.php");
include_once("/home/dirind/www/".Application::getSiteName()."/private/Facture.class.php");
//ALTER TABLE `Facture` ADD `ConditionReglement1` TINYINT( 1 ) NOT NULL DEFAULT '30', ADD `ConditionReglement2` TINYINT( 1 ) NOT NULL DEFAULT '0';
//initialisations
error_reporting(E_ALL ^ E_NOTICE);
//si un cookie scrollLeftTop existe alors on prépare la modif javascript et on efface le cookie
if(isset($_COOKIE["scrollLeftTop"])) {
    $tabScrollLeftTop = explode(',',$_COOKIE["scrollLeftTop"]);
    $myScrollLeft = $tabScrollLeftTop[0];
    $myScrollTop = $tabScrollLeftTop[1];
    setcookie("scrollLeftTop",false);
}
else {
    $myScrollLeft = 0;
    $myScrollTop = 0;
}
ini_set("max_execution_time","0");
$limit = '';//'LIMIT 100' pour tests
$table_donnees=Application::getSiteLabel()."Donnees";
if(isset($_REQUEST['debut'])){
	$debut = $_REQUEST['debut'];
	$type_recharge = $_REQUEST['type_recharge'];
}
else{
	$debut= 'init';
	$type_recharge = 'reinitialiserTout';
}
$waitSearch = new waitSearch("Chargement en cours... Veuillez patienter");
$waitSearch->styleTop = '70px'; // pour pouvoir cliquer sur "réinitialiser tout"

$divArr = new divArrondie(array('sousDivTransformerFactureEmail',
								'sousDivTransformerFacturePapier',
								'sousDivRelanceFactureApresNiveau4',
								'sousDivTransformerFacture',
								'sousDivImprimeFacture',
								'sousDivRelanceFacture',
								'sousDivRelanceFacture2',
								'sousDivRelanceFacture3',
								'sousDivRelanceFacture4',
								'sousDivIdentNoRea',
								'sousDivDirCom'
								)
						);
$divArr->transparenceGlobale = 90;
$divArr->setDecallage(10);
$divArr->setDegrade('sousDivTransformerFactureEmail', true);
$divArr->setDegrade('sousDivTransformerFacturePapier', true);
$divArr->setDegrade('sousDivRelanceFactureApresNiveau4', true);
$divArr->setDegrade('sousDivTransformerFacture', true);
$divArr->setDegrade('sousDivImprimeFacture', true);
$divArr->setDegrade('sousDivRelanceFacture', true);
$divArr->setDegrade('sousDivRelanceFacture2', true);
$divArr->setDegrade('sousDivRelanceFacture3', true);
$divArr->setDegrade('sousDivRelanceFacture4', true);
$divArr->setDegrade('sousDivIdentNoRea', true);
$divArr->setDegrade('sousDivDirCom', true);

$objSimuleTitle = new simuleTitle("dégradé", '1px solid '.Application::getSiteFgColor(), 500, true);
$objSimuleTitle = new simuleTitle("dégradé", '1px solid '.Application::getSiteFgColor(), 500, true);
$objSimuleTitle = new simuleTitle("dégradé", '1px solid '.Application::getSiteFgColor(), 500, true);
$objSimuleTitle = new simuleTitle("dégradé", '1px solid '.Application::getSiteFgColor(), 500, true);

$objMenuSelec = new DivClicDroit("MenuSelec",200,"#FFFFFF","solid","1","#000000","itemMenu","itemMenuOn");
$objMenuSelec->AddItem("Modifier","menuClicDroit_modifier","idChoixModifier");
$objMenuSelec->AddItem("Access","menuClicDroit_access","idChoixAccess");
$objMenuSelec->AddItem("Selectionner","menuClicDroit_select","idChoixSelect");
$objMenuSelec->AddItem("Déselectionner","menuClicDroit_DeSelect","idChoixDeSelect");

$outilFacture = new InvoiceTool();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>

<head>
    <meta http-equiv="Content-Language" content="fr"/>
    <title>Factures</title>
    <script type="text/javascript" src="/scripts/win_utils.js"></script>
	<script type="text/javascript" src="/restricted/ajax.js"></script>
	<script type="text/javascript" src="/restricted/positionFixed.js"></script>
    <script type="text/javascript" src="select_facture.js"></script>
	<?=$waitSearch->getHtmlHead()?>
	<?=$divArr->getHtmlHead()?>
	<?=$objSimuleTitle->getJavascript()?>
    <link rel="stylesheet" type="text/css" media="all" href="/private/css/select_facture.css" />
	<script type="text/vbscript" src="/restricted/vbs/virtualexpo.vbs.php"></script>
</head>

<body id="bodyInterfacePrincipale">
	<?=$waitSearch->getHtmlBody()?>
	<?=$objMenuSelec->PrintDiv();?>
	<?=$objSimuleTitle->getDiv()?>

	<?php /* formulaire destiné a la fonction js visualiser_pdf pour pas passer par un get */?>
	<form method="post" id="jsForm" name="jsForm" action="/private/voir_facture.php" target="_blank">
		<input type="hidden" name="NdeFacture" id="NdeFacture" value="" />
		<input type="hidden" name="sortie" id="sortie" value="" />
		<input type="hidden" name="copie" id="copie" value="" />
		<input type="hidden" name="format" id="format" value="" />
		<input type="hidden" name="actionCo" id="actionCo" value="" />
	</form>

	<form method="post" id="select_facture" name="select_facture" action="select_facture.php" target="_self" >
		<input type="hidden" name="typeFacture" value="Facture" />
		<input type="hidden" id="numRapFacture" name="numRapFacture" value="" />
		<input type="hidden" name="debut" value="<?=$debut?>" />
		<?php
		if($type_recharge!='reinitialiserTout') echo '<input type="hidden" name="type_recharge" value="'.$type_recharge.'" />';
		?>

	<div class="titre" style="padding:10px;">Traitement des Factures</div>
	<div style="padding:0px;height:80px;">
		<? //s'il y a un libellé à afficher, ben on l'affiche avec un petit trait de séparation ?>
		<?
		//on essai d'avoir le plus d'info significative sur le chargement de la page dans le log
		$libFiltre = (${"lib_".$type_recharge} ? '<b>Filtre de base:</b> <i>'.${"lib_".$type_recharge}.'</i> - ' : '');
		echo $libFiltre;
		?>
        <div style="margin-top:10px;">
            <button  onclick="javascript:recharge('reinitialiserTout');" style="width:90px; ">
            	<img width="22" height="22" src="/images_<?=Application::getSiteId()?>/2ai/refresh.gif" border="0" alt="Réinitialiser" style="vertical-align:middle;"/>
                <span style="vertical-align:middle;font-size:10px;">Réinitialiser</span>
            </button>
        </div>
	</div>
	<div id="content">

	<?php

	flush();

	$today=date("d-m-Y");
	$init_affiche=true;
	$actionCheckBox = 'Envoyer';

	//si on est dans le cas d'une réinitialisation : on nettoie les champs qui doivent être vides
	if((isset($debut) && $debut=="init" )){

		if($type_recharge!='reinitialiserTout'){

			$init_affiche=true;

			switch($type_recharge){

				case "identification_non_reabo":
					$_REQUEST['liste_elem']="identNoRea";
					break;
				case "identification_non_reabo_abonnes":
					$_REQUEST['liste_elem']="identNoReaSpecifique";
					break;
                case "CASupp_a_saisir":
                    $_REQUEST['liste_elem']="CASuppASaisir";
                    break;
				case "propal_rouge_a_valider":
					$_REQUEST['liste_elem']="propalAValider";
					break;
				case "propal_a_valider":
					$_REQUEST['liste_elem']="propalAValider";
					break;
				case "FADeffectueux":
					$_REQUEST['liste_elem']="propal";
					break;
				case "mail_rose":
					$_REQUEST['liste_elem']="propal";
					$_REQUEST["FacturePapier"]="non";
					break;
				case "mail":
					$_REQUEST['liste_elem']="propal";
					$_REQUEST["FacturePapier"]="non";
					break;
				case "poste":
					$_REQUEST['liste_elem']="propal";
					$_REQUEST["FacturePapier"]="oui";
					break;
				case "relance_niveau_1":
					$_REQUEST["liste_elem"]="relance_niveau_1";
					break;
				case "relance_niveau_2":
					$_REQUEST["liste_elem"]="relance_niveau_2";
					break;
				case "relance_niveau_3":
					$_REQUEST["liste_elem"]="relance_niveau_3";
					break;
				case "relance_niveau_4":
					$_REQUEST["liste_elem"]="relance_niveau_4";
					break;
				case "relance_apres_niveau_4":
					$_REQUEST["liste_elem"]="relance_apres_niveau_4";
					break;
				case "visualiser":
					$_REQUEST["DateFacture"]=$_REQUEST["date_impression_compta"];
					$_REQUEST["DateFacture_type"]=11;
					$_REQUEST["NDeFacture_type"]=13;
					$_REQUEST["NDeFacture"]=0;
					break;
				case "requeteRapide_1":
					$_REQUEST["liste_elem"]="fact";
					break;
			}

		}
		else{$init_affiche=false;}
	}


	if(isset($_REQUEST['liste_elem']) && !empty($_REQUEST['liste_elem'])){

		//d'abord on va voir les cas particuliers:
		if($_REQUEST['liste_elem']=="identNoReaSpecifique"){
		//cette requete n'est pas construite par les filtres (cf. select_facture.const.php)
			$actionCheckBox = '';
			$forceRequeteSansFiltre = true;
		}
		else{
			$forceRequeteSansFiltre = false;
		}

		//les cas généraux:
		if($_REQUEST['liste_elem']=="propal"){
				$_REQUEST["NDeFacture_type"]=11;
				$_REQUEST["NDeFacture"]=0;
				$_REQUEST["DateFacture"]='';
				$_REQUEST["ValidDirCom"]='01-01-1999';
				$_REQUEST["AFacture"]='01-01-2000';
				$_REQUEST["AFacture2"]=$today;
				$_REQUEST['AFacture2_type'] = 14;
		}
		if($_REQUEST['liste_elem']=="identNoRea"){
			$actionCheckBox = 'Selectionner';
				$_REQUEST["DateFinAbon_type"]=15;
				$_REQUEST["DateFinAbon"]=date("d-m-Y",mktime(0, 0, 0, date("m"), date("d")-80, date("Y")));
				$_REQUEST["DateFinAbon2_type"]=14;
				$_REQUEST["DateFinAbon2"]=date("d-m-Y",mktime(0, 0, 0, date("m"), date("d")-25, date("Y")));
				$_REQUEST["DateFa_type"]=18;
				$_REQUEST["Prix"]='oui';
		}
        if($_REQUEST['liste_elem']=="CASuppASaisir"){
            $actionCheckBox = 'Selectionner';
                $_REQUEST["CASuppReaboRem_type"]=17; //IS NOT NULL
                $_REQUEST["CASuppReaboRem"]="NULL";
        }
		if($_REQUEST['liste_elem']=="propalAValider"){
			$actionCheckBox = 'Selectionner';
				$_REQUEST["NDeFacture_type"]=11;
				$_REQUEST["NDeFacture"]=0;
				$_REQUEST["DateFacture"]='';
				$_REQUEST["AFacture"]='01-01-2000';
				$_REQUEST["AFacture2"]=$today;
				$_REQUEST['AFacture2_type'] = 14;
				$_REQUEST["ValidDirCom_type"]=16;
				$_REQUEST["DateFa_type"]=18;
		}
		if($_REQUEST['liste_elem']=="fact"){
				$_REQUEST["NDeFacture_type"]=13;
				$_REQUEST["NDeFacture"]=0;
				$date_debut_facture=date("d-m-Y",mktime(0, 0, 0, 12, 31, date("Y") -1));
				$_REQUEST["DateFacture"]=$date_debut_facture;
		}

//ATTENTION DANGER *** !!! ***  si on touche à un de ces 4 if => il faut mettre à jour les requetes correspondante (chercher cat&£µ%§)
//cette requete sert au calcul du nombre de facture qui doivent subir une relance de niveau 1
		if($_REQUEST['liste_elem']=="relance_niveau_1"){
			$_REQUEST["NDeFacture_type"]=13;	//DateFacture > 0
			$_REQUEST["NDeFacture"]=0;
			$_REQUEST["DateButoir2"]=date("d-m-Y",mktime(0, 0, 0, date("m"), date("d")-$nbJourPourRelance['1'], date("Y")));
			$_REQUEST["DatePayement_type"]=16;
			$_REQUEST["DatePayement"]='NULL';	//DatePaiement IS NULL
			$_REQUEST["DateRapFacture_type"]=16;//DateRapFacture IS NULL
			$_REQUEST["DateRapFacture"]='NULL';
			$_REQUEST["DateRapFacture_2_type"]=16;//DateRapFacture_2 IS NULL
			$_REQUEST["DateRapFacture_2"]='NULL';
			$_REQUEST["DateRapFacture_3_type"]=16;//DateRapFacture_3 IS NULL
			$_REQUEST["DateRapFacture_3"]='NULL';
			$_REQUEST["DateRapFacture_4_type"]=16;//DateRapFacture_4 IS NULL
			$_REQUEST["DateRapFacture_4"]='NULL';
            $_REQUEST["DateEnvoiFacture2"]=date("d-m-Y",strtotime("-14 day"));
            $_REQUEST["DateEnvoiFacture2_type"]=14; // <=
			$_REQUEST["NonReabo_type"]=17;//(NonReabo != 'NonPaiement') OR (NonReabo IS NULL)
			$_REQUEST["NonReabo"]='NonPaiement';
			$_REQUEST["NbProd_type"]=17;
			$_REQUEST["NbProd"]=996;
		}
//ATTENTION DANGER *** !!! ***  si on touche à un de ces 4 if => il faut mettre à jour les requetes correspondante (chercher cat&£µ%§)
//cette requete sert au calcul du nombre de facture qui doivent subir une relance de niveau 1
		if($_REQUEST['liste_elem']=="relance_niveau_2"){
			$_REQUEST["NDeFacture_type"]=13;	//DateFacture > 0
			$_REQUEST["NDeFacture"]=0;
			$_REQUEST["DateButoir2"]=date("d-m-Y",mktime(0, 0, 0, date("m"), date("d")-$nbJourPourRelance['2'], date("Y")));
			$_REQUEST["DatePayement_type"]=16;
			$_REQUEST["DatePayement"]='NULL';	//DatePaiement IS NULL
			$_REQUEST["DateRapFacture_type"]=17;//DateRapFacture IS NOT NULL
			$_REQUEST["DateRapFacture"]='NULL';
			$_REQUEST["DateRapFacture_2_type"]=16;//DateRapFacture_2 IS NULL
			$_REQUEST["DateRapFacture_2"]='NULL';
			$_REQUEST["DateRapFacture_3_type"]=16;//DateRapFacture_3 IS NULL
			$_REQUEST["DateRapFacture_3"]='NULL';
			$_REQUEST["DateRapFacture_4_type"]=16;//DateRapFacture_4 IS NULL
			$_REQUEST["DateRapFacture_4"]='NULL';
            $_REQUEST["DateRapFacture2"]=date("d-m-Y",strtotime("-14 day"));
            $_REQUEST["DateRapFacture2_type"]=14; // <=
			$_REQUEST["NonReabo_type"]=17;//(NonReabo != 'NonPaiement') OR (NonReabo IS NULL)
			$_REQUEST["NonReabo"]='NonPaiement';
			$_REQUEST["NbProd_type"]=17;
			$_REQUEST["NbProd"]=996;
		}
//ATTENTION DANGER *** !!! ***  si on touche à un de ces 4 if => il faut mettre à jour les requetes correspondante (chercher cat&£µ%§)
//cette requete sert au calcul du nombre de facture qui doivent subir une relance de niveau 1
		if($_REQUEST['liste_elem']=="relance_niveau_3"){
			$_REQUEST["NDeFacture_type"]=13;	//DateFacture > 0
			$_REQUEST["NDeFacture"]=0;
			$_REQUEST["DateButoir2"]=date("d-m-Y",mktime(0, 0, 0, date("m"), date("d")-$nbJourPourRelance['3'], date("Y")));
			$_REQUEST["DatePayement_type"]=16;
			$_REQUEST["DatePayement"]='NULL';	//DatePaiement IS NULL
			$_REQUEST["DateRapFacture_type"]=17;//DateRapFacture IS NOT NULL
			$_REQUEST["DateRapFacture"]='NULL';
			$_REQUEST["DateRapFacture_2_type"]=17;//DateRapFacture_2 IS NOT NULL
			$_REQUEST["DateRapFacture_2"]='NULL';
			$_REQUEST["DateRapFacture_3_type"]=16;//DateRapFacture_3 IS NULL
			$_REQUEST["DateRapFacture_3"]='NULL';
			$_REQUEST["DateRapFacture_4_type"]=16;//DateRapFacture_4 IS NULL
			$_REQUEST["DateRapFacture_4"]='NULL';
            $_REQUEST["DateRapFacture_22"]=date("d-m-Y",strtotime("-14 day"));
            $_REQUEST["DateRapFacture_22_type"]=14; // <=
			$_REQUEST["NonReabo_type"]=17;//(NonReabo != 'NonPaiement') OR (NonReabo IS NULL)
			$_REQUEST["NonReabo"]='NonPaiement';
			$_REQUEST["NbProd_type"]=17;
			$_REQUEST["NbProd"]=996;
		}
//ATTENTION DANGER *** !!! ***  si on touche à un de ces 4 if => il faut mettre à jour les requetes correspondante (chercher cat&£µ%§)
//cette requete sert au calcul du nombre de facture qui doivent subir une relance de niveau 1
		if($_REQUEST['liste_elem']=="relance_niveau_4"){
			$_REQUEST["NDeFacture_type"]=13;	//DateFacture > 0
			$_REQUEST["NDeFacture"]=0;
			$_REQUEST["DateButoir2"]=date("d-m-Y",mktime(0, 0, 0, date("m"), date("d")-$nbJourPourRelance['4'], date("Y")));
			$_REQUEST["DatePayement_type"]=16;
			$_REQUEST["DatePayement"]='NULL';	//DatePaiement IS NULL
			$_REQUEST["DateRapFacture_type"]=17;//DateRapFacture IS NOT NULL
			$_REQUEST["DateRapFacture"]='NULL';
			$_REQUEST["DateRapFacture_2_type"]=17;//DateRapFacture_2 IS NOT NULL
			$_REQUEST["DateRapFacture_2"]='NULL';
			$_REQUEST["DateRapFacture_3_type"]=17;//DateRapFacture_3 IS NOT NULL
			$_REQUEST["DateRapFacture_3"]='NULL';
			$_REQUEST["DateRapFacture_4_type"]=16;//DateRapFacture_4 IS NULL
			$_REQUEST["DateRapFacture_4"]='NULL';
            $_REQUEST["DateRapFacture_32"]=date("d-m-Y",strtotime("-14 day"));
            $_REQUEST["DateRapFacture_32_type"]=14; // <=
			$_REQUEST["NonReabo_type"]=17;//(NonReabo != 'NonPaiement') OR (NonReabo IS NULL)
			$_REQUEST["NonReabo"]='NonPaiement';
			$_REQUEST["NbProd_type"]=17;
			$_REQUEST["NbProd"]=996;

		}
		if($_REQUEST['liste_elem']=="relance_apres_niveau_4"){
			$_REQUEST["NDeFacture_type"]=13;	//DateFacture > 0
			$_REQUEST["NDeFacture"]=0;
			$_REQUEST["DateButoir2"]=date("d-m-Y",mktime(0, 0, 0, date("m"), date("d")-$nbJourPourRelance['5'], date("Y")));
			$_REQUEST["DatePayement_type"]=16;
			$_REQUEST["DatePayement"]='NULL';	//DatePaiement IS NULL
			$_REQUEST["DateRapFacture_type"]=17;//DateRapFacture IS NOT NULL
			$_REQUEST["DateRapFacture"]='NULL';
			$_REQUEST["DateRapFacture_2_type"]=17;//DateRapFacture_2 IS NOT NULL
			$_REQUEST["DateRapFacture_2"]='NULL';
			$_REQUEST["DateRapFacture_3_type"]=17;//DateRapFacture_3 IS NOT NULL
			$_REQUEST["DateRapFacture_3"]='NULL';
			$_REQUEST["DateRapFacture_4_type"]=17;//DateRapFacture_4 IS NOT NULL
			$_REQUEST["DateRapFacture_4"]='NULL';
			//$_REQUEST["DateRapFacture_42"]=date("d-m-Y",mktime(0, 0, 0, date("m"), date("d")-$nbJourPourRelance['5'], date("Y")));
            $_REQUEST["DateRapFacture_42_type"]=14; // <=
			$_REQUEST["NonReabo_type"]=17;//(NonReabo != 'NonPaiement') OR (NonReabo IS NULL)
			$_REQUEST["NonReabo"]='NonPaiement';
			$_REQUEST["NbProd_type"]=17;
			$_REQUEST["NbProd"]=996;

		}
	}

	//definition filtre date (valeur par défaut)
	$default_date=array("select"=>13,"select2"=>12,"value"=>"","value2"=>"");
	/*
		ATTENTION C'EST N'IMPORTE QUOI : (mais ça a été fait pour inclure la requete avec le having quand même)
	*/
	//base de la requete à executer
	if(!$forceRequeteSansFiltre){

		$query = "".
			"SELECT * ".
			"FROM ".$table_donnees.".Annonceurs ".
			"INNER JOIN ".$table_donnees.".Facture ON Facture.RefFiche = Annonceurs.RefFiche ".
			"INNER JOIN ".$table_donnees.".Facture_Multipaiement ON Facture_Multipaiement.NumPF = Facture.NumPF AND Facture_Multipaiement.NumEcheance = 1 ".
			"INNER JOIN common.Country ON Annonceurs.RefPaysMM = Country.ID ".
			"WHERE 1 §§HAVING§§ ORDER BY Annonceurs.RefFiche";
    	}
	// ATTENTION CECI EST MAL !!! (dénaturer la fonction premiere de l'interface: un système de filtre qui donne une requete
	// là on force la requete (pour le panneau de commande "Identification NonRéabo" étape 2: "Identification NonRéabo (Abonné)")
	//(c'est à cause du group by... il FAUDRAIT apprendre à "gestionFiltre" à gérer le group by... todo
	elseif($_REQUEST['liste_elem']=="identNoReaSpecifique"){
		$query = $sqlNonReaboAbonnes;
	}


	// création du gestionnaire de filtres
	$gestFiltre = new GestionFiltre("test",$db_di9[0],$db_user,$db_pwd,$db_name_di9,$query,$_REQUEST,"select_facture","refresh");

	// définition des filtres
	$gestFiltre->addFiltre("Réf Propal","NumPF","","text");
	$gestFiltre->tabFiltresByName["Réf Propal"]->table = 'Facture';
	$gestFiltre->addFiltre("RefFiche","RefFiche","","text");
	$gestFiltre->tabFiltresByName["RefFiche"]->table = 'Facture'; //Débug pour un nom de champs ambigüe... qui me laisse perplexe (l'ambiguité, pas le débug ^^)
	$gestFiltre->addFiltre("NomSocieteAbon","NomSocieteAbon","","text");
	$tab_select_paysmm=array();
	$tab_select_paysmm["Pays"]="Pays";
	$select="Pays";
	$query_paysmm="
		SELECT 	DISTINCT(Annonceurs.RefPaysMM),
				Country.ID,
				Country.C_Fr
		FROM	common.Country
		LEFT JOIN ".$table_donnees.".Annonceurs ON Annonceurs.RefPaysMM = common.Country.ID
		INNER JOIN ".$table_donnees.".Facture ON Facture.RefFiche=Annonceurs.RefFiche
		ORDER BY C_Fr";
	//echo $query_paysmm;
	echo $waitSearch->sortir('Requete de selection des pays...');flush();
	$res_paysmm=mysql_load_balanced_query($query_paysmm);
	if($res_paysmm && mysql_num_rows($res_paysmm)>0){
		while ($row_paysmm=mysql_fetch_assoc($res_paysmm)){
			$tab_select_paysmm[$row_paysmm['ID']]=$row_paysmm['C_Fr'];
		}
	}
	echo $waitSearch->sortir('Requete de selection des pays OK');flush();
	$tab_select_paysmm["empty"]="Pays";
	$tab_select_paysmm["select"]=$select;
	$gestFiltre->addFiltre("RefPaysMM","RefPaysMM",$tab_select_paysmm,"select");
	$gestFiltre->addFiltre("Prix", "Prix", array("--"=>"","oui"=>"<0", "non"=>">=0","empty"=>"--","select"=>"--","paramok"=>"<0","paramnok"=>">=0"),"select_param");
	$gestFiltre->tabFiltresByName["Prix"]->table = 'Facture';
	$gestFiltre->addFiltre("Pub", "PrixPub", array("--"=>"--","oui"=>"oui", "non"=>"non","empty"=>"--","select"=>"--","paramok"=>">0","paramnok"=>"=0"),"select_param");
	$gestFiltre->addFiltre("Autre", "PrixAutre", array("--"=>"","oui"=>"oui", "non"=>"non","empty"=>"--","select"=>"--","paramok"=>">0","paramnok"=>"=0"),"select_param");
	$gestFiltre->addFiltre("Eurodollar", "EuroDolar", array("--"=>"--",""=>"", "USD"=>"USD", "F"=>"F","empty"=>"--","select"=>"--"),"select");
	$gestFiltre->addFiltre("Fa_du","DateFa",$default_date,"text_fork_date");
	$gestFiltre->tabFiltresByName["Fa_du"]->table = 'Facture';
	$gestFiltre->addFiltre("A facturer au","AFacture",$default_date,"text_fork_date");
	$gestFiltre->addFiltre("Date debut Abon","DateDebAbon",$default_date,"text_fork_date");
	$gestFiltre->tabFiltresByName["Date debut Abon"]->table = 'Facture';
	$gestFiltre->addFiltre("Date fin Abon","DateFinAbon",$default_date,"text_fork_date");
	$gestFiltre->addFiltre("Valide Dir Com","ValidDirCom",$default_date,"text_fork_date");
	$gestFiltre->addFiltre("Réabo", "Reabon", array("--"=>"--","Abo"=>"Abo", "Réabo"=>"Réabo","RécupAbo"=>"RécupAbo","Pub"=>"Pub","empty"=>"--","select"=>"--"),"select");
    $gestFiltre->addFiltre("Assocomfr", "AssoComFR", array("empty"=>"--", "--"=>"--")+getCommerciaux() ,"select");
    $gestFiltre->addFiltre("Assocom", "AssoCom", array("empty"=>"--", "--"=>"--")+getCommerciaux() ,"select");
    $valeursDeNonReabo =  	array("--"=>"--")
						 + 	selectDistinct('NonReabo', 'Facture', $SITE_LABEL.'Donnees')
						 +	array("empty"=>"--","select"=>"--");
	$gestFiltre->addFiltre("Non Réabo", "NonReabo", $valeursDeNonReabo,"select");
	$gestFiltre->addFiltre("Non Réabo Assocom", "NonReaboAssoCom", array("empty"=>"--", "--"=>"--")+getCommerciaux(),"select");
	$gestFiltre->addFiltre("Sans TVA", "STVA", array("--"=>"--","oui"=>"oui", "non"=>"non","empty"=>"--","select"=>"--","paramok"=>"='-1'","paramnok"=>"<>'-1'"),"select_param");
	$gestFiltre->addFiltre("N° TVA", "NumTVA", array("--"=>"--","oui"=>"oui", "non"=>"non","empty"=>"--","select"=>"--","paramok"=>" IS NOT NULL","paramnok"=>" IS NULL"),"select_param");
	$gestFiltre->tabFiltresByName["N° TVA"]->table = 'Facture'; //Débug pour un nom de champs ambigüe... qui me laisse perplexe (l'ambiguité, pas le débug ^^)
	$gestFiltre->addFiltre("Date Facture","DateFacture",$default_date,"text_fork_date");
	$gestFiltre->addFiltre("Facture","NDeFacture",$default_date,"text_fork");
	$tab_select_langue=array();
	$tab_select_langue["--"]="--";
	$select="--";
	foreach($tab_langues as $langue){
		$tab_select_langue[$langue]=$langue;
	}
	$tab_select_langue["empty"]="--";
	$tab_select_langue["select"]=$select;
	$gestFiltre->addFiltre("Langue","Facture_Language",$tab_select_langue,"select");
	$gestFiltre->addFiltre("Facture Papier","FacturePapier", array("--"=>"--","oui"=>"oui", "non"=>"non","empty"=>"--","select"=>"--","paramok"=>"<>0","paramnok"=>"=0"),"select_param");
	$gestFiltre->addFiltre("Date Envoi","DateEnvoiFacture",$default_date,"text_fork_date");
	$gestFiltre->addFiltre("Echéance paiement","DateButoir",$default_date,"text_fork_date");
	//là aussi c'est pas terrible, c'est une astuce pour prendre en compte le Delai Supplémentaire accordé aux annonceurs quand on
	//est en affichage des relances 1 à 4, et pas quand on est en utilisation normale
	if(		$_REQUEST['liste_elem']=="relance_niveau_1"
		|| 	$_REQUEST['liste_elem']=="relance_niveau_2"
		|| 	$_REQUEST['liste_elem']=="relance_niveau_3"
		|| 	$_REQUEST['liste_elem']=="relance_niveau_4"
		|| 	$_REQUEST['liste_elem']=="relance_apres_niveau_4"){
		$gestFiltre->tabFiltresByName["Echéance paiement"]->sqlModifierForFieldName = 'DATE_ADD(§§nomDuChamps§§, INTERVAL DelaiSupplementaire DAY)';
	}
	$gestFiltre->addFiltre("Délai Supplémentaire","DelaiSupplementaire", "", "text");
	$gestFiltre->addFiltre("Date du premier rappel","DateRapFacture",$default_date,"text_fork_date");
	$gestFiltre->addFiltre("Date du second rappel","DateRapFacture_2",$default_date,"text_fork_date");
	$gestFiltre->addFiltre("Date du troisieme rappel","DateRapFacture_3",$default_date,"text_fork_date");
	$gestFiltre->addFiltre("Date du quatrieme rappel","DateRapFacture_4",$default_date,"text_fork_date");
	$gestFiltre->addFiltre("Date paiement","DatePayement",$default_date,"text_fork_date");
	$gestFiltre->addFiltre("Réglement","ReglePar",array("--"=>"--","Par chèque"=>"cheque", "Par cb"=>"cb","Par Virement"=>"Virement","empty"=>"--","select"=>"--"),"select");

    //$gestFiltre->addFiltre("C R 1","ConditionReglement1","","text");
    $gestFiltre->addFiltre("C R 1","ConditionReglement1", array("--"=>"--","0"=>"0","30"=>"30", "45"=>"45","60"=>"60","90"=>"90","-1"=>"dérogatoire","empty"=>"--","select"=>"--"),"select");
    $conditionReglement2Array=array("0"=>"A réception","1"=>"Fin de mois", "2"=>"Fin de mois le 10","-1"=>"dérogatoire");
    $gestFiltre->addFiltre("C R 2","ConditionReglement2", array("--"=>"--","0"=>$conditionReglement2Array["0"],"1"=>$conditionReglement2Array["1"], "2"=>$conditionReglement2Array["2"],"-1"=>$conditionReglement2Array["-1"],"empty"=>"--","select"=>"--"),"select");

    $gestFiltre->addFiltre("CASupp a saisir","CASuppReaboRem", "", "text_fork_date");
    $gestFiltre->addFiltre("Nombre de produits","NbProd", array("empty"=>"--", "--"=>"--","996"=>"996"),"select");

	//si on est pas dans le cas d'une réinitialisation à vide
	if($init_affiche){
		//création et lancement de la requete
		$modif_query=$gestFiltre->getQuery();
		$coloredQuery=$gestFiltre->getColoredQuery().$limit;
		echo $waitSearch->sortir('Requete de selection des pays OK <br />Requete générale...');
		flush();
		$res = mysql_load_balanced_query($modif_query.$limit);
		$nbTotal = mysql_num_rows($res);
		if($nbTotal>7777) die("<br /><br /><b style=\"color:red;\">Nombre maximum de résultat atteind. La page risque d'etre trop lourde quand elle aura chargé les ".$nbTotal." FA qui correspondent à votre requete et risque de ralentir serieusement votre pc</b><br />(Il est bien sur possible d'augmenter la limite sur demande).");
		echo $waitSearch->sortir('Requete de selection des pays OK <br />Requete générale OK ('.$nbTotal.' lignes affichables)<br />Affichage du résultat...');
		flush();
	}
	$ligneDuHaut = '
		<tr style="background-color:'.Application::getSiteFgColor().';" align="center">

			<td></td>
			<td><b>Selectionner/Envoyer Facture</b></td>
            <td><b>Ref. Fiche   </b></td>
            <td><b>Société Abonnée  </b></td>
            <td><b>AssoCommFr</b></td>
            <td><b>AssoComm</b></td>
            <td><b>FA du</b></td>
            <td><b>A facturer au</b></td>
            <td><b>Echéance paiement</b></td>
            <td><b>Délai Supplémentaire</b></td>
            <td><b>Réf Propal</b></td>
            <td><b>Abo<br />Réabo</b></td>
            <td>ZoneGeoAbo</td>
            <td><b>Nombre de produits </b></td>
            <td><b>Nombre de produits offerts</b></td>
            <td><b>Début Abonnement</b></td>
            <td><b>Fin Abonnement</b></td>
            <td>Remarques abonnement</td>
            <td>Prix</td>
            <td>Remise</td>
            <td>Total abonnement et Devise</td>
            <td>CASupp</td>
            <td><b>Réf Propal</b></td>
			<td align="left"><div style="text-align:center; font-weight:bold;">Pub</div><ul><li>NbAffich</li><li>RemisePub</li><li>PrixPub</li></ul></td>
            <td><b>Pub emplacement</b></td>
            <td><b>Pub rubrique</b></td>
            <td>Remarques factu</td>
            <td>prix autre  </td>
			<td><b>Numéro de Facture</b></td>
			<td><b>Validée par le Dir Com le</b></td>
            <td>Date Facture</td>
            <td><b>Date Envoi</b></td>
            <td><b>Soldé au</b></td>
            <td>C R 1</td>
            <td>C R 2</td>
            <td><b>Réglement</b></td>
            <td><b>Société à facturer</b></td>
            <td>Pays de facturation</td>
            <td>Sans TVA</td>
            <td>N° TVA</td>
            <td><b>Langue</b></td>
            <td><b>Date du premier rappel</b></td>
            <td><b>Date du second rappel</b></td>
            <td><b>Date du troisieme rappel</b></td>
            <td><b>Date du quatrieme rappel</b></td>
            <td><b>Non Réabo</b></td>
            <td><b>Non Réabo Assocom</b></td>
            <td><b>DateNonReabo</b></td>

			<td>&nbsp;</td>

		</tr>';

	if($forceRequeteSansFiltre){
		$ligneDuHaut .= '
		<tr style="height:62px; background-color:'.Application::getSiteFgColor().';">
			<td align="left" valign="middle" colspan="'.$nbColones.'">
				<span style="padding-left:500px; font-weight:bold">Filtre désactivés sur les requetes d\'agrégation</span></td>
		</tr>
		';
	}

	$ligneDuHaut .= '
		<tr align="center"  style="background-color:'.Application::getSiteFgColor().'; height:62px; '.($forceRequeteSansFiltre ? 'display:none;' : '').'">
			<td>&nbsp;</td><!-- premiere colonne -->
			<td><a class="lien" href="#" onclick="tout_cocher(\'checked\')">Tout Cocher</a><br />
				<a class="lien"  href="#" onclick="tout_cocher(\'\')">Tout Décocher</a></td><!-- Sélectionner/envoyer facture -->
            <td id="RefFiche">'.$gestFiltre->getFiltreByName('RefFiche')->filtreAffiche(10).'</td>
            <td id="NomSocieteAbon">'.$gestFiltre->getFiltreByName('NomSocieteAbon')->filtreAffiche(10).'</td>  <!-- Société abonnée -->
            <td id="Assocom" >'.$gestFiltre->getFiltreByName('Assocomfr')->filtreAffiche().'</td>
            <td id="Assocomfr" >'.$gestFiltre->getFiltreByName('Assocom')->filtreAffiche().'</td>
            <td id="Fa_du" style="text-align:right;">'.$gestFiltre->getFiltreByName('Fa_du')->filtreAffiche().'</td>
            <td id="A_facturer_au" style="text-align:right;">'.$gestFiltre->getFiltreByName('A facturer au')->filtreAffiche().'</td>
            <td id="Echéance_paiement" style="text-align:right;">'.$gestFiltre->getFiltreByName('Echéance paiement')->filtreAffiche().'</td>
            <td id="Délai_Supplémentaire" style="text-align:center;">'.$gestFiltre->getFiltreByName('Délai Supplémentaire')->filtreAffiche(8).'</td>
            <td id="Réf_Propal">'.$gestFiltre->getFiltreByName('Réf Propal')->filtreAffiche(10).'</td><!-- -->
            <td id="Réabo" >'.$gestFiltre->getFiltreByName('Réabo')->filtreAffiche().'</td><!-- abo réabo -->
            <td>&nbsp;</td><!-- ZoneGeoAbo-->
            <td>&nbsp;</td><!-- Nombre de produits-->
            <td>&nbsp;</td><!-- Nombre de produits offerts -->
            <td id="Date_debut_Abon" style="text-align:right;">'.$gestFiltre->getFiltreByName('Date debut Abon')->filtreAffiche().'</td><!-- Début abonnement-->
            <td id="Date_fin_Abon" style="text-align:right;">'.$gestFiltre->getFiltreByName('Date fin Abon')->filtreAffiche().'</td><!-- Fin abonnement-->
            <td>&nbsp;</td><!-- Remarques abonnement -->
            <td >&nbsp;</td><!-- Prix -->
            <td>&nbsp;</td><!-- Remise -->
            <td id="Eurodollar_Prix" >'.$gestFiltre->getFiltreByName('Eurodollar')->filtreAffiche().'<div style="margin:2px;"></div>
                '.$gestFiltre->getFiltreByName('Prix')->filtreAffiche().'</td><!-- Total abonnement et devise -->
            <td>&nbsp;</td><!-- CASupp -->
            <td>&nbsp;</td><!-- -->
            <td id="Pub" >'.$gestFiltre->getFiltreByName('Pub')->filtreAffiche().'</td><!-- Pub-->
            <td>&nbsp;</td><!-- Pub emplacement -->
            <td>&nbsp;</td><!-- Pub rubrique-->
            <td>&nbsp;</td><!-- Remarques factu-->
            <td id="Autre">'.$gestFiltre->getFiltreByName('Autre')->filtreAffiche().'</td><!-- Prix autre-->
			<td id="Facture" style="text-align:right;">'.$gestFiltre->getFiltreByName('Facture')->filtreAffiche().'</td><!-- Numéro de facture -->
			<td id="Valide_Dir_Com" style="text-align:right;">'.$gestFiltre->getFiltreByName('Valide Dir Com')->filtreAffiche().'</td>
            <td id="Date_Facture" style="text-align:right; ">'.$gestFiltre->getFiltreByName('Date Facture')->filtreAffiche().'</td>
            <td id="Date_Envoi" style="text-align:right;">
                '.$gestFiltre->getFiltreByName('Date Envoi')->filtreAffiche().'</td>
            <td>&nbsp;</td><!-- Soldé au-->
            <td id="C_R_1">'.$gestFiltre->getFiltreByName('C R 1')->filtreAffiche(8).'</td><!-- C R 1 -->
            <td id="C_R_2">'.$gestFiltre->getFiltreByName('C R 2')->filtreAffiche(8).'</td><!-- C R 2 -->
            <td id="Réglement">'.$gestFiltre->getFiltreByName('Réglement')->filtreAffiche().'</td>
            <td>&nbsp;</td><!-- Société à facturer-->
            <td id="RefPaysMM">'.$gestFiltre->getFiltreByName('RefPaysMM')->filtreAffiche().'</td><!-- Pays de facturation-->
            <td id="Sans_TVA">'.$gestFiltre->getFiltreByName('Sans TVA')->filtreAffiche().'</td>
            <td id="N_TVA">'.$gestFiltre->getFiltreByName('N° TVA')->filtreAffiche().'</td>
            <td id="Langue">'.$gestFiltre->getFiltreByName('Langue')->filtreAffiche().'</td>
            <td id="Date_du_premier_rappel" style="text-align:right;">
                '.$gestFiltre->getFiltreByName('Date du premier rappel')->filtreAffiche().'</td>
            <td  id="Date_du_second_rappel" style="text-align:right;">
                '.$gestFiltre->getFiltreByName('Date du second rappel')->filtreAffiche().'</td>
            <td  id="Date_du_troisieme_rappel" style="text-align:right;">
                '.$gestFiltre->getFiltreByName('Date du troisieme rappel')->filtreAffiche().'</td>
            <td  id="Date_du_quatrieme_rappel" style="text-align:right;">
                '.$gestFiltre->getFiltreByName('Date du quatrieme rappel')->filtreAffiche().'</td>
            <td id="Non_Réabo" >'.$gestFiltre->getFiltreByName('Non Réabo')->filtreAffiche().'</td>
            <td id="Non_Réabo_Assocom" >'.$gestFiltre->getFiltreByName('Non Réabo Assocom')->filtreAffiche().'</td>
            <td>&nbsp;</td><!-- Date non réabo-->

            <td><input type="submit" value="filtrer" /></td>
		</tr>
	';

	///////////////////////////////////////////////////////////////////////////////////////////////////////////
	// CONSTRUCTION DU  TABLEAU DE RESULTAT ///////////////////////////////////////////////////////////////////
	///////////////////////////////////////////////////////////////////////////////////////////////////////////
	$total_euro=0;
	$total_dollar=0;
	$total_nonsolde_euro=0;
	$total_nonsolde_dollar=0;
	$total_abo_euro=0;
	$total_abo_dollar=0;
	$total_pub_euro=0;
	$total_pub_dollar=0;
	$total_autre_euro=0;
	$total_autre_dollar=0;
	$aujourdhui = strtotime('now');
	//$memoRefFiche = array(); @deprecated PBL
	$out = '';
	$cptReel = 0;

	if($init_affiche && $res){
	//-----------------------------------------------------------------------------------------------------------------------------

		while($data=mysql_fetch_assoc($res)){


			$total_ligne=0;
			$erreur_ligne=0;
			$erreur_ligne2=0;
			$erreurBlocantMajCommerciale = false;

			///////////////////////////////////////////////////////////////////////////////////////////////////////////
			// Vérification des cellules en erreur ////////////////////////////////////////////////////////////////////
			///////////////////////////////////////////////////////////////////////////////////////////////////////////

// -------- Erreurs ROSES

			//colone ABO NbProd, Remise, Prix
			//PB: GMBH ou AG ou CO.KG pour les societes Allemandes
			$bg_colorPays="";
			$titleErreursPays='';
			if($data["PaysFact"]=="Allemagne"){
				if (mb_strpos(mb_strtolower($data["SociétéFact"], PROJECT_CHARSET), "gmbh", 0, PROJECT_CHARSET) === FALSE && mb_strpos(mb_strtolower($data["SociétéFact"], PROJECT_CHARSET), "ag", 0, PROJECT_CHARSET) === FALSE
				&& mb_strpos(mb_strtolower($data["SociétéFact"], PROJECT_CHARSET), "co.kg", 0, PROJECT_CHARSET) === FALSE && mb_strpos(mb_strtolower($data["SociétéFact"], PROJECT_CHARSET), "co. kg", 0, PROJECT_CHARSET) === FALSE) {
					$bg_colorPays='="'.$couleur_probleme.'"';
					$titleErreursPays='<b>Problème (Ref.'.$data["RefFiche"].')</b>: GMBH ou AG ou CO.KG pour les societes Allemandes ';
					$erreur_ligne++;
				}
			}
			//colone ABO NbProd, Remise, Prix
			$bg_colorRemise='';
			$titleErreursRemise='';
			//PB: Le champs remise doit etre superieur à 0
			if(empty($data["Remise"]) || $data["Remise"]<0){
				$bg_colorRemise='bgcolor="'.$couleur_probleme.'"';
				$titleErreursRemise = '<b>Problème (Ref.'.$data["RefFiche"].')</b>: Le champs remise doit etre superieur à zéro<br />';
				$erreur_ligne++;
			}
			//colone Sans TVA
			$bg_colorSTVA="";
			$titleErreursSTVA='';
			if($data["PaysFact"]!="France" && $data["STVA"]!=-1){
				$bg_colorSTVA='bgcolor="'.$couleur_probleme.'"';
				$titleErreursSTVA='<b>Problème (Ref.'.$data["RefFiche"].'):</b> Si le pays n\'est pas la France la case STVA devrait être cochee';
				$erreur_ligne++;
			}
			//colone Total HT
			$bg_colorEuropeDevise='';
			$titleErreursEuropeDevise='';
			//les pays de l'europe des 25 qui ne sont pas à l'euro
			if(in_array($data["PaysFact"],$pays_europe_25) && $data["EuroDolar"]!=""){
				$bg_colorEuropeDevise='bgcolor="'.$couleur_probleme.'"';
				$titleErreursEuropeDevise='<b>Problème (Ref.'.$data["RefFiche"].'):</b> Pays de l\'europe des 25 ayant une devise AUTRE que l\'euro';
				$erreur_ligne++;
			}
			//colone Langue
			$bg_colorLangue='';
			$titleErreursLangue = '';
			if(!verif_langue_pays($data["PaysFact"],$data["Language"])){
				$bg_colorLangue='bgcolor="'.$couleur_probleme.'"';
				$titleErreursLangue='<b>Problème (Ref.'.$data["RefFiche"].'):</b> La langue ne correspond pas au pays';
				$erreur_ligne++;
			}


// -------- Erreurs ROUGES

            //colonne CASupp
            $bg_colorCASupp="";
            $titleErreursCASupp="";
            if(!empty($data["CASuppReaboRem"])) {
                $bg_colorCASupp='bgcolor="'.$couleur_probleme2.'"';
                $titleErreursCASupp='<b>Problème (Ref.'.$data["RefFiche"].'):</b> CASuppReaboRem n\'est pas vide';
                $erreur_ligne2++;
            }

            //colone Pub
            $bg_colorRemisePub="";
			$titleErreursRemisePub="";

			//colone Prix de la facture
			$bg_colorPrix="";
			$titleErreursPrix = '';
			if(!$data["Prix"] || empty($data["Prix"]) || $data["Prix"]<0){
				$bg_colorPrix='bgcolor="'.$couleur_probleme2.'"';
				$titleErreursPrix='<b>Problème (Ref.'.$data["RefFiche"].'):</b> Le prix de la facture est négatif';
				$erreur_ligne2++;
			}
			//colone Date butoir de la facture
            $bg_colorDateButoir="";
            $titleErreursDateButoir = '';

            //colonnes C R 1 et C R 2
            $bg_colorCR1et2="";
            $titleErreursCR1et2="";
            if( ($data["ConditionReglement1"]=="-1") && ($data["ConditionReglement2"]=="-1") ) {
            	if(empty($data["DateButoir"])) {
	            	$bg_colorCR1et2='bgcolor="'.$couleur_probleme2.'"';
	                $titleErreursCR1et2.='<b>Problème (Ref.'.$data["RefFiche"].'):</b> Condition1 et Condition2 innexistantes - Il manque la Date d\'échéance';
	                $erreur_ligne2++;
            	}
            }



			//PB: Vérification de la remise par rapport au statut
			// Pour statut I, V et P : pb si remise > 30
			if( ( $data['SocPrioritaire']=='I' || $data['SocPrioritaire']=='V' || $data['SocPrioritaire']=='P' ) && $data["Remise"]>30 ){
				$bg_colorRemise='bgcolor="'.$couleur_probleme2.'"';
				$titleErreursRemise.='<b>Problème (Ref.'.$data["RefFiche"].'):</b> Annonceur de priorité "'.$data['SocPrioritaire'].'" possédant une remise SUPERIEURE à 30%';
				$erreur_ligne2++;
			}
			// Pour tous les statut : pb si remise > 40
			elseif($data["Remise"]>40){
				$bg_colorRemise='bgcolor="'.$couleur_probleme2.'"';
				$titleErreursRemise.='<b>Problème (Ref.'.$data["RefFiche"].'):</b> Annonceur de priorité "'.$data['SocPrioritaire'].'" possédant une remise SUPERIEURE à 40%';
				$erreur_ligne2++;
			}
			//colone Abo Reabo

			//nouvelle condition
			$bg_colorAboReabo='';
			$titleErreursAboReabo = '';
			switch($data['Reabon']) {
				case 'Abo':
					//If previous facture exists and DateFA minus previous factures's DateFinAbon is inferior to 1 year, an alert is raised
					if(!isset($prevFacture)) {
		                $prevFacture = new Facture();
		                $prevFacture->setRefFiche($data['RefFiche']);
						$prevFactureExists = $prevFacture->getFacturePreviousAbo($data['DateDebAbon']);
					}
					if($prevFactureExists===true) {
						$diffDateFAPrevFactureDateFinAbon = strtotime($data['DateFA']) - strtotime($prevFacture->getDateFinAbon());
						if($diffDateFAPrevFactureDateFinAbon<365*24*60*60) {
							$bg_colorAboReabo='bgcolor="'.$couleur_probleme2.'"';
							$titleErreursAboReabo .= '<b>Problème (Ref.'.$data["RefFiche"].'):</b> Abo impossible - Abo précédent du ' . mb_substr($prevFacture->getDateDebAbon(), 0, 10, PROJECT_CHARSET)
													.' au ' . mb_substr($prevFacture->getDateFinAbon(), 0, 10, PROJECT_CHARSET) . ' (différence '.(int)($diffDateFAPrevFactureDateFinAbon/(60*60*24)).' jours)<br/>';
						}
					}
				break;
				case 'Réabo':
					//If previous facture exists and DateFA minus previous factures's DateFinAbon is superior to 1 year, an alert is raised
	                $prevFacture = new Facture();
	                $prevFacture->setRefFiche($data['RefFiche']);
					$result = $prevFacture->getFacturePreviousAbo($data['DateDebAbon']);
					if($result===true) {
						$diffDateFAPrevFactureDateFinAbon = strtotime($data['DateFA']) - strtotime($prevFacture->getDateFinAbon());
						if($diffDateFAPrevFactureDateFinAbon>365*24*60*60) {
							$bg_colorAboReabo='bgcolor="'.$couleur_probleme2.'"';
							$titleErreursAboReabo .= '<b>Problème (Ref.'.$data["RefFiche"].'):</b> Réabo impossible - Abo précédent du ' . mb_substr($prevFacture->getDateDebAbon(), 0, 10, PROJECT_CHARSET)
													. ' au ' . mb_substr($prevFacture->getDateFinAbon(), 0, 10, PROJECT_CHARSET).' (différence '.(int)($diffDateFAPrevFactureDateFinAbon/(60*60*24)).' jours)<br/>';
						}
					}
				break;
				case 'RécupAbo':
					//If previous facture exists and DateFA minus previous factures's DateFinAbon is superior to 1 month, an alert is raised
	                $prevFacture = new Facture();
	                $prevFacture->setRefFiche($data['RefFiche']);
					$result = $prevFacture->getFacturePreviousAbo($data['DateDebAbon']);
					if($result===true) {
						$diffDateFAPrevFactureDateFinAbon = strtotime($data['DateFA']) - strtotime($prevFacture->getDateFinAbon());
						if($diffDateFAPrevFactureDateFinAbon<31*24*60*60) {
							$bg_colorAboReabo='bgcolor="'.$couleur_probleme2.'"';
							$titleErreursAboReabo .= '<b>Problème (Ref.'.$data["RefFiche"].'):</b> RécupAbo impossible - Abo précédent du ' . mb_substr($prevFacture->getDateDebAbon(), 0, 10, PROJECT_CHARSET)
													. ' au ' . mb_substr($prevFacture->getDateFinAbon(), 0, 10, PROJECT_CHARSET).' (différence '.(int)($diffDateFAPrevFactureDateFinAbon/(60*60*24)).' jours)<br/>';
						}
					}
				break;
			}

			//Colonne NumTVA:
			//pays de l'europe des 24 (pas france) qui n'ont pas de num TVA
			$bg_colorPaysFact="";
			$titleErreursPaysFact="";
			if(in_array($data["PaysFact"],$pays_europe_24) && empty($data["NumTVA"])){
				$erreurBlocantMajCommerciale = true;
				$bg_colorPaysFact='bgcolor="'.$couleur_probleme2.'"';
				$titleErreursPaysFact='<b>Problème (Ref.'.$data["RefFiche"].'):</b> Pays membre de l\'europe des 25 (sauf la France) et N\'ayant PAS de numéro de TVA<br />';
				$erreur_ligne2++;

			}
			if($data["PaysFact"]=='France' && !empty($data["NumTVA"])){
				$bg_colorPaysFact='bgcolor="'.$couleur_probleme2.'"';
				$titleErreursPaysFact='<b>Problème (Ref.'.$data["RefFiche"].'):</b> il y a une TVA pour la France<br />';
				$erreur_ligne2++;
			}
			//Num TVA mal formé (d'apres la description du ticket: TODO savoir ce qu'est un numTVA bien formé et faire la regexp)
			if(!empty($data["NumTVA"]) && preg_match('/^[a-zA-Z]{1,3}[a-zA-Z0-9 ]+$/',trim($data["NumTVA"]))==0){
				$erreurBlocantMajCommerciale = true;
				$bg_colorPaysFact='bgcolor="'.$couleur_probleme2.'"';
				$titleErreursPaysFact.='<b>Problème (Ref.'.$data["RefFiche"].'):</b> Numéro de TVA mal formaté'.$aide_TVA_bien_formatee;
				$erreur_ligne2++;

			}
			//colone Date du FA
			$bg_colorFaDu="";
			$titleErreursFaDu = '';

			//colone Date de debut de l'abonnement
			$bg_colorDateDebAbon="";
			$titleErreursDateDebAbon = '';
			$dateDebAboTmp = strtotime($data["DateDebAbon"]);
            $dateAFacturerTmp = strtotime($data["AFacture"]);
            $diffAFacturerDebAbo = round( ( $dateAFacturerTmp - $dateDebAboTmp )/(60*60*24) );
			if( !empty($data["DateDebAbon"]) && ( $diffAFacturerDebAbo>32) )
			{
			  	$bg_colorDateDebAbon='bgcolor="'.$couleur_probleme2.'"';
                $titleErreursDateDebAbon.='<b>Problème (Ref.'.$data["RefFiche"].'):</b> Date de \'a facturer au\' est actuellement de +'.$diffAFacturerDebAbo.' jours après la date de début d\'abonnement';
                $erreur_ligne2++;
			}


			//colone Date de fin de l'abonnement
			$bg_colorDateFinAbon="";
            $dateDebAboTmp = strtotime($data["DateDebAbon"]);
			$dateFinAboTmp = strtotime($data["DateFinAbon"]);
			$diffFinAboDebAbo = round ( ($dateFinAboTmp - $dateDebAboTmp)/(60*60*24) );
			$titleErreursDateFinAbon='';
			if ( !empty($data["DateFinAbon"]) && ( ( $diffFinAboDebAbo < 364 ) || ( $diffFinAboDebAbo > 367 ) ) ) {
                $bg_colorDateFinAbon='bgcolor="'.$couleur_probleme2.'"';
                $diffNbMoisAbonnement=$diffFinAboDebAbo/30.5;
				$titleErreursDateFinAbon.='<b>Problème (Ref.'.$data["RefFiche"].'):</b> Période d\'abonnement de '.(int)$diffFinAboDebAbo.' jours. (La durée d\'un abonnement doit être égale à 12 mois)';
                $erreur_ligne2++;
			}
			//Fin des vérifications diverses
			///////////////////////////////////////////////////////////////////////////////////////////////////////////


			//condition d'affichage de la ligne, et affichage de la ligne
			/* 	CAT20080604 Les conditions s'accumulent... mais je tiens à dire pour ma défense que pour faire ce qui est demandé
							dans le ticket 2316 (tout en bas) j'avais le choix entre ça ET faire un système d'ajout dynamique de filtre
							sur scripts/Filtre/Filtres.class.php pour cumuler les condition du type:
							champs LIKE 'a' OR champs LIKE 'b' OR etc...
							j'ai choisi la premiere, la deuxième s'imposera peut-etre plus tard...
			*/
			$affiche_ligne=true;
			if(		(	(	$liste_elem=="defaut"
					 	|| 	$type_recharge=="mail_rose"
						|| $type_recharge=="FADeffectueux"
						)
					&& $erreur_ligne+$erreur_ligne2==0 // Correction d'un oubli.
					)
				||	($type_recharge=="propal_rouge_a_valider" && $erreur_ligne2==0)
				||	($type_recharge=="propal_a_valider" && $erreur_ligne2>0)
				|| 	(	$type_recharge=="identification_non_reabo"
					&& 	(	$data["StatuCom"]=="Abonné"
						||	$data["StatuCom"]=="Abandon"
						||	($data["NonReabo"]!="RetardPaiement" && $data["NonReabo"]!="")
						)
					)
			  ){
				$affiche_ligne=false;
			}

			if($affiche_ligne){

				$cptReel++;

				////////////////////////////////////////////////////////////////////////////////////////////
				//initialisation diverses //////////////////////////////////////////////////////////////////
				////////////////////////////////////////////////////////////////////////////////////////////
				$Afacturer=true;
				if(isset($data["NdeFacture"]) && $data["NdeFacture"]>0){
					$Afacturer=false;
				}

				$prix=(($data["Prix"]*(100-$data["Remise"]))/100) - $data["PreviousInvoiceAmount"];
				if(!$Afacturer){
					if($data["EuroDolar"]==""){$total_abo_euro+=$prix;}
					elseif($data["EuroDolar"]=="USD"){$total_abo_dollar+=$prix;}
				}
				$total_ligne=$prix;

				$prix_pub=($data["PrixPub"]*(100-$data["RemisePub"]))/100;
				if(!$Afacturer){
					if($data["EuroDolar"]==""){$total_pub_euro+=$prix_pub;}
					elseif($data["EuroDolar"]=="USD"){$total_pub_dollar+=$prix_pub;}
				}
				$total_ligne+=$prix_pub;
				if(!$Afacturer){
					if($data["EuroDolar"]==""){$total_autre_euro+=$data["PrixAutre"];}
					elseif($data["EuroDolar"]=="USD"){$total_autre_dollar+=$data["PrixAutre"];}
				}
				if($data["PrixAutre"]=="0.00"){$prix_autre="";}
				else{$prix_autre=$data["PrixAutre"];}
				$total_ligne+=$data["PrixAutre"];

				if(!$Afacturer){
					if($data["EuroDolar"]==""){$total_euro+=$total_ligne;}
					elseif($data["EuroDolar"]=="USD"){$total_dollar+=$total_ligne;}
				}
				else{
					if($data["EuroDolar"]==""){$total_nonsolde_euro+=$total_ligne;}
					elseif($data["EuroDolar"]=="USD"){$total_nonsolde_dollar+=$total_ligne;}
				}

				$stva="non";
				if($data["STVA"]==-1){$stva="oui";}

				$total_ttc="";
				if (mb_strtolower($data["RefPaysMM"], PROJECT_CHARSET) == 76) {
                                        $total_ttc = ($total_ligne * (1 + $data['TauxTVA']));
					$total_ttc="<br />".$total_ttc." ".$data["EuroDolar"]." (TTC)";
				}

				if($data["FacturePapier"]==0){$FacturePap="non";}
				else{$FacturePap="oui";}

				$nbProd = (!empty($data["NbProd"]) && $data["NbProd"]!="0.00") ? $data['NbProd'].' prod.' : 'pas de produit';
				$nbProdOffert = (!empty($data["NbProdOffert"])&&$data["NbProdOffert"]!="0.00") ? $data['NbProdOffert'].' prod.' : 'pas de produit offert';
				$remise = (!empty($data["Remise"]) && $data["Remise"]!="0.00") ? $data["Remise"].'%' : 'pas de remise';
				$prixAffiche = (!empty($data["Prix"]) && $data["Prix"]!="0.00") ? $data["Prix"].$data["EuroDolar"] : '0'.$data["EuroDolar"];
				$nbAffiche = (!empty($data["NbAfich"]) && $data["NbAfich"]!="0.00") ? $data["NbAfich"] : '';
				$remisePub = (!empty($data["RemisePub"]) && $data["RemisePub"]!="0.00") ? ''.$data["RemisePub"].'%' : '';
				$prixPub=(!empty($data["PrixPub"]) && $data["PrixPub"]!="0.00") ? ''.$data['PrixPub'].$data['EuroDolar'] : '';
				$societeFact = (isset($data["SociétéFact"]) ? $data["SociétéFact"].'<br />' : '');
				//$paysFact = isset($data["PaysFact"]) ? $data["PaysFact"] : '';
				$paysFact = isset($data["C_Fr"]) ? $data["C_Fr"] : '';

				$nomContactFacture = isset($data["EnvoiFactureNomContact"]) ? $data["EnvoiFactureNomContact"].'<br />' : '';
				$emailContactFacture = isset($data["EnvoiFactureEMail"]) ? str_replace(array(',',';'), array(', ',', '),$data["EnvoiFactureEMail"]) : '';

				$statutCom = empty($data["StatuCom"]) ? "&nbsp;" : $data["StatuCom"];
				$nbMaxRem = 260;
				$remarquesFactu = mb_substr($data['RemarquesFactu'], 0, $nbMaxRem, PROJECT_CHARSET) . (mb_strlen($data['RemarquesFactu'], PROJECT_CHARSET)>$nbMaxRem ? '...' : '');
				if(isset($data["NdeFacture"]) && $data["NdeFacture"]>0){
					$nDeFacture =  '
						<br />
						<a href="/private/voir_facture.php?NdeFacture='.$data['NdeFacture'].'" target="_blank"><font color="white">
							HTML
						</font></a>
						&nbsp
						<a href="/private/voir_facture.php?NdeFacture='.$data['NdeFacture'].'&sortie=PDF" target="_blank"><font color="white">
							PDF
						</font></a>';
					$nDeFacture2='
					 	<a href="mail_facture.php?typeFacture=Facture&Envoi_checked[]='.$data['NdeFacture'].'_'.$data['NumPF'].'" target="_blank"><font color="white">
							Envoyer par mail
						</font></a>
						<br />
						<a href="mail_facture.php?typeFacture=Facture&Envoi_checked[]='.$data['NdeFacture'].'_'.$data['NumPF'].'&envoi_mail=test" target="_blank"><font color="white">
							Envoyer pour test
						</font></a>';
					$nDeFacture3='
						<a href="mail_facture.php?typeFacture=RelPaiement&Envoi_checked[]='.$data['NdeFacture'].'_'.$data['NumPF'].'" target="_blank"><font color="white">
							Envoyer relance
						</font></a>
						<br />
						<a href="mail_facture.php?typeFacture=RelPaiement&Envoi_checked[]='.$data['NdeFacture'].'_'.$data['NumPF'].'&envoi_mail=test" target="_blank"><font color="white">
							Envoyer relance pour test
						</font></a><br />';
				}

				////////////////////////////////////////////////////////////////////////////////////////////
				//Ligne du tableau ////////////////////////////////////////////////////////////////////
				////////////////////////////////////////////////////////////////////////////////////////////
				$out.= '
		<tr '.(($erreur_ligne+$erreur_ligne2>0) ? 'bgcolor="#6286F8"' : '').'
			'.$objMenuSelec->AddDivMenu().'
			id="'.$data['NdeFacture'].'_'.$data['NumPF'].'"
			align="center">

			<td align="left">
				<span id="ancre_'.$data['NumPF'].'"></span>
				<input 	type="button"
						value="Modifier"
						style="width:80px;"
						disabled="disabled"
						onclick="javascript:window.open(\'modif_facture.php?NumdePF='.$data["NumPF"].'\',\'Modifie_NumdePF_'.$data["NumPF"].'\',\'menubar=no, status=no, scrollbars=yes, resizable=yes, \'+centered_param(500,760))"/>
				<br />
				<input 	type="button"
						name="scriptExcel"
						style="width:80px;"
						id="boutonAccess_'.$data['NdeFacture'].'_'.$data['NumPF'].'"
						value="ACCESS"
						onclick="OuvreAccess(\'Francois\', \''.$data["RefFiche"].'\');"/>
				</td>
			<td >
				<b>'.$actionCheckBox.'</b><br />
				<input 	type="checkbox"
						name="Envoi_checked[]"
						value="'.$data['NdeFacture'].'_'.$data['NumPF'].'"
						id="Envoi_checked_'.$data['NdeFacture'].'_'.$data['NumPF'].'"
						'.(($forceRequeteSansFiltre || $_REQUEST['liste_elem']=='identNoRea') ? ' disabled ' : '').'/>
				<input 	type="hidden"
						name="erreurBlocantMajCommercialeSur_'.$data['NdeFacture'].'_'.$data['NumPF'].'"
						id="erreurBlocantMajCommercialeSur_'.$data['NdeFacture'].'_'.$data['NumPF'].'"
						value="'.(($erreurBlocantMajCommerciale) ? '1' : '0').'" /></td><!-- Sélectionner/envoyer facture-->
            <td >'.$data['RefFiche'].'</td>
            <td > '.$data['NomSociete'].'</td><!-- Société abonnée-->
            <td > '.( empty($data["AssoComFr"]) ? "&nbsp;" : $data["AssoComFr"] ).'</td><!-- AssoCommFr-->
            <td > '.( empty($data["AssoCom"]) ? "&nbsp;" : $data["AssoCom"] ).'</td><!-- AssoComm-->
            <td '.$bg_colorFaDu.' '.$objSimuleTitle->getMouseFunctions($titleErreursFaDu, 500, false).'>
                '.transform_date($data["DateFA"]).' </td><!-- FA du-->
            <td>'.transform_date($data["AFacture"]).'</td><!-- A facturer au-->
            <td '.$bg_colorDateButoir.'
                '.$objSimuleTitle->getMouseFunctions($titleErreursDateButoir, 500, false).'>
                '.transform_date($data["DateButoir"]).' </td><!-- Echéance paiement-->
            <td>'.$data["DelaiSupplementaire"].' </td><!-- Délai supplémentaire-->
            <td > '.$data['NumPF'].'</td><!-- Réf propal-->
            <td '.$bg_colorAboReabo.' '.$objSimuleTitle->getMouseFunctions($titleErreursAboReabo, 500, false).'>
                '.$data["Reabon"].' </td>'./* Abo réabo */'
            <td > '.$data["ZoneGeoAbo"].'</td><!-- ZoneGeoAbo-->
            <td> '.$nbProd.'</td><!-- Nombre de produits-->
            <td> '.$nbProdOffert.'</td><!-- Nombre de produits offerts-->
            <td '.$bg_colorDateDebAbon.' '.$objSimuleTitle->getMouseFunctions($titleErreursDateDebAbon, 500, false).'>
                '.transform_date($data["DateDebAbon"]).' </td><!-- Début abonnement -->
            <td '.$bg_colorDateFinAbon.' '.$objSimuleTitle->getMouseFunctions($titleErreursDateFinAbon, 500, false).'>
                '.transform_date($data["DateFinAbon"]).' </td><!-- Fin abonnement-->
            <td > '.$data["RemarqueAbo"].'</td><!-- Remarques abonnement -->
            <td '.$bg_colorPrix.' '.$objSimuleTitle->getMouseFunctions($titleErreursPrix, 500, false).'> '.$prixAffiche.'</td><!-- Prix -->
            <td '.$bg_colorRemise.' '.$objSimuleTitle->getMouseFunctions($titleErreursRemise, 500, false).'> '.$remise.'</td><!-- Remise -->

            <td '.$bg_colorEuropeDevise.' '.$objSimuleTitle->getMouseFunctions($titleErreursEuropeDevise, 500, false).'>
                '.$total_ligne.' '.$data['EuroDolar'].' (HT)'.$total_ttc.'</td><!-- Total abonnement et devise-->

            <td '.$bg_colorCASupp.' '.$objSimuleTitle->getMouseFunctions($titleErreursCASupp, 500, false).' align="left" valign="middle"><ul>
                <li>'.$data["CASuppReabo"].'</li>
                <li>'.$data["NumFactPrecedent"].'</li>
                <li>'.$data["CASuppReaboRem"].'</li>
            </ul></td><!-- CASupp-->
			<td > '.$data['NumPF'].'</td><!-- Réf propal-->
            <td '.$bg_colorRemisePub.' '.$objSimuleTitle->getMouseFunctions($titleErreursRemisePub, 500, false).' align="left" valign="middle">
                <ul><li>'.$nbAffiche.'</li>
                <li>'.$remisePub.'</li>
                <li>'.$prixPub.'</li></ul></td><!-- Pub -->
            <td> '.$data["EmplacePub"].'</td><!-- Pub emplacement -->
            <td> '.$data["RubriquePub"].'</td><!-- Pub rubrique -->
            <td> '.$remarquesFactu.'</td><!-- Remarques factu -->
            <td> '.$prix_autre.'</td><!-- prix autre -->
			<td>
				'.$data['NdeFacture'].'
				'.$nDeFacture.'</td><!-- Numéro de facture-->
			<td>'.transform_date($data["ValidDirCom"]).'</td><!-- Validée par le dir com le-->
            <td> '.transform_date($data['DateFacture']).'</td><!-- Date facture -->
            <td> '.transform_date($data['DateEnvoiFacture']).' </td><!-- Date envoi -->
            <td> '.$data['DatePayement'].'</td><!-- Soldé au -->
            <td '.$bg_colorCR1et2.' '.$objSimuleTitle->getMouseFunctions($titleErreursCR1et2, 500, false).'> '.( ($data['ConditionReglement1']=="-1") ? "dérogatoire" : $data['ConditionReglement1'] ).' </td><!-- C R 1 -->
            <td '.$bg_colorCR1et2.' '.$objSimuleTitle->getMouseFunctions($titleErreursCR1et2, 500, false).'> '.$conditionReglement2Array[$data['ConditionReglement2']].' </td><!-- C R 2 -->
            <td> '.$data['ModeDeRegl'].'</td><!-- Réglement -->
            <td> '.$societeFact.'</td><!-- Societe a facturer -->
            <td '.$bg_colorPays.' '.$objSimuleTitle->getMouseFunctions($titleErreursPays, 500, false).'>'.$paysFact.' </td><!-- Pays de facturation -->
            <td '.$bg_colorSTVA.' '.$objSimuleTitle->getMouseFunctions($titleErreursSTVA, 500, false).'>
                '.$stva.' </td><!-- Sans TVA -->
            <td '.$bg_colorPaysFact.' '.$objSimuleTitle->getMouseFunctions($titleErreursPaysFact, 500, false).'>
                '.$data['NumTVA'].' </td><!-- N° TVA -->
            <td '.$bg_colorLangue.' '.$objSimuleTitle->getMouseFunctions($titleErreursLangue, 500, false).'>
                '.$data['Language'].' </td><!-- Langue -->
            <td > '.transform_date($data['DateRapFacture']).'</td><!-- Date du premier rappel-->
            <td > '.transform_date($data['DateRapFacture_2']).'</td><!-- Date du second rappel-->
            <td > '.transform_date($data['DateRapFacture_3']).'</td><!-- Date du troisieme rappel -->
            <td > '.transform_date($data['DateRapFacture_4']).'</td><!-- Date du quatrieme rappel -->
            <td> '.$data['NonReabo'].'</td><!-- Non réabo-->
            <td> '.$data['NonReaboAssoCom'].'</td><!-- Non réabo assocom-->
            <td> '.transform_date($data["DateNonReabo"]).'</td> <!-- DateNonReabo-->

			<td >
				<input 	type="hidden"
						id = "facturePap_'.$data['NdeFacture'].'"
						name="facturePap_'.$data['NdeFacture'].'"
						value="'.$FacturePap.'" /></td><!-- Filtrer -->
		</tr>
				';



				////////////////////////////////////////////////////////////////////////////////////////////
				//Ligne du mini tableau ////////////////////////////////////////////////////////////////////
				////////////////////////////////////////////////////////////////////////////////////////////
				$miniTab.= '
		<tr style="height:10px; cursor:hand;"
			'.(($erreur_ligne+$erreur_ligne2>0) ? 'bgcolor="#6286F8"' : '').'
			onclick=" forceCacheTitle(); setScrollTop(\'ancre_'.$data['NumPF'].'\', '.$hauteurEnTete.');"
			onmouseover="document.getElementById(\'miniTab_'.$data['NumPF'].'\').style.backgroundColor=\'red\';"
			onmouseout="document.getElementById(\'miniTab_'.$data['NumPF'].'\').style.backgroundColor=\'\';"
			>

			<!-- HORS REPERE -->
			<td id="miniTab_'.$data['NumPF'].'">'.$data['NumPF'].'</td>
			<!-- /HORS REPERE -->
			<td></td>
			<td></td>
            <td></td> <!-- AssoComFR -->
			<td ></td>
			<td '.$bg_colorFaDu.'></td>
            <td></td>
            <td '.$bg_colorDateButoir.'></td>
            <td></td>
            <td></td>
            <td '.$bg_colorAboReabo.'></td>
            <td></td>
			<td></td>
			<td></td>
            <td '.$bg_colorDateDebAbon.'></td>
            <td '.$bg_colorDateFinAbon.'></td>
            <td></td>
            <td '.$bg_colorPrix.'></td>
            <td '.$bg_colorRemise.'></td>
            <td '.$bg_colorEuropeDevise.'></td>
            <td '.$bg_colorCASupp.'></td>
            <td></td>
            <td '.$bg_colorRemisePub.'></td>
            <td></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
            <td></td>
			<td></td>
            <td '.$bg_colorCR1et2.'></td>
            <td '.$bg_colorCR1et2.'></td>
			<td></td>
			<td></td>
            <td '.$bg_colorPays.'></td>
            <td '.$bg_colorSTVA.'></td>
            <td '.$bg_colorPaysFact.'></td>
            <td '.$bg_colorLangue.'></td>
            <td></td>
			</tr>';
			}
		}
	}




	if(trim($out)=='') $out = '<tr style="display:none"><td colspan="'.$nbColones.'"></td></tr>';
	if($miniTab==''){
		$miniTab = 'aucun résultat à afficher';
	}
	else{
		$miniTab = '
			<b>Double-Cliquer</b> pour garder cette petite fenetre ouverte et choisir une ligne à afficher<br />
			<table border=1 style="width:100%; border:1px solid white;">
				<col width="*"/>
				'.str_repeat('<col width="10px"/>', $nbColones).'
				'.$miniTab.'
			</table>';
	}
	//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	//AFFICHAGE
	//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$outilFacture->sendFeedback('Visu interface. ('.$libFiltre.' requete: '.$coloredQuery.')', 'logDiscret');
	echo '
	<b>Requete rapide:</b>

	<input 	type="button"
			onclick="javascript:recharge(\'requeteRapide_1\');"
			value="Seulement les factures de l\'année en cours"
			style="font-size:10px; width:280px; background:#F3F3F3;"/>
	<br />
	<table><tr><td style="color:#7777FF; white-space:nowrap;" >
		<small>
			<b>REQUETE PAYS</b>: '.$query_paysmm.'<br />
			<b>REQUETE UTILISEE</b>: '.$coloredQuery.'<br />
		</small>
	</td></tr></table>
	<div 	id="divAuDessusDesTableaux"
			style="position:relative; width:'.$widthGrandePage.'px; padding-bottom:'.$hauteurEnTete.'px; "><!-- grandeDiv -->

		<b>'.$cptReel.'</b> lignes affichées
		-
		<span '.$objSimuleTitle->getMouseFunctions($docTotale, false, false).'
				style="cursor:pointer;">
			<img width="16" height="16" src="/images_'.Application::getSiteId().'/2ai/help.gif" alt="loupe" />
			voir la légende
		</span>

		-
		<span '.$objSimuleTitle->getMouseFunctions($miniTab, false, false).'
			style="cursor:pointer;">
			<img width="16" height="16" src="/images_'.Application::getSiteId().'/2ai/loupe2.gif" alt="loupe" />
			vue d\'ensemble
		</span>
	</div>


	<table 	id="leTableauMobileVerticalement"
			border="1"
			cellpadding="2"
			style="width:'.$widthGrandePage.'px;">
		'.$widthCols.'
		'.$ligneDuHaut.'
	</table>

	<table  id="leTableauGeneral"
			cellpadding="2"
			border="1"
			style="width:'.$widthGrandePage.'px;">
		'.$widthCols.'
		'.$out.'
	</table>

	<br />
	';
	//-----------------------------------------------------------------------------------------------------------------------------


	//////////////////////////////////////////////////////////////////////////////////////////
	//traitement des totaux et affichage du tableau récapitulatif
	//////////////////////////////////////////////////////////////////////////////////////////
	echo '
	<div  align="center">
		<button onclick="javascript:document.getElementById(\'select_facture\').submit();" style="width:90px; ">
			<img width="25" height="23" src="/images_'.Application::getSiteId().'/2ai/compute.gif" border="0" alt="Réinitialiser" style="vertical-align:middle;background:#F3F3F3;"/>
			<span style="vertical-align:middle;font-size:10px;">Recalculer</span>
		</button>
	</div>
	<br />
	<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; border-color:#FFFFFF;"  width="50%">';
	if(isset($_REQUEST["taux_change"]) && !empty($_REQUEST["taux_change"])){
		$taux_change=$_REQUEST["taux_change"];
	}
	else{
		$taux_change=1.40;
	}
	$total=$total_euro+($total_dollar/$taux_change);
	$total_nonsolde=$total_nonsolde_euro+($total_nonsolde_dollar/$taux_change);
	$total_abo=$total_abo_euro+($total_abo_dollar/$taux_change);
	$total_pub=$total_pub_euro+($total_pub_dollar/$taux_change);
	$total_autre=$total_autre_euro+($total_autre_dollar/$taux_change);
	echo '
		<tr align="center" >
			<td></td>
			<td><b></b></td>
			<td><b>USD</b></td>
			<td><b> + (USD/<input type="text" name="taux_change" value="'.$taux_change.'" size="5" />)</b></td>
		</tr>
		<tr align="center">
			<td align="right"><b>Total Facturé HT</b></td>
			<td><b>'.number_format($total_euro, 0, ',', ' ').'</b></td>
			<td><b>'.number_format($total_dollar, 0, ',', ' ').'</b></td>
			<td><b>'.number_format($total, 0, ',', ' ').'</b></td>
		</tr>
		<tr align="center">
			<td align="right">Total Abo HT</td>
			<td>'.number_format($total_abo_euro, 0, ',', ' ').'</td>
			<td>'.number_format($total_abo_dollar, 0, ',', ' ').'</td>
			<td>'.number_format($total_abo, 0, ',', ' ').'</td>
		</tr>
		<tr align="center">
			<td align="right">Total Pub HT</td>
			<td>'.number_format($total_pub_euro, 0, ',', ' ').'</td>
			<td>'.number_format($total_pub_dollar, 0, ',', ' ').'</td>
			<td>'.number_format($total_pub, 0, ',', ' ').'</td>
		</tr>
		<tr align="center">
			<td align="right">Total Autre HT</td>
			<td>'.number_format($total_autre_euro, 0, ',', ' ').'</td>
			<td>'.number_format($total_autre_dollar, 0, ',', ' ').'</td>
			<td>'.number_format($total_autre, 0, ',', ' ').'</td>
		</tr>
		<tr align="center" bgcolor="#000000">
			<td align="right">Total non soldé HT</td>
			<td>'.number_format($total_nonsolde_euro, 0, ',', ' ').'</td>
			<td>'.number_format($total_nonsolde_dollar, 0, ',', ' ').'</td>
			<td>'.number_format($total_nonsolde, 0, ',', ' ').'</td>
		</tr>
	</table>
	';


	//////////////////////////////////////////////////////////////////////////////////////////
	// Serie de panneaux du bas de page (bouton Etape 1, Etape 2, etc. )
	//////////////////////////////////////////////////////////////////////////////////////////
	?>
	<br /><br /><br />

	<div class="moitie FloatGauche titre">
		FA à valider par le directeur commercial<br /><hr />
		<div 	id="sousDivDirCom" class="txt" style="padding:10px;">
			<table  style="width:100%;" class="txt">
                <tr >
                    <td width="80px">
                        <input  type="button"
                                onclick="recharge('CASupp_a_saisir');"
                                value="Etape 1"
                                <?=$objSimuleTitle->getMouseFunctions($aide_propal_CASupp_a_saisir, 600, false);?>
                                class="bouton"
                                />
                    </td>
                    <td>
                        Liste tous les FA avec CASupp &agrave; saisir
                        <?=getImageSiAssertTrue('CASupp_a_saisir'==$type_recharge)?>
                    </td>
                </tr>
				<tr >
					<td width="80px">
						<input 	type="button"
								onclick="recharge('propal_rouge_a_valider');"
								value="Etape 2"
								<?=$objSimuleTitle->getMouseFunctions($aide_propal_rouge_a_valider, 600, false);?>
								class="bouton"
								/>
					</td>
					<td>
						<?=$lib_propal_rouge_a_valider?>
						(<span 	<?=$objSimuleTitle->getMouseFunctions($docRouge, 600, false);?>
								style="cursor:pointer; text-decoration:underline; color:blue;"
								onclick="javascript:w = window.open('/private/facture/doc_verif_facture.php?txt=docRouge', 'doc', 'resizable=yes, '+centered_param(650,300)); w.focus();">rouges</span>)
                    	<?=getImageSiAssertTrue('propal_rouge_a_valider'==$type_recharge)?>
					</td>
				</tr>
				<tr >
					<td>
						<input 	type="button"
								onclick="recharge('propal_a_valider');"
								value="Etape 3"
								<?=$objSimuleTitle->getMouseFunctions($aide_propal_a_valider, 600, false);?>
								class="bouton"
								/>
					</td>
					<td><?=$lib_propal_a_valider?><?=getImageSiAssertTrue('propal_a_valider'==$type_recharge)?></td>
				</tr>
			</table>
			<table  style="width:100%;" class="txt">
				<tr >
					<td>
						<input 	type="button"
								onclick="valideFA();"
								style="	width:100%; color:white; background-color:<?=$couleurBouton?>; "
								value="Validation des FA sélectionnés"
								<?=$objSimuleTitle->getMouseFunctions($aide_valideFA, 600, false);?>
								class="boutonSansTaille"
								/>
					</td>
					<td valign="middle"> &nbsp; par le directeur commercial (m.a.j. ValidDirCom)</td>
				</tr>
			</table>
		</div>
	</div>



	<div class="moitie FloatDroit titre"	>
		Identification NonRéabo<br /><hr />
		<div id="sousDivIdentNoRea" class="txt" style="padding:10px;">
			<table  style="width:100%;" class="txt">
				<tr >
					<td width="80px">
						<input 	type="button"
								onclick="recharge('identification_non_reabo');"
								value="Filtre 1"
								<?=$objSimuleTitle->getMouseFunctions('', 600, false);?>
								class="bouton"
								/>
					</td>
					<td>
						<?=$lib_identification_non_reabo?>
						<?=getImageSiAssertTrue('identification_non_reabo'==$type_recharge)?>
					</td>
				</tr>
				<tr >
					<td>
						<input 	type="button"
								onclick="recharge('identification_non_reabo_abonnes');"
								value="Filtre 2"
								<?=$objSimuleTitle->getMouseFunctions('', 600, false);?>
								class="bouton"
								/>
					</td>
					<td><?=$lib_identification_non_reabo_abonnes?>
						<?=getImageSiAssertTrue('identification_non_reabo_abonnes'==$type_recharge)?>
                    </td>
				</tr>
			</table>
		</div>
	</div>

	<div style="clear:both"></div>



	<div class="titre">
		Transformer les factures<br /><hr />

		<div id="sousDivTransformerFacture" class="txt" style="padding:10px;margin-bottom:10px;">
			<table style="width:100%;" class="txt">
				<tr >
					<td width="80px">
						<input 	type="button"
								onclick="recharge('FADeffectueux');"
								value="Etape 1"
								class="bouton"
								<?=$objSimuleTitle->getMouseFunctions($docTotale, 700, false);?>
								/>
					</td>
					<td><?=$lib_FADeffectueux?>
						<?=getImageSiAssertTrue('FADeffectueux'==$type_recharge)?>
                    </td>
				</tr>
			</table>
		</div>

		<div id="sousDivTransformerFactureEmail" class="moitie FloatGauche txt" style="padding:10px;">

			<table style="width:100%;" class="txt">
				<tr style="height:25px"><td colspan="2" align="center" valign="top"><b>Factures email</b><hr /></td></tr>
				<tr>
					<td width="80px">
						<input 	type="button"
								onclick="recharge('mail');"
								value="Etape 1"
								class="bouton"
								<?=$objSimuleTitle->getMouseFunctions($aide_fa_a_valider, 700, false);?>
								/>
					</td>
					<td><?=$lib_mail?>
						<?=getImageSiAssertTrue('mail'==$type_recharge)?>
                    </td>
				</tr>
				<tr>
					<td colspan="2"	>
						<input 	type="button"
								style="width:100%;  color:white; background-color:<?=$couleurBouton?>;text-align:left;padding-left:12px;"
								onclick="transform_fa();"
								value="Etape 2 - Transformer les FA sélectionnés en factures"
								<?=$objSimuleTitle->getMouseFunctions($aide, 700, false);?>
								/>
					</td>
				</tr>
				<tr>
					<td>
						<input 	type="button"
								onclick="if(confirm('Etes vous sur de vouloir envoyer les factures aux clients? pour de faux ;-)')){envoi_mail('TestFacture');}else{return false;}"
								value="Etape 3"
								class="bouton"
								<?=$objSimuleTitle->getMouseFunctions($aide2test, 700, false);?>
								/>
					</td>
					<td>Envoyer par mail les factures <b>TEST</b> (copiefacture@directindustry.com)</td>
				</tr>
				<tr>
					<td colspan="2">
						<input 	type="button"
								onclick="if(confirm('Etes vous sur de vouloir envoyer les factures aux clients?')){envoi_mail('Facture');}else{return false;}"
								value="Etape 4 - Envoyer par mail les factures"
								style="width:100%; color:white; background-color:<?=$couleurBouton?>;text-align:left;padding-left:12px;"
								<?=$objSimuleTitle->getMouseFunctions($aide2, 700, false);?>
								/>
					</td>
				</tr>
			</table>
		</div>

		<div id="sousDivTransformerFacturePapier" class="moitie FloatDroit txt" style="padding:10px;">
			<table style="width:100%;" class="txt">
				<tr style="height:25px">
					<td colspan="2" align="center" valign="top"><b>Factures papier</b><hr /></td>
				</tr>
				<tr>
					<td width="80px">
						<input 	type="button"
								onclick="recharge('poste');"
								value="Etape 5"
								class="bouton"
								/></td>
					<td><?=$lib_poste?>
						<?=getImageSiAssertTrue('poste'==$type_recharge)?>
                    </td>
				</tr>
				<tr>
					<td colspan="2" >
						<input 	type="button"
								onclick="transform_fa();"
								value="Etape 6 - Transformer les FA selectionnés en facture"
								style="width:100%; color:white; background-color:<?=$couleurBouton?>; text-align:left;padding-left:12px;"
								<?=$objSimuleTitle->getMouseFunctions($aide, 700, false);?>
								/></td>
				</tr>
				<tr>
					<td colspan="2" >
						<input 	type="button"
								onclick="visualiser_pdf('papier', '1', 'originale');"
								value="Etape 7 - Imprimer les factures (format facture papier)"
								style="width:100%; color:white; background-color:<?=$couleurBouton?>; text-align:left;padding-left:12px;"
								<?=$objSimuleTitle->getMouseFunctions($aide3, 600, false);?>
								/></td>
				</tr>
			</table>
		</div>
		<div style="clear:both"></div>

	</div>




	<div class="titre" >
		Impression des factures<br /><hr />
		<div id="sousDivImprimeFacture" class="FloatGauche moitie txt" style="padding:10px;">
			<table class="txt" style="width:100%">
				<tr>
					<td width="80px">
						<input 	type="button"
								onclick="visualiser_pdf('all', '0', '');"
								class="bouton"
								value="Imprimer"
								/></td>
					<td>Imprimer les factures cochées au format pdf</td>
				</tr>
				<tr>
					<td>
						<input 	type="button"
								onclick="recharge('visualiser');"
								class="bouton"
								value="Impr. du "
								/></td>
					<td>
						<input 	type="text"
								name="date_impression_compta"
								value="<?php echo $today;?>"
								size="7"
								/>
						Impression des factures du jour indiqué au format pdf
						<?=getImageSiAssertTrue('visualiser'==$type_recharge)?>
                        </td>
				</tr>
			</table>
		</div>
		<div style="clear:both"></div>

	</div>




	<div class="titre">
		Relances des factures <?
			if( defined('ACTIVE_TEST_CDC_FACTURES') && ACTIVE_TEST_CDC_FACTURES === true ){
				echo '<span style="font-weight:bold; font-size:large; color:red">MODE TEST EN COURS</span>';
			}
		 ?><br /><hr />

		<div style="clear:both"></div>

		<hr />

		<div id="sousDivRelanceFacture" class="FloatGauche moitie txt" style="padding:10px;margin-bottom:10px;">
			<table class="txt" style="width:100%">
				<tr>
					<td align="center" colspan="2">
						<b>Relance 1: "Relance de paiement n°1"</b><hr />
						<div id="divNbRelance1" class="divNbRelance">
							<img 	src="http://<?=make_url_site($l,"img")?>/images_<?=Application::getSiteId()?>/2ai/wait24trans.gif?<?=time()?>"
									alt="chargement..."/>
						</div>
					</td>
				</tr>
				<tr>
					<td width="80px">
						<input 	type="button"
								class="bouton"
								onclick="recharge('relance_niveau_1');"
								value="Etape 1"
								<?=$objSimuleTitle->getMouseFunctions($docRelNiv1, 700, false);?>
								/></td>
					<td><?=$lib_relance_niveau_1?>
						<?=getImageSiAssertTrue('relance_niveau_1'==$type_recharge)?>
                    </td>
				</tr>
				<tr>
					<td>
						<input 	type="button"
								class="bouton"
								onclick="if(confirm('Etes vous sur de vouloir envoyer le mail de premiere relance de paiement aux sociétés sélèctionnées?')){document.getElementById('numRapFacture').value = '1'; envoi_mail('RelanceGraduee');}else{return false;}"
								value="Etape 2"
								<?=($type_recharge!='relance_niveau_1' ? 'disabled="disabled"' : '')?>
								<?=$objSimuleTitle->getMouseFunctions($docEnvNiv1, 700, false);?>
								/></td>
					<td>Envoyer par mail les relances niveau 1</td>
				</tr>
			</table>
		</div>
		<div style="clear:both"></div>


		<div id="sousDivRelanceFacture2" class="FloatGauche moitie txt" style="padding:10px;margin-bottom:10px;">
			<table class="txt" style="width:100%">
				<tr>
					<td align="center" colspan="2">
						<b>Relance 2: "Relance de paiement n°2"</b><hr />
						<div id="divNbRelance2" class="divNbRelance">
							<img 	src="http://<?=make_url_site($l,"img")?>/images_<?=Application::getSiteId()?>/2ai/wait24trans.gif?<?=time()?>"
									alt="chargement..."/>
						</div>
					</td>
				</tr>
				<tr>
					<td width="80px">
						<input 	type="button"
								class="bouton"
								onclick="recharge('relance_niveau_2');"
								value="Etape 1"
								<?=$objSimuleTitle->getMouseFunctions($docRelNiv2, 700, false);?>
								/></td>
					<td><?=$lib_relance_niveau_2?>
						<?=getImageSiAssertTrue('relance_niveau_2'==$type_recharge)?>
                    </td>
				</tr>
				<tr>
					<td>
						<input 	type="button"
								class="bouton"
								onclick="if(confirm('Etes vous sur de vouloir envoyer le mail de DEUXIEME RELANCE de paiement aux sociétés sélèctionnées?')){document.getElementById('numRapFacture').value = '2'; envoi_mail('RelanceGraduee');}else{return false;}"
								value="Etape 2"
								<?=($type_recharge!='relance_niveau_2' ? 'disabled="disabled"' : '')?>
								<?=$objSimuleTitle->getMouseFunctions($docEnvNiv2, 700, false);?>
								/></td>
					<td>Envoyer par mail les relances niveau 2</td>
				</tr>
			</table>
		</div>
		<div style="clear:both"></div>
		<div id="sousDivRelanceFacture3" class="FloatGauche moitie txt" style="padding:10px;margin-bottom:10px;">
			<table class="txt" style="width:100%">
				<tr>
					<td align="center" colspan="2">
						<b>Relance 3: "Relance de paiement n°3"</b><hr />
						<div id="divNbRelance3" class="divNbRelance">
							<img 	src="http://<?=make_url_site($l,"img")?>/images_<?=Application::getSiteId()?>/2ai/wait24trans.gif?<?=time()?>"
									alt="chargement..."/>
						</div>
					</td>
				</tr>
				<tr>
					<td width="80px">
						<input 	type="button"
								class="bouton"
								onclick="recharge('relance_niveau_3');"
								value="Etape 1"
								<?=$objSimuleTitle->getMouseFunctions($docRelNiv3, 700, false);?>
								/></td>
					<td><?=$lib_relance_niveau_3?>
						<?=getImageSiAssertTrue('relance_niveau_3'==$type_recharge)?>
                    </td>
				</tr>
				<tr>
					<td>
						<input 	type="button"
								class="bouton"
								onclick="if(confirm('Etes vous sur de vouloir envoyer le mail de troisième relance de paiement aux sociétés sélèctionnées?')){document.getElementById('numRapFacture').value = '3'; envoi_mail('RelanceGraduee');}else{return false;}"
								value="Etape 2"
								<?=($type_recharge!='relance_niveau_3' ? 'disabled="disabled"' : '')?>
								<?=$objSimuleTitle->getMouseFunctions($docEnvNiv3, 700, false);?>
								/></td>
					<td>Envoyer par mail les relances niveau 3</td>
				</tr>
			</table>
		</div>
		<div style="clear:both"></div>
		<div id="sousDivRelanceFacture4" class="FloatGauche moitie txt" style="padding:10px;margin-bottom:10px;">
			<table class="txt" style="width:100%">
				<tr>
					<td align="center" colspan="2">
						<b>Relance 4: "Relance de paiement n°4"</b><hr />
						<div id="divNbRelance4" class="divNbRelance">
							<img 	src="http://<?=make_url_site($l,"img")?>/images_<?=Application::getSiteId()?>/2ai/wait24trans.gif?<?=time()?>"
									alt="chargement..."/>
						</div>
					</td>
				</tr>
				<tr>
					<td width="80px">
						<input 	type="button"
								class="bouton"
								onclick="recharge('relance_niveau_4');"
								value="Etape 1"
								<?=$objSimuleTitle->getMouseFunctions($docRelNiv4, 700, false);?>
								/></td>
					<td><?=$lib_relance_niveau_4?>
						<?=getImageSiAssertTrue('relance_niveau_4'==$type_recharge)?>
                    </td>
				</tr>
				<tr>
					<td>
						<input 	type="button"
								class="bouton"
								onclick="if(confirm('Etes vous sur de vouloir envoyer le mail de quatrième relance de paiement aux sociétés sélèctionnées?')){document.getElementById('numRapFacture').value = '4'; envoi_mail('RelanceGraduee');}else{return false;}"
								value="Etape 2"
								<?=($type_recharge!='relance_niveau_4' ? 'disabled="disabled"' : '')?>
								<?=$objSimuleTitle->getMouseFunctions($docEnvNiv4, 700, false);?>
								/></td>
					<td>Envoyer par mail les relances niveau 4</td>
				</tr>
			</table>
		</div>
		<div style="clear:both"></div>
		<div id="sousDivRelanceFactureApresNiveau4" class="FloatGauche moitie txt" style="padding:10px;margin-bottom:10px;">
			<table class="txt" style="width:100%">
				<tr>
					<td align="center" colspan="2">
						<b>Fin relances: "Les impayés suite à la relance de niveau 4"</b><hr />
						<div id="divNbRelanceApresNiveau4" class="divNbRelance">
							<img 	src="http://<?=make_url_site($l,"img")?>/images_<?=Application::getSiteId()?>/2ai/wait24trans.gif?<?=time()?>"
									alt="chargement..."/>
						</div>
					</td>
				</tr>
				<tr>
					<td width="80px">
						<input 	type="button"
								class="bouton"
								onclick="recharge('relance_apres_niveau_4');"
								value="Etape 1"
								<?=$objSimuleTitle->getMouseFunctions($docRelNivTous, 700, false);?>
								/></td>
					<td><?=$lib_relance_apres_niveau_4?>
						<?=getImageSiAssertTrue('relance_apres_niveau_4'==$type_recharge)?>
                    </td>
				</tr>
			</table>
		</div>
		<div style="clear:both"></div>


	</div>


</div><!--content-->
	</form>

	<script type="text/javascript">
	<?php
	if(isset($type_recharge)){
		if(		$type_recharge=="mail"
			||	$type_recharge=="poste"
			||	$type_recharge=="relancer"
			||	$type_recharge=="relance_niveau_1"
			||	$type_recharge=="relance_niveau_2"
			||	$type_recharge=="relance_niveau_3"
			||	$type_recharge=="relance_niveau_4"
		){
			echo 'tout_cocher("checked");';
		}
		elseif($type_recharge=="visualiser"){
			echo 'tout_cocher("checked");visualiser_pdf("compta", "0", "");';
		}
	}
	foreach($gestFiltre->getFiltresActifs() as $filtre){
		echo '
		entoure("'.$filtre->getName().'", "/images_'.Application::getSiteId().'/2ai/contact/ok.png");';
	}
	?>
		actualiseLesDivDeRelance();
		start_resteDansEcran("leTableauMobileVerticalement", "vertical", 0, 199, "leTableauGeneral");
        document.documentElement.scrollLeft = <?php echo($myScrollLeft); ?>;
        document.documentElement.scrollTop = <?php echo($myScrollTop); ?>;
    </script>

	<?=$waitSearch->cacher()?>
<br/>
<br/>
<br/>
<br/>
<br/>
<br/>
<br/>
</body>
</html>
