<?php

require_once(__DIR__ . "/../scripts/traitement_global/Application.class.php");
include_once('/home/dirind/www/www/private/PoPImage.class.php');

//TRACE
include_once('/home/dirind/www/www/restricted/traceComparaison.php');

class DiPoPImageNe extends PoPImage {

    function DiPopImageNe($vo, $idSoc = NULL) {

        $start = microtime(true);
        $this->PoPImage($vo);
        $stop = microtime(true);
        $duration = $stop - $start;

        if (!empty($idSoc)) {

            $this->_idSoc = $idSoc;

            _traceComparaisonMessage(
                    Application::getSiteId(), $idSoc, "Création object DiPopImageNe effectué en " . $duration . " sec");
        }
    }

    //////////////////////////////////////////////////////////////////////////////////////////////////////////////
    // Fonctions société

    /**
     *
     * Enter description here ...
     * @param unknown_type $idsociete
     * @param unknown_type $suffix
     */
    function save_images_societe($idsociete, $suffix = "") {
        // Trace
        $siteName = Application::getSiteId();
        if (!empty($this->_idSoc))
            _traceComparaisonMessage($siteName, $this->_idSoc, __FUNCTION__);

        // je crache la g
        $this->save_images_societe_g($idsociete, $suffix);
        // je crache la p
        $this->save_images_societe_p($idsociete, $suffix);
        // je crache la pp
        $this->save_images_societe_pp($idsociete, $suffix);
    }

    function save_images_societe_g($idsociete, $suffix = "") {
        // Trace
        $siteName = Application::getSiteId();
        if (!empty($this->_idSoc))
            _traceComparaisonMessage($siteName, $this->_idSoc, __FUNCTION__);

        $this->retailler_surface_st(28000);
        $this->save("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/logo-g/" . $idsociete . $suffix . ".gif", '80', '#FFFFFF');
    }

    function save_images_societe_p($idsociete, $suffix = "") {
        // Trace
        $siteName = Application::getSiteId();
        if (!empty($this->_idSoc))
            _traceComparaisonMessage($siteName, $this->_idSoc, __FUNCTION__);

        $this->retailler_ratio(0.6, 1);
        $this->save("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/logo-p/" . $idsociete . $suffix . ".gif", '80', '#FFFFFF');
    }

    function save_images_societe_pp($idsociete, $suffix = "") {
        // Trace
        $siteName = Application::getSiteId();
        if (!empty($this->_idSoc))
            _traceComparaisonMessage($siteName, $this->_idSoc, __FUNCTION__);

        $this->retailler_ratio(0.5, 1);
        $this->change_nettete(10);
        //$this->change_contraste(10);
        $this->save("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/logo-pp/" . $idsociete . $suffix . ".gif", '80', '#FFFFFF');
    }

    function save_image_fo_societe($idproduit, $suffix = "") {
        // Trace
        $siteName = Application::getSiteId();
        if (!empty($this->_idSoc))
            _traceComparaisonMessage($siteName, $this->_idSoc, __FUNCTION__);
        $this->save("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/logo-fo/" . $idproduit . $suffix . ".jpg", '80', '#FFFFFF');
    }

    //////////////////////////////////////////////////////////////////////////////////////////////////////////////

    function save_images_sousCategorie($idSousCat, $suffix = "") {

        // Trace
        $siteName = Application::getSiteId();
        if (!empty($this->_idSoc))
            _traceComparaisonMessage($siteName, $this->_idSoc, __FUNCTION__);

        $this->retailler_wh(50, 50);
        $this->save("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/cat/" . $idSousCat . $suffix . ".jpg");

        $this->retailler_wh(75, '');
        $this->save("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/cat-pc/" . $idSousCat . $suffix . ".jpg");

        $this->retailler_wh_and_crop(100, 100);
        $this->save("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/cat-mpc/" . $idSousCat . $suffix . ".jpg");
    }

