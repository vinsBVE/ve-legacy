<?php
include_once ("PopMail_mimeDecode.class.php");

/**
 * @addtotheme mailerror
 * @section mail2db
 * Classe destinée à représenter un mail (pour le script mail2db.php à la base)
 *
 * constante de classe et propriété public static ne change pas d'un mail sur l'autre
 * et sont soit defini une fois pour toutes ou initialisés en debut du script utilisant la classe (mail2db)
 */
class MailVE {

    /**
     * le SITE_ID ne change pas pour cette utilisation
     */
    const SITE_ID = 'di';

    /**
     * le SITE_LABEL ne change pas pour cette utilisation
     */
    const SITE_LABEL = "DirectIndustry";

    /**
     * repertoire de travail spécifique pour les tests
     */
    const TEST_PATH = "/tests/unitaires/testMailError";

    /**
     * repertoire de travail.
     */
    public static $PATH_TO_MAILDIR = "/var/mail/virtual/directindustry.com/mail.error/";

    /**
     * repertoire de travail.
     */
    public static $SUB_MAIL_DIR = "new";

    /**
     * répertoire de destination après traitement.
     */
    public static $UNKNOWED_MAIL_DIR = "/var/mail/virtual/unknowedMailError/";

    /**
     * répertoire de destination après traitement.
     */
    public static $NOERROR_MAIL_DIR = "/var/mail/virtual/noerrorMail/";

    /**
     * répertoire de destination après traitement.
     */
    public static $REQUEST_REPLY_MAIL_DIR = "/var/mail/virtual/directindustry.com/request-reply/new/";

    /**
     * Définition d'un repertoire necessaire lors de l'execution en test de RequestResponseMail->isRequestReply()
     */
    public static $REQUEST_REPLY_TEST_DIR = null;

    /**
     * Path du fichier de lock.
     */
    public static $LOCK_FILE_PATH = '/var/log/mail2db.lock';

    /**
     * Nom du fichier de log du jour.
     */
    public static $LOG_FILE;

    /**
     * Path du repertoire de log.
     */
    //public static $BASE_LOG_PATH = '/var/log/'; // changement pour pouvoir y accéder par apache
    //public static $BASE_LOG_PATH = '/home/dirind/www/www/logs/';
    public static $BASE_LOG_PATH = "/home/dirind/www/logs/di/www/Weekly/";

    /**
     * indique le contexte d'éxécution, par exemple TEST, debug (rien = prod)
     */
    public static $debug = '';

    /**
     * SITE_NAME devx en dev, www en prod.
     */
    public static $siteName = 'www';

    /**
     * Contenu complet du mail sous la forme d'une chaine
     */
    protected $logTxt;

    /**
     * Object(stdClass)  la structure du mail telle qu'elle est renvoyée par Mail_mimeDecode::decode().
     */
    protected $structure;

    /**
     * String chaine xml decrivant la structure telle qu'elle est renvoyée par Mail_mimeDecode::getXML().
     */
    protected $xml;

    /**
     * the arguments required for Mail::send()
     */
    protected $arSend;

    /**
     * paramètres de l'objet, essentiellement ceux de Mail_mimeDecode.
     */
    protected $param;

    /**
     * Object Mail_mimeDecode
     * Object PopMail_mimeDecode avec _boundarySplit surchargé pour cause de bug
     */
    protected $objDecode;

    /**
     * Info capturées par la regExp destinée a detecter une demande
     * lors de la constitution du $log_txt (input pour le decodage) dans fetch().
     */
    protected $demande;

    /**
     * Tableau des lib de header qu'on essaye de récupérer par nous même (eregi)
     * qd on constitue le $log_txt dans la méthode fetch()
     */
    protected $toExtract;


    /**
     * Instance unique (singleton) pour etre sur d'avoir les même param partout
     * et de modifier les bons.
     */
    private static $instance;


	/*
	 * Protected attributes need an accessor to be read...
	 */
	public function getdemande() { return($this->demande); }


    public static function getInstance(){
        if(!is_object(self::$instance))
            self::$instance = new MailVE();
        return self::$instance;
    }

