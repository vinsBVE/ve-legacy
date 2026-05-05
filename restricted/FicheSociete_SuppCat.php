<?

/**
* @theme Fiche Societe
* @theme Suppression d'une cat ou sous cat
*
* @param : id = id de la cat ou sous-cat a supprimer
* @param : type = Cat ou SousCat pour savoir quelle table doit etre modifiée
*
* supprime la cat ou souscat de la table correspondante ainsi que les liaisons dans la table LienCatSousCat
*
*/

include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");


//selon le type modifie champ et table a chercher
if($type == "Cat")
{
	$table = "Cat";
	$champ = "RefCat";
	
    require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
    $to         = _DEBUG_SUPPORT_ . make_fin_url();
    $subject    = 'Utilisation de FicheSociete_suppCat';
    $text       = null;
    $html       = 'REQUEST: '.var_export($_REQUEST,true) . "\n" . '<br>SERVER: '.var_export($_SERVER,true);
    $moreheader = 'From: fichesociete_suppcat@' . make_fin_url();
    $format     = 'HTML';
    mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
	die('Cette interface ne devrai pas etre utilise');
}
else 
{
	$table = "SousCat";
	$champ = "RefSousCat";
}

//supprime la categorie de la table appropriee
$sql = "DELETE FROM ".$table." WHERE ID='".$id."'";
echo $sql;
mysql_load_balanced_ALL_query($sql);


//supprime les liaisons contenant cette cat ou sous-cat
$sql = "DELETE FROM LienCatSousCat WHERE ".$champ." = '".$id."'";
mysql_load_balanced_ALL_query($sql);
echo $sql;


?>
<SCRIPT language="javascript">
window.opener.location.reload();
window.close();
</SCRIPT>
