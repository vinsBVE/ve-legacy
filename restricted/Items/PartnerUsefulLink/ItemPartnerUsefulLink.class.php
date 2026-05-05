<?php
/*
 * This class allows detect directindustry's link on partner website
 */
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItem.class.php');

class ItemPartnerUsefulLink extends AbstractItem {

	public function getFieldList(){
		return array(
			'N°4' 						=> true,
			'Société4' 					=> false,
			'LienPartP' 				=> false,
			'LinkDirectionPayant' 		=> false,
			'DateLastVerif' 			=> false
				);
	}

	protected function getTableName(){
		return "`LiensUtiles-".mb_strtoupper(Application::getSiteId(), PROJECT_CHARSET)."-donnees`.`AnnonceursLiensUtiles`";
	}

	public function getIDofPartner() {
		return $this->N°4;
	}

	public function getNameOfPartner() {
		return$this->Société4;
	}

	public function getLinkToWebsiteOfPartner() {
		return $this->LienPartP;
	}

	public function getLinkToDirectindustry() {
		return $this->LinkDirectionPayant;
	}

	public function getDateLastVerif() {
		return $this->DateLastVerif;
	}

	public function setDateLastVerif($value) {
		return $this->DateLastVerif = $value;
	}

	/**
	 * this method is used to retrieve content of partner link and verify that link is truly in content.
	 * @return 1, the LinkToWebsiteOfPartner is missing
	 * @return 2, the LinkToWebsiteOfPartner is invaild
	 * @return 3, the content of LinkToWebsiteOfPartner cannot be grabed
	 * @return 4, the LinkToDirectindustry is not in content
	 * @return 5, the LinkToDirectindustry  is missing
	 * @return 6,the LinkToDirectindustry  is invaild
	 * @return 0, the LinkToWebsiteOfPartner is truly in content
	 */
	public function verifyLinkToWebsiteOfPartner(){
		$showtime=date("Y-m-d");
		$this->setDateLastVerif($showtime);
		$LienPartP = $this->getLinkToWebsiteOfPartner();
		$LinkDirectionPayant = $this->getLinkToDirectindustry();
		if(!$LienPartP){
			return 1;
		}
		//grab header to verify if LienPartP link is vaild
		if(!$this->verifyLink($LienPartP)){
			return 2;
		}

		if(!$this->grabContent($LienPartP)){
			return 3;
		}
		else {
			$arr = $this->grabContent($LienPartP);
			$last_effective_url = $arr[0];
			$content = $arr[1];
		}

		//verify that LinkDirectionPayant is in content of source code of LienPartP
		if(!$this->analyzeContent($LinkDirectionPayant,$content,$last_effective_url)){
			return 4;
		}
		if(!$LinkDirectionPayant){
			return 5;
		}
		//grab header to verify if LinkDirectionPayant link is vaild
		if(!$this->verifyLink($LinkDirectionPayant)){
			return 6;
		}
		return 0;
	}

	public function analyzeContent($LinkDirectionPayant,$content,$last_effective_url){
		if (mb_substr($LinkDirectionPayant,-1, NULL, PROJECT_CHARSET) == "/") {
			$LinkDirectionPayant = mb_substr($LinkDirectionPayant, 0, (mb_strlen($LinkDirectionPayant, PROJECT_CHARSET)-1), PROJECT_CHARSET); //remove last slash
		}
		$url = preg_quote ($LinkDirectionPayant,'/');
		//if absolute path doesnot exit, verify the relative path
		if(!preg_match("/href=(\'|\")http:\/\/$url\/?(\'|\")/i",$content)){
			preg_match("/^(http:\/\/)?([^\/]+)\/(.*)/i",$LinkDirectionPayant,$matches);
			$relativePath = $matches[3];
			if(!$relativePath){
				return false;
			}
			$relativePath = preg_quote ($relativePath,'/');
			if(!preg_match("/href=(\'|\")\.?\/?$relativePath\/?(\'|\")/i",$content)){
				$last_effective_url = str_ireplace("http://","",$last_effective_url);
				preg_match("/(.*)\/([^\/]+)/i",$last_effective_url,$matches);
				if($matches[1]){
					$last_effective_url = $matches[1];
				}
				$url = preg_quote ( $last_effective_url,'/');
				preg_match("/$url\/(.*)/i",$LinkDirectionPayant,$matches);
				$relativePath = $matches[1];
				$relativePath = preg_quote ($relativePath,'/');
				$pattern = 'href=(\&quot;|\&#039;)\.?\/?'.$relativePath.'\/?(\&quot;|\&#039;)';
				$pattern = html_entity_decode($pattern, ENT_COMPAT, PROJECT_CHARSET);
				if(!preg_match("/href=(\"|\')\.?\/?".$relativePath."\/?(\"|\')/i",$content)){
					return false;
				}
			}
		}
		return true;

	}

	/**
	 * grab the body of source code of LienPartP
	 * @return false, the content of LinkToWebsiteOfPartner cannot be grabed
	 * @return array, the last effective url and the content of the website
	 *
	 */
	public function grabContent($link){
		$ch = curl_init ( $link );
		$opts = array(
			CURLOPT_RETURNTRANSFER => true, // do not output to browser
			CURLOPT_URL => $link,            // set URL
			CURLOPT_HEADER => false,     //exclude the header from the output
			CURLOPT_TIMEOUT => 30,
			CURLOPT_FOLLOWLOCATION => true,  //TRUE to follow any "Location: " header that the server sends as part of the HTTP header (note this is recursive, PHP will follow as many "Location: " headers that it is sent, unless CURLOPT_MAXREDIRS is set).
			CURLOPT_USERAGENT => 'Mozilla/4.0 (compatible; MSIE 7.0; Windows NT 5.1)'
		);
		curl_setopt_array($ch, $opts);
		curl_exec ( $ch );
		$content = curl_multi_getcontent ( $ch );
		if(!$content){
			curl_close($ch);
			return false;
		}
		else{
			$last_effective_url = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
			curl_close($ch);
			return array($last_effective_url,$content);
		}
	}

	public function verifyLink($link){
		$ch = curl_init ( $link );
		$opts = array(
			CURLOPT_RETURNTRANSFER => true, // do not output to browser
			CURLOPT_URL => $link,            // set URL
			CURLOPT_NOBODY => true,     //exclude the body from the output
			CURLOPT_TIMEOUT => 30,
			CURLOPT_FOLLOWLOCATION => true,  //TRUE to follow any "Location: " header that the server sends as part of the HTTP header (note this is recursive, PHP will follow as many "Location: " headers that it is sent, unless CURLOPT_MAXREDIRS is set).
		);
		curl_setopt_array($ch, $opts);
		curl_exec ( $ch );
		$retval = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);
		if($retval >=400||$retval==0){
			return false;
		}
		return true;
	}

}
?>
