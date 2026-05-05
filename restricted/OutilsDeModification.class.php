<?php
global $__GLOB__;

include_once('/home/dirind/www/www/scripts/encodeDecode4Js.fun.php');
require_once('/home/dirind/www/www/lib/LogManager/LogManager.class.php');
require_once('/home/dirind/www/www/private/GestionLog.class.php');
include_once('/home/dirind/www/www/restricted/lib/PHPExec.class.php');
require_once('/home/dirind/www/www/restricted/lib/LibProduct.class.php');
require_once('/home/dirind/www/www/private/DiPoPImageNe.class.php');

class OutilsDeModification
{

	/**
	 *	Ajoute un nouvel enregistrement dans la table produit.
	 *	Détermine l'ordre et met VisibleEnLigne à 0.
	 *	@var	$idprod : ID du produit (déterminé lors de l'entrée dans la table ModifProduitStand)
	 *	@var	$s : ID de la société
	 */
	public function nouveauProduit($idprod, $s)
    {
		//vérifie que le produit n'existe pas déja dans la table produit
		$sql0 ="SELECT 	ID
				FROM 	Produit
				WHERE 	ID = '$idprod'";
		$res0 = mysql_load_balanced_query($sql0);
		if ($res0 && mysql_num_rows($res0)>0){
			return false;
		}
		else{
		//le produit n'existe pas
			//on récupère le nom de la societe
			$sql1 ="SELECT 	Nom
					FROM 	Societe
					WHERE 	ID = '$s'";
			$res1 = mysql_load_balanced_query($sql1);
			$nomSoc = mysql_fetch_assoc($res1);
			$nomSoc = addslashes(stripslashes($nomSoc['Nom']));
			//on détermine l'ordre
			$ordre = $this->getNbProd($s) * 10 + 10;
			//et on insert
			$sql = "INSERT INTO Produit(
								`ID`,
								`RefSociete`,
								`Ordre`,
								`VisibleEnLigne`,
								`DateCrea`
					)VALUES(
								'$idprod',
								'$s',
								'$ordre',
								'0',
								NOW()
					)";
			$res = mysql_load_balanced_query($sql);
			return TRUE;
		}
	}

	/**
	 *	Mise à jour de la table ModifProduitStand
	 *	@var	$s : ID de la société
	 *	@var	$p : ID du produit (déterminé lors de l'entrée dans la table ModifProduitStand)
	 *	@var	$champs : tableau de champs contenant les modifications
	 *	@var	$profil : profil modificateur
	 */
	public function majModifProduitStand($s, $p, $champs, $profil, $force = FALSE, $log = FALSE)
    {
        global $w, $w2ai, $droit;
        // Si le profil est positionné a comp a l'appel de la fonction (on vient de l'interface de comparaison),
        // alors il ne faut pas mettre a jour la derniere date de modification
        $fromComparaison = FALSE;
        $profil = BackOffice::getPermission();
        if (strtolower($profil) == 'comp' ) {
        	$fromComparaison= true; $profil= 'ON';
        }

        if(strcmp($profil, $profilCalled) !== 0) { $Message .= "\tChangement de profil => $profil\n"; }

		if ($s && $s!='' && $p && $p!='' && $champs && count($champs)!=0 && $profil) {
			//LogActionProfil
			$profil_modif=($profil=='CLIENT'?'CLIENT':'INTERNE');

			/*
             determination du premier profil modificateur
             si aucun profil sur un autre prod et soc: on utilise le profil passé en parametre,
             sinon on utilise le premier profil
             */
			$pp = $this->getPremierProfil($s);
			if ($pp!=false && $pp!='Automatique') {
				$profil= $pp;
			}
			// Profil = Automatique  dans le cas du nouveau produit ajouté automatiquement

			// Y-a-t-il déjà un enregistrement de ce produit dans la table ModifProduitStand ?
			$sql = "SELECT
                        ID,
                        Profil,
                        firstModifUser,
                        scenarioId
                    FROM
                        ModifProduitStand
                    WHERE
                        ID = '".$p."'
                    ORDER BY Date Desc;";
			$res = mysql_load_balanced_query($sql);
            $result = mysql_fetch_assoc($res);
			$nb = mysql_num_rows($res);

			if(isset($champs['Marque'])){
				//LogAction On recupere la vielle valeur avant l'insert dans la base de modif
				$oldMarque = $this->getChampsProduitActualise($p, 'Marque');
			}

			// si non : on insert un enregistrement et on initialise "définitivement" Profil
			if (0 === $nb) {/*
                CAT20080520
                Supprimé: demandé dans http://trac.popfactory.fr/directindustry.com/ticket/2291
                j'ai enlevé mais ça peut provoquer des dommages colatéraux (j'ai pas vu lesquels, mais si je l'ai mis c'est pour quelque chose)
                cas particulier: pour la PREMIERE modification du type VisibleEnLigne=1 ou -1 : on ne met pas à jour profil
*/
				// cas général
				$sql2 = "	INSERT IGNORE INTO ModifProduitStand
							SET ID = '".$p."',
								Profil = '".$profil."',
								firstModifUser = '".$_COOKIE['VE_USER']."';"; // le cookie est toujours frais

				$res2 = mysql_load_balanced_query($sql2);
			//si oui, on pense au cas d'un nouveau produit
			} else {
				$premierProfilProduit = $result['Profil']; //(écrasé jusqu'au premier car rangé par date DESC)
			}


			//pour chaque champs passé en parametre on construit la requete de modif de la table ModifProduitStand
			//1 préparation de la requete:
			$tabSql = array();
            $champsANettoyer = array(
                'scenarioId',
                'VisibleEnLigne',
                'Marque',
                'Longueur'
            );

			foreach ($champs as $c => $v) {
				$champsIdentique = false;
				//nettoyage de $champs (si la valeur du champs est identique dans la table produit : on l'enlève du tableau $champs
				if (in_array($c, $champsANettoyer)) {
					$sqlNet = "SELECT $c FROM Produit WHERE ID = '".$p."'";
					$resNet = mysql_load_balanced_query($sqlNet);

					if ($resNet) {
						$ligNet = mysql_fetch_assoc($resNet);
						if (stripslashes($ligNet[$c])==stripslashes($v)){
							$champsIdentique = true;
						}

						if ($c == 'Marque') {
							//LogAction Type de modification
							$v_strip = trim(stripslashes($v));
							$old_strip = trim(stripslashes($oldMarque));

							//On reverfie les modifs dans la table de modif cette fois
							$logChampsIdentique = ($v_strip==$old_strip);
							if(!$logChampsIdentique){
								if(empty($v_strip)){
									$type_modif = 'SUPPRESSION';
								}elseif(empty($old_strip)){
									$type_modif = 'AJOUT';
								}else{
									$type_modif = 'MODIFICATION';
								}
							}
						}
					}
				}

				// cas particulier: RefKW
				// 2 KWVide : remplace le vide par un espace, sinon l'initialisation est muette dans ficheSociete
				$trimIt = TRUE;
				if ((mb_strpos($c, 'Marque', 0, PROJECT_CHARSET) !== FALSE) && '' === trim($v)) {
					$trimIt = FALSE;
					$v = ' ';
				}

				// cas général:
				if ((!$champsIdentique || $force) && NULL !== $v) {
					$champsNettoye = preg_replace("/ /"," ",addslashes(stripslashes($v)));
					if ($trimIt) $champsNettoye = trim($champsNettoye);
					$tabSql[] = "mps.`$c` = '".$champsNettoye."'"; // testof faire comme dans majSoc
				} else {
					$tabSql[] = "mps.`$c` = NULL";
				}
			}

			// LogAction Marque
			if (!$logChampsIdentique && $c === 'Marque'){
				logAction($s, $profil_modif, 'SPEC_PROD', $p, $type_modif, ucfirst(mb_strtolower($type_modif, PROJECT_CHARSET)) . ' de la spécification du produit ' . $p . ': <code>' . $v_strip . '</code>');
			}

			if( !$fromComparaison ){
				$majDate= "
							mps.`DateDerniereModif` = NOW(),";

			}
			else {
				$majDate= '';
			}

            $bClassProduct = new BClassProduct($p);
            $scenarioId = $bClassProduct->getScenarioId();

            if (FALSE !== $result
                && NULL === $result['scenarioId']) {
                $scenarioId = 'NULL';
            }

            $sql = "UPDATE  ModifProduitStand mps
                    SET		".implode(', ', $tabSql).",
							mps.`RefSociete` = '".$s."',".
							$majDate.
							"mps.`Profil` = '".$profil."',"
                .           "mps.`scenarioId` = " . $scenarioId . "
					WHERE	ID = '".$p."';";
			$res = mysql_load_balanced_cache_query($sql);
			$this->nettoyer_ModifProduitStand($p);
			return 1;
		}
		return 0;
	}

	/**
	 *	Mise à jour de la table ModifSocieteStand
	 *	@var	$s : ID de la société
	 *	@var	$champs : tableau de champs contenant les modifications
	 *	@var	$profil : profil modificateur
	 */
	public function majModifSocieteStand($s, $champs, $profil="ON"){

        // Si le profil est positionné a comp a l'appel de la fonction (on vient de l'interface de comparaison),
        // alors il ne faut pas mettre a jour la derniere date de modification
        $fromComparaison= false;
        $profil = BackOffice::getPermission();
        if (strtolower($profil) == 'comp') {
        	$fromComparaison= true;
        	$profil= 'ON';
        }

		if ($s && $s!='' && $champs && count($champs)!=0 && $profil){
			//Y-a-t-il déjà un enregistrement pour la societe $s ?
			$sql = "SELECT ID FROM ModifSocieteStand WHERE ID = '".$s."';";
			$res = mysql_load_balanced_cache_query($sql);
			$nb = mysql_num_rows($res);

			//si non : on insert un enregistrement
			if ($nb==0) {
				$sql = "INSERT INTO ModifSocieteStand SET ID = '".$s."', firstModifUser = '".$_COOKIE['VE_USER']."';";
				$res = mysql_load_balanced_cache_query($sql);
			}

			//pour chaque champs de $champs : met à jours la table ModifSocieteStand
			//0 determination du profil
			/*(si aucun profil sur prod et soc: on utilise le profil passé en parametre,
			sinon on utilise le premier profil)*/
			$pp = $this->getPremierProfil($s);
			//$profil = ($pp!=false) ? ($pp) : ($profil);
			$profil = ($pp!=false && $pp!='Automatique') ? ($pp) : ($profil);

			//1 préparation de la requete:
			$tabSql = array();
			foreach ($champs as $c=>$v) {

				$champsIdentique = false;
				//nettoyage de $champs (si la valeur du champs est identique dans la table produit : on l'enlève du tableau $champs
				if ($c!='ID' && $c!='ModifLogo' && $c!='Date' && $c!='Profil'){
					$sqlNet = "SELECT $c FROM Societe WHERE ID = '".$s."'";
					$resNet = mysql_load_balanced_query($sqlNet);
					if ($resNet) {
						$ligNet = mysql_fetch_assoc($resNet);
						if (stripslashes($ligNet[$c])==stripslashes($v)) $champsIdentique = true;
					}
				}
				//KW Vide : remplace le vide par un espace, sinon l'initialisation est muette dans ficheSociete
				if ( $v=='' ) $v = ' ';
				//teste si le champs est dentique dans la table produit: si c'est le cas: on insère NULL dans ModifSocieteStand
				if ($champsIdentique){
					$tabSql[] = " `$c` = NULL";
				}else{
					$tabSql[] = " `$c` = '".addslashes(stripslashes(unescape($v)))."'";
				}
			}

			if( !$fromComparaison ){
				$majDate= "`DateDerniereModif` = NOW(),";

			}
			else {
				$majDate= '';
			}

			$sql = "UPDATE 	ModifSocieteStand
					SET		".implode(',',$tabSql).",
					$majDate
					`Profil` = '".$profil."'
					WHERE	ID = '".$s."';";

			$res = mysql_load_balanced_cache_query($sql);
			$out = (($res) ? ('1') : ('0'));

			$this->nettoyer_ModifSocieteStand($s);
		}else{
			$out = '0';
		}

		return $out;

	}

	/**
	 *	Mise à jour de la table Societe
	 *	@var	$s : ID de la société
	 *	@var	$champs : nom du champs à mettre à jour
	 *	@var	$valeur : valeur du champs
	 */
	public function majSociete($s, $champs, $valeur){
		if ($s && $s!=''){
			$sql = "UPDATE 	Societe
					SET		`$champs` = '".trim(addslashes(stripslashes($valeur)))."'
					WHERE	ID = '".$s."';";
			$res = mysql_load_balanced_cache_query($sql);
			return TRUE;
		}
		return FALSE;
	}

	/*
	 *	Nettoyage de la table ModifSocieteStand : Si tous les champs significatifs sont à NULL on supprime
	 *	@var	$p : ID du produit
	 */
	public function nettoyer_ModifProduitStand($p)
    {
		$sql = "
			SELECT *
			FROM ModifProduitStand
			WHERE ID = '".$p."'
			  ";

		$res = mysql_load_balanced_query($sql);
		if ($res) {
			$lig = mysql_fetch_assoc($res);
			$auMoinsUnNonNull = false;
			foreach($lig as $c=>$v){
				if (	$c!='ID'
					&& 	$c!='Date'
					&& 	$c!='DateDerniereModif'
					&& 	$c!='RefSociete'
					&& 	$c!='Profil'
					&& 	$c!='firstModifUser'
					){
					if (FALSE === empty($v)) {
						$auMoinsUnNonNull = true;
						break;
					}
				}
			}
			if(!$auMoinsUnNonNull){
				$sqlDel = "DELETE FROM ModifProduitStand WHERE ID = '".$p."'";
				mysql_load_balanced_query($sqlDel);
			}
		}
	}

    /**
     * Utiliser pour recalculer l'ordre des produits par exemple qd des produits
     * sont supprimé ou qd la suppression à été refusée.
     */
    public function recalculOrdre($s)
    {
        // On récupère un tableau d'ID produits ordonnés pour combler, si besoin, les trous
		$sql = "SELECT
                    p.ID,
                    p.Ordre,
                    mps.scenarioId
                FROM Produit p
				LEFT JOIN ModifProduitStand mps
                    ON p.ID = mps.ID
                WHERE
                    (	mps.deleted IS NULL
                    OR 	mps.scenarioId IS NULL)
                    AND p.RefSociete = " . $s . "
                ORDER BY Ordre ASC
        ";

		$res = mysql_load_balanced_query($sql);
		$ordreProduit = 10;
		while($res && $lig = mysql_fetch_assoc($res)){
			$reqUp = "	UPDATE Produit
						SET Ordre = '$ordreProduit'
						WHERE ID = '".$lig['ID']."'";
			mysql_load_balanced_query($reqUp);
            $ordreProduit += 10;
        }

    }

	/*
	 *	Nettoyage de la table ModifSocieteStand: Si tous les champs significatifs sont à NULL on supprime
     *	@var	$s : ID de la société
	 */
	public function nettoyer_ModifSocieteStand($s)
    {
		$sql = "
			SELECT *
			FROM ModifSocieteStand
			WHERE ID = '".$s."'";

		$res = mysql_load_balanced_query($sql);
		if ($res) {
			$lig = mysql_fetch_assoc($res);
			$auMoinsUnNonNull = false;
			foreach($lig as $c=>$v){
				if ($c!='ID' && $c!='Date' && $c!='DateDerniereModif' && $c!='Profil' && $c!='firstModifUser'){
					if ($v!='') {
						$auMoinsUnNonNull = true;
						continue;
					}
				}
			}
			if(!$auMoinsUnNonNull){
				$sqlDel = "DELETE FROM ModifSocieteStand WHERE ID = '".$s."'";
				mysql_load_balanced_query($sqlDel);
			}
		}
	}

    /**
     * Supprime les vidéos du produit.
     *
     * @param integer $p            Id du produit.
     * @param integer $companyId    Id de la société.
     * @param boolean $isNewProduct Définit si c'est un nouveau produit.
     *
     * @return void
     */
    public function supprimeVideosProduit($p, $companyId = NULL, $isNewProduct = FALSE){
        $sql_videos = "SELECT id FROM videoProduit WHERE idProduit = '" . $p . "' AND typeVideo='produit'";
        $res = mysql_load_balanced_query($sql_videos);
        if ($res && mysql_num_rows($res) > 0) {
            require_once Application::getPathBeginning() .'/restricted/traitementVideo.class.php';

            while ($row = mysql_fetch_assoc($res)) {
                //Suppression de la video du produit '.$id.'
                $traitementVideo = new traitementVideo($row['id']);
                $traitementVideo->supprimer($companyId, $isNewProduct);
            }
        }
    }

	public function nettoyer_Images_Societe($s)
    {
		//même opération pour société:
		//si ModifLogo n'est pas à 1 dans ModifSocieteStand: on supprime la version Modification de la soc
		$sql = "SELECT ModifLogo
				FROM ModifSocieteStand
				WHERE ID = '$s'";
		$rep = mysql_load_balanced_query($sql);
		if ($rep) {
			$lig = mysql_fetch_assoc($rep);
		}
		else{
			$lig = array('ModifLogo'=>'0');
		}
		if ($lig['ModifLogo']!='1'){
			$this->supprimeLogoVersionModif($s);
		}
	}

	public function supprimeLogoVersionModif($s)
    {
        if (mb_strpos($s, "*", 0, PROJECT_CHARSET) === FALSE){
        	$phpExecPath = "/home/dirind/www/".$GLOBALS['SITE_NAME']."/images_".$GLOBALS['SITE_ID']."/";
			//Save into PHPExec, then run command.  Send mail for errors.
			if(PHPExec::isValidAbsolutePath($phpExecPath) && PHPExec::isValidID($s)){
				$chemin = "/home/dirind/www/".$GLOBALS['SITE_NAME']."/images_".$GLOBALS['SITE_ID']."/logo-vo/";
				$imgObj = new DiPopImageNe($chemin);
				$imgObj->remove_images('societe', $s."Modification");
			} else {
				PHPExec::notifyValidationError();
			}
			$req = "
				DELETE FROM `ImageInfos`
				WHERE filename LIKE 'L".$s."Modification.%'
				  AND type LIKE 'logo%'
			";
			mysql_load_balanced_query($req);
		}
	}

	/**
	 * Retourne le  nombre de produit maximum de la société passée en parametre
	 * @var	$s : ID de la société
	 * @return int
	 */
	public function getNbMaxProd($s){
		$sql = "SELECT NbProdMaxClient as NB FROM Societe WHERE ID = '".$s."'";
		$req = mysql_load_balanced_cache_query($sql);
		list( $nb ) = mysql_fetch_array($req);
		return $nb;
	}

	/**
	 * Retourne le  nombre de produit de la société passée en parametre en tenant compte des nouveaux produits
	 * @var	$s : ID de la société
	 * @param $excludeOfflineProducts Only counts products that have VisibleEnLigne field set to 1 or -1
	 * @return int
	 */
	public function getNbProd($s, $excludeOfflineProducts = FALSE)
    {
		$req = "
				SELECT
					Produit.ID
				FROM
					Produit
				LEFT JOIN ModifProduitStand mps
                    ON Produit.ID = mps.ID
				WHERE
					Produit.RefSociete = '".$s."'
					AND (mps.deleted IS NULL OR mps.scenarioId IS NULL )
					";
		if($excludeOfflineProducts) {
			$req.=" AND Produit.VisibleEnLigne != '0' ";
		}
		$req.="
			UNION
				SELECT
					m.ID
				FROM
					ModifProduitStand m
				WHERE
					m.RefSociete = '".$s."'
					AND m.deleted IS NULL
				";
		$rep = mysql_load_balanced_cache_query($req);
		$nb_prod = mysql_num_rows($rep);
		return $nb_prod;
	}

	////////////////////////////////////////////////////////////////////////////////////////////////////////
	//////////////////////////////////////////// AUTRE //////////////////////////////////////////////////
	////////////////////////////////////////////////////////////////////////////////////////////////////////
	/**
	 * Retourne le profil qui a effectué la premiere modification sur un produit ou sur la société elle-même
	 * @var	$s : ID de la société
	 * @return string
	 */
	public function getPremierProfil($s){
		//Premier profil sur table societe
		$pps = '';	//premier profil societe
		$sql = "SELECT Profil, Date
				FROM ModifSocieteStand
				WHERE ID = '".$s."';";
		$res = mysql_load_balanced_query($sql);
		if ($res){
			$lig = mysql_fetch_assoc($res);
			$pps = $lig['Profil'];	//premier profil societe
			$pds = $lig['Date'];	//premiere date societe
		}
		//Premier profil sur table produit
		$ppp = '';	//premier profil produit
		$sql = "SELECT Profil, Date
				FROM ModifProduitStand
				WHERE RefSociete = '".$s."'
				ORDER BY Date DESC;";
		$res = mysql_load_balanced_query($sql);
		if ($res){
			$lig = mysql_fetch_assoc($res);
			$ppp = $lig['Profil'];	//premier profil produit
			$pdp = $lig['Date'];	//premiere date produit
		}

		//premier entre les deux
		//note : à priori pas de date null (NOW() en valeur par defaut)
		if ($pds){
			if ($pdp){
				//si les deux dates sont définies
				$pp	= ($pds<$pdp) ? ($pps) : ($ppp);
			}else{
				$pp = $pps;
			}
		}else{
			if ($pdp){
				$pp = $ppp;
			}else{
				$pp = FALSE;
			}
		}
		return $pp;
    }

    /**
     * Retourne la date de modif correspondant au premier profil
     * qui a effectué la premiere modification sur un produit ou sur la société elle-même
	 * @var	$s : ID de la société
	 * @return string
	 */
	public function getDatePremierProfil($s)
    {
		//Premier profil sur table societe
		$pps = '';	//premier profil societe
		$sql = "SELECT Profil, Date
				FROM ModifSocieteStand
				WHERE ID = '".$s."';";
		$res = mysql_load_balanced_query($sql);
		if ($res){
			$lig = mysql_fetch_assoc($res);
			$pps = $lig['Profil'];	//premier profil societe
			$pds = $lig['Date'];	//premiere date societe
		}
		//Premier profil sur table produit
		$ppp = '';	//premier profil produit
		$sql = "SELECT Profil, Date
				FROM ModifProduitStand
				WHERE RefSociete = '".$s."'
				ORDER BY Date DESC;";
		$res = mysql_load_balanced_query($sql);
		if ($res){
			$lig = mysql_fetch_assoc($res);
			$ppp = $lig['Profil'];	//premier profil produit
			$pdp = $lig['Date'];	//premiere date produit
		}

		//premier entre les deux
		//note : à priori pas de date null (NOW() en valeur par defaut)
		if ($pds){
			if ($pdp){
				//si les deux dates sont définies
				$pDate	= ($pds<$pdp) ? ($pds) : ($pdp);
			}else{
				$pDate = $pds;
			}
		}else{
			if ($pdp){
				$pDate = $pdp;
			}else{
				$pDate = false;
			}
		}
		return $pDate;
	}

	/**
	 * Retourne la valeur du champs passé en parametre
	 * @var	$id : ID du produit
	 * @var	$champs : nom du champs
	 * @return mixed
	 */
	public function getChampsProduitActualise($id, $champs)
    {
		//selection du champs du produit
		$sql = "SELECT $champs FROM Produit WHERE ID = '$id'";
		$res = mysql_load_balanced_query($sql);
		if ($res){
			$lig = mysql_fetch_assoc($res);
			//est-ce-que ce champs est contenu dans la table ModifProduitStand?
			$sql2 = "	SELECT *
						FROM ModifProduitStand
						WHERE ID = '$id'
						  AND scenarioId IS NULL
				";
			$res2 = mysql_load_balanced_query($sql2);
			if ($res2){
				$lig2 = mysql_fetch_assoc($res2);
				if($lig2){
					$nomChamps = array_keys($lig2);
					//si oui: retourne la valeur modifiée
					if (in_array($champs,$nomChamps)){
						return $lig2[$champs];
					//si non: retourn le champs tel quel.
					}
					else{
						return $lig[$champs];
					}
				}
				//pas de modif : le champs tel quel
				else{
					return $lig[$champs];
				}
			}
			else{
				return $lig[$champs];
			}
		}
		else{
			return false;
		}
	}

	/**
	 * Retourne la valeur du champs passé en parametre
	 * @var	$id : ID du produit
	 * @var	$champs : nom du champs
	 * @return mixed
     */
	public function getChampsSocieteActualise($id, $champs)
    {
		//selection du champs du produit
		$sql = "SELECT $champs FROM Societe WHERE ID = '$id'";
		$res = mysql_load_balanced_query($sql);
		if ($res){
			$lig = mysql_fetch_assoc($res);
			//est-ce-que ce champs est contenu dans la table ModifSocieteStand?
			$sql2 = "SELECT * FROM ModifSocieteStand WHERE ID = '$id'";
			$res2 = mysql_load_balanced_query($sql2);
			if ($res2){
				$lig2 = mysql_fetch_assoc($res2);
				if($lig2){
					$nomChamps = array_keys($lig2);
					//si oui: retourne la valeur modifiée
					if (in_array($champs,$nomChamps)){
						return $lig2[$champs];
					//si non: retourn le champs tel quel.
					}
					else{
						return $lig[$champs];
					}
				}
				//pas de modif : le champs tel quel
				else{
					return $lig[$champs];
				}
			}
			else{
				return $lig[$champs];
			}
		}
		else{
			return FALSE;
		}
	}

	public function isModified($table, $id, $nomChamps){
		$sql = "SELECT `$nomChamps` FROM Modif".$table."Stand WHERE ID='$id'";
		$res = mysql_load_balanced_query($sql);
		$lig = mysql_fetch_assoc($res);
		if ($lig["$nomChamps"]=='1'){
			return TRUE;
		}

		return FALSE;
	}

}

/**
 * DIVERSE FONCTION UTILITAIRES/ POUR L'INSTANT ICI? MAIS FAUDRA RANGER
 */
function limite($s, $l)
{
	if (mb_strlen($s, PROJECT_CHARSET) - 3 >= $l) {
        return "<span title='" . $s . "' style='cursor:default;' >" . mb_substr($s, 0, $l-3, PROJECT_CHARSET) . "...</span>";
    }

	return $s;
}

?>