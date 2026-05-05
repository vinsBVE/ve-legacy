<?php
/*
 * Created on 29 juil. 09
 *
 * Delete doublons and orpheans rows from PDFDetails table
 */
 ini_set( 'max_execution_time', 0);
 
 // Orpheans : rows with IDPDF=0
 $query= "DELETE FROM PDFDetails WHERE IDPDF=0";
 $res= mysql_load_balanced_query( $query );
 
 
 $query= "SELECT ID,IDPDF,Page FROM PDFDetails ORDER BY ID DESC";
 $res= mysql_load_balanced_query( $query );
 $found= array();
 $toDelete= array();
 $start= microtime();
 $i=1;
 while( $current= mysql_fetch_assoc($res) ) {
 	if( isset( $found[$current['IDPDF'].'_'.$current['Page']]))
        $toDelete[]= $current['ID'];
    else
        $found[$current['IDPDF'].'_'.$current['Page']]= true;
    if( $i  % 100000 == 0 ) {echo "$i<br>";flush();}
    $i++;
 }
$stop= microtime();
list($uSecondeA, $SecondeA) = explode(' ',$start);
list($uSecondeB, $SecondeB) = explode(' ',$stop);
$total = ($SecondeA - $SecondeB) + ($uSecondeA - $uSecondeB);
echo "<br>SCAN FINISHED in : ".number_format(abs($total),16);
 
echo "<br>Nombre doublons : ".count( $toDelete );
 
// Delete from DB
if( count( $toDelete) > 0 ) {
    $stringDelete= implode( ', ', $toDelete );
    $query= "DELETE FROM PDFDetails WHERE ID IN ($stringDelete)";
    echo "<br>Query DELETE : $query ";
    $res= mysql_load_balanced_query( $query );
}

// Adds a UNIQUE index on PDFDetails table on IDPDF / Page :
$res= mysql_load_balanced_query('ALTER TABLE `PDFDetails` ADD UNIQUE `PageIDPDF` ( `IDPDF` , `Page` )');
if( !$res ) die( "<br>Suppression doublons OK mais impossible d'ajouter l'index UNIQUE..."); 

?>
