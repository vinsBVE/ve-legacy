<?php
/**
 * Classe de gestion des données de base de données pour les salons
 */
class Salon {
	protected $ID = NULL;
	protected $refFiche='';
	protected $nom='';
	protected $online=0;
	protected $zoneGeo=0;
	protected $MAJ='';
	protected $dateDebut='';
	protected $dateFin='';
	protected $idCatSalon=0;
	protected $pays=0;
	protected $ville='';
	protected $idGroup='';
	protected $logoExists=0;
	protected $lienWeb_Trad= array();
	protected $description_Trad= array();
	protected $idSalon = '';
	protected $idOrigin = '';
	/**
	 * Les noms du pays en plusieurs langues (index = lg)
	 */
	protected $nomsPays = array();

    public function __construct() {
    }

    public function __get($key) {
    	if( isset( $this->$key ) ) return $this->$key;
    	elseif( preg_match( '/^(lienWeb|description)([A-Z][a-z])$/', $key, $match ) )
    		return $this->{$match[1].'_Trad'}[$match[2]];
    }

    public function __set($key, $value) {
    	if( isset( $this->$key ) ) $this->$key= $value;
    	elseif( preg_match( '/^(lienWeb|description)([A-Z][a-z])$/', $key, $match ) )
    		$this->{$match[1].'_Trad'}[$match[2]]= $value;
    }

    /**
     * Initialise la classe avec les données en BD
     * @param int $ID champ CatSalon.ID
     * @param mixed $onlyLangue false => recupere les infos pour toutes les langues / 'Fr' uniquement en francais / -1 aucune langue
     * @return boolean
     */

    public function init($ID, $onlyLangue = FALSE) {
     	$this->idOrigin = $ID;

    	$query = '	SELECT 	S.ID,S.refFiche,S.nom,S.online,S.zoneGeo,S.MAJ,S.dateDebut,S.dateFin,S.idCatSalon,S.pays,S.ville,S.idGroup,S.logoExists,
    						C.C_Fr,C.C_En,C.C_Es,C.C_It,C.C_De';

        if ($onlyLangue !== FALSE) $query .= ', st.* ';

		$query .= ' FROM Salon S
    				LEFT JOIN common.Country C ON C.ID=S.pays';
        if ($onlyLangue !== FALSE) $query .=  ' LEFT JOIN Salon_Trad st ON S.ID = st.idSalon';
    	$query .= ' WHERE S.ID=' . (int)$ID . ';';

    	$res = mysql_load_balanced_query($query);
    	if (mysql_num_rows($res) < 1) {
    		return FALSE;
    	}

        while ($row = mysql_fetch_assoc($res)) {
            if ($this->ID !== $row['ID']) {
                $this->hydrate($row);
                if ($onlyLangue === FALSE) {
                    return TRUE;
                }
            }

            $this->lienWeb_Trad[$row['langue']] = $row['lienWeb'];
            $this->description_Trad[$row['langue']] = $row['description'];
        }

		return TRUE;
    }

    /**
     * Hydrate les données d'un tableau dans l'objet courant.
     *
     * @param array Tableau de valeurs à hydrater.
     * @return void
     */
    public function hydrate(array $salon) {
        $this->ID = $salon['ID'];
        $this->refFiche = $salon['refFiche'];
        $this->nom = $salon['nom'];
        $this->online = $salon['online'];
        $this->zoneGeo = $salon['zoneGeo'];
        $this->MAJ = $salon['MAJ'];
        $this->dateDebut = $salon['dateDebut'];
        $this->dateFin = $salon['dateFin'];
        $this->idCatSalon = $salon['idCatSalon'];
        $this->pays = $salon['pays'];
        $this->ville = $salon['ville'];
        $this->idGroup = $salon['idGroup'];
        $this->logoExists = $salon['logoExists'];
        $this->nomsPays = array(
            'Fr' => $salon['C_Fr'],
            'En' => $salon['C_En'],
            'It' => $salon['C_It'],
            'De' => $salon['C_De'],
            'Es' => $salon['C_Es']
        );
    }

