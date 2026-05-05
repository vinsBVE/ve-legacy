<?php
/**
 * @addtotheme FicheSociete Fiche Societe
 * fonctions de tests doublons sur une fiche société et de saisie incomplète.. (pour selection du mail
 * à envoyer au client par ex)
 *
 */
if( !isset($SITE_NAME) ){
    global $__GLOB__;
    $SITE_NAME = $__GLOB__->SITE_NAME();
}
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_TabLangues.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/OutilsDeModification.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/Degrade.func.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_Utils.func.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete.const.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/SocieteRestricted.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/UpCountry.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/statutcom.func.php");

/**
 * Fonction de test de presence de doublon dans une fiche societe
 * on considere qu'il y a doublon si une fiche contient
 * 2 produits avec meme definition (RefKW), meme marque  (ce champ
 * n'est pris en compte que pour NE
 * Si les produits ont meme refKW on regarde si presence ou pas de verrou... ca peut engendrer des différences dans le motcle
 *
 * @global type $tab_langues
 * @global type $SITE_ID
 *
 * @param integer                 $id_societe                Id de la societe a tester.
 * @param array                   $tab_identique             Tableau contenant les ids des produits dont les def sont en doublon.
 * @param boolean                 $compteMarqueEtLongueur    Définit si on vérifie la marque et la longeur.
 * @param array                   $keywordPropose            Liste des mots clé proposés.
 * @param DuplicateProductService $duplicateProductService   Service de gestion de doublon de produit.
 * @param TypedMap                $cachedBClassProductMap    Map des objets "BClassProduct" mis cache.
 * @param TypedMap                $cachedScenarioFullBeanMap Map des objets "ScenarioFullBean" mis en cache.
 * @return int
 */
