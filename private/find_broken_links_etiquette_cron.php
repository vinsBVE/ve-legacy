<?php
//error_reporting(E_ALL);
/**
 * Script de détection des liens cassé des étiquettes (description des cat et des sous-cat)
 * Stocke les lesdits liens dans la table EtiquetteBrokenLinks
 *
 * utilisation : php -d max_execution_time=0 -q -f /home/dirind/www/devm/private/find_broken_links_etiquette_cron.php di devm
 * il n'y a pas de sortie sur l'écran, tous les logs sont gérés via GestionLog
 */
if(!isset($SITE_ID) && isset($argv[1])) $SITE_ID = $argv[1];
if(!isset($SITE_NAME) && isset($argv[2])) $SITE_NAME = $argv[2];
if(isset($argv[3])) $limit = $argv[3];
else $limit = false;

if(!isset($SITE_ID) && !isset($SITE_NAME)) die('Vous devez passer au moins l\'id et le nom du site');

include_once('/home/dirind/www/'.$SITE_NAME.'/scripts/CronEnvironnement.php');
include_once('/home/dirind/www/'.$SITE_NAME.'/private/find_broken_links.inc.php');
include_once('/home/dirind/www/'.$SITE_NAME.'/private/GestionLog.class.php');

$lock = new GestionLog();
if(file_exists($lock->generateFileFullPath('find_broken_links/etiquette.lock', 'Lock'))) {
	die('Processus déjà en cours d\'exécution');
}

$verbose = false;
$out = '';

$lock->init('find_broken_links/etiquette.lock', 'Lock');
$lock->write(getmypid());

$log = new GestionLog();
$log->init('find_broken_links/etiquette.log', 'Monthly');

$log->write('Début de le recherche des liens cassés dans les étiquettes'."\n\n");
$log->write('On vide la table EtiquetteBrokenLinks : '."\n");
$delQuery = 'DELETE FROM EtiquetteBrokenLinks';
$log->write("\t$delQuery => ");
if(mysql_load_balanced_query($delQuery)) {
	$log->write("Succès\n");
}
else {
	$log->write(mysql_errno().' : '.mysql_error());
}

$delQuery = 'ALTER TABLE EtiquetteBrokenLinks AUTO_INCREMENT=0';
mysql_load_balanced_query($delQuery);

/**
 * Contient les différents types qui possèdent des étiquettes
 * tableau de noms de table => équivalent CommentTool
 *
 * @var Array
 */
$typeTab = array('Cat' => 'cat', 'SousCat' => 'sscat');
/**
 * Tableau associatif : type de lien => regexp de détection du lien
 * La première parenthèse capturante doit contenir l'url
 *
 * @var Array
 */
$linkTypeTab = array('link' => '#<a[^>]*(http[^\x22\x27]+)[\x22\x27][^>]*>(.*)</a>#iU', 'picture' => '#<img[^>]*(http[^\x22\x27]+)[\x22\x27][^>]*>#iU', 'localLink' => '#<a[^>]*([A-Z]:\\\[^\x22\x27]+)[\x22\x27][^>]*>(.*)</a>#U');
//(avi|flv|mov|mp4|mpe|mpeg|mpg|qt|rv|vob|wmv)

// variable qui va servir à afficher le temps qu'à mis la détection
$tip = time();
// On fait la recherche de liens cassé pour chaque type qui contient une etiquette
foreach($typeTab as $type => $comment) {
	$log->write("\n\n".'On sélectionne l\'ID et la description pour les '.$type."\n");

	$query = 'SELECT ID, DescriptionTechnique AS Content FROM '.$type.' WHERE DescriptionTechnique IS NOT NULL ORDER BY ID';
	if($limit) $query .= ' LIMIT '.$limit;

	$results = mysql_load_balanced_query($query);
	$log->write("\t$query\n\n".mysql_num_rows($results)." ".$type." à traiter\n");
	$out .= mysql_num_rows($results)." ".$type." à traiter\n";
	$linkCount = 0;
	$badLinkCount = 0;

	while($result = mysql_fetch_object($results)) {
		$log->write('============================='.$type.' '.$result->ID.'============================='."\n");
		foreach($linkTypeTab as $linkType => $regexp) {
			$links = array();
			// On récupère la liste des liens dans $links.
			preg_match_all($regexp, $result->Content, $links, PREG_SET_ORDER);
			$log->write("\t".count($links).' liens trouvé(s) de type '.$linkType."\n");
			$count = 0;
			$linkCount += count($links);
			foreach($links as $link) {
				if ($linkType != "localLink") {
                    $etat = test_url($link[1]);
                } else {
                    $etat = 'Local Link';
                }
				if(($etat != 'ok') && ($etat != 'Error (304)')) {
					$count++;
					$log->write("\t".' * problème avec le lien '.$link[1].' : '.$etat."\n");

					$finalLinkType = $linkType;
					if(preg_match('/\.(avi|flv|mov|mp4|mpe|mpeg|mpg|qt|rv|vob|wmv)$/i', $link[1])) $finalLinkType = 'video';

					$insertSql = "INSERT INTO EtiquetteBrokenLinks (`Ref`, `RefType`, `LinkType`, `Reason`, `Url`, `LinkText`) VALUES ('".$result->ID."', '".$comment."', '".$finalLinkType."', '".$etat."', '".addslashes($link[1])."'";
					if(isset($link[2])) {
						$insertSql .= ", '".addslashes($link[2])."')";
					}
					else {
						$insertSql .= ", NULL)";
					}

					if(mysql_load_balanced_query($insertSql)) {
						$log->write('Succès de la sauvegarde en BD'."\n");
					}
					else {
						$log->write(mysql_errno().' : '.mysql_error()."\n");
					}
				}
			}// endforeach
			if(!$count) $log->write("\t\tAucun cassé\n");
			$badLinkCount += $count;
		}// endforeach
	}// endwhile
	$out .= "\t$linkCount liens trouvés dans les étiquettes des $type\n";
	$out .= "\tdont $badLinkCount cassé(s)\n\n";
}// endforeach
if(unlink($lock->generateFileFullPath('find_broken_links/etiquette.lock', 'Lock'))) {
	$log->write("\n\nSuppression réussie du fichier de lock\n");
}
else {
	$log->write("\n\nEchec de la suppression du fichier de lock\n");
}
$diff = time() - $tip;
if($diff > 3599) $format = '%H heure(s) %M minute(s) et %S seconde(s)';
elseif($diff > 59) $format = '%M minute(s) et %S seconde(s)';
else $format = '%S seconde(s)';

$out .= 'La recherche à pris '.strftime($format, $diff);
echo $out."\n";
$log->write("\n\nRésumé\n".$out."\n");
?>
