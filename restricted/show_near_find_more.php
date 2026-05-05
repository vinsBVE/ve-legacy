<?php
if ($todo!="find_more" || !$show_near_kw || mb_strlen($show_near_kw, PROJECT_CHARSET) < 1) {
	die("show_near_kw vide...");
}
include_once "/home/dirind/www/".$SITE_NAME."/restricted/Degrade.func.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/scripts/UrlTool.class.php";

//Objet URL pour créer les urls de stands
$objUrl = new UrlTool(FALSE);

$old_asso_concurrent = unserialize(rawurldecode($old_asso_concurrent));
$kwref=  unserialize( rawurldecode($kwref));
echo str_repeat(" ",300);
?>
<html>
<head>
<script language='javascript'>
	function m_over(o,on)
	{	if(on=="online")
		{	if(typeof(o.style) != 'undefined') o.style.backgroundColor = '#F2F3F7';
		}else
		{	if(typeof(o.style) != 'undefined') o.style.backgroundColor = '#F2E7EB';
		}
	}

	function m_out(o,on)
	{	if(on=="online")
		{	if(typeof(o.style) != 'undefined') o.style.backgroundColor = '';
		}else
		{	if(typeof(o.style) != 'undefined') o.style.backgroundColor = '#CCBBBB';
		}
	}
</script>
</head>
<body>
<script language='javascript'>
parent.document.getElementById('show_near_div').innerHTML = "<center><font size=2 face='arial,helvetica,sans-serif'>Recherche de nouveaux concurrents avec '<?=$show_near_kw?>'</font><br><br><img src='/images_<?=$SITE_ID?>/2ai/wait.gif' alt='' border=0></center>";
parent.document.getElementById('show_near_div').style.display = 'block';
</script>
<?php
flush();
include("/home/dirind/www/".$SITE_NAME."/scripts/Translator.php");
include("/home/dirind/www/".$SITE_NAME."/scripts/traitement_motcle.inc.php");
include("/home/dirind/www/".$SITE_NAME."/scripts/Country.fun.php");
include("/home/dirind/www/".$SITE_NAME."/scripts/CatSousCat.fun.php");
include("/home/dirind/www/".$SITE_NAME."/private/statutcom.inc.php");
$concurrents = array();
$all_souscat = explode(",",$all_souscat);
$cpt=0;
$produits = array();
$qq = "SELECT "
    . "    count(1) as NB, "
    . "    p.RefKW, "
    . "    Societe.ID as IDsoc, "
    . "    p.`RefSociete`, "
    . "    Societe.Nom as NomSociete, "
    . "    Societe.StatutCom , "
    . "    Societe.RefPaysMM, "
    . "    Societe.AssoCom "
    . "FROM "
    . "    `Produit` p "
    . "inner join "
    . "    Societe on Societe.ID = p.RefSociete "
    . "WHERE "
    . "    (Societe.ID='".$show_near_kw."' or Societe.Nom like '%".$show_near_kw."%') And p.`RefSociete`!='".$IDSoc."' ";
if($idgroup) {
	$qq .= " and Societe.IDGroup != '".$idgroup."' ";
}
$qq.= "and ( Societe.MM=-1 OR ( Societe.ListeZoneGeo='8318;Mondiale : IN;IN' AND Societe.MM!=-1) ) ";
if (mb_strlen($old_asso_concurrent, PROJECT_CHARSET) > 2) $sql.= " And Societe.ID not in (".$old_asso_concurrent.") ";
$qq .= (!$statutcom) ? " and Societe.StatutCom > 0  and p.`VisibleEnLigne` = '1'" : " and p.`VisibleEnLigne` != '0'";
$qq .= " group by p.`RefSociete` order by NB DESC ";
$debug_q1 = "RECHERCHE DEMANDEE : ".$qq;
$rr = mysql_load_balanced_query($qq);
echo "<!-- ".$qq." == ".( $rr ? "OK" : mysql_error() )."-->\n";
while($rr && $dd = mysql_fetch_assoc($rr)){
	$concurrents[ $dd["IDKWRef"] ][ $dd["RefSociete"] ] = $dd;
	$kw[ $dd["IDKWRef"] ] = $dd["KWp"]&&$dd['KWp']!='-' ? $dd['KWp'] : $dd['KWs'];
	$ids[] = $dd["RefSociete"];
}
$ids_societe = "'".join("','",array_unique(array_values($ids)))."'";
$qq = "
    SELECT
        dl.content AS KWXX,
        p.`RefSociete`
    FROM `Produit` p
    INNER JOIN DefinitionLight dl
            ON dl.scenarioId = p.scenarioId AND dl.language = '" . $l ."' AND dl.numberType = 'S'
    WHERE p.`RefSociete` in (" . $ids_societe . ")
    ORDER BY KWXX ASC
