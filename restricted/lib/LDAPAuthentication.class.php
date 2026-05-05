<?php
/**
 * This class manages user authentication using LDAP
 */
class LDAPAuthentication{
	/**
	 * global object. useful for CSM.
	 */
	protected $objGlobal;
	/**
	 * User ID
	 * @var string
	 */
	protected $LDAPUser;
	/**
	 * Host LDAP
	 * ldap1.directindustry.com
	 */
	protected $LDAPHost="10.80.41.1";
	/**
	 * User with rights
	 * "uid=login_interface,ou=Sysop,o=VirtualExpo","cmoalinterface!"
	 */
	protected $LDAPConnectionString="cn=supervisor,o=VirtualExpo";
	protected $LDAPConnectionStringPassword="Gest!onLD@P!";
	/**
	 * User Password
	 * @var string
	 */
	protected $LDAPPassword;
	/**
	 * user groups
	 * @var array
	 */
	protected $LDAPGroup = array();
	/**
	 * true if user is authentified
	 * @var boolean
	 */
	protected $isAuthenticated;
	/**
	 * group of links that can be accessed based on user's group
	 * @var array
	 */
	protected $AuthorizedLinks = array();
	/**
	 * error message to be shown
	 * @var string
	 */
	protected $ErrorMessage;
	/**
	 * color of display message
	 * @var string
	 */
	protected $textColor;

	protected $LDAPConnection;

    /**
     * Helper de texte.
     *
     * @var TextCleaningHelper
     */
    private $_textCleaningHelper;

	/**
	 * constructor
	 */
	public function __construct($noConnection=false){
		$this->LDAPConnection = ldap_connect($this->LDAPHost);
		$this->textColor = "#FF0000;";
		$this->LDAPUser = (isset($_REQUEST['LDAPUser'])?$_REQUEST['LDAPUser']:(isset($_SESSION['LDAPUser'])?$_SESSION['LDAPUser']:''));
		$this->LDAPPassword = (isset($_REQUEST['LDAPPassword'])?$_REQUEST['LDAPPassword']:(isset($_SESSION['LDAPPassword'])?$_SESSION['LDAPPassword']:''));
		$this->isAuthenticated = $this->connectToLDAP();
        $this->_textCleaningHelper = Application::getIocComponent('TextCleaningHelper');
		$this->setListOfAuthorizedInterface();
	}

	public function LDAPBindSearch(){
		if (ldap_bind($this->LDAPConnection,$this->LDAPConnectionString,$this->LDAPConnectionStringPassword)){
			return true;
		}
		else{
			return false;
		}
	}


	public function __destruct(){
		ldap_close($this->LDAPConnection);
	}


