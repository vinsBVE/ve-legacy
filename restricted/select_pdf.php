<?php
/**
 * Interface non utilisée à priori.
 *
 * @deprecated since ?
*/
include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include("/home/dirind/www/".$SITE_NAME."/scripts/Translator.php");
include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include("/home/dirind/www/".$SITE_NAME."/private/reco_lg.fun.php");

$w = $w2ai;

if(!$nbParPage) $nbParPage = 20;
if(!$page) $page = 1;
if(!$orderby) $orderby = "PDF.ID";
if(!$order) $order = "DESC";

$lgs = array("Fr","En","Es","De","It");

$min_char_par_page = 10;
$echantillon_nb_pages = 5;

if( $todo=="suppr_definitivement" && $pdf_id_to_suppr ) {
    $q = "update PDF set PDFStatus = 'Deleted' where ID  = '".$pdf_id_to_suppr."' ";
    echo "<!-- suppr_definitivement=".$q."-->\n";
    $r = mysql_load_balanced_query($q);
    $todo = "Rechercher";
}

?>

<html>

<head>
    <title>PDF</title>
    <style>
        a{color:#FFFFFF;text-decoration:none;}
        a:hover{color:#FFFFFF}
    </style>


    <script language="javascript" src="/scripts/win_utils.js"></script>
    <script language="javascript">
    function go_to_page(page){
        document.recherche.page.value = page;
        document.recherche.submit();
    }
    function suppr_pdf_definitivement(pdf_id){
        if(confirm("Supprimer définitivement "+pdf_id + " ?")){
            document.recherche.todo.value = 'suppr_definitivement';
            document.recherche.pdf_id_to_suppr.value = pdf_id;
            document.recherche.submit();
        }
    }
    </script>
</head>

<body  bgcolor="<?= $SITE_BGCOLOR ?>" marginwidth="0" marginheight="0" leftmargin="0" topmargin="0">
<br>
<center>
<font color='#FFFFFF' size="4" face="Arial,helvetica,sans-serif">PDF</font><br>
<?php

if($todo=="Rechercher"){
    $q = "  SELECT PDF.ID, PDF.IDSociete, PDF.PDFStatus, PDF.Langue, PDF.Pages, PDF.PageCouv, PDF.PDFStatus, PDF.IDRegroup, Societe.Nom, PDF.Title , DATE_FORMAT(PDF.MAJ,'%Y-%m-%d') as MAJ ";
    $q .= " FROM PDF INNER JOIN Societe ON Societe.ID = PDF.IDSociete ";
    $q .= " WHERE PDF.PDFStatus != 'Deleted' \n";
    if( $pdf_id ) $q .= " AND PDF.ID = '".$pdf_id."' \n";
    if( $societe_id ) $q .= " AND PDF.IDSociete = '".$societe_id."' \n";
    if( $societe_nom ) $q .= " AND Societe.Nom LIKE \"%".$societe_nom."%\" \n";
    if( $PDFStatus ) $q .= " AND PDF.PDFStatus = '".$PDFStatus."' \n";
    if( $langues ) {
        $q .= " AND ( 0 ";
        for($i=0;$i<count($langues);$i++){
            $q .= " OR PDF.Langue='".$langues[$i]."' ";
        }
        $q .= " ) ";
    }

    $q .= " order by ".$orderby." ".$order." \n";

    echo "<!-- q=".$q." -->\n";

    $r = mysql_load_balanced_query($q);

    if( $r ) {
        $total = mysql_num_rows($r);
    }
    else $total = 0;

    $totalPage = ceil($total/$nbParPage) ;//+ 1;
}

echo "<form name='recherche' method='post'><table width='600' bgcolor='#DDDDDD' border='0'>";
echo "<input type='hidden' name='pdf_id_to_suppr' value=''>";
echo "<input type='hidden' name='page' value='".$page."'>";
echo "<input type='hidden' name='todo' value='Rechercher'>";
echo "<tr bgcolor='#EEEEEE'><td align='center'><font size='1' face='Arial,helvetica,sans-serif'>ID pdf: <input type='text' name='pdf_id' value='".$pdf_id."'  style='font-size:10px' size='5'><br><i>- ou -</i><br>Choix avec critères de sélection</>";
echo "<tr bgcolor='#EEEEEE'><td align='center'><font size='1' face='Arial,helvetica,sans-serif'>ID société: <input type='text' name='societe_id' value='".$societe_id."' style='font-size:10px'  size='5'><br>";
echo "Nom société : <input type='text' name='societe_nom' value='".$societe_nom."' style='font-size:10px'><br>";
echo "</font></td>";
echo "<tr><td align='center' bgcolor='#EEEEEE'><font size='1' face='Arial,helvetica,sans-serif'>";
echo "<input size='10' type='checkbox' name=\"langues[]\"  ".($langues && in_array("Fr",$langues)?"checked":"")." value='Fr' style='font-size:10px'>: Fr&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
echo "<input size='10' type='checkbox' name=\"langues[]\"  ".($langues && in_array("En",$langues)?"checked":"")." value='En' style='font-size:10px'>: En&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
echo "<input size='10' type='checkbox' name=\"langues[]\"  ".($langues && in_array("Es",$langues)?"checked":"")." value='Es' style='font-size:10px'>: Es&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
echo "<input size='10' type='checkbox' name=\"langues[]\"  ".($langues && in_array("De",$langues)?"checked":"")." value='De' style='font-size:10px'>: De&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
echo "<input size='10' type='checkbox' name=\"langues[]\"  ".($langues && in_array("It",$langues)?"checked":"")." value='It' style='font-size:10px'>: It";
echo "<br>Etat : ";
echo "<select name='PDFStatus' style='font-size:10px'>";
echo "<option value='' ".(($PDFStatus=="")?("selected"):("")).">-</option>\n";
echo "<option value='Deleted' ".(($PDFStatus=="Deleted")?("selected"):("")).">Supprimé</option>\n";
echo "<option value='OK' ".(($PDFStatus=="OK")?("selected"):("")).">En ligne</option>\n";
echo "<option value='AwaitingProcess' ".(($PDFStatus=="AwaitingProcess")?("selected"):("")).">En cours de traitement</option>\n";
echo "<option value='Error' ".(($PDFStatus=="Error")?("selected"):("")).">Erreur</option>\n";
echo "</select>";
echo "</font></td></tr>\n";
echo "<tr><td align='center' bgcolor='#EEEEEE'><input type='button' name='btn_recherche' value='Rechercher' style='font-size:10px' onClick='javascript:go_to_page(1)'>&nbsp;<input type='button' name='btn_vider' value='Vider' style='font-size:10px' onClick='document.location = \"/private/select_pdf.php\"'></td></tr>";

if($todo=="Rechercher"){
?>
<script language='javascript' type='text/javascript'>
function show_pdf(pdf_id,pdf_s){
    pdf_search_win = window.open('/restricted/pdf_search.php?IDSociete='+pdf_s+'&pdf_id='+pdf_id+'&todo=list','pdf_search_win','scrollbars=0, resizable=1,status=0,'+max_size(0.90,0.85));
    pdf_search_win.focus();
}
</script>
<?php
    if( $total) {
        echo "<tr bgcolor='#EEEEEE'><td colspan='2' align='center'><font size='1' face='Arial,helvetica,sans-serif' color='#000000'>".$total." PDF trouvé(s) soit ".$totalPage." page(s).<br>";

        for($n=0;$n<($totalPage);$n++){
            if($page == ($n+1)) echo " <font size='2'><b>" .($n+1). "</b></font> ";
            else echo " <a style='color:#000000' href='javascript:go_to_page(".($n+1).")'>".($n+1)."</a> ";
            if($n!=($totalPage-1)) echo "|";
            if(($n+1)%20==0) echo "<br>";
        }
        echo "</font></td></tr>";
    }
    else {
        echo "<tr bgcolor='#EEEEEE'><td colspan='2' align='center'><font size='1' face='Arial,helvetica,sans-serif' color='#000000'>Pas de résultat<br>";
        echo "</font></td></tr>";
    }
}
echo "</table></form>";
?>


              <?php
                if($total > 0 ){

                    mysql_data_seek($r,0);
                ?>

<!-- DEBUT BOUTON PRECEDENT ET SUIVANT -->
<table align='center' bgcolor='#FFFFFF' width='468'><tr>
    <td align='center' width='33%'><? if($page>1) { ?><a href="javascript:go_to_page('<?= $page - 1 ?>')" ><img src='/images_<?=$SITE_ID?>/2ai/fd-p.gif' border='0' alt='Page <?= $page-1?>'></a><?} else echo "&nbsp;"; ?></td>
    <td align='center' width='33%'><font face='arial,helvetica,sans-serif' size='1' color='#000000'>Page <?= $page . " / " . $totalPage ?></font></td>
    <td align='center' width='33%'><? if($page<$totalPage) { ?><a href="javascript:go_to_page('<?= $page + 1 ?>')" ><img src='/images_<?=$SITE_ID?>/2ai/fd-s.gif' border='0' alt='Page <?= $page+1?>'></a><?}else echo "&nbsp;";?></td>
</tr></table>
<!-- FIN BOUTON PRECEDENT ET SUIVANT -->
                <?php
                }

                $cpt = 0;
                $pdf = array();
                echo "<br><table cellspacing=0 cellpadding=5 style='font-size:13px;font-family:arial,helvetica,sans-serif;'><tr style='color:#000000' bgcolor='#FFFFFF'><td align=center>ID</td><td align=center>Groupe</td><td align=center>Soc</td><td align=center>Lg</td><td align=center>PDF</td><td align=center>Statut</td></tr>";
                while($r && $d = mysql_fetch_assoc($r))
                {
                    $cpt++;
                    if( $cpt > ($page)*$nbParPage || $cpt <= ($page-1)*$nbParPage ) continue;
                    echo "<tr style='color:#FFFFFF'>";
                    echo "<td align=center>".$d["ID"]."<br><small>".$d["MAJ"]."</small></td>";
                    echo "<td align=center>".$d["IDRegroup"]."</td>";
                    echo "<td align=center><a href='/restricted/PDFList.php?s=".$d["IDSociete"]."&w=".$w2ai."#cat_".$d["ID"]."' target='_blank'><img border=0 src='/images_".$SITE_ID."/logo-pp/L".$d["IDSociete"].".gif' alt='".htmlentities($d["Nom"], ENT_COMPAT, PROJECT_CHARSET)."'></a><br><small>".$d["IDSociete"]."</small></td>";
                    echo "<td align=center><img src='/images_".$SITE_ID."/2ai/flag-".$d["Langue"].".gif'>";
                    echo "<br>";
                    $echantillon_txt = "";
                    for($j=1;$j<=min($d["Pages"],$echantillon_nb_pages);$j++){
                        $pdf_txt = "/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/".$d["IDSociete"]."/".$d["ID"]."_".$j.".txt";
                        if(file_exists($pdf_txt)){
                            $tmp = file($pdf_txt);
                            $tmp = join(" ",$tmp);
                            $echantillon_txt .= $tmp;
                        }
                    }

                    $echantillon_txt = trim($echantillon_txt);
                    if (mb_strlen($echantillon_txt, PROJECT_CHARSET) > (min($d["Pages"],$echantillon_nb_pages)*$min_char_par_page) ){
                        $lg_reco_rep = reco_lg($echantillon_txt, true);
                        $lg_pos = $lg_reco_rep["l"];
                        $lg_log = $lg_reco_rep["Log"];
                        $lg_ok = ( $lg_pos == $d["Langue"]);
                        if($lg_ok) {
                            echo "<br><img src='/images_".$SITE_ID."/2ai/feu_vert.jpg' border=0><br><small>";
                            echo round( $lg_log[$lg_pos]*100 / array_sum($lg_log) ) ."%<br>";
                            echo "</small>";
                        }
                        else{
                            echo "<br><img src='/images_".$SITE_ID."/2ai/feu_rouge.jpg' border=0>";
                            echo "<br><small>".$lg_pos." ?</small>";
                            echo "<br><small>";
                            asort($lg_log);
                            print_r($lg_log);
                            reset($lg_log);
                            while( list($_l, $_nb ) = each($lg_log) ){
                                echo $_l.": ".round($_nb*100 / array_sum($lg_log)) ."%<br>";
                            }
                            echo "</small>";
                        }
                    }
                    else{
                        echo "<br><table bgcolor='#FFFFFF' cellspacing=0 cellpadding=1><tr><td align=center><font color='red' size=1>Pas de<br>Texte</font></td></tr></table>";
                    }

                    echo "</td>";
                    echo "<td>";
                    echo "<table style='font-family:arial,helvetica,sans-serif;font-size:13px;color:#FFFFFF'><tr><td width=80 align=center><a href='javascript:show_pdf(".$d["ID"].",".$d["IDSociete"].")'>";

                    if( file_exists("/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/".$d["IDSociete"]."/".$d["ID"]."_".$d["PageCouv"].".jpg") ){
                        echo "<img border=1 src='/pdf/repository_".$SITE_ID."/".$d["IDSociete"]."/".$d["ID"]."_".$d["PageCouv"].".jpg' style='border:1px solid #000000'>";
                    }
                    else{
                        echo "<span style='width:80px;height:80px;border:1px solid #000000;background-color:#FF0000'><table width=100% height=100% style='font-size:13px;color:#FFFFFF'><tr><td align=center valign=middle><a href='javascript:show_pdf(".$d["ID"].",".$d["IDSociete"].")'>".Translate(1355)."</a></td></tr></table></span>";
                    }

                    echo "</a></td><td>".$d["Title"]."<br>".$d["Pages"]." pages</td></tr></table>";
                    echo "</td>";
                    echo "<td align=center>";
                    switch($d["PDFStatus"]){
                        case "Deleted":echo "Supprimé";

                        echo "<br><a href='javascript:suppr_pdf_definitivement(".$d["ID"].")'><font color='red' style='background:#FFFFFF;width:85px;cursor:pointer'><b><u>Suppression<br>définitive</u></b></font></a>";

                        break;
                        case "OK":echo "En ligne";break;
                        case "AwaitingProcess":echo "En cours de traitement";break;
                        case "Error":echo "En erreur";break;
                        default: echo "???"; break;
                    }
                    echo "</td>";
                    echo "</tr>\n";
                    echo "<tr><td colspan=7 height=1 width=500 bgcolor='#FFFFFF'></td></tr>";
                }
                echo "</table><br>\n";
                ?>
                <!-- fin de la liste des pdf -->
        <?php
          if($total>0){
        ?>
        </table>

<!-- DEBUT BOUTON PRECEDENT ET SUIVANT -->
<table align='center' bgcolor='#FFFFFF' width='468'><tr>
    <td align='center' width='33%'><? if($page>1) { ?><a href="javascript:go_to_page('<?= $page - 1 ?>')" ><img src='/images_<?=$SITE_ID?>/2ai/fd-p.gif' border='0' alt='Page <?= $page-1?>'></a><?} else echo "&nbsp;"; ?></td>
    <td align='center' width='33%'><font face='arial,helvetica,sans-serif' size='1' color='#000000'>Page <?= $page . " / " . $totalPage ?></font></td>
    <td align='center' width='33%'><? if($page<$totalPage) { ?><a href="javascript:go_to_page('<?= $page + 1 ?>')" ><img src='/images_<?=$SITE_ID?>/2ai/fd-s.gif' border='0' alt='Page <?= $page+1?>'></a><?}else echo "&nbsp;";?></td>
</tr></table>
<!-- FIN BOUTON PRECEDENT ET SUIVANT -->

        <?php } ?>
</center>

<?= Translate(376, $l)?>

</body>
</html>
