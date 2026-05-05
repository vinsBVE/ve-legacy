<?php
include_once(Application::getPathBeginning().'/scripts/Page/AbstractPageHtml.class.php');
/**
 * Empty default page used for compatibility: front office <-> back office
 */
 
class PageSniffedFormPrefilling extends AbstractPageHtml {
	
	protected $headerDescription = 'This is an announcer\'s contact page';
	
	public function init(){
        // on utilise le mode d'affichage en "preview"
        $this->_isPreview = true;
        return null;
    }
    
	public function _initViewClassName(){
        return null;
    }

	public function getCSM(){
		$csm = $this->getClientScriptManager();
		$csm->registerScriptJquery();
		return $csm;
	}

		
	public function getHtmlBodyTop() {
		return("");
	}
	public function getHtmlBodyBottom() {
		return("");
	}

	public function getHtmlBody() {
		if(isset($_GET['idsoc'])) {
			$idsoc=$_GET['idsoc'];
		}
		if(isset($_GET['SourceID'])) {
			$SourceID=$_GET['SourceID'];
		}
		if(isset($_GET['IDFormType'])) {
			$IDFormType=$_GET['IDFormType'];
		}
		if(isset($_GET['TypeDem'])) {
			$TypeDem=$_GET['TypeDem'];
		}
		if(isset($_GET['SourceType'])) {
			$SourceType=$_GET['SourceType'];
		}
		ob_start();
		include_once(Application::getPathBeginning()."/restricted/FillFormClient.php");
		return(ob_get_clean());
	}

	/**
	 * @return string
	 */
	protected function getViewClassName(){
		return null;
	}
	
	/**
	 * @return array
	 */
	protected function initArgsList(){
		return null;
	}
	
	/**
	 * @return string
	 */
	protected function getTitle(){
		return 'Announcer contact';
	}
}
?>