	/**
	 * Authenticate user using LDAP
	 * @return boolean
	 */
	private function connectToLDAP(){
		$return = true;
		if($this->LDAPUser == '' || $this->LDAPPassword == ''){
			$return = false;
			$this->ErrorMessage = "Username and Password must be filled.";
		}
		else{
			if(!is_resource($this->LDAPConnection)){
				$return = false;
				$this->ErrorMessage = "Could not connect to server. Please try again later.";
			}
			else{
				if(!$this->LDAPBindSearch()){
					$return = false;
					$this->ErrorMessage = "Could not bind to the server.";
				}
				else{
					$searchUserDN = ldap_search($this->LDAPConnection,"o=VirtualExpo","uid=".$this->LDAPUser);
					if(ldap_count_entries($this->LDAPConnection,$searchUserDN) != 1){
						$return = false;
						$this->ErrorMessage = "Error in processing username.";
					}
					else{
						$infoSearchDN = ldap_get_entries($this->LDAPConnection,$searchUserDN);
						$LDAPBind = ldap_bind($this->LDAPConnection,$infoSearchDN[0]['dn'],$this->LDAPPassword);
						if(!$LDAPBind){
							$return = false;
							$this->ErrorMessage = "Your username or password is wrong ";
						}
						else{
							$this->textColor = "#00CC00";
							$searchUserGroup = ldap_search($this->LDAPConnection,"o=VirtualExpo","memberUid=".$this->LDAPUser);
							$infoSearchGroup = ldap_get_entries($this->LDAPConnection,$searchUserGroup);
							foreach($infoSearchGroup as $index => $groupDetail){
								if($index !== 'count'){
									$this->LDAPGroup[] = $groupDetail['cn'][0];
								}
							}
							$_SESSION['userName'] = $infoSearchDN[0]['displayname'][0];
							$_SESSION['LDAPUser'] = $this->LDAPUser;
							$_SESSION['LDAPPassword'] = $this->LDAPPassword;
						}
					}
				}
			}
		}
		return $return;
	}
	/**
	 * to access attribute $isAuthenticated
	 * @return boolean
	 */
	public function isAuthenticated(){
		return $this->isAuthenticated;
	}
	/**
	 * set attribute $AuthorizedLinks with array of interfaces
	 * contains all accessable interfaces grabbed from list of interface for each of user's group
	 */
	private function setListOfAuthorizedInterface(){
		include_once(Application::getPathBeginning()."/conf/ListOfAuthorizedInterface.php");
		$completeList = array();
		$combinedInterfaceList = array();
		foreach($this->LDAPGroup as $group){
			if(empty($combinedInterfaceList)){
                if(in_array($group, $interfaceList)) {
				    $combinedInterfaceList = array_merge($combinedInterfaceList,$interfaceList[$group]);
				    foreach($combinedInterfaceList as $index => $detail){
					    $detail['group'] = $group;
					    $completeList[] = $detail;
				    }
                }
			}
			else{
				foreach($interfaceList[$group] as $i => $toBeAddedDetail){
					$insert = true;
					foreach($combinedInterfaceList as $j => $availableDetail){
						$differentData = array_diff_assoc($availableDetail,$toBeAddedDetail);
						if(empty($differentData)){
							$insert = false;
							break;
						}
					}
					if($insert){
							$toBeAddedDetail['group'] = $group;
							array_push($combinedInterfaceList,$toBeAddedDetail);
							array_push($completeList,$toBeAddedDetail);
					}
				}
			}
		}
		$this->AuthorizedLinks = $completeList;
	}
	/**
	 * get attribute $AuthorizedLinks which contains list of interfaces
	 * @return array
	 */
	public function getListOfAuthorizedInterface(){
		return $this->AuthorizedLinks;
	}
	/**
	 * determine whether user is authorized or not to access the interface as requested
	 * @param $requestedURL link that user wants to access
	 * @return boolean
	 */
	public function isAuthorized($requestedURL){
		$return = false;
		if($requestedURL == ''){
			$this->textColor = "#3366FF";
			$this->ErrorMessage = "Please select available interface.";
		}
		else{
			$requestedURL .= ".php";
			if($this->isAuthenticated() && !empty($this->AuthorizedLinks)){
				foreach($this->AuthorizedLinks as $index => $linkDetail){
					if($requestedURL === $linkDetail['URL']){
						$return = true;
						$_SESSION['LDAPGroup'] = $linkDetail['group'];
						break;
					}
				}
			}
			if(!$return){
				$this->textColor = "#FF0000;";
				$this->ErrorMessage = "Sorry, you are not authorized to access this interface. Please select available interface.";
			}
			else{
				$authenticationKey = 'auth'.str_replace(".php","",$requestedURL);
				$_SESSION[$authenticationKey] = 1;
			}
		}
		return $return;
	}
	/**
	 * determine whether user has right to access at the interface
	 * @return boolean
	 */
	public function hasRightOnInterface(){
		$currentScript = substr_replace($_SERVER['PHP_SELF'],"",0,strripos($_SERVER['PHP_SELF'],"/")+1);
		if($this->isAuthenticated() && !empty($this->AuthorizedLinks)){
			foreach($this->AuthorizedLinks as $index => $linkDetail){
				if($currentScript === $linkDetail['URL']){
					return true;
				}
			}
		}
		return false;
	}
	/**
	 * set particular session needed for further processing
	 */
	public function setRequestedURLSession(){
		$currentScript = str_replace(".php","",substr_replace($_SERVER['PHP_SELF'],"",0,strripos($_SERVER['PHP_SELF'],"/")+1));
		$_SESSION['LastLoginPage'] = $currentScript;
	}
	/**
	 * when user is not authenticated yet to access particular interface
	 * user will be redirected to entry point (authentication page)
	 * @return string HTML
	 */
	public function redirectToAuthenticationPage(){
		return '
	<html>
		<head>
			<title>Requested Page</title>
		</head>
		<body onload="document.login.submit();">
			<form action="authentication.php?referer='.$_SESSION['LastLoginPage'].'" name="login" method="post">
				<input type="hidden" name="requestedLink" value="http://'.$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'].'" />
			</form>
		</body>
	</html>';
	}
	/**
	 * HTML code for displaying Authentication Box
	 * @return string HTML
	 */
	public function displayAuthenticationBox(){
		$html = '
		<div id="authenticationBox" class="divBox">
			<div class="divLogo">
		   <img class="siteLogo" src="http://img.directindustry.fr/images_' . strtolower(Application::getSiteId()) . '/2ai/logo-about.gif" />
		</div>
			<br />
			<table>
				<tr>
					<td colspan="2" class="infohome">
							Bienvenue sur les interfaces ' . Application::getSiteLabel() . ',<br/> nous vous souhaitons une agréable session de travail.
					</td>
				</tr>
				<tr>
    				<td id="message" colspan="2" class="info" >
        				<font style="color: #FF0000;">
            				You are not identified. Please login in.
						</font>
    				</td>
				</tr>
				<tr>
					<td colspan="2" style="text-align:center;">
						<table style="margin:auto;margin-top:5px;">
							<tr>
			    				<td class="label">Nom d\'utilisateur :</td>
			   					<td class="inputData"><input type="text" id="userName" value="" /></td>
							</tr>
							<tr>
			    				<td class="label">Mot de passe :</td>
			   					<td class="inputData"><input type="password" id="password" value="" onkeypress="userAuthentication(event);" /></td>
							</tr>
							<tr>
			    				<td class="label">Interface :</td>
			   					<td class="inputData">
			   						<div id="interfaceList">
			        					<select id="interface" onselect="redirectToInterface();">
			        					</select>
			        				</div>
			    				</td>
							</tr>
						</table>
					</td>
				</tr>
				<tr style="height: 50px;">
    				<td colspan="2" style="text-align:center;"><input type="button" id="submit" value="Submit" onclick="userAuthenticationWithoutEnter();" /></td>
				</tr>
			</table>
		</div>';
		return $html;
	}
	/**
	 * register related CSS file via CSM
	 */
	public function scriptCSS(){
		Application::getPage()->getCSM()->registerCssFile('/restricted/css/authenticationBox.css');
	}
	/**
	 * register related JavaScript file via CSM
	 */
	public function scriptJS(){
		Application::getPage()->getCSM()->registerScriptFile('/lib/jquery/jquery.js');
		Application::getPage()->getCSM()->registerScriptFile('/restricted/js/authenticationBox.js');
	}
	/**
	 * getter for attribute textColor
	 */
	public function getTextColor(){
		return $this->textColor;
	}
	/**
	 * getter for attribute ErrorMessage
	 */
	public function getErrorMessage(){
		return $this->ErrorMessage;
	}
	/**
	 * To add an outsourcer in LDAP
	 * @return string error message or true if sucessful
	 */
	public function addUserIntoLDAPDirectory($outsourcerDetail,$ou){
		if(!$this->LDAPConnection){
			return "Could not connect to server.";
		}
		else{
			if(!$this->LDAPBindSearch()){
				return "Could not bind to the server.";
			} else {
				$infoUser["objectclass"][0] = 'posixAccount';
	            $infoUser["objectclass"][1] = 'top';
	            $infoUser["objectclass"][2] = 'inetOrgPerson';
	            $infoUser["objectclass"][3] = 'shadowAccount';
				$infoUser["givenname"] = $this->_textCleaningHelper->ucFirst(mb_strtolower($outsourcerDetail['FirstName'], PROJECT_CHARSET));
	           	$infoUser["sn"] = mb_strtoupper($outsourcerDetail['Name'], PROJECT_CHARSET);
	            $infoUser["cn"] = $infoUser["givenname"]." ".$infoUser["sn"];
	            $infoUser["uid"] = mb_strtolower($infoUser["givenname"], PROJECT_CHARSET) . "." . mb_strtolower($infoUser["sn"], PROJECT_CHARSET);
				$infoUser["displayname"]= $infoUser["givenname"] . " " . mb_strtoupper($outsourcerDetail['Name'], PROJECT_CHARSET);
	            $infoUser["userpassword"] = '{MD5}' . base64_encode(pack('H*',md5($outsourcerDetail['Password'])));
	            $infoUser["gidnumber"] = 6800;
	            $infoUser["uidnumber"] = $this->generateUidNumber();
	            $infoUser["homedirectory"] = '/home/users/'.$infoUser["uid"];
	            $infoUser["loginshell"] = '/sbin/nologin';
	            $infoUser["mail"] = $outsourcerDetail['Email'];
	            $addUserResult = ldap_add($this->LDAPConnection,"uid=".$infoUser["uid"].",ou=".$ou.",o=VirtualExpo",$infoUser);
	            if($addUserResult){
	            	$group = "cn=".$outsourcerDetail["Profil"].",ou=".$ou.",o=VirtualExpo";
	            	$newGroupInfo['memberUid'] =  $infoUser["uid"];
	            	$addUserGroup = ldap_mod_add($this->LDAPConnection,$group,$newGroupInfo);
	            	if($addUserGroup){
	            		return true;
	            	}
	            	else{
	            		return "LDAP Error: ".ldap_error();
	            	}
	            }
	            else{
					return "LDAP Error: ".ldap_error();
				}
			}
	    }
	    return false;
	}

