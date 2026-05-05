<?php
// Dépendance à LogAnalyzer.
require_once('/home/dirind/www/' . $SITE_NAME . '/lib/LogAnalyzer/logAnalyzer.inc.php');

/**
 * Classe pour le traitement et l'envoi par ftp des fichiers log de apache.
 */
class FtpApacheLog {

    /**
     * Chemin du répertoire contenant les logs à traiter
     *
     * @var string
     */
    var $src_dir = "/var/log/apache2";

    /**
     * Adresse du serveur FTP ou on transmet les logs traités
     *
     * @var string
     */
    var $ftp_server = '88.191.48.175';

    /**
     * Nom d'utilisateur ftp
     *
     * @var string
     */
    var $ftp_user_name = 'directindustry';

    /**
     * Mot de passe ftp
     *
     * @var string
     */
    var $ftp_user_pass = 'gaid+Tuims2$';

    /**
     * Répertoire de destination des fichiers log "access" sur le serveur FTP
     *
     * @var string
     */
    var $dest_access_log = 'in/logs/';

    /**
     * Répertoire de destination des fichiers log "bot" sur le serveur FTP
     *
     * @var string
     */
    var $dest_bot_log ='in/logs/bots/';

    /**
     * nom d'hote du serveur sur lequel le script est executé
     *
     * @var string
     */
    var $host_name;

    /**
     * tableau des paths de tout les fichiers dans $this->scr_dir
     *
     * @var string
     */
    var $files_tab;

    /**
     * Connection FTP vers le serveur de dépot des fichier
     *
     * @var resource
     */
    var $conn_id;

    /**
     * nom du site pour filtre des logs
     *
     * @var string
     * @deprecated
     */
    var $filtre_site;

    /**
     * Identifiant du portail (di, ae, ne...)
     *
     * @var string
     */
    var $id_site;

    /**
     * Chemin absolu du fichier xml de configuration de LogAnalyzer
     * @see LogAnalyzer
     *
     * @var string
     */
    var $logAnalyzerConfigFile;

    /**
     * Constructeur de la classe. Les paramètres
     *
     * @param string $site Portail sur lequel on est
     * @return FtpApacheLog
     */
    function FtpApacheLog($site, $src_dir=null, $ftp_serveur=null, $ftp_user_name=null, $ftp_user_pass=null){
        exec('hostname', $host_name);
        $this->host_name = $host_name[0];
        $this->id_site = $site;
        if (!is_null($src_dir)) {
        	$this->src_dir = $src_dir;
        }
        if (!is_null($ftp_serveur)) {
        	$this->ftp_serveur = $ftp_serveur;
        }
        if (!is_null($ftp_user_name)) {
        	$this->ftp_user_name = $ftp_user_name;
        }
        if (!is_null($ftp_user_pass)) {
        	$this->ftp_user_pass = $ftp_user_pass;
        }
        // récupération de la liste des fichiers du rep source
        $this->files_tab = $this->buildTree();
    }

	/**
	 * Getter de src_dir
	 *
	 * @return String
	 */
	function getSrcDir() {
		return $this->src_dir;
	}
	/**
	 * Setter de src_dir
	 *
	 * @param String
	 */
	function setSrcDir($src_dir) {
		$this->src_dir = $src_dir;
	}
	/**
	 * Getter de ftp_server
	 *
	 * @return String
	 */
	function getFtpServer() {
		return $this->ftp_server;
	}
	/**
	 * Setter de ftp_server
	 *
	 * @param String
	 */
	function setFtpServer($ftp_server) {
		$this->ftp_server = $ftp_server;
	}
	/**
	 * Getter de ftp_user_name
	 *
	 * @return String
	 */
	function getFtpUserName() {
		return $this->ftp_user_name;
	}
	/**
	 * Setter de ftp_user_name
	 *
	 * @param String
	 */
	function setFtpUserName($ftp_user_name) {
		$this->ftp_user_name = $ftp_user_name;
	}
	/**
	 * Getter de ftp_user_pass
	 *
	 * @return String
	 */
	function getFtpUserPass() {
		return $this->ftp_user_pass;
	}
	/**
	 * Setter de ftp_user_pass
	 *
	 * @param String
	 */
	function setFtpUserPass($ftp_user_pass) {
		$this->ftp_user_pass = $ftp_user_pass;
	}
	/**
	 * Getter de dest_access_log
	 *
	 * @return String
	 */
	function getDestAccessLog() {
		return $this->dest_access_log;
	}
	/**
	 * Setter de dest_access_log
	 *
	 * @param String
	 */
	function setDestAccessLog($dest_access_log) {
		$this->dest_access_log = $dest_access_log;
	}
	/**
	 * Getter de dest_bot_log
	 *
	 * @return String
	 */
	function getDestBotLog() {
		return $this->dest_bot_log;
	}
	/**
	 * Setter de dest_bot_log
	 *
	 * @param String
	 */
	function setDestBotLog($dest_bot_log) {
		$this->dest_bot_log = $dest_bot_log;
	}

