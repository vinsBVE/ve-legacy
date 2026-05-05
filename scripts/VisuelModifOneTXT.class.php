<?php
/**
 * Classe VisuelModifOneTXT
 * Visuel de modification d'un champ texte
 * presente : une image , le titre principal, un champ de texte (textarea) contenant la description de l'element
 */
include_once(Application::getPathBeginning() . '/scripts/AbstractVisuel.class.php');
include_once(Application::getPathBeginning() . '/restricted/lib/LibUrl.class.php');

class VisuelModifOneTXT extends AbstractVisuel {
	var $Photo;			//la photo de l'element
	var $Titre;			//le titre de l'element
	var $Droit;			//droit attribué (utilisé pour l'enregistrement des modifications)
	var $Descritpion;	//la description de l'element
	var $Langue;		//la langue d'affichage
	var $NomChamp;		//nom du champ a modifier
	var $ClasseModif;	//nom de la classe de l'element a modifier
	var $ID;			//identifiant de l'element
	var $Extension;		//extension de la table utilisée
	/**
	 * @theme : constructeur du visuel
	 * @param AbstractElement $elem
	 * @return VisuelModifOneTXT
	 */
	function VisuelModifOneTXT($elem){
        $strFormatName = 'pp';
		$this->AbstractVisuel();

		$this->ClasseModif			= get_class($elem);
		if ($this->ClasseModif == 'ElementProduct') {
			$this->Photo 				= LibUrl::getFrontMainProductPictureUrl($elem->getId(), $strFormatName, $elem->getKeyword());
		}
		$this->Titre 				= $elem->idpFirstTitle;
		$this->Droit 				= $elem->droit;
		$this->Descritpion			= $elem->idpTheDescription;
		$this->Langue				= $elem->GetLanguage();
		$this->NomChamp				= $elem->idpChampDescription;
		$this->IDProd				= $elem->getId();
		$this->Extension 			= $elem->ext;
		$this->ID					= $this->Extension.'_'.$this->IDProd.'_'.$this->Langue;

        //On récupère le chemin de l'image back.
        try {
            include_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassProduct.class.php';
            $objProduct = new BClassProduct($elem->getId());
            $imageBean  = $objProduct->getMainPicture($strFormatName);
            unset($objProduct);

            $this->chemin_photo = LibUrl::getUrlBackOfficeProductPicture($imageBean);
        } catch (Exception $e) {
            $this->chemin_photo = LibUrl::getNoImageFileUrl($strFormatName);
        }
	}
	/**
	 * Methode d'affichage du visuel
	 * @return string = code html du visuel
	 */
	function PrintVisuel(){
        $locale = WebContextManagerImpl::getLanguage();
        $siteId = WebContextManagerImpl::getSiteBean()->getId();

        $replace = new Map();
        $replace->add("idpTextLanguage", $this->_labelManager->translate("bo_product_idptext_titleLanguage" . $this->Langue, $locale, $siteId));
        $idpTextTitleLabel = $this->_labelManager->translate("bo_product_idptext_titleLanguage", $locale, $siteId, $replace);

	    ob_start();
	    ?>
        <input type="hidden" id="droit" name="droit" value="<?=$this->Droit?>"/>
		<table cellspacing="0">
		    <tr style="background-color:<?= Application::getSiteFgColor(); ?>;color:white;">
                <td style="padding-top:5px;padding-bottom:5px;text-align:center;">
    		        <b><font size="2"><?=$idpTextTitleLabel?></font></b>&nbsp;
    		        <img src="http://<?=make_url_site($this->Langue,"img")?>/images_<?=Application::getSiteId()?>/2ai/flag-<?=$this->Langue?>.gif" alt="flag-<?=$this->Langue?>"/>
                    <!--Warning pour signifier que l'anglais est visible partout si il n'y a pas d'autre langue-->
                    <div style="width:80%;font-size:14px;margin:5px auto;padding:3px;font-weight:bold;border:solid 1px;">
    		            <?=Translate(1240, $this->Langue)?>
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
				    <font style="color:white;" size="1"><?=Translate(181,$this->Langue)?></font>&nbsp;
				    <font size="1"><?=remplaceIdpLength(Translate(183,$this->Langue))?></font>
				</td>
			</tr>
			<tr style="background-color:#C0C0C0;">
				<td style="text-align:center;padding-left:5px;padding-right:5px;">
				    <textarea cols="80" rows="17" name="<?=$this->ClasseModif?>[<?=$this->Extension?>][<?=$this->Langue?>][<?=$this->IDProd?>][<?=$this->NomChamp?>]" id="<?=$this->ClasseModif?>[<?=$this->Extension?>][<?=$this->Langue?>][<?=$this->IDProd?>][<?=$this->NomChamp?>]"><?=stripcslashes(quotemeta($this->Descritpion))?></textarea>
                    <textarea style="display:none;" cols="80" rows="17" name="<?=$this->ClasseModif?>[<?=$this->Extension?>][<?=$this->Langue?>][<?=$this->IDProd?>][oold_<?=$this->NomChamp?>]" id="<?=$this->ClasseModif?>[<?=$this->Extension?>][<?=$this->Langue?>][<?=$this->IDProd?>][oold_<?=$this->NomChamp?>]"><?=stripcslashes(quotemeta($this->Descritpion))?></textarea>
				</td>
			</tr>
		</table>
		<?php
		return ob_get_clean();
	}
}
?>
