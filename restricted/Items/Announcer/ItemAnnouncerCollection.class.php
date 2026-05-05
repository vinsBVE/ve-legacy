<?php
include_once(Application::getPathBeginning()."/restricted/Items/Abstract/AbstractItemCollection.class.php");
class ItemAnnouncerCollection extends AbstractItemCollection {

	/**
	 * This function performs a retrieval of Annonceur records that has not been updated for
	 *  at least 6 months.
	 * Sites are ranked from class GooglePageRank.  To avoid being blacklisted from requesting many times,
	 * 	a sleep delay is required.
	 * A new ItemAnnouncer object is created for each Announcer retrieved and then added into the collection.
	 * @param int timeDelay the time used for delaying page rank requests from Google
	 * @param int limit the total number of records to be updated
	 */
	public function getAnnouncersWithPRUpdate($timeDelay){
		global $SITE_LABEL;
		$googlePR = new GooglePageRank();
		$results = array();

		$query ="
			SELECT
				da.SiteWeb AS SiteWeb,
				da.RefFiche AS ID
		 	FROM
				" . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs da
		 	WHERE
				da.LastPRUpdate <= '".date("Y-m-d", strtotime("-6 Months") )."'
				AND da.SiteWeb LIKE '%.%'
			HAVING CHAR_LENGTH(da.SiteWeb) > 4
		 	ORDER BY
				(da.PR IS NULL OR da.PR = 0) DESC,
				 da.PublicationWeb = -1 DESC,
				 da.StatuCom = 'Abonné' DESC
		 	LIMIT 300
		";
		$queryResult = self::query($query);

		while($row = mysql_fetch_assoc($queryResult) ){
			$site = $row["SiteWeb"];
			$pr = trim($googlePR->getPR($site) );
			echo("Soc: ".$row["ID"]." - Site: ".$site." - PR: ".$pr."\n");

			//if page has no ranking value, set it to null
			if(empty($pr) && $pr != "0" ){
				$this->addItem(new ItemAnnouncer(array('RefFiche'=>$row["ID"], 'PR' => "null") ) );
			}
			else{
				$this->addItem(new ItemAnnouncer(array('RefFiche'=>$row["ID"], 'PR' => $pr) ) );
			}
			sleep($timeDelay);
		}

	}

	/**
	 * This function performs an update to the database the page rank values of Annonceur records.
	 * Updates are done in batches corresponding to page rank values.
	 */
	public function saveAnnouncersPR(){
		global $SITE_LABEL;
		$logFile = new GestionLog();
		$logFile->init('/PageRank/LastPRUpdate_'.date('Y-m-d').'.log', 'Daily', 'a');

		$items = $this->getItemsSortedByPageRankValue();
		$pageRanks = array( "null" => "NULL", 0 => '0', 1 => '1', 2 => '2', 3 => '3',
							4 => '4', 5 => '5', 6 => '6', 7 => '7', 8 => '8', 9 => '9');

		foreach($pageRanks as $prIndex => $prValue){
			$inValues = array();
			$whereCondition = false;
			$setValue = false;
			if(!empty($items[$prIndex]) ){
				foreach($items[$prIndex] as $item){
					$inValues[] = $item->getAnnouncerID();
				}
				$whereCondition = "da.RefFiche IN ('".implode("','", $inValues)."')";
				$setValue = $prValue;

				$query = 	"
					UPDATE
						" . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs AS da
					SET
						da.PR = ".$setValue.",
						da.LastPRUpdate = NOW()
					WHERE
						".$whereCondition."
				";
				$queryResult = self::query($query);
				$query = preg_replace("/\s+/"," ",$query);
				$logFile->write(date('Y-m-d H:i:s')." ".basename(__FILE__)."\n Query: ".$query."\n");
			}
		}

	}

	/**
	 * This method retrieves the Announcer items and then sorts it according to its page rank value
	 * @return array sortedItems the items sorted by page rank
	 */
	public function getItemsSortedByPageRankValue(){
		$sortedItems = array();
		foreach($this->getItems() as $item){
			$sortedItems[$item->getAnnouncerPageRank()][] = $item;
		}
		return $sortedItems;
	}

	//Annonceurs en "RAPPEL" à passer en "AVerifier" ou "Atraiter"
	public function updateRecalledAnnouncers(){
		//Atraiter (les colonnes vides sont les critères qui nous permettent de distinguer
		//les annonceurs "Atraiter" des "AVerifier"
		self::query("
			UPDATE " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
			SET StatutsDappel = 'Atraiter'
			WHERE StatutsDappel = 'Rappel'
				AND DATEDIFF(CURDATE(),RappelActivatedDate) >= 30
				AND (
						( A.Nom4 IS NULL OR A.Nom4 = '' )
						OR ( A.Email IS NULL OR A.Email = '' )
						OR ( A.Telephone4 IS NULL OR A.Telephone4 = '' )
     					OR ConfirResCom IS NULL
					)
		");
		echo "Updated ".mysql_affected_rows()." announcer(s) Atraiter.";

		//Tous les autres : AVerifier
		self::query("
			UPDATE " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
			SET StatutsDappel = 'AVerifier'
			WHERE StatutsDappel = 'Rappel'
				AND DATEDIFF(CURDATE(),RappelActivatedDate) >= 30
		");
		echo "Updated ".mysql_affected_rows()." announcer(s) AVerifier.";
	}

}
?>
