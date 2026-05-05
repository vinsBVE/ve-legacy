<?php
require_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItemCollection.class.php');
/*
 * This class allows manipulating a collection of objects from the business logic layer 
 * Business logic layer, also know as domain layer, is where the applicative logic resides in a project.
 * This class basically has functions to collect Stats data related to SubCategory (SousCat)
     * @author	Thin Z Aung
     * @Date	06th Oct 2009
     * @desc	This will collects the Traffic Stats related to SousCat
     * 			Fills this collection with $additionalData array
     * @param $additionalData mixed this is to put extra columns values inside this array
     */
class ItemSubCategoryStatsCollection extends AbstractItemCollection {
	
	public function obtainTrafficSubCategoriesData(& $additionalData){
		$currDate = date("d/n/Y",strtotime("-1 month"));
		$splitDate = explode("/",$currDate);
		
		$where = array_keys($additionalData);
		$sqlStmt = "SELECT SousCatID as ID,SV.NbVisiteur as nbTraffic 
						FROM StatsVisiteurParSousCat SV 
						WHERE SV.SousCatID IN (".implode(',',$where).") 
						AND SV.Mois=".$splitDate[1]." 
						AND SV.Annee='".$splitDate[2]."'";
		
		$res = self::query($sqlStmt);
        while($row = mysql_fetch_assoc($res)) {
        	
        	$additionalData[$row['ID']]['nbTraffic'] = $row['nbTraffic'] ;
        	$returned = true;
        }
        return($returned);
		
	}
	
}
?>