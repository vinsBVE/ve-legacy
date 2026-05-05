<?php
class LibAnnonceurs {
	/**
	 * Contains the differents commercial status of companies
	 * @var $DistinctStatusCom
	 * @static
	 * @protected
	 * @see LibAnnonceurs::getDistinctStatusCom()
	 */
	protected static $DistinctStatusCom = array();

	/**
	 * Contains the differents technical status of company
	 * @var $DistinctStatusCom
	 * @static
	 * @protected
	 * @see LibAnnonceurs::getDistinctStatusTech()
	 */
	protected static $DistinctStatusTech = array();

	/**
	 * Returns an array of all companies' commercial status. Sets LibAnnonceurs::$DistinctStatusCom.
	 * @return Array
	 */
	public static function getDistinctStatusCom() {
		if(count(self::$DistinctStatusCom) < 1) {
			$getStatus = 'SELECT DISTINCT `StatuCom` AS Status FROM ' . Application::getContextBean()->getPrefixDatabaseData() . '.`Annonceurs`';
			if($results = mysql_load_balanced_query($getStatus)) {
				while($results && ($status = mysql_fetch_assoc($results))) {
					if (mb_strlen($status['Status'], PROJECT_CHARSET) > 0) {
						array_push(self::$DistinctStatusCom, $status['Status']);
					}
				}
			}
		}
		return self::$DistinctStatusCom;
	}

	/**
	 * Returns an array of all companies' technical status. Sets LibAnnonceurs::$DistinctStatusTech.
	 * @return Array
	 */
	public static function getDistinctStatusTech() {
		if(count(self::$DistinctStatusTech) < 1) {
			$getStatus = 'SELECT DISTINCT `StatuTech` AS Status FROM ' . Application::getContextBean()->getPrefixDatabaseData() . '.`Annonceurs`';
			if($results = mysql_load_balanced_query($getStatus)) {
				while($results && ($status = mysql_fetch_assoc($results))) {
					if (mb_strlen($status['Status'], PROJECT_CHARSET) > 0) {
						array_push(self::$DistinctStatusTech, $status['Status']);
					}
				}
			}
		}
		return self::$DistinctStatusTech;
	}

	/**
	 * Returns the w2ai password
	 * @return string
	 */
	public static function getFromSociete($field, $idSoc){
		$value = false;
		$q = "SELECT ".$field." FROM Societe WHERE ID = " . (int)$idSoc . "; ";
		$r = mysql_load_balanced_query($q);
		if($r) list($value) = mysql_fetch_row($r);
		return $value;
	}
	/**
	 * Returns the w2ai password
	 * @return string
	 */
	public static function getPWD($idSoc){
            return self::getFromSociete('PWD', $idSoc);
	}

	public static function getHtmlSelectEffectif($selected='', $name='Effectif', $style='') {
            $queryBusinessSize = "SELECT
                                    `BusinessSize`.`id`,
                                    `BusinessSize`.`size`
                                 FROM `BusinessSize`
                                 Where isDisplayable = 1;";
            $results = mysql_load_balanced_query($queryBusinessSize);
            if (FALSE === $results) {
                throw new InformationSystemException(__CLASS__, __FUNCTION__, 'Impossible de charger la lister des BusinessSize');
            }

            $tab = new Map();
            while ($businessSize = mysql_fetch_assoc($results)) {
                $tab->add($businessSize['id'], $businessSize['size']);
            }

            $return = '
                    <select id="field'.$name.'" name="'.$name.'"'.(!empty($style) ? ' style="'.$style.'"' : '').'>
                            <option value="-1"> ... </option>';
            foreach($tab as $value => $txt) $return.= '
                            <option value="'.$value.'"'.($selected==$value ? ' selected="selected" ' : '').'>'.$txt.'</option>';
            return $return.'
                    </select>';
	}


