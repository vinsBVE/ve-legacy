<?php
require_once VE_COMMONS_CONFIG_PATH . "enums/FileRightsEnum.class.php";

/**
 * Classe utilitaire pour la gestion des images.
 *
 * @author cedric.barbero
 *
 */
class ImageProcessingManager
{
    /**
     * Conteneur IoC du ImageManager.
     *
     * @var IOCCOntainer
     */
    private $_iocContainer;

    /**
     * Gestionnaire des erreurs.
     *
     * @var ErrorManager
     */
    private $_errorManager;

    /**
     * Gestionnaire des images.
     *
     * @var ImageManager
     */
    private $_imageManager;

    /**
     * Bean de config des images.
     *
     * @var ImageConfigBean
     */
    private $_config;

    /**
     * Fabrique de service pour le traitement et la manipulations des images.
     *
     * @var ImageProcessingServiceFactory
     */
    private $_imageProcessingServiceFactory;

    /**
     * Gestionnaire des fichiers.
     *
     * @var FileManager
     */
    private $_fileManager;

    /**
     * Constructeur du manager.
     */
    public function __construct()
    {
        try {
            // Initialisation du container de l'IoC
            $this->_iocContainer                    = IOCManager::getContainerInstance();
            $this->_imageManager                    = $this->_iocContainer->getComponent('ImageManager');
            $this->_fileManager                     = $this->_iocContainer->getComponent('FileManager');
            $this->_errorManager                    = $this->_iocContainer->getComponent('ErrorManager');
            $this->_config                          = $this->_iocContainer->getComponent('ImageConfigBean');
            $this->_imageProcessingServiceFactory   = $this->_iocContainer->getComponent('ImageProcessingServiceFactory');
        } catch (Exception $e) {
            // Impossible d'initialiser l'IOC ou les différents composants essentiels => envoi de mail()
            require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
            $to      = 'dev-error-prod@virtual-expo.com';
            $subject = "[".Application::getSiteId()."]Erreur d'initialisation de l'IOC";
            $html    = null;
            $text    = "Impossible d'initialiser l'IOC ou les différents composants essentiels dans lib/image/ImageProcessingManager.class.php (Container IOC et ErrorManager) :\n
                Exception reçue : ".$e->getMessage()."\n
                StackTrace : ".$e->getTraceAsString();
            $moreheader = NULL;
            $format     = 'TXT';
            mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
            throw $e;
        }
    }

    /**
     * Renvoi l'identifiant de l'image créée.
     *
     * @param integer $intSiteId           ID du site.
     * @param integer $intElementId        ID de l'element associé à l'image.
     * @param string  $strBusinessTypeName Le nom du BusinessType d'élément associé à l'image ex : product, kwref.
     * @param string  $strSourceFile       Path de l'image uploadé.
     * @param integer $intCompanyId        ID de la société associé à l'element.
     *
     * @return integer ID de l'image créée.
     */
    public function createOriginalElementImage($intSiteId, $intElementId, $strBusinessTypeName, $strSourceFile, $intCompanyId = NULL)
    {
        return $this->_imageManager->createOriginalImage((integer) $intSiteId, (integer) $intElementId, $strBusinessTypeName, $strSourceFile, $intCompanyId);
    }

    /**
     * Créer toutes les déclinaisons d'une image à partir de l'ImageBean de l'image source.
     *
     * @param ImageBean $imageBeanOriginalImage ImageBean de l'image originale.
     *
     * @return void
     */
    public function createAllFormatsFromOriginalElementImage(ImageBean $imageBeanOriginalImage)
    {
        $this->_imageManager->createAllFormatsFromOriginalImage($imageBeanOriginalImage);
    }

