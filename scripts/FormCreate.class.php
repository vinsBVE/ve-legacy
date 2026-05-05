<?php
/**
 * FormCreate.
 */
include_once Application::getPathBeginning() . '/scripts/VisuelModifOneTXT.class.php';
include_once Application::getPathBeginning() . '/scripts/VisuelModifOneLINK.class.php';
require_once VE_COMMONS_CONFIG_PATH . 'enums/ProductTranslationReviewStatusEnum.php';

/**
 * Classe de creation d'un formulaire...
 *
 *  Cette classe est appelée pour FicheSociete_ModifIDP,FicheSociete_ModifIDP_lien et FicheSociete_ViewIDP_lien
 *  de la partie restricted (fred 07/12/06)
 */
class FormCreate{

    var $Bouton;        // Boutons d'actions nécessaire au formulaire.
    var $Method;        // Methode a utiliser GET ou POST.
    var $Action;        // Script à exécuter lors de la soumission.
    var $ListeElem;     // Liste des elements du formulaire.
    var $ID;            // ID du formulaire.
    var $PosBoutons;	// Positionnement des boutons.
    var $objGlobal;

    var $Photo;			// La photo de l'element.
    var $Titre;			// Le titre de l'element.
    var $Description;	// La description de l'element.
    var $Langue;		// La langue d'affichage.
    var $NomChamp;		// Nom du champ a modifier.
    var $ClasseModif;	// Nom de la classe de l'element a modifier.
    var $IDelement;		// Identifiant de l'element.
    var $Extension;		// Extension de la table utilisée.
    var $Link;

    /**
     * Définit si le type d'utilisateur est "droit=on".
     *
     * @var boolean
     */
    var $_isMarseilleUser = FALSE;

    /**
     * Objet produit.
     *
     * @var BClassProduct
     */
    var $_bClassProduct = NULL;

    /**
     * Gestionnaire des labels i18n.
     *
     * @var LabelManager
     */
    var $_labelManager;

    /**
     * Paramètre droit= dans l'url.
     *
     * @var string|NULL
     */
    private $_droit;

    /**
     * Liste des statuts de relecture.
     *
     * @var Map
     */
    private $_translationReviewStatusMap;

    /**
     * Constructeur de la classe.
     *
     * @param integer $id                         Id.
     * @param array   $listeButton                ListeButton.
     * @param string  $methode                    Methode.
     * @param string  $action                     Action.
     * @param string  $position                   Position.
     * @param boolean $isMarseilleUser            IsMarseilleUser.
     * @param string  $droit                      Droit.
     * @param Map     $translationReviewStatusMap Liste des statuts de relecture.
     */
    function FormCreate($id, $listeButton, $methode, $action, $position = 'bottom', $isMarseilleUser = FALSE, $droit = NULL, Map $translationReviewStatusMap = NULL)
    {
        global $__GLOB__;
        $this->objGlobal  = $__GLOB__;
        $this->Bouton 	  = $listeButton;
        $this->Method 	  = mb_strtolower($methode, PROJECT_CHARSET);
        $this->Action 	  = $action;
        $this->ID		  = $id;
        $this->PosBoutons = $position;
        $this->ListeElem  = array();
        $this->_isMarseilleUser = $isMarseilleUser;
        $this->_labelManager = Application::getIocComponent('LabelManager');
        $this->_translationReviewStatusMap = $translationReviewStatusMap !== NULL ? $translationReviewStatusMap : new Map();

        $this->_droit = $droit;
    }

    /**
     * Ajoute un element au formulaire.
     *
     * @param string $visuel  Visuel.
     * @param object $element Element.
     *
     * @return void
     */
    function AddElement($visuel, $element)
    {
        $arrayTmp = array('VISUEL' => $visuel, 'ELEMENT' => $element);
        array_push($this->ListeElem, $arrayTmp);
    }

