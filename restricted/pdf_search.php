<?php
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');
include_once("/home/dirind/www/".$SITE_NAME."/restricted/DivClicDroit.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/helpZone/helpZoneAffichage.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/PHPExec.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/waitSearch.class.php");
$waitsearch = new waitSearch();
$pdf_rep = "/home/dirind/www/" . $SITE_NAME . "/pdf";
$lang = "";

if( $todo == "rotate_moins" ){
        $image_path = $pdf_rep."/repository_".$SITE_ID."/".$IDSociete."/".$pdf_id;
        $isValidPath = PHPExec::isValidAbsolutePath($image_path);
        $isValidID1 = PHPExec::isValidID($IDSociete);
        $isValidID2 = PHPExec::isValidID($pdf_id);
        if(!empty($rotate) && is_array($rotate) && $isValidPath && $isValidID1 && $isValidID2){
                foreach($rotate as $page){
                    foreach (array('b.jpg', '.jpg', 'mg.jpg', 'm.jpg') as $extension) {
                        $url = $image_path."_".$page.$extension;
                        $commande = "convert -rotate 270 ".$url." ".$url;
                        PHPExec::run($commande, $out, $err);
                        if ($extension == 'b.jpg') {
                            list($width, $height) = getimagesize($url);
                            $q = "UPDATE PDFDetails SET Width = '" . $width. "', Height = '" . $height . "' WHERE IDPDF = '".$pdf_id."' AND Page = '" . $page . "' LIMIT 1";
                            $r = mysql_load_balanced_query($q);
                        }
                    }
                }
        } else {
            PHPExec::notifyValidationError();
        }
}
if( $todo == "rotate_plus" ){
        $image_path = $pdf_rep."/repository_".$SITE_ID."/".$IDSociete."/".$pdf_id;
        $isValidPath = PHPExec::isValidAbsolutePath($image_path);
        $isValidID1 = PHPExec::isValidID($IDSociete);
        $isValidID2 = PHPExec::isValidID($pdf_id);
        if(!empty($rotate) && is_array($rotate) && $isValidPath && $isValidID1 && $isValidID2){
                foreach($rotate as $page){
                    foreach (array('b.jpg', '.jpg', 'mg.jpg', 'm.jpg') as $extension) {
                        $url = $image_path."_".$page.$extension;
                        $commande = "convert -rotate 90 ".$url." ".$url;
                        $out=array();
                        $err=array();
                        PHPExec::run($commande, $out, $err);
                        if ($extension == 'b.jpg') {
                            list($width, $height) = getimagesize($url);
                            $q = "UPDATE PDFDetails SET Width = '" . $width. "', Height = '" . $height . "' WHERE IDPDF = '".$pdf_id."' AND Page = '" . $page . "' LIMIT 1";
                            $r = mysql_load_balanced_query($q);
                        }
                    }
                }
        } else {
            PHPExec::notifyValidationError();
        }
}
if(!$from || $from!="URLSite"){
?>
        <html>
        <head>
<?php
}
?>
<title><?=Translate(758)?></title>
<style type='text/css'>input {font-family:verdana;font-size:13px;}</style>
<script language="JavaScript" type="text/javascript" src="/scripts/win_utils.js"></script>
<link href="/scripts/global.css.php" rel="stylesheet" type="text/css">
<script language='javascript' type='text/javascript'>
//<![CDATA[
var pdf_jpg_preload_ok = true;
var contexte_menu_gauche = 0;
var html_link_tab = new Array();

function rotate_plus(id){
        if(id){
                if(document.getElementById('rotate_'+id)){
                        document.getElementById('rotate_'+id).checked = true;
                }
        }
        document.pdf_search_form.todo.value = 'rotate_plus';
        document.pdf_search_form.submit();
}

function rotate_moins(id){
        if(id){
                if(document.getElementById('rotate_'+id)){
                        document.getElementById('rotate_'+id).checked = true;
                }
        }
        document.pdf_search_form.todo.value = 'rotate_moins';
        document.pdf_search_form.submit();
}

function lien_ocr(id){
        if(html_link_tab[id]){
                var html_link = html_link_tab[id];
                ouvre_page(html_link);
        }
}

function reload_page(){
        document.pdf_search_form.todo.value = 'list_rotation';
        document.pdf_search_form.submit();
}

