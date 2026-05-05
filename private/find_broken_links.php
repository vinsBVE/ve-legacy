<?php
/**
 * Interface de détection des liens cassés.
 */
require_once('/home/dirind/www/' . $SITE_NAME . '/private/find_broken_links.inc.php');

/********************************************************/
/*** Calcul des données pour chacune des sections    ****/
/*** pour affichage par la classe BrokenLinksSection ****/
/********************************************************/

/* Données pour les images des sociétés */
$socImageTitle = 'Images des sociétés en ligne';
$socImageFields[] = 'ID';
$socImageFields[] = 'Nom';
$socImageFields[] = 'logo-pp';
$socImageFields[] = 'logo-p';
$socImageFields[] = 'logo-g';
$socImageFields[] = '&nbsp;';

$socImageQuery = "
SELECT
    Societe.ID,Societe.Nom,
    ImageSocBrokenLinks.pp,
    ImageSocBrokenLinks.p,
    ImageSocBrokenLinks.g,
    ImageSocBrokenLinks.vo,
    ImageSocBrokenLinks.MAJ
FROM
    ImageSocBrokenLinks
    INNER JOIN
    Societe
        ON Societe.ID = ImageSocBrokenLinks.ID
WHERE
    Societe.StatutCom > 0
ORDER BY
    Societe.ID ASC";
$socImageResult = mysql_load_balanced_query($socImageQuery);

$socImageData = array();
while ($rowResult = mysql_fetch_object($socImageResult)) {

    $rowData = array();
    $cellData = array();

    $cellData[] = array('content' => $rowResult->ID);
    $cellData[] = array('content' => $rowResult->Nom);

    foreach (array('pp', 'p', 'g') as $imgSize) {
        if ($rowResult->$imgSize) {
            $cellData[] = array('class' => 'red bold', 'content' => 'Non');
        }
        else {
            $cellData[] = array('content' => '-');
        }
    }

    $repairLink = '&nbsp;';
    if (!$rowResult->vo) {
        $repairLink = '<a href="/restricted/FicheSociete_RestaureLogo.php?id=' . $rowResult->ID . '" target="_blank">Restaurer</a>';
    }
    else {
      $repairLink = 'Réparation impossible, vo manquante';
    }
    $cellData[] = array('content' => $repairLink);

    $rowData['cells'] = $cellData;
    $socImageData[] = $rowData;
}
mysql_free_result($socImageResult);
/* FIN: Données pour les images des sociétés */


/* Données pour les images de partenaires */
$partnerImageTitle = 'Images des partenaires en ligne';
$partnerImageFields[] = 'ID';
$partnerImageFields[] = 'Nom';
$partnerImageFields[] = 'logo-pp';
$partnerImageFields[] = 'logo-p';
$partnerImageFields[] = '&nbsp;';

$partnerImageQuery = "
SELECT
    ImagePartBrokenLinks.ID,
    ImagePartBrokenLinks.pp,
    ImagePartBrokenLinks.p,
    ImagePartBrokenLinks.MAJ,
    ImagePartBrokenLinks.vo
FROM
    ImagePartBrokenLinks";
$partnerImageResult = mysql_load_balanced_query($partnerImageQuery);

$partnerImageData = array();
while ($rowResult = mysql_fetch_object($partnerImageResult)) {
    $rowData = array();
    $cellData = array();

    $cellData[] = array('content' => '<a href="/restricted/modifier_part_form.php?idpart=' . $rowResult->ID . '&todo=voir_com" target="_blank">' . $rowResult->ID . '</a>');

    foreach (array('pp', 'p') as $imgSize) {
        if ($rowResult->$imgSize) {
            $cellData[] = array('class' => 'red bold', 'content' => 'Non');
        }
        else {
            $cellData[] = array('content' => '-');
        }
    }

    $repairLink = '&nbsp;';
    if (!$rowResult->vo) {
        $extensions = Array('jpg', 'png', 'gif', 'bmp');
        $sourceFileName = "";
        foreach($extensions as $ext) {
          $sourceFileName = '';
          $tmpSourceFilename = "/home/dirind/www/www/images_" . Application::getSiteId() . "/parution/parution-vo/W" . $rowResult->ID . "." . $ext;
          if(file_exists()) {
            $sourceFileName = "/home/dirind/www/www/images_" . Application::getSiteId() . "/parution/parution-vo/W" . $rowResult->ID . "." . $ext;
            break;
          }
        }
        if(!empty($sourceFileName)) {
          $repairLink = '<a href="/restricted/FicheSociete_ChangeImage.php?url_img='. $sourceFileName .'&droit=on&prod=W' . $rowResult->ID . '&id=' . $rowResult->ID . '&type_image=part&restaure=1" target="_blank">Restaurer</a>';
        }
    }
    else {
      $repairLink = 'Réparation impossible, vo manquante';
    }
    $cellData[] = array('content' => $repairLink);

    $rowData['cells'] = $cellData;
    $partnerImageData[] = $rowData;
}
mysql_free_result($partnerImageResult);
/* FIN: Données pour les images de partenaires */