	public function generateUidNumber(){
		if(!$this->LDAPConnection){
			return false;
		}
		else{
			if(!$this->LDAPBindSearch()){
				return false;
			}
			else{
				$searchUserDN = ldap_search($this->LDAPConnection,"o=VirtualExpo","uidnumber=*",array("uidnumber"));
				if(ldap_count_entries($this->LDAPConnection,$searchUserDN) ==0){
					return false;
				}
				else{
					$infoSearchDN = ldap_get_entries($this->LDAPConnection,$searchUserDN);
					$allUidNumber=array();
					foreach($infoSearchDN as $data){
						$allUidNumber[]=(int)$data['uidnumber'][0];
					}
					$maxAllUidNumber=max($allUidNumber);
					return $maxAllUidNumber+1;
				}
			}
		}
	}
	/**
	 * To modify an outsourcer in LDAP
	 * @return string error message or true if sucessful
	 */
	public function modifyUserIntoLDAPDirectory($outsourcerDetail,$ou){
		if(!$this->LDAPConnection){
			return "Could not connect to server.";
		}
		else{
			if(!$this->LDAPBindSearch()){
				return "Could not bind to the server.";
			}
			else {
				$infoUser["objectclass"][0] = 'posixAccount';
	            $infoUser["objectclass"][1] = 'top';
	            $infoUser["objectclass"][2] = 'inetOrgPerson';
	            $infoUser["objectclass"][3] = 'shadowAccount';
                $infoUser["givenname"] = $this->_textCleaningHelper->ucFirst(mb_strtolower($outsourcerDetail['FirstName'], PROJECT_CHARSET));
	           	$infoUser["sn"] = mb_strtoupper($outsourcerDetail['Name'], PROJECT_CHARSET);
	            $infoUser["cn"] = $infoUser["givenname"]." ".$infoUser["sn"];
	            $uid = mb_strtolower($infoUser["givenname"], PROJECT_CHARSET) . "." . mb_strtolower($infoUser["sn"], PROJECT_CHARSET);
	            $infoUser["userpassword"] = '{MD5}' . base64_encode(pack('H*',md5($outsourcerDetail['Password'])));
	            $infoUser["gidnumber"] = 6800;
	            $infoUser["homedirectory"] = '/home/users/'.$infoUser["uid"];
	            $infoUser["loginshell"] = '/sbin/nologin';
	            $infoUser["mail"] = $outsourcerDetail['Email'];
	            $addUserResult = ldap_modify($this->LDAPConnection,"uid=".$uid.",ou=".$ou.",o=VirtualExpo",$infoUser);
	            if($addUserResult){
	            	$this->removeUserInGroup($uid,$ou);
	            	// add user in his new group
	            	$group = "cn=".$outsourcerDetail["Profil"].",ou=".$ou.",o=VirtualExpo";
	            	$newGroupInfo['memberUid'] =  $uid;
	            	$addUserGroup = ldap_mod_add($this->LDAPConnection,$group,$newGroupInfo);
	            	if($addUserGroup){
	            		return true;
	            	}
	            	else{
	            		return "LDAP Error: ".ldap_error();
	            	}
	            }
	            else{
					return "LDAP Error: ".ldap_error();
				}
			}
	    }
	    return false;
	}

