<?php
/*
 * Created on 9 sept. 09
 *
 * To change the template for this generated file go to
 * Window - Preferences - PHPeclipse - PHP - Code Templates
 */

 define('TMPRECUP_DIR', '/home/dirind/www/logs/'.$__GLOB__->SITE_ID().'/www/Permanent/PDF_reco');

 ini_set( 'max_execution_time', 0);


 $query= "select ID,IDSociete,Name,ErrorDetail FROM PDF where ErrorDetail like 'UPLOAD : VO upload transfert error%'";
 $res= mysql_load_balanced_query( $query );
 if( !$res ) die( 'query error :'.$query );
$nbTreated= 0;
 while( $curPDF = mysql_fetch_assoc($res) ) {
 	if( file_exists( TMPRECUP_DIR.'/'.$curPDF['Name'])) {
        if( preg_match( '/^UPLOAD : VO upload transfert error \(Unable to find local file \((.*)\)\)$/', $curPDF['ErrorDetail'], $match) ) {
            echo "<hr>ID : ".$curPDF['ID']." : ";
        	$VODir= '/home/dirind/www/'.$__GLOB__->SITE_NAME().'/pdf/vo_'.$__GLOB__->SITE_ID().'/'.$curPDF['IDSociete'];
            $PagesDir= '/home/dirind/www/'.$__GLOB__->SITE_NAME().'/pdf/repository_'.$__GLOB__->SITE_ID().'/'.$curPDF['IDSociete'];
            $destFile= basename($match[1]);

            if( !file_exists( $VODir ) ) { mkdir( $VODir, 0777 ); echo "<br>- $VODir created...."; }
            if( !file_exists( $PagesDir ) ) { mkdir( $PagesDir, 0777 ); echo "<br>- $PagesDir created...."; }
            if( !copy( TMPRECUP_DIR.'/'.$curPDF['Name'], $VODir.'/'.$destFile ) ) {
                echo "<br>COPY ERROR : ".TMPRECUP_DIR.'/'.$curPDF['Name'].' >> '.$VODir.'/'.$destFile;
                continue;
            }
            else
                echo "<br>- COPY OK : ".TMPRECUP_DIR.'/'.$curPDF['Name'].' >> '.$VODir.'/'.$destFile;


            $queryUpdate= "UPDATE PDF SET PDFStatus='AwaitingProcess', ErrorDetail='' WHERE ID=".$curPDF['ID'];
            $resUpdate= mysql_load_balanced_query( $queryUpdate );
            if( !$resUpdate ) { echo "<br>QUERY ERROR : $queryUpdate"; continue; }
            else echo "<br>- Recup OK : ".$curPDF['ID'].'<br><br>';
            $nbTreated++;
        }
        else echo "<br>Le message d erreur ne match pas la regexp";

 	}
    else echo "<br>FICHIER NON MATCH : " . var_export( $curPDF, true) . "<br>";
 }


?>
