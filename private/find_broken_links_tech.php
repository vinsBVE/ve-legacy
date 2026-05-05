<?php
/**
 * Interface de gestion des liens cassés pour les tecos
 */

if(!isset($SITE_ID) && $argv[1]){
	$SITE_ID = $argv[1];
}
if(!isset($SITE_NAME) && $argv[2]){
	$SITE_NAME = $argv[2];
	include_once "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
}

require_once('/home/dirind/www/'.$SITE_NAME.'/private/find_broken_links.inc.php');
include_once('/home/dirind/www/'.$SITE_NAME.'/restricted/restricted_auth.fun.php');
include_once('/home/dirind/www/'.$SITE_NAME.'/restricted/helpZone/helpZoneAffichage.class.php');
include_once('/home/dirind/www/'.$SITE_NAME.'/restricted/lib/LibUrl.class.php');

// On recupère l'identifiant du tecos en get dans l'url
// ou on met à "tous" s'il n'y en a pas.
if (isset($_GET['idtech'])) {
    $idtech = $_GET['idtech'];
	// VLR Ticket #3120, pour éviter les anbiguitées on force le login sur l'assotech actuel
	$userToPass = '&user='.$idtech;
}
else {
    $idtech = 'tous';
    $userToPass='';
}

//Objet URL pour créer les urls de stands
$objUrl=new UrlTool(false);

// On vérifie si on a bien le nom d'un idtech dans notre variable
// et on initialise un boolean qui nous permet de tester
// pour la construction des requêtes.
$tous=false;
if (mb_strtolower($idtech, PROJECT_CHARSET) == "tous") {
    $tous=true;
}

/**********************************/
/*      Calcul des données        */
/**********************************/

//==============================================================================================================================
/* Données pour les liens home/CAD **/
//==============================================================================================================================
$homeLinkTitle = 'Lien Homepage / Lien CAD';
$homeLinkFields[] = 'ID';
$homeLinkFields[] = 'Nom';
$homeLinkFields[] = 'Erreurs Web';
$homeLinkFields[] = 'Erreurs CAD';
$homeLinkFields[] = 'IVPN';
$homeLinkFields[] = 'Der MAJ';
$homeLinkFields[] = 'Action';

// Ici, on n'a que 2 champs lien à vérifier. On fait une double jointure gauche sur la blacklist
// car ca reste relativement léger et du coup on a notre résultat du premier coup.
$homeLinkQuery = "
SELECT
    DISTINCT (Societe.Nom),
    IF(blweb.url IS NOT NULL, NULL, Societe.Web) AS Web,
    IF(blcad.url IS NOT NULL, NULL, Societe.LienCAD) AS CAD,
    Societe.StatutCom AS StatutCom,
    Societe.PWD,
    SocieteBrokenLinks.RefSociete,
    SocieteBrokenLinks.MAJ,
    IF(blweb.url IS NOT NULL, 0, SocieteBrokenLinks.LienWeb) AS LienWeb,
    IF(blweb.url IS NOT NULL, NULL, SocieteBrokenLinks.LienWebReason) AS LienWebReason,
    IF(blcad.url IS NOT NULL, 0, SocieteBrokenLinks.LienCAD) AS LienCAD,
    IF(blcad.url IS NOT NULL, NULL, SocieteBrokenLinks.LienCADReason) AS LienCADReason,
    A1.SocPrioritaire,
	DATE_FORMAT(A1.DerniereMAJContenu,'%Y-%m-%d') as DerniereMAJContenu
FROM ".$SITE_ID.".SocieteBrokenLinks
INNER JOIN ".$SITE_ID.".Societe ON Societe.ID = SocieteBrokenLinks.RefSociete
INNER JOIN " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs AS A1 ON Societe.ID = A1.RefFiche
LEFT JOIN ".$SITE_ID.".BrokenLinksBlackList AS blweb ON blweb.url = Societe.Web
LEFT JOIN ".$SITE_ID.".BrokenLinksBlackList AS blcad ON blcad.url = Societe.LienCAD
WHERE
    (
        blweb.url IS NULL
        OR
        blcad.url IS NULL
    )
    AND
    (
        SocieteBrokenLinks.LienWeb>=".MAX_FAIL."
        OR
        SocieteBrokenLinks.LienCAD>=".MAX_FAIL."
    )
    AND
    Societe.StatutCom > 0 ";
