<?php
/**
 * Created on: October 21, 2010
 * ~ BW ~
 */
BackOffice::includeBFile('BView/BViewList.class.php');
BackOffice::includeItem("Visitor/ItemVisitorCollection.class.php");

class BViewListRobot extends BViewList {
	
	/**
	 * @var string
	 */
	protected $_siteID;
	/**
	 * @var string
	 */
	protected $_language;
	
	public function __construct($language) {
		parent::__construct();
		$this->includeFiles(__FILE__,true,true);
		$this->_language = $language;
		$this->_siteID = Application::getSiteId();
	}
	
	public function getDataCollection(){
		$visitorCollection = new ItemVisitorCollection();
		$this->elementData = $visitorCollection->getFullListRobotVisitor();
	}
	
	public function getHeader(){
		return '
	'.$this->getHelpCorner().'
	<form id="robot_management_form" name="robot_management_form" method="post" action="https://'.make_url_site($this->_language).'/private/RobotManagement/VisitorTreatment.php" target="_blank">';		
	}

	public function getFooter(){
		return '
	</form>';
	}
	
	public function getBody(){
		$html = '
		<table class="visitorList">
			'.$this->getTableHeader();
		foreach($this->elementData as $data){
			$html .= $this->getSubView($data, NULL);
		}
		$html .= '
			'.$this->getTableFooter().'
		</table>
		<div class="regexBlock"></div>';
		return $html;
	}
	
	protected function getHelpCorner(){
		return '
		<div style="border: 1px solid #FFFFFF; width: 100%; height: 100px;margin-bottom: 30px;margin-top: 25px; color: #FFFFFF; margin-top: 20px;">
			TO BE FILLED...
		</div>';
	}
	
	protected function getTableHeader(){
		return '
			<tr>
				<td class="header_'.$this->_siteID.'"><input type="checkbox" id="checkAll" value="" /></td>
				<td class="header_'.$this->_siteID.'">IDV</td>
				<td class="header_'.$this->_siteID.'">NbVisit</td>
				<td class="header_'.$this->_siteID.'">IP</td>
				<td class="header_'.$this->_siteID.'">User Agent</td>
				<td class="header_'.$this->_siteID.'">FirstName</td>
				<td class="header_'.$this->_siteID.'">Name</td>
				<td class="header_'.$this->_siteID.'">Detected By</td>
				<td class="header_'.$this->_siteID.'">&nbsp;</td>
			</tr>';
	}
	
	protected function getSubView($data, $key){
		if($data['Status'] == 'suspected'){
			$checked = '';
			$statusIcon = $this->renderButton16('warning',' onclick="return false;"');
		}
		else{
			$checked = 'checked="checked" ';
			$statusIcon = $this->renderButton16('ok',' onclick="return false;"');
		}
		return '
			<tr id="visitor_'.$data['IDV'].'" class="info">
				<td class="small">
					'.$statusIcon.'
					<input type="hidden" name="visitor['.$data['IDV'].'][Status]" value="'.$data['Status'].'" />
					<input type="checkbox" name="visitor['.$data['IDV'].'][IDV]" value="'.$data['IDV'].'" '.$checked.'/>
				</td>
				<td class="small">
					<div class="background">'.$data['IDV'].'</div>
				</td>
				<td class="extraSmall">
					<div class="background">'.$data['TotalVisit'].'</div>
				</td>
				<td class="medium">
					<input type="text" name="visitor['.$data['IDV'].'][IP]" class="field medium" value="'.long2ip($data['IP']).'" />
				</td>
				<td class="extraLarge">
					<textarea name="visitor['.$data['IDV'].'][UserAgent]" class="double field extraLarge">'.$data['UserAgent'].'</textarea>
					<input type="hidden" name="visitor['.$data['IDV'].'][Regex]" class="regexp" value="" />
				</td>
				<td class="medium">
					<div class="background double">'.$data['FirstName'].'</div>
				</td>
				<td class="medium">
					<div class="background double">'.$data['Name'].'</div>
				</td>
				<td class="large">
					<select name="visitor['.$data['IDV'].'][Detect]">
						<option value="-"'.$this->getSelectedValue($data['Detect'], '-').'>-</option>
						<option value="UA"'.$this->getSelectedValue($data['Detect'], 'UA').'>User Agent</option>
						<option value="IP"'.$this->getSelectedValue($data['Detect'], 'IP').'>IP</option>
						<option value="UA_IP"'.$this->getSelectedValue($data['Detect'], 'UA_IP').'>User Agent + IP</option>
					</select>
				</td>
				<td class="medium">
					<input type="hidden" name="visitor['.$data['IDV'].'][Blacklisted]" value="" />
					'.$this->renderButton16('add',' onclick="addRegex(\''.$data['IDV'].'\');return false;"').'
					'.$this->renderButton16('remove',' onclick="deleteFromRobot(\''.$data['IDV'].'\');return false;"').'
					'.$this->renderButton16('error',' onclick="blacklistVisitor(\''.$data['IDV'].'\', this);return false;"').'
					'.$this->renderButton16('edit',' onclick="editUserAgent(\''.$data['IDV'].'\');return false;"').'
				</td>
			</tr>';
	}
	
	protected function getSelectedValue($data, $detectedBy){
		if($data == $detectedBy){
			return ' selected="selected"';
		}
		return '';
	}
	
	protected function getTableFooter(){
		return '
			<tr>
				<td colspan="9" class="footer">
					<button class="buttons">Launch Treatment</button>
				</td>
			</tr>';
	}
}
?>