<?php
error_reporting(E_ALL ^ E_NOTICE); // TODO someday remove E_NOTICE and fix the errors :/
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItem.class.php');
/**
 * this class is parent to BAjax, BPage, BView, BClass
 * it just provides for the whole backoffice (restricted+private):
 *  - right/permission functions
 *  - file functions
 *  - request parameter functions
 */
class BackOffice {

	/**
	 * current permission
	 * can be: CLIENT STAG COMMERCIAL ON
	 * respectively means: CUSTOMER OUTSOURCER COMMERCIAL ADMIN
	 * @var string $permission
	 */
	protected static $permission;

	/**
	 * reference to the page manager.
	 * this is just a shortcut, avoid to call the function from Application all the time
	 * @var ClientScriptManager $csm
	 */
	protected $csm;

	/**
	 * list of views for which we have included their css and js files in the response
	 * this is part of the system which prevent to resend the same css or js inside an ajax response
	 * @var string[] $views filename
	 */
	protected static $views = array();

	/**
	 * __construct()
	 * Will set the CSM: $this->csm
	 */
	public function __construct() {
		if( self::useConsole() ){
			self::debug("__construct::".get_class($this),'obj');
		}
		$this->csm = Application::getPage()->getCSM();
	}

	final static function includeBFile($file){
		require_once(Application::getPathBeginning().'/restricted/BackOffice/'.$file);
	}

	final static function includeItem($file){
		require_once(Application::getPathBeginning().'/restricted/Items/'.$file);
	}

	/**
	 * includeFiles() will include the JS/CSS files similar to the class name
	 * work any .class.php file  (will replace it by .js or .css)
	 * @param string $path, must indicate __FILE__ (fix..)
	 * @param boolean $css, true will include .css file
	 * @param boolean $js, true will include .js file
	 * @return string[] $files (the name of the files registered)
	 */
	protected function includeFiles($path,$css,$js){
		$file = mb_substr($path, mb_strpos($path, '/restricted/', 0, PROJECT_CHARSET), -9, PROJECT_CHARSET);
		$files = array();
		if( $css ){
			$files['css'] = $file.'css';
			$this->csm->registerCssFile($files['css']);
		}
		if( $js ){
			$files['js'] = $file.'js';
			$this->csm->registerScriptFile($files['js']);
		}
		return $files;
	}

	/**
	 * isAdminLoggedIn() tells if we are in or coming from private
	 * @return boolean, true if from private
	 */
	final static function isAdminLoggedIn(){
		return ( //TODO security fix on the next line..
				preg_match("/\/private\//",Application::getServerValue('REQUEST_URI'))
			||
				Application::getRequestParameterValue('w') == Application::getBaseW2Ai()
		);

	}

	/**
	 * getPermission() returns the current permission the user is having
	 * this function will look in GET/POST parameters
	 * @param optional string $permission if you want to force the permission you want to test
	 * @return string $permission
	 * @see self::$permission
	 */
	final static function getPermission($permission=false){
		if( $permission !== false ){
			return mb_strtoupper($permission, PROJECT_CHARSET); //TODO switch with 4 cases?
		}
		if( !self::$permission ){
			if( Application::isSetRequestParameter('permission')){
				self::$permission = mb_strtoupper(Application::getRequestParameterValue('permission'), PROJECT_CHARSET);
			}else if( Application::isSetRequestParameter('droit')){
				self::$permission = mb_strtoupper(Application::getRequestParameterValue('droit'), PROJECT_CHARSET);
			}else if( Application::isSetRequestParameter('profil')){
				self::$permission = mb_strtoupper(Application::getRequestParameterValue('profil'), PROJECT_CHARSET);
			}else{
				global $droit;
				self::$permission = mb_strtoupper($droit, PROJECT_CHARSET);
			}
			if( !self::$permission ){
				if( self::isAdminLoggedIn() ){
					self::$permission = 'ON';
				}
				else{
					self::$permission = 'CLIENT';
				}
			}
		}
		return self::$permission;
	}

	final static function isClient($permission=false){
		return (self::getPermission($permission) == 'CLIENT');
	}

	final static function isOutSourcer($permission=false){
		return (self::getPermission($permission) == 'STAG');
	}

	final static function isAdmin($permission=false){
		return (self::getPermission($permission) == 'ON');
	}

	final static function isCommercial($permission=false){
		return (self::getPermission($permission) == 'COMMERCIAL');
	}

	final static function isTranslator($permission=false){ //TODO remove after new validation interface
		return (self::getPermission($permission) == 'TRAD');
	}

	final static function isComparison($permission=false){ //TODO remove after new validation interface
		return (self::getPermission($permission) == 'COMP');
	}

	/**
	 * isAuthenticatedAs() tells whether the user is authenticated as the profil $permission
	 * @param string $permission
	 * note that it will return true if the permssion provided is INTERNE and the current user is not a customer
	 * @return boolean, true if the user has the permission $permission
	 */
	final static function isAuthenticatedAs($permission){
		if( self::getPermission($permission) == 'INTERNE' && !self::isClient() ){
			return true;
		}
		return (self::getPermission() == mb_strtoupper($permission, PROJECT_CHARSET));
	}