   /**
    * PrintForm.
    *
    * @param string  $idpLienProvenance Est une condition rajoutée pour ne pas avoir un fond blanc derrière le bouton concerné (fred 07/12/06).
    * @param boolean $br                Br.
    *
    * @return string
    */
    function PrintForm($idpLienProvenance = '', $br = FALSE)
    {
        $html =($idpLienProvenance == '') ? '<form action="' . $this->Action . '" method="' . $this->Method . '" id="' . $this->ID . '">' : '';
        $html .= '<table style="border:0px;height:100%;width:90%;"><tr><td style="vertical-align:top;" id="td_form_' . $this->ID . '">';
        if (count($this->ListeElem) > 0) {
            foreach ($this->ListeElem as $elemCours) {
                // Récupération du ElementProduct courant.
                $objElem = $elemCours['ELEMENT'];
                if (NULL === $this->_bClassProduct) {
                    // Récupération de l'objet Produit BO.
                    BackOffice::includeBFile('BClass/Modifiable/BClassProduct.class.php');
                    $this->_bClassProduct = new BClassProduct($objElem->ID);
                }

                // On récupère le statut de l'idpText courant.
                $isLocked = $this->_bClassProduct->isIDPTextLocked($objElem->Langue);

                // On vérifie si l'idpText courant peut être modifié.
                // Pour les utilisateurs 'droit=ON|COMMERCIAL|CLIENT' le contenu est modifiable, seul un avertissement est visible en cas de contenu bloqué.
                // Pour les outsourceurs on affiche un message personnalisé et on bloque la modification de l'idpText.
                $isTextaeraLocked = (TRUE === $isLocked && TRUE === BackOffice::isOutSourcer($this->_droit));

                $this->ViewModification($elemCours['VISUEL'], $objElem, $isTextaeraLocked);
                $html .= '<table cellspacing="0" cellpadding="0" style="text-align:center;" id="' . $elemCours['ELEMENT']->ID . '_' . $elemCours['ELEMENT']->Langue . '">';
                $html .= '<tr><td>';

                // Récupération du siteBean courant.
                $siteBean = WebContextManagerImpl::getSiteBean();

                // On récupère le status de relecture s'il existe.
                $reviewStatusMessage = "";
                $reviewStatus = $this->_translationReviewStatusMap->get(strtolower($objElem->Langue));
                if ($reviewStatus === ProductTranslationReviewStatusEnum::REVIEWED) {
                    $reviewStatusMessage = $this->_labelManager->translate("bo_global_link_automaticReviewedTranslation",
                                                               WebContextManagerImpl::getLanguage(),
                                                               $siteBean->getId());
                } elseif($reviewStatus === ProductTranslationReviewStatusEnum::TO_REVIEW) {
                    $reviewStatusMessage = $this->_labelManager->translate("bo_global_link_automaticTranslation",
                                                               WebContextManagerImpl::getLanguage(),
                                                               $siteBean->getId());
                }

                if($reviewStatusMessage) {
                    $html .= '<span class="warning">' . $reviewStatusMessage . '</span>';
                }

                // Si l'IPDText est bloqué. On écrit le message d'avertissement à ce stade.
                if (TRUE === $isLocked) {
                    // Message d'avertissement pour le contenu (droit=ON).
                    $messageKey = 'bo_idptext_alert_veContent';
                    if ( TRUE === BackOffice::isClient($this->_droit)) {
                        // Message d'avertissement pour les clients et les outsourceurs.
                        $messageKey = 'bo_idptext_modify_rewrittenWarning';
                    }

                    $warning = $this->_labelManager->translate($messageKey,
                                                               WebContextManagerImpl::getLanguage(),
                                                               $siteBean->getId());
                    $html .= '<span class="warning">' . $warning . '</span>';
                }

                $html .= $this->$elemCours['VISUEL']($objElem);

                $html .= '</td>';
                $html .= $this->PrintBouton($idpLienProvenance, array('%%lg%%' => $elemCours['ELEMENT']->Langue));
                $html .= '</table>';
                if ($br) {
                    $html .= '<br/><br/>';
                }
            }
        }

        $html .= '</td></tr></table>';

        // Comment : @popmodif PBL 29/01/2009 trace bug 'oold'.
        $html .= '<input type="hidden" name="origine" value="FormCreateClassIDPFormulaire"> ';
        $html .= ($idpLienProvenance == '') ? '</form>' : '';
        return $html;
    }

