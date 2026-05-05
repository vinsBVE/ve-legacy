<?php
if(!$SITE_ID){
    $SITE_ID = $argv[1];
    $SITE_NAME = $argv[2];
    include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
}
global $__GLOB__;
$limite_mot = array();
$limite_mot['De'] = 50;
$limite_mot['En'] = 30;
$limite_mot['Es'] = 30;
$limite_mot['Fr'] = 26;
$limite_mot['It'] = 30;
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/private/TransfoPDF.class.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/lib/LibCataloguePDF.class.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/scripts/traitement_motcle.inc.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/scripts/ElementPagePDF.class.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/scripts/string.fun.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/scripts/utils.fun.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/private/GestionLog.class.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/libFun.inc.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/lib/PHPExec.class.php");
require_once(Application::getPathBeginning().'/restricted/lib/LibCache.class.php');
/**
* GMN 2007/10/26
* Classe qui fournit les fonctions de traitement d'un pdf (fabriquer les jpg associés à chaque page, extraire le texte, indexation en BD...)
* Cette classe est utilisée dans la tache Cron /private/PDFAddBot.php et fonctions appelées depuis /private/select_pdf.php
*
*/
class TraitementPDF {
	/**
	 * est-ce qu'on veut des echos (debuggage)
	 */
	var $ECHO;
	var $ECHO_level;
	/**
	 * true pour les test unitaires (pas acces BD)
	 */
	var $TEST;
	/**
	 * descripteur de fichier ou false
	 */
	var $LOG;
	var $LOG_level;
	/**
	 * est-ce qu'on decode l'utf-8
	 */
	var $UTF8_decode;
	/**
	 * ID PDF
	 */
	var $idPDF;
	/**
	 * ID Societe
	 */
	var $idSoc;
	/**
	 * langue du catalogue
	 */
	var $langue;
	/**
	 * nombre de pages du catalogue
	 */
	var $nbPages;
	/**
	 * texte que l'on ne veut supprimer de l'extraction txt - souvent texte
	 * présent dans le pdf mais pas visible (genre caché sous une image...)
	 */
	var $hiddenText;
	/**
	 * repertoire du pdf originel
	 */
	var $pdf_vodir;
	/**
	 * repertoire du pdf traité (découpé,images)
	 */
	var $pdf_destdir;
	/**
	 * repertoire de traitement ocr sur le serveur windows
	 */
	var $ocr_input_dir;
	/**
	 * commande pour le decoupage page par page du pdf
	 */
	var $cmd_split;
	/**
	 * commande pour identifier quel coté est le + grand
	 */
	var $cmd_pdf_size;
	/**
	 * commande de conversion du pdf en jpg	(generation du big jpg)
	 */
	var $cmd_jpg;
	/**
	 * commande de conversion du pdf en jpg	(generation du petit jpg)
	 */
	var $cmd_thumb;
	/**
	 * commande de conversion du pdf en jpg pour les pdfs en CMYK (generation du
	 * big jpg)
	 */
	var $cmd_jpg_cmyk;
	/**
	 * commande de conversion du pdf en jpg pour les pdfs en CMYK (generation du
	 * petit jpg)
	 */
	var $cmd_thumb_cmyk;
	/**
	 * commande d'extraction du texte (avec pdftotext)
	 */
	var $cmd_extract;
	/**
	 * traitement dans le cas de la recompilation globale des
	 */
	var $recompilationGlobale;
	var $objGlobal;
	/**
	* @theme = constructeur
	* @param = idPDF
	* @param = est-ce qu'on autorise les echo ?
	*/
	function TraitementPDF($idPDF=0, $ECHO=FALSE, $TEST=FALSE, $LOG=FALSE, $UTF8_decode=FALSE){
		global $__GLOB__;
		$this->idPDF = $idPDF;
		$this->ECHO = $ECHO;
		$this->TEST = $TEST;
		$this->LOG 	= $LOG;
		$this->UTF8_decode 	= $UTF8_decode;
		$this->objGlobal =& $__GLOB__;
		$jpg_size = "80x80";
		$dont_show_error = " 2> /dev/null";
		$this->cmd_split = "gs -sDEVICE=pdfwrite -q -dAutoRotatePages=/None -dUseCropBox -dNOPAUSE -dBATCH -sOutputFile=%%output%% -dFirstPage=%%page%% -dLastPage=%%page%% %%input%%";
		$this->cmd_pdf_size = "convert -colorspace RGB -quality 1 -density 2 %%rotate%% -resize 10 -strip '%%dest_pdf%%' '%%tmp_jpg%%'; identify -format '%wx%h' '%%tmp_jpg%%'; rm '%%tmp_jpg%%';";
		$this->cmd_jpg = "convert -limit disk 1 -colorspace RGB -quality 75 -density 300 %%rotate%% -resize %%resize%% -strip '%%dest_pdf%%' '%%dest_jpg%%' ";
		$this->cmd_thumb = "convert -colorspace RGB '%%dest_jpg%%' -thumbnail ".$jpg_size." -quality 90 '%%dest_thumb%%' ";
		$this->cmd_jpg_cmyk = "convert -limit disk 1 -quality 75 -density 300 %%rotate%% -resize %%resize%% -strip  -profile '/home/dirind/www/".$this->objGlobal->SITE_NAME()."/pdf/icc_profile/CMYK.icc' -profile '/home/dirind/www/".$this->objGlobal->SITE_NAME()."/pdf/icc_profile/RGB.icc' '%%dest_pdf%%' '%%dest_jpg%%'";
		$this->cmd_thumb_cmyk = "convert '%%dest_jpg%%' -thumbnail ".$jpg_size." -quality 90 '%%dest_thumb%%' ";
		$this->cmd_extract = "pdftotext -f %%page%% -l %%page%% -nopgbrk -enc Latin1 %%input%% %%output%%";
		if($idPDF){
			$this->init();
		}
	}
	/**
	 * @todo écrire le commentaire
	 */
	function init(){
		if(!$this->TEST){
			$q = "SELECT IDSociete, Langue, Pages, HiddenText, Recompilation_globale FROM PDF WHERE ID=".$this->idPDF;
			$res = mysql_load_balanced_query($q);
			list($idSoc, $langue, $nbPages, $hiddenText, $Recompilation_globale) = mysql_fetch_array($res);
			$this->idSoc = $idSoc;
			$this->langue = $langue;
			$this->nbPages = $nbPages;
			$this->hiddenText = $hiddenText;
			$this->recompilationGlobale = $Recompilation_globale;
			$this->pdf_vodir = LibCataloguePDF::getVODir($this->idSoc);
			$this->pdf_destdir = LibCataloguePDF::getFilesDir($this->idPDF, $this->idSoc);

			$ftp_user = "virexp";
			$ftp_pass = "PourTousLesBes0ins...";
			$ftp_host = "ocr." . mb_strtolower($this->objGlobal->SITE_LABEL(), PROJECT_CHARSET) . ".com";
			if($this->recompilationGlobale){
				$this->ocr_input_dir = "ftp://".$ftp_user.":".$ftp_pass."@".$ftp_host."/PDFBot/OCR/FR_recompil";
			}
			else{
				$this->ocr_input_dir = "ftp://".$ftp_user.":".$ftp_pass."@".$ftp_host."/PDFBot/OCR/FR_tmp";
			}
			$this->ocr_outut_dir = "ftp://".$ftp_user.":".$ftp_pass."@".$ftp_host."/PDFBot/OCR/FR_txt";
		}
		$this->init_colorspace();
	}
	/**
	 * Une fonction setter
	 * @param string $nom_var le nom de l'attribut
	 * @param mixed $val la valeur que doit prendre l'attribut
	 * @param string $type le type number ou string ???
	 */
	function init_var($nom_var,$val,$type="number"){
		$this->echoes("init_var($nom_var,$val,$type)\n",2);
		if($type=="number"){
			eval("\$this->$nom_var = $val;");
		}
		elseif($type=="string"){
			eval("\$this->$nom_var = \"$val\";");
		}
	}
	/**
	 * initialisation du colorspace
	 */
	function init_colorspace(){
		$dest_pdf = $this->pdf_destdir."/".$this->idPDF."_1.pdf";
		if(!is_file($dest_pdf)){
			$this->decoupe_page(1);
		}
		$colorspace = $this->get_colorspace(1);
		if(!$this->TEST){
			$qq = "update PDF set Colorspace='".$colorspace."' where ID='".$this->idPDF."' limit 1";
			$this->echoes("\$qq = $qq \n",2);
			$rr = mysql_load_balanced_query($qq);
		}
		$this->colorspace = $colorspace;
	}
	/**
	 * ça fait un fwrite de $txt dans $this->LOG
	 */
	function logges($txt,$niveau_log=1){
		if($this->LOG && $this->LOG_level >= $niveau_log){
			fwrite($this->LOG,$txt);
		}
	}
	/**
	 * ça fait un echo suivuit d'un flush
	 */
	function echoes($txt,$niveau_echo=1){
		if($this->ECHO  && $this->ECHO_level >= $niveau_echo){
			echo $txt;
			flush();
		}
	}
	/**
	 * @todo écrire un commentaire
	 */
	function copie_ftp($file_from,$file_to){
		$this->echoes("copie_ftp($file_from,$file_to\n");
		$this->logges("copie_ftp($file_from,$file_to\n");
		$nb_res = 0;
		$res = TRUE;
		$my_ftp_context = stream_context_create(array('ftp' => array('overwrite' => TRUE)));
		if(is_file($file_from)){
			$handle_r = fopen($file_from, "r");
			$handle_w = fopen($file_to, "w",false,$my_ftp_context);
			if ($handle_r && $handle_w) {
				while (!feof($handle_r)) {
					$buffer = fgets($handle_r, 4096);
					$res = fwrite($handle_w,$buffer);
					if($res === FALSE){
						break;
					}
					else{
						$nb_res += $res;
					}
				}
				fclose($handle_r);
				fclose($handle_w);
			}
			elseif(!$handle_r){
				$this->echoes("echec de l'ouverture de ".$file_from." en lecture \n",2);
				$this->logges("echec de l'ouverture de ".$file_from." en lecture \n",2);
			}
			elseif(!$handle_w){
				$this->echoes("echec de l'ouverture de ".$file_to." en ecriture \n",2);
				$this->logges("echec de l'ouverture de ".$file_to." en ecriture \n",2);
			}
		}
		else{
			$this->echoes($file_from." n'est pas un fichier \n",2);
			$this->logges($file_from." n'est pas un fichier \n",2);
		}
		if($res === FALSE){
			$this->logges("\t>la copie de ".$file_from." à ".$file_to." a echouee\n\n");
			$this->echoes("\t>la copie de ".$file_from." à ".$file_to." a échouée \n\n");
		}
		elseif($res === TRUE){
			$this->logges("\t>la copie de ".$file_from." à ".$file_to."  n'a pas eu lieu\n\n");
			$this->echoes("\t>la copie de ".$file_from." à ".$file_to." n'a pas eu lieu\n\n");
		}
		else{
			$this->logges("\t>la copie de ".$file_from." à ".$file_to." a reussie\n\n",2);
			$this->echoes("\t>la copie de ".$file_from." à ".$file_to." a reussie\n\n",2);
			$res = $nb_res;
		}
		return $res;
	}
	/**
	* @theme = recupere une valeur de la table PDF
	* @param = le champ à récupérer
	*/
	function getValueFromBdd($value){
		$qq = "select $value from PDF WHERE  ID='".$this->idPDF."'";
		$res = mysql_load_balanced_query($qq);
		list($val) = mysql_fetch_array($res);
		return $val;
	}
	/**
	 * @theme = modifier une valeur de la table PDF
	 * @param = le champ à récupérer
	 */
	function setValueFromBdd($champ,$value){
		$qq = "UPDATE PDF SET $champ='$value' WHERE ID='".$this->idPDF."'";
		$res = mysql_load_balanced_query($qq);
		list($val) = mysql_fetch_array($res);
		return $val;
	}
	/**
	 * @theme = recupere une valeur de la table PDFDetails
	 * @param = le champ à récupérer
	 */
	function getDetailsFromBdd($value,$page){
		$qq = "select $value from PDFDetails WHERE IDPDF='".$this->idPDF."' AND page='".$page."'";
		$this->echoes("\$qq = $qq \n",2);
		$res = mysql_load_balanced_query($qq);
		list($val) = mysql_fetch_array($res);
		return $val;
	}
	/**
	 * @theme = changer le champ PDFStatus de la table PDF
	 * @param = la nouvelle valeur
	 */
	function change_statut($statut){
		$this->logges("\tchange_statut($statut)\n\n");
		$qq = "update PDF set PDFStatus='".$statut."' where ID='".$this->idPDF."' limit 1";
		$this->echoes("\$qq = $qq \n",2);
		$rr = mysql_load_balanced_query($qq);
	}
	/**
	 * @theme = nettoyer la base de données et créer le répertoire de la société
	 * pour y placer le pdf
     *
     * @deprecated since version 2011
	 */
	function prepare_arrivee_PDF(){
		// Je vais mettre un nouveau document alors je vire les anciennes pages
		$qq = "delete from `PDFDetails` where IDPDF='".$this->idPDF."' ";
		$rr = mysql_load_balanced_query($qq);
		if( !file_exists($this->pdf_destdir) || !is_dir($this->pdf_destdir) ) {
			mkdir($this->pdf_destdir,0777);
			@chmod($this->pdf_destdir,0777);
			@chown($this->pdf_destdir,"dirind");
			@chgrp($this->pdf_destdir,"users");
		}
	}
	/**
	 * @theme = synchroniser un changement sur lesdifférents serveur
	 * @param = le fichier à synchroniser
	 * @param = le mode de transfert ftp
	 */
	function synchro_serveurs($fichier,$mode="FTP_BINARY"){
		if( file_exists($fichier) ){
			@chmod($fichier, 0666);
			@chown($fichier, "dirind");
			@chgrp($fichier, "users");
		}
	}
	/**
	 * @theme = suppression de fichier
	 * @param = le fichier à supprimer
	 * @return = true  si le fichier a été supprimé ou n'existait pas
	 * false si le fichier n'a pas été supprimé
	 */
	function supprime_fichier($nom_fichier){
		if( file_exists($nom_fichier) ){
			unlink($nom_fichier);
			if( file_exists($nom_fichier) ){
				return false;
			}
		}
		return true;
	}
	/**
	 * @theme = extraire une page (pdf) d'un catalogue pdf
	 * @param = le numero de page à extraire
	 * @param (bool) = est-ce qu'on utilise le fichier converti (pdf->ps->pdf)
	 * @return = le fichier pdf découpé si tout s'est bien passé, 0 sinon
	 */
	function decoupe_page($page,$convert=FALSE){
		$this->logges("\tdecoupe_page($page,".($convert?"TRUE":"FALSE").")\n");
		$this->echoes("decoupe_page($page,".($convert?"TRUE":"FALSE").")\n",2);
		$src_split 	= $this->pdf_vodir."/".$this->idPDF."_page".$page.".pdf";
		$suppr = $this->supprime_fichier($src_split);
		if($suppr===false){
			$this->logges("\t\t>echec de la suppression de $src_split\n");
		}
		$cmd_split_tmp = $this->cmd_split;
		if( $convert ){
			$cmd_split_tmp = str_replace("%%input%%",$this->pdf_vodir."/".$this->idPDF."_tmp.pdf",$cmd_split_tmp);
		}
		else{
			$cmd_split_tmp = str_replace("%%input%%",$this->pdf_vodir."/".$this->idPDF.".pdf",$cmd_split_tmp);
		}
		$cmd_split_tmp = str_replace("%%output%%",$src_split,$cmd_split_tmp);
		$cmd_split_tmp = str_replace("%%page%%",$page,$cmd_split_tmp);
		$this->echoes("<br><b>".$cmd_split_tmp."</b><br>\n",2);
		$this->logges("\t\t>$cmd_split_tmp\n",2);
		$out1="";$err1="";
		//Save into PHPExec, then run command.  Send mail for errors.
		if(PHPExec::isValidAbsolutePath($this->pdf_vodir)){
			PHPExec::timeout($cmd_split_tmp,$out1,$err1,600);
		}
		else{
			PHPExec::notifyValidationError();
		}
		if( file_exists($src_split) ){
			// Je déplace les fichiers dans le repository
			$dest_pdf = $this->pdf_destdir."/".$this->idPDF."_".$page.".pdf";
			$suppr = $this->supprime_fichier($dest_pdf);
			if($suppr===false){
				$this->logges("\t\t>echec de la suppression de $dest_pdf\n",2);
			}
			$this->echoes("<br><b>rename($src_split,$dest_pdf);</b><br>\n",2);
			rename($src_split,$dest_pdf);
			if( file_exists($dest_pdf) ){
				$this->logges("\t\t> renommage de $src_split en $dest_pdf réussi\n\n",2);
				return $dest_pdf;
			}
			else{
				$this->logges("\t\t> renommage de $src_split en $dest_pdf échoué\n\n",2);
				$this->echoes("!file_exists($dest_pdf)\n",2);
			}
		}
		else{
			$this->logges("!file_exists($src_split)\n",2);
			$this->logges("\t\t>commande échouée échec de la création de $src_split\n\n",2);
			$this->echoes("!file_exists($src_split)\n",2);
		}
		return 0;
	}
	/**
	 * @theme = determiner si on doit faire une rotation
	 * @param = le numero de page
	 * @return = la chaine indiquant le parametre de rotation à appliquer dans
	 * certaines commandes
	 */
	function get_rotate($page){
		$this->logges("\t>get_rotate($page)\n");
		$dest_pdf = $this->pdf_destdir."/".$this->idPDF."_".$page.".pdf";
		$cmd_rotate = "cat '".$dest_pdf."' | grep --text \"/Rotate\" ";
		$this->logges("\t\t>$cmd_rotate\n");
		$this->echoes("<br><b>".$cmd_rotate."</b><br>\n",2);
		$out="";$err="";
		//Save into PHPExec, then run command.  Send mail for errors.
		if(PHPExec::isValidAbsolutePath($this->pdf_destdir)){
			PHPExec::timeout($cmd_rotate,$out,$err,600);
		}
		else{
			PHPExec::notifyValidationError();
		}
		if( $out && preg_match("/\/Rotate ([0-9]+)/",join("",$out),$regs) ){
			if( $regs[1] == "90" || $regs[1] == "270" ) {
				// oui, meme si 270, on fait une rotatio de 90...
				// Statistiquement la majeure partie des 270 sont en fait des 90... je sais pas trop pourquoi
				// mais en corrigant avec une rotation de 90, en tout cas, on tombe plus souvent sur le bon résultat...
				$rotate = " -rotate 90 ";
			}
			else{
				$rotate = "";
			}
		}
		else{
			$rotate = "";
		}
		$this->logges("\t\t>$rotate\n\n");
		return $rotate;
	}
	/**
	 * @theme = récupérer le colorspace du pdf
	 * @param = numero de page
	 * @return = le colorspace
	 */
	function get_colorspace($page){
		$this->logges("\tget_colorspace($page)\n",2);
		$dest_pdf = $this->pdf_destdir."/".$this->idPDF."_".$page.".pdf";
		if(is_file($dest_pdf)){
			//Quel est l'espace de couleur du PDF ? (CMYK, RBG)
			$cmd_identify = "identify -verbose '$dest_pdf'";
			$this->logges("\t\t>$cmd_identify\n",2);
			$this->echoes("<br><b>".$cmd_identify."</b><br>\n",2);
			$out_info="";$err_info="";
			//Save into PHPExec, then run command.  Send mail for errors.
			if(PHPExec::isValidAbsolutePath($this->pdf_destdir)){
				PHPExec::timeout($cmd_identify,$out_info,$err_info,600);
			}
			else{
				PHPExec::notifyValidationError();
			}
			if(!$err_info){
				for($i=0;$i<count($out_info);$i++){
					if(preg_match("/([^:]+):(.*)/",$out_info[$i],$regs)){
						if(trim($regs[1]) == "Colorspace"){
							$colorspace = trim($regs[2]);
							break;
						}
					}
				}
			}
			if($colorspace != "CMYK" && $colorspace != "RGB" && $colorspace != "Gray"){
				$colorspace = "RGB";
			}
		}
		else{
			$colorspace = "";
		}
		$this->logges("\t\t>\$colorspace = $colorspace\n\n",2);
		return $colorspace;
	}
	/**
	 * @theme = déterminer quel coté (longueur ou largeur) est le + petit
	 * @param = numero de page
	 * @return = le param de resize à appliquer à certaines commandes
	 */
	function get_size($page){
		$this->logges("\tget_size($page)\n",2);
		$dest_pdf = $this->pdf_destdir."/".$this->idPDF."_".$page.".pdf";
		$tmp_jpg  = $this->pdf_destdir."/".$this->idPDF."_tmp".$page.".jpg";
		$rotate = $this->get_rotate($page);
		// quel est le cote le plus petit ?
		$cmd_pdf_size_tmp = $this->cmd_pdf_size;
		$cmd_pdf_size_tmp = str_replace("%%dest_pdf%%",$dest_pdf,$cmd_pdf_size_tmp);
		$cmd_pdf_size_tmp = str_replace("%%tmp_jpg%%",$tmp_jpg,$cmd_pdf_size_tmp);
		$cmd_pdf_size_tmp = str_replace("%%rotate%%",$rotate,$cmd_pdf_size_tmp);
		$this->logges("\t\t>$cmd_pdf_size_tmp\n",2);
		$this->echoes("<br><b>".$cmd_pdf_size_tmp."</b><br>\n",2);
		$out2="";$err2="";
		//Save into PHPExec, then run command.  Send mail for errors.
		if(PHPExec::isValidAbsolutePath($this->pdf_destdir)){
			PHPExec::timeout($cmd_pdf_size_tmp,$out2,$err2,600);
		}
		else{
			PHPExec::notifyValidationError();
		}
		if(!$err2 && $out2[0]){
			list($tmp_w,$tmp_h) = explode("x",$out2[0]);
			if($tmp_w > $tmp_h){
				$resize = "x1000";
			}
			else{
				$resize = "1000";
			}
		}
		else{
			// par defaut, je dis que c'est la largeur qui est la plus petite
			$resize = "1000";
		}
		$this->logges("\t\t>\$resize = $resize\n\n",2);
		return $resize;
	}
	/**
	 * @theme = créer l'image grande
	 * @param = numero de page
	 * @return = le chemin absolu du fichier créé si tout s'est bien passé, 0
	 * sinon
	 */
	function creer_image($page){
		$this->logges("\tcreer_image($page)\n",2);
		// Je fais un jpg avec la page
		if($this->colorspace=="CMYK"){
			$cmd_jpg_tmp = $this->cmd_jpg_cmyk;
		}
		else{
			$cmd_jpg_tmp = $this->cmd_jpg;
		}
		$src_pdf 	= $this->pdf_vodir."/".$this->idPDF."_page".$page.".pdf";
		$dest_pdf 	= $this->pdf_destdir."/".$this->idPDF."_".$page.".pdf";
		$dest_jpg 	= $this->pdf_destdir."/".$this->idPDF."_".$page."b.jpg";
		$rotate		= $this->get_rotate($page);
		$resize		= $this->get_size($page);
		$suppr = $this->supprime_fichier($dest_jpg);
		if($suppr===false){
			$this->logges("\t\t>echec de la suppression de $dest_jpg\n");
		}
		$cmd_jpg_tmp = str_replace("%%resize%%",$resize,$cmd_jpg_tmp);
		$cmd_jpg_tmp = str_replace("%%dest_pdf%%",$dest_pdf,$cmd_jpg_tmp);
		$cmd_jpg_tmp = str_replace("%%src_pdf%%",$src_pdf,$cmd_jpg_tmp);
		$cmd_jpg_tmp = str_replace("%%dest_jpg%%",$dest_jpg,$cmd_jpg_tmp);
		$cmd_jpg_tmp = str_replace("%%rotate%%",$rotate,$cmd_jpg_tmp);
		$this->logges("\t\t>$cmd_jpg_tmp\n");
		$this->echoes("<br><b>".$cmd_jpg_tmp."</b><br>\n",2);
		$out="";$err="";
		//Save into PHPExec, then run command.  Send mail for errors.
		if(PHPExec::isValidAbsolutePath($this->pdf_destdir) && PHPExec::isValidAbsolutePath($this->pdf_vodir) ){
			PHPExec::timeout($cmd_jpg_tmp,$out,$err,600);
		}
		else{
			PHPExec::notifyValidationError();
		}
		$this->objGlobal->NoteDebug->Comment("creer_image($page) \$err = $err");
		if(!$err && file_exists($dest_jpg) ){
			$this->synchro_serveurs($dest_jpg);
			$this->logges("\t\t>creation de $dest_jpg réussie\n");
			return $dest_jpg;
		}
		else{
			$this->echoes($err."<br>\n");
			$this->logges("\t\t>creation de $dest_jpg échouée\n");
			$this->logges("\t\t>$err\n\n");
			return 0;
		}
	}
	/**
	 * @theme = créer l'image miniature
	 * @param = numero de page
	 * @return = le chemin absolu du fichier créé si tout s'est bien passé, 0
	 * sinon
	 */
	function creer_miniature($page){

		$this->logges("\tcreer_miniature($page)\n",2);
		// Je fais un thumb avec la page
		if($this->colorspace=="CMYK"){
			$cmd_thumb_tmp = $this->cmd_thumb_cmyk;
		}
		else{
			$cmd_thumb_tmp = $this->cmd_thumb;
		}
		$dest_jpg 	= $this->pdf_destdir."/".$this->idPDF."_".$page."b.jpg";
		$dest_thumb = $this->pdf_destdir."/".$this->idPDF."_".$page.".jpg";

		if(is_file($dest_jpg)){

			$suppr = $this->supprime_fichier($dest_thumb);
			if($suppr===false) $this->logges("\t\t>echec de la suppression de $dest_thumb\n",2);

			$cmd_thumb_tmp = str_replace("%%dest_jpg%%",$dest_jpg,$cmd_thumb_tmp);
			$cmd_thumb_tmp = str_replace("%%dest_thumb%%",$dest_thumb,$cmd_thumb_tmp);
			$this->logges("\t\t>$cmd_thumb_tmp\n",2);
			$this->echoes("<b>\$cmd_thumb_tmp = $cmd_thumb_tmp</b><br>\n",2);
			//$out = array(); $err = "";
			//exec($cmd_thumb_tmp,$out,$err);
			$out="";$err="";
			//Save into PHPExec, then run command.  Send mail for errors.
			if(PHPExec::isValidAbsolutePath($this->pdf_destdir)){
				PHPExec::timeout($cmd_thumb_tmp,$out,$err,600);
			}
			else{
				PHPExec::notifyValidationError();
			}
			$this->objGlobal->NoteDebug->Comment("creer_miniature($page) \$err = $err");
			if(!$err){
				if(is_file($dest_thumb)){
					$this->synchro_serveurs($dest_thumb);
					$this->logges("\t\t>creation de $dest_thumb réussie\n\n");
					return $dest_thumb;
				}
				else{
					$this->echoes("!is_file($dest_thumb)<br>\n",2);
					$this->logges("\t\t>creation de $dest_thumb échouée\n");
					return 0;
				}
			}
			else{
				$this->echoes("$err<br>\n",2);
				$this->logges("\t\t>creation de $dest_thumb échouée\n");
				$this->logges("\t\t>$err\n\n");
				return 0;
			}
		}
		else{
			$this->logges("\t\t>creation de $dest_thumb échouée : le fichier image $dest_jpg n'existe pas\n");
			$this->echoes("!is_file($dest_jpg)<br>\n",2);
			return 0;
		}
	}
	/**
	* @theme = extraire le texte de touees les pages d'un catalogue
	* @param = (object) un objet TransfoPDF
	* @param = (bool) est-ce qu'on utilise le fichier converti ?
	* @param = (string) quelle methode on utilise pour extrire le texte ?
	*			"pdf2xml" 	=> extrait_texte_pdf2xml();
	*			"pdftotext" => extrait_texte_pdftotext($page,$convert,"")
	*			"VO"		=> extrait_texte_pdftotext($page,$convert,"VO")
	*			"Pages" 	=> extrait_texte_pdftotext($page,$convert,"Pages")
	*			"OCR" 		=> extrait_texte_OCR()
	*			"" Par defaut : on les essaye dans cet ordre là jusqu'à obtenir un resultat positif
	*/
	function extrait_texte_catalogue(&$transfoPDF,$convert=FALSE,$methode=""){
		$this->logges("\textrait_texte_catalogue(\$transfoPDF,".($convert?"TRUE":"FALSE").",$methode)\n");
		$this->echoes("\textrait_texte_catalogue(\$transfoPDF,".($convert?"TRUE":"FALSE").",$methode)\n");
		for($page=1;$page<=$this->nbPages;$page++){
			$tab = $this->extrait_texte($page,$transfoPDF,$convert,$methode);
			$this->echoes("appel enregistrement_bd depuis la fonction extrait_texte_catalogue\n",3);
			$this->enregistrement_bd($page,$tab["txt"],$tab["methode"]);
		}
	}
	/**
	 * @theme = extraire le texte d'une page , ecrit le fichier .txt associé
	 * (sauf si la methode = OCR)
	 * @param = numero de page
	 * @param = (object) un objet TransfoPDF
	 * @param = (bool) est-ce qu'on utilise le fichier converti ?
	 * @param = (string) quelle methode on utilise pour extrire le texte ?
	 *			"pdf2xml" 	=> extrait_texte_pdf2xml();
	 *			"pdftotext" => extrait_texte_pdftotext($page,$convert,"")
	 *			"VO"		=> extrait_texte_pdftotext($page,$convert,"VO")
	 *			"Pages" 	=> extrait_texte_pdftotext($page,$convert,"Pages")
	 *			"OCR" 		=> extrait_texte_OCR()
	 *			"" Par defaut : on les essaye dans cet ordre là jusqu'à obtenir un resultat positif
	 * @return = array("methode" => "pdf2xml" ou "VO" ou "Pages" ou "OCR"
	 *                 "txt" => le texte extrait)
	 */
	function extrait_texte($page,&$transfoPDF,$convert=FALSE,$methode=""){
		$this->logges("\t\textrait_texte($page,\$transfoPDF,".($convert?"TRUE":"FALSE").",$methode)\n");
		$this->echoes("extrait_texte($page,\$transfoPDF,".($convert?"TRUE":"FALSE").",$methode)<br>\n");
		$dest_txt = $this->pdf_destdir."/".$this->idPDF."_".$page.".txt";
		$suppr = $this->supprime_fichier($dest_txt);
		if($suppr===false) $this->logges("\t\t>echec de la suppression de $dest_txt\n",2);
		$fp = fopen($dest_txt,"w+");
		if($fp){
			fwrite($fp,"");
			fclose($fp);
			$this->synchro_serveurs($dest_txt,"FTP_ASCII");
		}
		if($methode == "pdf2xml"){
			$txt = $this->extrait_texte_pdf2xml($page,$transfoPDF);
		}
		elseif($methode == "OCR"){
			$txt = $this->extrait_texte_OCR($page);
		}
		else{
			$txt = $this->extrait_texte_pdf2xml($page,$transfoPDF);
			if(!$this->annulation_texte($txt) && $txt!=""){
				$methode = "pdf2xml";
			}
			else{
				$txt = $this->extrait_texte_OCR($page);
				$methode = "OCR";
			}
		}
		if($methode=="OCR"){
			if(is_file($dest_txt)){
				unlink($dest_txt);
			}
		}
		else{
			$fp = fopen($dest_txt,"w+");
			if($fp){
				fwrite($fp,$txt);
				fclose($fp);
				$this->synchro_serveurs($dest_txt,"FTP_ASCII");
			}
		}
		$this->logges("\t\t>methode extraction = $methode\n");
		$this->echoes("\t\t>methode extraction = $methode\n");
		$this->logges("\t<<FIN extrait_texte\n\n");
		$this->echoes("\t<<FIN extrait_texte\n\n");
		return array("methode"=>$methode, "txt"=>$txt);
	}
	/**
	 * remplace $this->hiddenText par du vide dans $txt
	 * @param string $txt le texte a nettoyer
	 */
	function removeHiddenText($txt){
		if($this->hiddenText){
			$matches = array();
			if(preg_match("/(".$this->hiddenText.")/msU",$txt,$matches)){
				$this->echoes("preg_replace(\"/".$this->hiddenText."/msU\",\"\",$txt)");
				$txt = preg_replace("/".$this->hiddenText."/msU","",$txt);
				$this->echoes(" = $txt <br>\n");
			}
			else{
				$this->echoes("! preg_match(\"/(".$this->hiddenText.")/msU\",$txt,\$matches)<br>\n");
			}
		}
		else{
			$this->logges("\$this->hiddenText = ".$this->hiddenText."<br>\n");
		}
		return $txt;
	}
	/**
	 * @theme = extraction du texte via pdf2xml
	 * @param = (num) numero de la page
	 * @param = (object) un objet TransfoPDF
	 * @return = (string) le texte extrait, "" si l'extraction a échouée
 	 */
	function extrait_texte_pdf2xml($page,&$transfoPDF){
		$this->logges("\t\textrait_texte_pdf2xml($page,\$transfoPDF)\n",2);
		$dest_txt = $this->pdf_destdir."/".$this->idPDF."_".$page.".txt";
		$this->objGlobal->NoteDebug->Comment("TraitementPDF::extrait_texte_pdf2xml($page,&\$transfoPDF)\n");
		$this->echoes("extrait_texte_pdf2xml($page,&\$transfoPDF)<br>\n",2);
		$this->echoes("\$transfoPDF : ".gettype($transfoPDF)." > ".get_class($transfoPDF)."<br>\n",2);
		//extraction par pdf2xml
		$transfoPDF->setFichierTXT($dest_txt);
        $txt = "";
        if(!empty($transfoPDF->xmlContent)){
            $sortie_err=false;
			$transfoPDF->xmlToTab($page,$this->UTF8_decode, $this->ECHO);
            $transfoPDF->getCorresFontsizeBalise($this->ECHO);
            $txt=$transfoPDF->getTxt();
			$txt = trim($txt);
			$txt = $this->removeHiddenText($txt);
			$this->objGlobal->NoteDebug->Comment("\$txt = $txt<br>\n");
            require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
            $fp = fopen($transfoPDF->fichierTXT,"w+");
			if($fp){
				fwrite($fp,$txt);
				fclose($fp);
			}
        }
		else{
			$this->echoes("empty(\$transfoPDF->xmlContent)<br>\n",2);
			$this->logges("empty(\$transfoPDF->xmlContent)<br>\n",2);
		}
        if($txt != "</>"){
            $txtBrut = $txt;
        }
        else{
            $txtBrut = "";
        }
        $objLog = new GestionLog();
        $objLog->init("pdf2xmlResult.log","Weekly", "a+");
        if($txtBrut){
            $objLog->write("Analyse via PDF2xml réussie pour le pdf ".$this->idPDF." (page ".$page.") de la société ".$this->idSoc."\n");
        }
        else{
            $objLog->write("Analyse via PDF2xml ECHOUEE pour le pdf ".$this->idPDF." (page ".$page.") de la société ".$this->idSoc."\n");
        }
		$this->logges("\t\t<<FIN extrait_texte_pdf2xml($page,\$transfoPDF)\n\n",2);
		return $txtBrut;
	}
	/**
	 * @theme = extraction du texte via l'OCR
	 * @param = numero de la page
	 * @return = le text extrait
	 */
	function extrait_texte_OCR($page,$complement=FALSE){
		$this->logges("\t\textrait_texte_OCR($page)\n",2);
		$this->echoes("\t\textrait_texte_OCR($page)\n",2);
		$fichier_pdf_source = $this->pdf_destdir."/".$this->idPDF."_".$page.".pdf";
		if($complement){
			$fichier_pdf_dest 	= $this->ocr_input_dir."/".$this->objGlobal->SITE_ID()."_".$this->idPDF."_".$page."_ocr.pdf";
			$fichier_ocr_dest 	= $this->ocr_output_dir."/".$this->objGlobal->SITE_ID()."_".$this->idPDF."_".$page."_ocr.pdf";
		}
		else{
			$fichier_pdf_dest 	= $this->ocr_input_dir."/".$this->objGlobal->SITE_ID()."_".$this->idPDF."_".$page.".pdf";
			$fichier_ocr_dest 	= $this->ocr_output_dir."/".$this->objGlobal->SITE_ID()."_".$this->idPDF."_".$page."_ocr.pdf";
		}
		if( !is_dir($this->ocr_input_dir) ){
			$this->echoes("\t\t".$this->ocr_input_dir." n'est pas un repertoire \n",2);
			$this->logges("\t\t".$this->ocr_input_dir." n'est pas un repertoire \n",2);
		}
		if(file_exists($fichier_ocr_dest)){
			unlink($fichier_ocr_dest);
		}
		$this->logges("\t\t\$this->copie_ftp($fichier_pdf_source,$fichier_pdf_dest)\n",2);
		$this->echoes("\t\t\$this->copie_ftp($fichier_pdf_source,$fichier_pdf_dest)\n",2);
		$copie = $this->copie_ftp($fichier_pdf_source,$fichier_pdf_dest);
		if(!$complement){
			if(!$this->TEST){
				// Je vais mettre un nouveau document alors je vire les anciennes pages
				$qq = "delete from `PDFDetails` where IDPDF='".$this->idPDF."' AND Page='".$page."'";
				$rr = mysql_load_balanced_query($qq);
				// je recree une page vide
				$qq = "  insert into PDFDetails (`ID`, `IDPDF`, `Page`, `Search`, `Indexation`,`MAJ`) ";
				$qq .= " values (NULL,'".$this->idPDF."','".$page."','OCR','',NOW()) ";
				$rr = mysql_load_balanced_query($qq);
			}
			if($copie!=FALSE && $copie!=TRUE && $copie>0){
				$qq = "UPDATE PDFDetails SET Indexation='OCR-W', OCRStatut=1 WHERE IDPDF=".$this->idPDF." and Page=".$page;
				$res = mysql_load_balanced_query($qq);
				if($res){
					$nb_affected = mysql_affected_rows();
					$this->logges("\t\t$qq => $nb_affected\n",2);
					$this->echoes("\t\t$qq => $nb_affected\n",2);
				}
				else{
					$this->logges("\t\t$qq => ".mysql_error()."\n",2);
					$this->echoes("\t\t$qq => ".mysql_error()."\n",2);
				}
			}
		}
		else{
			if($copie!=FALSE && $copie!=TRUE && $copie>0){
				$qq = "UPDATE PDFDetails SET OCRStatut=1 WHERE IDPDF=".$this->idPDF." and Page=".$page;
				$res = mysql_load_balanced_query($qq);
				if($res){
					$nb_affected = mysql_affected_rows();
					$this->logges("\t\t$qq => $nb_affected\n",2);
					$this->echoes("\t\t$qq => $nb_affected\n",2);
				}
				else{
					$this->logges("\t\t$qq => ".mysql_error()."\n",2);
					$this->echoes("\t\t$qq => ".mysql_error()."\n",2);
				}
			}
		}
		return $copie;
	}
	/**
	 * Nettoie le texte récuppérer par l'OCR (txt et html)
	 * @param string $fichier le fichier contenant le résultat de l'ocr
	 * @param string $format le format du fichier : txt ou htm
	 * @todo définir à quoi sert $ocr
	 */
	function nettoie_texte_ocr($fichier,$format,$ocr){
		$this->echoes("nettoie_texte_ocr($fichier,$format,$ocr)\n",2);
		$txt = file_get_contents($fichier);
		$return = array();
		if($format=="txt"){
			$txt = trim($txt);
			$txt = $this->removeHiddenText($txt);
			$return["txt"] = $txt;
			$return["txt_bd"] = $txt;
		}
		elseif($format=="htm"){
			$regexp = '/<body>\s*(.*)\s*<\/\s*body>/is';
			if(preg_match($regexp,$txt,$match)){
				$html = $match[1];
			}
			else{
				$html="";
			}
			$txt = preg_replace("|<a[^>]*>(.*)</\s*a>|sU","$1",$html);
			$txt = $this->removeHiddenText($txt);
			$txt = str_replace("\r","",$txt);
			$txt = str_replace("\n"," ",$txt);
			$txt_bd = preg_replace("|<[^>]+>|sU",'',$txt);
			$return["txt"] = $txt;
			$return["txt_bd"] = $txt_bd;
		}
		return $return;
	}

