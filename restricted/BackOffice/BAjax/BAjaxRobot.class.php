<?php
/**
 * Created on: October 22, 2010
 * ~ BW ~
 * 
 */
BackOffice::includeBFile('BAjax/BAjax.class.php');
class BAjaxRobot extends BAjax{
	
	protected function deleteVisitorFromRobot(){
		$sql = '
				DELETE FROM `Robots`
				WHERE `UAString` LIKE "%'.$this->getParameter('userAgent').'%";';
		$res = AbstractItem::query($sql);
		if($res){
			$this->sendTEXT('1');
		}
		else{
			$this->sendTEXT('Data cannot be deleted now. Please try again later.');
		}
	}	

}

?>