<?php
/**
 * BView classes render HTML only
 * that means they should contain HTML ONLY!
 * they use business classes to read and render the data inside the HTML
 * @author mike
 */
require_once(Application::getPathBeginning().'/restricted/helpZone/helpZoneAffichage.class.php');
abstract class BView extends BackOffice{

    /**
     * images coordinates and size
     * IN /backofficeIcons.png
     * @var int[] x,y,width,height
     * or for these which have their full coordinate calculated inside the functions
     * @var int pos
     */
    protected $backofficeIcons = array(
         'thumbnail' => array(34, 88, 34, 25)
        ,'detail' => array(0, 88, 34, 25)
        // square icons pos
        ,'left' => 0
        ,'right' => 1
        ,'up' => 2
        ,'down' => 3
        ,'add' => 4
        ,'remove' => 5
        ,'ok' => 6
        ,'error' => 7
        ,'warning' => 8
        ,'edit' => 9
        ,'loading' => 10
        ,'confirm' => 11
        ,'search' => 12
        ,'info' => 13
        ,'copy' => 14
        ,'lowcase' => 15
        ,'google' => 16
        ,'add_white' => 17
        ,'minus_white' => 18
        ,'trash' => 19
        // flag
        , 'En' => 0
        , 'It' => 1
        , 'De' => 2
        , 'Fr' => 3
        , 'Es' => 4
        , 'Zh' => 5
        , 'Ja' => 6
        , 'Ru' => 7
        , 'Pt' => 8
	);

        protected $iconRows = array(32=>0,24=>32,16=>56);

	/**
	 * text colors for each languages
	 * @var array, associative (Languauge => HTML colors)
	 */
	public static $colors = array(
		'Fr' => '0000FF',
		'En' => 'FF0000',
		'Es' => 'FF6100',
		'It' => '008080',
		'De' => '000000'
	);