/* Données pour les urls des salons */
$salonUrlTitle = 'URLs des Salons ';
$salonUrlFields[] = 'ID';
$salonUrlFields[] = 'NB LienWeb';
$salonUrlFields[] = 'NB LienInscription';
$salonUrlFields[] = 'Langue';
$salonUrlFields[] = 'S';
$salonUrlFields[] = 'M';

$salonUrlFormName = 'salon_detail';
$salonUrlFormControlButtons = array(
'Vider les liens des lignes selectionnées' => "javascript:vider_tout_salon('ligne_salon',document.salon_detail)",
);
$salonUrlFormControlLinks = array(
'Cocher' => "check_all('ligne_salon',1,document.salon_detail)",
'Décocher' => "check_all('ligne_salon',0,document.salon_detail)",
);
// CREATION DE LA REQUÊTE
// Construction de la requête.
$salonUrlQuery = "
SELECT
    L.ID,
	S.langue,
    S2.ID as IDSalon,
    L.MAJ,
	S.lienWeb,
	L.LienWebNB,
	L.LienWebReason,
  	L.LienInscriptionNB,
  	L.LienInscriptionReason
FROM LienSalonBrokenLinks L
INNER JOIN `Salon_Trad` S ON S.`idSalon_Trad` = L.ID
INNER JOIN Salon S2 ON S2.ID=S.idSalon
WHERE
	L.LienWebNB >='".MAX_FAIL."' OR L.LienInscriptionNB >='".MAX_FAIL."'
ORDER BY
    L.ID ASC";
//die($salonUrlQuery);
$salonUrlResult = mysql_load_balanced_query($salonUrlQuery);
$salonUrlData = array();
while ($rowResult = mysql_fetch_object($salonUrlResult)) {
    $rowData = array();
    $cellData = array();
    $rowId = 'salonLink'.$rowResult->ID;
    $rowData['id'] = $rowId;
    // Liste des url non blacklistée en erreur
    $errorUrls = array();
    $cellData[] = array('class' => 'bgWhite', 'content' => '<img src="/images_'.$SITE_ID.'/salon/salon-pp/W'.$rowResult->IDSalon.'.gif" /><br/>'.$rowResult->IDSalon);
    $errorOnLang = array();
	foreach (array('Web', 'Inscription') as $linkNum) {
		$currentLinkFieldName = 'lien'.$linkNum;
		$currentLinkNBFieldName = 'Lien'.$linkNum.'NB';
		$currentLinkReasonFieldName = 'Lien'.$linkNum.'Reason';
		if ($rowResult->$currentLinkNBFieldName >= MAX_FAIL) {
			$errorOnLang[] = $linkNum;
		}
		$tmp = parse_url($rowResult->$currentLinkFieldName);
		if (!$tmp["scheme"]) {
			$rowResult->$currentLinkFieldName = "http://" . $rowResult->$currentLinkFieldName;
		}
		$linkCell = array('content' => '-');
		// Est-ce qu'il y a bien une erreur sur le lien
		if ($rowResult->$currentLinkNBFieldName) {
			// Est-ce que le lien a été vidé depuis la dernière vérif.
			if (!in_array($rowResult->$currentLinkFieldName, array('', 'http://'))) {
				// Est-ce que l'url n'est pas blacklistée ?
				$verifyBlackListQuery = 'SELECT count(*) AS nb FROM BrokenLinksBlackList WHERE url = "' . $rowResult->$currentLinkFieldName . '"';
				$verifyBlackListResult = mysql_load_balanced_query($verifyBlackListQuery);
				$urlOccurence = mysql_fetch_object($verifyBlackListResult);
				if ($urlOccurence->nb == 0) {
					$errorUrls[] = rawurlencode($rowResult->$currentLinkFieldName);
					$linkCell['class'] = 'errorLink';
					$linkCell['content'] = '<a target="_blank" href="' . $rowResult->$currentLinkFieldName . '" title="' . $rowResult->$currentLinkReasonFieldName . '">' . $rowResult->$currentLinkNBFieldName . '</a>';
				}
			}
		}
		$cellData[] = $linkCell;
	}
	$cellData[] = array('content' => $rowResult->langue);
    // Si on a au moins une url non blacklistée en erreur, on continue le traitement
    // et on ajoute la ligne au tableau de résultat.
    if (!empty($errorUrls)) {
        $checkboxCellContent = '
        <input type="checkbox" name="ligne_salon" value="'.$rowResult->ID.'" checked="checked">
        <input type="hidden" name="ref_id" value="'.$rowResult->ID.'">
        <input type="hidden" name="lang_part" value="'.join(",",$errorOnLang).'">';
        $cellData[] = array('content' => $checkboxCellContent);
        $modifyButton = '
        <input type="button" name="modifier_lien" value="Modifier" onclick="modif_lien_salon(\''.$rowResult->IDSalon.'\',\'voir_com\')">';
        $blackListButton = '
        <button onclick="addToUrlBlackList(\''.$rowId.'\',\''.implode(',',$errorUrls).'\');" type="button">Ignorer</button>
        <div class="ajaxProgress" id="progress_'.$rowId.'"></div>';
        $cellData[] = array('content' => $modifyButton.'<br/>'.$blackListButton);
        $rowData['cells'] = $cellData;
        $salonUrlData[] = $rowData;
    }
}
mysql_free_result($salonUrlResult);
/* FIN: Données pour les urls des salons */


