<?php
require_once (Application::getPathBeginning () . '/scripts/View/AbstractView.class.php');

class ViewOtherBreadCrumb extends AbstractView {
	protected $_key;
	protected $_arguments;
	protected $_data = array ();
	protected $_seoH1 = false;

	// holds value CONSTANT SINGULAR or PLURAL
	// pls refer to Application::getPathBeginning().'/scripts/singularPluralConfig.php'
	// @LJ
	private $_breadcrumbNameForm;

	const TOTAL_MAX_CHAR_IN_BREADCRUM = 160;
	const SINGLE_ELEMENT_MAX_CHAR = 40;

    /**
     * Helper de texte.
     *
     * @var TextCleaningHelper
     */
    private $_textCleaningHelper;


	/**
	 *
	 */
	public function __construct($language, $urlKey, $urlArgs) {
	    $this->_arguments = $urlArgs;
		$this->_key = $urlKey;
		$this->_language = $language;

		include_once(Application::getPathBeginning().'/scripts/SingularPluralAccess.class.php');
		$this->_breadcrumbNameForm = SingularPluralAccess::getForm('BREADCRUMB', Application::getCurrentUrlTool()->getKey());

        $this->_textCleaningHelper = Application::getIocComponent('TextCleaningHelper');
	}

	protected function getElementData() {
		switch ($this->_key) {
			case "aboutIndex":
				$this->_data [] = $this->getHomeLinkInformation();
				$this->_data [] = $this->getAboutIndexLinkInformation();
				break;
			case "aboutExhibitOnVe":
				$this->_data [] = $this->getHomeLinkInformation();
				$this->_data [] = $this->getAboutIndexLinkInformation();
				$this->_data [] = $this->getAboutExhibitOnVeLinkInformation();
				break;
			case "PresentingProducts" :
				$this->_data [] = $this->getHomeLinkInformation();
				$this->_data [] = $this->getAboutIndexLinkInformation();
				$this->_data [] = $this->getContactUsLinkInformation();
				break;
			case "CGV" :
				$this->_data [] = $this->getHomeLinkInformation();
				$this->_data [] = $this->getCGVLinkInformation();
				break;
			case "rechercheFiltre_prodvideo":
			    $this->_data [] = $this->getVideosIndexLinkInformation();
				break;
			case "recherche_prodvideo":
				$this->_data [] = $this->getVideosIndexLinkInformation();
				$this->_data [] = $this->getSearchLinkInformation("MotCle");
				break;

			default:
				$this->_data [] = $this->getHomeLinkInformation();
				break;
		}
	}

	/**
	 *
	 */
	protected function initHtmlContent() {
        // si aucune données n'est présente dans le fil d'ariane.
        if (empty($this->_data)) {
            return '';
        }

		//adjust the max character count before truncating (the breadcrumb can fill the whole width of the page).
		$arrText = array_map(create_function('$arr', 'return $arr["text"];'),$this->_data);
		$strText = join("   >   ",$arrText);
		$bcLen= mb_strlen($strText, PROJECT_CHARSET);
		$data = array();
		$truncate = false;
		if($bcLen > self::TOTAL_MAX_CHAR_IN_BREADCRUM ){
			$truncate =true;
		}
		$html = "";
		$counter =0;
		$len = count($this->_data);

        /* See #1077 on breadcrumb seo */
		foreach ($this->_data as $v ) {
           $counter++;
			if($truncate){
				$v["text"] = LibString::truncateString($v ["text"],self::SINGLE_ELEMENT_MAX_CHAR );
			}
			// Si le lien pointe vers la page en cours, on le supprime.
			if($v['link'] === Application::getCurrentUrlTool()->getCurrentUrl()){
			    unset($v['link']);
			}

            // On crée la clé 'link' à vide si elle n'existe pas encore pour les notices PHP dans certains cas.
            if (!isset($v['link'])) {
                $v['link'] = '';
            }

			if($counter !=$len ||$len==1){
				$html .= '
					<span itemscope itemtype="http://data-vocabulary.org/Breadcrumb">
						'.( ($this->_key == 'standListOtherExhibition' && $counter != 1) ? '' : '<a href="'.$v['link'].'" itemprop="url">' ).'
						<span itemprop="title">'.$v["text"].'</span>
						'.( ($this->_key == 'standListOtherExhibition' && $counter != 1) ? '' : '</a>' ).'&gt;
					</span>';
			}
			else{
			    if (isset($v['link']) && $v['link'] != '') {
			        $html .='
    				<span itemscope itemtype="http://data-vocabulary.org/Breadcrumb">
    					<a href="'.$v['link'].'" itemprop="url">
    						<span class="last" itemprop="title">'.$v["text"].'</span>
    					</a>
    				</span>';
			    }else{
			        $html .='<span class="last">'.$v["text"].'</span>';
			    }
			}
		}
		return '<div class="breadcrumbs">'.$html.'</div>';
	}

