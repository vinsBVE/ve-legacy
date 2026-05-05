<?php
/**
 * Librairie de génération et d'utilisation d'un captcha (zone anti robot)
 *
 * Exemple d'utilisation
 *
 * // Initialisation du captcha et affichage
 * $captcha= new CaptchaManager( 'monCaptchaTest' );
 * $captcha->genereCode(); // Initialise un code captcha
 * $captchaHtml= $captcha->getHtml(); // Retourne le code html des balises image et hidden
 *
 */

class CaptchaManager {

	/**
	 * Nom du captcha (utilise dans les noms d input)
	 */
	protected $name;
	/**
	 * Code 'public' affiché
	 */
	protected $code;
	/**
	 * code crypté
	 */
	protected $cryptedCode;
	/**
	 * Parametres d'apparence du captcha
	 */
	protected $appearance=false;
	/**
	 * Methode de cryptage utilisée
	 */
	protected $cryptMethod;
	/**
	 * Cle de cryptage
	 */
	protected $cryptKey;
	/**
	 * Timestamp de creation du captcha
	 */
	protected $timeStamp;




	function __construct( $name ) {
		$this->name= $name;
		//$this->cryptKey= md5('LeMotdePasseDeLAmOrtQuiTue');
	}

	/**
	 * Genere le code du captcha
	 * @param int $length Longueur du code
	 * @param int $codeComposition Flag indiquant les ensembles de caractères a utiliser : 1=chiffres 2=lmajuscules 3=minuscules
	 * @return void
	 */
	public function genereCode( $length=6, $codeComposition=3 ){
		$length= (int)$length;

		$codeComposition= (int)$codeComposition;
		if( empty( $codeComposition ) ) $codeComposition= 3;

		$tpass=array();
		$id=0;
		// Initialisation du tableau possible de charactères

		if( $codeComposition & 1 ) // Utilisation des chiffres commence a 49 au lieu de 48 pour ne pas prendre le 0
			for($i=49;$i<58;$i++) $tpass[$id++]=chr($i);
		if( $codeComposition & 2 ) // Utilisation des lettres majuscules
			for($i=65;$i<91;$i++) $tpass[$id++]=chr($i);
		if( $codeComposition & 4 ) // Utilisation des lettres minuscules
			for($i=97;$i<123;$i++) $tpass[$id++]=chr($i);

		$this->code= "";
		for($i=0;$i<$length;$i++) {
			$this->code.=$tpass[rand(0,$id-1)];
		}

		$this->setWidth();
		
		$this->genereCryptedCode();
	}

	public function getCryptedCode() {
		return $this->cryptedCode;
	}
	
	public function getName() {
		return $this->name;
	}

	private function initImage() {

		$this->appearance= array();
 		$this->appearance['foreground_color'] = array(mt_rand(0,100), mt_rand(0,100), mt_rand(0,100));
 		$this->appearance['background_color'] = array(mt_rand(200,255), mt_rand(200,255), mt_rand(200,255));

		 $this->appearance['width'] = 6 * 30 + 20;
		 $this->appearance['height'] = 60;

		 $this->appearance['iLinesAndArcs'] = 10;

		 $this->appearance['iFontMax'] = 20;
		 $this->appearance['iFontMin'] = 25;
		 $this->appearance['iFontRotationMin'] = -30;
		 $this->appearance['iFontRotationMax'] = 30;
		 $this->appearance['iFontBaseLine'] = $this->appearance['height'] - 15;
		 $this->appearance['iFontSpace'] = 20;
		 $this->appearance['iFontMult'] = 30;

		 $this->appearance['rMin'] = 180;
		 $this->appearance['rMax'] = 255;
		 $this->appearance['vMin'] = 180;
		 $this->appearance['vMax'] = 255;
		 $this->appearance['bMin'] = 180;
		 $this->appearance['bMax'] = 255;

		 $this->appearance['ttfPath']= '/usr/share/fonts/corefonts/times.ttf';
	}

	public function getHtml(){
		$hidden= '<input type="hidden" name="'.$this->name.'_check" id="'.$this->name.'_check" value="'.$this->cryptedCode.'">';
		$img= '<img id="'.$this->name.'_img" src="https://'.make_url_site( Application::getLanguage() ).'/scripts/captcha.php?captchaName='.urlencode($this->name).'&captchaCode='.$this->cryptedCode.'" />';
		$refresh= '<img style="height:20px" src="https://'.make_url_site( Application::getLanguage(), "img" ).'/images_'.Application::getSiteId().'/2ai/refresh.gif" onclick="reloadCaptcha( \''.$this->name.'\' );">';
		return array( 'img' => $img, 'hidden' => $hidden, 'refresh' => $refresh );
	}