if (!$tous){
    $homeLinkQuery .= "
    AND
    LOWER(Societe.AssoTech) = LOWER('".$idtech."')";
}
$homeLinkQuery .= "
HAVING
    (
        LienWeb > 0
        OR
        LienCAD > 0
     )
ORDER BY
    SocieteBrokenLinks.RefSociete ASC";
$homeLinkResult = mysql_load_balanced_query($homeLinkQuery);
sqlDebug($homeLinkQuery);
$homeLinkData = array();
while ($rowResult = mysql_fetch_object($homeLinkResult)) {

    $rowData = array();
    $cellData = array();
    // Liste des urls en erreur (pour pouvoir blacklister);
    $errorUrls = array();
    // On donne un id unique à la ligne pour pouvoir la faire sauter en cas
    // de blacklistage.
    $rowId = 'homeLink' . $rowResult->RefSociete;
    $rowData['id'] = $rowId;
    if ($rowResult->LienWeb > 30) {
        $rowData['class'] = 'lotsOfWebError';
    }
    $cellData[] = array('content' => '<a href="javascript:void(window.open(\'/restricted/FicheSociete.php?s=' . $rowResult->RefSociete . '&amp;w=' . makeW2aiSoc($rowResult->PWD) . '&amp;droit=on'.$userToPass.'#doc_url\'));"><img src="/images_' . $SITE_ID . '/logo-pp/L' . $rowResult->RefSociete . '.gif"/></a><br/>' . $rowResult->RefSociete . '<br/>' . $StatutCom2Txt[$rowResult->StatutCom]); /*change added void*/
    $cellData[] = array('content' => '<a href="javascript:ouvrir_societe(\'' . $rowResult->RefSociete . '\')">' . $rowResult->Nom . '</a>');
    $cellLienWeb = array('content' => '-');
    if ($rowResult->LienWeb) {
        $cellLienWeb['class'] = 'errorLink';
        $cellLienWeb['content'] = '<a target="_blank" href="http://' . htmlspecialchars($rowResult->Web, ENT_COMPAT, PROJECT_CHARSET) . '" title="' . $rowResult->LienWebReason . '">' . $rowResult->LienWeb . '</a>';
        $errorUrls[] = rawurlencode($rowResult->Web);
    }
    $cellData[] = $cellLienWeb;
    $cellLienCAD = array('content' => '-');
    if ($rowResult->LienCAD) {
        $cellLienCAD['class'] = 'errorLink';
        $cellLienCAD['content'] = '<a target="_blank" href="http://' . htmlspecialchars($rowResult->CAD, ENT_COMPAT, PROJECT_CHARSET) . '" title="' . $rowResult->LienCADReason . '">' . $rowResult->LienCAD . '</a>';
        $errorUrls[] = rawurlencode($rowResult->CAD);
    }
    $cellData[] = $cellLienCAD;
    $cellData[] = array('content'=>$rowResult->SocPrioritaire,'class'=>'ivpn');
    $pourladate='
    <input id="date'.$rowId.'" type="text" style="background-color:#EEEEEE;border:0px;" value="'.$rowResult->DerniereMAJContenu.'" onclick="this.style.backgroundColor=\'#FFFFFF\';return showCalendar(\'date'.$rowId.'\', \'%Y-%m-%d\');"><br/>
	<button onclick="saveDate(\'date'.$rowId.'\',\''.$rowResult->RefSociete.'\');">Sauver</button>';
    $cellData[] = array('content'=>$pourladate);
    $modifyButton = '<button onclick="ouvrir_societe(\'' . $rowResult->RefSociete . '\');" type="button">	Modifier	</button>';
    $blackListButton = '<button id="btnIgnoreLink_' . $rowId . '" onclick="addToUrlBlackList(\'' . $rowId . '\', \'' . addslashes(implode(',',$errorUrls)) . '\'); window.location.reload(true);" type="button">Ignorer</button><div class="ajaxProgress" id="progress_' . $rowId . '"></div>';
    $cellData[] = array('content' => $modifyButton . '<br/>' . $blackListButton);
    $rowData['cells'] = $cellData;
    $homeLinkData[] = $rowData;
}
mysql_free_result($homeLinkResult);
/* FIN: Données pour les liens home/cad */