/* Données pour les images de salons */
$salonImageTitle = 'Images des Salons en ligne';
$salonImageFields[] = 'ID';
$salonImageFields[] = 'salon-pp';
$salonImageFields[] = 'salon-p';
$salonImageFields[] = 'salon-g';
$salonImageFields[] = 'salon-vo';
$salonImageQuery = "
SELECT IDSalon,pp,p,g,vo
FROM ImageSalonBrokenLinks";
$salonImageResult = mysql_load_balanced_query($salonImageQuery);
$salonImageData = array();
while ($rowResult = mysql_fetch_object($salonImageResult)) {
    $rowData = array();
    $cellData = array();
    $cellData[] = array('content' => '<a href="/private/salon/adminSalon.php?com=editSalon&salon='.$rowResult->IDSalon.'" target="_blank">' . $rowResult->IDSalon . '</a>');
    foreach (array('pp', 'p', 'g', 'vo') as $imgSize) {
        if ($rowResult->$imgSize) {
            $cellData[] = array('class' => 'red bold', 'content' => 'Non');
        }
        else {
            $cellData[] = array('content' => '-');
        }
    }
    $rowData['cells'] = $cellData;
    $salonImageData[] = $rowData;
}
mysql_free_result($salonImageResult);
/* FIN: Données pour les images de partenaires */


/******************************************************************/
/****                  Fin calcul des données                  ****/
/******************************************************************/




/******************************************************************/
/****                  Affichage de la page                    ****/
/******************************************************************/

// Entête de la page et menu de nav
echo getInterfaceHead('ilu');
echo getIluNavMenu();

// Affichage des sections

// Images des sociétés
echo '<a name="soc_img">&nbsp;</a>';
$socImageSection = new BrokenLinksSection($socImageTitle, $socImageFields, $socImageData);
echo $socImageSection->render();

// Images des partenaires
echo '<a name="part_img">&nbsp;</a>';
$partnerImageSection = new BrokenLinksSection($partnerImageTitle, $partnerImageFields, $partnerImageData);
echo $partnerImageSection->render();

// Images des salons
echo '<a name="salon_img">&nbsp;</a>';
$salonImageSection = new BrokenLinksSection($salonImageTitle, $salonImageFields, $salonImageData);
echo $salonImageSection->render();

// urls des liens pour les salons (LienSalon)
echo '<a name="salon_url">&nbsp;</a>';
$salonUrlSection = new BrokenLinksSection($salonUrlTitle, $salonUrlFields, $salonUrlData);
$salonUrlSection->setGlobalFormName($salonUrlFormName);
$salonUrlSection->setGlobalActionButtons($salonUrlFormControlButtons);
$salonUrlSection->setGlobalActionLinks($salonUrlFormControlLinks);
echo $salonUrlSection->render();

// Cloture de la page html
echo getInterfaceFoot();

?>
