<?php
include_once(Application::getPathBeginning().'/scripts/Page/AbstractPageHtml.class.php');
/**
 * Error redirect default page
 */
class PageError extends AbstractPageHtml {

	protected $headerDescription = 'This is the default page used only for redirect';

	public function init(){
        return null;
    }

	public function _initViewClassName(){
        return null;
    }

	public function getCSM(){
		return $this->getClientScriptManager();
	}

	/**
	 * Construire le code à incruster dans la page
	 * @return string
	 */
	protected function getHtmlBody(){
		if(empty($_POST['url'])) {
			$_POST['url'] = 'https://'.Application::getSiteName().'.'.make_fin_url(Application::getLanguage()).'/';
		}
		$check_url = parse_url($_POST['url']);
		if(False === isset($check_url['scheme'])) {
		    $_POST['url'] = 'https://' . $_POST['url'];
		}
		// Le javascript qui va rediriger la page
		$html = '<script language="javascript">' .
                	'$(document).ready(function(){' .
					'setTimeout(\'document.location.href ="' . $_POST['url'] . '","3000"\');' .
					'});' .
        		'</script>';
		// Le Message visiteur a afficher
		$html .= '<h1 style="font-size:20px;">Error ' . $_POST['num'] . '</h1>' .
				'<p style="min-height:360px;">You will be redirect in 3 secondes<br />' .
				'<a href="' . $_POST['url'] . '">go to : ' . $_POST['url'] . '</p>';
		return $html;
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
		return 'Redirect default page';
	}
}
?>
