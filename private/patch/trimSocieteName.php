<?
ini_set("max_execution_time","0");

if( !$SITE_ID && $argv[1] ) $SITE_ID = $argv[1];
if( !$SITE_NAME && $argv[2] ) $SITE_NAME = $argv[2];


include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include("/home/dirind/www/".$SITE_NAME."/scripts/traitement_motcle.inc.php");

$q = 'UPDATE Societe SET Nom=TRIM( REPLACE( Nom, "\t", "" ) ) WHERE Nom LIKE " %" OR Nom LIKE "\t%"';
echo "QUERY = $q ... Processing...<br>";
$r = mysql_load_balanced_query($q);
$total = (int)mysql_num_rows($r);

echo "$total societies updated.";
?>
