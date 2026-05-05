<?php
/**
 *
 * @addtotheme detection_derive detection des derives
 * Commercial entierement fermée
 *
 * @deprecated ticket 20039
 */


$ID = 156;
?>
<html>
        <head>
            <title>Détecter dérives - Commercial entierement fermée</title>
            <link rel="StyleSheet" type="text/css" href="detecter_derives.css.php" />
            <link rel="StyleSheet" type="text/css" href="/private/InterfaceAdmin.css.php" />
            <script type="text/javascript" src="/scripts/win_utils.js"></script>
            <script type="text/javascript" src="/restricted/XmlHttpGen.js"></script>
			<script type="text/javascript" src="/restricted/ajax.js"></script>
            <script type="text/vbscript"   src="/restricted/vbs/virtualexpo.vbs.php"></script>
            <?  include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.js.php";  ?>
            <?  include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.fun.js.php";  ?>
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
/*
//Ok c'est pas beau de faire en deux fois, mais j'ai pas retrouvé la division sql et le tout dans une
//requete imbriquée etait super lent. Si vous l'avez en 1 requete par division, ça m'interesse ^^

// A - on selectione toutes les sociétés éligibles (critere de sel sur PublicationWeb, StatuCom, abandoncomOK)
$sql = "
SELECT RefFiche as id, NomSociete, AssoComFr, AssoTech
from Annonceurs
where PublicationWeb=-1
  and StatuCom<>'DégradéDéfinitif'
  and abandoncomOK=0;
";
$res = mysql_load_balanced_query($sql);
$tabSoc = array();
while($lig = mysql_fetch_assoc($res)) $tabSoc[$lig['id']] = $lig;

// B - on selectione toutes les société qui ont au moins une action co ouverte (pour les meme critere)
$sql = "
select an.RefFiche as id
From Annonceurs as an
left join `Action co` as a ON an.RefFiche = a.RefFiche
where a.Validation=0
  and an.PublicationWeb=-1
  and an.StatuCom<>'DégradéDéfinitif'
  and an.abandoncomOK=0
group by an.RefFiche, a.Validation
order by an.RefFiche asc;
";
$res = mysql_load_balanced_query($sql);
$tabSocAuMoinsUn = array();
while($lig = mysql_fetch_assoc($res)) $tabSocAuMoinsUn[$lig['id']] = true;

// C - on fait la soustraction
$tabRes = array_diff_key($tabSoc, $tabSocAuMoinsUn);
$nbResultats = count($tabRes);
*/


// A 1ere requete= ligne co et0
$requetes = array();
//j'ai pas compris pourquoi les drops faisaient planter les requetes d'apres
//$requetes[] = "	DROP TEMPORARY TABLE IF EXISTS ligneCoet0;";
//$requetes[] = "	DROP TEMPORARY TABLE IF EXISTS ligneCoet1;";
$requetes[] = "	CREATE TEMPORARY TABLE " . Application::getContextBean()->getPrefixDatabaseData() . ".ligneCoet0 (INDEX(RefFiche)) ENGINE = MEMORY AS
				(	SELECT Annonceurs.RefFiche,  `Action co`.Validation
					FROM Annonceurs
					INNER JOIN `Action co` ON Annonceurs.RefFiche = `Action co`.RefFiche
					WHERE `Action co`.Validation = 0
				);";
$requetes[] = "	CREATE TEMPORARY TABLE ligneCoet1 (INDEX(RefFiche)) ENGINE = MEMORY AS
				(	SELECT Annonceurs.RefFiche
					FROM ligneCoet0
					RIGHT JOIN Annonceurs ON ligneCoet0.RefFiche = Annonceurs.RefFiche
					WHERE ligneCoet0.RefFiche Is Null
				);";
$requetes[] = "	SELECT DISTINCT Annonceurs.RefFiche as id, Annonceurs.NomSociete, Annonceurs.abandoncomOK, Annonceurs.StatuCom, Annonceurs.AssoComFr, Annonceurs.AssoTech, Annonceurs.StatuTech
				FROM Annonceurs
				INNER JOIN ligneCoet1 ON Annonceurs.RefFiche = ligneCoet1.RefFiche
				WHERE (
					Annonceurs.abandoncomOK = 0
					AND Annonceurs.StatuCom Not In ('Abandon','DégradéDéfinitif','---','EssaiDefinitif')
					AND Annonceurs.PublicationWeb =- 1
				)
				ORDER BY Annonceurs.StatuCom;";
$resultats = mysql_onlast_balanced_query($requetes);
$res=$resultats[2];
$nbResultats = mysql_num_rows($res);

$requete_derive = implode("\n\n", $requetes);

//affichage
if($nbResultats == 0){
	//tout est ok
	$tout_ok = true;
	?>
	<table cellspacing=1 cellpadding=3>
    <thead><tr><th colspan=2>Tout est OK</th></tr></thead>
    </table>
    <?php
}
else{
	$tout_ok = false;
	?>
	<br><b><?php echo $nbResultats ?> Résultats </b><br><br>
	<table cellspacing=1 cellpadding=3 class="sortable" id="tab_result_<?php echo $ID?>">
        <thead>
            <tr>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?php echo $ID?>'),1);return false;">IDSociete</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?php echo $ID?>'),2);return false;">Nom Societe</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?php echo $ID?>'),3);return false;">AssoComFr</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?php echo $ID?>'),4);return false;">StatuTech</th>
            </tr>
        </thead>
        <tbody>
	<?php
	$listeId = array();
	while($lig=mysql_fetch_assoc($res)){
		$listeId[] = $lig["id"];
		?>
		  <tr id="soc_<?php echo $lig["id"] ?>">
		      <td onClick="OuvreAccess('','<?php echo $lig['id'] ?>')" style="cursor:pointer"><?php echo $lig['id'] ?></td>
		      <td onClick="OuvreAccess('','<?php echo $lig['id'] ?>')" style="cursor:pointer"><?php echo $lig['NomSociete'] ?></td>
		      <td onClick="OuvreAccess('','<?php echo $lig['id'] ?>')" style="cursor:pointer"><?php echo $lig['AssoComFr'] ?></td>
		      <td onClick="OuvreAccess('','<?php echo $lig['id'] ?>')" style="cursor:pointer"><?php echo $lig['StatuTech'] ?></td>
		  </tr>
		<?php
	}
	?>
	</tbody>
	</table>
    <br />
    Pour chacune de ces société:
    <input 	type="button"
            value="INSERER les Actions co 'Ligne Co fermée ?'"
            onClick="majax_156(this, '<?=implode(',', $listeId)?>');"
    >
    <br />
	<?php
}

include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
</body>
</html>
