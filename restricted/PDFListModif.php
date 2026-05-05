<?php
include "/home/dirind/www/" . $SITE_NAME . "/restricted/restricted_auth.fun.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/scripts/AbstractClass.class.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/helpZone/helpZoneAffichage.class.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/lib/PHPExec.class.php";
require_once VE_COMMONS_CONFIG_PATH . 'enums/PDFStatusEnum.class.php';

if( !has_right($s,$w,7) ) {
    header("Location: /");
    die("");
}

if(empty($profil)){
    $profil = isVeUser($w, true);
}

$interne = isVeUser($w);

if ($todo == "save") {
    include "/home/dirind/www/" . $SITE_NAME . "/restricted/PDFList.fun.php";
    list($idregroup,$pdf_id,$PDFStatus) = PDFSave();

    echo "<script language='javascript' type='text/javascript'>window.opener.location = '/private/select_pdf.php';window.close();</script>";
    die("");
}

if ($todo == "suppr_definitivement" && $pdf_id_to_suppr) {

    logAction($s, $profil, 'PDF', $pdf_id_to_suppr, 'MODIFICATION',  'Dé-Attachement définitif du PDF '.$pdf_lg.' pour la societe '.$s, $pdf_lg);
    $q = "update PDF set PDFStatus='Deleted', Name='', Title='', PageCouv= '' where ID = '".$pdf_id_to_suppr."' and IDSociete='".$s."' ";
    echo "<!-- suppr_definitivement=".$q."-->\n";
    $r = mysql_load_balanced_query($q);

    $sousRep = getSousRepWithId($pdf_id_to_suppr);
    $phpExecPath = "/home/dirind/www/".$SITE_NAME."/cache_".$SITE_ID."/ElementCatalog/*/".$sousRep."/";
    $phpExecCommand = "rm -f ".$phpExecPath.$pdf_id_to_suppr.".inc.php";

	if (PHPExec::isValidAbsolutePath($phpExecPath)) {
		PHPExec::run($phpExecCommand);
	} else {
		PHPExec::notifyValidationError();
	}

	$phpExecPath = "/home/dirind/www/".$SITE_NAME."/cache_".$SITE_ID."/HTML/*/Soc/";
	$phpExecCommand = "rm -f ".$phpExecPath."soc_".$s."_*";
	$isValidID = PHPExec::isValidID($s);

	if (PHPExec::isValidAbsolutePath($phpExecPath) && PHPExec::isValidID($s)) {
		PHPExec::run($phpExecCommand);
	} else {
		PHPExec::notifyValidationError();
	}

    $sousRep = getSousRepWithId($s);
    $phpExecPath = "/home/dirind/www/".$SITE_NAME."/cache_".$SITE_ID."/ElementSociete/*/".$sousrep."/";
    $phpExecCommand = "rm -f ".$phpExecPath.$s.".inc.php";

	if (PHPExec::isValidAbsolutePath($phpExecPath) && PHPExec::isValidID($s)) {
		PHPExec::run();
	} else {
		PHPExec::notifyValidationError();
	}

    $phpExecPath = "home/dirind/www/".$SITE_NAME."/private/";
    $cmd = "php -q -f ".$phpExecPath."CacheSociete.php '".$SITE_ID."' '".$SITE_NAME."' '' '".$s."' ";

	if (PHPExec::isValidAbsolutePath($phpExecPath) && PHPExec::isValidID($s)) {
		PHPExec::run($cmd);
	} else {
		PHPExec::notifyValidationError();
	}

}

if ($todo=="suppr" && $pdf_id_to_suppr) {
    include_once "/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/PDFList.fun.php";
    PDFDelete($pdf_id_to_suppr, $s, $w, $profil);
}

$langues = array("En","De","Fr","Es","It");
$d = array();
$pdfs = array();

if (!($type_modif && $type_modif == "AJOUT")) {
	$q = 'SELECT
		ID,
		Langue,
		Title,
		PDFStatus,
		IDRegroup,
		PageCouv,
		Pages,
		PageUn
	FROM PDF
	WHERE
		IDSociete = "'.$s.'"
		AND IDRegroup = "'.$idregroup.'"
		AND PDFStatus != "Deleted"
	ORDER BY
		PDFStatus DESC,
		ID ASC';
	$r = mysql_load_balanced_query($q);

	while ($r && $d=mysql_fetch_assoc($r)) {
	    $pdfs[$d["Langue"]] = $d;
	}
}