    /**
     *
     */
    protected function __construct() {
        $this->toExtract = array(
            "Action",
            "Diagnostic-Code",
            "From",
            "Subject",
            "Content-Description",
            "Date",
            "To",
            "X-Original-To",
            "Reply-To",
            "References",
            "Cc",
            "Bcc",
            "Cci"
            );
            self::$siteName = Application::getSiteName();
    }
    /**
     *
     */
    public function fetchByInput($input){
        $this->structure = null;
        $this->xml = null;
        $this->arSend = null;
        $this->demande = null;
        $this->alternatives = array();
        if(!empty($this->toExtract)){
            foreach ( $this->toExtract AS $lib ) {
                $search = mb_strtolower($lib, PROJECT_CHARSET);
                if(preg_match("/^" . $search . " ?: (.*)$/i",$input,$tok)) {
                    $this->alternatives[$search][] = trim($tok[1]);
                }
            }
        }
        // Les preg_match ici c pas mal l'idée on voit rapidement si c une demande
        // mais c exploité à 1,5% (juste pour squizer les autres tests de mail2db j-> traitement_mail())
        /*
        'from' => 'request@directindustry.com',
        'reply-to' => 'request-reply@directindustry.com',
        'content-description' => 'RequestID=2599732',
        */
        if(preg_match('/RequestID=([0-9]*)/',$input,$regs)){
            $this->demande = $regs;
        }
        if(preg_match('/fwd/i',$input,$regs)){
            $this->fwd = $input;
            // si on a un request-reply@... aussi
        }
        if( preg_match('/Dem=(3D|3D=)?\n?([0-9]+)(=?\n{1}>?\s*)?([0-9]*)/',$input,$regs)){
            $this->demande = $regs;
        }
        $this->logTxt = $input;
        $args['input'] = $input;
        $this->initDecodeParam($args);
        $this->objDecode = new PopMail_mimeDecode();
        return $input;

    }
    /**
     *
     */
    public function fetch($file) {
        $log_txt = "";
        $this->structure = null;
        $this->xml = null;
        $this->arSend = null;
        $this->demande = null;
        $this->alternatives = array();

        $mailHandle = fopen($file,"r");
        while (!feof($mailHandle)){
            $buffer = fgets($mailHandle, 4096);
            $log_txt .= $buffer;
            if(!empty($this->toExtract)){
                foreach ( $this->toExtract AS $lib ) {
                    $search = mb_strtolower($lib, PROJECT_CHARSET);
                    if(preg_match("/^" . $search . " ?: (.*)$/i",$buffer,$tok)) {
                        $this->alternatives[$search][] = trim($tok[1]);
                    }
                }
            }
            if(preg_match('/RequestID=([0-9]*)/',$buffer,$regs)){
                $this->demande = $regs;
            }
            if( preg_match('/Dem=(3D|3D=)?\n?([0-9]+)(=?\n{1}>?\s*)?([0-9]*)/',$buffer,$regs)){
                $this->demande = $regs;
            }
        }
        //      On a fini de lire le mail
        fclose($mailHandle);
        $this->logTxt = $log_txt;
        $args['input'] = $log_txt;

        $this->initDecodeParam($args);
        $this->objDecode = new PopMail_mimeDecode();
        return $log_txt;
    }

    /**
     * Retourne le contenu du mail (param input de Mail_mimeDecode)
     * ou false si il n'a pas été initialiser
     * @return mixed le contenu du mail (txt) ou false
     */
    public function getLogTxt(){
        if(empty($this->logTxt))return false;
        return $this->logTxt;
    }

