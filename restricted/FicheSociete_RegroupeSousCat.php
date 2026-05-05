<?php

/**
* @theme Fiche Societe
* affichage des cat-souscat dans lesquelles on trouve le mot clé... avec regroupement au niveau des sous-cat
*
* @param : liste des cat => $cat_sel
* @param : liste des souscat => $souscat_sel
*
*/

$table_souscat = array();
$tab_asso = array();
$label_cat = array();
$tab_label_souscat = array();

$nb_cat = count($cat_sel);
for($i=0;$i<$nb_cat;$i++)
{
	$label_cat[] = recup_label_cat($cat_sel[$i],$langue);
	$tab_label_souscat[] = recup_label_souscat($souscat_sel[$i],$langue);
}
$nb_souscat = count($tab_label_souscat);
for($i=0;$i<$nb_souscat;$i++)
{
	$tab_asso[$tab_label_souscat[$i]][] = $label_cat[$i];
}
$num_cle = 0;
$tab_keys = array_keys($tab_asso);

foreach ($tab_asso as $table_souscat)
{
	$nb_souscat_tab = count($table_souscat);
	for($i = 0; $i<$nb_souscat_tab;$i++)
	{

		?>
		<TR>
		<?php
		if($i==0)
		{
			?>
			<td bgcolor="#F3F3F3" align="right"><FONT color="#808080"><?=$table_souscat[$i]?></FONT></td>
			<TD bgcolor="#F3F3F3" align="left" rowspan="<?=$nb_souscat_tab?>">
			<?=$tab_keys[$num_cle]?>
			</td>
			<?php
			$souscat_sel[$num_cle] = preg_replace("/&#/","\&#",$souscat_sel[$num_cle]);
			$tab_keys[$num_cle] = preg_replace("/&#/","\&#",$tab_keys[$num_cle]);
			if($supprimer)
			{
				?>
			<TD rowspan="<?=$nb_souscat_tab?>" style="cursor:hand" onClick="supprimer('<?=$num_cle?>','<?=addslashes($souscat_sel[$num_cle]);?>','<?=$tab_keys[$num_cle]?>')"><FONT color="#0000FF">
			Supprimer</FONT>
			</td>

			<?php
			}
		}
		else
		{
			?>
			<td bgcolor="#F3F3F3" align="right"><FONT color="#808080">
			<?=$table_souscat[$i]?>
			</FONT>
			</td>
			<?php
		}
		?>
		</TR>
		<?php
	}

	$num_cle++;

}


?>
