<?php

/**
 * BclassProduct.
 */
require_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassModifiable.class.php';
require_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassCompany.class.php';
require_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/ProductContainer/BClassProductContainerGroup.class.php';
require_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/BClassSubCategory.class.php';
require_once Application::getPathBeginning() . '/restricted/Items/Product/ItemProductCollection.class.php';
require_once Application::getPathBeginning() . '/restricted/Items/SubCategory/ItemSubCategoryCollection.class.php';
require_once Application::getPathBeginning() . '/restricted/lib/LibUrl.class.php';
require_once Application::getPathBeginning() . '/restricted/OutilsDeModification.class.php';
require_once APPLICATION_PATH . 'beans/dbSimpleBeans/DefinitionLightBean.class.php';
require_once VE_COMMONS_CONFIG_PATH . 'enums/ProductSpecializedStatusEnum.class.php';
require_once VE_COMMONS_CONFIG_PATH . "enums/LanguageEnum.class.php";

/**
 * BClassProduct manages a product through itProduct and itProductModification tables.
 *
 * @author mike
 */
class BClassProduct extends BClassModifiable {

    /**
     * Nom du BusinessType de la stratégie.
     *
     * @var string
     */
    const BUSINESS_TYPE_NAME = 'product';

    /**
     * DuplicatedProductIDs.
     *
     * @var array
     */
    public $duplicatedProductIDs = array();

    /**
     * IsDuplicated.
     *
     * @var boolean
     */
    public $isDuplicated = FALSE;

    /**
     * MinLength.
     *
     * @var integer
     */
    public $minLength = FALSE;

    /**
     * MaxLength.
     *
     * @var integer
     */
    public $maxLength = FALSE;

    /**
     * IsFirstCreation.
     *
     * @var boolean
     */
    protected $_isFirstCreation = FALSE;

    /**
     * ImageModified.
     *
     * @var string
     */
    protected $_imageModified = FALSE;

    /**
     * Flag correspondant à la validation manuelle d'un produit par un outsourceur.
     *
     * @var boolean
     */
    private $_isChecked;

    /**
     * Store information of which language link is broken.
     *
     * @var string
     */
    protected $_brokenLink = FALSE;

    /**
     * Propriété qui définit si l'IDPText est vérouillé par le contenu.
     *
     * @var boolean
     */
    private $_isIDPTextLocked = NULL;

    /**
     * ProductVideos.
     *
     * @var array
     */
    private $_productVideos = NULL;

    /**
     * Tools.
     *
     * @var OutilsDeModification
     */
    private $_tools = NULL;

    /**
     * Statut de spécialisation du produit.
     *
     * @var integer
     */
    private $_specializedStatus;

    /**
     *
     * @var TypedMap <DefinitionLightBean>
     */
    private $_defLightMapSingular;

    /**
     *
     * @var TypedMap <DefinitionLightBean>
     */
    private $_defLightMapPlural;

    /**
     * Constructeur.
     *
     * @param integer $productID IdProduit.
     */
    public function __construct($productID) {
        parent::__construct('itProduct', $productID);
        $this->_tools = new OutilsDeModification();

        $this->_defLightMapSingular = new TypedMap("DefinitionLightBean");
        $this->_defLightMapPlural = new TypedMap("DefinitionLightBean");
    }

    /**
     * Methode initModification.
     *
     * @return void
     */
    protected function initModification() {
        parent::initModification();
        $this->itProductModification->setCompanyID($this->itProduct->getCompanyID());
        $this->itProductModification->setScenarioId($this->itProduct->getScenarioId());
    }

    /**
     * Indique si le produit est complet ou non.
     *
     * @return boolean
     */
    public function isComplete() {
        try {
            $strSmallMainPictureUrl = LibUrl::getUrlBackOfficeProductPicture($this->getMainPicture('pp'));
        } catch (Exception $e) {
            $strSmallMainPictureUrl = $this->getNoImage('pp');
        }

        if (FALSE === mb_strpos($strSmallMainPictureUrl, '2ai', 0, PROJECT_CHARSET)) {
            foreach (Application::getAllLanguage() as $language) {
                if (mb_strlen($this->getName($language), PROJECT_CHARSET) > 3) {
                    return TRUE;
                }
            }
        }

        return FALSE;
    }

    /**
     * Method for red borders.
     *
     * @return TRUE if the image is big enough
     */
    public function hasCorrectDimension() {
        try {
            $imageBean = $this->getMainPicture('g');
            return ($imageBean->getWidth() >= ApplicationConst::IMAGE_MIN_SIZE || $imageBean->getHeight() >= ApplicationConst::IMAGE_MIN_SIZE);
        } catch (Exception $e) {
            return FALSE;
        }
    }

    /**
     * Indique si un l'élément possède ou non des images.
     *
     * @return boolean
     */
    public function hasImage() {
        try {
            return ($this->getMainPicture('pp') instanceof ImageBean);
        } catch (Exception $e) {
            Application::getLogManagerInstance()->logStackTrace('product', $e);
            return FALSE;
        }
    }

    /**
     * Récupère l'id Produit.
     *
     * @return integer
     */
    public function getProductID() {
        return $this->get('ID');
    }

    /**
     * Récupère l'id Company.
     *
     * @return integer
     */
    public function getCompanyID() {
        return $this->get('CompanyID');
    }

    /**
     * Renseigne l'id Company.
     *
     * @param integer $id Langue concernée.
     *
     * @return void
     */
    public function setCompanyID($id) {
        $this->set('CompanyID', $id);
    }

    /**
     * Retourne le scenarioId du produit.
     *
     * @return integer
     */
    public function getScenarioId() {
        return $this->get('ScenarioId');
    }

    /**
     * Récupère le Nom.
     *
     * @param string $language Langue.
     *
     * @return string
     */
    public function getName($language) {
        /* @var $productSuggestionService ProductSuggestionService */
        $productSuggestionService = Application::getIocComponent('ProductSuggestionService');
        $productId = TypeCaster::toInteger($this->getProductID());
        $productSuggestionBeanList = $productSuggestionService->findProductSuggestionBeanListByProductId(Application::getSiteId(), $productId);
        if (FALSE === $productSuggestionBeanList->isEmpty()) {
            /* @var $productSuggestionBean ProductSuggestionBean */
            $productSuggestionBean = $productSuggestionBeanList->get(0);
            if (TRUE === $productSuggestionBean->isNewProposal()) {
                return $productSuggestionBean->getSuggestion();
            }
        }

        if (TRUE === $this->_defLightMapSingular->isEmpty() && TRUE === ParametersValidator::isNotNull($this->getScenarioId())) {
            /* @var $definitionLightService DefinitionLightService */
            $definitionLightService = Application::getIocComponent('DefinitionLightService');

            $this->_defLightMapSingular = $definitionLightService->findDefinitionLightBeanMapByScenarioId(ContentNumberTypeEnum::SINGULAR, $this->getScenarioId(), Application::getSiteId());
        }

        if ($this->_defLightMapSingular->containsKey($language)) {
            return $this->_defLightMapSingular->get($language)->getContent();
        }

        return "";
    }