    /**
     * Crop une image.
     *
     * @param string    $strBusinessTypeName Le nom du BusinessType d'élément associé à l'image ex : product, kwref.
     * @param ImageBean $imageBeanToCrop     ImageBean de l'image à croper.
     * @param integer   $intWidth            Largeur du crop de l'image souhaitée.
     * @param integer   $intHeight           Hauteur du crop de l'image souhaitée.
     * @param integer   $intOffsetWidth      Définit le coordonné X de la position top left du crop.
     * @param integer   $intOffsetHeight     Définit le coordonné Y de la position top left du crop.
     *
     * @return void
     */
    public function cropImage($strBusinessTypeName, ImageBean $imageBeanToCrop, $intWidth, $intHeight, $intOffsetWidth, $intOffsetHeight)
    {
        $this->_imageManager->cropImage($strBusinessTypeName, $imageBeanToCrop, (integer) $intWidth, (integer) $intHeight, (integer) $intOffsetWidth, (integer) $intOffsetHeight);
    }

    /**
     * Récupère un ImageBean à partir de l'id d'une image.
     *
     * @param integer $intImageId    L'id de l'image.
     * @param string  $strFormatName Format de l'image (ex : vo).
     * @param integer $intSiteId     ID du site.
     *
     * @return ImageBean Bean de la table Image.
     */
    public function getImageBeanById($intImageId, $strFormatName)
    {
        return $this->_imageManager->getImageBeanById((integer) $intImageId, $strFormatName);
    }

    /**
     * Récupère une Map d'ImageBean à partir de l'id de l'image.
     *
     * @param integer $intImageId L'id de l'image.
     *
     * @return TypedMap.
     */
    public function getImageBeanMapById($intImageId)
    {
        return $this->_imageManager->getImageBeanMapById((integer) $intImageId);
    }

    /**
     * Récupère une liste d'ImageBean à partir du site, elementId, type d'élément, et son format.
     *
     * @param integer $intSiteId       	   ID du site.
     * @param integer $intElementId    	   ID de l'element associé à l'image.
     * @param string  $strBusinessTypeName Le nom du BusinessType d'élément associé à l'image ex : product, kwref.
     * @param string  $strFormatName   	   Format de l'image (ex : vo).
     * @param integer $intOrder        	   L'ordre de l'image.
     *
     * @return TypedArrayList.
     */
    public function getImageBeanListByElementId($intSiteId, $intElementId, $strBusinessTypeName, $strFormatName = NULL, $intOrder = NULL)
    {
        return $this->_imageManager->getImageBeanListByElementId((integer) $intSiteId, (integer) $intElementId, $strBusinessTypeName, $strFormatName, $intOrder);
    }

    /**
     * Récupère l'ImageBean de l'image principale à partir du site, elementId, type d'élément, et son format.
     *
     * @param SiteBean $siteBean            Site courant.
     * @param integer  $intElementId        ID de l'element associé à l'image.
     * @param string   $strBusinessTypeName Le nom du BusinessType d'élément associé à l'image ex : product, kwref.
     * @param string   $strFormatName       Format de l'image (ex : vo).
     *
     * @return ImageBean Bean de la table Image.
     */
    public function getMainImageBeanByElementId(SiteBean $siteBean, $intElementId, $strBusinessTypeName, $strFormatName)
    {
        return $this->_imageManager->getMainImageBeanByElementId($siteBean, (integer) $intElementId, $strBusinessTypeName, $strFormatName);
    }

    /**
     * Récupère une map d'ImageBean de l'image principale à partir du site, elementId, type d'élément.
     *
     * @param integer $intSiteId       	   ID du site.
     * @param integer $intElementId    	   ID de l'element associé à l'image.
     * @param string  $strBusinessTypeName Le nom du BusinessType d'élément associé à l'image ex : product, kwref.
     *
     * @return TypedMap.
     */
    public function getMainImageBeanMapByElementId($intSiteId, $intElementId, $strBusinessTypeName)
    {
        return $this->_imageManager->getMainImageBeanMapByElementId((integer) $intSiteId, (integer) $intElementId, $strBusinessTypeName);
    }

    /**
     * Supprime une image à partir de son ID.
     *
     * @param integer $intImageId ID de l'image à supprimer.
     *
     * @return void.
     */
    public function deleteImageById($intImageId, $boolKeepOriginalFormat = FALSE)
    {
        $this->_imageManager->deleteImageById((integer) $intImageId, $boolKeepOriginalFormat);
    }