	public function initFromHidden( $hiddenValue ) {
		$this->cryptedCode= $hiddenValue;
		$decrypted= $this->decrypt( $hiddenValue );
		$codeParts= explode( '|', $decrypted );
		$this->code= $codeParts[0];
		$this->timeStamp= $codeParts[1];
		$this->setWidth();
	}

	public function setAppearence( $appearanceDataValues ) {
		if( !is_array( $appearanceDataValues ) ) return false;

		if( $this->appearance === false ) $this->initImage();

		foreach( $appearanceDataValues as $data => $value ) {
			$this->appearance[$data]= $value;
		}
		return true;
	}
	

	public function flushImage(){

		 if( $this->appearance === false ) $this->initImage();

		 $img = imagecreatetruecolor($this->appearance['width'], $this->appearance['height']);
		 $img2 = imagecreatetruecolor($this->appearance['width'], $this->appearance['height']);
		 imageantialias( $img, 1 );

		 $foreground = imagecolorallocate($img, $this->appearance['foreground_color'][0], $this->appearance['foreground_color'][1], $this->appearance['foreground_color'][2]);
		 $background = imagecolorallocate($img, $this->appearance['background_color'][0], $this->appearance['background_color'][1], $this->appearance['background_color'][2]);

		 imagefill ($img, 0,0,$background);

		 $rand1=mt_rand(900000,1000000)/10000000;
		 $rand2=mt_rand(900000,1000000)/10000000;
		 $rand3=mt_rand(900000,1000000)/10000000;
		 $rand4=mt_rand(900000,1000000)/10000000;
		 // phases
		 $rand5=mt_rand(0,3141592)/500000;
		 $rand6=mt_rand(0,3141592)/500000;
		 $rand7=mt_rand(0,3141592)/500000;
		 $rand8=mt_rand(0,3141592)/500000;
		 // amplitudes
		 $rand9=mt_rand(330,420)/110;
		 $rand10=mt_rand(330,450)/110;

		 for( $i = 0; $i < $this->appearance['iLinesAndArcs']; $i++ ) {
			 $r = mt_rand ($this->appearance['rMin'], $this->appearance['rMax']);
			 $v = mt_rand ($this->appearance['vMin'], $this->appearance['vMax']);
			 $b = mt_rand ($this->appearance['bMin'], $this->appearance['bMax']);
			 $color = imagecolorallocate($img, $r, $v, $b);
			 imageline( $img, mt_rand(0, $this->appearance['width']), mt_rand(0, $this->appearance['height']), mt_rand(0, $this->appearance['width']), mt_rand(0, $this->appearance['height']), $color);
			 imagearc($img, mt_rand(0, $this->appearance['width']), mt_rand(0, $this->appearance['height']), mt_rand(0, $this->appearance['width']), mt_rand(0, $this->appearance['height']), 0, 360, $color);
		 }

		$sTTFFontPath='/usr/share/fonts/corefonts/verdana.ttf';
		$strlen= mb_strlen($this->code, PROJECT_CHARSET);
		 for( $i = 0; $i < $strlen; $i++ ) {
			 imagettftext( $img, mt_rand($this->appearance['iFontMax'], $this->appearance['iFontMin']), mt_rand($this->appearance['iFontRotationMin'], $this->appearance['iFontRotationMax']), $i * $this->appearance['iFontMult'] + $this->appearance['iFontSpace'], $this->appearance['iFontBaseLine'], $foreground, $sTTFFontPath, $this->code[$i] );
		 }

		 //wavy stuff
		 for($x=0;$x<$this->appearance['width'];$x++){
			 for($y=0;$y<$this->appearance['height'];$y++){
				 $sx=$x+(sin($x*$rand1+$rand5)+sin($y*$rand3+$rand6))*$rand9-$this->appearance['width']/2+($this->appearance['width']/2)+1;
				 $sy=$y+(sin($x*$rand2+$rand7)+sin($y*$rand4+$rand8))*$rand10;

				 if($sx<0 || $sy<0 || $sx>=$this->appearance['width']-1 || $sy>=$this->appearance['height']-1){
				 	$color=255;
				 	$color_x=255;
				 	$color_y=255;
				 	$color_xy=255;
				 }else{
				 	$color=imagecolorat($img, $sx, $sy) & 0xFF;
				 	$color_x=imagecolorat($img, $sx+1, $sy) & 0xFF;
				 	$color_y=imagecolorat($img, $sx, $sy+1) & 0xFF;
				 	$color_xy=imagecolorat($img, $sx+1, $sy+1) & 0xFF;
				 }

				 if($color==0 && $color_x==0 && $color_y==0 && $color_xy==0){
				 	$newred=$this->appearance['foreground_color'][0];
				 	$newgreen=$this->appearance['foreground_color'][1];
				 	$newblue=$this->appearance['foreground_color'][2];
				 }else if($color==255 && $color_x==255 && $color_y==255 && $color_xy==255){
				 	$newred=$this->appearance['background_color'][0];
				 	$newgreen=$this->appearance['background_color'][1];
				 	$newblue=$this->appearance['background_color'][2];
				 }else{
				 	$frsx=$sx-floor($sx);
				 	$frsy=$sy-floor($sy);
				 	$frsx1=1-$frsx;
				 	$frsy1=1-$frsy;

				 	$newcolor=( $color*$frsx1*$frsy1 + $color_x*$frsx*$frsy1 + $color_y*$frsx1*$frsy + $color_xy*$frsx*$frsy);

					 if($newcolor>255) $newcolor=255;
					 $newcolor=$newcolor/255;
					 $newcolor0=1-$newcolor;


					 $newred=$newcolor0*$this->appearance['foreground_color'][0]+$newcolor*$this->appearance['background_color'][0];
					 $newgreen=$newcolor0*$this->appearance['foreground_color'][1]+$newcolor*$this->appearance['background_color'][1];
					 $newblue=$newcolor0*$this->appearance['foreground_color'][2]+$newcolor*$this->appearance['background_color'][2];
				 }

			 imagesetpixel($img2, $x, $y, imagecolorallocate($img2, $newred, $newgreen, $newblue));
		 	}
		 }


		 // bordure
		 $noir = imagecolorallocate ($img2,0,0,0);
		 imageline( $img2, 0, 0, $this->appearance['width'], 0, $noir );
		 imageline( $img2, 0, $this->appearance['height'] - 1, $this->appearance['width'], $this->appearance['height'] - 1, $noir );
		 imageline( $img2, 0, 0, 0, $this->appearance['height'], $noir );
		 imageline( $img2, $this->appearance['width'] - 1, 0, $this->appearance['width'] - 1, $this->appearance['height'], $noir );


		 // header: image
		 header("Content-type: image/png");
		 imagepng( $img2 );
		 imagedestroy( $img2 );

	}

