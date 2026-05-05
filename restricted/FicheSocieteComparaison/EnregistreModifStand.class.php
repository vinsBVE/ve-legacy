<?php

require_once "/home/dirind/www/" . $SITE_NAME . "/restricted/FicheSocieteComparaison/ComparaisonParam.class.php";
require_once "/home/dirind/www/" . $SITE_NAME . "/restricted/OutilsDeModification.class.php";
require_once "/home/dirind/www/" . $SITE_NAME . "/restricted/FicheSociete_Utils.func.php";
require_once "/home/dirind/www/" . $SITE_NAME . "/scripts/load_balancer.php";
require_once "/home/dirind/www/" . $SITE_NAME . "/scripts/cookies.fun.php";
require_once "/home/dirind/www/" . $SITE_NAME . "/restricted/FicheSocieteComparaison/Societe.class.php";
require_once "/home/dirind/www/" . $SITE_NAME . "/restricted/FicheSocieteComparaison/Produit.class.php";
require_once "/home/dirind/www/" . $SITE_NAME . "/restricted/FicheSocieteComparaison/ModifSocieteStand.class.php";
require_once "/home/dirind/www/" . $SITE_NAME . "/restricted/FicheSocieteComparaison/ModifProduitStand.class.php";
require_once "/home/dirind/www/" . $SITE_NAME . "/private/PoPImage.class.php";
require_once "/home/dirind/www/" . $SITE_NAME . '/private/DiPoPImageNe.class.php';
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/kw.inc.php";
require_once "/home/dirind/www/" . $SITE_NAME . "/restricted/traceComparaison.php";
require_once VE_COMMONS_CONFIG_PATH . 'enums/VeApplicationEnum.class.php';

/**
 * Classe chargée des enregistrements définitifs des modifications apportées à un stand.
 *
 */
class EnregistreModifStand {

    /**
     * Indique si le traitement doit être verbeux
     * çàd si on génére des sorties sur la page pour chaque traitement et requète
     * @var integer
     */
    private $verbose = 0;

    /**
     * Path du fichier de log des reqètes sql ayant echouées
     * @var string
     */
    private $file_sql;
    private $societeFieldList;
    private $productFieldList;
    private $tools;

    /**
     * Tableau de produits avec des doublons d'image principale.
     *
     * @var array
     */
    private $_duplicateMainImage = [];

    /**
     * Constructeur
     * @public
     */
    public function __construct() {

        $og = &ComparaisonParam::objGlobal();
        $this->tools = new OutilsDeModification();
        $dateFichier = date("Ymd");
        $this->file_sql = "/home/dirind/www/logs/" . $og->SITE_ID() . "/www/Permanent/valide_def/FicheSociete_ValideFSCache." . $dateFichier . ".log";
        // Stockage en variable d'instance des colonnes de la table Societe pour éviter la répétition de celle-ci
        $societe = new Societe();
        $this->societeFieldList = $societe->getFieldList();
        // Stockage en variable d'instance des colonnes de la table Produit pour éviter la répétition de celle-ci
        $product = new Produit();
        $this->productFieldList = $product->getFieldList();
    }

    /**
     * Exécute la requete sql passée en param, la log en cas d'erreur et
     * l'affiche sur la page selon la configuration
     * @sa logSql
     * @public
     * @param mixed $sql la requète sql (ou un tableau de req) à éxécuter
     * @return
     */
    function execQuery($sql) {
        if (!empty($sql)) {
            if (is_array($sql))
            // par exemple getSocQuery peut retourner un array
                $res = mysql_onlast_balanced_query($sql);
            else
                $res = mysql_load_balanced_cache_query($sql);
            $this->logSql($sql, $res);
        }
        return $res;
    }

