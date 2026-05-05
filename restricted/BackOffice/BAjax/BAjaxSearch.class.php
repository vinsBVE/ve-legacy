<?php
BackOffice::includeBFile('BAjax/BAjax.class.php');
class BAjaxSearch extends BAjax{

	/**
	 * get comment for subcategory and category
	 * @return unknown_type
	 */
	protected function getComment(){
		$id = $this->getParameter('id');
		$type = $this->getParameter('type');
		$xml = intval($this->getParameter('xml'));
		switch($type){
			case 'cat':
				BackOffice::includeBFile('BClass/BClassCategory.class.php');
				$bclass = new BClassCategory($id);
				$name = $bclass->getCatname(Application::getLanguage());
				break;
			case 'sscat':
				BackOffice::includeBFile('BClass/BClassSubCategory.class.php');
				$bclass = new BClassSubCategory($id);
				$name = $bclass->getSubCatName(Application::getLanguage());
				break;
		}
		$contenuRetour = '
			<div style="width:800px;">
				<div style="text-align:center;font-weight:bold;">
					' . mb_strtoupper($bclass->getAssoTech(), PROJECT_CHARSET) . '
				</div>
				'.$bclass->getDescription().'
			</div>';
		if(!$xml) {
		    echo $contenuRetour;
		}
		else {
		    $this->sendXML($contenuRetour);
		}
	}

	/**
	 * setContentInSession
	 * Stocker du contenu dans une session.
	 * Utile pour le passage de contenu dans une popup,
	 * en évitant les problèmes de comportements du navigateur
	 */
	protected function setContentInSession()
	{
	    if(!$etatSession = session_start()) {
	        echo 0;
	    }
	    $string = $this->getParameter('chaine');
	    $_SESSION["previewEdit"] = $string;
	    echo 1;
	}

}

?>