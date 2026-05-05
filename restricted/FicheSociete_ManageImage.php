<?php
/**
 * FicheSociete_ManageImage.
 */
include_once Application::getPathBeginning() . '/restricted/FicheSociete_DroitDI.php';
include_once Application::getPathBeginning() . '/restricted/FicheSociete_Utils.func.php';
include_once Application::getPathBeginning() . '/lib/image/ImageInterfaceConfigManager.class.php';
include_once Application::getPathBeginning() . '/restricted/restricted_auth.fun.php';
include_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassProduct.class.php';

// Vérification des droits.
if (!hasOneRight($droit)) {
    if (!has_right($s, $w, 5)) {
        header('ERROR: ' . 'error');
        throw new Exception('Error');
    }
}


try {
    $labelManager = Application::getLabelManager();
    $labelCropMenu = $labelManager->translate('global_button_edit', Application::getLanguage(), WebContextManagerImpl::getSiteBean()->getId());
    $labelRestoreVo = $labelManager->translate('Bo_ManageImage_RestoreVo', Application::getLanguage(), WebContextManagerImpl::getSiteBean()->getId());
    $imageBeanMainPicture = NULL;
    $imageBeanList = array();

    $objProduct = new BClassProduct($prod);

    // On récupère l'instance du ImageProcessingManager.
    $imageProcessingManager = Application::getImageProcessingManagerInstance();

    if (FALSE === $objProduct->checkPendingImageSortModification()) {
        // Il faut récréer l'objet en cas modification d'ordre à cause de l'implémentation de la class BClassProduct.
        $objProduct = new BClassProduct($prod);
    }

    if (TRUE === $objProduct->hasModifiedImage()) {
        $arrOrderedImage = unserialize($objProduct->getOrderedImage());

        if (NULL !== $arrOrderedImage) {
            foreach ($arrOrderedImage as $intImageId) {
                $imageBeanList[] = $imageProcessingManager->getImageBeanById((integer) $intImageId, 'p');
            }
        }
    } else {
        $imageBeanList = $imageProcessingManager->getImageBeanListByElementId(WebContextManagerImpl::getSiteCommonId(), $prod, BClassProduct::BUSINESS_TYPE_NAME, 'p');
    }

    try {
        $imageBeanMainPicture = $objProduct->getMainPicture('p');
    } catch (Exception $e) {
        Application::getLogManagerInstance()->logStackTrace('manageImage.log', $e);
    }
} catch (Exception $e) {
    Application::getLogManagerInstance()->logStackTrace('manageImage.log', $e);
    header('ERROR: ' . $e->getMessage());
    throw $e;
}

// HTML CONTENT.
?>
<div id="upload-content">
    <div id="upload-ajax-loader">
        <img src="<?=LibUrl::getBaseUrl('img')?>/2ai/wait.gif" alt="loader" />
        <div id="overlay-upload-content"></div>
    </div>
    <div class="upload-column">
        <form id="js-form-upload" enctype="multipart/form-data" method="post">
            <ul id="upload-url">
                <li><h2 class="text-upload-file"><?=Translate(2517)?></h2></li>
                <li  class="input-upload-file">
                    <input type="file" name="js-input-upload-file[]" id="js-input-upload-file" size="16" multiple=""/>
                </li>
                <li><h2 class="text-upload-link"><?=Translate(2519)?></h2></li>
                <?php
                $button = '';
                if ('CLIENT' != $droit) {
                    $button = '<input class="google-image-search BIcon" type="button" Value="" title="Search for biggest image on Google" />';
                }
                ?>
                <li class="input-upload-link"><input name="js-input-upload-link[]" type="text" /><?=$button?></li>
                <li class="input-upload-link"><input name="js-input-upload-link[]" type="text" /><?=$button?></li>
                <li class="input-upload-link"><input name="js-input-upload-link[]" type="text" /><?=$button?></li>
                <li class="input-upload-link"><input name="js-input-upload-link[]" type="text" /><?=$button?></li>
                <li class="input-upload-link"><input name="js-input-upload-link[]" type="text" /><?=$button?></li>
                <li class="input-upload-link"><input name="js-input-upload-link[]" type="text" /><?=$button?></li>
                <li class="submit" style="width: 250px;">
                    <div class="bg-button-left">
                        <input class="bg-button-right" name="" type="button" value="<?=mb_strtoupper(Translate(2561), PROJECT_CHARSET)?>" id="js-submit-upload"/>
                    </div>
                </li>
            </ul>
        </form>
    <div id="informations-content-list">
        <ul id="informations-list">
            <li><?=Translate(412)?></li>
        </ul>
    </div>

    </div>
    <div id="upload-content-list">
        <div class="product-info">
            <span class="main-picture-text"><?=Translate(2627)?></span>
        </div>
        <ul id="upload-list">
            <?php
            if (count($imageBeanList) > 0) {
                foreach ($imageBeanList as $imageBean) {
                    if ($imageBean->getId() === $objProduct->getDeletedImageId()) {
                        continue;
                    }

                    $strClassSize = '';
                    $strClassMainPicture = '';

                    try {
                        $imageBeanLarge = $imageProcessingManager->getImageBeanById($imageBean->getId(), 'g');
                    } catch (Exception $e) {
                        exit;
                    }

                    if (FALSE === $imageProcessingManager->hasCorrectSize($imageBeanLarge)) {
                        $strClassSize = 'is-small-image-size';
                    }

                    if (NULL !== $imageBeanMainPicture && ($imageBeanMainPicture->getId() === $imageBean->getId())) {
                        $strClassMainPicture = 'current-image';
                    }

                    $hasCorrectRatio = $imageProcessingManager->hasCorrectRatio($imageBean);
                    if (!$hasCorrectRatio) {
                        $strClassMainPicture = $strClassMainPicture . " bad-ratio";
                    }
                ?>

                    <li id="js-li-<?= $imageBean->getId() ?>" class="<?= $strClassMainPicture ?>">
                        <img id="js-preview-<?= $imageBean->getId() ?>" src="<?= LibUrl::getUrlBackOfficeProductPicture($imageBean) ?>" alt="image"/>
                        <div id="js-max-size-<?= $imageBean->getId() ?>" class="max-size-content <?= $strClassSize ?>">
                            <?= $imageBeanLarge->getWidth() ?>x<?= $imageBeanLarge->getHeight() ?>
                        </div>
                    </li>
                <?php
                }
                ?>
            <?php
            }
            ?>
        </ul>
    </div>
    <div id="manage-image-menu">
        <div class="first_li">
            <span class="menu-preview"><?=Translate(2631)?></span>
        </div>
        <div class="first_li">
            <span class="menu-crop"><?= $labelCropMenu ?></span>
        </div>
        <div class="first_li">
            <span class="menu-restorevo"><?= $labelRestoreVo ?></span>
        </div>
        <div class="first_li">
            <span class="menu-delete"><?=Translate(1506)?></span>
        </div>
        <div class="first_li">
            <span class="menu-select"><?=Translate(2629)?></span>
        </div>
    </div>
</div>
