<?php
/**
 * Created on: November 8, 2010
 * ~ BW ~
 */
BackOffice::includeBFile('BView/BViewList.class.php');
BackOffice::includeItem("Robot/ItemRobot.class.php");
BackOffice::includeItem("Visitor/ItemVisitor.class.php");
BackOffice::includeItem("Visitor/ItemVisitorInformation.class.php");

class BViewListTreatedRobot extends BViewList {

	/**
	 * Raw visitor list
	 * @var array
	 */
	protected $_visitorList = array();
	/**
	 * Current language
	 * @var string
	 */
	protected $_language;
	/**
	 * WhiteList visitors
	 * @var array
	 */
	protected $_whiteList = array();
	/**
	 * BlackList visitors
	 * @var array
	 */
	protected $_blackList = array();
	/**
	 * List of visitor whose visits are succesfully deleted
	 * @var array
	 */
	protected $_deleteVisitList = array();
	/**
	 * List of visitor whose first name are succesfully updated
	 * @var array
	 */
	protected $_updateFirstNameList = array();

	/**
	 * Constructor
	 * @param array $visitorList
	 * @param string $language
	 */
	public function __construct($visitorList, $language) {
		parent::__construct();
		$this->includeFiles(__FILE__,true,false);
		$this->_visitorList = $visitorList;
		$this->_language = $language;
		$this->display_header = true;
	}

	public function getBody(){
		// split visitor into WhiteList and BlackList
		$visitors = $this->_visitorList;
		$countWhiteList = 0;
		$countBlackList = 0;
		foreach($visitors as $idv => $data){
			if(isset($data['IDV'])){
				if($data['Blacklisted'] == '1'){
					$countBlackList++;
					$this->doDatabaseAction('__ABUSE__', $data);
					$this->divideVisitorBasedOnDetection($this->_blackList, $data);
					ksort($this->_blackList);
				}
				else{
					$countWhiteList++;
					$this->doDatabaseAction('moteur de recherche', $data);
					$this->divideVisitorBasedOnDetection($this->_whiteList, $data);
					ksort($this->_whiteList);
				}
			}
		}
		$this->deleteVisitorFromRobot();
		// html
		$html = $this->getSplitVisitorBlock($countWhiteList, $countBlackList);

		if($countWhiteList > 0){
			$whiteListDir = $this->createDirectory('WhiteList');
			$html .= $this->getVisitorTreatmentBlock($whiteListDir);
		}
		if($countBlackList > 0){
			$blackListDir = $this->createDirectory('BlackList');
			$html .= $this->getVisitorTreatmentBlock($blackListDir, true);
		}

		$js = '
		$(document).ready(function(){
			window.opener.location.reload(false);
		});
		';
		$this->csm->registerEndEval('refreshParent', $js);

		return $html;
	}

	protected function doDatabaseAction($firstname, $data){
		// Delete visit and update FirstName [__ABUSE__|moteur de recherche]
		$itemVisitor = new ItemVisitor('');
		$itemVisitor->setVisitorID($data['IDV']);
		if($itemVisitor->deleteVisit()){
			$this->_deleteVisitList[] = $data['IDV'];
		}
		if($itemVisitor->updateFirstName($firstname, $data['UserAgent'])){
			$this->_updateFirstNameList[] = $data['IDV'];
		}
		// Update visitor information

		$userAgent = $data['UserAgent'];
		if($data['Status'] == 'suspected' && $data['Detect'] == 'UA_IP'){
			$userAgent .= ' - '.$data['IP'];
		}
		$itemVisitorInfo = new ItemVisitorInformation('');
		$itemVisitorInfo->setVisitorID($data['IDV']);
		$itemVisitorInfo->setVisitorIP(ip2long($data['IP']));
		$itemVisitorInfo->setVisitorUserAgent($userAgent);
		$itemVisitorInfo->setVisitorDetectionMethod($data['Detect']);
		$itemVisitorInfo->addNewVisitorInformation();

	}

	protected function deleteVisitorFromRobot(){
		$itemRobot = new ItemRobot('');
		$itemRobot->removeVisitorFromRobotList(array_keys($this->_visitorList));
	}

	protected function divideVisitorBasedOnDetection(& $list, $data){
		switch($data['Detect']){
			case 'UA' 	:
							if(isset($data['Regex']) && trim($data['Regex']) != ''){
								$list['UA']['ua_regex'][$data['IDV']] = $data['Regex'];
							}
							$list['UA']['ua'][$data['IDV']] = $data['UserAgent'];
							break;
			case 'IP' 	:
							$list['IP'][mb_substr(str_replace('.', '', $data['IP']), -2, NULL, PROJECT_CHARSET)][$data['IDV']] = $data['IP'];
							break;
			case 'UA_IP':
							$userAgent = $data['UserAgent'];
							if($data['Status'] == 'suspected'){
								$userAgent .= ' - '.$data['IP'];
							}
							$list['UA_IP']['ua_ip'][$data['IDV']] = $userAgent;
							break;
		}
	}

	protected function createDirectory($dirName){
		$baseDir = Application::getPathBeginning().'/data_'.Application::getSiteId().'/';
		$botsDir = $baseDir.'Bots';
		$mainListDir = $botsDir.'/'.$dirName;

		if(!is_dir($mainListDir)){
			if(!is_dir($botsDir)){
				mkdir($botsDir, 0777, true);
				@chmod($botsDir, 0777);
			}
			mkdir($mainListDir, 0777, true);
			@chmod($mainListDir, 0777);
		}

		return $mainListDir;
	}

