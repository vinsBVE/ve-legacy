<?php
/*
 * @addtotheme Architecture métier
 * Created on 19 juin 2009
 *
 * This class is helpful when manipulating lists of AssoFormulaireClientType objects
 *
 */

class AssoFormulaireClientTypeCollection {


	function __construct() {
		
	}


	/*
	 * Sets the 'Actif' column at '0' or '1' for a collection of objects whose foreign key to FormulaireClientLiaison objects is $fclId
	 * @param $fclId int foreign key to FormulaireClientLiaison object
	 * @param $activation '0' or '1'
	 * @return true on success, string error message on failure
	 */
	public function activateOrDesactivate($fclId,$activation) {
		$sql='
				UPDATE AssoFormulaireClientType
				SET
					Actif=\''.$activation.'\'
				WHERE
					RefFormulaire='.$fclId.' ;
				';
		$res = mysql_load_balanced_query($sql);
		if($res===false) { return("ERREUR MYSQL: ".mysql_error()); }
		return(true);
	}



}

?>
