<?php
include_once("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/LibCataloguePDF.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/LibAnnonceurs.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/DivClicDroit.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/reco_lg.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/select_pdf.class.php");
require_once VE_COMMONS_CONFIG_PATH . 'enums/PDFStatusEnum.class.php';

//valeurs par défaut
if(!$nbParPage) $nbParPage = 20;
if(!$page) $page = 1;
if(!isset($todo)) $todo = "Rechercher";
if(!isset($pdf_verif_statut)) $pdf_verif_statut="NO+KO";
if(!isset($pdf_pdfstatus)) $pdf_pdfstatus="OK";


//objet interface
$interface = new select_pdf();
//initialisation des filtres utilisé pour la requete de selection
$interface->setFiltre('manqueDetails', $manqueDetails);
$interface->setFiltre('pdf_id', $pdf_id);
$interface->setFiltre('societe_id', $societe_id);
$interface->setFiltre('societe_nom', $societe_nom);
$interface->setFiltre('societeAssocom', $societeAssocom);
$interface->setFiltre('societeAssotech', $societeAssotech);
$interface->setFiltre('pdf_pdfstatus', $pdf_pdfstatus);
$interface->setFiltre('pdf_reco_lg', $pdf_reco_lg);
$interface->setFiltre('pdf_verif_statut', $pdf_verif_statut);
$interface->setFiltre('pdf_pages_sign', $pdf_pages_sign);
$interface->setFiltre('pdf_pages', $pdf_pages);
$interface->setFiltre('langues', $langues);
$interface->setFiltre('pdfs_no_title', $pdfs_no_title);
$interface->setFiltre('pdf_tri', $pdf_tri);
$interface->setFiltre('ErrorDetail', $ErrorDetail);
//initialisation des attributs important
$interface->setAction($todo);
$interface->page = $page;
$interface->nbParPage = $nbParPage;
?>
<html>
<head>
    <title>PDF</title>
    <?=$interface->ScriptsCSS()?>
    <?=$interface->ScriptsJS()?>
    <?=$NoteDebug->CalqueHead()?>

</head>
<body>
    <?=$interface->waitSearch->getHtmlBody()?>
    <?=$interface->waitSearch->sortir('Requete en cours')?>
    <?=$interface->getHtmlHelpZone()?>
    <?=$NoteDebug->CalqueBody()?>
    <center>
        <div id="div_big_img" style="display:none"></div>
        <h1>PDF</h1>
<?php
$NoteDebug->Comment("\$_REQUEST = " . var_export($_REQUEST, true) . " \n");



// ================================================== ACTIONS ===================================================================
// nota bene: $pdf_verif => liste d'id des pdf selectionnés
if($interface->todo=="valider_verif") {
    LibCataloguePDF::updateVerif($pdf_verif);
    $interface->setAction('Rechercher');
}
elseif( $interface->todo=="titre_auto" ) {
    LibCataloguePDF::updateTitle($pdf_verif);
    $interface->setAction('Rechercher');
}
elseif( $interface->todo=="passer_a_traiter" ) {
    LibCataloguePDF::updateStatusATraiter($pdf_verif);
    $interface->setAction('Rechercher');
}
elseif( $interface->todo=="passer_a_traiter_par_PDFPrinter" ) {
    LibCataloguePDF::updateStatusATraiterParPDFPrinter($pdf_verif);
    $interface->setAction('Rechercher');
}
elseif( $interface->todo=="passer_a_supprimer" ) {
    LibCataloguePDF::updateStatusASupprimer($pdf_verif);
    $interface->setAction('Rechercher');
}
elseif( $interface->todo=="passer_en_erreur" ) {
    LibCataloguePDF::updateStatusEnErreur($pdf_verif);
    $interface->setAction('Rechercher');
}
elseif( $interface->todo == "debloquer" ){
    LibCataloguePDF::unlock($pdf_verif);
    $interface->setAction('Rechercher');
}
elseif( $interface->todo=="passer_online" ) {
    LibCataloguePDF::updateStatusOnLine($pdf_verif);
    $interface->setAction('Rechercher');
}
elseif($interface->todo=="Traiter_Pages_Blanches")         LibCataloguePDF::traiterPagesBlanches();
elseif($interface->todo=="Traiter_hauteur_inf_1000")     LibCataloguePDF::traiterHauteurInf1000();
elseif($interface->todo=="PDF_no_jpg")                     LibCataloguePDF::detecterPdfNoJpeg();

