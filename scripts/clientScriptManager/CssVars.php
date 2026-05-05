<?php
/**
 * Fichier contenant toutes les variables css à utiliser dans les templates de fichier css.
 */
include('/home/dirind/www/' . Application::getSiteName() . '/scripts/cookies.fun.php');

/**
 * @TODO à mettre au propre
 */
$tpl = array(
    'SITE_WIDTH' => '980px',
    'TEXT_LIGHT_GRAY' => '#DADBDF',
    'TEXT_MIDDLE_LIGHT_GRAY' => '#C7C8CA',
    'TEXT_GRAY' => '#999999',
    'TEXT_MIDDLE_GRAY' => '#5D5D5D',
    'TEXT_DARK_GRAY' => '#555659',
    'TEXT_BODY_COLOR' => '#232428',
    'TEXT_X-SMALL_SIZE' => '9px',
    'TEXT_SMALL_SIZE' => '10px',
    'TEXT_LARGE_SIZE' => '15px',
    'TEXT_TITLE_SIZE' => '11px',
    'TEXT_TITLE_FAMILY' => 'Arial, Helvetica, sans-serif',
    'SITE_LIGHT_GRAY' => '#E2E3E7',
    'SITE_MIDDLE_GRAY' => '#c9cacc',
    'SITE_GRAY' => '#DADBDF',
    'SITE_DARK_GRAY' => '#C0C1C4',
    'SITE_DIM_GRAY' => '#828387'
);

if (Application::getSiteId() == 'ae') {
    $tpl['BODY_COLOR'] = '#767475';
    $tpl['BG_COLOR'] = '#4f4241';
    $tpl['FG_COLOR'] = '#988B8B';
    $tpl['LINK_COLOR'] = '#535458';
    $tpl['LINK_HOVER'] = '#A2A8AD';
    $tpl['STATS_COLOR'] = '#BABABA';
    // Styles ajoutés pour la nouvelle page des tarifs.
    $tpl['RATES_FONT_COLOR_LIGHT'] = '#4D4443';
    $tpl['RATES_FONT_COLOR_DARK'] = '#4D4443';

    //Styles ajoutés pour la nouvelle charte.
    $tpl['NEW_BG_COLOR'] = '#4f4241';
    $tpl['NEW_COUNT_ITEMS_COLOR'] = '#4E4443';
    $tpl['NEW_FOOTER_TITLE'] = '#BFB2B2';
    $tpl['NEW_FOOTER_LIST'] = '#897E7E';
    $tpl['LINK_TITLE_COLOR'] = '#4E4443';
    $tpl['FILTER_BG_COLOR'] = '#4E4443';
    $tpl['NEWSLETTER_SUBSCRIBE'] = '#8D8583';
    $tpl['LIGHT_COLOR'] = '#897E7E';
    $tpl['ADS_RESULSET_COLUMN_TITLE'] = '40%';

    // HEADER.
    $tpl['HEADER_LOGO_TOP'] = '15px';
    $tpl['HEADER_BASELINE_TOP'] = '58px';
    $tpl['HEADER_BASELINE_LEFT'] = '175px';
    $tpl['HEADER_BASELINE_COLOR'] = '#c4c1c1';
    $tpl['HEADER_LANGUAGES_LIST_BG'] = '#a29494';

    // FOOTER.
    $tpl['FOOTER_LIST_COLOR'] = '#827a78';
    $tpl['FOOTER_LINK_LABEL_COLOR'] = '#a7a1a0';
    $tpl['FOOTER_COPYRIGHT_LABEL_COLOR'] = '#7c7574';
    $tpl['FOOTER_TITLE_COLOR'] = '#807776';
    $tpl['FOOTER_AE_LOGO_LEFT'] = 'bottom';
    $tpl['FOOTER_DI_LOGO_LEFT'] = '4px';
    $tpl['FOOTER_ME_LOGO_LEFT'] = '-76px';
    $tpl['FOOTER_NE_LOGO_LEFT'] = '-37px';

    $tpl['FOOTER_COUNTRY_LIST_BG'] = '#a29494';
    $tpl['FOOTER_COUNTRY_LIST_BORDER_COLOR'] = '#4f4241';

    // Couleur des titres du formulaire d'inscription à la newsletter.
    $tpl['SUBSCRIPTION_FORM_INPUT_BG'] = '#F4F4F4';

    // Couleur de l'admin news - ae.
    $tpl['ADMIN_NEWS_BORDER_COLOR'] = '#998b8b';

    // Largeur d'un nouveau produit : affichage responsive.
    // AE -> 4.
    $tpl['RESPONSIVE_THUMBNAIL_RECENT_PRODUCT_WIDTH'] = '25%';
}

