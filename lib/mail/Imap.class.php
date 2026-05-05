<?php
/**
 * 
 * Classe de connexion Imap
 * 
 * @author cbarbero
 *
 */

class Imap {
	
	private $_imapClient = NULL;
	private $_imapConfig;
	private $_imapMails;
	private $_imapNbMails=0;
	private $_imapAccount=NULL;

	/**
	 * Contructeur
	 * 
	 * @param string $context : Context de développement => PROD ou DEV
	 * 
	 * return void
	 */
	public function __construct( $account ,$context = 'PROD' ) {
	    $this->_imapAccount = $account;
	    $config             = parse_ini_file('configImap.ini',TRUE);
	    $this->_imapConfig  = $config[$context];
	}
	
	/**
	 * Retourne la valeur d'un clé contenu dans le fichier de config.
	 * 
	 * @param string $key : Nom de la clé dont on veut retourner la valeur
	 * 
	 * @return var : La valeur de la clé contenu de le fichier de config
	 */
	private function _get($key) {
	    return $this->_imapConfig[$key.'.'.$this->_imapAccount];
	}

	/**
	 * On initialise l'objet
	 * 
	 * @return boolean: TRUE si initialisation correcte ,FALSE si initialisation incorrecte
	 */
	public function init() {
	    $connection = $this->_connection();

	    if ( TRUE === $connection ) {
	        $this->_setImapNbMails();
	        $this->_setImapMails();
	    }

	    return $connection;
	}

	/**
	 * Ouverture d'une connexion imap
	 * 
	 * @return boolean : TRUE si connexion établie, FALSE si erreur
	 */
	private function _connection() {
	    // Configuration du clien Imap : ouverture d'une connection
	    $this->_imapClient = imap_open($this->_get('server'), $this->_get('user'), $this->_get('password'));
	    
	    if( !$this->_imapClient ) {
	        return FALSE;
	    }

	    return TRUE;
	}

	/**
	 * Fermeture d'une connexion imap
	 * 
	 * @return void
	 */
	public function close() {
	    // Fermeture connexion imap
	    if( $this->_imapClient ) {
	        imap_close( $this->_imapClient );
	    }
	}

	/**
	 * On archive le mail dans le boite mail
	 * 
	 * @param integer $uidMail : Identifiant unique du mail
	 * 
	 * @return boolean: TRUE si l'archive s'est effectuée, FALSE en cas d'erreur
	 */
	public function archiveImapMails($uidMail) {
	    // On déplace le mail dans un répertoire archive
	    $moveImapMail = imap_mail_move($this->_imapClient, $uidMail, $this->_get('archive'), CP_UID);

	    if( TRUE === $moveImapMail ) {
	        imap_expunge($this->_imapClient);
            imap_gc($this->_imapClient, IMAP_GC_ELT);
	    }
	    return $moveImapMail;
	}

	/**
	 * Sauvegarde du mail dans un fichier temporaire
	 * 
	 * @param interger $idMail : Identifiant du message
	 * 
	 * @return boolean: TRUE si la sauvegarde s'est effectuée, FALSE en cas d'erreur
	 */
	public function saveTemporyImapMail( $idMail ) {
        if(False === is_int($idMail)) {
            return False;
        }
	    if(!is_dir($this->_get('temporyDir'))) {
	        mkdir($this->_get('temporyDir'));
	    }

	    if( file_exists($this->getImapTemporyFile())) {
	        unlink($this->getImapTemporyFile());
	    }
	    $temporyFile = fopen($this->getImapTemporyFile(), "w");
	    if($temporyFile) {
	        $header = imap_fetchheader($this->_imapClient, $idMail);
    	    $header = imap_qprint($header);
            $header = utf8_encode($header);
    	    $body = imap_fetchbody($this->_imapClient, $idMail, 1);
    	    $body = imap_qprint($body);
            $body = utf8_encode($body);
	        fwrite($temporyFile, $header.$body);
	        return TRUE;
	    }
	    else {
	        return FALSE;
	    }
	}

	/**
	 * Suppression du fichier temporaire
	 * @return boolean: TRUE si la suppression s'est effectuée, FALSE en cas d'erreur
	 */
	public function deleteTemporyImapMail() {
	    if( file_exists($this->getImapTemporyFile())) {
	        return unlink($this->getImapTemporyFile());
	    }
	    return FALSE;
	}

	/**
	 * Retourne le nombre de mails dans la boite mail
	 * 
	 * @return interger
	 */
	public function getImapNbMails() {
	    return $this->_imapNbMails;
	}

	/**
	 * On récupère le nombre de mails dans la boite mail
	 * 
	 * @return void
	 */
	private function _setImapNbMails() {
	    $this->_imapNbMails = imap_check($this->_imapClient)->Nmsgs;
	}

	/**
	 * Retourne les erreurs imap
	 * 
	 * @return string
	 */
	public function getImapError() {
	    return imap_last_error();
	}

	/**
	 * Retourne le fichier temporaire
	 * 
	 * @return string
	 */
	public function getImapTemporyFile() {
	    return $this->_get('temporyDir').'/'.$this->_imapAccount.'.txt';
	}
	

	/**
	 * Retourne les mails dans la boite mail
	 * 
	 * @return array : tableau d'objet de mail
	 */
	public function getImapMails() {
	    return $this->_imapMails;
	}

	/**
	 * On récupère les mails dans la boite mail
	 * 
	 * @return void
	 */
	private function _setImapMails() {
	    $this->_imapMails = imap_fetch_overview($this->_imapClient,"1:{$this->getImapNbMails()}",0);
	}
}

?>