	function __construct(){
		parent::__construct();
		// HACK we must add this in head complement/var to avoid sending this again in ajax
		$this->csm->registerHeadComplement('BView','
			<style type="text/css">
				.BIcon{
					background: url('.LibUrl::getBaseUrl('img').'/backofficeIcons.png);
					vertical-align: middle;
					cursor: pointer;
					border: 0;
				}
				.BIcon:hover{
					opacity: 0.4;
					filter: alpha(opacity=40);
				}
				.BIconInactive{
					background: url('.LibUrl::getBaseUrl('img').'/backofficeIcons.png);
					border: 0;
					cursor: default;
				}
                .BStar {
					background: url('.LibUrl::getBaseUrl('img').'/backoffice/star.png);
					border: 0;
				}
			</style>
		');
	}

	/**
	 * includeFiles() - overriden to register the view, in ajax and page
	 * @param string $path
	 * @param string $css
	 * @param string $js
	 */
	protected function includeFiles($path,$css,$js){
		$class = mb_substr(basename($path), 5, -10, PROJECT_CHARSET);
		if( !isset(self::$views[$class]) ){
			self::$views[$class] = parent::includeFiles($path,$css,$js);
		}
	}

	/**
	 *
	 * @param $interface_name - refer to table Aide in e.g.droit_on
	 * @param $id - helpzone id
	 * @param $additionalStyle - to be in array to add specific style
	 * @param $className - enable add class class='abc'
	 * @return unknown_type
	 */
	public static function getHelpZoneBalise($interface_name , $id, $additionalStyle=null, $className=array(), $uniqueId=null){
		if(!self::isClient()){
			$helpzone = new helpZoneAffichage($interface_name,$id,"1px solid red", $additionalStyle, $uniqueId);
			return ' '.((count($className)>0)?'class="'.implode(" ", $className).'" ':'').' '.$helpzone->inTheBalise();
		}
	}

	public static function getHelpZoneDivWrapper($html, $class, $interface_name , $id, $additionalStyle=null){
		return '<div '.self::getHelpZoneBalise($interface_name, $id, $additionalStyle, $class).'>'
					.$html.
				'</div>';
	}

	/**
	 *
	 * @param $interface_name
	 * @param $id
	 * @param $additionalClass
	 * @param $uniqueId
	 * @param $floatbar whether the div from floating bar
	 * @return unknown_type
	 */
	public static function setHelpZone($interface_name, $id, $additionalClass=array(), $uniqueId='' , $floatbar = false ){
		$id = "helpzone_".$interface_name."_".$id.(!empty($uniqueId)?'_'.$uniqueId:'');
		$additionalClass[] = "helpzone_show";
		if($floatbar)
			$additionalClass[] = "helpzone_show_absolute";
		return ' id="'.$id.'" class="'.implode(" ", $additionalClass).'"';
	}

    /**
     * getOrderedLanguages() returns the list of language with the current language at the first position
     * @return string[]
     */
    static function getOrderedLanguages($withExtendedLanguage = FALSE) {
        return Application::getOrderedLanguages($withExtendedLanguage);
    }

	protected function renderImageURL($file){
		return 'https://'.make_url_site(Application::getLanguage(),'img').'/images_'.Application::getSiteId().'/'.$file;
	}

	/**
	 * renderImage() returns an <img> with src = $file
	 * @param string $file
	 * @param optional string $options intag attributes
	 * @param string $domain
	 * @param boolean $completedUri
	 * TODO import make_url_site which is in cookie.fun :/
	 */
	protected function renderImage($file, $options='', $completedUri = FALSE){
	    $url = 'https://' . make_url_site(Application::getLanguage(),'img') ;
	    if(FALSE === $completedUri) {
	        $url .= '/images_' . Application::getSiteId() . '/' ;
	    }
	    $url .= $file . '?r=' . time();
		$options = $this->addAttribute($options, 'alt', basename($file)); // alt is compulsory for <img>
		return '<img src="' . $url . '"' . $options . ' />';
	}

	/**
	 * Retourne la balise img d'une image produit.
	 *
	 * @param ImageBean $imageBean Bean de l'image à afficher.
	 * @param string $options intag attributes.
	 *
	 * @return string
	 */
	protected function renderProductImage(ImageBean $imageBean, $options = '') {
	    $strProductImageUrl = LibUrl::getUrlBackOfficeProductPicture($imageBean);
		$options = $this->addAttribute($options,'alt',basename($strProductImageUrl)); // alt is compulsory for <img>
		return '<img src="' . $strProductImageUrl . '"' . $options . ' />';
	}

	/**
	 * renderImage() returns an <img> with src = $file
	 * @param string $file
	 * @param optional string $options intag attributes
	 * @param string $domain
	 * @param boolean $completedUri
	 * TODO import make_url_site which is in cookie.fun :/
	 */
	protected function renderDefaultProductImage($strDefaultImageUrl, $options = '') {
		$options = $this->addAttribute($options,'alt',basename($strDefaultImageUrl)); // alt is compulsory for <img>
		return '<img src="' . $strDefaultImageUrl . '"' . $options . ' />';
	}

	/**
	 * renderFlag() returns the flag for the language $language
	 * @param string $language
	 * @param string $options intag attributes
	 * @return string HTML
	 */
	protected function renderFlag($language,$options='', $isInactive=false){
		return $this->renderBImage($this->backofficeIcons[$language]*22,72,22,14,$options,$language,$isInactive);
	}

	protected function renderButton($name,$options='',$title=false, $isInactive=false){
		return $this->renderBImage($this->backofficeIcons[$name][0],$this->backofficeIcons[$name][1],$this->backofficeIcons[$name][2],$this->backofficeIcons[$name][3],$options,$title,$isInactive);
	}

	protected function renderButton16($name,$options='',$title=false, $isInactive=false){ return $this->renderButtonX(16,$name,$options,$title,$isInactive); }
	protected function renderButton24($name,$options='',$title=false, $isInactive=false){	return $this->renderButtonX(24,$name,$options,$title,$isInactive); }
	protected function renderButton32($name,$options='',$title=false, $isInactive=false){ return $this->renderButtonX(32,$name,$options,$title,$isInactive); }

	private function renderButtonX($size,$name,$options='',$title=false, $isInactive=false){
		return $this->renderBImage($this->backofficeIcons[$name]*$size,$this->iconRows[$size],$size,$size,$options,$title,$isInactive);
	}

	private function renderBImage($x,$y,$w,$h,$options='',$title=false,$isInactive=false){
		$options = $this->addAttribute($options,'style','background-position: -'.$x.'px -'.$y.'px;width:'.$w.'px;height:'.$h.'px;',true);
		if( $isInactive ){
			$iconClass = 'BIconInactive';
		}
		else{
			$iconClass = 'BIcon';
		}
		$options = $this->addAttribute($options,'class',$iconClass,true);
		if( $title ){
			$options = $this->addAttribute($options,'title',$title);
		}
		return '<button '.$options.'></button>';
	}

	protected function renderContextMenu($name,$condition=''){
		if( $condition ){
			 $condition = '&& ('.$condition.') ';
		}
		return ' oncontextmenu="if( '.$name.'_Menu != undefined '.$condition.'){return '.$name.'_Menu.display(1,this);}"';
	}

	/**
	 * addAttribute() adds an attribute to a HTML tag
	 * @param string $source (HTML element)
	 * @param string $attribute (name of the attribute)
	 * @param string $value (value of the attribute)
	 * @param optional boolean $additive (true => if the attribute exists it will happens the value to it, false => the function will have no effect)
	 */
	private function addAttribute($source,$attribute,$value,$additive=false){
		$search = $attribute.'="';
		if( count($parts = explode($search,$source,2)) > 1 ){
			if( $additive ){
				return $parts[0].$search.$value.' '.$parts[1];
			}
			return $source;
		}
		return $source.' '.$search.$value.'"';
	}

}
?>
