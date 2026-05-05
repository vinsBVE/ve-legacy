<html>

<?php

include("../scripts/load_balancer.php");
include("../scripts/UpCountry.fun.php");

	if(!$orderby) $orderby = "StatCoord.NbClic";
	if(!$order) $order = "desc";
	$query_stat = "select StatCoord.ID, StatCoord.NbClic, Societe.Nom, DATE_FORMAT(StatCoord.DatePremier,'%d-%m-%Y&nbsp;%H:%i:%s'), DATE_FORMAT(StatCoord.DateDernier,'%d-%m-%Y&nbsp;%H:%i:%s') , StatCoord.DatePremier, StatCoord.DateDernier from StatCoord inner join Societe on Societe.ID = StatCoord.ID where 1 order by $orderby $order ";
	$result = mysql_load_balanced_query($query_stat,"sql");
	if($result ) $total = mysql_num_rows($result);
	else $total = 0;

	if(!$nbParPage) $nbParPage = 100;
	if(!$page) $page = 1;

	$totalPage = floor($total/$nbParPage) + 1;
?>

<head>
<script language="Javascript">

function order_by(colname){
	var o = "desc";
	if(colname == "<?php echo "$orderby" ?>" ) {
		o = "<?php if($order=="desc") echo "asc";else echo "desc"; ?>";
	}
	document.location="stat_coord.php?orderby="+colname+"&order="+o;
}

function ouvrir_societe(socid){
	var societe_win = window.open("../scripts/Societe.php?fiche_societe_only=1&l=Fr&s="+socid, 'societe', 'status=0, scrollbars=1, resizable=1, width=750, height=550, left=80, top=80');
	societe_win.focus();
}

function go_to_next(){
	document.location="stat_coord.php?page=<?php echo $page+1;?>&orderby=<?php echo "$orderby"; ?>&order=<?php echo "$order"; ?>";
}

function go_to_first(){
	document.location="stat_coord.php?page=1&orderby=<?php echo "$orderby"; ?>&order=<?php echo "$order"; ?>";
}

function go_to_end(){
	document.location="stat_coord.php?page=<?php echo $totalPage; ?>&orderby=<?php echo "$orderby"; ?>&order=<?php echo "$order"; ?>";
}

function go_to_back(){
	document.location="stat_coord.php?page=<?php echo $page-1;?>&orderby=<?php echo "$orderby"; ?>&order=<?php echo "$order"; ?>";
}

</script>



<title>Statistiques sur les coordonnées société</title>

</head>
<body  bgcolor="<?= $SITE_BGCOLOR ?>" marginwidth="0" marginheight="0" leftmargin="0" topmargin="0">

<center>

<font face="Arial, Helvetica, sans-serif" size="4" color="#FFFFFF">Statistiques sur les coordonnées société</font>
<br><br>

<?php
	//$query_stat = "select StatProd.ID, Societe.ID, StatProd.NBAff, Societe.Nom from StatProd inner join Produit on Produit.ID = StatProd.ID inner join Societe on Societe.ID = Produit.RefSociete order by $orderby $order ";
	$query_stat .= " limit ".($page-1)*$nbParPage.", ".$nbParPage;
	echo "<!-- $query_stat -->";

	$result_stat = mysql_load_balanced_query($query_stat, "sql");

	echo "<center><table><tr><td bgcolor=\"".$SITE_FGCOLOR."\" valign=\"middle\">";

		if( $page > 1 ) {
			echo "<input type='button' value='<<' name='first' onClick='javascript:go_to_first();'>&nbsp;";
			echo "&nbsp;<input type='button' value='<' name='back' onClick='javascript:go_to_back();'>&nbsp;&nbsp;&nbsp;";
		}
		echo "<font face=\"Arial, Helvetica, sans-serif\" size=\"2\">Page ".$page." / ".$totalPage . " (".$total . " enreg.)";
		if( $page < $totalPage ) {
			echo "&nbsp;&nbsp;&nbsp;<input type='button' value='>' name='next' onClick='javascript:go_to_next();'>&nbsp;";
			echo "&nbsp;<input type='button' value='>>' name='end' onClick='javascript:go_to_end();'>";
		}

	echo "</td></tr><tr><td align=\"center\"><font face=\"Arial, Helvetica, sans-serif\" size=\"1\" color=\"#FFFFFF\">Nombre par page : ";
	echo "$nbParPage";
	echo "</font></td></tr></table></center>";

?>

<br>

