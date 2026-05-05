<?php
include_once("/home/dirind/www/".$SITE_NAME."/restricted/helpZone/helpZoneAffichage.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/LibDate.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/waitSearch.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/GestionLog.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/const/application.const.php");
require_once VE_COMMONS_CONFIG_PATH . 'enums/PDFStatusEnum.class.php';

class select_pdf{

	public $filtres = 	array(	'manqueDetails'=>false,
								'pdf_id'=>false,
								'societe_id'=>false,
								'societe_nom'=>false,
								'societeAssocom'=>false,
								'societeAssotech'=>false,
								'pdf_pdfstatus'=>false,
								'pdf_reco_lg'=>false,
								'pdf_verif_statut'=>false,
								'pdf_pages_sign'=>false,
								'pdf_pages'=>false,
								'langues'=>false,
								'pdfs_no_title'=>false,
								'pdf_tri'=>false,
								'ErrorDetail'=>false
						);
	public $todo		=false;
	public $total		=false;
	public $totalPage	=false;
	public $page		=false;
	public $nbParPage	=false;

	public $INFOS_h		='';
	public $INFOS_pb	='';

	public 	$helpZone 	= array();
	public 	$waitSearch	= false;
	private $objGlob 	= false;
	private $listePbVo	= array('Unable to find local file', 'Can\'t open input file');