function has_doublon(
    $id_societe,
    &$tab_identique,
    $compteMarqueEtLongueur=true,
    $keywordPropose = array(),
    DuplicateProductService $duplicateProductService,
    TypedMap $cachedBClassProductMap,
    TypedMap $cachedScenarioFullBeanMap
) {
    $contextBean = WebContextManagerImpl::getContextBean();

    // Si on a mise en cache le résultat des doublons.
    $cachedDuplicateProductMap = $duplicateProductService->findCachedDuplicateProductMap($id_societe, $contextBean->getSiteBean()->getName());
    if (TRUE === $cachedDuplicateProductMap instanceof Map) {
        // On ne fait pas tout le process de vérification qui est très lourd.
        $tab_identique = $cachedDuplicateProductMap->get('list');
        return $cachedDuplicateProductMap->get('hasDuplicateProduct');
    }

    global $tab_langues, $SITE_ID;
    $tools = new OutilsDeModification();


    //recupère tous les produits de la societe dans la table $table
    $sql = "SELECT 	p.ID,
                    IF(m.Marque IS NULL, p.Marque,m.Marque) as Marque,
                    m.deleted
            FROM Produit p
            LEFT JOIN ModifProduitStand m ON m.ID = p.ID
            WHERE p.RefSociete = '".$id_societe."'
              AND (
                       ( p.VisibleEnLigne != '0' AND m.VisibleEnLigne IS NULL)
                    OR ( m.VisibleEnLigne is not NULL)
			)
			AND
                (m.scenarioId IS NOT NULL
                    OR p.scenarioId IS NOT NULL)
            ";
    $res = mysql_load_balanced_cache_query($sql) or die(mysql_error());
    while (list($id,$marque,$deleted) = mysql_fetch_array($res)) {
        if (count($keywordPropose)==0 || $keywordPropose['ID']!= $id){
            $tabCourant = array();
            $tabCourant["Marque"] = $marque;
            $tabCourant["ID"] = $id;

            $tab_produit[] = $tabCourant;
        }
        else{
            $keywordPropose["Marque"] = $marque;
            $keywordPropose["ID"] = $id;
            $tab_produit[] = $keywordPropose;
        }
    }
    /*teste si 2 produits (ou plus) ont meme RefKW
    si oui regarde s'ils ont meme marque
    si oui => doublons
    sinon pas doublons */
    $nb_produits = count($tab_produit);
    $nb_identique = 0;
    for($i=0;$i<$nb_produits-1;$i++){
        for($j=$i+1;$j<$nb_produits;$j++){
            $iID 		= $tab_produit[$i]["ID"];
            $iMarque 	= $tab_produit[$i]["Marque"];
            $jID	 	= $tab_produit[$j]["ID"];
            $jMarque 	= $tab_produit[$j]["Marque"];

            // Initialisation de la variable qui définit si 2 produits ont la même def.
            $sameDefinition = FALSE;
            try {
                // Récupération du "BClassProduct" courant.
                $currentBclassProduct = NULL;
                if (FALSE === $cachedBClassProductMap->containsKey($iID)) {
                    $currentBclassProduct = new BClassProduct($iID);
                    $cachedBClassProductMap->add($iID, $currentBclassProduct);
                } else {
                    $currentBclassProduct = $cachedBClassProductMap->get($iID);
                }

                // Récupération du "ScenarioFullBean" du produit courant.
                $currentScenarioFullBean = NULL;
                if (FALSE === $cachedScenarioFullBeanMap->containsKey($currentBclassProduct->getScenarioId())) {
                    $currentScenarioFullBean = $duplicateProductService->getScenarioFullBeanByScenarioId($contextBean, $currentBclassProduct->getScenarioId());
                    $cachedScenarioFullBeanMap->add($currentBclassProduct->getScenarioId(), $currentScenarioFullBean);
                } else {
                    $currentScenarioFullBean = $cachedScenarioFullBeanMap->get($currentBclassProduct->getScenarioId());
                }

                // Récupération du "BClassProduct" à comparer.
                $compareBClassProduct = NULL;
                if (FALSE === $cachedBClassProductMap->containsKey($jID)) {
                    $compareBClassProduct = new BClassProduct($jID);
                    $cachedBClassProductMap->add($jID, $compareBClassProduct);
                } else {
                    $compareBClassProduct = $cachedBClassProductMap->get($jID);
                }

                // Récupération du "ScenarioFullBean" du produit à comparer.
                $compareScenarioFullBean = NULL;
                if (FALSE === $cachedScenarioFullBeanMap->containsKey($compareBClassProduct->getScenarioId())) {
                    $compareScenarioFullBean = $duplicateProductService->getScenarioFullBeanByScenarioId($contextBean, $compareBClassProduct->getScenarioId());
                    $cachedScenarioFullBeanMap->add($compareBClassProduct->getScenarioId(), $compareScenarioFullBean);
                } else {
                    $compareScenarioFullBean = $cachedScenarioFullBeanMap->get($compareBClassProduct->getScenarioId());
                }

                #DefParam On vérifie si les définitions sont identique.
                $sameDefinition = $duplicateProductService->hasSameDefinition($currentScenarioFullBean, $compareScenarioFullBean);
            } catch (Exception $exc) {
                // Si une exception est lévée ici, on n'arrête pas le script.
                // Normalement uniquement l'interface de comparaison utilise ce script aujourd'hui.
                // Et il ne faut pas bloque l'interface pour ça.
                $sameDefinition = FALSE;
                continue;
            }

            // Je veux comparer les marques qd les mots sont identique
            // on est dans le cas de kw identique
            if (TRUE === $sameDefinition) {
                //est-ce-qu'on prend en compte les marques ?
                if($compteMarqueEtLongueur){
                    if(trim($iMarque) == trim($jMarque)){
                        // On vérifie les specs qu'à la validation pour l'instant (Cf. #16630).
                        // La vérification des specs à l'affichage se fait dans un autre script (Cf. FicheSociete_Utils.func.php + Bug #20581).
                        $hasSameScenarioSpecificationUnitValue = $duplicateProductService->hasSameScenarioSpecificationUnitValue($currentScenarioFullBean, $compareScenarioFullBean);
                        if (TRUE === $hasSameScenarioSpecificationUnitValue) {
                            $nb_identique++;
                            $tab_identique[$tab_produit[$i]["ID"]]["ID"][] = $tab_produit[$j]["ID"];
                            $tab_identique[$tab_produit[$j]["ID"]]["ID"][] = $tab_produit[$i]["ID"];
                        }
                    }
                }
                else{
                    $nb_identique++;
                    $tab_identique[$tab_produit[$i]["ID"]]["ID"][] = $tab_produit[$j]["ID"];
                    $tab_identique[$tab_produit[$j]["ID"]]["ID"][] = $tab_produit[$i]["ID"];
                    $tab_identique[$tab_produit[$i]["ID"]]["Marque"][$tab_produit[$j]["ID"]] = $jMarque;
                    $tab_identique[$tab_produit[$j]["ID"]]["Marque"][$tab_produit[$i]["ID"]] = $iMarque;
                }
            }
        }
    }

    // Libération des ressources.
    unset($cachedBClassProductMap, $cachedScenarioFullBeanMap);

    if($nb_identique > 0){
		return 1;
	}
	else{
		return 0;
	}
}
/**
 * Test if every online products has a keyword and an image
 * @param $id_societe = id de la societe a tester
 */
