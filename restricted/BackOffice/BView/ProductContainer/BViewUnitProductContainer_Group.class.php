<?php
require_once(Application::getPathBeginning().'/restricted/lib/LibUrl.class.php');
BackOffice::includeBFile('BView/ProductContainer/BViewUnitProductContainer.class.php');
BackOffice::includeBFile('BClass/ProductContainer/BClassProductContainerGroup.class.php');

class BViewUnitProductContainer_Group extends BViewUnitProductContainer {

    /**
     * Gestionnaire des labels i18n.
     *
     * @var LabelManager
     */
    private $_labelManager;

	public function __construct($group)
        {
            parent::__construct($group,'Group');
            $this->csm->registerStartEval('unit_product_container_thumb', '
                    $.each(HeadGlobalJsVar_pcg_group, function(name, val){
                            groupContainerBinding(val);
                    });
                    $.each(HeadGlobalJsVar_pcg_group, function(name, val){
                            var i = "#bothumbl_pack_" + val;
                            $(function() {
                                    add_sortable_effect(i, val);
                        });
                    });
            ','document');

            $this->_labelManager = Application::getIocComponent('LabelManager');
	}


	protected function getGroupButtons()
        {
            if( $this->container->getOrder() > 0  ){
                return '
                        <td style="width: 30px;">'.$this->renderButton24('edit',' id="edit_group_'.$this->id.'"').'</td>
                        <td style="width: 30px;">'.$this->renderButton24('trash',' onclick="delete_group('.$this->id.');"').'</td>
                        <td style="width: 30px;">
                            '.$this->renderButton24('up',' style="float:left;margin-top: -4px;" id="pconup_'.$this->id.'" name="'.$this->id.'" class="change_gorder_button" onclick="change_group_order('.$this->id.' ,\'up\');"').'
                            <br />
                            '.$this->renderButton24('down',' style="float:left;margin: -8px 0 -4px 0;" id="pcondown_'.$this->id.'" name="'.$this->id.'" class="change_gorder_button" onclick="change_group_order('.$this->id.' ,\'down\');"').'
                        </td>
                ';
            }
	}

        /**
         * Retourner le code HTML de la barre de titre d'un groupe de produits.
         *
         * @return string
         */
	public function getHtmlBar() {
            ob_start(); ?>
            <div class="ui-corner-all bopl_bar">
                <table style="width:100%; margin-top: -2px;">
                    <tr>
                        <td style="text-align:left; vertical-align: middle;">
                            <?= $this->renderButton24('minus_white', 'class="toggle_trigger open" style="vertical-align: middle;"') ?>
                            <span class="bopl_black groupContainerTitle" id="pcg_group_display_<?= $this->id ?>" style="vertical-align: middle; font-size: 15px; font-weight: bold;">
                                <?= $this->container->getNameEn() ?>
                            </span>

                            <span style="font-size: 12px; vertical-align: middle;">&nbsp;&nbsp;&nbsp;&nbsp;(<?= $this->productsCount ?> <?= $this->getProductCountDico($this->productsCount) ?>)</span>
                        </td>
                        <?= $this->getGroupButtons() ?>
                        <td style="width: 40px;">
                            <div class="tabbed_button <?= $this->getbuttonClass('detail') ?>" id="detail_button_<?= $this->id ?>" onclick="toggle_view(this, <?= $this->id ?>, 'Group', 'detail');">
                                <?= $this->renderButton('detail', '', false, true) ?>
                            </div>
                        </td>
                        <td style="width: 40px;">
                            <div class="tabbed_button <?= $this->getbuttonClass('thumbnail') ?>" id="thumb_button_<?= $this->id ?>" onclick="toggle_view(this, <?= $this->id ?>, 'Group', 'thumbnail');">
                                <?= $this->renderButton('thumbnail', '', false, true) ?>
                            </div>
                        </td>
                    </tr>
                </table>

                <div class="pcgTextEditables" data-error-message="<?=
                                        htmlentities($this->_labelManager->translate('bo_productGroupNames_emptyNames',
                                                     WebContextManagerImpl::getLanguage(),
                                                     WebContextManagerImpl::getSiteCommonId()),
                                                     ENT_COMPAT, PROJECT_CHARSET); ?>">
                    <table class="pcgTable">
                        <tr>
                            <td class="groupNamesInputs">
                                <?php
                                // Ordre des drapeaux dans l'image.
                                $flagsOrder = array('En', 'It', 'De', 'Fr', 'Es');
                                foreach(array('En', 'Fr', 'De', 'Es', 'It') as $lang) {
                                    $i = array_search($lang, $flagsOrder);?>
                                <div>
                                    <span style="background-position: -<?=$i*22?>px -72px"class="BIcon Flag" title="<?=$lang?>"></span>
                                    <input class="pcgTextEditable" type="text" size="70" name="group_Name_<?= $this->id . '_' . $lang ?>" value="<?= $this->container->{'getName' . $lang}() ?>" id="pcg_group_editable_<?= $this->id . '_' . $lang ?>">
                                </div>
                                <?php } ?>
                            </td>
                            <td>
                                <input type="checkbox" name="group_Generic_<?= $this->id
                                        ?>" id="pcg_group_generic_<?= $this->id ?>"<?=
                                        $this->container->getIsGenericGroupName() ? ' checked="checked"' : '' ?> data-error-message="<?=
                                        htmlentities($this->_labelManager->translate('bo_productGroupNames_generic_error',
                                                     WebContextManagerImpl::getLanguage(),
                                                     WebContextManagerImpl::getSiteCommonId()),
                                                     ENT_COMPAT, PROJECT_CHARSET); ?>">
                                <label for="pcg_group_generic_<?= $this->id ?>">
                                        <?= $this->_labelManager->translate('bo_productGroupNames_generic',
                                               WebContextManagerImpl::getLanguage(),
                                               WebContextManagerImpl::getSiteCommonId()); ?>
                                </label>
                            </td>
                            <td class="groupUrl">
                                <?php if ($this->getPermission() === 'ON' || $this->getPermission() === 'STAG') { ?>
                                <label for="pcg_group_url_<?= $this->id ?>"><?= $this->_labelManager->translate('bo_productGroups_groupUrl',
                                               WebContextManagerImpl::getLanguage(),
                                               WebContextManagerImpl::getSiteCommonId()); ?> :</label>
                                <input type="text" name="group_Url_<?= $this->id?>" id="pcg_group_url_<?= $this->id?>" value="<?= htmlentities($this->container->getUrlCustomerGroup())?>">
                                <?php } ?>
                            </td>
                        </tr>
                    </table>
                </div>

            </div>
            <?php
            $r = ob_get_clean();
            return $r;
	}

}
?>