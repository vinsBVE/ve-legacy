<?php


class SerialExecClient{

	var $serveur;
	var $port;
	var $socket_client;

	function SerialExecClient($serveur="di6.directindustry.com",$port=7412){
			$this->serveur = $serveur;
			$this->port = $port;
			$this->socket_client = -1;
	}

	function connect(){

		$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
		if ($socket === false) {
			trigger_error("Erreur lors de la création de la socket : " . socket_strerror(socket_last_error()) . "\n", E_USER_ERROR);
			echo "Erreur lors de la création de la socket : " . socket_strerror(socket_last_error()) . "\n";
		}
		else {
			$this->socket_client = $socket;
		}

		$result = socket_connect($this->socket_client, $this->serveur, $this->port);
		if ($result === false) {
			trigger_error(" Erreur lors de la création de la connexion : " . socket_strerror(socket_last_error($socket)) . "\n");
			echo " Erreur lors de la création de la connexion : " . socket_strerror(socket_last_error($socket)) . "\n";
		}

	}

	function write($msg,$priorite){
		$cmd = $priorite."\n".$msg."\n";
		socket_write($this->socket_client, $cmd, mb_strlen($cmd, PROJECT_CHARSET));
	}

	function close(){
		socket_close($this->socket_client);
	}

}
?>
