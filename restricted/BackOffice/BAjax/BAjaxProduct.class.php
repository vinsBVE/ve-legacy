<?php
/**
 * AJAX response for /restricted/productBackOffice.php
 * DEFAULT PARAMETER (_GET)
 * 		action = what to process
 * 		s = company ID
 * 		w = company password (+ admin password if needed)
 * 		droit = permission
 * 		containerType = 'SubCat' / 'Group'
 */
include_once Application::getPathBeginning() . '/restricted/BackOffice/BAjax/BAjax.class.php';
include_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassCompany.class.php';
include_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassProduct.class.php';
include_once Application::getPathBeginning() . '/scripts/utils.fun.php';
include_once Application::getPathBeginning() . '/restricted/OutilsDeModification.class.php';
include_once Application::getPathBeginning() . '/restricted/FicheSociete_Utils.func.php';
require_once VE_COMMONS_CONFIG_PATH . 'enums/UserTypeEnum.class.php';
require_once VE_COMMONS_CONFIG_PATH . 'enums/VeApplicationEnum.class.php';

/**
 * Classe BAjaxProduct.
 */
class BAjaxProduct extends BAjax
{
    // One of these 2 arrays must be filled each time a new action is created.
    protected $setActions = array(
        'addProduct'
        , 'deleteProducts'
        , 'GroupDialog'
        , 'moveToGroup'
        , 'cancelChanges'
        , 'ChangeProductOrder'
        , 'ChangeGroupOrder'
        , 'NewOrderList'
        , 'duplicateProducts'
        , 'SetData'
        , 'SaveServiceUnavailableData'
        , 'Add_Group'
        , 'Delete_Group'
        , 'TurnProductOnlineOrOffline'
        , 'Number'
        , 'Clear_All_Idp'
        , 'canEditCompany'
        , 'validNewsletter'
        , 'updateContact'
        , 'ValidOutSourcer'
        , 'setIDPData'
        , 'addProductFromNews'
        , 'uploadImage'
        , 'deleteImage'
        , 'sortImage'
        , 'cropImage'
        , 'changeSpecialty'
        , 'saveCheckedProductCheckbox'
        , 'resetIdpTextRewrittenStatus'
        , 'restoreVo'
        , 'SetReferenceData'
    );
    protected $getActions = array(
        'Retrieve_Modification_By'
        ,'GetListProductContainerView'
        ,'GetProductContainerView'
        ,'seeKW'
        ,'editProduct'
        ,'hasDuplicateValuesProduct'
        ,'ValidateSaveProducts'
        ,'VerifyPopulatedData'
        ,'validateOrderIfNoModification'
        ,'getMainPictureInformations'
        ,'getProductCategories'
        ,'getProductPriceBlock'
        ,'saveProductHighlightStatus'
        ,'saveFlagCheckBox'
        ,'productsGroupsSelectionPopin'
        ,'productsGroupsSelectionSave'
        , 'SetReferenceData'
    );

    protected $containerType;
    protected $company;

    /**
     * Instance du service VENG de gestion des groupes de produits.
     *
     * @var ProductGroupService
     */
    private $_productGroupService;

    /**
     * Service pour la gestion des produit.
     *
     * @var ProductService
     */
    private $_productService;

    /**
     * Instance TextCleaningHelper.
     *
     * @var TextCleaningHelper
     */
    private $_textCleaningHelper;

    public function sendResponse($action)
    {
        if (in_array($action, $this->setActions)) {
            $actionType = 'set';
        } else if (in_array($action, $this->getActions)) {
            $actionType = 'get';
        } else {
            $this->sendError("BAjaxProduct::action set/get? " . $action);
        }
        $this->containerType = $this->getParameter('containerType', true, 'Group');
        $this->company = new BClassCompany((int) $this->getParameter('s'));
        if ($actionType == 'set' && $this->getParameter('field', true) != 'MaxProductCustomer') {
            if (!$this->company->canEditCompany() && !BackOffice::isAdmin()) {
                $this->sendError(Translate(718));
            }
            #3283 - Enable feature to edit product link and description for downgraded company
            # ISS#5689 - Modified the condition to check first if it is downgraded company and when the interface is CLIENT then display the pop up
            if ($this->company->isDownGraded()) {
                logAction($this->company->getCompanyID(), $this->getParameter('profil'), 'ESSAI_MODIF_PROD', $this->company->getCompanyID(), 'TENTATIVE', 'Tentative de modification des produits', Application::getLanguage());
                if (BackOffice::isClient()) {
                    include_once (Application::getPathBeginning() . '/restricted/FicheSociete.func.php');
                    $this->setHeader('ERROR', 'error');
                    $this->sendFrame(Translate(2066), getDownGraded($this->company->getCompanyID(), $this->getParameter('w'), null, Application::getLanguage(), 0));
                }
            }
        }
        parent::sendResponse($action);
    }

    public function addProduct()
    {
        if (BackOffice::isClient() && $this->company->getMaxProductCustomer() <= $this->company->getProductsCount(true)) {
            $this->sendError(Translate(1023));
        }

        $product = new BClassProduct(array());

        try {
            $product->newProduct(
                $this->company
                ,
                $this->containerType
                ,
                $this->getParameter('containerID', true)
                ,
                $this->getParameter('order', true)
            );
            $products = array($product);
            $productIDs = array($product->getProductID());

            // On vérifie que l'ajout de ce produit s'est bien déroulé.
            $this->_checkNewProduct($product->getProductID());
        } catch (Exception $exc) {
            Application::getLogManagerInstance()->logStackTrace('ajout', $exc);
            $product->delete(TRUE);
            $this->sendError(Translate(2066));
        }

        // On définit les headers personnalisés autorisés au navigateur.
        $this->setHeader('Access-Control-Expose-Headers', 'containerIDs, newProductIDs');
        $this->setHeader('newProductIDs', implode(',', $productIDs));
        $this->editProduct($products, FALSE);
    }

    /**
     * Méthode d'édition d'un ou des produits.
     *
     * @param array|integer $products Identifiants produits.
     *
     * @return void
     */
    public function editProduct($products = FALSE, $addHeaderAccessControl = TRUE)
    {
        if ($products) {
            // Add a product.
            $title = 1963;
        } else {
            // Product modification.
            $title = 1969;
            $newBProduct = new BClassProduct($this->getParameter('productID'));
            $products = array($newBProduct);
        }

        $editedProductIDs = $this->getParameter('editedProductIDs', TRUE);
        if (FALSE !== $editedProductIDs) {
            foreach (explode(',', $editedProductIDs) as $productID) {
                $newBProduct = new BClassProduct($productID);
                array_unshift($products, $newBProduct);
            }
        }

        $containerIDs = array();
        foreach ($products as $product) {
            $containerIDs = array_merge($containerIDs, $product->getContainerIDs($this->containerType));
        }

        $containerID = $this->getParameter('containerID', TRUE);
        if (FALSE !== $containerID) {
            $containerID = current($containerIDs);
        }

        // On définit les headers personnalisés autorisés au navigateur si nécessaire (cette méthode est appelée en interne pas addProduct).
        if ($addHeaderAccessControl) {
            $this->setHeader('Access-Control-Expose-Headers', 'containerIDs');
        }

        $this->setHeader('containerIDs', implode(',', $containerIDs));
        BackOffice::includeBFile('BView/Product/BViewListProductPopup.class.php');

        $view = new BViewListProductPopup($products, $this->containerType, $containerID);
        $this->sendFrame(htmlentities(Translate($title), ENT_COMPAT, PROJECT_CHARSET), $view->getRenderedContent());
    }

    public function duplicateProducts()
    {
        $original = new BClassProduct($this->getParameter('productID'));
        $products = array($original);
        $ContainerIDs = $original->getContainerIDs($this->containerType);

        // On définit les headers personnalisés autorisés au navigateur.
        $this->setHeader('Access-Control-Expose-Headers', 'containerIDs, duplicatedProductIDs');
        $this->setHeader('containerIDs', implode(',', $ContainerIDs));
        if ($editedProductIDs = $this->getParameter('editedProductIDs', TRUE)) {
            $editedProductIDs = explode(',', $editedProductIDs);
            $editedProductIDsSize = 0;//Fix for Sharepoint issue 5516, here we are trying to get the existing numbers of items in the div container
            foreach ($editedProductIDs as $productID) {
                if ($productID != $original->getProductID()) {
                    $editedProductIDsSize++;
                    $original->duplicatedProductIDs[] = $productID;
                    $editDuplicateProduct = new BClassProduct($productID);
                    $editDuplicateProduct->isDuplicated = true;
                    $products[] = $editDuplicateProduct;
                }
            }
        }
        $newDuplicateProducts = $original->duplicateProduct($this->getParameter('number'), $editedProductIDsSize);
        $products = array_merge($products, $newDuplicateProducts);
        $this->setHeader('duplicatedProductIDs', implode(',', $original->duplicatedProductIDs));
        BackOffice::includeBFile('BView/Product/BViewListProductPopup.class.php');
        $view = new BViewListProductPopup($products, $this->containerType, current($ContainerIDs));
        $this->sendFrame(Translate(1024), $view->getRenderedContent());
    }