function bascule_rotation(){

        document.getElementsByName("quoi_faire")[0].checked = false;
        document.getElementsByName("quoi_faire")[1].checked = true;
        document.getElementsByName("btn_rotate_plus")[0].style.display = 'inline';
        document.getElementsByName("btn_rotate_plus")[1].style.display = 'inline';
        document.getElementsByName("btn_rotate_moins")[0].style.display = 'inline';
        document.getElementsByName("btn_rotate_moins")[1].style.display = 'inline';
        document.getElementById("cacher").style.display = 'block';
        var case_a_cocher_rotate = document.getElementsByName("rotate[]");
        for(var i=0;i<case_a_cocher_rotate.length;i++){
                case_a_cocher_rotate[i].style.display = 'block';
                document.getElementById('img_' + (i + 1)).style.display = 'none';
        }
}

function results_go(page_num){
        pdf_jpg_preload_ok = false;
        document.pdf_search_form.todo.value = '<?=$todo?>';
        document.pdf_search_form.page.value = page_num;
        document.pdf_search_form.submit();
}

function pdf_search(){
        if(document.pdf_search_form.pdf_keyword.value.length<=1){
                return;
        }
        var motrech = document.pdf_search_form.pdf_keyword.value;
        pdf_jpg_preload_ok = false;
        document.pdf_search_form.todo.value = 'search';
        document.pdf_search_form.page.value = '1';
        document.pdf_search_form.submit();
}

function pdf_go(this_link){
        pdf_jpg_preload_ok = false;
        pdf_show_win = window.open(this_link,'pdf_show_win','scrollbars=0, resizable=1,status=0,'+max_size(0.90,0.85));
        pdf_show_win.focus();
}

function m_move(t){
        document.getElementById('td_a_'+t).style.backgroundColor='#EEEEEE';
        document.getElementById('td_b_'+t).style.backgroundColor='#EEEEEE';
}
function m_out(t){
        document.getElementById('td_a_'+t).style.backgroundColor='';
        document.getElementById('td_b_'+t).style.backgroundColor='';
}

function ouvre_page(url){
        pdf_show_win = window.open(url,'pdf_show_win','scrollbars=0, resizable=1,status=0,'+max_size(0.90,0.85));
        pdf_show_win.focus();
}

function check_all(state)
{
        if ( document.getElementsByName("quoi_faire")[1].checked)
        {
                var tab_rotate = document.getElementsByName('rotate[]');
                for(var i=0;i<tab_rotate.length;i++)
                {
                        tab_rotate[i].checked=state;
                }
        }
}
//]]>
</script>
<?php
    //Ajout du javascript pour afficher l'aide
    echo jsAide();
    echo $waitsearch->getJS();

?>
</head>
<body topmargin=0 leftmargin=0 scroll=auto onload="hideWaitSearch()";>
<?php

        echo $waitsearch->getHtmlBody();
    // affichage du bouton activer / désactiver l'aide
    echo '<div style="position:absolute;float:left;margin-top:3px;margin-left:3px;width:40px;">';
    echo "<input type=\"image\" src=\"../images_".$SITE_ID."/2ai/picto_aide_open.gif\" value=\"afficher l'aide\" onclick=\"afficherBulles();\" alt=\"Activer l'aide\" title=\"Activer l'aide\"/>\n";
    echo "<input type=\"image\" src=\"../images_".$SITE_ID."/2ai/picto_aide_close.gif\" value=\"cacher l'aide\" onclick=\"cacherBulles()\" alt=\"Fermer l'aide\" title=\"Fermer l'aide\"/>";
    echo '</div>';
    // déclaration des aides sur les cellules du bandeau haut de recherche
        $bFirstLine = true;
        $test1 =new helpZoneAffichage("pdfsearch","somairerotation","1px solid red");
        $test2 =new helpZoneAffichage("pdfsearch","checkboxpdf","1px solid red");

if($todo=="list_rotation" || $todo=="rotate_plus" || $todo=="rotate_moins"){
        $nbParPage = 1000;
}
else{
        $nbParPage = 20;
}
if(!$page){
        $page=1;
}
flush();

$details_max_char = 200;

