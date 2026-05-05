<?php
/*
 * This interface lists societies to be assigned to outsourcers according to several criteria.
 * Check the wiki for detailed info on these criteria:
 *
 * http://trac.popfactory.fr/directindustry.com/wiki/interface_liensOutsourceurs
 **/
include_once('/home/dirind/www/'.$SITE_NAME.'/restricted/restricted_auth.fun.php');
include_once("/home/dirind/www/".$SITE_NAME."/restricted/helpZone/helpZoneAffichage.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/listeOutSourceurs.inc.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/listeOutSourceurs.const.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/simuleTitle.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/waitSearch.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/Items/Announcer/ItemAnnouncerOutsourcersCollection.class.php");

// On surcharge cette classe pour affichage OUTSOURCING
class helpZoneAffichageBarreMenuBas extends helpZoneAffichage {
    function inTheBalise()
	{
		return "id=\"".$this->getID()."\" onmouseout=\"cacherAide(true);\" onmouseover=\"afficherAideMenuBas('".$this->getID()."');\" onmousemove=\"get_position;afficheDetailAideMenuBas('ladivhelp');\"";
    }
}

// Récupération de la période de mise à jour pour les fiches N.
$NPeriod = NULL;
try {
    // Initialisation du container de l'IoC
    $iocContainer           = IOCManager::getContainerInstance();
    $globalParameterService    = $iocContainer->getComponent('GlobalParameterService');
    $siteId = intval(WebContextManagerImpl::getSiteCommonId());
    $NPeriod = $globalParameterService->getParameterValue(array('parameterName' => 'outSourcersFileNUpdateInterval'), $siteId);
} catch (Exception $e) {
    // Impossible d'initialiser l'IOC ou les différents composants essentiels => envoi de mail()
    require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
    $to      = 'dev-error-prod@virtual-expo.com';
    $subject = "[".Application::getSiteId()."]Erreur d'initialisation de l'IOC";
    $html    = null;
    $text    = "Impossible d'initialiser l'IOC ou les différents composants essentiels dans lib/onlineadvice/OnlineAdviceManager.php (Container IOC et ErrorManager) :\n
        Exception reçue : ".$e->getMessage()."\n
        StackTrace : ".$e->getTraceAsString();
    $moreheader = NULL;
    $format     = 'TXT';
    mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
    throw $e;
}
$NPeriod = intval($NPeriod);

$interfaceControl = new listeOutSourceurs();

$interfaceControl->prepareQueriesFilters();

$interfaceControl->performInterfaceAction();

$interfaceControl->loadAnnouncersForOutsourcers($ordreStatuTech, $NPeriod);

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="<?=$l?>" xml:lang="<?=$l?>">
	<head>
	    <title><?php $interfaceControl->printPageTitle();?></title>
        <meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>"/>
  		<link href="listeOutSourceurs.css" rel="stylesheet" type="text/css"/>
  		<script type="text/javascript" src="XmlHttpGen.js"></script>
        <script type="text/javascript" src="../lib/jquery/releases/jquery.core/jquery-1.4.4.js"></script>
        <script type="text/javascript" src="listeOutSourceurs.js"></script>
        <script type="text/javascript" src="/scripts/win_utils.js"></script>
        <?php
        $interfaceControl->getHeaderJavascript();
		@authenticate_ve_user();
        ?>
	</head>
	<body>
		<?php
			$interfaceControl->displayHelpBubbles();
			$NoteDebug->Calque();
		?>
        <div style="text-align:center;">
            <span style="font-size:16pt;font-weight:bold;"><?php $interfaceControl->printPageTitle(); ?></span><br/>
        </div>
	    <?php

	    $interfaceControl->displayOutsourcersHelpButton();
        echo($interfaceControl->getSimuleTitleDiv());
        if($_GET['interfaceAdmin']) {
        	$interfaceControl->displayAdminInterfacePart($NPeriod);
        }

        //TABLEAU DE RESULTAT
        echo $interfaceControl->getHtmlReinitButton(true);
        echo $interfaceControl->getHtmlPaginator();
        echo $interfaceControl->getInterfaceMainTableHtml();
        echo $interfaceControl->getHtmlActionForm();
        echo $interfaceControl->getHtmlPaginator();
        echo $interfaceControl->getHtmlReinitButton(false);
        ?>
        <div style="padding-bottom:100px;"></div>

        <?php
        	//Fermeture du script de la zone d'aide
        	//fonction propre aux zones d'aides outsourceurs
			echo($interfaceControl->initAideOutsourceurs(false));
			$NoteDebug->Affiche();
		?>
	</body>
