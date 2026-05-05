<?php
BackOffice::includeBFile('BView/BView.class.php');
/**
 * Creating Form
 *
 */
class BViewUnitForm extends BView {
	var $button;
	var $method;
	var $action;
	var $viewList;
	var $id;

	public function __construct($id, $listButton, $method, $action)
    {
		parent::__construct();
		$this->button 	  = $listButton;
		$this->method 	  = mb_strtolower($method, PROJECT_CHARSET);
		$this->action 	  = $action;
		$this->id		  = $id;
		$this->viewList   = array();
	}

	/**
	 * Add BusinessView
	 * @param string $view
	 */
	function AddView($view){
		$this->viewList[]=$view;
	}

	/**
	 *  $idp_lien_provenance est une condition rajoutée pour ne pas avoir un fond blanc
	 *  derrière le bouton concerné (fred 07/12/06)
	 */
	function getRenderedContent($br = false){
		$html ='<form action="'.$this->action.'" method="'.$this->method.'" id="'.$this->id.'">';
		$html .= '<table style="text-align:center;border:0px;height:100%;"><tr><td style="vertical-align:top;" id="td_form_'.$this->id.'">';
		if(count($this->viewList)>0){
			foreach ($this->viewList as $view){
				$html .= '<table cellspacing="0" cellpadding="0" style="text-align:center;" id="'.$view->ID.'_'.$view->language.'">';
				$html .= '<tr><td>';
				$html .= $view->getRenderedContent();
				$html .= '<br /></td>';
				$html .= $this->PrintButton(array('%%lg%%' => $view->language ) );
				$html .= '</table>';
				if($br){
					$html .= '<br/><br/>';
				}
			}
		}
		$html .= '</td></tr></table>';
		$html .= '</form>';
		return  $html;
	}

	function PrintButton($param){
		$html = "";

		$background_condition='background-color:white;';
		$html .= '</tr><tr style="width:100%;text-align:center;'.$background_condition.'"><td><table style="width:100%;"><tr>';
		foreach($this->button as $lebouton){
			foreach($param as $var => $val){
				$lebouton = str_replace($var,$val,$lebouton);
			}
				$html .= '<td style="text-align:center;">'.$lebouton.'</td>';
		}

		$html .= '</tr></table></td>';
		$html.= '</tr>';
		return $html;
	}

}
?>
