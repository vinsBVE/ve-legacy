<?php
/**
 * @addtotheme Stats 
 * Script nettoyant la table StatsVisibiliteJour pour ne garder le detail que des 2 dernieres années
 * A j-2ans on fait le cumul de tout ce qui a été vu avant pour garder le point de depart des courbes
 * 
 * lancement php -q -f /home/dirind/www/www/private/cleanStatsVisibiliteJour.php SITE_ID SITE_NAME
 */

//recuperation des arguments 
$SITE_ID = $argv[1];
$SITE_NAME = $argv[2];

//inclusions générales
include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");


//on prend la date -2ans pour avoir la limite du detail qu'on garde
$dateIlYA2ans = date("Y-m-d",mktime(0,0,0,date("m"),date("d")-1,(date("Y")-2)));
echo $dateIlYA2ans."\n";

//pour chaque société on fait la somme de tout ce qui date de plus de 2ans
$sql = "SELECT IDSociete,
        SUM(NbTabRes) as totalTabRes,
        SUM(NbStandProd) as totalStandProd,
        SUM(NbListeSociete) as totalListeSociete,
        SUM(NbListeSocietePDF) as totalListeSocietePDF,
        SUM(NbCatPDF) as totalCatPDF,
        SUM(NbTabResPDF) as totalTabResPDF,
        SUM(NbDetailPDF) as totalDetailPDF,
        SUM(NbAccueil) as totalAccueil,
        SUM(NbSponsor) as totalSponsor,
        SUM(NbBanniere) as totalBanniere,
        SUM(NbAccueilPress) as totalAccueilPress,
        SUM(NbTabResPress) as totalTabResPress,
        SUM(NbStandComm) as totalStandPress,
        SUM(NbNewsletter) as totalNewsletter
        FROM StatsVisibiliteJour WHERE Date <= '".$dateIlYA2ans."'
        GROUP BY IDSociete";

$debutRequete = time();
$res = mysql_load_balanced_query($sql);
$finRequete = time();

$nbSociete = mysql_num_rows($res);

echo "durée de la requete SELECT: ".($finRequete - $debutRequete)."\n";

//on supprime les lignes trop vieilles
$sqlDelete = "DELETE FROM StatsVisibiliteJour WHERE Date <= '".$dateIlYA2ans."'";
$debutRequete = time();
$resDelete = mysql_load_balanced_query($sqlDelete);
$finRequete = time();
echo "durée de la requete de suppression: ".($finRequete - $debutRequete)."\n";

$cpt = 1;

//analyse des résultats et somme dans date - 2ans
while($rows = mysql_fetch_assoc($res)){
	
	   echo $cpt." / ".$nbSociete."\n";
	   $cpt++;
	
    	$sqlCumul = "INSERT INTO StatsVisibiliteJour SET 
    	   NbTabRes = ".$rows["totalTabRes"].",
    	   NbStandProd = ".$rows["totalStandProd"].",
    	   NbListeSociete = ".$rows["totalListeSociete"].",
    	   NbListeSocietePDF = ".$rows["totalListeSocietePDF"].",
    	   NbCatPDF = ".$rows["totalCatPDF"].",
    	   NbTabResPDF = ".$rows["totalTabResPDF"].",
    	   NbDetailPDF = ".$rows["totalDetailPDF"].",
    	   NbAccueil = ".$rows["totalAccueil"].",
    	   NbSponsor = ".$rows["totalSponsor"].",
    	   NbBanniere = ".$rows["totalBanniere"].",
    	   NbAccueilPress = ".$rows["totalAccueilPress"].",
    	   NbTabResPress = ".$rows["totalTabResPress"].",
    	   NbStandComm = ".$rows["totalStandPress"].",
    	   NbNewsletter = ".$rows["totalNewsletter"].",
    	   Date = '".$dateIlYA2ans."',
    	   IDSociete = '".$rows["IDSociete"]."'";
    	
    	echo $sqlCumul."\n";
    	$resCumul = mysql_load_balanced_query($sqlCumul);
}

?>