//EXECUTION DE LA REQUETE et RECUPERATION DES DONNEES
if(     $interface->todo=="Rechercher"
    ||     $interface->todo=="Rechercher_hauteur_inf_1000"
    ||     $interface->todo=="Rechercher_Pages_Blanches" ){
    switch($interface->todo){
        case 'Rechercher' :                     $q = $interface->getSelectQuery();                                    break;
        case 'Rechercher_hauteur_inf_1000' :     $q = $interface->getSelectRechercherHauteurInf1000();                break;
        case 'Rechercher_Pages_Blanches' :         $q = $interface->getSelectRechercherPagesBlanches($pages_blanches);    break;
        default :                                 throw new Exception('Bad value for $todo ('.$interface->todo.')');
    }
// ========== ACTION Rechercher_hauteur_inf_1000 =================
    $all_pdf = array();
    $interface->total = 0;

    //récupération des données
    $NoteDebug->Comment("REQUETE DE SELECTION\n\n ".$q." \n");
    $r = mysql_load_balanced_query($q);
    while($r && $d = mysql_fetch_assoc($r)){

        //cas particulier: recherche des pdf qui n'ont pas de texte index
        $fn = '/home/dirind/www/'.$__GLOB__->SITE_NAME().'/pdf/vo_'.$__GLOB__->SITE_ID().'/'.$d['IDSociete'].'/'.$d['ID'].'_VO.pdf';
        if( $interface->getFiltre('pdf_reco_lg') == "PasDeTexteIndexe" ) {
            $qq = "select Search , Page , Indexation from PDFDetails where IDPDF='".$d["ID"]."' ";
            $rr = mysql_load_balanced_query($qq);
            $NoteDebug->Comment("qq = ".$qq." \n");
            $search_nb = 0;
            $indexation = array();
            while($rr && $dd = mysql_fetch_assoc($rr)){
                $search_nb += str_word_count($dd["Search"]);
                $indexation[$dd["Indexation"]]++;
            }
            $d["search_nb"] = $search_nb;
            $d["indexation"] = $indexation;
            if(!$search_nb){
                $all_pdf[] = $d;
            }
        }
        else{
            $all_pdf[] = $d;
        }
    }
    $interface->total = count($all_pdf);
    $interface->totalPage = ceil($interface->total/$interface->nbParPage) ;//+ 1;
}



// ================================================ SCRIPT ==========================================================
echo $interface->waitSearch->sortir('Affichage du resultat');
echo $NoteDebug->Wikifepachier('catalog_pdf');
echo '
    <form name="recherche" method="post">
        <input type="hidden" name="pdf_id_to_suppr" value="">
        <input type="hidden" name="ErrorDetail" value="'.$interface->getFiltre('ErrorDetail').'">
        <input type="hidden" name="page" value="'.$interface->page.'">
        <input type="hidden" name="todo" value="Rechercher">
        <input type="hidden" name="AFFICH_REPORT" value="'.$AFFICH_REPORT.'">
        '.( isset($interface->helpZone['test0']) ? '<div '.$interface->helpZone['test0']->inTheBalise().' style="width:600px;" >' : '' ).'
        '.$interface->getHtmlTabFiltres().'
        '.( isset($interface->helpZone['test0']) ? $interface->helpZone['test0']->ferme() : '' ).'
        <br>';
// ---------------------------------------------------------------------

// PAGER
echo $interface->getHtmlPager();
// COMPTEUR DE PROCESS EN COURS (PDFProcess et OCRProcess)
echo $interface->getHtmlProcessingPDFList();
echo $interface->getHtmlProcessingOCRList();

// COMPTEURS DE RESULTAT
echo $interface->getHtmlRecapTable();

// TABLEAU DE RESULTAT
// --------------------------------------------------------------------------
$pdf = array();
$tab_form_indexation = array();

