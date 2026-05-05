<?php 
require_once(Application::getPathBeginning().'/scripts/Element/ElementList/AbstractElementList.class.php');

abstract class AbstractElementListUsersCount extends AbstractElementList{
	
	protected $aggregateNb = 0;
	
	public function getAggregateNb(){
		if(count($this->getDataList())){
			$this->aggregateNb = array_sum($this->getDataList());
		}
		return $this->aggregateNb;
	}

	public function getCachingReturnValue(){
		return '[OK]';
	}
	
} 
?>