";
$debug_q2 = $qq;
$rr = mysql_load_balanced_query($qq) or die(mysql_error());
while($rr && $dd = mysql_fetch_assoc($rr)){
	if($dd["KWXX"] != '-' ) $produits[ $dd["RefSociete"] ][] = $dd["KWXX"];
}
if( $ids ) {
	$ids = "'".join("','",array_unique(array_values($ids)))."'";
}
else {
	$ids = "";
}
if($ids){
	$q = "select count( distinct PDF.IDRegroup ) as NbDePDF, IDSociete From PDF inner join Societe on ( Societe.ID=IDSociete and Societe.ID in (".$ids.") and ".sql_degrade(false)." ) Where PDF.Langue in ( '".$l."', 'En' ) and PDFStatus='OK' group by IDSociete ";
	$r = mysql_load_balanced_query($q);
	while($r && $d = mysql_fetch_assoc($r)) {
		$nb_pdf[ $d["IDSociete"] ]	= $d['NbDePDF'];
	}
	$sql.= "Select count( distinct if( ( isnull(`IDPTexte".$l."`) or IDPTexte".$l."=''  ) , if( ( isnull(`IDPTexteEn`) or IDPTexteEn=''  ) , NULL , Produit.ID ) , Produit.ID ) ) as NbDeIDP , RefSociete as IDSoc From Produit inner join Societe on Societe.ID=RefSociete Where RefSociete in (".$ids.")  and ".sql_degrade(false)." group by RefSociete";
	$r = mysql_load_balanced_query($sql);
	while( $r && $d = mysql_fetch_assoc($r) ) {
		$nb_idp[$d["IDSoc"]] = $d["NbDeIDP"];
	}
}
?>
<div id='show_near_div'>
<?php
$IDKW = explode(",",$kwref);
if( $ids ) {
	$first = true;
?>
<table style='font-family:arial,helvetica,sans-serif;font-size:13px;border-collapse:collapse;margin-bottom:10px;' cellpadding=8 style='table-layout:fixed'><col width='50'><col width='100'><col width='420'>
<?php
	reset($concurrents);
	while(list($Ikw, $concurrent) = each($concurrents)){
		if( $first ) {
			$first = false;
		}
		else{
			echo "<tr><td colspan=3>&nbsp;</td></tr>\n";
		}
?>
<tr><td colspan='3' align=center style='border-bottom:1px solid <?=$SITE_FGCOLOR?>'><font color='#0000FF'><?= ucfirst(Translate(919,$l))?></font> <font color='<?=$SITE_FGCOLOR?>'><b><?= $kw[$Ikw] ?>
<?php
		if(!in_array($Ikw,$IDKW)) echo "&nbsp;<sup><a href='#asterisque' style='color:".$SITE_FGCOLOR."'>(*)</a></sup>";
?>
</b></font></td></tr>
<?php
		reset($concurrent);
		while(list($id_concurrent, $data_concurrent) = each($concurrent)) {
            // TODO pbs ?
			$motscles = join(", ",$produits[ $id_concurrent ]);
			$nomsociete = str_replace(" ","-",traitement_motcle($data_concurrent["NomSociete"],$l));
?>
<tr id="tr_<?= $id_concurrent ?>" style='cursor:pointer' height=50 onmouseout='m_out(this,<?= $data_concurrent["StatutCom"]>0 ? '"online"' : '"offline"' ?>)' onmouseover='m_over(this,<?= $data_concurrent["StatutCom"]>0 ? '"online"' : '"offline"' ?>)'>'
    <td align=center><input type='checkbox' name='new_asso_concurrent[]' value="<?=$id_concurrent?>" /></td>
    <td align='center' >
        <a href="<?=$objUrl->get("standListOtherProduct", array('s' => $id_concurrent, 'origin' => 'ViewHeaderStand'));?>" target="_blank">
            <img border="0" src="/images_<?=$SITE_ID?>/logo-pp/L<?=$id_concurrent?>.gif" alt="<?=htmlentities($data_concurrent["NomSociete"], ENT_COMPAT, PROJECT_CHARSET)?>">
        </a>
    </td>
    <td>
        <a href="<?=$objUrl->get("standListOtherProduct", array('s' => $id_concurrent, 'origin' => 'ViewHeaderStand'));?>" target="_blank">
            <img height="6" src="/images_<?=$SITE_ID?>/2ai/p-car.gif" alt="" width="7">
            <?=$data_concurrent["NomSociete"]?>
            <?php
                echo "(".$StatutCom2Txt[$data_concurrent["StatutCom"]]." / ".getCountryName($data_concurrent["RefPaysMM"],$l).") ";
                if($nb_pdf[$id_concurrent]){
                    echo " / <b>".$nb_pdf[$id_concurrent]."&nbsp;PDF</b>";
                }
                if($nb_idp[$id_concurrent]){
                    echo " / <b>".$nb_idp[$id_concurrent]."&nbsp;IDP".($nb_idp[$id_concurrent]>1?"s":"")."</b>";
                }
            ?>
            <?php
                if ($statutcom === "1") {
            ?>
                    <b>&nbsp;/&nbsp;AssoCom:</b>&nbsp;<?=$data_concurrent["AssoCom"]?>
            <?php } ?>
            <br><font size=1 color='#808080'> - <?=(mb_strlen($motscles, PROJECT_CHARSET) > 80) ? (mb_substr($motscles, 0, 140, PROJECT_CHARSET) . "...") : ($motscles) ?></font>
        </a>
    </td>
</tr>
<?php
			if($data_concurrent["StatutCom"]<0) {
?>
				<script type="text/javascript" language="Javascript">
					m_out(document.getElementById('tr_<?= $id_concurrent ?>'),"offline");
				</script>
<?php
			}
		}
	}
?>
</table>
<br><font face="arial,helvetica,sans-serif" size=1><a name="asterix"><sup>(*)</sup></a> Le MotClé (KWref) apparait malgré que la société de référence n'ait pas de produit online correspondant à cette description.</font>
<?php
}
else {
?>
<p align='center' class='s'><?=Translate(505);?></p>
<?php
}
?>
<input type='hidden' name='old_asso_concurrent' value='<?=rawurlencode(serialize($old_asso_concurrent))?>'>
</div>
<script language='javascript'>
parent.document.getElementById('show_near_div').innerHTML = document.getElementById('show_near_div').innerHTML;
parent.document.getElementById('show_near_div').style.display = 'block';
</script>
</body></html>
