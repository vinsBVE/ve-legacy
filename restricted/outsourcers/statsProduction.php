<?php

/*
 * This interface displays outsourcer's productivity statistics on all sites.
 * Fichiers associés:
 *
 *
 */
//error_reporting(E_ALL ^ E_NOTICE);

include_once("/home/dirind/www/".$SITE_NAME."/restricted/outsourcers/statsProduction.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/SignatureVECollection.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/patch/Note.class.php");

//La frontière gère l'affichage et/ou les entrées
$frctrl = new statsProduction();

$listeOutsrc = new SignatureVECollection();
$listeOutsrc->loadOutsourcers();


$myTitle = "Statistiques de productivité des outsourceurs";

//---- Gestion des filtres

//Par défaut on prend le mois et l'année courante
if(isset($_GET["selectmonth"])) {
	$myselectmonth = $_GET["selectmonth"];
} else {
	$myselectmonth = (int)date("m");
}
if(isset($_GET["selectyear"])) {
    $myselectyear = $_GET["selectyear"];
} else {
    $myselectyear = (int)date("Y");
}

$outsourceur_select_onchange="document.location.href='https://".make_url_site()."/restricted/outsourcers/statsProduction.php?selectoutsrc='+this.options[this.selectedIndex].value";
$outsourceur_select_onchange.="+'&selectmonth=".$myselectmonth;
$outsourceur_select_onchange.="&selectyear=".$myselectyear."';";

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="<?=$l?>" xml:lang="<?=$l?>">
<head>
    <title><?php echo($myTitle);?></title>
    <meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>"/>
    <link href="statsProduction.css" rel="stylesheet" type="text/css"/>
</head>
<body>
<?php
	echo $NoteDebug->Wiki('stats_productivite_outsourceurs', 2);
?>
    <br/>
    <div style="text-align:center;padding:0px;margin:0px;"><span style="font-size:16pt;font-weight:bold;"><?php echo($myTitle);?></span></div>
    <br/>
    <div style="text-align:center"><form method="get" action="">

        Outsourceur: <select name="selectoutsrc" onchange="<?=$outsourceur_select_onchange?>">
            <option value="----" <?php if($_GET["selectoutsrc"]=="----") { ?>selected="selected"<?php }?> >-- tous --</option>
        <?php
            foreach($listeOutsrc as $outsrc) {
            	echo('<option value="'.$outsrc->getID().'" ');
                if($_GET["selectoutsrc"]==$outsrc->getID()) { echo('selected="selected" '); }
            	echo('>'.$outsrc->getID().'</option>');
            }
        ?>
        </select>
        Depuis: <select name="selectmonth">
        <?php
            $arrayDesMois = array("rien","Janvier", "Février", "Mars", "Avril", "Mai", "Juin", "Juillet", "Aout", "Septembre", "Octobre", "Novembre", "Décembre");
            for($i=1;$i<=12;$i++) {
            	 echo('<option value="'.$i.'" ');
            	 if($i==$myselectmonth) { echo('selected="selected"'); }
            	 echo(' >'.$arrayDesMois[$i].'</option>');
            }
        ?>
                </select>
                <select name="selectyear">
        <?php
            for($annee=2007;$annee<=(int)date("Y");$annee++) {
            	echo('<option value="'.$annee.'" ');
                 if($annee==$myselectyear) { echo('selected="selected"'); }
            	echo(' >'.$annee.'</option>');
            }
        ?>
                </select>
                <input type="submit" value="GO" />
    </form></div>
    <br/>

<table class="tabListe" cellspacing="1" align="center" >
    <?php
        echo($frctrl->getHtml_TableHead());
        if(isset($_GET["selectoutsrc"]) && $_GET["selectoutsrc"]!="----") {
            $frctrl->displayTable($listeOutsrc,$myselectmonth,$myselectyear,$_GET["selectoutsrc"]);
        } else {
            $frctrl->displayTable($listeOutsrc,$myselectmonth,$myselectyear);
        }

    ?>
</table>



</body>