function is_incomplet($id_societe){
    BackOffice::includeBFile('BClass/Modifiable/BClassCompany.class.php');
    $company = new BClassCompany($id_societe);
    $listProduct = $company->getOnlineProductsID();
    $listProductModified = $company->getOnlineProductsModifiedID();
    $tools = new OutilsDeModification();

	foreach( $listProduct as $productID ) {
		$product = new BClassProduct($productID);

		// On vérifie si le produit est associé à un scenarioId.
		$scenarioId = $product->getScenarioId();
		if (TRUE === empty($scenarioId)) {
		    echo 'EMPTY ScenarioId - Product ID ' . $productID . '<br/>'
                . 'Si le produit n\'existe pas c\'est certainement un effet de bord "gestion des groupes" ???<br/>'
                . 'Ouvrez un ticket d\'incident en demandant la suppression en base de toutes les références au produit : ' . $productID . '<br/>';;
		    return 1;
		}

		// On vérifie si le produit possède des images.
		if (FALSE === $product->hasImage()) {
		    echo 'EMPTY IMG - Product ID ' . $productID . '<br/>'
                . 'Si le produit n\'existe pas c\'est certainement un effet de bord "gestion des groupes" ???<br/>'
                . 'Ouvrez un ticket d\'incident en demandant la suppression en base de toutes les références au produit : ' . $productID . '<br/>';
		    return 1;
		}
	}
	return 0;
}
/**
* @theme : regarde si une fiche société est nouvelle a été créée par stagiaire ou client depuis rien
*
* on considere une fiche comme nouvelle si
* -> aucun produit dans la table utilisée en ligne (Produit)
* -> statutcom = offline
* -> statutcom != degradé (4)
*
* @param : $s = id de la societe a tester
* @param : $_TEST = en mode test ou pas
* @param : $tab_data = tableau de données en mode test
*
* @return : true si la fiche est nouvelle, false sinon
*/
function is_new_fs($s,$_TEST=0,$tab_data = array()){
    if($_TEST){
        $nb_prod = $tab_data["nb_prod"];
        $statutCom = $tab_data["statutCom"];
    }
    else {
        $sql_soc = "SELECT StatutCom FROM Societe WHERE ID = " . (int)$s;
        $res_soc = mysql_load_balanced_cache_query($sql_soc);
        list($statutCom) = mysql_fetch_array($res_soc);

        //on recupere le nombre de produits en ligne
        $sql_prod = "SELECT Count(1) FROM Produit WHERE RefSociete = " . (int)$s;
        $res_prod = mysql_load_balanced_cache_query($sql_prod);
        list($nb_prod) = mysql_fetch_array($res_prod);
    }
    if($statutCom < 0 && !applique_degrade($statutCom) && $nb_prod == 0){
		return 1;
    }
    else{
		return 0;
    }
}
/**
* @theme : regarde si une fiche a de l'idp dans chaque langue
* on considere qu'un produit a de l'idp associé si:
* - presence d'un lien (IDPLienXX avec XX = langue)
* et/ou
* - presence d'un texte (IDPTexteXX)
*
* @param : $id_prod : id du produit pour lequel on regarde si presence de idp
* @param : $_TEST : utilisation en mode test ou pas
* @param : $tab_data : tableau des données en mode test
*
* @return : $res_idp = tableau associatif avec clés = les langues et valeur = 0 si pas de IDP et 1 si idp
*
* exemple idp en anglais et en italien uniquement =>
* $res_idp["En"] = 1; $res_id["Fr"] = 0; $res_idp["De"] = 0; $res_idp["Es"] = 0; $res_idp["It"] = 1;
*/
function has_idp($id_prod,$_TEST=0,$tab_data = array()){
    global $SITE_NAME;
    if($_TEST == 1){
        $tab_langues = $tab_data["tab_langues"];
    }
    else{
		global $tab_langues;
    }
    foreach ($tab_langues as $lg_cours){
        if($_TEST == 0){ // si on n'est pas en version TEST on recupere les infos dans la base (on peut aussi les passer en parametre)
            if(count($tab_data) == 0){
                $sql = "SELECT IDPLien".$lg_cours." as lien , IDPTexte".$lg_cours." as texte FROM Produit WHERE ID = '".$id_prod."'";
                $res = mysql_load_balanced_cache_query($sql);
                list($lien,$texte) = mysql_fetch_array($res);
            }
            else{
                $lien = $tab_data["IDPLien"][$lg_cours];
                $texte = $tab_data["IDPTexte"][$lg_cours];
            }
        }
        else {
            $lien = $tab_data["IDPLien"][$lg_cours];
            $texte = $tab_data["IDPTexte"][$lg_cours];
        }

        if($lien){
            $res_idp[$lg_cours] = 1;
        }
        else {
            if($texte){
                $res_idp[$lg_cours] = 1;
            }
            else
            $res_idp[$lg_cours] = 0;
        }
    }
    return $res_idp;
}
/**
 * Permet de savoir si une société est en dépassement d'abonnement et le cas
 * échéant, renvoit l'iddico à afficher.
 * avant le 9eme mois : on est en dépassement quand on despasse le
 * NbProd+NbProdOffert.
 * apres le 9eme mois : on est en dépassement quand on
 * despasse le NbProd+NbProdOffert+5, 5 prods bonus
 * Cette offre spéciale de 5 produits en plus n'est valable que pour les abonnements d'un an
 * @param int $s id de la société
 * @param int $nbProdActuel le nombre de produit actuel de la société
 * @return mixed un iddico ou false si non concerné
 */
