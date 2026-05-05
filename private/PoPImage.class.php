<?php
//TRACE
include_once Application::getPathBeginning() . "/restricted/traceComparaison.php";
require_once VE_COMMONS_CONFIG_PATH . "enums/FileRightsEnum.class.php";

class PoPImage {
	var $src;
	var $src_w;
	var $src_h;
	var $dest_w;
	var $dest_h;
	var $background_param='';
	var $nettete_param='';
	var $contraste_param='';
	var $luminosite_param='';
	var $negatif_param='';
	var $rotation_param='';
	var $recadrer_param='';
	var $retailler_param='';
	var $agrandir_param='';
	var $monochrome_param='';

	// ID societe. Utile pour les traces
    protected $_idSoc = NULL;

	function PoPImage($src){
		if( !getenv("MAGICK_HOME") ){
			putenv("MAGICK_HOME=/usr/local/ImageMagick");
		}
		$cmd = "/usr/bin/identify -verbose ".$src." | grep 'Type: '";
		$output=array();
		exec($cmd,$output);
		Application::getNoteDebug()->Comment($cmd." => ".var_export($output,true)."\n");
		$tiff = false;
		for($oi = 0; $oi < count($output) ; $oi++){
			if( (trim($output[$oi]) == "Type: color separated") || (trim($output[$oi]) == "Type: ColorSeparation") ){
				$tiff = true;
				break;
			}
		}
		if( $tiff ) {
			$tmp = "/tmp/".basename($src).".jpg";
			$cmd_tiff = "/usr/bin/convert ".$src." -profile '/home/dirind/www/www/pdf/icc_profile/CMYK.icc' -profile '/home/dirind/www/www/pdf/icc_profile/RGB.icc' -quality 100  ". $tmp;
			$out=array();
			$err=array();
			exec($cmd_tiff,$out,$err);
			Application::getNoteDebug()->Comment($cmd_tiff." => ".var_export($out,true)."\n");
			$src = $tmp;
		}
		$this->src = $src;
		$output = array();
		$err = "";
		$cmd = "/usr/bin/convert ".$src." JPG:- | identify -format '%wx%h' - 2> /dev/null";
		exec($cmd,$output,$err);
		Application::getNoteDebug()->Comment($cmd." => ".var_export($output,true)."\n");
		if( !$err ) {
			if( preg_match("/([0-9]+)x([0-9]+)/",$output[0],$regs) ){
				$this->src_w = $regs[1];
				$this->src_h = $regs[2];
				$this->dest_w = $regs[1];
				$this->dest_h = $regs[2];
			}
		}
		else{
			Application::getNoteDebug()->Comment("echec lors de l'execution de cette commande : \"$cmd\"\n");
		}
		Application::getNoteDebug()->Comment("\$this->src_w = ".$this->src_w."\n");
		Application::getNoteDebug()->Comment("\$this->src_h = ".$this->src_h."\n");
		Application::getNoteDebug()->Comment("\$this->dest_w = ".$this->dest_w."\n");
		Application::getNoteDebug()->Comment("\$this->dest_h = ".$this->dest_h."\n");
	}

	function change_nettete($net){ // 10, 20, 30
		$this->nettete_param = " -sharpen ". (($net>0)?("+".$net):($net)) . " ";
	}

	function change_contraste($con){ // 10, 20, 30
		$con = round($con / 10);
		$this->contraste_param = "";
		if( $con > 0 ) $this->contraste_param .= str_repeat(" -contrast ", $con);
		if( $con < 0 ) $this->contraste_param .= str_repeat(" +contrast ", abs($con));
	}

	function change_luminosite($lum){ // 1.1 , 1.2 etc...
		$this->luminosite_param = " -gamma ". $lum . " ";
	}

	function change_negatif(){
		$this->negatif_param = " -negate ";
	}

	function change_rotation($rot){ // angle degres
		$this->rotation_param = " -rotate " . $rot. " ";
	}

	function recadrer($x,$y,$w,$h){
		$this->recadrer_param = " -crop ".$w."x".$h."+".$x."+".$y . " ";
	}

	function agrandir($w, $h, $x=0, $y=0) {
		$this->agrandir_param = ' -repage '.$w.'x'.$h.'+'.$x.'+'.$y.' ';
	}