if( $todo=="list" || $todo=="list_rotation" || $todo=="rotate_plus" || $todo=="rotate_moins"){
        $pdf_keyword0 = "";
        // recherche dans la langue du cookie
        $qq = "SELECT
                                IDPDF,
                                Page,
                                Title,
                                PDF.Langue,
                                Societe.Nom as NomSoc,
                                PDFDetails.Indexation,
                                PDFDetails.Search as search_table
                                FROM PDFDetails
                                INNER JOIN PDF on PDF.ID = PDFDetails.IDPDF
                                INNER JOIN Societe on PDF.IDSociete=Societe.ID
                                WHERE PDF.IDSociete='".$IDSociete."' ";
        $qq .= " AND IDPDF='".$pdf_id."' ";
        $qq .= " ORDER BY PDFDetails.Page asc ";
        $rr = mysql_load_balanced_query($qq);
        $pdf_total_pages = mysql_num_rows($rr);
        $pdf_pages = array();
        $cpt = 0;
        if($todo=="list_rotation" || $todo=="rotate_plus" || $todo=="rotate_moins") {
                $page_min = 0;
                $page_max = $pdf_total_pages;
        }
        else{
                $page_min = ($page-1)*$nbParPage + 1; // 1 => 1 - 2 => 21
                $page_max = $page*$nbParPage; // 1 => 20 - 2 => 40
        }

        $pdf_title = "";

        while($rr && $dd=mysql_fetch_assoc($rr) ){
                $lang = $dd['Langue'];
                $cpt++;
                if( $cpt < $page_min ){
                        continue;
                }
                if( $cpt > $page_max ){
                        break;
                }
                $pdf_txt = $pdf_rep."/repository_".$SITE_ID."/".$IDSociete."/".$dd["IDPDF"]."_".$dd["Page"].".txt";
                if(file_exists($pdf_txt)){
                        $tmp = file($pdf_txt);
                        $tmp = join("\n",$tmp);
                        if($dd["Indexation"]=="OCR"){
                                $dd["Search"] =  htmlentities(mb_substr($dd["search_table"], 0, $details_max_char, PROJECT_CHARSET) . "...", ENT_COMPAT, PROJECT_CHARSET);
                        }
                        else{
                                $dd["Search"] = htmlentities(mb_substr($tmp, 0, $details_max_char, PROJECT_CHARSET) . "...", ENT_COMPAT, PROJECT_CHARSET);
                        }
                }
                else{
                        $dd["Search"] = "";
                }

                $pdf_title = $dd["Title"];
                $nom_soc = $dd["NomSoc"];
                $pdf_indexation = $dd["Indexation"];
                $pdf_pages[] = $dd;
        }
}
elseif($todo=="search"){
        $tps_deb = microtime(true);
        $pdf_keyword = stripslashes($pdf_keyword);
        $pdf_keyword0 = $pdf_keyword;

        include("/home/dirind/www/".$SITE_NAME."/scripts/traitement_motcle.inc.php");
        $pdf_keyword = preg_replace("/[_-]/"," ",$pdf_keyword);
        $pdf_keyword = traitement_motcle($pdf_keyword,$l);
        $where_clause = array();
        $deja_vu = array();
        $tmp = explode(" ",$pdf_keyword);
        for($i=0;$i<count($tmp);$i++){
                $tmp[$i] = trim($tmp[$i]);
                if($tmp[$i] && !$deja_vu[$tmp[$i]]){
                        $deja_vu[$tmp[$i]] = true;
                        $where_clause[] = ' instr(`Search`, "'.$tmp[$i].'") ';
                }
        }

        if($where_clause && count($where_clause)){
                $where_clause = "(".join("  AND ", $where_clause ).")";
        }

        if( !$where_clause ) {
                //echo "<!--Pas de quoi faire une recherche...-->\n";
                $pdf_pages = array();
                $pdf_total_pages = 0;
        }
        else{
                $where_motcle = array();
                $deja_vu = array();
                $tmp = str_replace("'"," ",$pdf_keyword0);
                $tmp = str_replace('"'," ",$tmp);
                $tmp = explode(" ",$tmp);

                for($i=0;$i<count($tmp);$i++){
                        $tmp[$i] = trim($tmp[$i]);
                        if($tmp[$i] && !$deja_vu[$tmp[$i]]){
                                $deja_vu[$tmp[$i]] = true;
                                $where_motcle[] = $tmp[$i];
                        }
                }

                // recherche dans la langue du cookie
                $qq = "SELECT
                                IDPDF,Page,
                                Title,IDRegroup,
                                PDF.Langue,
                                Societe.Nom as NomSoc,
                                PDFDetails.Indexation,
                                PDFDetails.Search as search_table
                                FROM PDFDetails
                                INNER JOIN PDF on PDF.ID=PDFDetails.IDPDF
                                INNER JOIN Societe on PDF.IDSociete=Societe.ID
                                WHERE PDF.IDSociete='".$IDSociete."' ";
                $qq .= " AND IDPDF='".$pdf_id."' ";
                //if($pdf_list) $qq .= " and IDPDF in (".$pdf_list.") ";
                if($pdf_pages) $qq .= " and Page in (".$pdf_pages.") ";
                $qq .= " and " . $where_clause;
                $qq .= " and ( PDF.PDFStatus='OK' OR PDF.PDFStatus='AwaitingProcess') ";
                $qq .= " order by IDPDF desc, PDFDetails.Page asc ";
                $rr = mysql_load_balanced_query($qq);
                $pdf_total_pages = mysql_num_rows($rr);
                //echo "\n<!--".$qq." = ".$pdf_total_pages."-->\n";

                $resultats = array();

                // $id_regroup_deja_vus = array();

                while($rr && $dd=mysql_fetch_assoc($rr) ){
                        $lang = $dd['langue'];
                        $resultats[] = $dd;
                }

                $pdf_total_pages = count($resultats);

                $pdf_pages = array();
                $cpt = 0;
                $page_min = ($page-1)*$nbParPage + 1; // 1 => 1 - 2 => 21
                $page_max = $page*$nbParPage; // 1 => 20 - 2 => 40
                for($rr=0;$rr<count($resultats);$rr++){
                        $dd = $resultats[$rr];
                        $cpt++;
                        if( $cpt < $page_min ) continue;
                        if( $cpt > $page_max ) break;

                        //$pdf_txt = "/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/".$IDSociete."/".$dd["IDPDF"]."_".$dd["Page"].".txt";
                        $pdf_txt = $pdf_rep."/repository_".$SITE_ID."/".$IDSociete."/".$dd["IDPDF"]."_".$dd["Page"].".txt";
                        //echo "<!-- \$pdf_txt = $pdf_txt -->\n";

                        if(file_exists($pdf_txt)){
                                //echo "<!-- file_exists($pdf_txt) -->\n";
                                $tmp = file($pdf_txt);
                                //echo "<!-- \$tmp = $tmp -->\n";
                                $tmp = join("\n",$tmp);
                                $search_pos = array();
                                for($i=0;$i<count($where_motcle);$i++){
                                        $pos = mb_strpos(mb_strtolower($tmp, PROJECT_CHARSET), $where_motcle[$i], 0, PROJECT_CHARSET);
                                        if($pos!==false) $search_pos[] = $pos;
                                }
                                if(is_array($search_pos) && count($search_pos)>0){
                                        $begin = min($search_pos);
                                        $end = max($search_pos);
                                }
                                if( ($end-$begin) < $details_max_char ){
                                        // si la distance entre les motsclés est inférieur au nombre de caractere à afficher
                                        // alors je prends le texte et je complete sur les bords...
                                        $start = $begin-(($details_max_char-($end-$begin))/2) + 40;
                                        if($start<0) $start = 0;
                                        if($start>$begin) $start = $begin;
                                        $tmp = "<b>...</b> " . htmlentities(mb_substr($tmp, $start, $details_max_char, PROJECT_CHARSET), ENT_COMPAT, PROJECT_CHARSET)." <b>...</b>";
                                }
                                else{
                                        // si la distance entre les motsclés est supérieur au nombre de caractere max.
                                        // alors je prends des caracteres autour du premier mot + des caracteres autour du second
                                        $start1 = $begin-20;
                                        if($start1<0) $start1=0;
                                        $start2 = $end-20;
                                        $tmp = "<b>...</b> ".htmlentities(mb_substr($tmp, $start1, ($details_max_char/2), PROJECT_CHARSET), ENT_COMPAT, PROJECT_CHARSET) . " [...] " . htmlentities(mb_substr($tmp, $start2, ($details_max_char/2), PROJECT_CHARSET), ENT_COMPAT, PROJECT_CHARSET) . " <b>...</b>";
                                }
                                // en gras, les mots clés
                                for($i=0;$i<count($where_motcle);$i++){
                                        $tmp = preg_replace("/(".htmlentities($where_motcle[$i], ENT_COMPAT, PROJECT_CHARSET).")/i","<b>\\1</b>",$tmp);
                                }

                                if($dd["Indexation"]=="OCR"){
                                        $dd["Search"] =  htmlentities(mb_substr($dd["search_table"], 0, $details_max_char, PROJECT_CHARSET)."...", ENT_COMPAT, PROJECT_CHARSET);
                                }
                                else{
                                        $dd["Search"] = $tmp;
                                }
                        }
                        else{
                                $dd["Search"] = "";
                        }

                        $pdf_title = $dd["Title"];
                        $nom_soc = $dd["NomSoc"];
                        $pdf_indexation = $dd["Indexation"];
                        $pdf_pages[] = $dd;
                }
        }

        if( $page == 1 ) {
                $tps_fin = microtime(true);
                // Seb 09/11/2011 Desactivation RecherchePDFLog
                //$qq = "insert into PDFSearchLog (`ID`,`Date`,`keyword`,`total`) values (NULL, now(), '".str_replace("'","\'",$pdf_keyword0)."','".$pdf_total_pages."')";
                //$qq = "INSERT INTO RecherchePDFLog (IDV,Date,keyword,NbCatalogue,Langue,IDSoc,TempsRep,Source) values ('".idv_decode($_COOKIE["IDV"])."',now(),'".str_replace("'","\'",$pdf_keyword0)."','".$pdf_total_pages."','".$resultats["Langue"]."','".$IDSociete."','".number_format(($tps_fin-$tps_deb),1)."','BDD (recherche catalogue)')";
                //$rr = mysql_load_balanced_query($qq);
        }
}

