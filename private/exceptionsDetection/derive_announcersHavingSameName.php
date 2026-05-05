<?php
/**
 * @auth	Thin Z Aung
 * @date	09th Oct 2009
 * @desc	This exception file will display the list of societies that have the same name
 * 			The user can add the particular company by clicking on Ignore button
 * 			The user also can manage the Ignore List of company
 */
	include_once("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
	include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

	$ID = 172;
    $countError = 0;

	$tout_ok = true;

    $selectStmt="
					SELECT
							Annonceurs.RefFiche,
							Annonceurs.NomSociete,
							Annonceurs.CptAsso,
							Annonceurs.CptSoc,
							Annonceurs.CptWeb,
							Annonceurs.StatuTech
					FROM
							Annonceurs
					WHERE
							(((Annonceurs.CptAsso)=0 Or (Annonceurs.CptAsso) Is Null)
							AND ((Annonceurs.CptSoc)>1)
							AND ((Annonceurs.CptWeb)>1))
					ORDER BY
							Annonceurs.NomSociete; ";
    $res = mysql_load_balanced_di9_query($selectStmt);
    $countError = mysql_num_rows($res);

	if ($res && $countError > 0) {
		$tout_ok = false;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
		<head>
			<title>Détecter dérives</title>
			<link rel="StyleSheet" type="text/css" href="detecter_derives.css.php" />
			<link rel="StyleSheet" type="text/css" href="/private/InterfaceAdmin.css.php" />
			<script type="text/javascript" src="/scripts/win_utils.js"></script>
			<script type="text/javascript" src="/restricted/XmlHttpGen.js"></script>
			<script type="text/vbscript" src="/restricted/vbs/virtualexpo.vbs.php"></script>
			<?	include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.js.php";	?>
			<?	include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.fun.js.php";	?>
			<script language="javascript" type="text/javascript">
				// <![CDATA[
				<?	include "exceptionsDetection/detecter_derives.fun.js";		?>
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
					margin-left: 10px;
				}
				table{
					background-color:<?php echo $SITE_BGCOLOR;?>;
				}
				#ignoreList{
					margin-left: 10px;
				}
			</style>
		</head>
		<body>
<?php }	?>
       		<span style="font-weight:bold;margin-left:10px;"><? echo mysql_num_rows($res)?> Résultats</span><br />

       		<table id="tab_result_<?=$ID?>" class="sortable" cellspacing="1" cellpadding="3" style="text-align:center;">
                <thead>
            		<tr>
						<th class="number sortcol" onclick="SortableTable.sort($('tab_result_$ID'),1);return false;">RefFiche</th>
				        <th class="sortcol" onclick="SortableTable.sort($('tab_result_$ID'),2);return false;">Nom Société</th>
				        <th class="text sortcol" onclick="SortableTable.sort($('tab_result_$ID'),3);return false;">StatuTech</th>
				        <th class="nosort">Ignore Fiche Société</th>
					</tr>
            	</thead>
				<tbody>
  <?php
  		$tab = ignoreListLoad( $ID , "all");
  		foreach($tab as $detail){
  			$dataIgnoreList = explode("§!§",$detail);
  			$ignoreID[] = $dataIgnoreList[0];
  			$ignoreDate[] = $dataIgnoreList[1];
  		}
  		while($row = mysql_fetch_assoc($res)) {
  			$style = '';
  			$date = '';
  			if(in_array($row['RefFiche'],$ignoreID)){
  				$index = array_search($row['RefFiche'],$ignoreID);
  				$style = 'style="background-color: #FF0000;"';
  				$date = $ignoreDate[$index];
  			}
  ?>
					<tr id="tr<?php echo $ID?>_<?php echo $row['RefFiche']?>">
						<td id="IdSoCiEtE<?php echo $ID?>_<?php echo $row['RefFiche']?>" <?php echo $style?>>&nbsp;
							<a href="#" onclick="OuvreAccess('', '<?=$row['RefFiche']?>');return false;">
            					<?php echo $row['RefFiche']?>
            				</a>
            			</td>
            			<td id="NomSociete<?php echo $ID?>_<?php echo $row['RefFiche']?>" <?php echo $style?> ><?php echo $row['NomSociete']?></td>
            			<td id="StatuTech<?php echo $ID?>_<?php echo $row['RefFiche']?>" <?php echo $style?> ><?php echo $row['StatuTech']?></td>
			           	<td id="Button<?php echo $ID?>_<?php echo $row['RefFiche']?>" <?php echo $style?>>
	<?php	if($date != '') {
							echo $date;
			}
			else {
	?>
			           		<input value="Ignore Fiche Société(s)" type="button" onclick="except('<?php echo $ID?>','<?php echo $row['RefFiche'];?>','<?php echo date('Y-m-d');?>');" />
	<?php	}	?>
			           </td>
           			</tr>
<?php 	} ?>
				</tbody>
        	</table>
        	<br />
        	<br />
        	<div id="ignoreList">
        		<?php ignoreListDisplay($ID,"RefFiche",false,false,false,false,true); //to display the exception list?>
        	</div>
        </body>
</html>
<?php
include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
