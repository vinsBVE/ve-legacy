<?php

require_once VE_COMMONS_CONFIG_PATH . "enums/LanguageEnum.class.php";

/**
 * Tire un société au hasard d'après son StatutCom
 * Retourne un objet avec idSoc pwd et pwd2ai
 * + state (true/false) et error.
 * @param integer statut
 * @return object
 */
function pickSocByStatus($statut, $addCond = '') {

    //$sql = "SELECT ID, PWD FROM Societe WHERE StatutCom = '".$statut."' ORDER BY RAND() LIMIT 1;";

    $sql = "" .
            "SELECT Societe.ID, Societe.PWD " .
            "FROM Societe ";

    if ($addCond == 11) {
        $sql .= "INNER JOIN  PDF ON IDSociete = Societe.ID " .
                " WHERE ";
    } else {
        $sql .= " WHERE ";
    }

    $sql .= " StatutCom = '" . $statut . "' ORDER BY RAND() LIMIT 1;";

    $res = mysql_load_balanced_query($sql);
    $result = new stdClass();
    if ($res) {
        $row = mysql_fetch_object($res);
        $result->state = TRUE;
        $result->error = '';
        $result->idSoc = $row->ID;
        $result->pwd = $row->PWD;
        $result->pwd2ai = makeW2aiSoc($row->PWD);
    } else {
        $result->state = FALSE;
        $result->error = mysql_error();
    }
    return $result;
}

/**
 * Permet d'obtenir le mot de passe d'une société d'après son id
 * Retourne un objet avec idSoc pwd et pwd2ai
 * + state (true/false) et error.
 * @param integer statut
 * @return object
 */
function getPwdByIdSoc($idSoc) {
    $sql = "SELECT PWD FROM Societe WHERE ID = " . (int)$idSoc;
    $res = mysql_load_balanced_query($sql);

    $result = new stdClass();

    if ($res) {
        $row = mysql_fetch_object($res);
        $result->idSoc = $idSoc;
        $result->pwd = $row->PWD;
        $result->pwd2ai = makeW2aiSoc($row->PWD);
        $result->state = TRUE;
        $result->error = '';
    } else {
        $result->state = FALSE;
        $result->error = mysql_error();
    }
    return $result;
}

/**
 * Retourne une url de destination en fonction d'un numéro d'index.
 *
 * @param integer action
 * @param string  profil Profil (comm ou client)
 *
 * @return string
 */
