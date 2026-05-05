<?php
include_once Application::getPathBeginning() . "/restricted/libFun.inc.php";
include_once Application::getPathBeginning() . "/restricted/actionCo.inc.php";
include_once Application::getPathBeginning() . "/restricted/lib/PHPExec.class.php";
include_once Application::getPathBeginning() . "/scripts/traitement_global/logActionAnnonceurs.inc.php";
require_once VE_COMMONS_CONFIG_PATH . "enums/FileRightsEnum.class.php";

/**
 * Classe traitementVideo
 * Attributs:
 * On donne en parametre un id video au constructeur, qui va permettre d'initialiser tous les attributs correspondant à
 * l'enregistrement dans la table videoProduit, ainsi que des variables (ex. urlVo, urlVr) utiles
 * Fonctions:
 * La classe contient des fonctions de traitement: saveVr() (conversion au format video flash .mp4), de suppression,
 * et différents accesseurs en lecteur et écriture.
 *
 *
 * Notes:
 * Champs de la table videoProduit: (en 07/2007)
 * id:			id
 * refProduit: id du produit auquel cette vidéo est ratachée
 * lg:			langue de la vidéo
 * statut: 	0 video non valide, 1 OK,2 en cours de traitement, 3 à traiter
 * verif: 		1 ou 0: la video à été vérifié (et validée) par quelqu'un
 * dateMAJ:	now()
 * dateCrea: 	date de création
 */
class traitementVideo
{

    //parametre systeme de fichier
    public $urlVO;

    public $repVO;

    public $urlVr;

    public $urlVr360; // Url de la vidéo retaillées à 360px de hauteur (pour les appareils mobiles).

    public $repVr;

    public $repVr360; // Répertoire des vidéos retaillées à 360px de hauteur (pour les appareils mobiles).

    public $urlThb; // Ajout dans le cadre du ticket #2545.

    public $repThb; // Ajout dans le cadre du ticket #2545.

    public $urlThbG;

    public $repThbG;

    //parametre de l'enregistrement en base
    public $idProduit;

    public $idSociete;

    public $langue;

    public $statut;

    public $verif;

    public $extVO;

    public $dateMAJ;

    public $dateCrea;

    //parametres de traitement
    public $videoVirtualExpo = '';    //ex: ' -i /home/dirind/.../virtualExpo.wmv'

    public $audioRate = '22050';    //MHz

    public $bitrate = '128';    //kbit/s

    public $vfW = '1280';   //largeur

    public $vfH = '720';   //hauteur

    public $infosVO = false;

    public $typeVideo;         // Type de video (produit ou corporate)

    public $isValidSaveVr = false;

    /**
     * Constructeur
     * @param int id de la video à utiliser
     */
    public function __construct($id, $recupInfosDisque = false)
    {
        global $SITE_ID, $SITE_NAME, $SITE_LABEL;
        $this->id = $id;
        $this->_initFromBDD();
        $this->SITE_ID = $SITE_ID;
        $this->SITE_NAME = $SITE_NAME;
        $this->SITE_LABEL = $SITE_LABEL;
        $this->repVO = "/home/dirind/www/" . $SITE_NAME . "/video_" . $SITE_ID . "/video-vo/";
        $this->repVr = "/home/dirind/www/" . $SITE_NAME . "/video_" . $SITE_ID . "/videos/";
        $this->repVr360 = "/home/dirind/www/" . $SITE_NAME . "/video_" . $SITE_ID . "/videos-360/";
        $this->repThb = "/home/dirind/www/" . $SITE_NAME . "/video_" . $SITE_ID . "/video-thb/"; // Ajout dans le cadre du ticket #2545.
        $this->repThbG = "/home/dirind/www/" . $SITE_NAME . "/video_" . $SITE_ID . "/video-thb-g/";
        $this->urlVO = $this->repVO . $this->id . '.' . $this->extVO;
        $this->urlVr = $this->repVr . $this->id . '.mp4';
        $this->urlVr360 = $this->repVr360 . $this->id . '.mp4';
        $this->urlThb = $this->repThb . $this->id; // Ajout dans le cadre du ticket #2545.
        $this->urlThbG = $this->repThbG . $this->id; // Ajout dans le cadre du ticket #2545.
        if ($recupInfosDisque && $infos = self::getInfos($this->urlVO,
                                                         $this->extVO)) {
            $this->infosVO = $infos;
            if ($infos['video']['dimension']) {
                $nw = $infos['video']['dimension']['w'];
                $nh = $infos['video']['dimension']['h'];
                $dimVo = self::getDimEncadrement($nw,
                                                $nh,
                                                $this->vfW,
                                                $this->vfH);
                if ($dimVo) {
                    $this->vfW = $dimVo['w'];
                    $this->vfH = $dimVo['h'];
                }
            }
        }
    }