	/**
	 * authenticate() checks if the user can access the ressource
	 * @return true if allowed, false if prohibited
	 */
	final static function authenticate(){
		if( is_numeric($s = self::parameter('s')) ){ // anybody trying to access a company should have its password
			list($w) = mysql_fetch_row(AbstractItem::query("
				SELECT PWD
				FROM Societe
				WHERE ID = " . (int)$s));
			if (mb_strpos(self::parameter('w'), $w, 0, PROJECT_CHARSET) === false ){
				return false;
			}
		}
		if( self::isOutSourcer() && !Application::isSetRequestParameter('ajax') ){ // show username in red (not for ajax requests)
			require_once(Application::getPathBeginning().'/restricted/restricted_auth.fun.php');
			authenticate_ve_user();
		}
		return(
			self::isAdminLoggedIn() // private/
			||
			((self::isAdmin()||self::isComparison()) && (mb_strpos(self::parameter('w'),Application::getBaseW2Ai(), 0, PROJECT_CHARSET) !== false || !Url::ipExterne()))
			||
			(self::isOutSourcer() && (mb_strpos(self::parameter('w'),Application::getBaseW2Ai(), 0, PROJECT_CHARSET) !== false || mb_strpos(self::parameter('w'),Application::getWOutSourcing(), 0, PROJECT_CHARSET) !== false || !Url::ipExterne()))
			||
			self::isCommercial()
			||
			self::isClient()
			||
			self::isTranslator()
		);
	}

	/** DEPRECATED
	 * TODO this is supposed to disappear, it just passes the $profil parameter to the old popups
	 * getProfil() returns a "profil" for the log_actions
	 * @param string
	 */
	final static function getProfil($permission=false){
		if( self::isOutSourcer($permission) || self::isAdmin($permission) ){
			return 'INTERNE';
		}
		return 'CLIENT';
	}

	/**
	 * getUser() returns the name of the user logged in for admins
	 * @return string
	 */
	final static function getUser(){
		if(Application::isSetCookieVariable('VE_USER')){
			return Application::getCookieValue('VE_USER');
		}
		elseif(Application::isSetRequestParameter('user')){
			return Application::getRequestParameterValue('user');
		}
		else{
			return ''; //TODO ?
		}
	}

	/**
	 * getPassword() ?
	 * @param boolean $customerOnly
	 */
	final static function getPassword($customerOnly=false){
		$password = '';
		if( Application::isSetRequestParameter('w') ){
			$password = Application::getRequestParameterValue('w');
		}
		if( $customerOnly ){
			return mb_substr($password, 0, mb_strpos($password, 'TiNo', 0, PROJECT_CHARSET), PROJECT_CHARSET);
		}
		return $password;
	}

	/**
	 * parameter() returns the parameter $name from GET/POST
	 * @param string $name
	 * @return mixed or false if not found
	 */
	final static function parameter($name){
		if( Application::isSetRequestParameter($name)){
			return Application::getRequestParameterValue($name);
		}
		return false;
	}

	/**
	 * getInterfaceLanguage() returns the display language we want for some interfaces (SearchKW)
	 */
	final static function getInterfaceLanguage(){
		return Application::getRequestParameterValue('interfaceLanguage',Application::getLanguage());
	}

	/**
	 * isDEV() will return true if we are in development environment
	 * @return boolean
	 */
	final static function isDEV(){
		return (Application::getContext() == 'DEV');
	}

	/**
	 * useConsole() will return true if the cookie 'console' is set
	 * @return boolean
	 */
	final static function useConsole(){
		$return = false;
		if(isset($_COOKIE['console'])){
			$return = $_COOKIE['console'] == 'enabled';
		}
		return $return;
	}

	static $debugs = array();
	final static function debug($text,$class='text'){
		if( is_array($text) ){
			foreach( $text as $part ){
				self::debug($part,$class);
			}
		}
		else{
			self::$debugs[] = array($text,$class,microtime(true));
		}
	}

	final static function printDebug($url){
		$html = '<div class="responseURL">'.$url.'</div>';
		foreach( BackOffice::$debugs as $i => $debug ){
			$html .= '
				<div class="debug'.$debug[1].'">
					'.$debug[0].'
				</div>
			';
			if( isset(BackOffice::$debugs[$i+1]) && ($delta = BackOffice::$debugs[$i+1][2]-$debug[2]) > 0.01 ){
				$html .= '<div class="debugTime">'.$delta.'ms</div>';
			}
		}
		return '<div class="responseLog">'.$html.'</div>';
	}

	/**
	 * Log frequency of access to scriptname and information on cookie VE_USER for first visit
	 * @param $scriptname
	 * @param $isCron
	 * @return no return
	 */
	static function logInterface($scriptname, $isCron = true){
		//extracting cookie information
		if(!empty($_COOKIE))
			$cookie_information = Application::getCookieValue('VE_USER', null);

		$sql=" SELECT * FROM BackendLogVisit WHERE script='".$scriptname."'";
		$res = mysql_load_balanced_query($sql);
		if($res and mysql_num_rows($res)>0){
			$updateSql=" UPDATE BackendLogVisit SET visit_count = (visit_count + 1) WHERE script='".$scriptname."'";
			$res = mysql_load_balanced_query($updateSql);
		}else{
			$insertSql=" INSERT IGNORE BackendLogVisit (script, isCron, cookie_content ,created_date) Values ('$scriptname', '$isCron', '$cookie_information', CURRENT_TIMESTAMP) ";
			$res = mysql_load_balanced_query($insertSql);
		}
	}
}
?>