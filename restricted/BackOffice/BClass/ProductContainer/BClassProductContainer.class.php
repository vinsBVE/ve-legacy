<?php
BackOffice::includeBFile('BClass/BClass.class.php');
BackOffice::includeBFile('BClass/Modifiable/BClassProduct.class.php');
require_once(Application::getPathBeginning().'/restricted/Items/ProductModification/ItemProductModificationCollection.class.php');
require_once(Application::getPathBeginning().'/restricted/Items/Product/ItemProductCollection.class.php');
/**
 * BClassProductContainer, parent class for containers
 * @author mike
 */
abstract class BClassProductContainer extends BClass {

	public $orderByNumeric = TRUE;

	/**
	 * list of product to display
	 * note: can be loaded from BViewListProductContainer
	 * or @see loadProductList($companyID)
	 * @var BClassProduct[order]
	 */
	public $productList = array();

	abstract protected function getContainerType();

	abstract public function getID();

	abstract protected function getProductIDs($companyID);

	/**
	 * this constructor can build 2 types of container
	 * @param optional int $ID, if no $ID given, will create a new container
	 * @examples
	 * 	creating a container = new BClassProductContainer-Type-();
	 * 	loading a container = new BClassProductContainer-Type-($ID);
	 */
	public function __construct($ID=array()){
		parent::__construct(array($this->getContainerType() => $ID));
	}

	public function setOrderBy($by){
		$this->orderByNumeric = ($by != 'alphabetic');
	}

	private function getStateName(){ // cant access to companyID :/
		return 'PC' . mb_substr($this->getContainerType(), -1, NULL, PROJECT_CHARSET) . Application::getRequestParameterValue('s').$this->getID(); // generate uniq name for cookies
	}

	/**
	 * getState() returns the display state
	 * @return string (hidden, thumbnail, detailed)
	 */
	public function getState(){
		if( isset($_COOKIE[$this->getStateName()]) ){
			return $_COOKIE[$this->getStateName()];
		}
        if('STAG' === Application::getRequestParameterValue('droit')) {
            return 'detail';
        }
		return 'thumbnail'; // default value
	}

	/**
	 * setState() sets the display state
	 * persistent for 1 day
	 * @param string (hidden, thumbnail, detailed)
	 */
	public function setState($state){
		setcookie($this->getStateName(),$state,time()+86400,'/');
		$_COOKIE[$this->getStateName()] = $state;
	}

	/**
	 * getProducts() returns the list of the product in the current container
	 * @param int $companyID
	 * @return BClassProduct[id]
	 */
	public function getProducts($companyID){
		$products = array();
		foreach ($this->getProductIDs($companyID) as $productId ){
			$products[$this->getProductOrder($productId)] = new BClassProduct($productId);
		}
		return $products;
	}

	public function loadProductList($companyID){
		$this->productList = $this->getProducts($companyID);
	}

	/**
	 * getProductsCount() returns how many products are inside this container
	 * this function should to be redeclared in subclasses
	 * @param int[] $productIDs
	 * @param int $companyID
	 * @return int
	 */
	public function getProductsCount($productIDs, $companyID){
		$collection = new ItemProductModificationCollection();
		return sizeof(array_diff($productIDs, $collection->getDeletedProductIDs($companyID)));
	}

	/**
	 * sortProducts() sort $this->productList before display
	 */
	public function sortProducts(){
        ksort($this->productList);

        // On parcourt le tableau en diminuant l'index, parce que celui-ci servira pour afficher l "ordre" du produit.
        $cpt = 0;
        foreach( $this->productList as $order => $product ) {
            $this->productList[$cpt] = $this->productList[$order];
            unset($this->productList[$order]);
            $cpt++;
        }

		// On tri par ordre alphabétique.
		if (FALSE === $this->orderByNumeric ) {
			@uasort($this->productList,array($this,'alphaOrder'));
		}
	}

	static function alphaOrder($productA,$productB){
        return strcasecmp(
			 $productA->getSpecification()
			,$productB->getSpecification()
		);
	}

}

?>