    /**
     * Fonction de traitement de la video:
     * 	-passe le statut de la video à "en cours de traitement
     * 	-traite la vidéo (appel de l'utilitaire mencoder)
     * 	-passe le statut de la video à "OK"
     * @param boolean verbose on affiche ou pas la commande de conversion
     */
    public function saveVr($verbose = FALSE)
    {
        global $__GLOB__;
        $this->isValidSaveVr = false;
        $this->setStatut('2'); // En cours de traitement.
        if ('' == $this->infosVO['video']['bitrate']) {
            $this->setStatut('0');
        } else {
            $this->convertVideo();
        }

        // Si la vidéo recadrée existe, on force ses droits.
        if (FALSE !== file_exists($this->urlVr)) {
            chmod($this->urlVr, FileRightsEnum::FILE_MODE);
            chown($this->urlVr, FileRightsEnum::USER_NAME);
            chgrp($this->urlVr, FileRightsEnum::USER_GROUP);
        }

        // Si la vidéo 360 recadrée existe, on force ses droits.
        if (FALSE !== file_exists($this->urlVr360)) {
            chmod($this->urlVr360, FileRightsEnum::FILE_MODE);
            chown($this->urlVr360, FileRightsEnum::USER_NAME);
            chgrp($this->urlVr360, FileRightsEnum::USER_GROUP);
        }

        return $this->isValidSaveVr;
    }

    public function convertVideo()
    {
        // Construction de la commande à executer.
        /* -----------------------------------------------------------------------------
         * ffmpeg : traitement de flux audio ou vidéo (conversion d'un format à l'autre)
         * ffmpeg -i '.$video_source.' -vcodec libx264 -vb 700k -maxrate 8000k -bufsize 1000K -minrate 10k -crf 24 -preset slow -ab 192k -ar 44100 -ac 2 -threads 0 '.$option.' -y '.$video_encode;
         * -i       : fichier en entrée
         * -vcodec  : codec de la video
         * -vb      : qualité de l'encodage vidéo
         * -maxrate : max
         * -bufsize :
         * -minrate :
         * -crf     :
         * -preset  : §vpre dans la version 0.6 sous censOs
         * -ab      : qualité du son en bit/s
         * -ar      : frequence audio ( pour flv 3 possibilité seulement 11025 , 22050 , 44100 )
         * -ac      : Definit le nb de canal audio (1 par défaut).
         * -acodec  : Force de codec de la bande son.
         * -threads :
         * -s       : size
         * -y       : écrase le fichier de sortie s'il existe déjà
         */

        if ($isValidPath = PHPExec::isValidAbsolutePath($this->urlVO)) {
            $urlVrtmp = $this->repVr . $this->id . 'tmp.mp4';
            // suppression de la video re-encoeder en flv si elle existe déjà.
            $cmd = "rm -f " . $this->repVr . $this->id . '.flv';
            PHPExec::run($cmd);
            $cmd = "rm -f " . $this->repVr . $this->id . '.mp4';
            PHPExec::run($cmd);

            $commandeAExecuter = 'avconv -i ' . $this->urlVO . ' -vcodec libx264 -vb 700k -maxrate 8000k -bufsize 1000K -minrate 10k -strict experimental -crf 24';

            // Recherche du format de sortie souhaité en fonction du format d'origine.
            $optionSize = '';
            if ('' != $this->infosVO["video"]["dimension"]["w"] && ( 852 < $this->infosVO["video"]["dimension"]["w"] && 480 < $this->infosVO["video"]["dimension"]["h"] )) {
                $optionSize = ' -vf ' . escapeshellarg('scale=trunc(oh*a/2)*2:480');
            } else {
                $flag = false;
                if (1 == $this->infosVO["video"]["dimension"]["w"] % 2) {
                    $this->infosVO["video"]["dimension"]["w"] = $this->infosVO["video"]["dimension"]["w"] + 1;
                    $flag = true;
                }
                if (1 == $this->infosVO["video"]["dimension"]["h"] % 2) {
                    $this->infosVO["video"]["dimension"]["h"] = $this->infosVO["video"]["dimension"]["h"] + 1;
                    $flag = true;
                }
                if ($flag = true) {
                    $optionSize = ' -s ' . $this->infosVO["video"]["dimension"]["w"] . 'x' . $this->infosVO["video"]["dimension"]["h"];
                }
            }

            if (array_key_exists('vsync', $this->infosVO) && (preg_match("/[0-9]k/", $this->infosVO['vsync']) === 1)) {
                $commandeAExecuter .= ' -vsync 2 ';
            }

            $commandeAExecuter .= ' -ab 192k -ar 44100 -ac 2 -threads 0 ' . $optionSize . ' -y ' . $urlVrtmp;

            if ($isValidID = PHPExec::isValidID($this->id) && PHPExec::isValidAbsolutePath($urlVrtmp)) {
                PHPExec::run($commandeAExecuter, $sortie, $err);
            } else {
                PHPExec::notifyValidationError();
            }
            if ($err != 0) {
                $this->setStatut('0');
            } else {
                // On recopie les META dans l'entête du fichier.
                $commande = "qt-faststart " . $urlVrtmp . " " . $this->urlVr;
                PHPExec::run($commande, $sortie, $err);
                if (file_exists($this->urlVr)) {
                    // Suppression du fichier tmp
                    PHPExec::run('rm -f   ' . $urlVrtmp, $out, $err);
                    if (0 != $err) {
                        throw new Exception('Impossible de supprimer le fichier tmp  ' . $urlVrtmp . "\n");
                    }
                } else {
                    // renommer le fichier existant qui contient déjà les META en haut.
                    PHPExec::run('mv ' . $urlVrtmp . ' ' . $this->urlVr, $out,
                                 $err);
                    if (0 != $err) {
                        throw new Exception('Impossible de renommer la video mp4 ' . $this->urlVr . "\n");
                    }
                }

                // Si la vidéo a une hauteur > à 360px, on crée un format pour les appareils mobiles.
                if ($this->infosVO["video"]["dimension"]["h"] >= 360) {
                    $this->createVr360();
                }

                $this->setStatutOk('1', 'mp4');
                $this->isValidSaveVr = true;
                // Mise à jour du web cache et des varnish de la sociéte.
                updateForceFlushFlag($this->idSociete, $this->SITE_ID);
            }
        }
    }

