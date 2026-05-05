<?php

/**
 * fonction de test sur l'etat du slave de replication
 * sql
 * 
 * @param array $retour = le code renvoyé par la commande
 * @return string : le type d'erreur
 */
function lanceTestSqlSlave($retour){
	foreach($retour as $ligne){
	    if(preg_match("/Slave_IO_Running:(.*)/",$ligne,$tok)){
	        $etatIORunning = trim($tok[1]);
	    }
	    
	    if(preg_match("/Slave_SQL_Running:(.*)/",$ligne,$tok)){
	        $etatSqlRunning = trim($tok[1]);
	    }
	    
	    if(preg_match("/Seconds_Behind_Master:(.*)/",$ligne,$tok)){
	        $etatDiffSynchro = trim($tok[1]);
	    }
	}
	
	if($etatSqlRunning == "No"){
	    $typeErreur = "FATAL";
	}
	else if($etatDiffSynchro != 0 && $etatDiffSynchro <= 5){
	    $typeErreur = "WARNING";
	}
	else if($etatDiffSynchro > 5){
	    $typeErreur = "FATAL";
	}
	else{
	    $typeErreur = "OK";
	}
	
	return $typeErreur;
}


?>
