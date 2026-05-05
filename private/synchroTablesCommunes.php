<?php
/**
 * Certaines tables sont présentes sur les 3 serveurs di , ae et ne
 * et sont (doivent être) identiques sur ces 3 serveurs
 * on ne peut pas les mettre sur un serveur à part pour utilisation de ces tables dans des requètes
 * croisées
 * alors on fait un petit script de synchro qui tournera toutes les nuits
 * (la référence étant DI)
 *
 * un script permet toutefois de lancer la synchro "manuellement"
 * https://admin.directindustry.com/private/DumpBDD.php
 *
 */

if (FALSE === isset($argv[1]) || FALSE === isset($argv[2])) {
    $help = <<<EOF
        Usage: php /home/dirind/www/www/private/synchroTablesCommunes.php di www

        Description: Script de synchronisation des tables communes.

EOF;
    echo $help;
    die();
}

/**
 * lancement en ligne de commande
 */
$SITE_ID = $argv[1];
$SITE_NAME = $argv[2];
include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");

//inclusion de la classe de synchro
include_once("/home/dirind/www/".$SITE_NAME."/private/SynchroBDD.class.php");

/**
 * Récupération des hosts.
 */
require '/home/dirind/www/'.$SITE_NAME.'/scripts/db_hosts.common.inc.php';
$db_hosts_common = $db_hosts[0];
require '/home/dirind/www/'.$SITE_NAME.'/scripts/db_hosts.di.inc.php';
$db_hosts_di = $db_hosts[0];
require '/home/dirind/www/'.$SITE_NAME.'/scripts/db_hosts.ae.inc.php';
$db_hosts_ae = $db_hosts[0];
require '/home/dirind/www/'.$SITE_NAME.'/scripts/db_hosts.ne.inc.php';
$db_hosts_ne = $db_hosts[0];
require '/home/dirind/www/'.$SITE_NAME.'/scripts/db_hosts.me.inc.php';
$db_hosts_me = $db_hosts[0];

//declaration des tables a synchroniser
$listeTable = array(
    "Country" => array(
    	"source" => array(
            'bdd' => 'common',
            'srv' => $db_hosts_common
		),
		"destination" => array(
			array(
                "bdd" => "di",
                "srv" => $db_hosts_di
			),
			array(
				"bdd" => "ae",
				"srv" => $db_hosts_ae
			),
			array(
				"bdd" => "ne",
				"srv" => $db_hosts_ne
			),
			array(
				"bdd" => "me",
				"srv" => $db_hosts_me
			)
		)
	),
    "SignatureVE" => array(
        "source" => array(
            'bdd' => 'common',
            'srv' => $db_hosts_common
		),
		"destination" => array(
			array(
                "bdd" => "di",
                "srv" => $db_hosts_di
			),
			array(
				"bdd" => "ae",
				"srv" => $db_hosts_ae
			),
			array(
				"bdd" => "ne",
				"srv" => $db_hosts_ne
			),
			array(
				"bdd" => "me",
				"srv" => $db_hosts_me
			)
		)
	),
	"EuropeanUnion"=>array(
    	"source" => array(
            'bdd' => 'common',
            'srv' => $db_hosts_common
		),
		"destination" => array(
			array(
                "bdd" => "di",
                "srv" => $db_hosts_di
			),
			array(
				"bdd" => "ae",
				"srv" => $db_hosts_ae
			),
			array(
				"bdd" => "ne",
				"srv" => $db_hosts_ne
			),
			array(
				"bdd" => "me",
				"srv" => $db_hosts_me
			)
		)
	),
    "MessageMail" => array(
	    "source" => array(
            "bdd" => "common",
            "srv" => $db_hosts_common
		),
		"destination" => array(
			array(
                "bdd" => "DirectIndustryDonnees",
                "srv" => $db_hosts_di
			),
			array(
				"bdd" => "ArchiExpoDonnees",
				"srv" => $db_hosts_ae
			),
			array(
				"bdd" => "NauticExpoDonnees",
				"srv" => $db_hosts_ne
			),
			array(
				"bdd" => "MedicalExpoDonnees",
				"srv" => $db_hosts_me
			),
			array(
				"bdd" => "AgriExpoDonnees",
				"srv" => $db_hosts_ag
			),
			array(
				"bdd" => "AeroExpoDonnees",
				"srv" => $db_hosts_ar
			)
		)
	),
    "MessageMailParametres"=>array(
    	"source" => array(
            "bdd" => "common",
            "srv" => $db_hosts_common
		),
		"destination" => array(
			array(
                "bdd" => "DirectIndustryDonnees",
                "srv" => $db_hosts_di
			),
			array(
				"bdd" => "ArchiExpoDonnees",
				"srv" => $db_hosts_ae
			),
			array(
				"bdd" => "NauticExpoDonnees",
				"srv" => $db_hosts_ne
			),
			array(
				"bdd" => "MedicalExpoDonnees",
				"srv" => $db_hosts_me
			),
			array(
				"bdd" => "AgriExpoDonnees",
				"srv" => $db_hosts_ag
			),
			array(
				"bdd" => "AeroExpoDonnees",
				"srv" => $db_hosts_ar
			)
		)
	),
	"OutsourcerHistory"=>array(
    	"source" => array(
            "bdd" => "common",
            "srv" => $db_hosts_common
		),
		"destination" => array(
			array(
                "bdd" => "DirectIndustryDonnees",
                "srv" => $db_hosts_di
			),
			array(
				"bdd" => "ArchiExpoDonnees",
				"srv" => $db_hosts_ae
			),
			array(
				"bdd" => "NauticExpoDonnees",
				"srv" => $db_hosts_ne
			),
			array(
				"bdd" => "MedicalExpoDonnees",
				"srv" => $db_hosts_me
			),
			array(
				"bdd" => "AgriExpoDonnees",
				"srv" => $db_hosts_ag
			),
			array(
				"bdd" => "AeroExpoDonnees",
				"srv" => $db_hosts_ar
			)
		)
	)
);

$objSynchro = new SynchroBDD();
foreach($listeTable as $nomTable => $infoTable){
    foreach($infoTable["destination"] as $infoDestination){

        //source
        $objSynchro->setSrv("Origine",$infoTable["source"]["srv"]);
        $objSynchro->setNomBdd("Origine",$infoTable["source"]["bdd"]);
        $objSynchro->setNomTable($nomTable);

        //destination
        $objSynchro->setSrv("destination",$infoDestination["srv"]);
        $objSynchro->setNomBdd("destination",$infoDestination["bdd"]);

        $displayCodeExec = false;
        if ('PROD' !== CONTEXT) {
            $displayCodeExec = true;
        }

        //on lance la commande de Dump
        $objSynchro->executeDump($displayCodeExec, CONTEXT);
    }
}

?>