    public function deleteProducts()
    {

        // Initialisation des variables.
        $productManagementService = Application::getIocComponent('ProductManagementService');
        $from = $this->getParameter('from');
        $labelManager = Application::getLabelManager();
        $language = Application::getLanguage();
        $siteId = WebContextManagerImpl::getSiteBean()->getId();

        foreach (explode(',', $this->getParameter('productIDs')) as $productID) {

            // On lance le web service pour verifier si le produit est dans une newsletter et si il peut être supprimé.
            $resultNlt = $productManagementService->checkProductInNewsletter(Application::getContextBean(), $productID);
            $duration = $resultNlt['newsletterCustodyDuration'];
            $replaceMap = new Map();

            if (FALSE === $resultNlt['canBeDeleted']) {
                $duration = $resultNlt['newsletterCustodyDuration'];
                // Boucle sur toutes les dates.
                foreach ($resultNlt['sendingDates'] as $value) {
                    $replaceMap->add('sendingDates', $value);
                }
                $replaceMap->add('newsletterCustodyDuration', $duration);
                $replaceMap->add('productId', $productID);
                $errorMessage = $labelManager->translate('bo_product_NotdeleteProduct_InNewsletter', $language, $siteId, $replaceMap);
                $this->sendError($errorMessage);
            }

            // On lance le web service pour verifier si le produit est pushé et si il peut être supprimé.
            $resultBook = $productManagementService->checkProductInBooking(Application::getContextBean(), $productID, '4');
            if (FALSE === $resultBook['canBeDeleted']) {
                $replaceMap->add('productId', $productID);
                foreach ($resultBook['startDate'] as $value) {
                    $replaceMap->add('startDate', $value);
                }
                $errorMessage = $labelManager->translate('bo_product_NotdeleteProduct_InBooking', $language, $siteId, $replaceMap);
                $this->sendError($errorMessage);
            }

            // Si le produit peut être supprimé et que nous sommes dans l'interface produit.
            if (TRUE === $resultNlt['canBeDeleted'] && TRUE === $resultBook['canBeDeleted']) {
                // Si la suppression est faite depuis le BO produit alors on envoie le produit dans l'interface de comparaison.
                // On supprime directement si c'est un nouveau produit (sans scenarioId) et qu'on est admin (droit=ON)
                if ($from === 'ficProd') {
                    $isNewProduct = (bool) $this->getParameter('newProduct', TRUE, FALSE);
                    $product = new BClassProduct($productID);
                    // Puis le produit lui-même.
                    $forceSuppression = $this->getParameter('forceSuppression', TRUE) ? $this->getParameter('forceSuppression') : 0;
                    $product->delete($isNewProduct, $forceSuppression);
                    if (FALSE === $replaceMap->isEmpty()) {
                        $this->sendTEXT($replaceMap->get('sendingDates'));
                    }
                } else {
                    // Dans les autres cas, on lance le WS
                    // On lance le web service et on recupere le retour JSON.
                    $productManagementService->deleteProduct(
                        Application::getContextBean(),
                        $productID,
                        VeApplicationEnum::getApplicationName(VeApplicationEnum::PHP_ADMIN)
                    );
                }
            }
        }
    }

    public function GroupDialog()
    {
        BackOffice::includeBFile('BView/Company/BViewUnitFloatingBar.class.php');
        $view = new BViewUnitFloatingBar($this->company);
        $this->sendFrame(Translate(1986), $view->renderGroupSelection());
    }

    public function moveToGroup()
    {
        $newGroupID = $this->getParameter('groupID');
        $newGroup = new BClassProductContainerGroup($newGroupID);
        $containerIDs = array($newGroupID => $newGroupID);
        foreach (explode(',', $this->getParameter('productIDs')) as $productID) {
            $product = new BClassProduct($productID);
            $arrayContainerIDs = $product->getContainerIDs($this->containerType);
            if ($groupID = array_shift($arrayContainerIDs)) {
                $oldGroup = new BClassProductContainerGroup($groupID);
                $oldGroup->removeProduct($productID); // have to remove first
                $newGroup->addProduct($productID);
                $containerIDs[$groupID] = $groupID;
            }
        }

        // On définit les headers personnalisés autorisés au navigateur.
        $this->setHeader('Access-Control-Expose-Headers', 'containerIDs');
        $this->setHeader('containerIDs', implode(',', $containerIDs));
    }

    public function cancelChanges()
    {
        $this->company->cancelChanges();
    }

    public function ChangeProductOrder()
    {
        $productID = $this->getParameter('productID');
        $containerID = $this->getParameter('containerID');
        $container = new BClassProductContainerGroup($containerID);

        $moveToProductID = $this->getParameter('moveToProductID', true);
        $newOrder = $this->getParameter('newOrder', true);

        if (is_numeric($moveToProductID)) {
            //move forward
            if ($container->getProductOrder($moveToProductID) > $container->getProductOrder($productID)) {
                $container->setProductOrder(
                    $productID,
                    $container->getProductOrder($moveToProductID)
                );
            } else { //move backward
                //increment 1 as javascript is providing the product id before the new position for moveToProductID
                $container->setProductOrder(
                    $productID,
                    $container->getProductOrder($moveToProductID) + 1
                );
            }
        } else if (is_numeric($newOrder)) {
            $container->setProductOrder($productID, $newOrder);
        } else {
            $this->sendError('no order provided for product ' . $productID);
        }

        // A la fin de l'update de chaque produit, on force le flush des varnish.
        updateForceFlushFlag($this->company->getCompanyID(), Application::getSiteId());

        $this->sendTEXT('1');

    }

    public function ChangeGroupOrder()
    {
        // CF. #13901 - Echange des ordres.
        $sourceGroupId = TypeCaster::toInteger($this->getParameter('source'));
        $targetGroupId = TypeCaster::toInteger($this->getParameter('destination'));
        $siteName = Application::getContextBean()->getSiteBean()->getName();
        $this->_getProductGroupService()->switchOrder($sourceGroupId, $targetGroupId, $siteName);
        $this->sendTEXT('1');
    }

    public function NewOrderList()
    {
        // CF. #14182
        try {
            $idLists = explode('-', $this->getParameter('listId'));
            $companyId = TypeCaster::toInteger($this->company->getCompanyID());
            $siteName = Application::getContextBean()->getSiteBean()->getName();
            $groupIdList = new ArrayList();

            foreach ($idLists as $key => $id) {
                $groupIdList->add(TypeCaster::toInteger($id));
            }

            $this->_getProductGroupService()->updateOrderForGroupIdListForCompanyId($groupIdList, $companyId, $siteName);

            $this->sendTEXT('1');
        } catch (Exception $exc) {
            // Erreur lors lors de la mise à jour d'un groupe de produit. => envoi de mail() + log.
            $logManager = Application::getLogManagerInstance();
            $message = "[BAjaxProduct] Une erreur est survenue lors de la mise à jour des ordres de groupe de produit :\n
              Site: " . Application::getSiteId() . "\n
              Exception reçue : " . $exc->getMessage() . "\n
              StackTrace : " . $exc->getTraceAsString() . "\n
              POST: " . var_export($_POST, TRUE) . "\n
              GET: " . var_export($_GET, TRUE) . "\n
              REMOTE ADDRESS: " . Application::getVisitorIp();
            $logManager->logAndSendEmail(LogLevels::ERROR, $message);
            $this->sendError(Translate(2066));
        }
    }

    public function SetData()
    {
        $this->_getTextCleaningHelper();
        $field = $this->getParameter('field');
        $value = $this->getParameter('value');
        $set_data_lang = Application::getRequestParameterValue('set_data_lang', null);
        $setLabelSocieteRef = FALSE;
        switch (mb_strtolower($this->getParameter('level'), PROJECT_CHARSET)) {
            case 'company':
                $bclass = $this->company;
                break;
            case 'group':
                try {
                    $groupId = $this->getParameter('item_id');
                    $intGroupId = TypeCaster::toInteger($groupId);
                    $siteName = Application::getContextBean()->getSiteBean()->getName();
                    if ('Name' === $field) {
                        $lang = $this->getParameter('set_data_lang');
                        $this->_saveOrUpdateProductGroupName($groupId, $value, $lang);
                        $this->sendTEXT('1');

                    } elseif ('isGenericGroupName' === $field) {
                        $isGenericGroupName = TypeCaster::toBoolean($value);
                        $productGroupeBean = $this->_getProductGroupService()->getProductGroupBeanById(
                            $intGroupId,
                            $siteName
                        );
                        $productGroupeBean->setIsGenericGroupName($isGenericGroupName);
                        $this->_productGroupService->update($productGroupeBean, $siteName);
                        $this->_updateProductGroupStatus($productGroupeBean);
                        $this->sendTEXT('1');

                    } elseif ('UrlCustomerGroup' === $field) {
                        $productGroupeBean = $this->_getProductGroupService()->getProductGroupBeanById(
                            $intGroupId,
                            $siteName
                        );
                        $productGroupeBean->setUrlCustomerGroup($value);
                        $this->_productGroupService->update($productGroupeBean, $siteName);
                        $this->_updateProductGroupStatus($productGroupeBean);
                        $this->sendTEXT('1');

                    } else {
                        $this->sendTEXT('0');
                    }
                } catch (Exception $exc) {
                    // Erreur lors lors de la mise à jour d'un groupe de produit. => envoi de mail() + log.
                    $logManager = Application::getLogManagerInstance();
                    $message = "[BAjaxProduct] Une erreur est survenue lors de la mise à jour d'un groupe de produit :\n
                      Site: " . Application::getSiteId() . "\n
                      Exception reçue : " . $exc->getMessage() . "\n
                      StackTrace : " . $exc->getTraceAsString() . "\n
                      POST: " . var_export($_POST, TRUE) . "\n
                      GET: " . var_export($_GET, TRUE) . "\n
                      REMOTE ADDRESS: " . Application::getVisitorIp();
                    $logManager->logAndSendEmail(LogLevels::ERROR, $message);

                    $this->sendError(Translate(2066));
                }

                // Si la sauvegarde s'est bien passé, on saute le reste de la fonction
                return;
                break;
            case 'product':
                $bclass = new BClassProduct($this->getParameter('item_id'));
                break;
            case 'labelsocieteref':
                $setLabelSocieteRef = TRUE;
                break;
        }

        if (TRUE === $setLabelSocieteRef) {
            try {
                $kwrefSocieteService = Application::getIocComponent('KwRefSocieteService');
                $companyService = Application::getIocComponent('CompanyService');
                $siteName = Application::getSiteId();

                if (empty($value)) {
                    // Si le champs est vide alors on update le champs dans la table société à vide (null).
                    $companyService->updateCompanyLabelSocieteRefId(NULL, $this->company->getCompanyID(), $siteName);
                } else {
                    $labelSocieteRefBean = $kwrefSocieteService->findLabelSocieteRefBeanByLabel($value, $siteName);
                    if (NULL === $labelSocieteRefBean) {
                        // Ce label SociétéRef n'existe pas on le creer. Il n'y a pas de raison de stopper
                        $labelSocieteRefBean = new LabelSocieteRefBean();
                        $labelSocieteRefBean->setLabel($value);
                        $labelSocieteRefBean = $kwrefSocieteService->insertLabelSocieteRefBean($labelSocieteRefBean, $siteName);
                    }
                    $companyService->updateCompanyLabelSocieteRefId($labelSocieteRefBean->getId(), $this->company->getCompanyID(), $siteName);
                }
            } catch (Exception $e) {
                $this->sendError('Une erreur de traitement est survenue.');
            }
        } else {
            if ('CreationDate' === $field) {
                $companyService = Application::getIocComponent('CompanyService');
                $companyBean = $companyService->getCompanyBean($this->company->getCompanyID(), Application::getContextBean()->getPrefixDatabase());
                $productId = $bclass->itProduct->getUniqueID();
                // Met à jour l'étoilage pour un produit ainsi que la date new.
                $this->_getProductService()->updateStarRanks(
                    $companyBean->getIvpn(),
                    $productId,
                    Application::getSiteId(),
                    Application::getContextBean(),
                    $value
                );
            } else {
                if (!isset($set_data_lang)) {
                    $bclass->{'set' . $field}($value);
                } else {
                    $bclass->{'set' . $field}($set_data_lang, $value);
                }
            }
        }
        $this->sendTEXT('1');
    }

