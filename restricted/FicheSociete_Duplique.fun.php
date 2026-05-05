<?php
include_once Application::getPathBeginning() . '/scripts/load_balancer.php';
include_once Application::getPathBeginning() . '/restricted/FicheSociete_Utils.func.php';
include_once Application::getPathBeginning() . '/restricted/traitementVideo.class.php';
include_once Application::getPathBeginning() . '/restricted/lib/PHPExec.class.php';
require_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassCompany.class.php';
require_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassProduct.class.php';
require_once VE_COMMONS_CONFIG_PATH . "enums/FileRightsEnum.class.php";

/**log des requetes sql
* @param : $req = la requete
* @param : $res : le reulstat de la requete
*/
function _logsql($req,$res){
	global $file_sql;
	$erreur = mysql_error();
	$erreurno = mysql_errno();
	$text = date("Y-m-d_H:i:s") . " : $req ;\n  --> '$res' $erreur : $erreurno\n";
	fwrite($file_sql,$text);
	if($erreur){
        require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
        $to         = _SUPPORT_ . make_fin_url();
        $subject    = 'Pb Duplication';
        $html       = null;
        $moreheader = null;
        $format     = 'TXT';
        mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
	}
}

/**Duplication d'un pdf vers une fiche
*
* @param $numpdf = id du pdf modéle
* @param $s_dest = id de la societe a qui ajouter le pdf
* @param $new_idregroup = idregroup du pdf dans la societe_dest
* @param $new_ordre	= ordre du pdf dans la societe_dest
* @param $new_id = id du pdf dupliqué (=0 si ce pdf n'a pas deja été dupliqué,
*
* copie le produit ainsi que les idp associés et les images
* on prend les infos de Produit et on les mets dans Produit
*
* @return l'id du nouveau pdf
*/
function duplique_pdf($numpdf,$s_dest,$new_idregroup,$new_ordre,$new_id=0){
	global $SITE_ID,$SITE_NAME;
	$table_pdf = "PDF";
	$date = date ("Y_m_j");
	$sql_recup_pdf = "SELECT * FROM ".$table_pdf." WHERE ID='".$numpdf."'";
	$res_recup_pdf = mysql_load_balanced_query($sql_recup_pdf);
	while($rows_recup_pdf = mysql_fetch_array($res_recup_pdf)){
		//copie les infos de ce produit en modifiant l'id photo, et la reference societe
		$name 			= $rows_recup_pdf["Name"];
		$idsociete 		= $rows_recup_pdf["IDSociete"];
		$PDFStatus      = $rows_recup_pdf['PDFStatus'];
		$langue 		= $rows_recup_pdf["Langue"];
		$title 			= $rows_recup_pdf["Title"];
		$moddate 		= $rows_recup_pdf["ModDate"];
		$pages 			= $rows_recup_pdf["Pages"];
		$pagesize 		= $rows_recup_pdf["PageSize"];
		$filesize 		= $rows_recup_pdf["FileSize"];
		$version 		= $rows_recup_pdf["Version"];
		$pageun 		= $rows_recup_pdf["PageUn"];
		$pagecouv 		= $rows_recup_pdf["PageCouv"];
		$idregroup 		= $rows_recup_pdf["IDRegroup"];
		$ordre 			= $rows_recup_pdf["Ordre"];
		$recolgstatut 	= $rows_recup_pdf["RecoLgStatut"];
		$recolglog 		= $rows_recup_pdf["RecoLgLog"];
		$maj 			= $rows_recup_pdf["MAJ"];
		$datecreation 	= $rows_recup_pdf["DateCreation"];
		$dateverif 		= $rows_recup_pdf["DateVerif"];
		$dateupload 	= $rows_recup_pdf["DateUploadPDF"];

		$sql_insert_pdf = "REPLACE INTO PDF SET ID = '".$new_id."', Name = '".addslashes(stripslashes($name))."', IDSociete = '".$s_dest."', PDFStatus = '".$PDFStatus."', Langue = '".$langue."', Title = '".addslashes(stripslashes($title))."', ModDate = '".$moddate."', Pages = '".$pages."', PageSize = '".$pagesize."', FileSize = '".$filesize."', Version = '".$version."', PageUn = '".$pageun."'";
		$sql_insert_pdf .= ", PageCouv = '".$pagecouv."', IDRegroup = '".$new_idregroup."', Ordre = '".$new_ordre."', RecoLgStatut = '".addslashes(stripslashes($recolgstatut))."', RecoLgLog = '".addslashes(stripslashes($recolglog))."', MAJ = '".$maj."', DateCreation = '".$datecreation."', DateVerif = '".$dateverif."', DateUploadPDF = '".$dateupload."'";

		$res_insert_pdf = mysql_load_balanced_query($sql_insert_pdf);
		_logsql($sql_insert_pdf,$res_insert_pdf);
		if($res_insert_pdf){
			$last_id = 0;
			$res_last_id = mysql_load_balanced_query("SELECT max( ID ) AS lastid FROM PDF WHERE Name = '".$name."' AND IDSociete = '".$s_dest."' AND Title = '".$title."'");
			list($last_id) = mysql_fetch_array($res_last_id);

			if ($new_id == 0) $id_pdf = $last_id;
			else $id_pdf = $new_id;

			//copie des détails de pdf
		    $sql_recup_pdfdetails = "SELECT * FROM PDFDetails  WHERE IDPDF='".$numpdf."'";
        	$res_recup_pdfdetails = mysql_load_balanced_query($sql_recup_pdfdetails);
        	while($rows_recup_pdfdetails = mysql_fetch_array($res_recup_pdfdetails)){
        		$Page 		= $rows_recup_pdfdetails["Page"];
        		$Search 	= $rows_recup_pdfdetails["Search"];
        		$Indexation = $rows_recup_pdfdetails["Indexation"];
        		$sql_insert_pdfdetails = "REPLACE INTO PDFDetails  SET IDPDF = '".$id_pdf."', Page = '".addslashes(stripslashes($Page))."', Search = '".addslashes(stripslashes($Search))."', Indexation = '".addslashes(stripslashes($Indexation))."'";
        	    $res_insert_pdfdetails = mysql_load_balanced_query($sql_insert_pdfdetails);
		    }

			if($last_id > 0){
				$sql_insert_pdfid = "REPLACE INTO IDPDF SET IDPDF = '".$last_id."', DuplicateFrom = '".$idsociete."_".$idregroup."_".$numpdf."'";
				$res_insert_pdfid = mysql_load_balanced_query($sql_insert_pdfid);
				$dir_vo_pdf = "/home/dirind/www/".$SITE_NAME."/pdf/vo_".$SITE_ID."/";
				$dir_pdf = "/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/";
				if( !is_dir($dir_vo_pdf.$s_dest) ){
                    mkdir($dir_vo_pdf.$s_dest, FileRightsEnum::FOLDER_MODE);
                    chmod($dir_vo_pdf.$s_dest, FileRightsEnum::FOLDER_MODE);
                    chown($dir_vo_pdf, FileRightsEnum::USER_NAME);
                    chgrp($dir_vo_pdf, FileRightsEnum::USER_GROUP);
				}
				if(file_exists($dir_vo_pdf.$idsociete."/".$numpdf.".pdf")){
					$cmd_cp_vo = "cp ".$dir_vo_pdf.$idsociete."/".$numpdf.".pdf ".$dir_vo_pdf.$s_dest."/".$last_id.".pdf";
					if(PHPExec::isValidAbsolutePath($dir_vo_pdf) && PHPExec::isValidID($last_id)){
						PHPExec::run($cmd_cp_vo);
					}
					else{
						PHPExec::notifyValidationError();
					}
				}
				if( !is_dir($dir_pdf.$s_dest) ){
                    mkdir($dir_pdf.$s_dest, FileRightsEnum::FOLDER_MODE);
                    chmod($dir_pdf.$s_dest, FileRightsEnum::FOLDER_MODE);
                    chown($dir_pdf, FileRightsEnum::USER_NAME);
                    chgrp($dir_pdf, FileRightsEnum::USER_GROUP);
				}
				$output=array();$err="";
				if(PHPExec::isValidAbsolutePath($dir_pdf)){
					PHPExec::run("ls ".$dir_pdf.$idsociete."/".$numpdf."_*",$output,$err);
				}
				else{
					PHPExec::notifyValidationError();
				}
				foreach($output as $fich){
					$tab=explode("_",$fich);
					$pos = mb_strrpos($fich, "_", 0, PROJECT_CHARSET);
					$fin = mb_substr($fich, mb_strrpos($fich, "_", 0, PROJECT_CHARSET), mb_strlen($fich, PROJECT_CHARSET), PROJECT_CHARSET);
					$cmd_cp_pdf = "cp ".$fich." ".$dir_pdf.$s_dest."/".$last_id.$fin;
					if(PHPExec::isValidAbsolutePath($dir_pdf) && PHPExec::isValidID($last_id)){
						PHPExec::run($cmd_cp_pdf);
					}
					else{
						PHPExec::notifyValidationError();
					}
				}
			}
		}
	}
	return $last_id;
}

