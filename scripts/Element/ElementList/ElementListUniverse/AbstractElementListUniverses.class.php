<?php
require_once(Application::getPathBeginning().'/scripts/Element/ElementList/AbstractElementList.class.php');

abstract class AbstractElementListUniverses extends AbstractElementList {

	public function __construct($language) {
		$this->ID = 'Universes';
		$this->_language = $language;
		parent::__construct();
	}

	public function InitElementFromBDD() {
		$query = '
			SELECT
				G.ID,
				G.Ordre,
				G.Groupe'.$this->_language.' AS title,
				COUNT(C.IDGroupe) AS count
			FROM
				GroupeCat AS G,
				Cat AS C
			WHERE
				G.ID = C.IDGroupe
			GROUP BY
				C.IDGroupe
			ORDER BY
				G.Ordre ASC';
		$result = mysql_load_balanced_query($query);
		$valide = true && $result;
		$this->ResValide = $valide;
		
		while($result && ($row = mysql_fetch_assoc($result))) {
			$this->_dataList[] = $row;
		}
	}
	
	public function getCachingReturnValue(){
		return '[OK]';
	}
}