function isDepasseAbo($s, $nbProdActuel){
	$query = 'SELECT NbProdMaxClient AS max FROM Societe WHERE ID = ' . $s . ' LIMIT 1';
	$return = true;
	if($result = mysql_load_balanced_query($query)) {
		if($max = mysql_result($result, 0)) {
			$return = $nbProdActuel > $max;
		}
	}
	return $return;
}
/**
 * Retourne le nom textuel du format mail correspondant au code numérique utilisé par Access
 * qui est passé en argument. Si l'argument n'est pas reconnu, retourne HTML par défaut.
 *
 * @param int $numericMailFormat Le code numérique du format mail dans la table Access "Annonceurs"
 * @return string Le texte correspondant au format (-1 => 'TXT', 0 => 'HTML')
 */
function getTextualMailFormat($numericMailFormat) {
    $textualFormat = array('0' => 'HTML', '-1' => 'TXT');
    if (array_key_exists($numericMailFormat, $textualFormat)) {
        return $textualFormat[$numericMailFormat];
    }
    else {
        return 'HTML';
    }
}
/**
 * Constantes utilisées pour la récupération des format mail pour les contacts
 */
define('TEXTUAL_MAIL_FORMAT', true);
define('NUMERIC_MAIL_FORMAT', false);

/**
 * Retourne un array indexé avec les infos du contact technique.
 *
 * Les infos retournées sont soit celle du contact par défaut, soir celles du contact
 * spécifique si il existe.
 *
 * @param int/array $idSociete Indentifiant de la société.
 * @param string $emailTable: get the email from the table $emailTable
 * @return array Les infos du contact (MrMme, Prenom, Nom, Email)
 */
function getTechnicalContactInfo($idSociete,$emailTable='Annonceurs') {
    global $SITE_LABEL, $SITE_ID;
    $unique = false;
    if(!is_array($idSociete)){
        $unique = $idSociete;
        $idSociete = array($idSociete);
    }

    $fieldDefaultEmail = $emailTable.'.Email';
    $contactInfoQuery = "
        SELECT
            RefFiche,
            MrMme4 AS DefaultMrMme,
            Prenom4 AS DefaultPrenom,
            Nom4 AS DefaultNom,
            $fieldDefaultEmail AS DefaultEmail,
            ContactTechniqueMrMme,
            ContactTechniquePrenom,
            ContactTechniqueNom,
            ContactTechniqueEmail,
            TutoieVousvoie
        FROM
            " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
        WHERE
            RefFiche IN ('" . implode("', '", $idSociete) . "')";
    $contactInfo = array();
    $contactResult = mysql_load_balanced_query($contactInfoQuery);
    if($contactResult){
        while($contactInfoRaw = mysql_fetch_assoc($contactResult)){
            // Si on n'a ni nom ni email, on donne le contact par défaut
            if (empty($contactInfoRaw['ContactTechniqueNom']) AND empty($contactInfoRaw['ContactTechniqueEmail'])) {
                $fieldPrefix = 'Default';
            }
            else {
                $fieldPrefix = 'ContactTechnique';
            }
            // On stocke les infos dans l'array à retourner
            $contactInfo[$contactInfoRaw['RefFiche']]=array();
            $returnFields = array('MrMme', 'Prenom', 'Nom', 'Email');
            foreach ($returnFields AS $field) {
                $contactInfo[$contactInfoRaw['RefFiche']][$field] = $contactInfoRaw[$fieldPrefix.$field];
            }
            $contactInfo[$contactInfoRaw['RefFiche']]['TutoieVousvoie'] = $contactInfoRaw['TutoieVousvoie'];
        }
        if($unique!==false){
        	$contactInfo=$contactInfo[$unique];
        }
    }
    return $contactInfo;
}
/**
 * Retourne un array indexé contenant les infos du contact par défaut.
 * Le contact par defaut est celui qui est en contact avec les commerciaux,
 * qui gère l'interface client.
 *
 * <strong>Attention :</strong> chez VE le contact par defaut (qu'on retourne si il n'y en a pas d'autre)
 * est souvent appellé contact principal
 * alors que le contact principal de reroutage est lui nommé chez VE contact par defaut
 * Cf tickets 1801 et 1786
 * @param int $idSociete Indentifiant de la société
 * @param boolean $textualMailFormat Format mail numérique ou textuel (Passer les constantes TEXTUAL_MAIL_FORMAT ou NUMERIC_MAIL_FORMAT en param)
 * @return array Les infos du contact (MrMme, Prenom, Nom, Email, Telephone, Language, MailFormat, ExcluMailing)
 */
