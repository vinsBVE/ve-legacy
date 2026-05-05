<?php
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItem.class.php');

class ItemProductGroupOrder extends AbstractItem{
	
	public function getFieldList(){
		return array(
			 'ProductID' 	=> true
			,'GroupID' 		=> false
			,'ProductOrder'	=> false
		);
	}

	protected function getTableName(){
		return 'ProductGroupOrder';
	}
	
	public function getProductID(){
		return (int)$this->ProductID;
	}
	
	public function setProductID($value){
		$this->ProductID = $value;
	}
	
	public function getGroupID(){
		return (int)$this->GroupID;
	}
	
	public function setGroupID($value){
		$this->GroupID = $value;
	}
	
	public function getOrder(){
		return (int)$this->ProductOrder;
	}
	
	public function setOrder($order){
		$order = min(max($order,1),$this->getSize());
		$order= (int)$order;
		if( $order > $this->getOrder() ){
			self::query("
				UPDATE ".$this->getTableName()."
				SET ProductOrder = ProductOrder-1
				WHERE 
					GroupID = ".$this->getGroupID()." 
					AND ProductOrder > ".$this->getOrder()."
					AND ProductOrder <= ".$order."
			");
		}
		else{
			self::query("
				UPDATE ".$this->getTableName()."
				SET ProductOrder = ProductOrder+1
				WHERE 
					GroupID = ".$this->getGroupID()." 
					AND ProductOrder >= ".$order."
					AND ProductOrder < ".$this->getOrder()."
			");
		}
		$this->ProductOrder = $order;
	}
	
	/**
	 * load() is a special constructor since we need both $productID and $groupID
	 * @param int $productID
	 * @param int $groupID
	 * @return ItemProductGroupOrder
	 */
	static function load($productID,$groupID){
		$productID = (int)$productID;
		$groupID = (int)$groupID;
		if( empty( $productID ) || empty( $groupID ) ) {
			throw new ItemException("Failed to load ".self::getTableName()." Invalid productID =".$productID." or groupID = ".$groupID);
		}

		$query = self::query("
			SELECT *
			FROM ".self::getTableName()."
			WHERE GroupID = ".$groupID." AND ProductID = ".$productID."
		"); 
		if( $data = mysql_fetch_assoc($query) ){
			return new ItemProductGroupOrder($data);
		}
		else{
			throw new ItemException("Failed to load ".self::getTableName()." WHERE GroupID = ".$groupID." AND ProductID = ".$productID);
		}
	}
	
	
	protected function insert(){
		$q = self::query("
			SELECT MAX(ProductOrder) 
			FROM ".$this->getTableName()."
			WHERE GroupID = ".$this->getGroupID()."
		");
		list($order) = mysql_fetch_array($q);
		$this->ProductOrder = $order+1; // can't use setOrder(); here
		return parent::insert();
	}
	
	public function getSize(){
		return mysql_num_rows(self::query("
			SELECT 1
			FROM ".$this->getTableName()."
			WHERE GroupID = ".$this->getGroupID()."
		"));
	}
	
	/**
	 * delete() removes this object from the database
	 */
	public function delete($extend=''){
		self::query("
			UPDATE ".$this->getTableName()."
			SET ProductOrder = ProductOrder-1
			WHERE 
				GroupID = ".$this->getGroupID()." 
				AND ProductOrder > ".$this->getOrder()."
		");
		parent::delete();
	}
	
	/**
	 * set the product to the last position in case of duplicate
	 * taking into consideration that deleted product is set to the end
	 * @return unknown_type
	 */
	public function setLastPosition(){
		$q = self::query("
			SELECT MAX(ProductOrder)
			From ".$this->getTableName()."
			INNER JOIN Produit ON ProductGroupOrder.ProductID = Produit.ID
			LEFT JOIN ModifProduitStand ON Produit.ID = ModifProduitStand.ID
			WHERE GroupID = ".$this->getGroupID()." 
			AND ModifProduitStand.deleted IS NULL
		");
		list($order) = mysql_fetch_array($q);
		$this->ProductOrder = $order+1; // can't use setOrder(); here
	}
	
}