    /**
     * initialise les param d'exec en fonction du tableau d'argument
     * (en theorie $argv passé par mail2db.php)
     */
    public static function initParam($arg){
        if(!empty($arg[1]))self::$debug = $arg[1];
        self::setErrorReporting();
        // En TEST repertoires spécifiques,
        // en mode 'debug' pas de déplacement donc valeur par defaut
        if(self::$debug=='TEST'){
        	echo(self::$siteName);
            self::$PATH_TO_MAILDIR = "/home/dirind/www/".self::$siteName.self::TEST_PATH."/mail2db/mail.error/";
            self::$UNKNOWED_MAIL_DIR = "/home/dirind/www/".self::$siteName.self::TEST_PATH."/mail2db/unknowedMailError/";
            self::$NOERROR_MAIL_DIR = "/home/dirind/www/".self::$siteName.self::TEST_PATH."/mail2db/noerrorMail/";
            //Chemin du fichier de lock, différent en mode debug pour pas bloquer le processus en prod
            self::$LOCK_FILE_PATH = "/home/dirind/www/".self::$siteName.self::TEST_PATH."/mail2db.lock";
            self::$REQUEST_REPLY_MAIL_DIR = "/home/dirind/www/".self::$siteName.self::TEST_PATH."/request-reply/new/";
            self::$REQUEST_REPLY_TEST_DIR = "/home/dirind/www/".self::$siteName.self::TEST_PATH."/request-reply-test/";
        }
        else{
            self::$LOCK_FILE_PATH = "/home/dirind/www/logs/mail2db.lock";
        }
        // on ne conserve les logs que sur 2 jours
        $ajd = date('z');
        self::$LOG_FILE = 'mail2db.'.$ajd.self::$debug.'.log';
    }

    /**
     * Set le niveau de reporting en fonction du contexte (prod,debug,test)
     */
    public static function setErrorReporting(){
        if(!empty(self::$debug)&& self::$debug!='TEST')
            error_reporting( E_ALL );
        else
            error_reporting( E_ALL ^ E_NOTICE );
    }

    /**
     * Initialisation des paramètres, essentiellement ceux de Mail_mimeDecode.
     *
     * @param array $args tableau d'argument pour la construction d'un objet Mail_mimeDecode
     */
    public function initDecodeParam($args='') {
        $this->params['include_bodies'] = true;
        $this->params['decode_bodies']  = true;
        $this->params['decode_headers'] = true;
        $this->params['crlf']           = "\r\n";

        if(!empty($args)) {
            foreach ( $args AS $k=>$v ) {
                $this->params[$k] = $v;
            }

        }
    }

    /**
     * Appel Mail_mimeDecode::decode(), pour initialiser $this->structure.
     * @return array
     */
    public function decode() {
        $this->structure = $this->objDecode->decode($this->params);
        return $this->structure;
    }

    /**
     * Accesseur pour $this->structure.
     * Appel $this->decode() si $this->structure est vide.
     * @return array
     */
    public function getStructure() {
        if( empty($this->structure) ) {
            $this->decode();
        }
        return $this->structure;
    }

    /**
     * Accesseur pour $this->xml.
     * initialise la ppté si elle est vide.
     * @param Input output of Mail_mimeDecode::decode
     * @return string
     */
    public function getXML($in) {
        if( empty($this->xml) ) {
            $this->xml = $this->objDecode->getXML($in);
        }
        return $this->xml;
    }

    /**
     * Accesseur pour $this->arSend.
     * initialise la ppté si elle est vide.
     * @return array
     */
    public function getSendArray() {
        if( empty($this->arSend) ) {
            $this->objDecode->getSendArray();
        }
        return $this->arSend;
    }

    /**
     * Retourne le tableau des parties incluses dans le mail principal
     * @return array
     */
    public function getParts() {
        if( empty($this->structure) ) {
            $this->getStructure();
        }
        return $this->structure->parts;
    }

    /**
     * On vérifie si on a bien un statut d'erreur selon les critères ErreurMailType.const.php $erreurs
     * Retourne true si une chaine marquant une erreur a été retrouvées dans le body des "parts" du message
     * false sinon.
     * @param array $arError
     * @return bolean
     */
    /*
     * on detecte pas d'erreur pour :
     * subject : "Message Delivery Failure"
     */
    public function haveError($arError='') {
        $haveError = false;
        $struct = $this->getStructure();
        if(isset($struct->body)){
            for ($i=0;$i<count($arError);$i++) {
                if (stristr(mb_strtolower($struct->body, PROJECT_CHARSET), mb_strtolower($arError[$i], PROJECT_CHARSET)) ) {
                    //echo 'haveError()-----------------'.$erreurs[$i]."\n";
                    $haveError = true;
                }
            }

        }
        // A ce stade si il n'y a toujours pas d'erreur détectée on continu la recherche
        if(!$haveError){
            $parts = $this->getParts();
            if(is_array($parts)) {
                foreach( $parts AS $part ) {
                    $buffer = $part->body;
                    for ($i=0;$i<count($arError);$i++) {
                        if (stristr(mb_strtolower($buffer, PROJECT_CHARSET), mb_strtolower($arError[$i], PROJECT_CHARSET)) ) {
                            //echo 'haveError()-----------------'.$erreurs[$i]."\n";
                            $haveError = true;
                        }
                    }
                }
            }
        }
        if(!$haveError){
            // Recherche infructueuse body et parts (pb de detection?) -> parcours l'input directement.
            $buffer = $this->logTxt;
            for ($i=0;$i<count($arError);$i++) {
                if (stristr(mb_strtolower($buffer, PROJECT_CHARSET), mb_strtolower($arError[$i], PROJECT_CHARSET)) ) {
                    //echo 'haveError()-----------------'.$erreurs[$i]."\n";
                    $haveError = true;
                }
            }

        }
        return $haveError;
    }

