<?php
require_once Application::getPathBeginning() . '/scripts/AbstractUrlTgOnglet.class.php';

/**
 * Manage URL with key : standListOtherExhibition
 */
class UrlTgOngletSalon extends AbstractUrlTgOnglet {

    /**
     * @return string
     */
	public function getFilePathEnd()
    {
        return 'Stand/PageStandListOtherExhibition.class.php';
    }

    /**
     * @return array
     */
    public function getArgs()
    {
		$args = false;
		switch($this->key){
			case 'standListOtherExhibition' :
			    // Dans le cas de la nouvelle réécriture on retourne le nom de la société et son ID
				$args = array('1' => 'NomSociete', '2' => 's');
				break;
			case 'standListOtherExhibitionOld' :
			 	// Dans le cas de l'ancienne' réécriture on retourne le nom de la société , le nom du salon, ID société et ID salon participant
				$args = array('1' => 'NomSociete', '2' => 'NomSalon', '3' => 's', '4' => 'IDProduit');
				break;
		}
        return $args;
    }

    public function get($key, $args = array(), $l = '')
    {
    	$url = false;
		$args = $this->_applyPatchOnArgs($args);
		if(empty($l)){
    		$l = Application::getLanguage();
    	}
    	// On récupère le premier id participation du salon afin d'enregistrer les visites' '
    	if(!isset($args['IDProduit']) && isset($args['s'])){
        	$elementCompany = Application::createObject('ElementCompany', array($args['s'], $l));
			if ($elementListCompanyItem = $this->_getCompanyElementList($elementCompany)) {
				$firstId = $elementListCompanyItem->getFirstId();
				if( false != $firstId ){
					$args['IDProduit'] = $firstId;
					$this->setArgs("IDProduit", $firstId);
				}
			}
        }

		if(empty($args['NomSociete'])) {
		    $args['NomSociete'] = isset($args['NomSoc']) ? $args['NomSoc'] : '' ;
		}

		// On construit l'url
        $url = $this->_buildUrl($key, $args, $l);

		return $url;
    }

    /**
	 * @param int $httpStatus [optional]
	 * @param string $redirectionUrl [optional]
	 * @return array
	 */
	protected function _check($httpStatus = FALSE, $redirectionUrl = ''){
		// Permet de vérifier seulement la company
	    $this->_checkCompanyOnly = TRUE;
        return parent::_check($httpStatus, $redirectionUrl);
    }

    /**
     * @return array
     */
    public function getArgs4log()
    {
        return array(
	        'cle_Societe_ID' => $this->args['s'],
	        'cle_Salon_ID' 	 => $this->args['IDProduit']
        );
    }

	/**
	 * @return string
	 */
	protected function _getElementUnitClassName()
    {
		return 'ElementExhibitionParticipation';
	}

	/**
	 * @param ElementExhibitionParticipation $elementUnit
	 * @return string
	 */
	protected function _getElementUnitTitle($elementUnit)
    {
		return $elementUnit->getTitle();
	}

	/**
	 * @return string
	 */
	protected function _getSpecificUrlPart()
    {
	    $l = Application::getLanguage();
		return $this->objUrl->getExhibitionsRef($l);
	}

	/**
	 * @return string
	 */
	protected function _getHomepageKey()
    {
		return 'accueil';
	}

	/**
	 * @param ElementCompany $elementCompany
	 * @return ElementListCompanyExhibition
	 */
	protected function _getCompanyElementList($elementCompany)
    {
		return $elementCompany->getElementListCompanyExhibition();
	}

    /**
     * @param string $key
     * @param array $args
     * @param string $l
     * @return string
     */
    protected function _buildUrl($key, $args, $l)
    {
        $url = '';
        if ($key === 'standListOtherExhibitionOld') {
            $key = 'standListOtherExhibition';
        }

        $query = 'SELECT Nom FROM Societe WHERE ID = ' . $args['s'];
        $res = mysql_load_balanced_query($query);
        $args['NomSociete'] = mysql_result($res, 0, 'Nom');

        $url = $this->_transform('/' . $this->_getSpecificUrlPart() . '/' . traitement_url(traitement_motcle($args['NomSociete'], $l)) . '-' . $args['s'] . '.html', $args);

        return $url;
    }

    /**
	 * TEMPORARY PATCH
	 * @param array $args
	 * @return array
	 */
	protected function _applyPatchOnArgs($args)
    {
		if(!isset($args['NomProduit'])){
			if(isset($args['NomSalon'])){
				$args['NomProduit'] = $args['NomSalon'];
			}
		} else {
			$args['NomSalon'] = $args['NomProduit'];
		}

		return $args;
	}

}
?>
