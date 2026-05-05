<?php
require_once("ModifSocieteStand.class.php");
require_once("ModifProduitStand.class.php");
require_once("Societe.class.php");
require_once("ComparaisonParam.class.php");
require_once("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
require_once("/home/dirind/www/".$SITE_NAME."/restricted/societe.inc.php");
require_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_Utils.func.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/helpZone/helpZoneAffichage.class.php");
require_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSocieteComparaison/ComparModifStand.class.php");
/**
 * Classe chargée d'afficher la page de liste des modifications des stands.
 * @todo vérifier qu'il n'y a plus de javascript inutiles
 */
class ListeModifStand {
	/**
	 * liste des produits modifiés
	 * @var array
	 */
	var $modif_prod;
	/**
	 * liste des société modifiées
	 * @var array
	 */
	var $modif_soc;
	/**
	 * info sur les societes dont le stand a été modifé
	 * @var array
	 */
	var $info_soc;
	/**
	 * info sur les societes bloquées (modification profil commercial ou droits on)
	 * @var array
	 */
	var $soc_bloque;
	/**
	 * id de la societe qd la classe st utilisé pour une seul societe (ex depuis ComparModifStand).
	 * @var integer
	 */
	var $s = null;
	/**
	 * Url qui va servir à la pagination
	 * @var string url de pagination
	 */
	var $urlPagin="";
	/**
	 * Propriété qui contiendra la valeur du l'assoCat suite à la demande supplémentaire dans le ticket #7822
     *
	 * @var string
     * @see Ticket #7822
	 */
	var $assoTech = null;

	/**
	 *
	 */
	var $socTestedField = array(
		'ModifLogo',
		'Web',
		'WebTag',
		'Groupe',
		'Nom',
		'LienCAD',
		'RemarqueSociete',
		'LienFr', 'LienEn', 'LienDe', 'LienEs', 'LienIt',
		'IDPFrame');

	/**
	 * Constructeur, initialise la propriété page et lance _init().
	 * @param integer $page
	 * @param mixed $s l'id de la société à traiter, par defaut 'all' pour ne pas filter une societe en particulier
	 * @return object ListeModifStand
	 */
	function ListeModifStand($page=1, $s='all', $assoCat=null, $assoCom=null)
    {

		$this->page = $page;
		$this->s = $s != 'all' ? $s : null;
        $this->assoTech = $assoCat;
		$this->assoCom= $assoCom;
		$this->_init($s);
	}
	/**
	 * Récupère la liste des produits modifiés, puis la liste des sociétés modifiées.
	 * Récupère ensuite toutes les infos sur les sociétés dont le stand a subit des modifications.
	 * Initialise $this->modif_prod, $this->modif_soc, $this->info_soc.
	 * @param $s id de la societe à traiter ou 'all' pour toutes.
	 */
	function _init($s){
		global $SITE_LABEL;
		$objMProd = new ModifProduitStand();
		$objMSoc = new ModifSocieteStand();

		if ($s == 'all') {
			$this->modif_prod = $objMProd->getAllComparModifProduit();
			$this->modif_soc  = $objMSoc->getAll();
		} else {
			$this->modif_prod     = $objMProd->getListComparModifProduit($s);
			$this->modif_soc[$s]  = $objMSoc->get($s);
		}

		$soc_id = array();
		if(!empty($this->modif_soc)){
			foreach ($this->modif_soc AS $row) {
				$soc_id[] = $row->ID;
			}
		}
		if (!empty($this->modif_prod)) {
			$tmp_prod = array();
			foreach ($this->modif_prod as $row) {
				$soc_id[] = $row->RefSociete;
				$tmp_prod[$row->RefSociete][$row->ID] = $row;
			}
			$this->modif_prod = $tmp_prod;
		}
		$objSociete = new Societe();
		$this->info_soc = $objSociete->getByIdIn($soc_id);
		$res = mysql_load_balanced_query("
			SELECT Societe.*,
			Cat.AssoTech AS catAssoTech,
            GrandCompte
			FROM Societe, " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs, Cat
			WHERE
					Societe.ID IN ('".implode("','",$soc_id)."')
				AND
					Annonceurs.RefFiche = Societe.ID
				AND
					Annonceurs.CatDefSite = Cat.ID
		") or die(mysql_error());
		while( $obj = mysql_fetch_object($res) ){
			$obj->TrueAssoTech=$obj->AssoTech;
			$this->info_soc[$obj->ID] = $obj;
		}
		if ( !empty($this->info_soc) ) {
			$this->setProfilDateDerModif();
			if ( !empty($this->assoTech) ) {
				$this->filtreAssoTech();
			}
			if ( !empty($this->assoCom) ) {
				$this->filtreAssoCom();
			}
			$this->setNbModif();
			$this->setDepassementAbo();
			$this->setProfilDateDerModif();
			$this->filtreBloque();
		}
	}
	/**
	 * Retire les societes et les produits des societe n'etant pas associées
	 * au technicien correspondant à la valeur de la ppté $assoTech.
	 */
	function filtreAssoTech(){
		$info_soc = $this->info_soc;
		$modif_prod = $this->modif_prod;
		foreach ( $info_soc AS $idSoc=>$soc ) {
			//On filtre plus sur le profile STAG mais on associe les fiches modifiées à l'assotech de la sa CatDefSite.
            $soc->AssoTech = $soc->catAssoTech;

			if (mb_strtolower($soc->AssoTech, PROJECT_CHARSET) != mb_strtolower($this->assoTech, PROJECT_CHARSET)) {
				foreach ($modif_prod as $index => $prod) {
					if ($prod->RefSociete != $idSoc) {
						unset($this->modif_prod[$prod->ID]);
					}
				}
				unset($this->modif_soc[$idSoc]);
				unset($this->info_soc[$idSoc]);
			}
		}
	}

	/**
	 * Retire les societes et les produits des societe n'etant pas associées
	 * au commercial correspondant à la valeur de la ppté $assoCom.
	 */
	function filtreAssoCom(){
		$info_soc = $this->info_soc;
		$modif_prod = $this->modif_prod;
		foreach ( $info_soc AS $idSoc=>$soc ) {
			if (mb_strtolower($soc->AssoCom, PROJECT_CHARSET) != mb_strtolower($this->assoCom, PROJECT_CHARSET)) {
				foreach ($modif_prod as $index => $prod) {
					if ( $prod->RefSociete != $idSoc ) {
						unset($this->modif_prod[$prod->ID]);
					}
				}
				unset($this->modif_soc[$idSoc]);
				unset($this->info_soc[$idSoc]);
			}
		}
	}

	/**
	 * Retire les societes bloquées de info_soc et les mets dans soc_bloque.
	 * Une société est bloquée qd il y a une modification initiée par DI
	 * càd avec un profil "ON"
	 */
	function filtreBloque() {
		$tmp_info = array();
		foreach( $this->info_soc AS $idSoc=>$soc ){
			$og = &ComparaisonParam::objGlobal();
			$etatSociete = getEtatSociete($idSoc);
			$tabEtat = explode('_', $etatSociete);
			$res = $tabEtat[0];
			if($res=='1')$this->soc_bloque[$idSoc] = $soc;
			else $tmp_info[$idSoc] = $soc;

		}
		$this->info_soc = $tmp_info;
	}

	/**
	 * Regarde s'il y depassement d'abonnement APRES modification
	 */
	function setDepassementAbo(){
		$current_time = time();
		foreach( $this->info_soc as $idsoc => $row ){
			$comp = new ComparModifStand($idsoc, $row->PWD);
			$comp->calculNbProdAvantApresModif();
			$nbProdOnlineApresModif = $comp->getNbProdOnlineApresModif();
			$this->info_soc[$idsoc]->DepasseAbo = (isDepasseAbo($idsoc,$nbProdOnlineApresModif-1)!==false?true:false);
		}
	}

	/**
	 * Calcule le nombre de modif pour chaque societe.
	 * On compte le nombre de modif (champs non null) sur la table ModifSocieteStand et
	 * on y ajoute le nombre d'enregistrements ( çàd de lignes) dans ModifProduitStand,
	 * qui concerne la société
	 */
	function setNbModif() {
		foreach( $this->info_soc AS $idsoc => $row ){
			//pour chaque société je cpte le nombre de produit modifié.
			$nb_modif_soc = isset($this->modif_prod[$row->ID]) ? count($this->modif_prod[$row->ID]) : 0;
			if( !empty($this->modif_soc[$row->ID]) ){
				// pour chaque société je cpte le nombre d'élements modifiés
				foreach($this->modif_soc[$row->ID] AS $k=>$prop){
					$tested_field = $this->socTestedField;
					if( $prop != NULL && in_array($k, $tested_field) ) {
						$nb_modif_soc ++;
					}
				}
			}
			$this->info_soc[$row->ID]->nb_modif = $nb_modif_soc;
		}
	}

	/**
	 * Calcule le profil et la date de dernière modif pour chaque societe.
	 * Le profil affiché est celui de la première modif.
	 */
	function setProfilDateDerModif() {
		foreach ( $this->info_soc AS $idsoc => $row ) {
			$lastDate = $this->modif_soc[$row->ID]->DateDerniereModif;
			$firstDate = $this->modif_soc[$row->ID]->Date;
			$profil = $this->modif_soc[$row->ID]->Profil;
			if (!empty($this->modif_prod[$row->ID])) {
				foreach ( $this->modif_prod[$row->ID] AS $prod ) {
					if ( $prod->DateDerniereModif > $lastDate ) {
						$lastDate = $prod->DateDerniereModif;
					}
					// recherche du premier profil.
					if ( $prod->Date < $firstDate ) {
						$firstDate = $prod->Date;
						$profil = $prod->Profil;
					}
					if ( empty($profil) ) {
						$profil = $prod->Profil;
					}
					if ( $profil == 'ON' ) {
						$profil = "DI";
					}
				}
			}
			$this->info_soc[$row->ID]->dtDerModif = $lastDate;
			$this->info_soc[$row->ID]->profil = $profil;
		}
		// Nouvelle version de l'algo + rapide (/25)
		$index_tab= array();
		// Construction d'un tableau indexe par les dates de derniere modification
		foreach( $this->info_soc as $id => $data ){
            if ($data->dtDerModif instanceof DateTime) {
                $dtDerModif = $data->dtDerModif->format("Y-m-d H:i:s");
            } else {
                $dtDerModif = $data->dtDerModif;
            }
			$index_tab[$dtDerModif][]= $id;
		}
		reset( $index_tab );
		// On trie le tableau suivant les clés (dates)
		ksort( $index_tab );
		// On reconstruit le tableau en suivant le nouvel ordre
		$finaltab= array();
		foreach( $index_tab as $tmp_tab_index ){
			foreach( $tmp_tab_index as $id )
				$finaltab[$id]= $this->info_soc[$id];
		}
		$this->info_soc= $finaltab;
	}

	/**
	 * Retourne le code html de la page listant les stands modifés
	 * @return string
	 */
	function getHtml() {
		global $l;
		$content ='<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">';
		$content .='<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="'.strtolower($l).'" lang="'.strtolower($l).'">';
		$content .= $this->_getHtml_head();
		$content .= $this->_getHtml_body();
		$content .= '</html>';
		return $content;
	}
	/**
	 * Retourne le code html affichant la ligne mobile sur la fiche de comparaison
	 * Noter la présence de  btnAide() pour que les boutons HelpZone soit dans la div mobile
	 * @param bool $bloque est ce que l'on selectionne aussi les société "bloquée"
	 * @return string
	 */
	function getHtml_divMobileCompare($bloque=false,$bHelpZone1=false){
		global $comp;
		// déclaration des aides sur les cellules du bandeau haut de recherche
		if ($bHelpZone1)
		{
			$test01 = new helpZoneAffichage("listmodifstand","celmodif","1px solid red");
			$test02 = new helpZoneAffichage("listmodifstand","celtype","1px solid red");
			$test03 = new helpZoneAffichage("listmodifstand","celnb","1px solid red");
			$test011 = new helpZoneAffichage("listmodifstand","celnbprodligne","1px solid red");
			$test04 = new helpZoneAffichage("listmodifstand","celstatut","1px solid red");
			$test05 = new helpZoneAffichage("listmodifstand","celassotech","1px solid red");
			$test06 = new helpZoneAffichage("listmodifstand","celassocom","1px solid red");
			$test07 = new helpZoneAffichage("listmodifstand","celref","1px solid red");
			$test08 = new helpZoneAffichage("listmodifstand","celsociete","1px solid red");
			$test09 = new helpZoneAffichage("listmodifstand","celdernieremodif","1px solid red");
			$test010= new helpZoneAffichage("listmodifstand","celdernierevalid","1px solid red");
			$test012= new helpZoneAffichage("listmodifstand","celderniereactionco","1px solid red");
		}
		$comp->calculNbProdAvantApresModif();
		$html='
	<table cellpadding="10" cellspacing="0" style="font-size:6pt;border-collapse:collapse;border:1px solid #C0C0C0;text-align:center;">
		<tr style="background-color:rgb(248,248,248);font-weight: bold;">
			<td style="width:160px;">Modif</td>
			<td style="width:95px;">Type</td>
			<td style="width:20px;">Nb Modif</td>
			<td style="width:100px;">NbProdEnLigne</td>
			<td style="width:100px;">Statut</td>
			<td style="width:80px;">AssoTech</td>
			<td style="width:80px;">AssoCom</td>
			<td style="width:40px;">Ref</td>
			<td style="width:200px;">Société</td>
			<td>Dernière Modification</td>
			<td>Dernière Validation</td>
			<td>';if (isset($test012)) $html .= '<div '.$test012->inTheBalise().' style="height:40px;position:relative;">Dernières action co</div></td>
		</tr>';
		if($this->s != null){
			$soc = $this->info_soc[$this->s];
			// Dans ce cas il est possible que la societe soit bloquée
			if(empty($soc)&&$bloque){
				$soc = $this->soc_bloque[$this->s];
			}
			if(empty($soc)){
				$objSociete = new Societe();
				$soc = $objSociete->get($this->s);
			}
		}
		else{
			$soc = current($this->info_soc);
		}
		$og = &ComparaisonParam::objGlobal();
		$logo = "L".$soc->ID.".gif";
		$StatutSociete = Permissions::getLabel($soc->StatutCom);
        $ColorStatut = Permissions::getColor($soc->StatutCom);
		if ($soc->StatutCom<0){#
			$coloronline="#D8D8D8";
		}
		else{
			$coloronline="#FFFFFF";
		}

		$colorModif="";
        $socDtDerModif = NULL;
        if ($soc->dtDerModif instanceof DateTime) {
            $socDtDerModif = $soc->dtDerModif->format("Y-m-s H:i:s");
        }
		if ( !empty($soc->DateClient) && mb_strpos($soc->DateClient, '0000', 0, PROJECT_CHARSET)===false && !empty($socDtDerModif) && mb_strpos($socDtDerModif, '0000', 0, PROJECT_CHARSET)===false ) {
			if ( $socDtDerModif > $soc->DateClient ) {
				$colorModif="background-color: #FDFF00;";
			}
		}
		if ( !empty($soc->DateClient) && mb_strpos($soc->DateClient, '0000', 0, PROJECT_CHARSET)===false ) {
			foreach ($this->modif_prod AS $i => $prod) {
                $prodDtDerModif = NULL;
                if ($prod->dtDerModif instanceof DateTime) {
                    $prodDtDerModif = $prod->dtDerModif->format("Y-m-s H:i:s");
                }
				if ( !empty($prodDtDerModif) && mb_strpos($prodDtDerModif, '0000', 0, PROJECT_CHARSET)===false ) {
					if ( $prodDtDerModif > $prod->DateClient ) {
						$colorModif="background-color: #FDFF00;";
					}
				}
			}
		}
		if($soc->profil == "COMMERCIAL"){
			$affiche_asso = "<p><br/>".$soc->AssoCom."</p>";
		}
		else{
			$affiche_asso = "";
		}
		$l = $og->GetVar('l');
		$w2ai = makeW2aiSoc($soc->PWD);
		if ( empty($soc->DateClient) || mb_strpos($soc->DateClient, '0000', 0, PROJECT_CHARSET)!==false ) {
			$soc->DateClient = '-';
		}

		$html .= '
		<tr style="background-color:'.$coloronline.';" id="tr_'.$soc->ID.'">
			<td style="text-align:center;">';
		if (isset($test01)) $html .= '<div '.$test01->inTheBalise().' style="height:40px;position:relative;"><img src="https://'.make_url_site($l,'img').'/images_'.$og->SITE_ID().'/logo-pp/'.$logo.'?r='.rand(0,10000).'"/></div></td>';
		// Type
		//CAT20080320 rajout du $user qui a fait la premiere modif (Ticket #2004)
		$etatSociete = getEtatSociete($soc->ID);
		$tabEtat = explode('_', $etatSociete);
		$firstModifUser = $tabEtat[2];
		if($firstModifUser!=''){
			$firstModifUser = '<br/>('.$firstModifUser.')';
		}
		$html .= '
			<td id="td_maj_by_'.$soc->ID.'" style="text-align:center;">';
			if (isset($test02))  $html .= '<div '.$test02->inTheBalise().' style="height:40px;position:relative;">';
			$html .= $soc->profil.''.$firstModifUser.'</div></td>
			<td style="text-align:center;">';
			if (isset($test03)) $html .= '<div '.$test03->inTheBalise().' style="height:40px;position:relative;">';
			$html .=$soc->nb_modif.'</td>
			<td title="'.(abs($soc->StatutCom)==3?(str_replace('<br/>', ' ', $soc->DepasseAbo)):'').'" '.(($soc->DepasseAbo and abs($soc->StatutCom)==3)?'style="border:2px solid red"':'').'>';if (isset($test011)) $html .= '<div '.$test011->inTheBalise().' style="height:40px;position:relative;">
			<center>';$html .=($comp->getNbProdOnlineAvantModif().'=>'.$comp->getNbProdOnlineApresModif()).'</center></div></td>
			<td style="background-color:'.$ColorStatut.';color:#FFFFFF;vertical-align:middle;text-align:center;" >';
			if (isset($test04)) $html .= '<div '.$test04->inTheBalise().' style="height:40px;position:relative;">';
			$html .=$StatutSociete.'</div></td>
			<td style="text-align:center;font-weight:bold;">';
			if (isset($test05)) $html .= '<div '.$test05->inTheBalise().' style="height:40px;position:relative;">';
			$html .= $soc->AssoTech.'</div></td>
			<td style="text-align:center;font-weight:bold;">';
			if (isset($test06)) $html .= '<div '.$test06->inTheBalise().' style="height:40px;position:relative;">';
			$html .= $soc->AssoCom.'</div></td>
			<td style="text-align:center;">';
			if (isset($test07)) $html .= '<div '.$test07->inTheBalise().' style="height:40px;position:relative;">';
			$html .= '<a href="#" onclick="OuvreAccess(\''.$soc->AssoTech.'\', \''.$soc->ID.'\');return false;">'.$soc->ID.'</a></div></td>
			<td style="text-align:center;">';
			if (isset($test08)) $html .= '<div '.$test08->inTheBalise().' style="height:40px;position:relative;">';
			$html .= '<a href="http://'.$soc->Web.'" title="Site Societe" onclick="window.open(this.href);return false;">'.$soc->Nom.'</a></td>
			<td style="'.$colorModif.'" id="td_maj_'.$soc->ID.'" >';
			if (isset($test09)) $html .= '<div '.$test09->inTheBalise().' style="height:40px;position:relative;">';
			$html .= $socDtDerModif . '</div></td>
			<td style="'.$colorModif.'" id="td_majc_'.$soc->ID.'" >';
			if (isset($test010)) $html .= '<div '.$test010->inTheBalise().' style="height:40px;position:relative;">';
			$html .=$soc->DateClient.'</div></td>';
		// Dernières action co, on affiche action co si on en a (par défaut on se dit qu'on va en avoir).
		if( ($actionco = $this->drawActionsCommercial($soc)) != '' ){
			$html .= '
				<td style="cursor:pointer;" onclick="$(\'#ActionCoDialog\').dialog(\'destroy\').dialog({title: \'Action Co\',width: \'96%\'}).html($(\'#act'.$soc->ID.'\').html());" onmouseover="old_affiche=afficher;afficher=true;afficherBulle(\'act'.$soc->ID.'\',-700,25,\'ladivhelpforactco\');" onmouseout="cacherBulle(\'ladivhelpforactco\');afficher=old_affiche;" onmousemove="get_position;afficheDetailBulle(\'ladivhelpforactco\',-700,25);">
					<div id="act'.$soc->ID.'" style="display:none;">'.$actionco.'</div>
		   			<b>dernières action co </b>
		   	 	</td>
		   	 ';
		}
		else{
			$html .= '<td style="text-align:center;">&nbsp;</td>';
		}

		$html .= "</tr>\n";
		//Noter la présence de btnAide() pour que les boutons HelpZone soit dans la div mobile
		$html .= "</table>";
		return($html);
	}

	function _getHtml_actualisationFiltre(){
		foreach($_GET as $k=>$v){
			if (preg_match("/type_([a-zA-Z]+)/",$k ,$morceau)){
				$typeFiltre = $morceau[1];
				$valeurFiltre = $v;
				$applyOn= 'type';
			}
			if (preg_match("/status_([a-zA-Z]+)/",$k ,$morceau)){
				$typeFiltre = $morceau[1];
				$valeurFiltre = $v;
				$applyOn= 'status';
			}
		}
		return '
		<script type="text/javascript">
			//<![CDATA[
			affichage_lignes(\''.$typeFiltre.'\',\''.$applyOn.'\');
			//]]>
		</script>';
	}

	/**
	 * Retourne le code html contenu dans les balises body
	 * @return string
	 */
	function _getHtml_body() {
		$result='
		<body style="text-align:center;margin:auto;">
			<a name="top"></a>
			<div id="ActionCoDialog" style="background: #FFFFFF; text-align: left;"></div>
			'.helpZoneAffichage::getHtmlBoutonsOnOff().'
			<br/><br/><br/>
			'.$this->_getHtml_hiddenForm();
		if(empty($this->info_soc)){
			$result.=$this->_getHtml_messageNoModif();
		}
		else{
			$result.=$this->_getHtml_tableModificationHead();
			$result.=$this->_getHtml_tableModification();
		}
		$result.=$this->_getHtml_tableBloque();
		$result.=$this->_getHtml_actualisationFiltre();
		$result.=initAide(false);
		$result.='</body>';
		return $result;
	}

	/**
	 * Retourne le code html d'un message indiquant qu'il n' y a pas de client dont le stand est modifié
	 * @return string
	 */
	function _getHtml_messageNoModif(){
		$result='
		<table border="1" cellpadding="10" cellspacing="0" style="border-collapse:collapse;border:solid #C0C0C0;text-align:center;">
			<tr style="background-color: rgb(248, 248, 248); font-weight: bold;">
				<td> Il n\'y a actuellement aucun stand modifié.</td>
			</tr>
		</table>';
		return $result;
	}

	/**
	 * Retourne le code du tableau des modifications en appellant pour chaque ligne _getHtml_rowModification($soc).
	 * Ferme la balise table
	 * @return string
	 */
	function _getHtml_tableModification(){
		$html = "";
		$i = 0;
		if(!empty($this->info_soc)){
			foreach($this->info_soc AS $soc){
				//$i++;
				//if($i >= ((($this->page-1)*$this->perPage)+1) && $i <= ($this->page * $this->perPage)){
				if ($i == 0)
					 $html .= $this->_getHtml_rowModification($soc, true)."\n";
				else $html .= $this->_getHtml_rowModification($soc)."\n";
				$i++;
				//}
			}
		}
		else{
			# todo Message ici ?
		}
		$html .= "</table>";
		return $html;
	}

	/**
	 * Retourne le code html affichant l'entête du tableau des modifications.
	 * @return string
	 */
	function _getHtml_tableModificationHead() {
		ob_start();
		?>
		<script type="text/javascript">
			//<![CDATA[
			document.body.onmousemove=get_position;
			//]]>
		</script>
		<div id="menu1" style="position:absolute;display:block;visibility:hidden;width:150px;background-Color:menu;border:outset 3px gray;cursor:pointer;text-align:left;">
			<div class="menuItem" onmouseout="this.className='menuItem';" onmouseover="this.className='highlightItem';" id="mnuPar" onclick="affichage_lignes('par');">Filtrer par</div>
			<div class="menuItem" onmouseout="this.className='menuItem';" onmouseover="this.className='highlightItem';" id="mnuHors" onclick="affichage_lignes('hors');">Filtrer hors</div>
			<div class="menuItem" onmouseout="this.className='menuItem';" onmouseover="this.className='highlightItem';" id="mnuTous"  onclick="affichage_lignes('tous');">Tous</div>
		</div>
		<div id="menu2" style="position:absolute;display:block;visibility:hidden;width:150px;background-Color:menu;border:outset 3px gray;cursor:pointer;text-align:left;">
			<div class="menuItem" onmouseout="this.className='menuItem';" onmouseover="this.className='highlightItem';" id="mnu2Par" onclick="affichage_lignes('par', 'status');">Filtrer par</div>
			<div class="menuItem" onmouseout="this.className='menuItem';" onmouseover="this.className='highlightItem';" id="mnu2Hors" onclick="affichage_lignes('hors', 'status');">Filtrer hors</div>
			<div class="menuItem" onmouseout="this.className='menuItem';" onmouseover="this.className='highlightItem';" id="mnu2Tous"  onclick="affichage_lignes('tous', 'status');">Tous</div>
		</div>
		<table border="1" cellpadding="10" cellspacing="0" style="border-collapse: collapse; border: solid #C0C0C0; margin-top:15px;" onclick="document.getElementById('menu1').style.visibility='hidden';" >
		<tr style="background-color: rgb(248, 248, 248); font-weight: bold;">
		<td style="width:160px;">Modif</td>
		<td style="width:95px;">Type</td>
		<td style="width:20px;">Nb<br/>Modif</td>
		<td style="width:65px;">NbProdEnLigne</td>
        <td style="width:20px;">Priorité</td>
		<td style="width:100px;">Statut</td>
		<td style="width:80px;">AssoTech</td>
		<td style="width:80px;">AssoCom</td>
		<td style="width:40px;">Ref</td>
		<td style="width:200px;">Société</td>
		<td>Dernière Modification</td>
		<td>Dernière Validation</td>
		<td>
		<?PHP
		$test11= new helpZoneAffichage("listmodifstand","celderniereactionco","1px solid red");
		echo '<div '.$test11->inTheBalise().'style="position:relative;">Dernières action co</div>';
		?>
		</td>
		</tr>
		<?php
		return ob_get_clean();
	}

	/**
	 * Retourne le code html d'une ligne (<tr>) du tableau des modifications.
	 * @param object $soc mysql result tuple de la table société
	 * @bHelpZone permet de demander l'affichage ou non des Zones d'aides
	 */
	function _getHtml_rowModification($soc, $bHelpZone=false) {
		$comp = new ComparModifStand($soc->ID,$soc->PWD);
		$comp->calculNbProdAvantApresModif();
		$og = &ComparaisonParam::objGlobal();
		$StatutSociete = Permissions::getLabel($soc->StatutCom);
		$ColorStatut = Permissions::getColor($soc->StatutCom);
		// déclaration des aides sur les cellules du bandeau haut de recherche
		if ($bHelpZone){
			$test1 = new helpZoneAffichage("listmodifstand","celmodif","1px solid red");
			$test2 = new helpZoneAffichage("listmodifstand","celtype","1px solid red");
			$test3 = new helpZoneAffichage("listmodifstand","celnb","1px solid red");
			$test4 = new helpZoneAffichage("listmodifstand","celstatut","1px solid red");
			$test5 = new helpZoneAffichage("listmodifstand","celassotech","1px solid red");
			$test6 = new helpZoneAffichage("listmodifstand","celassocom","1px solid red");
			$test7 = new helpZoneAffichage("listmodifstand","celref","1px solid red");
			$test8 = new helpZoneAffichage("listmodifstand","celsociete","1px solid red");
			$test9 = new helpZoneAffichage("listmodifstand","celdernieremodif","1px solid red");
			$test10= new helpZoneAffichage("listmodifstand","celdernierevalid","1px solid red");
			$test13= new helpZoneAffichage("listmodifstand","celdepassement","1px solid red");
            $test14= new helpZoneAffichage("listmodifstand","celpriorite","1px solid red");
		}

		if ($soc->StatutCom<0){
			$coloronline="#D8D8D8";
		}
		else{
			$coloronline="#FFFFFF";
		}
		$colorModif="";
		if ( !empty($soc->DateClient) && mb_strpos($soc->DateClient, '0000', 0, PROJECT_CHARSET)===false
			&& !empty($soc->dtDerModif) && mb_strpos($soc->dtDerModif, '0000', 0, PROJECT_CHARSET)===false ) {

			if ( $soc->dtDerModif > $soc->DateClient ) {
				$colorModif="background-color: #FDFF00;";
			}
		}
		if ( !empty($soc->DateClient) && mb_strpos($soc->DateClient, '0000', 0, PROJECT_CHARSET)===false ) {
			foreach ( $this->modif_prod AS $i=>$prod ) {
				if ( !empty($prod->dtDerModif) && mb_strpos($prod->dtDerModif, '0000', 0, PROJECT_CHARSET)===false ) {

					if ( $prod->dtDerModif > $prod->DateClient ) {
						$colorModif="background-color: #FDFF00;";
					}
				}
			}
		}
		$logo = "L".$soc->ID.".gif";
		//CAT20080320 rajout du $user qui a fait la premiere modif (Ticket #2004)
		$etatSociete = getEtatSociete($soc->ID);
		$tabEtat = explode('_', $etatSociete);

                if ($tabEtat[1] !== 'CLIENT') {
                    $firstModifUser = $tabEtat[2];
                }

		if($soc->profil == "COMMERCIAL"){
			$affiche_asso = "<br />".$soc->AssoCom;
		}
		else{
			$affiche_asso = "";
		}
		$l = $og->GetVar('l');
		$w2ai = makeW2aiSoc($soc->PWD);
		if (empty($soc->DateClient) || mb_strpos($soc->DateClient, '0000', 0, PROJECT_CHARSET)!==false){
			$soc->DateClient = '-';
			$colorModif="background-color: #FDFF00;";
		}
        if (TRUE === isset($soc->GrandCompte) && FALSE === empty($soc->GrandCompte)) {
            $strPriorite = 'GC - ' . $soc->IVPN;
            $strCssClassPriorite = 'statut-gc';
        } else {
            $strPriorite = $soc->IVPN;
            $strCssClassPriorite = 'statut-' . mb_strtolower($soc->IVPN, PROJECT_CHARSET);
        }
		// --------------------------------------------------------------------
		$html = '<tr style="background-color: '.$coloronline.';" id="tr_'.$soc->ID.'" onclick="toOrange(this);">'."\n";
		// 1 Modif (logo)
		$html .= '<td>'."\n";
		$test12= new helpZoneAffichage("listmodifstand","celderniereactionco","1px solid red");
		if ($bHelpZone) $html .= '<div '.$test1->inTheBalise().' style="height:40px;position:relative;">';
		$html .= '<a href="https://'.make_url_site($l).'/restricted/FicheSocieteComparaison/index.php?s='.$soc->ID.'&amp;w='.$w2ai.'&amp;droit=on'.((!empty($_REQUEST['user']))?'&user='.$_REQUEST['user']:'').'" onclick="window.open(this.href);return false;">
				  <img style="cursor:pointer;border:0px;" src="https://'.make_url_site($l,'img').'/images_'.$og->SITE_ID().'/logo-pp/'.$logo.'?r='.rand(0,10000).'" title="'.$soc->ID.'" alt=""/></a>'."\n";
		if ($bHelpZone) $html .= $test1->ferme();
		$html .= '</td>'."\n";
		// 2 Type
		$html .= '<td oncontextmenu="displayMenu(\''.$soc->profil.' '.$firstModifUser.'\');return false;" id="type_'.$soc->ID.'" style="font-weight:bold;text-align:center;">';
		if ($bHelpZone) $html .= '<div '.$test2->inTheBalise().' style="height:40px;position:relative;">';
			$html .= $soc->profil.' <br>'.$firstModifUser;
		if ($bHelpZone) $html .= $test2->ferme();
		$html .= '</td>'."\n";
		// 3 Nb
		$html .= '<td style="text-align:center;">';
		if ($bHelpZone) $html .= '<div '.$test3->inTheBalise().' style="height:40px;position:relative;">';
			$html .= $soc->nb_modif;
		if ($bHelpZone) $html .= $test3->ferme();
		$html .= "</td>\n";
 		// 4 Depassement abo
		$html .= '<td title="'.(abs($soc->StatutCom)==3?(str_replace('<br/>', ' ', $soc->DepasseAbo)):'').'" '.(($soc->DepasseAbo and abs($soc->StatutCom)==3)?'style="border:2px solid red"':'').'><center>';;
		if ($bHelpZone) $html .= '<div '.$test13->inTheBalise().' style="height:40px;position:relative;">';
			$html .= ($comp->getNbProdOnlineAvantModif().'=>'.$comp->getNbProdOnlineApresModif());
		if ($bHelpZone) $html .= $test13->ferme();
		$html .='</center></td>'."\n";
		// 5 Priorité
		$html .= '<td class="' . $strCssClassPriorite . '">';
		if ($bHelpZone) $html .= '<div '.$test14->inTheBalise().' style="height:40px;position:relative;">';
			$html .= $strPriorite;
		if ($bHelpZone) $html .= $test14->ferme();
		$html .= '</td>'."\n";
		// 6 Statut
		$html .= '<td oncontextmenu="displayMenu(\''.addslashes($StatutSociete).'\', 2);return false;" style="background-color:'.$ColorStatut.';color:#FFFFFF;vertical-align:middle;" >';
		if ($bHelpZone) $html .= '<div '.$test4->inTheBalise().' style="height:40px;position:relative;">';
			$html .= $StatutSociete;
		if ($bHelpZone) $html .= $test4->ferme();
		$html .= '</td>'."\n";
		// 7 AssoTech
		$html .= '<td style="text-align:center;">'."\n";
		if ($bHelpZone) $html .= '<div '.$test5->inTheBalise().' style="height:40px;position:relative;">';
			$html .= '<a href="liste_modification.php?assoTech=' . mb_strtolower($soc->TrueAssoTech, PROJECT_CHARSET) . '" >' . $soc->TrueAssoTech . '</a>';
		if ($bHelpZone) $html .= $test5->ferme();
		$html .= "\n</td>\n";
		// 8 AssoCom
		$html .= '<td style="text-align:center;">'."\n";
		if ($bHelpZone) $html .= '<div '.$test6->inTheBalise().' style="height:40px;position:relative;">';
			$html .= '<a href="liste_modification.php?assoCom=' . mb_strtolower($soc->AssoCom, PROJECT_CHARSET) . '" >' . $soc->AssoCom . '</a>';
		if ($bHelpZone) $html .= $test6->ferme();
		$html .= "\n</td>\n";
		// 9 Ref
		$html .= '<td style="text-align:center;">';
		if ($bHelpZone) $html .= '<div '.$test7->inTheBalise().' style="height:40px;position:relative;">';
			$html .= '<a href="#" onclick="OuvreAccess(\''.$soc->AssoTech.'\', \''.$soc->ID.'\');return false;">'.$soc->ID.'</a>';
		if ($bHelpZone) $html .= $test7->ferme();
		$html .= "</td>\n";
		// 10 Societe
		$html .= '<td>';
		if ($bHelpZone) $html .= '<div '.$test8->inTheBalise().' style="height:40px;position:relative;">';
		$html .= '<a href="http://'.$soc->Web.'" title="Site Societe" onclick="window.open(this.href);return false;">'.$soc->Nom.'</a>';
		if ($bHelpZone) $html .= $test8->ferme();
		$html.= '</td>'."\n";
		// 11 Dernière Modification
		$html .= '<td style="text-align:center;'.$colorModif.'" id="td_maj_'.$soc->ID.'" >';
		if ($bHelpZone) $html .= '<div '.$test9->inTheBalise().' style="height:40px;position:relative;">';
			$html .= $soc->dtDerModif;
		if ($bHelpZone) $html .= $test9->ferme();
		$html .= '</td>'."\n";
		// 12 Dernière Validation
		$html .= '<td style="text-align:center;'.$colorModif.'" id="td_majc_'.$soc->ID.'" >';
		if ($bHelpZone) $html .= '<div '.$test10->inTheBalise().' style="height:40px;position:relative;">';
			$html .= $soc->DateClient;
		if ($bHelpZone) $html .= $test10->ferme();
		$html .= '</td>'."\n";
		//tableau de société javascript
		$tab='  <script type="text/javascript">
					//<![CDATA[
					tabID_soc[index_id] = new Array(\''.$soc->ID.'\',\''.$soc->profil.' '.$firstModifUser.'\', \''.addslashes($StatutSociete).'\');
					index_id++;
					//]]>
				</script>';
		// 12 Dernières action co, on affiche action co si on en a (par défaut on se dit qu'on va en avoir).

		if( ($actionco = $this->drawActionsCommercial($soc)) != '' ){
			$html .= '
				<td>
					<div id="act'.$soc->ID.'" style="display:none;">'.$actionco.'</div>
					<div style="cursor:pointer;" onclick="$(\'#ActionCoDialog\').dialog(\'destroy\').dialog({title: \'Action Co\',width: \'96%\'}).html($(\'#act'.$soc->ID.'\').html());" onmouseover="old_affiche=afficher;afficher=true;afficherBulle(\'act'.$soc->ID.'\',-900,25);" onmouseout="cacherBulle();afficher=old_affiche;" onmousemove="get_position;afficheDetailBulle(\'ladivhelp\',-900,25);">
						<b>dernières action co</b>
					</div>
				</td>
			';
		}
		else{
			$html .= '
				<td>
					&nbsp;
				</td>
			';
		}
		$html .= "</tr>\n";
		$html .= $tab."\n";
		return $html;
	}

	/**
	 * drawActionsCommercial() draws one table for each action from a commercial associated to the company $soc
	 * designed to fit a floating div
	 * @param $soc, the company, societe Object
	 * @return html code, tables
	 */
	function drawActionsCommercial($soc){

		$soc_assotech = array();
		if(!empty($soc->TrueAssoTech)){
			$soc_assotech[] = $soc->TrueAssoTech;
		}

		if(!empty($soc->catAssoTech)){
			$soc_assotech[] = $soc->catAssoTech;
		}

        $query = "
			SELECT *
			FROM `Action co`
			WHERE RefFiche='".$soc->ID."'
			  AND `IdentifCom` IN ('".implode("','",$soc_assotech)."')
			  AND Validation='0'
			ORDER by DateActionCo DESC
		";

		$res = mysql_load_balanced_query($query);

		$actionco = '';
        if (FALSE !== $res) {
            while ($row=mysql_fetch_array($res)) {
                $date = mb_substr($row['DateActionCo'], 0, 10, PROJECT_CHARSET);
                if ($row['heureActionCo'] && mb_strlen($row['heureActionCo'], PROJECT_CHARSET)>0){
                    $date .= ' ' . mb_substr($row['heureActionCo'], 11, 5, PROJECT_CHARSET);
                }
                $actionco .= '
                    <table style="width:96%;margin: 16px; border-collapse: collapse;">
                        <tr style="background-color:#C0C0C0;">
                            <td style="padding: 2px 8px; border:1px solid #000000;width: 100px;">
                                '.$date.'
                            </td>
                            <td style="padding: 2px 8px; border:1px solid #000000;">
                                '.$row['Titre'].'
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 8px; border:1px solid #000000;" colspan="2">
                                '.stripslashes($row['Comentaires']).'
                            </td>
                        </tr>
                    </table>
                ';
            }
        }

		return $actionco;
	}
	/**
	 * Retourne le code html des formulaire pour la page de liste des modifications
	 * @return $string
	 */
	function _getHtml_hiddenForm() {
		$w2ai = ComparaisonParam::get('w2ai');
		$form='
		<form id="form_liste" action="">
			<p><input type="hidden" value="" id="TypeSelected" name="TypeSelected"/></p>
		</form>
		<form id="formulaire" action="/restricted/FicheSociete.php">
			<p><input type="hidden" name="s" value=""/>
			<input type="hidden" name="w" value="'.$w2ai.'"/>
			<input type="hidden" name="droit" value="on"/></p>
		</form>';
		return $form;
	}
	/**
	 * Retourne le code html contenu dans les balises head
	 * @return string
	 */
	function _getHtml_head() {
		global $__GLOB__;
		$head='
		<head>
			<title>Liste des modifications</title>
			<meta http-equiv="Content-Type" content="text/html; charset=' . PROJECT_CHARSET . '"/>
			<link rel="stylesheet" href="../FicheSociete_Style.css" type="text/css"/>
			<style type="text/css">
			.menuItem {
				font-family:verdana,arial,sans-serif;
				font-size:10pt;
				width:100px;
				padding-left:20px;
				background-color:menu;
				color:black
			}
			.highlightItem {
				font-family:verdana,arial,sans-serif;
				font-size:10pt;
				width:100px;
				padding-left:20px;
				background-color:highlight;color:white;
			}
			.clickableSpan {
				padding:4px;
				width:500px;
				background-color:blue;
				color:white;
				border:5px gray solid;
			}
			#ladivhelp{
				border:2px dotted #000000;
				background-color:#FFFFFF;
				text-align:left;
				margin:auto;
				width:700px;
				visibility:hidden;
				position:absolute;
				padding-left:5px;
				padding-right:5px;
				overflow: auto;
			}
			</style>
			<link type="text/css" rel="stylesheet" href="/lib/jquery/themes/'.$__GLOB__->SITE_ID().'/ui.core.css"/>
			<link type="text/css" rel="stylesheet" href="/lib/jquery/themes/'.$__GLOB__->SITE_ID().'/ui.theme.css"/>
			<link type="text/css" rel="stylesheet" href="/lib/jquery/themes/'.$__GLOB__->SITE_ID().'/ui.dialog.css"/>
			<script type="text/javascript" src="/lib/jquery/jquery.js"></script>
			<script type="text/javascript" src="/lib/jquery/ui/jquery.ui.js"></script>
			<script type="text/javascript" src="/restricted/FicheSocieteComparaison/comparaison.fun.js"></script>
			<script type="text/vbscript" src="/restricted/vbs/virtualexpo.vbs.php"></script><br />
			<script type="text/javascript" src="/restricted/XmlHttpGen.js"></script>
			'.jsAide().'
		</head>';
		return $head;
	}
	/**
	 * Retourne le code html du tableau des societes bloquées.
	 * @return string
	 */
	function _getHtml_tableBloque(){
		$nb_bloque = count($this->soc_bloque);
		$tablebloquee='
		<p><br/><br/></p>
		<div style="text-align:center;text-decoration:underline;font-weight:bold;margin-bottom:10px;" title="la liste ci-dessous présente toutes les fiches sur lesquelles il y a des modifications initiées par VirtualExpo et sur lesquelles, donc, les clients ne peuvent pas faire de modifications">Liste des fiches bloquées pour les clients ('.$nb_bloque.')</div>
		<table border="1" cellpadding="10" cellspacing="0" style="border-collapse: collapse; border: solid #C0C0C0;margin:auto;">';
		if($nb_bloque>0){
			$i=0;
			foreach($this->soc_bloque AS $idSoc => $soc){
				if ($i==0){
					$tablebloquee.=$this->_getHtml_rowBloque($soc,true);
				}
				else{
					$tablebloquee.=$this->_getHtml_rowBloque($soc);
				}
				$i++;
			}
		}
		else{
			$tablebloquee.='<tr><td>Il n\'y a aucune fiche bloquée pour le client actuellement</td></tr>';
		}
		$tablebloquee.='</table>';
		return $tablebloquee;
	}
	/**
	 * Retourne le code html d'une ligne du tableau des societes bloquée
	 * @return string
	 */
	function _getHtml_rowBloque($soc, $bHelpZone=false){
		$comp = new ComparModifStand($soc->ID,$soc->PWD);
		$comp->calculNbProdAvantApresModif();
		$og = &ComparaisonParam::objGlobal();
		$w2ai = makeW2aiSoc($soc->PWD);
		$logo = "L".$soc->ID.".gif";
		$color_maj = !empty($soc->DateClient) && mb_strpos($soc->DateClient, '0000', 0, PROJECT_CHARSET)===false ? "style='color:red'" : '';
		// ajout d'une zone d'aide
		if ($bHelpZone){
			$test12= new helpZoneAffichage("listmodifstand","debloquerclient","1px solid red");
		}
		$StatutSociete = Permissions::getLabel(abs($soc->StatutCom));
		$ColorStatut = Permissions::getColor($soc->StatutCom);
		if ($soc->StatutCom<0){
			$coloronline="#F8F8F8";
		}
		else{
			$coloronline="#FFFFFF";
		}
        if (TRUE === isset($soc->GrandCompte) && FALSE === empty($soc->GrandCompte)) {
            $strPriorite = 'GC - ' . $soc->IVPN;
            $strCssClassPriorite = 'statut-gc';
        } else {
            $strPriorite = $soc->IVPN;
            $strCssClassPriorite = 'statut-' . mb_strtolower($soc->IVPN, PROJECT_CHARSET);
        }
		if (empty($soc->DateClient) || mb_strpos($soc->DateClient, '0000', 0, PROJECT_CHARSET)!==false) $soc->DateClient = '-';
		$soc->dtDerModif;
		$l = $og->GetVar('l');
		$rowbloquee= '<tr style="background-color:'.$coloronline.'">';
		// 1 Modif
		$rowbloquee.= '
				<td style="text-align:center;">
					<a href="https://'.make_url_site($l).'/restricted/FicheSocieteComparaison/index.php?s='.$soc->ID.'&amp;w='.$w2ai.'&amp;droit=on'.((!empty($_REQUEST['user']))?'&user='.$_REQUEST['user']:'').'" onclick="window.open(this.href);return false;">
						<img style="cursor:hand;border:0px;" src="https://'.make_url_site($l,'img').'/images_'.$og->SITE_ID().'/logo-pp/'.$logo.'?r='.rand(0,10000).'" title="'.$soc->ID.'" alt=""/>
					</a>
				</td>';
		// 2 Nb Modif
		$rowbloquee.= '<td style="text-align:center;">'.$soc->nb_modif.'</td>';
		// 2Bis Depassement
		$rowbloquee .= '<td title="'.($soc->StatutCom==3?(str_replace('<br/>', ' ', $soc->DepasseAbo)):'').'" '.(($soc->DepasseAbo and $soc->StatutCom==3)?'style="border:2px solid red"':'').'><center>'.($comp->getNbProdOnlineAvantModif().'=>'.$comp->getNbProdOnlineApresModif()).'</center></td>'."\n";
		// 3 Priorité
		$rowbloquee.= '<td class="' . $strCssClassPriorite . '">' . $strPriorite . '</td>';
		// 4 Status
		$rowbloquee.= '<td style="background-color:'.$ColorStatut.';color:#FFFFFF;vertical-align:middle;">'.$StatutSociete.'</td>';
		// 5 AssoTech
		$rowbloquee.= '<td style="text-align:center;">'.$soc->AssoTech.'</td>';
		// 6 AssoCom
		$rowbloquee.= '<td style="text-align:center;">'.$soc->AssoCom.'</td>';
		// 7 Ref
		$rowbloquee.= '<td style="text-align:center;"><a href="#" onclick="OuvreAccess(\''.$soc->AssoTech.'\', \''.$soc->ID.'\');return false;">'.$soc->ID.'</a></td>';
		// 8 Societe
		$rowbloquee.= '
				<td>
					<table style="width:100%;border:0px;" cellspacing="0" cellpadding="0">
					<tr>
						<td style="width:200px">
							<a href="http://'.$soc->Web.'" title="Site Societe" onclick="window.open(this.href);return false;">'.$soc->Nom.'</a>
						</td>
						<td style="width:20px;">
							<a href="https://'.make_url_site($l).'/restricted/FicheSociete.php?s='.$soc->ID.'&amp;w='.$w2ai.'&amp;droit=on" title="Fiche DI" onclick="window.open(this.href);return false;">=on</a>
						</td>
						<td style="width:5px;"></td>
					</tr>
					</table>
				</td>';
		// 9 Derniere modification
		$rowbloquee.= '<td style="text-align:center;" '.$color_maj.' >'.$soc->dtDerModif.'</td>';
		// 10 Derniere validation
		$rowbloquee.= '<td style="text-align:center;" '.$color_maj.' >'.$soc->DateClient.'</td>';
		// 11
		$rowbloquee .= '<td style="text-align:center;cursor:pointer;" onclick="debloquer_client('.$soc->ID.');document.location.reload();" title="permettre au client de faire de nouvelles modifications">';
		if ($bHelpZone) $rowbloquee .= '<div '.$test12->inTheBalise().' style="padding-top:10px;padding-bottom:10px;position:relative;">';
		$rowbloquee .= 'Débloquer pour le client';
		if ($bHelpZone) $rowbloquee .= $test12->ferme();
		$rowbloquee .= '</td>';
		$rowbloquee.= '</tr>';
		return $rowbloquee;
	}
	/**
	 * Méthode permettant de transmettre la bonne url pour la création de la pagination, permet de réutiliser la classe sans
	 * dépendre de l'URL.
	 * @param string $url l'url permettant de générer la pagination
	 */
	function setUrl($url){
		$this->urlPagin=$url;
	}
}
?>