    public function getBody($struct=null, &$content=null, $i=0) {
        $i++;
        if(is_null($content)) $content = array();
        if(is_null($struct)){
            //echo "\n\n -- -- -- -- -- -- init \$structure : \n";
            $struct = $this->getStructure();
        }
        if ( isset($struct->body) ) {
            //echo "Body trouvé à $i : \n";
            $content[] = $struct->body;
        }
        if ( isset($struct->parts) ) {
            //echo "Part trouvé à $i : \n";
            $j=0;
            foreach( $struct->parts AS $part) {
                //echo "partie ".$j++."<br />\n";
                $this->getBody($part,$content, $i);
            }
        }
        return $content;
    }

    /**
     * retourne true si $needle est contenue dans la valeur du header correspondant a $k
     * la recherche est effectuée dans le header ppal puis dans ceux des parts
     */
    public function hasKeyValue($k, $needle) {
        $struct = $this->getStructure();
        //echo $needle."  dans $k\n";
        //echo $structure->headers[$k]."\n";
        if ( isset($struct->headers) && isset($structure->headers[$k]) && stristr($structure->headers[$k],$needle)!==false) {
            return true;
        }
        if ( isset($struct->parts) ) {
            foreach( $struct->parts AS $part) {
                //echo $part->headers[$k]."\n";
                if ( isset($part->headers) && isset($part->headers[$k]) && stristr($part->headers[$k],$needle)!==false) {
                    return true;
                }
            }
        }
        return false;
    }


   /**
    *
    *
    */
    public function getFromOrigine() {
        $arExtract = array('From');
        $r = $this->extractField($arExtract, true);
        if(empty($r['From'])){$r['From']=$this->alternatives['From'][0];}
        return $r['From'];
    }