<table bgcolor="<?= $SITE_FGCOLOR ?>" cellspacing="0" border="1" bordercolor="#FFFFFF" width="1000">
<tr>
<td width="100" align="center"><font face="Arial, Helvetica, sans-serif" size="2"><a href="javascript:order_by('StatCoord.ID');">ID Societe</a></font></td>
<td width="250" align="center"><font face="Arial, Helvetica, sans-serif" size="2"><a href="javascript:order_by('Societe.Nom');">Nom société</a></font></td>
<td width="300" align="center"><font face="Arial, Helvetica, sans-serif" size="2"></font></td>
<td width="150" align="center"><font face="Arial, Helvetica, sans-serif" size="2"><a href="javascript:order_by('StatCoord.DatePremier');">1er&nbsp;clic</a></font></td>
<td width="150" align="center"><font face="Arial, Helvetica, sans-serif" size="2"><a href="javascript:order_by('StatCoord.DateDernier');">Dernier&nbsp;clic</a></font></td>
<td width="100" align="center"><font face="Arial, Helvetica, sans-serif" size="2"><a href="javascript:order_by('StatCoord.NbClic');">Nombre de clic</a></font></td>
<td align="center">&nbsp;</td>
</tr>
<?php
		while( $result_stat && $data = mysql_fetch_row($result_stat) ) {

			$societe_id = $data[0];
			$nb_clic = $data[1];
			$societe_nom = $data[2];
			$societe_adresse = $data[3];
			$date_premier_str = $data[4];
			$date_dernier_str = $data[5];
			$date_premier = $data[6];
			$date_dernier = $data[7];
?>

<tr bgcolor="#EEEEEE" onmouseover="if (typeof(this.style) != 'undefined') this.style.backgroundColor = '#CCFFCC'" onmouseout="if (typeof(this.style) != 'undefined') this.style.backgroundColor = ''">
<td align="center">
<font face="Arial, Helvetica, sans-serif" size="2"><?php echo $societe_id ; ?></font>
</td>
<td align="center">
<font face="Arial, Helvetica, sans-serif" size="2"><?php echo $societe_nom ; ?></font>
</td>
<td align="center">
<font face="Arial, Helvetica, sans-serif" size="2"><?php
	if($societe_adresse) {
		echo "<a target=\"_blank\" href=\"".$societe_adresse."\">" . mb_substr($societe_adresse, 0, 50, PROJECT_CHARSET);
		if (mb_strlen($societe_adresse, PROJECT_CHARSET)>50) echo "...";
		echo "</a>" ;
	}
	else {
		echo "&nbsp;";
	}
	?>
	</font>
</td>
<td align="center">
<font face="Arial, Helvetica, sans-serif" size="2"><?php if($date_premier!=0) echo $date_premier_str ; else echo "n/a"; ?></font>
</td>
<td align="center">
<font face="Arial, Helvetica, sans-serif" size="2"><?php if($date_dernier!=0) echo $date_dernier_str ; else echo "n/a"; ?></font>
</td>
<td align="center">
<font face="Arial, Helvetica, sans-serif" size="2"><?php echo $nb_clic ; ?></font>
</td>
<td align="center" valign="middle">
<a href="javascript:ouvrir_societe('<?php echo $societe_id ; ?>');"><img border="0" src="/images_<?= $SITE_ID ?>/2ai/loupe.gif"></a>
</td>
</tr>

<?php
		}
?>

<tr>
<td colspan="6">
&nbsp;
</td>
</tr>
</table>

<br>
<?php
	echo "<center><table><tr><td bgcolor=\"".$SITE_FGCOLOR."\" valign=\"middle\">";

		if( $page > 1 ) {
			echo "<input type='button' value='<<' name='first' onClick='javascript:go_to_first();'>&nbsp;";
			echo "&nbsp;<input type='button' value='<' name='back' onClick='javascript:go_to_back();'>&nbsp;&nbsp;&nbsp;";
		}
		echo "<font face=\"Arial, Helvetica, sans-serif\" size=\"2\">Page ".$page." / ".$totalPage . " (".$total . " enreg.)";
		if( $page < $totalPage ) {
			echo "&nbsp;&nbsp;&nbsp;<input type='button' value='>' name='next' onClick='javascript:go_to_next();'>&nbsp;";
			echo "&nbsp;<input type='button' value='>>' name='end' onClick='javascript:go_to_end();'>";
		}

	echo "</td></tr><tr><td align=\"center\"><font face=\"Arial, Helvetica, sans-serif\" size=\"1\" color=\"#FFFFFF\">Nombre par page : ";
	echo "$nbParPage";
	echo "</font></td></tr></table></center>";
?>

</center>
</body>
</html>
