<?php
require_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItem.class.php');

class ItemProductVideo extends AbstractItem{

	public function getFieldList(){
		return array(
			'id'			=> true
			,'idProduit'	=> false
			,'langue' 		=> false
			,'typeVideo'	=> false
			,'statut'		=> false
			,'verif' 		=> false
            ,'extVR'        => false
		);
	}

	protected function getTableName(){
		return 'videoProduit';
	}

	public function getID(){
		return $this->id;
	}

	public function getLanguage(){
		return $this->langue;
	}

	public function getStatus(){
		return $this->statut;
	}

	public function isVerified(){
		return $this->verif;
	}

    public function getExtVR(){
		return $this->extVR;
	}

}
?>