function getDestinationUrl($action, $profil = NULL) {
    global $__GLOB__;
    $l = $__GLOB__->GetVar('l');

    //Attention index = -1 par rapport au numéro d'action mis dans l'appel a la fonction getPage dans admin.php!!

    $arUrl = array(
        0 => '/restricted/FicheSociete.php?s=§§s§§&w=§§w§§§§droit§§', // Produits
        1 => '/restricted/PDFList.php?s=§§s§§&w=§§w§§§§droit§§', // Catalogues PDF
        3 => '/restricted/ExhibitionList.php?s=§§s§§&w=§§w§§§§droit§§', // Gestion des salons
        4 => '/dealers-backoffice-client/views/contacts.xhtml?s=§§s§§&w=§§w§§&lang=' . strtolower($l), // Revendeurs
        6 => '/statsco-backoffice/views/level1.xhtml?s=§§s§§&w=§§w§§&lang=' . strtolower($l), // Statistiques
        7 => '/statsco-backoffice/views/synthesis.xhtml?s=§§s§§&w=§§w§§&lang=' . strtolower($l), // Page de synthèse
        8 => '/company-tab-backoffice/views/company-tab.xhtml?s=§§s§§&w=§§w§§&lang=' . strtolower($l), // Page Société
        9 => '/project-backoffice/views/projects.xhtml?s=§§s§§&w=§§w§§&lang=' . strtolower($l), // Page Project
        10 => '/project-backoffice/views/trends.xhtml?s=§§s§§&w=§§w§§&lang=' . strtolower($l), // Page News & Trends
        11 => '/statsco-backoffice/views/marketingActionList.xhtml?lang=' . strtolower($l) . '§&contentType=PORTAL_BANNER&actionLevel=ADVERTISEMENT&companyId=§§s§§#ad', // Bannières
        12 => '/online-billing-backoffice/views/online-billing-proposal.xhtml?s=§§s§§&w=§§w§§&lang=' . strtolower($l), // Page Facturation
        19 => '/restricted/LogActionAnnonceur.inc.php?id_societes=§§s§§&filtre=§§filtre§§'// Les LogActions
    );

    if ('comm' === $profil) {
        $arUrl[4] = '/dealers-backoffice-client/views/contacts.xhtml?companyId=§§s§§&lang=' . strtolower($l); // Revendeurs
        $arUrl[6] = '/statsco-backoffice/views/level1.xhtml?companyId=§§s§§&lang=' . strtolower($l); // StatsCo
        $arUrl[7] = '/statsco-backoffice/views/synthesis.xhtml?companyId=§§s§§&lang=' . strtolower($l); // Page de synthèse
        $arUrl[8] = '/company-tab-backoffice/views/company-tab.xhtml?companyId=§§s§§&lang=' . strtolower($l); // Page Société
        $arUrl[9] = '/project-backoffice/views/projects.xhtml?companyId=§§s§§&lang=' . strtolower($l); // Page Project
        $arUrl[10] = '/project-backoffice/views/trends.xhtml?companyId=§§s§§&lang=' . strtolower($l); // Page News & Trends
        $arUrl[11] = '/statsco-backoffice/views/marketingActionList.xhtml?lang=' . strtolower($l) . '§&contentType=PORTAL_BANNER&actionLevel=ADVERTISEMENT&companyId=§§s§§#ad'; // Bannières
        $arUrl[12] = '/online-billing-backoffice/views/online-billing-proposal.xhtml?companyId=§§s§§&lang=' . strtolower($l); // Page Facturation
    }

    $endUrl = '';
    if (TRUE === isset($arUrl[$action - 1])) {
        $endUrl = $arUrl[$action - 1];
    }

    $actionSecure = array('5', '7', '8', '9', '10', '11', '12', '13');

    if (in_array($action, $actionSecure)) {
        // On force l'utilisation du tld ".com" car le certificat SSL est installé sur celui-ci uniquement.
        $urlHelper = Application::getIocComponent('UrlHelper');
        $debUrl = $urlHelper->getBaseUrlForSiteLang(LanguageEnum::getDefault(), WebContextManagerImpl::getSiteId(), 'secure', 'https');
    } else {
        $debUrl = "https://" . make_url_site($l);
    }

    return $debUrl . $endUrl;
}

/**
 * Retourne en utilisant l'objet UrlTool une url pour le stand client ( produit, pdf, ou presse)
 * @param $k string la clef servant a fournir l'url (soc_pmea, soc_pdf_mea, ...)
 * @param $args array tableau de parametres (idSoc, idProduit....)
 * @return string l'url du stand
 */
function getStand($k, &$args) {

    $objUrl = Application::createObject("UrlTool", array(false));
    $full = $objUrl->getFullUrl($k, $args);

    $deb = $objUrl->get($k, $args);
    // pour les stands si la page retournée est la même que l'accueil du domaine (www., news., ...)
    // c'est qu'il n'y a pas de catalogue ou de comm presse pour cette société?
    if ($deb != $full)
        return $full;
    else
        return false;
}

function makeCache($idSoc, $prod = TRUE, $pdf = TRUE, $press = TRUE) {
    include_once("geshi/geshi.php");
    global $__GLOB__;

    $prod = $prod ? 1 : 0;
    $pdf = $pdf ? 1 : 0;
    $press = $press ? 1 : 0;

    $cmd = "php -q -f /home/dirind/www/" . $__GLOB__->SITE_NAME() . "/private/CacheSociete.php " . $__GLOB__->SITE_ID() . " " . $__GLOB__->SITE_NAME() . " '" . $__GLOB__->GetVar('l') . "' '" . $idSoc . "' $pdf $press $prod";
    ob_start();
    echo "\t$cmd";
    passthru($cmd, $ret);
    echo '    ' . $ret . "\n";
    $output = ob_get_clean();
    $geshi = new GeSHi($output, 'Bash');
    echo "<div max-width=\"400px\" style=\"text-align:center\">";
    echo "<div width=\"400px\" style=\"text-align:left; over-flow:hide\">";
    echo(nl2br($geshi->parse_code()));
    //echo $output;
    echo "</div>";
    echo "</div>";
}

?>
