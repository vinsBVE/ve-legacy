<?php

class GenererRecapCommerciauxDateFacture{

	private $SITE_LABEL;
	private $_results;
	private $_loops;
	private $_limit;
	private $err_msg = '';
	private $table_fields;
	private $createTable_fieldsCoeffPubPack;
	private $createTable_fieldsRecapCommerciaux;

	public function GenererRecapCommerciauxDateFacture(){
		global $__GLOB__;
		$this->SITE_LABEL = $__GLOB__->SITE_LABEL();
		$this->setTableFields();
		$this->setCreateTable_RecapCommerciaux();
	}

	/**
	 * The following functions are called
	 * Commented lines for issue #3263
	 */
	public function GenererTableauRecapCommerciauxDateFacture(){
		$this->RecapCommerciauxNonReabo_DateFacture();
		$this->RecapCommerciauxReaboNonFacture_DateFacture();
	 	$this->RecapCommerciauxAboNonFacture_DateFacture();
	 	$this->RecapCommerciauxReaboAFaire_DateFacture();
		$this->RecapCommerciauxReabo_DateFacture();
		$this->RecapCommerciauxAbo_DateFacture();
		$this->_updateTypeRequeteFieldForExcludedCompanyPerContent();
		$this->RecapCommerciaux_DateFacture();
	}

