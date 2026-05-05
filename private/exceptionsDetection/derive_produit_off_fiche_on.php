<?php
/**
 * Permet de lister les fiches on ayant des produits off
 */
include_once("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/statutcom.inc.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

// Appel Ajax : on précise l'encodage car il est interprété comme UTF8 par défaut par le navigateur.
if(FALSE === headers_sent()) {
    header('Content-Type: text/html; charset=' . PROJECT_CHARSET);
}

// si y a un truc dans todo c'est l'appel ajax pour supprimer les erreurs
if (isset($todo)&&$todo=="supprimer"){
	$requete_suppr = "UPDATE Societe SET Societe.StatutCom=1 WHERE Societe.StatutCom=0;";
	$res=mysql_load_balanced_query($requete_suppr);
	$res=true;
	if($res){
		echo("1");
	}
	else{
		echo("0");
	}
}
else{
	$tout_ok = true;
	$ID = 108;
    $requete_derive="

        SELECT
            Societe.ID,
            GROUP_CONCAT(DISTINCT Produit.ID SEPARATOR ', ') AS ProduitIDS,
            Societe.Nom,
            Societe.PWD,
            COUNT(Societe.ID) AS NbProd,
            AssoCom,
            AssoTech
        FROM
            Societe
            INNER JOIN Produit
                ON Societe.ID = Produit.RefSociete
                    LEFT OUTER JOIN ModifProduitStand
                    ON ModifProduitStand.ID = Produit.ID
        WHERE
        (
            Produit.VisibleEnLigne='0'
            AND
            Societe.StatutCom>0
            AND
            ModifProduitStand.ID IS NULL
        )
        GROUP BY Societe.ID

    ";
    $req_access="
        SELECT Annonceurs.RefFiche,Annonceurs.NomSociete,COUNT(Annonceurs.RefFiche) AS NbProd
        FROM Annonceurs LEFT JOIN Produit ON Annonceurs.RefFiche = Produit.RefSociete
        WHERE (((Produit.VisibleEnLigne)='0') AND ((Annonceurs.PublicationWeb)=-1))
        GROUP BY Annonceurs.RefFiche
        ;

    ";

    $res = mysql_load_balanced_query($requete_derive);

    //echo "<table cellspacing=\"1\" cellpadding=\"3\" style=\"text-align:center;\" id=\"matable106\">\n";
    if($res && mysql_num_rows($res)>0){

        $tout_ok = false;

		if(!isset($script_deriv)){
		?><html>
		<head>
			<title>Détecter dérives</title>
			<link rel="StyleSheet" type="text/css" href="detecter_derives.css.php" />
			<link rel="StyleSheet" type="text/css" href="/private/InterfaceAdmin.css.php" />
			<script type="text/javascript" src="/scripts/win_utils.js"></script>
			<script type="text/javascript" src="/restricted/XmlHttpGen.js"></script>
			<script type="text/vbscript" src="/restricted/vbs/virtualexpo.vbs.php"></script>
			<?php	include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.js.php";	?>
			<?php	include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.fun.js.php";	?>
			<script language="javascript" type="text/javascript">
				// <![CDATA[
			<?	 include "exceptionsDetection/detecter_derives.fun.js";		?>
				// ]]>
			</script>
			<script language="javascript" type="text/javascript" >
				// <![CDATA[
				<?	include "exceptionsDetection/detecter_derives.util.js"; ?>
				// ]]>
			</script>
			<style type="text/css">
				#tab_result_<?=$ID?> td {
					background-color:#3246C8;
				}

				#tab_result_<?=$ID?> {
					background-color:#FF9600;
				}
			</style>
		</head>
		<body>
		<?php
		}
		else{
		include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.js.php";
		include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.fun.js.php";
		?>
			<script language="javascript" type="text/javascript">
				// <![CDATA[
				<?php include "exceptionsDetection/detecter_derives.fun.js";?>
				// ]]>
			</script>
		<?php
		}
        echo "<span style=\"font-weight:bold;\">".mysql_num_rows($res)." Résultats</span>\n<br />\n";

        echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\" style=\"text-align:center;\">\n";
        echo "
            <thead>
            <tr>
            <th class=\"number sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">ID Societe</th>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">Nom de la société</th>
            <th class=\"number sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">Nb de produits offline</th>
            <th class=\"text sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),5);return false;\">AssoComFr</th>
            <th class=\"text sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),6);return false;\">AssoTech</th>

            <th class=\"nosort\">Fiche Société</th>
            <th class=\"nosort\">Supprimer le produit</th>

            </tr>
            </thead>\n";
        echo "<tbody>";
		while($row = mysql_fetch_assoc($res)) {
			$passmagique=makeW2aiSoc($row['PWD']);
			$lien_fiche_soc="https://".make_url_site($l,'admin')."/restricted/FicheSociete.php?s=".$row['ID']."&w=".$passmagique."&droit=on";
			echo "<tr id='tr".$ID."_".$row['ID']."'>\n";
            echo "<td name='IdSoCiEtE'>&nbsp;".$row['ID']."</td><td>".$row['Nom']."</td><td>".$row['NbProd']."</td>";
			echo "<td>".$row['AssoCom']."</td><td>".$row['AssoTech']."</td>\n";
            echo "<td><a href=\"".$lien_fiche_soc."\" onclick=\"window.open(this.href);return false;\">Aller à la fiche</a></td>";
            echo "<td><input value='Supprimer le(s) produit(s)' onclick=\"suppr_prod('".$row['ProduitIDS']."','108','".$row['ID']."');\" type=\"button\"></td>";
            echo "</tr>\n";
		}
        echo "</tbody>";
	}
	if( $tout_ok ) {

        echo "<table cellpadding=\"3\" style=\"text-align:center;\">\n";
        echo "<tr><th colspan=\"4\">Tout est OK</th></tr>\n";

	}
	echo("</table>\n");
	echo("<script language='javascript' type='text/javascript' src='/private/liste_tecos_soc.js.php'></script>\n");
	echo("<script language='javascript' type='text/javascript'>
	divtab = document.getElementById('tab_result_$ID');
	add_OuvreAccess(divtab);
</script>");
	include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");
}
?>