    /**
     * Generate a thumbnail
     *
     * @param  string $positionThumbnail position of thumbnail (by default 00:00:15.00)
     * @return bool   true if success
     *                false if failed
     */
    public function saveThumbnail($positionThumbnail = "00:00:10.00", $verbose = FALSE)
    {

        global $__GLOB__;

        // --------------------------------------------------------------------
        // VERIFICATION DE LA POSTION DU THUMBNAIL
        // Initialiser l'expression régulière d'analyse des durées.
        $patternDuree = "/([0-9]{2}):([0-9]{2}):([0-9]{2})\.([0-9]{1,2})/";
        // Initialiser les tableaux de résultats.
        $resultatsPositionThumbnail = array();
        $resultatsDureeVideo = array();

        // Découper la position du thumbnail.
        preg_match($patternDuree, $positionThumbnail,
                   $resultatsPositionThumbnail);
        // Découper la durée de la vidéo.
        preg_match($patternDuree, $this->infosVO['duration'],
                   $resultatsDureeVideo);
        // Calculer les durées en secondes.
        $positionThumbnail_enSecondes = ($resultatsPositionThumbnail[1] * 3600) + ($resultatsPositionThumbnail[2] * 60) + ($resultatsPositionThumbnail[3]);
        $dureeVideo_enSecondes = ($resultatsDureeVideo[1] * 3600) + ($resultatsDureeVideo[2] * 60) + ($resultatsDureeVideo[3]);

        // Initialiser la nouvelle position du thumbnail.
        $nouvellePositionThumbnail = $positionThumbnail;
        // Vérifier la position du thumbnail par rapport à la durée de la vidéo.
        if ($positionThumbnail_enSecondes > $dureeVideo_enSecondes) {
            // Calculer la nouvelle position du thumbnail et la convertir en chaîne de caractères pour ffmpeg.
            $nouvellePositionThumbnail = gmstrftime("%H:%M:%S.00",
                                                    ceil($dureeVideo_enSecondes / 2));
        }

// --------------------------------------------------------------------
        // CALCUL DES DIMENSIONS DU THUMBNAIL

        $vWidth = $vHeight = 0;
        $thumbnail = 160;
        $thumbnailG = 720;

        if (isset($this->infosVO["video"]["dimension"]["w"]) && $this->infosVO["video"]["dimension"]["h"]) {
            $vWidth = $this->infosVO["video"]["dimension"]["w"];
            $vHeight = $this->infosVO["video"]["dimension"]["h"];
        } else {
            $vWidth = $this->vfW;
            $vHeight = $this->vfH;
        }

        $rate = ceil($thumbnail / ($vWidth / $vHeight));
        // Vérifier la hauteur du Thumbnail.
        if (($rate % 2) != 0) {
            // Incrémenter la hauteur du Thumbnail.
            $rate++;
        }

        $rateG = ceil($thumbnailG / ($vWidth / $vHeight));
        // Vérifier la hauteur du Thumbnail.
        if (($rateG % 2) != 0) {
            // Incrémenter la hauteur du Thumbnail.
            $rateG++;
        }

        if ($vWidth > $vHeight) {
            $largeurThumbnail = $thumbnail;
            $hauteurThumbnail = $rate;

            $largeurThumbnailG = $thumbnailG;
            $hauteurThumbnailG = $rateG;
        } else {
            $largeurThumbnail = $rate;
            $hauteurThumbnail = $thumbnail;

            $largeurThumbnailG = $rateG;
            $hauteurThumbnailG = $thumbnailG;
        }

        // Vérifier l'existence de la video réencodée.
        if (file_exists($this->urlVr) || true) {

            /* --------------------------------------------------------------------
             * ffmpeg
             *  -i filename     : input file name
             *  -f fmt          : force format
             *  -s size         : set frame size (WxH or abbreviation)
             *  -ss time_off    : set the start time offset
             *  -vcodec codec   : force video codec ('copy' to copy stream)
             *  -vframes number : set the number of video frames to record
             *  -y              : overwrite output files
             *                  : outfile
             */
            $commandeAExecuter = "avconv";
            $commandeAExecuter .= " -i " . $this->urlVr;
            $commandeAExecuter .= " -f image2";
            $commandeAExecuter .= " -ss " . $nouvellePositionThumbnail;
            $commandeAExecuter .= " -vcodec png";
            $commandeAExecuter .= " -vframes 1";
            $commandeAExecuter .= " -y";
            $commandeAExecuter .= " " . $this->urlThb . ".png;";
            /* --------------------------------------------------------------------
             * convert
             *                  : input file name
             *                  : outfile
             */
            $commandeAExecuter .= "convert -resize " . $largeurThumbnail . "x" . $hauteurThumbnail . " " . $this->urlThb . ".png " . $this->urlThb . ".jpg;";

            /* Version HD */
            $commandeAExecuter .= "convert -resize " . $largeurThumbnailG . "x" . $hauteurThumbnailG . " " . $this->urlThb . ".png " . $this->urlThbG . ".jpg;";
            /* --------------------------------------------------------------------
             * rm
             *  -f              :  Ne  pas  demander  de  confirmation  d'effacement,
             *                     ne  pas  afficher de message de diagnostic, ne pas
             *                     renvoyer de code d'erreur lorsqu'un fichier n'existe
             *                     pas.
             *                  : input file name
             */
            $commandeAExecuter .= "rm -f " . $this->urlThb . ".png";

            // Initialiser la variable de sortie de la commande.
            $sortieCommande = array();
            // Initialiser la variable d'erreur de la commande.
            $erreurCommande = 0;
            // Exécuter la commande.
            if (PHPExec::isValidAbsolutePath($this->repThb) && PHPExec::isValidID($this->id)) { //Save to PHPExec
                PHPExec::run($commandeAExecuter, $sortieCommande,
                             $erreurCommande); //Execute command
            } else {
                PHPExec::notifyValidationError(); //Send an e-mail with errors
            }

            // Vérifier le paramètre.
            if ($verbose) {
                echo "<b>traitementVideo::saveThumbnail(\$positionThumbnail=\"" . $positionThumbnail . "\", \$verbose=" . $verbose . ")</b><br/><br/>\n";
                echo "&nbsp;&nbsp;&nbsp;ID vidéo <font color=\"#888A85\">=></font> <font color=\"#CC0000\">" . $this->id . "</font> (ID Produit <font color=\"#888A85\">=></font> <font color=\"#CC0000\">" . $this->idProduit . "</font>)<br/>\n";
                echo "&nbsp;&nbsp;&nbsp;URL vidéo <font color=\"#888A85\">=></font> <font color=\"#CC0000\">" . $this->urlVO . "</font><br>\n";
                echo "&nbsp;&nbsp;&nbsp;Durée vidéo <font color=\"#888A85\">=></font> <font color=\"#CC0000\">" . $this->infosVO['duration'] . "</font> (" . $dureeVideo_enSecondes . "s)<br/>\n";
                echo "&nbsp;&nbsp;&nbsp;Largeur vidéo <font color=\"#888A85\">=></font> <font color=\"#CC0000\">" . $this->infosVO["video"]["dimension"]["w"] . "</font><br/>\n";
                echo "&nbsp;&nbsp;&nbsp;Hauteur vidéo <font color=\"#888A85\">=></font> <font color=\"#CC0000\">" . $this->infosVO["video"]["dimension"]["h"] . "</font><br/><br/>\n";
                echo "&nbsp;&nbsp;&nbsp;URL thumbnail <font color=\"#888A85\">=></font> <font color=\"#CC0000\">" . $this->urlThb . "</font><br/>\n";
                echo "&nbsp;&nbsp;&nbsp;Position thumbnail <font color=\"#888A85\">=></font> <font color=\"#CC0000\">" . $positionThumbnail . "</font> (" . $positionThumbnail_enSecondes . "s)	<font color=\"#888A85\"><b>>>></b></font> <font color=\"#CC0000\">" . $nouvellePositionThumbnail . "</font> (";
                echo ($positionThumbnail_enSecondes > $dureeVideo_enSecondes) ? (ceil($dureeVideo_enSecondes / 2)) : ($positionThumbnail_enSecondes);
                echo "s)<br/>\n";
                echo "&nbsp;&nbsp;&nbsp;Largeur thumbnail <font color=\"#888A85\">=></font> <font color=\"#CC0000\">" . $largeurThumbnail . "</font><br/>\n";
                echo "&nbsp;&nbsp;&nbsp;Hauteur thumbnail <font color=\"#888A85\">=></font> <font color=\"#CC0000\">" . $hauteurThumbnail . "</font><br/><br/>\n";
                echo "&nbsp;&nbsp;&nbsp;Commande thumbnail <font color=\"#888A85\">=></font> <font color=\"#CC0000\">" . $commandeAExecuter . "</font>";

                // Vérifier l'existence du Thumbnail.
                if (!file_exists($this->urlThb . ".jpg")) {
                    echo " <b>[</b><font color=\"#CC0000\">NOK</font><b>]</b>";
                } else {
                    echo " <b>[</b><font color=\"#00CC00\">OK</font><b>]</b>";
                }
                echo "<br/><br/>\n";
            }
            // Vérifier l'existence du Thumbnail.
            if (!file_exists($this->urlThb . ".jpg")) {
                return FALSE;
            }
        }
        return TRUE;
    }

