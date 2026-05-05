<?php
BackOffice::includeBFile('BClass/ProductContainer/BClassProductContainer.class.php');
require_once(Application::getPathBeginning().'/restricted/Items/Product/ItemProduct.class.php');
require_once(Application::getPathBeginning().'/restricted/Items/ProductGroupOrder/ItemProductGroupOrder.class.php');
require_once(Application::getPathBeginning().'/restricted/Items/ProductGroupOrder/ItemProductGroupOrderCollection.class.php');
/**
 * BClassProductContainerGroup, manages a group.
 * one group is related to one company only, so most of the functions do NOT require $comapnyID.
 * @author mike
 */
class BClassProductContainerGroup extends BClassProductContainer
{

	protected function getContainerType(){
		return 'itProductGroup';
	}

	public function getID(){
	    if(is_object($this->itProductGroup)) {
		    return $this->itProductGroup->getID();
	    }
	}

    /**
     * Retourne la valeur du champ isGenericGroupName.
     *
     * @return boolean
     */
    public function getIsGenericGroupName()
    {
        return TypeCaster::toBoolean($this->itProductGroup->getIsGenericGroupName());
    }

	public function setID($ID){
		$this->itProductGroup->setID($ID);
	}

    /**
     * Affecte la valeur du champ isGenericGroupName.
     *
     * @param boolean $isGenericGroupName Nouvelle valeur du champ.
     *
     * @return void
     */
    public function setIsGenericGroupName($isGenericGroupName)
    {
        $this->itProductGroup->setIsGenericGroupName($isGenericGroupName);
    }

    /**
     * Retourne le nom du groupe, en anglais (pour compatibilité).
     *
     * @deprecated
     * @return string
     */
    public function getName()
    {
        return $this->itProductGroup->getNameEn();
    }

    /**
     * Retourne le nom du groupe, en anglais.
     * @return string
     */
    public function getNameEn()
    {
        return $this->itProductGroup->getNameEn();
    }

    /**
     * Retourne le nom du groupe, en français.
     * @return string
     */
    public function getNameFr()
    {
        return $this->itProductGroup->getNameFr();
    }

    /**
     * Retourne le nom du groupe, en italien.
     * @return string
     */
    public function getNameIt()
    {
        return $this->itProductGroup->getNameIt();
    }

    /**
     * Retourne le nom du groupe, en espagnol.
     * @return string
     */
    public function getNameEs()
    {
        return $this->itProductGroup->getNameEs();
    }

    /**
     * Retourne le nom du groupe, en allemand.
     * @return string
     */
    public function getNameDe()
    {
        return $this->itProductGroup->getNameDe();
    }

    /**
     * Affecte le nom du groupe, en anglais.
     * @param string $value
     */
    public function setNameEn($name)
    {
        $this->itProductGroup->setNameEn($name);
    }

    /**
     * Affecte le nom du groupe, en anglais (pour compatibilité).
     *
     * @deprecated
     * @param string $value
     */
    public function setName($name)
    {
        $this->itProductGroup->setNameEn($name);
    }

    /**
     * Affecte le nom du groupe, en français.
     * @param string $value
     */
    public function setNameFr($name)
    {
        $this->itProductGroup->setNameFr($name);
    }

    /**
     * Affecte le nom du groupe, en italien.
     * @param string $value
     */
    public function setNameIt($name)
    {
        $this->itProductGroup->setNameIt($name);
    }

    /**
     * Affecte le nom du groupe, en espagnol.
     * @param string $value
     */
    public function setNameEs($name)
    {
        $this->itProductGroup->setNameEs($name);
    }

    /**
     * Affecte le nom du groupe, en allemand.
     * @param string $value
     */
    public function setNameDe($name)
    {
        $this->itProductGroup->setNameDe($name);
    }

    public function getCompanyID()
    {
        if (is_object($this->itProductGroup)) {
            return $this->itProductGroup->getCompanyID();
        }
    }

    public function setCompanyID($companyID){
		$this->itProductGroup->setCompanyID($companyID);
	}

	public function save(){
		return $this->itProductGroup->save();
	}

	/**
	 * delete() deletes the group
	 * a group must be empty to be deleted
	 */
	public function delete(){
		if( $this->getProductsCount(NULL, NULL) == 0 && $this->getOrder() > 0 ){
			$this->itProductGroup->delete();
		}
		else{
			throw new ItemException(Translate(2062));
		}
	}

