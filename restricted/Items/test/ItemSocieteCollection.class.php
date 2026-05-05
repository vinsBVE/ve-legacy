<?php
/*
 * Cette classe définie les méthodes permettant de piloter une série objets métier
 */
 
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItemCollection.class.php');
include_once(Application::getPathBeginning().'/restricted/Items/test/ItemSociete.class.php');
class ItemSocieteCollection extends AbstractItemCollection{
	
	/*
	 * Méthode d'exemple
	 * Permet de récupérer une liste d'objet par leur ID
	 */
	public function getSocietesByID($fields, $IDS){
		parent::init();
		if (is_array($IDS) && count($IDS) >  0) {

			$sql = '
					SELECT 
						' . $this->sqlFields($fields) . '
					FROM
						Societe
					WHERE
						ID IN ('.implode(', ', $IDS).')';
					
			$res = self::query($sql);
	
			if($res){
				while($row = mysql_fetch_assoc($res)){
					$this->addItem(new ItemSociete($row));
				}
				$return = $this->getItems();
			}else{
				$return = false;
			}
		}
		else {
			$return = false;
		}
		return $return;
	}

	/*
	 * Méthode d'exemple
	 * Permet de changer le statutCom d'une liste d'objet
	 */
	public function putStatutComByID($statutCom, $IDS){
		
		if (is_array($IDS) && count($IDS) >  0) {
					
			$sql  = 'UPDATE Societe SET 
						StatutCom = ' . $statutCom . '
					WHERE
						ID IN ('.implode(', ', $IDS).')';
			
			$res = self::query($sql);
			
			$return = mysql_affected_rows();
		}
		else {
			$return = false;
		}
		return $return;
	}
	
	public function putSpecialStatutComByID($statutComOld, $statutComNew, $IDS){
		
		$i = 0;
		if (is_array($IDS) && count($IDS) >  0) {
			
			$this->getSocietesByID(array('ID', 'StatutCom'), $IDS);
			$items = $this->getItems();
			
			foreach ( $items as $uniqID => $item ) {
				
				$statutCom = $item->getStatutCom();
				echo 'StatutCom: ' . $statutCom . '<br \>';
				
				if ($statutCom == $statutComOld) {
					$item->setStatutCom($statutComNew);
					$item->save();
					$i++;
				}
			}
			$return = $i;
		}
		else {
			$return = false;
		}
		return $return;
	}
}


?>
