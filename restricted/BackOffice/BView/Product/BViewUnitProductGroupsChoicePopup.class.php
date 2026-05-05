<?php
/**
 * Vue du popin permettant d'associer un produit à plusieurs groupes de produits.
 *
 * @author Simon Robert <simon.robert@virtual-expo.com>
 */

BackOffice::includeBFile('BView/BView.class.php');

/**
 * Vue du popin permettant d'associer un produit à plusieurs groupes de produits.
 */
class BViewUnitProductGroupsChoicePopup extends BView
{

    /**
     * Identifiant de la société du produit concerné.
     *
     * @var integer
     */
    private $_companyId;

    /**
     * Identifiant du produit concerné.
     *
     * @var integer
     */
    private $_productId;

    /**
     * Constructeur.
     *
     * @param integer $companyId Identifiant de la société du produit concerné.
     * @param integer $productId Identifiant du produit concerné.
     *
     * @return void
     */
    public function __construct($companyId, $productId)
    {
        parent::__construct();
        $this->_productId = $productId;
        $this->_companyId = $companyId;
    }

    /**
     * Retourne le corps de la page.
     *
     * @return void
     */
    public function getRenderedContent()
    {
        // On récupère la liste des groupes disponibles pour ce produit.
        $availableProductGroupBeansMap = $this->_findAvailableGroups();

        // Puis la liste des groupes déjà associés au produit.
        $alreadyAffectedProductGroupBeansMap = $this->_findAlreadyAffectedGroups();

        // On filtre les groupes disponibles qui sont déjà affectés.
        $availableProductGroupBeansMap = new Map(array_diff_key($availableProductGroupBeansMap->toArray(),
                                                                $alreadyAffectedProductGroupBeansMap->toArray()));

        // Enfin, on génère le code html.
        echo $this->_generateHtmlContent($alreadyAffectedProductGroupBeansMap,
                                           $availableProductGroupBeansMap);
    }

    /**
     * Récupère la liste des groupes déjà associés au produit.
     *
     * @return Map <integer=>string>
     */
    private function _findAlreadyAffectedGroups()
    {
        $productGroupService = Application::getIocComponent('ProductGroupService');
        $siteName = Application::getContextBean()->getSiteBean()->getName();
        $language = mb_strtoupper(Application::getLanguage(), PROJECT_CHARSET);

        return $productGroupService->findProductGroupNamesMapByProductId($language, $this->_productId, $siteName);
    }

    /**
     * Récupère la liste des groupes pouvant être associés à ce produit.
     *
     * @return TypedMap<Map>
     */
    private function _findAvailableGroups()
    {
        $productGroupService = Application::getIocComponent('ProductGroupService');
        $siteName = Application::getContextBean()->getSiteBean()->getName();
        $language = mb_strtoupper(Application::getLanguage(), PROJECT_CHARSET);

        return $productGroupService->findProductGroupNamesMapByCompanyId($this->_companyId, $language, FALSE, $siteName);
    }

    /**
     * Retourne le code html de la vue.
     *
     * @param Map $alreadyAffectedProductGroupBeansMap La liste des groupes déjà associés au produit.
     * @param Map $availableProductGroupBeansMap       La liste des groupes pouvant être associés au produit.
     *
     * @return string
     */
    private function _generateHtmlContent(Map $alreadyAffectedProductGroupBeansMap, Map $availableProductGroupBeansMap)
    {
        $labelManager = Application::getIocComponent('LabelManager');

        // Ci-dessous, le code HTML du contenu du dialog de choix des groupes pour un produit.
        // Le code js correspondant se trouve dans manageDialogProductsGroups.js.
        ob_start();
        ?>

        <div class="groupChoicePopup">
            <table>
                <tr>
                    <td><?= $labelManager->translate('bo_productsMultigroup_availableGroups',
                                                     WebContextManagerImpl::getLanguage(),
                                                     WebContextManagerImpl::getSiteCommonId()); ?></td>
                    <td></td>
                    <td><?= $labelManager->translate('bo_productsMultigroup_assignedGroups',
                                                     WebContextManagerImpl::getLanguage(),
                                                     WebContextManagerImpl::getSiteCommonId()); ?></td>
                </tr>
                <tr>
                    <td>
                        <!-- Groupes disponibles -->
                        <select class="availableGroups" multiple="multiple" size="10">
                            <?php foreach($availableProductGroupBeansMap as $productGroupId => $productGroupNameInfo): ?>
                                <option value="<?=$productGroupId ?>"><?=$productGroupNameInfo->get('groupName') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <!-- Boutons d'ajout / suppression -->
                        <input class="groupChoice add" type="button" value="&gt;&gt;"><br>
                        <input class="groupChoice remove" type="button" value="&lt;&lt;">
                    </td>
                    <td>
                        <!-- Groupes déjà affectés -->
                        <select class="selectedGroups" multiple="multiple" size="10">
                            <?php foreach($alreadyAffectedProductGroupBeansMap as $productGroupId => $productGroupName): ?>
                                <option value="<?=$productGroupId ?>"><?=$productGroupName ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                <tr class="emptySelectedArea" >
                    <td colspan="3" >
                        <?= $labelManager->translate('bo_products_productMustHaveAGroup',
                                                     WebContextManagerImpl::getLanguage(),
                                                     WebContextManagerImpl::getSiteCommonId()); ?>
                    </td>
                </tr>
                <tr>
                    <td><input class="groupChoice cancel" type="button" value="<?=
                            htmlentities($labelManager->translate('bo_productsMultigroup_buttonCancel',
                                                                  WebContextManagerImpl::getLanguage(),
                                                                  WebContextManagerImpl::getSiteCommonId()), ENT_COMPAT, PROJECT_CHARSET); ?>"></td>
                    <td></td>
                    <td><input class="groupChoice submit" type="button" value="<?=
                            htmlentities($labelManager->translate('bo_productsMultigroup_buttonSubmit',
                                                                  WebContextManagerImpl::getLanguage(),
                                                                  WebContextManagerImpl::getSiteCommonId()), ENT_COMPAT, PROJECT_CHARSET); ?>"></td>
                </tr>
            </table>
        </div>

        <?php
        return ob_get_clean();
    }

}

?>