    /**
     * PrintBouton.
     *
     * @param string $idpLienProvenance Est une condition rajoutée pour ne pas avoir un fond blanc derrière le bouton concerné (fred 07/12/06).
     * @param array  $param             Param.
     *
     * @return string
     */
    function PrintBouton($idpLienProvenance = '', $param)
    {
        $html = '';
        if ($this->PosBoutons == 'bottom') {
            $backgroundCondition = ($idpLienProvenance == '') ? 'background-color:white;' : '';
            $html .= '</tr><tr style="width:100%;text-align:center;' . $backgroundCondition . '"><td><table style="width:100%;"><tr>';
            foreach ($this->Bouton as $lebouton) {
                foreach ($param as $var => $val) {
                    $lebouton = str_replace($var, $val, $lebouton);
                }

                $html .= '<td style="text-align:center;">' . $lebouton . '</td>';
            }
        } else if ($this->PosBoutons == 'right') {
            $html .= '<td><table style="width:100%;text-align:center;"><tr>';
            foreach ($this->Bouton as $lebouton) {
                foreach ($param as $var => $val) {
                    $lebouton = str_replace($var, $val, $lebouton);
                }

                $html .= '<td style="text-align:center;">' . $lebouton . '</td>';
            }
        }

        $html .= '</tr></table></td>';
        $html .= '</tr>';
        return $html;
    }

    /**
     * ViewModification.
     *
     * @param string  $viewMod  ViewMod.
     * @param object  $elem     Elem.
     * @param boolean $isLocked IsLocked.
     *
     * @return void
     */
    function ViewModification($viewMod, $elem, $isLocked = FALSE)
    {
        $strFormatName = 'pp';
        $this->ClasseModif = get_class($elem);
        if ($this->ClasseModif == 'ElementProduct') {
            $this->Photo = LibUrl::getFrontMainProductPictureUrl($elem->getId(), $strFormatName, $elem->getKeyword());
        }

        $this->Droit 				= $elem->droit;
        $this->Langue				= $elem->getLanguage();
        $this->NomChamp				= $elem->idpChampDescription;
        $this->ID					= $elem->getId();
        $this->Extension 			= $elem->ext;

        $strImageFormat = 'pp';
        if ($viewMod == 'VisuelModifOneTXT') {
            $this->Titre = $elem->idpFirstTitle;
            $strImageFormat = 'p';
            $this->Description = $elem->idpTheDescription;
            $this->isLocked = $isLocked;
        } else if ($viewMod == 'VisuelModifOneLINK') {
            $this->Titre = $elem->idpFirstTitle;
            $this->Link = $elem->idpTheDescription;
        }

        // On récupère le chemin de l'image back.
        try {
            include_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassProduct.class.php';
            $objProduct = new BClassProduct($this->ID);
            $imageBean  = $objProduct->getMainPicture($strFormatName);
            unset($objProduct);

            $this->chemin_photo = LibUrl::getUrlBackOfficeProductPicture($imageBean);
        } catch (Exception $e) {
            $this->chemin_photo = LibUrl::getNoImageFileUrl($strFormatName);
        }
    }

