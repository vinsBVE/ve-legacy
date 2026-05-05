<?php
include_once(Application::getPathBeginning().'/restricted/lib/LDAPAuthentication.class.php');
switch($action){
	case 'verify'	:
						$objLDAPAuthentication = new LDAPAuthentication();
						if($objLDAPAuthentication->isAuthenticated()){
							$message = "Login Succeed!!";
							header("loginOK: 1");
						}
						else{
							$message = $objLDAPAuthentication->getErrorMessage();
						}
						echo '
						<font style="color: '.$objLDAPAuthentication->getTextColor().';">
							'.$message.'
						</font>';
						break;
	case 'redirect'	:
						if(!isset($_REQUEST['LDAPUser']) && isset($_SESSION['LDAPUser'])){
							$_REQUEST['LDAPUser'] = $_SESSION['LDAPUser'];
						}
						if(!isset($_REQUEST['LDAPPassword']) && isset($_SESSION['LDAPPassword'])){
							$_REQUEST['LDAPPassword'] = $_SESSION['LDAPPassword'];
						}
						$objLDAPAuthentication = new LDAPAuthentication();
						if($objLDAPAuthentication->isAuthorized($_SESSION['LastLoginPage'])){
							header("redirectOK: 1");
							echo $_SESSION['requestedURL'];
						}
						else{
							echo '
							<font style="color: '.$objLDAPAuthentication->getTextColor().';">
								'.$objLDAPAuthentication->getErrorMessage().'
							</font>';
						}
						break;
	case 'list'		:
						if(!isset($_REQUEST['LDAPUser']) && isset($_SESSION['LDAPUser'])){
							$_REQUEST['LDAPUser'] = $_SESSION['LDAPUser'];
						}
						if(!isset($_REQUEST['LDAPPassword']) && isset($_SESSION['LDAPPassword'])){
							$_REQUEST['LDAPPassword'] = $_SESSION['LDAPPassword'];
						}
						$objLDAPAuthentication = new LDAPAuthentication();
						if($objLDAPAuthentication->isAuthenticated()){
							echo '
							<select id="interface" onchange="redirectToInterface();">
								<option value="dtc">Sélectionner une interface</option>';
							$listInterfaces = $objLDAPAuthentication->getListOfAuthorizedInterface();
							foreach($listInterfaces as $index => $detail){
								if($detail['Visible']){
									$link = $detail['URL'];
									if($detail['Params']){
										$link .= "?".$detail['Params'];
									}
									echo '
									<option value="'.$link.'">'.$detail['Title'].'</option>';
								}
							}
							echo '
							</select>';
						}
						break;
	case 'setAccess':
						if(!isset($_REQUEST['LDAPUser']) && isset($_SESSION['LDAPUser'])){
							$_REQUEST['LDAPUser'] = $_SESSION['LDAPUser'];
						}
						if(!isset($_REQUEST['LDAPPassword']) && isset($_SESSION['LDAPPassword'])){
							$_REQUEST['LDAPPassword'] = $_SESSION['LDAPPassword'];
						}
						$objLDAPAuthentication = new LDAPAuthentication();
						$listInterfaces = $objLDAPAuthentication->getListOfAuthorizedInterface();
						foreach($listInterfaces as $index => $detail){
							if($interface == $detail['URL']){
								$_SESSION['LDAPGroup'] = $detail['group'];
							}
						}
						$interface = str_replace(".php","",$interface);
						$_SESSION['auth'.$interface] = 1;
						break;
	default			:	
						break;
}
?>
