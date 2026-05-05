<?php
/**
 * Created on: October 21, 2010
 * ~ BW ~
 */
BackOffice::includeBFile('BPage/BPage.class.php');
BackOffice::includeBFile('BView/Robot/BViewListRobot.class.php');

class BPageRobotListing extends BPage{

	protected function getTitle(){
		return 'Robots Management';
	}
	
	public function getBody(){
		$viewListRobot = new BViewListRobot(Application::getLanguage());
		return $viewListRobot->getRenderedContent();
	}
	
}
?>