    function save_images_universe($idUniverse, $suffix = '') {
        // Trace
        if (!empty($this->_idSoc))
            _traceComparaisonMessage(Application::getSiteId(), $this->_idSoc, __FUNCTION__);

        $this->retailler_wh_and_crop(65, 45);
        $this->save("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/universe/" . $idUniverse . $suffix . ".jpg");
    }

    function save_images_categorie($idCat, $suffix = '') {

        // Trace
        $siteName = Application::getSiteId();
        if (!empty($this->_idSoc))
            _traceComparaisonMessage($siteName, $this->_idSoc, __FUNCTION__);

        $this->retailler_wh(50, 50);
        $this->save("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/cat/" . $idCat . $suffix . ".jpg");
    }

    function save_images_categorie_mc($idCat, $suffix = '') {

        // Trace
        $siteName = Application::getSiteId();
        if (!empty($this->_idSoc))
            _traceComparaisonMessage($siteName, $this->_idSoc, __FUNCTION__);

        // Crop.
        $this->retailler_wh_and_crop(300, 185);
        $this->save("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/cat-mc/" . $idCat . $suffix . ".jpg");
    }

    function save_images_categorie_mpc($idCat, $suffix = '') {

        // Trace
        $siteName = Application::getSiteId();
        if (!empty($this->_idSoc))
            _traceComparaisonMessage($siteName, $this->_idSoc, __FUNCTION__);

        // Crop.
        $this->retailler_wh_and_crop(100, 100);
        $this->save("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/cat-mpc/" . $idCat . $suffix . ".jpg");
    }

    function save_images_part($idpart, $suffix = "") {
        // Trace
        $siteName = Application::getSiteId();
        if (!empty($this->_idSoc))
            _traceComparaisonMessage($siteName, $this->_idSoc, __FUNCTION__);

        // je crache la g
        $this->retailler_surface_st(28000);
        $this->save("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/parution/parution-g/" . $idpart . $suffix . ".gif");

        // je crache la p
        $this->retailler_ratio(0.5);
        $this->save("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/parution/parution-p/" . $idpart . $suffix . ".gif");

        // je crache la pp
        $this->retailler_ratio(1 / 2.4);
        $this->save("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/parution/parution-pp/" . $idpart . $suffix . ".gif");
    }

    function save_images_salon($idSalon, $suffix = "") {
        // Trace
        $siteName = Application::getSiteId();
        if (!empty($this->_idSoc))
            _traceComparaisonMessage($siteName, $this->_idSoc, __FUNCTION__);

        // je crache la g
        $this->retailler_surface_st(28000);
        $this->save("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/salon/salon-g/" . $idSalon . $suffix . ".gif");

        // je crache la p
        $this->retailler_ratio(0.5);
        $this->save("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/salon/salon-p/" . $idSalon . $suffix . ".gif");

        // je crache la pp
        $this->retailler_ratio(1 / 2.4);
        $this->save("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/salon/salon-pp/" . $idSalon . $suffix . ".gif");

        //MAJ BD du champs logoExists (mb_substr parceque $idSalon, n'est pas un id de salon)
        $sql = "UPDATE Salon SET logoExists = 1 WHERE ID = " . mb_substr($idSalon, 1, NULL, PROJECT_CHARSET);
        mysql_load_balanced_query($sql);
    }

    //////////////////////////////////////////////////////////////////////////////////////////////////////////////
    // Visiteur PRO : logo
    function save_images_visiteurPro($IDV) {
        // Trace
        $siteName = Application::getSiteId();
        if (!empty($this->_idSoc))
            _traceComparaisonMessage($siteName, $this->_idSoc, __FUNCTION__);

        // on compile la g
        $this->retailler_surface_st(28000);
        $this->save("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/visiteur/logo-g/" . $IDV . ".gif");

        // on compile la p
        $this->retailler_ratio(0.6, 1);
        $this->save("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/visiteur/logo-p/" . $IDV . ".gif");

        // on compile la pp
        $this->retailler_ratio(0.5, 1);
        $this->change_nettete(10);
        $this->save("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/visiteur/logo-pp/" . $IDV . ".gif");
    }

