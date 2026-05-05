<?php
/*************************************************************************************
 * delete_salons
 * 
 * Auteur		: Hervé BERAUD
 * Date			: 20/12/2011
 * 
 * Ticket de developpement : 3486
 * 
 * Description	:
 * 		Script de suppression des salons
 * 		antérieurs à 2012 qui ont eu moins de 10 sociétés confirmée.
 * 
 * Paramêtres	:
 * 		1 = site id (ae | di | ne | me)
 * 		2 = site name (devve | www)
 * 		3 = Jouer la supression (0 | 1)
 * 
 * Utilisation	: 
 * 		/usr/bin/php -f delete_salons.php <site id> <site name> <valide (0|1)>
 *************************************************************************************/
// Controler la présence de tous les arguments
if(!isset($argv[1]) || !isset($argv[2]) || !isset($argv[3])) {
    echo "Usage : /usr/bin/php -f delete_salons.php <site id> <site name> <valide (0|1)>\n\n";
    return 1;
}

// Permettre l'utilisation via un script parallèle
if (!isset($SITE_ID) && !isset($SITE_NAME) && !isset($ACTIONS)) {
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
	$ACTION = $argv[3];
}
// Inclure l'environnement d'execution des crons
include "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";

function getElementFromTable($param_set_value)
{
    $requete_tempo = "
        SELECT idsalonparticipation AS valeur
        FROM SalonParticipation
        WHERE idSalon = " . $param_set_value;
    
    $result_tempo = mysql_load_balanced_query($requete_tempo);
    
    // boucle sur chacun des salons
    while ($row_tempo = mysql_fetch_assoc($result_tempo)) {
        $row_tab_retour[] = $row_tempo['valeur'];
    }
    return $row_tab_retour;
}
// --------------------------------------------------------------------
// Supprime une occurence dans une table donnée
// --------------------------------------------------------------------
function deleteOccurenceFromTable($param_table, $param_set_champs, $param_set_value, $ACTION)
{
    $requete_tempo = "DELETE FROM $param_table WHERE $param_set_champs = $param_set_value";
    echo "[Delete occurence from table] - " . $requete_tempo . "\n";
    
    // On fait la suppression en base
    if ($ACTION) {
        $result_tempo = mysql_load_balanced_query($requete_tempo);
        return $result_tempo;
    }
}

function deleteFromDatabase($param_set_value, $ACTION)
{
    foreach($param_set_value as $val) {
        $requete_tempo = "DELETE FROM SalonRDV WHERE idsalonparticipation = " . $val;
        echo "[Delete from database] \t      - " . $requete_tempo . "\n";
        
        // delete suppression
        if ($ACTION) {
            $result_tempo = mysql_load_balanced_query($requete_tempo);
            return $result_tempo;
        }
    }
}

/**
 * deleteFile
 * Supprimer le fichier passé en paramêtre 
 * @param sting $fichier
 * @param bool $ACTION
 */
function deleteFile($fichier, $ACTION)
{
    if(!file_exists($fichier)) {
        echo "[Suppression fichier inexistant] - " . $fichier . "\n";
        return;
    }
    echo "[Suppression fichier fictive] - " . $fichier . "\n";
    // Supprimer uniquement dans le cas ou c'est voulu
    if ($ACTION) {
        if(!unlink($fichier)) {
            echo "[Suppression fichier] - " . $fichier ." => Echec\n";
        }
        echo "[Suppression fichier] - " . $fichier ." => Ok\n";
    }
}

/**
 * getExtensionFile
 * Récupérer l'extension du fichier courant
 * @param string filename
 */
function getExtensionFile($filename)
{
    $extensions = array('.gif', '.jpg', '.png');
    foreach($extensions as $extension) {
        if(file_exists($filename.$extension)) {
            return $extension;
        }
    }
    return '';
}

function Traiter($id_salon, $salon_nom, $chemin_img_salons, $ACTION, $cpt, $salon_CompteDerefSociete = "SANS")
{
    $file = 'W'.$id_salon;
    
    echo "##### [".$cpt."] Salon \"".$salon_nom."\"(".$id_salon.") soc.attach=".$salon_CompteDerefSociete." #####\n";
    
    // Déterminer l'extension du fichier de la VO
    $extension_file = getExtensionFile($chemin_img_salons.'salon-vo/'.$file);
    
    // Supprimer chacun des formats img - salon
    deleteFile($chemin_img_salons.'salon-vo/'.$file.$extension_file, $ACTION);
    deleteFile($chemin_img_salons.'salon-pp/'.$file.'.gif', $ACTION);
    deleteFile($chemin_img_salons.'salon-p/'.$file.'.gif', $ACTION);
    deleteFile($chemin_img_salons.'salon-g/'.$file.'.gif', $ACTION);
      
    // Supprimer les occurences en base 
    deleteOccurenceFromTable('Salon', 'ID', $id_salon, $ACTION);
    $id_salon_participation = getElementFromTable($id_salon);
    deleteOccurenceFromTable('SalonParticipation', 'idSalon', $id_salon, $ACTION);
    deleteFromDatabase($id_salon_participation, $ACTION);
    deleteOccurenceFromTable('Salon_Trad', 'idSalon', $id_salon, $ACTION);
    echo "\n\n";
}

/*************************************************************************************
 * Main
 *************************************************************************************/
echo "############# DEBUT ############\n\n";
echo "#####################################################################################\n";
echo "###########           Suppression salon avec participations               ###########\n";
echo "#####################################################################################\n";
// Définir la requete propre à la recherche FACTURES
$requete = "
    SELECT 
    	Salon.ID, 
    	Salon.nom, 
    	Count(SalonParticipation.refSociete) AS CompteDerefSociete
    FROM 
    	Salon INNER JOIN SalonParticipation ON Salon.ID = SalonParticipation.idSalon
    WHERE 
    	(((Salon.dateDebut)<='" . intval(date("Y") - 1) . "-12-31') AND ((SalonParticipation.confirmOK)=1)) 
    GROUP BY Salon.ID, Salon.nom
    HAVING (((Count(SalonParticipation.refSociete))<10))";

$result = mysql_load_balanced_query($requete);
$cpt = 1;

$chemin_img_salons = "/home/dirind/www/" . $SITE_NAME . "/images_".$SITE_ID."/salon/";
// Boucler sur chacun des salons
while ($row = mysql_fetch_assoc($result))
{
    Traiter($row['ID'], $row['nom'], $chemin_img_salons, $ACTION, $cpt++, $row['CompteDerefSociete']);
}

echo "#####################################################################################\n";
echo "###########           Suppression salon sans participations               ###########\n";
echo "#####################################################################################\n";
$requete2 = "
	SELECT 
		Salon.ID, 
		Salon.nom
	FROM 
		Salon left JOIN SalonParticipation ON Salon.ID = SalonParticipation.idSalon
	WHERE    
		SalonParticipation.idSalon IS NULL
	and Salon.dateDebut<='" . intval(date("Y") - 1) . "-12-31'";

$result = mysql_load_balanced_query($requete2);

// Boucler sur chacun des salons
while ($row = mysql_fetch_assoc($result))
{
    Traiter($row['ID'], $row['nom'], $chemin_img_salons, $ACTION, $cpt++);
}
echo "############## FIN ##############\n\n";
?>
