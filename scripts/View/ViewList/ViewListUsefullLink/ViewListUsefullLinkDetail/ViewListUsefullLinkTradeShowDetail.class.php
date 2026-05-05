<?php
/**
 * Created on : February 26, 2010
 * ~ BW ~
 * => Manage display for Useful link detail page
 * => on URL, param 'type' = 'TradeShow' ( exhibitions )
 */
require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkDetail/AbstractViewListUsefullLinkDetail.class.php');

class ViewListUsefullLinkTradeShowDetail extends AbstractViewListUsefullLinkDetail {
	
	public function __construct($language, $countryId, $subGroupId, $requestedLanguage=false, $co=false, $admin=false, $filter_aff=false){
		parent::__construct('TradeShow',$language, $countryId, $subGroupId, $requestedLanguage, $co, $admin, $filter_aff);
	}

}

?>