if($interface->total>0){
    echo '
    <!-- RESULT TABLE -->
    <table cellspacing="0" cellpadding="5" border="0" class="mediumText">
        '.$interface->getHtmlBoutonsDemande().'
        '.$interface->getHtmlTitreTableauResultat();
    $bFirstLine = true;
    $cpt=0; //pdf counter (displayed in waitsearch)
    for($i=($interface->page-1)*$interface->nbParPage;$i<($interface->page)*$interface->nbParPage;$i++){
        $cpt++;
        if(!$all_pdf[$i]) continue;
        $d = $all_pdf[$i];
        $pdf[] = $d["ID"]; //accumulation des id des PDF
        $w2ai = makeW2aiSoc(LibAnnonceurs::getPWD($d["IDSociete"]));
        // Corriger le problème d'affichage du au apostrophe non échappé pour les langues
        foreach(Application::getAllLanguage() as $langue) {
            if(preg_match("/'" . $langue . "'/", $d["RecoLgLog"])) {
                $d["RecoLgLog"] = preg_replace("/'" . $langue . "'/", "\'" . $langue . "\'", $d["RecoLgLog"]);
            }
        }

        //transformation de chaine en tableau...
        if(!is_string($d["RecoLgLog"])) {
            $d["RecoLgLog"] = unserialize($d["RecoLgLog"]);
        }
        if( $d["RecoLgLog"] ) eval('$d["RecoLgLog"] = '.$d["RecoLgLog"].';');
        else $d["RecoLgLog"] = array();
        //couleur de fond
        $bgcolor = '';
        if($d["StatutCom"]<0) $bgcolor = '#AAAAAA';
        if(PDFStatusEnum::isProcessing($d["PDFStatus"])) $bgcolor = '#3333FF';

        echo '
        <tr style="color:#FFFFFF" bgcolor="'.$bgcolor.'" id="tr_'.$d["ID"].'">
            '.$interface->getIdColumn($d, $bFirstLine, $cpt).'
            '.$interface->getSocColumn($d, $bFirstLine, $w2ai).'
            '.$interface->getLgColumn($d, $bFirstLine, $w2ai).'
            ';
        echo '
            <td align="center" '.($bFirstLine ? $interface->helpZone['test18']->inTheBalise() : '').'>
                <div id="td_indexation_'.$d["ID"].'">';
        $hiddenText = $d["HiddenText"];
        $debut_checked="";
        $fin_checked="";
        if (mb_substr($hiddenText, 0, 1, PROJECT_CHARSET)=="^"){
            $debut_checked="checked";
            $hiddenText = mb_substr($hiddenText, 1, NULL, PROJECT_CHARSET);
        }
        if (mb_substr($hiddenText,-1, NULL, PROJECT_CHARSET) == "$") {
            $fin_checked="checked";
            $hiddenText = mb_substr($hiddenText, 0, -1, PROJECT_CHARSET);
        }
        $div_indexation = '
                    <div     id="Indexation_'.$d["ID"].'"
                            style="display:none; position:absolute; width:650px; height:400px; background-color:$SITE_FGCOLOR; border:1px solid #000000; ">
                        <form action="/private/Edit_Hidden_Text.php" target="_blank" name="form_indexation_'.$d["ID"].'" id="form_indexation_'.$d["ID"].'">
                            <input type="hidden" name="id" value="'.$d["ID"].'">
                            <table>
                                <tr>
                                    <td colspan="2" align="center">
                                        SUPPRESSION DES TEXTES CACHÉS - CATALOGUE n°'.$d["ID"].'</td></tr>
                                <tr>
                                    <td colspan=2>
                                        Entrez le texte caché ci dessous si celui-ci est le même sur toutes les pages (ou expression régulière) :</td></tr>
                                <tr>
                                    <td colspan=2>
                                        <textarea name="hidden_txt" cols="76" rows="2">'.$hiddenText.'</textarea></td></tr>
                                <tr>
                                    <td colspan=2>
                                        Ou alors entrez les mots du début et de fin du texte à supprimer</td></tr>
                                <tr>
                                    <td>
                                        <input type="checkbox" name="debut" '.$debut_checked.'></td>
                                    <td>
                                        ce texte se situe au début </td></tr>
                                <tr>
                                    <td>
                                        <input type="checkbox" name="fin" '.$fin_checked.'></td>
                                    <td>ce texte se situe à la fin </td></tr>
                                <tr>
                                    <td colspan="2" align=center>
                                        <input type="button" value="OK" onClick="soumet_index('.$d["ID"].')">&nbsp;&nbsp;
                                        <input type="button" value="Annuler" onClick="document.getElementById(\'Indexation_'.$d["ID"].'\').style.display=\'none\'"></td></tr>
                            </table>
                        </form>
                        <span id="validation_ok_'.$d["ID"].'" style="display:none;">
                            Modification effectuée avec succés.<br>
                            Veuillez relancer l\'indexation s.v.p.
                        </span>
                        <span id="validation_pas_ok_'.$d["ID"].'" style="display:none;">
                            Modification non effectuée.
                        </span>
                    </div>';
        $tab_form_indexation[] = $div_indexation;
        echo '
                    <font size=1>';
        if( $interface->getFiltre('pdf_reco_lg')=="PasDeTexteIndexe" ) {
            $search_nb = $d["search_nb"];
            $indexation = $d["indexation"];
        }
        else{
            $qq = "select Search , Page, Indexation from PDFDetails where IDPDF='".$d["ID"]."' ";
            $NoteDebug->Comment("\$qq = $qq");
            $rr = mysql_load_balanced_query($qq);
            $search_nb = 0;
            $indexation = array();
            while($rr && $dd = mysql_fetch_assoc($rr)){
                $search_nb += str_word_count($dd["Search"]);
                $indexation[mb_strtolower(trim($dd["Indexation"]), PROJECT_CHARSET)]++;
            }
        }
        if($search_nb){
            echo '
            Mots indexés : <br>'.$search_nb.'<br>
            Par page : <br>'.round($search_nb / $d['Pages']) . '<br>';
        }
        else{
            echo '
            <font color="red"><b>Aucun mot indexé</b></font><br>';
        }
        echo '
                    </font>
                </div>
            </td>

            <td '.($bFirstLine ? $interface->helpZone['test19']->inTheBalise() : '').'>';
                    if($d['MoreInfos']=='Rotation en cours'){
                        echo '<div id="div_rotation_'.$d["ID"].'" style="color:#FF0000;">rotation en cours</div>';
                    }
                    else{
                        echo '<div id="div_rotation_'.$d["ID"].'" style="color:#FF0000;display:none">rotation en cours</div>';
                    }
                    echo '
                <table class="white mediumText">
                    <tr>
                        <td width=80 align=center>
                            <table>';
                    if( $d["Pages"] ){
                        $objIndexation = new DivClicDroit("MenuRotation_".$d["ID"]."_".$d["PageCouv"]."_".$d["IDSociete"],"80px","#545454","solid","1","#F5F5F5","itemMenuType","itemMenuTypeOn");
                        $objIndexation->AddItem("Rotation +90","rotate_plus","rotate_plus_".$d["ID"]."_".$d["PageCouv"]."_".$d["IDSociete"]);
                        $objIndexation->AddItem("Rotation -90","rotate_moins","rotate_moins_".$d["ID"]."_".$d["PageCouv"]."_".$d["IDSociete"]);
                        $objIndexation->AddItem("Voir image","voir_img","voir_img_".$d["ID"]."_".$d["PageCouv"]."_".$d["IDSociete"]);
                        $clic_droit = $objIndexation->PrintDiv();
                        if(file_exists("/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/".$d["IDSociete"]."/".$d["ID"]."_".$d["PageCouv"].".jpg") ){
                            echo '
                                <tr>
                                    <td '.$objIndexation->AddDivMenu($d["ID"].'_'.$d["PageCouv"].'_'.$d["IDSociete"],true).'>
                                        <a     id="a_img_'.$d["ID"].'_'.$d["PageCouv"].'"
                                            onclick="javascript:show_pdf('.$d["ID"].','.$d["IDSociete"].',true)">
                                            <img     id="img_'.$d["ID"].'_'.$d["PageCouv"].'"
                                                    border="1"
                                                    src="https://' . make_url_site($l) . '/pdf/repository_'.$SITE_ID.'/'.$d['IDSociete'].'/'.$d['ID'].'_'.$d['PageCouv'].'.jpg" style="border:1px solid #000000">
                                        </a>
                                    </td>
                                </tr>';
                            echo $clic_droit;
                        }
                        else{
                            echo '
                                <tr>
                                    <td>
                                        <div style="width:80px;height:80px;border:1px solid #000000;background-color:#FF0000">
                                            <table width="100%" height="100%" class="white mediumText">
                                                <tr>
                                                    <td align=center valign=middle>
                                                        <a href="javascript:show_pdf('.$d["ID"].','.$d["IDSociete"].',true)">PDF ?</a>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </td>
                                </tr>';
                            echo $clic_droit;
                        }
                        $limit = min($d["Pages"],5);
                        for($p = 1; $p<=$limit; $p++){
                            if($p != $d["PageCouv"]){
                                $objIndexation = new DivClicDroit("MenuRotation_".$d["ID"]."_".$p."_".$d["IDSociete"],"80px","#545454","solid","1","#F5F5F5","itemMenuType","itemMenuTypeOn");
                                $objIndexation->AddItem("Rotation +90","rotate_plus","rotate_plus_".$d["ID"]."_".$p."_".$d["IDSociete"]);
                                $objIndexation->AddItem("Rotation -90","rotate_moins","rotate_moins_".$d["ID"]."_".$p."_".$d["IDSociete"]);
                                $objIndexation->AddItem("Voir image","voir_img","voir_img_".$d["ID"]."_".$p."_".$d["IDSociete"]);
                                $clic_droit = $objIndexation->PrintDiv();

                                if(file_exists("/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/".$d["IDSociete"]."/".$d["ID"]."_".$p.".jpg") ){

                                    echo '
                                    <tr>
                                        <td '.$objIndexation->AddDivMenu($d['ID'].'_'.$p.'_'.$d['IDSociete'],true).'>
                                            <a id="a_img_'.$d['ID'].'_'.$p.'" onclick="javascript:show_pdf('.$d['ID'].','.$d['IDSociete'].',false,true)">
                                                <img     id="img_'.$d['ID'].'_'.$p.'"
                                                        border="1"
                                                        src="https://' . make_url_site($l) . '/pdf/repository_' . $SITE_ID . '/' . $d['IDSociete'] . '/' . $d['ID'] . '_' . $p . '.jpg"
                                                        style="border:1px solid #000000">
                                            </a>
                                        </td>
                                    </tr>';
                                    echo $clic_droit;
                                }
                                else{
                                    echo '
                                    <tr>
                                        <td>
                                            <div style="width:80px;height:80px;border:1px solid #000000;background-color:#FF0000">
                                                <table width="100%" height="100%"  class="white mediumText">
                                                    <tr>
                                                        <td align=center valign=middle>
                                                            <a href="javascript:show_pdf('.$d['ID'].','.$d['IDSociete'].',false,false)">PDF ?</a>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>';
                                    echo $clic_droit;
                                }
                            }
                        }
                    }
                    $file_vo = "/home/dirind/www/".$SITE_NAME."/pdf/vo_".$SITE_ID."/".$d["IDSociete"]."/".$d["ID"]."_VO.pdf";
                    $file_vo_rewrited = "/home/dirind/www/".$SITE_NAME."/pdf/vo_".$SITE_ID."_retreated/".$d["IDSociete"]."/".$d["ID"].".pdf";
                    $rewrited = true;

                    if (TRUE === is_file($file_vo_rewrited) && (FALSE === is_file($file_vo) || (filesize($file_vo) === filesize($file_vo_rewrited)))) {
                        $file_vo = $file_vo_rewrited;
                        $file_vo_rewrited = "";
                        $rewrited = false;
                    }

                    $href_vo = "";
                    if(is_file($file_vo)){
                        $href_vo = "(VO";
                        if($d["FileSize"]){
                            $href_vo .= ", ";
                            if( $d["FileSize"] > (15*1024*1024) ){
                                $href_vo .= '<font color="red"><big><b>'.number_format(round($d["FileSize"]/1024),0,' ','.').'Ko</b></big></font>';
                            }
                            else{
                                $href_vo .= number_format(round($d["FileSize"]/1024),0,' ','.')."Ko";
                            }
                        }
                        if($d["PageSize"]){
                            $href_vo .= ", ";
                            $regs = array();
                            if( preg_match("/([0-9.]+) x ([0-9.]+)/",$d["PageSize"],$regs) ){
                                if( ($regs[1] > 1500) && ($regs[2] > 1500) ){
                                    $href_vo .= '<font color="red"><big><b>'.$regs[1].'x'.$regs[2].'</b></big></font>';
                                }
                                else{
                                    $href_vo .= $regs[1]."x".$regs[2];
                                }
                            }
                            else{
                                $href_vo .= $d["PageSize"];
                            }
                        }
                        $href_vo .= ")";

                    }

                    echo '</table></td><td>'.$d["Title"];

                    if($d['Pages']) {
                            echo '<br/>'.$d['Pages'].' pages ';
                    }

                    if (is_file($file_vo)) {
                        $href_vo_rewrited = "VO ré-enregistrée";
                        if (!$rewrited) {
                            echo "<a onClick='set_selected(" . $d["ID"] . ");' href='https://" . make_url_site($l) . "/pdf/vo_" . $SITE_ID . "/" . $d["IDSociete"] . "/" . $d["ID"] . "_VO.pdf' target='_blank'>" . $href_vo . "</a><br><a onClick='set_selected(" . $d["ID"] . ");'  href='https://" . make_url_site($l) . "/pdf/vo_" . $SITE_ID . "/" . $d["IDSociete"] . "/" . $d["ID"] . "_VO.pdf' target='_blank'>" . $href_vo_rewrited . "</a>";
                        } else {
                            echo "<a onClick='set_selected(" . $d["ID"] . ");' href='https://" . make_url_site($l) . "/pdf/vo_" . $SITE_ID . "/" . $d["IDSociete"] . "/" . $d["ID"] . "_VO.pdf' target='_blank'>" . $href_vo . "</a>";
                        }
                    } else {
                        echo '<br/>Aucune Vo existe.';
                    }

                    if($d["ErrorDetail"]){
                            echo "<p class='white smallText' style='font-style:italic;'>".$d["ErrorDetail"]."</p>";
                    }

                    $query_regroup = "select Langue from PDF where IDRegroup='".$d["IDRegroup"]."' and IDSociete='".$d["IDSociete"]."' GROUP BY Langue";
                    $res_regroup = mysql_load_balanced_query($query_regroup);
                    if(mysql_num_rows($res_regroup)>1){
                        $languesTmp="";
                        while($row_regroup=mysql_fetch_array($res_regroup)){
                            if($row_regroup["Langue"]!=$d["Langue"]){
                                $languesTmp.=$row_regroup["Langue"].",";
                            }
                        }
                        echo "<br>Ce pdf existe aussi en : " . mb_substr($languesTmp, 0, -1, PROJECT_CHARSET);
                    }

                    if($d['NumberOfProcessLaunch']) echo  "<br>Ce pdf a déja été traité ".$d['NumberOfProcessLaunch']." fois";

                    echo "</td></tr></table>";
                    echo "</td>";
                    $retreamentButton = '';
                    echo "<td align=center "; if (isset($interface->helpZone['test20'])&& $bFirstLine) echo $interface->helpZone['test20']->inTheBalise(); echo " >";
                    switch($d["PDFStatus"]){
                        case PDFStatusEnum::DELETED:
                            echo "Supprimé";
                            break;
                        case PDFStatusEnum::ONLINE:
                            echo "<b>En ligne</b>";
                            break;
                        case PDFStatusEnum::AWAITING_PROCESS:
                        case PDFStatusEnum::TO_CLEAN_TEXT:
                            echo "A traiter";
                            break;
                        case PDFStatusEnum::ERROR:
                            echo "<b>En erreur</b>";
                            if (!preg_match('/VO upload transfert error/', $d['ErrorDetail'])) {
                                echo '<br/>'.$retreamentButton;
                            }
                        break;
                        default: echo "???"; break;
                    }
                    echo "</td>";
                    echo "<td align=center "; if (isset($interface->helpZone['test21'])&& $bFirstLine) echo $interface->helpZone['test21']->inTheBalise(); echo " >";

                    //For deleted PDF, reprocess is no more available
                    if($d['PDFStatus'] != "Deleted"){
                        if( $d["isVerified"] === 1) {
                            echo "Vérif OK<br>";
                        } else {
                            echo "Jamais<br>vérifié<br>";
                        }
                        echo "<br><input class='smallText' type='checkbox' name='pdf_verif[]' id='pdf_verif_".$d["ID"]."' value='".$d["ID"]."'>";
                    }

                    echo "<br>";
                    echo "</td>";
                    echo "<td align=center " ; if (isset($interface->helpZone['test22'])&& $bFirstLine) echo $interface->helpZone['test22']->inTheBalise(); echo ">";
                    echo "</div>";
                    echo "</td>";
                    echo "<td width='60'"; if (isset($interface->helpZone['test23'])&& $bFirstLine) echo $interface->helpZone['test23']->inTheBalise(); echo "><a style='cursor:pointer' href='javascript:mail_propose_aide(".$d["IDSociete"].")'>proposer de l'aide</a>";
                    if($d["FaitParCommercial"]){
                        echo "<br><br><b><span class='red mediumText'>Fait par ".mb_strtoupper($SITE_ID, PROJECT_CHARSET)."</span></b>";
                    }
                    echo "</td>\n";
                    echo "</tr>\n";
                    $gros_separateur = false;
                    if(!$pdf_tri || $pdf_tri=="Societe.ID asc, PDF.IDRegroup desc, PDF.ID desc"){
                        if(  $i==($interface->page*$interface->nbParPage-1) ||
                             $all_pdf[$i]["IDSociete"] != $all_pdf[($i+1)]["IDSociete"] ||
                             ($all_pdf[$i]["IDSociete"] == $all_pdf[($i+1)]["IDSociete"] && $all_pdf[$i]["IDRegroup"] != $all_pdf[($i+1)]["IDRegroup"]) ){
                            echo "<tr><td colspan=10 height=1 style='height:3px;padding:0px;' width=500 bgcolor='#FFFFFF'></td></tr>";
                        }
                        else{
                            echo "<tr><td colspan=10 height=1 style='height:1px;padding:0px;' width=500 bgcolor='".$SITE_FGCOLOR."'></td></tr>";
                        }
                    }
                    else{
                        echo "<tr><td colspan=10 height=1 style='height:1px;padding:0px;' width=500 bgcolor='#FFFFFF'></td></tr>";
                    }
                    $bFirstLine = false;
                }
                echo('
    <tr>
        <td colspan=9 align=right>
            <table>
                <tr>
                    <td><input type="button" class="smallText" value="&quot;A traiter&quot; depuis la VO" onclick="passer_a_traiter()" /></td>
                    <td><input type="button" class="white smallText" style="background-color:red;" value="Mettre à jour les vérifs" onclick="valider_verif()" /></td>
                    <td nowrap align="right"><small><a href="#" onclick="check_all(1);return false;">[ cocher tous ]</a><br/><a href="#" onclick="check_all(0);return false;">[ décocher tous ]</a></small></td>
                </tr>
            </table><br>
            <input type="hidden" name="pdf_list" id="pdf_list" value="'.join(",",$pdf).'" />
            <!-- fin de la liste des pdf -->
        </td>
    </tr>
</table>');
}
echo $interface->getHtmlPager();
echo "<br><table width='600' bgcolor='#DDDDDD' border='0'>";
$flock = "/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/pdf_pages_blanches.lock";
$fichier = "/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/pdf_pages_blanches.inc.php";
$flock_repare = "/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/pdf_repare_pages_blanches.lock";
if( file_exists($flock_repare) ){
    echo "<tr><td align='center' bgcolor='#FF0000'"; if (isset($interface->helpZone['test24'])) echo $interface->helpZone['test24']->inTheBalise(); echo ">Traitement des pages blanches en cours ! </td></tr>";
}
else{
    if(!file_exists($flock)){
        if(file_exists($fichier)){
            if($interface->todo == "Rechercher_Pages_Blanches"){
                echo "<tr><td align='center' bgcolor='#EEEEEE'"; if (isset($interface->helpZone['test24'])) echo $interface->helpZone['test24']->inTheBalise(); echo "><input type='button' name='btn_traiter_pages_blanches' value='Traiter Pages Blanches' class='smallText' onClick='javascript:traiter_pages_blanches()'></td></tr>";
            }
            else{
                if($interface->INFOS_pb){
                    echo "<tr><td align='center' bgcolor='#EEEEEE'"; if (isset($interface->helpZone['test24'])) echo $interface->helpZone['test24']->inTheBalise(); echo ">".$interface->INFOS_pb."</td></tr>";
                }
                else{
                    echo "<tr><td align='center' bgcolor='#EEEEEE'"; if (isset($interface->helpZone['test24'])) echo $interface->helpZone['test24']->inTheBalise(); echo "><input type='button' name='btn_affiche_pages_blanches' value='Afficher PDF avec des Pages Blanches' class='smallText' onClick='javascript:rechercher_pages_blanches()'></td></tr>";
                }
            }
        }
        else{
            if($interface->INFOS_pb){
                echo "<tr><td align='center' bgcolor='#EEEEEE'"; if (isset($interface->helpZone['test24'])) echo $interface->helpZone['test24']->inTheBalise(); echo ">".$interface->INFOS_pb."</td></tr>";
            }
            else{
                echo "<tr><td align='center' bgcolor='#EEEEEE'"; if (isset($interface->helpZone['test24'])) echo $interface->helpZone['test24']->inTheBalise(); echo "><input type='button' name='btn_recherche_pages_blanches' value='Rechercher PDF avec des Pages Blanches' class='smallText' onClick='javascript:rechercher_pages_blanches()'></td></tr>";
            }
        }
    }
    else{
        if($interface->INFOS_pb){
            echo "<tr><td align='center' bgcolor='#EEEEEE'"; if (isset($interface->helpZone['test24'])) echo $interface->helpZone['test24']->inTheBalise(); echo ">".$interface->INFOS_pb."</td></tr>";
        }
        else{
            echo "<tr><td align='center' bgcolor='#EEEEEE'"; if (isset($interface->helpZone['test24'])) echo $interface->helpZone['test24']->inTheBalise(); echo ">Recherche des catalogues avec des pages blanches déjà en cours ! </td></tr>";
        }
    }
}
$flock = "/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/pdf_hauteur_inf_1000.lock";
$fichier = "/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/pdf_hauteur_inf_1000.inc.php";
$flock_repare = "/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/pdf_repare_hauteur_inf_1000.lock";
if( file_exists($flock_repare) ){
    echo "<tr><td align='center' bgcolor='#FF0000'"; if (isset($interface->helpZone['test25'])) echo $interface->helpZone['test25']->inTheBalise(); echo ">Traitement des pages de hauteur < 1000px en cours !</td></tr>";
}
else{
    if(!file_exists($flock)){
        if(file_exists($fichier)){
            if($interface->todo == "Rechercher_hauteur_inf_1000"){
                echo "<tr><td align='center' bgcolor='#EEEEEE'"; if (isset($interface->helpZone['test25'])) echo $interface->helpZone['test25']->inTheBalise(); echo "><input type='button' name='btn_traiter_hauteur_inf_1000' value='Traiter PDF de hauteur < 1000px' class='smallText' onClick='javascript:traiter_hauteur_inf_1000()'></td></tr>";
            }
            else{
                if($interface->INFOS_h) {
                    echo "<tr><td align='center' bgcolor='#EEEEEE'"; if (isset($interface->helpZone['test25'])) echo $interface->helpZone['test25']->inTheBalise(); echo ">".$interface->INFOS_h."</td></tr>";
                }
                else{
                    echo "<tr><td align='center' bgcolor='#EEEEEE'"; if (isset($interface->helpZone['test25'])) echo $interface->helpZone['test25']->inTheBalise(); echo "><input type='button' name='btn_affiche_hauteur_inf_1000' value='Afficher PDF de hauteur < 1000px' class='smallText' onClick='javascript:rechercher_hauteur_inf_1000()'></td></tr>";
                }
            }
        }
        else{
            if($interface->INFOS_h){
                echo "<tr><td align='center' bgcolor='#EEEEEE'"; if (isset($interface->helpZone['test25'])) echo $interface->helpZone['test25']->inTheBalise(); echo ">".$interface->INFOS_h."</td></tr>";
            }
            else{
                echo "<tr><td align='center' bgcolor='#EEEEEE'"; if (isset($interface->helpZone['test25'])) echo $interface->helpZone['test25']->inTheBalise(); echo "><input type='button' name='btn_recherche_hauteur_inf_1000' value='Rechercher PDF de hauteur < 1000px' class='smallText' onClick='javascript:rechercher_hauteur_inf_1000()'></td></tr>";
            }
        }
    }
    else{
        if($interface->INFOS_h){
            echo "<tr><td align='center' bgcolor='#EEEEEE'"; if (isset($interface->helpZone['test25'])) echo $interface->helpZone['test25']->inTheBalise(); echo ">".$interface->INFOS_h."</td></tr>";
        }
        else {
            echo "<tr><td align='center' bgcolor='#EEEEEE'"; if (isset($interface->helpZone['test25'])) echo $interface->helpZone['test25']->inTheBalise(); echo ">Recherche des catalogues avec des pages blanches déjà en cours ! </td></tr>";
        }
    }
}
echo "</table>";
?>
</form>
<?php
foreach($tab_form_indexation as $txt_div){
    echo $txt_div."\n";
}
?>
</center>
<?php
echo Translate(376, $l);
$NoteDebug->Affiche();
//Fermeture du script de la zone d'aide
echo initAide(false);
echo($interface->waitSearch->cacher())
?>
</body>
</html>