	/**
	 * Following functions clear data from the "Tables"
	 * and then insert new data into those "Tables"
	 * or create a table if table does not exist
	 * The "Tables":
	 * 1. RecapCommerciauxNonReabo_DateFacture
	 * 2. RecapCommerciauxReaboNonFacture_DateFacture
	 * 3. RecapCommerciauxAboNonFacture_DateFacture
	 * 4. RecapCommerciauxReaboAFaire_DateFacture
	 * 5. RecapCommerciauxReabo_DateFacture
   	 * 6. RecapCommerciauxAbo_DateFacture
	 * 7. RecapCommerciaux_DateFacture
	 */
	private function RecapCommerciauxNonReabo_DateFacture(){
        if(!($this->table_Exist("RecapCommerciauxNonReabo_DateFacture"))){
			$sql = 'CREATE TABLE ' . Application::getContextBean()->getPrefixDatabaseData() . '.RecapCommerciauxNonReabo_DateFacture'.$this->getCreateTable_RecapCommerciaux();
			$res = mysql_load_balanced_query($sql);
			if(!$res){
				$this->err_msg.=mysql_error().'<br />';
			}
		}

		$this->clearTable("RecapCommerciauxNonReabo_DateFacture");
		$this->_results = $this->getRecapCommerciauxNonReabo_DateFacture();
		$count = count($this->_results);
		$sql = 'INSERT INTO ' . Application::getContextBean()->getPrefixDatabaseData() . '.RecapCommerciauxNonReabo_DateFacture'.$this->table_fields;
		$sql.= $this->getSelectValues($count);
		$res = mysql_load_balanced_query($sql);
		if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

		// Prévenir les erreurs dû au vues existantes
		$dropCedric = "DROP TEMPORARY TABLE IF EXISTS "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo";
        $res = mysql_load_balanced_query($dropCedric);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

        // Type de réabo : Non Reabo3+.
        $reqCreateTempTable = "CREATE TEMPORARY TABLE "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo (
            `NumPF` int(11) DEFAULT NULL,
            `count(F.Reabon)` bigint(21) NOT NULL DEFAULT '0',
            INDEX toto (`NumPF`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;";
	    $res = mysql_load_balanced_query($reqCreateTempTable);
    	if (!$res) {
			$this->err_msg .= mysql_error().'<br />';
		}

		$viewCedric = "INSERT INTO "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo
            Select
                R.NumPF, count(F.Reabon)
            FROM
                Facture F
            INNER JOIN "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxNonReabo_DateFacture R
                ON F.RefFiche=R.RefFiche
            WHERE
                DATE_FORMAT(F.DateDebAbon, '%Y-%m') <= DATE_FORMAT(DATE_ADD(concat(R.Mois,'-15'), INTERVAL 6 MONTH), '%Y-%m')
                AND DATE_FORMAT(F.DateDebAbon, '%Y-%m') >= DATE_FORMAT(DATE_ADD(concat(R.Mois,'-15'), INTERVAL -27 MONTH), '%Y-%m')
                AND F.ValidDirCom IS NOT NULL
                AND F.Reabon='Réabo' AND F.Prix>0
                AND (F.ReglePar<>'Avoir' OR F.ReglePar is null)
            GROUP
                BY R.NumPF
            HAVING
                count(F.Reabon)>=2;";
	    $res = mysql_load_balanced_query($viewCedric);
	    if(!$res){
			$this->err_msg .= mysql_error().'<br />';
		}

		$upCedric = "UPDATE "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxNonReabo_DateFacture, "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo
            SET
            "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxNonReabo_DateFacture.TypeRequete = 'Non Reabo3+'
            WHERE "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxNonReabo_DateFacture.NumPF = "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo.NumPF";
		$res = mysql_load_balanced_query($upCedric);
	    if(!$res){
			$this->err_msg .= mysql_error().'<br />';
		}

        // Type de réabo : Non Reabo2.
        $dropCedric = "DROP TEMPORARY TABLE IF EXISTS "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo";
        $res = mysql_load_balanced_query($dropCedric);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

        $reqCreateTempTable2 = "CREATE TEMPORARY TABLE "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo (
            `NumPF` int(11) DEFAULT NULL,
            `count(F.Reabon)` bigint(21) NOT NULL DEFAULT '0',
            INDEX toto (`NumPF`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;";
	    $res = mysql_load_balanced_query($reqCreateTempTable2);
    	if (!$res) {
			$this->err_msg .= mysql_error().'<br />';
		}

		$viewCedric2 = "INSERT INTO "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo
            Select
                R.NumPF, count(F.Reabon)
            FROM
                Facture F
            INNER JOIN "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxNonReabo_DateFacture R
                ON F.RefFiche=R.RefFiche
            WHERE
                DATE_FORMAT(F.DateDebAbon, '%Y-%m') <= DATE_FORMAT(DATE_ADD(concat(R.Mois,'-15'), INTERVAL 6 MONTH), '%Y-%m')
                AND DATE_FORMAT(F.DateDebAbon, '%Y-%m') >= DATE_FORMAT(DATE_ADD(concat(R.Mois,'-15'), INTERVAL -27 MONTH), '%Y-%m')
                AND F.ValidDirCom is not null
                AND F.Reabon='Réabo' AND F.Prix>0
                AND (F.ReglePar<>'Avoir' OR F.ReglePar IS NULL)
            GROUP
                BY R.NumPF
            HAVING
                count(F.Reabon)=1;";
        $res = mysql_load_balanced_query($viewCedric2);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

        $upCedric2 = "UPDATE "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxNonReabo_DateFacture,
            "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo
            SET
                "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxNonReabo_DateFacture.TypeRequete = 'Non Reabo2'
            WHERE
                "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxNonReabo_DateFacture.NumPF = "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo.NumPF";
        $res = mysql_load_balanced_query($upCedric2);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

        $dropCedric2 = "DROP TEMPORARY TABLE IF EXISTS "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo";;
        $res = mysql_load_balanced_query($dropCedric2);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

        // Type de réabo : Non Reabo1.
        $viewCedric3 = "UPDATE "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxNonReabo_DateFacture
            SET
                "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxNonReabo_DateFacture.TypeRequete = 'Non Reabo1'
            WHERE
                "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxNonReabo_DateFacture.TypeRequete = 'Non Reabo'";

		$res = mysql_load_balanced_query($viewCedric3);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

	}

	private function RecapCommerciauxReaboNonFacture_DateFacture(){
		if(!($this->table_Exist("RecapCommerciauxReaboNonFacture_DateFacture"))){
			$sql = 'CREATE TABLE ' . Application::getContextBean()->getPrefixDatabaseData() . '.RecapCommerciauxReaboNonFacture_DateFacture'.$this->getCreateTable_RecapCommerciaux();

			$res = mysql_load_balanced_query($sql);
			if(!$res){
				$this->err_msg.=mysql_error().'<br />';
			}
		}
		$this->clearTable("RecapCommerciauxReaboNonFacture_DateFacture");
		$this->_results = $this->getRecapCommerciauxReaboNonFacture_DateFacture();
		$count = count($this->_results);
		$sql = 'INSERT INTO ' . Application::getContextBean()->getPrefixDatabaseData() . '.RecapCommerciauxReaboNonFacture_DateFacture'.$this->table_fields;
		$sql.= $this->getSelectValues($count);
		$res = mysql_load_balanced_query($sql);
		if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}
		// Prévenir les erreurs dû au vues existantes
		$dropCedric = "DROP TEMPORARY TABLE IF EXISTS "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo";
        $res = mysql_load_balanced_query($dropCedric);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

		$viewCedric = "CREATE TEMPORARY TABLE "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo AS
            Select R.NumPF
            from Facture F inner join "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxReaboNonFacture_DateFacture R
            on F.RefFiche=R.RefFiche
            where DATE_FORMAT(F.DateDebAbon, '%Y-%m') <= DATE_FORMAT(DATE_ADD(concat(R.Mois,'-15'), INTERVAL 6 MONTH), '%Y-%m')
            and DATE_FORMAT(F.DateDebAbon, '%Y-%m') >= DATE_FORMAT(DATE_ADD(concat(R.Mois,'-15'), INTERVAL -27 MONTH), '%Y-%m')
            and F.ValidDirCom is not null
            and F.Reabon='Réabo' and F.Prix>0
            and F.NdeFacture>0
            and (F.ReglePar<>'Avoir' or F.ReglePar is null)
            and R.Reabon not in ('Abo','EssaiPayant','Abo2ans')
            group by R.NumPF
            having count(F.Reabon)>=2";

	    $res = mysql_load_balanced_query($viewCedric);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

        $upCedric = "UPDATE "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxReaboNonFacture_DateFacture, "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo
            SET
            RecapCommerciauxReaboNonFacture_DateFacture.TypeRequete = 'Reabo3+ fait non facturé'
            WHERE RecapCommerciauxReaboNonFacture_DateFacture.NumPF = cedric_tempo.NumPF";
        $res = mysql_load_balanced_query($upCedric);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

        $dropCedric = "DROP TEMPORARY TABLE IF EXISTS "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo";
        $res = mysql_load_balanced_query($dropCedric);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}


        $viewCedric2 = "CREATE TEMPORARY TABLE "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo AS
            Select R.NumPF
            from Facture F inner join "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxReaboNonFacture_DateFacture R
            on F.RefFiche=R.RefFiche
            where DATE_FORMAT(F.DateDebAbon, '%Y-%m') <= DATE_FORMAT(DATE_ADD(concat(R.Mois,'-15'), INTERVAL 6 MONTH), '%Y-%m')
            and DATE_FORMAT(F.DateDebAbon, '%Y-%m') >= DATE_FORMAT(DATE_ADD(concat(R.Mois,'-15'), INTERVAL -27 MONTH), '%Y-%m')
            and F.ValidDirCom is not null
            and F.Reabon='Réabo' and F.Prix>0
            and F.NdeFacture > 0
            and R.Reabon not in ('Abo','EssaiPayant','Abo2ans')
            and (F.ReglePar<>'Avoir' or F.ReglePar is null)
            group by R.NumPF
            having count(F.Reabon)=1";
        $res = mysql_load_balanced_query($viewCedric2);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

        $upCedric2 = "UPDATE "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxReaboNonFacture_DateFacture, "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo
            SET
            RecapCommerciauxReaboNonFacture_DateFacture.TypeRequete = 'Reabo2 fait non facturé'
            WHERE RecapCommerciauxReaboNonFacture_DateFacture.NumPF = cedric_tempo.NumPF";
        $res = mysql_load_balanced_query($upCedric2);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

        $dropCedric2 = "DROP TEMPORARY TABLE IF EXISTS "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo";;
        $res = mysql_load_balanced_query($dropCedric2);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

        $viewCedric3 = "UPDATE "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxReaboNonFacture_DateFacture
            SET
            RecapCommerciauxReaboNonFacture_DateFacture.TypeRequete = 'Reabo1 fait non facturé'
            WHERE RecapCommerciauxReaboNonFacture_DateFacture.TypeRequete = 'Reabo fait non facturé'";

        $res = mysql_load_balanced_query($viewCedric3);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}
	}

	private function RecapCommerciauxAboNonFacture_DateFacture(){
		if(!($this->table_Exist("RecapCommerciauxAboNonFacture_DateFacture"))){
			$sql = 'CREATE TABLE ' . Application::getContextBean()->getPrefixDatabaseData() . '.RecapCommerciauxAboNonFacture_DateFacture'.$this->getCreateTable_RecapCommerciaux();
			$res = mysql_load_balanced_query($sql);
			if(!$res){
				$this->err_msg.=mysql_error().'<br />';
			}
		}
		$this->clearTable("RecapCommerciauxAboNonFacture_DateFacture");
		$this->_results = $this->getRecapCommerciauxAboNonFacture_DateFacture();
		$count = count($this->_results);
		$sql = 'INSERT INTO ' . Application::getContextBean()->getPrefixDatabaseData() . '.RecapCommerciauxAboNonFacture_DateFacture'.$this->table_fields;
		$sql.= $this->getSelectValues($count);
		$res = mysql_load_balanced_query($sql);
		if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}
	}