function getDefaultContactInfo($idSociete, $textualMailFormat=false) {
    $contact = array();
    $societe = new SocieteRestricted();
    $societe->initFromBD($idSociete);
    $contactDefaut = $societe->getContactDefaut();
    $contact['MrMme'] = $contactDefaut->getMrMme();
    $contact['Prenom'] = $contactDefaut->getPrenom();
    $contact['Nom'] = $contactDefaut->getNom();
    $contact['Email'] = $contactDefaut->getEmail();
    $contact['Telephone'] = $contactDefaut->getTelephone();
    $contact['Language'] = $contactDefaut->getLangue();
    $contact['MailFormat'] = $contactDefaut->getFormatMail();
    if($contactDefaut->getExcluMailing()){
    	$contact['ExcluMailing'] = 1;
    }
    else{
    	$contact['ExcluMailing'] = 0;
    }
    // Si on a demandé le format textuel pour MailFormat, on transforme
    if ($textualMailFormat != TEXTUAL_MAIL_FORMAT) {
        $contact['MailFormat'] = ($contact['MailFormat'] == "HTML") ? 0 : -1;
    }
    return $contact;
}
/**
 * Retourne un array indexé avec les infos du contact principal de reroutage.
 * C'est a lui qu'on envoie les demandes qui viennent d'une zone pour laquelle il n'y a pas
 * de contact spécifique dans la table Contact.
 *
 * <strong>Attention:</strong> Le numéro de téléphone est toujours spécifique pour ce contact,
 * on ne prend jamais le téléphone par défaut.
 *
 * <strong>Attention :</strong> chez VE le contact par defaut (qu'on retourne si il n'y en a pas d'autre)
 * est souvent appellé contact principal
 * alors que le contact principal de reroutage est lui nommé chez VE contact par defaut
 * Cf tickets 1801 et 1786
 *
 * @param int $idSociete Indentifiant de la société
 * @param boolean $textualMailFormat Format mail numérique ou textuel
 *        (Passer les constantes TEXTUAL_MAIL_FORMAT ou NUMERIC_MAIL_FORMAT en param)
 * @param boolean $returnExtraInfo Retourne les infos supplémentaire (RefPaysTel => zone du téléphone + TelephoneNoCode => Tel sans area code)
 * @param string $langue la langue pour avoir le nom du pays dans lequel ce trouve le contact de rerouting
 * @return array Les infos du contact (MrMme, Prenom, Nom, Email, Telephone, Language, MailFormat, ExcluMailing)
 */