?>

<form name='pdf_search_form' method='post'>
<input type='hidden' name="IDSociete" value="<?=$IDSociete?>">
<input type='hidden' name="pdf_id" value="<?=$pdf_id?>">
<input type='hidden' name="pdf_list" value="<?=$pdf_list?>">
<input type='hidden' name="todo" value="">
<input type='hidden' name="page" value="<?=$page?>">
<center>
<table cellspacing=0 cellpadding=0 border=0 width='100%' height='100%'>
<!-- DEBUT DU TD AVEC ENTETE -->
<tr><td height=80 align=center>

<table width='100%' border=0>
<tr>
<td align=center valign=middle><img src='http://<?=make_url_site($l,'img')?>/images_<?=$SITE_ID?>/2ai/logo-di-p.gif'><br><img src='http://<?=make_url_site($l,'img')?>/images_<?=$SITE_ID?>/2ai/catalog-search.gif'></td>
<td width=560 align=center>
        <table style='border:solid 1px #BBBBBB' cellspacing=1 cellpadding=3 border=0 width=400>
        <tr bgcolor='#FFFFFF'>
                <td align=center><img src='http://<?=make_url_site($l,'img')?>/images_<?=$SITE_ID?>/logo-pp/L<?=$IDSociete?>.gif' border=0></td>
                <td align=right><font size=2 color='<?=$SITE_BGCOLOR?>'><?=Translate(665)?></font></td>
                <td width=120><input type='text' size=15 name='pdf_keyword' value="<?=htmlentities($pdf_keyword0, ENT_COMPAT, PROJECT_CHARSET)?>" onKeyDown="if( event.keyCode==13 ){ pdf_search();event.cancelBubble=true;return false;}"></td>
                <td width=30 align=left><font size=2><a href='javascript:pdf_search()' style='text-decoration:none;color:<?=$SITE_BGCOLOR?>'><b>Go</b></a></font></td>
        </tr>
        </table>
