<?php
include '/home/dirind/www/' . $SITE_NAME . '/scripts/load_balancer.php';

// Initialisation de la liste des visiteur.
$visitorList = array();

if ('desabonner' === $todo) {
	reset($desabo_email);

    // #35111 Centralisation de la désabo.
    $q = 'SELECT
            r.id ,
            r.email ,
            g.ID AS universeId,
            g.GroupeFr AS universeTitle,
            ms.subscribed as subscribed
          FROM
            RegisteredVisitor r
          LEFT JOIN MailingSubscription ms ON ms.visitorId = r.id
          LEFT JOIN GroupeCat AS g ON g.ID = ms.universeId
          WHERE ( 0';

    while (list($key,$value) = each($desabo_email)) {
        if($value) {
            $q .= ' OR r.email LIKE "' .$value . '" ';
        }
    }

    $q .= ' ) ORDER BY r.email ASC' ;

    $r = mysql_load_balanced_query($q);

    while ($r && $d = mysql_fetch_assoc($r)) {
        if (TRUE === ParametersValidator::isStringAndNotEmpty($d['universeId'])
            || TRUE === ParametersValidator::isStringAndNotEmpty($d['subscribed'])) {
            if (NULL === $visitorList[$d['id']]) {
                $visitorList[$d['id']] = array('email' => $d['email']);
                $visitorList[$d['id']]['universeList'] = array();
            }
            if (TRUE === ParametersValidator::isStringAndNotEmpty($d['universeId'])) {
                $visitorList[$d['id']]['universeList'][$d['universeId']] = '- ' . $d['universeId'] . ' (' . $d['universeTitle'] . ')';
            }

            if ('1' === $d['subscribed']) {
                $visitorList[$d['id']]['universeList']['subscribed'] = '- Trends / Emags';
            }
        }
    }
}

if ('confirmer' === $todo && TRUE === isset($cb) && TRUE === is_array($cb)) {
	reset($cb);
	while (list($id, $email, $universeId, $universeTitle) = each($cb)) {
		mysql_load_balanced_query($queryDelete);

        $queryUpdate = '
            UPDATE
                MailingSubscription ms
            set
                ms.subscribed = 0
            WHERE
                ms.visitorId = ' . $id . ';';

		mysql_load_balanced_query($queryUpdate);
	}
}
?>

<html>
    <head>
        <title><?=$SITE_LABEL?> - Désabonnement mailing-list</title>
        <style>
            a {color : #0000ff; text-decoration: none;}
            a:hover {color: <?=$SITE_FGCOLOR?>;}
        </style>


        <script language="javascript">
        function confirmer(){
            document.desabo.todo.value = "confirmer";
            document.desabo.submit();
        }

        function fiche_visiteur(id){
            window.open('visiteur_detail.php?ID='+id, 'fiche_visiteur', 'left=5, top=10, toolbars=0, resizable=1, scrollbars=1, width=500, height=580');
        }

        </script>
    </head>

    <body  bgcolor="<?= $SITE_BGCOLOR ?>" marginwidth="0" marginheight="0" leftmargin="0" topmargin="0">
        <center>
            <br/><br/>

            <font size="3" face="Arial,helvetica,sans-serif" color="#FFFFFF">
                <b>Désabonnement mailing-list</b>
            </font>
            <br/><br/>

<?php if ($todo==="confirmer") { ?>
            <font size='3' face='Arial,helvetica,sans-serif' color='#FFFFFF'>Modifications effectuées<font>
            <br/>
            <a href='/private/desabonnement_visiteur.php'>
                <font size='3' face='Arial,helvetica,sans-serif' color='#FFFFFF'>Encore ?</font>
            </a>
        </center>
    </body>
</html>
<?php } else { ?>
            <form name="desabo" method="post">
            <input type="hidden" name="todo" value="" />
            <table cellspacing="1" bgcolor="<?=$SITE_FGCOLOR?>" cellpadding="3" border="0" bordercolor="<?= $SITE_FGCOLOR ?>">
                <tr>
                    <td align="center" bgcolor="#EDEDED" colspan="7"><font size="2" face="Arial,helvetica,sans-serif" color="#000000"><b>Liste des emails à désabonner</b></td>
                </tr>
                <tr>
                    <td align="center" bgcolor="#EAEAEA"><font size="2" face="Arial,helvetica,sans-serif" color="#000000">IDV</font></td>
                    <td align="center" bgcolor="#DDDDDD"><font size="2" face="Arial,helvetica,sans-serif" color="#000000">Email</font></td>
                    <td align="center" bgcolor="#EAEAEA"><font size="2" face="Arial,helvetica,sans-serif" color="#000000">ListeAbo</font></td>
                    <td align="center" bgcolor="#DDDDDD" width='10'><font size="2" face="Arial,helvetica,sans-serif" color="#000000">Ok?</font></td>
                </tr>

            <?php
                foreach ($visitorList as $visitorId => $visitorDatas) {
                    $strUniverseList = implode(',<br /> ', $visitorDatas['universeList']);
            ?>
                    <tr>
                        <td align="left" bgcolor="#FEFEFE"><font size="2" face="Arial,helvetica,sans-serif" color="#000000"><a href="javascript:fiche_visiteur('<?=$visitorId?>')"><?=$visitorId?></a></font></td>
                        <td align="left" bgcolor="#FEFEFE"><font size="2" face="Arial,helvetica,sans-serif" color="#000000"><?=$visitorDatas["email"]?></font></td>
                        <td align="left" bgcolor="#FEFEFE"><font size="2" face="Arial,helvetica,sans-serif" color="#000000"><?=$strUniverseList?></font></td>
                        <td align="left" bgcolor="#FEFEFE" width='10'><input type="checkbox" name="cb[<?=$visitorId?>]" value="<?=$strUniverseList?>" checked="checked" /></td>
                    </tr>
            <?php } ?>

                <tr>
                    <td align="center" colspan="7" bgcolor="#EDEDED"><input type="button" name="confirm_btn" value="Confirmer" onClick="javascript:confirmer();" /></td>
                </tr>
            </table>
            </form>

        </center>
    </body>
</html>
<?php } ?>