    public function copyParticipants($oID, $nID, $type) {
        //Grab information for copying of its participants if any
		$count = 0;
    	$query = "SELECT * FROM SalonParticipation WHERE confirmOK=1 AND idSalon =".$oID;
    	$res = mysql_load_balanced_query($query);
     	if (!$res) {
     		echo "type=" . $type . " " . $query;
    		die(mysql_error());
    	} else {
    		$count = mysql_num_rows($res);
    	}

        //copy of participants to the SalonParticipation table, if is a copy
        switch ($type) {
            case "copy":
                    if($count > 0){
                     while($row = mysql_fetch_assoc($res)){
                        $query = "INSERT INTO SalonParticipation SET
                                  idSalon = ".$nID.",
                                  refSociete = ".$row['refSociete'].",
                                  hall = '',
                                  stand = '',
                                  dateModif = '".date('Y-m-d,H:i:s')."',
                                  confirmOK ='0'";
                        $rs  =  mysql_load_balanced_query($query);
                        if(!$rs){
                            die(mysql_error());
                        }
                        }
                    }else{
                        return false;
                    }
            break;

            //Update participants to the SalonParticipation table, if is a transfer
            case "transfer":
                //We check whether there is another exhibition under the same ID group
                $query = 'SELECT * FROM Salon S
                          WHERE idGroup =
                          (SELECT idGroup FROM Salon WHERE ID ='.$nID.') AND
                          ID NOT IN ('.$oID.')
                          AND dateDebut > now()';
                $res =  mysql_load_balanced_query($query);
                if(!$res){
                    die(mysql_error() . $query);
                }

                $salonIdArray = array();
                //We will get the ID of those in the group which have dateDebut later than today
                while($row = mysql_fetch_assoc($res)){
                        array_push($salonIdArray,$row['ID']);
                    }
                $countNum = count($salonIdArray);
                //We will transfer the participants from the old to each of the exhibitors we extracted earlier
                for ($i = 0; $i < $countNum; $i++) {
                    $query = "SELECT refSociete, confirmOK FROM SalonParticipation WHERE idSalon = ".$oID."
                              AND refSociete
                              NOT IN
                              (SELECT refSociete FROM SalonParticipation WHERE idSalon = ".$salonIdArray[$i].")";
                    $res =  mysql_load_balanced_query($query);
                    if(!$res){
                        die(mysql_error().$query);
                    }
                    $companylist = array();
                    $confirmOK = array();

                    while($row = mysql_fetch_assoc($res)) {
                        array_push($companylist,$row['refSociete']);
                        array_push($confirmOK,$row['confirmOK']);
                    }

                    $countCompany = count($companylist);
                    //If the company that doesnt exist in that exibition we insert, else we do nothing..
                    if ($countCompany > 0) {
                        for ($n=0;$n<$countCompany;$n++) {
                            $queryIsrt = "INSERT INTO SalonParticipation SET
                                         idSalon = ".$salonIdArray[$i].",
                                         refSociete = ".$companylist[$n].",
                                         hall = '',
                                         stand = '',
                                         dateModif = '".date('Y-m-d,H:i:s')."',
                                         confirmOK = ";
                            //we will copy the confirmOK original value from Old ID to the new one, if is subset of new ID we will set confirmOK = 0
                            if($salonIdArray[$i]==$nID){
                                $queryIsrt.= $confirmOK[$n];
                            }else{
                                $queryIsrt.= '0';
                            }
                            $rs = mysql_load_balanced_query($queryIsrt);
                            if (!$rs) {
                                die(mysql_error().$queryIsrt);
                            }
                        }
                    }
                    unset($companylist);
                    unset($countCompany);
                    unset($confirmOK);
                }
                $query = "DELETE FROM SalonParticipation WHERE idSalon = ".$oID;
                $res =  mysql_load_balanced_query($query);
				if(!$res){
					die(mysql_error().$query);
				}
            break;
		}
	}

