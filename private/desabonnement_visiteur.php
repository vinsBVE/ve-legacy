<?php
include '/home/dirind/www/' . $SITE_NAME . '/scripts/load_balancer.php';
include '/home/dirind/www/' . $SITE_NAME . '/scripts/cookies.fun.php';
?>
<html>
    <head>
        <title><?= $SITE_LABEL ?> - Désabonnement mailing-list</title>
        <style>
            a{color : #0000ff;TEXT-DECORATION: none}
            a:hover{color:<?= $SITE_FGCOLOR ?>}
        </style>
        <script language="javascript">
            function desabonner(){
                document.desabo.todo.value = "desabonner";
                document.desabo.submit();
            }
        </script>
    </head>
    <body  bgcolor="<?= $SITE_BGCOLOR ?>" marginwidth="0" marginheight="0" leftmargin="0" topmargin="0">
        <br/><br/>
        <center>
            <font size="3" face="Arial,helvetica,sans-serif" color="#FFFFFF"><b>Désabonnement mailing-list</b></font><br><br>
            <font size="1" face="Arial,helvetica,sans-serif" color="#FFFFFF">Les emails ne sont pas sensibles a la casse.<br>Le caractère % est utilisé comme joker (ie: %@<?= make_fin_url() ?> ou tino@%)</font><br/>
            <form name="desabo" method="post" action="desabonnement_visiteur_confirm.php">
                <input type="hidden" name="todo" value="" />
                <table cellspacing="0" cellpadding="3" border="0" bgcolor="<?= $SITE_FGCOLOR ?>" >
                    <tr>
                        <td align="center" bgcolor="#EDEDED"><font size="2" face="Arial,helvetica,sans-serif" color="#000000"><b>Liste des emails à désabonner</b></td>
                    </tr>
                    <?php for($i=0;$i<10;$i++) { ?>
                        <tr>
                            <td align="center" bgcolor="#FEFEFE"><input type="text" name="desabo_email[]" value="" size="35" /></td>
                        </tr>
                    <?php } ?>
                    <tr>
                        <td align="center" bgcolor="#EDEDED"><input type="button" name="desabonner_btn" value="Désabonner" onClick="javascript:desabonner();"></td>
                    </tr>
                </table>
            </form>
        </center>
    </body>
</html>
