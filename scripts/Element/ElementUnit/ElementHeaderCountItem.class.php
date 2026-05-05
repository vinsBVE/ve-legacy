<?php
include_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/AbstractElementUnit.class.php');

class ElementHeaderCountItem extends AbstractElementUnit {
	/**
	 * Définit les compteurs des rubriques
	 *
	 * @var array
	 */
    public $countItem = array();

    /**
     * Service des compteurs.
     *
     * @var ElementCountersService
     */
    private $_elementCounterService;

	public function __construct($language) {
        $this->_elementCounterService = Application::getIocComponent('ElementCountersService');
        $this->ID = 'ElementHeaderCountItem_'.$language;
		$this->_language = $language;

        // On désactive le cache objet qui génère des erreurs PHP.
        $this->isCachable = FALSE;

		parent::__construct();
	}

	public function InitElementFromBDD(){
        // Initialisation de tous les compteurs.
	 	$this->countItem[ElementCountersTypeEnum::COMPANY] = 0;
		$this->countItem[ElementCountersTypeEnum::CATALOG] = 0;
		$this->countItem[ElementCountersTypeEnum::PRODUCT] = 0;
		$this->countItem[ElementCountersTypeEnum::PRODUCT_VIDEO] = 0;
		$this->countItem[ElementCountersTypeEnum::VISITORS] = 0;
		$this->countItem[ElementCountersTypeEnum::PAGES] = 0;
		$this->countItem[ElementCountersTypeEnum::REQUESTS] = 0;
		$this->countItem[ElementCountersTypeEnum::CLICK_THROUGH] = 0;
		$this->countItem[ElementCountersTypeEnum::NEWSLETTER] = 0;
		$this->countItem[ElementCountersTypeEnum::NB_VISITOR] = 0;
		$this->countItem[ElementCountersTypeEnum::SECTORS] = 0;
        $this->countItem[ElementCountersTypeEnum::PROJECTS] = 0;
        $this->countItem[ElementCountersTypeEnum::TRENDS] = 0;

        // Récupération des compteurs en base.
        $elementCountersMap = $this->_elementCounterService->getElementCountersMapForLanguage(Application::getLanguage(), Application::getSiteId());
        foreach($elementCountersMap as $counterKey => $value) {
            $this->countItem[$counterKey] = $value;
        }

    }

	/**
	 * methode retournant le chemin du fichier de cache de cet element
	 */
	function getFichierCache(){
	    $sousRep = LibPath::getSousRepWithId($this->ID);
	    $fichierCache = "/home/dirind/www/".Application::getSiteName()."/cache_". Application::getSiteId() ."/".$this->NomClasse."/".$this->GetLanguage()."/".$sousRep."/".$this->ID.".inc.php";
	    return $fichierCache;
	}

	protected function getSingular() {
		return false;
	}

	protected function getPlural() {
		return false;
	}

	public function getCachingReturnValue(){
		return '[OK]';
	}

    /**
     * Récupère le libellé i18n en fonction de la langue et du nombre de produit (exception pour le russe)
     * .
     * @param integer $total    Nb. de produits.
     * @param string  $language Langue courante.
     *
     * @return string
     */
    public function getProductLabel($total, $language)
    {
        return $this->_elementCounterService->getProductLabel($total, $language);
    }

}
?>