    /**
     * Fonction de concatenation de video
     * @param string url de la video à insérer avant cette video
     */
    public function concat($url)
    {
        $this->urlVideoVirtualExpo = " -i $url";
        $this->saveVr();
    }

    /**
     * Suppression:
     *   - Des fichiers correspondant (vo+vf) sur système de fichier
     *   - De l'enregistrement en base
     *
     * @param string  $profil       Profil de l'utilisateur.
     * @param integer $companyId    Id de la société.
     * @param boolean $isNewProduct Définit si c'est un nouveau produit.
     *
     * @return void
     */
    public function supprimer($profil = "INTERNE", $companyId = NULL, $isNewProduct = FALSE)
    {

        //suppression des fichiers
        if (PHPExec::isValidAbsolutePath($this->repVO) && PHPExec::isValidAbsolutePath($this->repVr) && PHPExec::isValidAbsolutePath($this->repVr360) && PHPExec::isValidAbsolutePath($this->repThb)) {
            unlink($this->urlVO);
            unlink($this->urlVr);
            unlink($this->urlVr360);
            unlink($this->urlThb . '.jpg');
            unlink($this->urlThbG . '.jpg');
        } else {
            PHPExec::notifyValidationError();
        }
        // recherche des info utile pour logAction
        $sql = "SELECT  idProduit ,langue , typeVideo  FROM videoProduit
				WHERE ID = " . $this->id . ";";
        $rep = mysql_load_balanced_query($sql);
        if ($rep) {
            $lig = mysql_fetch_assoc($rep);
            $idProduit = $lig['idProduit'];
            $langue = $lig['langue'];
            $typeVideo = $lig['typeVideo'];
            if ('corporate' == $typeVideo) {
                $idSociete = $idProduit;
                $Detail = "Suppression de la video corporate de la société " . $idSociete . " en " . $langue;
            } else {
                // Si l'Id de la société n'est pas envoyé en paramètre on va le chercher.
                if (NULL === $companyId) {
                    $sql = "SELECT RefSociete
                    FROM Produit
                    WHERE ID = " . $idProduit . ";";
                    $rep = mysql_load_balanced_query($sql);
                    if ($rep) {
                        $lig = mysql_fetch_assoc($rep);
                        $companyId = $lig['RefSociete'];
                    }
                }

                $Detail = "Suppression de la video produit " . $idProduit . " de la société " . $companyId . " en " . $langue;
            }
        }
        //suppression des enregistrements
        $sql = "DELETE FROM videoProduit
				WHERE ID = " . $this->id . ";";
        mysql_load_balanced_query($sql);

        // On log uniquement si ce n'est pas la suppression d'un nouveau produit.
        if (TRUE === $isNewProduct) {
            //logAction
            logAction($idSociete, $profil, 'VIDEO_PROD', $idProduit, 'SUPPRESSION',
                      $Detail, $langue);
        }
    }

