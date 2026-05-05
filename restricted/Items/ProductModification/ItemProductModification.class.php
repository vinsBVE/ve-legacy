<?php
include_once(Application::getPathBeginning() . '/restricted/Items/Abstract/AbstractItem.class.php');

class ItemProductModification extends AbstractItem
{

    public function getFieldList()
    {
        return array(
            'ID' => true,
            'RefSociete' => false,
            'deleted' => false,
            'RefSousCat' => false,
            'VisibleEnLigne' => false,
            'ModifImage' => false,
            'DeleteImage' => false,
            'OrderImage' => false,
            'Marque' => false,
            'Longueur' => false,
            'RemarqueClient' => false,
            'Date' => false,
            'DateDerniereModif' => false,
            'Profil' => false,
            'firstModifUser' => false,
            'scenarioId' => false
        );
    }

    /**
     * Overwrite AbstractItem
     *
     */
    function __destruct()
    {
        parent::__destruct();
    }

    protected function getTableName()
    {
        return 'ModifProduitStand';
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

    public function setDeleted($delete = 1)
    {
        $this->deleted = $delete;
    }

    public function isDeleted()
    {
        return ($this->deleted == 1);
    }

    public function getSuggestedSubCatID()
    {
        return $this->RefSousCat;
    }

    public function setSuggestedSubCatID($value)
    {
        $this->RefSousCat = $value;
    }

    public function getVisibility()
    {
        return $this->VisibleEnLigne;
    }

    public function setVisibility($value)
    {
        $this->VisibleEnLigne = $value;
    }

    public function getImageModified()
    {
        return $this->ModifImage;
    }

    public function setImageModified($value)
    {
        $this->ModifImage = $value;
    }

    public function getImageDeleted()
    {
        return $this->DeleteImage;
    }

    public function setImageDeleted($value)
    {
        $this->DeleteImage = $value;
    }

    public function getImageOrdered()
    {
        return $this->OrderImage;
    }

    public function setImageOrdered($value)
    {
        $this->OrderImage = $value;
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

    public function getCustomerNote()
    {
        return $this->RemarqueClient;
    }

    public function setCustomerNote($value)
    {
        $this->RemarqueClient = $value;
    }

    public function getDate()
    {
        return $this->Date;
    }

    public function setDate($date = 'now')
    {
        if ($date == 'now') {
            $this->Date = date("Y-m-d H:i:s");
        } else {
            $this->Date = $date;
        }
    }

    public function getLastModificationDate()
    {
        return $this->DateDerniereModif;
    }

    public function setLastModificationDate($date = 'now')
    {
        if ($date == 'now') {
            $this->DateDerniereModif = date("Y-m-d H:i:s");
        } else {
            $this->DateDerniereModif = $date;
        }
    }

    public function getProfil()
    {
        return $this->Profil;
    }

    public function setProfil($value)
    {
        $this->Profil = $value;
    }

    public function getfirstModifUser()
    {
        return $this->firstModifUser;
    }

    public function setfirstModifUser($value)
    {
        $this->firstModifUser = $value;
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

    }

?>