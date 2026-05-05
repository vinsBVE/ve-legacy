<?php
/** 
 * @theme : Fiche Societe : modification des sous catégories
 * affiche la liste des catégories pour déplacement ou copie d'une ou plusieurs sous cat dans celle ci
 */

if(Url::ipExterne()) die("");

include("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_Requete.php");
include("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_DroitDI.php");

//Récupération des groupes
$resultat_groupe_cat = recup_groupe();
while($rows_groupe_cat = mysql_fetch_array($resultat_groupe_cat)){
    $tabGroupe[$rows_groupe_cat['ID']]['Nom'] = $rows_groupe_cat['GroupeFr'];
}

//Récupérations des catégories
$resultat_cat = recup_categories(false);
while($rows_cat = mysql_fetch_array($resultat_cat)){
    $tabGroupe[$rows_cat["IDGroupe"]]['Cat'][$rows_cat["ID"]] = $rows_cat["CatFr"];
}
/*
$resultat_cat = recup_categories(false);
$indice = 0;
while($rows_cat = mysql_fetch_array($resultat_cat)){
	$tab_catFr[$indice] = $rows_cat["CatFr"];
	$Ordre[$indice] = $rows_cat["Ordre"];
	$ID_cat[$indice] = $rows_cat["ID"];
	$indice++;
}
$nb_cat = count($tab_catFr);
*/
$message_accueil = "Choisissez la catégorie dans laquelle mettre les sous-catégories sélectionnées";
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?=$l?>" lang="<?=$l?>">
<head>
    <title><?=$message_accueil?></title>
    <link rel="stylesheet" type="text/css" href="/restricted/FicheSociete_Style.css"/>
    <script type="text/javascript">
        //<![CDATA[
        function m_over(o){
        	if (typeof(o.style) != 'undefined'){
        		o.style.color = '#FF9600';
        	}
        }
        
        function m_out(o){
        	if (typeof(o.style) != 'undefined'){
        		o.style.color = '#0000FF';
        	}
        }
        
        function lance_form(id_cat){
        	document.forms["deplace_cat"].elements["cat_sel"].value = id_cat;
        	document.forms["deplace_cat"].submit();
        }
        //]]>
    </script>
    <style type="text/css">
        .groupe{
            margin-left:22px;
            margin-bottom:10px;
            text-align:left;
            font-weight:bold;
        }
        
        .cat{    
            height:18px;
            margin-left:22px;
            cursor:pointer;
            text-align:left;
            color:#0000FF;
        }
    </style>
</head>
<body style="text-align:center;">
    <h3><?=$message_accueil?></h3>
    <br/><br/>
    <form id="deplace_cat" action="FicheSociete_DeplacerCat.php" method="post">
        <div style="width:460px;">
        <?foreach($tabGroupe as $groupe){
            if(count($groupe['Cat']) > 0){?>
                <div style="background-color:#EFEFEF;">
                    <br/>
        		    <div class="groupe"><?=$groupe['Nom']?></div>
        		    <?foreach($groupe['Cat'] as $idCat => $nomCat){
        		        if($nomCat){?>
            		        <div class="cat" onclick="lance_form('<?=$idCat?>');" onmouseover="m_over(this);" onmouseout="m_out(this);">
                	            <?=$nomCat?>
                	        </div>
        		        <?}
        		        else{?>
            		        <div class="cat">
                	            &nbsp;
                	        </div>
        		        <?}
        		    }?>
        		    <br/>
                </div>
                <br/>
            <?}
        }?>
        </div>
        <!--
        <table>
            <?for($i=0;$i<$nb_cat;$i++){?>
                <tr>
                <?if($tab_catFr[$i]){?>
    		        <td style="cursor:pointer;text-align:left;color:#0000FF;" onclick="lance_form('<?=$ID_cat[$i]?>');" onmouseover="m_over(this);" onmouseout="m_out(this);">
                        <img src="http://<?=make_url_site($l,'img')?>/images_<?=$SITE_ID?>/2ai/p-fleche.gif"/>
    		            &nbsp;<?=$tab_catFr[$i]?>
    		        </td>
                <?}
    	        else{?>
    		        <td>&nbsp;</td>
                <?}?>
                </tr>
            <?}?>
        </table>
        -->
        <?php
        $nb_souscat = count($souscat);
        for($i=0;$i<$nb_souscat;$i++){?>
        	<input type="hidden" name="souscat[]" value="<?=$souscat[$i]?>"/>
        	<input type="hidden" name="id_lien[]" value="<?=$id_lien[$i]?>"/>
        <?}?>
        <input type="hidden" name="cat_dep" value="<?=$cat?>"/>
        <input type="hidden" name="cat_sel" value=""/>
        <input type="hidden" name="action" value="<?=$action?>"/>
    </form>
</body>
</html>
