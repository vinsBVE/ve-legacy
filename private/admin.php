<?php
/**
 * Fichier destiné a afficher la frame principale de la page d'acceuil de l'admin.
 * Cette page transmet toutes les infos au script /private/adminRedirectFrame.php
 * ( StatutCom ou idSoc qui se charge de faire header location pour ce cadre )
 * ou bien la navigation se fait par un simple lien quand c'est possible.
 */
include ("/home/dirind/www/" . $__GLOB__->SITE_NAME() . "/restricted/restricted_auth.fun.php");

/**
 * Retourne le code html du select des StatutCom.
 * Réinitialise l'input idSoc sur evenement onChange().
 */
function getSelectStatutCom() {
    $select_neg = '';
    $select_pos = '';
    $select = '';
    $sql = "SELECT DISTINCT StatutCom FROM Societe ORDER BY ABS(StatutCom)";
    $res = mysql_load_balanced_query($sql);
    while ($row = mysql_fetch_object($res)) {
        $lib = Permissions::getLabel($row->StatutCom);
        $style = (($row->StatutCom < 0) ? 'color:red;' : 'color:green;');
        $opt = '	<option style="' . $style . '" value="' . $row->StatutCom . '" >' . $lib . '</option>' . "\n";
        if ($row->StatutCom < 0)
            $select_neg .= $opt;
        else
            $select_pos .= $opt;
    }
    $select = "\n" . '<select id="statutCom" name="statutCom" onchange="$(\'idSoc\').value=\'\';">' . "\n";
    $select .= $select_pos;
    $select .= $select_neg;
    $select .= "\n" . '</select>' . "\n";
    return $select;
}