    function save_image_visiteurPro_vo($IDV) {
        // Trace
        $siteName = Application::getSiteId();
        if (!empty($this->_idSoc))
            _traceComparaisonMessage($siteName, $this->_idSoc, __FUNCTION__);

        Application::getNoteDebug()->Comment("DiPopImageNe::save_image_visiteurPro_vo($IDV)");
        $this->save('/home/dirind/www/' . Application::getSiteName() . '/images_' . Application::getSiteId() . '/visiteur/logo-vo/' . $IDV . '.gif', 100);
    }

    function delete_images_visiteurPro($IDV) {

        // Trace
        $siteName = Application::getSiteId();
        if (!empty($this->_idSoc))
            _traceComparaisonMessage($siteName, $this->_idSoc, __FUNCTION__);

        $result = true;
        $result = $result && @unlink("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/visiteur/logo-g/" . $IDV . ".gif");
        $result = $result && @unlink("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/visiteur/logo-p/" . $IDV . ".gif");
        $result = $result && @unlink("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/visiteur/logo-pp/" . $IDV . ".gif");
        $result = $result && @unlink("/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/visiteur/logo-vo/" . $IDV . ".gif");
        return $result;
    }

    /*
      do the copy of images
      The parameters are :
      - the type of copy (society, product)
      - the sourceId (from)
      - the desId (to) ( eg. new product id )
     */

    function copy_images($type, $sourceId, $desId) {
        include_once("/home/dirind/www/" . Application::getSiteName() . "/restricted/FicheSociete_Utils.func.php");

        // Trace
        $siteName = Application::getSiteId();
        if (!empty($this->_idSoc))
            _traceComparaisonMessage($siteName, $this->_idSoc, __FUNCTION__);


        $cmd = array();
        switch ($type) {
            case 'societe': {
                    $ext_vo = get_photo_extension(Application::getSiteName(), Application::getSiteId(), "logo-vo", "L" . $sourceId);
                    $chemin = "/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/logo-";
                    $cmd[] = "cp -a " . $chemin . "vo/L" . $sourceId . "." . $ext_vo . " " . $chemin . "vo/L" . $desId . "." . $ext_vo;
                    $cmd[] = "cp -a " . $chemin . "fo/L" . $sourceId . "." . $ext_vo . " " . $chemin . "fo/L" . $desId . "." . $ext_vo;
                    $cmd[] = "cp -a " . $chemin . "g/L" . $sourceId . ".gif " . $chemin . "g/L" . $desId . ".gif";
                    $cmd[] = "cp -a " . $chemin . "p/L" . $sourceId . ".gif " . $chemin . "p/L" . $desId . ".gif";
                    $cmd[] = "cp -a " . $chemin . "pp/L" . $sourceId . ".gif " . $chemin . "pp/L" . $desId . ".gif";
                    break;
                }
        }

        // Appel à la méthod d'exécution
        self::_executeCommands($cmd, $this->_idSoc);
    }

    /**
     * Copie d'une image
     * @param string $src SOURCE
     * @param string $dest DESTINATION
     */
    function copy_image($src, $dest) {
        $siteName = Application::getSiteId();
        if (!empty($this->_idSoc))
            _traceComparaisonMessage($siteName, $this->_idSoc, __FUNCTION__);

        $cmd = array();

        $cmd[] = "cp -a " . $src . " " . $dest;

        // Appel à la méthod d'exécution
        self::_executeCommands($cmd, $this->_idSoc);
    }

