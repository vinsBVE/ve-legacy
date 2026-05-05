<?
if( !$SITE_ID && $argv[1] ) $SITE_ID = $argv[1];
if( !$SITE_NAME && $argv[2] ) $SITE_NAME = $argv[2];

include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");

$q = "SELECT MIN( MAJ ) as MinMAJ, IDPDF FROM PDFDetails GROUP BY IDPDF ";
$r = mysql_load_balanced_query($q);
while($r && $d=mysql_fetch_assoc($r)){
	$qq = "update PDF set DateCreation='".$d["MinMAJ"]."' , MAJ=MAJ where PDF.ID='".$d["IDPDF"]."' ";
	//echo $qq."\n";
	$rr = mysql_load_balanced_query($qq);
}
?>
