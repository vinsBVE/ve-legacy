<?php

/**
 * Classe VisuelModifOneTXT
 *
 * visuel de modification d'un champ texte
 * presente: une image , le titre principal, un champ de texte (textarea) contenant la descritpion
 * de l'element
 *
 */
include_once("/home/dirind/www/".$SITE_NAME."/scripts/AbstractVisuel.class.php");
class VisuelModifOneLINK extends AbstractVisuel {
	var $Photo;			//la photo de l'element
	var $Titre;			//le titre de l'element
	var $Descritpion;	//la description de l'element
	var $Langue;		//la langue d'affichage
	var $NomChamp;		//nom du champ a modifier
	var $ClasseModif;	//nom de la classe de l'element a modifier
	var $ID;			//identifiant de l'element
	var $Extension;		//extension de la table utilisée
	/**
	 * @theme : constructeur du visuel
	 *
	 * @param AbstractElement $elem
	 * @return VisuelModifOneTXT
	 */
	function VisuelModifOneLINK($elem){
        $strFormatName = 'pp';
		$this->AbstractVisuel();
		$this->ClasseModif			= get_class($elem);
		if ($this->ClasseModif == 'ElementProduct') {
			$this->Photo = LibUrl::getFrontMainProductPictureUrl($elem->getId(), $strFormatName, $elem->getKeyword());
		}
		
		$this->Titre 		= $elem->getKeyword();
		$this->Descritpion	= $elem->getDescription();
		$this->Langue		= $elem->getLanguage();
		$this->ID			= $elem->getId();
		$this->Lien 		= $elem->getLinkMoreInformationProduct();
		
        // On récupère le chemin de l'image back.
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
	 *
	 * @return string = code html du visuel
	 */
	function PrintVisuel(){
		$index = 0;
		$formAction = '/restricted/SaveIDP_lien.php';
		$formMethode = 'post';
		$idForm = "FormID";
		$html = "
<table cellspacing=\"0\" cellpadding=\"0\" style=\"width:100%;border:0px;\">
	<tr>
		<td style=\"vertical-align:top;\">
			<p style=\"text-align:center;font-face:verdana,arial,sans-serif;color:#FFFFFF;size:10px;\">".Translate(1074,$l)."</p>
			<table style=\"width:326px;border-collapse:collapse;margin:auto;\" bordercolor=\"#111111\" cellpadding=\"3\" cellspacing=\"0\">
				<tr>
					<td style=\"width:42px;background-color:#FFFFFF;\" colspan=\"3\" rowspan=\"3\">
						<img src=\"".$this->chemin_photo."\" style=\"width:42px;height:42px;\" alt=\"\"/>
					</td>
					<td style=\"width:274px;background-color:#FFFFFF;font-family:verdana,arial,sans-serif;font-size:12px;text-align:left;\" colspan=\"3\" rowspan=\"3\">".$this->Titre."</td>
				</tr>
			</table>
      		<p style=\"text-align:center;font-face:verdana,arial,sans-serif;color:#FFFFFF;size:10px;\">".Translate(1073,$l)."</p>
      	</td>
    </tr>
</table>
<br/>
<table style=\"background-color:#FFFFFF;width:100%;height:60px;border:0px;border-collapse: collapse;\" cellspacing=\"0\" cellpadding=\"2\">
	<tr>
		<td style=\"width:7%;\">
			<img src=\"https://".make_url_site($this->Langue,"img")."/images_".Application::getSiteId()."/2ai/flag-".$this->Langue.".gif\" style=\"border:0px;width:22px;height:14px;\" alt=\"\"/>
		</td>
		<td style=\"width:81%;background-color:#F3F3F3;\">
            <input id=\"idp_".$this->ID."_".$this->Langue."\" style=\"color: #0000ff\" size=\"85\" value=\"".$this->Lien."\" name=\"ElementProduct[Modification][".$this->Langue."][".$this->ID."][IDPLien".$this->Langue."]\"/>
            <input type=\"hidden\"   id=\"oold_idp_".$this->ID."_".$this->Langue."\"
                   value=\"".$this->Lien."\"
                   name=\"ElementProduct[Modification][".$this->Langue."][".$this->ID."][oold_IDPLien".$this->Langue."]\"/>
		</td>
		<td style=\"text-align:center;width:14%;vertical-align:middle;\">
			<table style=\"border:0px;\" cellpadding=\"0\" cellspacing=\"0\">
				<tr>
					<td style=\"text-align:center;vertical-align:bottom;\">
						<br/>
						<form action=\"$formAction\" method=\"$formMethode\" id=\"$idForm\">
			  				<input id=\"visu\" name=\"visu\" type=\"hidden\"/>
							<img src=\"https://".make_url_site($this->Langue,"img")."/images_".Application::getSiteId()."/2ai/loupe.gif\"  onclick=\"visualiser(document.getElementById('idp_".$this->ID."_".$this->Langue."').value);\" style=\"cursor:pointer;border:0px;width:25px;height:16px;\" alt=\"\"/>
						</form>
					</td>
				</tr>
			</table>
		</td>
	</tr>
</table>
<div style=\"text-align:center;color:#FFFFFF;width:80%;margin-top:20px;padding:3px;border:1px solid #FFFFFF;margin-left:auto;margin-right:auto;\">" . Translate(1241, $l) . "</div>
 <br/>";
		return $html;
	}
}
?>