/**
 * Duplication d'un produit vers une fiche
 * copie le produit ainsi que les idp associés et les images
 * on prend les infos de Produit et on les mets dans Produit
 * @param $numprod = id du produit modéle
 * @param $s_dest = id de la societe a qui ajouter le produit
 * @return l'id du nouveau produit
 */
function duplique_produit($intSourceProductId, $intSourceCompanyId, BClassCompany $objTargetCompany, $boolDuplicateVideo){
	global $SITE_ID,$SITE_NAME, $waitSearch;
	// Message info.
	echo $waitSearch->sortir('Duplication du produit : ' . $intSourceProductId);

	// On récupère les informations du produit source.
	$strQuerySelectInfosOfSourceProduct = 'SELECT
										       *
										   FROM
										       Produit
										   WHERE
										       ID = %d';

	$strQuerySelectInfosOfSourceProduct = sprintf($strQuerySelectInfosOfSourceProduct, $intSourceProductId);
    $resQuerySelectInfosOfSourceProduct = mysql_load_balanced_query($strQuerySelectInfosOfSourceProduct);

	if (TRUE === empty($resQuerySelectInfosOfSourceProduct)) {
	    throw new Exception(
	                        sprintf('Erreur SQL lors de la recupération des données pour le produit ID %1$d : %1$s',
	                                $intSourceProductId,
	                                $strQuerySelectInfosOfSourceProduct)
	                       );
	}

	$rowInfosOfSourceProduct = mysql_fetch_assoc($resQuerySelectInfosOfSourceProduct);

	if (TRUE === empty($rowInfosOfSourceProduct)) {
	    throw new Exception(
	                        sprintf('Aucune donnée trouvée pour le produit ID %1$d : %1$s',
	                                $intSourceProductId,
	                                $strQuerySelectInfosOfSourceProduct)
	                       );
	}

	// On créé le produit cible dans la BDD et l'on récupère son ID.
	$objTargetProduct = new BClassProduct(array());
	$objTargetProduct->newProduct($objTargetCompany, '', 0, 0, $rowInfosOfSourceProduct['RefKW']);
	$intTargetProductId = $objTargetProduct->getProductID();
	$objTargetProduct = new BClassProduct($intTargetProductId);

    // On duplique les informations du produit source vers le produit cible.
    $strQueryDuplicateSourceProductToTargetProduct = 'UPDATE
    												      Produit
    												  SET
    												      Ordre =\'%s\',
    												      MAJ = \'%s\',
    												      Marque = \'%s\',
    												      VisibleEnLigne = \'%s\',
    												      Longueur = \'%s\',
    												      DateCrea = \'%s\',
    												      DateMAJ = \'%s\',
    												      IDPLienFr = \'%s\',
    												      IDPLienEn = \'%s\',
    												      IDPLienDe = \'%s\',
    												      IDPLienEs = \'%s\',
    												      IDPLienIt = \'%s\',
    												      IDPTexteFr = \'%s\',
    												      IDPTexteEn = \'%s\',
    												      IDPTexteDe = \'%s\',
    												      IDPTexteEs = \'%s\',
    												      IDPTexteIt = \'%s\'
                                                      WHERE
                                                          ID = %d';


    $strQueryDuplicateSourceProductToTargetProduct = sprintf($strQueryDuplicateSourceProductToTargetProduct,
                                                             $rowInfosOfSourceProduct['Ordre'],
                                                             $rowInfosOfSourceProduct['MAJ'],
                                                             addslashes($rowInfosOfSourceProduct['Marque']),
                                                             $rowInfosOfSourceProduct['VisibleEnLigne'],
                                                             $rowInfosOfSourceProduct['Longueur'],
                                                             $rowInfosOfSourceProduct['DateCrea'],
                                                             $rowInfosOfSourceProduct['DateMAJ'],
                                                             addslashes($rowInfosOfSourceProduct['IDPLienFr']),
                                                             addslashes($rowInfosOfSourceProduct['IDPLienEn']),
                                                             addslashes($rowInfosOfSourceProduct['IDPLienDe']),
                                                             addslashes($rowInfosOfSourceProduct['IDPLienEs']),
                                                             addslashes($rowInfosOfSourceProduct['IDPLienIt']),
                                                             addslashes(stripslashes($rowInfosOfSourceProduct['IDPTexteFr'])),
                                                             addslashes(stripslashes($rowInfosOfSourceProduct['IDPTexteEn'])),
                                                             addslashes(stripslashes($rowInfosOfSourceProduct['IDPTexteDe'])),
                                                             addslashes(stripslashes($rowInfosOfSourceProduct['IDPTexteEs'])),
                                                             addslashes(stripslashes($rowInfosOfSourceProduct['IDPTexteIt'])),
                                                             $intTargetProductId);

	$resQueryDuplicateSourceProductToTargetProduct = mysql_load_balanced_query($strQueryDuplicateSourceProductToTargetProduct);

	if (TRUE === empty($resQueryDuplicateSourceProductToTargetProduct)) {
	    throw new Exception(
	                        sprintf('Erreur lors de la duplication du produit ID %1$d dans la BDD : %1$s',
	                                $intSourceProductId,
	                                $strQueryDuplicateSourceProductToTargetProduct)
	                       );
	}

	$intTargetCompanyId = (integer) $objTargetProduct->getCompanyID();

	// On copie les images.
	$imageProcessingManager = Application::getImageProcessingManagerInstance();
	$imageBeanToCopyList = $imageProcessingManager->getImageBeanListByElementId(WebContextManagerImpl::getSiteCommonId(), $intSourceProductId, 'product', 'vo');

	$arrImageIdCreated = array();
	try {
		foreach ($imageBeanToCopyList as $imageBeanToCopy) {
        	// On créé la VO et l'on récupère son ID
            $intOriginalImageIdOfTargetProduct = $imageProcessingManager->createOriginalElementImage(WebContextManagerImpl::getSiteCommonId(), $intTargetProductId, 'product', $imageBeanToCopy->getMediaRepositoryBasePath() . $imageBeanToCopy->getFilePath(), $intTargetCompanyId);
        	// On récupère le Bean de la VO
            $imageBeanOriginalOfTargetProduct = $imageProcessingManager->getImageBeanById($intOriginalImageIdOfTargetProduct, 'vo');
            // On créé tout les formats.
            $imageProcessingManager->createAllFormatsFromOriginalElementImage($imageBeanOriginalOfTargetProduct, $intTargetCompanyId);
            // On récupère l'id de l'image créé.
            $arrImageIdCreated[] = $intOriginalImageIdOfTargetProduct;
    	}
	} catch (Exception $e) {
	    // On supprime toutes les images créé.
        foreach ($arrImageIdCreated as $intImageId) {
            $imageProcessingManager->deleteImageById($intImageId);
	    }
        throw $e;
    }

	// On copie les videos.
	if (TRUE === $boolDuplicateVideo) {
	    $anciennesVideo = traitementVideo::getVideoOfProd($numprod, array('id', 'langue', 'extVO'));
		echo $waitSearch->sortir('copie des videos produits...');
		flush();
		foreach($anciennesVideo as $vid){
			$idNouvelleVideo = traitementVideo::dupliqueVideo($vid['id'], $intTargetProductId);
			//oui $newProductId c'est normal (ie. id du nouv prod)
			$chemin = "/home/dirind/www/www/video_".$SITE_ID."/video-";
			$cmd = array();
			$cmd[] = "cp -a ".$chemin."vo/".$vid['id'].".".$vid['extVO']." ".$chemin."vo/".$idNouvelleVideo.".".$vid['extVO'];
			$cmd[] = "cp -a ".$chemin."flv/".$vid['id'].".flv ".$chemin."flv/".$idNouvelleVideo.".flv";
			foreach($cmd as $commande){
				echo "<!-- commande:".$commande." -->\n";
				passthru($commande, $msg);
				echo "<!-- réponse: ".$msg." -->\n";
			}
		}
	}

	return $intTargetProductId;
}
?>
