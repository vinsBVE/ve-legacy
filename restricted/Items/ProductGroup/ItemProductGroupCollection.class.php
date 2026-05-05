<?php
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItemCollection.class.php');
include_once(Application::getPathBeginning().'/restricted/Items/ProductGroup/ItemProductGroup.class.php');
class ItemProductGroupCollection extends AbstractItemCollection{

	/**
	 * getCompanyGroups() returns the list of groups associated to $companyID
	 * @param $companyID
	 * @return ItemProductGroup[]
	 */
	public function getCompanyGroups($companyID){
        	return $this->getItemsFromQuery("
                    SELECT
                        pg.ID,
                        pgnEn.groupName AS NameEn,
                        pgnFr.groupName AS NameFr,
                        pgnIt.groupName AS NameIt,
                        pgnEs.groupName AS NameEs,
                        pgnDe.groupName AS NameDe,
                        pg.CompanyID,
                        pg.GroupOrder,
                        pg.UrlCustomerGroup,
                        pg.isGenericGroupName
                    FROM
                        ProductGroup pg
                    LEFT JOIN
                        ProductGroupName pgnEn ON pgnEn.groupId = pg.ID AND pgnEn.groupLanguage = 'En'
                    LEFT JOIN
                        ProductGroupName pgnFr ON pgnFr.groupId = pg.ID AND pgnFr.groupLanguage = 'Fr'
                    LEFT JOIN
                        ProductGroupName pgnIt ON pgnIt.groupId = pg.ID AND pgnIt.groupLanguage = 'It'
                    LEFT JOIN
                        ProductGroupName pgnEs ON pgnEs.groupId = pg.ID AND pgnEs.groupLanguage = 'Es'
                    LEFT JOIN
                        ProductGroupName pgnDe ON pgnDe.groupId = pg.ID AND pgnDe.groupLanguage = 'De'
                    WHERE CompanyID = " . $companyID . "
                    GROUP BY pg.ID
                    ORDER BY GroupOrder ASC");
	}

}
?>