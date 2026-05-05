<?php
/**
 * created on : February 24, 2010
 * ~ BW ~
 * => Manage display of Useful Link home page ( group = 'TradeShow' )
 * => Public mode only
 */
require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkGroup/AbstractViewListUsefullLinkGroup.class.php');

class ViewListUsefullLinkTradeShowGroup extends AbstractViewListUsefullLinkGroup {
	
	public function __construct($language, $countryId){
		parent::__construct('TradeShow', $language, $countryId);
	}
	
}
?>