	public function getProductIDs($companyID){
        // Utilisé pour déterminer si on est sur l'interface de comparaison.
        global $profil;

        // On récupère les identifiants des produits de ce groupe.
        $productGroupService = Application::getIocComponent('ProductGroupService');
        $siteName = WebContextManagerImpl::getSiteId();
        $groupId = TypeCaster::toInteger($this->itProductGroup->getID());

        // Si on est sur droit=ON, CLIENT, STAG ou COMMERCIAL, on ne va afficher :
        // - ni les produits supprimés en attente de validation,
        // - ni les produits créés mais pas encore validés.
        // (Sauf bien sûr si les modifs ont été effectuées par le profil courant.)
        $permission = mb_strtoupper($this->getPermission(), PROJECT_CHARSET);
        $excludeModifiedUnlessBy = $permission;
        if ($permission === 'ON' && $profil === 'comp') {
            $excludeModifiedUnlessBy = NULL;
        }

        $productsIds = $productGroupService->findProductsIdsByGroupId($groupId, $siteName, $excludeModifiedUnlessBy);
		return $productsIds->toArray();
	}

    /**
	 * getProductsCount() returns how many products are inside this container
	 * @param int[] $productIDs
	 * @param int $companyID
	 * @return int
	 */
	public function getProductsCount($productIDs, $companyID){
		$collection = new ItemProductGroupOrderCollection();
		return parent::getProductsCount($collection->getProductIDs($this->getID()),$this->getCompanyID());
	}

    /**
	 * getProducts() returns the list of the product in the current container
     *
	 * @param int $companyID
     *
	 * @return BClassProduct[id]
	 */
	public function getProducts($companyID) {
		return parent::getProducts($this->getCompanyID());
	}

	/**
	 * addProduct() adds an existing product $productID to this group
	 * @param int $productID
	 */
	public function addProduct($productID){
		$product = new ItemProduct($productID);
		if( $product->getCompanyID() == $this->getCompanyID() && !in_array($productID,$this->getProductIDs($this->getCompanyID())) ){
			$groupLink = new ItemProductGroupOrder(array());
			$groupLink->setProductID($productID);
			$groupLink->setGroupID($this->getID());
			$groupLink->save();
			return $groupLink;
		}
		return false;
	}

	/**
	 * removeProduct() removes an existing product $productID from this group
	 * @param int $productID
	 */
	public function removeProduct($productID){
		$groupLink = new ItemProductGroupOrder($productID);
		$groupLink->delete();
	}

	/**
	 * the following functions manage the order of the group inside the company
	 */

	public function getOrder(){
		return $this->itProductGroup->getOrder();
	}

	public function setOrder($order){
        $this->itProductGroup->setOrder($order);
	}

	public function setOrderUp(){
		$this->setOrder($this->getOrder()+1);
	}

	public function setOrderDown(){
		$this->setOrder($this->getOrder()-1);
	}

	public function setLastPosition($productID){
		$groupLink = new ItemProductGroupOrder($productID);
		$groupLink->setLastPosition();
	}

	/**
	 * the following functions manage the order of one product $productID inside the group
	 */
	public function getProductOrder($productID)
    {
        // On récupère le ProductGroupService.
        $productGroupService = Application::getIocComponent('ProductGroupService');
        // Puis l'ordre du produit dans ce groupe.
        return $productGroupService->getProductOrderInGroup(TypeCaster::toInteger($this->getID()),
                                                            TypeCaster::toInteger($productID),
                                                            WebContextManagerImpl::getSiteId());
    }

    /**
     * Modifie l'ordre d'un produit dans un groupe.
     *
     * @param integer $productID
     * @param integer $order
     *
     * @return void
     */
    public function setProductOrder($productID, $order)
    {
        // On récupère le ProductGroupService.
        $productGroupService = Application::getIocComponent('ProductGroupService');
        // Puis l'ordre du produit dans ce groupe.
        return $productGroupService->setProductOrderInGroup(TypeCaster::toInteger($this->getID()),
                                                            TypeCaster::toInteger($order),
                                                            TypeCaster::toInteger($productID),
                                                            WebContextManagerImpl::getSiteId());
	}

	public function setProductOrderUp($productID){
		$this->setProductOrder($productID,$this->getProductOrder($productID)+1);
	}

	public function setProductOrderDown($productID){
		$this->setProductOrder($productID,$this->getProductOrder($productID)-1);
	}

        /**
         * Retourne la valeur du champ urlCustomerGroup.
         *
         * @return string
         */
        public function getUrlCustomerGroup()
        {
            return $this->itProductGroup->getUrlCustomerGroup();
        }

        /**
         * Affecte la valeur du champ urlCustomerGroup.
         *
         * @param string $urlCustomerGroup Url du groupe
         *
         * @return void
         */
        public function setUrlCustomerGroup($urlCustomerGroup)
        {
            $this->itProductGroup->setUrlCustomerGroup($urlCustomerGroup);
        }

}
?>
