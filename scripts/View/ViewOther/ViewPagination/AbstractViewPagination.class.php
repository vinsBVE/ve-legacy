<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/AbstractView.class.php');
/**
 * @created 15-Oct-2009 2:49:31 PM
 */
class AbstractViewPagination extends AbstractView {
	
	protected $firstPage = 1;
	protected $currentPage = 15;
	protected $totalPages = 155;
	
	protected function getElementData() {}
	protected function getUniqueID() {} //TODO
	protected function initHtmlContent() {}
}
?>