<?php

include_once("/home/dirind/www/".Application::getSiteName()."/restricted/lib/PHPExec.class.php");

include_once("/home/dirind/www/".Application::getSiteName()."/restricted/lib/LibCataloguePDF.class.php");
require_once VE_COMMONS_CONFIG_PATH . 'enums/PDFStatusEnum.class.php';

function PDFSave($sortie_fichier=false){
    //la plupart des variables globales suivantes proviennent du formulaire pdf_form de PDFListModif
    global $s, $idregroup, $pdf_id, $pdf_title, $pdf_page_sommaire, $pdf_page_un, $pdf_page_couv, $PDFStatus, $pdf_idregroup, $pdf_langue,$SITE_ID,$SITE_NAME,$profil;


    $langues = array("En","De","Fr","Es","It");
    if($sortie_fichier){
    	$fp3 = fopen("/home/dirind/www/".$SITE_NAME."/".$SITE_ID.".PDFSave.txt","a+");
    }
    if($sortie_fichier){
    	fwrite($fp3,"\n\n\n-- ".date("Ymd - H:i:s")."---------------------------------\n");
    }
    $debut = time();
    if( !$idregroup ) {
        // c'est un groupe de pdf que j'ai jamais vu.
        // Je vais chercher le prochain idregroupement pour cette societe avec max(IDRegroup)+1
        // ou 1 si max+1 est null, cad que la societe n'a aucun pdf
        $q = "SELECT
        			IF ( isnull( max( IDRegroup ) + 1 ) , 1, max( IDRegroup ) + 1 )
        	  FROM
        	  		PDF
        	  WHERE
        	  		IDSociete = '".$s."' ";
        $r = mysql_load_balanced_query($q);
        if($r){
            list($idregroup) = mysql_fetch_row($r);
        }
    }
    $corps = "apres gestion groupe: ".time();
    if( !$idregroup ){
        if($sortie_fichier) fwrite($fp3,"Pas d'ID Regroupeme\n");
        die("Pas d'ID Regroupement-->");
    }
	$action = array();
    for($i=0;$i<count($langues);$i++){
        $langue = $langues[$i];
        if( $pdf_id[$langue] ) {
            $action[$langue] = "update";
            //Si le pdf existe est qu'on change son statut a "Supprimé"
            if($PDFStatus[$langue]=="Deleted"){
                logAction($s, $profil, 'PDF', $pdf_id[$langue], 'SUPPRESSION',  'Suppression du PDF '.$pdf_id[$langue].' pour la langue '.$langue, $langue);
            }
        }
        elseif( $pdf_title[$langue] ){
            $action[$langue] = "insert";
        }
        else{
            // le pdf n'a pas deja un id et la, personne n'a rempli le titre, donc
            // on ne cree pas l'enregistrement pour rien
            $action[$langue] = "";
        }

        if($sortie_fichier){
        	fwrite($fp3,"\$langue = $langue\n");
        }
        if($sortie_fichier){
        	fwrite($fp3,"\$action = $action\n");
        }
        if( $action[$langue] ) {
            $titre = str_replace("'","\'",stripslashes($pdf_title[$langue]));

            $q = $action[$langue] . " PDF set ";
            $q .= " IDSociete = '".$s."' , ";
            $q .= " Title = '".$titre."' , ";
            $q .= " Langue = '".($pdf_langue[$langue]?$pdf_langue[$langue]:$langue)."' , ";
            $q .= " PageUn = '".($pdf_page_un[$langue]?$pdf_page_un[$langue]:"1")."' , ";
            $q .= " PageCouv = '".($pdf_page_couv[$langue]?$pdf_page_couv[$langue]:"1")."' , ";
            if($action[$langue]=="insert" || ($PDFStatus[$langue] != "AwaitingProcess") ) { // si 'en cours de traitement', on ne touche pas au statut PDFStatus !
                if( isset($PDFStatus[$langue]) ){
                    $q .= " PDFStatus = '".$PDFStatus[$langue]."' , ";
                }
                else{
                    $q .= " PDFStatus = 'Error' , ";
                }
            }
            $q .= " IDRegroup= '".($pdf_idregroup[$langue]?$pdf_idregroup[$langue]:$idregroup)."' ";

            if( $action[$langue]=="insert" ) {
                $q .= " , RecoLgStatut = '' ";
                $q .= " , RecoLgLog = '' ";
                $q .= " , DateCreation = NOW() ";
                $q .= " , Colorspace = '' ";

                // je prends l'ordre de l'idregroup
                $qq = "select Ordre from PDF where IDSociete='".$s."' and IDRegroup='".($pdf_idregroup[$langue]?$pdf_idregroup[$langue]:$idregroup)."' limit 1";
                $rr = mysql_load_balanced_query($qq);
                if($rr && mysql_num_rows($rr) ){
                    list($ordre) = mysql_fetch_row($rr);
                    $q .= " , Ordre= '".$ordre."' ";
                }
                else{
                    // si pas d'ordre, je prends l'ordre max + 1 de la societe
                    // ou 1 si max+1 est null, cad que la societe n'a aucun pdf
                    $qq = "SELECT
                    			IF ( isnull( max( Ordre ) + 1 ) , 1, max( Ordre ) + 1 )
                    	   FROM
                    	   		PDF
                    	   WHERE
                    	   		IDSociete = '".$s."' ";
                    $rr = mysql_load_balanced_query($qq);
                    if($rr){
                        list($ordre) = mysql_fetch_row($rr);
                        $q .= " , Ordre= '".$ordre."' ";
                    }
                }
            }

            if($action[$langue]=="update"){
            	$q .= " where ID='".$pdf_id[$langue]."' limit 1 ";
            }
            $r = mysql_load_balanced_query($q);
            if($sortie_fichier){
            	fwrite($fp3,"\$q = $q => ".mysql_affected_rows()." lignes affectées\n");
            }

            if( $action[$langue]=="insert" ){
                $pdf_id[$langue] = mysql_insert_id();
                if($sortie_fichier) fwrite($fp3,"\$pdf_id[$langue]= ".$pdf_id[$langue]."\n");
                if($sortie_fichier) fwrite($fp3,"\$pdf_id[$langue]= ".$pdf_id[$langue]."\n");
            }
            if( (!$r) || (mysql_affected_rows()<1) ){
                if($sortie_fichier) fwrite($fp3, mysql_error() . " / Errno:".mysql_errno()."\n");
            }

            if($action[$langue]=="update") {
                // je réévalue les champs RecoLgStatut et RecoLgLog car la langue a pu changer
                $q2 = "SELECT
                			ID,
                			IDSociete,
                			Langue,
                			Pages
                	   FROM
                	   		PDF
                	   WHERE
                	   		ID='".$pdf_id[$langue]."' AND PDFStatus != 'AwaitingProcess' ";
                if($sortie_fichier){
                	fwrite($fp3,"\$q2 = $q2\n");
                }
                $r2 = mysql_load_balanced_query($q2);
                if($r2){
                    $nbres = mysql_num_rows($r2);
                    if($sortie_fichier){
                    	fwrite($fp3,"\$nbres = $nbres\n");
                    }
                    if($nbres > 0){
                        if( $d2 = mysql_fetch_assoc($r2) ) {
                            list($reco_lg_statut,$reco_lg_log) = LibCataloguePDF::detectPDFLanguage($d2["ID"], $d2["IDSociete"], $d2["Langue"], $d2["Pages"]);
                            if($sortie_fichier) fwrite($fp3,"list($reco_lg_statut,\$reco_lg_log) = LibCataloguePDF::detectPDFLanguage(".$d2["ID"].", ".$d2["IDSociete"].", ".$d2["Langue"].", ".$d2["Pages"].")\n");
                            $qq = "update PDF set MAJ=MAJ, RecoLgStatut=\"".$reco_lg_statut."\", RecoLgLog=\"".$reco_lg_log."\" where ID='".$d2["ID"]."' limit 1";
                            if($sortie_fichier) fwrite($fp3,"\$qq = $qq\n");
                            $rr = mysql_load_balanced_query($qq);
                        }
                    }
                }
            }
            else{
				mysql_load_balanced_query("UPDATE " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs SET DateDerModifPDF=NOW() WHERE RefFiche='".$s."' ");
            }
			$milieu = time();
        }
    }

    if($sortie_fichier){
    	fclose($fp3);
    }
    $retour = array($idregroup, $pdf_id, $PDFStatus, $action);
    return $retour;
}

function PDFDeleteRegroup( $idRegroup, $idSoc, $w ) {
    global $__GLOB__;
    $idRegroup= (int)$idRegroup;
    $idSoc= (int)$idSoc;
    $q = "  SELECT
                PDF.ID
            FROM
                PDF
            WHERE
                IDRegroup  = '".$idRegroup."'
                AND
                IDSociete='".$idSoc."' ";
    $r = mysql_load_balanced_query($q);
    while (list($idpdf) = mysql_fetch_array($r)) {
        PDFDelete( $idpdf, $idSoc, $w );
    }
}

function PDFDelete( $idpdf, $idSoc, $w , $profil = null) {
    global $__GLOB__;
    $idpdf= (int)$idpdf;
    include_once "/home/dirind/www/".$__GLOB__->SITE_NAME()."/private/GestionLog.class.php";

    $log = new GestionLog();
    $log->init('PDF/PDFDelete.log', 'Monthly', 'a');
    $msgLog = "
______________________________________________________________________
SUPPRESSION DEFINITIVE D'UN PDF : $idpdf
------------------------------------------------------------------------------\n
DATE ET HEURE : le ".date("d/m/Y")." a ".date("H:i:s")."\n
GET: ".var_export($_GET,true)."\n
POST: ".var_export($_POST,true)."\n\n
HTTP_REFERER: ".var_export($_SERVER['HTTP_REFERER'],true)."\n
SERVER_ADDR: ".var_export($_SERVER['SERVER_ADDR'],true)."\n
REMOTE_ADDR: ".var_export(Application::getVisitorIp(),true)."\n
HTTP_COOKIE: ".var_export($_SERVER['HTTP_COOKIE'],true)."\n\n";

    // Récupere les infos du PDF
    $query= "SELECT
    				IDSociete, Langue, PageCouv
    		 FROM
    		 		PDF
    		 WHERE
    		 		ID=".$idpdf;
    $res= mysql_load_balanced_query($query);
    $pdfData= mysql_fetch_array( $res );
    if( !is_array( $pdfData ) || count( $pdfData ) == 0 ){
    	return false;
    }

    $msgLog.= "DONNEES DU PDF : ".var_export( $pdfData, true )."\n\n";

    if($profil){
    	$profilLog = $profil;
    }
    else{
    	$profilLog = isVeUser($w, true);
    }

    logAction($pdfData['IDSociete'], $profilLog, 'PDF', $idpdf, 'SUPPRESSION',  'Suppression du PDF '.$idpdf.' pour la langue '.$pdfData['Langue'], $pdfData['Langue']);

    ////////////// Suppression des PDFDetails //////////////////
    $query= "DELETE FROM PDFDetails
    		 WHERE IDPDF=".$idpdf;
    $res = mysql_load_balanced_query($query);

    // Suppression du cache de l ElementCatalog
    include_once "/home/dirind/www/".$__GLOB__->SITE_NAME()."/scripts/AbstractClass.class.php";
    $sousRep = LibPath::getSousRepWithId($idpdf);
    $phpExecPath = "/home/dirind/www/".$__GLOB__->SITE_NAME()."/cache_".$__GLOB__->SITE_ID()."/ElementCatalog/*/".$sousRep."/";
    $phpExecCommand = "rm -f /home/dirind/www/".$__GLOB__->SITE_NAME()."/cache_".$__GLOB__->SITE_ID()."/ElementCatalog/*/".$sousRep."/".$idpdf.".inc.php";
	//Save into PHPExec, then run command.  Send mail for errors.
	if(PHPExec::isValidAbsolutePath($phpExecPath) && PHPExec::isValidID($idpdf)){
		PHPExec::run($phpExecCommand);
	}
	else{
		PHPExec::notifyValidationError();
	}

    ///////////// Suppression des images + VO, on garde la vignette pour les stats /////////////
    // VO + re enregistré
    if( file_exists( "/home/dirind/www/".$__GLOB__->SITE_NAME()."/pdf/vo_".$__GLOB__->SITE_ID()."/".$pdfData['IDSociete']."/".$idpdf.".pdf" ) ){
    	unlink( "/home/dirind/www/".$__GLOB__->SITE_NAME()."/pdf/vo_".$__GLOB__->SITE_ID()."/".$pdfData['IDSociete']."/".$idpdf.".pdf" );
    }
    if( file_exists( "/home/dirind/www/".$__GLOB__->SITE_NAME()."/pdf/vo_".$__GLOB__->SITE_ID()."/".$pdfData['IDSociete']."/".$idpdf."_VO.pdf" ) ){
    	unlink( "/home/dirind/www/".$__GLOB__->SITE_NAME()."/pdf/vo_".$__GLOB__->SITE_ID()."/".$pdfData['IDSociete']."/".$idpdf."_VO.pdf" );
    }
    if( file_exists( "/home/dirind/www/".$__GLOB__->SITE_NAME()."/pdf/vo_".$__GLOB__->SITE_ID()."/".$pdfData['IDSociete']."/".$idpdf.".log" ) ){
    	unlink( "/home/dirind/www/".$__GLOB__->SITE_NAME()."/pdf/vo_".$__GLOB__->SITE_ID()."/".$pdfData['IDSociete']."/".$idpdf.".log" );
    }
    // On renomme la vignette pour ne pas l'effacer avec la commande qui suit
    if( empty( $pdfData['PageCouv'] ) ){
    	$pdfData['PageCouv']= 1;
    }
    $query = "INSERT INTO DeletionSource(Type, Site, RefId, DateLastMod)
			VALUES
			('Catalog', '".Application::getSiteId()."', '".$idpdf."', NOW())";
	mysql_load_balanced_query($query);
    // On passe les PDF au status supprimé definitivement
    $q = "UPDATE
    			PDF
    	  SET
    	  		PDFStatus='Deleted',
    	  		IDRegroup=0
    	  WHERE
    	  		ID= '".$idpdf."'
    	  		AND IDSociete='".$pdfData['IDSociete']."' ";
    $r = mysql_load_balanced_query($q) or die("cannot execute query");
    $log->write( $msgLog );


	// log cron task details
	include_once '/home/dirind/www/'.$__GLOB__->SITE_NAME().'/lib/cron/CronLogger.class.php';
	$cronLogger = new CronLogger();
	$cronLogger->log(
		array(
			'Language' => $pdfData['Langue'],
			'CatalogueID' => $idpdf,
			'Priority' => 4,
			'DoCacheSociete' => 0,
			'LimitCachePage_FirstFive' => 0
		)
	);





}
?>
