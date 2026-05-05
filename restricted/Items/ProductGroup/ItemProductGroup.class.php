<?php
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItem.class.php');

class ItemProductGroup extends AbstractItem{

	public function getFieldList(){
		return array(
			'ID' => TRUE,
                        'NameEn' => FALSE,
                        'NameFr' => FALSE,
                        'NameIt' => FALSE,
                        'NameEs' => FALSE,
                        'NameDe' => FALSE,
                        'CompanyID' => FALSE,
                        'GroupOrder' => FALSE,
                        'isGenericGroupName' => FALSE,
                        'UrlCustomerGroup' => FALSE
		);
	}

	protected function getTableName(){
		return 'ProductGroup';
	}

	public function getID(){
		return $this->ID;
	}

	public function setID($value){
		$this->ID = $value;
	}

	public function getCompanyID(){
		return $this->CompanyID;
	}

	public function setCompanyID($value){
		$this->CompanyID = $value;
	}

	public function getIsGenericGroupName(){
        $isGenericGroupName = $this->isGenericGroupName;
        if (NULL === $isGenericGroupName) {
            $isGenericGroupName = FALSE;
        }
		return $isGenericGroupName;
	}

	public function setIsGenericGroupName($value){
		$this->isGenericGroupName = $value;
	}

	public function getUrlCustomerGroup(){
		return $this->UrlCustomerGroup;
	}

	public function setUrlCustomerGroup($value){
		$this->UrlCustomerGroup = $value;
	}

    /**
     * Retourne le nom du groupe, en anglais.
     *
     * @deprecated conservé à cause du code legacy qui exploite cette méthode.
     * @return string
     */
    public function getName()
    {
        return $this->NameEn;
    }

    /**
     * Retourne le nom du groupe, en anglais.
     * @return string
     */
    public function getNameEn()
    {
        return $this->NameEn;
    }

    /**
         * Retourne le nom du groupe, en français.
         * @return string
         */
	public function getNameFr(){
		return $this->NameFr;
	}

        /**
         * Retourne le nom du groupe, en italien.
         * @return string
         */
	public function getNameIt(){
		return $this->NameIt;
	}

        /**
         * Retourne le nom du groupe, en espagnol.
         * @return string
         */
	public function getNameEs(){
		return $this->NameEs;
	}

        /**
         * Retourne le nom du groupe, en allemand.
         * @return string
         */
	public function getNameDe(){
		return $this->NameDe;
	}

        /**
         * Affecte le nom du groupe, en anglais.
         * @param string $value
         */
	public function setNameEn($value){
		$this->NameEn = $value;
	}

        /**
         * Affecte le nom du groupe, en français.
         * @param string $value
         */
	public function setNameFr($value){
		$this->NameFr = $value;
	}

        /**
         * Affecte le nom du groupe, en italien.
         * @param string $value
         */
	public function setNameIt($value){
		$this->NameIt = $value;
	}

        /**
         * Affecte le nom du groupe, en espagnol.
         * @param string $value
         */
	public function setNameEs($value){
		$this->NameEs = $value;
	}

        /**
         * Affecte le nom du groupe, en allemand.
         * @param string $value
         */
	public function setNameDe($value){
		$this->NameDe = $value;
	}

	public function getSize(){
		return mysql_num_rows(self::query("
			SELECT ID
			FROM ".$this->getTableName()."
			WHERE CompanyID = ".$this->getCompanyID()."
		"));
	}

	public function getOrder(){
		return $this->GroupOrder;
	}

	public function setOrder($order){
		$this->GroupOrder = $order;
	}

    /**
     * Insère un nouveau groupe de produit.
     *
     * @deprecated since ticket #13901
     *
     * @return void
     */
	protected function insert(){
        return;
	}

    /**
     * Supprime un groupe de la BDD.
     *
     * @deprecated ticket ticket #13901
     *
     * @return void
     */
    public function delete($extend = '')
    {
        return;
    }

    /**
     * Sauvegarde le groupe de produit.
     *
     * @deprecated since ticket #13901
     *
     * @return void
     */
    public function save()
    {
        return;
    }

}
?>