    /**
     * Extrait du mail en cours les champs fournis en paramètre.
     * Si les champs donnés ne font pas partie de "headers",
     * on cherche à les obtenir des champs body sous la forme "$lib : VALEUR.....".
     * Pour se rapprocher de la logique de fonctionnement existant auparavant, on ecrasse,
     * par exemple pour un "From" c'est celui de la partie la plus imbriquée qui va rester (mail d'origine inclus),
     * et pas celui du mail ppal, et c'est ce qui nous interesse a priori, le mail d'origine qui a provoqué l'erreur.
     *
     * @popmodif TCC 27/09/2007 modif vu avec christophe campuzan on doit se baser sur le dernier mail
     * pour que le champ from to subject soit plus pertinents. (passage du paramètre $lookAtParts a false par defaut)
     *
     * @param array $toExtract libellé de param a extraire
     * @param bolean $lookAtParts est ce qu'on doit regarder dans les "parts"
     * @return array
     */
    public function extractField($toExtract=null, $lookAtParts = false) {
        $toExtract = empty($toExtract) ? $this->toExtract : $toExtract;
        $struct = $this->getStructure();
        // Pour chaque libellé de champs a rechercher
        foreach ( $toExtract AS $lib ) {
            //Si c un champ "headers"
            if ( isset($struct->headers[mb_strtolower($lib, PROJECT_CHARSET)]) ) {
                $extracted[$lib] = $struct->headers[mb_strtolower($lib, PROJECT_CHARSET)];
            }
            else{
                // Sinon on regarde dans le body
                $arBody = explode("\n",quoted_printable_decode($struct->body));
                $search = mb_strtolower($lib, PROJECT_CHARSET);
                foreach ( $arBody AS $line ) {
                    if(preg_match("/^" . $search . " ?: (.*)$/i",$line,$tok)) {
                        $extracted[$lib] = trim($tok[1]);
                    }
                }
            }
            // Si je dois regarder dans les parties incluses...
            if ( $lookAtParts ) {
                $i = 1;
                $parts = $this->getParts();
                if(is_array($parts)) {
                    // pour chaque "Parts" du mail
                    foreach ( $parts AS $part) {
                        //Si c un champ "headers"
                        if ( isset($part->headers[mb_strtolower($lib, PROJECT_CHARSET)]) ) {
                            $extracted[$lib] = $part->headers[mb_strtolower($lib, PROJECT_CHARSET)];
                        }
                        // Sinon on regarde dans le body
                        else {
                            $arBody = explode("\n",quoted_printable_decode($part->body));
                            $search = mb_strtolower($lib, PROJECT_CHARSET);
                            foreach ( $arBody AS $line ) {
                                if(preg_match("/^" . $search . " ?: (.*)$/i",$line,$tok)) {
                                    $extracted[$lib] = trim($tok[1]);
                                }
                            }
                        }

                    } // foreach $parts
                }
            } // if $lookAtParts
            if(empty($extracted[$lib])){
                // C'est qu'on a pas du detecter le body correctement
                // j'essaye de glaner l'info depuis le logTxt
                // je prend le premier ?
                //$extracted[$lib] = $this->alternatives[$lib][0];
                // le dernier ?
                //$extracted[$lib] = array_pop($this->alternatives[$lib]);
                // tous c mieu non ?
                $extracted[$lib] = @implode(' --/-- ',$this->alternatives[$lib]);
            }
        } // foreach $toExtract

        // Yoni : recherche dans le txtLog
		if ('' != $this->logTxt)
		{
			// on remplace les éventuels \n\r par des \n
			$log_txt = str_replace("\n\r", "\n", $this->logTxt);
			$A_logTxt_parts = explode("\n", $log_txt);
			/*
			 * log_txt contient les entetes du mail, du type 'From: .... \n To: .....'
			 * On parcourt donc les lignes, et on essai de voir si ce
			 * qui se trouve avant les ':' fait partie de l'info é extraire
			 */
			if(is_array($A_logTxt_parts)){
				foreach($A_logTxt_parts as $part){
					$A_sub_parts = explode(': ', $part);
					// Si l'information n'a pas déjà été extraite précédement dans un champ dédié
					if(in_array($A_sub_parts[0], $toExtract) && empty($extracted[$A_sub_parts[0]])){
						$extracted[$A_sub_parts[0]] = trim($A_sub_parts[1]);
						// On extrait les adresses mails de ces champs
						if('From' == $A_sub_parts[0] || 'To' == $A_sub_parts[0]){
							if(($pos_1 = mb_strpos($extracted[$A_sub_parts[0]], '<', 0, PROJECT_CHARSET)) !== FALSE
							&& ($pos_2 = mb_strpos($extracted[$A_sub_parts[0]], '>', 0, PROJECT_CHARSET)) !== FALSE){
								$extracted[$A_sub_parts[0]] = mb_substr($extracted[$A_sub_parts[0]], $pos_1+1, $pos_2 - ($pos_1 + 1), PROJECT_CHARSET);
							}
						}
					}
				}
			}
		}
        return $extracted;
    }

    /**
     * Récupère la liste des fichiers de log disponible pour mail2db
     * Retourne un tableau indexé par type (normal, debug, test) puis date
     * @return array "type"=>array('date'=>'complete_path')
     */
    public static function getLogFilesAvailable(){
        $available = array();
        if ($handle = opendir(self::$BASE_LOG_PATH)) {
            while (false !== ($file = readdir($handle))) {
                if(preg_match("/mail2db.([[:digit:]]*)([[:alpha:]]*).log$/", $file, $reg)){
                    if(empty($reg[2])) $reg[2] = 'normal';
                    $an = date('Y')-1;
                    $date = strtotime("31 december $an +".$reg[1]." days"); //d F Y
                    $available[$reg[2]][date('d-m-Y',$date)] = $file;
                }
            }
        }
        return $available;
    }
}
?>