$selectStatutCom = getSelectStatutCom();
// On construit le debut de l'url en fonction du SITE_ID, de a langue et du contexte developpement.
$debUrl = "https://" . make_url_site($l, $CONTEXT == 'DEV' ? '' : 'admin');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
    <head>
        <title>Admin <?= $__GLOB__->SITE_LABEL() ?></title>
        <link href="/private/admin.css.php" rel="stylesheet" type="text/css" />
        <script src="/lib/scriptaculous/lib/prototype.js" type="text/javascript"></script>
        <script type="text/javascript">
            //<![CDATA[
            function getPage(rowAction, profil) {
                boxStatut = $('statutCom');
                var statut = boxStatut.options[boxStatut.selectedIndex].value;
                var idSoc = $('idSoc').value;
                var script = '/private/adminRedirectFrame.php';
                var param = '?rowAction=' + rowAction + '&statut=' + statut + '&idSoc=' + idSoc + '&profil=' + profil;
                document.location.href = '<?php echo $debUrl; ?>' + script + param;
            }
            //]]>
        </script>
    </head>
    <body style="background-color:<?php echo $__GLOB__->SITE_BGCOLOR(); ?>;margin-left:0;margin-top:0">
        <div id="conteneur">
            <div id="page" style="margin: 80px;margin-top: 5px">
                <form enctype="multipart/form-data" action="" name="mainform" id="mainform" method="post">
                    <fieldset id="interface_annonceurs">
                        <legend align="right">Interface Exposants</legend>
                        <div id="annonceurs_1" class="left">
                            <table class="admintable">
                                <tr>
                                    <td colspan="4" class="titre">
                                        <label for="statutCom"
                                               title="Liste des statutCom présent dans la table `Societe`.">
                                            Soci&eacute;t&eacute; : </label><?php echo $selectStatutCom; ?>
                                        <label for="idSoc" title="Ou id d'une société." >
                                            &nbsp;OU Ref. </label><input type="text" value="" id="idSoc" name="idSoc" />
                                    </td>
                                </tr>
                                <tr>
                                    <td class="titre"> - Stand Public</td>
                                    <td><a style="cursor: pointer;" onclick="getPage(8, '')" >Produits</a></td>
                                    <td><a style="cursor: pointer;" onclick="getPage(11, '')" >PDF</a></td>
                                    <td>&nbsp;</td>
                                </tr>
                                <tr>
                                    <td class="titre">Produits</td>
                                    <td><a style="cursor: pointer;" onclick="getPage(1, 'client');">Client</a></td>
                                    <td><a style="cursor: pointer;" onclick="getPage(1, 'comm');">Commercial</a></td>
                                    <td><a style="cursor: pointer;" onclick="getPage(1, 'on')">Droit on</a></td>
                                </tr>
                                <tr>
                                    <td class="titre">Catalogues PDF</td><td><a style="cursor: pointer;" onclick="getPage(2, 'client');">Client</a></td><td><a style="cursor: pointer;" onclick="getPage(2, 'comm');">Commercial</a></td><td>&nbsp;</td>
                                </tr>
                                <tr>
                                    <td class="titre">Gestion des salons</td><td><a style="cursor: pointer;" onclick="getPage(4, 'client');">Client</a></td><td><a style="cursor: pointer;" onclick="getPage(4, 'comm');">Commercial</a> </td><td>&nbsp;</td>
                                </tr>
                                <tr>
                                    <td class="titre">Revendeurs</td><td><a style="cursor: pointer;" onclick="getPage(5, 'client');">Client</a></td><td><a style="cursor: pointer;" onclick="getPage(5, 'comm');">Commercial</a></td><td>&nbsp;</td>
                                </tr>
                                <tr>
                                    <td class="titre">Statistiques</td><td><a style="cursor: pointer;" onclick="getPage(7, 'client');">Client</a></td><td><a style="cursor: pointer;" onclick="getPage(7, 'comm');">Commercial</a></td><td></td>
                                </tr>
                                <tr>
                                    <td class="titre">Page de synthèse</td><td><a style="cursor: pointer;" onclick="getPage(8, 'client');">Client</a></td><td><a style="cursor: pointer;" onclick="getPage(8, 'comm');">Commercial</a></td><td></td>
                                </tr>
                                <tr>
                                    <td class="titre">Page Société</td><td><a style="cursor: pointer;" onclick="getPage(9, 'client');">Client</a></td><td><a style="cursor: pointer;" onclick="getPage(9, 'comm');">Commercial</a></td><td></td>
                                </tr>
                                <tr <?php
                                if ($__GLOB__->SITE_LABEL() != 'DirectIndustry' && $__GLOB__->SITE_LABEL() != 'ArchiExpo') {
                                    echo ('style = "display:none"');
                                };
                                ?>>
                                    <td class="titre">Projets</td><td><a style="cursor: pointer;" onclick="getPage(10, 'client');">Client</a></td><td><a style="cursor: pointer;" onclick="getPage(10, 'comm');">Commercial</a></td><td></td>
                                </tr>
                                <tr>
                                    <td class="titre">News & Trends</td><td><a style="cursor: pointer;" onclick="getPage(11, 'client');">Client</a></td><td><a style="cursor: pointer;" onclick="getPage(11, 'comm');">Commercial</a></td><td></td>
                                </tr>
                                <tr>
                                    <td class="titre">Bannières</td><td><a style="cursor: pointer;" onclick="getPage(12, 'client');">Client</a></td><td><a style="cursor: pointer;" onclick="getPage(12, 'comm');">Commercial</a></td><td></td>
                                </tr>
                                <tr>
                                    <td class="titre">Facturation</td><td><a style="cursor: pointer;" onclick="getPage(13, 'client');">Client</a></td><td><a style="cursor: pointer;" onclick="getPage(13, 'comm');">Commercial</a></td><td></td>
                                </tr>
                                <tr>
                                    <td class="titre">LogActions</td><td><a style="cursor: pointer;" onclick="getPage(20, 'client');">Client</a></td><td><a style="cursor: pointer;" onclick="getPage(20, 'interne');">Interne</a></td><td><a style="cursor: pointer;" onclick="getPage(20, 'client-interne-stats');">Tous</a></td>
                                </tr>



                            </table>
                        </div>
                        <div id="annonceurs_2">
                            <table class="admintable">
                                <tr><td class="titre">Interfaces Techniques</td></tr>
                                <tr>
                                    <td>
                                        <a href="<?= 'https://secure.' . make_fin_url('En') ?>/subcat-admin/views/listCat.xhtml">
                                            Liste Cat&eacute;gories
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </fieldset>
                    <fieldset id="raccourcis">
                        <legend align="right">Raccourcis</legend>
                        <div id="raccourcis1" class="left">
                            <ul>
                                <li><a href="<?php echo 'https://secure.' . make_fin_url('En'); ?>/dashboard-admin/">Dashboard Admin</a></li>
                                <li><a href="/private/select_pdf.php">Admin PDF</a></li>
                                <li><a href="/private/select_video.php">Admin Video</a></li>
                                <li><a href="<?php echo 'https://secure.' . make_fin_url('En'); ?>/i18n-backoffice/views/traduction.xhtml">Dico Trad</a></li>
                            </ul>
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
    </body>
</html>
