<?php

class ConnexionSerialExec{

	/**
	 * Les types possibles pour la connexion
	 *
	 */
	private $arType = array("envoi","admin");

	/**
	 * le port selon le type de connexion
	 *
	 */
	private $ports = array("envoi"=>7412,"admin"=>7413);

	/**
	 * nom du serveur
	 *
	 */
	private $srv;

	/**
	 * pointeur sur la socket
	 *
	 */
	private $socket;

	/**
	 * Constructeur
	 *
	 */
	public function __construct(){
		global $SITE_ID,$SITE_NAME;
		$this->srv = "pdf-calc.".make_fin_url();
	}

	public function __destruct(){
		fclose($this->socket);
	}

	/**
	 * accesseur a srv
	 *
	 * @return string
	 */
	public function getSrv(){
		return $this->srv;
	}

	/**
	 * accesseur a socket
	 *
	 * @param string $type
	 * @return unknown
	 */
	public function getSocket($type){
		if($this->isTypeValide($type)){
		  return $this->socket[$type];
		}
		else {
			return false;
		}
	}

	/**
	 * connexion au serveur sur le port voulu
	 *
	 * @param string $type
	 */
	public function connectSerialExec($type){
		if($this->isTypeValide($type)){
		  $this->socket[$type] = fsockopen($this->srv,$this->ports[$type],$errno,$errstr,30);
		}
	}

	/**
	 * est-ce que la connexion est etablie pour type demandé
	 *
	 * @param string $type
	 */
	public function isConnected($type){
		if($this->isTypeValide($type)){
			if($this->socket[$type]){
				return true;
			}
			else{
				return false;
			}
		}
		else{
			return false;
		}
	}

	/**
	 * le type de connexion demande est-il correct
	 *
	 * @param string $type
	 * @return boolean
	 */
	public function isTypeValide($type){
		if(in_array($type,$this->arType)){
			return true;
		}
		else{
			return false;
		}
	}

	/**
	 * a-t-on la main pour lui envoyer notre commande
	 *
	 * @param string $type
	 *
	 * @return boolean
	 */
	public function isReady($type){
		switch($type){
			case "envoi":{ //on attend d'avoir le prompt avec "enter priority pour pouvoir envoyer la commande

                return true;
				break;
			}
			default:break;
		}
	}

	/**
	 * envoi une commande a executer
	 *
	 * @param int $priority
	 * @param string $cmd
	 */
	public function sendCommandToExecute($priority,$cmd){
		if(!$this->isConnected("envoi")){
			$this->connectSerialExec("envoi");
		}

		//attend qu'il donne la main pour ecrire la commande
        while(mb_strpos($lu,"enter priority", 0, PROJECT_CHARSET)===false){
            $lu .= fread($this->socket["envoi"],1024);
		}
		fwrite($this->socket["envoi"],$priority);

		 //j'attend qu'il me demande la commande
		$lu="";
		while(mb_strpos($lu,"enter command", 0, PROJECT_CHARSET)===false){
		  $lu .= fread($this->socket["envoi"],1024);
		}
		fwrite($this->socket["envoi"],$cmd);
	}

	/**
	 * envoi commande d'administration
	 *
	 * @param string $cmd
	 *
	 * @return string
	 */
	public function sendAdminCommand($cmd){
		if(!$this->isConnected("admin")){
			$this->connectSerialExec("admin");
		}

		fwrite($this->socket["admin"],$cmd);

		$lu = "";
		while(mb_strpos($lu,"connectez", 0, PROJECT_CHARSET)===false){
          $lu .= fread($this->socket["admin"],1024);
        }

        return $lu;

	}

	public function closeConnexion($type){
		if($this->isTypeValide($type)){
		  fclose($this->socket[$type]);
		}
	}

}

?>
