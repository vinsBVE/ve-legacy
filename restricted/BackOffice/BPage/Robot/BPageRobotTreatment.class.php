<?php
/**
 * Created on: November 8, 2010
 * ~ BW ~
 */
BackOffice::includeBFile('BPage/BPage.class.php');
BackOffice::includeBFile('BView/Robot/BViewListTreatedRobot.class.php');

class BPageRobotTreatment extends BPage{

	protected function getTitle(){
		return 'Visitors Treatment';
	}
	
	public function getBody(){
		$viewListRobot = new BViewListTreatedRobot(Application::getRequestParameterValue('visitor'), Application::getLanguage());
		return $viewListRobot->getRenderedContent();
	}
	
}
?>

