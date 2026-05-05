<?php
//error_reporting(E_ALL^E_NOTICE);
/**
 * @addtotheme registerLogoStats Gestion des logs
 * Classe de comptage du nombre d'affichage des logos/vignettes société
 * 
 */
class RegisterLogoStats {
    /**
     * Liste du nombre d'affichage du logo par société
     * @var array
     */
    private $tabCountLogoSociete = array();
    /**
     * Tableau des regexs de recherche
     * logo : permet de "matcher" les logos des sociétés
     * vignette : permet de "matcher" les vignettes des sponsors
     * @var array
     */
    private $tabSearchPattern = array( 'logo'     => '/L([0-9]+)\.[gif|jpg]/S', 
                                       'sponsor' => '/V([0-9]+)-[0-9]+\.[gif|jpg]/S');
    /**
     * Constructeur
     */
    public function __construct(){}
    /**
     * Destructeur
     */
    public function __destruct(){
        unset($this->tabCountLogoSociete);
    }
    /**
     * Compte le nombre d'affichage du logo par société dans $input
     * @param string $input
     */
    public function countLogo($input){
        $tabIdSociete = array();
        //Lance l'analyse pour chaque 
        foreach($this->tabSearchPattern as $searchType => $searchPattern){
            $tabIdSociete = array_count_values($this->searchPattern($searchPattern,$input) );
			if(count($tabIdSociete) > 0){
				foreach($tabIdSociete as $idSociete => $nbOccurency){
					$this->incrementLogoCount($idSociete, $nbOccurency, $searchType);
				}
            }
        }
    }
    /**
     * Analyse $input à l'aide de l'expression régulière $pattern 
     * et retourne la liste du nombre d'affichage de logo par société
     * @param string $pattern
     * @param string $input
     * @return array
     */
    private function searchPattern($pattern,$input){
        $tabResultFind = array();
        $nbFind = preg_match_all($pattern,$input,$tabResultFind);
        $tabIdSociete = array();
        if($nbFind > 0){
            $tabIdSociete = $tabResultFind[1];
        }
        return $tabIdSociete;
    }
    /**
     * Incrémente (ou initialise) de $nbOccurency le compteur d'affichage du logo pour la societe $idSociete
     * @param string $idSociete
     * @param int $nbOccurency
     */
    public function incrementLogoCount($idSociete, $nbOccurency = 1, $imageType = 'logo' ){
        $isValid = false;
        $idSociete = intval($idSociete);
        if(($idSociete > 0) && is_int($nbOccurency)){
        	if(isset($this->tabCountLogoSociete[$imageType][$idSociete])){
        		$this->tabCountLogoSociete[$imageType][$idSociete] += $nbOccurency;
        	}
            else{
                $this->tabCountLogoSociete[$imageType][$idSociete] = $nbOccurency;
            }
            $isValid = true;
        }
        return $isValid;
    }
    /**
     * Retourne la liste du nombre d'affichage du logo par société
     * @return array
     */
    public function getTabCountLogoSociete(){
        return $this->tabCountLogoSociete;
    }
    /**
     * Retourne la liste du nombre d'affichage du logo par société
     * sous la forme d'une string (pour l'insertion SQL notamment)
     * @return string
     */
    public function getTabCountLogoSocieteAsString(){
        return addslashes(var_export($this->getTabCountLogoSociete(),true) );
    }
}
?>