	public static function getHtmlSelectService($selected='', $name='Service', $style=''){
            $labelManager = Application::getLabelManager();
            $queryBusinessDepartments = "SELECT
                        `BusinessDepartments`.`id`,
                        `BusinessDepartments`.`labelKey`
                        FROM `BusinessDepartments`
                        Where isDisplayable = 1;";
            $results = mysql_load_balanced_query($queryBusinessDepartments);
            if (FALSE === $results) {
                throw new InformationSystemException(__CLASS__, __FUNCTION__, 'Impossible de charger la lister des BusinessDepartments');
            }

            $tab = new Map();
            while ($businessDepartments = mysql_fetch_assoc($results)) {
                $tab->add($businessDepartments['id'], $labelManager->translate($businessDepartments['labelKey'], WebContextManagerImpl::getLanguage(), WebContextManagerImpl::getSiteBean()->getId()));
            }

            $return = '
                    <select id="field'.$name.'" name="'.$name.'"'.(!empty($style) ? ' style="'.$style.'"' : '').'>
                            <option value=""> ... </option>';
            foreach($tab as $id => $value) $return.= '
                            <option value="'.$id.'"'.($selected==$id ? ' selected="selected" ' : '').'>' . $value . '</option>';
            return $return.'
                    </select>';
	}

	public static function getHtmlSelectActivite($selected='', $name='Activite', $style='') {
            $labelManager = Application::getLabelManager();
            $queryBusinessSectors = "SELECT
                                `BusinessSectors`.`id`,
                                `BusinessSectors`.`labelKey`
                                FROM `BusinessSectors`
                                 Where isDisplayable = 1;";
            $results = mysql_load_balanced_query($queryBusinessSectors);
            if (FALSE === $results) {
                throw new InformationSystemException(__CLASS__, __FUNCTION__, 'Impossible de charger la lister des BusinessSectors');
            }

            $tab = new Map();
            while ($businessSectors = mysql_fetch_assoc($results)) {
                $tab->add($businessSectors['id'], $labelManager->translate($businessSectors['labelKey'], WebContextManagerImpl::getLanguage(), WebContextManagerImpl::getSiteBean()->getId()));
            }

            $retour = '
            <select id="field'.$name.'" name="'.$name.'"'.(!empty($style) ? ' style="'.$style.'"' : '').'>
                    <option value=""> ... </option>';
            foreach($tab as $id => $value){
                    $select = ($selected==$id) ? ' selected="selected" ' : '';
                    $retour .= '
                    <option value="'.$id.'" '.$select.'>' . $value . '</option>';
            }
            $retour .= '
            </select>';
            return $retour;
	}

	public static function getHtmlSelectFonction($selected='', $name='Fonction', $style='') {
            $labelManager = Application::getLabelManager();
            $queryEmployeePosition = "SELECT
                            `EmployeePosition`.`id`,
                            `EmployeePosition`.`labelKey`
                            FROM `EmployeePosition`
                            Where isDisplayable = 1;";
            $results = mysql_load_balanced_query($queryEmployeePosition);
            if (FALSE === $results) {
                throw new InformationSystemException(__CLASS__, __FUNCTION__, 'Impossible de charger la lister des EmployeePositions');
            }

            $tab = new Map();
            while ($employeePosition = mysql_fetch_assoc($results)) {
                $tab->add($employeePosition['id'], $labelManager->translate($employeePosition['labelKey'], WebContextManagerImpl::getLanguage(), WebContextManagerImpl::getSiteBean()->getId()));
            }

            $return = '
                    <select id="field'.$name.'" name="'.$name.'"'.(!empty($style) ? ' style="'.$style.'"' : '').'>
                            <option value=""> ... </option>';
            foreach($tab as $id => $value) $return.= '
                            <option value="'.$id.'"'.($selected==$id ? ' selected="selected" ' : '').'>' . $value . '</option>';
            return $return.'
                    </select>';
	}

}
?>