if (Application::getSiteId() == 'me') {
    $tpl['BODY_COLOR'] = '#5C838A';
    $tpl['BG_COLOR'] = '#41a1ae';
    $tpl['FG_COLOR'] = '#5C838A';
    $tpl['LINK_COLOR'] = '#719197';
    $tpl['LINK_HOVER'] = '#6ECDDD';

    $tpl['STATS_COLOR'] = '#BA00BA';

    // Styles ajoutés pour la nouvelle page des tarifs.
    $tpl['RATES_FONT_COLOR_LIGHT'] = '#719197';
    $tpl['RATES_FONT_COLOR_DARK'] = '#5C838A';

    //Styles ajoutés pour la nouvelle charte.
    $tpl['NEW_BG_COLOR'] = '#41a1ae';
    $tpl['NEW_COUNT_ITEMS_COLOR'] = '#719197';
    $tpl['NEW_FOOTER_TITLE'] = '#6ECDDD';
    $tpl['NEW_FOOTER_LIST'] = '#6ECDDD';
    $tpl['LINK_TITLE_COLOR'] = '#719197';
    $tpl['FILTER_BG_COLOR'] = '#719197';
    $tpl['NEWSLETTER_SUBSCRIBE'] = '#6FCCDD';
    $tpl['LIGHT_COLOR'] = '#6ECDDD';
    $tpl['ADS_RESULSET_COLUMN_TITLE'] = '40%';

    // HEADER.
    $tpl['HEADER_LOGO_TOP'] = '18px';
    $tpl['HEADER_BASELINE_TOP'] = '60px';
    $tpl['HEADER_BASELINE_LEFT'] = '160px';
    $tpl['HEADER_BASELINE_COLOR'] = '#FFFFFF';
    $tpl['HEADER_LANGUAGES_LIST_BG'] = '#3c94a0';

    // FOOTER.
    $tpl['FOOTER_LIST_COLOR'] = '#7dbec8';
    $tpl['FOOTER_LINK_LABEL_COLOR'] = '#b3d9df';
    $tpl['FOOTER_COPYRIGHT_LABEL_COLOR'] = '#84bac3';
    $tpl['FOOTER_TITLE_COLOR'] = '#bddee3';
    $tpl['FOOTER_AE_LOGO_LEFT'] = '4px';
    $tpl['FOOTER_DI_LOGO_LEFT'] = '-37px';
    $tpl['FOOTER_ME_LOGO_LEFT'] = 'bottom';
    $tpl['FOOTER_NE_LOGO_LEFT'] = '-76px';

    $tpl['FOOTER_COUNTRY_LIST_BG'] = '#3c94a0';
    $tpl['FOOTER_COUNTRY_LIST_BORDER_COLOR'] = '#41a1ae';

    // Couleur des titres du formulaire d'inscription à la newsletter.
    $tpl['SUBSCRIPTION_FORM_INPUT_BG'] = '#F2FBFC';

    // Couleur de l'admin news - me.
    $tpl['ADMIN_NEWS_BORDER_COLOR'] = '#a3b7bb';

    // Largeur d'un nouveau produit : affichage responsive.
    // ME -> 3.
    $tpl['RESPONSIVE_THUMBNAIL_RECENT_PRODUCT_WIDTH'] = '33%';
} else if (Application::getSiteId() == 'di') {
    $tpl['BODY_COLOR'] = '#D6D6D6';
    $tpl['BG_COLOR'] = '#4356A6';
    $tpl['FG_COLOR'] = '#F68C23';
    $tpl['LINK_COLOR'] = '#21378C';
    $tpl['LINK_HOVER'] = '#FF9600';
    $tpl['STATS_COLOR'] = '#BBBBFF';

    // Styles ajoutés pour la nouvelle page des tarifs.
    $tpl['RATES_FONT_COLOR_LIGHT'] = '#4657A6';
    $tpl['RATES_FONT_COLOR_DARK'] = '#262262';

    //Styles ajoutés pour la nouvelle charte.
    $tpl['NEW_BG_COLOR'] = '#4356A6';
    $tpl['NEW_COUNT_ITEMS_COLOR'] = '#4457A0';
    $tpl['NEW_FOOTER_TITLE'] = '#F68C23';
    $tpl['NEW_FOOTER_LIST'] = '#F68C23';
    $tpl['LINK_TITLE_COLOR'] = '#4356A6';
    $tpl['FILTER_BG_COLOR'] = '#F68C23';
    $tpl['NEWSLETTER_SUBSCRIBE'] = '#F78E25';
    $tpl['LIGHT_COLOR'] = '#F68C23';
    $tpl['ADS_RESULSET_COLUMN_TITLE'] = '40%';

    // HEADER.
    $tpl['HEADER_LOGO_TOP'] = '10px';
    $tpl['HEADER_BASELINE_TOP'] = '55px';
    $tpl['HEADER_BASELINE_LEFT'] = '205px';
    $tpl['HEADER_BASELINE_COLOR'] = '#c4c9de';
    $tpl['HEADER_LANGUAGES_LIST_BG'] = '#334493';

    // FOOTER.
    $tpl['FOOTER_LIST_COLOR'] = '#6d7cbb';
    $tpl['FOOTER_LINK_LABEL_COLOR'] = '#a1abd3';
    $tpl['FOOTER_COPYRIGHT_LABEL_COLOR'] = '#717cb4';
    $tpl['FOOTER_TITLE_COLOR'] = '#7785bf';
    $tpl['FOOTER_AE_LOGO_LEFT'] = '4px';
    $tpl['FOOTER_DI_LOGO_LEFT'] = 'bottom';
    $tpl['FOOTER_NE_LOGO_LEFT'] = '-37px';
    $tpl['FOOTER_ME_LOGO_LEFT'] = '-76px';

    $tpl['FOOTER_COUNTRY_LIST_BG'] = '#334493';
    $tpl['FOOTER_COUNTRY_LIST_BORDER_COLOR'] = '#4356A6';

    // Couleur des titres du formulaire d'inscription à la newsletter.
    $tpl['SUBSCRIPTION_FORM_INPUT_BG'] = '#F1F5FC';

    // Couleur de l'admin news - di.
    $tpl['ADMIN_NEWS_BORDER_COLOR'] = '#8591c5';

    // Largeur d'un nouveau produit : affichage responsive.
    // DI -> 5.
    $tpl['RESPONSIVE_THUMBNAIL_RECENT_PRODUCT_WIDTH'] = '20%';
} else if (Application::getSiteId() == 'ne') {
    $tpl['BODY_COLOR'] = '#D6D6D6';
    $tpl['BG_COLOR'] = '#2C3E7E';
    $tpl['FG_COLOR'] = '#68C3EE';
    $tpl['LINK_COLOR'] = '#3344CC';
    $tpl['LINK_HOVER'] = '#2299FF';

    $tpl['STATS_COLOR'] = '#BBCCFF';

    // Styles ajoutés pour la nouvelle page des tarifs.
    $tpl['RATES_FONT_COLOR_LIGHT'] = '#4657A6';
    $tpl['RATES_FONT_COLOR_DARK'] = '#23346B';

    //Styles ajoutés pour la nouvelle charte.
    $tpl['NEW_BG_COLOR'] = '#2C3E7E';
    $tpl['NEW_COUNT_ITEMS_COLOR'] = '#18306C';
    $tpl['NEW_FOOTER_TITLE'] = '#68C3EE';
    $tpl['NEW_FOOTER_LIST'] = '#C7EAFB';
    $tpl['LINK_TITLE_COLOR'] = '#18306C';
    $tpl['FILTER_BG_COLOR'] = '#18306C';
    $tpl['NEWSLETTER_SUBSCRIBE'] = '#8D8583';
    $tpl['LIGHT_COLOR'] = '#68C3EE';
    $tpl['ADS_RESULSET_COLUMN_TITLE'] = '40%';

    // HEADER.
    $tpl['HEADER_LOGO_TOP'] = '18px';
    $tpl['HEADER_BASELINE_TOP'] = '57px';
    $tpl['HEADER_BASELINE_LEFT'] = '162px';
    $tpl['HEADER_BASELINE_COLOR'] = '#FFFFFF';
    $tpl['HEADER_LANGUAGES_LIST_BG'] = '#273770';

    // FOOTER.
    $tpl['FOOTER_LIST_COLOR'] = '#6674a2';
    $tpl['FOOTER_LINK_LABEL_COLOR'] = '#969fbf';
    $tpl['FOOTER_COPYRIGHT_LABEL_COLOR'] = '#6c78a5';
    $tpl['FOOTER_TITLE_COLOR'] = '#6774a2';
    $tpl['FOOTER_AE_LOGO_LEFT'] = '4px';
    $tpl['FOOTER_DI_LOGO_LEFT'] = '-37px';
    $tpl['FOOTER_ME_LOGO_LEFT'] = '-76px';
    $tpl['FOOTER_NE_LOGO_LEFT'] = 'bottom';

    $tpl['FOOTER_COUNTRY_LIST_BG'] = '#273770';
    $tpl['FOOTER_COUNTRY_LIST_BORDER_COLOR'] = '#364B99';

    // Couleur des titres du formulaire d'inscription à la newsletter.
    $tpl['SUBSCRIPTION_FORM_INPUT_BG'] = '#F4FCFF';

    // Couleur de l'admin news - ne.
    $tpl['ADMIN_NEWS_BORDER_COLOR'] = '#69789f';

    // Largeur d'un nouveau produit : affichage responsive.
    // NE -> 4.
    $tpl['RESPONSIVE_THUMBNAIL_RECENT_PRODUCT_WIDTH'] = '25%';
} else if (Application::getSiteId() == 'ag') {
    $tpl['BODY_COLOR'] = '#2b2b2b';
    $tpl['BG_COLOR'] = '#3a3a3a';
    $tpl['FG_COLOR'] = '#91d333';
    $tpl['LINK_COLOR'] = '#535458';
    $tpl['LINK_HOVER'] = '#A2A8AD';
    $tpl['STATS_COLOR'] = '#BABABA';
    // Styles ajoutés pour la nouvelle page des tarifs.
    $tpl['RATES_FONT_COLOR_LIGHT'] = '#4D4443';
    $tpl['RATES_FONT_COLOR_DARK'] = '#4D4443';

    //Styles ajoutés pour la nouvelle charte.
    $tpl['NEW_BG_COLOR'] = '#3a3a3a';
    $tpl['NEW_COUNT_ITEMS_COLOR'] = '#4E4443';
    $tpl['NEW_FOOTER_TITLE'] = '#BFB2B2';
    $tpl['NEW_FOOTER_LIST'] = '#897E7E';
    $tpl['LINK_TITLE_COLOR'] = '#91d333';
    $tpl['FILTER_BG_COLOR'] = '#91d333';
    $tpl['NEWSLETTER_SUBSCRIBE'] = '#8D8583';
    $tpl['LIGHT_COLOR'] = '#897E7E';
    $tpl['ADS_RESULSET_COLUMN_TITLE'] = '40%';

    // HEADER.
    $tpl['HEADER_LOGO_TOP'] = '15px';
    $tpl['HEADER_BASELINE_TOP'] = '58px';
    $tpl['HEADER_BASELINE_LEFT'] = '175px';
    $tpl['HEADER_BASELINE_COLOR'] = '#c4c1c1';
    $tpl['HEADER_LANGUAGES_LIST_BG'] = '#a29494';

    // FOOTER.
    $tpl['FOOTER_LIST_COLOR'] = '#827a78';
    $tpl['FOOTER_LINK_LABEL_COLOR'] = '#a7a1a0';
    $tpl['FOOTER_COPYRIGHT_LABEL_COLOR'] = '#7c7574';
    $tpl['FOOTER_TITLE_COLOR'] = '#807776';
    $tpl['FOOTER_AE_LOGO_LEFT'] = 'bottom';
    $tpl['FOOTER_DI_LOGO_LEFT'] = '4px';
    $tpl['FOOTER_ME_LOGO_LEFT'] = '-76px';
    $tpl['FOOTER_NE_LOGO_LEFT'] = '-37px';

    $tpl['FOOTER_COUNTRY_LIST_BG'] = '#a29494';
    $tpl['FOOTER_COUNTRY_LIST_BORDER_COLOR'] = '#4f4241';

    // Couleur des titres du formulaire d'inscription à la newsletter.
    $tpl['SUBSCRIPTION_FORM_INPUT_BG'] = '#F4F4F4';

    // Couleur de l'admin news - ae.
    $tpl['ADMIN_NEWS_BORDER_COLOR'] = '#998b8b';

    // Largeur d'un nouveau produit : affichage responsive.
    $tpl['RESPONSIVE_THUMBNAIL_RECENT_PRODUCT_WIDTH'] = '25%';
} else if (Application::getSiteId() == 'ar') {
    $tpl['BODY_COLOR'] = '#2B2B2B';
    $tpl['BG_COLOR'] = '#225989';
    $tpl['FG_COLOR'] = '#2EADD1';
    $tpl['LINK_COLOR'] = '#535458';
    $tpl['LINK_HOVER'] = '#A2A8AD';
    $tpl['STATS_COLOR'] = '#BABABA';
    // Styles ajoutés pour la nouvelle page des tarifs.
    $tpl['RATES_FONT_COLOR_LIGHT'] = '#4D4443';
    $tpl['RATES_FONT_COLOR_DARK'] = '#4D4443';

    //Styles ajoutés pour la nouvelle charte.
    $tpl['NEW_BG_COLOR'] = '#225989';
    $tpl['NEW_COUNT_ITEMS_COLOR'] = '#4E4443';
    $tpl['NEW_FOOTER_TITLE'] = '#BFB2B2';
    $tpl['NEW_FOOTER_LIST'] = '#897E7E';
    $tpl['LINK_TITLE_COLOR'] = '#4E4443';
    $tpl['FILTER_BG_COLOR'] = '#4E4443';
    $tpl['NEWSLETTER_SUBSCRIBE'] = '#8D8583';
    $tpl['LIGHT_COLOR'] = '#897E7E';
    $tpl['ADS_RESULSET_COLUMN_TITLE'] = '40%';

    // HEADER.
    $tpl['HEADER_LOGO_TOP'] = '15px';
    $tpl['HEADER_BASELINE_TOP'] = '58px';
    $tpl['HEADER_BASELINE_LEFT'] = '175px';
    $tpl['HEADER_BASELINE_COLOR'] = '#c4c1c1';
    $tpl['HEADER_LANGUAGES_LIST_BG'] = '#a29494';

    // FOOTER.
    $tpl['FOOTER_LIST_COLOR'] = '#827a78';
    $tpl['FOOTER_LINK_LABEL_COLOR'] = '#a7a1a0';
    $tpl['FOOTER_COPYRIGHT_LABEL_COLOR'] = '#7c7574';
    $tpl['FOOTER_TITLE_COLOR'] = '#807776';
    $tpl['FOOTER_AE_LOGO_LEFT'] = 'bottom';
    $tpl['FOOTER_DI_LOGO_LEFT'] = '4px';
    $tpl['FOOTER_ME_LOGO_LEFT'] = '-76px';
    $tpl['FOOTER_NE_LOGO_LEFT'] = '-37px';

    $tpl['FOOTER_COUNTRY_LIST_BG'] = '#a29494';
    $tpl['FOOTER_COUNTRY_LIST_BORDER_COLOR'] = '#4f4241';

    // Couleur des titres du formulaire d'inscription à la newsletter.
    $tpl['SUBSCRIPTION_FORM_INPUT_BG'] = '#F4F4F4';

    // Couleur de l'admin news - ae.
    $tpl['ADMIN_NEWS_BORDER_COLOR'] = '#998b8b';

    // Largeur d'un nouveau produit : affichage responsive.
    $tpl['RESPONSIVE_THUMBNAIL_RECENT_PRODUCT_WIDTH'] = '25%';
}