//==============================================================================================================================
/* Données pour les liens IDP */
//==============================================================================================================================
$idpLinkTitle = 'Liens IDP';
$idpLinkFields[] = 'Société';
$idpLinkFields[] = 'RefProduit';
foreach ($langues as $currentLang) {
    $idpLinkFields[] = 'Lien' . $currentLang;
}
$idpLinkFields[] = 'IVPN';
$idpLinkFields[] = 'Der MAJ';
$idpLinkFields[] = 'S';
$idpLinkFields[] = 'Action';

// Ici encore, on traite les url blacklistée à postériori pour ne pas faire une série trop
// grosse de left joins sur la table BrokenLinksBlackList..

// Précalcul du nom des champs
$linkFields = $nbFields = $reasonFields = $langues;
array_walk($linkFields, create_function('&$val, $key', '$val = "Produit.IDPLien" . $val;'));
array_walk($nbFields, create_function('&$val, $key', '$val = "ProdDetailBrokenLinks.Lien" . $val . "NB";'));
array_walk($reasonFields, create_function('&$val, $key', '$val = "ProdDetailBrokenLinks.Lien" . $val . "Reason";'));

foreach ($langues as $key=>$value) {
    $nbWhere[$key] = '(ProdDetailBrokenLinks.Lien' . $value . 'NB >= ' . MAX_FAIL . ' AND Produit.IDPLien' . $value . ' NOT IN (SELECT url FROM ' . $SITE_ID . '.BrokenLinksBlackList))';
}

// Nom, boutons d'action et liens de controle du formulaire global sur le tableau.
$idpFormName = 'prod_idp_link';
$idpFormControlButtons = array(
    'Vider les IDP selectionnés' => "vider_tout('ligne_idp',document.prod_idp_link,'Produit')",
    'Ignorer les IDP selectionnés' => "societe_ignorer_tout('ligne_idp',document.prod_idp_link)"
);
$idpFormControlLinks = array(
'Cocher' => "check_all('ligne_idp',1,document.prod_idp_link)",
'Décocher' => "check_all('ligne_idp',0,document.prod_idp_link)"
);

$sqlCount = "SELECT COUNT(*) as nb
FROM ".$SITE_ID.".ProdDetailBrokenLinks
INNER JOIN ".$SITE_ID.".Produit ON Produit.ID = ProdDetailBrokenLinks.RefProduit INNER JOIN ".$SITE_ID.".Societe ON Societe.ID = Produit.RefSociete
INNER JOIN " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs A ON Societe.ID = A.RefFiche
WHERE (" . join("\n OR \n", $nbWhere) . ") AND Societe.StatutCom > 0";
if (!$tous){
    $sqlCount .= " AND LOWER(Societe.AssoTech) = LOWER('".$idtech."')";
}
$sqlCount .= " ORDER BY Societe.ID ASC, ProdDetailBrokenLinks.RefProduit ASC";

$result = mysql_load_balanced_query($sqlCount);

while ($rowResult = mysql_fetch_object($result)) {
    $nbRow = $rowResult->nb;
}

// Construction de la requête.
$idpLinkQuery = "
SELECT
    Societe.Nom,
    Societe.StatutCom,
    Societe.PWD,
    Produit.RefSociete,
    ProdDetailBrokenLinks.RefProduit,
    ProdDetailBrokenLinks.MAJ,
    " . join(",\n    ", $linkFields) ." ,
    " . join(",\n    ", $nbFields) ." ,
    " . join(",\n    ", $reasonFields) .",
    A.SocPrioritaire,
	DATE_FORMAT(A.DerniereMAJContenu,'%Y-%m-%d') as DerniereMAJContenu
FROM ".$SITE_ID.".ProdDetailBrokenLinks
INNER JOIN ".$SITE_ID.".Produit ON Produit.ID = ProdDetailBrokenLinks.RefProduit
INNER JOIN ".$SITE_ID.".Societe ON Societe.ID = Produit.RefSociete
INNER JOIN " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs A ON Societe.ID = A.RefFiche
WHERE
    (
        " . join("\n        OR\n        ", $nbWhere) . "
    )
    AND
    Societe.StatutCom > 0";
if (!$tous){
    $idpLinkQuery .= "
    AND
    LOWER(Societe.AssoTech) = LOWER('".$idtech."')";
}
$idpLinkQuery .= "
ORDER BY
    Societe.ID ASC,
    ProdDetailBrokenLinks.RefProduit ASC";