	private function RecapCommerciauxReaboAFaire_DateFacture(){
		if(!($this->table_Exist("RecapCommerciauxReaboAFaire_DateFacture"))){
			$sql = 'CREATE TABLE ' . Application::getContextBean()->getPrefixDatabaseData() . '.RecapCommerciauxReaboAFaire_DateFacture'.$this->getCreateTable_RecapCommerciaux();
			$res = mysql_load_balanced_query($sql);
			if(!$res){
				$this->err_msg.=mysql_error().'<br />';
			}
		}
		$this->clearTable("RecapCommerciauxReaboAFaire_DateFacture");
		$this->_results = $this->getRecapCommerciauxReaboAFaire_DateFacture();
		$count = count($this->_results);
		$sql = 'INSERT INTO ' . Application::getContextBean()->getPrefixDatabaseData() . '.RecapCommerciauxReaboAFaire_DateFacture'.$this->table_fields;
		$sql.= $this->getSelectValues($count);
		$res = mysql_load_balanced_query($sql);
		if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}
		// Prévenir les erreurs dû au vues existantes
		$dropCedric = "DROP TEMPORARY TABLE IF EXISTS "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo";
        $res = mysql_load_balanced_query($dropCedric);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

		$viewCedric = "CREATE TEMPORARY TABLE "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo AS
            Select R.NumPF, count(F.Reabon)
            from Facture F inner join "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxReaboAFaire_DateFacture R
            on F.RefFiche=R.RefFiche
            where DATE_FORMAT(F.DateDebAbon, '%Y-%m') <= DATE_FORMAT(DATE_ADD(concat(R.Mois,'-15'), INTERVAL -6 MONTH), '%Y-%m')
            and DATE_FORMAT(F.DateDebAbon, '%Y-%m') >= DATE_FORMAT(DATE_ADD(concat(R.Mois,'-15'), INTERVAL -41 MONTH), '%Y-%m')
            and F.ValidDirCom is not null
            and (F.Reabon='Réabo' OR F.Reabon='Réabo2ans')
            and F.Prix>0
            and F.NdeFacture>0
            and (F.ReglePar<>'Avoir' or F.ReglePar is null)
            group by R.NumPF
            having count(F.Reabon)>=2";
        $res = mysql_load_balanced_query($viewCedric);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

        $upCedric = "UPDATE "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxReaboAFaire_DateFacture, "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo
            SET
            RecapCommerciauxReaboAFaire_DateFacture.TypeRequete = 'Réabo3+ à faire avant le 25'
            WHERE RecapCommerciauxReaboAFaire_DateFacture.NumPF = cedric_tempo.NumPF";
        $res = mysql_load_balanced_query($upCedric);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

