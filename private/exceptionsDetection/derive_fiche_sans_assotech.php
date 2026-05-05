<?php
/**
 *
 * @addtotheme detection_derive detection des derives
 * derive faisant ressortir les fiches sans assoTech
 *
 */


$ID = 154;
$countError = 0;
?>
<html>
        <head>
            <title>Détecter dérives - Fiche Sans AssoTech</title>
            <link rel="StyleSheet" type="text/css" href="detecter_derives.css.php" />
            <link rel="StyleSheet" type="text/css" href="/private/InterfaceAdmin.css.php" />
            <script type="text/javascript" src="/scripts/win_utils.js"></script>
            <script type="text/javascript" src="/restricted/XmlHttpGen.js"></script>
            <script type="text/vbscript" src="/restricted/vbs/virtualexpo.vbs.php"></script>
            <?php  include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.js.php";  ?>
            <?php  include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.fun.js.php";  ?>
            <script language="javascript" type="text/javascript">
                // <![CDATA[
            <?   include "exceptionsDetection/detecter_derives.fun.js";     ?>
                // ]]>
            </script>
            <script language="javascript" type="text/javascript" >
                // <![CDATA[
                <?  include "exceptionsDetection/detecter_derives.util.js"; ?>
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

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$sql = "SELECT
    Annonceurs.RefFiche AS ID,
    Annonceurs.CatDefSite
FROM
    Annonceurs
WHERE
    (AssoTech IS NULL OR AssoTech = '')
    AND Annonceurs.StatuTech NOT IN('A juger - Revendeurs', 'Pas à faire', 'Refus total')
    AND Annonceurs.StatuTech NOT LIKE ('A définir%');";
$res = mysql_load_balanced_query($sql);
$countError = mysql_num_rows($res);

if (0 == $countError) {
	//tout est ok
	?>
	<table cellspacing=1 cellpadding=3>
    <thead><tr><th colspan=2>Tout est OK</th></tr></thead>
    </table>
    <?php
}
else{
	?>
	<br><b><?=$countError?> Résultats </b><br><br>
	<table cellspacing=1 cellpadding=3 class="sortable" id="tab_result_<?php echo $ID?>">
        <thead>
            <tr>
                <th class="sortcol" onclick="SortableTable.sort($('tab_result_<?php echo $ID?>'),1);return false;">IDSociete</th>
                <th class="sortcol" onclick="SortableTable.sort($('tab_result_<?php echo $ID?>'),2);return false;">AssoTech Proposé</th>
                <th class="nosort"></th>
            </tr>
        </thead>
        <tbody>
<?php
    // On récupère la liste des AssoTech.
    $sqlAssoTech = "SELECT distinct Assotech FROM Cat;";
    $resAssoTech = mysql_load_balanced_query($sqlAssoTech);
    $numAssoTech = mysql_num_rows($resAssoTech);

    if($numAssoTech > 0) {
        $arrAssoTech = array();
        while($rowsAssoTech = mysql_fetch_assoc($resAssoTech)){
            $arrAssoTech[] = $rowsAssoTech["Assotech"];
        }
    }

	while($rows = mysql_fetch_assoc($res)) {
        // Initialisation de nb de produits trouvés.
        $numProd = 0;

        // Si un CatDefSite est présent dans la fiche, on propose l'assotech associé.
        if (NULL !== $rows["CatDefSite"]) {
            $sqlTech = sprintf("SELECT Cat.AssoTech as assoTech FROM Cat WHERE Cat.ID = '%s'", mysql_real_escape_string(trim($rows["CatDefSite"])));
            $resTech = mysql_load_balanced_query($sqlTech);
            $nbRowsAssoTech = mysql_num_rows($resTech);
            // Si la cat existe
            if ($nbRowsAssoTech > 0) {
                $rowAssoTech = mysql_fetch_assoc($resTech);
                $arrAssoTech = array($rowAssoTech["assoTech"]);
                $assoTechPropose = $arrAssoTech[0];
            }
        }

        // Si on n'a pas de catDefSite ou que celui existant ne remonte aucun assotech (mauvais catID).
        if (NULL === $rows["CatDefSite"] || $nbRowsAssoTech === 0) {
            $sqlProd = "SELECT
                            Cat.AssoTech as assoTech,
                            Cat.ID as IDCat
                        FROM Produit
                        INNER JOIN ScenarioSubCat as L1
                            ON L1.scenarioId = Produit.scenarioId
                        INNER JOIN LienCatSousCat AS L2
                            ON L2.RefSousCat = L1.subCatId
                        INNER JOIN Cat
                            ON Cat.ID = L2.RefCat
                        WHERE Produit.RefSociete = '".$rows["ID"]."'";
            $resProd = mysql_load_balanced_query($sqlProd);
            $numProd = mysql_num_rows($resProd);

            if($numProd > 0){
                while($rowsProd = mysql_fetch_assoc($resProd)){
                    $assoTech[$rowsProd["IDCat"]] = $rowsProd["assoTech"];
                    $nbCat[$rowsProd["IDCat"]]++;
                }

                arsort($nbCat);
                $cat = array_keys($nbCat);
                $catPrincipale = $cat[0];


                $assoTechPropose = $assoTech[$catPrincipale];
            } else{
                $assoTechPropose = "Aucun produit associé";

                if (1 == count($arrAssoTech)) {
                    $assoTechPropose = $arrAssoTech[0];
                }
            }
        }

		?>
		  <tr id="soc_<?=$rows["ID"] ?>">
		      <td onclick="OuvreAccess('','<?=$rows["ID"] ?>')" style="cursor:pointer"><?=$rows["ID"] ?></td>
		      <td><?=$assoTechPropose ?></td>
		      <td>
<?php
    if($numProd > 0) { ?>
        <button onclick="modifyAssoTech('<?=$assoTechPropose ?>','<?=$rows["ID"] ?>','soc_<?=$rows["ID"] ?>')">Accepter l'assoTech proposé</button>
<?php } else {
        // Si on a un seul assotech (ex. sur ar et ag).
        if (1 == count($arrAssoTech)) { ?>
            <button onclick="modifyAssoTech('<?=$arrAssoTech[0] ?>','<?=$rows["ID"] ?>','soc_<?=$rows["ID"] ?>')">Accepter l'assoTech proposé</button>
        <?php } else {
        ?>
        <select onchange="chooseAssoTech(event);" data-company="<?=$rows["ID"] ?>">
            <option value="">---- Choisir un AssoTech ----</option>
            <?php foreach ($arrAssoTech as $assoTech) { ?>
                <option value="<?=$assoTech?>"><?=$assoTech?></option>
            <?php } ?>
        </select>
<?php }
    }
?>
		  </tr>
<?php
	}
	?>
	</tbody>
	</table>
	<?php
}

$requete_derive = $sql;
include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
</body>
</html>
