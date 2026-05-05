<?php
require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/AbstractElementUnit.class.php');

class ElementKwRef extends AbstractElementUnit {
	/**
	 * ID du kwref
	 * @var int
	 */
	protected $_kwRefId;
	/**
	 * Singulier du mot-clé dans la langue de la présentation
	 * @var string
	 */
	protected $_kwRefSg;
	/**
	 * Pluriel du mot-clé dans la langue de la présentation
	 * @var string
	 */
	protected $_kwRefPl;
	/**
	 * Description du mot-clé dans la langue de la présentation
	 * @var string
	 */
	protected $_kwRefDescription;
	/**
	 * ID de la Cat provenant de KWRef.CatGenerique
	 * @var string
	 */
    protected $_categoryId;
	/**
	 * ID de la SousCat provenant de KWRef.SousCatGenerique
	 * @var int
	 */
    protected $_subCategoryId;
	/**
	 * Liste des id des produits rattachés à un kwref
	 * @var
	 */
	protected $_productIdsList;
	/**
	 * url
	 * @var string
	 */
	protected $_url;
	/**
	 * Tableau d'arguments passé au constructeur, permet d'initialiser les pptés de l'objet depuis ce tableau plutot que depuis la base (qd l'appelant a déjà les infos ex ElementListeKWRef).
	 * @var array
	 */
	protected $_args;

	/**
	 * @param int $kwRefId
	 * @param string $language
	 * @param array $additionnalData [optional]
	 */
	public function __construct($kwRefId, $language, $additionnalData = array()){
		$this->_kwRefId = $kwRefId;
		$this->_language = $language;
        $this->_args   = $additionnalData;
		$this->ID = $kwRefId;
		$this->_isOnline = true;
		parent::__construct();
	}


	public function checkDataIntegrity(){
		return ($this->getKwRefSing()!='' and $this->getKwRefPl()!='') and parent::checkDataIntegrity();
	}

    public function InitElementFromBDD(){
        $valide = true;
        if(empty($this->_args)){
		    $query = '
				SELECT
					KWRef.ID 										 AS KwRefId,
					REPLACE(KWRef.'.$this->_language.'Sing, "§", "") AS KwRefSg,
					REPLACE(KWRef.'.$this->_language.'Pl,   "§", "") AS KwRefPl,
					KWRef.'.$this->_language.'Desc 					 AS KwRefDescription,
		        	KWRef.CatGenerique 								 AS CategoryId,
					KWRef.SousCatGenerique 							 AS SubCategoryId
		        FROM
					KWRef
		        WHERE
					KWRef.ID = "'.$this->_kwRefId.'"
			';
            $resource = mysql_load_balanced_query($query);
			$valide = $valide && $resource;

			if(is_resource($resource)){
            	$valide = $valide && $resource;
            	if($row = mysql_fetch_array($resource)){
	            	$this->_isElementExistsInDB = true;
					$this->_kwRefSg 		 = $row['KwRefSg'];
					$this->_kwRefPl 		 = $row['KwRefPl'];
					$this->_kwRefDescription = $row['KwRefDescription'];
		            $this->_categoryId 		 = $row['CategoryId'];
		            $this->_subCategoryId 	 = $row['SubCategoryId'];
				}
			}
        }
		else{
			$this->_isElementExistsInDB = true;
            foreach($this->_args AS $k=>$val){
                if(property_exists($this, $k)){
                	$this->$k = $val;
                }
            }
        }


        //Init product IDs list
        $queryListeProd = '
			SELECT
				DISTINCT (Produit.ID) AS ProductId,
				KWRef.ID,
				KWRef.FrSing,
				KWRef.NivRefEn
         	FROM
				KWRef
				INNER JOIN ScenarioKwRef
                    ON ScenarioKwRef.kwRefId = KWRef.ID
                INNER JOIN
                    DefinitionLight ON ScenarioKwRef.scenarioId = DefinitionLight.scenarioId
                INNER JOIN
                    Produit ON Produit.scenarioId = DefinitionLight.scenarioId
         		INNER JOIN
                    Societe ON Societe.ID = Produit.RefSociete
         	WHERE
				KWRef.ID = "'.$this->_kwRefId.'"
				AND Societe.StatutCom > 0
		';
        $res = mysql_load_balanced_query($queryListeProd);
        $valide = $valide && $res;
        while($res && $row = mysql_fetch_array($res)){
            $this->_productIdsList[] = $row['ProductId'];
        }
        $this->BuildUrl();
        if($valide){
            $this->ResValide = 1;
        }
        else{
            $this->ResValide = 0;
        }
    }
	/**
	 * @return int
	 */
	public function getKwRefId(){
		return $this->_kwRefId;
    }

	/**
	 * @return string
	 */
	public function getKwRefSing(){
		$return = $this->_kwRefSg;
		if($this->_isEmptyWord($return)) {
			$return = $this->_kwRefPl;
		}
		return $return;
    }

	/**
	 * @return string
	 */
	public function getKwRefPl(){
		$return = $this->_kwRefPl;
		if($this->_isEmptyWord($return)) {
			$return = $this->_kwRefSg;
		}
		return $return;
    }

	/**
	 * @return string
	 */
	public function getKwRefDescription(){
		return $this->_kwRefDescription;
	}

	/**
	 * @return string
	 */
	public function getCategoryId(){
		return $this->_categoryId;
	}

	/**
	 * @return int
	 */
	public function getSubCategoryId(){
		return $this->_subCategoryId;
	}

	/**
	 * @return array
	 */
	public function getProductIdList(){
		return $this->_productIdsList;
	}

	public function getUrl(){
		return $this->_url;
	}

    /**
     * Construit l'url de l'élément.
     *
     * @return void
     */
    public function BuildUrl()
    {
        if( TRUE === empty($this->_kwRefId) ){
            return ;
        }

        if( !empty($this->_categoryId) && !empty($this->_subCategoryId) ){
            if( $this->_categoryId == Application::getEmptyCatId() ) {
                $this->_url = '/';
            } else {
                $this->_url = Application::getCurrentUrlTool()->getFullUrl('recherche_cat', array('Cat' => $this->_subCategoryId), $this->_language);
            }
        } else {
            $kwref_traite = traitement_url(traitement_motcle($this->_kwRefSg,$this->_language));

            $args = array();
            $args["MotCle"] = $kwref_traite;

            // Si on est sur une page de recherche, on transmet l'id kwref pour supprimer progressivement la dépendance à l'ElementListSearchIndexProduct.
            if (0 === mb_strpos(Application::getCurrentUrlTool()->getKey(), 'recherche_', 0, PROJECT_CHARSET)) {
                $args["MotCleKWRefIDByPassVerif"] = $this->_kwRefId;
            }

            $this->_url = Application::getCurrentUrlTool()->getFullUrl('recherche_kwref', $args, $this->_language);
        }
	}

	protected function getSingular() {
		return $this->getKwRefSing();
	}

	protected function getPlural() {
		return $this->getKwRefPl();
	}

	public function getCachingReturnValue(){
		return array(
			'ElementListRecentlyAddedProducts' => array(array('language' => $this->getLanguage())),
			'ElementListKWRefFromCategory' => array(array('language' => $this->getLanguage(), 'category' => $this->getCategoryId()))
		);
	}
}
?>