	protected function truncate($str) {
		if (mb_strlen($str, PROJECT_CHARSET) > $this->_wordLimit) {
			return mb_substr($str, 0, $this->_wordLimit, PROJECT_CHARSET) . "...";
		}
		else {
			return $str;
		}
	}

	protected function getHomeLinkInformation() {
		return array (
			"link" => LibUrl::getBaseUrl ( "www", $this->_language ),
			"text" => Translate ( 807, $this->_language )
		);
	}

	protected function getCategoryLinkInformation($IDCategory) {
		require_once (Application::getPathBeginning () . '/scripts/Element/ElementUnit/ElementCategoryProduct.class.php');
		$obj = Application::createObject ( 'ElementCategoryProduct', array ($IDCategory, $this->_language ) );
		$args = array (
			'Cat' => $IDCategory,
			'Title' => $obj->getTitle()
		);
		$url = Application::getCurrentUrlTool ()->getFullUrl ( 'souscat', $args, $this->_language );
		$returnArray = array (
			"text" => ($obj->getTitleByForm($this->_breadcrumbNameForm)),
			"link" => $url
		);
		return $returnArray;
	}

	protected function getCategoryLinkInformationFromProduct(){
	    require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementProduct.class.php');
		$args = Application::getCurrentUrlTool()->getArgs();

		$elementProduct = Application::createObject('ElementProduct', array($args['IDProduit'], $this->_language));
		$catId = $elementProduct->getCatId();

		return $this->getCategoryLinkInformation($catId);
	}

    protected function getCategoryLinkInformationFromNews(){
	    require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementProduct.class.php');
		$args = Application::getCurrentUrlTool()->getArgs();

		$elementProduct = Application::createObject('ElementProduct', array($args['IDProduit'], $this->_language));
		$catId = $elementProduct->getCatId();

		return $this->getCategoryLinkInformation($catId);
	}

    protected function getCategoryLinkInformationFromKWRef($KWRefId){
        $returnArray = array();

        $sql = 'SELECT
                    Cat.ID as categoryId,
                    count( Produit.ID ) as totalProd
                FROM ' . Application::getSiteId() . '.ScenarioKwRef
                INNER JOIN ' . Application::getSiteId() . '.ScenarioSubCat
                    ON ScenarioSubCat.scenarioId = ScenarioKwRef.scenarioId
                INNER JOIN ' . Application::getSiteId() . '.LienCatSousCat
                    ON LienCatSousCat.RefSousCat = ScenarioSubCat.subCatId
                INNER JOIN ' . Application::getSiteId() . '.Cat
                    ON Cat.ID = LienCatSousCat.RefCat
                    AND Cat.Verrouille = \'0\'
                    AND Cat.AssoTech IS NOT NULL
                INNER JOIN ' . Application::getSiteId() . '.Produit
                    ON Produit.scenarioId = ScenarioKwRef.scenarioId
                WHERE
                    ScenarioKwRef.kwRefId = ' . mysql_real_escape_string($KWRefId) . '
                GROUP BY
                    LienCatSousCat.RefCat
                ORDER BY
                    totalProd DESC
                LIMIT 0, 1;';

        $res = mysql_load_balanced_query($sql);
        if($res){
            $row = mysql_fetch_assoc($res);
            $catID = $row['categoryId'];
            $returnArray = $this->getCategoryLinkInformation($catID);
        }

		return $returnArray;
	}

