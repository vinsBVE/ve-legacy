<?php
// Views
require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListUniverses/AbstractViewListUniverses.class.php');
require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListCategoryOrSubCategory/ViewListCategoryVideos.class.php');

class ViewListUniversesVideos extends AbstractViewListUniverses {
	public function getUniqueID() {}

	public function getElementData() {
		require_once(Application::getPathBeginning().'/scripts/Element/ElementList/ElementListUniverse/ElementListUniversesVideos.class.php');
		$universesList = Application::createObject('ElementListUniversesVideos', array($this->_language));
		$this->elementData = $universesList->getDataList();
	}

	protected function getSubView($group) {
		$categoriesList = new ViewListCategoryVideos($group['ID'], $this->_language, $this->_seoSectionName);
		return $categoriesList->getRenderedContent();
	}
}
?>