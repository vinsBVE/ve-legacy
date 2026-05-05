<?php
/**
 *
 */
class ComparaisonParam{
    /**
     * Retourne une référence sur l'objet global.
     * return &GlobalVar
     */
    public static function &objGlobal(){
        global $__GLOB__;
        return $__GLOB__;
    }
    /**
     * Permet accéder à la valeur d'un paramètre.
     * Accès par une méthode interne portant le nom du param.
     * @param string $param nom du paramètre et de la méthode dont on veut la valeur
     * return mixed la valeur du param demandé
     */
	public static function get($param){
        $og = &ComparaisonParam::objGlobal();
        include("/home/dirind/www/".$og->SITE_NAME()."/private/statutcom.inc.php");
        if(!is_array($og->GetVar('StatutCom2Txt'))){
            $og->AddNewVar('StatutCom2Txt',$StatutCom2Txt);
        }
        if(!is_array($og->GetVar('tab_translate_statut'))){
            $og->AddNewVar('tab_translate_statut', $tab_translate_statut);
        }
        if(!is_array($og->GetVar('tab_colstatut'))){
            $og->AddNewVar('tab_colstatut', Permissions::getColorArray());
        }
        switch($param){
            case 'StatutCom2Txt':
                return $og->GetVar('StatutCom2Txt');
            case 'tab_translate_statut':
                return $og->GetVar('tab_translate_statut');
            case 'tab_colstatut':
                return $og->GetVar('tab_colstatut');
            default:
                if (in_array(mb_strtolower($param, PROJECT_CHARSET), get_class_methods('ComparaisonParam'))){
                    return ComparaisonParam::$param();
                }
                else {
                    trigger_error('Echec ComparaisonParam::get('.$param.')',E_USER_NOTICE);
                    return false;
                }
        }
    }
    /**
     *
     */
    public static function w2ai(){
        global $basew2ai;
        return $basew2ai;
    }
    /**
     *
     */
    public static function Modif(){
        return 'Modification';
    }

    /**
     * Retourne l'url de base
     * return string
     */
    public static function URL_BASE(){
        return 'https://'.make_url_site(ComparaisonParam::langue_choisie());
    }
    /**
     * Retourne le path "image"
     * return string
     */
	public static function IMG_PATH(){
        $og = ComparaisonParam::objGlobal();
        return "/home/dirind/www/".$og->SITE_NAME()."/images_".$og->SITE_ID();
    }
    /**
     * Retourne l'url "image"
     * return string
     */
    public static function IMG_URL_BASE(){
        $og = ComparaisonParam::objGlobal();
        return 'https://'.make_url_site(ComparaisonParam::langue_choisie(),'img').'/images_'.$og->SITE_ID();
    }
    /**
     * Retourne l'url "image"
     * return string
     */
    public static function getUrlImg(){
        $og = ComparaisonParam::objGlobal();
        return 'https://'.make_url_site(ComparaisonParam::langue_choisie(),'img');
    }
    /**
     *
     */
    public static function getUrlTimeImg(){
        return '?r='.time();
    }
    /**
     * Retourne le path de l'image verte.
     * return string
     */
    public static function IMG_VERT(){
        $og = ComparaisonParam::objGlobal();
        return "https://".make_url_site(ComparaisonParam::langue_choisie(),"img")."/images_".$og->SITE_ID()."/2ai/checkgreen.gif";
    }
    /**
     * Retourne le path de l'image rouge
     * return string
     */
    public static function IMG_ROUGE(){
        $og = ComparaisonParam::objGlobal();
        return "https://".make_url_site(ComparaisonParam::langue_choisie(),"img")."/images_".$og->SITE_ID()."/2ai/checkred.gif";
    }
    /**
     * Retourne le code couleur.
     * return string
     */
    public static function COUL_NV(){
        return "#c0c0c0";
    }
    /**
     * Retourne la valeur de la variable "$l".
     * return string
     */
    public static function langue_choisie(){
        $og = ComparaisonParam::objGlobal();
        return $og->GetVar("l");
    }
    /**
     * Retourne le tableau de l'odre des langues
     * return array
     */
    public static function ordre_langues($withExtendedLanguages = FALSE){
        $arrExtendedLanguage = array();
        if (TRUE === $withExtendedLanguages) {
            foreach (LanguageEnum::getExtendedLanguages() as $extendedLanguage) {
                $arrExtendedLanguage[] = ucfirst($extendedLanguage);
            }
        }

        return array_merge(array('Fr','En','De','Es','It'), $arrExtendedLanguage);
    }
    /**
     * Retourne le tableau de correspondance langue / couleur
     * return array
     */
    public static function tab_color_langue(){
        return array("Fr"=>"#0000FF","En"=>"#FF0000","De"=>"","Es"=>"#FF9900","It"=>"#008080");
    }
}
?>