function getPrincipalReroutingContactInfo($idSociete, $textualMailFormat=false, $returnExtraInfo=false,$langue="En") {
    global $SITE_ID;
    //On récupère le contact principal de reroutage
    $societe = new SocieteRestricted();
    $societe->initFromBD($idSociete);
    $contact = $societe->getContactPrincipalRerouting();
    // Initialisation de l'array à retourner
    $contactInfo = array();
    $contactInfo['MrMme'] = $contact->getMrMme();
    $contactInfo['Prenom'] = $contact->getPrenom();
    $contactInfo['Nom'] = $contact->getNom();
    $contactInfo['Email'] = $contact->getEmail();
    $contactInfo['Language'] = $contact->getLangue();
    $contactInfo['MailFormat'] = $contact->getFormatMail();
    //Si on a demandé des infos supplémentaires
    if ($returnExtraInfo) {
        if ($contact->getLocalisation() != '') {
            $query = "
                SELECT
                    C_".$langue." AS NomPays,
                    TZ AS TimeZone
                FROM
                    common.Country
                WHERE
                    ID = ".$contact->getLocalisation().";";
            $result = mysql_load_balanced_query($query);
            if($result && $row=mysql_fetch_array($result)){
                $nompays = $row['NomPays'];
                //le timezone à l'ancienne
                $timezoneDeprecated = $row['TimeZone'];
            }
        }
        $contactInfo['RefPaysTel'] = $contact->getLocalisation();
        $contactInfo['NomPays'] = $nompays;
        $contactInfo['TelephoneNoCode'] = $contact->getTelephone();
        $contactInfo['TimeZone'] = $timezoneDeprecated;
        $contactInfo['Indicatif'] = $contact->getIndicatifTel();
    }
    //On effectue les conversions de valeurs nécessaires pour être compatible avec l'ancien système
    $indicatif = $contact->getIndicatifTel();
    if(!empty($indicatif)){
        $indicatif = '+'.$contact->getIndicatifTel().' ';
    }
    $contactInfo['Telephone'] = $indicatif.$contact->getTelephone();
    if($contact->getExcluMailing()){
    	$contactInfo['ExcluMailing'] = 1;
    }
    else{
    	$contactInfo['ExcluMailing'] = 0;
    }
    // Si on a demandé le format textuel pour MailFormat, on transforme
    if ($textualMailFormat != TEXTUAL_MAIL_FORMAT) {
        $contactInfo['MailFormat'] = ($contactInfo['MailFormat'] == "HTML") ? 0 : -1;
    }
    $contactInfo['ReroutCopie'] = $contact->getReroutCopie();
    return $contactInfo;
}
/**
 * Retourne les infos du contact2 dans la table annonceur s'il existe et qu'il est actif, FALSE sinon
 *
 * @param int $idSociete Identifiant de la société
 * @param boolean $textualMailFormat Format mail numérique ou textuel (Passer les constantes TEXTUAL_MAIL_FORMAT ou NUMERIC_MAIL_FORMAT en param)
 * @return array Les infos du contact (MrMme, Prenom, Nom, Email, Telephone, Language, MailFormat)
 */
function getContact2Info ($idSociete, $textualMailFormat=false) {
    return getSecondaryContactInfo(5, $idSociete, $textualMailFormat);
}
/**
 * Retourne les infos du contact2 dans la table annonceur s'il existeet qu'il est actif, FALSE sinon
 *
 * @param int $idSociete Identifiant de la société
 * @param boolean $textualMailFormat Format mail numérique ou textuel (Passer les constantes TEXTUAL_MAIL_FORMAT ou NUMERIC_MAIL_FORMAT en param)
 * @return array Les infos du contact (MrMme, Prenom, Nom, Email, Telephone, Language, MailFormat)
 */
function getContact3Info ($idSociete, $textualMailFormat=false) {
    return getSecondaryContactInfo(6, $idSociete, $textualMailFormat);
}
/**
 * Fonction générique pour récupérer un contact secondaire. A ne pas pas utiliser directement.
 * Prendre plutot les fonction getContact2Info() et getContact3Info().
 *
 * Retourne un array avec les infos du contact s'il existe et qu'il est actif.
 *
 * @param int $litteralAccessOffset Offset litteral dans la table access Annonceurs
 * @param int $idSociete Identifiant de la société (Passer les constantes TEXTUAL_MAIL_FORMAT ou NUMERIC_MAIL_FORMAT en param)
 * @param boolean $textualMailFormat Format mail numérique ou textuel
 * @return array Les infos du contact (MrMme, Prenom, Nom, Email, Telephone, Language, MailFormat, ExcluMailing)
 */