$tpl['SITE_ID'] = Application::getSiteId();
if (!array_key_exists('width', $_GET) || empty($_GET['width'])) {
    $width = 1024 - 198;
} else {
    $width = $width - 198;
}

$tpl['WIDTH'] = $width . 'px';
$tpl['IMG_URL'] = 'https://' . make_url_site(Application::getLanguage(), 'img') . '/images_' . Application::getSiteId() . '/';
$tpl['IMG_URL_VENG'] = 'https://' . make_url_site(Application::getLanguage(), 'img') . '/media/ps/images/' . Application::getSiteId() . '/';
$tpl['IMG_URL_VENG_COMMON'] = 'https://' . make_url_site(Application::getLanguage(),
                                                        'img') . '/media/ps/images/common/';
$tpl['IMG_URL_DOMAIN'] = 'https://' . make_url_site(Application::getLanguage(),
                                                   'img') . '/';
$tpl['STATIC_URL_DOMAIN'] = 'https://' . make_url_site(Application::getLanguage(),
                                                      'static') . '/';
$tpl['SITE_NAME'] = Application::getSiteId();

//MOT CLEF POUR AVOIR DES ENSEMBLES DE STYLES CONDITIONNELS.
// SITE_ID is ArchiExpo.
if (Application::getSiteId() == "ae") {
    $tpl['SITE_ID_IS_AE_START'] = "";
    $tpl['SITE_ID_IS_AE_END'] = "";
    $tpl['SITE_ID_ISNOT_AE_START'] = "/*";
    $tpl['SITE_ID_ISNOT_AE_END'] = "*/";
} else {
    $tpl['SITE_ID_IS_AE_START'] = "/*";
    $tpl['SITE_ID_IS_AE_END'] = "*/";
    $tpl['SITE_ID_ISNOT_AE_START'] = "";
    $tpl['SITE_ID_ISNOT_AE_END'] = "";
}