</td>
<td align=center valign=middle><img src='http://<?=make_url_site($l,'img')?>/images_<?=$SITE_ID?>/2ai/logo-di-p.gif'><br><img src='http://<?=make_url_site($l,'img')?>/images_<?=$SITE_ID?>/2ai/catalog-search.gif'></td>
</tr>
</table>
<!-- FIN DU TD AVEC ENTETE -->
</td></tr>

<tr><td height='100%' valign=top align=center>
<!-- DEBUT DU TD AVEC CORPS -->
<font size=2><font color='#0000FF'><?=(($todo=="list" || $todo=="rotate_plus" || $todo=="rotate_moins")?($pdf_title):($pdf_keyword0))?></font> <i><?=$pdf_total_pages?> <?=Translate(653)?></i></font><br><br>
<center>
        <table cellspacing="1" cellpadding="3" border="0" width="600" >
                <tr>
                        <td align=left width=200>
                                <div id="cacher">
                                        <small><a href="javascript:check_all(1)">[ cocher tous ]</a><br><a href="javascript:check_all(0)">[ décocher tous ]</a></small>
                                </div>
                        </td>
                        <td align="left" <?php if (isset($test1)) echo $test1->inTheBalise();?>>
                                <? if($todo=="rotate_plus" || $todo=="rotate_moins" || $todo=="list_rotation")
                                {?>
                                <input type="radio" name="quoi_faire" value="rotation" OnClick="bascule_rotation()">Rotation</input>
                                <br>
                                <? } ?>

                                <? if($todo=="rotate_plus" || $todo=="rotate_moins" || $todo=="list_rotation")
                                {?>
                                <input type='button' name='btn_rotate_plus' value='Rotation + 90°' onClick='rotate_plus()'>
                                <input type='button' name='btn_rotate_moins' value='Rotation - 90°' onClick='rotate_moins()'>
                                <br>
                                <? } ?>
                        </td>
                </tr>
        </table>