function getSecondaryContactInfo ($litteralAccessOffset, $idSociete, $textualMailFormat=false) {
    $knownOffsets = array(5,6);
    if (in_array($litteralAccessOffset, $knownOffsets)) {
        $societe = new SocieteRestricted();
        $societe->initFromBD($idSociete);
        $actif = false;
        switch($litteralAccessOffset){
            case 5 : $contact = $societe->getContactPrimarySec();
                     $actif = $societe->getContactPrimarySecActif();
                     break;
            case 6 : $contact = $societe->getContactSecondarySec();
                     $actif = $societe->getContactSecondarySecActif();
                     break;
        }
        if($actif && ($contact->getEmail() != '')){
            $contactInfo = array();
            $contactInfo['MrMme'] = $contact->getMrMme();
            $contactInfo['Prenom'] = $contact->getPrenom();
            $contactInfo['Nom'] = $contact->getNom();
            $contactInfo['Email'] = $contact->getEmail();
            $contactInfo['Telephone'] = $contact->getTelephone();
            $contactInfo['Language'] = $contact->getLangue();
            if($contact->getExcluMailing()){
            	$contactInfo['ExcluMailing'] = 1;
            }
            else{
            	$contactInfo['ExcluMailing'] = 0;
            }
            $contactInfo['MailFormat'] = $contact->getFormatMail();
            // Si on a demandé le format textuel pour MailFormat, on transforme
            if ($textualMailFormat != TEXTUAL_MAIL_FORMAT) {
                $contactInfo['MailFormat'] = ($contactInfo['MailFormat'] == "HTML") ? 0 : -1;
            }
        }
        return $contactInfo;
    }
    return false;
}
/**
 * Retourne un array avec les mails de tous les contacts secondaires (contact2 et contact3)
 * S'il n'y en a pas, retourne un array vide.
 *
 * @param int $idSociete Indentifiant de la société
 * @return array Tous les emails des contacts secondaires
 */
function getAllSecondaryContactEmails ($idSociete) {
    $secondaryContactEmails = array();
    $contact2 = getContact2Info($idSociete);
    $contact3 = getContact3Info($idSociete);
    if ($contact2) {
        $gotMails2 = preg_split('/[,;]/', $contact2['Email']);
        $secondaryContactEmails = array_merge($secondaryContactEmails, $gotMails2);
    }
    if ($contact3) {
        $gotMails3 = preg_split('/[,;]/', $contact3['Email']);
        $secondaryContactEmails = array_merge($secondaryContactEmails, $gotMails3);
    }
    return $secondaryContactEmails;
}
/**
 * Retourne un array avec les mails de tous les contacts a qui on doit envoyer le bilan mensuel
 * cad les contacts secondaires + contact presse
 * S'il n'y en a pas, retourne un array vide.
 *
 * @param int $idSociete Indentifiant de la société
 * @return array Tous les emails des contacts secondaires
 */
function getAllSecondaryContactBilanMensuel ($idSociete) {
    $secondaryContactEmails = array();
    // on veut juste les mails
    $contactInfoQuery = "SELECT ContactPresseEmail,Email5,Email6
                        FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
                        WHERE RefFiche = '" . $idSociete . "'";
    $contactResult = mysql_load_balanced_query($contactInfoQuery);
    $contactInfoRaw = mysql_fetch_assoc($contactResult);
    // Quand le mail est vide on le met pas dans le résultat
    if (!empty($contactInfoRaw["ContactPresseEmail"])) {
        $gotMails2 = preg_split('/[,;]/', $contactInfoRaw["ContactPresseEmail"]);
        $secondaryContactEmails = array_merge($secondaryContactEmails, $gotMails2);
    }
    if (!empty($contactInfoRaw["Email5"])) {
        $gotMails2 = preg_split('/[,;]/', $contactInfoRaw["Email5"]);
        $secondaryContactEmails = array_merge($secondaryContactEmails, $gotMails2);
    }
    if (!empty($contactInfoRaw["Email6"])) {
        $gotMails2 = preg_split('/[,;]/', $contactInfoRaw["Email6"]);
        $secondaryContactEmails = array_merge($secondaryContactEmails, $gotMails2);
    }
    return $secondaryContactEmails;
}
// Constantes utilisées pour la valeur de retour de la fonction getContactFullName
define('JUST_LAST_NAME', true);
define('REALLY_FULL_NAME', false);
/**
 * Retourne le nom complet d'un contact contenu dans l'array passé en paramètre.
 *
 * L'array doit contenir les clefs MrMme, Prenom et Nom (même vide). Attention: ne fonctionne
 * pas si les clefs de l'array ont été renommées.
 *
 * @param array $contactInfo Array avec les infos contact (et minimum les clefs MrMme, Prenom et Nom)
 * @param boolean $justLastName Utiliser les constantes JUST_LAST_NAME ou REALLY_FULL_NAME
 *                pour le retour avec (defaut) ou sans prenom
 * @return string
 */