	protected function getTitleBarHtml($title){
		return '
				<div class="ui-dialog-titlebar ui-widget-header ui-corner-all title">
					'.$title.'
				</div>';
	}

	protected function getSplitVisitorBlock($countWhiteList, $countBlackList){
		return '
			<div class="single-block">
				'.$this->getTitleBarHtml('Split Visitor').'
				<table class="main-table">
					'.$this->getSeparatorLine().'
					<tr>
						<td rowspan="2" class="icon">
							<div>
								'.$this->renderButton16('ok',' onclick="return false;"').'
								<br /><br />
								'.$this->renderButton16('error',' onclick="return false;"').'
							</div>
						</td>
						'.$this->getColumnInfo('Total whitelisted visitors', 'align-left').'
						<td rowspan="2" class="total">
							<div>
								'.$countWhiteList.'<br />'.$countBlackList.'
							</div>
						</td>
					</tr>
					<tr>
						'.$this->getColumnInfo('Total blacklisted visitors', 'align-left').'
					</tr>
					'.$this->getSeparatorLine().'
				</table>
			</div>';
	}

	protected function getSeparatorLine(){
		return '
					<tr>
						<td class="separator" colspan="3"></td>
					</tr>';
	}

	protected function getVisitorTreatmentBlock($directory, $blacklisted = false){
		$title = 'WhiteList Treatment';
		$list = $this->_whiteList;
		if($blacklisted){
			$title = 'BlackList Treatment';
			$list = $this->_blackList;
		}

		$html = '
			<div class="single-block">
				'.$this->getTitleBarHtml($title).'
				<div class="dir-info">
					Creating Directory:&nbsp;'.$this->getDirectoryCreationStatus($directory).'
				</div>';
		if(is_dir($directory)){
			$html .= $this->generateCacheFile($list, $directory, $blacklisted);
		}
		$html .= '
			</div>';

		return $html;
	}

	protected function getDirectoryCreationStatus($directory){
		if(is_dir($directory)){
			return '<span class="ok">SUCCESS</span>';
		}
		return '<span class="fail">FAIL</span>';
	}

	protected function generateCacheFile($visitorList, $mainListDir, $blacklisted = false){
		$html = '';
		foreach($visitorList as $method => $data){
			$html .= $this->getTreatedVisitorSubTableHtml($method);

			$divisionDir = $mainListDir.'/'.$method;
			if(!is_dir($divisionDir)){
				mkdir($divisionDir, 0777, true);
				@chmod($divisionDir, 0777);
			}

			while( list($lastDigit, $info) = each($data) ) {
				$filePath = $divisionDir.'/'.$lastDigit.'.inc.php';
				$filePointer = fopen($filePath,"w+");
				fwrite($filePointer, "<?php\n\n\$tabRobot = array(\n");
				while( list($idv, $detail) = each($info) ){
					$visitorID = $idv;
					if($lastDigit == 'ua_regex'){
						$visitorID .= ' (RegExp)';
					}

					$html .= '
					<tr>
						'.$this->getColumnInfo($visitorID, 'large');

					$deleteVisitStatus = $updateFirstNameStatus = '<span class="fail">NOT OK</span>';
					if(in_array($idv, $this->_deleteVisitList)){
						$deleteVisitStatus = '<span class="ok">OK</span>';
					}
					if(in_array($idv, $this->_updateFirstNameList)){
						$updateFirstNameStatus = '<span class="ok">OK</span>';
					}
					fwrite($filePointer, "\t$idv => '$detail'\n");

					$html .= '
						'.$this->getColumnInfo($deleteVisitStatus, 'large').'
						'.$this->getColumnInfo($updateFirstNameStatus, 'large');
				}
				fwrite($filePointer, ");\n\n?>");
				fclose($filePointer);
			}

			$html .= '
					'.$this->getSeparatorLine().'
				</table>';
		}

		return $html;
	}

	protected function getTreatedVisitorSubTableHtml($method){
		return '
				<table class="main-table">
					'.$this->getSeparatorLine().'
					<tr>
						'.$this->getColumnInfo($this->getTableTitleByMethod($method), 'blocking-type', 3).'
					</tr>
					'.$this->getSeparatorLine().'
					<tr>
						'.$this->getColumnInfo('IDV', 'idv').'
						'.$this->getColumnInfo('Delete Visit', 'del-visit').'
						'.$this->getColumnInfo('Update First Name', 'update-name').'
					</tr>';
	}

	protected function getTableTitleByMethod($method){
		$title = '';
		switch($method){
			case 'UA'	:
							$title = 'Blocked by User Agent';
							break;
			case 'IP'	:
							$title = 'Blocked by IP Address';
							break;
			case 'UA_IP':
							$title = 'Blocked by User Agent + IP Address';
							break;
		}
		return $title;
	}

	protected function getColumnInfo($text, $class=false, $colspan=false){
		return '
						<td'.($colspan ? ' colspan="'.$colspan.'"' : '').'>
							<div'.($class ? ' class="'.$class.'"' : '').'>'.$text.'</div>
						</td>';
	}

}
?>