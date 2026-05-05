<?
if(!$IDSociete) die("IDSociete manquant !\n");
include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
$q = "select ID, Pages, PageCouv from PDF where ID='".$pdf_id."' ";
$r = mysql_load_balanced_query($q);
?>
<html>
<head>
<title>PDF Show</title>
<script language="JavaScript" type="text/javascript" src="/scripts/win_utils.js"></script>
</head>
<body>
<pre>
<?
if($r && $d=mysql_fetch_assoc($r)){
	print_r($d);
}
?>
</pre>
</body>
</html>