    /**
     * Log les requètes sql ayant provoquées des erreurs,
     * et envoie en mail.
     * @sa file_sql
     * @public
     * @param string $req
     * @param resource $res
     */
    function logSql($req, $res) {
        $filepathArr = explode("/", $this->file_sql);
        unset($filepathArr[count($filepathArr) - 1]);
        $currPath = "";
        foreach ($filepathArr as $fp) {
            $currPath = $currPath . $fp . "/";
            if (!file_exists($currPath)) {
                mkdir($currPath, 0777);
                chmod($currPath, 0777);
            }
        }

        $file = fopen($this->file_sql, "a");
        $res_txt = var_export($res, true);
        if (is_array($req))
            $req = var_export($req, true);
        $erreur = mysql_error();
        $txt = date("Y-m-d_H:i:s") . " : $req \n  --> '$res_txt' $erreur\n";
        $this->out($txt, 1);
        fwrite($file, $txt);
        if ($erreur) {
            require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
            $to = 'dev-error-prod@virtual-expo.com';
            $subject = 'Pb sur Fiche Societe';
            $html = null;
            $text = $txt;
            $moreheader = 'From: SVN DI <' . _SUPPORT_MAIL_ . '>';
            $format = 'From: FicheSociete_ValideFSCache@' . make_fin_url();
            mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
        }
    }

    /**
     * Construit la requète d'update pour une société en fonction des infos fournies en param
     * @public
     * @param object $objSoc
     * @param string $droit si doit==on on met aussi a jour Annonceurs.SiteWeb
     * @return mixed la requète sql à éxécuter ou un tableau de requete a éxécuter
     */
    function getSocQuery($objSoc, $droit = '') {
        $this->out('$objSoc', 3); // affichage que en dev
        $this->out($objSoc, 3);
        $sql = '';
        if (!empty($this->societeFieldList)) {
            $separator = '';
            foreach ($objSoc as $fieldname => $fieldvalue) {
                if (in_array($fieldname, $this->societeFieldList) && 'ID' != $fieldname && NULL !== $fieldvalue) {
                    $sql .= $separator . " $fieldname = '" . trim(addslashes(stripslashes($fieldvalue))) . "' ";
                    $separator = ' ,';
                }
            }
        }
        $og = &ComparaisonParam::objGlobal();
        if (!empty($sql)) {
            // comme il est possible qu'on lance deux requetes de suite sur des bases différentes,
            // on prefix celle là.
            $sql = "UPDATE " . $og->SITE_ID() . ".Societe "
                    . " SET " . $sql
                    . " WHERE ID = '" . $objSoc->ID . "';";
        }
        // on doit synchroniser SiteWeb et Web donc retourner un tableau de req
        if (isset($objSoc->Web) && $objSoc->Web != NULL && mb_strtolower($droit, PROJECT_CHARSET) == 'on') {
            // on va synchroniser ce champ sur DirectindustryDonnes.Annonceur
            $sqlAnnonceurs = "" .
                    "UPDATE " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs SET SiteWeb = '" . $objSoc->Web . "' WHERE RefFiche = '" . $objSoc->ID . "';";
            $sql = array($sqlAnnonceurs, $sql);
            //$this->execQuery($sqlAnnonceurs);
        }
        return $sql;
    }

    /**
     * Construit la requète d'update d'insert ou de delete pour un produit en fonction des infos fournit en param
     * @private
     * @param object $objProd
     * @return string la requète sql à éxécuter
     */
    private function getProdQuery($objProd) {
        $this->out('$objProd', 3); // affichage que en dev
        $this->out($objProd, 3);
        $og = &ComparaisonParam::objGlobal();
        $sql = '';

        // Si le produit n'est pas à effacer
        if (!empty($this->productFieldList) && empty($sql)) {
            $separator = '';
            foreach ($objProd as $fieldname => $fieldvalue) {
                if (in_array($fieldname, $this->productFieldList) && NULL !== $fieldvalue && 'ID' != $fieldname && 'scenarioId' != $fieldname && 'RefSociete' != $fieldname
                        // Si il sagit d'un scenarioId entier différent de Zero on l'enregistre
                        || ('scenarioId' == $fieldname && !empty($fieldvalue))) {

                    $sql .= $separator . " $fieldname = '" . addslashes(stripslashes($fieldvalue)) . "'";
                    $separator = ' ,';
                }
            }

            if (!empty($sql)) {
                $sql = "UPDATE Produit "
                        . " SET " . $sql
                        . " WHERE ID = '" . $objProd->ID . "';";
            }
        }
        return $sql;
    }

    /**
     * Efface toutes les entrées dans les tables ModifSocieteStand
     * @public
     * @param integer $s is de la société
     */
    public function cleanModifStand($s) {
        $objMSoc = new ModifSocieteStand();
        $objMSoc->deleteBy('ID', $s);
    }