    public function GetListProductContainerView()
    { //Returns Body of ProductContainer without Header
        BackOffice::includeBFile('BView/ProductContainer/BViewListProductContainer.class.php');
        $listProductContainer = new BViewListProductContainer($this->company, 'Group');
        $listProductContainer->setUseProductContainerState(false);
        $this->sendXML($listProductContainer->getHtmlBody());
    }

    public function GetProductContainerView()
    {
        //Returns the Full Product Container display
        $containerID = $this->getParameter('grpSubCatId');
        $displayMode = $this->getParameter('displayMode');
        $orderBy = Application::getRequestParameterValue('orderBy');
        $class = 'BClassProductContainerGroup';
        $productContainer = new $class($containerID);
        $productContainer->loadProductList($this->company->getCompanyID());
        $productContainer->setState($this->getParameter('displayMode'));

        $productContainer->setOrderBy($this->getParameter('orderBy'));
        $productContainer->sortProducts();

        // CF. #13901 Cas particulier en cas de changement d'affichage en mode 'Group'.
        $siteName = Application::getContextBean()->getSiteBean()->getName();
        $groupId = TypeCaster::toInteger($containerID);
        $productGroupNameBeanList = $this->_getProductGroupService()->findProductGroupNameBeanListByGroupId($groupId, $siteName);
        foreach ($productGroupNameBeanList as $productGroupNameBean) {
            $setterName = 'setName' . ucfirst(strtolower($productGroupNameBean->getLanguage()));
            $productContainer->$setterName($productGroupNameBean->getName());
        }

        BackOffice::includeBFile('BView/ProductContainer/BViewUnitProductContainer_Group.class.php');
        $productContainerView = new BViewUnitProductContainer_Group($productContainer);

        // On définit les headers personnalisés autorisés au navigateur.
        $this->setHeader('Access-Control-Expose-Headers', 'containerID');
        $this->setHeader('containerID', $containerID);
        $this->sendXML($productContainerView->getRenderedContent());
    }

    public function Add_Group()
    {
        try {
            // CF. #13901 Récupération du service.
            $productGroupService = $this->_getProductGroupService();
            $companyId = TypeCaster::toInteger($this->company->getCompanyID());
            $groupName = $this->getParameter('name');
            $siteName = Application::getContextBean()->getSiteBean()->getName();
            $productGroupBean = $productGroupService->createProductGroup($companyId, $groupName, 'En', $siteName);
            $productGroupNameBean = $this->_productGroupService->findProductGroupNameBeanByGroupIdAndLanguage($productGroupBean->getId(), 'En', $siteName);

            // Construction de rendu HTML du nouveau groupe.
            $productContainerGroup = new BClassProductContainerGroup();
            $productContainerGroup->setID($productGroupBean->getId());
            $productContainerGroup->setName($productGroupNameBean->getName());
            $productContainerGroup->setOrder($productGroupBean->getOrder());
            $productContainerGroup->setCompanyID($companyId);
            $productContainerGroup->loadProductList($companyId);
            BackOffice::includeBFile('BView/ProductContainer/BViewUnitProductContainer_Group.class.php');
            $productContainerGroupView = new BViewUnitProductContainer_Group($productContainerGroup);

            $this->sendXML($productContainerGroupView->getRenderedContent());
        } catch (Exception $exc) {
            // Erreur lors lors de l'ajout d'un groupe de produit. => envoi de mail() + log.
            $logManager = Application::getLogManagerInstance();
            $message = "[BAjaxProduct] Une erreur est survenue lors de l'ajout d'un groupe de produit. :\n
              Site: " . Application::getSiteId() . "\n
              Exception reçue : " . $exc->getMessage() . "\n
              StackTrace : " . $exc->getTraceAsString() . "\n
              POST: " . var_export($_POST, TRUE) . "\n
              GET: " . var_export($_GET, TRUE) . "\n
              REMOTE ADDRESS: " . Application::getVisitorIp();
            $logManager->logAndSendEmail(LogLevels::ERROR, $message);

            $this->sendError(Translate(2066));
        }
    }

    public function Delete_Group()
    {
        // CF. #13901 Récupération du service.
        $productGroupService = $this->_getProductGroupService();
        $labelManager = Application::getLabelManager();

        try {
            $groupId = TypeCaster::toInteger($this->getParameter('group_id'));
            $siteName = WebContextManagerImpl::getSiteBean()->getName();
            $productGroupService->deleteByGroupId($groupId, $siteName);
            $this->sendTEXT('1');
        } catch (FunctionalException $exc) {
            $language = Application::getLanguage();
            $siteId = WebContextManagerImpl::getSiteBean()->getId();
            $errorMessage = $labelManager->translate("bo_product_deleteGroup_errorGroupNotEmptyMessage", $language, $siteId);
            $this->sendError($errorMessage);

        } catch (RestRequestResultException $exc) {
            // Erreur lors lors de la suppression d'un groupe de produit. => envoi de mail() + log.
            $logManager = Application::getLogManagerInstance();
            $message = "[BAjaxProduct] Une erreur est survenue lors de la suppression d'un groupe de produit :\n
              Site: " . Application::getSiteId() . "\n
              Exception reçue : " . $exc->getMessage() . "\n
              StackTrace : " . $exc->getTraceAsString() . "\n
              Previous exception : " . $exc->getMessageHistory() . "\n
              POST: " . var_export($_POST, TRUE) . "\n
              GET: " . var_export($_GET, TRUE) . "\n
              REMOTE ADDRESS: " . Application::getVisitorIp();
            $logManager->logAndSendEmail(LogLevels::ERROR, $message);

            $this->sendError(Translate(2066));
        }
    }

    public function TurnProductOnlineOrOffline()
    {
        $s = $this->getParameter('s');
        $profil = $this->getParameter('profil');

        $list = json_decode(stripslashes(Application::getRequestParameterValue('list', null)), true);
        $visibility = $this->getParameter('Visibility');

        foreach ($list as $product_id) {
            $productClass = new BClassProduct($product_id);
            $productClass->setProductStatus($visibility);

            // Si on met offline un produit, on log l'action en BDD.
            if (0 == $visibility) {
                logAction($s, $profil, 'PRODUIT', $product_id, 'OFFLINE', 'Mise offline du produit  ' . $product_id);
            }
        }
        $this->sendTEXT('1');
    }


    /*
     * Return number of product : online and OffLine
     *
     */
    public function Number()
    {
        $total_products = $this->company->getProductsCount(true);
        $online_products = sizeof($this->company->getOnlineProductsID());
        $offline_products = $total_products - $online_products;
        $this->sendTEXT($online_products . '-' . $offline_products);
    }

    /**
     * Retourne le code html pour le popin de sélection des groupes pour un produit.
     *
     * @return void
     */
    public function productsGroupsSelectionPopin()
    {
        $productId = Application::getRequestParameterValue('productId', null);
        $productId = TypeCaster::toInteger($productId);

        // On récupère la société du produit.
        $siteName = Application::getContextBean()->getSiteBean()->getName();
        $productBean = $this->_getProductService()->getProductBean($productId, $siteName);

        // Et on récupère la vue.
        BackOffice::includeBFile('BView/Product/BViewUnitProductGroupsChoicePopup.class.php');
        $view = new BViewUnitProductGroupsChoicePopup($productBean->getRefSociete(), $productId);
        return $view->getRenderedContent();
    }

    /**
     * Enregistre les groupes associés à un produit.
     *
     * @return void
     */
    public function productsGroupsSelectionSave()
    {
        $productId = Application::getRequestParameterValue('productId', null);
        $productId = TypeCaster::toInteger($productId);

        $productGroupsJson = Application::getRequestParameterValue('productGroupIds', null);
        $productGroupsIdsList = json_decode($productGroupsJson);

        // On récupère les produits déjà associés au groupe.
        $productGroupService = $this->_getProductGroupService();
        $siteName = Application::getContextBean()->getSiteBean()->getName();
        $language = mb_strtoupper(Application::getLanguage(), PROJECT_CHARSET);

        $alreadyAffectedGroupsMap = $productGroupService->findProductGroupNamesMapByProductId($language, $productId, $siteName);
        $alreadyAffectedGroupsIdsList = array_keys($alreadyAffectedGroupsMap->toArray());

        // On détermine quels groupes sont à retirer au produit.
        $groupsIdsToDelete = array_diff($alreadyAffectedGroupsIdsList, $productGroupsIdsList);
        // Et quels autres sont à ajouter.
        $groupsIdsToAdd = array_diff($productGroupsIdsList, $alreadyAffectedGroupsIdsList);

        // On supprime.
        foreach ($groupsIdsToDelete as $productGroupIdToDelete) {
            $productGroupOrderBean = new ProductGroupOrderBean();
            $productGroupOrderBean->setGroupID($productGroupIdToDelete);
            $productGroupOrderBean->setProductID($productId);
            $this->_productGroupService->deleteProductGroupOrder($productGroupOrderBean, $siteName);
        }

        // Puis on ajoute.
        foreach ($groupsIdsToAdd as $productGroupIdToAdd) {
            $this->_productGroupService->createProductGroupOrder($productGroupIdToAdd, $productId, $siteName);
        }

        $this->sendTEXT('1');
    }

    public function SaveServiceUnavailableData()
    {
        //Save Service Unavailable data and return the view of the container
        $field = array('IDPLien', 'IDPTexte', 'PDF', 'Gima', 'Video', 'ContactUs', 'OuAcheter');
        foreach ($field as $name) {
            $tmp = explode('/', Application::getRequestParameterValue($name, ''));
            if (sizeOf($tmp) >= 3) {
                $valSql = date("Y-m-d H:i:s", mktime(0, 0, 0, $tmp[1], $tmp[0], $tmp[2]));
            } else {
                $valSql = null; // Echec
            }

            ${$name} = $valSql;
        }
        BackOffice::includeBFile('BView/Company/BViewUnitUnavailableData.class.php');
        $this->company->setUnavailableData($IDPLien, $IDPTexte, $PDF, $Gima, $Video, $ContactUs, $OuAcheter);

        foreach ($field as $value) {
            if ($_POST[$value] != $_POST[$value . '_Old']) {
                //log les modifications.
                logAction(
                    $this->getParameter('s'),
                    $this->getParameter('profil'),
                    'SERVICE_IMPOSSIBLE',
                    $this->getParameter('s'),
                    mb_strtoupper($value, PROJECT_CHARSET),
                    $value . ' : de ' . $_POST[$value . '_Old'] . ' a ' . $_POST[$value],
                    Application::getLanguage()
                );

            }
        }

        $serviceUnavailableContainer = new BViewUnitUnavailableData($this->company);
        $this->sendXML($serviceUnavailableContainer->getHtml_ServiceImpossible());
    }

