<?php
/*
 * This class allows manipulating a collection of objects from the business logic layer 
 * 
 * Business logic layer, also know as domain layer, is where the applicative logic resides in a project.
 */

include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItemCollection.class.php');
include_once(Application::getPathBeginning().'/restricted/Items/Visitor/ItemVisitor.class.php');
include_once(Application::getPathBeginning()."/scripts/UpCountry.fun.php");

class ItemVisitorCollection extends AbstractItemCollection {
	
    /*
     * Fills this collection with ItemVisitor objects
     * @param $additionalData contains extra field details
     */
	public function obtainVisiteurDetails($listVisitorID, & $additionalData) {
			
		$sql = "
				SELECT
						ID,
						Email,
						Langue,
						Localisation,
						Service,
						Effectif
				FROM
						Visiteur
				WHERE
						MailingAllow = '1'
						AND Exclusion = '0'
						AND Localisation > 0
						AND Nom != ''
						AND Nom IS NOT NULL
						AND LENGTH(TRIM(Visiteur.Nom)) > 0
						AND LENGTH(TRIM(Visiteur.Email)) > 7						
						AND ID IN (".implode(', ',$listVisitorID).")
				";
		
        $res = self::query($sql);
        while($row = mysql_fetch_assoc($res)) {
        	
        	$email = trim($row['Email']);
        	$zonegeo = UpCountry($row["Localisation"]);
        	
        	$additionalData[$email]['ID'] 			= $row['ID'];
        	$additionalData[$email]['Langue'] 		= $row['Langue'];
        	$additionalData[$email]['Localisation'] = $row['Localisation'];
        	$additionalData[$email]['Service'] 		= $row['Service'];
        	$additionalData[$email]['Effectif'] 	= $row['Effectif'];
        	$additionalData[$email]['ZoneGeo'] 		= "#".join("#",$zonegeo)."#";
        	
        	$return = true;

        }
        return $return;	
	}
	
