<?php
require_once('traitement_global/Application.class.php');
include_once(Application::getPathBeginning().'/private/GestionLog.class.php');
include_once(Application::getPathBeginning().'/restricted/lib/LibCookies.class.php');

if(!defined('cookies_fun_php')){
    define('cookies_fun_php', 1);
	/**
	 * @param string $l [optional]
	 * @param string $type_prefixe [optional]
	 * @return string
	 */

    function make_url_site($l = '', $type_prefixe = 'www'){
        $l = ucfirst(mb_strtolower($l, PROJECT_CHARSET));
        $type_prefixe = mb_strtolower($type_prefixe, PROJECT_CHARSET);
        $url = '';

        if(Application::isSetServerVariable('HTTP_HOST')){
            if(preg_match('/((di|ae|ne|me|ag|ar)([0-9]+)\.)/', Application::getServerValue('HTTP_HOST'), $tok)){
                $type_prefixe = 'dix';
                $diX = $tok[1];
            }
        }

        if($type_prefixe == ''){

            $url = Application::getSiteName() . '.' . make_fin_url($l);
        } else {
            $type_prefixe = mb_strtolower($type_prefixe, PROJECT_CHARSET);
            switch ($type_prefixe) {
                case 'add':
                case 'classified':
                    $url .= 'www.' . make_fin_url($l);
                    break;
                case 'dix':
                    $url = $diX . make_fin_url($l);
                    break;
                case 'prodvideo':
                	$url .= 'www.' . make_fin_url($l) . '/video/index.html';
                	break;
                case 've_ng':
                	$url .= 'backoffice.' . make_fin_url($l);
                	break;
                case 've_ng_light':
                	$url .= 'backoffice-light.' . make_fin_url($l);
                	break;
                case 'secure': // Interface statco client.
                	$url .= 'secure.' . make_fin_url('En');
                	break;
                case 'trends': // Site trends ("Hub").
                	$url .= 'trends.' . make_fin_url($l);
                	break;
                case 'emag': // Site emag.
                	$url .= 'emag.' . make_fin_url('En');
                	break;
                default:
                    $url .= $type_prefixe . '.' . make_fin_url($l);
                    break;
            }
        }

        return $url;
    }
    /**
     * Construit la fin d'une url pour un portail en fonction de l'identifiant du site et de la langue.
     * Se base sur les valeurs des variables globales $SITE_ID et $l par défaut
     * @param string $l Langue
     * @param string $idSite Identifiant du site
     * @return string La fin du domaine à mettre dans l'url (i.e. directindustry.com archiexpo.de....)
     */
    function make_fin_url($l = '', $idSite = ''){
    /* @var $hostsService HostsService */
        $hostsService = Application::getIocComponent("HostsService");

        if($l === "") {
            // Anglais par défaut, pour coller au fonctionnel précédent.
            $l = "en";
        } else {
            $l = strtolower($l);
        }

        if($idSite === "") {
            // Si le siteName n'est pas fourni, on va le chercher dans le contexte courant, pour coller au fonctionnel précédent.
            $siteBean = Application::getContextBean()->getSiteBean();
            $idSite = $siteBean->getName();
        }

        $hostBean = $hostsService->getBestHostBeanByLangSite($l, $idSite);
        return $hostBean->getDomain() . "." . $hostBean->getTld();
    }

    /**
	 * Retourne le site_label correspondant à un portail
	 * @param string $idSite : id du portail voulu (di, ne ou ae)
	 * @return string
	 */
    function makeSiteLabel($idSite){
    	$siteLabel = NULL;
        switch($idSite) {
            case 'di' : $siteLabel = 'DirectIndustry'; break;
            case 'ne' : $siteLabel = 'NauticExpo'; break;
            case 'me' : $siteLabel = 'MedicalExpo'; break;
            case 'ae' : $siteLabel = 'ArchiExpo'; break;
            case 'ag' : $siteLabel = 'AgriExpo'; break;
            case 'ar' : $siteLabel = 'AeroExpo'; break;
        }
        return $siteLabel;
    }
}
?>
