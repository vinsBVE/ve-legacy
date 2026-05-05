<?
ini_set("max_execution_time","0");

if( !$SITE_ID && $argv[1] ) $SITE_ID = $argv[1];
if( !$SITE_NAME && $argv[2] ) $SITE_NAME = $argv[2];
if( !$idpdf && $argv[3] ) $idpdf = $argv[3];

include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include("/home/dirind/www/".$SITE_NAME."/scripts/traitement_motcle.inc.php");
include("/home/dirind/www/".$SITE_NAME."/restricted/PDFListRecoLg.fun.php");

$q = "select ID, IDSociete, Langue, Pages FROM PDF WHERE PDFOk>0 ";
if($idpdf) $q .= " AND ID='".$idpdf."' ";
$q .= " order by MAJ asc ";
$r = mysql_load_balanced_query($q);
$total = mysql_num_rows($r);

$cpt=0;
while($r && $d=mysql_fetch_assoc($r)){
	$cpt++;
	list($reco_lg_statut,$reco_lg_log) = pdf_reco_lg($d["ID"], $d["IDSociete"], $d["Langue"], $d["Pages"]);
			
	$qq = "update PDF set MAJ=MAJ, RecoLgStatut=\"".$reco_lg_statut."\", RecoLgLog=\"".$reco_lg_log."\" where ID='".$d["ID"]."' limit 1";
	$rr = mysql_load_balanced_query($qq);
	echo $d["ID"]." (".$cpt."/".$total.") ".$qq."\n";
}
?>
