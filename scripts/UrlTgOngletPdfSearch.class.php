<?php
include_once(Application::getPathBeginning().'/scripts/UrlTgOngletPdf.class.php');

/**
 * Manage URL with key : recherchePDF_soc
 */
class UrlTgOngletPdfSearch extends UrlTgOngletPdf {

    /**
     * @param string $key
     * @param array $args
     * @param string $l [optional]
     * @return string
     */
    public function get($key, $args = array(), $l = '')
    {
        $url = false;
        if (empty($l)) {
            $l = Application::getLanguage();
        }
        if (isset($args['s']) && !isset($args['NomSociete'])) {
            $elementCompany = Application::createObject('ElementCompany', array($args['s'], $l));
            $args['NomSociete'] = $elementCompany->getCompanyName();
        }

        $url = $this->_transform('/pdf/' . traitement_url(traitement_motcle($args['NomSociete'], $l)) . '-' . $args['s'] . '.html', $args);
        return $url;
    }

    /**
	 * @return string
	 */
	public function getFilePathEnd(){
        return '';
    }

    /**
     * Retourne, en fonction de la cle, un tableau de nom de paramètre indexés de la même façon que dans $argv.
     * @return array
     */
    public function getArgs(){
        return array('1' => 'NomSociete', '2' => 'MotClePDF', '3' => 's');
    }

    /**
     * Retourne un tableau de valeur pour logger les visiteurs
     * @return array
     */
    public function getArgs4log(){
        return array(
			'cle_Societe_ID' 		 => $this->args['s'],
        	'cle_TabRecherche_Texte' => $this->args['MotClePDF']
		);
    }

	/**
	 * @param int $httpStatus [optional]
	 * @param string $redirectionUrl [optional]
	 * @return array
	 */
	protected function _check($httpStatus = false, $redirectionUrl = ''){
		$this->_checkCompanyOnly = true;
		return parent::_check($httpStatus, $redirectionUrl);
	}
}
?>
