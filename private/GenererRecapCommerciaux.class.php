<?php

Class GenererRecapCommerciaux{

	private $SITE_LABEL;
	private $_num_rows;
	private $_results;
	private $_loops;
	private $_limit;
	private $err_msg = '';
	private $table_fields;

	public function GenererRecapCommerciaux(){
		global $__GLOB__;
		$this->SITE_LABEL = $__GLOB__->SITE_LABEL();
		$this->setTableFields();
	}

	/**
	 * The following functions are called
	 */
	public function GenererTableauRecapCommerciaux(){
		$this->RecapCommerciauxAbo();
		$this->RecapCommerciauxNonReabo();
	 	$this->RecapCommerciauxNonReaboNC();
	 	$this->RecapCommerciauxReabo();
		$this->RecapCommerciauxReaboAFaire();
		$this->RecapCommerciaux();
	}

	/**
	 * Following functions clear data from the "Tables"
	 * and then insert new data into those "Tables"
	 * The "Tables":
	 * 	1 - "RecapCommerciauxAbo"
	 *	2 - "RecapCommerciauxNonReabo"
	 *	3 - "RecapCommerciauxNonReaboNC"
	 *	4 - "RecapCommerciauxReabo"
	 *	5 - "RecapCommerciauxReaboAFaire"
	 *	6 - "RecapCommerciaux"
	 */
	private function RecapCommerciauxAbo(){
		$this->clearTable("RecapCommerciauxAbo");
		$this->_numrows = $this->getRecapCommerciauxAbo();
		$this->_loops = floor($this->_numrows/1000);

		for($i=0; $i<=$this->_loops; $i++){
			$this->_limit = $i * 1000;
			$this->_results = $this->getRecapCommerciauxAbo($this->_limit);
			$count = count($this->_results);
            if (NULL === $this->_results) {
                continue;
            }
			$sql = 'INSERT INTO ' . Application::getContextBean()->getPrefixDatabaseData() . '.RecapCommerciauxAbo'.$this->table_fields;
			$sql.= $this->getSelectValues($count);
			$res = mysql_load_balanced_query($sql);
			if(!$res){
				$this->err_msg.=mysql_error().'<br />';
			}
		}
	}

	private function RecapCommerciauxNonReabo(){
		$this->clearTable("RecapCommerciauxNonReabo");
		$this->_numrows = $this->getRecapCommerciauxNonReabo();
		$this->_loops = floor($this->_numrows/1000);


		for($i=0; $i<=$this->_loops; $i++){
			$this->_limit = $i * 1000;
			$this->_results = $this->getRecapCommerciauxNonReabo($this->_limit);
            if (NULL === $this->_results) {
                continue;
            }
			$count = count($this->_results);
			$sql = 'INSERT INTO ' . Application::getContextBean()->getPrefixDatabaseData() . '.RecapCommerciauxNonReabo'.$this->table_fields;
			$sql.= $this->getSelectValues($count);
			$res = mysql_load_balanced_query($sql);
			if(!$res){
				$this->err_msg.=mysql_error().'<br />';
			}
		}
	}

	private function RecapCommerciauxNonReaboNC(){
		$this->clearTable("RecapCommerciauxNonReaboNC");
		$this->_numrows = $this->getRecapCommerciauxNonReaboNC();
		$this->_loops = floor($this->_numrows/1000);

		for($i=0; $i<=$this->_loops; $i++){
			$this->_limit = $i * 1000;
			$this->_results = $this->getRecapCommerciauxNonReaboNC($this->_limit);
			$count = count($this->_results);
            if (0 === $count) {
                continue;
            }
			$sql = 'INSERT INTO ' . Application::getContextBean()->getPrefixDatabaseData() . '.RecapCommerciauxNonReaboNC'.$this->table_fields;
			$sql.= $this->getSelectValues($count);
			$res = mysql_load_balanced_query($sql);
			if(!$res){
				$this->err_msg.=mysql_error().'<br />';
			}
		}
	}

	private function RecapCommerciauxReabo(){
		$this->clearTable("RecapCommerciauxReabo");
		$this->_numrows = $this->getRecapCommerciauxReabo();
		$this->_loops = floor($this->_numrows/1000);

		for($i=0; $i<=$this->_loops; $i++){
			$this->_limit = $i * 1000;
			$this->_results = $this->getRecapCommerciauxReabo($this->_limit);
			$count = count($this->_results);
            if (0 === $count) {
                continue;
            }
			$sql = 'INSERT INTO ' . Application::getContextBean()->getPrefixDatabaseData() . '.RecapCommerciauxReabo'.$this->table_fields;
			$sql.= $this->getSelectValues($count);
			$res = mysql_load_balanced_query($sql);
			if(!$res){
				$this->err_msg.=mysql_error().'<br />';
			}
		}
	}

	private function RecapCommerciauxReaboAFaire(){
		$this->clearTable("RecapCommerciauxReaboAFaire");
		$this->_numrows = $this->getRecapCommerciauxReaboAFaire();
		$this->_loops = floor($this->_numrows/1000);

		for($i=0; $i<=$this->_loops; $i++){
			$this->_limit = $i * 1000;
			$this->_results = $this->getRecapCommerciauxReaboAFaire($this->_limit);
			$count = count($this->_results);
            if (0 === $count) {
                continue;
            }
			$sql = 'INSERT INTO ' . Application::getContextBean()->getPrefixDatabaseData() . '.RecapCommerciauxReaboAFaire'.$this->table_fields;
			$sql.= $this->getSelectValues($count);
			$res = mysql_load_balanced_query($sql);
			if(!$res){
				$this->err_msg.=mysql_error().'<br />';
			}
		}
	}

	private function RecapCommerciaux(){
		$this->clearTable("RecapCommerciaux");
		$this->_numrows = $this->getRecapCommerciaux();
		$this->_loops = floor($this->_numrows/1000);

		for($i=0; $i<=$this->_loops; $i++){
			$this->_limit = $i * 1000;
			$this->_results = $this->getRecapCommerciaux($this->_limit);
			$count = count($this->_results);
            if (0 === $count) {
                continue;
            }
			$sql = 'INSERT INTO	' . Application::getContextBean()->getPrefixDatabaseData() . '.RecapCommerciaux'.$this->table_fields;
			$sql.= $this->getSelectValues($count);
			$res = mysql_load_balanced_query($sql);
			if(!$res){
				$this->err_msg.=mysql_error().'<br />';
			}
		}
	}

	/**
	 * Following get-functions select required data for the "Tables"
	 * The data is selected from table Facture
	 * The "Tables":
	 * 	1 - "RecapCommerciauxAbo"
	 *	2 - "RecapCommerciauxNonReabo"
	 *	3 - "RecapCommerciauxNonReaboNC"
	 *	4 - "RecapCommerciauxReabo"
	 *	5 - "RecapCommerciauxReaboAFaire"
	 *	6 - "RecapCommerciaux"
	 */
	private function getRecapCommerciauxAbo($limit = 'Non'){
		$sql = "	SELECT	DateFA AS DateFAStats,
							DATE_FORMAT(DateFA,'%Y-%m') AS Mois,
							AssoCom AS Commercial,
							If(reabon='Abo',Prix*(100-Remise)/100-PreviousInvoiceAmount,0)+If(reabon='Avenant',Prix*(100-Remise)/100-PreviousInvoiceAmount,0)+If(reabon='FA',Prix*(100-Remise)/100-PreviousInvoiceAmount,0)+If(reabon='FA6mois',Prix*(100-Remise)/100-PreviousInvoiceAmount,0)+If(reabon='RécupAbo',0.8*(Prix*(100-Remise)/100-PreviousInvoiceAmount),0) AS PrixAbo,
							If(reabon='Réabo',Prix*(100-Remise)/100-PreviousInvoiceAmount,0) AS PrixReabo,
							0 AS PrixNonReabo,
							0 AS PrixNonReaboNC,
							NumPF,
							RefFiche,
							NdeFacture,
							NomSocieteAbon,
							Reabon,
							EuroDolar,
							Null AS NonReabo,
							Prix,
							Remise,
							PrixPub,
							RemisePub,
							PrixAutre,
							0 AS PrixReaboN,
							0 AS Type,
							0 AS DeltaReabo,
							'Abo' AS TypeRequete
					FROM 	" . Application::getContextBean()->getPrefixDatabaseData() . ".Facture
					WHERE 	((DateFA>='2009-01-01')
					AND 	(Reabon='Réabo')
					AND 	(PrixPub<>0)) OR ((DateFA>='2009-01-01')
					AND 	(Reabon<>'Réabo'))";
		if(is_numeric($limit)){
			$sql.= " LIMIT ".$limit.", 1000";
		}

		$res = mysql_load_balanced_query($sql);

		if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

		if(is_numeric($limit)){
			while($rows = mysql_fetch_array($res)){
					$results[] = $rows;
			}
			return $results;
		}
		else{
				$numrows = mysql_num_rows($res);
				return $numrows;
		}
	}


	private function getRecapCommerciauxNonReabo($limit = 'Non'){
		$sql = "	SELECT	DateFinAbon AS DateFAStats,
							DATE_FORMAT(DateFinAbon,'%Y-%m') AS Mois,
							NonReaboAssoCom AS Commercial,
							0 AS PrixAbo,
							0 AS PrixReabo,
							Prix*(100-Remise)/100 AS PrixNonReabo,
							0 AS PrixNonReaboNC,
							NumPF,
							RefFiche,
							NdeFacture,
							NomSocieteAbon,
							Reabon,
							EuroDolar,
							NonReabo,
							Prix,
							Remise,
							0 AS PrixPub,
							0 AS RemisePub,
							0 AS PrixAutre,
							0 AS PrixReaboN,
							0 AS Type,
							0 AS DeltaReabo,
							'NonReabo' AS TypeRequete
					FROM 	" . Application::getContextBean()->getPrefixDatabaseData() . ".Facture
					WHERE 	(DateFinAbon>='2009-01-01') AND (NonReabo='NonReabo')";
		if(is_numeric($limit)){
			$sql.= " LIMIT ".$limit.", 1000";
		}

		$res = mysql_load_balanced_query($sql);

		if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

		if(is_numeric($limit)){
			while($rows = mysql_fetch_array($res)){
					$results[] = $rows;
			}
			return $results;
		}
		else{
				$numrows = mysql_num_rows($res);
				return $numrows;
		}
	}

	private function getRecapCommerciauxNonReaboNC($limit = 'Non'){
		$sql = "	SELECT	DateFinAbon AS DateFAStats,
							DATE_FORMAT(DateFinAbon,'%Y-%m') AS Mois,
							NonReaboAssoCom AS Commercial,
							0 AS PrixAbo,
							0 AS PrixReabo,
							0 AS PrixNonReabo,
							Prix*(100-Remise)/100 AS PrixNonReaboNC,
							NumPF,
							RefFiche,
							NdeFacture,
							NomSocieteAbon,
							Reabon,
							EuroDolar,
							NonReabo,
							Prix,
							Remise,
							0 AS PrixPub,
							0 AS RemisePub,
							0 AS PrixAutre,
							0 AS PrixReaboN,
							0 AS Type,
							0 AS DeltaReabo,
							'' AS TypeRequete
					FROM 	" . Application::getContextBean()->getPrefixDatabaseData() . ".Facture
					WHERE 	(DateFinAbon>='2009-01-01')
					AND 	(NonReabo='NonReabo - Abandon'
								Or 	NonReabo='NonReabo - Abo Annulé'
								Or 	NonReabo='NonReabo - Faillite'
								Or 	NonReabo='NonReabo - Autre'
								Or 	NonReabo='NonReabo - Revendeur Annulé'
							)";
		if(is_numeric($limit)){
			$sql.= " LIMIT ".$limit.", 1000";
		}

		$res = mysql_load_balanced_query($sql);

		if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

		if(is_numeric($limit)){
			while($rows = mysql_fetch_array($res)){
					$results[] = $rows;
			}
			return $results;
		}
		else{
				$numrows = mysql_num_rows($res);
				return $numrows;
		}
	}

	private function getRecapCommerciauxReabo($limit = 'Non'){
		$sql = "	SELECT	DateDebAbon AS DateFAStats,
							DATE_FORMAT(DateDebAbon,'%Y-%m') AS Mois,
							AssoCom AS Commercial,
							0 AS PrixAbo,
							0 AS PrixReabo,
							0 AS PrixNonReabo,
							0 AS PrixNonReaboNC,
							NumPF,
							RefFiche,
							NdeFacture,
							NomSocieteAbon,
							Reabon,
							EuroDolar,
							NonReabo,
							Prix,
							Remise,
							0 AS PrixPub,
							0 AS RemisePub,
							0 AS PrixAutre,
							Prix*(100-Remise)/100 AS PrixReaboN,
							1 AS Type,
							CASuppReabo AS DeltaReabo,
							'Reabo' AS TypeRequete
					FROM 	" . Application::getContextBean()->getPrefixDatabaseData() . ".Facture
					WHERE 	(DateDebAbon>='2009-01-01')
					AND 	(Reabon='Réabo')
					AND 	(DateFA Is Not Null)";
		if(is_numeric($limit)){
			$sql.= " LIMIT ".$limit.", 1000";
		}

		$res = mysql_load_balanced_query($sql);

		if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

		if(is_numeric($limit)){
			while($rows = mysql_fetch_array($res)){
					$results[] = $rows;
			}
			return $results;
		}
		else{
				$numrows = mysql_num_rows($res);
				return $numrows;
		}
	}

	private function getRecapCommerciauxReaboAFaire($limit = 'Non'){
		$sql = "	SELECT	DateFinAbon AS DateFAStats,
							DATE_FORMAT(DateFinAbon,'%Y-%m') AS Mois,
							AssoComFr AS Commercial,
							0 AS PrixAbo,
							0 AS PrixReabo,
							Prix*(100-Remise)/100 AS PrixNonReabo,
							0 AS PrixNonReaboNC,
							NumPF,
							Facture.RefFiche AS RefFiche,
							NdeFacture,
							NomSocieteAbon,
							Reabon,
							EuroDolar,
							NonReabo,
							Prix,
							Remise,
							0 AS PrixPub,
							0 AS RemisePub,
							0 AS PrixAutre,
							0 AS PrixReaboN,
							0 AS Type,
							0 AS DeltaReabo,
							'Réabo urgent' AS TypeRequete
					FROM	" . Application::getContextBean()->getPrefixDatabaseData() . ".Facture,
							" . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs,
							(	SELECT
									RefFiche,
									Max(DateFinAbon) AS MaxDeDateFinAbon,
									Max(NdeFacture) AS MaxDeNdeFacture
								FROM
									" . Application::getContextBean()->getPrefixDatabaseData() . ".Facture
								WHERE
									(((Prix)>0) AND ((DateFA)<>0))
								GROUP BY
									RefFiche
							) as RecapCommReaboAFaire
					WHERE	(DateFinAbon>='2009-01-01')
					AND 	Annonceurs.RefFiche = RecapCommReaboAFaire.RefFiche
					AND 	RecapCommReaboAFaire.MaxDeNdeFacture = NdeFacture
					AND 	(Facture.RefFiche=RecapCommReaboAFaire.RefFiche)
					AND 	(NonReabo='RetardPaiement' Or NonReabo='' Or NonReabo Is Null)
					AND 	(Prix>0)
					AND 	(RecapCommReaboAFaire.MaxDeDateFinAbon=DateFinAbon)
					AND 	(StatuCom Not Like 'Abandon')";
		if(is_numeric($limit)){
			$sql.= " LIMIT ".$limit.", 1000";
		}

		$res = mysql_load_balanced_query($sql);

		if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

		if(is_numeric($limit)){
			while($rows = mysql_fetch_array($res)){
					$results[] = $rows;
			}
			return $results;
		}
		else{
				$numrows = mysql_num_rows($res);
				return $numrows;
		}
	}

	private function getRecapCommerciaux($limit = 'Non'){
		$sql = "	SELECT	*
					FROM 	" . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxAbo
					UNION
						SELECT * FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxNonReabo
					UNION
						SELECT * FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxNonReaboNC
					UNION
						SELECT * FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxReabo
					UNION
						SELECT * FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxReaboAFaire
					ORDER BY
						Type, DateFAStats DESC";
		if(is_numeric($limit)){
			$sql.= " LIMIT ".$limit.", 1000";
		}

		$res = mysql_load_balanced_query($sql);

		if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

		if(is_numeric($limit)){
			while($rows = mysql_fetch_array($res)){
					$results[] = $rows;
			}
			return $results;
		}
		else{
				$numrows = mysql_num_rows($res);
				return $numrows;
		}
	}

	/**
	 * sets the fields of the tables
	 */
	private function setTableFields(){
		$this->table_fields = '	(	DateFAStats,
									Mois,
									Commercial,
									PrixAbo,
									PrixReabo,
									PrixNonReabo,
									PrixNonReaboNC,
									NumPF,
									RefFiche,
									NdeFacture,
									NomSocieteAbon,
									Reabon,
									EuroDolar,
									NonReabo,
									Prix,
									Remise,
									PrixPub,
									RemisePub,
									PrixAutre,
									PrixReaboN,
									Type,
									DeltaReabo,
									TypeRequete	) ';
	}

	/**
	 * returns the common sql query of the select values
	 * @param int $count as the counter
	 * @return string
	 */
	private function getSelectValues($count){
		foreach($this->_results as $key=>$values){
			$sql.= 'SELECT 	'.(empty($values["DateFAStats"]) ? 'NULL' : ('"'.$values["DateFAStats"].'"')).',
							'.(empty($values["Mois"]) ? 'NULL' : ('"'.$values["Mois"].'"')).',
							'.(empty($values["Commercial"]) ? 'NULL' : ('"'.str_replace('"', '\"', $values["Commercial"]).'"')).',
							'.($values["PrixAbo"] == NULL ? 'NULL' : $values["PrixAbo"]).',
							'.($values["PrixReabo"] == NULL ? 'NULL' : $values["PrixReabo"]).',
							'.($values["PrixNonReabo"] == NULL ? 'NULL' : $values["PrixNonReabo"]).',
							'.($values["PrixNonReaboNC"] == NULL ? 'NULL' : $values["PrixNonReaboNC"]).',
							'.($values["NumPF"] == NULL ? 'NULL' : $values["NumPF"]).',
							'.($values["RefFiche"] == NULL ? 'NULL' : $values["RefFiche"]).',
							'.($values["NdeFacture"] == NULL ? 'NULL' : $values["NdeFacture"]).',
							'.(empty($values["NomSocieteAbon"]) ? 'NULL' : ('"'.str_replace('"', '\"', $values["NomSocieteAbon"]).'"')).',
							'.(empty($values["Reabon"]) ? 'NULL' : ('"'.str_replace('"', '\"', $values["Reabon"]).'"')).',
							'.(empty($values["EuroDolar"]) ? 'NULL' : ('"'.str_replace('"', '\"', $values["EuroDolar"]).'"')).',
							'.(empty($values["NonReabo"]) ? 'NULL' : ('"'.str_replace('"', '\"', $values["NonReabo"]).'"')).',
							'.($values["Prix"] == NULL ? 'NULL' : $values["Prix"]).',
							'.($values["Remise"] == NULL ? 'NULL' : $values["Remise"]).',
							'.($values["PrixPub"] == NULL ? 'NULL' : $values["PrixPub"]).',
							'.($values["RemisePub"] == NULL ? 'NULL' : $values["RemisePub"]).',
							'.($values["PrixAutre"] == NULL ? 'NULL' : $values["PrixAutre"]).',
							'.($values["PrixReaboN"] == NULL ? 'NULL' : $values["PrixReaboN"]).',
							'.($values["Type"] == NULL ? 'NULL' : $values["Type"]).',
							'.($values["DeltaReabo"] == NULL ? 'NULL' : $values["DeltaReabo"]).',
							'.(empty($values["TypeRequete"]) ? 'NULL' : ('"'.str_replace('"', '\"', $values["TypeRequete"]).'"'));
			if($count > 1){
				$sql.= ' UNION ALL ';
			}
			$count--;
		}
		return $sql;
	}

	/**
	 * deletes all data from the particular table
	 * @param string $tableName
	 */
	private function clearTable($tableName){
		$sql = "Delete from " . Application::getContextBean()->getPrefixDatabaseData() . ".".$tableName;
		$res = mysql_load_balanced_query($sql);
		if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}
	}

	/**
	 * gets the error message(s) of the sql queries
	 * @returns the error message(s) if (an) error(s) occur(s)
	 * @returns false otherwise	 *
	 */
	public function getErrorMessage(){
		if (!empty($this->err_msg)){
			return $this->err_msg;
		}
		else{
			return false;
		}
	}
}
?>