// Lorsque le nombre de résultat est important seules les 500 premières lignes sont retourné et un message d'information est affiché.
$resultLimit = "";
if ($nbRow > 100) {
    $idpLinkQuery = $idpLinkQuery . " LIMIT 300";
    $resultLimit = "Le nombre de liens cassé à traiter pour les produits est de " . $nbRow . " lignes, nous n'afficherons que les 300 premières lignes pour un soucis de performance.";
}

$idpLinkResult = mysql_load_balanced_query($idpLinkQuery);
sqlDebug($idpLinkQuery);
$idpLinkData = array();
$idSociety = NULL;
$className = '';

while ($rowResult = mysql_fetch_object($idpLinkResult)) {
    $rowData = array();
    $cellData = array();
    $rowId = 'idpLink' . $rowResult->RefProduit;
    $rowData['id'] = $rowId;

    if( $idSociety !== $rowResult->RefSociete ) {
        $cellTitleCol = array();
        $cellTitleCol[1]['content'] = '<a href="javascript:ouvrir_societe(\'' . $rowResult->RefSociete . '\')"><img src="/images_' . $SITE_ID . '/logo-pp/L' . $rowResult->RefSociete . '.gif" /></a>';

        $cellTitleCol[2]['colspan'] = count($idpLinkFields)-2;
        $cellTitleCol[2]['content'] = $rowResult->Nom . ' - ' . $rowResult->RefSociete . ' - ' . $StatutCom2Txt[$rowResult->StatutCom];

        $className = 'society_ligne_idp_' . $rowResult->RefSociete;
        $cellTitleCol[3]['content'] .= '<a href="javascript:checkSociety(\'' . $className . '\',1)">Cocher</a> - <a href="javascript:checkSociety(\'' . $className . '\',0)">Décocher</a>';

        $societyArgs['style'] = 'background-color: #C4C4C4;';
        $societyArgs['society'] = $cellTitleCol;
    }

    // On collecte les url non blacklistées qui sont en erreur.
    $errorUrls = array();
    // On n'ajoutera la ligne de résultat que si on a au moins un lien
    // qui n'est pas blacklisté en erreur
    $atLeastOneError = false;
    //lien vers la fiche produit correspondante
	$linkSoc=$objUrl->get("standListOtherProduct",array('s'=>$rowResult->RefSociete, 'origin' => 'ViewHeaderStand'));
	$linkProduit=$objUrl->get("standListOtherProduct",array('IDProduit'=>$rowResult->RefProduit, 'MEA'=>true));

    // On récupère l'url back du fichier.
    $strMainProductUrl = LibUrl::getBackMainProductPictureUrl($rowResult->RefProduit, 'pp');
    $cellData[] = array('content' => '<a target="_blank" href="'.$linkSoc.'"><img src="/images_' . $SITE_ID . '/logo-pp/L' . $rowResult->RefSociete . '.gif" /></a><br/>' . $rowResult->RefSociete . '<br/>' . $StatutCom2Txt[$rowResult->StatutCom]);
    $cellData[] = array('content' => '<a target="_blank" href="'.$linkProduit.'"><img src="' . $strMainProductUrl . '"/><br/>' . $rowResult->RefProduit . '</a>');
    $errorOnLang = array();
    foreach ($langues as $currentLang) {
        $currentLinkFieldName = 'IDPLien' . $currentLang;
        $currentNumberFieldName = 'Lien' . $currentLang . 'NB';
        $currentReasonFieldName = 'Lien' . $currentLang . 'Reason';
        if ($rowResult->$currentNumberFieldName >= MAX_FAIL) {
            $errorOnLang[] = $currentLang;
        }
        $errorLinkCell = array('content' => '-');
        // Y a-t-il une erreur sur le lien courrant ?
        if ($rowResult->$currentReasonFieldName) {
            // Est-ce que l'url n'a pas été vidée depuis la dernière détection ?
            if (!in_array($rowResult->$currentLinkFieldName, array('', 'http://'))) {
                // Est-ce que l'url n'est pas blacklistée ?
                $verifyBlackListQuery = 'SELECT count(*) AS nb FROM BrokenLinksBlackList WHERE url = \'' . mysql_real_escape_string($rowResult->$currentLinkFieldName) . '\'';
                $verifyBlackListResult = mysql_load_balanced_query($verifyBlackListQuery);
                $urlOccurence = mysql_fetch_object($verifyBlackListResult);
                if ($urlOccurence->nb == 0) {
                    $errorUrls[] = rawurlencode($rowResult->$currentLinkFieldName);
                    $errorLinkCell['class'] = 'errorLink';
                    $errorLinkCell['content'] = '<a target="_blank" href="' . htmlspecialchars($rowResult->$currentLinkFieldName, ENT_COMPAT, PROJECT_CHARSET) . '" title="' . $rowResult->$currentReasonFieldName . '">' . $rowResult->$currentNumberFieldName . '</a>';
                } else {
                    $nbRow = $nbRow - $urlOccurence->nb;
                }
            }
        }
        $cellData[] = $errorLinkCell;
    }
	$formCellContent = '<input type="checkbox" name="ligne_idp" value="' . $rowResult->RefProduit . '" class="' . $className .'" />';
    $formCellContent .= '<input type="hidden" name="ref_soc" value="' . $rowResult->RefSociete . '"/>';
   	$formCellContent .= '<input type="hidden" name="lang_prod" value="' . join(",", $errorOnLang) . '" />';
	$cellData[] = array('content'=>$rowResult->SocPrioritaire,'class'=>'ivpn');
    $pourladate='
    <input id="date'.$rowId.'" type="text" style="background-color:#EEEEEE;border:0px;" value="'.$rowResult->DerniereMAJContenu.'" onclick="this.style.backgroundColor=\'#FFFFFF\';return showCalendar(\'date'.$rowId.'\', \'%Y-%m-%d\');"><br/>
	<button onclick="saveDate(\'date'.$rowId.'\',\''.$rowResult->RefSociete.'\');">Sauver</button>';
    $cellData[] = array('content'=>$pourladate);
    $cellData[] = array('content' => $formCellContent);

    // S'il y a au moins une url non blacklistée en erreur,
    // on continut le traitement et on ajoute la ligne de résultat au tableau.
    if (!empty($errorUrls)) {
        // On ajoute d'une ligne pour la selection de toutes les lignes d'une société.
        if( $idSociety !== $rowResult->RefSociete ) {
            $idSociety = $rowResult->RefSociete;
            $idpLinkData[] = $societyArgs;
        }

        // Bouton de Modification de l'entrée
        $modifyButton = '<input type="button" name="modifier_lien" value="Modifier" onclick=\'window.open("/restricted/FicheSociete.php?s='.$rowResult->RefSociete.'&w='.makeW2aiSoc($rowResult->PWD).'&droit=on'.$userToPass.'#prod_'.$rowResult->RefProduit.'", "modif_lien_produit_'.$rowResult->RefSociete.'")\' />';
        // Bouton de blacklistage.
        $blackListButton = '<button id="btnBlackList_ligne_idp_' . $rowResult->RefProduit . '" onclick="addToUrlBlackList(\'' . $rowId . '\', \'' . addslashes(implode(',', $errorUrls)) . '\'); window.location.reload(true);" type="button">Ignorer</button><div class="ajaxProgress" id="progress_' . $rowId . '"></div>';
        $cellData[] = array('content' => $modifyButton . '<br/>' . $blackListButton);

        $rowData['cells'] = $cellData;
        $idpLinkData[] = $rowData;
    }
}
mysql_free_result($idpLinkResult);
/* FIN: Données pour les liens IDP */