    /**
     * VisuelModifOneTXT.
     *
     * @return string
     */
    function VisuelModifOneTXT()
    {
        $locale = WebContextManagerImpl::getLanguage();
        $siteId = WebContextManagerImpl::getSiteBean()->getId();

        $replace = new Map();
        $replace->add("idpTextLanguage", $this->_labelManager->translate("bo_product_idptext_titleLanguage" . $this->Langue, $locale, $siteId));
        $idpTextTitleLabel = $this->_labelManager->translate("bo_product_idptext_titleLabel", $locale, $siteId, $replace);

        ob_start();
        ?>
        <input type="hidden" id="droit" name="droit" value="<?=$this->Droit?>"/>
        <table cellspacing="0" style="width:600px">
            <tr style="background-color:<?= Application::getSiteFgColor(); ?>;color:white;">
                <td style="padding-top:5px;padding-bottom:5px;text-align:center;">
                    <b><font size="2"><?=$idpTextTitleLabel?></font></b>&nbsp;
                    <img src="http://<?=make_url_site($this->Langue, 'img')?>/images_<?=Application::getSiteId()?>/2ai/flag-<?=$this->Langue?>.gif" alt="flag-<?=$this->Langue?>"/>
                    <!--Warning pour signifier que l'anglais est visible partout si il n'y a pas d'autre langue-->
                    <div style="width:80%;font-size:14px;margin:5px auto;padding:3px;font-weight:bold;border:solid 1px;">
                        <?=$this->_labelManager->translate('bo_product_idptext_descriptionLabel', $locale, $siteId)?>
                    </div>
                </td>
            </tr>
            <tr style="background-color:white;">
                <td style="text-align:center;">
                    <table>
                        <tr>
                            <td>
                                <img src="<?=$this->chemin_photo?>" style="width:42px;height:32px;" alt="product picture"/>
                            </td>
                            <td><?=$this->Titre?></td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr style="background-color:#C0C0C0;">
                <td style="padding-left:5px;padding-right:5px;">
                    <font style="color:white;" size="1"><?=Translate(181, $this->Langue)?></font>&nbsp;
                    <font size="1"><?=remplaceIdpLength(Translate(183, $this->Langue))?></font>
                </td>
            </tr>
            <tr style="background-color:#C0C0C0;">
                <td style="text-align:center;padding-left:5px;padding-right:5px;">
                <?php
                if (FALSE === $this->isLocked) {
                ?>
                    <textarea cols="80" rows="17" name="<?=$this->ClasseModif?>[<?=$this->Extension?>][<?=$this->Langue?>][<?=$this->ID?>][<?=$this->NomChamp?>]" id="<?=$this->ClasseModif?>[<?=$this->Extension?>][<?=$this->Langue?>][<?=$this->ID?>][<?=$this->NomChamp?>]"><?=stripcslashes(quotemeta($this->Description))?></textarea>
                    <textarea style="display:none;" cols="80" rows="17" name="<?=$this->ClasseModif?>[<?=$this->Extension?>][<?=$this->Langue?>][<?=$this->ID?>][oold_<?=$this->NomChamp?>]" id="<?=$this->ClasseModif?>[<?=$this->Extension?>][<?=$this->Langue?>][<?=$this->ID?>][oold_<?=$this->NomChamp?>]"><?=stripcslashes(quotemeta($this->Description))?></textarea>
                <?php
                } else {
                ?>
                    <div class="locked-textarea">
                        <textarea cols="80" rows="17" name="<?=$this->ClasseModif?>[<?=$this->Extension?>][<?=$this->Langue?>][<?=$this->ID?>][<?=$this->NomChamp?>]" id="<?=$this->ClasseModif?>[<?=$this->Extension?>][<?=$this->Langue?>][<?=$this->ID?>][<?=$this->NomChamp?>]"><?=stripcslashes(quotemeta($this->Description))?></textarea>
                        <textarea style="display:none;" cols="80" rows="17" name="<?=$this->ClasseModif?>[<?=$this->Extension?>][<?=$this->Langue?>][<?=$this->ID?>][oold_<?=$this->NomChamp?>]" id="<?=$this->ClasseModif?>[<?=$this->Extension?>][<?=$this->Langue?>][<?=$this->ID?>][oold_<?=$this->NomChamp?>]"><?=stripcslashes(quotemeta($this->Description))?></textarea>
                        <div class="locked-textarea-overlay"></div>
                    </div>
                <?php
                }
                ?>
                </td>
            </tr>
        </table>
        <?php
        return ob_get_clean();
    }