    /**
     * Copie les logo modifiées à la place des logo en ligne.
     * @public
     * @param integer $idSoc id de la societe dont on doit copier les logo
     * @return string le log des commandes executée
     */
    public function copyLogo($idSoc) {
        global $__GLOB__;

        $og = &ComparaisonParam::objGlobal();

        $SITE_ID = $og->SITE_ID();
        $SITE_NAME = $og->SITE_NAME();

        //On reccupère l'extension du fichier vo
        _traceComparaisonMessage(Application::getSiteId(), $idSoc, "Début copyLOGO.");
        $extension = get_photo_extension($SITE_NAME, $SITE_ID, "logo-vo", "L" . $idSoc . "Modification");
        _traceComparaisonMessage(Application::getSiteId(), $idSoc, "copyLOGO - après get_photo_extension");


        $phpExecPath = "/home/dirind/www/" . $SITE_NAME . "/images_" . $SITE_ID . "/";
        $isValidPath = PHPExec::isValidAbsolutePath($phpExecPath);
        $isValidID = PHPExec::isValidID($idSoc);

        ob_start();
        $strUrlLogo = "/home/dirind/www/" . $SITE_NAME . "/images_$SITE_ID/logo-g/L" . $idSoc . "Modification.gif";
        if (file_exists($strUrlLogo)) {
            $msg = "modif logo à faire : le fichier [";
            $msg += "/home/dirind/www/" . $SITE_NAME . "/images_$SITE_ID/logo-g/L" . $idSoc . "Modification.gif";
            $msg += "] existe.";
            _traceComparaisonMessage(Application::getSiteId(), $idSoc, "copyLOGO - " . $msg);

            $this->out("Modifications sur le logo de la société. Lancement des commandes de suppression", 1);

            $pathVo = "/home/dirind/www/" . $SITE_NAME . "/images_" . $SITE_ID . "/logo-vo/";
            $imgObj = new DiPopImageNe($pathVo, $idSoc);
            _traceComparaisonMessage($SITE_NAME, $idSoc, "copyLOGO - Création d'un objet diPopImageNe");

            // On copie les logos.
            $imgObj->copy_images('societe', $idSoc . "Modification", $idSoc);
            _traceComparaisonMessage($SITE_NAME, $idSoc, "copyLOGO - Après copy_images");

            // On supprime les logos temporaires.
            $imgObj->remove_images('societe', $idSoc . "Modification");
            _traceComparaisonMessage($SITE_NAME, $idSoc, "copyLOGO - Après remove_images");

            // On récupère les paths dont on a besoin.
            $applicationPath = Application::getPathBeginning();
            $srcImgVO = '/images_' . $SITE_ID . '/logo-vo/L' . $idSoc . '.' . $extension;
            $srcImgP = '/images_' . $SITE_ID . '/logo-p/L' . $idSoc . '.gif';
            $srcImgPP = '/images_' . $SITE_ID . '/logo-pp/L' . $idSoc . '.gif';
            $srcImgG = '/images_' . $SITE_ID . '/logo-g/L' . $idSoc . '.gif';

            // On log les images en bases.
            PoPImage::saveImageInBDD($applicationPath . $srcImgVO);
            PoPImage::saveImageInBDD($applicationPath . $srcImgP);
            PoPImage::saveImageInBDD($applicationPath . $srcImgPP);
            PoPImage::saveImageInBDD($applicationPath . $srcImgG);

            // On supprime les variables dont on a plus besoin.
            unset($srcImgG);
            unset($srcImgP);
            unset($srcImgPP);
            unset($srcImgVO);
        } else {
            _traceComparaisonMessage(Application::getSiteId(), $idSoc, "copyLOGO - PAS DE MODIF LOGO A FAIRE");
            $this->out("Pas de modifications sur le logo de la société.", 1);
            $this->out("l'image : " . $strUrlLogo . " n'existe pas.", 1);
        }
        return ob_get_clean();
    }

    /**
     * Fixe le niveau de verbosité
     * @public
     * @param integer $level
     */
    public function setVerbose($level) {
        $this->verbose = $level;
        $this->out('Niveau de verbosité maximum', 3);
    }