    /**
     * Renseigne le Nom.
     *
     * @param string $language Langue.
     * @param string $value    Le Name.
     *
     * @return void
     * @throws Exception
     * @deprecated since DefParam
     */
    public function setName($language, $value) {
        throw new Exception("Les KeyWord ne devrait plus être modifiés via cette interface.");
    }

    /**
     * Récupère le Nom au pluriel.
     *
     * @param string $language Langue.
     *
     * @return string
     */
    public function getNamePlural($language) {
        if (TRUE === $this->_defLightMapPlural->isEmpty() && TRUE === ParametersValidator::isNotNull($this->getScenarioId())) {
            /* @var $definitionLightService DefinitionLightService */
            $definitionLightService = Application::getIocComponent('DefinitionLightService');

            $this->_defLightMapPlural = $definitionLightService->findDefinitionLightBeanMapByScenarioId(ContentNumberTypeEnum::PLURAL, $this->getScenarioId(), Application::getSiteId());
        }

        if ($this->_defLightMapPlural->containsKey($language)) {
            return $this->_defLightMapPlural->get($language)->getContent();
        }

        return "";
    }


    /**
     * Renseigne le Nom au pluriel.
     *
     * @param string $language Langue.
     * @param string $value    Le Name.
     * @throws Exception
     * @deprecated since DefParam
     * @return void
     */
    public function setNamePlural($language, $value) {
        throw new Exception("Les KeyWord ne devrait plus être modifiés via cette interface.");
    }

    /**
     * Method returns the model of the product.
     *
     * @return string model
     */
    public function getSpecification() {
        return $this->get('Specification');
    }

    /**
     * Method sets the model of the product.
     *
     * @param string $spec Spec.
     *
     * @return void
     */
    public function setSpecification($spec) {
        if ($this->itProduct) {
            $this->productLogBasedOnValue($this->itProduct->getSpecification(), $spec, 'SPEC_PROD', ' de la spécification du produit ' . $this->getProductID() . ': <code>' . $spec . '</code>', '');
            $this->set('LastModificationDate', 'now');
            $this->set('Specification', $spec);
        }
    }

    /**
     * Method returns the link to product - WWW.
     *
     * @param string $language Langue.
     *
     * @return string, URL.
     */
    public function getLink($language) {
        if ($this->itProduct) {
            $link = $this->itProduct->getIDPLink($language);
            if (mb_strlen($link, PROJECT_CHARSET) > 8) {
                return $link;
            }
        }

        return FALSE;
    }

    /**
     * Method saves the link to product - WWW.
     *
     * @param string $language Langue.
     * @param string $link     URL.
     *
     * @return void
     */
    public function setLink($language, $link) {
        if ($this->itProduct) {
            $this->productLogBasedOnValue($this->getLink($language), $link, 'IDP_LIEN', ' de l\'IDP_Lien: <code>' . $link . '</code> pour la langue ' . $language, $language);
            $this->itProduct->setIDPLink($language, $link);
        }
    }

    /**
     * Method returns the IDP (Information Detail Product - TXT).
     *
     * @param string $language Langue.
     *
     * @return string, description
     */
    public function getText($language) {
        if ($this->itProduct) {
            return $this->itProduct->getIDPText($language);
        }

        return '';
    }

    /**
     * Method saves the IDP (Information Detail Product - TXT).
     *
     * @param string $language Langage.
     * @param string $text     Description.
     *
     * @return void
     */
    public function setText($language, $text) {
        require_once (Application::getPathBeginning() . '/restricted/lib/LibString.class.php');
        if ($this->itProduct) {
            $this->productLogBasedOnValue($this->getLink($language), $link, 'IDP_TEXT', ' de l\'IDP Text: <code>' . $text . '</code> pour la langue ' . $language, $language);
            $text = LibString::cleanHtml($text, 'idp');
            $text = LibString::cleanHex($text);
            $this->itProduct->setIDPText($language, $text);
        }
    }

    /**
     * Method returns the video associated to this product for the language $language.
     *
     * @param string $language Langue.
     *
     * @return ProductVideo, null if nothing is found
     */
    public function getVideo($language) {
        if (!isset($this->_productVideos)) {
            BackOffice::includeItem('ProductVideo/ItemProductVideoCollection.class.php');
            $collection = new ItemProductVideoCollection();
            $this->_productVideos = array();
            foreach ($collection->getProductVideo($this->getProductID()) as $productVideo) {
                $this->_productVideos[$productVideo->getLanguage()] = $productVideo;
            }
        }

        return $this->_productVideos[$language];
    }

    /**
     * Method tells whenever the product is online or offline, if company is offline, this is set to -1 / online -> -1 or 1 / offline -> 0.
     *
     * @return TRUE if online (backoffice)
     */
    public function getProductStatus() {
        if ($this->get('Visibility') == 1 || $this->get('Visibility') == -1)
            return TRUE;
        else
            return FALSE;
    }

    /**
     * Renseigne le ProductStatus.
     *
     * @param boolean $visibility Visibility.
     *
     * @return void
     */
    public function setProductStatus($visibility) {
        if ($visibility) {
            $this->set('Visibility', 1);
        } else {
            $this->set('Visibility', 0);
        }
    }

    /**
     * Method returns the length of the product (boat, only NE).
     *
     * @return float
     */
    public function getLength() {
        return ($this->get('Length') / 100);
    }

    /**
     * Method sets the length of the product (boat, only NE).
     *
     * @param float $length Longueur.
     *
     * @return void
     * @param float $length
     * @deprecated since DefParam
     */
    public function setLength($length) {
        throw new Exception("La longueur ne devrait plus être modifiés via cette interface.");
    }

    /**
     * Method tells if the product was created.
     *
     * @return boolean TRUE if new
     */
    public function isNew() {
        if (FALSE === is_object($this->itProduct)) {
            return FALSE;
        }

        return ($this->itProduct->getScenarioId() == 0 || $this->itProduct->getScenarioId() === NULL);
    }

