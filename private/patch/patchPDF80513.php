<?php
/**
 * Patch d'insertion des fichiers textes générés à la main pour le PDF 80513
 */
 
 ini_set('MAX_EXECUTION_TIME', 0);
 
 $txtFileBasePath= '/home/dirind/www/www/pdf/repository_di/32592/80513_';
 
 $query= "DELETE FROM PDFDetails WHERE IDPDF=80513";
 $res= mysql_load_balanced_query( $query );
 if( !$res ) { echo "Clean ERROR"; return false; }
 echo "Clean OK";
 
 // Le PDF a 1483 pages, pas la peine d'aller le chercher en BD
 for( $page=1; $page <= 1483; $page++ ){
 	$pageContent= file_get_contents( $txtFileBasePath.$page.'.txt' );
    $query= "
INSERT INTO PDFDetails
VALUES(
    NULL,
    80513,
    $page,
    '".addslashes( $pageContent )."',
    'pdf2xml',
    NOW(),
    0
);
";

    $res= mysql_load_balanced_query( $query );
    echo "<br>Page $page OK";
 }
 
 // Passe le PDFOk a 1...
 $query= "UPDATE PDF SET PDFOk=1 WHERE ID=80513";
 $res= mysql_load_balanced_query( $query );
 echo "<br>Job is done...";
 
?>