    public function Clear_All_Idp()
    {
        // On récupère la liste des trads à supprimer.
        $tradToDelete = $this->getParameter('tradToDelete', true, []);
        if (count($tradToDelete) > 0) {
            /* @var $translationReviewService TranslationReviewService */
            $translationReviewService = Application::getIocComponent('TranslationReviewService');

            $products = $this->company->getProducts();
            // On appelle le WS de suppression des trad si on a des descriptions supprimés par les RC.
            $translationReviewService->deleteTranslationReviewForCompany(Application::getSiteId(), $this->company->getCompanyID(), $tradToDelete);
        }

        //clear all products' IDP txt or www based on the input vider_txt_lg or vider_www_lg
        if ($this->company->emptyIDPs(explode(',', $this->getParameter('emptyIDPs')))) {
            $this->sendTEXT('1');
        } else {
            $this->sendError(Translate(2061));
        }
    }

    public function Retrieve_Modification_By()
    {
        BackOffice::includeBFile('BView/Company/BViewUnitBackOfficeMenu.class.php');
        $alertHtml = new BViewUnitBackOfficeMenu($this->company);
        $result = '';
        $html = $alertHtml->getHtmlModificationDetail($this->getParameter('s'), $this->getParameter('w'), $result);

        // On définit les headers personnalisés autorisés au navigateur.
        $this->setHeader('Access-Control-Expose-Headers', 'MODDETAIL');
        $this->setHeader('MODDETAIL', $result);
        $this->sendXML($html);
    }

    /**
     * Enregistre la validation manuelle d'une fiche produit.
     *
     * @return void
     */
    public function saveCheckedProductCheckbox()
    {
        // On loggue le clic dans logAction annonceur
        $s = $this->getParameter('s');
        $profil = $this->getParameter('profil');
        $isChecked = TypeCaster::toBoolean($this->getParameter('isChecked'));

        $productId = $this->getParameter('productId');

        if (TRUE === $isChecked) {
            // On ne loggue que le "cochage" de la case.
            logAction(
                $s,
                $profil,
                'PRODUIT',
                $productId,
                'MODIFICATION',
                'Case cochée vérif ok du produit ' . $productId
            );
        }

        // On récupère le ProductBean du produit.
        $productService = Application::getIocComponent('ProductService');
        $productBean = $productService->getProductBean(
            $productId,
            WebContextManagerImpl::getSiteId()
        );

        $productBean->setIsChecked($isChecked);
        $productService->updateProductBean($productBean, WebContextManagerImpl::getSiteId());

        echo json_encode(TRUE);
    }

    /**
     * Enregistre le statut 'Mis en avant' d'un produit.
     *
     * @return void
     */
    public function saveProductHighlightStatus()
    {
        $highlightStatus = $this->getParameter('highlightStatus');
        $highlightStatus = TypeCaster::convertStringToBoolean($highlightStatus);

        $productId = $this->getParameter('productId');
        $productId = TypeCaster::convertStringToInteger($productId);

        $siteName = Application::getContextBean()->getSiteBean()->getName();
        $productService = Application::getIocComponent('ProductService');

        // On récupère le bean du produit.
        $productBean = $productService->getProductBean($productId, $siteName);

        // On vérifie qu'il s'agit bien d'un produit de la société courante.
        if ($productBean->getRefSociete() !== $this->company->getCompanyID()) {
            echo json_encode(false);
            return;
        }

        // On modifie le flag isHighlighted
        $productBean->setIsHighlighted($highlightStatus);

        // Puis on met à jour le produit.
        $productService->updateProductBean($productBean, $siteName);

        echo json_encode(true);
    }

    public function saveFlagCheckBox()
    {
        $checkBoxStatus = $this->getParameter('checkBoxStatus');
        $language = $this->getParameter('language');
        if ($checkBoxStatus === "false") {
            $checkBoxStatus = null;
        }
        $this->company->setHaveWebSite($language, $checkBoxStatus);
    }

    public function canEditCompany()
    {
        $this->sendTEXT('-'); // this action does nothing, we are just testing if we can edit
    }

    /**
     * WS appelé lors de l'ouverture de la popin de modification des images.
     * Il permet de prévenir des modifications ou suppression des images tant que le produit est présent dans une newsletter validée ou une réservation.
     */
    public function validNewsletter()
    {
        $productManagementService = Application::getIocComponent('ProductManagementService');
        $hasErrors = FALSE;
        $errorMessage = "";
        $productID = $this->getParameter('productId');
        $labelManager = Application::getLabelManager();


            // On s'assure que le produit n'est pas dans une newsletter validée
            $result = $productManagementService->checkProductInValidNewsletter(Application::getContextBean(), $productID);

            // Le fait que le contenu soi dans une newsletter valide on ne peut pas modifier ou supprimer l'image principale.
            if (TRUE === $result['isValid']) {
                $replaceMap = new Map();
                $date = null;
                // Boucle sur toutes les dates.
                foreach ($result['sendingDates'] as $value) {
                    $replaceMap->add('sendingDates', $value);
                    $date = new DateTime($value);
                }
                $date->add(new DateInterval('P15D'));
                $replaceMap->add('validationDate', date_format($date, 'Y-m-d'));
                $errorMessage = $labelManager->translate(
                    'bo_product_NotUpdateProduct_InNewsletter',
                    Application::getLanguage(),
                    WebContextManagerImpl::getSiteBean()->getId(),
                    $replaceMap
                );

                $hasErrors = TRUE;
            }       

        // Si on a détécté des erreurs, on affiche le message.
        // C'est plus robuste de tester avec ce booléen car le message peut être vide s'il n'est pas traduit.
        if ($hasErrors) {
            $this->sendError($errorMessage);
        }
    }

    public function updateContact()
    {
        include_once (Application::getPathBeginning() . "/restricted/FicheSociete_majContactModif.php");
    }

    public function ValidOutSourcer()
    {
        $this->company->setValidClientDate();
        $this->sendNotice(Translate(723) . "<br />" . Translate(673));
    }

    public function hasDuplicateValuesProduct()
    {
        if ($this->company->hasDuplicateValuesProduct()) {
            $this->sendTEXT('1');
        }
    }

    /**
     * initiated on save of Products
     * -check that model is correctly populated
     */
    public function ValidateSaveProducts()
    {
        $this->sendTEXT('1');
    }

    /**
     * For setting multiple IDP datas (Link and text)
     * @return
     */
    public function setIDPData()
    {
        $product = new BClassProduct($this->getParameter('productID'));
        $language = $this->getParameter('idpLang');
        $idpText = $this->getParameter('idpText', TRUE, NULL);
        if (!is_null($idpText)) {
            $product->setText($language, $idpText);
        }

        $idpLink = $this->getParameter('idpLink', TRUE, NULL);
        if (!is_null($idpLink)) {
            $product->setLink($language, $idpLink);
        }
        $this->sendTEXT('1');
    }

    /**
     * -call when the button 'validate all changes' is clicked
     * -go through the non-deleted products to see if there is any product that has no pictures
     * @return unknown_type
     */
    public function VerifyPopulatedData()
    {
        BackOffice::includeItem('Product/ItemProductCollection.class.php');
        $labelManager = Application::getIocComponent('LabelManager');
        $productCollection = new ItemProductCollection();

        $language = Application::getLanguage();
        $siteId = WebContextManagerImpl::getSiteBean()->getId();

        $errors = array();
        foreach ($productCollection->getProductsID($this->getParameter('s'), true) as $productID) {
            $product = new BClassProduct($productID);
            $productErrors = $product->checkMandatoryFields();
            if (count($productErrors) > 0) {
                $replaceMap = new Map(array('productId' => $productID));
                $errorMessage = $labelManager->translate('bo_products_forTheProduct', $language, $siteId, $replaceMap);
                $errors[$productID] = $errorMessage
                    . "<br>\n  - " . implode("\n  - ", $productErrors);
            }
        }

        if (count($errors) > 0) {
            $productIds = array_keys($errors);

            // On définit les headers personnalisés autorisés au navigateur.
            $this->setHeader('Access-Control-Expose-Headers', 'productIDAffected');

            // Permet de scroller jusqu'au premier produit concerné.
            $this->setHeader('productIDAffected', $productIds[0]);
            // Et affiche les erreurs trouvées.
            $this->sendError(implode("<br>\n", $errors));
        }
    }

    /**
     * call to only validate order if no change occurs
     */
    public function validateOrderIfNoModification()
    {
        if (!$this->company->hasPendingModifications()) {
            $this->company->ValidateItemAnnouncer($this->getParameter('setLastContentUpdateDate'));
            $this->company->logActionValidation();
            $this->sendTEXT('1');
        } else {
            //S'il y a eu des modifs, on met à jour quand même la date de dernière MAJ
            if ($this->getParameter('setLastContentUpdateDate') == 1) {
                $this->company->itAnnouncer->setLastContentUpdateDate();
                $this->company->itAnnouncer->save();
                // Reset des champs produits.isChecked
                $productService = Application::getIocComponent('ProductService');
                $productService->resetIsCheckedFlagsByCompanyId($this->company->getCompanyID(), WebContextManagerImpl::getSiteId());
            }
        }
    }

