<?php
require_once(Application::getPathBeginning().'/scripts/Element/ElementList/ElementListCategory/AbstractElementListCategory.class.php');

class ElementListCategoryProducts extends AbstractElementListCategory {
	/**
	 * @see AbstractElementListCategory::getVisibilityValue()
	 */
	protected function getVisibilityValue() {
		return self::VISIBILITY_PRODUCT;
	}
}
?>