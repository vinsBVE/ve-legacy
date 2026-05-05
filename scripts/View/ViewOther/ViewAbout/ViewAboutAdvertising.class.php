<?php
require_once(Application::getPathBeginning().'/scripts/View/ViewOther/ViewAbout/AbstractViewAbout.class.php');

class ViewAboutAdvertising extends AbstractViewAbout {
	
	protected function displayAboutContent(){
		$replacement = "\$1".LibUrl::getBaseUrl('www')."\$3";
		$content = preg_replace('/(href=")(.+)(\/restricted\/advertisement\.php")/i',$replacement,Translate(1110));
		$content = preg_replace('/(href=")(.+)(\/scripts\/ddp\.php")/i',$replacement,$content);
		$content = preg_replace('/&/i',"&amp;",$content);
		$content = str_replace("%%make_url%%","https://".make_url_site($this->_language,"img"),$content);
		
		$html = "<br /><blockquote><div align='justify'>".$content."</div></blockquote>";
		return $html;
	}
}