    /**
     * actualisation des attributs de l'objet correspondant à l'enregistrement en base
     */
    private function _initFromBDD()
    {  //TODO retourne false si erreur de requete
        $sql = "SELECT *
				FROM videoProduit
				WHERE id = '" . $this->id . "';";
        $rep = mysql_load_balanced_query($sql);
        if ($rep) {
            $lig = mysql_fetch_assoc($rep);
            $this->idProduit = $lig['idProduit'];
            $this->langue = $lig['langue'];
            $this->statut = $lig['statut'];
            $this->verif = $lig['verif'];
            $this->extVO = $lig['extVO'];
            $this->dateMAJ = $lig['dateMAJ'];
            $this->dateCrea = $lig['dateCrea'];
            $this->urlVO = $this->repVO . $this->id . '.' . $this->extVO;
            $this->typeVideo = $lig['typeVideo'];
            if ('corporate' == $this->typeVideo) {
                $this->idSociete = $this->idProduit;
            } else {
                $sql = "SELECT RefSociete
				FROM Produit
				WHERE ID = " . $this->idProduit . ";";
                $rep = mysql_load_balanced_query($sql);
                if ($rep) {
                    $lig = mysql_fetch_assoc($rep);
                    $this->idSociete = $lig['RefSociete'];
                }
            }
        }
    }