    /**
     * Upload des images produits.
     */
    public function uploadImage()
    {
        // Initialisation des variables.
        $arrImages = array();
        $intImageId = 0;

        try {
            // On récupère l'instance du ImageProcessingManager.
            $imageProcessingManager = Application::getImageProcessingManagerInstance();

            // On Récupère l'objet BclassProduit associé au produit.
            $objProduct = new BClassProduct($this->getParameter('prod'));

            // On récupère le paramètre droit.
            $strDroit = $this->getParameter('droit');

            // L'ID du produit.
            $intProductId = (integer) $objProduct->getProductID();

            // L'ID de la société.
            $intCompanyId = (integer) $this->company->getCompanyID();

            // Le profil.
            $strProfil = $this->getParameter('profil');

            // On vérifie si le produit procède une image principale.
            try {
                $objProduct->getMainPicture('g');
                $boolSelectToMainPicture = FALSE;
            } catch (Exception $e) {
                // En cas d'exception fonctionnellle, cela signifie que le
                // produit ne possède pas d'image principale.
                $boolSelectToMainPicture = TRUE;
            }

            unset($objProduct);

            // Partie upload de fichier.
            // On récupère l'image postée.
            $imageFiles = $this->getParameter('js-input-upload-file', TRUE, NULL);
            // Si l'on a une image postée en file.
            if (NULL !== $imageFiles && FALSE === empty($imageFiles['name'])) {
                $nbImages = count($imageFiles['name']);
                for ($i = 0; $i < $nbImages; $i++) {
                    $imageFile['name'] = $imageFiles['name'][$i];
                    $imageFile['tmp_name'] = $imageFiles['tmp_name'][$i];

                    // On vérifie le fichier.
                    $strTempPath = $imageFile['tmp_name'];
                    $strExtension = mb_strtolower(mb_substr(strrchr($imageFile['name'], '.'), 1, NULL, PROJECT_CHARSET), PROJECT_CHARSET);
                    $arrImages[$imageFile['name']]['name'] = $imageFile['name'];
                    $strResultCheckUploadImage = $imageProcessingManager->checkUploadedImage($strTempPath, $strExtension, $strDroit);

                    if (FALSE === empty($strResultCheckUploadImage)) {
                        $arrImages[$imageFile['name']]['error'] = TRUE;
                        $arrImages[$imageFile['name']]['text'] = $imageFile['name'] . ' : ' . $strResultCheckUploadImage;
                    } else {
                        try {
                            // On créé l'image dans les différents formats.
                            $intImageId = $this->_createImage($intProductId, $strTempPath, $intCompanyId);

                            // On récupère le bean de l'image de format 'p'.
                            $imageBean = $imageProcessingManager->getImageBeanById($intImageId, 'p');

                            // On récupère le bean de l'image de format 'g'.
                            $imageBeanLarge = $imageProcessingManager->getImageBeanById($intImageId, 'g');

                            // Par défaut on définit l'image comme non principale.
                            $arrImages[$imageFile['name']]['mainPicture'] = FALSE;

                            if (TRUE === $boolSelectToMainPicture) {
                                $this->_changeImageToMainPicture($intImageId, $intProductId, $intCompanyId, $strDroit);
                                $arrImages[$imageFile['name']]['mainPicture'] = TRUE;
                                $arrImages[$imageFile['name']]['mainPictureId'] = $intImageId;

                                //log les modifications.
                                $strLogMessage = ' modification photo principale pour le produit ' . $intProductId;
                                logAction($intCompanyId, $strProfil, 'PHOTO_PROD', $intProductId, 'MODIFICATION', $strLogMessage);
                            }

                            $arrImages[$imageFile['name']]['id'] = $imageBean->getId();
                            $arrImages[$imageFile['name']]['link'] = LibUrl::getUrlBackOfficeProductPicture($imageBean);
                            $arrImages[$imageFile['name']]['text'] = $imageFile['name'] . ' : ' . htmlentities(Translate(2525), ENT_COMPAT, PROJECT_CHARSET);
                            $arrImages[$imageFile['name']]['action'] = 'created';

                            $arrImages[$imageFile['name']]['hasCorrectSize'] = $imageProcessingManager->hasCorrectSize($imageBeanLarge);

                            // Si il s'agit d'une image principale on verifie son ratio.
                            if (TRUE === $boolSelectToMainPicture) {
                                $arrImages[$imageFile['name']]['hasCorrectRatio'] = $imageProcessingManager->hasCorrectRatio($imageBeanLarge);
                                $boolSelectToMainPicture = FALSE;
                            } else {
                                $arrImages[$imageFile['name']]['hasCorrectRatio'] = NULL;
                            }

                            $arrImages[$imageFile['name']]['htmlContent'] = $this->_createViewRendererImage($intImageId, $arrImages[$imageFile['name']]['link'], $imageBeanLarge->getWidth(), $imageBeanLarge->getHeight(), $arrImages[$imageFile['name']]['hasCorrectRatio']);

                            //log les modifications.
                            $strLogMessage = ' ajout(s) photo(s) pour le produit ' . $intProductId;
                            logAction($intCompanyId, $strProfil, 'PHOTO_PROD', $intProductId, 'AJOUT', $strLogMessage);
                        } catch (Exception $e) {
                            $arrImages[$imageFile['name']]['text'] = $imageFile['name'] . ' : ' . htmlentities(Translate(1534), ENT_COMPAT, PROJECT_CHARSET);
                            $arrImages[$imageFile['name']]['error'] = TRUE;
                            Application::getLogManagerInstance()->logStackTrace('manageImage.log', $e);
                        }
                    }
                }
            }

            // Partie upload par url.
            // On récupère les urls.
            $arrImagesLink = $this->getParameter('js-input-upload-link', TRUE, NULL);

            if (NULL !== $arrImagesLink) {
                $intCmpt = 0;
                foreach ($arrImagesLink as $strImageLink) {
                    $intCmpt++;

                    if (TRUE === empty($strImageLink)) {
                        continue;
                    }

                    try {

                        // On upload le fichier sur disque.
                        list($strTempPath, $strExtension) = $imageProcessingManager->uploadUrlFile($strImageLink);

                        // On lance la vérification de l'image.
                        $strResultCheckUploadImage = $imageProcessingManager->checkUploadedImage($strTempPath, $strExtension, $strDroit);

                        // Si on a une erreur on passe à l'url suivante.
                        if (FALSE === empty($strResultCheckUploadImage)) {
                            $arrImages[$intCmpt]['text'] = $strImageLink . ' : ' . $strResultCheckUploadImage;
                            $arrImages[$intCmpt]['error'] = TRUE;
                            continue;
                        }

                        // On créé l'image dans les différents formats.
                        $intImageId = $this->_createImage($intProductId, $strTempPath, $intCompanyId);

                        // On récupère le bean de l'image de format 'p'.
                        $imageBean = $imageProcessingManager->getImageBeanById($intImageId, 'p');

                        // On récupère le bean de l'image de format 'g'.
                        $imageBeanLarge = $imageProcessingManager->getImageBeanById($intImageId, 'g');

                        // Par défaut on définit l'image comme non principale.
                        $arrImages[$intCmpt]['mainPicture'] = FALSE;

                        if (TRUE === $boolSelectToMainPicture) {
                            $this->_changeImageToMainPicture($intImageId, $intProductId, $intCompanyId, $strDroit);
                            $arrImages[$intCmpt]['mainPicture'] = TRUE;
                            $arrImages[$intCmpt]['mainPictureId'] = $intImageId;
                            $boolSelectToMainPicture = FALSE;
                            //log les modifications.
                            $strLogMessage = ' modification photo principale pour le produit ' . $intProductId;
                            logAction($intCompanyId, $strProfil, 'PHOTO_PROD', $intProductId, 'MODIFICATION', $strLogMessage);
                        }

                        $arrImages[$intCmpt]['id'] = $imageBean->getId();
                        $arrImages[$intCmpt]['link'] = LibUrl::getUrlBackOfficeProductPicture($imageBean);
                        $arrImages[$intCmpt]['text'] = $strImageLink . ' : ' . htmlentities(Translate(2525), ENT_COMPAT, PROJECT_CHARSET);
                        $arrImages[$intCmpt]['action'] = 'created';

                        $arrImages[$intCmpt]['hasCorrectSize'] = $imageProcessingManager->hasCorrectSize($imageBeanLarge);

                        // Si il s'agit d'une image principale on verifie son ratio.
                        if (TRUE === $boolSelectToMainPicture) {
                            $arrImages[$imageFile['name']]['hasCorrectRatio'] = $imageProcessingManager->hasCorrectRatio($imageBeanLarge);
                            $boolSelectToMainPicture = FALSE;
                        } else {
                            $arrImages[$imageFile['name']]['hasCorrectRatio'] = NULL;
                        }

                        $arrImages[$intCmpt]['htmlContent'] = $this->_createViewRendererImage($intImageId, $arrImages[$intCmpt]['link'], $imageBeanLarge->getWidth(), $imageBeanLarge->getHeight(), $arrImages[$imageFile['name']]['hasCorrectRatio']);

                        //log les modifications.
                        $strLogMessage = ' ajout(s) photo(s) pour le produit ' . $intProductId;
                        logAction($intCompanyId, $strProfil, 'PHOTO_PROD', $intProductId, 'AJOUT', $strLogMessage);
                    } catch (Exception $e) {
                        $arrImages[$intCmpt]['text'] = $strImageLink . ' : ' . htmlentities(Translate(1534), ENT_COMPAT, PROJECT_CHARSET);
                        $arrImages[$intCmpt]['error'] = TRUE;
                    }
                }
            }
        } catch (Exception $exc) {
            Application::getLogManagerInstance()->logStackTrace('ajaxProduct', $exc);
            $arrImages[$intImageId]['text'] = htmlentities(Translate(2421), ENT_COMPAT, PROJECT_CHARSET);
            $arrImages[$intImageId]['exception'] = TRUE;
        }

        // On renvoie les données en json.
        $this->_sendJson(array('images' => $arrImages));
    }