	public function removeUserInGroup($uid,$ou){
		if(!$this->LDAPBindSearch()){
			return false;
		}
		else{
			$searchUserGroup = ldap_search($this->LDAPConnection,"ou=".$ou.",o=VirtualExpo","memberUid=".$uid);
			$infoSearchGroup = ldap_get_entries($this->LDAPConnection,$searchUserGroup);
			$oldGroup=array();
			foreach($infoSearchGroup as $index => $groupDetail){
				if($index !== 'count'){
					$this->LDAPGroup[] = $groupDetail['cn'][0];
				}
			}
			// remove user of olds groups
		    foreach($oldGroup as $groupName){
				$group = "cn=".$groupName.",ou=".$ou.",o=VirtualExpo";
				$newGroupInfo['memberUid'] =  array($uid);
				$addUserGroup = ldap_mod_del($this->LDAPConnection,$group,$newGroupInfo);
			}
			return true;
		}
	}

	public function removeUser($uid,$ou){
		if(!$this->LDAPBindSearch()){
			return false;
		}
		else{
			echo("uid=".$uid.",ou=".$ou.",o=VirtualExpo");
			ldap_delete($this->LDAPConnection,"uid=".$uid.",ou=".$ou.",o=VirtualExpo");
			if($this->removeUserInGroup($uid,$ou)){
				return true;
			}
			else{
				return false;
			}
		}
	}
	/**
	 * Test if an user exists
	 */
	public function userExists($uid){
		if(!$this->LDAPBindSearch()){
			return false;
		}
		else{
			$searchUserDN = ldap_search($this->LDAPConnection,"o=VirtualExpo","uid=".$uid);
			if(ldap_count_entries($this->LDAPConnection,$searchUserDN) != 1){
				return false;
			}
			else{
				return true;
			}
		}
	}

	public function updateOutsourcerInLDAP($outsourcerDetail){
		$uid = mb_strtolower($outsourcerDetail['FirstName'], PROJECT_CHARSET) . "." . mb_strtolower($outsourcerDetail['Name'], PROJECT_CHARSET);
		if($outsourcerDetail["ActiveStatus"]=='1'){
			if($this->userExists($uid)){
				$this->modifyUserIntoLDAPDirectory($outsourcerDetail,"Outsourceurs");
			}
			else{
				$this->addUserIntoLDAPDirectory($outsourcerDetail,"Outsourceurs");
			}
		}
		else{
			$this->removeUser($uid,"Outsourceurs");
		}
	}
}
?>