	/**
	 * Reconnaissance de la langue du PDF (fait une requète d'update)
	 * @param mixed $pdfOK la valeur du champs PDFOk
	 */
	function verification_langue($pdfOk){
		list($reco_lg_statut,$reco_lg_log) = LibCataloguePDF::detectPDFLanguage($this->idPDF, $this->idSoc, $this->langue, $this->nbPages);
		$qq = "update PDF set PDFOk='".$pdfOk."', RecoLgStatut=\"".$reco_lg_statut."\", RecoLgLog=\"".$reco_lg_log."\" where ID='".$this->idPDF."' limit 1";
		$rr = mysql_load_balanced_query($qq);
	}
	/**
	 * @theme = enregistrement du texte et de la methode d'extraction du texte
	 * dans la BD pour une page donnée
	 * @param = numero de la page
	 * @param = le text extrait
	 * @param = la methode d'extraction
	 */
	function enregistrement_bd($page,$txt,$methode){
		$this->logges("\tenregistrement_bd($page,\$txt,$methode)\n",2);
		$this->echoes("\tenregistrement_bd($page,\$txt,$methode)\n",2);
		if(!$this->TEST){
			if($methode!="OCR"){
				// Je vais mettre un nouveau document alors je vire les anciennes pages
				$qq = "delete from `PDFDetails` where IDPDF='".$this->idPDF."' AND Page='".$page."'";
				$rr = mysql_load_balanced_query($qq);
				// je recree une page vide
				$qq = "  insert into PDFDetails (`ID`, `IDPDF`, `Page`, `Search`, `Indexation`,`MAJ`) ";
				$qq .= " values (NULL,'".$this->idPDF."','".$page."','','',NOW()) ";
				$rr = mysql_load_balanced_query($qq);
			}
		}
		if($txt!=""){
			/** Nettoyage du text */
			$txt = preg_replace( "/<\s*\/?\s*\w.*?>/is", "", $txt );

			$txt = str_replace("\r","",$txt);
			$txt = str_replace("\n"," ",$txt);
			$tmp = explode(" ",$txt);
			$txt = array();
			for($j=0;$j<count($tmp);$j++){
				$tmp[$j] = trim($tmp[$j]);
				if($tmp[$j]){
					$txt[$tmp[$j]] = 1;
				}
			}
			$tab = array_keys($txt);
			$txt = join(" ",$tab);
		}
		if(!$this->TEST){
			$qq = "update PDFDetails set Search='".addslashes($txt)."', Indexation='".$methode."', PageCount ='" . mb_strlen(addslashes($txt), PROJECT_CHARSET) . "' where `IDPDF`='".$this->idPDF."' and `Page`='".$page."' ";
			$rr = mysql_load_balanced_query($qq);
			$this->echoes("\t$qq\n",2);
			$this->logges("\t$qq\n",2);
			if(!$rr){
				$this->echoes("$qq => ".mysql_error()."<br>\n",2);
			}
			$idpage = $this->idPDF."_".$page;
			$objPagePDF = new ElementPagePDF($idpage,$this->langue);
			$objPagePDF->MakeCache();
		}
		return $txt;
	}
	/**
	 * @theme : verifie que le txt passé en parametre ne contient pas un mot
	 * trop long (la tailee est variable selon la langue)
	 * @param : txt a verifier
	 * @return : le nombre de mots trop long
	 */
	function annulation_texte($txt){
		global $limite_mot;
		$taille_limite_mot = 0;
		$lg_reco_rep = reco_lg($txt, true);
		$lg_log = $lg_reco_rep["Log"];
		// je cherche la langue la mieux
		arsort($lg_log);
		reset($lg_log);
		$langues = array_keys($lg_log);
		// je recupere la langue la plus representee
		list($lmax, $nbmax) = each($lg_log);
		$ratiomax = round($nbmax*100/array_sum($lg_log),8);
		// je cherche les autres langues qui sont presque autant representee que la max
		$langues_proches = array();
		$reste = 100;
		for($i=0;$i<count($langues);$i++){
			$ratiotest = round($lg_log[$langues[$i]]*100 / array_sum($lg_log),8);
			if( $ratiomax >= (20*1.08) )
				$ratiomin = ($reste / (5-count($langues_proches))) * 1.08;
			else
				$ratiomin = ($reste / (5-count($langues_proches))) * 0.99;

			if( $ratiotest >= $ratiomin ) {
				$langues_proches[$langues[$i]] = $ratiotest;
				$reste -= $ratiotest;
			}
			else{
				break;
			}
		}
		$langues = array_keys($langues_proches);
		foreach($langues as $lg){
			$taille_limite_mot = max($taille_limite_mot, $limite_mot[$lg]);
		}
		$txt = preg_replace("|<[^>]+>|sU",'',$txt);
		$tmp = explode(" ",$txt);
		$txt_tab = array();
		for($j=0;$j<count($tmp);$j++){
			$tmp[$j] = trim($tmp[$j]);
			if($tmp[$j]){
				$txt_tab[$tmp[$j]] = mb_strlen($tmp[$j], PROJECT_CHARSET);
			}
		}
		arsort($txt_tab);
		$nb_mots_trop_long = 0;
		foreach($txt_tab as $mot=>$nb_lettre){
			if($nb_lettre > $taille_limite_mot){
				$nb_mots_trop_long++;
			}
			else{
				break;
			}
		}
		return $nb_mots_trop_long;
	}

