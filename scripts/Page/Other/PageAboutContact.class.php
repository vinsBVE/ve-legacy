<?php
require_once(Application::getPathBeginning().'/scripts/Page/AbstractPageHtml.class.php');

class PageAboutContact extends AbstractPageHtml {
	
	protected $_language;
	protected $_currentTab;
	protected $_subject ='';
	protected $_body ='';
	protected $_name ='';
	protected $_email ='';
	
	public function init() {
		$this->_language = Application::getLanguage();
		if(Application::isSetRequestParameter('Send')){
			if(Application::isSetRequestParameter('subject')){
				$this->_subject = Application::getRequestParameterValue('subject');
			}
			if(Application::isSetRequestParameter('body')){
				$this->_body = Application::getRequestParameterValue('body');
			}
			if(Application::isSetRequestParameter('name')){
				$this->_name = Application::getRequestParameterValue('name');
			}
			if(Application::isSetRequestParameter('email')){
				$this->_email = Application::getRequestParameterValue('email');
			}
		}
		else{
			$this->_currentTab = "Contact";
		}
		parent::init();
	}

	protected function getHtmlBody() {
		if(Application::isSetRequestParameter('Send')){
			if($this->_subject&&$this->_body&&$this->_name&&$this->_email){
				$to = "suggest@".make_fin_url();
			    $subject = "Mail depuis page ABOUT de la part de " . $this->_email;
			    $body = "EMAIL : ".$this->_email."\n";
			    $body .= "SUJET : ".stripslashes($this->_subject)."\n";
			    $body .= "NOM : ".stripslashes($this->_name)."\n";
			    $body .= "CORPS :\n".stripslashes($this->_body)."\n";
			    $body .= "\n\n";
			    $body .= "------------------\n";
			    $body .= "About.html / " . date("Y-m-d H:i:s")."\n";
			    $bcc = "";
			    $ok = mail($to, $subject, $body, $bcc."Reply-To:".$this->_email ."\nFrom:suggest@".make_fin_url());
			}
		    if($ok){
			    require_once(Application::getPathBeginning().'/scripts/View/ViewOther/ViewAbout/ViewSendFormResponse.class.php');
				$sendFormResponse = new ViewSendFormResponse($this->_language,null,null);
				$html = $sendFormResponse ->getRenderedContent();
				return $html;
		    }else{
		    	die("Error!");
		    }
		}
		else{
			require_once(Application::getPathBeginning().'/scripts/View/ViewOther/ViewAbout/ViewAboutContact.class.php');
			$aboutContact= new ViewAboutContact($this->_language, array('currentTab'=>$this->_currentTab));
			$html = $aboutContact->getRenderedContent();
			return $html;
		}
	}
}
?>