	//Video specifications:
	protected function getVideosIndexLinkInformation() {
		return array (
			"link" => LibUrl::getBaseUrl ( 'prodvideo' ),
			"text" => Translate ( 1344, $this->_language )
		);
	}

	protected function getVideosCatagoryLinkInformation($IDCategory) {
		require_once (Application::getPathBeginning () . '/scripts/Element/ElementUnit/ElementCategoryVideoProducts.class.php');
		$obj = Application::createObject ( 'ElementCategoryVideoProducts', array ($IDCategory, $this->_language ) );
		$args = array (
			'Cat' => $IDCategory,
			'Title' => $obj->getTitle()
		);
		$url = Application::getCurrentUrlTool ()->getFullUrl ( 'souscat_prodvideo', $args, $this->_language );
		return array (
			"link" => $url,
			"text" => $obj->getTitleByForm($this->_breadcrumbNameForm)
		);
	}

	//aboutIndex specifications:
	protected function getAboutIndexLinkInformation(){
		return array (
			"link" =>  LibUrl::getBaseUrl ( "www", $this->_language ) . "/about.html",
			"text" =>  Translate ( 1690, $this->_language )
		);
	}

	//aboutVisitorsExhibitOnVe specifications:
	protected function getAboutExhibitOnVeLinkInformation(){
		return array (
			"link" =>  LibUrl::getBaseUrl ( "www", $this->_language ) . "/exhibit_on_" . mb_strtolower(Application::getSiteLabel(), PROJECT_CHARSET) . ".html",
			"text" =>  Translate ( 1743, $this->_language )
		);
	}

	protected function getKWRefLinkInformation($KWRefId){
	    require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementKwRef.class.php');
		$elementKWRef = Application::createObject('ElementKwRef', array($KWRefId, $this->_language));

		$url = $elementKWRef->getUrl();

		$array= array(
			"text" => $this->_textCleaningHelper->ucFirst($elementKWRef->getKwRefSing()),
		    "link" => $url
		);

		return $array;
	}

    protected function getKWRefSocLinkInformation($KWRefId, $labelSocieteRefId){
	    require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementKwRefSociete.class.php');
		$elementKWRefSociete = Application::createObject('ElementKwRefSociete', array($KWRefId, $labelSocieteRefId, $this->_language));

		$url = $elementKWRefSociete->getUrl();

		$array= array(
			"text" => $elementKWRefSociete->getLabelKWRefSoc(),
		    "link" => $url
		);

		return $array;
	}

	protected function getKWRefInformation() {
		$url = Application::getCurrentUrlTool()->getFullUrl($this->_key, array('Lettre' => $this->_arguments['Lettre']));
		return array ("link" => $url, "text" =>  Translate(566, $this->_language));
	}

	protected function getLastPressLinkInformation() {
		$url = Application::getCurrentUrlTool()->getFullUrl($this->_key, array());

		$returnArray = array(
			"text" =>  Translate ( 1968, $this->_language ),
			"link" => $url
		);
		return $returnArray;
	}

	protected function getCGVLinkInformation() {
		return array ("link" => LibUrl::getBaseUrl ( "www", $this->_language ) . "/scripts/cgv.php","text" => Translate(1573,$this->_language) );
	}

	protected function getLatestCatalogListLinkInformation() {
		$url = Application::getCurrentUrlTool()->getFullUrl($this->_key, array('page' =>0));
		return array ("link" => $url,"text" =>  Translate ( 1918, $this->_language ));
	}

	/**
	 * @see AbstractView::includeCSS();
	 */
	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewOther/breadcrumbs.tpl.css');
	}

}
