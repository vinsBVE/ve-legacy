<?php require_once Application::getPathBeginning() . "/private/SynchroBDD.class.php"; ?>

<html>
	<head>
		<title> Synchro des tables communes </title>
		<link rel="stylesheet" href="/scripts/global.css.php">
		<script language="javascript">
			function valide_form(){
				document.forms["dump_table"].elements["lance_dump"].value= "1";
				document.forms["dump_table"].submit();
			}
		</script>
	</head>
	<body bgcolor="<?=$SITE_BGCOLOR?>">
		<form id="dump_table" method="POST">
			<input type="hidden" value="" id="lance_dump" name="lance_dump">
			<table style="border-color:#FFFFFF;border-collapse:collapse;color:white" border="1">
				<tr style="background-color:<?=$SITE_FGCOLOR?>">
					<td colspan="3" align="center">Table a synchroniser</td>
				</tr>
				<tr>
					<td style="background-color:<?=$SITE_FGCOLOR?>">Table</td>
					<td colspan="2" align="center">
						<select id="table_src" name="table_src">
							<option value="Country">Country (common->site)</option>
							<option value="SignatureVE">SignatureVE (common->site)</option>
							<option value="MessageMail">MessageMail (common->site)</option>
							<option value="MessageMailParametres">MessageMailParametres (common->site)</option>
							<option value="EuropeanUnion">EuropeanUnion (common->site)</option>
							<option value="OutsourcerHistory">OutsourcerHistory (common->site)</option>
						</select>
					</td>
				</tr>
				<tr style="background-color:<?=$SITE_FGCOLOR?>">
					<td colspan="3" align="center"><input type="button" onclick="valide_form()" value="Valider"></td>
				</tr>
			</table>
		</form>
	</body>
</html>
<?php
require '../scripts/db_hosts.ae.inc.php';
$db_hosts_ae = $db_hosts[0];
require '../scripts/db_hosts.ne.inc.php';
$db_hosts_ne = $db_hosts[0];
require '../scripts/db_hosts.di.inc.php';
$db_hosts_di = $db_hosts[0];
require '../scripts/db_hosts.me.inc.php';
$db_hosts_me = $db_hosts[0];
require '../scripts/db_hosts.ag.inc.php';
$db_hosts_ag = $db_hosts[0];
require '../scripts/db_hosts.ar.inc.php';
$db_hosts_ar = $db_hosts[0];
require '../scripts/db_hosts.common.inc.php';
$db_hosts_common = $db_hosts[0];

$table_corresDI = array(
	'Country' => array(
		'serv' => $db_hosts_common,
		'base' => 'common'
	),
	'SignatureVE' => array(
		'serv' => $db_hosts_common,
		'base' => 'common'
	),
	'MessageMail' => array(
		'serv' => $db_hosts_common,
		'base' => 'common'
	),
	'MessageMailParametres' => array(
		'serv' => $db_hosts_common,
		'base' => 'common'
	),
	'EuropeanUnion' => array(
		'serv' => $db_hosts_common,
		'base' => 'common'
	),
	'OutsourcerHistory' => array(
		'serv' => $db_hosts_common,
		'base' => 'common'
	)
);
$table_corresAE = array(
	'Country' => array(
        'di'    => $db_hosts_di,
		'ae'    => $db_hosts_ae,
		'ne'    => $db_hosts_ne,
		'me'    => $db_hosts_me,
		'ag'    => $db_hosts_ag,
		'ar'    => $db_hosts_ar
	),
	'SignatureVE' => array(
        'di'    => $db_hosts_di,
		'ae'    => $db_hosts_ae,
		'ne'    => $db_hosts_ne,
		'me'    => $db_hosts_me,
		'ag'    => $db_hosts_ag,
		'ar'    => $db_hosts_ar

	),
	'MessageMail' => array(
        'DirectIndustryDonnees' => $db_hosts_di,
		'ArchiExpoDonnees'      => $db_hosts_ae,
		'NauticExpoDonnees'     => $db_hosts_ne,
		'MedicalExpoDonnees'    => $db_hosts_me,
		'AgriExpoDonnees'    => $db_hosts_ag,
		'AeroExpoDonnees'    => $db_hosts_ar
	),
	'MessageMailParametres' => array(
        'DirectIndustryDonnees' => $db_hosts_di,
		'ArchiExpoDonnees'      => $db_hosts_ae,
		'NauticExpoDonnees'     => $db_hosts_ne,
		'MedicalExpoDonnees'    => $db_hosts_me,
		'AgriExpoDonnees'    => $db_hosts_ag,
		'AeroExpoDonnees'    => $db_hosts_ar
	),
	'EuropeanUnion' => array(
        'di'    => $db_hosts_di,
		'ae'    => $db_hosts_ae,
		'ne'    => $db_hosts_ne,
		'me'    => $db_hosts_me
	),
	'OutsourcerHistory' => array(
        'DirectIndustryDonnees' => $db_hosts_di,
		'ArchiExpoDonnees'      => $db_hosts_ae,
		'NauticExpoDonnees'     => $db_hosts_ne,
		'MedicalExpoDonnees'    => $db_hosts_me,
		'AgriExpoDonnees'    => $db_hosts_ag,
		'AeroExpoDonnees'    => $db_hosts_ar
	)
);

if (TRUE === (bool)$lance_dump) {
    $passBatch = SynchroBDD::getUserPassword(CONTEXT);

	foreach ($table_corresAE[$table_src] as $dest_bdd => $dest_serveur ) {

        $commande = 'mysql -h' . $table_corresDI[$table_src]["serv"] . ' -ubatch_php -p' . $passBatch . ' -e "SET FOREIGN_KEY_CHECKS = 0; delete from ' . $dest_bdd .'.' . $table_src .'; insert into ' . $dest_bdd .'.' . $table_src .' select * from ' . $table_corresDI[$table_src]["base"] . '.' . $table_src .'; SET FOREIGN_KEY_CHECKS = 1;"';

		echo '<font color="white">'
        . '<u>dump :</u> copie de la table ' . $table_src . ' de ' . $table_corresDI[$table_src]['serv'] . ' (' . $table_corresDI[$table_src][base] . ') vers ' . $dest_serveur . ' (' . $dest_bdd . ')'
        . '</font><br>';

		exec($commande,$output);

        if ($output) {
            echo 'ok';
        }
	}
}
?>