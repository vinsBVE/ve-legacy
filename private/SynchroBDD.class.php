<?php

/**
 * Classe de synchronisation de table
 * entre les differents serveurs
 *
 */

class SynchroBDD{

    /**
     * array tableau des serveurs
     * "destination" et "origine"
     */
    private $tabSrv;

    /**
     * nom de la table a synchroniser
     * string
     */
    private $nomTable;

    /**
     * nom de la base contenant la table
     * string
     */
    private $nomBdd;

    public function __construct(){

    }

    /**
     * verifie que le type de serveur est bien origine ou destination
     *
     * @param string $type
     *
     * @return boolean
     */
    public function isGoodTypeSrv($type){

        //on est key insensitive
        $type = mb_strtolower($type, PROJECT_CHARSET);

        if($type == "origine" || $type == "destination"){
            return true;
        }
        else{
            return false;
        }
    }

    /**
     * change le nom du serveur Origine ou Destination
     *
     * @param string $typeSrv ("origine", "destination")
     * @param string $val
     * @return boolean
     */
    public function setSrv($typeSrv,$val){
        if(!$this->isGoodTypeSrv($typeSrv)){
            return false;
        }
        else{
            $this->tabSrv[mb_strtolower($typeSrv, PROJECT_CHARSET)] = $val;
        }
    }

    /**
     * accesseur de tabSrv
     *
     * @param string typeSrv
     *
     * @return string ou false si il y a eu une erreur
     */
    public function getSrv($typeSrv){
        if($this->isGoodTypeSrv($typeSrv)){
            return $this->tabSrv[mb_strtolower($typeSrv, PROJECT_CHARSET)];
        }
        else{
            return false;
        }
    }

    /**
     * modifie la valeur de nomTable
     *
     * @param string val
     */
    public function setNomTable($val){
        $this->nomTable = $val;
    }

    /**
     * Accesseur a nomTable
     *
     * @return string
     */
    public function getNomTable(){
        return $this->nomTable;
    }

    /**
     * modifie la valeur de nomBdd
     *
     * @param string type
     * @param string val
     */
    public function setNomBdd($type,$val){
        if($this->isGoodTypeSrv($type)){
            $this->nomBdd[mb_strtolower($type, PROJECT_CHARSET)] = $val;
        }
        else{
            return false;
        }
    }

    /**
     * Accesseur a nomBDD
     *
     * @param string type
     *
     * @return string
     */
    public function getNomBDD($type){
        if($this->isGoodTypeSrv($type)){
            return $this->nomBdd[mb_strtolower($type, PROJECT_CHARSET)];
        }
        else{
            return false;
        }
    }

    /**
     * Construit la commande de dump.
     *
     * @param string  $context Contexte d'application.
     *
     * @return string
     */
    private function _constructionCmd($context)
    {
        $cmd = "";
        $passBatch = self::getUserPassword($context);

        //il manque un des serveurs => on ne fait rien
        if(!$this->getSrv("Origine") || !$this->getSrv("Destination") || !$this->getNomBDD("Origine") || !$this->getNomBDD("Destination") || !$this->getNomTable()) {
            return FALSE;
        } else {
            $cmd = 'mysql -h' . $this->getSrv("Origine") . ' -ubatch_php -p' . $passBatch . ' -e "SET FOREIGN_KEY_CHECKS = 0; delete from ' . $this->getNomBDD("Destination") .'.' . $this->getNomTable() .'; insert into ' . $this->getNomBDD("Destination") .'.' . $this->getNomTable() .' select * from ' . $this->getNomBDD("Origine") . '.' . $this->getNomTable() .'; SET FOREIGN_KEY_CHECKS = 1;"';
            return $cmd;
        }
    }

    /**
     * Execute le dump.
     *
     * @param boolean $sortie  Définit si on affiche la sortie.
     * @param string  $context Contexte d'application.
     *
     * @return array
     */
    public function executeDump($sortie = FALSE, $context = CONTEXT)
    {
        //construction de la commande
        $cmd = $this->_constructionCmd($context);

        //on fait un echo s'il est demande
        if ($sortie) {
            echo $cmd . "\n";
        }

        //on execute la commande
        if ($cmd) {
            exec($cmd,$retour);
            return $retour;
        } else {
            return FALSE;
        }
    }

    /**
     * Récupère le mot de passe de l'utilisateur mysql "batch_php".
     * @param string $context Context de l'application.
     *
     * @return string
     */
    public static function getUserPassword($context)
    {
        /**
         * Mot de passe du l'user mysql batch_php.
         *
         * dev: ebe8f2bf8efe8a6ef3195ad591cf1af2
         * preprod: 7330553094ed5127524f3847fed69b91
         * prod: 2486b18024c7dd2c4da1dab1918e881b
         */
        switch ($context) {
            case 'DEV':
                $passBatch = "ebe8f2bf8efe8a6ef3195ad591cf1af2";
                break;
            default: // PROD
                $passBatch = "{{batchPhpPassword}}";
                break;
        }

        return $passBatch;
    }

}

?>