	public function checkUserInput( $userInput, $validity=30 ) {
		return ($userInput == $this->code and time() <= (int)($this->timeStamp + ($validity * 60)) );
	}

	public function setCryptMethod( $cryptMethod ){

	}

	private function genereCryptedCode() {
		$this->timeStamp= time();
		$toCrypt= $this->code.'|'.time();//$this->validity;
		$this->cryptedCode= $this->encrypt( $toCrypt );
	}

	private function setWidth(){
		$this->setAppearence( array( 'width' => mb_strlen($this->code, PROJECT_CHARSET) * 30 + 20) );
	}

	private function encrypt( $code ) {
		$crypted= '';
		
		for( $i=0; $i<mb_strlen($code, PROJECT_CHARSET); $i++ ){
			if( $i % 2 == 0 ) $crypted.= chr( ord( $code[$i] ) + 1 );
			else $crypted.= chr( ord( $code[$i] ) - 1 );
		}
		return urlencode($crypted);
        //return urlencode( mcrypt_ecb(MCRYPT_3DES, $this->cryptKey, $code, MCRYPT_ENCRYPT) );
	}


 	private function decrypt( $code )
    {
		$decrypted= '';
		$code= urldecode( $code );
		for( $i=0; $i<mb_strlen($code, PROJECT_CHARSET); $i++ ){
			if( $i % 2 == 0 ) $decrypted.= chr( ord( $code[$i] ) - 1 );
			else $decrypted.= chr( ord( $code[$i] ) + 1 );
		}
		return $decrypted;
        //return mcrypt_ecb(MCRYPT_3DES, $this->cryptKey, urldecode( $code ), MCRYPT_DECRYPT);
    }

	//	return urlencode($this->code);
	//}




}
?>
