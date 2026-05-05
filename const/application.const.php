<?php
require('define.const.php');
class ApplicationConst{

    /**
     * Nom du BusinessType de la stratégie produit.
     *
     * @var string
     */
    const BUSINESS_TYPE_NAME_PRODUCT = 'product';

    const PICTURES_AD_COUNT = 5;

	/**
	 * Largeur et Hauteur Max de la surface l'affichage d'une image dans l'interface 'Recadrer'
	 */
	const SCREEN_MAX_WIDTH  = 640;
	const SCREEN_MAX_HEIGHT = 480;
	/**
	 * Taille minimum des images pour l'inface client et interne.
	 */
    const IMAGE_MIN_SIZE_FOR_INTERNAL = 175;
    const IMAGE_MIN_SIZE_FOR_CLIENT   = 300;

	/**
	 * Taille minimum d'une image pour être considérée comme correcte.
	 */
    const IMAGE_MIN_SIZE = 500;

    /**
     * Constante qui définit le nb maximum d'autres éléments à afficher dans la fiche produit du stand (News, Catalogues, Salon).
     *
     * @var integer
     */
    const PRODUCT_STAND_MAX_OTHER_ELEMENTS = 3;

    /**
     * Constante qui définit le nb maximum de thumbnail de la visionneuse.
     *
     * @var integer
     */
    const PRODUCT_STAND_MAX_THUMBNAIL = 7;

    /**
     * Définit le nombre de sous-cat requis par colonnes dans la liste des sous-cat du carroussel du stand.
     *
     * @var integer
     */
    const PRODUCT_STAND_NB_SUB_CAT_REQUIRED_PER_COLS = 15;

    /**
     * Définit la taille des colonnes de la liste des sous-cat.
     *
     * @var integer
     */
    const PRODUCT_STAND_SUB_CAT_LIST_COL_WIDTH = 315;

    /**
     * Définit la limite de la requête de chargement progressif des produits.
     *
     * @var integer
     */
    const PRODUCT_STAND_SQL_PRODUCTS_LIMIT = 1;

    /**
     * Définit la limite par défaut pour la requête de chargement des produits.
     *
     * @var integer
     */
    const PRODUCT_STAND_SQL_DEFAULT_LIMIT = 10;

    /**
     * Définit le nombre maximum de colonnes de la liste des sous-cat du carroussel du stand.
     *
     * @var integer
     */
    const PRODUCT_STAND_MAX_SUB_CAT_COLS = 3;

    /**
     * Identifiant des pays France et Mondial.
     *
     * @var string
     */
    const FRANCE_COUNTRY_ID = '76';
    const MONDIAL_COUNTRY_ID = '8318';

    /**
     * Maximum de news pushées par newsletter.
     *
     * @var integer
     */
    const NEWS_PUSHED_MAX = 8;

	public static $LangArray = array('En', 'De', 'Fr', 'Es', 'It');
	public static $imgFileExt = array('jpg', 'gif', 'png', 'jpeg', 'bmp', 'tiff', 'tif');
	public static $domainByLanguage = array('Fr' => 'fr', 'En' => 'com', 'De' => 'de', 'Es' => 'es', 'It' => 'it');
	public static $languageByExtension = array('com' => 'En', 'fr' => 'Fr', 'de' => 'De', 'es' => 'Es', 'it' => 'It');
	public static $localisationByExtension = array('com' => 'US', 'fr' => 'FR', 'de' => 'DE', 'es' => 'ES', 'it' => 'IT');
	public static $logPath = '/home/dirind/www/logs';
	public static $tmpPath = '/tmp';
	public static $letter = array('A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z');
	public static $newsMaxNb = 99;
	public static $doRequestLogs = false;
	public static $productImagesFormat = array('p' => 'jpg', 'pp' => 'gif', 'm' => 'jpg', 'm2' => 'jpg', 'g' => 'jpg');
	public static $logoImagesFormat = array('p' => 'gif', 'pp' => 'gif', 'g' => 'gif');
	public static $videoFormat = array('flv' => 'flv', 'mp4' => 'mp4');
	public static $arraySpecialCharactersToLower = array (
		'à','á','â','ã','ä','å','æ','ç',
        'è','é','ê','ë','ì','í','î','ï',
        'ð','ñ','ò','ó','ô','õ','ö','÷'
        ,'ø','ù','ü','ú','þ','ÿ'
    );
    public static $arraySpecialCharactersToUpper = array (
    	'À','Á','Â','Ã','Ä','Å','Æ','Ç',
        'È','É','Ê','Ë','Ì','Í','Î','Ï',
        'Ð','Ñ','Ò','Ó','Ô','Õ','Ö','×'
        ,'Ø','Ù','Ü','Ú','Þ','ß'
    );

    public static $jsTimestampBackOfficeFile  = '/static/js/js-legacy-bo-timestamp.txt';
    public static $cssTimestampBackOfficeFile = '/static/css/css-legacy-bo-timestamp.txt';

	public static $characterXSSToEscape = array(
        "<" => "\<",
        ">" => "\>",
        "/" => "\/"
    );
    public static $paramToXSSSecure = array(
        "s",
        "w",
        "l"
    );

    /**
	 * Get it by ApplicationConst::getTestCompaniesId()
	 * array(
	 *     'ae' => array(1, 2, 49441),
	 *     'di' => array(1, 2, 3, 36706),
	 *     'ne' => array(1, 2, 3, 25881));
	 * @var array
	 */
	protected static $allTestCompaniesId = array();
	protected static $mainTestCompaniesId = array();


	/**
	 * Returns an array with all companies test id or just the main test company id.
	 * @param bool $all If returns array or just on id
	 * @param string $siteId The portail id
	 * @return array|int
	 */
	public static function getTestCompaniesId($all = true, $siteId = null) {
		if(count(self::$allTestCompaniesId) == 0) {
			include(Application::getPathBeginning().'/const/testCompany.const.php');
			self::$allTestCompaniesId = $allTestCompanyIdBySite;
			self::$mainTestCompaniesId = $mainTestCompanyIdBySite;
		}
		if(is_null($siteId)) {
			$siteId = Application::getSiteId();
		}
		if($all === true) {
			return self::$allTestCompaniesId[$siteId];
		}
		else {
			return self::$mainTestCompaniesId[$siteId];
		}
	}

	protected static $categoryVisibilityCoefficients = array('product' => 1, 'news' => 2, 'ads' => 4);

	/**
	 * @param string $type
	 * @return int
	 */
	public static function getCategoryVisibilityCoefficient($type){
		$categoryVisibilityCoefficient = 0;
		if(isset(self::$categoryVisibilityCoefficients[$type])){
			$categoryVisibilityCoefficient = self::$categoryVisibilityCoefficients[$type];
		}
		return $categoryVisibilityCoefficient;
	}
}
?>