    /**
     * Supprime des images à partir du site, elementId, et du type d'élément.
     *
     * @param integer $intSiteId       	   ID du site.
     * @param integer $intElementId    	   ID de l'element associé à l'image.
     * @param string  $strBusinessTypeName Le nom du BusinessType d'élément associé à l'image ex : product, kwref.
     *
     * @return void.
     */
    public function deleteImagesByElementId($intSiteId, $intElementId, $strBusinessTypeName)
    {
        $this->_imageManager->deleteImagesByElementId((integer) $intSiteId, (integer) $intElementId, $strBusinessTypeName);
    }

    /**
     * Retourne le nombre d'images actives pour un element.
     *
     * @param string  $strSiteName         Nom du site ex: ae, me.
     * @param integer $intElementId        ID du de l'élement.
     * @param string  $strBusinessTypeName Le nom du BusinessType d'élément associé à l'image ex : product, kwref.
     *
     * @return integer Le nombre d'images.
     *
     * @throws InformationSystemException Si un des paramêtres requis est vide.
     */
    public function countActiveImages($strSiteName, $intElementId, $strBusinessTypeName)
    {
        return $this->_imageManager->countActiveImages($strSiteName, $intElementId, $strBusinessTypeName);
    }

    /**
     * Ordonne les images à partir d'une map.
     *
     * @param Map $imageMap Map d'images à ordonner : order => id Image.
     *
     * @return void
     */
    public function sortImageMap(Map $imageMap)
    {
        return $this->_imageManager->sortImageMap($imageMap);
    }

    /**
     * Retourne le BusinessType d'une image en fonction de son type métier.
     *
     * @param string $strImageFunctionnalType Le type métier de l'image ex : logo, photo.
     *
     * @return string
     */
    public function getBusinessTypeByImageFunctionnalType($strImageFunctionnalType)
    {
        return $this->_config->getBusinessTypeByImageFunctionnalType($strImageFunctionnalType);
    }

    /**
     * Retourne le nom du format de l'image originile définit dans la config.
     *
     * @return string
     */
    public function getOriginalImageFormat()
    {
       return $this->_config->getOriginalImageFormat();
    }

    /**
     * Retourne la liste des formats de conversion autorisés des images.
     *
     * @param string $strBusinessTypeName Le nom du BusinessType d'image ex : 'product', 'kwref'.
     *
     * @return array
     */
    public function getAllowedImageFormatList($strBusinessTypeName)
    {
        return $this->_config->getAllowedImageFormatList($strBusinessTypeName);
    }

    /**
     * Retourne les formats de conversion autorisés des images.
     *
     * @param string $strBusinessTypeName Le nom du BusinessType d'image ex : 'product', 'kwref'.
     *
     * @return array
     */
    public function getAllowedImageFormat($strBusinessTypeName)
    {
        return $this->_config->getAllowedImageFormat($strBusinessTypeName);
    }

    /**
     * Indique si l'image possède un taille correcte.
     *
     * @param ImageBean $imageBean Bean de la table Image.
     *
     * @retrun boolean TRUE  => Si la taille est correcte.
     *                 FALSE => Si la taille est inférieure.
     */
    public function hasCorrectSize(ImageBean $imageBean) {
        return ($imageBean->getWidth() >= ApplicationConst::IMAGE_MIN_SIZE || $imageBean->getHeight() >= ApplicationConst::IMAGE_MIN_SIZE);
    }

    /**
     * Verifie si l'image possede le bon ratio pour etre une image principale.
     *
     * @param ImageBean $mainPicture
     * @return boolean
     */
    public function hasCorrectRatio(ImageBean $mainPicture)
    {
        try {
            $width = $mainPicture->getWidth();
            $height = $mainPicture->getHeight();
            if ($width >= $height) {
                if ((($width / $height) > 1.3) || (($width / $height) < 0.8))
                {
                    return FALSE;
                }
            } else {
                if ((($height / $width ) > 1.3) || (($height / $width) < 0.8)) {
                    return FALSE;
                }
            }
            return TRUE;
        } catch (Exception $e) {
            Application::getLogManagerInstance()->logStackTrace('product', $e);
            return FALSE;
        }
    }

