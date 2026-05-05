<?php
/*
 * Created on 03/07/09

 * Cont file for PoPSSH Class
 */


 /**
  * Definition des constantes de connexion SSH au serveur windows (pour PDFExtractor, PDF Decryptor ...)
  */
if( !is_object( $__GLOB__ ) ) { die( "Global object undefined" ); }

switch( $__GLOB__->SITE_ID() ) {
    case 'di':
        $PDF_server= '10.80.32.13';
        $OCR_server= '10.80.32.10';
        break;

    case 'ae':
        $PDF_server= '10.80.32.12';
        $OCR_server= '10.80.32.10';
        break;

    case 'ne':
	$PDF_server= '10.80.32.11';
        $OCR_server= '10.80.32.10';
        break;

    case 'me':
        $PDF_server= '10.80.32.11';
        $OCR_server= '10.80.32.10';
        break;

    default:
        die( "Unknown site ID : ".$__GLOB__->SITE_ID() );
}
define( 'WINPDF_HOST', $PDF_server);
define( 'WINPDF_LOGIN', 'popfactory');
define( 'WINPDF_PASS', 'cmoaldev!');
define( 'WINPDF_PORT', '22');

define( 'WINPDF_HOME', '/home/popfactory');
define( 'WINPDF_WINHOME', '/"Program Files"/ICW/home/popfactory');
define( 'WINPDF_C_PATH', '/cygdrive/c');
define( 'WINPDF_C_WINPATH', 'C:');
define( 'WINPDF_PASSWD_REMOVER_PATH', '/"Program Files"/"PDF Password Remover v3.0"/pdfdecrypt.exe' );
define( 'WINPDF_PDFEXTRACTOR_PATH', '/"Program Files"/PDFExtractor/PDFExtractor.exe');

 /**
  * Definition des constantes de connexion SSH au serveur d'OCR
  */
define( 'WINOCR_HOST', $OCR_server);
define( 'WINOCR_LOGIN', 'popfactory');
define( 'WINOCR_PASS', 'cmoaldev!');
define( 'WINOCR_PORT', '22');
define( 'WINOCR_HOME', '/home/popfactory');
define( 'WINOCR_C_PATH', '/cygdrive/c');
define( 'WINOCR_BASE_PATH', '/cygdrive/c/www/winOCR');

?>