    /**
     * Récupère le isValidProduct.
     *
     * @return boolean
     */
    public function isValidProduct() {
        return ($this->getScenarioId() > 0 );
    }

    /**
     * Method tells if the product was created by newProduct() Method.
     *
     * @return TRUE if it is
     */
    public function isFirstCreation() {
        return $this->_isFirstCreation;
    }

    /**
     * Method tells if the product's keyword was suggested and has to be validated while saving.
     *
     * @return TRUE if suggested
     */
    public function isSuggested() {
        return ($this->_keyWord && $this->_keyWord->isStatusSuggested());
    }

    /**
     * Method tells if the product will be deleted after validation.
     *
     * @return TRUE if deleted
     */
    public function isDeleted() {
        return ($this->itProductModification && $this->itProductModification->isDeleted());
    }

    /**
     * Method returns the ID of the subcat, only if the KW was suggested.
     *
     * @return integer
     */
    public function getSuggestedSubCatID() {
        if ($this->itProductModification) {
            return $this->itProductModification->getSuggestedSubCatID();
        }

        return 0;
    }

    /**
     * Method sets the ID of the subcat where the suggested KW should be.
     *
     * @param integer $subCatID Id Sous-Catégorie.
     *
     * @return void
     */
    public function setSuggestedSubCatID($subCatID) {
        $this->itProductModification->setSuggestedSubCatID($subCatID);
    }

    /**
     * ProductLog() writes a line in the log file.
     *
     * @param string $action   Action.
     * @param string $type     Type.
     * @param string $comment  Comment.
     * @param string $language Language.
     *
     * @return void
     */
    protected function productLog($action, $type, $comment, $language = '--') {
        $this->log($this->getCompanyID(), $type, $this->getProductID(), $action, $comment, $language);
    }

    /**
     * ProductLogBasedOnValue() writes a line in the log file.
     *
     * @param string $fieldValue FieldValue.
     * @param string $setValue   SetValue.
     * @param string $type       Type.
     * @param string $comment    Comment.
     * @param string $language   Language.
     *
     * @return void
     */
    protected function productLogBasedOnValue($fieldValue, $setValue, $type, $comment, $language = '--') {
        $this->logActionBasedOnValue($fieldValue, $setValue, $this->getCompanyID(), $type, $this->getProductID(), $comment, $language);
    }

