<?php
include("/home/dirind/www/" . $SITE_NAME . "/scripts/Translator.php");
$langue = $todo;
?>
<html>
    <head>
        <title><?= $SITE_LABEL ?> :: Pré-visualisation d'une fiche partenaire</title>
        <meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>">

    </head>

    <body>
        <div align="center"><center>
                <table border="1" width="435" cellpadding="2" cellspacing="1" style="border-collapse: collapse" bordercolor="#C0C0C0">
                    <tr>
                        <td width="416" style="border-left-color: #C0C0C0; border-left-width: 1" bgcolor="#F7F7F7" colspan="2" align="center">
                            <table border="0" cellpadding="5" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center" width="100%"><a href="/scripts/go_to_part.php?ID=<?= $idpart ?>&URL=<?= rawurlencode($_POST["part_lien_$langue"]) ?>&l=<?= $langue ?>" target="_blank" style="text-decoration: none"><b><font face="Arial,helvetica,sans-serif" size="2" color="#FF9933"><?= stripslashes($_POST["part_titre_$langue"]) ?></font></b></a></td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td colspan='2' width="100%" height="32" style="border-style: solid; border-width:0">

                            <table border="0" cellpadding="0" cellspacing="0" style="border-collapse: collapse" width="100%">
                                <tr><td width="100%">
                                        <table border="0" cellpadding="5" cellspacing="0" style="border-collapse: collapse" width="100%">
                                            <tr>
                                                <td width="100%"><font face="Arial,helvetica,sans-serif" size="1"><?= stripslashes($_POST["part_texte_$langue"]) ?></font></td>
                                            </tr>

                                            <?php
                                            if ($_POST["part_lib_lien_2_" . $langue] == "524" || $_POST["part_lib_lien_2_" . $langue] == "274") {
                                                $_POST["part_lib_lien_2_" . $langue] = Translate($_POST["part_lib_lien_2_" . $langue], $langue);
                                            }

                                            if ($_POST["part_lib_lien_2_" . $langue] && $_POST["part_lien_2_" . $langue]) {
                                                ?>
                                                <tr>
                                                    <td width="100%"><font face="Arial,helvetica,sans-serif" size="2" color="#0000FF"><a style="text-decoration:none" target="_blank" href="/scripts/go_to_part.php?ID=<?= $idpart ?>&URL=<?= rawurlencode($_POST["part_lien_2_" . $langue]) ?>&l=<?= $langue ?>"><i>&nbsp;--&gt;&nbsp;<?= stripslashes($_POST["part_lib_lien_2_$langue"]) ?></i></a></font></td>
                                                </tr>
                                                <?php
                                            }
                                            ?>

                                        </table>
                                    </td>

                                    <td align="center" style="border-style: solid; border-width: 0">
                                        <table border="0" cellpadding="5" cellspacing="0" style="border-collapse: collapse" width="120"><tr><td align="center" width="120"><a href="/scripts/go_to_part.php?ID=<?= $idpart ?>&URL=<?= rawurlencode($_POST["part_lien_" . $langue]) ?>&l=<?= $langue ?>" target="_blank"><img  style='border-color:#C0C0C0' border='0' src="/images_<?= $SITE_ID ?>/logo-p/W<?= $idpart ?>.gif" alt="<?= $_POST["part_nom"] ?>"></a></td></tr></table></td>
                                </tr>
                            </table>
                        </td></tr>
                </table>
                <br><br>
            </center></div>
    </body>
</html>
