<?php
/*This class handles all SQL request for SalonRDV
 * Mainly we have the following functions
 * 		. search => Given the paremeters we issue a sql request base on them and return a treated result set to the view class
 * 		. update => Given the paremeters we issue a sql request that upate the database by the paremeters
 * 		. delete => Delete the RDV given by the idsalonparticipation
 * 		. add => Add a new record into SalonRDV
 * 		. getCriteriasResult => Return the result set of the criteria needed base on the type*/
class SalonRDV{

	public function __construct() {
    }
    public function search($args = array(), $sortorder = array()){
    	$select_fields = '
    					s.ID,
    					s.pays,
    					s.nom,
    					s.ville,
    					s.dateDebut,
    					s.dateFin,
    					a.NomSociete,
    					a.RefFiche,
    					a.RefPaysMM,
    					a.StatuCom,
                                        a.StatuTech,
    					a.SocPrioritaire,
    					a.AssoComFr,
    					a.MrMme4,
    					a.Nom4,
    					a.Prenom4,
    					a.PWD,
    					a.PublicationWeb,
    					sp.hall,
    					sp.stand,
    					sp.confirmOK,
    					sp.idsalonparticipation ';
    	$from_tables = 'SalonParticipation sp ';
    	$join_fields = 'LEFT JOIN Salon s ON sp.IdSalon = s.ID ';
    	$where_condition = array();
    	if(isset($args['salon'])){
    		$args['salon'] = addslashes($args['salon']);
    		$sqlc = 's.Nom LIKE \''.$args['salon'].'%\' ';
    		$where_condition['salon'] = $sqlc;
    	}
    	if(!isset($args['rdv'])){
    		$select_fields .=',sr.dateRDV,sr.heureRDV,sr.telephone,sr.commentaire ';
    		$join_fields .= 'LEFT JOIN SalonRDV sr ON sp.idsalonparticipation = sr.idsalonparticipation ';
    	}else{
    		$sqlc = 'sp.idsalonparticipation NOT IN (SELECT idsalonparticipation FROM SalonRDV) ';
    		$where_condition['rdv'] = $sqlc;
    	}
    	if(isset($args['paysSalon'])){
    		$sqlc = 's.pays = '.$args['paysSalon'];
    		$where_condition['paysSalon'] = $sqlc;
    	}
    	if(isset($args['paysSociete'])) {
    	    $sqlc = 'a.RefPaysMM = ' . $args['paysSociete'];
    	    $where_condition['paySociete'] = $sqlc;
    	}
    	if(isset($args['hall'])){
    		$sqlc = 'sp.hall = '.$args['hall'];
    		$where_condition['hall'] = $sqlc;
    	}
    	if(isset($args['dateDebut'])){
    		$sqlc = 's.dateDebut LIKE \''.$args['dateDebut'].'%\'';
    		$where_condition['dateDebut'] = $sqlc;
    	}
    	if(isset($args['nomSociete'])){
    		$sqlc = 'a.NomSociete = "'.$args['nomSociete'].'"';
    		$where_condition['nomSociete'] = $sqlc;
    	}
    	if(isset($args['refFiche'])){
    		$sqlc = 'a.RefFiche = '.$args['refFiche'];
    		$where_condition['refFiche'] = $sqlc;
    	}
   		 if(isset($args['socPrioritaire'])){
    		$sqlc = 'a.SocPrioritaire = "'.$args['socPrioritaire'].'"';
    		$where_condition['socPrioritaire'] = $sqlc;
    	}
    	if(isset($args['statucom']) && !empty($args['statucom'])){
                $statuComArgs = implode("','", $args['statucom']);
                if($statuComArgs !== 'Tous') {
                    $sqlc = 'a.StatuCom IN (\'' . $statuComArgs . '\')';
                    $where_condition['statucom'] = $sqlc;
                }
    	}
        if(isset($args['statutech']) && !empty($args['statutech'])){
                $statuTechArgs = implode("','", $args['statutech']);
                if($statuTechArgs !== 'Tous') {
                    $sqlc = 'a.StatuTech IN (\'' . $statuTechArgs . '\')';
                    $where_condition['statutech'] = $sqlc;
                }
    	}
        if(isset($args['catDef'])){
    		$sqlc = 'a.Cat = "'.$args['catDef'].'"';
    		$where_condition['catDef'] = $sqlc;
    	}
    	if(isset($args['commercial'])){
    		$sqlc = 'a.AssoComFr = "'.$args['commercial'].'"';
    		$where_condition['commercial'] = $sqlc;
    	}
   		 if(!isset($args['unique'])){
    		$join_fields.= 'RIGHT JOIN ' . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs a ON a.RefFiche = sp.refSociete ';
    	}else{
    		$join_fields.= 'LEFT JOIN ' . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs a ON a.RefFiche = sp.refSociete ';
    	}
    	$query = 'SELECT '.$select_fields.
    			 'FROM '.$from_tables.$join_fields;
    	$first = true;
    	foreach($where_condition as $key=>$condition){
    	    if(0 < count($where_condition) && $first) {
    			$query.= ' WHERE ' . $condition." ";
    			$first = false;
    	    }
    	    elseif(0 < count($where_condition) && false === $first ) {
    			$query.= "AND ".$condition." ";
    		}
    	}

    	// SORT ODER PROCESSING
   		// This is for Excel Export
   		// var keyed = new Array("Salon","Société","StatuCom","AssoCom","Contact","Hall","Stand","Date RDV","Heure RDV");
   		$ORDER_BY = " ORDER BY ";
   		$sortorderStr .= $ORDER_BY;

   		foreach($sortorder as $key=>$value)
   		{
	   		if($key == 'Salon')
	   		{
	   			$sortorderStr == $ORDER_BY?$sortorderStr:$sortorderStr.=',';
	   			$sortorderStr.='LOWER(CONCAT(CONCAT(s.nom, s.pays),s.ville)) '.$value;
	   		}

	   		if($key ==  'Société')
	   		{	$sortorderStr == $ORDER_BY?$sortorderStr:$sortorderStr.=',';
	   			$sortorderStr.='LOWER(a.NomSociete) '.$value;
	   		}

	   		if($key ==  'RefFiche')
	   		{	$sortorderStr == $ORDER_BY?$sortorderStr:$sortorderStr.=',';
	   			$sortorderStr.='LOWER(a.RefFiche) '.$value;
	   		}

			if($key == 'StatuCom')
			{
				$sortorderStr == $ORDER_BY?$sortorderStr:$sortorderStr.=',';
	   			$sortorderStr.='LOWER(CONCAT(a.StatuCom, a.SocPrioritaire)) '.$value;
			}

	   		if($key == 'AssoCom')
	   		{
	   			$sortorderStr == $ORDER_BY?$sortorderStr:$sortorderStr.=',';
	   			$sortorderStr.='LOWER(a.AssoComFr) '.$value;
	   		}

	   		if($key == 'Contact')
	   		{
	   			$sortorderStr == $ORDER_BY?$sortorderStr:$sortorderStr.=',';
	   			$sortorderStr.='LOWER(CONCAT(CONCAT(a.MrMme4,a.Nom4),
	    					a.Prenom4)) '.$value;
	   		}