    public function save()
    {
		// Mise a jour de la table Salon
    	if (empty($this->ID)) {
    		// Creation d'une nouvelle entrée dans la table
			$tabSql[0] = "INSERT INTO Salon
							SET refFiche=" . (int)$this->refFiche . ",
								nom='" . mysql_real_escape_string(trim($this->nom)) . "',
								online=" . (int)$this->online . ",
								zoneGeo=" . (int)$this->zoneGeo . ",
								dateDebut='" . $this->dateDebut . "',
								dateFin='" . $this->dateFin . "',
								idCatSalon=" . (int)$this->idCatSalon . ",
								pays=" . (int)$this->pays . ",
								ville='" . mysql_real_escape_string(trim($this->ville)) . "',
								idGroup='" . (int)$this->idGroup . "',
								logoExists=" . (int)$this->logoExists;
			$tabSql[1] = "SELECT LAST_INSERT_ID() AS MONID";
			$res= mysql_onlast_balanced_query($tabSql);
			$tmp= mysql_fetch_array($res[1]);
			$this->ID= $tmp['MONID'];
    		if( empty( $this->ID ) )return false;
    		if(!empty($this->idOrigin)){
    			// To be sure that no copy is needed when doing a add salon, we check whether there is an idOrigin => OldID to be copied
    			//copy of participants to the SalonParticipation table
    			$this->copyParticipants($this->idOrigin,$this->ID,"copy");
    		}
			// Mise a jour du groupe, on le positionne a l ID du salon si il n'a pas été positionné
			if( $this->idGroup == 0 ){
				$this->idGroup= $this->ID;
				$this->save();
			}
    	}
    	else {
    		// Mise a jour de la table Salon
    		$query= "	UPDATE Salon
						SET refFiche=".(int)$this->refFiche.",
							nom='" . mysql_real_escape_string(trim($this->nom)) . "',
							online=".(int)$this->online.",
							zoneGeo=".(int)$this->zoneGeo.",
							dateDebut='".$this->dateDebut."',
							dateFin='".$this->dateFin."',
							idCatSalon=".(int)$this->idCatSalon.",
							pays=".(int)$this->pays.",
							ville='".mysql_real_escape_string(trim($this->ville))."',
							idGroup='".$this->idGroup."',
							logoExists=".(int)$this->logoExists."
						WHERE ID=".$this->ID;

    		$res= mysql_load_balanced_query( $query );
    	}

    	if (!is_array($this->lienWeb_Trad) && !is_array($this->description_Trad))
            return TRUE;

    	$tabLangue = array('En', 'Fr', 'Es', 'De', 'It');

    	// Mise a jour de la table Salon_Trad
    	foreach ($tabLangue as $langue ){
    		// Verification des url
    		if (mb_strlen($this->{'lienWeb' . $langue}, PROJECT_CHARSET) > 0) {
    			$tab = parse_url($this->{'lienWeb' . $langue});
				if (!$tab["scheme"]) {
					$this->{'lienWeb' . $langue} = "http://" . $this->{'lienWeb' . $langue};
				}
    		}

    		$query= 'INSERT INTO Salon_Trad (
							idSalon,
							langue,
							lienWeb,
							description
						)
						VALUES (
							' . (int)$this->ID . ',
							"' . $langue.'",
							"' . mysql_real_escape_string(stripslashes($this->{'lienWeb' . $langue})) . '",
							"' . mysql_real_escape_string(stripslashes($this->{'description' . $langue})) . '"
						)
						ON DUPLICATE KEY
							UPDATE 	lienWeb="'  .mysql_real_escape_string(stripslashes($this->{'lienWeb' . $langue})) . '",
									description="' . mysql_real_escape_string(stripslashes($this->{'description' . $langue})) . '"';

    		$res = mysql_load_balanced_query($query);
    	}

