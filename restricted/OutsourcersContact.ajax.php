<?php
BackOffice::includeBFile('BView/Outsourcers/DisplayContactVerification.class.php');

if(isset($_POST['interfaceName']) && ($_POST['interfaceName']=='Verification' || $_POST['interfaceName']=='Qualification')){
	if($_POST['interfaceName']=='Verification'){
		$sql = "
				SELECT
						RefFiche,
						NomSociete
				FROM
						" . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
				WHERE
						Language = '".$_POST['language']."'
						AND StatuCom IN ('abonné', 'essai', 'essai nouveau', 'dégradé', 'dégradé définitif')
						AND StatutsDappel IN ( 'ConfirmContact', 'UpdateContact', 'NewContact', 'EchecVerif' )
						AND LockStatus != '0';";
	}
	if($_POST['interfaceName']=='Qualification'){
		$sql = "
				SELECT
						RefFiche,
						NomSociete
				FROM
						" . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
				WHERE
						Language = '".$_POST['language']."'
						/*AND StatuTech = 'A mettre en ligne'*/
						AND (StatutsDappel IN ( 'OkQualif', 'QualifDept', 'EchecQualif') OR StatutsDappel IS NULL)
						AND LockStatus != '0';";
	}
	$res = mysql_load_balanced_query($sql);
	if( $res && mysql_num_rows($res) > 0 ){
		echo(AbstractDisplayRecupContact::DisplayLockedLineList($res));
	}
}
?>