	/**
	 * @theme = fabrique grande image, petite image, extrait le texte et
	 * l'enregistre dans la BD pour une page donnée
	 * @param = numero page
	 * @param = objet transfoPDF (pour extraction xml)
	 * @param = est-ce qu'on utilise le fichier converti ?
	 * @return = 1 si tout s'est bien passé, o sinon
	 */
	function traitement_page($page,&$transfoPDF,$convert=FALSE,$decoupage=TRUE){
		$this->logges("\ttraitement_page($page,\$transfoPDF,".($convert?"TRUE":"FALSE").",".($decoupage?"TRUE":"FALSE").")\n",2);
		$this->echoes("traitement_page($page,\$transfoPDF,".($convert?"TRUE":"FALSE").",".($decoupage?"TRUE":"FALSE").")\n",2);
		if($decoupage){
			$decoupe = $this->decoupe_page($page,$convert);
			$this->logges("<br>$decoupe = \$this->decoupe_page($page,$convert)<br>\n",2);
			$this->echoes("<br>$decoupe = \$this->decoupe_page($page,$convert)<br>\n",2);
			if($decoupe===0){
				return 0;
			}
		}
		$creation_image = $this->creer_image($page);
		$this->logges("\t$creation_image = \$this->creer_image($page)<br><br>\n",2);
		$this->echoes("\t$creation_image = \$this->creer_image($page)<br><br>\n",2);
		if($creation_image===0){
			$this->logges("\t>\$creation_image = $creation_image\n",2);
			$this->logges("<<FIN traitement_page($page,\$transfoPDF,".($convert?"TRUE":"FALSE").",".($decoupage?"TRUE":"FALSE").")\n\n",2);
			$this->echoes("\t>\$creation_image = $creation_image\n",2);
			$this->echoes("<<FIN traitement_page($page,\$transfoPDF,".($convert?"TRUE":"FALSE").",".($decoupage?"TRUE":"FALSE").")\n\n",2);
			return 0;
		}
		$creation_miniature = $this->creer_miniature($page);
		if($creation_miniature===0){
			$this->logges("\t>\$creation_miniature = $creation_miniature\n",2);
			$this->logges("<<FIN traitement_page($page,\$transfoPDF,".($convert?"TRUE":"FALSE").",".($decoupage?"TRUE":"FALSE").")\n\n",2);
			$this->echoes("\t>\$creation_miniature = $creation_miniature\n",2);
			$this->echoes("<<FIN traitement_page($page,\$transfoPDF,".($convert?"TRUE":"FALSE").",".($decoupage?"TRUE":"FALSE").")\n\n",2);
			return 0;
		}
		$tab = $this->extrait_texte($page,$transfoPDF,$convert);
		$this->logges("\t>\$this->extrait_texte($page,\$transfoPDF,".($convert?"TRUE":"FALSE").") = ".print_r($tab,true)."\n",2);
		$this->echoes("\t>\$this->extrait_texte($page,\$transfoPDF,".($convert?"TRUE":"FALSE").") = ".print_r($tab,true)."\n",2);
		if(!$this->TEST){
			$this->echoes("appel enregistrement_bd depuis la fonction traitement_page\n",2);
			if($tab["methode"] == 'OCR'){
				$this->enregistrement_bd($page,'',$tab["methode"]);
			}
			else{
				$this->enregistrement_bd($page,$tab["txt"],$tab["methode"]);
			}
		}
		$this->logges("\t<<FIN traitement_page($page,\$transfoPDF,".($convert?"TRUE":"FALSE").",".($decoupage?"TRUE":"FALSE").")\n\n",2);
		$this->echoes("\t<<FIN traitement_page($page,\$transfoPDF,".($convert?"TRUE":"FALSE").",".($decoupage?"TRUE":"FALSE").")\n\n",2);
		if($tab["methode"]=="OCR"){
			return 2;
		}
		return 1;
	}
	/**
	 * @theme = converti le fichier pdf (pdf->ps->pdf)
	 * @return = le chemin absolu du fichier converti si la conversion s'est
	 * bien passée, "" sinon
	 */
	function convert_pdf(){
		$this->logges("\tconvert_pdf()\n",2);
		$pdf_source = $this->pdf_vodir."/".$this->idPDF.".pdf";
		$pdf_converted = $this->pdf_vodir."/".$this->idPDF."_tmp.pdf";
		$w=0;
		$h=0;
		$out_info="";$err_info="";
		//Save into PHPExec, then run command.  Send mail for errors.
		if(PHPExec::isValidAbsolutePath($this->pdf_vodir)){
			PHPExec::timeout("pdfinfo '".$pdf_source."'",$out_info,$err_info,600);
		}
		else{
			PHPExec::notifyValidationError();
		}
		if(!$err_info){
			for($i=0;$i<count($out_info);$i++){
				if(preg_match("/([^:]+):(.*)/",$out_info[$i],$regs)){
					if(trim($regs[1]) == "Page size"){
						$size = trim($regs[2]);
						if(preg_match("/([0-9]+)\s*x\s*([0-9]+)\s*pts/",$size,$matches)){
							$w = $matches[1];
							$h = $matches[2];
						}
					}
				}
			}
		}
		if($w>0 && $h>0){
			$cmd_to_ps = "pdftops -paperw ".$w." -paperh ".$h." '".$pdf_source."' - | ps2pdf - '".$pdf_converted."' ";
		}
		else{
			$cmd_to_ps = "pdftops -paper match '".$pdf_source."' - | ps2pdf - '".$pdf_converted."' ";
		}
		$this->logges("\t\t>$cmd_to_ps\n",2);
		$this->echoes(" \$cmd_to_ps = $cmd_to_ps\n",2);
		$out1="";$err1="";
		//Save into PHPExec, then run command.  Send mail for errors.
		if(PHPExec::isValidAbsolutePath($this->pdf_vodir)){
			PHPExec::timeout($cmd_to_ps,$out1,$err1,600);
		}
		else{
			PHPExec::notifyValidationError();
		}
		if( !$err1 && file_exists($pdf_converted)) {
			chmod($pdf_converted, 0666);
			$this->logges("\t\t>creation de $pdf_converted réussie\n",2);
			$this->logges("\t<<FIN convert_pdf\n\n",2);
			return $pdf_converted;
		}
		else{
			$this->logges("\t>creation de $pdf_converted échouée\n",2);
			$this->logges("\t<<FIN convert_pdf\n\n",2);
			return "";
		}
	}
}
?>
