<?php
/**
 * Classe pour la récupération par ftp des fichiers de graphes suivi référencement générés sur le serveur aposition.
 */
class FtpGraphAposition {

    /**
     * Adresse du serveur FTP ou on récupére les logs traités
     * @var string
     */
    var $ftp_server = '88.191.48.175';

    /**
     * Nom d'utilisateur ftp
     * @var string
     */
    var $ftp_user_name = 'directindustry';

    /**
     * Mot de passe ftp
     * @var string
     */
    var $ftp_user_pass = 'gaid+Tuims2$';

    /**
     * Répertoire de destination des fichiers graphes récuperés sur le serveur FTP
     * @var string
     */
    var $dest_dir;

    /**
     * Chemin du répertoire contenant les graphs sur le serveur ftp
     * @var string
     */
    var $distant_dir;

    /**
     * Connection FTP vers le serveur de récupération des fichiers
     * @var resource
     */
    var $conn_id;

    /**
     * Constructeur de la classe. Les paramètres
     * @param string $dest_dir répertoire de destination des graphes (serveur di)
     * @param string $distant_dir répertoire source des graphes (serveur aposition) 
     * @return FtpApacheLog
     */
    function FtpGraphAposition($dest_dir,$distant_dir){
        $this->dest_dir = $dest_dir;
        $this->distant_dir = $distant_dir;
        // récupération de la liste des fichiers du rep source
        //$this->files_tab = $this->buildTree();
    }

    /**
    * Download les fichiers passés en param depuis le serveur ftp.
    * @param array $tab Path des fichiers à traiter
    * @param string $dest Repertoire de destination
    */
    function download($name,$complete_dir="") {
        echo "\ndownload des fichiers : \n";
        if(!is_dir($this->dest_dir.$complete_dir)){
            mkdir($this->dest_dir.$complete_dir);
        }
        $local_file = $this->dest_dir.$complete_dir.$name;
        $server_file = $this->distant_dir.$name;
        echo "\t$server_file  --> $local_file";
        // Chargement des fichiers
        if (ftp_get($this->conn_id, $local_file, $server_file, FTP_BINARY)) {
            echo "Successfully written to $local_file<br/>\n";
        } 
        else {
            echo "There was a problem<br/>\n";
        }
    }
    
    /**
     * Changement du répertoire courant de destination (sur di)
     * @param le répertoire de destination
     */
    function setLocalDir($new_dir){
        $this->dest_dir=$new_dir;
    }
    
    /**
     * Changement du répertoire courant sur le serveur aposition
     * @param le répertoire distant sur le serveur aposition
     */
    function change_dir($new_dir){
        if (ftp_chdir($this->conn_id, $new_dir)) {
            echo "Current directory is now: " . ftp_pwd($this->conn_id) . "<br/>\n";
        } 
        else {
            echo "Couldn't change directory<br/>\n";
        }
    }

    /**
     * Connection au serveur FTP.
     * @return boolean
     */
    function connect(){
        // Mise en place d'une connexion basique
        $this->conn_id = ftp_connect($this->ftp_server)
        or trigger_error("Connexion impossible au serveur $ftp_server", E_USER_ERROR);
        // Identification avec un nom d'utilisateur et un mot de passe
        $login_result = ftp_login($this->conn_id, $this->ftp_user_name, $this->ftp_user_pass)
        or trigger_error("login / password invalide pour $ftp_server", E_USER_ERROR);
        return $login_result;
    }

    /**
     * Ferme la connexion FTP
     * @return boolean
     */
    function close_connection(){
        // Fermeture du flux FTP
        return ftp_close($this->conn_id);
    }
}?>