</html>

<?php

class listeOutSourceurs {

	private $helpArray;
	private $help1;
	private $help2;
	private $help3;
	private $help4;
	private $help5;
	private $help6;

	private $objSimuleTitle;

	//filters
	private $filtreOutsourceur;
	private $filtreStatuCom;
	private $filtreStatuTech;
	private $filtreAssoTech;
	private $filtreCatDefSite;
	private $filtredossier;
	private $filtreTravail;
	private $filtreIVPN;
	private $orderBy;
	private $nbParPage;
	private $pageActuelle;
	//query filters
	private $whereClauses;

	//results arrays
	private $tabLignesResultat;
	private $tabLignesAffichees;

	//This array will contain all data consolidated when reading result lines
	private $tabExtractedData;

	private $nbTotal;

	private $arrayMAJ;

	function __construct() {

		// déclaration des aides sur les boutons du bas de page
		$this->help1 =new helpZoneAffichage("outsourceurs","btoutsourceurcat","1px solid red");
		$this->help2 =new helpZoneAffichage("outsourceurs","btstatistiques","1px solid red");
		$this->help3 =new helpZoneAffichage("outsourceurs","tabliste","1px solid red");
		$this->help4 =new helpZoneAffichage("outsourceurs","btreinitialiser","1px solid red");
		$this->help5 =new helpZoneAffichage("outsourceurs","listenonfiltre","1px solid red");
		$this->help6 =new helpZoneAffichageBarreMenuBas("outsourceurs","listefiltre","1px solid red");
		$help7 =new helpZoneAffichage("outsourceurs","coltravail","1px solid red");
		$help8 =new helpZoneAffichage("outsourceurs","colsoc","1px solid red");
		$help9 =new helpZoneAffichage("outsourceurs","colinfos","1px solid red");
		$help10=new helpZoneAffichage("outsourceurs","colstatcom","1px solid red");
		$help11=new helpZoneAffichage("outsourceurs","colivpn","1px solid red");
		$help12=new helpZoneAffichage("outsourceurs","colmaj","1px solid red");
		$help13=new helpZoneAffichage("outsourceurs","colstattech","1px solid red");
		$help14=new helpZoneAffichage("outsourceurs","colstatassotech","1px solid red");
		$help15=new helpZoneAffichage("outsourceurs","colcatdefsite","1px solid red");
		$help16=new helpZoneAffichage("outsourceurs","coldossier","1px solid red");
		$help17=new helpZoneAffichage("outsourceurs","colnbidlien","1px solid red");
		$help18=new helpZoneAffichage("outsourceurs","colnbidotexte","1px solid red");
		$help19=new helpZoneAffichage("outsourceurs","colnbpdf","1px solid red");
		$help20=new helpZoneAffichage("outsourceurs","colnbvideo","1px solid red");
		$help21=new helpZoneAffichage("outsourceurs","colnbgim","1px solid red");
		$help26=new helpZoneAffichage("outsourceurs","coloutsourceurassocie","1px solid red");

		$this->helpArray = array( 	0 => $help7,
			1 => $help8, 2 => $help9, 3 => $help10, 4 => $help11,	5 => $help12,
			6 => $help13, 7 => $help14,	8 => $help15, 9 => $help16,	10 => $help17,
			11 => $help18, 12 => $help19, 13 => $help20, 14 => $help21, 19 => $help26 );

	//div simulant la balise title:
	$this->objSimuleTitle = new simuleTitle('degrade', '2px dotted black', 350);




	}

