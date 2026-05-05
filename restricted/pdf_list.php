<?php
if(!$IDSociete) die("IDSociete manquant !\n");
include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include("/home/dirind/www/".$SITE_NAME."/scripts/Translator.php");
require_once VE_COMMONS_CONFIG_PATH . 'enums/PDFStatusEnum.class.php';
?>
<html>
<head>
<title>PDF Liste</title>
<script language="JavaScript" src="/scripts/win_utils.js" type="text/javascript"></script>
</head>
<body>
<?php
$q = "select ID, Langue, PDFStatus, Title, Pages, PageCouv,IDRegroup from PDF where IDSociete='".$IDSociete."' and PDFStatus != '" . PDFStatusEnum::ERROR . "' order by IDRegroup asc, ID asc";
$r = mysql_load_balanced_query($q);
?>
<script language='javascript' type='text/javascript'>

function pdf_show(pdf_id){
	pdf_search_win = window.open('/restricted/pdf_search.php?IDSociete=<?=$IDSociete?>&pdf_id='+pdf_id+'&pdf_list='+document.getElementById('pdf_list').value+'&todo=list&setIDVI=non','pdf_search_win','scrollbars=0, resizable=1,status=0,'+max_size(0.90,0.85));
	pdf_search_win.focus();
}

function pdf_search(){
	if(document.getElementById('pdf_keyword').value.length<=1)return;
	pdf_search_win = window.open('/restricted/pdf_search.php?IDSociete=<?=$IDSociete?>&pdf_list='+document.getElementById('pdf_list').value+'&todo=search&setIDVI=non&pdf_keyword='+document.getElementById('pdf_keyword').value,'pdf_search_win','scrollbars=0, resizable=1,status=0,'+max_size(0.90,0.85));
	pdf_search_win.focus();
}
</script>

<center>
<font face='arial,helvetica,sans-serif' size=2><b>Catalogues</b></font> <img src='/images_<?=$SITE_ID?>/2ai/lien-pdf.gif' border=0><br><br>
<?php if($r && mysql_num_rows($r)){?>
<table cellspacing=0 cellpadding=5 style='border-collapse:collapse' width=450>
<?php
$regroupements = array();
while($r && $d=mysql_fetch_assoc($r)){
	if($d["IDRegroup"] && $d["IDRegroup"]!="0"){
		$regroupements[$d["IDRegroup"]]++;
	}
}
mysql_data_seek($r, 0);
$old_id_regroup = 0;
$pdf_list = array();
while($r && $d=mysql_fetch_assoc($r)){
	$pdf_list[] = $d["ID"];
?>
<tr>
<?php
	if( ($regroupements[$d["IDRegroup"]]) && ($d["IDRegroup"]!=$old_id_regroup)){
		echo "<td align=center rowspan='".$regroupements[$d["IDRegroup"]]."' style='font-family:arial,helvetica,sans-serif;font-size:10px;border-left:1px dashed #666666;border-top:1px dashed #666666;border-bottom:1px dashed #666666;'>".$d["IDRegroup"]."</td>";
	}
	elseif( $d["IDRegroup"]=="0" ){
		echo "<td style='cellspacing'></td>";
	}

?>
<td align=center style='border:1px solid #C0C0C0' bgcolor='<?=(($d["PDFStatus"]=='OK')?("#FFFFFF"):("#CCCCCC"))?>'><? if(file_exists("/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/".$IDSociete."/".$d["ID"]."_".$d["PageCouv"].".jpg")){ ?><img src='/pdf/repository_<?=$SITE_ID?>/<?=$IDSociete?>/<?=$d["ID"]?>_<?=$d["PageCouv"]?>.jpg' style='border:1px solid #AAAAAA'><? } ?></td>
<td align=left style='border:1px solid #C0C0C0' bgcolor='<?=(($d["PDFStatus"]=='OK')?("#FFFFFF"):("#CCCCCC"))?>'><font face='arial,helvetica,sans-serif' size=2><a href='javascript:pdf_show("<?=$d["ID"]?>","","list")' style='text-decoration:none'><?=$d["Title"]?></a><br><i><?=$d["Pages"]?> pages.</i> <img src='/images_<?=$SITE_ID?>/2ai/flag-<?=$d["Langue"]?>.gif'></font></td>
</tr>
<?php
	$old_id_regroup = $d["IDRegroup"];
}
?>
<tr><td></td><td colspan=2 align=center bgcolor='#F7F7F7' style='border:1px solid #C0C0C0'><table cellspacing=0 cellpadding=0><tr><td><font size=1 face='arial,helvetica,sans-serif' color='#808080'><?=Translate(665)?>&nbsp;</font></td><td><input onkeydown="if( event.keyCode==13 ){pdf_search();event.cancelBubble=true;return false;}" size="18" id="pdf_keyword" style="font-family:arial;font-size:13px;padding:0px"></td><td><font face="arial,helvetica,sans-serif" size="2" color="#0000FF"><a href='javascript:pdf_search();' style='text-decoration:none'><b>&nbsp;Go&nbsp;</b></a></font></td></tr></table></td></tr>
</table>
<?php } ?>
<br>
<!--<input type='button' name='btn_add_pdf' value='Nouveau' onClick='pdf_ajout()'>-->
</center>
<input type='hidden' id='pdf_list' value='<?=join(",",$pdf_list)?>'>
</body>
</html>

