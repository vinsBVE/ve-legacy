<?php
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItem.class.php');
class ItemProduct extends AbstractItem
{
    public function getFieldList(){
        return array(
            'ID'				=> TRUE,
            'RefSociete'		=> FALSE,
            'Ordre'				=> FALSE,
            'MAJ'				=> FALSE,
            'NewProduct'		=> FALSE,
            'Marque' 			=> FALSE,
            'Longueur' 			=> FALSE,
            'IDPTexteFr' 		=> FALSE,
            'IDPTexteEn'	 	=> FALSE,
            'IDPTexteDe' 		=> FALSE,
            'IDPTexteEs' 		=> FALSE,
            'IDPTexteIt' 		=> FALSE,
            'IDPTextePt' 		=> FALSE,
            'IDPTexteJa'	 	=> FALSE,
            'IDPTexteRu' 		=> FALSE,
            'IDPTexteZh' 		=> FALSE,
            'IDPLienFr' 		=> FALSE,
            'IDPLienEn' 		=> FALSE,
            'IDPLienDe' 		=> FALSE,
            'IDPLienEs' 		=> FALSE,
            'IDPLienIt' 		=> FALSE,
            'IDPLienPt' 		=> FALSE,
            'IDPLienJa' 		=> FALSE,
            'IDPLienRu' 		=> FALSE,
            'IDPLienZh' 		=> FALSE,
            'IDPTradTexteFr'	=> FALSE,
            'IDPTradTexteEn'	=> FALSE,
            'IDPTradTexteDe'	=> FALSE,
            'IDPTradTexteEs'	=> FALSE,
            'IDPTradTexteIt'	=> FALSE,
            'VisibleEnLigne'	=> FALSE,
            'DateCrea'			=> FALSE,
            'isChecked'         => FALSE,
            'isHighlighted'     => FALSE,
            'notToRewrite   '   => FALSE,
            'scenarioId' => FALSE,
            'starRank' => FALSE
        );
    }

    protected function getTableName()
    {
        return 'Produit';
    }

    public function getID()
    {
        return $this->ID;
    }

    public function setID($value)
    {
        $this->ID = $value;
    }

    public function getCompanyID()
    {
        return $this->RefSociete;
    }

    public function setCompanyID($value)
    {
        $this->RefSociete = $value;
    }

    public function getOrder()
    {
        return $this->Ordre;
    }// no setOrder since we do not use this order anymore!

    public function getMAJ()
    {
        return $this->MAJ;
    }

    public function setMAJ($date = 'now')
    {
        if ($date === 'now') {
            $this->MAJ = date('Y-m-d H:i:s');
        } else {
            $this->MAJ = $date;
        }
    }

    public function setInternalCreationDate($date = 'now') {
        if ($date === 'now') {
            $this->DateCrea = date('Y-m-d');
        } else {
            $this->DateCrea = $date;
        }
    }

    /**
     * Retourne la valeur du champ isHighlighted.
     *
     * @return boolean
     */
    public function isHighlighted()
    {
        return $this->isHighlighted;
    }

    /**
     * Affecte la valeur du champ isHighlighted.
     *
     * @param boolean $isHighlighted Flag correspondant a la mise en avant d un produit.
     *
     * @return void
     */
    public function setIsHighlighted($isHighlighted)
    {
        $this->isHighlighted = $isHighlighted;
    }

    public function getCreationDate()
    {
        return $this->NewProduct;
    }

    public function setCreationDate($date = 'now')
    {
        if ($date === 'now') {
            $this->NewProduct = date('Y-m-d');
        } else {
            $this->NewProduct = $date;
        }
    }

    public function getSpecification()
    {
        return $this->Marque;
    }

    public function setSpecification($value)
    {
        $this->Marque = $value;
    }

    public function getLength()
    {
        return $this->Longueur;
    }

    public function setLength($value)
    {
        $this->Longueur = $value;
    }

    public function getIDPText($language)
    {
        return $this->{'IDPTexte' . $language};
    }

    public function setIDPText($language, $value)
    {
        $this->{'IDPTexte' . $language} = $value;
    }

    public function getIDPTrad($language)
    {
        return $this->{'IDPTradTexte' . $language};
    }

    public function setIDPTrad($language, $value)
    {
        $this->{'IDPTradTexte' . $language} = $value;
    }

    public function getIDPLink($language)
    {
        return $this->{'IDPLien' . $language};
    }

    public function setIDPLink($language, $value)
    {
        $this->{'IDPLien' . $language} = $value;
    }

    public function getVisibility()
    {
        return $this->VisibleEnLigne;
    }

    public function setVisibility($visibility)
    {
        $this->VisibleEnLigne = $visibility;
    }

    /**
     * Retourne la valeur du champ notToRewrite.
     *
     * @return boolean
     */
    public function getNotToRewrite()
    {
        return $this->notToRewrite;
    }

    /**
     * Affecte la valeur du champ notToRewrite.
     *
     * @param boolean $notToRewrite Flag correspondant au blocage d'édition d'un produit.
     *
     * @return void
     */
    public function setNotToRewrite($notToRewrite)
    {
        $this->notToRewrite = $notToRewrite;
    }

    /**
     * Renvoie true si le produit est nouveau.
     *
     * @desc Sert à l'affichage de l'icone new en back.
     *
     * @return boolean
     */
    public function isNewProduct()
    {
        $periodService = Application::getIocComponent('PeriodService');
        $duration = $periodService->getDurationByType(Application::getContextBean(), PeriodTypeEnum::TYPE_NEW);
        $date = $this->getCreationDate();
        if ($date != '0000-00-00' && (strtotime($date) > strtotime($duration . 'months ago'))) {
            return TRUE;
        } else {
            return FALSE;
        }
    }


    /**
     * Retourne le scenarioId du produit.
     *
     * @return integer
     */
    public function getScenarioId()
    {
        if (ParametersValidator::isNumeric($this->scenarioId)) {
            $this->scenarioId = TypeCaster::toInteger($this->scenarioId);
        }
        return $this->scenarioId;
    }

    /**
     * Affecte le scenarioId
     *
     * @param integer $value
     */
    public function setScenarioId($value)
    {
        $this->scenarioId = $value;
    }

    public function getStarRank()
    {
        return $this->starRank;
    }

    public function setStarRank($value)
    {
        $this->starRank = $value;
    }

}

?>