	function retailler_ratio($ratio,$logo=0){
		$this->dest_w = ceil($this->dest_w * $ratio);
		$this->dest_h = ceil($this->dest_h * $ratio);
		if($logo == 1 && $this->dest_w > 400){
			$this->dest_w = 400;
		}
		$this->retailler_param = " -resize ".$this->dest_w."x".$this->dest_h . " ";
	}

	function retailler_wh($w,$h){
		$this->retailler_param = " -resize ".$w."x".$h . " ";
		$this->dest_w = $w;
		$this->dest_h = $h;
	}
    function retailler_wh_and_crop($w,$h){
        $this->dest_w = $w;
		$this->dest_h = $h;

        if(($this->dest_w / $this->dest_h) < ($this->src_w / $this->src_h)){
            $resizeW = $this->src_w;
            $resizeH = $this->dest_h;
        }else{
            $resizeW = $this->dest_w;
            $resizeH = $this->src_h;
        }

		$this->retailler_param = " -resize ".$resizeW."x".$resizeH . " -gravity center -crop ".$w."x".$h."+0+0! ";
	}
	function retailler_surface($surface_pixel="28000"){
		$src_surface = $this->dest_w * $this->dest_h;
		if( $src_surface > $surface_pixel){
			$coef_divisicateur = sqrt($src_surface / $surface_pixel);
			$this->dest_w = ceil($this->dest_w / $coef_divisicateur);
			$this->dest_h = ceil($this->dest_h / $coef_divisicateur);
		}
		else{
			$this->dest_w = $this->dest_w;
			$this->dest_h = $this->dest_h;
		}
		$dest_surface = $this->dest_w * $this->dest_h;
		$this->retailler_param = " -resize ".$this->dest_w."x".$this->dest_h . " ";
	}

	function retailler_surface_st($surface_pixel="28000"){
		$src_surface = $this->dest_w * $this->dest_h;
		$coef_divisicateur = sqrt($src_surface / $surface_pixel);
		$this->dest_w = ceil($this->dest_w / $coef_divisicateur);
		$this->dest_h = ceil($this->dest_h / $coef_divisicateur);
		if($this->dest_w > 400){
			$this->dest_w = 400;
		}
		$dest_surface = $this->dest_w * $this->dest_h;
		$this->retailler_param = " -resize ".$this->dest_w."x".$this->dest_h . " ";
	}

	function reset_dest(){
		$this->dest_w = $this->src_w;
		$this->dest_h = $this->src_h;
	}

	function monochrome(){
		$this->monochrome_param = " -monochrome ";
	}


	function save($dest, $qualite = "80", $back = "#FFFFFF")
    {
        //
        $siteName = Application::getSiteId();
        if (!empty($this->_idSoc))
            _traceComparaisonMessage($siteName, $this->_idSoc, __FUNCTION__);

        $args = $this->background_param . $this->recadrer_param . $this->retailler_param . (($this->recadrer_param) ? (" +repage ") : ("")) . $this->agrandir_param . $this->monochrome_param . $this->contraste_param . $this->luminosite_param . $this->negatif_param . $this->nettete_param . $this->rotation_param;
        $cmd = "/usr/bin/convert " . $this->src . " " . $args . " -background \"#FFFFFF\" -flatten -strip -quality " . $qualite . " " . $dest;
        $out = array();
        $err = 0;

        if (!empty($this->_idSoc)) {
            $msg = __FUNCTION__;
            $msg += " : execution commande '" . $cmd . "'...";
            _traceComparaisonMessage($siteName, $this->_idSoc, $msg);
        }

        exec($cmd, $out, $err);

        if (!empty($this->_idSoc)) {
            $msg = __FUNCTION__;
            $msg += " : execution commande '" . $cmd;
            $msg += ", résultat = '";
            $msg += $err;
            $msg += "'";
            _traceComparaisonMessage($siteName, $this->_idSoc, $msg);
        }

        Application::getNoteDebug()->Comment("CMD save " . $cmd . " " . var_export($out, true) . " " . $err . "\n");
        //pour ne garder que la derniere image d'une sequence animée
        //on recupere la liste des scene d'une image et on garde que la derniere
        $arrPathImage = explode(".", $dest);

        @chmod($dest, FileRightsEnum::FILE_MODE);
        @chown($dest, FileRightsEnum::USER_NAME);
        @chgrp($dest, FileRightsEnum::USER_GROUP);

        // PERSISTANTCE EN BASE
        if (!empty($this->_idSoc)) {
            $msg = __FUNCTION__;
            $msg += " : Avant enregistrement en base";
            _traceComparaisonMessage($siteName, $this->_idSoc, $msg);
        }
        self::saveImageInBDD($dest);
        if (!empty($this->_idSoc)) {
            $msg = __FUNCTION__;
            $msg += " : Après enregistrement en base";
            _traceComparaisonMessage($siteName, $this->_idSoc, $msg);
        }

        return true;
    }

