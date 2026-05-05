<?php
error_reporting(E_ALL ^ E_NOTICE);
include_once(Application::getPathBeginning()."/restricted/Items/Announcer/ItemAnnouncer.class.php");
include_once(Application::getPathBeginning()."/restricted/Items/CommercialAction/ItemCommercialAction.class.php");

/*
 * Script ajax qui va mettre à jour les valeurs des champs de la table Annonceurs
 * @param $_GET["s"] l'ID de la societe
 * @param $_GET["key"] la clé indiquant quelle valeur doit être modifiée
 * @param $_GET["val"] la valeur
 */
BackOffice::includeBFile('BView/Outsourcers/DisplayContactQualification.class.php');
include_once(Application::getPathBeginning()."/restricted/Items/Announcer/ItemAnnouncerOutsourcersCollection.class.php");
include_once(Application::getPathBeginning()."/restricted/lib/LDAPAuthentication.class.php");
include_once(Application::getPathBeginning()."/private/Annonceurs.class.php");
//=====================================================================================================================================
//											FUNCTIONS NEEDED TO DO AJAX TASKS
//=====================================================================================================================================

	/**
	 * update line status to be locked or unlocked
	 */
	function updateLockedStatus($companyID,$lockStatus){
		$sql = "UPDATE
						" . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
				SET
						LockStatus = '".$lockStatus."'
				WHERE
						RefFiche = '".$companyID."' ";
		$res = mysql_load_balanced_query($sql);
		if($res){
			header("updateStatusOK: 1");
		}
		else{
			echo "Error MySql: ".mysql_error();
		}
	}

	/**
	 * manages adding data into table "Action Co"
	 * @param $identifcom string AssoTech or AssoComFr of Annonceur
	 * @param $socid string ID of Annonceur (company ID)
	 * @param $titre string title of Action Co
	 * @param $comments string Action Co's commentary
	 * @param $validation
	 */
	function insertActionCoWithoutDoubles($identifcom,$socid,$titre,$comments,$validation) {
    	$sqlcheck = "
    					SELECT
       							DateActionCo
               			FROM
       							" . Application::getContextBean()->getPrefixDatabaseData() . ".`Action co`
               			WHERE
        						( RefFiche = '".$socid."' )
        						AND ( Titre = '".addslashes($titre)."' )
        						AND ( Comentaires = '".addslashes($comments)."' )
        						AND ( DateActionCo = '".date("Y-m-d")." 00:00:00' )
        						AND ( IdentifCom = '".$identifcom."' );";
    	$rescheck = mysql_load_balanced_query($sqlcheck);
    	if( $rescheck === false ) {
        	return("Erreur mysql: ".mysql_error());
    	}
    	elseif( mysql_num_rows($rescheck) == 0 ) {
        	$sqlInsert = "
        					INSERT INTO
        						" . Application::getContextBean()->getPrefixDatabaseData() . ".`Action co` (
            															RefFiche,
            															Titre,
            															Comentaires,
            															DateActionCo,
            															IdentifCom,
            															Validation,
            															priority,
            															DoMail
            														)
                			VALUES 	(
            								'".$socid."',
            								'".addslashes($titre)."',
            								'".addslashes($comments)."',
            								'".date("Y-m-d")." 00:00:00',
            								'".$identifcom."',
            								'".$validation."',
            								'0',
            								'T'
        							)";

        	$res = mysql_load_balanced_query($sqlInsert);
        	if( $res === false ) {
            	return("Erreur mysql: ".mysql_error());
        	}
        	else{
        		return(mysql_affected_rows());
        	}
    	}
	}

	/**
	 * manages saving data of Action Co
	 * some details are determined based on status
	 * @param $companyID string ID of Annonceur
	 * @param $status string Contact's status
	 * @param $assoTech string AssoTech associated with company
	 * @param $assoComFr string AssoComFr associated with company
	 */
	function saveActionCo($companyID, $status, $assoTech, $assoComFr, $newContactsInfo, $statuTech){
        $identifcom = $assoComFr;
        $time = time();
		switch($status){
			case 'OkQualif'			:
			                            if($statuTech === 'A mettre en ligne'){
                                            $title = "A METTRE EN LIGNE - CONTACT OK";
                                            $comment = "Mettre fiche en ligne / Coordonnées directes du contact principal récupérée par téléopérateur";
                                            $ligneCoValidation = '0';
                                        }
                                        else {
                                            $title = "Contact direct récupéré par téléopérateur";
                                            $comment = "Contact principal a été récupéré avec ses coordonnées directes";
                                            $ligneCoValidation = '-1';
                                            $identifcom = $assoTech;
			                            }
										break;
			case 'QualifDept' 		:
			                            if($statuTech === 'A mettre en ligne'){
                                            $title = "A METTRE EN LIGNE - CONTACT EXPLOITABLE";
                                            $comment = "Mettre fiche en ligne / Coordonnées du département récupérée par téléopérateur";
                                            $ligneCoValidation = '0';
                                        }
                                        else {
                                            $title = "Contact département récupéré par téléopérateur";
                                            $comment = "Contact principal récupéré avec les coordonnées de son département";
                                            $ligneCoValidation = '-1';
                                            $identifcom = $assoTech;
                                        }
										break;
			case 'EchecQualif'		:
			                            if($statuTech === 'A mettre en ligne'){
                                            $title = "RECUPERER CONTACT AVANT MISE EN LIGNE";
                                            $comment = "Echec récupcontact téléopérateur / Faire dernière tentative / Sinon vérifier email général avant mise en ligne";
                                        }
                                        else {
                                            $title = "RECUPERER CONTACT";
                                            $comment = "Echec récupcontact téléopérateur / Faire dernière tentative";
                                        }
                                        $ligneCoValidation = '0';
            							$time = strtotime('-5 months');
										break;
			case 'UpdateContact'	:
										$title = "Contact toujours actif / Détails mis à jour";
										$comment = "Coordonnées ou fonctions mises à jour par téléopérateur / Anciennes coordonnées ou fonctions: (" . $newContactsInfo . ")";;
                                        $ligneCoValidation = '-1';
										break;
			case 'NewContact'		:
										$title = "APPEL NOUVEAU CONTACT";
										$comment = "Changement contact constaté par téléopérateur / Appeler pour vous présenter / Détails nouvel interlocuteur (mettre à jour fiche si besoin): (" . $newContactsInfo . ")";
                                        $ligneCoValidation = '0';
										break;
			case 'EchecVerif'		:
										$title = "CONTACT A VERIFIER";
										$comment = "Pas de réponse de l'entreprise après plusieurs tentatives de contact. A surveiller";
                                        $ligneCoValidation = '0';
            							$time = strtotime('-5 months');
										break;

			case 'ConfirmContact'	:
                                        $title = "Contact toujours actif";
                                        $comment = "Contact vérifié par téléopérateur / Pas de changement constaté";
                                        $ligneCoValidation = '-1';
			default					:
										break;
		}

        insertActionCoWithoutDoubles($identifcom, $companyID, $title, $comment, $ligneCoValidation);
        updateConfirmationTime($companyID, $time);
	}

	/**
	 * manages updating table "Annonceurs" with new added details
	 * @param $companyID string ID of Annonceur
	 * @param $status string Contact's status
	 * @param $remarque string comment
	 * @param $dataAnnonceur array Annonceur's Contact details
	 */
	function updateDataAnnonceurs($companyID,$status,$remark,$dataAnnonceur,$saveOutsourcer = false){
		if(isset($companyID) && isset($status) && isset($remark) && isset($dataAnnonceur)) {
			$dataAnnonceur['Remark'] = str_replace("<br>","",$dataAnnonceur['Remark']);
			if($status == 'Rappel'){
				$dataAnnonceur['RappelActivatedDate'] = date("Y-m-d H:i:s");
			}
			if($saveOutsourcer){
				$dataAnnonceur['Outsourcer'] = $_SESSION['LDAPUser'];
			}
			$objAnnonceurs = new ItemAnnouncer();
			$objAnnonceurs->retrieveAnnouncer($companyID);
			foreach($dataAnnonceur as $field => $value){
				if(mb_strlen($value, PROJECT_CHARSET) == 0){
					$dataAnnonceur[$field] = null;
				}
			}
			//$objAnnonceurs->updateFields($dataAnnonceur,false);
		}
	}

	/**
	 * manages updating data of confirmation time in table "Annonceurs"
	 * @param $companyID string ID of Annonceur
	 */
	function updateConfirmationTime($companyID, $time = NULL){
	    if($time === NULL)
	        $time = time();
		$sql = "UPDATE
						" . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
				SET
						ConfirResCom = '".date("Y-m-d H:i:s", $time)."'
				WHERE
						RefFiche = '".$companyID."'; ";
		$res = mysql_load_balanced_query($sql);
		if($res === false){
			return "Error MySql : ".mysql_error();
		}
		else{
			return(mysql_affected_rows());
		}
	}

	/**
	 * reset field "RecallCounter" in table "Annonceurs" to zero
	 * @return boolean
	 */
	function resetRecallCounter($companyID){
		$sql = "UPDATE
						" . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
				SET
						RecallCounter = '0'
				WHERE
						RefFiche = '".$companyID."'; ";
		$res = mysql_load_balanced_query($sql);
		if( $res === false ) {
            return("Erreur mysql: ".mysql_error());
        }
        else{
        	return(mysql_affected_rows());
        }
    }

	/**
	 * log action into table LogOutsourcerStat, will be used to count outsourcer's statistic
	 * @param string $companyID ID of Annonceur
	 * @param string $status Contact's status
	 * @param string $outsourcer
	 */
	function logOutsoucerAction($companyID,$status,$outsourcer){
		$sqlInsert = "
						INSERT INTO
									" . Application::getContextBean()->getPrefixDatabaseData() . ".LogOutsourcerStat
						SET
									IDOutsourcer = '".$outsourcer."',
									IDSoc = '".$companyID."',
									ContactStatus = '".$status."',
									StatusChangedDate = CURDATE(),
									StatusValidated='1';";
		$resInsert = mysql_load_balanced_query($sqlInsert);
		if($resInsert === false){
			return "Error MySql : ".mysql_error();
		}
		else{
			return(mysql_affected_rows());
		}
	}

