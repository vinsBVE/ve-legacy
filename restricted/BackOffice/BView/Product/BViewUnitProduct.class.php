<?php
BackOffice::includeBFile('BView/BView.class.php');
BackOffice::includeBFile('BClass/Modifiable/BClassCompany.class.php');
include_once(Application::getPathBeginning().'/restricted/lecteurVideo.class.php');
class BViewUnitProduct extends BView{

	protected $companyPassword;

    /**
     * Objet Produit du backoffice.
     *
     * @var BClassProduct
     */
	protected $product;
	protected $view; // SubCat or Group
	protected $containerID;
	protected $order;
	protected $buttonInfo = array('www'=>'getLink','txt'=>'getText','video'=>'getVideo');
	protected $lecteurVideo;
	protected $nbDuplicateValue;
    protected $colorProduct;

	private $editable = true;
	protected $videoEditable = true;
	public $firstProduct = false;
	public $lastProduct  = false;

	public function __construct($product,$view,$containerID,$order) {
		parent::__construct();

		$this->includeFiles(__FILE__,true,true);
		$this->product = $product;
		if( $this->product->getCompanyID() == $this->parameter('s') ){
			$this->companyPassword = $this->parameter('w');
		}

		$this->view = $view;
		$this->containerID = $containerID;
		$this->order = $order;
		$this->lecteurVideo = new lecteurVideo('lecteurVideo');
		$this->lecteurVideo->nouvelleVideoAuthorise = true;
        $this->lecteurVideo->menuAjouter = true;
        $this->lecteurVideo->menuSupprimer = true;
        $this->csm->registerScriptFile('/restricted/ConversionMFt.js');
		$this->csm->registerHeadVar('newIcon','$("<img>").attr("src","'.$this->renderImageURL('layout/ico_new.gif').'").addClass("newIcon")',false);

		//On active le js uniquement si l'utilisateur est admin (BUG#2418)
		if(self::isAdmin()){
		    $this->csm->registerEndEval('BViewListProductContainer',
										'if(typeof detectNewProduct==\'function\')
											detectNewProduct();');
		}
        $this->nbDuplicateValue = 0;
        $this->colorProduct = 'green';
	}

	public function setProductPosition($length,$counter) {
		$this->firstProduct = ( $length == 1 || $counter == 0 );
		$this->lastProduct = ( $length == 1 || $counter == $length - 1 );
	}

    /**
     * Set the count of duplicate value.
     *
     * @param type integer
     * @param type string
     */
	public function setNbDuplicateValue($nbDuplicateValue, $colorProduct) {
        $this->nbDuplicateValue = $nbDuplicateValue;
        $this->colorProduct = $colorProduct;
    }

    /**
     * Return the color for the display of the product.
     *
     * @return type string
     */
    public function getColorProduct() {
        return $this->colorProduct;
    }

	final public function isEditable(){
		return $this->editable;
	}

	final public function setEditable($editable=true){
		return $this->editable = $editable;
	}

	public function initialize_helpZone(){
		//helpzone initialisation
		if($this->firstProduct){
			$class = array("helpzoneClass");
			$uniqueId = $this->containerID;
			$this->helpzone_order_button = BView::getHelpZoneBalise('droiton', 'infosprodboutonorder', null , $class, $uniqueId);
			$this->helpzone_visible_button = BView::getHelpZoneBalise('droiton', 'infosprodboutonvisible', null , $class, $uniqueId);
			$this->helpzone_duplicate_button = BView::getHelpZoneBalise('droiton', 'infosprodboutondupp', null , $class, $uniqueId);
			$this->helpzone_definition = BView::getHelpZoneBalise('droiton', 'infosproddefinition', null , $class, $uniqueId);
			$this->helpzone_videoButton = BView::getHelpZoneBalise('droiton', 'infosprodicovideo', null , $class, $uniqueId);
			$this->helpzone_imageButton = BView::getHelpZoneBalise('droiton', 'infosprodimage', null , $class, $uniqueId);
			$this->helpzone_txtButton = BView::getHelpZoneBalise('droiton', 'infosprodicotext', null , $class, $uniqueId);
			$this->helpzone_wwwButton = BView::getHelpZoneBalise('droiton', 'infosprodicowww', null , $class, $uniqueId);
			$this->helpzone_linkButton = BView::getHelpZoneBalise('droiton', 'infosprodicourl', null , $class, $uniqueId);
			$this->helpzone_newDate = BView::getHelpZoneBalise('droiton', 'infosprodzonedate', null , array(), $uniqueId);
			$this->helpzone_specification = BView::getHelpZoneBalise('droiton', 'infosprodmarque', null , array(), $uniqueId);
			$this->helpzone_length = BView::getHelpZoneBalise('droiton', 'infosprodlongueur', null , array(), $uniqueId);
			$this->helpzone_delete = BView::getHelpZoneBalise('droiton', 'infosprodstagsupp', null , $class, $uniqueId);
		}
	}

	public function imgBorder($size=1){
		if( !$this->product->hasCorrectDimension() ){
			return 'border:'.$size.'px solid red;color:red;';
		}
		return 'border:1px solid #BDBDBD;';
	}

	public function onlineOpacity($includeTag=false){
		$opacity = '';
		$label = 'opacity_'.$this->product->getProductID();

		if( !$this->product->getProductStatus() ){
			$opacity = 'offlineOpacity';
		}

		if( $includeTag ){
			return ' class="'.$opacity.' '.$label.'"';
		}

		return ' '.$opacity.' '.$label.' ';
	}

	public function getIcon($name, $language, $extra='') {
		$function = $this->buttonInfo[$name];
		$object = $this->product->$function($language);

		if ($object) {
			$status = 'ok';
		} else {
			$status = 'no';
		}

		if( $name == 'www' && $status == 'ok' ){
			if ($this->product->checkBrokenLinks($language)) {
				$status = 'ko';
			}
		}

		if ('video' === $name) {
			$productID = $this->product->getProductID();
			if ($object) {
				$product_video_id =	$object->getID();
                $product_video_ExtVR =	$object->getExtVR();
             	$messageVideo = $this->lecteurVideo->getLibelleAction($product_video_id);

                if ($object->getStatus() == '1') {
					$onVideoClick = "lectureVideo(" . $product_video_id . ",'" . $productID . "','" . $language . "','produit', '" . $product_video_ExtVR . "' );";
				} else if ($object->getStatus() == '0') {
					$onVideoClick = "ajouter('" . $product_video_id . "','" . $productID . "','" . $language . "','produit');";
				} else {
					$onVideoClick = "";
				}

				if ($object->getStatus() == '0') {
					$status = 'no';
				} else if ($object->getStatus() != '1') {
					$status = 'tr';
				}

			} else {
				$messageVideo = $this->lecteurVideo->getLibelleAction('no');
				$onVideoClick = "lectureVideo(-1,'" . $productID . "','" . $language . "','produit');";
			}

			$company = new BClassCompany($this->product->getCompanyID());
			$parameter = "{s:'" . $this->product->getCompanyID() . "',w:'" . $this->getCompanyPassword() . "'}";
			$onVideoClick = "setJsVideoVarArray('" . $this->product->getCompanyID() . "','" . $this->getCompanyPassword() . "');"
                . "ifCanEditCompany(function(){" . $onVideoClick . "}, false, " . $parameter . ")";

			if(!$this->videoEditable){
				$onVideoClick = '';
			}
		}
		return $this->renderImage('2ai/' . $name . '-' . $status . '.gif', ' id="img_' . $name . '_' . $this->product->getProductID() . '_' . $language . '"' . $extra . ' onclick="' . $onVideoClick . '" alt="' . $messageVideo . '"');
	}

	public function renderNewInput($type='text'){
        if(self::isAdmin()){
            $jsFunction = 'detectNewProduct(this);';
        } else {
            $jsFunction = '';
        }
	    return '
			<input type="'.$type.'" size="12" name="CreationDate"
				class="adjustHeight CreationDate_'.$this->product->getProductID().'"
				id="CreationDate_'.$this->product->getProductID().'"
				value="' . $this->product->getCreationDate() . '"
				ondblclick="$(this).val($.datepicker.formatDate(\'yy-mm-dd\', new Date()))"
				onblur="set_product_data(this,'.$this->product->getProductID().');' . $jsFunction . '"
			/>
		';
	}

	protected function getCompanyPassword(){
		if( !$this->companyPassword ){
			BackOffice::includeItem("Company/ItemCompany.class.php");
			$item = new ItemCompany($this->product->getCompanyID(),'PWD');
			$this->companyPassword = $item->getPassword();
		}
		return $this->companyPassword;
	}

        /**
         * Detecter si un produit fait partie d'une campagne de newsletter.
         *
         * @return boolean
         */
        public function isInNewsletter() {
            return (TRUE === $this->product->IsInNewsletter());
        }

}
?>