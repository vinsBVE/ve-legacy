<?php
require_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItemCollection.class.php');
require_once(Application::getPathBeginning().'/restricted/Items/ImageInfos/ItemImageInfos.class.php');
class ItemImageInfosCollection extends AbstractItemCollection {

	public function getImagesToCrop(){
		$query = self::query("
			SELECT RefElement, filename, W, H, type, extension
			FROM ImageInfos 
			WHERE ValidCrop = '0'
			LIMIT 0,500
		");
		while( $info = mysql_fetch_assoc($query) ){
			$this->addItem(new ItemImageInfos($info));
		}
		return $this->getItems();
	}
	
}
?>