        $dropCedric = "DROP TEMPORARY TABLE IF EXISTS "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo";
        $res = mysql_load_balanced_query($dropCedric);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}


        $viewCedric2 = "CREATE TEMPORARY TABLE "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo AS
            Select R.NumPF
            from Facture F inner join "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxReaboAFaire_DateFacture R
            on F.RefFiche=R.RefFiche
            where DATE_FORMAT(F.DateDebAbon, '%Y-%m') <= DATE_FORMAT(DATE_ADD(concat(R.Mois,'-15'), INTERVAL -6 MONTH), '%Y-%m')
            and DATE_FORMAT(F.DateDebAbon, '%Y-%m') >= DATE_FORMAT(DATE_ADD(concat(R.Mois,'-15'), INTERVAL -41 MONTH), '%Y-%m')
            and F.ValidDirCom is not null
            and (F.Reabon='Réabo' OR F.Reabon='Réabo2ans')
            and F.Prix>0
            and F.NdeFacture>0
            and (F.ReglePar<>'Avoir' or F.ReglePar is null)
            group by R.NumPF
            having count(F.Reabon)=1";
        $res = mysql_load_balanced_query($viewCedric2);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

        $upCedric2 = "UPDATE "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxReaboAFaire_DateFacture, "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo
            SET
            RecapCommerciauxReaboAFaire_DateFacture.TypeRequete = 'Réabo2 à faire avant le 25'
            WHERE RecapCommerciauxReaboAFaire_DateFacture.NumPF = cedric_tempo.NumPF";
        $res = mysql_load_balanced_query($upCedric2);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

        $dropCedric2 = "DROP TEMPORARY TABLE IF EXISTS "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo";;
        $res = mysql_load_balanced_query($dropCedric2);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

        $viewCedric3 = "UPDATE "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxReaboAFaire_DateFacture
            SET
            RecapCommerciauxReaboAFaire_DateFacture.TypeRequete = 'Réabo1 à faire avant le 25'
            WHERE RecapCommerciauxReaboAFaire_DateFacture.TypeRequete = 'Réabo à faire avant le 25'";

        $res = mysql_load_balanced_query($viewCedric3);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}
	}

	private function RecapCommerciauxReabo_DateFacture(){
		if(!($this->table_Exist("RecapCommerciauxReabo_DateFacture"))){
			$sql = 'CREATE TABLE ' . Application::getContextBean()->getPrefixDatabaseData() . '.RecapCommerciauxReabo_DateFacture'.$this->getCreateTable_RecapCommerciaux();
			$res = mysql_load_balanced_query($sql);
			if(!$res){
				$this->err_msg.=mysql_error().'<br />';
			}
		}
		$this->clearTable("RecapCommerciauxReabo_DateFacture");
		$this->_results = $this->getRecapCommerciauxReabo_DateFacture();
		$count = count($this->_results);
		$sql = 'INSERT INTO ' . Application::getContextBean()->getPrefixDatabaseData() . '.RecapCommerciauxReabo_DateFacture'.$this->table_fields;
		$sql.= $this->getSelectValues($count);
		$res = mysql_load_balanced_query($sql);
		if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}
		// Prévenir les erreurs dû au vues existantes
		$dropCedric = "DROP TEMPORARY TABLE IF EXISTS "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo";
        $res = mysql_load_balanced_query($dropCedric);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

		$viewCedric = "CREATE TEMPORARY TABLE "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo AS
            Select R.NumPF,count(F.Reabon)
            from Facture F inner join "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxReabo_DateFacture R
            on F.RefFiche=R.RefFiche
            where DATE_FORMAT(F.DateDebAbon, '%Y-%m') <= DATE_FORMAT(DATE_ADD(concat(R.Mois,'-15'), INTERVAL 6 MONTH), '%Y-%m')
            and DATE_FORMAT(F.DateDebAbon, '%Y-%m') >= DATE_FORMAT(DATE_ADD(concat(R.Mois,'-15'), INTERVAL -27 MONTH), '%Y-%m')
            and F.ValidDirCom is not null
            and F.Reabon='Réabo'
            and (F.ReglePar<>'Avoir' or F.ReglePar is null)
            group by R.NumPF
            having count(F.Reabon)>2";
	    $res = mysql_load_balanced_query($viewCedric);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

	    $upCedric = "UPDATE "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxReabo_DateFacture, "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo
            SET
            RecapCommerciauxReabo_DateFacture.TypeRequete = 'Reabo3+'
            WHERE RecapCommerciauxReabo_DateFacture.NumPF = cedric_tempo.NumPF";
	    $res = mysql_load_balanced_query($upCedric);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

	    $dropCedric = "DROP TEMPORARY TABLE IF EXISTS "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo";
	    $res = mysql_load_balanced_query($dropCedric);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

	    $viewCedric2 = "CREATE TEMPORARY TABLE "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo AS
            Select R.NumPF
            from Facture F inner join "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxReabo_DateFacture R
            on F.RefFiche=R.RefFiche
            where DATE_FORMAT(F.DateDebAbon, '%Y-%m') <= DATE_FORMAT(DATE_ADD(concat(R.Mois,'-15'), INTERVAL 6 MONTH), '%Y-%m')
            and DATE_FORMAT(F.DateDebAbon, '%Y-%m') >= DATE_FORMAT(DATE_ADD(concat(R.Mois,'-15'), INTERVAL -27 MONTH), '%Y-%m')
            and F.ValidDirCom is not null
            and F.Reabon='Réabo'
            and (F.ReglePar<>'Avoir' or F.ReglePar is null)
            group by R.NumPF
            having count(F.Reabon)=2";
	    $res = mysql_load_balanced_query($viewCedric2);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

	    $upCedric2 = "UPDATE "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxReabo_DateFacture, "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo
            SET
            RecapCommerciauxReabo_DateFacture.TypeRequete = 'Reabo2'
            WHERE RecapCommerciauxReabo_DateFacture.NumPF = cedric_tempo.NumPF";
	    $res = mysql_load_balanced_query($upCedric2);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

	    $dropCedric2 = "DROP TEMPORARY TABLE IF EXISTS "  . Application::getContextBean()->getPrefixDatabaseData() . ".cedric_tempo";;
	    $res = mysql_load_balanced_query($dropCedric2);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

	    $viewCedric3 = "UPDATE "  . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxReabo_DateFacture
            SET
            RecapCommerciauxReabo_DateFacture.TypeRequete = 'Reabo1'
            WHERE RecapCommerciauxReabo_DateFacture.TypeRequete = 'Reabo'";

	    $res = mysql_load_balanced_query($viewCedric3);
	    if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}
	}

	private function RecapCommerciauxAbo_DateFacture(){
		if(!($this->table_Exist("RecapCommerciauxAbo_DateFacture"))){
			$sql = 'CREATE TABLE ' . Application::getContextBean()->getPrefixDatabaseData() . '.RecapCommerciauxAbo_DateFacture'.$this->getCreateTable_RecapCommerciaux();
			$res = mysql_load_balanced_query($sql);
			if(!$res){
				$this->err_msg.=mysql_error().'<br />';
			}
		}
		$this->clearTable("RecapCommerciauxAbo_DateFacture");
		$this->_results = $this->getRecapCommerciauxAbo_DateFacture();
		$count = count($this->_results);
		$sql = 'INSERT INTO ' . Application::getContextBean()->getPrefixDatabaseData() . '.RecapCommerciauxAbo_DateFacture'.$this->table_fields;
		$sql.= $this->getSelectValues($count);
		$res = mysql_load_balanced_query($sql);
		if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}
	}

	private function RecapCommerciaux_DateFacture(){
		if(!($this->table_Exist("RecapCommerciaux_DateFacture"))){
			$sql = 'CREATE TABLE ' . Application::getContextBean()->getPrefixDatabaseData() . '.RecapCommerciaux_DateFacture'.$this->getCreateTable_RecapCommerciaux();
			$res = mysql_load_balanced_query($sql);
			if(!$res){
				$this->err_msg.=mysql_error().'<br />';
			}
		}
		$this->clearTable("RecapCommerciaux_DateFacture");
		$this->_results = $this->getRecapCommerciaux_DateFacture();
		$count = count($this->_results);
		$sql = 'INSERT INTO ' . Application::getContextBean()->getPrefixDatabaseData() . '.RecapCommerciaux_DateFacture'.$this->table_fields;
		$sql.= $this->getSelectValues($count);
		$res = mysql_load_balanced_query($sql);
		if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}
	}

	/**
	 * Following get-functions select required data for the "Tables"
	 * The data is selected from table Facture
	 * The "Tables":
	 * 1. RecapCommerciauxNonReabo_DateFacture
	 * 2. RecapCommerciauxReaboNonFacture_DateFacture
	 * 3. RecapCommerciauxAboNonFacture_DateFacture
	 * 4. RecapCommerciauxReaboAFaire_DateFacture
	 * 5. RecapCommerciauxReabo_DateFacture
   	 * 6. RecapCommerciauxAbo_DateFacture
	 * 7. RecapCommerciaux_DateFacture
	 */
	private function getRecapCommerciauxNonReabo_DateFacture( ){
		$sql = "SELECT DISTINCT
                    DateFinAbon AS DateFAStats,
                    DATE_FORMAT(DateFinAbon,'%Y-%m') AS Mois,
                    '' AS DateDebAbo,
                    '' AS DateFacturation,
                    Facture.NonReaboAssoCom AS Commercial,
                    0 AS PrixAbo,
                    0 AS PrixRecupAbo,
                    0 AS PrixReabo,
                    Prix*(100-Remise)/100 AS PrixNonReabo,
                    0 AS PrixNonReaboNC,
                    Facture.NumPF,
                    Facture.RefFiche,
                    Facture.NdeFacture,
                    Facture.NomSocieteAbon,
                    Facture.Reabon,
                    Facture.EuroDolar,
                    Facture.NonReabo,
                    0 AS PrixReaboN,
                    0 AS Type,
                    0 AS DeltaReabo,
                    'Non Réabo' AS TypeRequete,
                    ExclusObjectif,
                    If(CoeffPubpack is null,0,CoeffPubpack) AS CoeffPubpack2,
                    0 AS PrixPubAbo,
                    0 AS PrixPubReabo,
                    PrixPub*(100-RemisePub)/100 AS PrixPubNonReabo,
                    Facture.IdFactureEquipe,
                    Annonceurs.ExclusObjectifParContenu
                FROM
                    (
                        " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
                            INNER JOIN (
                                        SELECT
                                            Facture.RefFiche,
                                            Max(Facture.DateFinAbon) AS MaxDeDateFinAbon,
                                            Max(Facture.NumPF) AS MaxDeNumPF
                                        FROM
                                            " . Application::getContextBean()->getPrefixDatabaseData() . ".Facture
                                        WHERE
                                            Facture.Prix>0 AND Facture.DateFA<>0
                                            AND (Facture.ReglePar <> 'Avoir' OR Facture.ReglePar is null)
                                            AND Reabon <> 'RecupAbo'
                                        GROUP BY
                                            Facture.RefFiche
                                        ) as RecapCommerciauxReaboAFaire_1
                                ON
                                    Annonceurs.RefFiche = RecapCommerciauxReaboAFaire_1.RefFiche
                    )
                    INNER JOIN
                    (
                    " . Application::getContextBean()->getPrefixDatabaseData() . ".Facture left JOIN " . Application::getContextBean()->getPrefixDatabaseData() . ".CoeffPubPack ON Facture.ZoneGeoAboID = CoeffPubPack.ZoneGeoID AND Facture.NbProd = CoeffPubPack.Pack
                    )
                     ON RecapCommerciauxReaboAFaire_1.MaxDeNumPF = Facture.NumPF
                WHERE
                    DateFinAbon>='2009-01-01'
                    AND Facture.RefFiche=RecapCommerciauxReaboAFaire_1.RefFiche
                    AND Facture.NonReabo Like 'NonReabo%';";

		$res = mysql_load_balanced_query($sql);
		if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

		$results = array();
		while($rows = mysql_fetch_array($res)){
			$results[] = $rows;
		}
		return $results;
	}

	private function getRecapCommerciauxReaboNonFacture_DateFacture(){
		$sql = "	SELECT
						DISTINCT Facture.AFacture AS DateFAStats,
						DATE_FORMAT(AFacture,'%Y-%m') AS Mois,
						'' AS DateDebAbo,
						'' AS DateFacturation,
						Facture.AssoCom AS Commercial,
						0 AS PrixAbo,
						0 AS PrixRecupAbo,
						0 AS PrixReabo,
						0 AS PrixNonReabo,
						0 AS PrixNonReaboNC,
						Facture.NumPF,
						Facture.RefFiche,
						Facture.NdeFacture,
						Facture.NomSocieteAbon,
						Facture.Reabon,
						Facture.EuroDolar,
						Facture.NonReabo,
						Prix*(100-Remise)/100 AS PrixReaboN,
						1 AS Type,
						Facture.CASuppReabo AS DeltaReabo,
						If(reabon='Réabo', 'Reabo fait non facturé', If(reabon='Rébo2ans', 'Reabo2ans fait non facturé', reabon)) AS TypeRequete,
                        ExclusObjectif,
						If(CoeffPubpack is null,0,CoeffPubpack) AS CoeffPubpack2,
						0 AS PrixPubAbo,
						((PrixPub*(100-RemisePub))/100)+PrixAutre AS PrixPubReabo,
						0 AS PrixPubNonReabo,
						Facture.IdFactureEquipe,
						Annonceurs.ExclusObjectifParContenu
					FROM
						" . Application::getContextBean()->getPrefixDatabaseData() . ".Facture
					INNER JOIN "  . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs ON Annonceurs.RefFiche = Facture.RefFiche
					LEFT JOIN
						" . Application::getContextBean()->getPrefixDatabaseData() . ".CoeffPubPack ON (Facture.ZoneGeoAboID = CoeffPubPack.ZoneGeoID)
						AND (Facture.NbProd = CoeffPubPack.Pack)
					WHERE
						(((Facture.AFacture)>='2010-01-01' and
            Facture.DateFA is not null and Facture.DateFA <> '')
						AND ((Facture.NdeFacture) Is Null
						Or (Facture.NdeFacture) Like ''
						Or (Facture.NdeFacture) Like '0')
						AND ((Facture.Reabon) LIKE 'Réabo%'))
				";
		$res = mysql_load_balanced_query($sql);
		if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

		$results = array();
		while($rows = mysql_fetch_array($res)){
			$results[] = $rows;
		}
		return $results;
	}

	private function getRecapCommerciauxAboNonFacture_DateFacture(){
		// http://trac.popfactory.fr/directindustry.com/ticket/4693
		$sql = "
			SELECT DISTINCT
				Facture.AFacture AS DateFAStats,
				DATE_FORMAT(AFacture,'%Y-%m') AS Mois,
				'' AS DateDebAbo,
				'' AS DateFacturation,
				Facture.AssoCom AS Commercial,
				If(reabon='Abo' or reabon='Abo2ans',Prix*(100-Remise)/100,0)+If(reabon='Avenant',Prix*(100-Remise)/100-PreviousInvoiceAmount,0)+If(reabon='FA',Prix*(100-Remise)/100,0)+If(reabon='FA6mois',Prix*(100-Remise)/100,0)+If(reabon='EssaiPayant',Prix*(100-Remise)/100,0) AS PrixAbo,
				If(reabon='RécupAbo',1*(Prix*(100-Remise)/100),0) AS PrixRecupAbo, If(reabon='Réabo' or reabon='Réabo2ans',Prix*(100-Remise)/100-PreviousInvoiceAmount,0) AS PrixReabo,
				0 AS PrixNonReabo,
				0 AS PrixNonReaboNC,
				Facture.NumPF,
				Facture.RefFiche,
				Facture.NdeFacture,
				Facture.NomSocieteAbon,
				Facture.Reabon,
				Facture.EuroDolar,
				Facture.NonReabo,
				0 AS PrixReaboN,
				0 AS Type,
				0 AS DeltaReabo,
				If(reabon='Abo', 'Abo fait non facturé', If(reabon='Abo2ans', 'Abo2ans fait non facturé', reabon)) AS TypeRequete,
                ExclusObjectif,
				If(CoeffPubpack is null,0,CoeffPubpack) AS CoeffPubpack2, ((PrixPub*(100-RemisePub))/100)+PrixAutre AS PrixPubAbo, 0 AS PrixPubReabo,
				0 AS PrixPubNonReabo,
				Facture.IdFactureEquipe,
				Annonceurs.ExclusObjectifParContenu
			FROM
				" . Application::getContextBean()->getPrefixDatabaseData() . ".Facture
				INNER JOIN "  . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs ON Annonceurs.RefFiche = Facture.RefFiche
				LEFT JOIN " . Application::getContextBean()->getPrefixDatabaseData() . ".CoeffPubPack ON (Facture.NbProd = CoeffPubPack.Pack) AND (Facture.ZoneGeoAboID = CoeffPubPack.ZoneGeoID)
			WHERE
				(((Facture.AFacture)>='2010-01-01' and
        Facture.DateFA is not null and Facture.DateFA <> '') AND ((Facture.NdeFacture) Is Null Or (Facture.NdeFacture) Like '' Or (Facture.NdeFacture) Like '0') AND ((Facture.Reabon) Not Like 'Réabo%' or (Facture.Reabon) is null))
			";
		$res = mysql_load_balanced_query($sql);
		if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

		$results = array();
		while($rows = mysql_fetch_array($res)){
			$results[] = $rows;
		}
		return $results;
	}

	private function getRecapCommerciauxReaboAFaire_DateFacture(){


		 $sql="
		 	SELECT DISTINCT
    			DateFinAbon AS DateFAStats,
			    DATE_FORMAT(DateFinAbon,'%Y-%m') AS Mois,
			    Facture.DateDebAbon AS DateDebAbo,
			    Facture.DateFacture AS DateFacturation,
			    Annonceurs.AssoComFr AS Commercial,
			    0 AS PrixAbo,
			    0 AS PrixRecupAbo,
			    0 AS PrixReabo,
			    Prix*(100-Remise)/100 AS PrixNonReabo,
			    0 AS PrixNonReaboNC,
			    Facture.NumPF,
			    Facture.RefFiche,
			    Facture.NdeFacture,
			    Facture.NomSocieteAbon,
			    Facture.Reabon,
			    Facture.EuroDolar,
			    Facture.NonReabo,
			    0 AS PrixReaboN,
			    0 AS Type,
			    0 AS DeltaReabo,
			    'Réabo à faire avant le 25' AS TypeRequete,
                ExclusObjectif,
			    If(CoeffPubpack is null,0,CoeffPubpack) AS CoeffPubpack2,
			    0 AS PrixPubAbo,
			    0 AS PrixPubReabo,
			    PrixPub*(100-RemisePub)/100 AS PrixPubNonReabo,
			    Facture.IdFactureEquipe,
			    Annonceurs.ExclusObjectifParContenu
		    FROM
		        (" . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
		        INNER JOIN
		            (SELECT Facture.RefFiche,
		            Max(Facture.DateFinAbon) AS MaxDeDateFinAbon,
		            Max(Facture.NdeFacture) AS MaxDeNdeFacture
		            FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Facture
		            WHERE
		                (((Facture.Prix)>0) AND ((Facture.DateFA)<>0)) AND
		                (Facture.Reabon <> 'Avenant' OR Facture.DateDebAbon <= '2012-07-01')
                        AND Facture.Reabon <> 'Pub'
		                GROUP BY Facture.RefFiche) as RecapCommerciauxReaboAFaire_1
		            ON Annonceurs.RefFiche = RecapCommerciauxReaboAFaire_1.RefFiche)
		        INNER JOIN
		            ( " . Application::getContextBean()->getPrefixDatabaseData() . ".Facture left JOIN " . Application::getContextBean()->getPrefixDatabaseData() . ".CoeffPubPack ON Facture.ZoneGeoAboID = CoeffPubPack.ZoneGeoID AND Facture.NbProd = CoeffPubPack.Pack )
		            ON " . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxReaboAFaire_1.MaxDeNdeFacture = Facture.NdeFacture
		    WHERE
		        DateFinAbon>='2009-01-01'
		        AND Facture.RefFiche=RecapCommerciauxReaboAFaire_1.RefFiche
		        AND ((
		          Facture.NonReabo Not Like 'NonPaiement' And Facture.NonReabo Not Like 'AnnulationFacture' And Facture.NonReabo Not Like 'RefusFacture' And Facture.NonReabo Not Like 'NonReabo%')
		          or Facture.NonReabo is null)
		        AND Facture.RefFiche not in
		            (
		            SELECT DISTINCT Facture.RefFiche
		            FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Facture LEFT JOIN " . Application::getContextBean()->getPrefixDatabaseData() . ".CoeffPubPack ON (Facture.ZoneGeoAboID = CoeffPubPack.ZoneGeoID) AND (Facture.NbProd = CoeffPubPack.Pack)
		            WHERE (((Facture.AFacture)>='2010-01-01' and
                Facture.DateFA is not null and Facture.DateFA <> '')
		                AND ((Facture.NdeFacture) Is Null
		                  Or (Facture.NdeFacture) Like ''
                         Or (Facture.NdeFacture) Like '0')
                        AND (Facture.Reabon='Réabo' OR Facture.Reabon='Réabo2ans'))
            ) and Facture.Reabon<>'EssaiPayant';";

		 $res = mysql_load_balanced_query($sql);
		if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

		$results = array();
		while($rows = mysql_fetch_array($res)){
			$results[] = $rows;
		}
		return $results;
	}

	private function getRecapCommerciauxReabo_DateFacture(){
		$sql = "	SELECT
						DISTINCT Facture.DateFacture AS DateFAStats,
						DATE_FORMAT(DateFacture,'%Y-%m') AS Mois,
						'' AS DateDebAbo,
						'' AS DateFacturation,
						Facture.AssoCom AS Commercial,
						0 AS PrixAbo,
						0 AS PrixRecupAbo,
						0 AS PrixReabo,
						0 AS PrixNonReabo,
						0 AS PrixNonReaboNC,
						Facture.NumPF,
						Facture.RefFiche,
						Facture.NdeFacture,
						Facture.NomSocieteAbon,
						Facture.Reabon,
						Facture.EuroDolar,
						Facture.NonReabo,
						Prix*(100-Remise)/100 AS PrixReaboN,
						1 AS Type,
						Facture.CASuppReabo AS DeltaReabo,
						If(reabon='Réabo2ans','Reabo2ans','Reabo') AS TypeRequete,
                        ExclusObjectif,
						If(CoeffPubpack is null,0,CoeffPubpack) AS CoeffPubpack2,
						0 AS PrixPubAbo,
						((PrixPub*(100-RemisePub))/100)+PrixAutre AS PrixPubReabo,
						0 AS PrixPubNonReabo,
						Facture.IdFactureEquipe,
						Annonceurs.ExclusObjectifParContenu
					FROM
						" . Application::getContextBean()->getPrefixDatabaseData() . ".Facture
					INNER JOIN "  . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs ON Annonceurs.RefFiche = Facture.RefFiche
					LEFT JOIN
						" . Application::getContextBean()->getPrefixDatabaseData() . ".CoeffPubPack
							ON (Facture.ZoneGeoAboID = CoeffPubPack.ZoneGeoID)
								AND (Facture.NbProd = CoeffPubPack.Pack)
					WHERE
						Facture.DateFacture>='2010-01-01'
						AND ( Facture.Reabon='Réabo' or Facture.Reabon='Réabo2ans' );
				";
		$res = mysql_load_balanced_query($sql);
		if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

		$results = array();
		while($rows = mysql_fetch_array($res)){
			$results[] = $rows;
		}
		return $results;
	}

	private function getRecapCommerciauxAbo_DateFacture(){
		// http://trac.popfactory.fr/directindustry.com/ticket/4693
		$sql = "
			SELECT DISTINCT
				Facture.DateFacture AS DateFAStats,
                DATE_FORMAT(DateFacture,'%Y-%m') AS Mois,
                '' AS DateDebAbo,
                '' AS DateFacturation,
                Facture.AssoCom AS Commercial,
                If(reabon='Abo' or reabon='Abo2ans' or reabon='Pub',Prix*(100-Remise)/100,0)+If(reabon='Avenant',Prix*(100-Remise)/100-PreviousInvoiceAmount,0)+If(reabon='EssaiPayant',Prix*(100-Remise)/100,0)+If(reabon='FA',Prix*(100-Remise)/100,0)+If(reabon='FA6mois',Prix*(100-Remise)/100,0) AS PrixAbo,
                If(reabon='RécupAbo',1*(Prix*(100-Remise)/100),0) AS PrixRecupAbo, If(reabon='Réabo' or reabon='Réabo2ans',Prix*(100-Remise)/100-PreviousInvoiceAmount,0) AS PrixReabo,
                0 AS PrixNonReabo,
                0 AS PrixNonReaboNC,
                Facture.NumPF,
                Facture.RefFiche,
                Facture.NdeFacture,
                Facture.NomSocieteAbon,
                Facture.Reabon,
                Facture.EuroDolar,
                Facture.NonReabo,
                0 AS PrixReaboN,
                0 AS Type,
                0 AS DeltaReabo,
                If(reabon='RécupAbo','RécupAbo',If(reabon='EssaiPayant','EssaiPayant',If(reabon='Abo2ans','Abo2ans','Abo'))) AS TypeRequete,
                ExclusObjectif,
                If(CoeffPubpack is null,0,CoeffPubpack) AS CoeffPubpack2,
                ((PrixPub*(100-RemisePub))/100)+PrixAutre AS PrixPubAbo,
                0 AS PrixPubReabo,
                0 AS PrixPubNonReabo,
				Facture.IdFactureEquipe,
				Annonceurs.ExclusObjectifParContenu
			FROM
				" . Application::getContextBean()->getPrefixDatabaseData() . ".Facture
				INNER JOIN "  . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs ON Annonceurs.RefFiche = Facture.RefFiche
				LEFT JOIN " . Application::getContextBean()->getPrefixDatabaseData() . ".CoeffPubPack ON (Facture.NbProd = CoeffPubPack.Pack) AND (Facture.ZoneGeoAboID = CoeffPubPack.ZoneGeoID)
			WHERE
				Facture.DateFacture>='2010-01-01'
				AND (Facture.Reabon Not Like 'Réabo%' or Facture.Reabon is null)
			";
		$res = mysql_load_balanced_query($sql);
		if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

		$results = array();
		while($rows = mysql_fetch_array($res)){
			$results[] = $rows;
		}
		return $results;
	}

	private function getRecapCommerciaux_DateFacture(){
		$sql = "	SELECT
						*
					FROM
						" . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxAbo_DateFacture
					UNION
						SELECT
							*
						FROM
							" . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxReabo_DateFacture
					UNION
						SELECT
							*
						FROM
							" . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxReaboAFaire_DateFacture
					UNION
						SELECT
							*
						FROM
							" . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxAboNonFacture_DateFacture
					UNION
						SELECT
							*
						FROM
							" . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxReaboNonFacture_DateFacture
					UNION
						SELECT
							*
						FROM
							" . Application::getContextBean()->getPrefixDatabaseData() . ".RecapCommerciauxNonReabo_DateFacture
					ORDER BY
						Type,
						DateFAStats DESC;
				";
		$res = mysql_load_balanced_query($sql);
		if(!$res){
			$this->err_msg.=mysql_error().'<br />';
		}

		$results = array();
		while($rows = mysql_fetch_array($res)){
			$results[] = $rows;
		}
		return $results;
	}

	/**
	 * returns the common sql query of the select values
	 * @param int $count as the counter
	 * @return string
	 */
	private function getSelectValues($count){
		$sql .= 'VALUES ';
		foreach($this->_results as $key=>$values){
			$sql.= '('.(empty($values["DateFAStats"]) ? 'NULL' : ('"'.$values["DateFAStats"].'"')).',
							'.(empty($values["Mois"]) ? 'NULL' : ('"'.$values["Mois"].'"')).',
							'.(empty($values["DateDebAbo"]) ? 'NULL' : ('"'.mysql_real_escape_string($values["DateDebAbo"]).'"')).',
							'.(empty($values["DateFacturation"]) ? 'NULL' : ('"'.mysql_real_escape_string($values["DateFacturation"]).'"')).',
							'.(empty($values["Commercial"]) ? 'NULL' : ('"'.mysql_real_escape_string($values["Commercial"]).'"')).',
							'.($values["PrixAbo"] == NULL ? 'NULL' : $values["PrixAbo"]).',
							'.($values["PrixRecupAbo"] == NULL ? 'NULL' : $values["PrixRecupAbo"]).',
							'.($values["PrixReabo"] == NULL ? 'NULL' : $values["PrixReabo"]).',
							'.($values["PrixNonReabo"] == NULL ? 'NULL' : $values["PrixNonReabo"]).',
							'.($values["PrixNonReaboNC"] == NULL ? 'NULL' : $values["PrixNonReaboNC"]).',
							'.($values["NumPF"] == NULL ? 'NULL' : $values["NumPF"]).',
							'.($values["RefFiche"] == NULL ? 'NULL' : $values["RefFiche"]).',
							'.($values["NdeFacture"] == NULL ? 'NULL' : $values["NdeFacture"]).',
							'.(empty($values["NomSocieteAbon"]) ? 'NULL' : ('"'.mysql_real_escape_string($values["NomSocieteAbon"]).'"')).',
							'.(empty($values["Reabon"]) ? 'NULL' : ('"'.mysql_real_escape_string($values["Reabon"]).'"')).',
							'.(empty($values["EuroDolar"]) ? 'NULL' : ('"'.mysql_real_escape_string($values["EuroDolar"]).'"')).',
							'.(empty($values["NonReabo"]) ? 'NULL' : ('"'.mysql_real_escape_string($values["NonReabo"]).'"')).',
							'.($values["PrixReaboN"] == NULL ? 'NULL' : $values["PrixReaboN"]).',
							'.($values["Type"] == NULL ? 'NULL' : $values["Type"]).',
							'.($values["DeltaReabo"] == NULL ? 'NULL' : $values["DeltaReabo"]).',
							'.(empty($values["TypeRequete"]) ? 'NULL' : ('"'.mysql_real_escape_string($values["TypeRequete"]).'"')).',
							'.($values["ExclusObjectif"] == NULL ? 'NULL' : $values["ExclusObjectif"]).',
							'.($values["CoeffPubpack2"] == NULL ? 'NULL' : $values["CoeffPubpack2"]).',
							'.($values["PrixPubAbo"] == NULL ? 'NULL' : $values["PrixPubAbo"]).',
							'.($values["PrixPubReabo"] == NULL ? 'NULL' : $values["PrixPubReabo"]).',
							'.($values["PrixPubNonReabo"] == NULL ? 'NULL' : $values["PrixPubNonReabo"]). ',
							'.($values["IdFactureEquipe"] == NULL ? 'NULL' : $values["IdFactureEquipe"]). ',
							'.($values["ExclusObjectifParContenu"] == NULL ? 'NULL' : $values["ExclusObjectifParContenu"]). '
						) ';

			if($count > 1){
				$sql.= ', ';
			}
			$count--;
		}
		return $sql;
	}


	private function setCreateTable_RecapCommerciaux (){
		$this->createTable_fieldsRecapCommerciaux = "(
									`DateFAStats` DATETIME NULL DEFAULT NULL,
									`Mois` VARCHAR( 255 ) NULL DEFAULT NULL,
									`DateDebAbo` DATETIME NULL DEFAULT NULL,
									`DateFacturation` DATETIME NULL DEFAULT NULL,
									`Commercial` VARCHAR( 255 ) NULL DEFAULT NULL,
									`PrixAbo` DOUBLE NULL DEFAULT '0.00',
									`PrixRecupAbo` DOUBLE NULL DEFAULT '0.00',
									`PrixReabo` DOUBLE NULL DEFAULT '0.00',
									`PrixNonReabo` DOUBLE NULL DEFAULT NULL,
									`PrixNonReaboNC` DOUBLE NULL DEFAULT NULL,
									`NumPF` INT NULL DEFAULT NULL,
									`RefFiche` INT NULL DEFAULT NULL,
									`NdeFacture` INT NULL DEFAULT NULL,
									`NomSocieteAbon` VARCHAR( 255 ) NULL DEFAULT NULL,
									`Reabon` VARCHAR( 255 ) NULL DEFAULT NULL,
									`EuroDolar` VARCHAR( 255 ) NULL DEFAULT NULL,
									`NonReabo` VARCHAR( 255 ) NULL DEFAULT NULL,
									`PrixReaboN` DOUBLE NULL DEFAULT '0.00',
									`Type` INT NULL DEFAULT NULL,
									`DeltaReabo` DOUBLE NULL DEFAULT '0.00',
									`TypeRequete` VARCHAR( 255 ) NULL DEFAULT NULL,
                                    `ExclusObjectif` TINYINT( 1 ) NOT NULL DEFAULT 0,
									`CoeffPubpack2` DOUBLE NULL DEFAULT '0.0000000',
									`PrixPubAbo` DOUBLE NULL DEFAULT '0.00',
									`PrixPubReabo` DOUBLE NULL DEFAULT '0.00',
									`PrixPubNonReabo` DOUBLE NULL DEFAULT '0.00',
									`IdFactureEquipe` tinyint(3) DEFAULT NULL,
									`ExclusObjectifParContenu` tinyint(1) NOT NULL DEFAULT '0' COMMENT '-1: si cette société est à  exclure de l''objectif commercial',
								) ";
	}

	private function getCreateTable_RecapCommerciaux (){
		return $this->createTable_fieldsRecapCommerciaux;
	}

