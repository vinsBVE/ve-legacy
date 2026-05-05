<?php
/**
 * Script de nettoyage des valeurs du champ SEARCH de la table PDFDetails
 * L'algo :
 * - Récupération du nombre total de valeurs à traité dans PDFDetails dont l'Indexation ne vient pas de l'OCR
 * -- Pour chaque enregistrement
 * --- "Nettoyage" du texte pour enlever les balises HTMLs autres que de présentation
 * --- Update en BDD du texte "nettoyé"
 */


/** Temps d'execution non limité */
ini_set('MAX_EXECUTION_TIME', 0);

/** Fonction décrivant l'utilisation */
function usage() {
    $help = <<< EOF
Usage: cleanPDFtext.php [OPTION]
Nettoyage des valeurs du champ SEARCH de la table PDFDetails
Example :
    -h                              Aide contextuel
    -dbh=di46.directindustry.com    Adresse de la machine ou se trouve la table a nettoyer
    -site_id=di						ID du site à traiter
    -site_name=devve				Nom du répertoire ou se trouvent les fichiers
EOF;

    return $help."\r\n";
}

/** Vérification des arguments */
if (in_array('-h', $argv)  or $argc < 4 ) {
    echo usage();
    exit();
}
/** Boucle sur le tableau d'arguments */
foreach ($argv as $arguments) {
    /** DBH */
	if(mb_strpos($arguments, "dbh=", 0, PROJECT_CHARSET)) {
        $input_dbh 		= str_replace("-dbh=","",$arguments);
        continue;
    }
    /** site_id */
    if(mb_strpos($arguments, "site_id=")) {
        $input_site_id 	= str_replace("-site_id=","",$arguments);
        continue;
    }
    /** site_name */
    if(mb_strpos($arguments, "site_name=", 0, PROJECT_CHARSET)) {
        $input_site_name = str_replace("-site_name=","",$arguments);
        continue;
    }
}

/** Variables obligatoire dans les inclusions */
$SITE_NAME 	= $input_site_name;
$SITE_ID 	= $input_site_id;

/** Requis pour la partie "Nettoyage" du texte */
include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/traitement_motcle.inc.php");

/** Définition des paramètres de connexion à la BDD */
$db_host  = $input_dbh;
$db_user  = "dieu";
$db_pass  = "ueid";
$database = $input_site_id;

/** Dossier de stockage des PDFs */
$PDF_repository = "/home/dirind/www/".$SITE_NAME."/pdf/repository_$database/";

/** Définition de la source du text à réinserer*/
$source_text = $input_source;

/** Définition du nombre max d'enregistrement récupéré en 1 passe */
$max_limit = 1000;

/** création de la connexion Mysql*/
$mysql_link = mysql_connect($db_host, $db_user, $db_pass) or die("Connection à ".$db_host." impossible : ".mysql_error());

/** Requête de récupération du total d'enregistrement à parcourir */
$query_countPDFDetails 	= "SELECT count(*) as TotalPDFDetails FROM $database.PDFDetails INNER JOIN $database.PDF on PDFDetails.IDPDF = PDF.ID";
/** Execution de la requête */
$query_result			= mysql_query($query_countPDFDetails,$mysql_link);
/** Récupération du résultat de la requête */
$rows					= mysql_fetch_assoc($query_result);
/** Stockage du count de PDFDetails */
$maxPDFDetailsRows		= $rows['TotalPDFDetails'];

echo "Nombre max d'ID a traiter : ".$maxPDFDetailsRows;

$page_updated = 0;
/** Boucle sur l'ensemble de la table des PDFDetails */
for ($i = 0; $i < $maxPDFDetailsRows; $i += $max_limit) {
    echo "Traitement des $max_limit enregistrements de l'offset $i / $maxPDFDetailsRows";
    /** Récupération de $i enregistrement pour traitement */
    $query_search  = "SELECT PDFDetails.ID, PDF.IDSociete, PDFDetails.Page, PDF.Langue, PDFDetails.IDPDF
		              FROM $database.PDFDetails
		              INNER JOIN $database.PDF on PDFDetails.IDPDF = PDF.ID
		              limit $i, $max_limit";
    $query_result  = mysql_query($query_search, $mysql_link);
    if(!$query_result) {
        die('Erreur de requete : ' . mysql_error());
    }
    /** Boucle sur les enregistrements recupere par notre limit */
    while ($rows = mysql_fetch_assoc($query_result)) {
        $ID_PDFDetails 	             = $rows["ID"];
        $ID_Catalogue 	             = $rows["IDPDF"];
        $ID_Societe 	             = $rows["IDSociete"];
        $Current_Page 	             = $rows["Page"];
        $Current_Page_lg             = $rows["Langue"];

        /** Recuperation du contenue du fichier .txt cense contenir le texte propre */
        $text_from_file = @file_get_contents($PDF_repository.$ID_Societe."/".$ID_Catalogue."_".$Current_Page.".txt");

        /** Si le fichier est present, on travail avec, sinon on travail avec le champ search*/
        if ($text_from_file) {
            $text_to_clean = $text_from_file;
        }else {
            echo "Fichier source non present pour l'ID : ".$ID_PDFDetails." : ".$PDF_repository.$ID_Societe."/".$ID_Catalogue."_".$Current_Page.".txt \r\n";
            continue;
        }

        /** Detection de l'encoding */
        $encodage = mb_detect_encoding($text_to_clean, "UTF-8, ISO-8859-1, ASCII, windows-1251");

        /** Si l'encoding est reconnu, on converti, sinon on ne fait rien et on passe a l'id suivant */
        if($encodage) {
            $text_to_clean = mb_convert_encoding($text_to_clean, PROJECT_CHARSET, $encodage);
            echo "Encodage " . var_export($encodage,true)." pour l'ID : ".$ID_PDFDetails."\r\n";
        }else {
            echo "Encodage non connu " . var_export($encodage,true)." pour l'ID : ".$ID_PDFDetails."\r\n";
            continue;
        }

        /** Nettoyage du texte */
        $text_clean_search = preg_replace( "/<\s*\/?\s*\w.*?>/is", "", $text_to_clean );

        /** Update du champ en fonction de l'ID */
        $query_update  = "UPDATE $database.PDFDetails SET Search = '".mysql_real_escape_string($text_clean_search)."' WHERE ID = $ID_PDFDetails";
        if(!mysql_query($query_update, $mysql_link)) {
            die("Erreur lors de l'UPDATE dans la BDD $db_host : ".mysql_error());
        }
        echo "Traitement OK de l'ID : ".$ID_PDFDetails."\r\n";
        $page_updated++;
    }
}

echo "Nombre d'ID effectivement traité : ".$page_updated;



?>
