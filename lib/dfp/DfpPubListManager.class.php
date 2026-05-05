<?php
/**
 * Construit et gère les données à afficher pour le moteur de pub
 *
 * @author nsurian
 * @deprecated since version 5.0.0 (nettoyage front php) => classe à supprimer après de l'inversion des rewrite rules sur le portal-front
 */
class DfpPubListManager
{
    /**
     * Définit le nom du paramètre CategoryId à passer.
     * @desc ce nom est mis en constante pour limiter la maintenance dans le code
     *
     * @var string
     */
    const CATEGORY_ID_PARAM = 'CategoryId';

    /**
     * Définit le nom du paramètre CompanyId à passer.
     * @desc ce nom est mis en constante pour limiter la maintenance dans le code
     *
     * @var string
     */
    const COMPANY_ID_PARAM = 'CompanyId';

    /**
     * Définit le nom du paramètre KwrefId à passer.
     * @desc ce nom est mis en constante pour limiter la maintenance dans le code
     *
     * @var string
     */
    const KWREF_ID_PARAM = 'KwrefId';

    /**
     * Définit le nom du paramètre "domainId" à passer
     * @desc permet de choisir la bonne pub "promo"
     *
     * @var string
     */
    const DOMAIN_ID_PARAM = 'domainId';

    /**
     * Définit le nombre de blocs de pub à affiché selon les pages.
     *
     * @var array
     */
    private static $_pubBlocs = array('homepage' => 5, 'category' => 3, 'resultsTab' => 3, 'stand' => 3);

    /**
     * Définit la clé réseau DFP en fonction du site.
     *
     * @var array
     */
    private $_arrNetworkKey = array('ae' => 6501634, 'di' => 5676292, 'me' => 21538734, 'ne' => 14926941, 'ag' => 14926941, 'ar' => 14926941 /* TODONP */);

    /**
     * Définit la catégorie de tracking Google Analytics par clé d'url.
     *
     * @var array
     */
    private static $_trackingGACategoryByKey = array(
                                                    'recherche_cat' => 'TR Produits',
                                                    'rechercheFiltre' => 'TR Produits',
                                                    'recherche' => 'TR Produits',
                                                    'rechercheFiltre_kwref' => 'TR Produits',
                                                    'recherche_kwref' => 'TR Produits',
                                                    'recherche_kwrefsoc' => 'TR Produits',
                                                    'standListOtherExhibition' => 'Exhibition',
                                                    'standListOtherProduct' => 'Produit'
                                                    );

    /**
     * Définit le nb de blocs à afficher
     *
     * @var integer
     */
    private $_nbBlocs;

    /**
     * Définit le préfixe des blocs
     *
     * @var string
     */
    private $_prefixeBlocs;

    /**
     * Définit le nom de tous les blocs de pub à afficher.
     *
     * @var array
     */
    private $_pubBlocsName = array();

    /**
     * Définit les paramètres à ajouter en JS
     *
     * @var array
     */
    private $_params;

    public function __construct() {
        // on récupère les infos de la page courante
        $trueContext = Application::getCurrentUrlTool()->getKey();
        $urlArgs     = Application::getCurrentUrlTool()->getArgs();

        // on initialise le tableau des paramètres à écrire en JS
        $params = array();

        // on initialise le nb de block à afficher et le préfixe des blocs par défaut
        $nbBlocs       = self::getPubBlocs('homepage');
        $siteId        = ucfirst(Application::getSiteId());
        $blocksPrefixe = $siteId . '_Bloc_Homepage';
        $homepageBlock = true;

        // on ajoute le param domainId
        $domainId = Application::getDomainByLanguage(true);
        $params[self::DOMAIN_ID_PARAM] = $domainId;

        // on enregistre les données des pubs à afficher
        $this->_nbBlocs      = $nbBlocs;
        $this->_prefixeBlocs = $blocksPrefixe;
        $this->_params       = $params;

        // on construit la collection de nom des blocs de pub
        $this->_buildPubBlocsName();
    }