    //La possibilité de conserver les miniatures "pp" a été rajoutée pour afficher la vignette dans la page
    //de stats
    function remove_images($type, $sourceId, $conservePP = false) {
        include_once("/home/dirind/www/" . Application::getSiteName() . "/restricted/FicheSociete_Utils.func.php");

        $siteName = Application::getSiteId();
        if (!empty($this->_idSoc))
            _traceComparaisonMessage($siteName, $this->_idSoc, __FUNCTION__);

        $cmd = array();

        switch ($type) {
            case 'societe': {
                    $ext_vo = get_photo_extension(Application::getSiteName(), Application::getSiteId(), "logo-vo", "L" . $sourceId);
                    $chemin = "/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . "/logo-";
                    $cmd[] = "rm -f " . $chemin . "vo/L" . $sourceId . "." . $ext_vo;
                    $cmd[] = "rm -f " . $chemin . "fo/L" . $sourceId . "." . $ext_vo;
                    $cmd[] = "rm -f " . $chemin . "g/L" . $sourceId . ".gif";
                    $cmd[] = "rm -f " . $chemin . "p/L" . $sourceId . ".gif";
                    $cmd[] = "rm -f " . $chemin . "pp/L" . $sourceId . ".gif";
                    break;
                }
        }

        // Execution de la liste de commandes
        self::_executeCommands($cmd, $this->_idSoc);
    }

    /**
     * Fonction interne pour exécutin des commandes Shell
     *
     * @param array $cmdArray Le tableau des commandes shell
     */
    private static function _executeCommands($cmdArray, $_idSoc) {

        $siteName = Application::getSiteId();

        if (empty($cmdArray)) {
            if (!empty($_idSoc)) {
                _traceComparaisonMessage(
                        $siteName, $_idSoc, __FUNCTION__ . " : tableau de commande à exécuter vide : Erreur, pas de traitement image");
            }
            return;
        }

        // Execution de la liste de commandes
        foreach ($cmdArray as $commande) {

            echo "\n<!-- commande: " . $commande . " -->";

            $resultCode = 0;

            if (!empty($_idSoc)) {
                $msg = __FUNCTION__;
                $msg += " : execution de '";
                $msg += $commande;
                $msg += "'...";
                _traceComparaisonMessage($siteName, $_idSoc, $msg);
            }


            passthru($commande, $resultCode);

            if (!empty($_idSoc)) {
                $msg = __FUNCTION__;
                $msg += " : execution de '";
                $msg += $commande;
                $msg += "', résultat = '";
                $msg += $resultCode;
                $msg += "'";
                _traceComparaisonMessage($siteName, $_idSoc, $msg);
            }
            echo "<!-- réponse: " . $resultCode . " -->";
        }
    }

    /**
     * Suppression d'une image source
     *
     * @param unknown_type $src
     */
    function remove_image($src) {

        $siteName = Application::getSiteId();
        if (!empty($this->_idSoc))
            _traceComparaisonMessage($siteName, $this->_idSoc, __FUNCTION__);

        $cmd = array();

        $cmd[] = "rm -f " . $src;


        // Execution du tableau de commandes
        self::_executeCommands($cmd, $this->_idSoc);
    }

    /*
      do the copy of video ( use the id of videoProduit table )
      The parameters are :
      - the sourceId (from)
      - the desId (to)
      - the $extVO
     */

    function copy_video($sourceId, $desId, $extVO) {

        $siteName = Application::getSiteId();
        if (!empty($this->_idSoc))
            _traceComparaisonMessage($siteName, $this->_idSoc, __FUNCTION__);

        $cmd = array();

        $chemin = "/home/dirind/www/" . Application::getSiteName() . "/video_" . Application::getSiteId() . "/video-";
        $cmd[] = "cp -a " . $chemin . "vo/" . $sourceId . "." . $extVO . " " . $chemin . "vo/" . $desId . "." . $extVO;
        $cmd[] = "cp -a " . $chemin . "flv/" . $sourceId . ".flv " . $chemin . "flv/" . $desId . ".flv";

        // Execution du tableau de commandes
        self::_executeCommands($cmd, $this->_idSoc);
    }

}

?>
