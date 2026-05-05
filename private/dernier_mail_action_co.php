<?php
/*Ce fichier est appelé par l'interface de comparaison des fiches sociétés.<br>
Il a pour but de renvoyer les mails envoyés par les commerciaux pour signaler une anomalie sur une société
(fiche incomplète ou doublons par exemple)*/

ini_set ('display_errors', 1);
ini_set ('log_errors', 0);
include("/home/dirind/www/www/scripts/load_balancer.php");

echo "<b>Liste des lignes ouvertes au nom de ".$_GET["assotech"]."</b><br>";

$query="SELECT *
		FROM `Action co`
		WHERE RefFiche='".$_GET["societe"]."'
		  AND `IdentifCom`='".$_GET["assotech"]."'
		  AND Validation='0'
		ORDER by DateActionCo DESC";
//echo $query."<br>";
$res=mysql_load_balanced_di9_query($query);

?>
<link rel="stylesheet" href="../r/FicheSociete_Style.css" type="text/css">
<?

if($res && mysql_num_rows($res)>0){?>
	<Table>
	<tr><td width='123' height='30'>&nbsp;</td><td width='150'>&nbsp;</td><td>&nbsp;</td></tr>
	<tr><td>DateActionCo</td><td>Titre</td><td>Commentaires</td></tr>
<?php while($row=mysql_fetch_array($res)){
		aff_info_mail($row);
	  }?>
	</Table>
<?php
}
else{
	echo "<br /><br />Aucun mail relatif à cette société n'a été trouvé dans la base de données des actions commerciales<br><br>";
}





function aff_info_mail($row){
	$date = mb_substr($row['DateActionCo'], 0, 10, PROJECT_CHARSET);
	$heure = '';
	if ($row['heureActionCo'] && mb_strlen($row['heureActionCo'], PROJECT_CHARSET)>0){
		$heure = mb_substr($row['heureActionCo'], 11, 5, PROJECT_CHARSET);
	}
	?>
	<tr style="border-top:1px">
		<td><?php echo "$date $heure";?></td>
		<td><?php echo $row['Titre'];?></td>
		<td><?php echo $row['Comentaires'];?></td>
	</tr>
<?php }?>