    /**
     * Depending on current user permission.
     *
     * If admin logged, will log SUPPRESSION and completely delete the product if it's a new product.
     * For other cases, will tag the product a deleted in the MPS table.
     * If parameter $fromCancel is provided, will completely delete the product and remove all related logs.
     *
     * @param boolean $fromCancel FromCancel.
     * @param integer $forceSuppression force suppression.
     *
     * @note complete deletion of an existant product is not here yet, still only based in the comparison interface process (@see ComparModifStand)
     * @return boolean
     */
    public function delete($fromCancel = FALSE, $forceSuppression = 0) {
        // Récupération du contexte d'application.
        $contextBean = WebContextManagerImpl::getContextBean();
        $scenarioService = Application::getIocComponent('ScenarioService');

        // Soit on force la suppression n'un nouveau produit et on est admin ou on est dans l'interface de suppression
        // Ou on force la suppression avec un param mais on est admin ou outsourcer #36205
        if (($this->isNew() && (BackOffice::isAdmin() || TRUE === $fromCancel )) ||
                ((BackOffice::isAdmin() || BackOffice::isOutSourcer()) && $forceSuppression == 1)) {
            try {
                mysql_load_balanced_query('SET AUTOCOMMIT=0');
                mysql_load_balanced_query('START TRANSACTION');
                if ($fromCancel) {
                    // Canceled product : deletes related logs.
                    $this->deleteLogAction($this->getCompanyID(), $this->getProductID());
                } else {
                    // Add log : complete supression of the product.
                    $this->logProductDeletion();
                }

                $scenarioId = $this->itProduct->getScenarioId();
                $modifiedScenarioId = NULL;

                // UseCase 1: Le produit a des modifications en cours.
                // On doit vider le champ "scenarioId" en cours de validation par sureté avant de supprimer les modifs (contrainte d'intégrité).
                if (NULL !== $this->itProductModification) {
                    $modifiedScenarioId = $this->itProductModification->getScenarioId();
                    $this->itProductModification->setScenarioId(NULL);
                }

                $this->cancelModifications();

                // Suppression des autres dépendances à la table produit.
                $this->_deleteOtherDependencies();

                // Produit table.
                if (is_object($this->itProduct)) {
                    $this->itProduct->delete();
                }
                // Suppressions des images.
                $imageProcessingManager = Application::getImageProcessingManagerInstance();

                // Si le HTTP_HOST est vide on est dans un contexte batch sinon un contexte web.
                if (TRUE === empty($_SERVER['HTTP_HOST'])) {
                    $intSiteId = BatchContextManagerImpl::getSiteId(Application::getSiteId());
                } else {
                    $intSiteId = WebContextManagerImpl::getSiteCommonId();
                }

                $imageProcessingManager->deleteImagesByElementId($intSiteId, $this->getProductID(), self::BUSINESS_TYPE_NAME);

                mysql_load_balanced_query('COMMIT');
                mysql_load_balanced_query('SET AUTOCOMMIT=1');
            } catch (Exception $e) {
                Application::getLogManagerInstance()->logStackTrace('product', $e);
                mysql_load_balanced_query('ROLLBACK');
                mysql_load_balanced_query('SET AUTOCOMMIT=1');
                return FALSE;
            }

            try {
                // UseCase 2: Le scenario dans "ModifProduitStand" n'est pas null et est différent de celui dans "Produit".
                // On doit supprimer le scenario et sa grappe.
                if (NULL !== $modifiedScenarioId && $scenarioId !== $modifiedScenarioId) {
                    $modifiedScenarioId = TypeCaster::toInteger($modifiedScenarioId);
                    $scenarioService->deleteByScenarioId($contextBean, $modifiedScenarioId);
                }
            } catch (Exception $ex) {
                // On ne fait rien pour supprimer éventuellement le scenario attaché au produit ci-après.
            }

            try {
                // Si le produit a un scenario attaché, on le supprime avec sa grappe.
                if (NULL !== $scenarioId) {
                    $scenarioId = TypeCaster::toInteger($scenarioId);
                    $scenarioService->deleteByScenarioId($contextBean, $scenarioId);
                }
            } catch (Exception $ex) {
                // On ne fait rien pour ne pas entraver le retour ajax.
            }

            return TRUE;
        } else {
            // Add log : ask for product deletion.
            $this->logProductDeletion();

            // NOTE: On passe par une requête à la main dans ce cas
            // car l'AbstractItem qui faisait l'update ne gère pas les champs nullable
            // et provoque des erreurs sql de contrainte d'intégrité (CF. #16759).
            $productId = $this->getProductID();
            $companyId = $this->getCompanyID();
            $scenarioId = $this->getScenarioId();
            $profile = BackOffice::getPermission();
            if (NULL === $scenarioId) {
                $escapedScenarioId = 'NULL';
            } else {
                $escapedScenarioId = '\'' . mysql_real_escape_string($scenarioId) . '\'';
            }

            $insertQueryModifProduitStand = '
                REPLACE INTO ModifProduitStand(
                    ID,
                    RefSociete,
                    scenarioId,
                    deleted,
                    Profil,
                    DateDerniereModif
                    )
                VALUES (' .
                    mysql_real_escape_string($productId) . ', ' .
                    mysql_real_escape_string($companyId) . ', ' .
                    $escapedScenarioId . ', ' .
                    '\'1\', ' .
                    '\'' . mysql_real_escape_string($profile) . '\', ' .
                    'NOW());';
            $resultInsertModifProduitStand = mysql_load_balanced_query($insertQueryModifProduitStand);
            return $resultInsertModifProduitStand;
        }
    }

    /**
     * Suppression d'un produit et de ses dépendances.
     *
     * @return void
     */
    public function deleteProduct() {
        try {
            mysql_load_balanced_query('SET AUTOCOMMIT=0');
            mysql_load_balanced_query('START TRANSACTION');

            // Récupération du contexte d'application.
            $contextBean = WebContextManagerImpl::getContextBean();

            #DefParam On récupère le scenarioId avant de supprimer le produit.
            $productId = TypeCaster::toInteger($this->getProductID());
            $scenarioService = Application::getIocComponent('ScenarioService');
            $scenarioId = $scenarioService->findScenarioIdByProductId($contextBean->getSiteBean(), $productId);

            $modifiedScenarioId = NULL;
            if (NULL !== $this->itProductModification) {
                $modifiedScenarioId = $this->itProductModification->getScenarioId();
            }

            // On insère le produit supprimé dans la table ProductDeleted.
            $insertDeletedProduct = '
                                     INSERT INTO `ProductDeleted` (ProductID, TitleEn)
                                         SELECT
                                             p.ID AS ProductID,
                                             CONCAT(dl.content, IF(LENGTH(p.Marque), CONCAT("<br/>", p.Marque), "")) AS TitleEn
                                         FROM
                                             `Produit` p
                                         LEFT JOIN `ModifProduitStand` mps
                                            ON p.ID = mps.ID
                                         LEFT JOIN `DefinitionLight` dl
                                            ON dl.scenarioId = p.scenarioId
                                         WHERE
                                             p.ID = %d
                                             AND dl.language = "En"
                                             AND dl.numberType = "S"
                                             ';

            $insertDeletedProduct = sprintf($insertDeletedProduct, (integer) $this->getProductID());
            mysql_load_balanced_query($insertDeletedProduct);
            unset($insertDeletedProduct);

            // Suppression des autres dépendances à la table produit.
            $this->_deleteOtherDependencies();

            // Suppresion des références au produit dans la table Produit.
            $deleteProduct = 'DELETE
                              FROM
                                  `Produit`
                              WHERE
                                  `ID` = %d';

            $deleteProduct = sprintf($deleteProduct, (integer) $this->getProductID());
            $isDeleted = mysql_load_balanced_query($deleteProduct);
            unset($deleteProduct);

            #DefParam Ajouter pour sécuriser les defparams.
            if (FALSE === $isDeleted) {
                // Si le suppression du produit échoue, on renvoie une exception pour stopper la transaction.
                throw new InformationSystemException(__CLASS__, __METHOD__, sprintf('Le produit %d n\'a pas été supprimé.', $productId)
                );
            }

            // Suppresion des références au produit dans la table ModifProduitStand.
            $deleteModifProductStand = 'DELETE
                                        FROM
                                            `ModifProduitStand`
                                        WHERE
                                            `ID` = %d';

            $deleteModifProductStand = sprintf($deleteModifProductStand, (integer) $this->getProductID());
            mysql_load_balanced_query($deleteModifProductStand);
            unset($deleteModifProductStand);

            // Suppressions des images.
            $imageProcessingManager = Application::getImageProcessingManagerInstance();

            // Si le HTTP_HOST est vide on est dans un contexte batch sinon un contexte web.
            if (TRUE === empty($_SERVER['HTTP_HOST'])) {
                $intSiteId = BatchContextManagerImpl::getSiteId(Application::getSiteId());
            } else {
                $intSiteId = WebContextManagerImpl::getSiteCommonId();
            }

            $imageProcessingManager->deleteImagesByElementId($intSiteId, (integer) $this->getProductID(), self::BUSINESS_TYPE_NAME);

            // Suppression du cache objet.
            LibCache::clearCacheProduct($this->getProductID());

            mysql_load_balanced_query('COMMIT');
            mysql_load_balanced_query('SET AUTOCOMMIT=1');

            // On supprime le scenario après le commit de la transaction
            // Afin de le WS ne fasse pas de deadlock sur la BDD.
            if (NULL !== $scenarioId) {
                $scenarioService->deleteByScenarioId($contextBean, TypeCaster::toInteger($scenarioId));
            }

            // On supprime le scenarion en cours de modification s'il existe (IDEM ci-dessus).
            if (NULL !== $modifiedScenarioId) {
                $scenarioService->deleteByScenarioId($contextBean, TypeCaster::toInteger($modifiedScenarioId));
            }
        } catch (Exception $e) {
            Application::getLogManagerInstance()->logStackTrace('product', $e);
            mysql_load_balanced_query('ROLLBACK');
        }
    }

    /**
     * Add logs in LogActionAnnonceur table for product deletion.
     *
     * @return void
     */
    protected function logProductDeletion() {
        if ($this->isNew()) {
            $this->productLog('SUPPRESSION', 'PRODUIT', 'Suppression définitive d\'un nouveau produit');
        } else {
            $this->productLog('SUPPRESSION', 'PRODUIT', 'Suppression du produit');
        }

        try {
            $strSmallMainPictureUrl = LibUrl::getUrlBackOfficeProductPicture($this->getMainPicture('pp'));
        } catch (Exception $e) {
            $strSmallMainPictureUrl = $this->getNoImage('pp');
        }

        if (FALSE === mb_strpos($strSmallMainPictureUrl, '2ai', 0, PROJECT_CHARSET)) {
            $this->productLog('SUPPRESSION', 'PHOTO_PROD', 'SUPPRESSION', 'Suppression des photos du produit');
        }

        foreach (Application::getAllLanguage() as $language) {
            if ($this->getText($language)) {
                $this->productLog('SUPPRESSION', 'IDP_TEXT', 'l\'IDP texte pour la langue ' . $language, $language);
            }

            if ($this->getLink($language)) {
                $this->productLog('SUPPRESSION', 'IDP_LIEN', 'l\'IDP lien pour la langue ' . $language, $language);
            }

            if ($this->getVideo($language)) {
                $this->productLog('SUPPRESSION', 'VIDEO_PROD', 'la video pour la langue ' . $language, $language);
            }
        }
    }

    /**
     * Delete all pending modifications of the product. (ModifProduitStand, ProductGroupOrder tables + modifications on images).
     *
     * @return void
     */
    public function cancelModifications() {
        // ModifProduitStand table.
        if (is_object($this->itProductModification)) {
            $this->itProductModification->delete();
        }
    }

    /**
     * GetCreationDate() retrieves the creation date set by the admin (NEW).
     *
     * @return date|''
     */
    public function getCreationDate() {
        if ($this->itProduct) {
            return $this->itProduct->getCreationDate();
        }

        return '';
    }

    /**
     * SetCreationDate() sets the creation date (NEW).
     *
     * @param string $date If nothing provided, date of the day.
     *
     * @return void
     */
    public function setCreationDate($date = 'now') {
        if ($this->itProduct) {
            $this->itProduct->setCreationDate($date);
        }
    }

    /**
     * GetContainerIDs() returns the IDs of the containers $containerType related to this product, will return the empty subcat ID if there is no result for $containerType = 'SubCat'.
     *
     * @param string $containerType ContainerType.
     *
     * @return int[id]
     */
    public function getContainerIDs($containerType) {
        switch ($containerType) {
            case 'Group':
                return array($this->getGroupID());
                break;

            case 'SubCat':
                // If no cats => return empty subcat.
                $ids = $this->getSubCatIDs();
                if (count($ids) <= 0) {
                    return array(BClass::getEmptySubCat() => BClass::getEmptySubCat());
                }

                return $ids;
                break;

            default:
                die('unknown containerType: ' . $containerType);
                break;
        }
    }

    /**
     * GetGroupID() returns the group ID the product is in a product is only in one group.
     *
     * @return integer
     */
    public function getGroupID() {
        $groupLink = new ItemProductGroupOrder($this->getProductID());
        return $groupLink->getGroupID();
    }

    /**
     * GetGroupIDAndOrder() returns the group ID and order the product is in.
     *
     * @return array(id,order)
     */
    public function getGroupIDAndOrder() {
        $groupLink = new ItemProductGroupOrder($this->getProductID());
        return array($groupLink->getGroupID(), $groupLink->getOrder());
    }

    /**
     * GetGroup() returns the group the product is in a product is only in one group.
     *
     * @return BClassProductContainerGroup
     */
    public function getGroup() {
        $bClassProductContainerGroup = new BClassProductContainerGroup($this->getGroupID());
        return $bClassProductContainerGroup;
    }

    /**
     * GetSubCatIDs() returns the subcats IDs the product is in.
     *
     * @return int[id]
     *
     * @deprecated since version #17621
     */
    public function getSubCatIDs() {
        return array();
    }

    /**
     * DuplicateProduct() will duplicate the product.
     *
     * @param integer $noToCreate If you want to duplicate it more than once.
     * @param integer $offset     Offest.
     *
     * @return BClassProduct[], new products
     */
    public function duplicateProduct($noToCreate = 1, $offset = 0) {
        $products = array();
        $company = new BClassCompany($this->getCompanyID());
        $group = $this->getGroup();
        // Fix for 5516, here we calculate the array size or the number items in the div.
        $totalToCreate = $noToCreate + $offset;

        while ($noToCreate > 0) {
            $singulars = array();
            $plurals = array();
            $product = new BClassProduct(array());
            // Fix for 5516, we will use offset to get the next array position so as not to overwrite the existings one.
            $product->newProduct($company, 'Group', $group->getID(), $group->getProductOrder($this->getProductID()) + ($totalToCreate - $noToCreate + 1));

            $product->isDuplicated = TRUE;
            $products[] = $product;
            $this->duplicatedProductIDs[] = $product->getProductID();
            $noToCreate--;
        }

        return $products;
    }

    /**
     * NewProduct() creates a new row in Produit and ProduitModifStand.
     *
     * @param BClassCompany $company       Company.
     * @param string        $containerType Type 'Group' or 'SubCat'.
     * @param integer       $containerID   ContainerId.
     * @param integer       $order         Order.
     *
     * @return void
     */
    public function newProduct(BClassCompany $company, $containerType = '', $containerID = 0, $order = 0) {
        // Newly created Product?
        $this->_isFirstCreation = TRUE;
        // Start creating a record in the modification table (AUTO_INCREMENT).
        $this->itProductModification->setfirstModifUser($_COOKIE['VE_USER']);
        $this->itProductModification->setProfil(BackOffice::getPermission());

        if ($company->getStatus() >= 0) {
            $status = 1;
        } else {
            $status = -1;
        }

        $this->itProductModification->setVisibility($status);
        $this->itProductModification->setCompanyID($company->getCompanyID());
        if ($this->_imageModified) {
            $this->itProductModification->setImageModified($this->_imageModified);
        }

        // Create a new record in Produit with the same ID as in the modif table.
        $this->itProduct->setID($this->itProductModification->save());
        $this->itProduct->setVisibility(0);
        $this->itProduct->setCompanyID($company->getCompanyID());
        $this->itProduct->setInternalCreationDate();

        // On ajoute une chaine vide à tous les idpText pour corriger le pb de mysql strict.
        foreach(LanguageEnum::getTraditionalLanguages() as $language) {
            $this->itProduct->setIDPText(ucfirst($language), '');
            $this->itProduct->setIDPLink(ucfirst($language), '');
            $this->itProduct->setIDPTrad(ucfirst($language), '');
        }

        $isLocked = $company->isLocked($_POST['language']);
        if (TRUE === $isLocked) {
            $this->itProduct->setNotToRewrite(1);
        } else {
            $this->itProduct->setNotToRewrite(0);
        }

        if ($this->itProduct->isNewProduct()) {
            // Le produit est marqué NEW à sa création.
            $this->itProduct->setCreationDate(date('Y-m-d'));
            $productHelper = Application::getIocComponent('ProductHelper');
            $productService = Application::getIocComponent('ProductService');
            // Appel du service produits pour recuperer le bean produit.
            $productBean = $productService->getProductBean($this->getProductID(), Application::getSiteId());
            // Appel du helper produit pour recupèrer le nombre d'étoile.
            $starRanks = $productHelper->getStarRanks($company->getIVPNStatus(), $productBean, Application::getContextBean(), new DateTime());
            $this->itProduct->setStarRank($starRanks);
        } else {
            $this->itProduct->setCreationDate("0000-00-00");
        }


        $this->itProduct->save();

        // Add to group in all cases.
        if ($containerType == 'Group' && $containerID > 0) {
            $groupID = $containerID;
        } else {
            $collection = new ItemProductGroupCollection();
            $currentElement = current($collection->getCompanyGroups($company->getCompanyID()));
            if (is_object($currentElement)) {
                $groupID = $currentElement->getID();
            }
        }

        $group = new BClassProductContainerGroup($groupID);

        $group->addProduct($this->getProductID());
        if ($containerType == 'Group' && $order > 0) {
            $group->setProductOrder($this->getProductID(), $order);
        } else {
            $group->setProductOrder($this->getProductID(), $group->getProductsCount(NULL, NULL) + 1);
        }
    }

    /**
     * ResetOrderInGroup() sets the product to the last position in its group.
     *
     * @return void
     */
    public function resetOrderInGroup() {
        $group = $this->getGroup();
        $group->setProductOrder(
                $this->getProductID(), $group->getProductsCount(NULL, NULL)
        );
    }

    /**
     * CheckBrokenLinks.
     *
     * @param string $language Language.
     *
     * @return boolean
     */
    public function checkBrokenLinks($language) {
        if ($this->_brokenLink === FALSE) {
            $this->_brokenLink = array();

            $prodId = $this->getProductID();
            if (!empty($prodId)) {
                $query = 'SELECT ';

                $queryl = array();
                foreach (Application::getAllLanguage() as $l)
                    $queryl[] = 'Lien' . $l . 'NB';

                $query .= implode(',', $queryl) . ' FROM ProdDetailBrokenLinks WHERE RefProduit=' . $prodId;

                $res = AbstractItem::query($query);
                $row = mysql_fetch_assoc($res);
                if (FALSE !== $row) {
                    foreach (Application::getAllLanguage() as $l) {
                        if ($row['Lien' . $l . 'NB'] > 4) {
                            $this->_brokenLink[] = $l;
                        }
                    }
                }
            } else
                return FALSE;
        }

        if (in_array($language, $this->_brokenLink))
            return TRUE;
        else
            return FALSE;
    }

    /**
     * @return boolean
     */
    public function checkMandatoryFields() {
        $errors = array();
        $labelManager = Application::getIocComponent('LabelManager');
        $locale = WebContextManagerImpl::getLanguage();
        $siteId = WebContextManagerImpl::getSiteBean()->getId();

        // Cf. #17090 : On vérifie que le produit a un scénario associé pour droit=STAG et ON.
        // Si un scenario est manquant sur droit=ON OU que sur droit=STAG un scenario est manquant sur un produit dont le KW n'est pas modifié.
        // On renvoie une erreur.
        $boolIsScenarioMissing = (
                (TRUE === BackOffice::isAdmin() && NULL === $this->getScenarioId()) ||
                (
                    TRUE === BackOffice::isOutSourcer() &&
                    NULL === $this->getScenarioId() &&
                    FALSE === $this->isModifiedField('scenarioId')
                )
                );

        if (TRUE === $boolIsScenarioMissing) {
            // Produit sans scénario.
            $errors[] = $labelManager->translate('bo_products_missingScenario', $locale, $siteId);
        }

        if ($this->isNew() && $this->itProductModification && !$this->itProductModification->getImageModified()) {
            $errors[] = Translate(2186);
        }

        return $errors;
    }

    /**
     * Renseigne ImageModified.
     *
     * @param string $value ImageModified.
     *
     * @return void
     */
    public function setImageModified($value) {
        $this->_imageModified = $value;
    }

    /**
     * Affecte la valeur du champ isChecked.
     *
     * @param boolean $isChecked Flag correspondant à la validation manuelle d'un produit par un outsourceur.
     *
     * @return void
     */
    public function setIsChecked($isChecked) {
        $this->_isChecked = $isChecked;
    }

    /**
     * Indique le produit a une modification de type image en cours.
     *
     * @return boolean
     */
    public function hasModifiedImage() {
        if ($this->itProductModification && $this->itProductModification->getImageModified()) {
            return TRUE;
        }

        return FALSE;
    }

    /**
     * Retourne l'id de l'image en attente d'être marquée comme principale.
     *
     * @return integer|NULL
     */
    public function getModifiedImageId() {
        if ($this->itProductModification && $this->itProductModification->getImageModified()) {
            return (integer) $this->itProductModification->getImageModified();
        }

        return NULL;
    }

    /**
     * Retourne l'id de l'image en attente d'être supprimé.
     *
     * @return integer|NULL
     */
    public function getDeletedImageId() {
        if ($this->itProductModification && $this->itProductModification->getImageDeleted()) {
            return (integer) $this->itProductModification->getImageDeleted();
        }

        return NULL;
    }

    /**
     * Retourne une chaine correspondant au tableau sérialisé contenant le nouveau ordonnancement des images.
     *
     * @return string
     */
    public function getOrderedImage() {
        if ($this->itProductModification && $this->itProductModification->getImageOrdered()) {
            return $this->itProductModification->getImageOrdered();
        }

        return NULL;
    }

    /**
     * Renvoie TRUE si le produit est marqué comme nouveau (icone).
     *
     * @return boolean
     */
    public function isNewProduct() {
        if ($this->itProduct && $this->itProduct instanceof ItemProduct) {
            return $this->itProduct->isNewProduct();
        }

        return FALSE;
    }

    /**
     * Retourne l'icone 'New' si c'est un nouveau produit.
     *
     * @return string
     */
    public function renderNewIcon() {
        if ($this->isNewProduct()) {
            $icoNew = LibUrl::getBaseUrl('img') . '/layout/ico_new.gif';
            return '<img class="newIcon" src="' . $icoNew . '" alt="" />';
        } else {
            return '';
        }
    }

    /**
     * Indique si le produit est modifié ou non.
     *
     * @return boolean
     */
    public function isModified() {
        if (FALSE === $this->itProductModification) {
            return FALSE;
        }

        return TRUE;
    }

    /**
     * Retourne l' ImageBean de l'image principale.
     *
     * @param string  $strFormatName Nom du format de l'image ex: vo.
     * @param boolean $boolValidated Indique si on doit récupèrer l'image principale ou celle en cours de modification.
     *
     * @return ImageBean Le bean de l'image principale.
     *
     * @throws Exception Aucune image principale pour ce produit.
     */
    public function getMainPicture($strFormatName, $boolValidated = FALSE) {
        $imageProcessingManager = Application::getImageProcessingManagerInstance();

        if (TRUE === $this->hasModifiedImage() && FALSE === $boolValidated) {
            return $imageProcessingManager->getImageBeanById((integer) $this->itProductModification->getImageModified(), $strFormatName);
        } else if (TRUE === $this->isNew()) {
            throw new Exception('Aucune image principale pour ce produit');
        }

        $siteBean = Application::getContextBean()->getSiteBean();
        return $imageProcessingManager->getMainImageBeanByElementId($siteBean, $this->getProductID(), self::BUSINESS_TYPE_NAME, $strFormatName);
    }

    /**
     * Retourne le lien vers une no-image produit.
     *
     * @param string $strFormatName Format de la no-image.
     *
     * @return string
     */
    public function getNoImage($strFormatName) {
        return 'https://' . make_url_site(Application::getLanguage(), 'img') . '/images_' . Application::getSiteId() . '/' . '2ai/' . $strFormatName . 'p-' . Application::getLanguage() . '.jpg';
    }

    /**
     * Retourne le nombre d'images du prduit.
     *
     * @return boolean
     */
    public function countImages() {
        try {
            $imageProcessingManager = Application::getImageProcessingManagerInstance();
            return $imageProcessingManager->countActiveImages(Application::getSiteId(), (integer) $this->getProductID(), self::BUSINESS_TYPE_NAME);
        } catch (Exception $e) {
            return 0;
        }
    }

    /**
     * Permet de vérifier l'ordre des images en cas de modification de l'image principale.
     *
     * @return boolean TRUE si aucune action à faire.
     *                 FALSE en cas de mise à jour des ordres.
     */
    public function checkPendingImageSortModification() {
        // Si aucune modification d'image on ne vérifie pas l'ordre.
        if (FALSE === $this->hasModifiedImage()) {
            return TRUE;
        }

        $boolOrderModified = FALSE;

        // Récupération de l'ordonnancement des images.
        $orderedImage = $this->getOrderedImage();

        // On désérialise les données.
        $arrPendingOrderedImages = unserialize($orderedImage);

        $intDeletedImageId = $this->getDeletedImageId();
        $intNewMainImageId = $this->getModifiedImageId();

        // On récupère la liste des images pour le produit que l'on index dans un tableau.
        $imageProcessingManager = Application::getImageProcessingManagerInstance();
        $imageBeanList = $imageProcessingManager->getImageBeanListByElementId(WebContextManagerImpl::getSiteCommonId(), $this->getProductID(), self::BUSINESS_TYPE_NAME, 'pc');

        // Si aucune image en base et que des modifications images sont en cours, on annule les modifications.
        if (0 === $imageBeanList->getSize() && (NULL != $arrPendingOrderedImages || NULL != $intNewMainImageId || NULL != $intDeletedImageId)) {
            $this->removeImagePendingModification();
            return FALSE;
        }

        $arrActualOrderedImages = array();

        foreach ($imageBeanList as $imageBean) {
            $arrActualOrderedImages[$imageBean->getOrder()] = $imageBean->getId();
        }

        // On vérifie si l'image à supprimer et l'image principale existe.
        if ((NULL != $intDeletedImageId && !in_array($intDeletedImageId, $arrActualOrderedImages)) || (NULL != $intNewMainImageId && !in_array($intNewMainImageId, $arrActualOrderedImages))) {
            $this->removeImagePendingModification();
            return FALSE;
        }

        $intCountNewOrder = 0;

        if (TRUE === ParametersValidator::isArrayAndNotEmpty($arrPendingOrderedImages)) {
            foreach ($arrPendingOrderedImages as $intPendingOrder => $intPendingImageId) {
                if (FALSE === in_array((integer) $intPendingImageId, $arrActualOrderedImages)) {
                    unset($arrPendingOrderedImages[$intPendingOrder]);
                    $boolOrderModified = TRUE;
                }
            }

            $intCountNewOrder = count($arrPendingOrderedImages);

            if (NULL !== $intDeletedImageId) {
                $intCountNewOrder++;
            }
        }

        // Vérification de l'ordre des images.
        if (TRUE === empty($arrPendingOrderedImages) || $imageBeanList->getSize() !== $intCountNewOrder) {
            $arrNewOrderedImages[] = '' . $this->getModifiedImageId();
            foreach ($imageBeanList as $imageBean) {
                if ($imageBean->getId() == $intDeletedImageId || $imageBean->getId() == $intNewMainImageId) {
                    continue;
                }

                $arrNewOrderedImages[] = '' . $imageBean->getId();
            }

            $this->getModificationTools()->majModifProduitStand($this->getCompanyID(), $this->getProductID(), array('OrderImage' => serialize($arrNewOrderedImages)), BackOffice::getPermission());

            return FALSE;
        } else if (TRUE === $boolOrderModified) {
            $arrPendingOrderedImages = array_values(array_filter($arrPendingOrderedImages));
            $this->getModificationTools()->majModifProduitStand($this->getCompanyID(), $this->getProductID(), array('OrderImage' => serialize($arrPendingOrderedImages)), BackOffice::getPermission());

            return FALSE;
        }

        return TRUE;
    }

    /**
     * Retourne une instance de la classe de gestion des modifications des produits.
     *
     * @return OutilsDeModification
     */
    public function getModificationTools() {
        return $this->_tools;
    }

    /**
     * Supprime les modifications images sur un produit.
     *
     * @return void
     */
    public function removeImagePendingModification() {
        $this->getModificationTools()->majModifProduitStand($this->getCompanyID(), $this->getProductID(), array('ModifImage' => NULL, 'DeleteImage' => NULL, 'OrderImage' => NULL), BackOffice::getPermission());
    }

    /**
     * Définit si l'IDPText est bloqué (Réécrit par le contenu).
     *
     * @param string $language Langue de l'IDPText à vérifier.
     *
     * @return boolean
     */
    public function isIDPTextLocked($language) {
        // CF. #12894 Patch en attendant les autres langues et éviter une erreur SQL.
        // Seul le champ "isEnVeContent" a été créé à ce jour.
        if ('En' !== $language) {
            return FALSE;
        }

        if (NULL === $this->_isIDPTextLocked) {
            $isVeContent = 'is' . $language . 'VeContent';
            $query = 'SELECT ' . $isVeContent . ' as isVeContent FROM Produit WHERE ID = ' . $this->getProductID();
            $resultQuery = AbstractItem::query($query);

            $arrDatas = mysql_fetch_assoc($resultQuery);

            if (TRUE === isset($arrDatas['isVeContent']) && 1 == $arrDatas['isVeContent']) {
                $this->_isIDPTextLocked = TRUE;
            } else {
                $this->_isIDPTextLocked = FALSE;
            }
        }

        return $this->_isIDPTextLocked;
    }

    /**
     * Retourne isSpecialty().
     *
     * @return boolean
     */
    public function isSpecialty() {
        // On croise les valeurs automatique et manuelle.
        $isProductSpecialy = (TRUE === $this->isAutoSpecialty() || TRUE === $this->isManualySpecialy());

        return $isProductSpecialy;
    }

    /**
     * Retourne isAutoSpecialty().
     *
     * @return boolean
     */
    public function isAutoSpecialty() {
        $specializedStatus = $this->getSpecializedStatus();

        return ProductSpecializedStatusEnum::AUTOMATIC_SPECIALIZED === $specializedStatus;
    }

    /**
     * Retourne la valeur du champ isChecked.
     *
     * @return boolean
     */
    public function isChecked() {
        return $this->_isChecked;
    }

    /**
     * Détermine si un produit a été marqué comme spécialisé marnuellement.
     *
     * @return boolean|null Si null, la spécialité du produit n'a pas été manuellement changé.
     */
    public function isManualySpecialy() {
        $specializedStatus = $this->getSpecializedStatus();

        return ProductSpecializedStatusEnum::MANUALLY_SPECIALIZED === $specializedStatus;
    }

    /**
     * Récupère le status de spécialisation.
     *
     * @return integer
     */
    public function getSpecializedStatus() {
        return $this->_specializedStatus;
    }

    /**
     * Récupère le status de spécialisation.
     *
     * @param integer $specializedStatus Statut de spécialisation.
     *
     * @return void
     */
    public function setSpecializedStatus($specializedStatus) {
        $this->_specializedStatus = $specializedStatus;
    }

    /**
     * Supprime toutes les dépendances non centralisées avec le produit (Ex. ProductGroupOrder, IdpTextRewritingHistory, IdpTextRewritingSource).
     *
     * @return void
     *
     * @throws InformationSystemException En cas d'erreur lors d'une des requêtes.
     */
    private function _deleteOtherDependencies() {
        // Récupération du contexte d'application.
        $contextBean = WebContextManagerImpl::getContextBean();

        // Suppression des références au produit dans la table ProductGroupOrder.
        $sqlDeleteProductGroupOrder = 'DELETE FROM `ProductGroupOrder` WHERE `ProductID` = %d';
        $resDeleteProductGroupOrder = mysql_load_balanced_query(
                sprintf($sqlDeleteProductGroupOrder, $this->getProductID())
        );

        if (FALSE === $resDeleteProductGroupOrder) {
            throw new InformationSystemException(
            __CLASS__, __METHOD__, sprintf('Une erreur est survenue lors de la suppression des ProductGroupOrder du produit "%d"', $this->getProductID())
            );
        }

        // Delete the product price.
        $productPriceService = Application::getIocComponent('ProductPriceService');
        $productPriceService->deleteProductPrice(TypeCaster::toInteger($this->getProductID()), Application::getSiteId());

        // Delete Dans IdpTextRewritingSource.
        $sqlDeleteIdpTextRewritingSource = "DELETE FROM IdpTextRewritingSource WHERE productId = %d;";
        $resDeleteIdpTextRewritingSource = mysql_load_balanced_query(
                sprintf($sqlDeleteIdpTextRewritingSource, $this->getProductID())
        );

        if (FALSE === $resDeleteIdpTextRewritingSource) {
            throw new InformationSystemException(
            __CLASS__, __METHOD__, sprintf('Une erreur est survenue lors de la suppression des IdpTextRewritingSource du produit "%d"', $this->getProductID())
            );
        }

        // Delete Dans IdpTextRewritingHistory.
        $sqlDeleteIdpTextRewritingHistory = "DELETE FROM IdpTextRewritingHistory WHERE productId = %d;";
        $resDeleteIdpTextRewritingHistory = mysql_load_balanced_query(
                sprintf($sqlDeleteIdpTextRewritingHistory, $this->getProductID())
        );

        if (FALSE === $resDeleteIdpTextRewritingHistory) {
            throw new InformationSystemException(
            __CLASS__, __METHOD__, sprintf('Une erreur est survenue lors de la suppression des IdpTextRewritingHistory du produit "%d"', $this->getProductID())
            );
        }

        // Suppression des références au produit dans la table ProjectProduct.
        $sqlDeleteProjectProduct = 'DELETE FROM `ProjectProduct` WHERE `productId` = %d';
        $resDeleteProjectProduct = mysql_load_balanced_query(
                sprintf($sqlDeleteProjectProduct, $this->getProductID())
        );
        if (FALSE === $resDeleteProjectProduct) {
            throw new InformationSystemException(
            __CLASS__, __METHOD__, sprintf('Une erreur est survenue lors de la suppression des ProjectProduct du produit "%d"', $this->getProductID())
            );
        }

        // Suppression des videos.
        $this->_tools->supprimeVideosProduit($this->getProductID(), $this->getCompanyID(), $this->isNew());

        // Suppression des références au produit dans la table ProductSuggestion.
        /* @var $productSuggestionService ProductSuggestionService */
        $productSuggestionService = Application::getIocComponent('ProductSuggestionService');
        $productSuggestionService->deleteAllForProductId($contextBean->getPrefixDatabase(), TypeCaster::toInteger($this->getProductID()));
    }

    /**
     * Detecter si un produit fait partie d'une campagne de newsletter.
     *
     * @return boolean
     */
    public function isInNewsletter() {
        $requete = 'SELECT * FROM NLT_NewsletterContent WHERE productId = %d';
        $requete = sprintf($requete, $this->getProductID());

        $resNewsletter = mysql_load_balanced_query($requete);

        $arrDatas = mysql_fetch_assoc($resNewsletter);

        if( FALSE === $arrDatas) {
            return FALSE;
        }

        return TRUE;
    }

}

?>
