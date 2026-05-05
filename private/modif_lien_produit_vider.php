<?php
include "/home/dirind/www/" . $SITE_NAME . "/scripts/load_balancer.php";
include "/home/dirind/www/" . $SITE_NAME . "/scripts/cookies.fun.php";
include "/home/dirind/www/" . $SITE_NAME . "/restricted/restricted_auth.fun.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/nifty/divArrondie.class.php";
include_once '/home/dirind/www/' . $SITE_NAME . '/scripts/traitement_global/logActionAnnonceurs.inc.php';

ini_set("max_execution_time","0");
if ($_POST["params"]) {
    parse_str($_POST["params"]);
}

$divArr = new divArrondie(array('divAlerte'));
$divArr->setDegrade('divAlerte', TRUE);

if ("ProdDetail" === $table) {
	$table = "Produit";
	$champ = "ID";
	$champ_modif = "IDPLien";
	$produits = array();
} elseif ("Produit" === $table) {
	$champ = "ID";
	$champ_modif = "IDPLien";
} else {
	$champ = "RefProduit";
	$champ_modif = "Lien";
}

$cumulIdProd = array();
$html = '<ul>';
for ($i = 0; $i < $cpt; $i++) {
	$p_id = "p" . $i;
	$l_id = "l" . $i;
	$lg = explode(",", $$l_id);
	$s_id = "s" . $i;
	for ($j = 0; $j < count($lg); $j++) {
		$query_update = "UPDATE " . $table . " SET " . $champ_modif . $lg[$j] . "='' WHERE `" . $champ . "`='" . $$p_id . "'";
		mysql_load_balanced_query($query_update);
        $query_update_brokenLinks = "UPDATE ProdDetailBrokenLinks SET Lien" .  $lg[$j] . "Nb = 0 WHERE RefProduit ='" . $$p_id . "'";
        mysql_load_balanced_query($query_update_brokenLinks);
		$html.= '<li><b>' . $$p_id . '</b> en langue <b>' . $lg[$j] . '</b> a été vidé</li>';
		$cumulIdProd[] = $$p_id;

        //Recherche Sociéte
        $sql = 'SELECT RefSociete FROM Produit WHERE ID =' . $$p_id;
        $res = mysql_load_balanced_query($sql);
        if ($res && mysql_num_rows($res) > 0) {
            $row = mysql_fetch_assoc($res);
            $societe = $row['RefSociete'];
        }

        //logAction
        $Detail = "Suppression d'un IDPLien cassé , pour le produit " . $$p_id . " de la société " . $societe . " en " . $lg[$j];
        $IDSociete = $societe;
        $Profil = "INTERNE";
        $TypeElement = "IDP_LIEN";
        $IDElement = $$p_id;
        logAction($IDSociete, $Profil, $TypeElement, $IDElement, 'SUPPRESSION', $Detail);
	}
}

if ("Produit"  === $table && count($cumulIdProd) > 0) {
	$tabIdProd = array_unique($cumulIdProd);
	$sql = "
		SELECT DISTINCT RefFiche
		FROM "  . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs a
		LEFT JOIN " . $SITE_ID . ".Produit p ON a.RefFiche = p.RefSociete
		WHERE p.ID IN (" . implode(', ', $tabIdProd) . ");";
	$res = mysql_load_balanced_query($sql);
	$cumulIdSoc = array();
	while ($lig = mysql_fetch_assoc($res)) {
        $cumulIdSoc[] = $lig['RefFiche'];
    }

	$tabIdSoc = array_unique($cumulIdSoc);
	if (count($tabIdSoc) > 0) {
		$query_update = "UPDATE " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs SET ServiceImpossibleIDPLien = NULL WHERE RefFiche IN (" . implode(', ', $tabIdSoc) . ")";
		mysql_load_balanced_query($query_update);
		$html .= '<li>La date de ServiceImpossibleIDPLien a été vidé pour les société <b>' . implode(', ', $tabIdSoc) . '</b></li>';
	}
}
$html .= '</ul>';
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
       	<?=$divArr->getHtmlHead()?>
        <title>Suppression des liens produits / Produits presse</title>
		<link href="/scripts/global.css.php" rel="stylesheet" type="text/css" />
    </head>
    <body style="background-color:<?php echo $SITE_BGCOLOR;?>">
        <div id='divAlerte' style="position:absolute; width:90%; top:10%; left:5%; background-color:#FFFFFF;">
			<table>
                <tr>
                    <td style="padding:15px;" >
                        <div style="text-align:center;">
                           <input 	type="button"
                                    onclick="window.opener.location.href = window.opener.location.href; window.close();"
                                    value="Fermer la fenêtre" />
                        </div>
                        <p><b>Les actions suivantes ont été réalisées</b></p>
                        <?=$html?>
                    </td>
                </tr>
            </table>
		</div>
    </body>
</html>