    	return true;

    }

    public function delete(){
    	if( empty( $this->ID ) ) return true;
		$tabSql[]= "DELETE FROM Salon_Trad WHERE idSalon=" . (int)$this->ID;
		$tabSql[]= "DELETE FROM Salon WHERE ID=" . (int)$this->ID;
		$res= mysql_onlast_balanced_query($tabSql);
		return true;
    }
    /**
     * Retourne le nom du pays dans lequel se déroule le salon
     * @param string $langue La langue dans laquelle on veut le nom
     * @return string Le nom du pays dans la bonne langue
     */
    public function getNomPays($langue){
    	return $this->nomsPays[$langue];
    }

	/**
	*
	*/
	public function getLienWeb($l) {
		// Determination du lienWeb a utiliser sur le clic sur logo ou nom d'un salon
		if (mb_strlen($this->{'lienWeb'.$l}, PROJECT_CHARSET) > 0) {
			$lienSalon= $this->{'lienWeb'.$l};
		}
		elseif (mb_strlen($this->lienWebEn, PROJECT_CHARSET) > 0 ){
			// Sinon on prend le lien englais si il existe
			$lienSalon= $this->lienWebEn;
		}
		else{
			if (mb_strlen($this->lienWebFr, PROJECT_CHARSET) > 0 ) $lienSalon= $this->lienWebFr;
			elseif (mb_strlen($this->lienWebEs, PROJECT_CHARSET) > 0 ) $lienSalon= $this->lienWebEs;
			elseif (mb_strlen($this->lienWebDe, PROJECT_CHARSET) > 0 ) $lienSalon= $this->lienWebDe;
			elseif (mb_strlen($this->lienWebIt, PROJECT_CHARSET) > 0 ) $lienSalon= $this->lienWebIt;
			else $lienSalon= false;
		}
		if( $lienSalon != false ){
			// Verification de l'url
			$tab = parse_url($lienSalon);
			if(!$tab["scheme"])	$lienSalon = "http://".$lienSalon;
			return $lienSalon;
		}
		return false;
	}

	/**
	*	Retourne un tableau contenant les id et noms des société participant au salon
	*	@return array(0=>array('id'=> xxx, 'nom'=> xxx), 1=>...
	*/
	public function getAnnonceursParticipants($assoCom=false){
		$sql = "SELECT sp.refSociete, s.Nom, s.PWD, s.AssoCom
				FROM SalonParticipation sp
				LEFT JOIN Salon sa ON sp.idSalon = sa.ID
				LEFT JOIN Societe s ON sp.refSociete = s.ID
				WHERE sp.idSalon = ".$this->ID.($assoCom ? " AND s.AssoCom = '".$assoCom."'" : "").";";
		$res = mysql_load_balanced_query($sql);
		$return = array();
		while($lig = mysql_fetch_assoc($res)){
			$return[] = array('id'=>$lig['refSociete'], 'nom'=>$lig['Nom'], 'w'=>$lig['PWD'], 'ac'=>$lig['AssoCom']);
		}
		return $return;
	}

	public function getSalonsIdentiques($param, $l = '') {
		$sql = FALSE;
		//initialisation de la bonne requete
		if('nom' == $param) {
			$sql = "SELECT ID as id
					FROM Salon s
					WHERE (s.online=" . SALON_STATUS_ONLINE . " OR s.online=" . SALON_STATUS_DATEVALIDATING . ")
					  AND s.nom LIKE '%" . addslashes($this->nom) . "%'
					  AND s.dateFin >= CURDATE()";
		} elseif ('lienWeb_Trad' == $param) {
			if (isset($this->$param)) {
				$tab = $this->$param;

				if (mb_strlen($tab[$l], PROJECT_CHARSET)) {
					$sql = "SELECT st.idSalon as id
							FROM Salon_Trad st
							LEFT JOIN Salon s ON st.idSalon = s.ID
							WHERE (s.online=" . SALON_STATUS_ONLINE . " OR s.online=" . SALON_STATUS_DATEVALIDATING . ")
							  AND s.dateFin >= CURDATE()
							  AND st.lienWeb LIKE '%" . addslashes($tab[$l]) . "%'
							  AND st.langue = '" . $l . "'
					 		  AND s.ID!=" . $this->ID;
				}
			}
		}

		//si la requete est initialisée on l'éxécute
		if ($sql) {
			$salons = array();
			$res = mysql_load_balanced_query($sql);
			while ($lig = mysql_fetch_assoc($res)) {
				$s = new Salon();
				$s->init($lig['id']);
				$salons[] = $s;
			}

			return $salons;
		}

		return FALSE;
	}

	public static function getSalonsActifs($tabOrder=false){
		$sql = "SELECT s.ID as id
				FROM Salon s
				LEFT JOIN common.Country c ON c.ID=s.pays
				WHERE (online=".SALON_STATUS_ONLINE." OR online=".SALON_STATUS_DATEVALIDATING.")
				  AND s.dateFin > NOW()";
		if($tabOrder){
			$sqlOrder = array();
			foreach($tabOrder as $champs=>$order){
				$sqlOrder[]= $champs.' '.$order;
			}
			$sql.='
				ORDER BY '.implode(', ', $sqlOrder);
		}
		$res = mysql_load_balanced_query($sql);
		$return = array();
		while($lig = mysql_fetch_assoc($res)){
			$salon = new salon();
			$salon->init($lig['id']);
			$return[$lig['id']] = $salon;
		}
		return $return;
	}

	public static function supprimerTransferer($id, $idTrans){
		$salon = new Salon();
		$salon->init($id);
		$salon->copyParticipants($id,$idTrans,"transfer");
		$salon->delete();
	}

	public static function supprimer($id){
		$sql='DELETE FROM SalonParticipation WHERE idSalon = '.$id;
		mysql_load_balanced_query($sql);
		$salon = new Salon();
		$salon->init($id);
		$salon->delete();
	}

}
?>
