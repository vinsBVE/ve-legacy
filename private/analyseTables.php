<?php
/**
 * @addtotheme optimisation SQL
 * analyse les statut des tables
 * s'il y a de la perte => on refait les index pour améliorer la disponibilité et l'accès aux données
 * on cree un fichier de logs avec les données des différentes tables testées et le résultat de leur analyse
 * fichier créé dans "Daily"
 * 
 * commande : php -q -f /home/dirind/www/www/private/analyseTables.php di www
 */

//recuperation de l'environnement d'execution
if(!$SITE_ID){
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
	include("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
}

// TABLE D'EXCLUSION : liste des tables posant problemes et exclues du traitement 
$exclusionTablesArray = array("AntiFlooding","LienVisiteur");

//inclusion de la classe de gestion des logs
include_once("/home/dirind/www/".$SITE_NAME."/private/GestionLog.class.php");

//creation du fichier de log "Daily"
$objLog = new GestionLog();
$fileLog = "AnalyseTables.".time().".txt";
$objLog->init($fileLog,"Daily");

//recupere la liste des tables de la base principale (di, ne, ae, me, ag, ar)
$sqlTables = "SHOW TABLES";
$resTables = mysql_force_balanced_query($sqlTables,"SQLSite",$SITE_ID,"SQLREAD");
while($rowsTables = mysql_fetch_assoc($resTables)){
    $nomTable = $rowsTables["Tables_in_".$SITE_ID];
	
    if (!in_array($nomTable, $exclusionTablesArray)) {

		$objLog->write("ANALYSE de la TABLE ".$nomTable."\n");
	    //il faut analyser la table pour qu'elle recalcule les index
	    $sqlOptimize = "ANALYZE TABLE ".$nomTable;
	    $debut = time();
	    $resOptimize = mysql_force_balanced_query($sqlOptimize,"SQLSite",$SITE_ID,"SQLWRITE");
	    $fin = time();
	    $duree = $fin - $debut;
	    
	    //ecriture du résultat de l'operation dans le log
	    if($resOptimize){
	    	$objLog->write("\t analyse réussie en ".$duree."s \n");	    
	    }
	    else{
	    	$objLog->write("\t analyse échouée \n");
	    }

    }
    else {
        $objLog->write("TABLE ".$nomTable." EXCLUE (presente dans la liste des exclusions)\n");
    }
}


?>