    /**
     * Génère une sortie avec le message passé en param si la ppté verbose est > 0
     * et si le niveau passé en param pour l'affichage est supérieur ou égal à la ppté verbose
     * @public
     * @param string $mess
     */
    public function out($mess, $level = 1) {
        // si les sorties sont activées
        // et si le niveau de la sortie permet son affichage
        if ($this->verbose > 0 && $level <= $this->verbose) {
            if (is_string($mess)) {
                echo $mess . "<br />";
            } else {
                echo var_export($mess, true);
            }
        }
    }

    /**
     * Valide les modifications d'une Société.
     *
     * @param array  $listModifSociete Liste des modifications société.
     * @param string $droit            Droit ex : ON, CLIENT...
     *
     * @return void
     */
    public function validateCompanyModification($listModifSociete, $droit) {
        if ($listModifSociete) {
            // Mise à jour des données de la société.
            $updateModificationCompany = $this->getSocQuery($listModifSociete, $droit);
            $this->execQuery($updateModificationCompany);

            if ('1' == $listModifSociete->ModifLogo) {
                // On copy le logo.
                $this->copyLogo($listModifSociete->ID);

                // On supprime le logo temporaire de la BDD.
                $deleteLogo = 'DELETE FROM `ImageInfos`
                               WHERE
                                    filename LIKE "L%1$sModification%2$s"
                                    AND type LIKE "logo-%2$s"';
                $deleteLogo = sprintf($deleteLogo, $listModifSociete->ID,
                        '%');
                mysql_load_balanced_query($deleteLogo);

                // On supprime le logo temporaire sur disque.
                global $__GLOB__;
                $phpExecPath = "/home/dirind/www/" . $__GLOB__->SITE_NAME() . "/images_" . $__GLOB__->SITE_ID() . "/";
                //Save into PHPExec, then run command.  Send mail for errors.
                if (PHPExec::isValidAbsolutePath($phpExecPath) && PHPExec::isValidID($listModifSociete->ID)) {
                    $chemin = "/home/dirind/www/" . $__GLOB__->SITE_NAME() . "/images_" . $__GLOB__->SITE_ID() . "/logo-vo/";
                    $imgObj = new DiPopImageNe($chemin);
                    $imgObj->remove_images('societe', $listModifSociete->ID . "Modification");
                } else {
                    PHPExec::notifyValidationError();
                }
            }
        }
    }

