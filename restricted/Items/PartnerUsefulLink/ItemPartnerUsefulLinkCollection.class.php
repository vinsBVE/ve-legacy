<?php

/*
 * This class allows manipulating a collection of our partner and our link on their website  
 * 
 * Business logic layer, also know as domain layer, is where the applicative logic resides in a project.
 */

include_once (Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItemCollection.class.php');
include_once (Application::getPathBeginning().'/restricted/Items/PartnerUsefulLink/ItemPartnerUsefulLink.class.php');
include_once (Application::getPathBeginning()."/restricted/lib/LibString.class.php");

class ItemPartnerUsefulLinkCollection extends AbstractItemCollection {
	
	/*
     * get a collection of our partner and our link on their website  
     * 
     */
	public function getPartnerWithBoughtLink() {
		parent::init ();
		global $SITE_ID;
		$sql = "
                    SELECT 
                    	`N°4`,
						`Société4`,
						`LienPartP`,
						`LinkDirectionPayant`,
						`DateLastVerif`		
                    FROM
                        `LiensUtiles-".mb_strtoupper($SITE_ID, PROJECT_CHARSET)."-donnees`.`AnnonceursLiensUtiles`
                    WHERE
                        PartActifP='-1' AND LinkDirectionPayant REGEXP '((http:[/][/]|www.)([a-z]|[A-Z]|[0-9]|[/.]|[~])*)' ";
		$res = self::query( $sql );
		if ($res) {
			while ( $row = mysql_fetch_assoc ( $res ) ) {
				if(!$row ['LienPartP']){
					$row ['LienPartP']="";
				}
				else{
					$row ['LienPartP']=LibString::removeHTML ( $row ['LienPartP'] );
					$row ['LienPartP'] = str_ireplace("http://","",$row ['LienPartP']);
				}
				if(!$row ['LinkDirectionPayant']){
					$row ['LinkDirectionPayant']="";
				}
				else{
					$row ['LinkDirectionPayant']=LibString::removeHTML ( $row ['LinkDirectionPayant'] );
					$row ['LinkDirectionPayant'] = str_ireplace("http://","",$row ['LinkDirectionPayant']); 
				}
				$this->addItem ( new ItemPartnerUsefulLink ( $row ) );
			}
			$return = $this->getItems ();
		} else {
			$return = false;
		}
		return $return;
	}
}
?>