	   		if($key == 'Hall')
	   		{
	   			$sortorderStr == $ORDER_BY?$sortorderStr:$sortorderStr.=',';
	   			$sortorderStr.='LOWER(sp.hall) '.$value;
	   		}

	   		if($key == 'Stand')
	   		{
	   			$sortorderStr == $ORDER_BY?$sortorderStr:$sortorderStr.=',';
	   			$sortorderStr.='LOWER(sp.stand) '.$value;
	   		}

	   		if($key == 'Date RDV')
	   		{
	   			$sortorderStr == $ORDER_BY?$sortorderStr:$sortorderStr.=',';
	   			$sortorderStr.='LOWER(sr.dateRDV) '.$value;
	   		}

	   		if($key == 'Heure RDV')
	   		{
	   			$sortorderStr == $ORDER_BY?$sortorderStr:$sortorderStr.=',';
	   			$sortorderStr.='LOWER(sr.heureRDV) '.$value;
	   		}
   		}

   		// DEFAULT VALUE (Use this because empty($sortorder) always return TRUE
   		$sortorderStr == $ORDER_BY?$query .='  ORDER BY LOWER(CONCAT(CONCAT(s.nom, s.pays),s.ville)) ASC ':$query .=$sortorderStr;

   		// END SORT

    	$res = mysql_load_balanced_query($query);

    	if(!$res)
    	die(mysql_error().$query);
    	$results = array();
    	$count = 0;
    	if(mysql_num_rows($res)>0){
    		while($row = mysql_fetch_assoc($res)){
    	 	 	$results[$count]['nom'] = $row['nom'];
    	 	 	$results[$count]['ville'] = $row['ville'];
    	 	 	$results[$count]['dateDebut'] = $row['dateDebut'];
    	 	 	$results[$count]['dateFin'] = $row['dateFin'];
    	 	 	$results[$count]['NomSociete'] = $row['NomSociete'];
    		 	$results[$count]['StatuCom'] = $row['StatuCom'];
                        $results[$count]['StatuTech'] = $row['StatuTech'];
                $results[$count]['SocPrioritaire'] = $row['SocPrioritaire'];
    		 	$results[$count]['AssoComFr'] = $row['AssoComFr'];
    		 	$results[$count]['RefFiche'] = $row['RefFiche'];
    		 	$results[$count]['MrMme4'] = $row['MrMme4'];
    		 	$results[$count]['Nom4'] = $row['Nom4'];
    		 	$results[$count]['Prenom4'] = $row['Prenom4'];
    		 	$results[$count]['hall'] = $row['hall'];
    		 	$results[$count]['stand'] = $row['stand'];
    		 	$results[$count]['paysSalon'] = $row['pays'];
    		 	$results[$count]['paysSociete'] = $row['RefPaysMM'];
    		 	$results[$count]['confirmOK'] = $row['confirmOK'];
    		 	$results[$count]['salonID'] = $row['ID'];
    		 	$results[$count]['idsalonparticipation'] = $row['idsalonparticipation'];
     	 		$results[$count]['dateRDV'] = $row['dateRDV'];
     	 		$results[$count]['heureRDV'] = $row['heureRDV'];
    	 		$results[$count]['telephone'] = $row['telephone'];
     	 		$results[$count]['commentaire'] = $row['commentaire'];
     	 		$results[$count]['PWD'] = $row['PWD'];
     	 		$results[$count]['PublicationWeb'] = $row['PublicationWeb'];
    		$count++;
    		  }
    	 }

    	 $paysArray = array();
    	 foreach($results as $keys=>$values){
    	 	if(!empty($values['paysSalon'])){
    	 	 $sql = 'SELECT C_Fr FROM common.Country WHERE ID = '.$values['paysSalon'];
    	 	 $res = mysql_load_balanced_query($sql);
    	 	 if(!$res)
    	 	 die(mysql_error().$sql);
    	 	 $row = mysql_fetch_assoc($res);
    	 	 $results[$keys]['paysSalon'] = $row['C_Fr'];
    	 	}
    	 	if(!empty($values['paysSociete'])) {
                $sql = 'SELECT C_Fr FROM common.Country WHERE ID = '.$values['paysSociete'];
                $res = mysql_load_balanced_query($sql);
                if(!$res)
                die(mysql_error().$sql);
                $row = mysql_fetch_assoc($res);
                $results[$keys]['paysSociete'] = $row['C_Fr'];
    	 	}
    	 }
    	 return $results;
    }
    public function update($args=array()){
    	$set = array();

    	$sql = 'UPDATE SalonRDV SET ';
    	if(isset($args['dateRDV'])){
    		$sql.='dateRDV ="'.$args['dateRDV'].'",';
    	}else{
    		$sql.='dateRDV = NULL,';
    	}
    	if(isset($args['heureRDV'])&&!empty($args['heureRDV'])){
    		$sql.='heureRDV ="'.$args['heureRDV'].'",';
    	}else{
    		$sql.='heureRDV = NULL,';
    	}
    	if(isset($args['telephone'])&&!empty($args['telephone'])){
    		$sql.='telephone ="'.$args['telephone'].'",';
    	}else{
    		$sql.='telephone = NULL,';
    	}
    	if(isset($args['commentaire'])&&!empty($args['commentaire'])){
    		$sql.='commentaire ="'.$args['commentaire'].'"';
    	}else{
    		$sql.='commentaire = NULL';
    	}
    	$sql.=' WHERE idsalonparticipation = '.$args['idsalonparticipation'];
  		$res = mysql_load_balanced_query($sql);
  		if(!$res)
    	die(mysql_error());
    	else
    	return true;
    }
    public function delete($idparticipation){
    	$sql = 'DELETE FROM SalonRDV WHERE idsalonparticipation = '.$idparticipation;
    	$res = mysql_load_balanced_query($sql);
  		if(!$res)
    	die(mysql_error());
    	else
    	return true;
    }
    public function add($arg){

    	$sql = "INSERT INTO SalonRDV SET ";
   		$set = array();
    	if(isset($arg['dateRDV'])&&!empty($arg['dateRDV'])){
    		$set['dateRDV'] = $arg['dateRDV'];
    	}
    	if(isset($arg['heureRDV'])&&!empty($arg['heureRDV'])){
    		$set['heureRDV'] = $arg['heureRDV'];
    	}
    	if(isset($arg['telephone'])&&!empty($arg['telephone'])){
    		$set['telephone'] = $arg['telephone'];
    	}
    	if(isset($arg['commentaire'])&&!empty($arg['commentaire'])){
    		$set['commentaire'] = $arg['commentaire'];
    	}
    	foreach($set as $key => $values){
    		$sql.= $key.' = "'.$values.'", ';
    	}
    	$sql.= 'idsalonparticipation = '.$arg['idsalonparticipation'];
    	$res = mysql_load_balanced_query($sql);
    	//echo $sql;
  		if(!$res)
    	die(mysql_error().$sql);
    	else
    	return true;
    }
    public function getCriteriasResult($type){
    	if(empty($type))
    		return false;
    	switch($type){
    		case "pays":
				$sql = "SELECT C_Fr, s.pays FROM common.Country c
						INNER JOIN Salon s ON c.ID = s.pays
						WHERE s.dateDebut > now() AND c.Level = 0
						GROUP BY c.ID
						ORDER BY C_Fr asc";
				$res = mysql_load_balanced_query($sql);
			break;
    		case 'catDef':
				$sql = "SELECT ID, CatFr FROM Cat WHERE ID NOT LIKE '-%' ORDER BY CatFr";
				$res = mysql_load_balanced_query($sql);
			break;
			case "date":
				$sql = "SELECT DISTINCT MONTH(s.dateDebut) as M, YEAR(s.dateDebut) as Y
						FROM Salon s
						WHERE s.dateDebut > now()
						ORDER BY s.dateDebut asc";
				$res = mysql_load_balanced_query($sql);
			break;
			case "commercial":
				$sql = 'SELECT ID FROM common.SignatureVE WHERE Profil LIKE "commercial%" AND IsAnActiveUser = 1 ORDER BY ID ASC';
				$res = mysql_load_balanced_query($sql);
			break;
    	}
    	return $res;
    }
}
