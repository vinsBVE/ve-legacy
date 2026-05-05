<?php
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItem.class.php');
include_once(Application::getPathBeginning().'/const/application.const.php');

class ItemLabelSocieteRef extends AbstractItem{

	public function getFieldList(){
		return array(
			 'ID'				=> true
			,'Label'			=> false
		);
	}

	protected function getTableName(){
		return 'LabelSocieteRef';
	}

	public function getID(){
		return $this->ID;
	}
	
	public function getLabel(){
		return $this->Label;
	}
}
?>