    /**
     * Suppression d'une image produit.
     */
    public function deleteImage()
    {
        // Initialisations des variables
        $arrImages = array();
        $arrOtherImagesId = array();
        $intImageId = 0;

        try {
            // On récupère l'instance du ImageProcessingManager.
            $imageProcessingManager = Application::getImageProcessingManagerInstance();

            // On Récupère l'objet BclassProduit associé au produit (ajax).
            $elementId = $this->getParameter('prod');
            $objProduct = new BClassProduct($elementId);

            // On récupère l'id de l'image à supprimer (ajax).
            $intImageId = (integer) $this->getParameter('imageId');

            // On récupère le droit (ajax).
            $strDroit = $this->getParameter('droit');

            // On récupère la liste des éléments image.
            $imageBeanList = $imageProcessingManager->getImageBeanListByElementId(WebContextManagerImpl::getSiteCommonId(), (integer) $objProduct->getProductID(), 'product', $imageProcessingManager->getOriginalImageFormat());

            // Supprime de la liste l'élément à supprimer et liste des autres éléments.
            foreach ($imageBeanList as $imageBean) {
                if ($imageBean->getId() === $intImageId or ($objProduct->hasModifiedImage() && $objProduct->getDeletedImageId() === $imageBean->getId())) {
                    continue;
                }
                $arrOtherImagesId[] = $imageBean->getId();
            }
            unset($imageBeanList);

            $arrImages[$intImageId]['id'] = $intImageId;

            // Si l'on a pas d'autres images, on ne peut pas supprimer celle ci.
            if (0 === count($arrOtherImagesId)) {
                $arrImages[$intImageId]['text'] = htmlentities(Translate(2535), ENT_COMPAT, PROJECT_CHARSET);
                $arrImages[$intImageId]['error'] = TRUE;

                // On renvoie les données en json.
                $this->_sendJson(array('images' => $arrImages));
                return;
            }

            // On récupère les infos de l'image principal
            try {
                $imageBeanMainPictureValidated = $objProduct->getMainPicture('p', TRUE);
            } catch (Exception $e) {
                $imageBeanMainPictureValidated = NULL;
            }

            // Si on à bien une image principal et si l'image principal est bien celle à effacer.
            if (NULL !== $imageBeanMainPictureValidated && $imageBeanMainPictureValidated->getId() === $intImageId) {
                $objProduct->getModificationTools()->majModifProduitStand($this->company->getCompanyID(), $objProduct->getProductID(), array('DeleteImage' => $intImageId), $strDroit);

                // S'il s'agit d'une suppression de l'image principale validée et qu'il n'y a pas d'image en attente d'être
                // définit comme principale, par défaut on prend la première de la liste.
                if (FALSE === $objProduct->hasModifiedImage()) {
                    // On définit une autre image principale.
                    $objProduct->getModificationTools()->majModifProduitStand($this->company->getCompanyID(), $objProduct->getProductID(), array('ModifImage' => $arrOtherImagesId[0]), $strDroit);
                    $arrImages[$intImageId]['mainPicture'] = TRUE;
                    $arrImages[$intImageId]['mainPictureId'] = $arrOtherImagesId[0];
                    //log les modifications.
                    logAction($this->getParameter('s'), $this->getParameter('profil'), 'PHOTO_PROD', $this->getParameter('prod'), 'MODIFICATION', ' modification photo principale pour le produit ' . $this->getParameter('prod'));
                }

            } else {// Si pas d'image principal ou si l'image n'est pas une image principal.
                $imageProcessingManager->deleteImageById($intImageId);

                // Si l'image que l'on supprime est définit comme image principale en attente de validation.
                if (TRUE === $objProduct->hasModifiedImage() && $objProduct->getModifiedImageId() === $intImageId) {
                    if (NULL !== $imageBeanMainPictureValidated && $imageBeanMainPictureValidated->getId() === $arrOtherImagesId[0]) {
                        $objProduct->getModificationTools()->majModifProduitStand($this->company->getCompanyID(), $objProduct->getProductID(), array('ModifImage' => NULL, 'DeleteImage' => NULL, 'OrderImage' => NULL), $strDroit);
                    } else {
                        $objProduct->getModificationTools()->majModifProduitStand($this->company->getCompanyID(), $objProduct->getProductID(), array('ModifImage' => $arrOtherImagesId[0]), $strDroit);
                    }
                    $arrImages[$intImageId]['mainPicture'] = TRUE;
                    $arrImages[$intImageId]['mainPictureId'] = $arrOtherImagesId[0];
                    //log les modifications.
                    logAction($this->getParameter('s'), $this->getParameter('profil'), 'PHOTO_PROD', $this->getParameter('prod'), 'MODIFICATION', ' modification photo principale pour le produit ' . $this->getParameter('prod'));
                }
            }

            $arrImages[$intImageId]['text'] = htmlentities(Translate(2527), ENT_COMPAT, PROJECT_CHARSET);
            $arrImages[$intImageId]['action'] = 'deleted';

            //log les modifications.
            logAction($this->getParameter('s'), $this->getParameter('profil'), 'PHOTO_PROD', $this->getParameter('prod'), 'SUPPRESSION', ' suppression(s) photo(s) pour le produit ' . $this->getParameter('prod'));
        } catch (Exception $exc) {
            Application::getLogManagerInstance()->logStackTrace('ajaxProduct', $exc);
            $arrImages[$intImageId]['text'] = htmlentities(Translate(2421), ENT_COMPAT, PROJECT_CHARSET);
            $arrImages[$intImageId]['exception'] = TRUE;
        }

        // On renvoie les données en json.
        $this->_sendJson(array('images' => $arrImages));
    }

    /**
     * Restauration de la Vo de l'image.
     */
    public function restoreVo()
    {
        // Initialisations des variables
        $arrImages = array();
        $arrOtherImagesId = array();
        $intImageId = 0;

        try {
            // On récupère l'instance du ImageProcessingManager.
            $imageProcessingManager = Application::getImageProcessingManagerInstance();

            // On Récupère l'objet BclassProduit associé au produit (ajax).
            $elementId = $this->getParameter('prod');
            $objProduct = new BClassProduct($elementId);

            // On récupère l'id de l'image à supprimer (ajax).
            $intImageId = (integer) $this->getParameter('imageId');

            // On récupère le droit (ajax).
            $strDroit = $this->getParameter('droit');

            $vo = $imageProcessingManager->getImageBeanById($intImageId, 'vo');

            $imageProcessingManager->deleteImageById($intImageId, TRUE);
            $imageProcessingManager->createAllFormatsFromOriginalElementImage($vo);
        } catch (Exception $exc) {
            Application::getLogManagerInstance()->logStackTrace('ajaxProduct', $exc);
            $arrImages[$intImageId]['text'] = htmlentities(Translate(2421), ENT_COMPAT, PROJECT_CHARSET);
            $arrImages[$intImageId]['exception'] = TRUE;
        }

        // On renvoie les données en json.
        $this->_sendJson(array('images' => $arrImages));
    }

    /**
     * Ordonne les images d'un produit.
     */
    public function sortImage()
    {
        // Initialisations des variables
        $arrImages = array();
        $intOrder = 0;
        $imageBeanMain = NULL;
        $intProductId = 0;

        try {
            $arrOrderImage = (array) $this->getParameter('arrOrderImage', TRUE, NULL);

            $intProductId = (integer) $this->getParameter('prod');

            $intCompanyId = (integer) $this->getParameter('s');

            $strDroit = $this->getParameter('droit');

            if (TRUE === empty($strDroit)) {
                $strDroit = 'ON';
            }

            // Si aucune action à effectuer on termine le script.
            if (NULL === $arrOrderImage || count($arrOrderImage) <= 0) {
                // On renvoie les données en json.
                $this->_sendJson(array('images' => $arrImages));
                return;
            }

            // On instancie un objet de la class BClassProduct.
            $objProduct = new BClassProduct($intProductId);

            // On vérifie si le produit procède une image principale.
            try {
                $imageBeanMain = $objProduct->getMainPicture('g');
            } catch (Exception $e) {
                $imageBeanMain = NULL;
            }

            $arrImages[$intProductId]['text'] = '';
            $mapOrderImage = new Map();

            foreach ($arrOrderImage as $intOrder => $intImageId) {
                $intOrder++;
                $intImageId = (integer) $intImageId;
                $mapOrderImage->add((integer) $intImageId, $intOrder);

                if (1 === $intOrder && (NULL === $imageBeanMain || $imageBeanMain->getId() !== $intImageId)) {
                    $this->_changeImageToMainPicture($intImageId, $intProductId, $intCompanyId, $strDroit);
                    $arrImages[$intProductId]['mainPicture'] = TRUE;
                    $arrImages[$intProductId]['mainPictureId'] = $intImageId;
                    $arrImages[$intProductId]['text'] = htmlentities(Translate(2529), ENT_COMPAT, PROJECT_CHARSET);
                    unset($objProduct);
                    $objProduct = new BClassProduct($intProductId);
                }
            }

            if (TRUE === $objProduct->hasModifiedImage() || TRUE === $objProduct->isNew()) {
                $objProduct->getModificationTools()->majModifProduitStand($intCompanyId, $intProductId, array('OrderImage' => serialize($arrOrderImage)), $strDroit);
                // Lorsque l'on a modifié l'image principale dans un premier temps.
                // Puis qu'on change l'ordre des autres images.
                // On logue cette action, pour garder la cohérence des dates/heures entre logAction et MPS.
                if (1 === $mapOrderImage->get($imageBeanMain->getId())) {
                    logAction($intCompanyId, $this->getParameter('profil'), 'PHOTO_PROD', $intProductId, 'MODIFICATION', " modification de l'ordre des images annexes ");
                }
            } else {
                // On récupère l'instance du ImageProcessingManager.
                $imageProcessingManager = Application::getImageProcessingManagerInstance();
                // On lance le trie.
                $imageProcessingManager->sortImageMap($mapOrderImage);
            }

            $arrImages[$intProductId]['action'] = 'sort';
        } catch (Exception $exc) {
            Application::getLogManagerInstance()->logStackTrace('ajaxProduct', $exc);
            $arrImages[$intProductId]['text'] = htmlentities(Translate(2421), ENT_COMPAT, PROJECT_CHARSET);
            $arrImages[$intProductId]['exception'] = TRUE;
        }

        // On renvoie les données en json.
        $this->_sendJson(array('images' => $arrImages));
    }

    /**
     * Recadrage d'une image produit.
     */
    public function cropImage()
    {
        // Initialisations des variables
        $arrImages = array();
        $labelManager = Application::getLabelManager();
        $textCleaningHelper = Application::getIocComponent('TextCleaningHelper');

        try {
            $intImageId = (integer) $this->getParameter('imageId');

            $arrImages[$intImageId]['id'] = $intImageId;
            $arrImages[$intImageId]['action'] = 'crop';

            $geometry = $this->getParameter('geometry', TRUE, NULL);

            if (NULL === $geometry) {
                throw new Exception('Le paramètre geometry n\'est pas définit');
            }

            list($intCropX, $intCropY, $intCropW, $intCropH) = explode(",", $geometry);

            // On récupère l'instance du ImageProcessingManager.
            $imageProcessingManager = Application::getImageProcessingManagerInstance();

            // On récupère le Bean de l'image.
            $imageBean = $imageProcessingManager->getImageBeanById($intImageId, $imageProcessingManager->getOriginalImageFormat());

            try {
                // On crop l'image originale.
                $imageProcessingManager->cropImage('product', $imageBean, (integer) $intCropW, (integer) $intCropH, (integer) $intCropX, (integer) $intCropY);
            } catch (Exception $exc) {
                $locale = WebContextManagerImpl::getLanguage();
                $siteId = WebContextManagerImpl::getSiteCommonId();
                $arrImages[$intImageId]['action'] = 'deleted';
                $arrImages[$intImageId]['exception'] = TRUE;
                $arrImages['error'] = $labelManager->translate('bo_image_crop_failMessage', $locale, $siteId);
                throw $exc;
            }

            $arrImages[$intImageId]['text'] = '';

            // On renvoie les données en json.
            $this->_sendJson(array('images' => $arrImages));
        } catch (Exception $exc) {
            Application::getLogManagerInstance()->logStackTrace('ajaxProduct', $exc);
            $this->sendError($textCleaningHelper->jsonEncode($arrImages));
        }
    }