    /**
    * Parcours un dossier récursivement et retourne un tableau contenant le
    * chemin complet de tous les fichiers (et éventuellement des répertoires) contenus
    *
    * @param string $dir Chemin du repertoire à parcourir
    * @return array Tableau des fichiers contenus
    */
    function buildTree($dir=''){
        if (empty($dir)) {
            $dir = $this->src_dir;
        }
        $handle = opendir($dir);
        while(false !== ($readdir = readdir($handle))){
            if($readdir != '.' && $readdir != '..'){
                $path = $dir.'/'.$readdir;
                if (is_file($path)) {
                    $output[] = $path;
                } elseif (is_dir($path)) {
                    $output[] = $path.'/';
                    $output = array_merge($output, $this->buildTree($path));
                }
            }
        }
        closedir($handle);
        return $output;
    }

    /**
    * Retourne un tableau des chemins complets des fichiers dont le nom contient 'access_log.'
    * et ne contiennent pas 'gz'.
    * Le fichier de log le plus récent (du jour normalement) est exclu.
    *
    * @param array $tab path des fichiers à filtrer
    * @return array
    */
    function getAccessLog($tab='') {
        if (empty($tab)) {
            $tab =  $this->files_tab;
        }

        var_dump($tab);

        $retour = array();
        $max_ts = 0; // timestamp le plus récent pour exclure le log du jour
        foreach ($tab AS $i=>$file_name) {
            $pos = mb_strpos($file_name, 'access_log.', 0, PROJECT_CHARSET);
            $gz = mb_strpos($file_name, 'gz', 0, PROJECT_CHARSET);
            if ($pos !== false && $gz === false) {
                $ts = mb_substr($file_name, mb_strrpos($file_name, '.', 0, PROJECT_CHARSET)+1, NULL, PROJECT_CHARSET);
                if( $ts > $max_ts )
                $max_ts = $ts;
                $retour[$ts] = $file_name;
            }
        }
        if (isset($max_ts)) {
            unset($retour[$max_ts]);
        }
        return $retour;
    }

    /**
    * Retourne un tableau des chemins complets des fichiers dont le nom contient 'bot_.'
    * et ne contiennent pas 'gz'
    *
    * @param array $tab path des fichiers à filtrer
    * @return array
    */
    function getBotLog($tab='') {
        if (empty($tab)) {
            $tab = $this->files_tab;
        }
        $retour = array();
        foreach($tab AS $i=>$file_name){
            $pos = mb_strpos($file_name, 'bot_log', 0, PROJECT_CHARSET);
            $gz = mb_strpos($file_name, 'gz', 0, PROJECT_CHARSET);
            if($pos !== false && $gz === false){
                $retour[] = $file_name;
            }
        }
        return $retour;
    }

    /**
    * Compresse les fichiers passés en param en .gz avec gzip.
    *
    * @param array $tab Path des fichiers à traiter
    * @return array Le tableau des nouveaux path
    */
    function gzip(&$tab) {
        $output = array();

        echo "\nCompression des fichiers : \n";

        foreach($tab AS $i=>$file_name){
            $cmd = "gzip -f $file_name; ";

            echo "\t".$cmd;

            //passthru($cmd,$ret);
            exec($cmd,$output,$ret);

            echo '    '.$ret."\n";

            $tab[$i] = $file_name.'.gz';
        }
        return $tab;
    }