    /**
     * actualisation de l'enregistrement en base: statut
     * @param $statut (0, 1, 2 ou 3 pour le moment(07/2007))
     */
    public function setStatut($statut)
    {
        $sql = "UPDATE videoProduit
				SET statut = '$statut',
					dateMAJ = NOW()
				WHERE id = '" . $this->id . "';";
        $rep = mysql_load_balanced_query($sql);
        $this->statut = $statut;
    }

    /**
     * actualisation de l'enregistrement en base: statut et extVR
     * @param $statut
     * @param $extVR
     */
    public function setStatutOk($statut, $extVR)
    {
        $sql = "UPDATE videoProduit
				SET statut = '$statut',
                    extVR = '$extVR',
					dateMAJ = NOW()
				WHERE id = '" . $this->id . "';";
        $rep = mysql_load_balanced_query($sql);
        $this->statut = $statut;
    }

    /**
     * actualisation de l'enregistrement en base: idProduit, langue, verif, extVo, dateMAJ
     */
    public function toBDD()
    {
        $complementSql = '';
        if ($this->infosVO) {
            $complementSql = "
				dureeVO 	= '" . $this->infosVO['duration'] . "',
				debitVO 	= '" . $this->infosVO['bitrate'] . "',
				widthVO  	= " . $this->infosVO['video']['dimension']['w'] . ",
				heightVO 	= " . $this->infosVO['video']['dimension']['h'] . ",
			";
        }

        $sql = "UPDATE videoProduit
				SET idProduit = '" . $this->idProduit . "',
					langue = '" . $this->langue . "',
					statut = '" . $this->statut . "',
					verif = '" . $this->verif . "',
					extVO = '" . $this->extVO . "',
					" . $complementSql . "
					dateMAJ = NOW()
				WHERE id = '" . $this->id . "';";
        mysql_load_balanced_query($sql);
    }

    /**
     * Présentation de l'objet
     * @return string Une chaine de caractere présentant l'objet
     */
    public function toString()
    {
        $out.= "objet traitementVideo(" . $this->id . "): ";
        foreach ($this as $k => $v)
            $out.="\$this->$k = " . $v . ", ";
        return $out;
    }
    public function chargeInfos()
    {
        $this->infosVO = self::getInfos($this->urlVO);
    }

    /**
     * Créer un format de vidéo pour les appareils mobiles.
     *
     * @return void
     *
     * @throws Exception En cas d'échec du traitement de la vidéo.
     */
    public function createVr360()
    {
        $urlVr360tmp = $this->repVr360 . $this->id . 'tmp.mp4';
        $commandToExecute = 'avconv -i ' . escapeshellarg($this->urlVO) . ' -vcodec libx264 -vb 300k -maxrate 400k -bufsize 800K -crf 24 -vf '
            . escapeshellarg('scale=trunc(oh*a/2)*2:360') . ' -strict experimental -ac 2 -ab 96k -ar 44100 -threads 0 -y ' . escapeshellarg($urlVr360tmp);

        // Fix pour les vidéo avec un tbr anormalement haut.
        if (array_key_exists('vsync', $this->infosVO) && (preg_match("/[0-9]k/", $this->infosVO['vsync']) === 1)) {
            $commandToExecute .= ' -vsync 2 ';
        }

        PHPExec::run($commandToExecute, $sortie, $err);
        if ($err != 0) {
            throw new Exception('Impossible de retailler la vidéo "' . $this->id . '" en 360px: ' . var_export($err,
                                                                                                               TRUE) . "\n");
        }

        // On supprime l'ancienne video en 360 si elle existe,
        // pour que qt-faststart puisse être exécuté.
        $cmd = 'rm -f ' . escapeshellarg($this->repVr360 . $this->id . '.mp4');
        PHPExec::run($cmd);

        // On déplace les META dans l'entête du fichier.
        $commande = 'qt-faststart ' . escapeshellarg($urlVr360tmp) . ' ' . escapeshellarg($this->urlVr360);
        PHPExec::run($commande, $sortie, $err);
        if (TRUE === file_exists($this->urlVr360)) {
            // Suppression du fichier tmp.
            PHPExec::run('rm -f ' . escapeshellarg($urlVr360tmp), $out, $err);
            if (0 != $err) {
                throw new Exception('Impossible de supprimer le fichier tmp  ' . $urlVr360tmp . "\n");
            }
        } else {
            // Renommer le fichier existant qui contient déjà les META en haut.
            PHPExec::run('mv ' . escapeshellarg($urlVr360tmp) . ' ' . escapeshellarg($this->urlVr360),
                                                                                     $out,
                                                                                     $err);
            if (0 != $err) {
                throw new Exception('Impossible de renommer la video mp4 ' . $this->urlVr360 . "\n");
            }
        }
    }