/**********************************/
/*    Fin calcul des données      */
/**********************************/

/**********************************/
/*           Affichage            */
/**********************************/
// on affiche les helpzones sur cette interface
$bHelpzone=true;
// Entête html + titre etc....
echo getInterfaceHead('hdip', $bHelpzone);
// déclaration des aides sur les cellules du bandeau haut de recherche
$test1=new helpZoneAffichage("findbrokenlinkstecos","titreassotech","1px solid red");
// zone d'aides pour les liens cassés homepage
$test_tab_lien_home[]=new helpZoneAffichage("findbrokenlinkstecos","lienhomeid","1px solid red");
$test_tab_lien_home[]=new helpZoneAffichage("findbrokenlinkstecos","lienhomenom","1px solid red");
$test_tab_lien_home[]=new helpZoneAffichage("findbrokenlinkstecos","lienhomeerreurweb","1px solid red");
$test_tab_lien_home[]=new helpZoneAffichage("findbrokenlinkstecos","lienhomeerreurcad","1px solid red");
$test_tab_lien_home[]=new helpZoneAffichage("findbrokenlinkstecos","lienhomeaction","1px solid red");
// zone d'aides pour les liens ou acheter
$test_tab_lien_ou_tel[]=new helpZoneAffichage("findbrokenlinkstecos","liendocid","1px solid red");
$test_tab_lien_ou_tel[]=new helpZoneAffichage("findbrokenlinkstecos","liendocnom","1px solid red");
$test_tab_lien_ou_tel[]=new helpZoneAffichage("findbrokenlinkstecos","liendocoufr","1px solid red");
$test_tab_lien_ou_tel[]=new helpZoneAffichage("findbrokenlinkstecos","liendocouen","1px solid red");
$test_tab_lien_ou_tel[]=new helpZoneAffichage("findbrokenlinkstecos","liendocoues","1px solid red");
$test_tab_lien_ou_tel[]=new helpZoneAffichage("findbrokenlinkstecos","liendocoude","1px solid red");
$test_tab_lien_ou_tel[]=new helpZoneAffichage("findbrokenlinkstecos","liendocouit","1px solid red");
$test_tab_lien_ou_tel[]=new helpZoneAffichage("findbrokenlinkstecos","liendoctelfr","1px solid red");
$test_tab_lien_ou_tel[]=new helpZoneAffichage("findbrokenlinkstecos","liendoctelen","1px solid red");
$test_tab_lien_ou_tel[]=new helpZoneAffichage("findbrokenlinkstecos","liendocteles","1px solid red");
$test_tab_lien_ou_tel[]=new helpZoneAffichage("findbrokenlinkstecos","liendoctelde","1px solid red");
$test_tab_lien_ou_tel[]=new helpZoneAffichage("findbrokenlinkstecos","liendoctelit","1px solid red");
$test_tab_lien_ou_tel[]=new helpZoneAffichage("findbrokenlinkstecos","liendoc","1px solid red");
$test_tab_lien_ou_tel[]=new helpZoneAffichage("findbrokenlinkstecos","liendocaction","1px solid red");
// zone d'aides pour les liens IDP
$test_tab_lien_idp[]=new helpZoneAffichage("findbrokenlinkstecos","lienidpsociete","1px solid red");
$test_tab_lien_idp[]=new helpZoneAffichage("findbrokenlinkstecos","lienidprefproduit","1px solid red");
$test_tab_lien_idp[]=new helpZoneAffichage("findbrokenlinkstecos","lienidplienfr","1px solid red");
$test_tab_lien_idp[]=new helpZoneAffichage("findbrokenlinkstecos","lienidplienen","1px solid red");
$test_tab_lien_idp[]=new helpZoneAffichage("findbrokenlinkstecos","lienidplienes","1px solid red");
$test_tab_lien_idp[]=new helpZoneAffichage("findbrokenlinkstecos","lienidpliende","1px solid red");
$test_tab_lien_idp[]=new helpZoneAffichage("findbrokenlinkstecos","lienidplienit","1px solid red");
$test_tab_lien_idp[]=new helpZoneAffichage("findbrokenlinkstecos","lienidps","1px solid red");
$test_tab_lien_idp[]=new helpZoneAffichage("findbrokenlinkstecos","lienidpaction","1px solid red");

echo getHdipNavMenu();
// Select du nom du tecos
echo '<center><div '.$test1->inTheBalise().' style="width:250px;">';
echo getTecosSelectForm($idtech);
echo $test1->ferme().'</center>';

// Web/Adresse des sociétés
echo '<a name="home_url">&nbsp;</a>';
echo '<p style="color: red; background-color: #ffff42">'.$resultLimit.'</p>';
$homeLinkSection = new BrokenLinksSection($homeLinkTitle, $homeLinkFields, $homeLinkData, $test_tab_lien_home);
echo $homeLinkSection->render();

// Liens infos details produits
echo '<a name="idp_url">&nbsp;</a>';
$idpLinkSection = new BrokenLinksSection($idpLinkTitle, $idpLinkFields, $idpLinkData, $test_tab_lien_idp);
$idpLinkSection->setGlobalFormName($idpFormName);
$idpLinkSection->setGlobalActionButtons($idpFormControlButtons);
$idpLinkSection->setGlobalActionLinks($idpFormControlLinks);
echo $idpLinkSection->render();

// Cloture de la page html.
echo getInterfaceFoot( $bHelpzone );
?>