    /**
    * Renomme les fichiers du tableau passé en param en prefixant de
    * id_site_DATE_NomMachine[type]
    *
    * @param array $tab Path des fichiers à traiter.
    * @param string $type Type des fichier qu'on renomme (concaténé au nom d'hote)
    */
    function renameAll(&$tab,$type) {
        echo "\nRenommage des fichiers :\n";

        foreach($tab AS $i=>$file_name){
            $orig_name = mb_substr($file_name, mb_strrpos($file_name, '/', 0, PROJECT_CHARSET)+1, NULL, PROJECT_CHARSET);
            $decoupe_file = explode(".",$orig_name);
            $time_file = $decoupe_file[1];
            $tmp_name = $this->id_site."_".date("Ymd",$time_file)."_".$this->host_name.$type;
            $new_file_name = str_replace($orig_name,$tmp_name,$tab[$i]);
            $cmd = "mv $file_name $new_file_name";

            echo "\t$cmd";

            passthru($cmd,$ret);

            echo '    '.$ret."\n";

            $tab[$i] = $new_file_name;
        }
        return $tab;
    }

    /**
     * Copie les fichier envoyé dans le tableau en paramètre avec le préfixe $pfx
     *
     * @param array $tab Paths des fichiers à copier
     * @param string $pfx Préfixe a ajouter aux noms de fichiers
     * @return array Paths des fichiers copiés.
     */
    function copy($tab, $pfx='apos_') {
        echo "\nCopy des fichiers avec le préfixe: $pfx\n";

        $ar_result = array();
        foreach($tab AS $i=>$file_name){
            $tmp_name = mb_substr($file_name, mb_strrpos($file_name, '/', 0, PROJECT_CHARSET)+1, NULL, PROJECT_CHARSET);
            $fname = str_replace($tmp_name, $pfx.$tmp_name, $file_name);
            $ar_result[] = $fname;

            echo "\tCopy $file_name => $fname:";
            if (copy($file_name, $fname)) {
                echo "[OK]\n";
            }
            else {
                echo "[!!!FAILED!!!]\n";
            }
        }

        return $ar_result;
    }

    /**
     * Filtre les lignes contenant $filter (variable locale) dans chaque fichier du tableau
     * et les mets dans un nouveau fichier de même nom, prefixer par $pfx.
     *
     * @param array $tab Path des fichier à analyser
     * @param string $pfx Préfixe à ajouter au fichier filtré
     * @return array tableau des fichiers filtrés
     * @deprecated On ne filtre plus les fichiers de log. Voir FtpApacheLog::copy()
     */
    function grep($tab, $pfx='apos_') {

        // On ne filtre plus les logs, on renvoit tout. L'opération de borne donc à faire
        // une simple copie... Fonction originale gardé ci-dessous pour mémoire..
        return $this->copy($tab, $pfx);
        die();

        // -- fonction originale dans laquelle on ne passe plus --

        // on filtre sur les visiteurs google et/ou googlebot
        // plus de filtre specifique directindustry
        // on ne filtre meme plus sur google pour avoir les autres robots aussi
        // $filter = ".*google";

        $filter = ".*";

        echo "\nFiltrage des fichiers sur '$filter'\n";

        $ar_result = array();
        foreach($tab AS $i=>$file_name) {
            $tmp_name = mb_substr($file_name, mb_strrpos($file_name, '/', 0, PROJECT_CHARSET)+1, NULL, PROJECT_CHARSET);
            $fname = str_replace($tmp_name, $pfx.$tmp_name, $file_name);
            $ar_result[] = $fname;
            $cmd = 'grep -i "'.$filter.'" '.$file_name.' > '.$fname;

            echo "\t$cmd";

            passthru($cmd,$ret);

            echo '    '.$ret."\n";
        }

        return $ar_result;
    }

    /**
     * Supprime les fichiers dont le chemin est passé en params
     *
     * @params array $tab tableau des fichiers à supprimer
     */
    function rm($tab){

        echo "\nSuppression des fichiers :\n";

        foreach($tab AS $i=>$file_name){
            $cmd = 'rm '.$file_name;

            echo "\t$cmd";

            passthru($cmd,$ret);

            echo '    '.$ret."\n";
        }
    }