    /**
     * Liste des video à traiter
     * @return array tableau contenant les id des video à traiter
     */
    public static function getListeIdATraiter()
    {
        return self::getListeIdFonctionStatut(3);
    }

    /**
     * Liste des video à traiter
     * @return array tableau contenant les id des video à traiter
     */
    public static function getListeIdExtInvalide()
    {
        return self::getListeIdFonctionStatut(0, true);
    }

    /**
     * Liste des video en fonction d'un statut
     * @return array tableau contenant les id des video dont le statut est $statut
     */
    public static function getListeIdFonctionStatut($statut, $ext = false)
    {
        $resultat = array();
        $sql = "SELECT id, extVO
				FROM videoProduit
				WHERE statut = '$statut';";
        $rep = mysql_load_balanced_query($sql);
        while ($lig = mysql_fetch_assoc($rep)) {
            if ($ext) {
                $resultat[$lig['id']] = $lig['extVO'];
            } else {
                $resultat[] = $lig['id'];
            }
        }
        return $resultat;
    }

    public static function getVideoOfProd($p, $champs)
    {
        $sql = "SELECT " . implode(', ', $champs) . "
				FROM videoProduit
				WHERE idProduit = '$p' AND typeVideo='produit';";
        $rep = mysql_load_balanced_query($sql);
        $return = array();
        while ($lig = mysql_fetch_assoc($rep)) {
            $return[] = $lig;
        }
        return $return;
    }

    /**
     * Va chercher les informations basiques sur une vidéo corporate
     * @param int $s Id de la société dont on veut les vidéos corporate
     * @param array $champs Les champs de la table que l'on veut dans le
     * tableau de résultats
     * @return array un tableau de lignes avec les infos des vidéos cherchées
     */
    public static function getVideoCorporate($s, $champs)
    {
        $sql = "SELECT " . implode(', ', $champs) . "
				FROM videoProduit
				WHERE idProduit = '$s' AND typeVideo='corporate';";
        $rep = mysql_load_balanced_query($sql);
        $return = array();
        while ($lig = mysql_fetch_assoc($rep)) {
            $return[] = $lig;
        }
        return $return;
    }

    public static function getVideo($id, $champs)
    {
        $sql = "SELECT " . implode(', ', $champs) . "
				FROM videoProduit
				WHERE id = '$id';";
        $rep = mysql_load_balanced_query($sql);
        while ($lig = mysql_fetch_assoc($rep)) {
            return $lig;
        }
        return false;
    }

