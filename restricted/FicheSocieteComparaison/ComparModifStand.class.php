<?php
require_once VE_COMMONS_CONFIG_PATH . "enums/UserTypeEnum.class.php";
require_once VE_COMMONS_CONFIG_PATH . 'enums/ContentNumberTypeEnum.class.php';
require_once Application::getPathBeginning() . '/restricted/FicheSocieteComparaison/ModifSocieteStand.class.php';
require_once Application::getPathBeginning() . '/restricted/FicheSocieteComparaison/ModifProduitStand.class.php';
require_once Application::getPathBeginning() . '/restricted/FicheSocieteComparaison/ListeModifStand.class.php';
require_once Application::getPathBeginning() . '/restricted/FicheSocieteComparaison/Societe.class.php';
require_once Application::getPathBeginning() . '/restricted/FicheSocieteComparaison/Produit.class.php';
require_once Application::getPathBeginning() . '/restricted/FicheSocieteComparaison/ComparaisonParam.class.php';
require_once Application::getPathBeginning() . '/lib/FineDiff/FineDiff.php';
require_once Application::getPathBeginning() . '/restricted/FSProperty.php';
require_once Application::getPathBeginning() . '/restricted/FicheSociete_Utils.func.php';
require_once Application::getPathBeginning() . '/restricted/AbstractFicheSociete.class.php';
require_once Application::getPathBeginning() . '/restricted/FicheSociete.const.php';
require_once Application::getPathBeginning() . '/restricted/DivMobile.class.php';
require_once Application::getPathBeginning() . '/restricted/DivClicDroit.class.php';
require_once Application::getPathBeginning() . '/scripts/cookies.fun.php';
require_once Application::getPathBeginning() . '/restricted/OutilsDeModification.class.php';
include_once Application::getPathBeginning() . '/restricted/string.inc.php';
include_once Application::getPathBeginning() . '/restricted/lecteurVideo.class.php';
include_once Application::getPathBeginning() . '/restricted/Items/Announcer/ItemAnnouncer.class.php';
include_once Application::getPathBeginning() . '/restricted/Items/Product/ItemProductCollection.class.php';
include_once Application::getPathBeginning() . '/const/input.const.php';
include_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassProduct.class.php';
include_once Application::getPathBeginning() . '/restricted/lib/LibLanguage.class.php';
require_once Application::getPathBeginning() . '/lib/Manager/SSOWebServiceManager.class.php';

/**
 * @addtotheme FicheSocieteComparaison
 * Classe chargée d'afficher l'interface de comparaison des modifications d'un stand.
 * Toutes les modifications effectuées sur un stand et nécessitant une confirmation sont listées ici.
 * On y présente sur deux colonnes, l'élément dans sont état actuel en ligne et l'élement modifié.
 * On peut valider / invalider les modifications en cliquant sur les carrés rouge / vert.
 * Le fonctionnement de cette page est basée sur la présence d'entrée dans les tables ModifProduitStand et ModifSocieteStand.
 * Quand une modification est devalidée et que l'on valide la page elle est supprimmé de la table ModifxxxStand.
 * L'écriture dans les tables Produit et Societe ne se fait que lors de l'enregistrement définitif depuis le fiche société.
 * Une fois l'enregistrement definitif effectué il n'y a plus d'entrée dans les tables ModifxxxxStand.
 *
 * @reftheme FicheSociete
 * @sa FicheSociete_ValideFSCache.php
 */
class ComparModifStand
{

    /**
     * Identifiant de la société à traiter
     * @var integer
     */
    var $s;

    /**
     * Password fournit pour accéder à l'interface.
     * @var string
     */
    var $w;

    /**
     * Type de droit demandé pour accéder à l'interface.
     * @var string
     */
    var $droit;

    /**
     * Info sur la société traitée.
     * @var object
     */
    var $societe = null;

    /**
     * Info sur l'annonceur
     * @var array
     */
    var $annonceur = false;

    /**
     * Liste des produits de la société
     * @var object array
     */
    var $listeProduit = null;

    /**
     * Modification sur la société càd le contenu de la table ModifProduitStand
     * @var object
     */
    var $modifSociete = null;

    /**
     * Liste des nouveaux produits et produits modifiés
     * @var object array
     */
    var $listeModifProduit = null;

    /**
     * Nombre de produits après la modification
     * @var integer
     */
    var $nbProdApresModif = 0;
    var $nbProdOnlineApresModif = 0;

    /**
     * Nombre de produits avant la modification
     * @var integer
     */
    var $nbProdAvantModif = 0;
    var $nbProdOnlineAvantModif = 0;

    /**
     * tableau des champs à comparer pour la société
     * @var array
     */
    var $arSocCompField = array(
        "Nom",
        "Groupe",
        "Web",
        "WebTag",
        "LienCAD",
        "RemarqueSociete"
    );

    /**
     * Tableau utilisé pour écrire le formulaire.
     * Interactions js dans la page valider/invalider
     * @var array
     */
    var $valide = array();

    /**
     * Tableau utilisé pour écrire le formulaire.
     * Interactions js dans la page valider/invalider
     * @var array
     */
    var $invalide = array();

    /**
     * Tableau utilisé pour écrire le formulaire.
     * deprecated ?
     * @var array
     */
    var $bloque = array();

    /**
     * Path de l'export des données société et produits archivées.
     * @var string
     */
    var $phpArchiveFile;

    /**
     * Path de l'archive Html de la page de comparaison.
     * @var string
     */
    var $archiveFile;

    /**
     *
     * @var bool
     */
    var $has_doublon = false;

    /**
     * Tableau des ids des produits en doublon
     * @var array
     */
    var $arDoublon = array();

    /**
     * Le lecteur vidéo
     * @var lecteurVideo
     */
    var $lecteurVideo;

    /**
     * Lien vers les images de bases
     * @var urlBaseImg
     */
    var $urlBaseImg = false;

    /**
     * Définit si on charge ou non le HTML.
     * @var renderHtml
     */
    var $renderHtml = TRUE;

    /**
     * Définit l'objet d'outils de modification.
     * @var OutilsDeModification
     */
    var $tools = NULL;

    var $arrDefaultParameters = NULL;

    /**
     * Gestionnaire des libellé i18n.
     *
     * @var LabelManager
     */
    private $_labelManager;

    /**
     * Service de gestion des scenario.
     *
     * @var ScenarioService
     */
    private $_scenarioService;

    /**
     * Paramètre 'profile' à passer à la popup de changement de scenario.
     *
     * @var string
     */
    private $_encryptedScenarioPopupProfile;

    /**
     * Service de gestion des doublons.
     *
     * @var DuplicateProductService
     */
    private $_duplicateProductService;

    /**
     * Liste des objets "BClassProduct" mis en cache.
     *
     * @var TypedMap (BClassProduct)
     */
    private $_cachedBClassProductMap;

    /**
     * Liste des objets "ScenarioFullBean" mis en cache.
     *
     * @var TypedMap (ScenarioFullBean)
     */
    private $_cachedScenarioFullBeanMap;

    /**
     * Liste des objets "ScenarioFeatureMap" mis en cache.
     *
     * @var TypedMap (ScenarioFeatureMap)
     */
    private $_cachedScenarioFeatureMap;

    /**
     * Liste des specs mise en cache.
     *
     * @var TypedMap (Map)
     */
    private $_cachedScenarioSpecificationMap;

    /**
     * Liste des référence produit mis en cache.
     *
     * @var TypedMap (Map)
     */
    private $_cachedProductReferenceMap;

    /**
     * Helper de texte.
     *
     * @var TextCleaningHelper
     */
    private $_textCleaningHelper;

    /**
     * Service des signatureVe.
     *
     * @var SignatureVeService
     */
    private $_signatureVeService;

    /**
     * ID de l'utilisateur VE.
     *
     * @var string
     */
    private $_veUser;

    /**
     * Service de gestion des propositions de déf client.
     *
     * @var ProductSuggestionService
     */
    private $_productSuggestionService;

    /**
     * Liste cachées des propositions de def client.
     *
     * @var TypedArrayList <ProductSuggestionBean>
     */
    private $_cachedProductSuggestionBeanListMap;

    /**
     * Service de gestion des référence lié aux produits.
     *
     * @var ReferenceAssociationService
     */
    private $_referenceAssociationService;

    /**
     * Definit s'il sont des modifications clients.
     *
     * @var boolean
     */
    private $_isClientModification;

    /**
     * Constructeur de la classe
     * Initialise les propriétés.
     * @param integer $s     id de la societe
     * @param string  $w     password
     * @param string  $droit
     */
    public function __construct($s, $w = NULL, $droit = NULL, $renderHtml = TRUE)
    {
        $og = &ComparaisonParam::objGlobal();
        $this->s = $s;
        $this->w = $w;
        $this->droit = $droit;
        $this->phpArchiveFile = "/home/dirind/www/logs/" . $og->SITE_ID() . "/archives_validation/etat_" . $s . "_" . date("Ymd-His") . ".php";
        $this->archiveFile = "/home/dirind/www/logs/FicheSocieteComparaison/archives/fiche_" . $og->SITE_ID() . "_" . $s . ".html";
        $this->tools = new OutilsDeModification();
        $this->lecteurVideo = new lecteurVideo('lecteurVideoFicComp');
        $this->lecteurVideo->nouvelleVideoAuthorise = TRUE;
        $this->lecteurVideo->menuAjouter = TRUE;
        $this->lecteurVideo->menuSupprimer = TRUE;
        $this->urlBaseImg = ComparaisonParam::IMG_URL_BASE() . '/2ai';
        $this->renderHtml = $renderHtml;
        $this->_labelManager = Application::getLabelManager();
        $this->_scenarioService = Application::getIocComponent('ScenarioService');
        $this->_signatureVeService = Application::getIocComponent('SignatureVeService');
        $this->_veUser = Application::getCookieValue('VE_USER');
        $this-> _isClientModification = FALSE;
        // Récupération du service de gestion des proposition de def.
        $this->_productSuggestionService = Application::getIocComponent('ProductSuggestionService');

        $this->initAnnonceur();

        #DefParam Construction de l'url de la popup de changement de scénario.
        $arrScenarioPopupProfile = array(
            'profil' => 'ON',
            'firstModifUser' => $this->_veUser,
            'now' => time() * 1000
        );

        $strScenarioPopupProfile = json_encode($arrScenarioPopupProfile);
        $ssoWebServiceManager = new SSOWebServiceManager();
        $this->_encryptedScenarioPopupProfile = $ssoWebServiceManager->encrypt($strScenarioPopupProfile);

        $this->_duplicateProductService = Application::getIocComponent('DuplicateProductService');
        $this->_textCleaningHelper = Application::getIocComponent('TextCleaningHelper');

        // Initialisation des listes de cache.
        $this->_cachedBClassProductMap = new TypedMap('BClassProduct');
        $this->_cachedProductReferenceMap = new Map();
        $this->_cachedScenarioFullBeanMap = new TypedMap('ScenarioFullBean');
        $this->_cachedScenarioFeatureMap = new Map();
        $this->_cachedScenarioSpecificationMap = new TypedMap('Map');
        $this->_cachedProductSuggestionBeanListMap = new TypedMap('TypedArrayList');

        $this->_referenceAssociationService = Application::getIocComponent('ReferenceAssociationService');
    }

    /**
     * Destructeur de la classe
     */
    public function __destruct()
    {
        unset($this->s);
        unset($this->w);
        unset($this->droit);
        unset($this->phpArchiveFile);
        unset($this->archiveFile);
        unset($this->tools);
        unset($this->lecteurVideo);
        unset($this->societe);
        unset($this->annonceur);
        unset($this->listeProduit);
        unset($this->modifSociete);
        unset($this->listeModifProduit);
        unset($this->nbProdApresModif);
        unset($this->nbProdOnlineApresModif);
        unset($this->nbProdAvantModif);
        unset($this->nbProdOnlineAvantModif);
        unset($this->arSocCompField);
        unset($this->valide);
        unset($this->invalide);
        unset($this->bloque);
        unset($this->archiveFile);
        unset($this->has_doublon);
        unset($this->arDoublon);
    }

	/**
	 * images coordinates and size
	 * IN /backofficeIcons.png
	 * @var int[] x,y,width,height
	 * or for these which have their full coordinate calculated inside the functions
	 * @var int pos
	 */
	protected $backofficeIcons = array(
		 'thumbnail'	=> array(34, 88, 34, 25)
		,'detail'		=> array(0, 88, 34, 25)
		// square icons pos
		,'left'		=> 0
		,'right'	=> 1
		,'up'		=> 2
		,'down'		=> 3
		,'add'		=> 4
		,'remove'	=> 5
		,'ok'		=> 6
		,'error'	=> 7
		,'warning'	=> 8
		,'edit'		=> 9
		,'loading'	=> 10
		,'confirm'	=> 11
		,'search'	=> 12
		,'info'		=> 13
		,'copy'		=> 14
		,'lowcase'	=> 15
		,'google'	=> 16
		,'add_white'=> 17
		,'minus_white'=>18
		// flag
		,'En'	=> 0
		,'It'	=> 1
		,'De'	=> 2
		,'Fr'	=> 3
		,'Es'	=> 4
	);

    protected $frameTitles = array(
        'error'     => 2066
       ,'warning'   => 2067
       ,'loading'   => 2068
       ,'confirm'   => 2069
       ,'info'      => 2070
    );

    /**
     * chargée de vérifier les droits d'accès, login / passwd à la fiche.
     * En cas de problème redirige.
     * @param string $login
     * @param string $passwd
     */
    public function hasRight($passwd = null, $droit = null)
    {
        if (!empty($passwd))
            $this->w = $passwd;
        if (!empty($droit))
            $this->droit = $droit;
        $og = &ComparaisonParam::objGlobal();
        include_once("/home/dirind/www/" . $og->SITE_NAME() . "/restricted/restricted_auth.fun.php");

        if (!has_right($this->s, $this->w, 9999)) {
            header("Location: /");
            die();
        }
    }

    /**
     * Retourne le tableau des identifiants des éléments non valides
     * @return array
     */
    public function getInvalide()
    {
        return $this->invalide;
    }

    /**
     * Retourne le tableau des identifiants des éléments valides
     * @return array
     */
    public function getValide()
    {
        return $this->valide;
    }

    /**
     * Retourne les infos sur une société
     * càd une ligne de la table Société
     * @param integer $s l'id de la société
     * @return object ou false si aucun enregistrement n'est retourné
     */
    public function getSociete($s = 1) {
        if ($this->societe == null) {
            $objSociete = new Societe();
            $this->societe = $objSociete->get($s);
        }
        return $this->societe;
    }

    /**
     * Retourne la liste des produits d'une société
     * @param integer $s l'id de la société
     * @return object array la liste des enregistrements retournés.
     */
    public function getListeProduit($s = 1, $findRef = FALSE)
    {
        if (NULL === $this->listeProduit) {
            $querySelect = '';
            $queryJoin = '';
            foreach (Application::getAllLanguage() as $language) {
                $tmpTable = "defLgt" . ucfirst($language) . ContentNumberTypeEnum::SINGULAR;
                $querySelect .= ", " . $tmpTable . ".content AS DefinitionLight" . ucfirst($language) . ContentNumberTypeEnum::SINGULAR;
                $queryJoin .= " LEFT JOIN DefinitionLight AS " . $tmpTable . "
                    ON " . $tmpTable . ".scenarioId = Scenario.id AND " . $tmpTable . ".language = '" . ucfirst($language) . "' AND " . $tmpTable . ".numberType = '" . ContentNumberTypeEnum::SINGULAR . "'";
                $tmpTable = "defLgt" . ucfirst($language) . ContentNumberTypeEnum::PLURAL;
                $querySelect .= ", " . $tmpTable . ".content AS DefinitionLight" . ucfirst($language) . ContentNumberTypeEnum::PLURAL;
                $queryJoin .= " LEFT JOIN DefinitionLight AS " . $tmpTable . "
                    ON " . $tmpTable . ".scenarioId = Scenario.id AND " . $tmpTable . ".language = '" . ucfirst($language) . "' AND " . $tmpTable . ".numberType = '" . ContentNumberTypeEnum::PLURAL . "'";
            }

            $query = "SELECT
                        Produit.*
                        " . $querySelect . "
		        	FROM
                        Produit
                    LEFT JOIN Scenario
                        ON Scenario.id = Produit.scenarioId
                    " . $queryJoin . "
			        WHERE RefSociete = '$s';
		        ";

            $res = mysql_load_balanced_cache_query($query) or die(mysql_error());
            $this->listeProduit = array();

            if ($findRef == TRUE) {
                $referenceAssociationService = Application::getIocComponent('ReferenceAssociationService');
                $siteBean = WebContextManagerImpl::getSiteBean();
                // On initialise en cache toute les références des produits lié a la société.
                $this->_cachedProductReferenceMap = $referenceAssociationService->getAllReferenceListByCompanyId($s, $siteBean->getName());
            }

            if (is_resource($res)) {
                while ($obj = mysql_fetch_object($res)) {
                    $this->listeProduit[$obj->ID] = $obj;
                }
            }
        }
        return $this->listeProduit;
    }

    public function getListeProduitOnline($s = 1)
    {
        $lp = $this->getListeProduit($s); // Liste des produits de la société
        $mp = $this->getListeModifProduit($s); // Liste des produits modifiés de la société

        $listeOnline = array();
        foreach ($lp as $id => $prod) {
            if ($prod->VisibleEnLigne) {
                $listeOnline[$id] = $prod;
            }
        }

        foreach ($mp as $id => $objProd) {
            if (isset($lp[$id])) {
                //SUPPRESSION
                if ($objProd->deleted == '1') {
                    if (isset($listeOnline[$id]))
                        unset($listeOnline[$id]);
                }
                //AJOUT
                elseif (empty($lp[$id]->scenarioId)) {
                    $listeOnline[$id] = $objProd;
                }
            }
        }
        return $listeOnline;
    }

    /**
     * Retourne la liste des produits apres modification d'une société
     * @param integer $s l'id de la société
     * @return object array la liste des enregistrements retournés.
     */
    public function getListeProduitApresModif($s = 1)
    {
        $lp = $this->getListeProduit($s); // Liste des produits de la société
        $mp = $this->getListeModifProduit($s); // Liste des produits modifiés de la société
        $lpm = $lp;
        foreach ($mp as $idProd => $listeModif) {
            if ($listeModif->deleted == '1') {
                unset($lpm[$idProd]);
                continue;
            }
            foreach ($listeModif as $champsModif => $valeurModif) {
                if (!is_null($valeurModif))
                    $lpm[$idProd]->$champsModif = $valeurModif;
            }
        }
        return $lpm;
    }

    /**
     * retourne la liste des modifications pour une société
     * càd une ligne de la table ModifSocieteStand
     * @param integer $s l'id de la société
     * @return object ou false si aucun enregistrement n'est retourné
     */
    public function getModifSociete($s = 1)
    {
        if ($this->modifSociete == NULL) {
            $objMSoc = new ModifSocieteStand();
            $this->modifSociete = $objMSoc->get($s);
        }
        return $this->modifSociete;
    }

    /**
     * Retourne la liste des produits modifiés pour une société
     * càd le contenu de la table ModifProduitStand
     * @param integer $s l'id de la société
     * @return &object array la liste des enregistrements retournés.
     */
    public function getListeModifProduit($s = 1)
    {
        if ($this->listeModifProduit == null) {
            $objMProd = new ModifProduitStand();
            $this->listeModifProduit = $objMProd->getListComparModifProduit($s);
        }
        return $this->listeModifProduit;
    }

    public static function analyse_invalides($s, $invalides, &$prod_nil, &$soc_nil, &$arNvp, &$recalculOrdre, $commentaire)
    {
        $ordre_langues = ComparaisonParam::ordre_langues();
        $commentaireProd = "";
        //je prend tout ceux que je trouve dans $invalides (les carrés rouges) et j'efface de ModifxxxStand.
        foreach ($invalides as $idp_type) {

            list($id, $type) = explode('__', $idp_type);
            switch ($type) {
                case 'DEL':
                    // suppression du produit refusée (deleted=1).
                    $commentaireProd .= "suppression produit ($id), ";
                    $prod_nil[$id][] = 'deleted';
                    $recalculOrdre = true;
                    break;
                case 'NVP_KW':
                    //$commentaireProd .= "KW sur nouveau produit ($id), ";
                    if (in_array($id, $arNvp) !== false) { //???
                        $prod_nil[$id][] = 'VisibleEnLigne';
                    }
                    //pour effacer la ligne dans MPS (Si et seulement si on a aussi invalidé sa photo)
                    $prod_nil[$id][] = 'scenarioId';
                    $prod_nil[$id][] = 'suggestion';
                    $arNvp[$id] = $id; // je mémorise l'id des nouveaux produits
                //break;
                case 'KW':
                    // effacer les modif kw
                    $commentaireProd .= "modif ScenarioId ($id), ";
                    $prod_nil[$id][] = 'Marque';
                    $prod_nil[$id][] = 'RefSousCat';
                    $prod_nil[$id][] = 'scenarioId';
                    $prod_nil[$id][] = 'suggestion';
                    break;
                case 'NVP_PHOTO':
                    //$commentaireProd .= "image sur nouveau produit ($id), ";
                    if (in_array($id, $arNvp) !== false)
                        $prod_nil[$id][] = 'VisibleEnLigne'; //pour effacer la lige dans MPS
                    $arNvp[$id] = $id; // je mémorise l'id des nouveaux produits
                case 'PHOTO':
                    $commentaireProd .= "nouvelle image produit ($id), ";
                    $prod_nil[$id][] = 'ModifImage';
                    $prod_nil[$id][] = 'DeleteImage';
                    $prod_nil[$id][] = 'OrderImage';
                    break;
                case 'OFFLINE':
                    $commentaireProd .= "produit visibleEnLigne ($id), ";
                    $prod_nil[$id][] = 'VisibleEnLigne';
                    break;
                // Champs societe
                case 'LOGO':
                    $soc_nil[] = 'ModifLogo';
                    break;
                case 'WEB':
                    $soc_nil[] = 'Web';
                    break;
                case 'WEBTAG':
                    $soc_nil[] = 'WebTag';
                    break;
                case 'NOM':
                    $soc_nil[] = 'Nom';
                    break;
                case 'GROUPE':
                    $soc_nil[] = 'Groupe';
                    break;
                case 'REMARQUESOCIETE':
                    $soc_nil[] = 'RemarqueSociete';
                    break;
                case 'LIENCAD':
                    $soc_nil[] = 'LienCAD';
                    break;
            }
        }
        $comments = array();
        if (sizeof($soc_nil)) {
            $comments[] = implode(', ', $soc_nil);
        }
        $nbNewProd = sizeof($arNvp);
        if ($nbNewProd == 1) {
            $comments[] = "ajout d'1 nouveau produit (" . implode(', ', $arNvp) . ")";
        } elseif ($nbNewProd > 1) {
            $comments[] = "ajout de $nbNewProd nouveaux produitx (" . implode(', ', $arNvp) . ")";
        }
        if (mb_strlen($commentaireProd, PROJECT_CHARSET) > 2) {
            $comments[] = mb_substr($commentaireProd, 0, -2, PROJECT_CHARSET);
        }
        if (sizeof($comments)) {
            $comment = implode(', ', $comments);
            if (!$_REQUEST['user'])
                $user = Application::getCookieValue('VE_USER');
            $comment .= " - invalidées par " . $user . " le " . date("d/m/Y");
            logAction($s, 'INTERNE', 'ACTION_CO', $s, 'SUPPRESSION', $commentaire . $comment);
        }
    }

