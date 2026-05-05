<?php
/**
 * @addtotheme broken_links gestion des liens cassés.
 * popup de modification du site web et des coordonnées d'une société lorsqu'une erreur est trouvée dans l'interface
 * des liens cassés
 * Affiche un formulaire de modif de ces deux champs
 * Enregistres les nouvelles données dans toutes les tables Société et ModifSocieteStand (si existe) et
 * recrée le cache de la société
 * @reftheme FicheSociete
 * @reftheme FicheSocieteComparaison
 *
 * @param integer $s id de la société a modifier
 * @param string $todo vide si on vient d'ouvrir la popup, "save" si on valide les modifications
 */

if($todo == "save"){
    //on s'assure qu'il y ait bien http:// ou https:// devant l'url des coordonnées
    $test = preg_match("/http:\/\//",$coordonnees);
    $test2 = preg_match("/https:\/\//",$coordonnees);
    if($test != 1 && $test2 !=1 && $coordonnees)
        $coordonnees = "http://".$coordonnees;

    //on s'assure qu'il n'y ait pas de http:// ou https:// devant le site web
    $site_web = preg_replace("/http:\/\//","",$site_web);
    $site_web = preg_replace("/https:\/\//","",$site_web);

    //on enregsitre les nouvelles données dans toutes la table societe (et on annule les hypotétiques modifications)
    $sql = "
        UPDATE Societe
        SET Web = '".addslashes(stripslashes($site_web))."',
            WebTag = '".addslashes(stripslashes($lien_visible))."',
            LienCAD = '".addslashes(stripslashes($CAD))."'
        WHERE ID = '".$s."'";
    $rep = mysql_load_balanced_query($sql);
    // on synchronise les champs Societe.Web et Annonceurs.SiteWeb
    $sql = "
        UPDATE " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
        SET SiteWeb = '".addslashes(stripslashes($site_web))."'
        WHERE RefFiche = '".$s."'";
    $rep = mysql_load_balanced_query($sql);

    $sql = "
        UPDATE ModifSocieteStand
        SET Web = NULL,
            WebTag = NULL,
            LienCAD = NULL
        WHERE ID = '".$s."'";
    $rep = mysql_load_balanced_query($sql);

    /*on recalcule le fichier de cache de la société dans toutes les langues*/
    exec("php -q -f CacheSociete.php ".$SITE_ID." ".$SITE_NAME." '' ".$s);

    ?>
    <script type="text/javascript">
    if(window.opener){
        window.close();
    }
    </script>
    <?php
}
else{

    include_once("/home/dirind/www/".$SITE_NAME."/private/modif_web_societe.inc.php");
    //recupere les infos dans la base .. dans la table "En ligne"...
    $sql = "SELECT Web,WebTag,LienCAD  FROM Societe WHERE ID = " . (int)$s;
    $res = mysql_load_balanced_cache_query($sql);

    list($web,$lien_visible,/*$coordonnees,*/$CAD) = mysql_fetch_array($res);

    //les affiche dans le formulaire
    ?>
    <html>
        <head>
            <title><?=$SITE_LABEL?></title>
            <link rel="stylesheet" href="/restricted/FicheSociete_Style.css" type="text/css">
            <script type="text/javascript" src="/restricted/FicheSociete.js"></script>
            <script type="text/javascript">
                function valide_form(){
                    document.getElementById("todo").value = "save";
                    document.getElementById("InfoSociete").submit();
                }
            </script>
        </head>
        <body>
            <form id="InfoSociete" action="" method="POST">
                <input type="hidden" name="todo" id="todo" value="">
                <input type="hidden" name="s" id="s" value="<?=$s?>">
                <table align="center">
                    <?=coordonnees_soc($web,$SITE_ID,$lien_visible,/*$coordonnees,*/$CAD);?>
                    <tr>
                        <td colspan="3" align="center">
                            <input id="enregistrer"
                                   name="enregistrer"
                                   type="button"
                                   onClick="valide_form()"
                                   value="ENREGISTRER">
                        </td>
                    </tr>
                </table>
            </form>
        </body>
    </html>
    <?php
}
?>
