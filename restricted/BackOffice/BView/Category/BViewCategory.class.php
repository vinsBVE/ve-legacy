<?php
BackOffice::includeBFile('BView/BView.class.php');
require_once(Application::getPathBeginning().'/restricted/Items/Cat/ItemCatCollection.class.php');
require_once(Application::getPathBeginning().'/restricted/Items/SubCategory/ItemSubCategoryCollection.class.php');
/**
 * BViewCategory draws the category list
 * !! be aware of the position of all the divs, it has to match with the jquery code !!
 * especially with the elements having a class, please have a look in the related js script file
 * @author mike
 */
class BViewCategory extends BView {

	function __construct(){
		parent::__construct();
		$this->csm->registerHeadVar('HeadGlobalJsVar_CategoriesSelection',Translate(2113));
		$this->csm->registerHeadVar('HeadGlobalJsVar_NoSubCategoriesSelected',Translate(2114));
		$this->includeFiles(__FILE__,true,true);
	}

	/**
	 * renderSubCategories() renders sub-categories found in $subCategories
	 * All sub-categories in $selectedIDs will be selected by default
	 * note: was implemented to support AJAX calls
	 * @param int $catID
	 * @param array $subCategories
	 * @param int[] $selectedIDs
	 * @return HTML
	 */
	public function renderSubCategories($catID,$subCategories,$selectedIDs=array()){
		$language = Application::getLanguage();
		$html = '';
		foreach($subCategories as $subcat) {
			if( preg_match('/^(-)*$/',$subcat->getSubCatName($language)) == 0 ){
				$html .= '
					<div class="subCategoryHeader" onclick="changeSubCats(this,\''.$subcat->getSubCategoryId().'\');">
						<label for="'.$subcat->getSubCategoryId().'" style="float:left;">
							'.$subcat->getSubCatName($language).'
						</label>
						<input class="rightBox" type="checkbox" id="'.$subcat->getSubCategoryId().'" value="'.$subcat->getSubCategoryId().'"'.(in_array($subcat->getSubCategoryId(),$selectedIDs)? ' checked="checked"' : '').'" />
					</div>
				';
			}
			else{
				$html .= '<div style="height:8px;"></div>';
			}
		}
		return $html;
	}

	public function renderAddedCategories($categories){
		$html = '
			<div style="text-align: left; padding: 8px 16px;">
				'.Translate(2031).':
		';

        $html .= $this->_renderViewCategories($categories);

		return $html.'
			</div>
		';
	}

    /**
     * Rendu HTML listant les catégories/sous-catégories auxquelles appartient le produit qui va être supprimé.
     *
     * @param array $categories
     *
     * @return string Rendu HTML.
     */
    public function renderDeletedCategories($categories)
    {
		$html = '
			<div style="text-align: left; padding: 8px 16px;">
				'.Translate(2589).':
		';

        $html .= $this->_renderViewCategories($categories);

		return $html.'
			</div>
		';
    }

    /**
     * Rendu HTML listant les catégories/sous-catégories auxquelles appartient le produit.
     *
     * @param array $categories
     *
     * @return string Rendu HTML.
     */
    protected function _renderViewCategories($categories)
    {
        $strHtml = '';
        $language = Application::getLanguage();
		foreach( $categories as $category ) {
			if( preg_match('/^(-)*$/',$category->getCatName($language)) == 0 ){
				$subcats = array();
				foreach( $category->getSubCategories() as $subcat) {
					if( preg_match('/^(-)*$/',$subcat->getSubCatName($language)) == 0 ){
						$subcats[] = $subcat->getSubCatName($language);
					}
				}
				$strHtml .= '
					<div style="padding: 8px 0 0 8px; font-weight: bold;">
						'.$category->getCatName($language).'
					</div>
					<div style="padding: 2px 16px;">
						- '.implode('<br /> - ',$subcats).'
					</div>
				';
			}
		}

        return $strHtml;
    }

}
?>