    /**
    * Conserve les 7 dernières archives gz 'access_log.' et 'bot_log.'
    * selon le filtre passé en param, et supprime les autres .gz de ces
    * fichiers.
    *
    * @param string $filtre Filtre ('access' ou 'bot') des fichiers à traiter
    * @return array Le path des fichiers qui ont été conservés.
    */
    function cleanSrcDir($filtre) {
        $retour = array();
        $ar_tmp = array();
        $new_files_tab = $this->buildTree();

        echo "\nNettoyage des archives :\n";

        foreach( $new_files_tab AS $i=>$file_name ){
            $pos = mb_strpos($file_name, $filtre, 0, PROJECT_CHARSET);
            $gz = mb_strpos($file_name, '.gz', 0, PROJECT_CHARSET);

            if( $pos !== false && $gz !== false ){
                $tmp_name = mb_substr($file_name, mb_strrpos($file_name, '/', 0, PROJECT_CHARSET)+1, NULL, PROJECT_CHARSET);
                $ts = str_replace(array($filtre,'.gz'),'',$tmp_name);
                if(mb_strlen($ts, PROJECT_CHARSET)>7) // si c un timestamp il y a au moins 7 char
                $ar_tmp[$ts] = $file_name;

            }
        }
        ksort($ar_tmp);
        $nb = count($ar_tmp)-7;
        $i = 0;
        foreach ($ar_tmp AS $ts=>$path) {
            if ($i++<$nb) {
                $cmd = 'rm '.$path;

                echo "\t$i\t\t$cmd";

                passthru($cmd,$ret);

                echo '    '.$ret."\n";

            }
            else {
                $retour[] = $path;
            }
        }

        if ($nb>0) {
            echo "\t\t\ton a supprimer ".$nb." fichiers \n";
        }
        else {
            echo "Aucun fichier supprimer pour le filtre '$filtre'\n";
        }

        return $retour;
    }

    /**
    * Upload les fichiers passés en param sur le serveur ftp.
    *
    * @param array $tab Path des fichiers à traiter
    * @param string $dest Repertoire de destination
    */
    function upload($tab, $dest=null) {

        echo "\nUpload des fichiers : \n";

		if(is_null($dest)) $dest = $this->dest_access_log;
        foreach($tab AS $i=>$file_name){
            $tmp_name = mb_substr($file_name, mb_strrpos($file_name, '/', 0, PROJECT_CHARSET)+1, NULL, PROJECT_CHARSET);
            $dest_name = $dest.$tmp_name;

            echo "\t$file_name  --> $dest_name";

            // Chargement des fichiers
            $upload = ftp_put($this->conn_id, $dest_name, $file_name, FTP_BINARY);

            if ($upload) {
                echo "  ok\n";
            }
            else {
                echo "   failed!\n";
            }

        }

    }

    /**
     * Connection au serveur FTP.
     *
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
     *
     * @return boolean
     */
    function close_connection(){
        // Fermeture du flux FTP
        return ftp_close($this->conn_id);
    }

    /**
     * Setter pour FtpApacheLog::logAnalyzerConfigFile
     *
     * @param string $filePath Chemin absolu du fichier de configuration de LogAnalyzer
     * @public
     */
    function setLogAnalyzerConfigFile($filePath) {
        $this->logAnalyzerConfigFile = $filePath;
    }

    /**
     * Getter pour FtpApacheLog::logAnalyzerConfigFile
     *
     * @return string Chemin absolu du fichier de configuration de LogAnalyzer
     * @public
     */
    function getLogAnalyzerConfigFile() {
        return $this->logAnalyzerConfigFile;
    }

    /**
     * Lance l'analyse avec LogAnalyzer des fichiers de log passé dans le tableau en paramètre.
     *
     * L'analyse n'est lancée que si un fichier de configuration existe pour LogAnalyzer
     * (@see FtpApacheLog::setLogAnalyzerConfigFile)
     *
     * @param array $paths Chemins absolus des fichiers à analyser
     * @public
     */
    function analyze($paths) {
        echo "\nAnalyse des fichier avec LogAnalyzer (configuration =>  $this->logAnalyzerConfigFile: \n";
        if (!empty($this->logAnalyzerConfigFile) AND file_exists($this->logAnalyzerConfigFile)) {
            $analyzer = new LogAnalyzer($this->logAnalyzerConfigFile);
            // On lance une analyse par fichier de log...
            foreach ($paths as $fileNumber => $filePath) {
                echo "\tAnalyse de " . $filePath . "\n";
                $analyzer->setInputFile($filePath);

                // Output des données en phase de codage pour vérification
                $analyzer->setResultDirXml('/tmp/');
                $analyzer->setResultFileNameXml(basename($filePath) . 'Result.xml');
                $analyzer->setXmlOutput(true);

                $analyzer->parseFile();
            }
        }
    }
}
?>