</center>

<?php

        include_once(Application::getPathBeginning() . '/scripts/Element/ElementUnit/ElementCatalog.class.php');
        $objPDF = Application::createObject("ElementCatalog",array($pdf_id,$l));
        $pdf_jpg_url = array();
        $html_link_tab = array();
        for($i=0;$i<count($pdf_pages);$i++){
                $js_gen_link = $objPDF->linkDetail('pageCatalogAdobePdf', $pdf_keyword, (int)$pdf_pages[$i]["Page"]);
                $js_link = 'pdf_go("'.$js_gen_link.'")';

                $html_link = $objPDF->linkDetail('pageCatalog', $pdf_keyword, (int)$pdf_pages[$i]["Page"]);

            $pdf_jpg_url[] = "/pdf/repository_".$SITE_ID."/".$IDSociete."/".$pdf_pages[$i]["IDPDF"]."_".$pdf_pages[$i]["Page"].".jpg";
                $html_link_tab[$i] = $html_link."?affiche_ocr_force=1";


                ?>
                <table width=670 cellspacing=0 cellpadding=6 border=0 style='table-layout:fixed;width:670px'>
                <col width=140>
                <col width=90>
                <col width=440>
                <tr>
                <td align=right>
                <?
                if($todo=="list_rotation" || $todo=="rotate_plus" || $todo=="rotate_moins"){ ?>
                        <div id='img_<?=$pdf_pages[$i]["Page"]?>'><a style='text-decoration:none' href='javascript:<?=$js_link?>'><font color='#0000FF' size=2><?=Translate(652)?></font><br><img src='http://<?=make_url_site($l,'img')?>/images_<?=$SITE_ID?>/2ai/back-d.gif' border=0></a></div>
                        <?php if (isset($test2) && $bFirstLine) echo '<div '.$test2->inTheBalise().'style="width: 25%;"'.'>'?>
                        <input type='checkbox' name='rotate[]' id='rotate_<?=$pdf_pages[$i]["Page"]?>' value='<?=$pdf_pages[$i]["Page"]?>'>
                        <?php if (isset($test2) && $bFirstLine) echo $test2->ferme();?>
                        <?
                }
                ?>
                </td>
                <td align=center id='td_a_<?=$pdf_pages[$i]["IDPDF"]?>_<?=$pdf_pages[$i]["Page"]?>' onMouseMove="m_move('<?=$pdf_pages[$i]["IDPDF"]?>_<?=$pdf_pages[$i]["Page"]?>')" onMouseOut="m_out('<?=$pdf_pages[$i]["IDPDF"]?>_<?=$pdf_pages[$i]["Page"]?>')">
                <?php

                        $objIndexation = new DivClicDroit("Menu_option_page_".$pdf_pages[$i]["Page"],"130px","#545454","solid","1","#F5F5F5","itemMenuType","itemMenuTypeOn");
                        $objIndexation->AddItem("Rotation +90","rotate_plus","rotate_plus_".$pdf_pages[$i]["Page"]);
                        $objIndexation->AddItem("Rotation -90","rotate_moins","rotate_moins_".$pdf_pages[$i]["Page"]);
                        $objIndexation->AddItem("voir ocr","lien_ocr","lien_".$pdf_pages[$i]["Page"]);
                        $clic_droit = $objIndexation->PrintDiv();
                ?>
                        <script language="javascript" type="text/javascript">
                        function Menu_option_page_<?=$pdf_pages[$i]["Page"]?>displayMenuG(elem){

                                //alert('Menu_option_page_<?=$pdf_pages[$i]["Page"]?>displayMenuG('+elem+')');

                                if(contexte_menu_gauche>0){
                                        return false;
                                }

                                var gourou = document.getElementById('Gourou_'+elem);
                                var r_plus  = document.getElementById('rotate_plus_'+elem);
                                var r_moins = document.getElementById('rotate_moins_'+elem);
                                var lien = document.getElementById('lien_'+elem);

                                var oMenu = document.getElementById('Menu_option_page_<?=$pdf_pages[$i]["Page"]?>');
                                oMenu.style.left=x+'px';
                                oMenu.style.top=y+'px';
                                oMenu.style.visibility='visible';

                                contexte_menu_gauche = <?=$pdf_pages[$i]["Page"]?>;

                                r_plus.onclick=function(){
                                        //alert('r_moins.onclick');
                                        rotate_plus('<?=$pdf_pages[$i]["Page"]?>');
                                        document.getElementById('Menu_option_page_<?=$pdf_pages[$i]["Page"]?>').style.visibility='hidden';
                                        return false;
                                };
                                r_moins.onclick=function(){
                                        //alert('r_moins.onclick');
                                        rotate_moins('<?=$pdf_pages[$i]["Page"]?>');
                                        document.getElementById('Menu_option_page_<?=$pdf_pages[$i]["Page"]?>').style.visibility='hidden';
                                        return false;
                                };
                                lien.onclick=function(){
                                        lien_ocr('<?=$pdf_pages[$i]["Page"]?>');
                                        document.getElementById('Menu_option_page_<?=$pdf_pages[$i]["Page"]?>').style.visibility='hidden';
                                        return false;
                                };

                        }
                        </script>
                        <div id="Gourou_<?=$pdf_pages[$i]["Page"]?>" onClick='<? echo "Menu_option_page_".$pdf_pages[$i]["Page"]."displayMenuG(".$pdf_pages[$i]["Page"].");return false;";?>' <?=$objIndexation->AddDivMenu($pdf_pages[$i]["Page"])?>>

                        <?php echo $clic_droit; ?>

                                <img name='vignette_pdf' id='img_page_<?=$pdf_pages[$i]["IDPDF"]?>_<?=$pdf_pages[$i]["Page"]?>' src='/pdf/repository_<?=$SITE_ID?>/<?=$IDSociete?>/<?=$pdf_pages[$i]["IDPDF"]?>_<?=$pdf_pages[$i]["Page"]?>.jpg?<?=rand();?>' border=0 style='border:1px solid #AAAAAA'>

                        </div>
                </td>
                <td id='td_b_<?=$pdf_pages[$i]["IDPDF"]?>_<?=$pdf_pages[$i]["Page"]?>' align=left style='cursor:pointer' onMouseMove="m_move('<?=$pdf_pages[$i]["IDPDF"]?>_<?=$pdf_pages[$i]["Page"]?>')" onMouseOut="m_out('<?=$pdf_pages[$i]["IDPDF"]?>_<?=$pdf_pages[$i]["Page"]?>')" onClick="ouvre_page('<?=$html_link?>');return false;">
                <font size=2>
                        <a target='_blank' onClick="ouvre_page('<?=$html_link?>');return false;" href='<?=$html_link?>' style='text-decoration:none;color:#0000FF;'><font style='font-size:11pt'><?=$pdf_pages[$i]["Title"]?></font>&nbsp;<font color='<?=$SITE_FGCOLOR?>'><i>p <?=$pdf_pages[$i]["Page"]?></i></font></a>
                        <br><font style='font-size:9pt' <? if($pdf_pages[$i]["Indexation"]=="OCR"){?> color="#FF0000" <? } ?>>
                        <? if($pdf_pages[$i]["Indexation"]=="OCR"){?> <i>OCR champ Search de PDFDetails</i> : <br><? } ?><?=$pdf_pages[$i]["Search"]?>
                        </font>
                </font>
                </tr>
        </table>
<?
        $bFirstLine = false;
        }
        echo "<!-- \$html_link_tab = ".print_r($html_link_tab,true)." -->\n";