    /**
     * Valide les modifications d'un produit.
     *
     * @param array  $listModifProduct Liste des modifications produit.
     * @param string $droit            Droit ex : ON, CLIENT...
     *
     * @return void
     */
    public function validateProductModification($listModifProduct, $droit) {
        if ($listModifProduct && FALSE === empty($listModifProduct->ID)) {

            $productId = TypeCaster::toInteger($listModifProduct->ID);
            if ('1' == $listModifProduct->deleted) {
                // Suppression du produit.
                $this->_deleteProductWS($productId, $listModifProduct->RefSociete);
            } else {
                try {
                    mysql_load_balanced_query('SET AUTOCOMMIT=0');
                    mysql_load_balanced_query('START TRANSACTION');

                    $contextBean = WebContextManagerImpl::getContextBean();
                    $imageProcessingManager = Application::getImageProcessingManagerInstance();

                    $siteBean = $contextBean->getSiteBean();

                    # DefParam Récupération du scenarioId à supprimer.
                    /* @var $scenarioService ScenarioService */
                    $scenarioService = Application::getIocComponent('ScenarioService');

                    /* @var $productSuggestionService ProductSuggestionService */
                    $productSuggestionService = Application::getIocComponent('ProductSuggestionService');

                    $scenarioId = $scenarioService->findScenarioIdByProductId($siteBean,
                            $productId);

                    // Mise à jour des données d'un produit.
                    $updateModificationProduct = $this->getProdQuery($listModifProduct);
                    $resUpdateModificationProduct = $this->execQuery($updateModificationProduct);

                    $productModification = Application::getIocComponent('ProductModificationService');
                     // Renommée productRefModified (la liste des ref produits màj dans modifProduitStand : à valider) chaineDecaracter separé par des ,
                    $productRefModified = $productModification->getProductReference(Application::getContextBean(), $productId);
                    // Tableaux qui contient les références d'origine.
                    $referenceAssoService = Application::getIocComponent('ReferenceAssociationService');
                    // liste des refs en BD(la liste des ref produit en BD :à rennomer currentProductRef)
                    $currentProductRef = $referenceAssoService->getReferenceListByProductId($productId, $siteBean->getName());

                    // Log d'action du validation
                    $Detail = "Liste des références avant : {$currentProductRef} / après : {$productRefModified}";
                    // Faire le traitement que si la référence est remplis dans la table ModifProduitStand.
                    if (!empty($productRefModified)) {
                        // Tableaux qui contient les références modifiés, en supprimant les éléments vides.
                        $refModifStandList = array_filter(
                                array_map(function($value) {
                                    return trim($value);
                                }, explode(";", $productRefModified)
                                )
                        );
                        $currentProductRefArray = explode(";", $currentProductRef);
                        if (!empty($currentProductRef)) {
                            // Le cas d'un update.
                            $addReference = array_diff($refModifStandList, $currentProductRefArray);

                            if (!empty($addReference)) {
                                $this->_insertReference($addReference, $productId);
                            }
                            // Le cas d'une suppression.
                            $deleteReference = array_diff($currentProductRefArray, $refModifStandList);
                            if (!empty($deleteReference)) {
                                $this->_deleteReference($deleteReference, $productId);
                            }
                        } else {
                            // Le cas d'un ajout.
                            $addReference = array_diff($refModifStandList, $currentProductRefArray);
                            $this->_insertReference($addReference, $productId);
                        }
                        logAction($listModifProduct->RefSociete, 'INTERNE', 'REF_PRODUCT', $productId, 'MODIFICATION', $Detail);
                    } elseif ('' === $productRefModified && !empty($currentProductRef)) {
                        // Cas de suppression de toutes les ref produits par un outsourceur ou un RC uniquement
                        $currentProductRefArray = explode(";", $currentProductRef);
                        $this->_deleteReference($currentProductRefArray, $productId);
                        logAction($listModifProduct->RefSociete, 'INTERNE', 'REF_PRODUCT', $productId, 'SUPPRESSION', $Detail);
                    }
                          
                    if (FALSE === $resUpdateModificationProduct) {
                        throw new InformationSystemException(
                                __CLASS__,
                                __METHOD__,
                                sprintf(
                                        'Une erreur est survenue à la MaJ du produit "%d" (Société: %s, Erreur: %s)',
                                        $productId,
                                        $listModifProduct->RefSociete,
                                        mysql_error()
                                )
                        );
                    }

                    if (NULL != $listModifProduct->DeleteImage && NULL === $listModifProduct->deleted) {
                        // Suppressions des images.
                        $imageProcessingManager->deleteImageById((integer) $listModifProduct->DeleteImage);
                        logAction($listModifProduct->RefSociete, 'INTERNE', 'PHOTO_PROD', $listModifProduct->ID, 'SUPPRESSION', ' suppression(s) photo(s) du produit : ' . $listModifProduct->ID);
                    }

                    if (NULL != $listModifProduct->OrderImage && NULL === $listModifProduct->deleted) {
                        // Récupération du nouvel ordre des images.
                        $arrOrderImage = unserialize($listModifProduct->OrderImage);

                        // Si le unserialize retourne un tableau, on force de ordonnancement des clés.
                        if (FALSE !== $arrOrderImage) {
                            ksort($arrOrderImage);
                        }
                        $mapOrderImage = new Map();

                        foreach ($arrOrderImage as $intOrder => $intImageId) {
                            $intImageId = (integer) $intImageId;
                            $mapOrderImage->add((integer) $intImageId, $intOrder + 1);
                        }

                        // Une fois toutes les images réordonnancées, on met à jour en base.
                        $imageProcessingManager->sortImageMap($mapOrderImage);
                    }

                    // Suppression des références au produit dans la table ModifProduitStand.
                    $deleteModifProductStand = 'DELETE FROM `ModifProduitStand` WHERE `ID` = %d';
                    $deleteModifProductStand = sprintf($deleteModifProductStand, (integer) $listModifProduct->ID);
                    $resultDeleteModifProductStand = mysql_load_balanced_query($deleteModifProductStand);
                    unset($deleteModifProductStand);

                    if (FALSE === $resultDeleteModifProductStand) {
                        throw new InformationSystemException(
                                __CLASS__,
                                __METHOD__,
                                sprintf(
                                        'Les modifications du produit "%d" n\'ont pas été supprimées (Societe: %s, Erreur: %s).',
                                        $productId,
                                        $listModifProduct->RefSociete,
                                        mysql_error()
                                )
                        );
                    }

                    mysql_load_balanced_query('COMMIT');
                    mysql_load_balanced_query('SET AUTOCOMMIT=1');
                } catch (Exception $e) {
                    Application::getLogManagerInstance()->logStackTrace('validation', $e);
                    mysql_load_balanced_query('ROLLBACK');
                    mysql_load_balanced_query('SET AUTOCOMMIT=1');
                    throw $e;
                }


                try {
                    #DefParam On met à jour le nouveau scenario s'il existe et qu'il est différent de l'ancien scenario.
                    if ((NULL !== $listModifProduct->scenarioId) && $scenarioId !== TypeCaster::toInteger($listModifProduct->scenarioId)) {
                        // Usecase : Ajout / Modification du scenario validée.
                        $scenarioService->updateLinks($contextBean,
                                TypeCaster::toInteger($listModifProduct->scenarioId));
                    }
                    // On vérifie qu'il n'y est pas 2 images avec order = 1.
                    if ($imageProcessingManager->hasDuplicateMainImage($siteBean, (integer) $listModifProduct->ID, 1)) {
                        $this->_duplicateMainImage[] = $listModifProduct->ID;
                    }

                    // UseCase 2: Le scenario a été modifié.
                    if ((NULL !== $scenarioId && NULL !== $listModifProduct->scenarioId) && $scenarioId !== TypeCaster::toInteger($listModifProduct->scenarioId)) {
                        // Usecase : Modification du scenario validée.
                        // On supprime l'ancien scenario s'il existe et est différent de celui de la table des modification.
                        $scenarioService->deleteByScenarioId($contextBean,
                                $scenarioId);

                        // On remet à zéro les propositions de définition.
                        $productSuggestionService->resetProductSuggestionsForProductId($siteBean->getName(), $productId);
                    }
                } catch (Exception $exc) {
                    $message = "[EnregistreModifStand] Une erreur est survenue lors de la validatation d'un scenario :\n
                      Site: " . Application::getSiteId() . "\n
                      Exception reçue : " . $exc->getMessage() . "\n
                      StackTrace : " . $exc->getTraceAsString() . "\n
                      Société: " . $listModifProduct->RefSociete . "\n
                      Produit: " . $productId . "\n
                      Scenario d'origine : " . $scenarioId . "\n
                      Scenario modifié: " . $listModifProduct->scenarioId;

                    $logManager = Application::getLogManagerInstance();
                    $logManager->logAndSendEmail(LogLevels::FATAL, $message);
                }
            }
        }
    }