/**
	 * sets the fields of the tables
	 */
	private function setTableFields(){
		$this->table_fields = '	(	DateFAStats,
									Mois,
									DateDebAbo,
									DateFacturation,
									Commercial,
									PrixAbo,
									PrixRecupAbo,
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
									PrixReaboN,
									Type,
									DeltaReabo,
									TypeRequete,
                                    ExclusObjectif,
									CoeffPubpack2,
									PrixPubAbo,
									PrixPubReabo,
									PrixPubNonReabo,
									IdFactureEquipe,
									ExclusObjectifParContenu) ';
	}

    /**
     * Met à jour le champ "TypeRequete" pour les sociétés exclues du récap commercial.
     *
     * @return void
     */
    private function _updateTypeRequeteFieldForExcludedCompanyPerContent()
    {
        $sql = 'UPDATE '  . Application::getContextBean()->getPrefixDatabaseData() . '.RecapCommerciauxReaboAFaire_DateFacture
                SET TypeRequete = \'Reabo ExclusObjectifParContenu\'
                WHERE ExclusObjectifParContenu = -1;';
        $res = mysql_load_balanced_query($sql);
        if(!$res){
            $this->err_msg .= mysql_error().'<br />';
        }

        $sql2 = 'UPDATE '  . Application::getContextBean()->getPrefixDatabaseData() . '.RecapCommerciauxNonReabo_DateFacture
                 SET TypeRequete = \'Non Reabo ExclusObjectifParContenu\'
                 WHERE ExclusObjectifParContenu = -1;';
        $res2 = mysql_load_balanced_query($sql2);
        if(!$res2){
            $this->err_msg .= mysql_error().'<br />';
        }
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
	 * check if table exist
	 * @param string $tableName
	 */
	private function table_Exist($tableName){
		if (mysql_load_balanced_query("SELECT 1 FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".".$tableName." LIMIT 1")) {
			return true;
		}
		else {
			return false;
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
