<?php
include_once Application::getPathBeginning() . '/restricted/OutilsDeModification.class.php';

/**
 * Fonction qui teste l'existance d'un produit en base
 * Ajouté pour le ticket #2207, en droit=on sur la ficheSociete,
 * la modif du produit gris en bas de page passe tjs en modif
 */
function produitExist($id){
	$sql = 'SELECT
					ID
				FROM
					Produit
				WHERE
					ID='.$id;
	$res = mysql_load_balanced_query($sql);
	return mysql_num_rows($res)>0?true:false;
}
/**
 * Fonction qui teste l'existance d'images produit logo
 * en se basant sur leur présence dans la table ImageInfos
 * @param	$type	le type d'image
 * @param	$id		l'id de l'element a verifier
 */
function imageExist($type, $id){
	$accepted = array(
                'produit'=>'photo',
                'photo'=>'photo',
                'logo'=>'logo',
                'press'=>'press');
	if(!isset($accepted[$type]) or !$id){
		throw new Exception('Paramètres Incorects');
	}
	$type = $accepted[$type];
    if ('photo' == $type) {
        // Si on est sur un produit, on fait un count dans la nouvelle table.
        include_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassProduct.class.php';
        $objProduct = new BClassProduct($elem->getId());
        return $objProduct->hasImage();
    }
    $sql = "SELECT COUNT(*) AS NB
        FROM ImageInfos
        WHERE LEFT(type, '".mb_strlen($type, PROJECT_CHARSET)."')='".$type."' AND RefElement='".$id."'";
    $res = mysql_load_balanced_query($sql);
    if($res){
        $row = mysql_fetch_array($res);
    }
    return ($row['NB']>0);
}
/**
 * Fonction qui teste si l'utilisateur courant est de VE
 * et qui retourne true / false ou le profil a logger
 */
function isVeUser($w, $profil=false){
	if(empty($w)){
		return false;
	}
	if(!isMarseilleUser($w) && !isOutSourcer($w)){
		$return = ($profil?'CLIENT':false);
	}
	else{
		$return = ($profil?'INTERNE':true);
	}
	return $return;
}
/**
 * Fonction qui teste si l'utilisateur courant est de marseille
 * et retourne true / false
 */
function isMarseilleUser($w) {
	if(empty($w)){
		return false;
	}
	$basew2ai = "TiNo4Hs6tZmC5l2D56Z41Y1Z2l2V7pzgri52S4p3T3";
	return mb_strpos($w, $basew2ai, 0, PROJECT_CHARSET) !== false;
}
/**
 * Fonction qui teste si l'utilisateur courant est un outsourcer
 * et retourne true / false
 */
function isOutSourcer($w) {
	if(empty($w)){
		return false;
	}
	$wOutSourcing = "fs!RiGhtOwtSrCing";
	return mb_strpos($w, $wOutSourcing, 0, PROJECT_CHARSET) !== false;
}
/**
 * Sert pour du debug au cas ou les logactions planteraient
 * Suppression du champs "Script" dans LogActionAnnonceur
 * Pour le rajouter si un jour il y a besoin :
 * ALTER TABLE `LogActionAnnonceur` ADD `Script` TEXT NOT NULL ;
 * (penser à remettre les requètes d'insertion ci dessus)
 * Suppression du champs "Debug" dans LogVisualisationStats
 * Pour le rajouter si un jour il y a besoin :
 * ALTER TABLE `LogVisualisationStats` ADD `Debug` TEXT NOT NULL ;
 *
 *
 */