    /**
     * Retourne les informations sur l'image principale d'un produit.
     *
     * @return mixed.
     */
    public function getMainPictureInformations()
    {
        $objProduct = new BClassProduct($this->getParameter('prod'));

        try {
            $smallImageBean = $objProduct->getMainPicture('pp');
            $strLinkSmallImage = LibUrl::getUrlBackOfficeProductPicture($smallImageBean);
        } catch (Exception $e) {
            $strLinkSmallImage = $objProduct->getNoImage('pp');
        }
        try {
            $largeImageBean = $objProduct->getMainPicture('p');
            $strLinkLargeImage = LibUrl::getUrlBackOfficeProductPicture($largeImageBean);
        } catch (Exception $e) {
            $strLinkLargeImage = $objProduct->getNoImage('p');
        }

        $arrResponse = array(
            'largeImage' => $strLinkLargeImage,
            'smallImage' => $strLinkSmallImage,
            'hasCorrectSize' => $objProduct->hasCorrectDimension(),
            'countImages' => $objProduct->countImages(),
            'countImagesText' => htmlentities(Translate(2515), ENT_COMPAT, PROJECT_CHARSET)
        );

        // Force le flush des varnish.
        updateForceFlushFlag($this->company->getCompanyID(), Application::getSiteId());

        echo json_encode($arrResponse);
        unset($objProduct);
    }

    /**
     * Retourne la vue contenant la liste des catégories donc le produit appertient.
     */
    public function getProductCategories()
    {
        BackOffice::includeItem('Cat/ItemCatCollection.class.php');
        BackOffice::includeBFile('BView/Category/BViewCategory.class.php');

        $product = new BClassProduct($this->getParameter('productID'));

        $collection = new ItemCatCollection();

        if (BackOffice::isClient()) {
            $collection->onlineCatOnly = true;
        }

        $view = new BViewCategory();

        $categories = $collection->getCategoriesAssociatedToScenarioId($product->getScenarioId());

        $this->sendTEXT($view->renderDeletedCategories($categories));
    }

    /**
     * Retourne le texte du prix indicatif par défaut pour le produit donné par le paramètre productId.
     *
     * @return void
     */
    public function getProductPriceBlock()
    {
        $productId = TypeCaster::toInteger($this->getParameter('productId'));
        $siteBean = WebContextManagerImpl::getSiteBean();
        $productPriceService = Application::getIocComponent('ProductPriceService');
        $priceBean = $productPriceService->findPriceBeanByProductId(
            $productId,
            $siteBean->getName()
        );
        if ($priceBean === NULL) {
            $priceString = "-";
        } else if (TRUE === $priceBean->isNotFound()) {
            $labelManager = Application::getLabelManager();
            $priceString = $labelManager->translate(
                "Bo_Price_Edit_Not_Found",
                Application::getLanguage(),
                $siteBean->getId()
            );
        } else {
            $pricesDisplayHelper = Application::getIocComponent('PricesDisplayHelper');
            $priceString = $pricesDisplayHelper->displayWithUnit(
                $priceBean,
                WebContextManagerImpl::getLanguage(),
                WebContextManagerImpl::getSiteCommonId()
            );
        }

        echo json_encode($priceString);
    }

    public function changeSpecialty()
    {
        try {
            // On vérifie que c'est bien droit=ON qui modifie ce statut.
            if (FALSE === BackOffice::isAdmin()) {
                return;
            }

            // Récupération des paramètres de l'ajax.
            $product = new BClassProduct($this->getParameter('productId'));
            $specializedStatus = TypeCaster::toInteger($this->getParameter('specializedStatus'));

            // Vérification du paramètre de statut de spécialisation.
            if (TRUE === ProductSpecializedStatusEnum::isAuto($specializedStatus)) {
                $logMessage = 'Le produit ne peut pas être spécialisé en auto.';
                $this->sendError($logMessage);
            }

            switch ($specializedStatus) {
                case ProductSpecializedStatusEnum::MANUALLY_NOT_SPECIALIZED:
                    $logMessage = 'Modification de la spécialisation du produit "' . $product->getProductID() . '" : le produit est maintenant non-spécialisé manuel.';
                    break;

                case ProductSpecializedStatusEnum::MANUALLY_SPECIALIZED:
                    $logMessage = 'Modification de la spécialisation du produit "' . $product->getProductID() . '" : le produit est spécialisé manuel.';
                    break;

                default:
                    $this->sendError('Le statut de spécialisation "' . $specializedStatus . '" n\'existe pas.');
                    break;
            }

            $updateQuery = 'UPDATE `Produit` SET `specializedStatus` = "' . $specializedStatus . '" WHERE  `ID`="' . $product->getProductID() . '";';
            $result = AbstractItem::query($updateQuery);

            if (FALSE === $result) {
                throw new InformationSystemException(
                    __CLASS__,
                    __METHOD__,
                    'La mise à jour du statut de spécialisation "' . $specializedStatus . '" a échoué : ' . mysql_error()
                );
            }

            $response = array('currentSpecialtyValue' => $specializedStatus);

            logAction($product->getCompanyID(), $this->getParameter('profil'), 'BTN_SALON', $product->getProductID(), 'MODIFICATION', $logMessage);

            $this->_sendJson($response);
        } catch (Exception $exc) {
            echo $exc->getTraceAsString();
        }
    }

    /**
     * Remet à zéro le statut de tous les IDPText ré-écrit.
     */
    public function resetIdpTextRewrittenStatus()
    {
        $companyId = TypeCaster::toInteger($this->getParameter('companyId'));

        $updateQuery = '
            UPDATE
                Produit
            SET
                isEnVeContent = 0,
                notToRewrite=0
            WHERE
                RefSociete = ' . $companyId . ';';

        $result = mysql_load_balanced_query($updateQuery);

        if (FALSE === $result) {
            $message = '/!\ ERROR : Une erreur est survenu lors de la requête !';
        } else {
            $message = 'Tous les IDPText ré-écrit de la société ont été débloqués';
        }

        $this->setHeader('message', $message);
    }

    public function SetReferenceData()
    {
        $productReferenceModified = $this->getParameter('data');
        $productId = $this->getParameter('productId');
        $companyId = $this->getParameter('companyId');
        $scenarioId = $this->getParameter('scenarioId');
        $profil = $this->getParameter('profil');

        if (FALSE === ParametersValidator::isNotNull($productId)) {
            throw new InformationSystemException(__CLASS__, __FUNCTION__, 'Le paramètre ne doit pas être NULL.');
        }
        if (TRUE !== ParametersValidator::isInteger($companyId)) {
            $companyId = TypeCaster::convertStringToInteger($companyId);
        }
       
        // Service de recuperation des references produit.
        $referenceAssoService = Application::getIocComponent('ReferenceAssociationService');
        // liste des refs en BD(la liste des ref produit en BD :à rennomer currentProductRef)
        $currentProductRef = $referenceAssoService->getReferenceListByProductId($productId, Application::getSiteId());
        // Appel du service qui update ou enregistre dans ModifProduitStand.
        $productModification = Application::getIocComponent('ProductModificationService');
        $productModification->manageProductModification(Application::getContextBean(), $companyId, $productReferenceModified, $productId, $scenarioId);

        // Détails pour le log
        $TypeElement = 'REF_PRODUCT';
        $TypeModif = 'MODIFICATION';
        $Detail = "Liste des références avant : {$currentProductRef} / après : {$productReferenceModified}";

        logAction($companyId, $profil, $TypeElement, $productId, $TypeModif, $Detail);

        //Ecriture de la réponse AJAX
        $this->sendTEXT('1');

    }

    /**
     * Renvoie un tableau Json.
     *
     * @param array Tableau de données à renvoyer.
     *
     * @return void
     */
    private function _sendJson($arrDatas)
    {
        header('Expires: ' . gmdate('D, d M Y H:i:s', (strtotime('now') + 2)) . ' GMT');
        header('Cache-Control: public, max-age=5');
        header('Keep-Alive: timeout=2, max=100');
        header('Content-Type: text/plain; charset=utf-8');
        header("access-control-allow-origin: *");
        echo json_encode($arrDatas);
        exit;
    }

    /**
     * Met à jour le champ 'groupStatus' d'un ProductGroupBean d'après les ProductGroupNameBeans et le champ isGeneric.
     *
     * @param ProductGroupBean $productGroupeBean Bean pour la table ProductGroup.
     *
     * @return void
     */
    private function _updateProductGroupStatus(ProductGroupBean $productGroupeBean)
    {
        // On récupère les ProductGroupNameBeans associés à ce ProductGroupBean
        $siteName = Application::getContextBean()->getSiteBean()->getName();
        $productGroupNameBeanList = $this->_getProductGroupService()->findProductGroupNameBeanListByGroupId($productGroupeBean->getId(), $siteName);

        $allLanguages = WebContextManagerImpl::getLanguages()->toArray();
        $isGeneric = $productGroupeBean->isGenericGroupName();

        // On liste les langues disponibles
        $languages = array_map(function (ProductGroupNameBean $productGroupNameBean) {
            return strtolower($productGroupNameBean->getLanguage());
        }, $productGroupNameBeanList->toArray());
        $neededLanguages = array_diff($allLanguages, $languages);

        if (TRUE === $isGeneric && 1 === count($languages) && 'en' === $languages[0]) {
            // Si isGeneric === TRUE et que le nom n'est défini qu'en EN => VALIDATE
            $productGroupeBean->setStatus(ProductGroupStatusEnum::VALIDATE);
        } elseif (FALSE === $isGeneric && 0 === count($neededLanguages)) {
            // Si isGeneric === FALSE et que toutes les langues sont présentes => VALIDATE
            $productGroupeBean->setStatus(ProductGroupStatusEnum::VALIDATE);
        } elseif (FALSE === $isGeneric && count($neededLanguages) > 0) {
            // Si isGeneric === FALSE et qu'il manque au moins une langue => TO_TRANSLATE
            $productGroupeBean->setStatus(ProductGroupStatusEnum::TO_TRANSLATE);
        } else {
            // isGeneric === TRUE et plusieurs langues sont présentes => ce cas ne devrait pas se produire.
            $productGroupeBean->setIsGenericGroupName(FALSE);
        }

        // Et on met à jour la base.
        $this->_getProductGroupService()->update($productGroupeBean, $siteName);
    }

