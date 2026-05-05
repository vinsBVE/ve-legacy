<?php
class LibVisiteur {

	public function __construct() {}

	/**
	 * Supprime les info associé à un visiteur; Demandes ...
	 * Retourne true si la suppression s'est bien passé.
	 *
	 * @access public
	 * @static
	 * @param Integer $id Identifiant du visiteur
	 * @param Array $Error Un tableau des possibles erreurs passé en référence
	 * @param Array $Log Un tableau contenant du log en cas de succès des requêtes
	 * @return Boolean
	 */
	public static function del($id, array &$Error=array(), array &$Log=array()) {
        // Cette méthode est obsolète.
        return FALSE;
	}

	/**
	 * @desc	This function will accept Visitors IDs array as parameter.
	 *          It will update tables : StatsVisitesDemandes, StatCompanyByCountry, StatVisitCompany
	 * 			and delete records from LogApache, LogApache1 and Visiteur table
	 * @param 	$ids	mixed	array of Visitor IDs
	 * @return 	$log	String	return all the queries executed inside the method
	 */

	public static function updateStats($ids) {
        return FALSE;
	}

	/**
	 * check whether visitor is internal visitor or not, based on Visitor's IP address
	 */
	public static function isInternalVisitor(){
		$intVisitor = false;
		$VisitorIP = Application::getVisitorIp();
		if(preg_match("/^172([.]+[0-9]{1,3}){3}$/",$VisitorIP,$tok) || '127.0.0.1' === $VisitorIP){
			$intVisitor = true;
		}
		return $intVisitor;
	}


	/*
	 *  Is visitor IP in the restricted List?
	 *  @return boolean
	 */
	public static function isRestrictedVisitor(){
		include(Application::getPathBeginning(). '/scripts/traitement_global/restrictionIp.inc.php');
		$intVisitor = false;
		$VisitorIP = Application::getVisitorIp();
		foreach($tabAddresseIp as $ipAddress){
			if(preg_match('/'.$ipAddress.'/', $VisitorIP)){
				$intVisitor = true;
				break;
			}
		}
		return $intVisitor;
	}

	/**
	 * Check if we SWITCH Log ON/OFF for RestrictedIP
	 * 1. DEV + Restrcited IP = True
	 * 2. PROD + Restricted IP = false
	 * @return boolean
	 */
	public static function isLogVisitor(){
		$log = true;
		if(self::isRestrictedVisitor() && Application::getContext() != 'DEV'){
			$log = false; // In development dont ignore
			}
		return $log;
	}

	/**
	 * We will log only if we are on Production + not in restricted IP list
	 * @return boolean
	 */
	public static function isGoogleAnalyticsVisitor(){
		$log = false;
		if(Application::getContext() == 'PROD' && !self::isRestrictedVisitor()){
			$log = true;
		}
		return $log;
	}

}
?>
