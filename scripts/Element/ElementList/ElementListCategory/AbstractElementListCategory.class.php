<?php
require_once(Application::getPathBeginning().'/scripts/Element/ElementList/AbstractElementList.class.php');

abstract class AbstractElementListCategory extends AbstractElementList {
	const VISIBILITY_PRODUCT = 1;
	const VISIBILITY_ANNOUNCE = 4;

	/**
	 * The data base universe ID (GroupeCat)
	 *
	 * @var int
	 */
	protected $_universeId = 0;
	/**
	 * The universe title. Corresponding to field Groupe under current language
	 * in the table GroupeCat.
	 *
	 * @var string
	 */
	protected $_universeTitle = '';

    protected $separationColumn = '';

    protected $_universeDescription = '';

	protected $getSeparateur = true;

	protected $_catListWithSplitline = array();

	/**
     * Définit si les catégories doivent être éligibles à la newsletter.
     *
     * @var boolean
     */
    protected $_isActiveForNewsletter;

	public function __construct($universeID, $language, $separateur = true, $isActiveForNewsletter = NULL) {
	    $this->_isActiveForNewsletter = $isActiveForNewsletter;
	    $this->getSeparateur = $separateur;
		$this->ID = (int)$universeID;
		if($this->ID==0){
			$this->ID = "all";
		}
		$this->_universeId = (int)$universeID;
		$this->_language = $language;
		parent::__construct();
	}

    public function VideElement(){
   	  $this->_catListWithSplitline =array();
     }

	public function InitElementFromBDD() {
		$query = '
			SELECT
				G.Groupe'.$this->_language.' AS universeTitle,
				G.separationColumn AS separationColumn,
				G.Desc'.$this->_language.' AS universeDescription,
				C.ID AS ID,
				C.Cat'.$this->_language.' AS title,
				C.Cat'.$this->_language.'Sing AS singTitle
			FROM
				GroupeCat AS G,
				Cat AS C
			WHERE
				G.ID = '.$this->_universeId.'
				AND C.IDGroupe = '.$this->_universeId.'
				AND C.Verrouille = "0" ';

		if(!$this->getSeparateur) {
		    $query .= 'AND C.ID not like "-%" ';
		}

        if (TRUE === is_bool($this->_isActiveForNewsletter)) {
            $query .= ' AND C.activeForNewletter = ' . (integer)$this->_isActiveForNewsletter . ' ';
        }

		$query .= 'AND C.ID != "'.self::getEmptyCatID().'"
				AND '.$this->GetVisibilityCondition('C').'
			ORDER BY
				C.Ordre';
		$result = mysql_load_balanced_query($query);

		$valide = true && $result;
		$this->ResValide = $valide;

		if($result && (mysql_num_rows($result) > 0)) {
			$this->_catListWithSplitline =array();
			$row = mysql_fetch_assoc($result);
			$this->_universeTitle = $row['universeTitle'];
			$this->separationColumn = $row['separationColumn'];
			$this->_universeDescription = $row['universeDescription'];
			do {
				$this->_catListWithSplitline[] = array(
						'ID' => $row['ID'],
						'title' => $row['title'],
				        'singTitle' => $row['singTitle']
				);
				if(!preg_match('/^-+$/', $row['ID'])) {
					$this->_dataList[] = array(
						'ID' => $row['ID'],
						'title' => $row['title'],
				        'singTitle' => $row['singTitle']);
				}
			} while($row = mysql_fetch_assoc($result));
		}
	}

	/**
	 * Returns the universe Title.
	 * @see AbstractElementListCategory::$_universeTitle
	 *
	 * @return string
	 * @access public
	 */
	public function getUniverseTitle() {
		return $this->_universeTitle;
	}

	/**
	 * Returns the separation.
	 * @see AbstractElementListCategory::$separationColumn
	 *
	 * @return boolean
	 */
	public function getSeparationColumn() {
		return $this->separationColumn;
	}

	/**
	 * Returns the description of the Universe.
	 *
	 * @return string
	 */
	public function getUniverseDescription() {
	    return $this->_universeDescription;
	}

	public function getCatListWithSplitline(){
		return $this->_catListWithSplitline;
	}

	/**
	 * Returns the universe Title.
	 *
	 * @return string
	 * @access public
	 */
	public function getUniverseId() {
		return $this->_universeId;
	}

	/**
	 * Returns the empty category ID under current site ID.
	 *
	 * @return string
	 * @access protected
	 * @static
	 * @final
	 */
	final static protected function getEmptyCatID() {
		return Application::getEmptyCatId();
	}

	/**
	 * Returns the value for the visibility condition. It's one or a combination
	 * of AbstractElementListCategory::VISIBILITY_* const.
	 * @see AbstractElementListCategory::GetVisibilityCondition();
	 *
	 * @return int
	 * @access protected
	 * @static
	 * @abstract
	 */
	abstract protected function getVisibilityValue();

	/**
	 * Returns the visibility condition for query categories selection.
	 *
	 * @param string $alias - The alias in the query for Cat table
	 * @return string
	 * @access protected
	 * @static
	 * @final
	 */
	final protected function GetVisibilityCondition($alias = 'Cat') {
		return '('.trim($alias).'.Visibilite & '.$this->getVisibilityValue().' > 0)';
	}

	public function getCachingReturnValue(){
		return '[OK]';
	}

}
?>