    public static function dupliqueVideo($idVideoOrig, $idNouveauProd)
    {
        $vOrig = self::getVideo($idVideoOrig, array('*'));
        $sql = "INSERT INTO `videoProduit` (
					`idProduit`,
					`langue`,
					`statut`,
					`verif`,
					`extVO`,
					`dureeVO`,
					`debitVO`,
					`widthVO`,
					`heightVO`,
					`dateMAJ`,
					`dateCrea`,
					`profilCrea`,
					`typeVideo`,
					'extVR ' )
				VALUES (
					'" . $idNouveauProd . "',
					'" . $vOrig['langue'] . "',
					'" . $vOrig['statut'] . "',
					'" . $vOrig['verif'] . "',
					'" . $vOrig['extVO'] . "',
					'" . $vOrig['dureeVO'] . "',
					'" . $vOrig['debitVO'] . "',
					'" . $vOrig['widthVO'] . "',
					'" . $vOrig['heightVO'] . "',
					NOW(),
					NOW(),
					'" . $vOrig['profilCrea'] . "',
					'" . $vOrig['typeVideo'] . "',
					'" . $vOrig['extVR'] . "'
				);";
        $rep = mysql_load_balanced_query($sql);
        return mysql_insert_id();
    }

    /**
     * Retourne l'id de la video correspondant au produit et à la langue fournie en parametre
     * @param string langue
     * @param int id du produit
     * @return int id de la video
     */
    public static function videoEnLangue($langue, $idProduit)
    {
        $sql = "SELECT id FROM videoProduit WHERE langue = '" . $langue . "' AND idProduit = '" . $idProduit . "';";
        $res = mysql_load_balanced_query($sql);
        $lig = mysql_fetch_assoc($res);
        return (mysql_num_rows($res) > 0) ? $lig['id'] : false;
    }


    /**
     * Function isValidVideo
     * @param string urlVideo vo
     * @return bool true si la video st valide sinon false.
     */
    public static function isValidVideo($urlVideo)
    {
        if (file_exists($urlVideo)) {
            // On récupére les données de la vidéo (cf.https://wiki.debian.org/fr/ffmpeg#Connaitre_le_contenu_d.27un_fichier).
            $cmd = "avprobe $urlVideo 2>&1";
            $isValidPath = PHPExec::isValidAbsolutePath($urlVideo);
            if ($isValidPath) {
                PHPExec::run($cmd, $out);
            } else {
                PHPExec::notifyValidationError();
            }
            foreach ($out as $ligne) {
                if (preg_match("/Stream #\d[:|\.]\d.*: Video: (.*)/", $ligne, $match)) {
                    return TRUE;
                }
            }
        }
        return FALSE;
    }

    /**
      exemple de sortie:
      Seems stream 1 codec frame rate differs from container frame rate: 1000.00 (1000/1) -> 29.97 (30000/1001)
      Input #0, asf, from '/home/dirind/www/www/video_ne/video-vo/1572.wmv':
      Duration: 00:00:10.1, start: 5.000000, bitrate: 2199 kb/s
      Stream #0.0: Audio: wmav2, 48000 Hz, stereo, 96 kb/s
      Stream #0.1: Video: wmv3, yuv420p, 720x480, 1895 kb/s, 29.97 fps(r)
      Must supply at least one output file
     */
    public static function getInfos($urlVideo, $extVO = "")
    {
        $return = false;
        if (file_exists($urlVideo)) {
            $return = array();
            // On récupére les données de la vidéo (cf.https://wiki.debian.org/fr/ffmpeg#Connaitre_le_contenu_d.27un_fichier).
            $cmd = "avprobe $urlVideo 2>&1";
            $isValidPath = PHPExec::isValidAbsolutePath($urlVideo);
            if ($isValidPath) {
                PHPExec::run($cmd, $out);
            } else {
                PHPExec::notifyValidationError();
            }
            foreach ($out as $ligne) {
                $match = array();
                $sousMatch = array();
                if (preg_match("/([^,]*) tbr,/", $ligne, $match)) {
                    if (isset($match[1])) {
                        $return["vsync"] = $match[1];
                    }
                }

                if (preg_match("/Duration: ([^,]*),/", $ligne, $match)) {
                    $return["duration"] = trim($match[1]);
                }
                if (preg_match("/bitrate: ([0-9]*) kb/", $ligne, $match)) {
                    $return["bitrate"] = trim($match[1]);
                } elseif (preg_match("/Stream #\d[:|\.]\d.*: Video: (.*)/", $ligne,
                                     $match)) {
                    $sousTmp = explode(', ', $match[1]);
                    preg_match(('#[0-9]+#'), $sousTmp[3], $sousMatch);
                    $return["video"]["bitrate"] = trim($sousMatch[0]);

                    $sousMatch = array();
                    if (preg_match("/.* ([0-9]+x[0-9]+),?.*/", $match[1],
                                   $sousMatch)) {
                        $sousTmpDim = explode("x", $sousMatch[1]);
                        $return["video"]["dimension"]["w"] = trim($sousTmpDim[0]);
                        $return["video"]["dimension"]["h"] = trim($sousTmpDim[1]);
                    } else {
                        $return["video"]["dimension"]["w"] = '0';
                        $return["video"]["dimension"]["h"] = '0';
                    }
                }
            }
        }

        if ($return["video"]["dimension"]["w"] != '0' && $return["video"]["dimension"]["h"] != '0') {
            return $return;
        }

        return false;
    }

    public static function getDimEncadrement($w, $h, $wCadre, $hCadre)
    {
        if ($wCadre - $w > $hCadre - $h) {
            $coef = $hCadre / $h;
            $hReturn = round($hCadre);
            $wReturn = round($w * $coef);
        } else {
            $coef = $wCadre / $w;
            $wReturn = round($wCadre);
            $hReturn = round($h * $coef);
        }
        $hReturn = (($hReturn % 2) == 1) ? ($hReturn + 1) : ($hReturn); //il faut que la hauteur soit paire
        $wReturn = (($wReturn % 2) == 1) ? ($wReturn + 1) : ($wReturn); //il faut que la largeur soit paire
        return array("w" => $wReturn, "h" => $hReturn);
    }

}

?>