    public static function imageManquante($type,$ref,$extension=''){
		$sql_replace = "
	                REPLACE INTO ImageInfos  (  type,
	                                            extension,
												filename,
	                                            RefElement  )
	                VALUES                  (   '".$type."',
	                                            '".$extension."',
	                                            '',
	                                            '".$ref."' )
	            ";
		$result = mysql_load_balanced_query($sql_replace);

	}

	/**
	 * Fonction de log des parametres d'une image
	 * Clef en base:
	 *		type
	 *		langue
	 *		filename
	 *		RefElement
	 */
    public static function saveImageInBDD($path){
        // Taille de l'image
        $res = true;
		$img_existe = is_file($path);
		if($img_existe){
        	$size = getimagesize($path);
            $w = $size[0];
            $h = $size[1];
		}
		else{
			$w= '';
			$h= '';
		}
        $motif_prod  = "/(images_(?:di|ae|ne|me)\/)(?:(logo|press)-(g|pp?|m2?|b))\/([LP]?([A-Za-z0-9]{1,})[.](.*))/";
        // TODO MDZ: check if image is trimmed: ValidCrop = 0
        if(preg_match($motif_prod, $path, $decoupe)){
        	$filename = $decoupe[4];
        	$type = $decoupe[2]."-".$decoupe[3];
	        if(!empty($filename)){
				if(!$img_existe){
					$filename = '';
				}
				$langue = false;
	            //on redecoupe le filename pour récupérer le RefElement
	            $motif2 = "/(?:[^0-9]*)([0-9]{1,})(?:[^0-9]*)[.](.*)/";
	            preg_match($motif2, $filename, $refElement);
	            $ref = $refElement[1];

	            $sql_insert = "
	                REPLACE INTO ImageInfos  (  type,
	                                            filename,
	                                            extension,
	                                            W,
	                                            H,
												ValidCrop,
	                                            RefElement  )
	                VALUES                  (   '".$type."',
	                                            '".$filename."',
	                                            '".$decoupe[6]."',
	                                            '".$w."',
	                                            '".$h."',
	                                            '1',
	                                            '".$ref."' )
	            ";

				$res = mysql_load_balanced_query($sql_insert);
				if($res){
					Application::getNoteDebug()->Comment("saveImageInBDD : ".$sql_insert." => ".mysql_affected_rows()." lignes affectées");
				}
				else{
					Application::getNoteDebug()->Comment("saveImageInBDD : ".$sql_insert." => ".mysql_error()." lignes affectées");
				}
				// in case of press or prod we update the BrockenLinks table
				if($decoupe[2]=="press"){
					$table = "Image".($decoupe[2]=="press"?"Press":"Prod")."BrokenLinks";
					$col = $decoupe[3];
					if($col=="m2"){
						$col="m";
					}
					$sql = "UPDATE ".$table."
							SET ".$col."=0 WHERE RefProduit = '".$decoupe[5]."'";
					mysql_load_balanced_query($sql);
				}
	        }
        }
		else{
			return false;
		}
        //Si on enregistre une image validée, on supprime la version 'modification'
        if (mb_strpos(mb_strtolower($filename, PROJECT_CHARSET), 'modif', 0, PROJECT_CHARSET) === FALSE && !empty($filename)) {
        	$sql_delete = "
				DELETE FROM ImageInfos
				WHERE
					RefElement = '".$ref."'
					AND
					type = '".$type."'
					AND
					( filename LIKE '%Modif%' or filename = '')
			";
			if($langue){
				$sql_delete.= " AND langue='".$langue."'";
			}
			$res = mysql_load_balanced_query($sql_delete);
			if($res){
				Application::getNoteDebug()->Comment("saveImageInBDD : ".$sql_delete." => ".mysql_affected_rows()." lignes affectées");
			}
			else{
				Application::getNoteDebug()->Comment("saveImageInBDD : ".$sql_delete." => ".mysql_error()." lignes affectées");
			}
		}
        return $res;
    }
}
?>