new Validator(); // Fait l'export des expressions régulières.
echo $__GLOB__->getCSM()->renderHeadVars(); // Forcer le rendu des variables.
echo $__GLOB__->getCSM()->renderScriptFiles(); // Forcer le rendu des scripts JS.
?>

<html>

        <title><?= $SITE_LABEL ?> - <?=Translate(758)?></title>
        <meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>"/>
        <link href="/restricted/FicheSociete_Style.css" rel="stylesheet" type="text/css"/>
        <script type="text/javascript" src="/scripts/win_utils.js"></script>
        <?php
            //Ajout du javascript pour afficher l'aide
            echo(jsAide());
        ?>
        <style type="text/css">
            body {
                background-color: <?php echo ($interne)?'#339966':$SITE_BGCOLOR; ?>; */
            }

            a {
                text-decoration: none;
                color:#FFFFFF;
            }

            div.defaultEnglish {
                color: #FFFFFF;
                text-align: center;
                width: 500px;
                margin: 10px 0;
                padding: 3px;
                font-size: 1.3em;
                border: solid white 1px;
                font-weight: bold;
            }

            table.mainTable {
                font-size: 13px;
                color:#FFFFFF;
            }
        </style>
        <script type="text/javascript">
            //<![CDATA[
            function pdf_check_lg() {
                var langues = new Array('Fr','En','Es','De','It');
                for (i=0;i<langues.length;i++) {
                    for (j=0;j<langues.length;j++) {
                        if ((i<j) && (document.getElementById('pdf_langue_'+langues[i]).value == document.getElementById('pdf_langue_'+langues[j]).value)) {
                            if (confirm('Attention !!! Deux catalogues, ou plus, sont en langue "'+document.getElementById('pdf_langue_'+langues[i]).value+'". Etes-vous sûr de votre choix ?')) {
                                return true;
                            } else {
                                return false;
                            }
                        }
                    }
                }
                return true;
            }

            function pdf_save() {
                <?php if ($w==$w2ai) { ?>
                    if (pdf_check_lg()) {
                <?php } ?>
                var errorText = '';
                var errorBlock = false;
                var tab_langues = new Array("De","En","Es","Fr","It");

                for (var i=0;i<5;i++) {
                    var langue = tab_langues[i];
                    if (document.getElementById('PDFStatus_'+langue)) {
                        <?php
                        // On recupere le status de la video dans un select ou dans un hidden suivent l'interface
                        if ($w == $w2ai) {
                        ?>
                            if (document.getElementById('PDFStatus_'+langue).nodeName.toLowerCase()=='select') {
                                var PDFStatus = document.getElementById('PDFStatus_'+langue).options[document.getElementById('PDFStatus_'+langue).selectedIndex].value;
                            } else {
                                var PDFStatus= document.getElementById('PDFStatus_'+langue).value;
                            }
                        <?php
                        }
                        else
                            echo "var PDFStatus= document.getElementById('PDFStatus_'+langue).value;";
                        ?>
                        oText = document.getElementById('pdf_title_'+langue);

                        if (PDFStatus=='<?=  PDFStatusEnum::ONLINE?>' || PDFStatus=='<?=  PDFStatusEnum::AWAITING_PROCESS?>' || PDFStatus=='<?=  PDFStatusEnum::TO_CLEAN_TEXT?>') {
                            if (oText) {
                                if (oText.value == "") {
                                    errorText = errorText + langue + ' : <?= Translate(769) ?>\n' ;
                                    errorBlock = true;
                                }
                            }
                        }

                        if (document.getElementById( 'empty_pdf_' + langue ) && oText.value.length > 0) {
                            errorText = errorText + langue + ' : <?= Translate(1657) ?>\n' ;
                        }
                    }
                }
                if( errorText.length > 0 ) {
                    alert(errorText);
                    if (errorBlock)
                        return false;
                }

                document.pdf_form.action = '/restricted/PDFListModif.php';
                document.pdf_form.todo.value = 'save';
                document.pdf_form.submit();
                <?php if ($w==$w2ai) { ?>
                    }
                <?php }?>
            }

            function suppr_pdf(pdf_id, l) {
                if (confirm("Supprimer "+pdf_id+ " ?")) {
                    document.pdf_form.action = '/restricted/PDFListModif.php';
                    document.pdf_form.todo.value = 'suppr';
                    document.pdf_form.pdf_lg.value = l;
                    document.pdf_form.pdf_id_to_suppr.value = pdf_id;
                    document.pdf_form['pdf_title_'+l].value = '';
                    if (document.pdf_form['pdf_page_couv['+l+']'])
                        document.pdf_form['pdf_page_couv['+l+']'].value = '';
                    document.pdf_form.submit();
                }
            }

            <?php if ($w == $w2ai) { ?>
                function suppr_pdf_definitivement(pdf_id, l) {
                    if (confirm("Supprimer définitivement "+pdf_id+ " ?")) {
                        document.pdf_form.action = '/restricted/PDFListModif.php';
                        document.pdf_form.todo.value = 'suppr_definitivement';
                        document.pdf_form.pdf_lg.value = l;
                        document.pdf_form.pdf_id_to_suppr.value = pdf_id;
                        document.pdf_form.submit();
                    }
                }
            <?php } ?>
            //]]>
        </script>

    <body>
    <?=$NoteDebug->Calque()?>
        <?php
        if ($interne) {
            // affichage du bouton activer / désactiver l'aide
            $img_base_url = 'https://'.make_url_site($l,'img').'/images_di/2ai';
            ?>
            <div style="position:relative;float:left;margin-top:3px;margin-left:3px;width:40px;z-index:150;">
                <input type="image" src="<?=$img_base_url?>/picto_aide_open.gif" value="afficher l'aide" onClick="afficherBulles();" alt="Activer l'aide" title="Activer l'aide"/>
                <input type="image" src="<?=$img_base_url?>/picto_aide_close.gif" value="cacher l'aide" onClick="cacherBulles();" alt="Fermer l'aide" title="Fermer l'aide"/>
            </div>
            <?php
            // affichage du bouton activer / désactiver l'aide

            echo $__GLOB__->NoteDebug->Wiki('catalogues', 2);
            $bFirstLine = true;

            // déclaration des aides sur les cellules du bandeau haut de recherche
            $help0=new helpZoneAffichage("catalogues","collangue","1px solid red");
            $help1=new helpZoneAffichage("catalogues","colfichierpdf","1px solid red");
            $help2=new helpZoneAffichage("catalogues","colnoncat","1px solid red");
            $help4=new helpZoneAffichage("catalogues","colidregroup","1px solid red");
            $help5=new helpZoneAffichage("catalogues","colcouv","1px solid red");
            $help6=new helpZoneAffichage("catalogues","colstatut","1px solid red");
        }
        ?>
        <center>
            <form name='pdf_form' id="pdf_form" method='post' action="/restricted/PDFListModif.php">
                <input type='hidden' name='s' value='<?=$s?>'/>
                <input type='hidden' name='droit' value='<?=$droit?>'/>
                <input type='hidden' name='w' value='<?=$w?>'/>
                <input type='hidden' name='todo' value=''/>
                <input type='hidden' name='idregroup' value='<?=$idregroup?>'/>
                <input type='hidden' name='pdf_id_to_suppr' value=''/>
                <input type='hidden' name='pdf_lg' value=''/>
                <input type='hidden' name='source' value='<?=$source?>'/>
                <input type='hidden' name='CONTEXTE' value='<?=$CONTEXTE?>'/>
                <input type='hidden' name='profil' value='<?=$profil?>'/>
                <input type='hidden' name='type_modif' value='<?=$type_modif?>'/>
                <input type='hidden' name='script_opener' value='PDFListModif'/>

                <div class="defaultEnglish"><?php echo Translate(1239) ?></div>

                <table cellspacing="1" cellpadding="5" bgcolor="#FFFFFF" class="mainTable">
                    <tr bgcolor='<?=$SITE_BGCOLOR?>'>
                        <td align=center><?=Translate(365)?></td>
                        <td align=center><?=Translate(753)?></td>
                        <td align=center><?=Translate(754)?></td>
                        <td></td>
                        <?php if ($w == $w2ai) { ?>
                            <td align=center>IDRegroup</td>
                            <td align=center>Couv</td>
                            <td align=center>Statut</td>
                        <?php } ?>
                    </tr>
                    <?php
                    for ($i=0; $i<count($langues); $i++) {
                        $d = $pdfs[$langues[$i]];
                        echo "\n<!-- \$d = \$pdfs[".$langues[$i]."]\n";
                        print_r($d);
                        echo "\n-->\n";
                    ?>
                        <input type='hidden' id='pdf_id_<?=$langues[$i]?>' name='pdf_id[<?=$langues[$i]?>]' value='<?=$d["ID"]?>'/>
                        <tr style="background-color:<?=$SITE_BGCOLOR?>;height:100px">
                            <td width=45 align=center
                                <?php
                                    if ($w == $w2ai && $id_pdf && $d["ID"] && ($d["ID"]==$id_pdf)) {
                                        echo "style='border-left:solid 3px white;border-bottom:solid 3px white;border-top:solid 3px white'";
                                    }
                                    if (isset($help0) && $bFirstLine)
                                        echo $help0->InTheBalise();
                                ?>>
                                    <img border=0 src='/images_<?=$SITE_ID?>/2ai/flag-<?=$langues[$i]?>.gif'>
                                <?php
                                if ($w == $w2ai) {
                                    echo "<select id='pdf_langue_".$langues[$i]."' name='pdf_langue[".$langues[$i]."]' style='font-size:10px'>";
                                    for ($j=0; $j<count($langues); $j++) {
                                        echo "<option value='".$langues[$j]."' ".(($langues[$j]==$langues[$i])?("selected"):("")).">".$langues[$j]."</option>\n";
                                    }
                                    echo "</select>\n";
                                }
                                ?>
                            </td>
                            <td width=85 align=center
                                <?php
                                    if ($w==$w2ai && $id_pdf && $d["ID"] && ($d["ID"]==$id_pdf)) {
                                        echo "style='border-bottom:solid 3px white;border-top:solid 3px white'";
                                    }
                                    if (isset($help1) && $bFirstLine)
                                        echo $help1->InTheBalise();
                                ?>>
                                <?php
                                if ($d["PDFStatus"]=="OK" && file_exists("/home/dirind/www/".$SITE_NAME."/pdf/repository_".$SITE_ID."/".$s."/".$d["ID"]."_".$d["PageCouv"].".jpg")) {
                                ?>
                                    <img src='/pdf/repository_<?=$SITE_ID?>/<?=$s?>/<?=$d["ID"]?>_<?=$d["PageCouv"]?>.jpg?_r=<?=mt_rand(0,10000)?>' 
                                        style='border:1px solid #000000'><br><font size=1><?=Translate(761)?></font>
                                    <?php
                                } else {
                                    if ($w==$w2ai) {
                                        if ($d["PDFStatus"] == PDFStatusEnum::ERROR) {
                                            echo "<div style='width:80px;height:80px;border:1px solid #000000;background-color:#FF0000'><table width=100% height=100% style='font-size:13px;color:#FFFFFF'><tr><td align=center valign=middle>En Erreur</td></tr></table></div>";
                                            echo "<u>".Translate(755)."</u>";
                                        } else if(PDFStatusEnum::isProcessing($d["PDFStatus"])) {
                                            echo "<div style='width:80px;height:80px;border:1px solid #000000;background-color:#FF0000'><table width=100% height=100% style='font-size:13px;color:#FFFFFF'><tr><td align=center valign=middle>A Traiter</td></tr></table></div>";
                                            echo "<u>".Translate(755)."</u>";
                                        } else {
                                            echo "<u>".Translate(755)."</u>";
                                            echo '<input type="hidden" id="empty_pdf_'.$langues[$i].'" value="1"/>';
                                        }
                                    } else {
                                        if (PDFStatusEnum::isProcessing($d["PDFStatus"])) {
                                            echo "<div style='width:80px;height:80px;border:1px solid #000000;background-color:#FF0000'><table width=100% height=100% style='font-size:13px;color:#FFFFFF'><tr><td align=center valign=middle>".Translate(771)."</td></tr></table></div>";
                                        } else {
                                            echo "<u>".Translate(755)."</u>";
                                            echo '<input type="hidden" id="empty_pdf_'.$langues[$i].'" value="1"/>';
                                        }
                                    }
                                }
                                ?>
                                <br/>
                            </td>
                            <td align=center
                                <?php
                                if ($w==$w2ai && $id_pdf && $d["ID"] && ($d["ID"]==$id_pdf)) {
                                    echo "style='border-bottom:solid 3px white;border-top:solid 3px white'";
                                }
                                if (isset($help2) && $bFirstLine)
                                    echo $help2->InTheBalise();
                                ?>>
                                <input type='text' size=50 id='pdf_title_<?=$langues[$i]?>' name='pdf_title[<?=$langues[$i]?>]' value="<?=htmlentities($d["Title"], ENT_COMPAT, PROJECT_CHARSET)?>">
                            </td>
                            <td width=80 align=center>
                                <?php if(in_array($langues[$i],array_keys($pdfs))){?>
                                <input type="button" value="<?=Translate(178,$l)?>" onClick="suppr_pdf(<?=$d["ID"]?>,'<?=$langues[$i]?>')" />
                                <?php }?>
                            </td>
                            <?php
                            if($w==$w2ai) {
                            ?>
                                <td width=80 align=center <?php if($w==$w2ai && $id_pdf && $d["ID"] && ($d["ID"]==$id_pdf)){echo "style='border-bottom:solid 3px white;border-top:solid 3px white'";}?><?php if (isset($help4) && $bFirstLine) echo $help4->InTheBalise();?>><b><?=$idregroup?></b><br><input type='text' size=3 style='font-size:10px' name='pdf_idregroup[<?=$langues[$i]?>]' value=''></td>
                                <input type='hidden' name='pdf_page_un[<?=$langues[$i]?>]' value='<?=$d["PageUn"]?>'>

                                <td width=80 align=center <?php if($w==$w2ai && $id_pdf && $d["ID"] && ($d["ID"]==$id_pdf)){echo "style='border-bottom:solid 3px white;border-top:solid 3px white'";}?><?php if (isset($help5) && $bFirstLine) echo $help5->InTheBalise();?>><?=Translate(379)?> <input type='text' size=2 name='pdf_page_couv[<?=$langues[$i]?>]' value='<?=$d["PageCouv"]?>' style='font-size:10px'></td>
                                <td width=80 align=center <?php if($w==$w2ai && $id_pdf && $d["ID"] && ($d["ID"]==$id_pdf)){echo "style='border-right:solid 3px white;border-bottom:solid 3px white;border-top:solid 3px white'";}?><?php if (isset($help6) && $bFirstLine) echo $help6->InTheBalise();?>>
                                <?php
                                if(PDFStatusEnum::isProcessing($d["PDFStatus"])) {
                                ?>
                                    En cours de traitement
                                    <input type='hidden' id='PDFStatus_<?=$langues[$i]?>' name='PDFStatus[<?=$langues[$i]?>]' value='<?=$d["PDFStatus"]?>'>
                                <?php
                                } else {
                                ?>
                                    <select id='PDFStatus_<?=$langues[$i]?>' name='PDFStatus[<?=$langues[$i]?>]' style='font-size:10px'>
                                        <option value='' <?php if(!$d["PDFStatus"]) echo "selected"; ?>>-</option>
                                        <option value='<?=PDFStatusEnum::DELETED?>' <?php if($d["PDFStatus"] == PDFStatusEnum::DELETED) echo "selected"; ?>>Supprimé</option>
                                        <option value='<?=PDFStatusEnum::ONLINE?>' <?php if($d["PDFStatus"] == PDFStatusEnum::ONLINE) echo "selected"; ?>>Online</option>
                                        <option value='<?=PDFStatusEnum::AWAITING_PROCESS?>' <?php if($d["PDFStatus"] == PDFStatusEnum::AWAITING_PROCESS) echo "selected"; ?>>A traiter</option>
                                        <option value='<?=PDFStatusEnum::TO_CLEAN_TEXT?>' <?php if($d["PDFStatus"] == PDFStatusEnum::TO_CLEAN_TEXT) echo "selected"; ?>>Texte en nettoyage</option>
                                        <option value='<?=PDFStatusEnum::ERROR?>' <?php if($d["PDFStatus"] == PDFStatusEnum::ERROR) echo "selected"; ?>>Erreur</option>
                                    </select>
                                <?php
                                }
                                ?>
                                </td>
                            <?php
                            } else {
                            ?>
                                <input type='hidden' name='pdf_page_un[<?=$langues[$i]?>]' value='<?=$d["PageUn"]?>'>
                                <input type='hidden' name='pdf_page_couv[<?=$langues[$i]?>]' value='<?=$d["PageCouv"]?>'>
                                <input type="hidden" id="PDFStatus_<?=$langues[$i]?>" name="PDFStatus[<?=$langues[$i]?>]" value="<?php echo $d['PDFStatus']?>"/>
                            <?php
                            }
                            ?>
                        </tr>
                    <?php
                        $bFirstLine = false;
                    }
                    ?>
                </table>
            </form>
            <input type='button' name='pdf_save_btn' value='<?=Translate(436)?>' onclick='pdf_save();'/>
        </center>
        <?php
        if ($focus_lg) {
        ?>
            <script type="text/javascript">
                if (document.getElementById('pdf_title_<?=$focus_lg?>')) {
                    document.getElementById('pdf_title_<?=$focus_lg?>').focus();
                }
            </script>
        <?php
        }
        ?>
    <?php
    $NoteDebug->Affiche();
    //Fermeture du script de la zone d'aide
    echo initAide(false);
    ?>
    </body>
</html>