    /**
     * Retourne le tableau des produits avec des doublons d'images principales.
     *
     * @return array
     */
    public function getDuplicateMainImage() {
        return $this->_duplicateMainImage;
    }

    /**
     * Appel le web service de suppréssion produit.
     *
     * @param integer $productId  ID du produit.
     * @param integer $refSociété Référence pour la société.
     *
     * @return void
     */
    public function _deleteProductWS($productId, $refSociété) {
        // On log l'action.
        logAction($refSociété, 'INTERNE', 'PRODUIT', $productId, 'SUPPRESSION', 'Suppression du produit : ' . $productId);
        $productManagementService = Application::getIocComponent('ProductManagementService');
        $productManagementService->deleteProduct(
                Application::getContextBean(),
                $productId,
                VeApplicationEnum::getApplicationName(VeApplicationEnum::PHP_ADMIN)
        );
    }

    private function _insertReference($arrayReference, $productId) {
        // Recupère le service de gestion des références.
        $referenceAssoService = Application::getIocComponent('ReferenceAssociationService');
        foreach ($arrayReference as $ref) {
            $refFinal = $ref;
            $referenceAssoService->insertReferenceAssociation($productId, $refFinal);
        }
    }

    private function _deleteReference($arrayReference, $productId) {
        // Recupère le service de gestion des références.
        $referenceAssoService = Application::getIocComponent('ReferenceAssociationService');
        foreach ($arrayReference as $ref) {
            $refFinal = $ref;
            $referenceAssoService->deleteReferenceAssociation($productId, $refFinal);
        }
    }

}

?>