?>
<br>
<hr style='color:<?=$SITE_FGCOLOR?>;width:400px;height:1px;'>

<? if($todo=="list_rotation" || $todo=="rotate_plus" || $todo=="rotate_moins"){ ?>
        <table cellspacing="1" cellpadding="3" border="0" width="600">
                <tr>
                        <td width=200>
                                &nbsp;
                        </td>
                        <td align=left >
                                <input type='button' name='btn_rotate_plus' value='Rotation + 90°"' onClick='rotate_plus()'>
                                <input type='button' name='btn_rotate_moins' value='Rotation - 90°"' onClick='rotate_moins()'>
                        </td>
                </tr>
        </table>
<br>
<? }

if($pdf_total_pages>$nbParPage){?>
    <table><tr>
    <td width=100 align=left>
    <?php if($page>1){ ?>
            <a href='<?php echo $objPDF->LinkDetail($pdf_keyword,"Summary",$page-1)?>'>
                <img src='http://<?=make_url_site($l,'img')?>/images_<?=$SITE_ID?>/2ai/fd-p.gif' border=0>
            </a>
    <?php } ?>
    </td>
    <td>
    <font size=1>
    <?php
    for($i=1;$i<=ceil($pdf_total_pages/$nbParPage);$i++){
        if($i>1) echo " - ";
    ?>
    <a style='text-decoration:none;color:#0000FF' href='<?php echo $objPDF->LinkDetail($pdf_keyword,"Summary",$i)?>'><?=(($page==$i)?("<big><b><font color='".$SITE_FGCOLOR."'>"):(""))?><?=$i?><?=(($page==$i)?("</font></b></big>"):(""))?></a>
    <?php
    }
    ?>
    </font>
    </td>
    <td width=100 align=right>
    <?php if($page < ceil($pdf_total_pages/$nbParPage)){ ?>
            <a href='<?php echo $objPDF->LinkDetail($pdf_keyword,"Summary",$page+1)?>'>
                <img src='http://<?=make_url_site($l,'img')?>/images_<?=$SITE_ID?>/2ai/fd-s.gif' border=0>
            </a>
    <?php } ?>
    </td>
    </tr></table>
    <?php
}
?>
<br>
<!-- FIN DU TD AVEC CORPS -->
</td></tr>