    /**
     * Création de l'image en bdd et sur disque.
     *
     * @param integer $intProductId ID du produit.
     * @param string  $strTempPath  Path de l'image uploadée.
     * @param integer $intCompanyId ID de la société.
     *
     * @return integer ID de l'image créée.
     */
    private function _createImage($intProductId, $strTempPath, $intCompanyId, $boolDeleteSourceFile = TRUE)
    {
        $intImageId = NULL;
        $imageProcessingManager = NULL;
        try {
            $imageProcessingManager = Application::getImageProcessingManagerInstance();

            $intImageId = $imageProcessingManager->createOriginalElementImage(WebContextManagerImpl::getSiteCommonId(), $intProductId, 'product', $strTempPath, $intCompanyId);

            // On récupère le Bean de la vo.
            $imageBeanOriginalImage = $imageProcessingManager->getImageBeanById($intImageId, $imageProcessingManager->getOriginalImageFormat());

            $imageProcessingManager->createAllFormatsFromOriginalElementImage($imageBeanOriginalImage);

            // Suppression de l'image temporaire.
            if (TRUE === $boolDeleteSourceFile && TRUE === is_file($strTempPath)) {
                unlink($strTempPath);
            }

            return $intImageId;
        } catch (Exception $e) {
            // Si l'on a eu une erreur on supprime l'image.
            if (NULL !== $intImageId && NULL !== $imageProcessingManager) {
                $imageProcessingManager->deleteImageById($intImageId);
            }

            // Suppression de l'image temporaire.
            if (TRUE === $boolDeleteSourceFile && TRUE === is_file($strTempPath)) {
                unlink($strTempPath);
            }

            throw $e;
        }
    }

    /**
     * Création de la vue d'une image dans l'interface de "Gestion des images".
     *
     * @param integer      $intImageId       Id de l'image.
     * @param string       $strLink          Lien de l'image.
     * @param integer      $intWidth         Largeur de l'image.
     * @param integer      $intHeight        Hauteur de l'image.
     * @param boolean|null $hasCorrectRatio  Le ratio de l'image est il correct pour etre une image principale.
     *
     * @return string
     */
    private function _createViewRendererImage($intImageId, $strLink, $intWidth, $intHeight, $hasCorrectRatio)
    {
        $strLinkDeleteImg = LibUrl::getBaseUrl('img') . '/layout/delete.gif';
        $strSize = $intWidth . 'x' . $intHeight;
        if (NULL !== $hasCorrectRatio && FALSE === $hasCorrectRatio) {
            $class = ' bad-ratio';
        } else {
            $class = '';
        }
        return $strHtmlContent = <<<EOF
        <li id="js-li-$intImageId" class="$class">
            <img id="js-preview-$intImageId" alt="image" src="$strLink" />
            <div id="js-max-size-$intImageId" class="max-size-content">
                $strSize
            </div>
        </li>
EOF;
    }

    /**
     * Permet de définir une image principale pour un produit.
     *
     * @param integer $intImageId   ID de l'image.
     * @param integer $intProductId ID du produit.
     * @param integer $intCompanyId ID de la société.
     * @param string  $strDroit     Droit sur l'interface.
     */
    private function _changeImageToMainPicture($intImageId, $intProductId, $intCompanyId, $strDroit)
    {
        // Initialisations des variables
        $boolChangeMainImage = TRUE;

        if (TRUE === empty($strDroit)) {
            $strDroit = 'ON';
        }


        // On Récupère l'objet BclassProduit associé au produit.
        $objProduct = new BClassProduct($intProductId);

        if (TRUE === $objProduct->hasModifiedImage()) {
            $imageBean = $objProduct->getMainPicture('p');

            if ($imageBean->getId() === $intImageId) {
                $boolChangeMainImage = FALSE;
            }
        }

        if (TRUE === $boolChangeMainImage) {
            try {
                $imageBean = $objProduct->getMainPicture('p', TRUE);
                if ($imageBean->getId() === $intImageId) {
                    $objProduct->getModificationTools()->majModifProduitStand($intCompanyId, $intProductId, array('ModifImage' => NULL, 'DeleteImage' => NULL, 'OrderImage' => NULL), $strDroit);
                    //log les modifications.
                    logAction($intCompanyId, $this->getParameter('profil'), 'PHOTO_PROD', $intProductId, 'MODIFICATION', ' modification photo principale pour le produit ' . $intProductId);
                    $boolChangeMainImage = FALSE;
                }
                unset($imageBean);
            } catch (Exception $e) {
                $boolChangeMainImage = TRUE;
            }
        }

        if (TRUE === $boolChangeMainImage) {
            $objProduct->getModificationTools()->majModifProduitStand($intCompanyId, $intProductId, array('ModifImage' => $intImageId), $strDroit);
            //log les modifications.
            logAction($intCompanyId, $this->getParameter('profil'), 'PHOTO_PROD', $intProductId, 'MODIFICATION', ' modification photo principale pour le produit ' . $intProductId);
        }
    }

    /**
     * Récupération du service VENG de gestion des groupes de produits.
     *
     * @return ProductGroupService
     */
    protected function _getProductGroupService()
    {
        if (NULL === $this->_productGroupService) {
            $this->_productGroupService = Application::getIocComponent('ProductGroupService');
        }

        return $this->_productGroupService;
    }

    /**
     * Retourne l'instance TextCleaningHelper.
     *
     * @return TextCleaningHelper
     */
    protected function _getTextCleaningHelper()
    {
        if (NULL === $this->_textCleaningHelper) {
            $this->_textCleaningHelper = Application::getIocComponent('TextCleaningHelper');
        }

        return $this->_textCleaningHelper;
    }

    /**
     * Récupération du service VENG de gestion des produits.
     *
     * @return ProductService
     */
    protected function _getProductService()
    {
        if (NULL === $this->_productService) {
            $this->_productService = Application::getIocComponent('ProductService');
        }

        return $this->_productService;
    }

    /**
     * Met à jour le libellé du groupe de produit.
     *
     * @param integer $groupId   ID du groupe parent.
     * @param string  $groupName Libellé du groupe.
     * @param string  $language  Langue du groupe.
     *
     * @return void
     *
     * @throws InformationSystemException En cas d'echec.
     */
    private function _saveOrUpdateProductGroupName($groupId, $groupName, $language)
    {
        $siteName = Application::getContextBean()->getSiteBean()->getName();
        $intGroupId = TypeCaster::toInteger($groupId);
        $productGroupNameBean = $this->_getProductGroupService()->findProductGroupNameBeanByGroupIdAndLanguage($intGroupId, $language, $siteName);
        $arrDeleteLanguage = array();

        if (NULL === $productGroupNameBean && TRUE === ParametersValidator::isStringAndNotEmpty($groupName)) {
            // Le nom du groupe n'existe pas, on le créé.
            $productGroupNameBean = $this->_getProductGroupService()->createProductGroupName($intGroupId, $groupName, $language, $siteName);
        } else if (TRUE === ParametersValidator::isStringAndNotEmpty($groupName)) {
            // On le met à jour.
            $productGroupNameBean->setName($groupName);
            $this->_getProductGroupService()->updateProductGroupeName($productGroupNameBean, $siteName);
        } else {
            // On le supprime.
            $this->_getProductGroupService()->deleteProductGroupeName($productGroupNameBean, $siteName);
            $arrDeleteLanguage[] = strtolower($productGroupNameBean->getLanguage());
        }

        // On met à jour le GroupStatus.
        $productGroupeBean = $this->_getProductGroupService()->getProductGroupBeanById($intGroupId, $siteName);
        $this->_updateProductGroupStatus($productGroupeBean);
    }

    /**
     * Retourne la config du Ws de trad.
     *
     * @return TranslationManualConfigBean
     */
    private function _getTranslationManualConfigBean()
    {
        if (NULL === $this->_translationManualConfigBean) {
            $this->_translationManualConfigBean = Application::getIocComponent('TranslationManualConfigBean');
        }

        return $this->_translationManualConfigBean;
    }

    /**
     * Vérifie que le produit a bien été ajouté.
     *
     * @param integer $productId ID du nouveau produit.
     *
     * @return void
     *
     * @throws Exception en cas d'erreur dans les insertions du nouveau produit.
     */
    private function _checkNewProduct($productId)
    {
        $intProductId = TypeCaster::toInteger($productId);

        $selectProduct = sprintf('SELECT ID FROM Produit WHERE ID = "%d";', $intProductId);
        $resultProduct = mysql_load_balanced_query($selectProduct);
        $productData = mysql_fetch_assoc($resultProduct);

        // Si aucun produit n'existe avec cet ID.
        if (TRUE === empty($productData)) {
            // On lève une exception pour arrêter l'ajout.
            throw new Exception(sprintf('Le nouveau produit n°%d n\'existe pas.', $intProductId));
        }

        $selectModifProduct = sprintf('SELECT ID FROM ModifProduitStand WHERE ID = "%d";', $intProductId);
        $resultModifProduct = mysql_load_balanced_query($selectModifProduct);
        $modifProductData = mysql_fetch_assoc($resultModifProduct);

        // Si aucune ligne n'existe dans ModifProduitStand.
        if (TRUE === empty($modifProductData)) {
            // On lève une exception pour arrêter l'ajout.
            throw new Exception(sprintf('Le nouveau produit n°%d n\'a pas de modification en cours.', $intProductId));
        }

        $selectProductGroupOrder = sprintf('SELECT ProductID FROM ProductGroupOrder WHERE ProductID = "%d";', $intProductId);
        $resultProductGroupOrder = mysql_load_balanced_query($selectProductGroupOrder);
        $productGroupOrderData = mysql_fetch_assoc($resultProductGroupOrder);

        // Si aucun groupe n'est associé à ce produit.
        if (TRUE === empty($productGroupOrderData)) {
            // On lève une exception pour arrêter l'ajout.
            throw new Exception(sprintf('Le nouveau produit n°%d n\'a pas de groupe associé.', $intProductId));
        }
    }

}

?>