if(isset($s) && isset($statut) && isset($remarque) && isset($Annonceur)) {
	$A = ItemAnnouncer::retrieveAnnouncer($s);
	$commercialAction = new ItemCommercialAction();
	foreach($Annonceur as $field => $value) {
		if(mb_strlen($value, PROJECT_CHARSET) == 0){
			$Annonceur[$field] = null;
		}
	}
	switch($statut){
		case 'CAS_PARTICULIER':
		case 'OK_QUALIFICATION':
			$A->setConfirmationDate();
			$commercialAction->add($A->getAnnouncerID(),"Francoisf", 'Ok Qualification', $remarque, '-1');
		break;
		case 'BARRAGE_SECRETAIRE':
		case 'HORS_CIBLE':
		case 'DIALOGUE_IMPOSSIBLE':
		case 'REBUT':
		case 'REFUS_QUALIF2':
		if($statut == 'REBUT') {
			$titre = 'Rebut (liquidation judiciaire/cessation d activité)';
		}
		else {
			$titre = ucwords(mb_strtolower(str_replace('_', ' ', $statut)), PROJECT_CHARSET);
		}
			if (!mb_strlen($Annonceur['Nom4'], PROJECT_CHARSET)) {
				$Annonceur['Nom4'] = 'XXXXXXX';
			}
			if (!mb_strlen($Annonceur['Prenom4'], PROJECT_CHARSET)) {
				$Annonceur['Prenom4'] = 'XXXXXXX';
			}
			if (!mb_strlen($Annonceur['Email'], PROJECT_CHARSET)) {
				$Annonceur['Email'] = 'XXXXXX@XXXXXXX';
			}
			$A->setMainContactLastName($Annonceur['Nom4']);
			$A->setMainContactFirstName($Annonceur['Prenom4']);
			$A->setMainContactEmail($Annonceur['Email']);
			$A->setConfirmationDate('2999-12-31 00:00:00');
			$commercialAction->add($A->getAnnouncerID(),"Francoisf", $titre, $remarque, '0');
		break;
		case 'RAPPEL':
		case 'REPONDEUR':
		case 'EN_ATTENTE':
		case 'REFUS_QUALIF1':
		if (mb_strlen($remarque, PROJECT_CHARSET)) {
			$titre = ucwords(mb_strtolower(str_replace('_', ' ', $statut), PROJECT_CHARSET));
				$commercialAction->add($A->getAnnouncerID(),"Francoisf", $titre, $remarque, '-1');
		}
		break;
		case 'VERIF_CONTACT':
		if (mb_strlen($remarque, PROJECT_CHARSET)) {
			$validation = '0';
		}
		else{
			$remarque = 'Contact vérifié par DataCall - Pas de changement';
			$validation = '-1';
		}
			$A->setConfirmationDate();
			$commercialAction->add($A->getAnnouncerID(),$Annonceur['AssoComFr'],'VerifContact', $remarque,$validation);
		break;
		default:
			die('incorrect statut: '.$statut);
	}
	$A->save();

	if($statut == "RAPPEL" || $statut == "REFUS_QUALIF1") {
		$sqlUpdate = "
			UPDATE " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
				SET ContactRetrievalNote = '".addslashes($remarque)."'
			WHERE RefFiche = '".$s."'
		";
		$resUpdate = mysql_load_balanced_query($sqlUpdate);
	}
}
//=====================================================================================================================================
//														AJAX PERFORMANCE
//=====================================================================================================================================
$objLDAPAuthentication = new LDAPAuthentication();
$objLDAPAuthentication->setRequestedURLSession();
if(!$objLDAPAuthentication->hasRightOnInterface()){
	header("HTTP/1.1 403 Forbidden");
	die();
}
else{
	switch($action){
		case 'changeCivility':
								echo LibString::getCivilityOptions($language);
								break;
		case 'checkStatus' 	:
								$objAnnonceurs=ItemAnnouncer::retrieveAnnouncer($companyID);
								if( $objAnnonceurs->getLockStatus() != '0' ){
									header("Locked: 1");
								}
								else{
									$objAnnonceurs->setLockStatus($_SESSION['LDAPUser']);
									if($objAnnonceurs->save()){
										header("updateStatusOK: 1");
									}
								}
								break;
		case 'updateStatus' :
								$objAnnonceurs = new ItemAnnouncer(array('RefFiche'=>$companyID));
								$objAnnonceurs->setLockStatus($lockStatus);
								if($objAnnonceurs->save()){
									header("updateStatusOK: 1");
								}
								break;
		case 'saveLine' 	:
		case 'validateLine' 	:
								if(isset($companyID) && isset($status) && isset($remark) && isset($dataAnnonceur)) {

									$objAnnonceurs = new ItemAnnouncer(array('RefFiche'=>$companyID));

									$dataAnnonceur['RefFiche']=$companyID;
									$dataAnnonceur['Remark'] = str_replace("<br>","",$dataAnnonceur['Remark']);
									if($status == 'Rappel'){
										$dataAnnonceur['RappelActivatedDate'] = date("Y-m-d H:i:s");
									}
									foreach ($dataAnnonceur as $field => $value) {
										if (mb_strlen($value, PROJECT_CHARSET) == 0) {
											unset($dataAnnonceur[$field]);
										}
									}

									if(in_array($status,array("ConfirmContact","UpdateContact","NewContact"))){
										$dataAnnonceur['RecallCounter'] = 0;
									}

									$dataAnnonceur['Outsourcer'] = $_SESSION['LDAPUser'];

									if($status == 'Rappel'){
										$dataAnnonceur['RappelActivatedDate'] = date("Y-m-d H:i:s");
									}
									//Issue 2908
									if($status == "NewContact"){
										$newContacts['MrMme4'] = $dataAnnonceur['MrMme4'];
										$newContacts['Prenom4'] = "Prenom : ".$dataAnnonceur['Prenom4'];
										$newContacts['Nom4'] = "Nom : ".$dataAnnonceur['Nom4'];
										$newContacts['Fontion4'] = $dataAnnonceur['Fontion4'];
										$newContacts['Telephone4'] = $dataAnnonceur['Telephone4'];
										$newContacts['Email'] = $dataAnnonceur['Email'];
										foreach(array('MrMme4', 'Prenom4','Nom4','Fontion4','Telephone4','Email') as $variable){
											unset($dataAnnonceur[$variable]);
										}
										$contactAbstract = implode(", ",$newContacts);
										// $dataAnnonceur['NewContactDetail'] = null ;
									}
									else if($status == "UpdateContact"){
								        $currentAnnonceur=ItemAnnouncer::retrieveAnnouncer($companyID);
									    // On importe les données courante, avant de sauvegarder les nouvelles.
										$currentContact['MrMme4'] = $currentAnnonceur->getMainContactGender();
										$currentContact['Prenom4'] = "Prenom : ".$currentAnnonceur->getMainContactFirstName();
										$currentContact['Nom4'] = "Nom : ".$currentAnnonceur->getMainContactLastName();
										$currentContact['Fontion4'] = $currentAnnonceur->getMainContactPosition();
										$currentContact['Telephone4'] = $currentAnnonceur->getMainContactPhone();
										$currentContact['Email'] = $currentAnnonceur->getMainContactEmail();

									    $contactAbstract = implode(", ",$currentContact);
									}
									else $contactAbstract = '';

									$dataAnnonceur['StatutsDappel'] = null;
									$objAnnonceurs->setMultiFields($dataAnnonceur);
									$objAnnonceurs->save();
									logOutsoucerAction($companyID,$status,$objAnnonceurs->getOutsourcer());
									saveActionCo($companyID, $status, $dataAnnonceur['AssoTech'], $dataAnnonceur['AssoComFr'], $contactAbstract, $dataAnnonceur['StatuTech']);
								}
								break;
		case 'unlock'		:
								$objAnnonceurs = new ItemAnnouncer(array('RefFiche'=>$companyID));
								$objAnnonceurs->setLockStatus('0');
								if($objAnnonceurs->save()){
									echo '1';
								}
								break;
		case 'unlockAllLines' :
								$objAnnoncerOutsourcersCollection = new ItemAnnouncerOutsourcersCollection();
								$objAnnoncerOutsourcersCollection->unlockAllLines($_SESSION['LDAPUser']);
								break;

		default	:
		                        break;
	}
}
?>