    /**
     * Vérifie s'il y a des doublons d'ordre dans les images principales d'un produit.
     *
     * @param SiteBean $siteBean       Site courant.
     * @param integer  $elementId      ID de l'élément associé aux images (produits...).
     * @param integer  $businessTypeId L'ID du type d'image (produit...).
     *
     * @return boolean
     */
    public function hasDuplicateMainImage(SiteBean $siteBean, $elementId, $businessTypeId)
    {
        ParametersValidator::assertInteger($businessTypeId, "Le paramètre [businessTypeId] doit être un entier");
        ParametersValidator::assertInteger($elementId, "Le Paramètre [elementId] doit être un entier.");

        return $this->_imageManager->hasDuplicateMainImage($siteBean, $elementId, $businessTypeId);
    }

    /**
     * Ecrit le contenu d'une Url sur disque.
     *
     * @param string $strImageLink Url du fichier.
     *
     * @throws Exception Si impossible de récupérer le contenu de l'url.
     *
     * @return string Le path du fichier créé.
     */
    public function uploadUrlFile($strImageLink)
    {
        // On récupère l'extension du fichier.
        $arrSplit = preg_split("/\./",$strImageLink);
        $nbSplit = count($arrSplit);
        $strExtension = $arrSplit[$nbSplit-1];

        $strTmpFilePath = '/tmp/' . uniqid(time()) . '.' . $strExtension;

        // On écrit le fichier sur disque.
        $fp = file($strImageLink);

		if(FALSE === $fp){
			throw new Exception();
		}

		$tmpFile = fopen($strTmpFilePath, "wb");
    	for($i=0; $i<count($fp); $i++) {
			fwrite($tmpFile, $fp[$i]);
		}

		fclose($tmpFile);
        $this->_fileManager->chmod($strTmpFilePath, FileRightsEnum::FILE_MODE);
        $this->_fileManager->chown($strTmpFilePath, FileRightsEnum::USER_NAME);
        $this->_fileManager->chgrp($strTmpFilePath, FileRightsEnum::USER_GROUP);

		return array($strTmpFilePath, $strExtension);
    }

    /**
     * Vérifie le poids de l'image, la taille, l'extention.
     *
     * @param string $strImagePath Path de l'image sur disque.
     * @param string $strExtention Extension de l'image.
     * @param string $droit        Droit.
     *
     * @return string Si la vérification est incorrecte.
     */
    public function checkUploadedImage($strImagePath, $strExtention, $strDroit)
    {
        $uploadedImageMaxSize = 0;

        // Vérification de la présence de l'image sur disque.
        if (FALSE === is_file($strImagePath)) {
            return Translate(1534, Application::getLanguage());
        }

        // Vérification du poids du fichier.
        if (0 === filesize($strImagePath)) {
            return Translate(447, Application::getLanguage());
        }

        // Vérification de la taille de l'image.
        list($width, $height, $type, $attr) = getimagesize($strImagePath);

    	// On récupère la plus grande taille entre la largeur et la hauteur.
    	if ($width && $height) {
    		$uploadedImageMaxSize = max($width, $height);
    	}

    	// Si on est sur l'interface CLIENT.
    	if ('client' == mb_strtolower($strDroit, PROJECT_CHARSET)) {
    	    $imageMinSize = ApplicationConst::IMAGE_MIN_SIZE_FOR_CLIENT;
    	}
    	else {
    	    $imageMinSize = ApplicationConst::IMAGE_MIN_SIZE_FOR_INTERNAL;
    	}

    	// On vérifie si l'image est trop petite ou non.
    	if ($uploadedImageMaxSize < $imageMinSize) {
    	    return str_replace('%%taillemini%%',$imageMinSize,Translate(692, Application::getLanguage()));
        }

        // On vérifie l'extension.
        if (FALSE === in_array($strExtention, ApplicationConst::$imgFileExt)) {
            return Translate(1546, Application::getLanguage());
        }
    }

    /**
     * Retourne le décorateur pour le traitement des images.
     *
     * @param string $strSourceImage L'image source à traiter.
     *
     * @return ImageProcessingService
     */
    public function getImageProcessingService($strSourceImage){
        return $this->_imageProcessingServiceFactory->getImageProcessingService($strSourceImage);
    }
}
?>