    /**
     * VisuelModifOneLINK.
     *
     * @return string
     */
    function VisuelModifOneLINK()
    {
        $index = 0;
        $formAction = '/restricted/SaveIDP_lien.php';
        $formMethode = 'post';
        $idForm = 'FormID';
        $html = '
<table cellspacing="0" cellpadding="0" style="width:100%; border:0px;">
    <tr>
        <td style="vertical-align: top;">
            <p style="text-align: center; font-face: verdana, arial, sans-serif; color: #FFFFFF; size: 10px;" >' . Translate(1074, $l) . '</p>
            <table style="width: 326px; border-collapse: collapse; margin: auto;" bordercolor="#111111" cellpadding="3" cellspacing="0" >
                <tr>
                    <td style="width: 42px; background-color: #FFFFFF;" colspan="3" rowspan="3">
                        <img src="' . $this->chemin_photo . '" style="width: 42px; height: 42px;" alt="" />
                    </td>
                    <td style="width: 274px; background-color: #FFFFFF; font-family: verdana, arial, sans-serif; font-size: 12px; text-align: left;" colspan="3" rowspan="3" >' . $this->Titre . '</td>
                </tr>
            </table>
            <p style="text-align: center; font-face: verdana, arial, sans-serif; color: #FFFFFF; size: 10px;" >' . Translate(1073, $l) . '</p>
        </td>
    </tr>
</table>
<br/>
<table style="background-color: #FFFFFF; width: 100%; height: 60px; border: 0px; border-collapse: collapse;" cellspacing="0" cellpadding="2" >
    <tr>
        <td style="width: 7%;" >
            <img src="https://' . make_url_site($this->Langue, 'img') . '/images_' . Application::getSiteId() . '/2ai/flag-' . $this->Langue . '.gif" style="border: 0px; width: 22px; height: 14px;" alt="" />
        </td>
        <td style="width: 81%; background-color: #F3F3F3;" >
            <input id="idp_' . $this->ID . '_' . $this->Langue . '" style="color: #0000ff" size="85" value="' . $this->Link . '" name="ElementProduct[Modification][' . $this->Langue . '][' . $this->ID . '][IDPLien' . $this->Langue . ']" />
            <input type="hidden"   id="oold_idp_' . $this->ID . '_' . $this->Langue . '"
                   value="' . $this->Link . '"
                   name="ElementProduct[Modification][' . $this->Langue . '][' . $this->ID . '][oold_IDPLien' . $this->Langue . ']"/>
        </td>
        <td style="text-align: center; width:14%; vertical-align: middle;">
            <table style="border:0px;" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="text-align:center;vertical-align:bottom;">
                        <br/>
                        <form action="' . $formAction . '" method="' . $formMethode . '" id="' . $idForm . '" >
                            <input id="visu" name="visu" type="hidden" />
                            <img src="https://' . make_url_site($this->Langue, 'img')  . '/images_' . Application::getSiteId() . '/2ai/loupe.gif"  onclick="visualiser(document.getElementById(\"idp_' . $this->ID . '_' . $this->Langue . '\").value);" style="cursor: pointer; border: 0px; width: 25px; height: 16px;" alt="" />
                        </form>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
<div style="text-align: center; color: #FFFFFF; width: 80%; margin-top: 20px; padding: 3px; border: 1px solid #FFFFFF; margin-left: auto; margin-right: auto;">' . Translate(1241, $l) . '</div>
 <br/>';
        return $html;
    }

}

?>