</table>
</center>
</form>

<script language='javascript' type='text/javascript'>
// preload des pages jpg des pdf de la recherche

var pdf_jpg_id = -1;
pdf_jpg_tab = new Array(
<?
for($i=0;$i<count($pdf_jpg_url);$i++){
        if( $i>0 ) echo ",";
        echo '"'.$pdf_jpg_url[$i].'"';
}
?>
);

<?
for($i=0;$i<count($html_link_tab);$i++){
        echo "html_link_tab[".$i."]='".$html_link_tab[$i]."';\n";
}
?>

function img_load_next(){
        pdf_jpg_id++;
        //alert("img_load_next - preload de "+pdf_jpg_tab[pdf_jpg_id]);
        if( pdf_jpg_tab[pdf_jpg_id] && pdf_jpg_preload_ok==true ) {
                pdf_jpg_tmp = new Image();
                pdf_jpg_tmp.onload = img_load_next;
                pdf_jpg_tmp.src = pdf_jpg_tab[pdf_jpg_id];
        }
}

<? if($todo=="rotate_plus" || $todo=="rotate_moins" || $todo=="list_rotation"){ ?>
bascule_rotation();
<? } ?>

<? if($todo=="reload"){ ?>
reload_page();
<? } ?>


if (document.body.addEventListener) {
  document.body.addEventListener("click", clickage, false);
}
else if (document.body.attachEvent) {
  document.body.attachEvent("onclick", clickage);
}

function clickage(event){

        var target = event.target || event.srcElement;
        //alert(target.nodeName);
        if(target.getAttribute('id')){
                var nom = target.getAttribute('id');
                if(nom.length>=9 && nom.substring(0,9) == 'img_page_'){
                        var page = nom.substring(nom.lastIndexOf('_')+1,nom.length);
                        contexte_menu_gauche = page;
                }
                else{
                        if(nom.length>=11 && nom.substring(0,11) == 'rotate_plus'){
                        }
                        else{
                                if(nom.length>=12 && nom.substring(0,12) == 'rotate_moins'){
                                }
                                else{
                                     if(document.getElementById('Menu_option_page_'+contexte_menu_gauche)){
                                                        document.getElementById('Menu_option_page_'+contexte_menu_gauche).style.visibility='hidden';
                                                        contexte_menu_gauche = 0;
                                                }
                                        }
                                }
                        }
                }
        }
        else{
                if(document.getElementById('Menu_option_page_'+contexte_menu_gauche)){
                        document.getElementById('Menu_option_page_'+contexte_menu_gauche).style.visibility='hidden';
                        contexte_menu_gauche = 0;
                }
        }

}
</script>
<?php
        //Fermeture du script de la zone d'aide
        echo initAide(false);
?>
</body>
</html>