    /**
     * Méthode chargée de gérer la soumission du formulaire.
     *
     * Si on est arrivé par le bouton "annuler tout" on efface toutes les entrées
     * concernant la société dans les tables "ModifxxxStand", et tout les nouveaux produits
     * dans la table Produit.
     *
     * Sinon on va gérer les cases invalidées, càd en rouge.
     * On lance d'abord la constitution d'archive (php, html, pdf).
     * On va passer à null les champs correspondant à la modification concernée
     * dans ModifSocieteStand et ModifProduitStand.
     *
     * Puis si on est arrivé par le bouton "valider + basculer" on repart vers la fiche société.
     * Si on est arrivé par le bouton "valider + mail" on fait l'enregistrement définitif
     * par FicheSociete_ValideFSCache.php. Là on presentera l'interface d'envoi des mails,
     * et on ne fera rien si il reste des doublons ou des incomplet non validé.
     * ( lors d'un enregistrement définitif direct on ne fera rien si il y en a aussi )
     *
     * @sa FicheSociete_ValideFS.php
     * @sa FicheSociete_ValideFSCache.php
     *
     * @param array $form le formulaire ayant été posté
     * @param bool $redirect est ce que j'effectue une des redirection prévu.
     * true par defaut, false qd je nettoie la base avant un enregistrement definitif
     */
    public function action($form, $redirect = true) {

        $og = &ComparaisonParam::objGlobal();
        $og->NoteDebug->Comment("action(\$form, " . $redirect ? 'true' : 'false' . ") \$form = " . var_export($form, true));


        $ordre_langues = ComparaisonParam::ordre_langues();


        $objMProd = new ModifProduitStand();
        $objMSoc = new ModifSocieteStand();
        $objProd = new Produit();


        $no_date = $form['no_date'];
        if ($no_date == 0) {
            $majDate = 1;
        } else {
            $majDate = 0;
        }

        // annulation des modifications
        if ($form['is_annulation'] == 'ok') {
            $invalides = explode(",", $form['invalide']);
            $valides = explode(",", $form['valide']);
            $annules = array_merge($valides, $invalides);
            $prod_nil = array();
            $soc_nil = array();
            $arNvp = array(); // tableau d'ids des nouveaux produits
            $recalculOrdre = FALSE;
            $commentaire = 'Annulation de toutes les modifs : ';
            self::analyse_invalides($form['s'], $annules, $prod_nil, $soc_nil, $arNvp, $recalculOrdre, $commentaire);

            // searching for new products adding
            $ar_prod = $objMProd->getNewProdBySoc($form['s']);

            // Ticket 1965
            // log the action of cancelling these new products and related data
            foreach ($ar_prod as $id => $v) {
                $query = "SELECT * FROM `LogActionAnnonceur` WHERE IDSociete=" . $form['s'] . " AND IDElementModifie=" . $id . " AND TypeModif!='ANNULATION'";
                $res = mysql_load_balanced_query($query);
                if ($res && mysql_num_rows($res) > 0) {
                    while ($row = mysql_fetch_assoc($res)) {
                        $logMsg = "";
                        switch ($row["TypeElementModifie"]) {
                            case "DEF_PROD":
                                $logMsg = "Annulation de la définition produit";
                                break;
                            case "IDP_TEXT":
                                $logMsg = "Annulation de l'IDP text";
                                break;
                            case "PHOTO_PROD":
                                $logMsg = "Annulation de la photo du produit " . $id;
                                break;
                            case "SPEC_PROD":
                                $logMsg = "Annulation de la spécification du produit " . $id;
                                break;
                        }
                        logAction($form['s'], 'INTERNE', $row["TypeElementModifie"], $id, 'ANNULATION', $logMsg, $row['Langue']);
                    }
                }
            }

            include_once (Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassCompany.class.php');
            $ObjCompany = new BClassCompany($form['s']);

            // effacement des nouveaux produits dans la table ModifProduit et Produit
            if (FALSE === empty($ar_prod)) {
                $arrProdutIdToDelete = array_keys($ar_prod);
                $productPriceService = Application::getIocComponent('ProductPriceService');
                foreach ($arrProdutIdToDelete as $productId) {
                    try {
                        mysql_load_balanced_query('SET AUTOCOMMIT=0');
                        mysql_load_balanced_query('START TRANSACTION');

                        $intProductId = TypeCaster::toInteger($productId);

                        // Suppression des références au produit dans la table ProductGroupOrder.
                        $query = 'DELETE FROM `ProductGroupOrder` WHERE `ProductID` = %d';
                        $query = sprintf($query, $intProductId);
                        mysql_load_balanced_query($query);
                        unset($query);

                        // On supprime les propositions clients d'abord.
                        $this->_productSuggestionService->deleteAllForProductId(WebContextManagerImpl::getPrefixDatabase(), $intProductId);

                        // Puis on supprime le produit en cours.
                        $objProd->deleteByIdIn(array($intProductId));

                        // Suppressions des images.
                        $imageProcessingManager = Application::getImageProcessingManagerInstance();
                        $imageProcessingManager->deleteImagesByElementId(WebContextManagerImpl::getSiteCommonId(), $intProductId, 'product');

                        mysql_load_balanced_query('COMMIT');
                        mysql_load_balanced_query('SET AUTOCOMMIT=1');

                    } catch (Exception $e) {
                        mysql_load_balanced_query('ROLLBACK');
                        throw $e;
                    }

                    // Suppression du prix du produit. Fais en dehors de la transaction(car dans un ORM different).
                    $productPriceService->deleteProductPrice($intProductId, Application::getSiteId());
                }
            }

            // Patch for empty products => on supprime les produits vides et les entrées éventuelles dans les tables liées.
            mysql_load_balanced_cache_query("
                    DELETE itrs FROM IdpTextRewritingSource itrs
                    INNER JOIN Produit p ON p.ID = itrs.productId
                    WHERE p.scenarioId IS NULL AND p.RefSociete = " . $form['s'] . ";
                ");

            mysql_load_balanced_cache_query("
                    DELETE hitr FROM IdpTextRewritingHistory hitr
                    INNER JOIN Produit p ON p.ID = hitr.productId
                    WHERE p.scenarioId IS NULL AND p.RefSociete = " . $form['s'] . ";
                ");

            // Patch for empty products
            mysql_load_balanced_cache_query("
					DELETE FROM Produit
					WHERE scenarioId IS NULL AND RefSociete = " . $form['s'] . ";
				");

            // Ticket 1965
            // log the action of cancelling modif on products and related data
            $query = "SELECT * FROM `" . $objMProd->table . "` m, `LogActionAnnonceur` l
        					WHERE m.ID=l.IDElementModifie
        					AND   m.RefSociete=" . $form['s'] . "
        					AND   l.DateAction=SUBSTRING(m.DateDerniereModif, 1, 10)
        					AND   l.TypeModif!='ANNULATION'
        					AND   l.TypeElementModifie IN ('IDP_LIEN', 'IDP_TEXT', 'PHOTO_PROD', 'SPEC_PROD', 'VIDEO_PROD', 'DEF_PROD')";
            $res = mysql_load_balanced_query($query);

            // Initialisation de la liste des scenarii à supprimer.
            $scenarioIdtoDelete = array();

            if ($res) {
                while ($row = mysql_fetch_assoc($res)) {
                    $logMsg = str_replace(array('Modification', 'Suppression'), 'Annulation', $row['Detail']);
                    logAction($form['s'], 'INTERNE', $row['TypeElementModifie'], $row['IDElementModifie'], 'ANNULATION', $logMsg, $row['Langue']);

                    $productId = TypeCaster::toInteger($row['ID']);
                    //Suppression d'une eventuelle proposition de definition.
                    $query = 'UPDATE ProductSuggestion SET isNewProposal = 0 WHERE productId = ' . $productId;
                    mysql_load_balanced_query($query);

                    #DefParam Si on a un scenario à supprimer, on le stocke dans la collection (usecase: annuler tout).
                    if (FALSE === empty($row['scenarioId']) && FALSE === in_array($row['scenarioId'], $scenarioIdtoDelete)) {
                        $productScenarioId = $this->_scenarioService->findScenarioIdByProductId(
                                WebContextManagerImpl::getContextBean()->getSiteBean(), $productId
                        );

                        // Si le scenario à supprimer est identique à celui originel.
                        if ($productScenarioId == $row['scenarioId']) {
                            continue;
                        }

                        // On doit faire ceci à cause des contraintes d'intégrités qui nous empêche de le faire
                        // avant d'avoir supprimer toutes les modifications en cours de la fiche.
                        $scenarioIdtoDelete[$row['scenarioId']] = TypeCaster::toInteger($row['scenarioId']);
                    }
                }
            }

            //delete products modification table : ModifProduitStand
            $objMProd->deleteBy('RefSociete', $form['s']);

            #DefParam : UseCase annuler tout => on supprime tous les scénarios ajoutés dans ProdModifStand
            # après avoir supprimé toutes les modifs de la fiche.
            foreach ($scenarioIdtoDelete as $scenarioId) {
                $this->_scenarioService->deleteByScenarioId(WebContextManagerImpl::getContextBean(), $scenarioId);
            }

            // Ticket 1965
            // log the action of cancelling modif on compagnies
            $query = "SELECT * FROM `" . $objMSoc->table . "` m, `LogActionAnnonceur` l
        					WHERE m.ID=l.IDElementModifie
        					AND   m.ID=" . $form['s'] . "
        					AND   l.DateAction=SUBSTRING(m.DateDerniereModif, 1, 10)
        					AND   l.TypeModif!='ANNULATION'
        					AND   l.TypeElementModifie!='ACTION_CO'";

            $res = mysql_load_balanced_query($query);
            if ($res) {
                while ($row = mysql_fetch_assoc($res)) {
                    $logMsg = str_replace(array('Modification', 'Suppression'), 'Annulation', $row['Detail']);
                    logAction($form['s'], 'INTERNE', $row['TypeElementModifie'], $row['IDElementModifie'], 'ANNULATION', $logMsg, $row['Langue']);
                }
            }

            //delete company modification table : ModifSocieteStand
            $objMSoc->deleteBy('ID', $form['s']);
        } else { // gestion des invalides
            $scenarioIdtoDelete = array();
            $invalides = explode(",", $form['invalide']);
            $prod_nil = array();
            $soc_nil = array();
            $arNvp = array(); // tableau d'ids des nouveaux produits
            $recalculOrdre = FALSE;
            $commentaire = 'Invalidations : ';
            self::analyse_invalides($form['s'], $invalides, $prod_nil, $soc_nil, $arNvp, $recalculOrdre, $commentaire);
            if (!empty($prod_nil)) {
                foreach ($prod_nil AS $id => $fields) {

                    // Suppression de la proposition client si annulation des modifcations.
                    $productId = $id;
                    $query = 'UPDATE ProductSuggestion SET isNewProposal = 0 WHERE productId = ' . $productId;
                    mysql_load_balanced_query($query);

                    #DefParam On récupère le nouveau scénario créé (s'il existe).
                    $objProdModifStand = $objMProd->get($id);
                    $scenarioId = $objProdModifStand->scenarioId;

                    $ObjProduct = $this->getCachedBClassProduct($id);
                    // Si je supprime la definition d'un nouveau produit et
                    // qu'il n'y a pas de photo ou qu'elle est refusée je supprime le produit
                    if (in_array($id, $arNvp) && in_array('scenarioId', $fields) && in_array($id . "__NVP_PHOTO", $invalides)) {
                        $del_prod[] = $id;
                    }

                    // Si le KW n'est pas valide on ne met pas à jour celui-ci ainsi que la catégorie associé.
                    if (in_array($id . "__KW", $invalides) && in_array('scenarioId', $fields)) {
                        // On met à jour la table ModifProduitStand en mettant le champs ScenarioId et RefSousCat à null
                        $objMProd->update2Null(array($id), array("RefSousCat", 'scenarioId'));

                        #DefParam On supprime le nouveau scénario invalidé après avoir mis le champ à NULL dans ProdModifStand.
                        if (FALSE === empty($scenarioId)) {
                            $productId = TypeCaster::toInteger($ObjProduct->getProductID());
                            $productScenarioId = $this->_scenarioService->findScenarioIdByProductId(
                                    WebContextManagerImpl::getContextBean()->getSiteBean(), $productId
                            );

                            // Si le scenario à supprimer est identique à celui originel.
                            if ($productScenarioId == $scenarioId) {
                                continue;
                            }

                            $scenarioIdtoDelete[$scenarioId] = TypeCaster::toInteger($scenarioId);
                        }
                    }

                    // on passe tout les champs invalides à null dans les tables ModifProduitStand
                    if (!$ObjProduct->isSuggested()) {
                        $objMProd->update2Null(array($id), $fields);
                    }
                }
            }

            // on passe tout les champs invalides à null dans les tables ModifSocieteStand
            $objMSoc->update2Null(array($form['s']), $soc_nil);
            // on nettoye les tuples avec que des champs null dans ModifProduitStand
            $idsMProd = $objMProd->deleteNullRow();
            // on nettoye les tuples avec que des champs null dans ModifSocieteStand
            $objMSoc->deleteNullRow();

            // effacement des produits dans la table ModifProduit et Produit
            if (!empty($del_prod)) {
                foreach ($del_prod as $productId) {
                    try {
                        mysql_load_balanced_query('SET AUTOCOMMIT=0');
                        mysql_load_balanced_query('START TRANSACTION');

                        $intProductId = TypeCaster::toInteger($productId);

                        // Suppression des références au produit dans la table ProductGroupOrder.
                        $query = 'DELETE FROM `ProductGroupOrder` WHERE `ProductID` = %d';
                        $query = sprintf($query, $intProductId);
                        mysql_load_balanced_query($query);
                        unset($query);

                        // On supprime les propositions clients d'abord.
                        $this->_productSuggestionService->deleteAllForProductId(WebContextManagerImpl::getPrefixDatabase(), $intProductId);

                        // Suppression du produit et de ses modifs.
                        $objMProd->deleteByIdIn(array($intProductId));
                        $objProd->deleteByIdIn(array($intProductId));

                        // Suppressions des images.
                        $imageProcessingManager = Application::getImageProcessingManagerInstance();
                        $imageProcessingManager->deleteImagesByElementId(WebContextManagerImpl::getSiteCommonId(), $intProductId, 'product');

                        mysql_load_balanced_query('COMMIT');
                        mysql_load_balanced_query('SET AUTOCOMMIT=1');
                    } catch (Exception $e) {
                        mysql_load_balanced_query('ROLLBACK');
                        throw $e;
                    }
                }
            }

            #DefParam : On supprime tous les scénarios refusés dans ProdModifStand.
            foreach ($scenarioIdtoDelete as $scenarioId) {
                $this->_scenarioService->deleteByScenarioId(WebContextManagerImpl::getContextBean(), $scenarioId);
            }

            // For the buttons  "valider sans mail" (mail without validating) or "valider + mail" (validate and mail)
            if ($form['definitif'] == 1 && $redirect == true) {
                $url = ComparaisonParam::URL_BASE() . '/restricted/FicheSociete_ValideFSCache.php?s=' . $this->s . '&w=' . $this->w . '&droit=' . $this->droit . '&from_page=comp';
                if ($form['no_mail'] == 1) {
                    $url .= '&no_mail=1';
                }
                if ($form['droit_chk'] == 1) {
                    $url .= '&droitChk=1';
                }
                $url .= '&no_date=' . $no_date;
                $url .= '&MAJ2010=' . $form['MAJ2010'];
                ?>
                <script type="text/javascript">
                //<![CDATA[
                    window.location.href = "<?= $url ?>";
                //]]>
                </script>
                <?php
                $alreadyRedirected = true;
            }
        }

        // if the "annuler tout" or "valider + basculer" are clicked
        if ($redirect == true) {
            if ($majDate == '1' && $form['is_annulation'] != 'ok') {
                flush();
                $fId = $this->s;
                $itemAnnouncer = new ItemAnnouncer(array('RefFiche' => $fId));
                $itemAnnouncer->setLastContentUpdateDate();
                $itemAnnouncer->save();
                // Reset des champs produits.isChecked.
                $productService = Application::getIocComponent('ProductService');
                $productService->resetIsCheckedFlagsByCompanyId(TypeCaster::toInteger($fId), WebContextManagerImpl::getSiteId());
            }
            //$w2ai = ComparaisonParam::w2ai();
            if (!$alreadyRedirected) {
                ?>
                <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
                <html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?= strtolower($l) ?>" lang="<?= strtolower($l) ?>">
                    <head>
                        <meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>">

                    </head>
                    <body>
                        <div id="ActionCoDialog" style="background: #FFFFFF;"></div>
                        <form name="redirect" action="/restricted/FicheSociete.php">
                            <input type="hidden" name="s" value="<?= $this->s ?>"/>
                            <input type="hidden" name="w" value="<?= $this->w ?>"/>
                            <input type="hidden" name="provenance" value="comparaison"/>
                            <input type="hidden" name="droit" value="on"/>
                            <input type="hidden" name="majDate" value="<?= $majDate ?>"/>
                        </form>
                        <script type="text/javascript">
                            //<![CDATA[
                            var tmp = 0;
                            setTimeout('document.redirect.submit()', 500);
                            //]]>
                        </script>
                    </body>
                </html>
                <?php
            }
            die();
        }
    }

    /**
     * Archive sous forme de pdf l'interface de comparaison
     */
    public function logArchivePDF() {
        $og = &ComparaisonParam::objGlobal();
        $url = "http://win." . make_fin_url() . "/archive/genArchiveComparaison.php?s=" . $this->s . "&w=" . $this->w . "&l=" . $og->GetVar("l") . "&SITE_ID=" . $og->SITE_ID() . "&SITE_LABEL=" . $og->SITE_LABEL();
        $info = file($url);
    }

    /**
     * Retourne le code html de la page listant les stands modifés
     *
     * @return string le code html de l'interface de comparaison
     */
    public function getHtml() {
        global $l;
        $renderHtml = '';
        if (TRUE == $this->renderHtml) {
            $renderHtml .= '<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="' . strtolower($l) . '" lang="' . strtolower($l) . '">';
            $renderHtml .= $this->getHtml_head();
        }
        $renderHtml .= $this->getHtml_body();
        if (TRUE == $this->renderHtml) {
            $renderHtml .= "</html>";
        }
        return $renderHtml;
    }

    /**
     * Retourne le code html pour ouvrir la popup du scénario (utilisé dans le cas d'un KW suggested).
     *
     * @param integer $productId ID du produit.
     * @param string  $language  Langue de l'application.
     *
     * @return string
     *
     *
     */
    public function getLinkDef($productId, $language) {
        return '<a href="#" onclick="fonction_Recherche_Langue(\'' . $productId . '\');return false;">Valider</a>';
    }

    /**
     * Retourne le code html du lien pour rechercher.
     *
     * @param integer $idp   ID du produit.
     * @param string  $lgRec Langue de l'application.
     *
     * @return string
     */
    public function getLinkSearch($idp, $lgRec) {
        return '<a href="#" onclick="fonction_Recherche_Langue(\'' . $idp . '\');return false;">Définir ce produit</a>';
    }

    /**
     * Retourne le code html d'un bouton invalide (rouge).
     * @param sting $identifiant_zone
     * @return string
     */
    public function getBoutonInvalide($identifiant_zone, $cliquable = TRUE) {
        $cursor_style = '';
        if ($cliquable) {
            $onclick = 'onclick="valide_invalide(\'' . $identifiant_zone . '\',this);"';
            $cursor_style = 'cursor:pointer;';
        }
        $s = '<img id="img_' . $identifiant_zone . '" src="' . ComparaisonParam::IMG_ROUGE() . '" ' . $onclick . ' border="0" style="display:inline;vertical-align:middle;' . $cursor_style . '"/>';
        return $s;
    }

    /**
     * Retourne le code html d'un bouton valide (vert).
     * @param sting $identifiant_zone
     * @return string
     */
    public function getBoutonValide($identifiant_zone) {
        $s = '<img id="img_' . $identifiant_zone . '" src="' . ComparaisonParam::IMG_VERT() . '" border="0" onclick="valide_invalide(\'' . $identifiant_zone . '\',this,true);" style="display:inline;vertical-align:middle;cursor:pointer;"/>';
        return $s;
    }

    /**
     * Retourne le code html d'une ligne du tableau de comparaison
     * Pour les éléments concernant le société.
     * @param string $key
     * @param string $valFiche
     * @param string $valClient
     * @return string
     */
    public function getSocCompLine($key, $valFiche, $valClient, $idSoc) {
        $renderHtml = '';
        $objMenu = $this->objMenu;
        $objMenu2 = $this->objMenu2;
        $carre = "<br/>" . $this->getBoutonValide($idSoc . "__" . mb_strtoupper($key, PROJECT_CHARSET));
        $this->valide[] = $idSoc . "__" . mb_strtoupper($key, PROJECT_CHARSET);
        if (TRUE == $this->renderHtml) {
            ob_start();
            switch ($key) {
                case 'logo':
                    $img_src_old = ComparaisonParam::IMG_URL_BASE() . '/logo-p/' . $valFiche . '?r=' . rand(0, 10000);
                    $img_src_new = ComparaisonParam::IMG_URL_BASE() . '/logo-p/' . $valClient . '?r=' . rand(0, 10000);
                    $img_onclick_old = 'zoom(\'L' . $this->s . '\');';
                    $img_onclick_new = 'zoom(\'L' . $this->s . 'Modification\');';
                    ?>
                    <tr>
                        <td style="width:2%;"></td>
                        <td style="width:39%;text-align:center;">
                            <img style="cursor:pointer;" src="<?= $img_src_old ?>" title="<?= $idSoc ?>" id="img_L<?= $this->s ?>" <?= $objMenu2->AddDivMenu() ?> onClick="<?= $img_onclick_old ?>" border="0"/>
                        </td>
                        <td style="width:39%;text-align:center;">
                            <img style="cursor:pointer;" src="<?= $img_src_new ?>" title="<?= $idSoc ?>" id="img_L<?= $this->s ?>Modification" <?= $objMenu->AddDivMenu() ?> onClick="<?= $img_onclick_new ?>" border="0"/>
                            <div style="color:#0000FF;cursor:pointer;text-align:center;" onClick="ajoute_image('L<?= $this->s ?>', 'logo');">
                                [<?= Translate(668, ComparaisonParam::langue_choisie()) ?>]
                            </div>
                            <br/><?= $carre ?>
                        </td>
                        <td><?= $this->getHtmlVideoCorporate() ?></td>
                    </tr>
                    <?php
                    break;
                default:
                    ?>
                    <tr>
                        <td></td>
                        <td style="text-align:center;">
                    <?= nl2br($valFiche) ?> <span style="color:#C3C3C3;">&nbsp;(<?= $key ?>)</span>
                        </td>
                        <td style="width:50%;text-align:center;">

                    <?= nl2br($valClient) . '&nbsp;' . $carre ?>
                        </td>
                        <td></td>
                    </tr>
                    <?php
                    break;
            }
            $renderHtml = ob_get_clean();
        }
        return $renderHtml;
    }

    /**
     * Retourne le code html d'une ligne du tableau sans comparaison
     * Pour les éléments concernant la société.
     * @param string $key
     * @param string $value
     * @return string
     */
    public function getSocSingleLine($key, $value)
    {
        $renderHtml = '';

        if (TRUE == $this->renderHtml) {
            $objMenu = $this->objMenu;
            if (!(mb_strlen($value, PROJECT_CHARSET) == 0)) {
                ob_start();
                switch ($key) {
                    case 'logo':
                        $idSoc = str_replace(array('L', '.gif'), '', $value);
                        ?>
                        <tr>
                            <td style="text-align:center;" colspan="3">
                                <img src="<?= ComparaisonParam::IMG_URL_BASE() ?>/logo-p/<?= $value ?>?r=<?= rand(0, 10000) ?>" title="<?= $idSoc ?>" border="0" id="img_L<?= $this->s ?>" <?= $objMenu->AddDivMenu() ?>/>
                                <br/>
                                <span style="color:#0000FF;cursor:pointer;" onClick="ajoute_image('L<?= $this->s ?>', 'logo');">
                                    [<?= Translate(668, ComparaisonParam::langue_choisie()) ?>]
                                </span>
                            </td>
                            <td><?= $this->getHtmlVideoCorporate() ?></td>
                        </tr>
                        <?php
                        break;
                    case 'Web':
                        ?>
                        <tr>
                            <td style="text-align:center;" colspan="4">
                        <?= $value ?>
                                <span style="color:#C3C3C3;">(<?= $key ?>)</span>
                        <?= $this->getHtml_SiteWebFlags() ?>
                            </td>
                        </tr>
                        <?php
                        break;
                    default:
                        ?>
                        <tr>
                            <td style="text-align:center;" colspan="4">
                        <?= $value ?>
                                <span style="color:#C3C3C3;">(<?= $key ?>)</span>
                            </td>
                        </tr>
                        <?php
                        break;
                }
                $renderHtml = ob_get_clean();
            }
        }
        return $renderHtml;
    }

    public function getRatioGima($s)
    {
        $og = &ComparaisonParam::objGlobal();
        $Modif = ComparaisonParam::Modif();
        $lp = $this->getListeProduitOnline($s); // Liste des produits de la société
        $mp = $this->getListeModifProduit($s); // Liste des produits modifiés de la société
        $lpm = $lp;
        $nbAssezGrande = 0;
        $nbTotal = 0;
        $liste_prod = array();
        foreach ($lp as $idProd => $prod) {
            $product = $this->getCachedBClassProduct($idProd);

            if ($product->hasCorrectDimension()) {
                $liste_prod[$idProd] = 1;
                $og->NoteDebug->Comment($src_img_g . " => est assez grande");
            } else {
                $liste_prod[$idProd] = 0;
                $og->NoteDebug->Comment($src_img_g . " => est trop petite");
            }
        }
        $nb_total = count($liste_prod);
        $nb_assez_grand = array_sum($liste_prod);
        if ($nb_total > 0) {
            $ratio = $nb_assez_grand / $nb_total;
        } else {
            $ratio = 0;
        }
        $og->NoteDebug->Comment("\$liste_prod = " . var_export($liste_prod, true));
        $og->NoteDebug->Comment("\$ratio = $nb_assez_grand / $nb_total = $ratio");
        return $ratio;
    }

    /**
     * Retourne le code html d'une ligne du tableau de comparaison concernant un produit.
     * Plusieur cas sont possible :
     *  - le produit est nouveau [ $prod->s = NULL ]
     *  - le produit est supprimmé [$modif_prod->deleted == '1']
     *  - le produit est identique [empty($modif_prod)]
     *  - le produit est modifié [!empty($modif_prod)]
     *
     * @param object $prod
     * @param object $modif_prod
     * @param object $objMenu
     * @return string le code html d'une ligne du tableau de comparaison
     */
    public function getProdCompLine($prod, $modif_prod, $objMenu)
    {
        $og = &ComparaisonParam::objGlobal();
        $renderHtml = '';
        $Modif = ComparaisonParam::Modif(); // sufixe pour les photos modifées
        $og->NoteDebug->Comment('<b>getProdCompLine --> $Modif = ' . $Modif . '</b>');
        global $notes;
        $langue_choisie = ComparaisonParam::langue_choisie(); // En fait sagit d'un GetVar('l');
        $ordre_langues = ComparaisonParam::ordre_langues();
        $id = empty($prod->ID) ? $modif_prod->ID : $prod->ID;
        $product = $this->getCachedBClassProduct($id);
        $societe_cl = $this->getSociete($this->s);
        require_once("/home/dirind/www/" . $og->SITE_NAME() . "/scripts/CatSousCat.fun.php");
        if (!empty($modif_prod->RefSousCat))
            $modif_prod->Cat = getCatFromSousCat($modif_prod->RefSousCat);
        if (!empty($prod->RefSousCat))
            $prod->Cat = getCatFromSousCat($modif_prod->RefSousCat);

        // Cas dégueu ! On récupère parfois $modif_prod sans infos sur les suggestions !
        if (isset($modif_prod->isNewProposal)) {
            if ($modif_prod->isNewProposal) {
                $modif_prod->isNewProposal = TRUE;
            } else {
                $modif_prod->isNewProposal = FALSE;
            }
        }

        $photo_cl = '';
        if (FALSE === empty($modif_prod) && TRUE === $product->hasModifiedImage()) {
            try {
                $imageBean = $product->getMainPicture('p');
                $photo_cl = $imageBean->getMediaRepositoryBasePath() . $imageBean->getFilePath();
                unset($imageBean);
            } catch (Exception $exc) {
                $photo_cl = Application::getPathBeginning() . '/images_' . Application::getSiteId() . '/' . '2ai/pp-' . Application::getLanguage() . '.jpg';
            }
        }

        $id = TypeCaster::toInteger($id);
        $productSuggestionBeanList = $this->_findCachedProductSuggestionBeanList($id);

        $hasProductSuggestion = FALSE;
        if ($productSuggestionBeanList->getSize() > 0 && NULL === $modif_prod->scenarioId) {
            $hasProductSuggestion = TRUE;
        }

        /*******************\
         * NOUVEAU PRODUIT *
        \*******************/

        
        if (empty($prod->scenarioId) && $modif_prod->deleted != '1') {
            $og->NoteDebug->Comment('<b>getProdCompLine --> Nouveau Produit</b>' . $modif_prod->ID);
            $nouveau = FALSE;

            // Construction de la checkbox des produits non eligible
            //si c'est un Client on affiche le checkbox

            if(UserTypeEnum::LEGACY_CUSTOMER === $modif_prod->Profil){
                $this->_isClientModification = TRUE; 
                $productId = $modif_prod->ID;
                $refusedProductCheckbox = "<span>Produit non éligible</span><input type=\"checkbox\" data-id=\"$productId\" name=\"refused_product\" id=\"refused_product_$productId\" />";
            } 
            $text_cl = $this->affiche_bloc_DefinitionLight(true, $modif_prod, $prod, TRUE, TRUE, $og->GetVar("l"), $societe_cl);
            $text_cl = trim($text_cl);
            if (!$hasProductSuggestion && !empty($text_cl)) {
                $bt_def = $this->getBoutonValide($id . "__NVP_KW");
                $this->valide[] = $id . "__NVP_KW";
            } else {
                $bt_def = $this->getBoutonInvalide($id . "__NVP_KW", true);
                $this->bloque[] = $id . "__NVP_KW";
                $this->invalide[] = $id . "__NVP_KW";
                $nouveau = $this->getLinkDef($id, Application::getLanguage());
            }
            if (!file_exists($photo_cl)) {
                $showAlert = false;
                $aucune = "aucune";
                $this->invalide[] = $id . "__NVP_PHOTO";
                $bt_photo = $this->getBoutonInvalide($id . "__NVP_PHOTO", true);
            } else {
                $showAlert = true;
                $bt_photo = $this->getBoutonValide($id . "__NVP_PHOTO");
                $this->valide[] = $id . "__NVP_PHOTO";
            }

            if (TRUE === $hasProductSuggestion) {
                $coulnv = "background-color:" . ComparaisonParam::COUL_NV() . ";";
            }

            if (TRUE == $this->renderHtml) {
                //on recherche dans la langue de la société.
                //(EXCEPTION: si le mot cle dans cette langue est indéfini et qu'il est défini en En, on cherche en En
                $attrib = "DefinitionLight" . $societe_cl->Langue . "S";
                $mcLangSoc = $modif_prod->$attrib;
                $mcLangEn = $modif_prod->DefinitionLightEnS;
                $lrecherche = $this->getLinkSearch($id, Application::getLanguage());

                try {
                    $imageBean = $product->getMainPicture('p');
                    $photo_p = LibUrl::getUrlBackOfficeProductPicture($imageBean);
                    unset($imageBean);
                } catch (Exception $e) {
                    $photo_p = $product->getNoImage('p');
                }

                try {
                    $imageBean = $product->getMainPicture('g');
                    $photo_g = LibUrl::getUrlBackOfficeProductPicture($imageBean);
                    unset($imageBean);
                } catch (Exception $e) {
                    $photo_g = $product->getNoImage('g');
                }

                ob_start();
                ?>
                <td onClick="toOrange('<?= $id ?>');" style="width:50%;text-align:center;">Nouveau produit</td>
                <td onClick="toOrange('<?= $id ?>');" style="width:50%;text-align:center;vertical-align:top;">
                    <?php if ($photo_g === $product->getNoImage('g') || (array_key_exists($id, $this->arDoublon))) { ?>
                        <div class='delete-product-container'>
                            <a onclick="deleteProducts(<?= $id ?>) "class="delete-product-link">
                                <?php print($this->_labelManager->translate('bo_productsDetail_delete', WebContextManagerImpl::getLanguage(), WebContextManagerImpl::getSiteCommonId())) ; ?>
                                <span class="BIcon"></span>
                            </a>
                        </div>
                    <?php } ?>
                    <div style="text-align:left;"><?= AbstractFicheSociete::getHtml_newProd($id) ?></div>
                    <table border="0" cellspacing="0" cellpadding="3" style="width:100%;">
                        <tr style="height:130px;">
                            <td style="width:30%;text-align:center;" id="lineModified_<?= $prod->ID ?>">
                                <?php if (TRUE === $hasProductSuggestion && $showAlert) { ?>
                                    <input type="hidden" name="newSuggested_<?= $id ?>" value="1" />
                    <?php
                }
                if ($product->hasCorrectDimension()) {
                    $couleurAjouterImg = '#0000FF';
                } else {
                    $couleurAjouterImg = '#FF0000';
                }
                ?>	<div id="hidden_<?= $modif_prod->ID ?>" style="display:none;"><?= $couleurAjouterImg ?></div>
                                <img style="cursor:pointer;" name="img_<?= $modif_prod->ID ?>" src="<?= $photo_p ?>" id="img_<?= $modif_prod->ID ?>Modification_1__" alt="<?= $id ?>" title="<?= $id ?>" border="0"/>
                                <span id="js-count-images-<?= $modif_prod->ID ?>" class="count-images"><?= $product->countImages() . ' ' . Translate(2515) ?></span>
                                <div name="js-manage-image" id="chgImage_<?= $modif_prod->ID ?>" style="cursor:pointer;text-align:center;color:<?= $couleurAjouterImg ?>;" >
                                    [<?= Translate(1664) ?>]
                                </div>
                            </td>
                            <td>

                <?php
                echo '<div style="' . $coulnv . '">' .
                $productSuggestionBlock .
                $this->_renderScenarioHtmlContent($prod->ID, FALSE, $prod->scenarioId, $modif_prod->scenarioId, $modif_prod->suggestion, $modif_prod->isNewProposal) . $text_cl
                . $this->getHtmlIsDoublon($modif_prod->ID, $modif_prod->Marque);
                ?>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td id="NVP_PHOTO_td_<?= $id ?>" style="text-align:center;"><?= $bt_photo ?> <?= $aucune ?></td>
                            <td style="text-align:center;"><?= $lrecherche ?>&nbsp;&nbsp;<?= $bt_def ?> <?= $nouveau ?> <?=$refusedProductCheckbox?></td>
                        </tr>
                <?php if ($modif_prod->RemarqueClient) { ?>
                            <tr>
                                <td colspan="2">
                    <?= $modif_prod->RemarqueClient ?>
                                </td>
                            </tr>
                <?php } ?>
                    </table>
                </div>
                </td>
                <td><?= $this->affiche_bloc_video_www_txt($prod) ?></td>
                <?php
                $renderHtml = ob_get_clean();
            }
            return $renderHtml;
        }

        /***********************\
         * FIN NOUVEAU PRODUIT *
        \***********************/

        $propKW = 'DefinitionLight' . $langue_choisie . 'S';
        $text_di = $prod->$propKW;
        $textEN_di = $prod->DefinitionLightEnS;

        /********************\
         * PRODUIT SUPPRIME *
        \********************/
        /**
         * Message "supprimer le produit" est a afficher quand le client a réellement supprimé le produit
         * (donc il doit y avoir supp dans la table ModifProduitStand sur le champ ScenarioId).
         */
        if ($modif_prod->deleted == '1') {
            $this->valide[] = $id . "__DEL";
            if (TRUE == $this->renderHtml) {
                $og->NoteDebug->Comment('<b>getProdCompLine --> Supprimer ce produit</b>');
                $bt_sup = $this->getBoutonValide($id . "__DEL");

                try {
                    $imageBean = $product->getMainPicture('p');
                    $photo_p = LibUrl::getUrlBackOfficeProductPicture($imageBean);
                    unset($imageBean);
                } catch (Exception $e) {
                    $photo_p = $product->getNoImage('p');
                }

                try {
                    $imageBean = $product->getMainPicture('g');
                    $photo_g = LibUrl::getUrlBackOfficeProductPicture($imageBean);
                    unset($imageBean);
                } catch (Exception $e) {
                    $photo_g = $product->getNoImage('g');
                }

                ob_start();
                ?>
                <td onClick="toOrange('<?= $id ?>');" style="width:50%;text-align:center;vertical-align:top;">
                    <table border="0" cellspacing="0" cellpadding="3" style="width:100%;">
                        <tr>
                            <td style="width:30%;text-align:right;">
                                <div id="hidden_<?= $prod->ID ?>" style="display:none;"></div>
                                <img style="cursor:pointer;" name="img_<?= $prod->ID ?>" id="img_<?= $prod->ID ?>" src="<?= $photo_p ?>" alt="<?= $id ?>" title="<?= $id ?>" border="0"/>
                            </td>
                            <td>
                    <?php

                    if (!empty($prod->scenarioId)) {
                        #DefParam Produit Supprimé: Affichage du bloc de sénario.
                        echo $this->_renderScenarioHtmlContent($prod->ID, TRUE, $prod->scenarioId);

                        echo $this->affiche_bloc_DefinitionLight(false, $prod, NULL, false, false, NULL, $societe_cl);

                        //Message d'alerte en cas de doublon de définition produit
                        echo $this->getHtmlIsDoublon($prod->ID, $prod->Marque);
                    } else {
                        #DefParam Produit Supprimé: Affichage du bloc de sénario.
                        echo $this->_renderScenarioHtmlContent($prod->ID, FALSE, $prod->scenarioId, $modif_prod->scenarioId, $modif_prod->suggestion, $modif_prod->isNewProposal);

                        //new product that has been deleted.
                        echo $this->affiche_bloc_DefinitionLight(false, $modif_prod, NULL, false, false, NULL, $societe_cl);

                        echo $this->getHtmlIsDoublon($modif_prod->ID, $modif_prod->Marque);
                    }
                    ?>
                            </td>
                        </tr>
                    </table>
                </td>
                <td onClick="toOrange('<?= $id ?>');" style="width:50%;color:#FF0000;text-align:center;">
                <?= Translate(2147) ?>&nbsp;&nbsp;<?= $bt_sup ?>
                </td>
                <td style="padding:0">
                    <div class='delete-product-container'>
                        <a onclick="deleteProducts(<?= $id ?>, 1) "class="delete-product-link">
                            <?php print($this->_labelManager->translate('bo_productsDetail_delete', WebContextManagerImpl::getLanguage(), WebContextManagerImpl::getSiteCommonId())) ; ?>
                            <span class="BIcon"></span>
                        </a>
                    </div>
                </td>
                <?php
                $renderHtml = ob_get_clean();
            }

        }
        /************************\
         * FIN PRODUIT SUPPRIME *
        \************************/



        /******************************\
         * PRODUIT SUPPRIME (offline) *
        \******************************/
        /**
         * Message "produit supprimé (offline)" quand DI (l'equipe technique) a mis un produit à offline.
         * quand le produit a VisibleEnLigne = 0 dans ModifProduitStand
         */ elseif (($modif_prod->VisibleEnLigne == '0') && !empty($prod->scenarioId)) {
            if (TRUE == $this->renderHtml) {
                $og->NoteDebug->Comment('<b>getProdCompLine --> Produit offline</b>');
                try {
                    $imageBean = $product->getMainPicture('p');
                    $photo_p = LibUrl::getUrlBackOfficeProductPicture($imageBean);
                    unset($imageBean);
                } catch (Exception $e) {
                    $photo_p = $product->getNoImage('p');
                }
                try {
                    $imageBean = $product->getMainPicture('g');
                    $photo_g = LibUrl::getUrlBackOfficeProductPicture($imageBean);
                    unset($imageBean);
                } catch (Exception $e) {
                    $photo_g = $product->getNoImage('g');
                }
                ob_start();
                ?>
                <td onClick="toOrange('<?= $id ?>');" style="width:50%;text-align:center;vertical-align:top;">
                    <table border="0" cellspacing="0" cellpadding="3" style="width:100%;">
                        <tr>
                            <td style="width:30%;text-align:right;">
                                <img style="cursor:pointer;" name="img_<?= $prod->ID ?>" id="img_<?= $prod->ID ?>" src="<?= $photo_p ?>" alt="<?= $id ?>" title="<?= $id ?>" border="0"/>
                            </td>
                            <td>
                <?php
                #DefParam Produit Supprimé (offline): Affichage du bloc de sénario.
                echo $this->_renderScenarioHtmlContent($prod->ID, TRUE, $prod->scenarioId);

                echo $this->affiche_bloc_DefinitionLight(false, $prod, NULL, false, false, NULL, $societe_cl);

                //Message d'alerte en cas de doublon de définition produit
                echo $this->getHtmlIsDoublon($prod->ID, $prod->Marque);
                ?>
                            </td>
                        </tr>
                    </table>
                </td>
                <td onClick="toOrange('<?= $id ?>');" style="width:50%;color:#FF0000;text-align:center;">
                    Produit supprimé (offline)
                </td>
                <td>
                    <?php if (array_key_exists($id, $this->arDoublon)) : ?>
                    <div class='delete-product-container'>
                        <a onclick="deleteProducts(<?= $id ?>, 1) "class="delete-product-link">
                            <?php print($this->_labelManager->translate('bo_productsDetail_delete', WebContextManagerImpl::getLanguage(), WebContextManagerImpl::getSiteCommonId())) ; ?>
                            <span class="BIcon"></span>
                        </a>
                    </div>
                    <?php endif ?>
                </td>
                <?php
                $renderHtml = ob_get_clean();
            }
        }
        /**********************************\
         * FIN PRODUIT SUPPRIME (offline) *
        \**********************************/

        /*************\
         * AUTRE CAS *
        \*************/ else {
            $og->NoteDebug->Comment('<b>getProdCompLine --> Produit DI et poduit CL</b>');
            $nouveau = false;
            if ($modif_prod->scenarioId != NULL) {
                $og->NoteDebug->Comment('&nbsp;&nbsp;&nbsp;Modif ScenarioId : ' . $modif_prod->scenarioId);
                if (TRUE === $hasProductSuggestion) {
                    $bt_def = $this->getBoutonInvalide($id . "__KW", true);
                    $this->bloque[] = $id . "__KW";
                    $this->invalide[] = $id . "__KW";
                    $nouveau = $this->getLinkDef($id, Application::getLanguage());
                    $coulnv = 'background-color:' . ComparaisonParam::COUL_NV() . ';';
                } else {
                    $this->valide[] = $id . "__KW";
                    $bt_def = $this->getBoutonValide($id . "__KW");
                }
            }

            if (($modif_prod->Marque !== NULL || $modif_prod->Longueur != NULL || $modif_prod->productReference != NULL) && !$hasProductSuggestion) {
                $og->NoteDebug->Comment('&nbsp;&nbsp;&nbsp;Modif Marque Longueur');
                $bt_def = $this->getBoutonValide($id . "__KW");
                $this->valide[] = $id . "__KW";
            }

            foreach ($ordre_langues as $lg) {
                $propLien = "IDPLien" . $lg;
                $propText = "IDPTexte" . $lg;
                if ($modif_prod->$propLien != NULL || $modif_prod->$propText != NULL) {
                    $bt_idp = true;
                    $this->valide[] = $id . "__IDP";
                } else
                    $bt_idp = $bt_idp || false;
            }
            if ($modif_prod->ModifImage != null) {
                $og->NoteDebug->Comment('&nbsp;&nbsp;&nbsp;Modif Photo : ');
                $og->NoteDebug->Comment('&nbsp;&nbsp;&nbsp;' . $photo_cl);
                $bt_photo = $this->getBoutonValide($id . "__PHOTO");
                $this->valide[] = $id . "__PHOTO";
            }
            //on recherche dans la langue de la société.
            //(EXCEPTION: si le mot cle dans cette langue est indéfini et qu'il est défini en En, on cherche en En
            $attrib = "DefinitionLight" . $societe_cl->Langue . "S";
            $mcLangSoc = $modif_prod->$attrib;
            $mcLangEn = $modif_prod->DefinitionLightEnS;
            $lrecherche = $this->getLinkSearch($id, Application::getLanguage());
            $noModifRechercer = $this->getLinkSearch($id, Application::getLanguage());
            if (TRUE == $this->renderHtml) {
                /*                 * ***********************************************************\
                 * PRODUITS DIFFERENTS (produit CL différent au produit DI)  *
                  \************************************************************ */
                if (!empty($bt_def) || !empty($bt_photo) || !empty($bt_idp)) {
                    $og->NoteDebug->Comment('<b>variation entre le produit CL et le produit DI</b>');
                    try {
                        $imageBean = $product->getMainPicture('g', TRUE);
                        $photo_g_original = LibUrl::getUrlBackOfficeProductPicture($imageBean);
                        unset($imageBean);
                    } catch (Exception $e) {
                        $photo_g_original = $product->getNoImage('g');
                    }
                    try {
                        $imageBean = $product->getMainPicture('g');
                        $photo_g = LibUrl::getUrlBackOfficeProductPicture($imageBean);
                        unset($imageBean);
                    } catch (Exception $e) {
                        $photo_g = $product->getNoImage('g');
                    }
                    try {
                        $imageBean = $product->getMainPicture('p', TRUE);
                        $photo_p_original = LibUrl::getUrlBackOfficeProductPicture($imageBean);
                        unset($imageBean);
                    } catch (Exception $e) {
                        $photo_p_original = $product->getNoImage('p');
                    }
                    try {
                        $imageBean = $product->getMainPicture('p');
                        $photo_p = LibUrl::getUrlBackOfficeProductPicture($imageBean);
                        unset($imageBean);
                    } catch (Exception $e) {
                        $photo_p = $product->getNoImage('p');
                    }
                    ob_start();
                    ?>
                    <td onClick="toOrange('<?= $id ?>');" style="width:50%;text-align:center;vertical-align:top;">
                        <input type="checkbox" disabled="disabled" <?php if ('1' === $prod->isChecked) echo ' checked="checked" ' ?>> Vérif OK
                            <table border="0" cellspacing="0" cellpadding="3" style="width:100%;margin-top:30px;">
                                <tr>
                                    <td style="width:30%;text-align:right;" id="line_<?= $prod->ID ?>">
                                        <img name="img_<?= $prod->ID ?>" src="<?= $photo_p_original ?>" style="cursor:pointer;" id="img_<?= $prod->ID ?>" title="<?= $id . "\n" ?>Une modification est déja en cours, veuillez retourner sur\nla fiche produit pour modifier cette image" <?= $this->objMenu2->AddDivMenu() ?> border="0" />
                                    </td>
                                    <td>
                                    <?php
                                    #DefParam Produit modifié: Affichage du bloc de sénario.
                                    echo $this->_renderScenarioHtmlContent($prod->ID, TRUE, $prod->scenarioId);

                                    echo $this->affiche_bloc_DefinitionLight(false, $prod, NULL, false, false, NULL, $societe_cl, $prod->scenarioId);
                                    ?>
                                    </td>
                                </tr>
                            </table>
                    </td>
                    <td onClick="toOrange('<?= $id ?>');" style="width:50%;text-align:center;vertical-align:top;">
                        <div style="text-align:left;height:30px;">
                    <?= AbstractFicheSociete::getHtml_newProd($id) ?>
                        </div>
                        <table border="0" cellspacing="0" cellpadding="3" style="width:100%;">
                            <tr style="height:130px;">
                                <td style="width:30%;text-align:center;" id="lineModified_<?= $prod->ID ?>">
                                    <?php
                                    if ($product->hasCorrectDimension()) {
                                        $couleurAjouterImg = '#0000FF';
                                    } else {
                                        $couleurAjouterImg = '#FF0000';
                                    }
                                    ?>
                                    <div id="hidden_<?= $modif_prod->ID ?>" style="display:none;"><?= $couleurAjouterImg ?></div>
                                    <img style="cursor:pointer;" name="img_<?= $modif_prod->ID ?>" src="<?= $photo_p ?>" id="img_<?= $prod->ID ?>Modification_1__" title="<?= $id ?>" border="0"/>
                                    <span id="js-count-images-<?= $modif_prod->ID ?>" class="count-images"><?= $product->countImages() . ' ' . Translate(2515) ?></span>
                                    <div name="js-manage-image" id="chgImage_<?= $prod->ID ?>" style="cursor:pointer;text-align:center;color:<?= $couleurAjouterImg ?>;">
                                        [<?= Translate(1664) ?>]
                                    </div>
                                </td>
                                <td>
                    <?php
                    echo '<div style="' . $coulnv . '">'
                    ?>
                    <?php
                    if (!empty($bt_def)) {
                        #DefParam Produit modifié: Affichage du bloc de sénario.
                        echo $this->_renderScenarioHtmlContent($prod->ID, FALSE, $prod->scenarioId, $modif_prod->scenarioId, $modif_prod->suggestion, $modif_prod->isNewProposal);

                        $og->NoteDebug->Comment('affiche_bloc_KW(true,$modif_prod,$prod,true,true,$societe_cl->Langue,$societe_cl)');

                        echo $this->affiche_bloc_DefinitionLight(true, $modif_prod, $prod, true, true, $societe_cl->Langue, $societe_cl);
                    }
                    $marqueprod = ($modif_prod->Marque === NULL) ? $prod->Marque : $modif_prod->Marque;
                    $idprod = empty($modif_prod->ID) ? $prod->ID : $modif_prod->ID;

                    //Message d'alerte en cas de doublon de définition produit
                    echo $this->getHtmlIsDoublon($idprod, $marqueprod);
                    ?>
                                    </div>
                                </td>
                                <td></td>
                            </tr>
                            <tr>
                                <td style="width:30%;text-align:center;">
                                    <?php if ($bt_photo) echo $bt_photo . '&nbsp;&nbsp;' . $aucune; ?>
                                </td>
                                <td style="text-align:center;">
                            <?php
                            if ($bt_def) {
                                if (isset($modif_prod->Profil) && NULL === $modif_prod->scenarioId && !empty($prod)) {
                                    $noScenarioId = TRUE;
                                } else {
                                    $noScenarioId = FALSE;
                                }

                                if (!$noScenarioId) {
                                    echo $lrecherche . '&nbsp;&nbsp;';
                                }

                                echo $bt_def . '&nbsp;&nbsp;' . $nouveau;

                            } else if ($bt_photo && empty($bt_idp)) {
                                echo $noModifRechercer . ' &nbsp;&nbsp;' . $this->getBoutonValide($id . "__KW");
                            }
                            ?>
                                </td>
                            </tr>
                    <?php if ($modif_prod->RemarqueClient) { ?>
                                <tr>
                                    <td colspan="2">
                        <?= $modif_prod->RemarqueClient ?>
                                    </td>
                                </tr>
                    <?php } ?>
                        </table>
                    </td>
                    <?php
                    $renderHtml = ob_get_clean();
                }
                /***************************\
                 * FIN PRODUITS DIFFERENTS *
                \***************************/

                /*************************************************************************************\
                 * PRODUITS IDENTIQUES (produit CL identique au produit DI) PAS DE MODIF COTE CLIENT *
                \*************************************************************************************/ else {
                    $bt_def = $this->getBoutonValide($id . "__KW");
                    $bt_photo = $this->getBoutonValide($id . "__NVP_PHOTO");
                    $og->NoteDebug->Comment('<b>produit CL identique au produit DI</b>');
                    try {
                        $imageBean = $product->getMainPicture('p');
                        $photo_p = LibUrl::getUrlBackOfficeProductPicture($imageBean);
                        unset($imageBean);
                    } catch (Exception $e) {
                        $photo_p = $product->getNoImage('p');
                    }
                    try {
                        $imageBean = $product->getMainPicture('g');
                        $photo_g = LibUrl::getUrlBackOfficeProductPicture($imageBean);
                        unset($imageBean);
                    } catch (Exception $e) {
                        $photo_g = $product->getNoImage('g');
                    }

                    if ($product->hasCorrectDimension()) {
                        $couleurAjouterImg = '#0000FF';
                    } else {
                        $couleurAjouterImg = '#FF0000';
                    }

                    ob_start();
                    ?>
                    <td class="not-modified" onClick="toOrange('<?= $id ?>');" colspan="2" style="text-align:center;vertical-align:top;">
                        <input type="checkbox" disabled="disabled" <?php if ('1' === $prod->isChecked) echo ' checked="checked" ' ?>>
                                        <?= $this->_labelManager->translate('bo_productsDetail_isChecked', WebContextManagerImpl::getLanguage(), WebContextManagerImpl::getSiteCommonId()) ?>
                            <table border="0" cellspacing="0" cellpadding="6">
                                <tr>
                                    <td style="text-align:right;" id="line_<?= $prod->ID ?>">
                                        <div id="hidden_<?= $prod->ID ?>" style="display:none;"><?= $couleurAjouterImg ?></div>
                                        <img style="cursor:pointer;" name="img_<?= $prod->ID ?>" src="<?= $photo_p ?>" id="img_<?= $prod->ID ?>Modification_1__" alt="<?= $id ?>" title="<?= $id ?>" border="0"/>
                                        <span id="js-count-images-<?= $modif_prod->ID ?>" class="count-images"><?= $product->countImages() . ' ' . Translate(2515) ?></span>
                                        <div id="chgImage_<?= $prod->ID ?>" style="cursor:pointer;text-align:center;color:<?= $couleurAjouterImg ?>;" name="js-manage-image">
                                            [<?= Translate(1664) ?>]
                                        </div>
                                    </td>
                                    <td>
                                    <?php
                                    #DefParam Produit identique: Affichage du bloc de sénario.
                                    echo $this->_renderScenarioHtmlContent($prod->ID, TRUE, $prod->scenarioId);
                                    if (FALSE === empty($modif_prod->suggestion)) {
                                        echo $this->_renderProductSuggestionHtmlContent($modif_prod->suggestion);
                                    }

                                    echo $this->affiche_bloc_DefinitionLight(true, $prod, NULL, true, true, NULL, $societe_cl);

                                    //Message d'alerte en cas de doublon de définition produit
                                    echo $this->getHtmlIsDoublon($prod->ID, $prod->Marque);

                                    echo '
                                </td>
                            </tr>
							<tr>
								<td style="text-align:center;">' . $bt_photo . ' &nbsp;&nbsp; ' . $aucune . '</td>
								<td>' . $noModifRechercer . ' &nbsp;&nbsp;' . $bt_def . '&nbsp;&nbsp;' . $nouveau . '</td>
							</tr>';
                            ?>
                        </table>
                    </td>
                    <?php
                    $renderHtml = ob_get_clean();
                }
            }
            /***************************\
             * FIN PRODUITS IDENTIQUES *
            \***************************/
            if (TRUE == $this->renderHtml) {
                $renderHtml .= '<td>' . $this->affiche_bloc_video_www_txt($prod) . '</td>';
            }
        }
        /***************\
        * FIN AUTRE CAS *
        \***************/
        return $renderHtml;
    }

    /**
     * Retourne le code html du bloc des mots clés par langue
     * @param bool $isclient est ce que l'on ecrit dans la colonne client
     * @param object $produit_cl
     * @param object $produit_di
     * @param bool $avec_numkw
     * @param bool $avec_id permet
     * @param string $langue
     * @param object $societe_cl
     * @param integer $originScenarioId ID Scenario d'origine.
     * @return string
     */
    public function affiche_bloc_DefinitionLight($isclient, $produit_cl, $produit_di, $avec_numkw, $avec_id = true, $langue = NULL, $societe_cl, $originScenarioId = NULL)
    {
        $renderHtml = '';

        if (TRUE == $this->renderHtml) {
            // Initialiation des map.
            $cachedScenarioFeatureMap = new Map();
            $cachedScenarioSpecificationMap = new Map();

            // 1. On affecte le scenario d'origine du produit.
            $intScenarioId = $originScenarioId;

            // 2. Si ce scenario est null (ex. nouveau produit), on récupère celui en cours de modification.
            if (NULL === $intScenarioId) {
                // Récupération du "BClassProduct" mis en cache.
                $cachedBClassProduct = $this->getCachedBClassProduct($produit_cl->ID);
                $intScenarioId = $cachedBClassProduct->getScenarioId();
            }

            $cachedScenarioFeatureMap = $this->findCachedScenarioFeatureMap($intScenarioId);
            $cachedOriginalScenarioFeatureMap = $this->findCachedScenarioFeatureMap($produit_di->scenarioId);
            if (0 < $cachedOriginalScenarioFeatureMap->count()) {
                $diffScenario = $this->_findDiff($cachedOriginalScenarioFeatureMap, $cachedScenarioFeatureMap);
            }

            $cachedScenarioSpecificationMap = $this->findCachedScenarioSpecificationMap($intScenarioId);

            $og = &ComparaisonParam::objGlobal();
            $ordre_langues = ComparaisonParam::ordre_langues();
            $tab_color_langue = ComparaisonParam::tab_color_langue();
            # comprendre à quoi sert $langue (juste a mettre en gras ? dans kel cas ? )
            # (qd on est sur la langue de la societe ?)
            $langue = empty($langue) ? $societe_cl->langue : $langue;
            $langue = empty($langue) ? $og->GetVar('l') : $langue;

            if ($avec_numkw) {
                $renderHtml .= '<a name="produit_' . $produit_cl->ID . '"></a>';
            }
            $renderHtml .= '<table cellspacing="4" border="0">';
            if ($isclient) {
                $droit_cl = "";
                $fin_loupe = "_cl";
            } else {
                $droit_cl = "on";
                $fin_loupe = "";
            }

            // si on a pas de scenarioId on aura pas de definition dans le tuple $produit_cl
            // Alors que si on a un $produit_di elles y seront, si on est en train d'afficher un blocKW autant qu'il y est qqch dedans.
            if (isset($produit_cl->Profil) && empty($produit_cl->scenarioId) && !empty($produit_di) && $isclient) {
                $noScenarioId = TRUE;
            } else {
                $noScenarioId = FALSE;
            }

            // Si on un scénario et que ce n'est pas une proposition client
            // Usecase : Scénario validé dans Produit + nouvelle proposition de def.
            if (FALSE === $noScenarioId && TRUE !== $produit_cl->isNewProposal) {
                ob_start();
                foreach ($ordre_langues as $l) {
                    $propMCSing = 'DefinitionLight' . $l . 'S';
                    $propMC = 'DefinitionLight' . $l . 'P';

                    /**
                     * ATTENTION :
                     * L'application de stripslahes sur une variable NULL la transforme en "string vide",
                     * or la valeur NULL sert à identifier les définitions qui n'ont pas été modifié. (Ticket #2823)
                     */
                    if (!is_null($produit_cl->$propMCSing))
                        $produit_cl->$propMCSing = stripslashes($produit_cl->$propMCSing);
                    if (!is_null($produit_cl->$propMC))
                        $produit_cl->$propMC = stripslashes($produit_cl->$propMC);
                    if (!is_null($produit_di->$propMCSing))
                        $produit_di->$propMCSing = stripslashes($produit_di->$propMCSing);
                    if (!is_null($produit_di->$propMC))
                        $produit_di->$propMC = stripslashes($produit_di->$propMC);

                    $fb = '';
                    if ($langue == $l)
                        $fb = 'font-weight:bold;';
                    ?>
                    <tr>
                        <td>
                            <img style="cursor:pointer;"
                                 src="<?= ComparaisonParam::IMG_URL_BASE() ?>/2ai/flag-<?= $l ?>.gif"
                                 onclick="liste_cat('<?= $produit_cl->ID ?>', '<?= $l ?>',<?= (($isclient) ? "''" : "'on'") ?>);"/>
                        </td>
                        <td>
        <?php
            if (!empty($tab_color_langue[$l]))
                $color = 'color:' . $tab_color_langue[$l] . ';';
            else
                $color = '';

            //Choix affichage de la definition en textarea ou en input
            if (mb_strlen($produit_cl->$propMCSing, PROJECT_CHARSET) > 30) {
        ?>
                                    <textarea style="font-size:8pt;width:200px;height:40px;<?= $color ?>border:1px solid #FFFFFF;<?= $fb ?>" <?php if ($avec_id) echo 'id="prod' . $l . 'Sing_' . $produit_cl->ID . '"'; ?> readonly="readonly"><?= htmlentities($produit_cl->$propMCSing, ENT_COMPAT, PROJECT_CHARSET) ?></textarea>
        <?php
            } else {
        ?>
                                    <input type="text" style="width:200px;height:20px;<?= $color ?>;font-size:8pt;border:1px solid #FFFFFF;<?= $fb ?>" <?php if ($avec_id) echo 'id="prod' . $l . 'Sing_' . $produit_cl->ID . '"'; ?> readonly="readonly" value="<?= htmlentities($produit_cl->$propMCSing, ENT_COMPAT, PROJECT_CHARSET) ?>"/>
        <?php
            }
        ?>
                            <input type="hidden"
                                <?php if ($avec_id) {
                                    echo 'id="prod' . $l . 'Pl_' . $produit_cl->ID . '"';
                                }?> value="<?=htmlentities($produit_cl->$propMC, ENT_COMPAT, PROJECT_CHARSET) ?>"/>

                        </td>
                    </tr>
<?php
        }
        $renderHtml.= ob_get_clean();
    }
    $marque = ($produit_cl->Marque === NULL) ? $produit_di->Marque : $produit_cl->Marque;
    $longueur = empty($produit_cl->Longueur) ? $produit_di->Longueur : $produit_cl->Longueur;

    if (TRUE === $this->_cachedProductReferenceMap->containsKey($produit_cl->ID)) {
        $refListsPrevious = $this->_cachedProductReferenceMap->get($produit_cl->ID);
    }
    $productModification = Application::getIocComponent('ProductModificationService');
    $refMod = $productModification->getProductReference(Application::getContextBean(), $produit_cl->ID);
    $refColor = 'color:#FF0000;';
    
    // Si la colonne est NULL dans la table des modifications, on récupére les ref produits de la table produit.
    // Sinon, c'est que des modification ont été faites (ajout, modification ou suppression) et on les affiche.
    if (NULL === $refMod) {
        $refMod = $refListsPrevious;
        $refColor = 'color:#0000FF;';
    }
    $fm = 'color:#0000FF;';
    $fl = $fm;

    if ($produit_di !== NULL) {
        if ($produit_di->Marque != $marque)
            $fm = 'color:#FF0000;';
        }
        ob_start();
?>
            <tr>
                <td colspan="3">
                    <hr style="background-color:#C0C0C0;border:0px;height:1px;"/>
                    <div style="width:100%;text-align:left;">
                        <span style="font-weight:bold;"><?= Translate(714) ?>&nbsp;:</span>&nbsp;
<?php
                        if ($isclient) {
                            $og->NoteDebug->Comment('$isclient : colonne gauche');
?>
                            <input type="text"
                                   name="marque_<?= $produit_cl->ID ?>"
                                   id="marque_<?= $produit_cl->ID ?>"
                                   style="border-width:1px;width:50px;background-color:rgb(238,238,238);cursor:pointer;<?= $fm ?>"
                                   value="<?= str_replace('"', '&quot;', $marque) ?>"
                                   maxlength="<?= MAX_MARQUE_COUNT ?>"
                                   onkeyup="resize_champ_marque('<?= $produit_cl->ID ?>');"
                                   onblur="valide_marque('<?= $produit_cl->ID ?>');"/>
                            &nbsp;
                            <span onClick="minuscule('Fr', document.getElementById('marque_<?= $produit_cl->ID ?>'));
                                    valide_marque('<?= $produit_cl->ID ?>');"
                                  style="color:#008000;cursor:pointer;">
                                (m)
                            </span>
                            &nbsp;
                            <span onClick="elementValueToUpperCase(document.getElementById('marque_<?= $produit_cl->ID ?>'));
                                    valide_marque('<?= $produit_cl->ID ?>');"
                                  style="color:#008000;cursor:pointer;">
                                (M)
                            </span>
<?php
                        } else {
                            $og->NoteDebug->Comment(' ! $isclient : colonne droite');
?>
                            <span style="background-color:#f2f2f2;<?= $fm ?>"><?= $marque ?></span>
<?php
                        }
?>
                    </div>
                    </br>
                    <div style="width:100%;text-align:left;">
                        <span style="font-weight:bold;">Ref&nbsp;:</span>&nbsp;
<?php
                        if ($isclient) {
                            $og->NoteDebug->Comment('$isclient : colonne gauche');                      
?>
                            <textarea id="ref_<?= $produit_cl->ID ?>" style="font-size:8pt;width:200px;height:40px;<?= $refColor ?>border:1px solid #FFFFFF;"onchange="set_reference_data(<?= $produit_cl->ID ?>,<?=$produit_cl->scenarioId ?>);"><?= htmlentities($refMod, ENT_COMPAT, PROJECT_CHARSET) ?></textarea>
<?php
                        } else {
                            $og->NoteDebug->Comment(' ! $isclient : colonne droite');
?>
                            <span style="background-color:#f2f2f2;<?= $fm ?>"><?= $refListsPrevious ?></span>
<?php
                        }
?>
                    </div>
            <?php if ($og->SITE_ID() == 'ne') {
                if ($longueur > 0)
                    $longueur = $longueur / 100;
                ?>
                        <div style="width: 100%; text-align: left;">
                            <span style="font-weight: bold;">Longueur&nbsp;:</span>&nbsp;
            <?php if ($isclient): ?>
                                <input disabled="disabled" type="texte" name="longueur_<?php echo $produit_cl->ID ?>" id="longueur_<?php echo $produit_cl->ID ?>" size="4" style="background-color:#F2F2F2;border: 1px solid #CCCCCC;<?= $fl ?>" value="<?php echo $longueur ?>"/> m
                                <input disabled="disabled" type="texte" name="longueur_<?php echo $produit_cl->ID ?>_ft" id="longueur_<?php echo $produit_cl->ID ?>_ft" size="6" style="background-color:#F2F2F2;border: 1px solid #CCCCCC;<?= $fl ?>" value="<?php echo htmlentities(convert_mft($longueur), ENT_COMPAT, PROJECT_CHARSET) ?>"<?php echo $longueur ?>"/>
            <?php else: ?>
                                <span id="span_longueur_<?php echo $produit_cl->ID ?>" style="background-color:#F2F2F2;<?= $fl ?>"><?php echo $longueur ? $longueur : '' ?></span> m -
                                <span id="span_longueur_<?php echo $produit_cl->ID ?>_ft" style="background-color:#F2F2F2;<?= $fl ?>"><?php echo $longueur ? htmlentities(convert_mft($longueur), ENT_COMPAT, PROJECT_CHARSET) : '' ?></span> Ft
            <?php endif; ?>
                        </div>
            <?php } ?>
                </td>
            </tr>
    </table>

    <?php
        if (TRUE !== $produit_cl->isNewProposal && (FALSE === $cachedScenarioFeatureMap->isEmpty() || FALSE === $cachedScenarioSpecificationMap->isEmpty())) { ?>
            <div class="product-detail-title">
                Scenario Complet
            </div>
            <div class="product-detail">
            <?php
                // Initialisation du compteur de lignes.
                $lineCounter = 0;

                // Affichage des feature values.
                foreach ($cachedScenarioFeatureMap as $featureMap) {
                    if (0 === ($lineCounter % 2)) {
            ?>
                        <ul>
                    <?php } ?>
                            <li>
                                <p class="feature-title"><?= $this->_textCleaningHelper->ucFirst($featureMap->get('title')); ?>: </p>
                                <p class="feature-value"><?= $featureMap->get('values'); ?></p>
                            </li>
                <?php
                    $lineCounter ++;

                        // Si on est arrivé à la 2ème colonne de la ligne.
                    if (0 === ($lineCounter % 2)) {
                ?>
                        </ul>
                <?php
                    }
                }

                $siteBean = WebContextManagerImpl::getSiteBean();
                $siteId = $siteBean->getId();
                $locale = WebContextManagerImpl::getLanguage();

                // Affichage des specs.
                foreach ($cachedScenarioSpecificationMap as $specificationMap) {
                    if (0 === ($lineCounter % 2)) {
                        ?>
                        <ul>
                    <?php } ?>
                            <li>
                                <p class="specification-title"><?= $this->_textCleaningHelper->ucFirst($specificationMap->get('title')); ?>: </p>

                    <?php if (TRUE === $specificationMap->get('valuesMap')->containsKey(SpecificationContentTypeEnum::MIN_VALUE)) { ?>
                                <p class="specification-value">
                                    <span><?= $this->_labelManager->translate('fo_product_detail_specTypeMI', $locale, $siteId) ?>: </span><?= $specificationMap->get('valuesMap')->get(SpecificationContentTypeEnum::MIN_VALUE) ?>
                                </p>
                    <?php } ?>

                    <?php if (TRUE === $specificationMap->get('valuesMap')->containsKey(SpecificationContentTypeEnum::MAX_VALUE)) { ?>
                                <p class="specification-value">
                                    <span><?= $this->_labelManager->translate('fo_product_detail_specTypeMA', $locale, $siteId) ?>: </span><?= $specificationMap->get('valuesMap')->get(SpecificationContentTypeEnum::MAX_VALUE) ?>
                                </p>
                    <?php } ?>

                    <?php if (TRUE === $specificationMap->get('valuesMap')->containsKey(SpecificationContentTypeEnum::NOMINAL_VALUE)) { ?>
                                <p class="specification-value">
                                    <span><?= $this->_labelManager->translate('fo_product_detail_specTypeNO', $locale, $siteId) ?>: </span><?= $specificationMap->get('valuesMap')->get(SpecificationContentTypeEnum::NOMINAL_VALUE) ?>
                                </p>
                    <?php } ?>
                            </li>
                    <?php
                    $lineCounter ++;

                    // Si on est arrivé à la 2ème colonne de la ligne.
                    if (0 === ($lineCounter % 2)) {
                    ?>
                        </ul>
                    <?php
                    }
                }

                // Si le compteur s'est arrété un chiffre impair.
                if (($lineCounter % 2) > 0) {
                    ?>
                        </ul>
                    <?php
                }
            ?>
        </div>
    <?php
        }
        $renderHtml .= ob_get_clean();
    }
    return $renderHtml;
}

    /**
     * Retourne le code html du bouton vidéo
     * @param int $idProd
     * @return string
     */
    public function getBoutonVideo($idProd) {
        $og = &ComparaisonParam::objGlobal();
        $ordre_langues = ComparaisonParam::ordre_langues(TRUE);
        $urlImg = $this->urlBaseImg;
        $req = 'SELECT
                                id, langue, statut, verif , extVR
                        FROM
                                videoProduit
                        WHERE
                                idProduit = "' . $idProd . '"
                                AND typeVideo = "produit";';

        $res = mysql_load_balanced_query($req);
        while ($row = mysql_fetch_assoc($res)) {
            $infoVideo[$row['langue']]['id'] = $row['id'];
            $infoVideo[$row['langue']]['statut'] = $row['statut'];
            $infoVideo[$row['langue']]['verif'] = $row['verif'];
            $infoVideo[$row['langue']]['extVR'] = $row['extVR'];
        }
        foreach ($ordre_langues as $langue_cours) {
            if (!isset($infoVideo[$langue_cours])) {
                $videoNoOk = 'no';
                $messageVideo = $this->lecteurVideo->getLibelleAction($infoVideo[$langue_cours]['id']);
                $onclick = $this->lecteurVideo->getOnClick('-1', $idProd, $langue_cours);
            } else {
                if ($infoVideo[$langue_cours]['statut'] == '1') {
                    $videoNoOk = "ok";
                    $messageVideo = $this->lecteurVideo->getLibelleAction($infoVideo[$langue_cours]['id']);
                    $onclick = $this->lecteurVideo->getOnClick($infoVideo[$langue_cours]['id'], $idProd, $langue_cours, false, false, 'produit', null, null, $infoVideo[$langue_cours]['extVR']);
                } elseif ($infoVideo[$langue_cours]['statut'] == '0') {
                    $videoNoOk = "no";
                    $messageVideo = $this->lecteurVideo->getLibelleAction($infoVideo[$langue_cours]['id']);
                    $onclick = $this->lecteurVideo->getOnClick($infoVideo[$langue_cours]['id'], $idProd, $langue_cours, true);
                } else {
                    $videoNoOk = "tr";
                    $messageVideo = $this->lecteurVideo->getLibelleAction($infoVideo[$langue_cours]['id']);
                    $onclick = "";
                }
            }
            $src = $urlImg . '/video-' . $videoNoOk . '.gif';
            $id = 'img_video_' . $idProd . '_' . $langue_cours;
            $arResult[$langue_cours] = '<img src="' . $src . '" id="' . $id . '" style="border:2px solid white;cursor:pointer;" ' . $onclick . ' alt="' . $messageVideo . '"/>';
        }
        return $arResult;
    }

    /**
     * Retourne le nombre de produits online après modification
     * @return integer
     */
    public function getNbProdOnlineApresModif() {
        return $this->nbProdOnlineApresModif;
    }

    /**
     * Retourne le nombre de produits après modification
     * @return integer
     */
    public function getNbProdApresModif() {
        return $this->nbProdApresModif;
    }

    /**
     * Retourne le nombre de produits online avant modification
     * @return integer
     */
    public function getNbProdOnlineAvantModif() {
        return $this->nbProdOnlineAvantModif;
    }

    /**
     * Retourne le nombre de produits avant modification
     * @return integer
     */
    public function getNbProdAvantModif() {
        return $this->nbProdAvantModif;
    }

    /**
     * Calcule le nombre de produit avant/aprés modification
     */
    public function calculNbProdAvantApresModif() {
        $itemProduct = new ItemProductCollection();
        $listProductOnlineAfterModified = $itemProduct->getProductsID($this->s, true, true);

        $lp = $this->getListeProduit($this->s); // Liste des produits de la société
        $mp = $this->getListeModifProduit($this->s); // Liste des produits modifiés de la société
        $nbProdAvantModif = count($lp);

        //Calcul du nb de prod online/offline AVANT modif
        $nbProdOnlineAvantModif = 0;
        $nbProdOfflineAvantModif = 0;
        foreach ($lp as $id => $prod) {
            if ($prod->VisibleEnLigne) {
                $nbProdOnlineAvantModif++;
            } else {
                $nbProdOfflineAvantModif++;
            }
            if (empty($prod->scenarioId)) {
                $nbProdAvantModif--;
            }
        }

        $this->nbProdOnlineAvantModif = $nbProdOnlineAvantModif;
        $this->nbProdOnlineApresModif = count($listProductOnlineAfterModified);

        $this->nbProdAvantModif = count($lp);
        $this->nbProdApresModif = count($mp);
    }

    /**
     * Retourne le code html du tableau de comparaison proprement dit
     * @param object $objMenu
     * @return string
     */
    public function getHtml_tableComparaison($objMenu)
    {
        global $SITE_ID;
        $renderHtml = '';
        $og = &ComparaisonParam::objGlobal();
        $fs = $this->getSociete($this->s); // info de la table société
        $ms = $this->getModifSociete($this->s); // Modifications sur à société
        $lp = $this->getListeProduit($this->s, TRUE); // Liste des produits de la société
        $mp = $this->getListeModifProduit($this->s); // Liste des produits modifiés de la société
        $this->calculNbProdAvantApresModif();

        $nbProdApresModif = $this->nbProdApresModif;
        $nbProdAvantModif = $this->nbProdAvantModif;
        // gestion de l'ordre d'affichage des produits.
        $tab_ordre = array();
        $fin_tab = array();
        $max_ordre = 0;
        $objProd = new Produit();
        $tabIdProd = $objProd->getProdOrder($this->s);
        //$IDS= array_keys($tabIdProd );
        $tabProdByGroup = array();
        include_once (Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassCompany.class.php');
        $objCompany = new BClassCompany($this->s);
        $groupList = $objCompany->getGroupList();

        //$var= new getProductIDs
        //$tabProdByGroup

        foreach ($groupList as $objGroup) {
            $productList = $objGroup->getProductIDs($this->s);
            $groupProducts = array();
            foreach ($productList as $productID) {
                $groupProducts[] = $tabIdProd[$productID];
            }

            $tabProdByGroup[] = array(
                'ID' => $groupID,
                'products' => $groupProducts,
                'nameEn' => $objGroup->getNameEn(),
                'nameFr' => $objGroup->getNameFr(),
                'nameDe' => $objGroup->getNameDe(),
                'nameIt' => $objGroup->getNameIt(),
                'nameEs' => $objGroup->getNameEs(),
                'urlCustomerGroup' => $objGroup->getUrlCustomerGroup(),
                'isGenericGroupName' => $objGroup->getIsGenericGroupName()
            );
        }

        $listeDesId = array_keys($tabIdProd);
        $idAnticipe = array_shift($listeDesId);
        /*
          $idAnticipe:
          l'idée ici est de poser des ancres anticipées (pour pouvoir revenir à la bonne hauteur lors du rechargement)
          comme je n'ai pas pu jouer avec le style de l'ancre pour remonter le 'top' (la balise est visiblement déplacée,
          mais le positionnement de la page reste sur la position originelle de l'ancre)
         */
        // si il n'y a pas eu de modif sur le stand
        if (empty($mp) && empty($ms)) {
            $this->no_modif = true;
        }
        $logo = "L" . $fs->ID . ".gif";
        $logoModif = "L" . $fs->ID . "Modification.gif";

        $this->has_doublon = has_doublon($this->s, $this->arDoublon, FALSE, array(), $this->_duplicateProductService, $this->_cachedBClassProductMap, $this->_cachedScenarioFullBeanMap);

        ////////////////////////////////////////////////////////////////////
        ob_start();
        ?>
        <script type="text/javascript">
            //<![CDATA[
            tabID_soc = new Array();
            tabID_soc[0] = '<?= $this->s ?>';
            document.getElementById('maDivMobileEntete').style.position = 'absolute';
            //]]>
        </script>
        <form name="form_comp" id="form_comp" action="index.php" method="post">
            <input type="hidden" name="s" value="<?= $this->s ?>"/>
            <input type="hidden" name="w" value="<?= $this->w ?>"/>
            <input type="hidden" name="droit" value="<?= $this->droit ?>"/>
            <input type="hidden" name="valide" value=""/>
            <input type="hidden" name="invalide" value=""/>
            <input type="hidden" name="laction" value=""/>
            <input type="hidden" name="is_annulation" value=""/>
            <input type="hidden" name="definitif" value="0"/>
            <input type="hidden" name="no_mail" value="0"/>
            <input type="hidden" name="no_date" value="0"/>
            <input type="hidden" name="droit_chk" value="0"/>
            <input type="hidden" name="MAJ2010" value="0"/>
            <table border="1" cellpadding="10" cellspacing="0" style="border:1px solid #C0C0C0;border-collapse:collapse;width:90%;text-align:center;" id="tableComparaison">
                <tr style="background-color:#F8F8F8;font-weight:bold;">
                    <td style="text-align:center;width:2%;">
                        ID
                        <a name="prod_<?= $idAnticipe ?>" id="prod_<?= $idAnticipe ?>" ></a>
                    </td>
                    <td style="text-align:center;width:39%;">
                        Fiche Société&nbsp;<span style="color:#DF0D0D;">(<?= $nbProdAvantModif ?>)</span>
                    </td>
                    <td style="text-align:center;width:39%;">
                        Modifications&nbsp;<span style="color:#DF0D0D;">(<?= $nbProdApresModif ?>)</span>
                    </td>
                    <td style="text-align:center;">
                        Vidéos/IDP
                    </td>
                </tr>
                                    <?php
                                    if ($ms->ModifLogo == 1) {
                                        echo $this->getSocCompLine('logo', $logo, $logoModif, $fs->ID);
                                    } else {
                                        echo $this->getSocSingleLine('logo', $logo, $fs->ID);
                                    }
                                    // construction de la partie haute du tableau sur les infos société
                                    foreach ($this->arSocCompField AS $k) {
                                        if ($ms->$k == null) {
                                            $v = $fs->$k;
                                            $line = $this->getSocSingleLine($k, $v);
                                        } else {
                                            $line = $this->getSocCompLine($k, $fs->$k, $ms->$k, $fs->ID);
                                        }
                                        echo $line . "\n";
                                    }
                                    $i = 0;
                                    foreach ($tabProdByGroup as $idGroup => $groupData) {
                                        if (is_array($groupData['products']) && count($groupData['products']) > 0) {
                                            ?>
                        <tr style="background:#D8D8D8;color:#6E6E6E;font-weight:bold;text-align:left;font-size:15px">
                            <td colspan="2"><?= $groupData['nameEn'] . ' (' . count($groupData['products']) ?> produits)</td>
                            <td colspan="4">
                        <?php // Lien client du groupe
                        if (FALSE === empty($groupData['urlCustomerGroup'])):
                            ?>
                                    <a href="<?php
            $url = trim($groupData['urlCustomerGroup']);
            if (mb_strpos($url, 'http://', 0, PROJECT_CHARSET) !== 0) {
                $url = 'http://' . $url;
            }

            echo htmlentities($url, ENT_COMPAT, PROJECT_CHARSET)
                            ?>" target="_blank">
                                        Lien groupe du client
                                    </a>
                        <?php endif; ?>
                            </td>
                        </tr>
                        <?php // Noms des groupes dans toutes les langues ?>
                        <tr style="background:#D8D8D8;color:#6E6E6E;font-weight:bold;text-align:left;font-size:15px">
                            <td colspan="5">
                                <table style="margin: initial">
                        <?php foreach (array('En', 'Fr', 'De', 'Es', 'It') as $language) { ?>
                                        <tr>
                                            <td><img src="<?= ComparaisonParam::IMG_URL_BASE() . '/2ai/flag-' . $language . '.gif' ?>"></td>
                                            <td style="padding: 3px"><?= $groupData['name' . $language] ?></td>
                                            <td>
                            <?php if ($language === 'En' && TRUE === $groupData['isGenericGroupName']) { ?>
                                                    <span style="font-weight: bold">
                                                        (<?=
                                Application::getIocComponent('LabelManager')->translate('bo_productGroupNames_generic', WebContextManagerImpl::getLanguage(), WebContextManagerImpl::getSiteCommonId());
                                ?>)
                                                    </span>
                            <?php } ?>
                                            </td>
                                        </tr>
                        <?php } ?>
                                </table>
                            </td>
                        </tr>
                        <?php
                    }
                    foreach ($groupData['products'] as $order => $resOrdre) {
                        // construction de la partie basse du tableau sur les infos produits
                        //foreach( $tabIdProd AS $resOrdre ){
                        $id = $resOrdre->ID;
                        //$idAnticipe = array_shift($listeDesId); //attention ID du prochain produit (pour la gestion des ancres)
                        $sortie = $this->getProdCompLine($lp[$id], $mp[$id], $objMenu);
                        $couleurFond = ($resOrdre->VisibleEnLigne == '0' || $resOrdre->online === '0') ? 'style="background-color:#DDDDDD"' : '';
                        if ($sortie) {
                            // On masque les caracteres '§' à l'affichage.
                            $sortie = $this->_textCleaningHelper->removeSectionSign($sortie);
                            $i++;
                            ?>
                                                <tr id="ligne_<?= $i ?>" <?= $couleurFond ?>>
                                <td class='permanent' style="background-color: rgb(248, 248, 248); font-weight: bold; color: rgb(192, 192, 192);"><?php echo ($order + 1); ?></td>
                                <td class='permanent' id='header' style="display: none" colspan="5">
                                    <button class="BIcon toggle_trigger close" style="width: 24px;height: 24px;vertical-align: middle;background-position: -408px -32.5px;"></button>
                                    ID Produit: <?= $lp[$id]->ID ?>
                                </td>

                                                        <?= $sortie ?>
                            </tr>
                    <?php
                }
            }
        }
        $renderHtml = ob_get_clean();
        $renderHtml .= $this->getHtml_FinTableComparaison();
        return $renderHtml;
    }

    /**
     * Retourn le code html du bas du tableau de comparaison avec le bloc "vider les idp" et les boutons de validation
     * @return string
     */
    public function getHtml_FinTableComparaison() {
        $renderHtml = '';
        if (TRUE == $this->renderHtml) {
            $og = &ComparaisonParam::objGlobal();
            $ordre_langues = ComparaisonParam::ordre_langues(TRUE);
            $lstParamActionModif = "?s=" . $this->s . "&w=" . $this->w . "&droit=" . $this->droit . "&envoyer_mail=1";

            // Bloc qui définit si les boutons de l'interface doivent être actifs ou pas.
            $disabledButton = '';
            if($this->has_doublon) {
                $validateClick = 'onClick="openDuplicatePopup()"';
            } else {
                $validateClick = 'onClick="validerAll()"';
            }

            $cancelAllClick = 'onClick="annule_tout();"';
            $sendEmailClick = 'onClick="redirect_mail(\'' . ComparaisonParam::URL_BASE() . '/restricted/FicheSociete_ActionModif.php' . $lstParamActionModif . '&onlyMail=1\');"';
            $deleteRefusedProductClick = 'onClick="delete_refused_product('. $this->s . ');"';
            // Si l'utilisateur est pas un outsourceur, on désactive les boutons de sousmission du formulaire.
            if (TRUE === $this->_signatureVeService->isOutsourcing($this->_veUser)) {
                $disabledButton = ' disabled="disabled"';
                $validateClick = '';
                $cancelAllClick = '';
                $sendEmailClick = '';
                $deleteRefusedProductClick = '';
            }

            $maj2010Checked = "";
            $maj2010Disabled = "";
            if ($this->annonceur['MAJ2010'] == '1') {
                $maj2010Checked = 'checked="checked"';
                $maj2010Disabled = 'disabled="disabled"';
            } else {
                $tabSocState = getEtatSociete($this->s);
                $tabEtat = explode('_', $tabSocState);
                $authorsProfile = $tabEtat[1];
            }

            ob_start();
            ?>
                <tr>
                    <td style="background-color:#F8F8F8;font-weight:bold;color:#C0C0C0;"></td>
                    <td></td>
                    <td colspan="2">
                        <table>
                            <tr>
                                <td>Vider les IDP de tous les produits</td>
                                <td>
                                    <table style="border-collapse:collapse;border:1px solid #F0F0F0;">
                                        <tr>
                                            <td></td>
            <?php
            foreach ($ordre_langues as $lg_cours) {
                $src = ComparaisonParam::IMG_URL_BASE() . '/2ai/flag-' . $lg_cours . '.gif';
                ?>
                                            <td><img src="<?= $src ?>"/></td>
                <?php
            }
            ?>
                                                    </tr>
                                                    <tr>
                                                        <td><img src="<?= ComparaisonParam::IMG_URL_BASE() ?>/2ai/txt-ok.gif"/></td>
            <?php
            foreach ($ordre_langues as $lg_cours) {
                ?>
                                                            <td><input type="checkbox" name="vider_txt_<?= $lg_cours ?>" id="vider_txt_<?= $lg_cours ?>"/></td>
                <?php
            }
            ?>
                                                    </tr>
                                                    <tr>
                                                        <td><img src="<?= ComparaisonParam::IMG_URL_BASE() ?>/2ai/www-ok.gif"></td>
            <?php
            foreach ($ordre_langues as $lg_cours) {
                ?>
                                                            <td><input type="checkbox" name="vider_www_<?= $lg_cours ?>" id="vider_www_<?= $lg_cours ?>"/></td>
                <?php
            }
            ?>
                                                    </tr>
                                                </table>
                                            </td>
                                            <td><input type="button" onClick="vider_idp();" value="Vider tous"/></td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                        <br/>
                        <div class="expand-reduce-all">
                            <div class="expand-all">
<!--                                <button class="BIcon toggle_trigger close" style="width: 24px;height: 24px;vertical-align: middle;background-position: -408px -32.5px;"></button>-->
                                <button title='Tout developper'><i class="fa fa-expand" aria-hidden="true"></i></button>
                            </div>
                            <div class="reduce-all">
<!--                                <button class="BIcon toggle_trigger close" style="width: 24px;height: 24px;vertical-align: middle;background-position: -408px -32.5px;"></button>-->
                                <button title='Tout reduire'><i class="fa fa-compress" aria-hidden="true"></i></button>
                            </div>
                        </div>
                        <div class="cadreComparaison">
                            <br/>
            <?= getListeDesCaracSpe() ?>
                            <br/><br/>
                        </div>
                        <br/>
                        <div class="cadreComparaison">
                            <table style="width:100%;margin-top:15px;margin-bottom:10px;text-align:center">
                                <tr>
                                    <td style="width:5%;text-align:center;">
                                    </td>
                                    <td class="cadreComparaisonButtons"  style="width:30%;text-align:center;">
                                        <table style="width:100%;margin-top:15px;margin-bottom:10px;">
                                            <tr>
                                                <td style="width:30%;text-align:center;">
                                                    <input type="button" title="Valider les modifications" name="valider_nomail" <?=$validateClick?> value="Valider" style="width:110px;height:30px;" <?=$disabledButton?> />
                                                </td>
                                                <td style="width:70%;text-align:left;">
                                                    <input type="checkbox" id="validerEmail" name="validerEmail"/><span style="text-align: center;">EMail</span><br />
                                                    <input type="checkbox" id="validerDroit" name="validerDroit"/><span style="text-align: center;">Basculer sur droit=on</span><br />
                                                    <input type="checkbox" id="validerDate" name="validerDate" checked=true/><span style="text-align: center;">Date de MAJ</span><br />
                                                    <input type="checkbox" id="validerMaj2010" name="validerMaj2010" <?= $maj2010Checked ?> <?= $maj2010Disabled ?>/><span style="text-align: center;">MAJ full</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td style="width:20%;text-align:center;">
                                        <input type="button" name="envoi_mail" <?=$sendEmailClick?> value="Envoyer un mail" <?=$disabledButton?> />
                                    </td>
                                    <td style="width:20%;text-align:center;">
                                        <input type="button" id="annuler_tout" name="annuler" value="Annuler tout" <?=$cancelAllClick?> <?=$disabledButton?> />
                                    </td>
                                    <td style="width:20%;text-align:center;margin-right: 120px;">
                                    <?php if (TRUE === $this->_isClientModification): ?>
                                        <input type="button" id="delete_refused_product_button" name="delete_refused" value="Supprimer produit non éligible" style="width:150px;height:40px; white-space: normal;word-wrap: break-word;" <?=$deleteRefusedProductClick?> <?=$disabledButton?> />
                                    <?php  endif; ?>
                                    </td>
                                    <td style="width:5%;text-align:center;"></td>
                                </tr>
                            </table>
                        </div>
                    </form>
                    <script type="text/javascript">
                        //<![CDATA[
                        var valide = new Array(<?= "'" . stripslashes(nl2br2(join("','", $this->valide))) . "'" ?>);
                        var invalide = new Array(<?= "'" . stripslashes(nl2br2(join("','", $this->invalide))) . "'" ?>);
                        var bloque = new Array(<?= "'" . stripslashes(nl2br2(join("','", $this->bloque))) . "'" ?>);
                        var nb_champ = document.forms["form_comp"].elements.length;
                        var reg_marque = new RegExp("_", "g");
                        for (var i = 0; i < nb_champ; i++) {
                            var id_champ = document.forms["form_comp"].elements[i].id;
                            if (id_champ.indexOf("marque_") >= 0) {
                                var tab_decoupe = id_champ.split(reg_marque);
                                var id_prod = tab_decoupe[tab_decoupe.length - 1];
                                resize_champ_marque(id_prod);
                            }
                        }

                        //]]>
                    </script>
                        <?php
                        $this->form_idp();
                        $renderHtml = ob_get_clean();
                    }
                    return $renderHtml;
                }

    /**
     * Retourne le code html affichant la ligne mobile sur la fiche de comparaison
     * Utilise ListeModifStand.class.php
     * @param int $s l'id de la société à traiter.
     * @return string
     */
    public function getHtml_DivMobile($s) {
        $obj = new ListeModifStand(1, $s);
        $avec_bloque = true;
        $divHTML = $obj->getHtml_divMobileCompare($avec_bloque, true);
        $maDiv = new DivMobile(2, 25, $divHTML, 0, 0, "maDivMobileEntete", 1, "100%", "140", "#FFFFFF", "document.body", "scroll", "scroll", 0, 0, 0, "0", "0", "0");
        $script_div = $maDiv->FonctionsJS();
        $html_div = $maDiv->AfficheDiv();
        return $script_div . "\n" . $html_div;
    }

    /**
     * Retourne le code html contenu dans les balises head
     * @return string
     */
    public function getHtml_head() {
        global $__GLOB__;
        $og = &ComparaisonParam::objGlobal();
        $societe_cl = $this->getSociete($this->s);
        $w2ai = ComparaisonParam::w2ai();
        $l = $og->GetVar('l');
        $profil = 'comp';
        $base_url = ComparaisonParam::URL_BASE();
        ob_start();
?>
        <head>
            <title>Comparaison de fiches societes.</title>
            <meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>"/>
            <link rel="stylesheet" href="<?= $base_url ?>/restricted/FicheSociete_Style.css" type="text/css"/>
            <link rel="stylesheet" href="<?= $base_url ?>/restricted/FicheSocieteComparaison/CompareModifStand.tpl.css" type="text/css"/>
            <link rel="stylesheet" href="<?= $base_url ?>/restricted/css/idptext-rewrite.tpl.css" type="text/css"/>
            <script type="text/javascript" src="<?= $base_url ?>/scripts/win_utils.js"></script>
            <script type="text/vbscript" src="<?= $base_url ?>/restricted/vbs/virtualexpo.vbs.php"></script>
            <script type="text/javascript" src="<?= $base_url ?>/restricted/societe.js.php?refcat=&l=<?= $l ?>&idproduit=&s=<?= $this->s ?>&Nom=<?= rawurlencode($societe_cl->nom) ?>&motcle=&source=0"></script>
            <script type="text/javascript" src="<?= $base_url ?>/restricted/XmlHttpGen.js"></script>
<?php
            $s = $this->s;
            $w = $this->w;
            $droit = $this->droit;
            global $profil;
            $profil = 'comp';
            $fiche_comparaison = 1;
            include_once("/home/dirind/www/" . $og->SITE_NAME() . "/restricted/FicheSociete.js.php");
?>
            <script type="text/javascript">
                //<![CDATA[
                //on affiche la page en plein écran
                plein_ecran();
                /**
                 * Fonction qui permet de recharger une image après modification via l'interface de retouche photo
                 */
                window['reload_image'] = function reload_image(num_img, type, info, color, smallImage, mediumImage) {
                    var now = new Date();
                    var id_image;
                    if (info == "Modification") {
                        if (type == 'logo')
                            id_image = "img_" + num_img + info;
                        else
                            id_image = "img_" + num_img + info + "_1__";
                    }
                    else
                        id_image = "img_" + num_img;

                    var rep;
                    var ext;
                    if (type == 'logo') {
                        rep = 'logo';
                        ext = 'gif';
                    }
                    else {
                        rep = 'photo';
                        ext = 'jpg';
                    }

                    if (mediumImage) {
                        var url = '<?= ComparaisonParam::getUrlImg() ?>' + mediumImage;
                    } else {
                        var url = '<?= ComparaisonParam::IMG_URL_BASE() ?>/' + rep + "-p/" + num_img + info + "." + ext;
                    }
                    url += "?r=" + now.getTime();

                    if (document.getElementById(id_image))
                        document.getElementById(id_image).src = url;

                    if (info == "Modification" && type == 'photo') {
                        // change the color for Changer la photo link
                        id_link = "chgImage_" + num_img;
                        prev_color = "";

                        if (document.getElementById(id_link))
                        {
                            prev_color = document.getElementById("hidden_" + num_img).innerHTML;
                            document.getElementById("hidden_" + num_img).innerHTML = color;
                            document.getElementById(id_link).style.color = color;
                        }
                        // change the color of Gima
                        if (document.getElementById("id_gima"))
                        {
                            if (prev_color.toLowerCase() != color.toLowerCase()) // no changes
                            {

                                nb_img_correct = nbprod * ratio_gima;
                                if (prev_color.toLowerCase() == "#ff0000" && color.toLowerCase() == "#0000ff") {
                                    nb_img_correct++;
                                }
                                else if (prev_color.toLowerCase() == "#0000ff" && color.toLowerCase() == "#ff0000") {
                                    nb_img_correct--;
                                }
                                ratio_gima = nb_img_correct / nbprod;

                                if (ratio_gima >= 0.5)
                                    document.getElementById("id_gima").style.color = "#0000FF";
                                else {
                                    pbGima = document.getElementById("id_gima").style.color;
                                    if (pbGima.toLowerCase() != '#bbbbbb')
                                        document.getElementById("id_gima").style.color = "#FF0000";
                                }

                            }
                        }
                    }
                    try {
                        var i = document.getElementById('img_' + num_img + '__NVP_PHOTO').src.indexOf("/", 7);
                        var limg = document.getElementById('img_' + num_img + '__NVP_PHOTO').src.substr(i);
                        if (limg == '<?= ComparaisonParam::IMG_URL_BASE() ?>/2ai/checkred.gif') {
                            valide_invalide(num_img + '__NVP_PHOTO', document.getElementById('img_' + num_img + '__NVP_PHOTO'));
                            var reg = new RegExp("aucune", "g");
                            document.getElementById('NVP_PHOTO_td_' + num_img).innerHTML = document.getElementById('NVP_PHOTO_td_' + num_img).innerHTML.replace(reg, '');
                        }
                    }
                    catch (e) {
                    }
                    window.focus();
                }

                /**
                 * Ouvre la popup de modification de l'image du produit
                 */
                function modif_image(prod, soc, droit) {
                    if (prod.indexOf('L') == 0)
                        typeImage = 'logo';
                    else
                        typeImage = 'photo';
                    var url = '/restricted/FicheSociete_ModifImageProduit.php?prod=' + prod + '&s=<?= $this->s ?>&w=<?= $this->w ?>&type_image=' + typeImage + '&droit=' + droit<?= (empty($_REQUEST['AFFICH_REPORT']) ? '' : '+"&AFFICH_REPORT=' . $_REQUEST['AFFICH_REPORT'] . '"'); ?>;
                    var popup_produit = window.open(url, 'photoproduit_' + prod, 'width=1000 height=800 toolbars=no,scrollbars=yes');
                    popup_produit.focus();
                }

                /**
                 * Ouvre la popup de zoom sur l'image
                 */
                function zoom(limg) {
                    var url = "/restricted/FicheSocieteComparaison/zoomphoto.php?img=" + limg<?= (empty($_REQUEST['AFFICH_REPORT']) ? '' : '+"&AFFICH_REPORT=' . $_REQUEST['AFFICH_REPORT'] . '"') ?>;
                    var fenetre = window.open(url, "zoom", "scrollbars=no,menubar=no,directories=no,scrollbars=yes,resizable=yes" + centered_param(1100, 800));
                    fenetre.focus();
                }
                /**
                 * Ouvre la popup de zoom sur l'image
                 */
                function zoomImage(prod) {
                    var r = recupere_id_prod(prod);
                    preview_image(r[0], r[1], r[2]);
                }
                /**
                 * Ouvre la popup de modification de l'image du produit
                 */
                function recadre_image(prod, soc, droit) {
                    if (prod.indexOf('L') == 0) {
                        typeImage = 'logo';
                        url = "/restricted/FicheSociete_ImageProduitRecadrer.php?directRecadrer=1&todo=recadrer&prod=" + prod + "&type_image=" + typeImage + "&s=<?= $this->s ?>&w=<?= $this->w ?>&droit=<?= $this->droit ?>&profil=&actionDirecte=1";
                    }
                    else {
                        var idProduit = prod.replace('Modification', '');
                        typeImage = 'photo';
                        url = "/restricted/FicheSociete_CropImage.php?directRecadrer=1&todo=recadrer&prod=" + idProduit + "&type_image=" + typeImage + "&s=<?= $this->s ?>&w=<?= $this->w ?>&droit=<?= $this->droit ?>&profil=&actionDirecte=1";
                    }
                    var popup_produit = window.open(url, 'recadreproduit_' + prod, 'width=1050, height=730, toolbars=no, scrollbars=yes');
                    popup_produit.focus();
                }
                /**
                 * Ouvre la popup de preview sur l'image
                 */
                function preview_image(prod, soc, droit) {
                    if (prod.indexOf('L') == 0) {
                        zoom(prod);
                    }
                    else {
                        var params = "";
                        if (-1 == prod.indexOf('Modification')) {
                            params += "&original=1"
                        }
                        var idProduit = prod.replace('Modification', '');
                        typeImage = 'photo';
                        url = "/restricted/FicheSociete_PreviewImage.php?prod=" + idProduit + "&type_image=" + typeImage + "&s=<?= $this->s ?>&w=<?= $this->w ?>&droit=<?= $this->droit ?>&profil=&actionDirecte=1" + params;
                        var popup_produit = window.open(url, 'previewproduit_' + prod, 'width=970, height=672, toolbars=no,scrollbars=yes');
                        popup_produit.focus();
                    }

                }

                    /**
                     * Enregistre le champ marque (ajax)
                     */
                    function valide_marque(id_produit) {
                        var marque_prod = document.getElementById("marque_" + id_produit).value;
                        resize_champ_marque(id_produit);
                        var xmlhttp = xmlhttp_gen();
                        var url = '/restricted/FicheSociete_EnregistreInfo.php?type=Marque&val=' + encodeURIComponent(marque_prod) + '&p=' + id_produit + '&s=<?= $this->s ?>&w=<?= $this->w ?>&profil=comp';
                        xmlhttp.open("get", url, true);

                        xmlhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
                    xmlhttp.onreadystatechange = function () {
                        var ready = false;
                        if ((xmlhttp.readyState == 4 || xmlhttp.readyState == 0) && xmlhttp.status == 200)
                            ready = true;
                        return ready;
                    };
                    xmlhttp.send(null);
                }

                    /**
                     * Enregistre le champ référence (ajax)
                     */
                    function set_reference_data(id_produit,scenarioId) {
                        var ref_prod = document.getElementById("ref_" + id_produit).value;
                        var xmlhttp = xmlhttp_gen();
                        var url = '/restricted/FicheSociete_EnregistreInfo.php?type=Ref&val=' + encodeURIComponent(ref_prod) + '&p=' + id_produit+'&scenarioId=' +scenarioId+ '&s=<?= $this->s ?>&w=<?= $this->w ?>&profil=comp';
                        xmlhttp.open("get", url, true);

                        xmlhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
                    xmlhttp.onreadystatechange = function () {
                        var ready = false;
                        if ((xmlhttp.readyState == 4 || xmlhttp.readyState == 0) && xmlhttp.status == 200)
                            ready = true;
                        return ready;
                    };
                    xmlhttp.send(null);
                }

                /**
                 * Ouvre une popup avec la liste des catégories
                 */
                function liste_cat(id_produit, langue, dr) {
                    var url = "/restricted/FicheSociete_ListeCat.php?s=<?= $this->s ?>&w=<?= $this->w ?>&droit=" + dr + "&prod=" + id_produit + "&langue=" + langue<?= (empty($_REQUEST['AFFICH_REPORT']) ? '' : '+"&AFFICH_REPORT=' . $_REQUEST['AFFICH_REPORT'] . '"') ?>;
                    var fenetre = window.open(url, "cat_22622", "width=500 height=300" + centered_param(500, 300));
                    fenetre.focus();
                }
                function Afficher_Produit(langue, IDprod, From, droit) {
                    <?php $passW2ai = makeW2aiSoc($societe_cl->PWD); ?>
                    var url = "/restricted/FicheSociete_ModifIDP.php?droit=" + droit + "&s=<?= $this->s ?>&w=<?= $passW2ai ?>&from=" + From + "&idprod=" + IDprod + "&lg_prem=" + langue<?= (empty($_REQUEST['AFFICH_REPORT']) ? '' : '+"&AFFICH_REPORT=' . $_REQUEST['AFFICH_REPORT'] . '"') ?>;
                    var detail = window.open(url, 'detail_1', 'scrollbars=1' + centered_param(600, 800));
                    detail.focus();
                }


                function fonction_Recherche_Langue(nb) {
                <?php
                    #DefParam Construction de l'url de la popup.
                    $scenarioPopupParams = array(
                        'lang' => LanguageEnum::FR, // Note: on force l'affichage du scenario-backoffice en Fr (Cf. #31889).
                        'profile' => $this->_encryptedScenarioPopupProfile
                    );

                    $urlHelper = Application::getIocComponent('UrlHelper');
                    $baseUrl = $urlHelper->getBaseUrlForSiteLang(LanguageEnum::getDefault(), WebContextManagerImpl::getSiteId(), "secure", "https");
                    $scenarioPopupUrl = $baseUrl . '/scenario-backoffice/popups/scenario.xhtml?' . http_build_query($scenarioPopupParams);
                ?>

                    var url = '<?= $scenarioPopupUrl ?>&productId=' + nb + '&targetOrigin=' + window.location.origin;
                    var recherche = window.open(url, 'recherche_' + nb, 'width=760,height=700,menubar=no,directories=no,location=no,scrollbars=yes,resizable=yes');
                    recherche.focus();

                    // Lorsque la popup signale la modification du produit, on recharge la page courante.
                    window.addEventListener('message', function (event) {
                        if ('productSaved' === event.data) {
                            window.location.reload();
                            recherche.close();
                        }
                    }, false);
                }

                function valide_invalide_deForce(identifiant, img, valide) {
                    var limg = img.src;
                    if (valide) {
                        if (limg == '<?= ComparaisonParam::IMG_ROUGE() ?>')
                            valide_invalide(identifiant, img);
                    }
                    else {
                        if (limg == '<?= ComparaisonParam::IMG_VERT() ?>')
                            valide_invalide(identifiant, img);
                    }
                }

                function hasSameKW(productID1, productID2) {
                    for (a in (languages = ["<?= implode('","', Application::getAllLanguage()) ?>"])) {
                        if ($('#prod' + languages[a] + 'Sing_' + productID1).val() != $('#prod' + languages[a] + 'Sing_' + productID2).val()) {
                            return false;
                        }
                    }
                    return true;
                }

                function valide_invalide(identifiant, img) {
                    for (var j = 0; j < bloque.length; j++) {
                        if (bloque[j] == identifiant) {
                            return;
                        }
                    }
                    if (img.src == '<?= ComparaisonParam::IMG_VERT() ?>') {
                        $('input[name*="newSuggested_"]').val('0');
                        remove(identifiant, valide);
                        invalide.push(identifiant);
                        img.src = '<?= ComparaisonParam::IMG_ROUGE() ?>';
                    }
                    else {
                        $('input[name*="newSuggested_"]').val('1');
                        remove(identifiant, invalide);
                        valide.push(identifiant);
                        img.src = '<?= ComparaisonParam::IMG_VERT() ?>';
                    }
                }

                var old_orange = -1;
                function toOrange(idp) {
                    if (old_orange != -1) {
                        var v = document.getElementById('ligne_' + old_orange);
                        if (v)
                            v.bgColor = '#FFFFFF';
                    }
                    var v = document.getElementById('ligne_' + idp);
                    if (v)
                        v.bgColor = '#FF9600';
                    old_orange = idp;
                }
                function modif_lienidp(idprod, lg, idsoc, idpframe, web, fin_loupe, droit) {
                    var url = "/restricted/FicheSociete_LoupeIDPLien.php?idprod=" + idprod + "&lg=" + lg + "&s=" + idsoc + "&w=<?= $this->w ?>&idpframe=" + idpframe + "&web=" + escape(web) + "&fin_loupe=" + fin_loupe + "&droit=" + droit;
                    var fenetre = window.open(url<?= (empty($_REQUEST['AFFICH_REPORT']) ? '' : '+"&AFFICH_REPORT=' . $_REQUEST['AFFICH_REPORT'] . '"') ?>, "modif_idplien", "menubar=0,location=0,scrollbars=1");
                }
                function vider_idp() {
                    var leForm = document.getElementById("form_comp");
                    var nbElem = leForm.elements.length;
                    var data = "&s=<?= $this->s ?>";
                    var reg = new RegExp("_", "g");
                    var message = "Etes-vous sur de vouloir vider tous: ";
                    for (var i = 0; i < nbElem; i++) {
                        // /!\ exclure les produits non éligibles
                        if (leForm.elements[i].type == "checkbox" && leForm.elements[i].checked) {
                            var decoupe = leForm.elements[i].id.split(reg);
                            if (decoupe[0] == "vider") {
                                data += "&" + leForm.elements[i].id + "=1";
                                if (decoupe[1] == "txt")
                                    message += "\n - les IDP Texte en " + decoupe[2];
                                else
                                    message += "\n - les IDP Lien en " + decoupe[2];
                            }
                        }
                    }
                    if (confirm(message)) {
                        var xmlhttp = xmlhttp_gen();
                        var date = new Date();
                        data += "&r=" + date.getTime();
                        xmlhttp.open("post", "/restricted/FicheSociete_VideIDP.php", false);
                        xmlhttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                        xmlhttp.onreadystatechange = function () {
                            if (xmlhttp.readyState == 4) {
                                if (xmlhttp.responseText != 1)
                                    alert("une erreur s'est produite");
                                else
                                    document.location.reload();
                            }
                        }
                        xmlhttp.send(data);
                    }
                }
                function ouvrir_derniers_mails(soc, assotech) {
                    var to_open = "/private/dernier_mail_action_co.php?societe=" + soc + "&assotech=" + assotech;
                    var fenetre = window.open(to_open, "ouvrir_derniers_mails", "menubar=yes");
                }
                function verif_dernier_mail(soc, assotech) {
                    xmlhttp = xmlhttp_gen();
                    divtab = document.getElementById("td_soc_" + soc);
                    script = "http://di9.<?= make_fin_url($l) ?>/dernier_mail_action_co_test.php?societe=" + soc + "&assotech=" + assotech;
                    xmlhttp.open("get", script, true);
                    xmlhttp.onreadystatechange = function () {
                        if (xmlhttp.readyState == 4) {
                            alert(xmlhttp.responseText);
                            if (xmlhttp.responseText == "non")
                                divtab.innerHTML = xmlhttp.responseText;
                        }
                        else
                            alert(xmlhttp.readyState);
                    }
                    alert(xmlhttp.responseXML.xml);
                    xmlhttp.send(null);
                }
                //]]>
            </script>
<?php
            echo $this->lecteurVideo->getHEAD();
            echo jsAide();
            $__GLOB__->getCSM()->registerScriptFile('/lib/jquery/jquery.js');
            $__GLOB__->getCSM()->registerScriptFile('/lib/jquery/ui/jquery.ui.js');

            $__GLOB__->getCSM()->registerScriptFile('/restricted/FicheSocieteComparaison/comparaison.fun.js');

            $__GLOB__->getCSM()->registerCssFile('/lib/jquery/themes/' . Application::getSiteId() . '/ui.core.css');
            $__GLOB__->getCSM()->registerCssFile('/lib/jquery/themes/' . Application::getSiteId() . '/ui.theme.css');
            $__GLOB__->getCSM()->registerCssFile('/lib/jquery/themes/' . Application::getSiteId() . '/ui.dialog.css');

            // Début gestion des images produits.
            $__GLOB__->getCSM()->registerCssFile('/lib/jquery/plugins/fancybox/jquery.fancybox.css');
            $__GLOB__->getCSM()->registerCssFile('/restricted/css/manageImage.tpl.css');
            $__GLOB__->getCSM()->registerCssFile('/restricted/css/ficheSociete_Preview.tpl.css');
            $__GLOB__->getCSM()->registerCssFile('/lib/jquery/plugins/shiny/css/shinyform.css');
            $__GLOB__->getCSM()->registerCssFile('/ve-commons-statics/css/global/font-awesome.css');

            $__GLOB__->getCSM()->registerScriptFile('/restricted/js/jsonParser.js');
            $__GLOB__->getCSM()->registerScriptFile('/lib/jquery/plugins/shiny/js/jquery.shinyform.js');
            $__GLOB__->getCSM()->registerScriptFile('/lib/jquery/plugins/jquery.form.js');
            $__GLOB__->getCSM()->registerScriptFile('/lib/jquery/plugins/fancybox/jquery.fancybox.js');
            $__GLOB__->getCSM()->registerScriptFile('/restricted/js/manageDialogImage.js');
            $__GLOB__->getCSM()->registerScriptFile('/restricted/js/manageImage.js');
            $__GLOB__->getCSM()->registerScriptFile('/restricted/BackOffice/BView/BViewDefault.js');
            $__GLOB__->getCSM()->registerScriptFile('/restricted/js/info-panel.js');
            $__GLOB__->getCSM()->registerScriptFile('/restricted/js/image-crop.js');
            $__GLOB__->getCSM()->registerScriptFile('/restricted/BackOffice/BPage/BPage.js');

            $__GLOB__->getCSM()->registerHeadVar('strGlobalDefaultTextError', Translate(2421));

            $labelManager = Application::getIocComponent('LabelManager');

            $__GLOB__->getCSM()->registerHeadVar('strGlobalTextBadRatio', $labelManager->translate('Bo_ManageImage_BadRatio', WebContextManagerImpl::getLanguage(), WebContextManagerImpl::getSiteCommonId()));
            $__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_backofficeIcons',$this->backofficeIcons);
            $__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_loading',Translate(1218));
            $__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_frameTitles',$this->frameTitles);
            $__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_onCANCEL',Translate(686));
            $__GLOB__->getCSM()->registerHeadVar('HeadGlobalJsVar_onOK',Translate(816));
            $__GLOB__->getCSM()->registerHeadVar('strGlobalDefaultTextUploadError', Translate(1534));
            $__GLOB__->getCSM()->registerHeadVar('strGlobalTextSelectFile', Translate(416));
            $__GLOB__->getCSM()->registerHeadVar('strGlobalTextUpload', Translate(412));
            $__GLOB__->getCSM()->registerEndEval('previewImageFancybox ', '
                $(document).ready(function(){
                    $("a.fancybox-action").fancybox({
                    "overlayShow" : false,
                    "transitionIn" : "elastic",
                    "transitionOut": "elastic"
                    });
                });
            ');

            include_once Application::getPathBeginning() . '/scripts/headGlobalJsVars.inc.php';
            // Fin gestion des images produits.
?>
            <script type="text/javascript">
                var defaultParameters = {};
                defaultParameters['s'] = '<?= $s ?>';
                defaultParameters['w'] = '<?= $w ?>';
                defaultParameters['language'] = '<?= $l ?>';
                defaultParameters['droit'] = 'ON';
                defaultParameters['profil'] = 'INTERNE';
                defaultParameters['comp'] = true;
            </script>
        </head>
<?php
        return ob_get_clean();
    }

    /**
     * Retourne le code html contenu dans les balises body
     *
     * @return string
     */
    public function getHtml_body() {
        global $html_hasRight, $og;
        $renderHtml = '';
        $og = &ComparaisonParam::objGlobal();
        $bodyBgColor = $noarch ? 'background-color:#F8F8F8;' : '';

        $objMenu = new DivClicDroit("MenuDroit", 150, "#FFFFFF", "dashed", "2", "#000000", "itemMenu", "itemMenuOn");
        $objMenu->AddItem("Aperçu", "menu_preview", "itemAppercu");
        $objMenu->AddItem("Recadrer", "menu_recadrer", "itemRecadrer");
        $this->objMenu = $objMenu;
        // Clic Droit sur les images de gauche
        $objMenu2 = new DivClicDroit("MenuDroit2", 150, "#FFFFFF", "dashed", "2", "#000000", "itemMenu", "itemMenuOn");
        $objMenu2->AddItem("Aperçu", "menu_preview", "itemAppercuLeft");
        $this->objMenu2 = $objMenu2;
        $html_tableComparaison = $this->getHtml_tableComparaison($objMenu);
        if (TRUE == $this->renderHtml) {
            $html = '';

            // Clic Droit sur les images
            $html.='
        <a name="top"></a>
        ' . helpZoneAffichage::getHtmlBoutonsOnOff() . '
        <br/><br/><br/>';

            $html .= $objMenu->PrintDiv();
            $html .= $objMenu2->PrintDiv();
            //div mobile
            $html .= $this->getHtml_DivMobile($this->s);
            // si il n'y a pas eu de modif on affiche un message ( on ne le sait qu'après getHtml_tableComparaison)
            if ($this->no_modif) {
                $html = $this->getHtml_MessageNoModif();
            } else {
                $html .= $this->getHtml_Manufacturer();
                $html .= $this->getHtml_NbPDFComPresse();
                $html .= $this->getHtml_ServiceImpossible();
                $html .= $html_tableComparaison;
                $html .= $this->lecteurVideo->getLecteurVideoBody();
            }
            $html .= $html_hasRight;
            $html.=initAide(false);
            ob_start();
            ?>
            <body style="text-align:center;<?= $bodyBgColor ?>">
                <div id="ActionCoDialog" style="background: #FFFFFF;"></div>
                <div id="ladivhelpforBtn" style="border:2px dotted #000000;background-color:#FFFFFF;text-align:left;margin:auto;width:450px;visibility:hidden;position:absolute;padding-left:5px;padding-right:5px;"></div>
                <div id="ladivhelpforactco" style="overflow: auto; border:2px dotted #000000;background-color:#FFFFFF;text-align:left;margin:auto;width:700px;visibility:hidden;position:absolute;padding-left:5px;padding-right:5px;z-index:2;"></div>
                <script type="text/javascript">
                    //<![CDATA[
                    document.body.onmousemove = get_position;
                    //]]>
                </script>
                <br/><br/><br/><br/><br/><br/><br/><br/><br/>
            <?php
            echo $html;
            ?>
            </body>
            <?php
            $renderHtml = ob_get_clean();
        }
        return $renderHtml;
    }

    public function getHtml_Manufacturer() {
        if ($this->annonceur['FabriRevend'] == "Fabricant/Revendeur") {
            return '<p style="color:#DE0201;text-align:center;font-weight:bold">' . Translate(1756, $this->l) . '</p>';
        }
    }

    /**
     * Retourne le code html correspondant au message indiquant qu'il n'y a pas eu de modif sur la societe
     * @return string
     */
    public function getHtml_MessageNoModif() {
        $og = &ComparaisonParam::objGlobal();
        if (file_exists('/home/dirind/www/logs/FicheSocieteComparaison/archives/fiche_' . $og->SITE_ID() . '_' . $this->s . '.html')) {
            $derModif = '<a href="' . ComparaisonParam::URL_BASE() . '/restricted/FicheSocieteComparaison/archives/fiche_' . $og->SITE_ID() . '_' . $this->s . '.html">Voir les dernieres modif</a>';
        } else {
            $derModif = '';
        }
        ob_start();
        ?>
        <table id="noModif" style="width:90%;border:1px solid #c0c0c0;border-collapse:collapse;text-align:center;" cellpadding="10" cellspacing="0">
            <tbody>
                <tr>
                    <td style="height:300px;vertical-align:middle;text-align:center;">
                        <h2>La société n'a pas été modifiée par le client</h2><br/><?= $derModif ?><br/><br/>
                        <a href="<?= ComparaisonParam::URL_BASE() ?>/restricted/FicheSociete.php?s=<?= $this->s ?>&amp;w=<?= $this->w ?>&amp;droit=<?= $this->droit ?>">Retour</a>
                    </td>
                </tr>
            </tbody>
        </table>
        <?php
        return ob_get_clean();
    }

    /**
     * Crée le formulaire utile a l'affichage de la popup de visualisation des IDPs
     */
    public function form_idp() {
        ?>
        <form name="redirect_form" method="post" target="_blank">
            <input type="hidden" name="IDV" value=""/>
            <input type="hidden" name="idvisite" value=""/>
            <input type="hidden" name="l" value=""/>
            <input type="hidden" name="c" value=""/>
            <input type="hidden" name="s" value=""/>
            <input type="hidden" name="RefCat" value=""/>
            <input type="hidden" name="TypeDem" value=""/>
            <input type="hidden" name="URL" value=""/>
            <input type="hidden" name="ID" value=""/>
            <input type="hidden" name="IDProduit" value=""/>
            <input type="hidden" name="SourceType" value=""/>
            <input type="hidden" name="idp_frameset" value=""/>
        </form>
        <?php
    }

    /**
     * Initialisation du tableau annonceur
     */
    public function initAnnonceur() {
        global $SITE_LABEL, $SITE_ID, $__GLOB__;
        if ($this->annonceur == false) {
            $sql_query = "
        SELECT DISTINCT
        a.SiteWebEn,
        a.SiteWebFr,
        a.SiteWebDe,
        a.SiteWebEs,
        a.SiteWebIt,
        a.SiteWebZh,
        a.SiteWebJa,
        a.SiteWebRu,
        a.SiteWebPt,
        a.RefFiche,
        a.StatuCom,
        a.StatuTech,
        a.AssoTech,
        a.CatDefSite,
        a.dossier,
        a.URLNews,
        a.URLSalon,
        a.MAJ2010,
        a.FabriRevend,
        IF ( a.ServiceImpossibleIDPTexte IS NULL OR a.ServiceImpossibleIDPTexte  < (NOW()- INTERVAL 1 YEAR),1,0) as problemeDateIDPTexte,
                a.ServiceImpossibleIDPTexte,
        IF ( a.ServiceImpossibleIDPLien IS NULL OR a.ServiceImpossibleIDPLien  < (NOW()- INTERVAL 1 YEAR),1,0) as problemeDateIDPLien,
                a.ServiceImpossibleIDPLien,
        IF ( a.ServiceImpossiblePDF IS NULL OR a.ServiceImpossiblePDF < (NOW()- INTERVAL 1 YEAR), 1, 0) as problemeDatePDF,
                a.ServiceImpossiblePDF,
        IF ( a.ServiceImpossibleVideo IS NULL OR a.ServiceImpossibleVideo  < (NOW()- INTERVAL 1 YEAR),1,0) as problemeDateVideo,
                a.ServiceImpossibleVideo,
        IF ( a.ServiceImpossibleGima IS NULL OR a.ServiceImpossibleGima  < ( NOW()- INTERVAL 1 YEAR ),1,0) as problemeDateGima,
        a.ServiceImpossibleGima,
        IF (  a.ServiceImpossibleOuAcheter IS NULL OR a.ServiceImpossibleOuAcheter < (NOW()- INTERVAL 1 YEAR), 1, 0) AS problemeDateOU,
                a.ServiceImpossibleOuAcheter,
        IF (  a.ServiceImpossibleContactUs IS NULL OR a.ServiceImpossibleContactUs < (NOW()- INTERVAL 1 YEAR), 1, 0) AS problemeDateCONTACT,
                a.ServiceImpossibleContactUs
        FROM
        "  . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs a
        INNER JOIN " . $SITE_ID . ".Societe s ON s.ID = a.RefFiche
        WHERE
        RefFiche='" . $this->s . "' ";
            $sql_result = mysql_load_balanced_query($sql_query);
            if ($sql_result) {
                $__GLOB__->NoteDebug->Comment("$sql_query => " . mysql_num_rows($sql_result));
                $this->annonceur = mysql_fetch_assoc($sql_result);
            } else {
                $__GLOB__->NoteDebug->Comment("$sql_query => " . mysql_error());
            }
        }
    }

    /**
     * Retourne le code html du nb de pdf et de commpress
     * @return string
     */
    public function getHtml_NbPDFComPresse() {
        global $user, $l;
        $dateFrom = date("d/m/Y", strtotime("-1 month"));
        $dateTo = date("d/m/Y");
        $url_nb_PDF = ComparaisonParam::URL_BASE() . '/restricted/PDFList.php?s=' . $this->s . '&w=' . $this->w . '&user=' . $user;
        $url_Historique = ComparaisonParam::URL_BASE() . '/restricted/LogActionAnnonceur.inc.php?from=' . $dateFrom . '&to=' . $dateTo . '&user=---&asso_com=---&id_societes=' . $this->s . '&keys=date-user-statuc';
        $html = '
        <div class="cadreComparaison">
            <br/>
            <a target="_blank" style="text-decoration:none;color:#000000;" href="' . $url_nb_PDF . '">
                <span style="font-weight:bold;">Nb PDF</span> : ' . $this->annonceur['NbDePDF'] . '
            </a>
            <br /><br />
            <a target="_blank" style="text-decoration:none;" href="' . $url_Historique . '">
                <span style="font-weight:bold;">Historique des modifications</span>
            </a>
            <br/><br/>
        </div>';
        return $html;
    }

    /**
     * code html du bloc "Services impossibles à récupérer
     * @return string
     */
    public function getHtml_ServiceImpossible() {
        global $__GLOB__;

        $nbIDP = 0;
        $nbIDPLien = 0;
        $nbPdf = getNbPdfOfSociete($this->s);
        $nbVideo = getNbVideoOfSociete($this->s);
        $nbProd = $this->getNbProdApresModif();
        $nbProdOnlineApresModif = $this->getNbProdOnlineApresModif();
        $nb95Prod = 0.95 * $nbProdOnlineApresModif;

        $listeProd = $this->getListeProduitApresModif($this->s);
        foreach ($listeProd as $idprod => $data) {
            if ($data->IDPTexteEn)
                $nbIDP++;
            if ($data->IDPLienEn)
                $nbIDPLien++;
        }

        $__GLOB__->NoteDebug->Comment("getHtml_ServiceImpossible() \$nbIDP = $nbIDP");
        $__GLOB__->NoteDebug->Comment("getHtml_ServiceImpossible() \$nbIDPLien = $nbIDPLien");
        $__GLOB__->NoteDebug->Comment("getHtml_ServiceImpossible() \$nbPdf = $nbPdf");
        $__GLOB__->NoteDebug->Comment("getHtml_ServiceImpossible() \$nbVideo = $nbVideo");
        $__GLOB__->NoteDebug->Comment("getHtml_ServiceImpossible() \$nbProd = $nbProd");
        $__GLOB__->NoteDebug->Comment("getHtml_ServiceImpossible() \$nb95Prod = $nb95Prod");
        $__GLOB__->NoteDebug->Comment("\$this->annonceur = " . var_export($this->annonceur, true));

        $ServiceImpossibleIDPLien = $this->annonceur['ServiceImpossibleIDPLien'];
        $ServiceImpossibleIDPTexte = $this->annonceur['ServiceImpossibleIDPTexte'];
        $ServiceImpossiblePDF = $this->annonceur['ServiceImpossiblePDF'];
        $ServiceImpossibleGima = $this->annonceur['ServiceImpossibleGima'];
        $ServiceImpossibleVideo = $this->annonceur['ServiceImpossibleVideo'];

        $ratio_gima = $this->getRatioGima($this->s);

        $tmp = explode(' ', $ServiceImpossibleGima);
        $tmp = explode('-', $tmp[0]);
        if (checkdate(intval($tmp[1]), intval($tmp[2]), intval($tmp[0])))
            $ServiceImpossibleGima = $tmp[2] . ' / ' . $tmp[1] . ' / ' . $tmp[0];
        else
            $ServiceImpossibleGima = '';
        if ($ratio_gima >= 0.5) {
            $styleGima = 'color:#0000FF;';
        } elseif ($this->annonceur['problemeDateGima'] == 0) {
            $styleGima = 'color:#BBBBBB;';
        } else {
            $styleGima = 'color:#FF0000;font-style:bold;';
        }

        echo '<script type="text/javascript">nbprod = ' . $nbProd . '; ratio_gima = ' . $ratio_gima . ';</script>';

        $tmp = explode(' ', $ServiceImpossibleVideo);
        $tmp = explode('-', $tmp[0]);
        if (checkdate(intval($tmp[1]), intval($tmp[2]), intval($tmp[0])))
            $ServiceImpossibleVideo = $tmp[2] . ' / ' . $tmp[1] . ' / ' . $tmp[0];
        else
            $ServiceImpossibleVideo = '';
        if ($nbVideo > 0) {
            $styleVideo = 'color:#0000FF;';
        } elseif ($this->annonceur['problemeDateVideo'] == 0) {
            $styleVideo = 'color:#BBBBBB;';
        } else {
            $styleVideo = 'color:#FF0000;font-style:bold;';
        }

        $tmp = explode(' ', $ServiceImpossiblePDF);
        $tmp = explode('-', $tmp[0]);
        if (checkdate(intval($tmp[1]), intval($tmp[2]), intval($tmp[0])))
            $ServiceImpossiblePDF = $tmp[2] . ' / ' . $tmp[1] . ' / ' . $tmp[0];
        else
            $ServiceImpossiblePDF = '';
        if ($nbPdf > 0) {
            $stylePDF = 'color:#0000FF;';
        } elseif ($this->annonceur['problemeDatePDF'] == 0) {
            $stylePDF = 'color:#BBBBBB;';
        } else {
            $stylePDF = 'color:#FF0000;font-style:bold;';
        }


        $tmp = explode(' ', $ServiceImpossibleIDPLien);
        $tmp = explode('-', $tmp[0]);
        if (checkdate(intval($tmp[1]), intval($tmp[2]), intval($tmp[0])))
            $ServiceImpossibleIDPLien = $tmp[2] . ' / ' . $tmp[1] . ' / ' . $tmp[0];
        else
            $ServiceImpossibleIDPLien = '';
        if ($nbIDPLien > 0 and $nbIDPLien >= $nb95Prod) {
            $styleIDPLien = 'color:#0000FF;';
        } elseif ($this->annonceur['problemeDateIDPLien'] == 0) {
            $styleIDPLien = 'color:#BBBBBB;';
        } else {
            $styleIDPLien = 'color:#FF0000;font-style:bold;';
        }

        $tmp = explode(' ', $ServiceImpossibleIDPTexte);
        $tmp = explode('-', $tmp[0]);
        if (checkdate(intval($tmp[1]), intval($tmp[2]), intval($tmp[0])))
            $ServiceImpossibleIDPTexte = $tmp[2] . ' / ' . $tmp[1] . ' / ' . $tmp[0];
        else
            $ServiceImpossibleIDPTexte = '';
        if ($nbIDP > 0 and $nbIDP >= $nb95Prod) {
            $styleIDPTexte = 'color:#0000FF;';
        } elseif ($this->annonceur['problemeDateIDPTexte'] == 0) {
            $styleIDPTexte = 'color:#BBBBBB;';
        } else {
            $styleIDPTexte = 'color:#FF0000;font-style:bold;';
        }

        $str = '
        <div class="cadreComparaison">
            <table style="width:100%;margin-top:5px;margin-bottom:10px;">
                <tbody>
                <tr>
                    <td colspan="6" style="text-align:center;font-weight:bold;height:30px;">Services impossibles à récupérer</td>
                </tr>
                <tr>
                    <td style="text-align:right;' . $styleIDPLien . '">IDP Lien</td>
                    <td style="text-align:center;">
                                                <input type="text" readonly="readonly" value="' . $ServiceImpossibleIDPLien . '" style="background-color:#C0C0C0;"/>
                                        </td>
                    <td style="text-align:right;' . $styleVideo . '">Video</td>
                    <td style="text-align:center;">
                                                <input type="text" readonly="readonly" value="' . $ServiceImpossibleVideo . '" style="background-color:#C0C0C0;"/>
                                        </td>
                    <td style="text-align:right;">';
                if ($nbPdf && $nbPdf > 0) {
                    $str.='<a href="/r/PDFList.php?s=' . $this->s . '&w=' . $this->w . '" target="_blank" class="lienComp" style="' . $stylePDF . '">PDF</a>';
                } else {
                    $str.='<span Title="Pas de PDF en ligne pour cet annonceur" style="' . $stylePDF . '">PDF</span>';
                }
                $str.= '</td>
                    <td style="text-align:center;">
                                                <input type="text" readonly="readonly" value="' . $ServiceImpossiblePDF . '" style="background-color:#C0C0C0;"/>
                                        </td>';
                $str.= '</tr>
                <tr>
                    <td style="text-align:right;' . $styleIDPTexte . '">IDP Texte</td>
                    <td style="text-align:center;">
                                                <input type="text" readonly="readonly" value="' . $ServiceImpossibleIDPTexte . '" style="background-color:#C0C0C0;"/>
                                        </td>
                    <td id="id_gima" style="text-align:right;' . $styleGima . '">Gima</td>
                    <td style="text-align:center;">
                                                <input type="text" readonly="readonly" value="' . $ServiceImpossibleGima . '" style="background-color:#C0C0C0;"/>
                     </td>
                     <td></td>
                     <td></td>';

                $str.= '</tr>
                </tbody>
            </table>
        </div>
        ';

        return $str;
    }

    /**
     * Retourn le code HTML des pictos IDP Lien, Txt et video
     * @param Produit $produit_cl
     * @return unknown
     */
    public function affiche_bloc_video_www_txt($produit_cl) {
        $renderHtml = '';
        if (TRUE == $this->renderHtml) {
            global $l;
            $og = &ComparaisonParam::objGlobal();
            $ordre_langues = ComparaisonParam::ordre_langues(TRUE);
            $imgVideo = $this->getBoutonVideo($produit_cl->ID);
            $compteur = 0;

            // On ajoute en cache la class "BClassProduct" car elle consomme bcp de CPU.
            if (FALSE === $this->_cachedBClassProductMap->containsKey($produit_cl->ID)) {
                $bClassProduct = new BClassProduct($produit_cl->ID);
                $this->_cachedBClassProductMap->add($produit_cl->ID, $bClassProduct);
            }

            // On récupère l'objet du cache local.
            $bClassProduct = $this->_cachedBClassProductMap->get($produit_cl->ID);

            foreach ($ordre_langues as $lang) {
                $url_base_img = $this->urlBaseImg;
                $src_txt = $url_base_img . '/txt-';
                $src_www = $url_base_img . '/www-';
                $src_flag = $url_base_img . '/flag-' . $lang . '.gif';
                $idpTexte = 'IDPTexte' . $lang;
                $idpWww = 'IDPLien' . $lang;
                $events = '';
                $www_events = '';
                if (isset($produit_cl->Profil)) {
                    $produit_cl->$idpTexte = $this->listeProduit[$produit_cl->ID]->$idpTexte;
                    $produit_cl->$idpWww = $this->listeProduit[$produit_cl->ID]->$idpWww;
                }
                $div_avec_texte = '';
                $www_div_avec_texte = '';
                if (empty($produit_cl->$idpTexte)) {
                    $src_txt .= 'no';
                    $txt_border = 'border:2px solid white;';
                } else {
                    $additionnalWarning = '';
                    if (TRUE === $bClassProduct->isIDPTextLocked($lang)) {
                        $messageKey = 'bo_idptext_alert_veContent';

                        $siteBean = WebContextManagerImpl::getSiteBean();
                        $warning = $this->_labelManager->translate($messageKey, WebContextManagerImpl::getLanguage(), $siteBean->getId());
                        $additionnalWarning = '<span class="warning tooltip">' . $warning . '</span>';
                    }

                    $src_txt .= 'ok';
                    $div_avec_texte = '
                <div id="bubulle_' . $produit_cl->ID . '_' . $lang . '" style="display:none;">' .
                            $additionnalWarning . '
                    <div style="background-color:#FCFCFC;padding:2px;font-family:arial;font-size:9pt;text-align:left;width:400px;">' .
                            str_replace('\n', '<br/>', $produit_cl->$idpTexte) .
                            '</div>
                </div>';

                    // La detection de la langue a été désactivé (Cf. feature-17033).
                    $events = 'onmouseout="cacherBulle(\'ladivhelpforBtn\');afficher=old_affiche;" onmouseover="old_affiche=afficher;afficher=true;afficherBulle(\'bubulle_' . $produit_cl->ID . '_' . $lang . '\',-450,25,\'ladivhelpforBtn\');" onmousemove="get_position;afficheDetailBulle(\'ladivhelpforBtn\',-450,25);"';
                    $txt_border = 'border:2px solid white;';
                }

                if (empty($produit_cl->$idpWww)) {
                    $src_www .= 'no';
                    $www_border = 'border:2px solid white;';
                } else {
                    $src_www .= 'ok';
                    $www_div_avec_texte = '<div id="wwwbulle' . $produit_cl->ID . $compteur . '" style="display:none;"><div style="background-color:#FCFCFC;padding:2px;font-family:arial;font-size:9pt;text-align:left;width:400px;">' . $produit_cl->$idpWww . '</div></div>';
                    $www_events = 'onmouseout="cacherBulle(\'ladivhelpforBtn\');afficher=old_affiche;" onmouseover="old_affiche=afficher;afficher=true;afficherBulle(\'wwwbulle' . $produit_cl->ID . $compteur . '\',-450,25,\'ladivhelpforBtn\');" onmousemove="get_position;afficheDetailBulle(\'ladivhelpforBtn\',-450,25);"';
                    if ($this->isBrokenLink($produit_cl->ID, $lang)) {
                        $www_border = 'border:2px solid red;';
                    } else {
                        $www_border = 'border:2px solid green;';
                    }
                }
                // pour l'id des bulles
                $compteur++;
                $src_txt .= ".gif";
                $src_www .= ".gif";
                $codeImgVideo = $imgVideo[$lang];
                $renderHtml .= '<div style="width:150px;margin-bottom:5px;">';
                $renderHtml .= '<img src="' . $src_flag . '" border="0"/>';
                $renderHtml .= '&nbsp;' . $div_avec_texte;
                $renderHtml .= $codeImgVideo;
                $renderHtml .= '&nbsp;<img src="' . $src_txt . '" id="txt_' . $produit_cl->ID . '_' . $lang . '" style="cursor:pointer;' . $txt_border . '" ' . $events . ' onclick="Afficher_Produit(\'' . $lang . '\',\'' . $produit_cl->ID . '\',\'COMP\',\'ON\');"/>';
                $renderHtml .= $www_div_avec_texte;
                $renderHtml .= '&nbsp;<img src="' . $src_www . ' "id="img_www_' . $produit_cl->ID . '_' . $lang . '" style="cursor:pointer;' . $www_border . '" ' . $www_events . ' onclick="modif_lienidp(\'' . $produit_cl->ID . '\',\'' . $lang . '\',\'' . $produit_cl->RefSociete . '\',\'' . $societe_cl->IDPFrame . '\',\'' . $societe_cl->web . '\',\'' . $fin_loupe . '\',\'' . $droit_cl . '\');" border="0"/>';
                $renderHtml .= '</div>';
            }
        }
        return $renderHtml;
    }

    /**
     * Retourne vrai si le lien est cassé, faux sinon
     * @param int $idprod
     * @param string $lang
     * @return bool
     */
    public function isBrokenLink($idprod, $lang) {
        $bool = false;
        $query = "SELECT
            Lien" . $lang . "NB
        FROM
            ProdDetailBrokenLinks
        WHERE
            RefProduit='" . $idprod . "'";
        $res = mysql_load_balanced_query($query);
        if ($res) {
            $row = mysql_fetch_array($res);
            if ($row["Lien" . $lang . "NB"] > 0) {
                $bool = true;
            }
        }
        return $bool;
    }

    /**
     * Message d'alerte en cas de doublon de définition produit
     *
     * @param integer $idProd ID Produit.
     * @param string  $marque Marque / spec du produit.
     *
     * @return string
     */
    public function getHtmlIsDoublon($idProd, $marque)
    {
        // Récupération du contexte courant.
        $contextBean = WebContextManagerImpl::getContextBean();

        $renderHtml = '';
        if (TRUE == $this->renderHtml) {
            if (isset($this->arDoublon[$idProd])) {
                $nb = count($this->arDoublon[$idProd]["ID"]) + 1;
                //Si tous les produit en doublon ont un champ marque et longueur différents, on affiche en vert sinon en rouge
                if (isAllDoublonMarqueEtSpecsDifferentes($this->arDoublon, $idProd, $marque, $this->_duplicateProductService, $this->_cachedBClassProductMap, $this->_cachedScenarioFullBeanMap, $contextBean)) {
                    $color = '#008000';
                    $class = 'soft-duplicate duplicate';
                } else {
                    $color = '#FF0000';
                    $class = 'hard-duplicate duplicate';
                }
                $renderHtml = '
            <div class="' . $class . '" style="width:100%;text-align:center;margin-top:10px;">
                <a href="#produit_' . $idProd . '" style="text-decoration:none;color:' . $color . ';font-weight:bold;font-size:15px;">
                    !!&nbsp;' . $nb . '&nbsp;!!
                </a>
            </div>';
            }
        }
        return $renderHtml;
    }

    /**
     * Retourne le code html présentant les videos corporates de la société par langue
     */
    public function getHtmlVideoCorporate() {
        $renderHtml = '';

        if (TRUE == $this->renderHtml) {
            //Récupération des infos video corporate de la société
            $req = "
                SELECT
                    id, langue, statut, verif , extVR
                FROM
                    videoProduit
                WHERE
                    idProduit = '" . $this->s . "'
                    AND typeVideo='corporate';";
            $rep = mysql_load_balanced_query($req);
            $videoCorporate = array();
            while ($lig = mysql_fetch_assoc($rep)) {
                $videoCorporate[$lig['langue']]['id'] = $lig['id'];
                $videoCorporate[$lig['langue']]['statut'] = $lig['statut'];
                $videoCorporate[$lig['langue']]['verif'] = $lig['verif'];
                $videoCorporate[$lig['langue']]['type'] = 'corporate';
                $videoCorporate[$lig['langue']]['extVR'] = $lig['extVR'];
            }
            ob_start();
            ?>
            <!-- getHtmlVideoCorporate -->
            <table cellpadding="0" cellpacing="0" border="0" style="text-align:right;height:125px;">
                <tr>
                    <td colspan="2" style="text-align:center;font-size:10px;color:#999999;font-weight:bold;"><?= Translate(1343, ComparaisonParam::langue_choisie()) ?></td>
                </tr>
                <?php
                $index = 0;
                foreach (Application::getOrderedLanguages(TRUE) as $langue_cours) {
                    if (!isset($videoCorporate[$langue_cours]) || empty($videoCorporate[$langue_cours]['id'])) {
                        $messageVideo = $this->lecteurVideo->getLibelleAction($videoCorporate[$langue_cours]['id']);
                        $onClick = $this->lecteurVideo->getOnClick('-1', $this->s, $langue_cours, false, false, 'corporate');
                        $color = "#0000FF";
                        $bgcolor = "#FFFFFF";
                    } else {
                        if ($videoCorporate[$langue_cours]['statut'] == '1') {
                            $messageVideo = $this->lecteurVideo->getLibelleAction($videoCorporate[$langue_cours]['id']);
                            $onClick = $this->lecteurVideo->getOnClick($videoCorporate[$langue_cours]['id'], $this->s, $langue_cours, false, false, 'corporate', null, null, $videoCorporate[$langue_cours]['extVR']);
                            $color = "#FFFFFF";
                            $bgcolor = "#0000FF";
                        } elseif ($videoCorporate[$langue_cours]['statut'] == '0') {
                            $messageVideo = $this->lecteurVideo->getLibelleAction($videoCorporate[$langue_cours]['id']);
                            $onClick = $this->lecteurVideo->getOnClick($videoCorporate[$langue_cours]['id'], $this->s, $langue_cours, false, false, 'corporate');
                            $color = "#0000FF";
                            $bgcolor = "#FFFFFF";
                        } else {
                            $messageVideo = $this->lecteurVideo->getLibelleAction($videoCorporate[$langue_cours]['id']);
                            $onClick = "";
                            $color = "#0000FF";
                            $bgcolor = "#AAAAFF";
                        }
                    }
                    if (applique_degrade($StatutCom_societe, $interface_di, $droit)) {
                        $onClick = ' onclick="popup_degrade();"';
                    }
                    ?>
                    <tr>
                        <td style="text-align:center;vertical-align:middle;">
                            <img src="<?= ComparaisonParam::IMG_URL_BASE() ?>/2ai/flag-<?= $langue_cours ?>.gif"/>
                        </td>
                        <td style="text-align:center;">
                            <input type="button"
                                   style="cursor:pointer;width:70px;height:20px;font-size:7pt;border:1px solid #0000FF;background-color:<?= $bgcolor ?>;color:<?= $color ?>;"
                                   id="video_corporate_<?= $langue_cours ?>"
                                   value="Video-<?=$langue_cours?>"
                                   <?= $onClick ?>
                                   title="<?= $messageVideo ?>"/>
                        </td>
                    </tr>
                <?php
                $index++;
            }
            ?>
            </table>
            <!-- /getHtmlVideoCorporate() -->
            <?php
            $renderHtml = ob_get_clean();
        }
        return $renderHtml;
    }

    /**
     * Affiche les drapeaux selon les langues du site de l'annonceur
     * @return string
     */
    public function getHtml_SiteWebFlags() {
        $renderHtml = '';
        if (TRUE == $this->renderHtml) {
            global $SITE_ID;
            foreach (Application::getOrderedLanguages(TRUE) as $langue) {
                if (intval($this->annonceur['SiteWeb' . $langue]) == -1) {
                    $renderHtml .= '<img src="https://' . make_url_site($this->tab_langues[0]) . '/images_' . $SITE_ID . '/2ai/flag-' . $langue . '.gif" style="margin-left:5px;"/>';
                }
            }
        }
        return $renderHtml;
    }

    /**
     * Ecrit le bloc pour le scénario defparam.
     *
     * @param integer $productId          ID du produit courant.
     * @param boolean $isFromProduct      Provenance du produit (si non, vient de ModifProduitStand).
     * @param integer $currentScenarioId  Id du scénario courant.
     * @param integer $modifiedScenarioId Id du scénario modifié.
     * @param string  $suggestion         Commentaire du scénario.
     * @param boolean $isNewProposal      Si on a proposé une nouvelle définition.
     *
     * @return void
     */
    private function _renderScenarioHtmlContent($productId, $isFromProduct, $currentScenarioId = NULL, $modifiedScenarioId = NULL, $suggestion = NULL, $isNewProposal = FALSE) {
        #DefParam Ecriture du bloc HTML du scénario.
        $renderHtml = '';

        if (ParametersValidator::isNotNull($currentScenarioId)) {
            $currentScenarioId = TypeCaster::toInteger($currentScenarioId);
        }

        $modifiedScenarioStatus = 'Scenario actuel:';
        if (NULL !== $modifiedScenarioId && $modifiedScenarioId !== $currentScenarioId) {
            $modifiedScenarioStatus = 'Nouveau scenario:';
        } elseif (TRUE === $isNewProposal) {
            $modifiedScenarioStatus = 'Scenario d\'origine:';
        }

        ob_start();
        ?>

        <div class="scenario-id">

        <?php
        // Cas colonne de comparaison.
        if (FALSE === $isFromProduct) {
            // Cas définition a été modifiée par un client.
            if (TRUE === $isNewProposal) {
                ?>
                    <fieldset class="scenario-warning">
                        <legend>ATTENTION !!</legend>
                        <span class="error">
                            Ceci est une définition proposée par un client ou un outsourceur.<br /><br />
                            Il faut créer ou réassocier un scenario à partir de cette définition pour valider ce produit.
                        </span>
                        <input type="hidden" name="newSuggested_" value="1" />
                    </fieldset>
                <?php
            }

            // Si le scénario de comparaison existe, on affiche l'ID.
            if (NULL !== $modifiedScenarioId) {
                ?>
                    <span><?= $modifiedScenarioStatus ?></span> <?= $modifiedScenarioId ?> (PId: <?=$productId?>)
                <?php
            }
            echo $this->_renderProductSuggestionHtmlContent($suggestion);
        } else {
            // Cas colonne produit.
            if (NULL === $currentScenarioId) {
                $currentScenarioId = '<span class="error">/!\Aucun scenario</span>';
            }
            ?>
                <span>Scenario actuel:</span> <?= $currentScenarioId ?> (PId: <?=$productId?>)
            <?php }
        ?>

        </div>

        <?php
        $renderHtml = ob_get_clean();
        return $renderHtml;
    }

    /**
     * Ecrit le bloc de commentaire du scenario.
     *
     * @param string $suggestion Commentaire du scenario.
     *
     * @return string
     */
    private function _renderProductSuggestionHtmlContent($suggestion = NULL) {
        // Si on commentaire a été ajouté pour le nouveau scenario, on l'affiche.
        ob_start();
        if (FALSE === empty($suggestion)) {?>
            <fieldset class="scenario-comment">
                <legend>Commentaire sur le scenario:</legend>
                <div class="scenario-comment-content">
                    <?= $suggestion ?>
                </div>
            </fieldset>
            <?php
        }
        return ob_get_clean();
    }

    /**
     * Retourne le service de duplication de produit.
     *
     * @return DuplicateProductService
     */
    public function getDuplicateProductService() {
        return $this->_duplicateProductService;
    }

    /**
     * Retourne la liste des objets "BClassProduct" mis en cache.
     *
     * @return TypedMap (BClassProduct)
     */
    public function getCachedBClassProductMap() {
        return $this->_cachedBClassProductMap;
    }

    /**
     * Récupère un objet BClassProduct.
     *
     * @param integer $productId ID du produit à récupérer.
     *
     * @return BClassProduct
     */
    public function getCachedBClassProduct($productId) {
        // Si l'objet n'existe pas dans la cache local, on le créer.
        if (FALSE === $this->_cachedBClassProductMap->containsKey($productId)) {
            $bClassProduct = new BClassProduct($productId);
            $this->_cachedBClassProductMap->add($productId, $bClassProduct);
        }

        return $this->_cachedBClassProductMap->get($productId);
    }

    /**
     * Retourne la liste des objets "ScenarioFullBean" mis en cache.
     *
     * @return TypedMap (ScenarioFullBean)
     */
    public function getCachedScenarioFullBeanMap() {
        return $this->_cachedScenarioFullBeanMap;
    }

    /**
     * Récupère le scenario complet mis en cache si le scenario existe.
     *
     * @param integer $scenarioId ID du scenario.
     *
     * @return Map
     */
    public function findCachedScenarioFeatureMap($scenarioId) {
        if (FALSE === ParametersValidator::isNotNull($scenarioId)) {
            return new Map();
        }

        $intScenarioId = TypeCaster::toInteger($scenarioId);
        if (FALSE === $this->_cachedScenarioFeatureMap->containsKey($intScenarioId)) {
            $scenarioFeatureMap = $this->_scenarioService->findScenarioFeatureMapByScenarioId('Fr', WebContextManagerImpl::getSiteId(), $intScenarioId);
            $this->_cachedScenarioFeatureMap->add($intScenarioId, $scenarioFeatureMap);
        }
        return $this->_cachedScenarioFeatureMap->get($intScenarioId);
    }

    /**
     * Récupère les specs d'un scenario.
     *
     * @param integer $scenarioId ID du scenario.
     *
     * @return TypedMap (Map)
     */
    public function findCachedScenarioSpecificationMap($scenarioId) {
        if (FALSE === ParametersValidator::isNotNull($scenarioId)) {
            return new TypedMap('Map');
        }

        $intScenarioId = TypeCaster::toInteger($scenarioId);
        if (FALSE === $this->_cachedScenarioSpecificationMap->containsKey($intScenarioId)) {
            $scenarioSpecificationMap = $this->_scenarioService->findScenarioSpecificationMapByScenarioId(WebContextManagerImpl::getContextBean(), $intScenarioId);
            $this->_cachedScenarioSpecificationMap->add($intScenarioId, $scenarioSpecificationMap);
        }

        return $this->_cachedScenarioSpecificationMap->get($intScenarioId);
    }

    /**
     * Récupère la liste des propositions de def client du produit courant.
     *
     * @param integer $productId ID du produit courant.
     *
     * @return TypedArrayList <ProductSuggestionBean>
     */
    private function _findCachedProductSuggestionBeanList($productId)
    {
        if (FALSE === $this->_cachedProductSuggestionBeanListMap->containsKey($productId)) {
            // Récupération de la liste des propositions de def.
            $contextBean = WebContextManagerImpl::getContextBean();
            $intProductId = TypeCaster::toInteger($productId);
            $findProductSuggestionBeanList = $this->_productSuggestionService->findProductSuggestionBeanListByProductId($contextBean->getPrefixDatabase(), $intProductId);
            $this->_cachedProductSuggestionBeanListMap->add($productId, $findProductSuggestionBeanList);
        }

        return $this->_cachedProductSuggestionBeanListMap->get($productId);
    }

    /**
     * Trouve les differences entre les deux TypedMap passée en parametres.
     *
     * @param TypedMap $oldMapValue
     * @param TypedMap $newMapValue
     */
    private function _findDiff($oldMapValue, &$newMapValue)
    {
        $oldArrayValue = array();
        $newArrayValue = array();

        $newArrayValue = $newMapValue->toArray(true);
        $oldArrayValue = $oldMapValue->toArray(true);

        if((NULL != $oldArrayValue) && !empty($oldArrayValue)) {
            $t = array();
            foreach ($newArrayValue as $n) {
                foreach ($oldArrayValue as $o) {
                    // On ne traite pas la ligne s'il y a des balises html dans la $n (cela veut dire que le produit a deja été traité dans un groupe different).
                    if($n['title'] === $o['title'] && $n['values'] !== $o['values'] && $n['values'] === strip_tags($n['values'])) {
                        $a = FineDiff::getDiffOpcodes ($o['values'], $n['values'], FineDiff::$wordGranularity);
                        $t[$n['title']] = FineDiff::renderDiffToHTMLFromOpcodes($o['values'], $a);
                    }
                }
            }
        }

        foreach ($newMapValue as $new) {
            if (NULL != $t[$new->get('title')]) {
                $new->replace('values', $t[$new->get('title')]);
            }
        }
    }
}

?>