	// ================================================================================
	// On surcharge cette fonction pour affichage OUTSOURCING
	// ================================================================================
	public function initAideOutsourceurs($affichage,$hideModif=false)
	{
	    // préparation du tableau des attributs de style pour helpZone
	    // en contexte "Afficher l'aide"
	    global $arHelpZoneStyle;
	    $jsStr = "
	        var arStyle = new Array(
	    ";
	    $virgule = '';
	    foreach( $arHelpZoneStyle AS $zid=>$info ) {
	        $cplt = '';
	        if(isset($info['cpltStyle'])){
	            $cplt = "\n new Array(\n";
	            $sep = '';
	            foreach($info['cpltStyle'] AS $att=>$val){
	                $cplt .= $sep." new Array('$att','$val')";
	                $sep = ',';
	            }
	            $cplt .= ")";
	        }
	        else{
	            $cplt = "''";
	        }
	        $jsStr .= $virgule." new Array('$zid', '".$info['deco']."',$cplt)\n";
	        $virgule = ',';
	    }
	    $jsStr .= "
	                    );
	    ";

	    $result="<script language=\"javascript\" type=\"text/javascript\">\n";
	    $result.=$jsStr."\n";
	    if($hideModif)
	    {
	    	$result.="createAllDiv(true,false);\n";
	    }
	    else
	    {
	    	$result.="createAllDiv(false,false);\n";
	    }
	        $result.='
	    document.body.onmousemove=get_position;
		var oldonresize = window.onresize;
		if (typeof window.onresize != "function"){
			window.onresize = resizeAide;
		}
		else{
			window.onresize = function(){
				oldonresize();
				resizeAide();
			}
		}
		resizeAide();';
		if (!$affichage){
			$result.="afficher=false;\n";
			$result.="cacherBulles();\n";
		}
		$result.="</script>\n";
		return $result;
	}

	public function printPageTitle() {
		if($_GET['interfaceAdmin']=='1') {
			echo('Liste des liens vers les fiches sociétés pour les "outsourceurs"');
		}
		else {
			echo('Liste des liens vers les fiches sociétés.');
		}
	}

	public function getHeaderJavascript() {
		echo($this->objSimuleTitle->getJavascript());
		echo(jsAide());
	}

	public function getSimuleTitleDiv() {
		return($this->objSimuleTitle->getDiv());
	}

