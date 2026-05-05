<HTML>
<HEAD>
<TITLE>Ajout d'uns sous-catégorie</TITLE>
</HEAD>
<BODY>
<CENTER>
<FORM name="form_souscat" action="FicheSociete_NouvelleSousCat.php">
<?php
include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include ("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_TabLangues.php");

if (!$enregistrer){
	?>
    <TABLE><TR>
        <TD height="40" valign="top" align="center">
        <font size="4"><b>Ajout d'une sous-catégorie dans la catégorie <?=$cat?></b></font>
        </TD>
    </TR></TABLE>

    <TABLE border="1" bordercolor="#C3C3C3" width="100%" cellpadding="0" cellspacing="0">
    <TR bgcolor="#F3F3F3">
    <TD></td>
    <?php
    foreach ($tab_langues_full as $lg_cours){?>
    <TD width="10%" align="center"><IMG src="../images_<?=$SITE_ID?>/2ai/flag-<?php echo $lg_cours;?>.gif"> Pl</TD>
    <TD width="10%" align="center"><IMG src="../images_<?=$SITE_ID?>/2ai/flag-<?php echo $lg_cours;?>.gif"> Sing</TD>
    <?php }?>
    </TR>
    <TR>
    <TD>Nom</td>
    <?php
    foreach ($tab_langues_full as $lg_cours){?>
    <TD align="center"><INPUT type="text" name="cat<?php echo $lg_cours;?>" size="35"></TD>
    <TD align="center"><INPUT type="text" name="SingCat<?php echo $lg_cours;?>" size="35"></TD>
    <?php }?>
    </TR>
    <TR>
    <?php
    // Recupere la liste des sous categories de la cat choise et affiche l'ordre.
    $sql_souscat = "SELECT SubCatFr,Ordre FROM SousCat,LienCatSousCat
                    WHERE LienCatSousCat.RefSousCat = SousCat.ID AND LienCatSousCat.RefCat = '$cat' ORDER BY Ordre ASC";
    $res_souscat = mysql_load_balanced_cache_query($sql_souscat);
    while($rows_souscat = mysql_fetch_array($res_souscat)){
    	$nom_souscat[] = $rows_souscat["SubCatFr"];
    	$ordre_souscat[] = $rows_souscat["Ordre"];
    }
    $nb_souscat = count($nom_souscat);
    ?>
        <TD>Ordre</TD>
        <TD align="left" colspan="2"><INPUT type="text" name="ordre" size="10"></TD>
        <TD colspan="8">
            <TABLE>
            <?php
            for($i=0;$i<$nb_souscat;$i++){?>
            	<TR>
                	<TD><?=$nom_souscat[$i]?></TD>
                	<TD><?=$ordre_souscat[$i]?></TD>
            	</TR>
            <?php } ?>
            </TABLE>
        </TD>
    </TR>
    </TABLE>
	<?php
}

if($enregistrer){
	// Enregistrement des données dans la table SousCat.
	// Recupere le dernier ID utilisé dans la table SousCat.
	$sql_id = "SELECT Max(ID) as last_id FROM SousCat";
	$res_id = mysql_load_balanced_cache_query($sql_id);

	$rows_id = mysql_fetch_array($res_id);
	$last_id = $rows_id["last_id"]+1;

    foreach($tab_langues_full AS $tabLangue){
        $subCat     .= "SubCat" . $tabLangue . ", ";
        $SubCatSing .= "SubCat" . $tabLangue . "Sing, ";
       $cat0 .= "'".mysql_real_escape_string(${'cat' . $tabLangue})."', ";
       $SingCat0 .= "'".mysql_real_escape_string(${'SingCat' . $tabLangue})."', ";
    }

        foreach($tab_langues_full AS $tabLangue){
             if (mysql_real_escape_string(${'cat' . $tabLangue}) == '' || mysql_real_escape_string(${'SingCat' . $tabLangue}) == '') {
                 $incomplete = TRUE;
                 break;
             }
        }

        if ( TRUE === $incomplete) {
            $visility = 0;
        } else {
            $visility = 7;
        }

	// Insert les nouvelles valeurs dans la table sousCat.
	$sql_insert = "INSERT INTO SousCat (ID,MAJ,
        $subCat
        $SubCatSing
        Visibilite)
	               VALUES ('$last_id',NOW(),
	               $cat0
	               $SingCat0
	               $visility)";

	$res_insert = mysql_load_balanced_ALL_query($sql_insert);
	echo $sql_insert."<br>";
	// Ajoute un lien entre la cat choisie et la nouvelle sous cat dans la table lienCatSousCat.
	$sql_lien = "INSERT INTO LienCatSousCat (RefCat,RefSousCat,LinkID,MAJ,Ordre) VALUES ('$cat','$last_id','',NOW(),'$ordre')";
	$res_lien = mysql_load_balanced_ALL_query($sql_lien);
	echo $sql_lien."<br>";
	?>
	<SCRIPT language="Javascript">
	window.opener.document.location.reload();
	window.close();
	</SCRIPT>
	<?php
}
?>
<BR><BR>
<?php if(!$enregistrer){?>
    <TABLE>
    <TR>
        <TD>
        <INPUT type="hidden" name="cat" value="<?=$cat?>">
        <INPUT type="submit" name="enregistrer" value="ENREGISTRER">
        </TD>
    </TR>
    </TABLE>
<?php }?>
</FORM>
<CENTER>
</BODY>
</HTML>