function getLogActionDebugInfo(){
	// --------------------------------------------------------------------
	// Ticket #2893 par Camille ATTIA
	// Je manque d'information pour debbuger le LogAction. Je les rajoute
	// donc dans le champs de la BDD prévu à cet effet.
	// (Seulement - d'1% des cas sont enregistrés sans modificateur).
	$monException = new Exception();
	$traceException = $monException->getTrace();
	$Script .= "\n\nCOOKIE :\n";
	foreach ($_COOKIE as $key => $value) {
		$Script .= "\$_COOKIE[" . $key . "] " . addslashes($value) ."\n";
	}
	$Script .= "\n\nException : <pre>".addslashes(var_export($traceException, true))."</pre>\n";
	$Script .= "\n\nGET :\n";
	foreach ($_GET as $key => $value) {
		$Script .= "\$_GET[" . $key . "] " . addslashes($value) ."\n";
	}
	$Script .= "\n\nPOST :\n";
	foreach ($_POST as $key => $value) {
		$Script .= "\$_POST[" . $key . "] " . addslashes($value) ."\n";
	}
	$Script .= "\n\nSERVER :\n";
	foreach ($_SERVER as $key => $value) {
		$Script .= "\$_SERVER[" . $key . "] " . addslashes($value) ."\n";
	}
    return $Script;
}
/**
 * Fonction de log des ajout / suppresion / modification sur le site
 * Toujours executer cette fonction APRES modification
 * les clef sont :
 * IDSociete, DateAction, Profil, Langue,	TypeElementModifie,	IDElementModifie, TypeModif
 *
 * donc pour une même combinaison s'écrase
 *
 * @param $IDSociete
 * @param $Profil           - CLIENT
 *                          - INTERNE
 * @param $TypeElement      - DEF_PROD              : définition d'un produit
 *                          - PHOTO_PROD            : image d'un produit
 *                          - IDP_TEXT              : idp texte d'un produit
 *                          - IDP_LIEN              : idp lien d'un produit
 *                          - VIDEO_PROD            : vidéo d'un produit
 *                          - LOGO_SOC              : logo de la société
 *                          - PDF                   : catalogue PDF
 *                          - PHOTO_PRESS           : photo du communiqué de presse
 *                          - TEXT_PRESS            :  texte du communiqué de presse
 *                          - PUB                   : bannière de pub
 * 							- PUB_SPONSOR	        : vignette de pub
 *                          - BTN_DEM_DOC           : bouton de demande de doc
 *                          - BTN_DEM_DEV           : bouton de demande de devis
 *                          - BTN_DEM_OU            : bouton de demande ou acheter
 *                          - BTN_DEM_TEL           : bouton de demande ou acheter
 *                          - CONTACT_DEM           : contacts de reroutage des demandes
 *                          - SERVICE_IMPOSSIBLE    : Loger les actions sur les services imposssibles
 *                          - CONTACT_PRESSE        : Loger les actions sur les coordonnées du contact presse
 * 							28/02/2008 - Ticket #1975
 * 							- SPEC_PRODUIT  : Caratéristique produit (ex: longueur d'un bateau, taille d'un écran)
 * 							- ACTION_CO
 * 							- LIEN_PRESS
 * 						09/04/2008 - Ticket #1996
 * 							- STATS  		: Modifications sur les stats d'une societe (suppression)
 *                          - MAIL_DOUBLE
 *                          - MAIL_INCOMPLETE
 *                          - MAIL_MODIFICATION_EXT
 *                          - MAIL_MODIFICATION_INT
 *                          - MAIL_OUTSOURCEUR
 *                          - MAIL_NONE
 * @param $IDElement
 * @param $TypeModif        - AJOUT
 *                          - SUPPRESSION
 *                          - MODIFICATION
 * 							28/02/2008 - Ticket #1975
 *							- IMPOSSIBLE
 *                          - PDF
 *                          - GIMA
 *                          - VIDEO
 *                          - IDLIEN
 *                          - IDTEXTE
 *                          - CONTACTUS
 *                          - OUACHETER
 *                          - MAIL
 * @param $Detail			Dans le champ detail, il faut mettre la nouvelle donnée entre les balises <code>...</code>
 * @param $Langue
 *
 */