	/**
	 * getLastVisitors() returns the last $limit visitors who has viewed the company $companyID stand
	 * @param int $companyID
	 * @param int $limit
	 * @return Collection
	 */
	public function getLastVisitors($companyID,$limit,$endDate=''){
		global $SITE_ID;
		if( $endDate != '' ){
			$endDate = " AND visit.DateVisite < '".$endDate."' ";
		}
		$query = self::query("
				SELECT
					visitor.ID,
					visitor.Societe,
					visitor.WebSociete,
					visitor.Pays
				FROM ".LibTableVisite::getNomTableVisite($companyID,$SITE_ID)." visit
				INNER JOIN ".$SITE_ID.".Visiteur visitor ON visit.Visiteur = visitor.ID
				WHERE 
					visit.Societe = ".$companyID."
				AND
					visitor.WebSociete <> ''
				AND 
					visitor.Societe <> ''
				".$endDate."
				GROUP BY visit.Visiteur
				ORDER BY visit.DateVisite DESC
				LIMIT 0, ".$limit."
		");
		while( $info = mysql_fetch_assoc($query) ){
			$this->addItem(new ItemVisitor($info));
		}
		return $this->getItems();
	}
	
	public function getVisitorByHighestVisit(){
		$listVisitor = array();
		$visitors = array();
		for($i=0;$i<10;$i++){
			$tableVisites = LibTableVisite::getNomTableVisite($i, Application::getSiteId());
			$sql = "
        			SELECT
        					Visiteur,
        					COUNT(1) as NB 
        			FROM
        					".$tableVisites." 
        			WHERE
        					LienSortie = '' 
        			GROUP BY
        					Visiteur 
        			ORDER BY
        					NB DESC 
        			LIMIT 1;";
			$res = self::query($sql);
			while($rows = mysql_fetch_assoc($res)){
				$visitors[$rows['Visiteur']] = $rows['NB'];
			}
		}
		arsort($visitors);
		foreach($visitors as $idv => $numberOfVisit){
			$sql = "
					SELECT
						v.ID AS IDV,
						v.Prenom AS FirstName,
						v.Nom AS Name,
						vi.VisInfIp as IP,
						vi.VisInfUserAgent AS UserAgent,
						vi.DetectBy AS Detect,
						IF(
							(
								(v.Prenom = 'moteur de recherche' OR v.Prenom = '__ABUSE__')
								&& vi.DetectBy != '-'
							)
							,'confirmed','suspected'
						) AS Status
					FROM
						Visiteur v
						INNER JOIN VisitorInformation vi ON v.ID = vi.IDV
					WHERE
						v.ID = ".$idv.";";
			$res = self::query($sql);
			while($rows = mysql_fetch_assoc($res)){
				$rows['TotalVisit'] = $numberOfVisit;
				$listVisitor[$rows['IDV']] = $rows;
			}
		}
		return $listVisitor;
	}
	
	public function getVisitorSuspectedAsRobot(){
		$listVisitor = array();
		$sql = "
				SELECT
					r.IDV,
					r.IP,
					r.UAString AS UserAgent,
					v.Prenom AS FirstName,
					v.Nom AS Name,
					vi.DetectBy AS Detect,
					IF(
						(
							(v.Prenom = 'moteur de recherche' OR v.Prenom = '__ABUSE__')
							&& vi.DetectBy != '-'
						)
						,'confirmed','suspected'
					) AS Status,
					COUNT( 1 ) AS TotalVisit
				FROM
					`Robots` r
					LEFT JOIN `Visiteur` v ON v.ID = r.IDV
					LEFT JOIN `VisitorInformation` vi ON v.ID = vi.IDV
				WHERE
					v.Nom != 'userAgentOnly'
					OR ISNULL(v.Nom)
				GROUP BY
					r.UAString,
					r.IDV,
					v.Prenom,
					v.Nom
				ORDER BY
					TotalVisit DESC, r.UAString, r.IDV, r.IP
				LIMIT 0,5";//LIMIT 0,1
		$res = self::query($sql);
		while($rows = mysql_fetch_assoc($res)){
			$rows['Status'] = 'suspected';
			if(!$rows['Detect']){
				$rows['Detect'] = '-';
			}
			$listVisitor[$rows['IDV']] = $rows;
		}
		return $listVisitor;
	}
	
	public function getVisitorMarkedAsRobot(){
		$listVisitor = array();
		$sql = "
				SELECT
					v.ID as IDV,
					v.Prenom AS FirstName,
					v.Nom AS Name,
					vi.VisInfIp as IP,
					vi.VisInfUserAgent AS UserAgent,
					vi.DetectBy AS Detect
				FROM
					`Visiteur` v
					INNER JOIN `VisitorInformation` vi ON v.ID = vi.IDV
				WHERE
					v.Prenom = 'Moteur de recherche'
					AND vi.VisInfIp > 0
				ORDER BY
					IP, IDV
				LIMIT 0,5";//LIMIT 0,1
		$res = self::query($sql);
		while($rows = mysql_fetch_assoc($res)){
			$rows['TotalVisit'] = '-';
			$rows['Status'] = 'confirmed';
			$listVisitor[$rows['IDV']] = $rows;
		}
		return $listVisitor;
	}
	
	public function getSortedListSuspicousVisitor(){
		$listVisitor = array();
		$sortTotalVisit = array();
		$visitors = array_merge($this->getVisitorByHighestVisit(), $this->getVisitorSuspectedAsRobot());
		
		foreach($visitors as $index => $data){
			$sortTotalVisit[$index] = $data['TotalVisit'];
		}
		array_multisort(
			$sortTotalVisit, SORT_DESC, SORT_NUMERIC,
			$visitors
		);
		
		foreach($visitors as $index => $data){
			$listVisitor[$data['IDV']] = $data;
		}
		return $listVisitor;
	}
	
	public function getFullListRobotVisitor(){
		$listVisitor = $this->getSortedListSuspicousVisitor();
		$confirmedVisitor = $this->getVisitorMarkedAsRobot();
		
		foreach($confirmedVisitor as $idv => $data){
			$listVisitor[$idv] = $data;
		}
		
		return $listVisitor;
	}
	
	
}
?>