function getContactFullName($contactInfo, $justLastName=false) {
    $fullNameParts = array();
    if (is_array($contactInfo) AND !empty($contactInfo)) {
        foreach (array('MrMme', 'Prenom', 'Nom') as $expectedKey) {
            // On vérifie que toutes les clefs sont bien la et on stoke.
            if (array_key_exists($expectedKey, $contactInfo)) {
                // On ne stocke dans notre array temporaire que si il y a quelque chose
                // (pour ne pas avoir des espaces en trop). On ne stocke pas le prenom
                // si $justLastName est TRUE.
                $includeKey = true;
                if ($justLastName == JUST_LAST_NAME) {
                    $includeKey = $expectedKey != 'Prenom';
                }
                if (!empty($contactInfo[$expectedKey]) AND $includeKey) {
                    $fullNameParts[] = $contactInfo[$expectedKey];
                }
            }
            // s'il en manque même juste une, on réinitialise et on sort.
            else {
                $fullNameParts = array();
                break;
            }
        }
    }
    // On retourne un string en joignant les partie avec des espaces
    // seulement si l'array n'est pas vide.
    if (!empty($fullNameParts)) {
        return join(' ', $fullNameParts);
    }
    else {
        return false;
    }
}
/**
 * Teste la spécificité des infos d'un contact par rapport à des valeurs par défaut. Retourne vrai si les
 * infos sont différentes du défaut (donc si elles sont spécifiques).
 *
 * Pour chaque clef de l'array $specificInfoToTest, si la même clef existe dans $defaultInfo, on vérifie si
 * la valeur associé à cette clef est différente. On retourne Vrai dès qu'une valeur différente est trouvée.
 * Les clefs qui ne sont pas trouvées dans les valeurs de référence sont ignorées. Pour plus de détails
 * et des exemples voir UnitTestFSProperty::testContactIsSpecificWorksAsExpected()
 *
 * @param array $specificInfoToTest Les données spécifique à tester
 * @param array $defaultInfo Les données par défaut pour comparaison
 * @return boolean TRUE si au moins une des infos est spécifique (i.e. différente).
 */
function contactIsSpecific($specificInfoToTest, $defaultInfo) {
    foreach ($specificInfoToTest as $fieldName => $fieldValue) {
        if (array_key_exists($fieldName, $defaultInfo) && $defaultInfo[$fieldName] != $fieldValue) {
            return true;
        }
    }
    return false;
}
/**
 * Retourne le mail du contact principal de reroutage si il a choisi d'être en copie des
 * demandes qui viennent d'une zone pour laquelle il a un contact spécifique.
 * False sinon.
 *
 * @param int $idSociete Indentifiant de la société
 * @return string Le mail du contact (Email)
 */
function getPrincipalReroutingContactCopie($idSociete) {
    global $__GLOB__;
    $contactInfoQuery = "
    SELECT
        Email AS DefaultEmail,
        ContactPrincipalReroutNom,
        ContactPrincipalReroutEmail,
        ContactPrincipalReroutCopie
    FROM
        " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
    WHERE
        RefFiche = '" . $idSociete . "'";
    $contactResult = mysql_fetch_assoc(mysql_load_balanced_query($contactInfoQuery));
    // On calcule le prefixe du champ qui contient les infos "De base" selon les données retourneés.
    if($contactResult['ContactPrincipalReroutCopie'] == 1){
        if (empty($contactResult['ContactPrincipalReroutNom']) AND empty($contactResult['ContactPrincipalReroutEmail'])) {
            $contactMail = $contactResult['DefaultEmail'];
        }
        else {
            $contactMail = $contactResult['ContactPrincipalReroutEmail'];
        }
    }
    else{
        $contactMail = false;
    }
    return $contactMail;
}
/**
* Méthode d'ajout d'un enregistrement précisant l'envoi d'un email à un outsourceur dans la table 'action co'
* C'est une action co ouverte, validation = 0
*/
function insertActionCoOutsourcerMailSent($s, $identifCom, $msg = false)
{
    // Supprime le code html d"une chaine.
    $msgWithoutHtml = strip_tags($msg);
    // Supprime les espaces en trop dans la chaine.
    $msgWithoutSpace = preg_replace('/\s\s+/', ' ', $msgWithoutHtml);
    // Message final.
    $finalMsg = html_entity_decode($msgWithoutSpace);
    $sql = "
        Insert into `Action co`
        (
            RefFiche,
            Titre,
            Comentaires,
            DateActionCo,
            IdentifCom,
            Validation,
            priority,
            Notification,
            Action
        )
        VALUES
        (
            '".$s."',
            'Mail outsourceur envoyé le ".date('d/m/Y H:i:s')."',
            '" . addslashes($finalMsg) . "',
            DATE_ADD(NOW(), INTERVAL 1 WEEK),
            '".$identifCom."',
            '0',
            '-1',
            '-1',
            ''
        )
    ";
    $r = mysql_load_balanced_query($sql);
}

?>