    /**
     * Renvoie le nb de blocs à afficher
     *
     * @return integer
     */
    public function getNbBlocs()
    {
        return $this->_nbBlocs;
    }

    /**
     * Renvoie le prefixe du nom des blocs
     *
     * @return string
     */
    public function getPrefixesBlocs()
    {
        return $this->_prefixeBlocs;
    }

    /**
     * Renvoie le tableau de paramètres à ajouter en JS
     *
     * @return array
     */
    public function getParams()
    {
        return $this->_params;
    }

    /**
     * Définit un paramètre du tableau
     * @desc écrase le paramètre portant le même nom s'il existe
     *
     * @param string $name
     * @param mixed  $value
     */
    public function setParam($name, $value)
    {
        $this->_params[$name] = $value;
    }

    /**
     * Renvoie le nombre de blocs à afficher pour la clé.
     *
     * @param string $key
     * @return int
     */
    protected static function getPubBlocs($key)
    {
        return isset(self::$_pubBlocs[$key]) ? self::$_pubBlocs[$key] : 0;
    }

    /**
     * Renvoie la clé de réseau DFP en fonction du site.
     *
     * @param string $siteName Sitename courant.
     *
     * @return integer
     *
     * @throws Exception Levée d'exception si le sitename passé en paramètre ne dispose pas d'une clé réseau DFP.
     */
    public function getNetworkKey($siteName)
    {
        if (TRUE === array_key_exists($siteName, $this->_arrNetworkKey)){
            return $this->_arrNetworkKey[$siteName];
        }else{
            throw new Exception('Ce site n\'a pas de clé réseau DFP définie.');
        }

    }

    /**
     * Construit la collection des noms de bloc de pub à afficher.
     *
     * @return void
     */
    private function _buildPubBlocsName()
    {
        for($i = 0; $i < $this->getNbBlocs(); $i++) {
            if(0 >= $i) {
                if(preg_match('/Bloc_Stand/', $this->getPrefixesBlocs()) && 1 == $this->getNbBlocs() ){
                    $key = '';
                } else {
                    $key = '_' . $i;
                }
            } else {
                $key = '_' . $i;
            }
            $this->_pubBlocsName[] = $this->getPrefixesBlocs() . $key;
        }
    }

    /**
     * Retourne la collection des noms de bloc à afficher.
     *
     * @return array
     */
    public function getPubBlocsName()
    {
        return $this->_pubBlocsName;
    }

    /**
     * Renvoie la catégorie de tracking Google Analytics si elle existe sinon NULL.
     *
     * @param string $key clé de l'url courante.
     *
     * @return String
     */
    public function getTrackingGACategory($key){
        if( TRUE === array_key_exists($key, self::$_trackingGACategoryByKey)){
            return self::$_trackingGACategoryByKey[$key];
        } else {
            return NULL;
        }
    }

    /**
     * Retourne TRUE si la société possède des pubs en ligne.
     *
     * @param integer $companyId
     *
     * @return boolean
     */
    private function _isAdOnlineForCompany($companyId)
    {
        // on vérifie que la société possede un pack, sinon récupérer ses kwref et afficher 3 blocs
        $sql = 'SELECT COUNT(*) AS total FROM `common`.`AdsOrder` AS ao
                INNER JOIN `common`.`AdsCompany` AS ac ON ac.id = ao.adsCompanyId
                WHERE ac.veCompanyId = ' . $companyId . '
                  AND ao.dfpStatus = "Online"
                  AND ao.startDateTime <= NOW()
                  AND ao.endDateTime >= NOW();';

        $result = mysql_load_balanced_query($sql);
        $data   = mysql_fetch_row($result);

        // s'il n'y a pas de pack associés au client on cherche son kwref le plus proche
        return $data[0] > 0;
    }
}
?>