	public function __construct(){
		global $__GLOB__;
		$this->objGlob = &$__GLOB__;
		$this->waitSearch = new waitSearch("Veuillez patienter, chargement en cours");
	}
	public function ScriptsJS(){
		//todo passer par le CSM backoffice
		$clearLg='';
		foreach(Application::getAllLanguage() as $lc){
			$clearLg.='document.getElementById("langues'.$lc.'").checked = "";';
		}

		$out = '
	<script language="javascript" src="/scripts/win_utils.js"></script>
	<script language="javascript" src="/restricted/XmlHttpGen.js"></script>
	<script language="javascript" src="/private/select_pdf.js"></script>
	<script language="javascript">
		function clearLg(){'.$clearLg.'}
		function pdf_langueOK(id_pdf,val){
			set_selected(id_pdf);
			document.getElementById("imgLg"+id_pdf).src=\'/images_'.$this->objGlob->SITE_ID().'/2ai/feu_vert.jpg\';
			pdf_langue_win = window.open(\'/private/PDFLangueOk.php?IDPdf=\'+id_pdf+\'&val=\'+val,\'pdf_langueOk_\'+id_pdf,\'width=800,height=600,resizable=1,scrollbars=1\');
			pdf_langue_win.focus();
		}

		function voir_img(id){
			var tab = id.split("_");
			var id_pdf = tab[0];
			var num_page = tab[1];
			var id_soc = tab[2];
			var D = new Date();
			var big_div = document.getElementById("div_big_img");
			big_div.innerHTML = "<img 	id=\'big_img\' src=\'https://'.make_url_site($this->objGlob->l).'/pdf/repository_'.$this->objGlob->SITE_ID().'/"+id_soc+"/"+id_pdf+"_"+num_page+"b.jpg?"+D.getTime()+"\' onClick=\"document.getElementById(\'div_big_img\').style.display=\'none\';\" style=\'border:1px solid #000000\'><br><center><a onClick=\"document.getElementById(\'div_big_img\').style.display=\'none\';\" style=\'cursor:pointer;\'>Fermer</a></center>";
			big_div.style.display=\'block\';
			var new_h = 500;
			var myHeight=0;
			if( typeof( window.innerHeight ) == \'number\' ) {
				myHeight = window.innerHeight;
			}
			else if( document.documentElement && document.documentElement.clientHeight ) {
				myHeight = document.documentElement.clientHeight;
			}
			else if( document.body && document.body.clientHeight ) {
				myHeight = document.body.clientHeight;
			}
			var top = Math.round(document.body.scrollTop + (myHeight/2) - (new_h/2));
			document.getElementById("big_img").style.height = new_h+\'px\';
			big_div.style.display=\'block\';
			big_div.style.top=top+\'px\';
			big_div.style.width = big_div.offsetWidth+\'px\';
			big_div.style.left = \'50%\';
			big_div.style.marginLeft = \'-\'+(big_div.offsetWidth/2)+\'px\';
		}
	</script>
			';
		$out.= jsAide();//Ajout du javascript pour afficher l'aide
		$out.= $this->waitSearch->getJS(); //renvoi les scripts utilisés par la div
		return $out;
	}

	public function ScriptsCSS(){
		//todo passer par le CSM backoffice
		$out = '
	<style>
		/* --------------------------------------- */
		body{
			font-family:Arial,helvetica,sans-serif;
			background-color:'.$this->objGlob->SITE_BGCOLOR().';
			margin:0px;
			padding-top:10px;
			font-size:12px;

		}
		h1{ font-size:18; color:white; }
		a{color:#FFFFFF;text-decoration:none;}
		a:hover{color:#FFFFFF}
		/* --------------------------------------- */
		.smallText{
			font-family:Arial,helvetica,sans-serif;
			font-size:10px;
		}
		.mediumText{
			font-family:Arial,helvetica,sans-serif;
			font-size:13px;
		}
		.white{color:white;}
		.red{color:red;}
		.remarquable{color:'.$this->objGlob->SITE_FGCOLOR().';}
		/* --------------------------------------- */
		#tableauFiltres{
			width:600px;
			background-color:#DDDDDD;
		}
		#tableauFiltres tr{
			background-color:#EEEEEE;
		}
		#tableauFiltres td{
			text-align:center;
		}



		#div_big_img{
			position : absolute;
			padding: 10 10 10 10;
			background-color:#777777;
			border: 1px groove #555555;
		}
		#SynthesisArray {
			border-spacing: 0px;
			border-collapse: collapse;
			background-color: '.$this->objGlob->SITE_BGCOLOR().';
			color: #FFFFFF;
			cursor: pointer;
		}
		#SynthesisArray td {
			padding:3px;
			text-align: center;
			vertical-align: middle;
			border: 1px solid #FFFFFF;
		}
	</style>';
		$out.= $this->waitSearch->getCSS(); //renvoi les styles utilisés par la div
		return $out;
	}

	public function setAction($v){
		$this->todo = $v;
	}
	public function setFiltre($k, $v){
		if(array_key_exists($k, $this->filtres)) $this->filtres[$k] = $v;
		else throw new Exception('setFiltre(): filtre '.$k.' inconnu par la classe');
	}
	public function getFiltre($k){
		if(array_key_exists($k, $this->filtres)) return $this->filtres[$k];
		throw new Exception('getFiltre(): filtre '.$k.' inconnu par la classe');
	}
	public function getSelectQuery($pages_blanches=false){
		$q = "
			SELECT 	PDF.ID,
					PDF.IDSociete,
					PDF.PDFStatus,
					PDF.Langue,
					PDF.Pages,
					PDF.PageCouv,
					PDF.IDRegroup,
					PDF.FaitParCommercial,
					PDF.Colorspace,
					PDF.HiddenText,
					PDF.OCROk,
					PDF.Title,
					PDF.RecoLgStatut,
					PDF.RecoLgLog ,
					PDF.DateCreation,
					PDF.DateVerif,
					PDF.PageSize,
					PDF.FileSize,
					PDF.Infos,
					PDF.ErrorDetail,
					PDF.NumberOfProcessLaunch,
					DATE_FORMAT(PDF.MAJ, '%Y-%m-%d') as MAJStr,
					DATE_FORMAT(PDF.MAJ, '%Y-%m-%d %H:%i:%s') as MAJ ,
					DATE_FORMAT(PDF.DateVerif, '%Y-%m-%d') as DateVerifStr,
					DATE_FORMAT(PDF.DateCreation, '%Y-%m-%d') as DateCreationStr,
					Societe.Nom,
					Societe.PWD,
					Societe.StatutCom";
		if($this->filtres['manqueDetails']){
			$q .= ",
					IF( PDFDetails.IDPDF IS NULL , 0, COUNT( 1 )) AS PagesDetails";
		}
		$q .= '
		FROM PDF
		INNER JOIN Societe ON Societe.ID = PDF.IDSociete ';
		if($this->filtres['manqueDetails']){
			$q .= "
		LEFT JOIN PDFDetails ON PDFDetails.IDPDF = PDF.ID ";
		}
		if($this->filtres['pdf_id']) {
			$q .= "
		WHERE PDF.ID = '".$this->filtres['pdf_id']."'";
		}
		else{
			$q .= '
		WHERE 1';

			//Filtre sur le champs societe_id
			if( $this->filtres['societe_id'] ) $q .= " AND PDF.IDSociete = '".$this->filtres['societe_id']."' \n";

			//Filtre sur le champs societe_nom
			if( $this->filtres['societe_nom'] ) $q .= " AND Societe.Nom LIKE \"%".$this->filtres['societe_nom']."%\" \n";

			//Filtre sur le champs societeAssocom
			if( $this->filtres['societeAssocom'] ) $q .= " and Societe.AssoCom='".$this->filtres['societeAssocom']."' ";

			//Filtre sur le champs societeAssotech
			if( $this->filtres['societeAssotech'] ) $q .= " and Societe.AssoTech='".$this->filtres['societeAssotech']."' \n";

			//Filtre sur le champs pdf_pdfstatus
			if( $this->filtres['pdf_pdfstatus'] ){
				$statusArray = explode("|",$this->filtres['pdf_pdfstatus']);
				$sous_q="";
				foreach($statusArray as $status){
					$sous_q .= "PDF.PDFStatus = '".$status."' OR ";
				}
				$sous_q = mb_substr($sous_q, 0, -4, PROJECT_CHARSET);
				$q .= " AND (".$sous_q.")\n";
			}
			else {
				$q.=' AND PDF.PDFStatus != "Deleted"';
			}

			//Filtre sur le champs ErrorDetail
			if($this->filtres['ErrorDetail']){
				$conditionErreur = '0';
				foreach($this->listePbVo as $txtPb){
					$conditionErreur.= ' OR PDF.ErrorDetail LIKE "%'.$txtPb.'%"';
				}
				if ($this->filtres['ErrorDetail'] && ($this->filtres['ErrorDetail']=="pbVo")){
					$q.=" AND (".$conditionErreur.") \n";
				}
				elseif ($this->filtres['ErrorDetail'] && ($this->filtres['ErrorDetail']=="noPbVo")){
					$q.=" AND NOT (".$conditionErreur.") \n";
				}
			}
			//Filtre sur le champs RecoLgStatut
			if ($this->filtres['pdf_reco_lg'] && ($this->filtres['pdf_reco_lg']!="PasDeTexteIndexe")){
				$q.=" AND PDF.RecoLgStatut='".$this->filtres['pdf_reco_lg']."' \n";
			}

			//Filtre sur le champs DateVerif
			if ($this->filtres['pdf_verif_statut']=="OK") {
				$q .= " AND isVerified = 1 \n";
			}
			elseif ($this->filtres['pdf_verif_statut']=="KO") {
				//2009-09-10= Date de mise en place du nouveau moteur de traitement
				$q .= " AND isVerified = 0\n";
			}
			elseif ($this->filtres['pdf_verif_statut']=="NO") {
				$q .= "  AND isVerified = 0 \n";
			}
			elseif ($this->filtres['pdf_verif_statut']=="NO+KO") {
				//2009-09-10= Date de mise en place du nouveau moteur de traitement
				$q .= "  AND 	isVerified = 0 \n";
			}

			//Filtre sur le champs Pages
			if( $this->filtres['pdf_pages_sign'] ) {
				$q .= " AND PDF.Pages ".$this->filtres['pdf_pages_sign']." '".$this->filtres['pdf_pages']."' \n";
			}

			//Filtre sur le champs Langue
			if( $this->filtres['langues'] ) {
				$q .= " AND ( 0 ";
				for($i=0;$i<count($this->filtres['langues']);$i++){
					$q .= " OR PDF.Langue='".$this->filtres['langues'][$i]."' ";
				}
				$q .= " ) ";
			}

			//Selection sur le champs ID
			if($pages_blanches){
				$q .= " AND PDF.ID in ('".join("','",$pages_blanches)."') ";
			}

			//Filtre sur le champs Title
			if($this->filtres['pdfs_no_title']){
				$q .= " AND TRIM(PDF.Title)='' ";
			}

			//Regroupement sur le champs PagesDetails
			if($this->filtres['manqueDetails']){
				$q .= " GROUP BY PDF.ID HAVING PagesDetails < PDF.Pages";
				$this->filtres['pdf_tri'] = "PagesDetails asc";
			}

			//ORDER BY
			if( $this->filtres['pdf_tri'] ) {
				$q .= " order by " .$this->filtres['pdf_tri'];
			}
			else{
				$q .= "order by Societe.ID asc, PDF.IDRegroup desc, PDF.ID desc";
			}
		}
		return $q;
	}


	public function getSelectRechercherPagesBlanches(&$pages_blanches=false){
		$flock = "/home/dirind/www/".$this->objGlob->SITE_NAME()."/pdf/repository_".$this->objGlob->SITE_ID()."/pdf_pages_blanches.lock";
		$fichier = "/home/dirind/www/".$this->objGlob->SITE_NAME()."/pdf/repository_".$this->objGlob->SITE_ID()."/pdf_pages_blanches.inc.php";
		if(!file_exists($flock)){
			if(file_exists($fichier)){
				ob_start();
				include($fichier);
				ob_end_clean();
				$pages_blanches = unserialize(stripslashes($tab_page_blanche));
				if(is_array($pages_blanches)){
					if(count($pages_blanches)>0){
						$q = "  SELECT 	PDF.ID,
										PDF.IDSociete,
										PDF.PDFStatus,
										PDF.Langue,
										PDF.Pages,
										PDF.PageCouv,
										PDF.PageSize,
										PDF.FileSize,
										PDF.IDRegroup,
										PDF.Title ,
										PDF.Colorspace,
										PDF.RecoLgStatut,
										PDF.RecoLgLog ,
										PDF.DateCreation,
										PDF.DateVerif,
										DATE_FORMAT(PDF.DateCreation, '%Y-%m-%d') as DateCreationStr,
										DATE_FORMAT(PDF.MAJ, '%Y-%m-%d') as MAJStr,
										DATE_FORMAT(PDF.MAJ, '%Y-%m-%d %H:%i:%s') as MAJ,
										Societe.StatutCom,
										Societe.Nom
						 		FROM PDF
						  		INNER JOIN Societe ON Societe.ID = PDF.IDSociete
						   		WHERE PDF.PDFStatus != 'Deleted' ";
						$liste_pdf = "'";
						foreach($pages_blanches as $k => $tab){
							$liste_pdf .= join("','",array_keys($tab));
							$liste_pdf .= "','";
						}
						$liste_pdf = mb_substr($liste_pdf, 0, -2, PROJECT_CHARSET);
						$q .= " AND PDF.ID in (".$liste_pdf.") ";
						if( $this->pdf_tri ) {
							$q .= " ORDER BY " .$this->pdf_tri;
						}
						$this->INFOS_pb = "Affichage des catalogues contenant des pages blanches";
					}
					else{
						$this->INFOS_pb = "Aucun catalogue ne contient de page blanche";
					}
				}
			}
			else{
				$this->INFOS_pb = "Recherche des catalogues avec des pages blanches lancée";
				exec("php -q -f /home/dirind/www/".$this->objGlob->SITE_NAME()."/private/PDF2PDF_pages_blanches.php ".$this->objGlob->SITE_ID()." ".$this->objGlobal->SITE_NAME()." > /dev/null 2>&1 &");
				usleep(500000);
			}
		}
		else{
			$this->INFOS_pb = "Recherche des catalogues avec des pages_blanches déjà en cours !";
		}
		return $q;
	}

	public function getSelectRechercherHauteurInf1000(){
		$flock = "/home/dirind/www/".$this->objGlob->SITE_NAME()."/pdf/repository_".$this->objGlob->SITE_ID()."/pdf_hauteur_inf_1000.lock";
		$fichier = "/home/dirind/www/".$this->objGlob->SITE_NAME()."/pdf/repository_".$this->objGlob->SITE_ID()."/pdf_hauteur_inf_1000.inc.php";
		if(!file_exists($flock)){
			if(file_exists($fichier)){
				ob_start();
				include($fichier);
				ob_end_clean();
				$hauteur_inf_1000 = unserialize(stripslashes($tab_hauteur_inf_mil));
				if(is_array($hauteur_inf_1000)){
					if(count($hauteur_inf_1000)>0){
						$q = "	SELECT 	PDF.ID,
										PDF.IDSociete,
										PDF.PDFStatus,
										PDF.Langue,
										PDF.Pages,
										PDF.PageCouv,
										PDF.IDRegroup,
										PDF.PageSize,
										PDF.FileSize,
										PDF.Colorspace,
										PDF.Title,
										PDF.RecoLgStatut,
										PDF.RecoLgLog,
										PDF.DateCreation,
										DATE_FORMAT(PDF.MAJ, '%Y-%m-%d') as MAJStr,
										DATE_FORMAT(PDF.MAJ, '%Y-%m-%d %H:%i:%s') as MAJ,
										DATE_FORMAT(PDF.DateCreation, '%Y-%m-%d') as DateCreationStr,
										PDF.DateVerif,
										Societe.StatutCom,
										Societe.Nom
						 FROM PDF
						 INNER JOIN Societe ON Societe.ID = PDF.IDSociete
						 WHERE PDF.PDFStatus != 'Deleted' ";
						$liste_pdf = "'";
						foreach($hauteur_inf_1000 as $k => $tab){
							$liste_pdf .= join("','",array_keys($tab));
							$liste_pdf .= "','";
						}
						$liste_pdf = mb_substr($liste_pdf, 0, -2, PROJECT_CHARSET);
						$q .= " AND PDF.ID in (".$liste_pdf.") ";
						if( $this->pdf_tri ) {
							$q .= " order by " .$this->pdf_tri;
						}
						$this->INFOS_h = "Affichage des catalogues ayant des pages jpg de hauteur < 1000 px";
					}
					else{
						$this->INFOS_h = "Aucun catalogue ne contient de page jpg de hauteur < 1000 px";
					}
				}
			}
			else{
				$this->INFOS_h = "Recherche des catalogues avec des pages jpg de hauteur < 1000px lancée";
				exec("php -q -f /home/dirind/www/".$this->objGlob->SITE_NAME()."/private/PDF2PDF_hauteur_inf_1000.php ".$this->objGlob->SITE_ID()." ".$this->objGlob->SITE_NAME()." > /dev/null 2>&1 &");
				usleep(500000);
			}
		}
		else{
			$this->INFOS_h = "Recherche des catalogues avec des pages jpg de hauteur < 1000px déjà en cours !";
		}
		return $q;
	}



	public function getHtmlTabFiltres(){
		//PREPARATION SORTIE
		// requete assocom
		$queryAssocom = "select ID from common.SignatureVE where Profil LIKE 'commercial%' and Charge".$this->objGlob->SITE_ID().">0 Order by ID";
		$resultAssocom = mysql_load_balanced_cache_query($queryAssocom);
		$listeAssocom = '<select name="societeAssocom" class="smallText">'."\n";
		$listeAssocom .= '<option value="" selected>---</option>'."\n";
		while(list($ID) = mysql_fetch_row($resultAssocom)){
			$listeAssocom .= "<option value='".$ID."'  ".($this->getFiltre('societeAssocom')==$ID?"selected":"").">".$ID."&nbsp;</option>\n";
		}
		$listeAssocom .= '</select>'."\n";
		// requete assotech
		$queryAssotech = "select ID from common.SignatureVE where Profil='technique' and Charge".$this->objGlob->SITE_ID().">0 Order by ID";
		$resultAssotech = mysql_load_balanced_cache_query($queryAssotech);
		$listeAssotech = '<select name="societeAssotech" class="smallText">'."\n";
		$listeAssotech .= '<option value="" selected>---</option>'."\n";
		while(list($ID) = mysql_fetch_row($resultAssotech)){
			$listeAssotech .= "<option value='".$ID."'  ".($this->getFiltre('societeAssotech')==$ID?"selected":"").">".$ID."&nbsp;</option>\n";
		}
		$listeAssotech .= '</select>'."\n";
		// case à cocher
		$cac = '';
		foreach(Application::getAllLanguage() as $lc){
			$cac.='<input 	type="checkbox"
							name="langues[]"
							id="langues'.$lc.'"
							'.($this->getFiltre('langues') && in_array($lc,$this->getFiltre('langues')) ? " checked" : "").'
							value="'.$lc.'"
							style="margin-left:30px;">'.$lc;
		}
		$chk = 'selected="selected" '; //init utile

		//SORTIE HTML
		$out =  '
		<table  border="0" id="tableauFiltres" class="smallText">

			<tr><td >
				ID pdf: <input type="text" name="pdf_id" value="'.$this->getFiltre('pdf_id').'" class="smallText" size="5"><br />
				<i>- ou -</i><br/>
				Choix avec critères de sélection
			</td></tr>

			<tr><td>
				ID société: 	<input type="text" name="societe_id" value="'.$this->getFiltre('societe_id').'" class="smallText"  size="5"><br>
				Nom société : 	<input type="text" name="societe_nom" value="'.$this->getFiltre('societe_nom').'" class="smallText"><br>
			</td></tr>

			<tr><td>
				Assocom :
				'.$listeAssocom.'
			</td></tr>

			<tr><td>
				Assotech :
				'.$listeAssotech.'
			</td></tr>

			<tr><td>
				'.$cac.'
				<br>Etat :
				<select name="pdf_pdfstatus" class="smallText">
					<option value="" '.( $this->getFiltre('pdf_pdfstatus')=='' ? $chk : '').'>-</option>
					<option value="' . PDFStatusEnum::DELETED . '" '.($this->getFiltre('pdf_pdfstatus') == PDFStatusEnum::DELETED ? $chk : '').'>Supprimé</option>
					<option value="' . PDFStatusEnum::ONLINE . '" '.($this->getFiltre('pdf_pdfstatus') == PDFStatusEnum::ONLINE ? $chk : '').'>En ligne</option>
					<option value="' . PDFStatusEnum::AWAITING_PROCESS . '" '.($this->getFiltre('pdf_pdfstatus') == PDFStatusEnum::AWAITING_PROCESS ? $chk : '').'>A traiter</option>
					<option value="' . PDFStatusEnum::TO_CLEAN_TEXT . '" '.($this->getFiltre('pdf_pdfstatus') == PDFStatusEnum::TO_CLEAN_TEXT ? $chk : '').'>En attente de nettoyage</option>
					<option value="' . PDFStatusEnum::ERROR . '" '.($this->getFiltre('pdf_pdfstatus') == PDFStatusEnum::ERROR ? $chk : '').'>Erreur</option>
				</select>
			</td></tr>

			<tr><td>
				Reconnaissance des langues :
				<select name="pdf_reco_lg" class="smallText">
					<option value="" '.($this->getFiltre('pdf_reco_lg')=='' ? 'selected' : '').'>-</option>
					<option value="PasDeTexteIndexe" '.($this->getFiltre('pdf_reco_lg')=='PasDeTexteIndexe' ? $chk : '').'>Pas de texte indexé</option>
					<option value="PasDeTexte" '.($this->getFiltre('pdf_reco_lg')=='PasDeTexte' ? $chk : '').'>Pas de texte visible</option>
					<option value="LangueOK" '.($this->getFiltre('pdf_reco_lg')=='LangueOK' ? $chk : '').'>Langue OK</option>
					<option value="LangueNOK" '.($this->getFiltre('pdf_reco_lg')=='LangueNOK' ? $chk : '').'>Langue pas OK</option>
				</select>
			</td></tr>

			<tr><td>
				Vérif :
				<select name="pdf_verif_statut" class="smallText">
					<option value="" '.($this->getFiltre('pdf_verif_statut')=="" ? $chk : "").'>-</option>
					<option value="NO+KO" '.($this->getFiltre('pdf_verif_statut')=="NO+KO" ? $chk : '').'>Jamais vérifié (Nouveau) + A re-vérifier (PDF Modifié)</option>
					<option value="NO" '.($this->getFiltre('pdf_verif_statut')=="NO" ? $chk : '').'>Jamais vérifié (Nouveau)</option>
					<option value="OK" '.($this->getFiltre('pdf_verif_statut')=="OK" ? $chk : '').'>Vérif OK</option>
					<option value="KO" '.($this->getFiltre('pdf_verif_statut')=="KO" ? $chk : '').'>A re-vérifier (PDF Modifié)</option>
				</select>
			</td></tr>

			<tr><td>
				Nb de pages :
				<select name="pdf_pages_sign" class="smallText">
					<option value="" '.(!$this->getFiltre('pdf_pages_sign') ? $chk : '').'></option>
					<option value="<=" '.($this->getFiltre('pdf_pages_sign')=="<=" ? $chk : '').'>&lt;=</option>
					<option value=">=" '.($this->getFiltre('pdf_pages_sign')==">=" ? $chk : '').'>&gt;=</option>
					<option value="=" '.($this->getFiltre('pdf_pages_sign')=="=" ? $chk : '').'>=</option>
				</select>
				<input size=4 type="text" name="pdf_pages" value="'.$this->getFiltre('pdf_pages').'" class="smallText">
			</td></tr>

			<tr><td>
				<input type="checkbox" name="manqueDetails" value="1" '.($this->getFiltre('manqueDetails') ? 'checked="checked"' : '').'>
				Certaines pages absentes de la table PDFDetails
			</td></tr>';

		$tab_no_title = array();
		$query = "select ID,PDFStatus,IDSociete FROM PDF WHERE TRIM(Title)=''";
		$r = mysql_load_balanced_query($query);
		while($r && list($id_pdf,$PDFStatus,$id_soc) = mysql_fetch_array($r)){
			$tab_no_title[] = $id_pdf;
			if($PDFStatus==1) $tab_no_title_en_ligne[] = $id_pdf;
		}
		if(count($tab_no_title)){
			$color = (count($tab_no_title_en_ligne)) ? '#FF0000' : '#000000';
			$out.= '
			<tr><td>
				<span style="color:'.$color.'">
					<input type="checkbox" name="pdfs_no_title" value="1" '.($this->getFiltre('pdfs_no_title') ? 'checked="checked"' : '').'>
					<span 	style="cursor:pointer;"
							onClick="document.forms[\'recherche\'].pdfs_no_title.checked=true; document.forms[\'recherche\'].pdf_verif_statut.value=\'\'; document.forms[\'recherche\'].pdf_pdfstatus.value=\'\'; document.forms[\'recherche\'].submit();">
						'.count($tab_no_title).'
					</span>
					pdfs sans titre
					(
					<span 	style="cursor:pointer;"
							onClick="document.forms[\'recherche\'].pdfs_no_title.checked=true; document.forms[\'recherche\'].pdf_verif_statut.value=\'\';document.forms[\'recherche\'].pdf_pdfstatus.value=\'1\'; document.forms[\'recherche\'].submit();">
						'.count($tab_no_title_en_ligne).' en ligne
					</span>
					)
				</span>
			</td></tr>';
		}

		$pdfIdRegroup = 'Societe.ID asc, PDF.IDRegroup desc, PDF.ID desc';
		$out.= '
			<tr><td>
				Trié par :
				<select name="pdf_tri" class="smallText">
					<option value="'.$pdfIdRegroup.'" '.($this->getFiltre('pdf_tri')==$pdfIdRegroup ? $chk : '').'>PDF.IDRegroup</option>
					<option value="PDF.ID desc" '.($this->getFiltre('pdf_tri')=="PDF.ID desc" ? $chk : '').'>PDF.ID</option>
					<option value="Societe.ID asc, PDF.ID desc" '.($this->getFiltre('pdf_tri')=="Societe.ID asc, PDF.ID desc" ? $chk : '').'>Societe.ID</option>
					<option value="PDF.DateCreation desc" '.($this->getFiltre('pdf_tri')=="PDF.DateCreation desc" ? $chk : '').'>PDF.DateCreation</option>
				</select>
			</td></tr>

			<tr><td>
				<input type="button" name="btn_recherche" value="Rechercher" class="smallText" onClick="javascript:go_to_page(1)">&nbsp;
				<input type="button" name="btn_vider" value="Vider" class="smallText" onClick="document.location = \'/private/select_pdf.php\'">
			</td></tr>

			<tr><td>
				'.$this->getHtmlPageLink().'
			</td></tr>
		</table>
		';
		return $out;
	}


	// HelpZone is a sort of Hell Zone
	public function getHtmlHelpZone(){

		// affichage du bouton activer / désactiver l'aide
		$out = '
		<div style="position:relative;float:left;margin-top:3px;margin-left:3px;width:40px;">
			<input 	type="image"
					src="../images_'.$this->objGlob->SITE_ID().'/2ai/picto_aide_open.gif"
					value="afficher l\'aide"
					onclick="afficherBulles();"
					alt="Activer l\'aide"
					title="Activer l\'aide"/>
			<input 	type="image"
					src="../images_'.$this->objGlob->SITE_ID().'/2ai/picto_aide_close.gif"
					value="cacher l\'aide"
					onclick="cacherBulles()"
					alt="Fermer l\'aide"
					title="Fermer l\'aide"/>
		</div>';
		// déclaration des aides sur les cellules du bandeau haut de recherche
		$this->helpZone['test0']  = new helpZoneAffichage("selectpdf","tabpdfwiki","1px solid red");
		$this->helpZone['test1']  = new helpZoneAffichage("selectpdf","colaverifier","1px solid red");
		$this->helpZone['test2']  = new helpZoneAffichage("selectpdf","colatraiterpdf","1px solid red");
		$this->helpZone['test3']  = new helpZoneAffichage("selectpdf","colencourspdf","1px solid red");
		$this->helpZone['test4']  = new helpZoneAffichage("selectpdf","colatraiter","1px solid red");
		$this->helpZone['test5']  = new helpZoneAffichage("selectpdf","colencours","1px solid red");
		$this->helpZone['test6']  = new helpZoneAffichage("selectpdf","colenerreur","1px solid red");
		$this->helpZone['test7']  = new helpZoneAffichage("selectpdf","colenattente","1px solid red");
		$this->helpZone['test8']  = new helpZoneAffichage("selectpdf","colenrecuper","1px solid red");
		$this->helpZone['test27'] = new helpZoneAffichage("selectpdf","colpagesmanque","1px solid red");
		$this->helpZone['test9']  = new helpZoneAffichage("selectpdf","btonline","1px solid red");
		$this->helpZone['test10'] = new helpZoneAffichage("selectpdf","btreenregidtre","1px solid red");
		$this->helpZone['test11'] = new helpZoneAffichage("selectpdf","btdepuidlevo","1px solid red");
		$this->helpZone['test12'] = new helpZoneAffichage("selectpdf","btsupprimer","1px solid red");
		$this->helpZone['test13'] = new helpZoneAffichage("selectpdf","btenerreur","1px solid red");
		$this->helpZone['test14'] = new helpZoneAffichage("selectpdf","btmettreajour","1px solid red");
		$this->helpZone['test15'] = new helpZoneAffichage("selectpdf","colid","1px solid red");
		$this->helpZone['test16'] = new helpZoneAffichage("selectpdf","colsoc","1px solid red");
		$this->helpZone['test17'] = new helpZoneAffichage("selectpdf","collg","1px solid red");
		$this->helpZone['test18'] = new helpZoneAffichage("selectpdf","colindexation","1px solid red");
		$this->helpZone['test19'] = new helpZoneAffichage("selectpdf","colpdf","1px solid red");
		$this->helpZone['test20'] = new helpZoneAffichage("selectpdf","colstatut","1px solid red");
		$this->helpZone['test21'] = new helpZoneAffichage("selectpdf","colverif","1px solid red");
		$this->helpZone['test22'] = new helpZoneAffichage("selectpdf","colsommaire","1px solid red");
		$this->helpZone['test23'] = new helpZoneAffichage("selectpdf","colmail","1px solid red");
		$this->helpZone['test24'] = new helpZoneAffichage("selectpdf","btligne1","1px solid red");
		$this->helpZone['test25'] = new helpZoneAffichage("selectpdf","btligne2","1px solid red");
		$this->helpZone['test26'] = new helpZoneAffichage("selectpdf","textligne3","1px solid red");

		return $out;

	}

	public function getHtmlProcessingPDFList(){
		$out = '';
		$processingPDFList = $this->readCounterFile('PDF');
		$nbProcessingPDF = count($processingPDFList['liste']);
		if($nbProcessingPDF){
			$tmp = array();
			foreach($processingPDFList['liste'] as $pdfData){
				$onclick=' onclick = "document.location = \'?pdf_id='.$pdfData['IDPDF'].'\';"';
				$tmp[] = '<span class="remarquable" style="cursor: pointer" '.$onclick.'>'.$pdfData['IDPDF'].'</span>: '.LibString::humanReadableFileSize($pdfData['fileSize']);
			}
			$nb = LibDate::dateDiff($processingPDFList['launchDate'], false, 'Minute');
			$out.= '
				<span class="remarquable">'.$nbProcessingPDF.'</span> PDF en cours de traitement ('.implode(', ', $tmp).')
				depuis <span class="remarquable">'.$nb.'</span>';
		}
		else{
			$out = 'Aucun PDF en cours de traitement';

		}
		return '<br /><span class="white normalText">'.$out.'</span><br />';

	}

	public function getHtmlProcessingOCRList(){
		$out = '';

		$queryCountPDF = "
			SELECT COUNT(*) AS nbPDF
			FROM PDFDetails d
			INNER JOIN PDF p on d.IDPDF=p.ID
			WHERE TextProcessed=0
			AND (OCRMsg='None' OR OCRMsg='PDF_Sent' OR OCRMsg='JPG_Sent')";

		$resultCountPDF = mysql_load_balanced_query($queryCountPDF);
		if($resultCountPDF) {
			$dataCountPDF = mysql_fetch_assoc($resultCountPDF);
			$out = $dataCountPDF['nbPDF'] . ' PDF à traiter par l\'OCR';
		}

		$processingList = $this->readCounterFile('OCR');
		$nbProcessing = count($processingList);
		if($nbProcessing){
			$tmp = array();
			foreach($processingList as $pdfData){
				$onclick=' onclick = "document.location = \'?pdf_id='.$pdfData['IDPDF'].'\';"';
				$tmp[] = '<span class="remarquable" style="cursor: pointer" '.$onclick.'>'.$pdfData['IDPDF'].'</span>';
			}
			$nb   = LibDate::dateDiff($pdfData['launchDate'], false, 'Minute');
			$out .= '<br />
				<span class="remarquable">'.$nbProcessing.'</span> PDF en cours de traitement par l\'OCR
				depuis <span class="remarquable">'.$nb.'</span>'; //('.implode(', ', $tmp).')
		}
		return '<br /><span class="white normalText">'.$out.'</span><br />';
	}

	public function getHtmlPager(){
		$out = '';
		if($this->total>0){
			$out.= '
			<!-- DEBUT BOUTON PRECEDENT ET SUIVANT -->
			<table align="center" bgcolor="#FFFFFF" width="468">
				<tr>
					<td align="center" width="33%">';
			if($this->page>1) {
				$out.= '
						<a href="javascript:go_to_page(\''.($this->page-1).'\')" >
							<img src="/images_'.$this->objGlob->SITE_ID().'/2ai/fd-p.gif" border="0" alt="Page '.($this->page-1).'">
						</a>';
			}
			else{
				$out.= '&nbsp;';
			}
			$out.= '
					</td>
					<td align="center" width="33%">
						<font face="arial,helvetica,sans-serif" size="1" color="#000000">
							Page '.$this->page.' / '.$this->totalPage.'
						</font>
					</td>
					<td align="center" width="33%">';
			if($this->page<$this->totalPage){
				$out.= '
						<a href="javascript:go_to_page(\''.($this->page+1).'\')">
							<img src="/images_'.$this->objGlob->SITE_ID().'/2ai/fd-s.gif" border="0" alt="Page '.($this->page+1).'">
						</a>';
			}
			else{
				$out.= '&nbsp;';
			}
			$out.= '
					</td>
				</tr>
			</table>
			<!-- FIN BOUTON PRECEDENT ET SUIVANT -->';
		}
		return $out;

	}


	public function getHtmlPageLink(){


	//$todo, $total, $totalPage, $page
		//liens vers les différentes pages de l'interface
		// --------------------------------------------------------------------------
		if(		$this->todo=="Rechercher"
			|| 	$this->todo=="Rechercher_hauteur_inf_1000"
			|| 	$this->todo=="Rechercher_Pages_Blanches"){

			$sepChar = ' | ';
			$warpChar = '<i>(...)</i>';
			$nbChar = 7;
			$limiteBasse = floor($nbChar/2);
			$limiteHaute = floor($this->totalPage-$nbChar/2);

			if($this->total) {
				$cpt = 0;
				$firstTime = true;
				for($n=1;$n<=($this->totalPage);$n++){
					//on ajoute le chiffre
					$auDebut 	= (1<=$n && $n<=$limiteBasse) ? true : false;
					$aLaFin 	= ($limiteHaute<=$n && $n<=$this->totalPage) ? true : false;
					$auMilieu 	= ($this->page-$nbChar <= $n && $n <= $this->page+$nbChar) ? true : false;

					if($auDebut || $auMilieu || $aLaFin){
						if($this->page==$n)	$tmp[]='<span class="mediumText"><b>'.$n.'</b></span>';
						else $tmp[] = '<a style="color:#000000" href="javascript:go_to_page('.$n.')">'.$n.'</a> ';
						$warp = false;
						$firstTime = true;
					}
					else{
						$warp = $firstTime ? true : false;
						$firstTime = false;
					}
					if($warp) $tmp[]=$warpChar;
				}
			}
			else{
				$tmp[] ='Pas de résultat';
			}
			$out = '
				'.$this->total.' PDF trouvé(s) soit '.$this->totalPage.' page(s).<br>
				<span class="smallText">'.implode($sepChar, $tmp).'</span>';
		}
		return $out;
	}

	public function getHtmlRecapTable(){

		$inLine = 0;
		$awaitingProcess = 0;
        $toCleanTextProcess = 0;
		$deleted = 0;
		$query = "SELECT PDFStatus, count(1) as nb FROM PDF GROUP BY PDFStatus";
		$r = mysql_load_balanced_query($query);
		$tab = array();
		while($r && list($PDFStatus, $nb) = mysql_fetch_array($r)){
			$tab[$PDFStatus] = $nb;
		}
		if(isset($tab[PDFStatusEnum::ONLINE])) $inLine = $tab[PDFStatusEnum::ONLINE];
		if(isset($tab[PDFStatusEnum::AWAITING_PROCESS])) $awaitingProcess = $tab[PDFStatusEnum::AWAITING_PROCESS];
		if(isset($tab[PDFStatusEnum::TO_CLEAN_TEXT])) $toCleanTextProcess = $tab[PDFStatusEnum::TO_CLEAN_TEXT];
		if(isset($tab[PDFStatusEnum::DELETED])) $deleted = $tab[PDFStatusEnum::DELETED];

		$errorVoExists = $errorVoDoesntExists = 0;
		$query = "
			SELECT ID, IDSociete, ErrorDetail
			FROM PDF
			WHERE PDFStatus='Error';";
		$r = mysql_load_balanced_query($query);
		while($lig=mysql_fetch_assoc($r)){
			$fn = '/home/dirind/www/'.$this->objGlob->SITE_NAME().'/pdf/vo_'.$this->objGlob->SITE_ID().'/'.$lig['IDSociete'].'/'.$lig['ID'].'_VO.pdf';
			$pbVo = false;
			foreach($this->listePbVo as $txtPbVo){
				$pbVo = $pbVo || (mb_strpos($lig['ErrorDetail'], $txtPbVo, 0, PROJECT_CHARSET)!==false);
			}
			if($pbVo)	$errorVoDoesntExists++;
			else		$errorVoExists++;
		}


		$query2 = "
			SELECT count(1)
			FROM PDF
			WHERE 	(	PDF.PDFStatus = 'OK'
					OR 	PDF.PDFStatus = 'Error'
					)
			 AND 	isVerified = 0 ";
		$r2 = mysql_load_balanced_query($query2);
		while($r2 && list($nb) = mysql_fetch_array($r2)){
			$enLigne = $nb;
		}

		$query3 = "
			SELECT PDF.ID, PDF.IDSociete, PDF.Langue, PDF.Pages, PDF.PDFStatus, PDFDetails.IDPDF, IF( PDFDetails.IDPDF IS NULL , 0, COUNT( 1 )) AS PagesDetails
			FROM PDF
			INNER JOIN Societe ON Societe.ID = PDF.IDSociete
			LEFT JOIN PDFDetails ON PDFDetails.IDPDF = PDF.ID
			WHERE PDFStatus = 'OK' or PDFStatus = 'Error'
			GROUP BY PDF.ID
			HAVING PagesDetails < PDF.Pages";
		$r3 = mysql_load_balanced_query($query3);
		if($r3) $nbManqueDetails = mysql_num_rows($r3);

		$query4 = "
			SELECT count(1)
			FROM PDF
			WHERE 	PDF.PDFStatus != 'Deleted'
			  AND 	isVerified = 0
			  AND PDF.PDFStatus = 'OK'";
		$r4 = mysql_load_balanced_query($query4);
		if($r4) list($aReVerifier) = mysql_fetch_array($r4);

		// tableau récapitulatif
		// --------------------------------------------------------------------------
		return '
			<br />
			<table id="SynthesisArray">
				<tr>
					<td onclick="javascript:setFiltre(\'A traiter\')">A traiter</td>
					<td onclick="javascript:setFiltre(\'En attente de nettoyage\')">En attente de nettoyage</td>
					<td onclick="javascript:setFiltre(\'En ligne à (re)vérifier\')">En ligne à (re)vérifier</td>
					<td onclick="javascript:setFiltre(\'En ligne\')">En ligne</td>
					<td onclick="javascript:setFiltre(\'En erreur (avec VO)\')">En erreur (avec VO)</td>
					<td onclick="javascript:setFiltre(\'En erreur (sans VO)\')">En erreur (sans VO)</td>
					<td onclick="javascript:setFiltre(\'Supprimés\')">Supprimés</td>
				</tr>
				<tr>
					<td onclick="javascript:setFiltre(\'A traiter\')">'.$awaitingProcess.'</td>
					<td onclick="javascript:setFiltre(\'En attente de nettoyage\')">'.$toCleanTextProcess.'</td>
					<td onclick="javascript:setFiltre(\'En ligne à (re)vérifier\')">'.$aReVerifier.'</td>
					<td onclick="javascript:setFiltre(\'En ligne\')">'.$inLine.'</td>
					<td onclick="javascript:setFiltre(\'En erreur (avec VO)\')">'.$errorVoExists.'</td>
					<td onclick="javascript:setFiltre(\'En erreur (sans VO)\')">'.$errorVoDoesntExists.'</td>
					<td onclick="javascript:setFiltre(\'Supprimés\')">'.$deleted.'</td>
				</tr>
			</table>
			<br>';
	}

	/*
					<td onclick="document.forms[\'recherche\'].pdf_pdfstatus.value = \'Error\'; document.forms[\'recherche\'].submit();">En erreur (VO existe)</td>
					<td onclick="document.forms[\'recherche\'].pdf_pdfstatus.value = \'Error\'; document.forms[\'recherche\'].submit();">En erreur (VO n\'existe pas)</td>


					<td onclick="document.forms[\'recherche\'].pdf_pdfstatus.value = \'Error\'; document.forms[\'recherche\'].submit();">'.$errorVoExists.'</td>
					<td onclick="document.forms[\'recherche\'].pdf_pdfstatus.value = \'Error\'; document.forms[\'recherche\'].submit();">'.$errorVoDoesntExists.'</td>

	*/




	public function getHtmlBoutonsDemande(){
		$tdTitre='';
		if($this->getFiltre('pdfs_no_title')){
			$tdTitre='
					<tr>
						<td>
							<input type="button" class="smallText" value="\'Titre Auto\'" onClick="titre_auto()">
						</td>
					</tr>';
		}
		return '
			<td colspan=8 align=right>
				<!-- ACTION TABLE -->
				<table>
					<tr>
						'.$tdTitre.'
						<td '.$this->helpZone['test9']->inTheBalise().'>
							<input type="button" class="smallText" value="&quot;Vérifier&quot;" onClick="passer_online()">
						</td>
						<td '.$this->helpZone['test12']->inTheBalise().'>
							<input type="button" class="smallText" value="&quot;Supprimer&quot;" onClick="passer_a_supprimer()">
						</td>
						<td '.$this->helpZone['test13']->inTheBalise().'>
							<input type="button" class="smallText" value="&quot;En erreur&quot;" onClick="passer_en_erreur()">
						</td>
						<td '.$this->helpZone['test11']->inTheBalise().'>
							<input type="button" class="smallText" value="&quot;A traiter&quot; depuis la VO" onClick="passer_a_traiter()">
						</td>
						<td '.$this->helpZone['test14']->inTheBalise().'>
							<input type="button" class="white smallText" style="background-color:red;" value="Mettre à jour les vérifs" onClick="valider_verif()">
						</td>
						<td colspan=2 nowrap align=right>
							<small>
								<a href="javascript:check_all(1)">[ cocher tous ]</a><br>
								<a href="javascript:check_all(0)">[ décocher tous ]</a>
							</small>
						</td>
					</tr>
				</table>
				<!-- /ACTION TABLE -->
			</td>';
		/* commentée:
		<td '.$this->helpZone['test10']->inTheBalise().'>
			<input type="button" class="smallText" value="Ré-enregistrement + &quot;A traiter&quot;" onClick="passer_a_traiter_par_PDFPrinter()">
		</td>
		*/
	}
	public function getHtmlTitreTableauResultat(){
		return '
		<tr style="color:#000000" bgcolor="#FFFFFF">
			<td align=center>ID</td>
			<td align=center>Soc</td>
			<td align=center>Lg</td>
			<td align=center>Indexation</td>
			<td align=center>PDF</td>
			<td align=center>Statut</td>
			<td align=center>Vérif</td>
			<td align=center></td>
			<td align=center>Mail</td>
		</tr>';
	}

	public function getIdColumn($d, $bFirstLine, $cpt){
		// ************************************
		// ************************************
		echo $this->waitSearch->sortir($cpt.'/'.min($this->total, $this->nbParPage));
		flush();
		// ************************************
		// ************************************

		return '
			<td align=center '.($bFirstLine ? $this->helpZone['test15']->inTheBalise() : '').'>
				'.$d["ID"].'<br>
				<small>
					Groupe : '.$d["IDRegroup"].'<br>
					<br>
					Création:<br>
					'.$d["DateCreationStr"].'<br>
					'.($d["DateCreationStr"]!=$d["MAJStr"] ? 'MAJ:<br>'.$d["MAJStr"].'<br>' : '').'
				</small>
			</td>';

	}

	public function getSocColumn($d, $bFirstLine, $w2ai){
	  	global $l;
		return'
			<td align="center" '.($bFirstLine ? $this->helpZone['test16']->inTheBalise() : '').'>
				<a 	onClick="set_selected('.$d["ID"].');"
					href="https://'.make_url_site($l,'www').'/restricted/PDFList.php?s='.$d["IDSociete"].'&w='.$w2ai.'&cat='.$d["ID"].'#cat_'.$d["IDRegroup"].'"
					target="_blank">
					<img 	border="0"
							src="/images_'.$this->objGlob->SITE_ID().'/logo-pp/L'.$d["IDSociete"].'.gif"
							alt="' . htmlentities($d["Nom"], ENT_COMPAT, PROJECT_CHARSET) . '">
				</a><br>
				<small>
					'.$d["IDSociete"].'<br />
					permission: '.Permissions::getLabel($d["StatutCom"]).'<br />
				</small>
				' . ($d["FaitParCommercial"] ? '<br><br><b><span class="red mediumText">Fait par ' . mb_strtoupper($this->objGlob->SITE_ID(), PROJECT_CHARSET) . '</span></b>' : '') . '
			</td>';
	}

	public function getLgColumn($d, $bFirstLine,$w2ai){
		global $l;
		$style = '';
		$style_css = '';
		if($d["RecoLgStatut"] == "LangueNOK"){
			$style = ' bgcolor="#FF0000"';
			$style_css = 'style="background-color:#FF0000; filter:alpha(opacity=70); opacity: 0.7; -moz-opacity:0.7"';
		}
		switch($d["RecoLgStatut"]){
			case "PasDeTexte":
				$txt = '<table bgcolor="#FFFFFF" cellspacing=0 cellpadding=1><tr><td align=center><font color="red" size=1>Pas de<br>Texte</font></td></tr></table>';
				break;
			case "LangueOK":
				$txt = '<img src="/images_'.$this->objGlob->SITE_ID().'/2ai/feu_vert.jpg" border="0"><br>'.$d["RecoLgLog"]["str"].'<br>';
				break;
			case "LangueNOK":
				$txt = '<img id="imgLg'.$d["ID"].'" src="/images_'.$this->objGlob->SITE_ID().'/2ai/feu_rouge.jpg" border="0"><br>'.$d["RecoLgLog"]["str"].'<br>
						<a href="javascript:pdf_langueOK('.$d["ID"].',\'LangueOK\')"><u>Lang. OK</u></a><br>';
				break;
			default:
				$txt = '<table bgcolor="#FFFFFF" cellspacing="0" cellpadding="1"><tr><td align=center><font color="red" size="1"> ??? </font></td></tr></table>';
				break;
		}
		return '
			<td align="center" '.$style_css.' '.($bFirstLine ? $this->helpZone['test17']->inTheBalise() : '').' >
				<img src="/images_'.$this->objGlob->SITE_ID().'/2ai/flag-'.$d["Langue"].'.gif">
				<br><br>
				<font size=1>
					'.$txt.'
				<a 	onClick="window.open(this.href);return false"
					href="https://'.make_url_site($l,'www').'/restricted/PDFListModif.php?s='.$d["IDSociete"].'&w='.$w2ai.'&profil=INTERNE&type_modif=MODIFICATION&idregroup='.$d["IDRegroup"].'"
					target="_blank"><u>Modif Lang</u></a><br>
				</font>
			</td>';
	}

	private function readCounterFile($type){
		if(!in_array($type, array('PDF', 'OCR'))) throw new Exception("Bad type for select_pdf::readCounterFile(\$type). (\$type=$type)");
		$return = array();
		$str = false;
		$myProcessCounter = new GestionLog();
		$ProcessCounterFile= $myProcessCounter->generateFileFullPath('PDF/'.$type.'Bot_ProcessCounter.out', 'Permanent');
		if(file_exists($ProcessCounterFile)){
			$myProcessCounter->init('PDF/'.$type.'Bot_ProcessCounter.out', 'Permanent', 'a+');
			$str = $myProcessCounter->readAsString();
			$myProcessCounter->close();
		}
		if($str!==false){
			eval('$tab = '.$str.';');
			$return = $tab;
		}
		return $return;
	}


}
?>
