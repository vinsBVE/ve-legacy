<?php
/**
 * Pour les liens mulitlangues , la liste des souscat de la soc et le copyright.
 */
if ((!isset($NoFooter) || !$NoFooter) && ((isset($__GLOB__) && !$__GLOB__->GetVar('__PDF__')) || !$__PDF__) && $objUrl->getKey() != 'Demande') {
    $__GLOB__->getCSM()->registerCssFile('/scripts/css/footer.tpl.css');
    echo '<div id="footer" style="margin:0px;">';

    // Les liens ACCUEIL.
    if (mb_strpos($Contexte, 'Accueil', 0, PROJECT_CHARSET) !== FALSE) {
        $NoteDebug->Comment('Footer d\'accueil car Contexte=' . $Contexte);

        // On affiche un footer particulier sur la page d'accueil.
        if ($Contexte == 'Accueil') {
            $tabTradLangue['Fr'] = '488';
            $tabTradLangue['En'] = '489';
            $tabTradLangue['De'] = '490';
            $tabTradLangue['Es'] = '491';
            $tabTradLangue['It'] = '492';

            // Un lien vers chacune des autres langues.
            foreach ($tabTradLangue as $langue => $id) {
                if (!empty($langue) && $langue != $l) {
                    // On ajoute la locale pour les nouveaux portails.
                    $locale = "";
                    if (TRUE === in_array($SITE_ID, array(SiteEnum::AG, SiteEnum::AR)) && strtolower($langue) !== LanguageEnum::getDefault()) {
                        $locale = strtolower($langue) . "/";
                    }

                    $urlFooter[] = '<a class="footer" href="https://' . make_url_site($langue) . '/' . $locale . '">' . Translate($tabTradLangue[$langue]) . '</a>';
                }
            }

            $allSites = SiteEnum::getSiteLabels();
            $currentLanguage = Application::getLanguage();

            $currentLocale = "";
            if (TRUE === in_array($SITE_ID, array(SiteEnum::AG, SiteEnum::AR)) && strtolower($currentLanguage) !== LanguageEnum::getDefault()) {
                $currentLocale = strtolower($currentLanguage) . "/";
            }

            foreach ($allSites as $siteName => $siteLabel) {
                // Si on est sur le site courant, on saute le traitement.
                if ($siteName == $SITE_ID) {
                    continue;
                }

                $siteUrl = "www." . make_fin_url($currentLanguage, $siteName) . "/";

                // On ajoute la locale pour les nouveaux portails.
                if (TRUE === in_array($siteName, array(SiteEnum::AG, SiteEnum::AR)) && strtolower($currentLanguage) !== LanguageEnum::getDefault()) {
                    $siteUrl .= strtolower($currentLanguage) . "/";
                }

                $urlFooter[] = make_url_footer($siteUrl, $siteLabel, '_blank');
            }

            // Un lien vers le listing des sociétés.
            $urlFooter2[] = make_url_footer(make_url_site($l) . "/" . $currentLocale . 'soc-A.html', Translate(62), '_top');

            // Un lien vers la liste des sociétés qui ont un cat PDF.
            $urlFooter2[] = make_url_footer(make_url_site($l, 'Pdf') . '/' . $currentLocale, Translate(758), '_top');

            // Un lien vers les communiqués de presse.
            $urlFooter2[] = make_url_footer(make_url_site($l, 'trends') . '/' . $currentLocale, Translate(448), '_top');

            if ($SITE_ID == 'ne') {
                $urlFooter2[] = make_url_footer(make_url_site($l, 'add') . '/', Translate(1491), '_top');
            }

            echo '|&nbsp;' . join('&nbsp;&nbsp;|&nbsp;&nbsp;', $urlFooter2) . '&nbsp;|<br/>';
            echo '|&nbsp;' . join('&nbsp;&nbsp;|&nbsp;&nbsp;', $urlFooter) . '&nbsp;|';
        } else {
            // Les autres pages d'accueil.
            if (!isset($footerMenu)) {
                $footerMenu = array();
            }

            array_unshift($footerMenu, '<br /><a class="footer" href="https://' . make_url_site($l) . '/">' . Translate(807) . '</a>');
        }
    }

    // Barre vous etes ici avec arborescence.
    if (!isset($localisation)) {
        $localisation = '';
    }

    if (isset($footerMenu) && is_array($footerMenu)) {
        foreach ($footerMenu as $url) {
            $debutLigne = FALSE;
            if (mb_strpos($url, '<br />', 0, PROJECT_CHARSET) !== FALSE || mb_strpos($url, '<br/>', 0, PROJECT_CHARSET) !== FALSE || mb_strpos($url, '<br>', 0, PROJECT_CHARSET) !== FALSE) {
                $debutLigne = TRUE;
            }

            $url = str_replace(array('<br />', '<br/>', '<br>', ''), '', $url);

            $localisation .= '<br />';
            if ($url && mb_strpos($url, '</a>', 0, PROJECT_CHARSET) !== FALSE && mb_substr($url, 0, 1, PROJECT_CHARSET) != '|') {
                if ($debutLigne)
                    $localisation .= '&nbsp; &gt ';
                else
                    $localisation .= ' &gt&gt ';
            }

            $localisation .= $url;
        }
    }


    if (isset($footerMenuListe) && $footerMenuListe) {
        $infosListeKwref = '';
        $footerMenuListe = array_reverse(array_unique($footerMenuListe));
        $i = 0;
        foreach ($footerMenuListe as $infosListe) {
            if ($infosListe != '|  |') {
                if ($i < 10) {
                    $infosListeKwref .= $infosListe;
                    $i++;
                } else {
                    $infosListeKwref .= '<br/>' . $infosListe;
                    $i = 0;
                }
            }
        }

        $infosListeKwref = str_replace('||', '|',$infosListeKwref);
    }

    echo '
    <center style="padding:0px; margin:0px;">
        <table id="table_footer" style="witdh:100%">
            <tr>
                <td id="footer_cell_1"></td>
            </tr>';
    if (isset($localisation) && $localisation) {
        echo '
            <tr>
                <td id="footer_cell_2" align="center">';

        echo '
                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                        <tr>
                            <td id="footer_cell_4" width="100%" align="center">' . rawurldecode($localisation) . '</td>
                        </tr>
                    </table>
                </td>
            </tr>';
    }

    /*
     * Ticket #1617 rajouter un lien caché vers le catalogue pdf d'une
     * société dégradée quand on est sur l'onglet produit
    */

    if ($objUrl->getKey() == 'standListOtherProduct') {
        $objUrlTMP = $__GLOB__->createObject('UrlTool', 'UrlTool', array(FALSE));
        if ($_GET['AFFICH_REPORT']) {
            $cpltUrl = '?AFFICH_REPORT=' . $_GET['AFFICH_REPORT'];
        } else {
            $cpltUrl = FALSE;
        }

        if (isset($objSociete) && Permissions::getPermission('HIDE_PDF_ONGLET', $objSociete->GetStatut())) {
            if (!$objSociete->PdfMEA) {
                $argsPDF['IDProduit'] = $objSociete->FirstPdf['ID'];
            } else {
                $argsPDF['IDProduit'] = $objSociete->PdfMEA;
            }

            if (isset($argsPDF['IDProduit']) && !empty($argsPDF['IDProduit'])) {
                $lienOngletPdf = $objUrlTMP->getFullUrl('standListOtherCatalog', $argsPDF);
                $lienOngletPdf = str_replace('#pdf_', $cpltUrl . '#pdf_', $lienOngletPdf);
                $liencataloguePDF = ' <a href="$lienOngletPdf" class="nav_footer">' . Translate(1080) . '</a> |';
                $infosListeKwref .= $liencataloguePDF;
            }
        }
    }


    if (isset($infosListeKwref) && $infosListeKwref) {
        echo '
            <tr>
                <td id="footer_cell_4" align="center">
                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                        <tr>
                            <td id="footer_cell_5" width="100%" align="center">';

        echo '
                            ' . $infosListeKwref . '
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>';
    }

    echo '</table>';

    if ($Contexte != 'Accueil') {
        if (($objUrl->getKey() != 'Demande') && ($objUrl->getKey() != 'DemandeOk')) {
           echo '               <div id="copyright">' . Translate(388) . ' <br/> ' . Translate(187) . '</div>';
        }
    } else {
        echo '               <div id="copyright">' . Translate(187) . '</div>';
    }

    echo '
    </center>

</div>';
}

/*
 *  Cette fonction est utilisée par d'autre scripts pour verifier si le footer a déja etait affiché ou non
 *  donc malgrès sa potentielle inutilité : il ne faut pas la supprimer (Ludo)
*/

/**
 * Make url footer.
 *
 * @param string $urlFooter UrlFooter.
 * @param string $texte     Texte.
 * @param string $target    Target.
 *
 * @return string
 */
function make_url_footer($urlFooter, $texte, $target) {
    return '<a class="footer" href="https://' . $urlFooter . '" target="' . $target . '">' . $texte . '</a>';
}

?>