	public function displayHelpBubbles() {
		$img_base_url = 'https://'.make_url_site("En",'img').'/images_di/2ai';
		echo('
			<div style="position:relative;float:left;margin-top:3px;margin-left:3px;width:40px;z-index:150;">
            <input type="image" src="'.$img_base_url.'/picto_aide_open.gif" value="afficher l\'aide" onClick="afficherBulles();" alt="Activer l\'aide 1" title="Activer l\'aide 2" />
		    <input type="image" src="'.$img_base_url.'/picto_aide_close.gif" value="cacher l\'aide" onClick="cacherBulles();" alt="Fermer l\'aide 1" title="Fermer l\'aide 2" />');
	    echo('</div>');

	}

	public function displayOutsourcersHelpButton() {
		if(!$this->filtreOutsourceur && $_GET['interfaceAdmin']) {
   			echo('<a href="InterfaceHelp.php?procedure=outsourcer&admin=1"');
  		}
 		else {
   			echo('<a href="InterfaceHelp.php?procedure=outsourcer"');
  		}
  		echo('id="FckDoc" onclick="window.open(this.href, \'DocOutSourceurs\', centered_param(900,600)+\',status=no,scrollbars=no,menubar=no,resizable=0\'); return false;">
   			info
   		</a>
  		');
	}
	/**
	 * Affiche le petit encart en haut à gauche, réservé à l'admin.
	 *
	 * @param integer $NPeriod Nombre de mois de l'intervalle de sélection des fiches N.
	 *
	 * @return void
	 */
	public function displayAdminInterfacePart($NPeriod) {
	    $NPeriod = intval($NPeriod);
		global $NoteDebug,$SITE_ID;
		$NoteDebug->AffWiki = true;
		echo($NoteDebug->Wikifepachier('interface_liensOutsourceurs', 2));
    	?>
            <table><tr>
            	<td <?php if (isset($this->help1)) echo $this->help1->InTheBalise(); ?>><button onclick="window.open('/restricted/OutSourceursParDefaut.php','Out','scrollbars=1,location=0,menubar=0,resizable=1,status=1,titlebar=1,toolbar=0,'+centered_param(500,560));" >Outsourceur/Cat</button></td>
                <!--<td <?php // if (isset($this->help2)) echo $this->help2->InTheBalise(); ?>><button onclick="document.location.href='http://<?php // echo(make_url_site());?>/restricted/outsourcers/statsProduction.php';">Statistiques outsourceurs</button></td>-->
            </tr></table>
            <br/>
            <?php
            // Là on ajoute le select permettant de choisir la période de mise à jour sur fiche N.

            if($NPeriod !== NULL){
            ?>
            <div class="N_files_update_period_choice_block">
            	<div class="update_period_title">
            	Intervalle de mise à jour sur fiche N
            	</div>
                <div class="N_files_update_period_choice">
                	<div class="select_input_div">
                    	<select name="update_period_choice" id="update_period_choice_select">
                    	<?php
                    	for($i=12; $i<= 24; ++$i)
                    	{
                    	    if($NPeriod === $i)
                    	        $s = ' selected';
                    	    else
                    	        $s = '';
                    	    ?>
                    	    <option value="<?= $i ?>" <?= $s ?>><?= $i ?></option>
                    	    <?php
                    	}
                    	?>
                    	</select>
                	</div>
                	<div class="submit_input_div">
                    	<button id="update_period_choice_button">
                    	OK
                    	</button>
                	</div>
                </div>
            	<div id="update_period_message">
            	</div>
            </div>
            <?php
            }

        	echo getSupplementInterfaceAdmin($this->tabExtractedData['tabTravailParOutsourceur'],$this->arrayMAJ,$this->help3,$this->help5,$this->help6);
        	?><br/><?php

	}

	/**
	 * Re-init button HTML code
	 * @return string HTML code
	 */
	public function getHtmlReinitButton($helpZone=false){
		$url = $_SERVER['REQUEST_URI'];
		$result ='';
		$result .= '<center>
					<div class="divReinitialiser" ';
					if ($helpZone) $result .= $this->help4->InTheBalise().'style="width:80px;"';
		$result .= '><button type="button" class="boutonReinitialiser" onclick="document.location = \''.$url.'\';">Réinitialiser</button>
		</div>
		</center>';

		return	$result;
	}

	public function prepareQueriesFilters() {
		//initialisation du flitre OUTSOURCEUR:
		//on prend en priorité le filtre outsourceur  passé en GET (cas de l'url donné par VE a un outsourceur)
		if($_GET['filtreOutsourceur']){
			$this->filtreOutsourceur = $_GET['filtreOutsourceur'];
		}
		//sinon on prend le POST (cas de VE qui est en interfaceAdmin==1
		elseif($_POST['filtreOutsourceur']){
			$this->filtreOutsourceur = $_POST['filtreOutsourceur'];
		}
		//sinon, on ne filtre pas du tout
		else{
			$this->filtreOutsourceur = false;
		}

		//filtre sur le statut
		$this->filtreStatuCom   = $_POST['filtreStatuCom'];
		$this->filtreStatuTech  = $_POST['filtreStatuTech'];
		$this->filtreAssoTech   = $_POST['filtreAssoTech'];
		$this->filtreCatDefSite = $_POST['filtreCatDefSite'];
		$this->filtredossier    = $_POST['filtredossier'];
		$this->filtreTravail    = $_POST['filtreTravail'];
		$this->filtreIVPN       = $_POST['filtreIVPN'];
		//init sur le order by, le limit, le nombre de pages, etc.
		$this->orderBy = isset($_POST['orderBy']) ? $_POST['orderBy'] : '';
		$this->nbParPage = isset($_POST['nbParPage']) ? $_POST['nbParPage'] : NB_PAR_PAGE; //résultats par page
		$this->pageActuelle = isset($_POST['pageActuelle']) ? $_POST['pageActuelle'] : (isset($_GET['pageActuelle']) ? $_GET['pageActuelle'] : 1);

		//construction de la condition sql sur l'outsourceur
		if ($this->filtreOutsourceur) {
			$this->whereClauses['OutSourceur'] = ($this->filtreOutsourceur!=SELECT_VIDE) ? " AND IdSignatureVE = '".$this->filtreOutsourceur."' " : 'AND IdSignatureVE IS NULL';
			$this->whereClauses['OutSourceurSecondaire'] = ($this->filtreOutsourceur!=SELECT_VIDE) ? " AND IdSignatureVESecondaire = '".$this->filtreOutsourceur."'" : '';
		}

		//construction de la condition sql sur le statu commercial
		$this->whereClauses['StatuCom']   = $this->filtreStatuCom   ? " AND a.StatuCom = '".$this->filtreStatuCom."' "     : '';
		$this->whereClauses['StatuTech']  = $this->filtreStatuTech  ? " AND a.StatuTech = '".$this->filtreStatuTech."' "   : '';
		$this->whereClauses['AssoTech']   = $this->filtreAssoTech   ? " AND Cat.AssoTech = '".$this->filtreAssoTech."' "     : '';
		$this->whereClauses['CatDefSite'] = $this->filtreCatDefSite ? " AND a.CatDefSite = '".$this->filtreCatDefSite."' " : '';
		$this->whereClauses['Dossier']    = $this->filtredossier    ? " AND a.dossier = '".$this->filtredossier."' "       : '';
		$this->whereClauses['IVPN']       = $this->filtreIVPN       ? " AND a.SocPrioritaire = '".$this->filtreIVPN."' "   : '';

	}

	/**
	 * Retourne le code HTML du formulaire
	 * @return string le code HTML
	 */
	public function getHtmlActionForm(){
		$out = '
			<form name="formulaireRequete" id="formulaireRequete" action="" method="post">
		';

        $arrTabRefFicheAssociationGlobale = array();
		foreach($this->tabLignesResultat as $ligneResultat) {
		    $arrTabRefFicheAssociationGlobale[] = $ligneResultat['RefFiche'];
		}
		$out.= '
                <input type="hidden" name="tabRefFicheAssociationGlobale" value=\''. json_encode($arrTabRefFicheAssociationGlobale) . '\'/>
				<input type="hidden" name="idOutsourceur" value=""/>
				<input type="hidden" name="action" id="action" value=""/>
				<input type="hidden" name="nbParPage" value="'.$this->nbParPage.'"/>
				<input type="hidden" name="pageActuelle" value="'.$this->pageActuelle.'"/>
				<input type="hidden" name="nbTotal" value="'.$this->nbTotal.'"/>
				<input type="hidden" name="orderBy" value="'.$this->orderBy.'"/>
				<input type="hidden" name="filtreOutsourceur" value="'.$this->filtreOutsourceur.'"/>
				<input type="hidden" name="filtreStatuCom" value="'.$this->filtreStatuCom.'"/>
				<input type="hidden" name="filtreStatuTech" value="'.$this->filtreStatuTech.'"/>
				<input type="hidden" name="filtreAssoTech" value="'.$this->filtreAssoTech.'"/>
				<input type="hidden" name="filtreCatDefSite" value="'.$this->filtreCatDefSite.'"/>
				<input type="hidden" name="filtredossier" value="'.$this->filtredossier.'"/>
				<input type="hidden" name="filtreTravail" value="'.$this->filtreTravail.'"/>
				<input type="hidden" name="filtreIVPN" value="'.$this->filtreIVPN.'"/>
			</form>
		';
		return $out;
	}

	/**
	 * Retourne le code HTML du tableau de résultat
	 * @return string le code HTML
	 */
	public function getInterfaceMainTableHtml(){
		$nb = count($this->tabLignesAffichees);
		if($nb>0){
			$out = '
			<table class="tabListe" cellspacing="1" align="center">';
			$flag=0;
			foreach($this->tabLignesAffichees as $lig){
				$flag++;
				//là j'accumule les id Annonceurs
	    		$lignes .= getLigne($lig, $_GET['interfaceAdmin'], $this->objSimuleTitle, $lig['95NbDeProd'],$flag);
	    		flush();
			}
			$out .= getEntete(
						$_GET['interfaceAdmin'],
						$this->tabExtractedData['tabOutsourceur'],
						$this->filtreOutsourceur,
						$this->tabExtractedData['tabStatuCom'],
						$this->filtreStatuCom,
						$this->tabExtractedData['tabStatuTech'],
						$this->filtreStatuTech,
						$this->tabExtractedData['tabAssoTech'],
						$this->filtreAssoTech,
						$this->tabExtractedData['tabCatDefSite'],
						$this->filtreCatDefSite,
						$this->tabExtractedData['tabdossier'],
						$this->filtredossier,
						$this->tabExtractedData['tabTravail'],
						$this->filtreTravail,
						$this->tabExtractedData['tabIVPN'],
						$this->filtreIVPN,
						$this->helpArray
							);
			$out .= $lignes;
			$out .= '</table>';
		}
		else{
			$out = '
			<form name="redirect" action="" method="post">
				<input type="hidden" name="pageActuelle" value=""/>
			</form>
			<div style="text-align:center; font-weight:bold;">
				Aucun résultat <span onclick="document.redirect.submit();" class="lienPaginateur">>> Retour a la page précédente</span>
			</div>';
		}
		return $out;
	}

	/**
	 * Retourne le bloc de pagination
	 * @return string le code HTML
	 */
	public function getHtmlPaginator(){
		$nbDePage = ceil($this->nbTotal / $this->nbParPage);
		$out = '<div style="margin:5px; text-align:center;">';
		if($nbDePage>1){
			$liens = array();
			$limitInf = ($this->pageActuelle-NB_PAGES_AVANT_APRES_PAGINATEUR) >= 1 ? ($this->pageActuelle-NB_PAGES_AVANT_APRES_PAGINATEUR) : 1;
			$limitSup = ($this->pageActuelle+NB_PAGES_AVANT_APRES_PAGINATEUR) <= $nbDePage ? ($this->pageActuelle+NB_PAGES_AVANT_APRES_PAGINATEUR) : $nbDePage;
			for($i=$limitInf; $i<=$limitSup; $i++){
				$complementStyle = ($this->pageActuelle==$i) ? ' color:red; ' : '';
				$actionJs = "document.formulaireRequete.nbParPage.value = '".$this->nbParPage."'; ";
				$actionJs.= "document.formulaireRequete.pageActuelle.value = '".($i)."'; ";
				$actionJs.= "document.formulaireRequete.nbTotal.value = '".$this->nbTotal."'; ";
				$actionJs.= "document.formulaireRequete.submit(); ";
				$liens[] = '<span class="lienPaginateur" style="'.$complementStyle.'" onclick="'.$actionJs.'">'.$i.'</span>';
			}
			$out .= '
					<div style="width:350px; text-align:center; margin-left:auto; margin-right:auto;">
						'.($limitInf>1 ? '...' : '').implode(' - ', $liens).($limitSup<$nbDePage ? '...' : '').'<br/>
						<span style="color:#BBBBBB;">('.$this->nbTotal.' résultats sur '.$nbDePage.' pages)</span>
					</div>';
		}
		elseif($nbDePage==1){
			$out .= '
					<div style="width:350px; text-align:center; color:#BBBBBB; text-align:center; margin-left:auto; margin-right:auto;">
						('.$this->nbTotal.' résultats)
					</div>';
		}
		$out .= '</div>';
		return $out;
	}

	public function performInterfaceAction() {
		$action=getRequestValue('action');
		$idOutsourceur=getRequestValue('idOutsourceur');

        $tabRefFicheAssociationGlobale = array();
        if (NULL !== $_POST['tabRefFicheAssociationGlobale']) {
            $tabRefFicheAssociationGlobale = json_decode($_POST['tabRefFicheAssociationGlobale'], TRUE);
        }

		if($action != '' && $idOutsourceur != ''){

			//barre d'attente
			$waitSearch = new waitSearch("Liste de liens Outsourceurs. Veuillez patienter...");

			echo('
			<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
			        "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
			<html xmlns="http://www.w3.org/1999/xhtml" lang="fr" xml:lang="fr">
				<head>
					'.$waitSearch->getHtmlHead().'
				</head>
				<body style="background-color:#DDDDDD;">
				'.authenticate_ve_user().'
					<a href="OutSourceursHelp.php" id="FckDoc"
						onclick="window.open(this.href, \'DocOutSourceurs\', centered_param(900,600)+\',status=no,scrollbars=no,menubar=no,resizable=0\'); return false;">info</a>
			');
				echo $waitSearch->getHtmlBody();
				// Requête sur les sociétés PRECISEES EN PARAMETRE
		        // -----------------------------------------------
			    if($action=='associationGlobale'){
		    		$nbLiaisons = count($tabRefFicheAssociationGlobale);
		    		if($nbLiaisons>0){
		    			// désassociation
		    			if($idOutsourceur=='ToutDesassocier'){
		    				echo $waitSearch->sortir('Suppression des liaisons');
		    				$req = "	DELETE FROM AssoAnnonceursSignatureVE
		    							WHERE idAnnonceurs IN (".implode(', ', $tabRefFicheAssociationGlobale).");";
		    				mysql_load_balanced_query($req);
		    			}
		    			//association
		    			else{
		    				$cpt=0;
		    				foreach($tabRefFicheAssociationGlobale as $refFiche){
		    					$cpt++;
		    					$pourcent = ''.ceil(($cpt*100)/$nbLiaisons).'%';
		    					echo $waitSearch->sortir('Mise a jour des liaisons - '.$pourcent);
		    					flush();
		    					$req = "REPLACE INTO AssoAnnonceursSignatureVE(IdSignatureVE, idAnnonceurs)
		    							VALUES ('".$idOutsourceur."', ".$refFiche.");";
		    					mysql_load_balanced_query($req);
		    				}
		    			}
		    		}
		    	}
		    	// Requete sur TOUTES les sociétés concernées par la requete totale
		    	// ----------------------------------------------------------------
		    	elseif($action=='associationTotale'){
		    		//desassociation
		    		if($idOutsourceur=='ToutDesassocier'){
		    			echo $waitSearch->sortir('Suppression de TOUTES les liaisons');
		    			$req = "TRUNCATE TABLE AssoAnnonceursSignatureVE";
		    			mysql_load_balanced_query($req);
		    		}
		    		//association
		    		else{
		    			echo $waitSearch->sortir('Mise a jour TOTALE de la table');
		    			$req = "REPLACE INTO AssoAnnonceursSignatureVE(IdSignatureVE, idAnnonceurs)
		    					SELECT
									'".$idOutsourceur."', a.RefFiche
								FROM
									".ItemAnnouncerOutsourcersCollection::getOutsourcersContentInterfaceFromSQL()."
								WHERE
		    						".getOutsourcersContentInterfaceFromWhereSQL()."
		    					".$this->whereClauses['OutSourceur']."
		    					".$this->whereClauses['StatuCom']."
		    					".$this->whereClauses['StatuTech']."
		    					".$this->whereClauses['AssoTech']."
		    					".$this->whereClauses['CatDefSite']."
		    					".$this->whereClauses['Dossier']."
		    					".$this->whereClauses['IVPN'].";";
		    			$res = mysql_load_balanced_query($req);

		    		}
		    	}
			    else{
				    echo 'action invalide! : "'.$action.'"';die();
			    }
			    echo('
				<form name="redirect" action="?interfaceAdmin=1" method="post">
				<input type="hidden" name="idOutsourceur"    value=""/>
				<input type="hidden" name="action"           value="" id="action"/>
					<input type="hidden" name="nbParPage"        value="'.$_POST['nbParPage'].'"/>
					<input type="hidden" name="pageActuelle"     value="'.$_POST['pageActuelle'].'"/>
					<input type="hidden" name="nbTotal"          value="'.$_POST['nbTotal'].'"/>
					<input type="hidden" name="orderBy"          value="'.$_POST['orderBy'].'"/>
					<input type="hidden" name="pageActuelle"     value="'.$_POST['pageActuelle'].'"/>
					<input type="hidden" name="filtreStatuCom"   value="'.$_POST['filtreStatuCom'].'"/>
					<input type="hidden" name="filtreStatuTech"  value="'.$_POST['filtreStatuTech'].'"/>
					<input type="hidden" name="filtreAssoTech"   value="'.$_POST['filtreAssoTech'].'"/>
					<input type="hidden" name="filtreCatDefSite" value="'.$_POST['filtreCatDefSite'].'"/>
					<input type="hidden" name="filtredossier"    value="'.$_POST['filtredossier'].'"/>
					<input type="hidden" name="filtreTravail"    value="'.$_POST['filtreTravail'].'"/>
					<input type="hidden" name="filtreIVPN"       value="'.$_POST['filtreIVPN'].'"/>
				</form>
				<script type="text/javascript">
				    //<![CDATA[
					document.redirect.submit();
					//]]>
				</script>
			</body>
		</html>

		');
			die();
		}
	}

	public function loadAnnouncersForOutsourcers($ordreStatuTech, $NFileNbMonths) {

		$this->tabLignesResultat = array();

		$this->tabExtractedData['tabStatuCom'] = array();
		$this->tabExtractedData['tabStatuTech'] = array();
		$this->tabExtractedData['tabOutsourceur'] = array();
		$this->tabExtractedData['tabAssoTech'] = array();
		$this->tabExtractedData['tabCatDefSite'] = array();
		$this->tabExtractedData['tabdossier'] = array();
		$this->tabExtractedData['tabTravail'] = array();
		$this->tabExtractedData['tabIVPN'] = array();
		$this->tabExtractedData['tabTravailParOutsourceur'] = array();

		$announcersCollection = new ItemAnnouncerOutsourcersCollection();
		$announcersCollection->loadAnnouncersNeedingOutsourcing($this->tabLignesResultat,$this->tabExtractedData,$this->whereClauses,$this->orderBy,$this->filtreTravail,$this->pageActuelle,$this->nbParPage, $NFileNbMonths);

		//store array value of MAJ2010 and compute the total number of MAJ2010
		$this->arrayMAJ = $announcersCollection->getMAJ2010AnnouncerCountPerOutsourcer();

		$this->nbTotal = count($this->tabLignesResultat);
		//tri pour CCampuzan: on met d'abord les 3 qu'il demande, dans l'ordre qu'il demande, ensuite on complete si besoin
		$tmp = array();
		foreach($ordreStatuTech as $k){
			if($this->tabExtractedData['tabStatuTech'][$k]){
				$tmp[$k] = $this->tabExtractedData['tabStatuTech'][$k];
				unset($this->tabExtractedData['tabStatuTech'][$k]);
			}
		}
		$this->tabExtractedData['tabStatuTech'] = $tmp + $this->tabExtractedData['tabStatuTech'];
		ksort($this->tabExtractedData['tabAssoTech']);
		ksort($this->tabExtractedData['tabCatDefSite']);
		ksort($this->tabExtractedData['tabdossier']);
		ksort($this->tabExtractedData['tabTravail']);
		ksort($this->tabExtractedData['tabIVPN']);


		//Traitement des lignes à affichées
		$this->tabLignesAffichees = array();
		$limitMin = ($this->nbParPage*($this->pageActuelle-1));
		$limitMax = $limitMin+$this->nbParPage;
		if($limitMax > $this->nbTotal) $limitMax = $this->nbTotal;
		for($i=$limitMin;$i<$limitMax;$i++){
		    $this->tabLignesAffichees[] = $this->tabLignesResultat[$i];
		}
	}

}


function getRequestValue($requestKey) {
	if(isset($_GET[$requestKey])) {
		return($_GET[$requestKey]);
	}
	elseif(isset($_POST[$requestKey])) {
		return($_POST[$requestKey]);
	}
	else {
		return('');
	}
}


?>