//STYLES PARTICULIERS.
if (!Application::isSetRequestParameter('__PDF__')) {
    $tpl['PRODMEAOVERFLOWVALUE'] = 'auto';
    $tpl['PRODMEAPHOTOBLOCKRULES'] = "padding-right:5px;\n    width:190px;";
    $tpl['SEPARATEURSPANBACKGROUNDIMG'] = 'url(https://' . make_url_site(Application::getLanguage(),
                                                                        'img') . '/images_' . Application::getSiteId() . '/2ai/barre-h-n.gif)';
    $tpl['FICHESOCIETEGLOBAL'] = "
                body {height:100%;}
                html {height:100%;}
        ";
    $tpl['PRODPOINTERDIAPODISPLAY'] = 'display:table-cell !important;' . "\n";
} else {
    $tpl['PRODMEAOVERFLOWVALUE'] = 'visible';
    $tpl['PRODMEAPHOTOBLOCKRULES'] = "width:160px;";
    $tpl['SEPARATEURSPANBACKGROUNDIMG'] = 'url(https://' . make_url_site(Application::getLanguage(),
                                                                        "img") . '/images_' . Application::getSiteId() . '/2ai/barre-h-p.gif)';
    $tpl['FICHESOCIETEGLOBAL'] = "";
    $tpl['PRODPOINTERDIAPODISPLAY'] = '';
}
if (Application::getSiteId() == "di") {
    $tpl['FGCLAIR'] = "#E2E2E2";
    $tpl['BGCLAIR'] = "#E2E2E2";
    $tpl['FGCLAIR_FICHESOC'] = "#FFBB59";
    $tpl['BGCLAIR_FICHESOC'] = "#4356A6";
} elseif (Application::getSiteId() == "ae") {
    $tpl['FGCLAIR'] = "#E2E2E2";
    $tpl['BGCLAIR'] = "#E2E2E2";
    $tpl['FGCLAIR_FICHESOC'] = "#988B8B";
    $tpl['BGCLAIR_FICHESOC'] = "#4f4241";
} elseif (Application::getSiteId() == "me") {
    $tpl['FGCLAIR'] = "#E200E2";
    $tpl['BGCLAIR'] = "#E200E2";
    $tpl['FGCLAIR_FICHESOC'] = "#5C838A";
    $tpl['BGCLAIR_FICHESOC'] = "#41a1ae";
} elseif (Application::getSiteId() == "ne") {
    $tpl['FGCLAIR'] = "#E2E2E2";
    $tpl['BGCLAIR'] = "#E2E2E2";
    $tpl['FGCLAIR_FICHESOC'] = "#68C3EE";
    $tpl['BGCLAIR_FICHESOC'] = "#18306C";
}
?>