function logAction($IDSociete=0, $Profil=0, $TypeElement, $IDElement=0, $TypeModif, $Detail='', $Langue='--'){
    if (($IDSociete==0 or $IDElement==0 or ($Profil!='CLIENT' and $Profil!='INTERNE') or empty($TypeModif)) && ('MAIL' !== $TypeModif)){
		return false;
	}
	$Detail = '['.time().']   '.addslashes($Detail);
	$Heure = date('H:i');
	include_once Application::getPathBeginning() . '/restricted/Degrade.func.php';
	// tableau de correspondance statutcom: private/statutcom.inc.php
    /*
     * A Calculer:
     *
     *  -Date
     *  -NbProduit
     *  -NbPDF
     *  -StatusComm à l'instant
     */
	$Date = date("Y-m-d");
	$sql = "
            SELECT
				Annonceurs.statuTech,
                Societe.StatutCom,
				Societe.AssoTech,
				COUNT(DISTINCT Produit.ID) AS NB_Produits,
                COUNT(DISTINCT PDF.ID) AS NB_PDF
            FROM
                ".Application::getSiteId().".Societe
				INNER JOIN " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs 	ON Annonceurs.RefFiche=Societe.ID
                LEFT OUTER JOIN ".Application::getSiteId().".Produit             ON Societe.ID = Produit.RefSociete AND Produit.VisibleEnLigne!='0'
                LEFT OUTER JOIN ".Application::getSiteId().".PDF                 ON Societe.ID = PDF.IDSociete AND PDF.PDFStatus='OK'
            WHERE
                Societe.ID = ".$IDSociete."
            GROUP BY
                Societe.ID";
	$res = mysql_load_balanced_query($sql);
	if($res && mysql_num_rows($res)>0){
		$row = mysql_fetch_assoc($res);
		$statutcom      = $row['StatutCom'];
		$assoTech       = $row['AssoTech'];
		$nb_produits    = $row['NB_Produits'];
		$nb_pdf         = $row['NB_PDF'];
		$statuTech		= $row['statuTech'];
	}
	else{
		return false;
	}
	if(Application::isSetCookieVariable('VE_USER')){
		$User = Application::getCookieValue('VE_USER');
	}
	elseif(Application::isSetRequestParameter('user')){
		$User = Application::getRequestParameterValue('user');
	}
	else{
		//On ne vide pas le user
		//$User = '';
	}

    if ('PHOTO_PROD' == $TypeElement && 'AJOUT' == $TypeModif) {
        $strImagesModified = 'NbImagesModified + 1';
    } else if ('PHOTO_PROD' == $TypeElement && 'SUPPRESSION' == $TypeModif) {
        $strImagesModified = 'NbImagesModified + 1';
    } else {
        $strImagesModified = '\'0\'';
    }

    $textCleaningHelper = Application::getIocComponent('TextCleaningHelper');
	$User = $textCleaningHelper->ucFirst(mb_strtolower($User, PROJECT_CHARSET));
	//Cas de send_mail_fin_pub => lancé par cron
	if($Profil=='INTERNE' and ($TypeElement=='PUB' || $TypeElement == 'PUB_SPONSOR') and $TypeModif=='SUPPRESSION' and $Langue=='--'){
		$User = 'Automatique';
	}
	//VLR Ticket #2277 Si la modif est faite en CLIENT mais qu'on a un User => alors la modif vient de VE
	if($Profil=='CLIENT' and !empty($User)){
		$ModifInterneFaiteSurInterfaceClient = '1';
		$Profil='INTERNE';
	}
	else{
		$ModifInterneFaiteSurInterfaceClient = '0';
	}

    $sql_insert = '
		INSERT INTO LogActionAnnonceur
		SET
			`IDSociete` = \'' . $IDSociete . '\',
            `DateAction` = \'' . $Date . '\',
            `Profil` = \'' . $Profil . '\',
            `Langue` = \'' . $Langue . '\',
            `TypeElementModifie` = \'' . $TypeElement . '\',
            `IDElementModifie` = \'' . $IDElement . '\',
            `TypeModif` = \'' . $TypeModif . '\',
            `NbProduit` = \'' . $nb_produits . '\',
            `NbPDF` = \'' . $nb_pdf . '\',
            `StatutCom` = \'' . $statutcom . '\',
			`Detail` = \'' . $Detail . '\',
            `ModifInterneSurInterfaceClient` = \'' . $ModifInterneFaiteSurInterfaceClient . '\',
            `User` = \'' . $User . '\',
            `AssoTech` = \'' . $assoTech . '\',
            `Heure` = \'' . $Heure . '\',
            `statuTech` = \'' . $statuTech . '\',
            `NbImagesModified` = '. $strImagesModified . '
		ON DUPLICATE KEY UPDATE
			`IDSociete` = \'' . $IDSociete . '\',
            `DateAction` = \'' . $Date . '\',
            `Profil` = \'' . $Profil . '\',
            `Langue` = \'' . $Langue . '\',
            `TypeElementModifie` = \'' . $TypeElement . '\',
            `IDElementModifie` = \'' . $IDElement . '\',
            `TypeModif` = \'' . $TypeModif . '\',
            `NbProduit` = \'' . $nb_produits . '\',
            `NbPDF` = \'' . $nb_pdf . '\',
            `StatutCom` = \'' . $statutcom . '\',
			`Detail` = \'' . $Detail . '\',
            `ModifInterneSurInterfaceClient` = \'' . $ModifInterneFaiteSurInterfaceClient . '\',
            `User` = \'' . $User . '\',
            `AssoTech` = \'' . $assoTech . '\',
            `Heure` = \'' . $Heure . '\',
            `statuTech` = \'' . $statuTech . '\',
            `NbImagesModified` = '. $strImagesModified . '
			;
	';

	return mysql_load_balanced_query($sql_insert);
}

function deleteLogAction($IDSociete=0, $IDElement=0){
	if($IDSociete==0 or $IDElement==0)
		return false;
	$deleteQuery = "DELETE FROM LogActionAnnonceur WHERE IDSociete=".$IDSociete." AND IDElementModifie=".$IDElement.";";
	return mysql_load_balanced_query($deleteQuery);
}

/**
 * Function qui retourne le div d'identification
 */
function renderIdentificationDiv($user = FALSE){
    $textCleaningHelper = Application::getIocComponent('TextCleaningHelper');

	if(!$user){
		$user = Application::getCookieValue('VE_USER');
	}

	if(!$user){
		return '';
	}

	$identification_ve_user = make_url_site(Application::getLanguage(), 'www').'/restricted/select_ve_user.php';
	//On fait suivre les post et get
	$url_params = array();
	foreach($_POST as $k => $v){
		$url_params['&'.$k.'='.$v] = '&'.$k.'='.$v;
	}
	foreach($_GET as $k => $v){
		$url_params['&_post'.$k.'='.$v] = '&_post'.$k.'='.$v;
	}
	$url = Application::getServerValue('SERVER_NAME').Application::getServerValue('REQUEST_URI').implode('', $url_params);
	$url_asked =  str_replace(array('?', '&_post', '&'), array('@@1', '@@3', '@@2'), $url);
	$html = '	<div id="vignette_user_VE" style="font-size:10px; position:absolute; z-index:1000; top:50px; right:13px; background-color:red; border:1px dashed white; padding:5px; text-align:center;">
					<a style="color:white;text-decoration:none;" href="/restricted/select_ve_user.php?url_asked='.$url_asked.'"><strong>' . $textCleaningHelper->ucFirst($user) . '</strong></a>
                </div>';
	return $html;
}
?>
