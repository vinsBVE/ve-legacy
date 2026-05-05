<?php

/**
 * WinOCR directories
 */
define( 'WINOCR_TMP_DIRNAME', 'WinOCR_tmp' );
define( 'WINOCR_ERROR_DIRNAME', 'WinOCR_error' );
define( 'WINOCR_RETRY_DIRNAME', 'WinOCR_retry' );
define( 'WINOCR_SUCCESS_DIRNAME', 'WinOCR_success' );

/**
 * Defines the limit of PDF files to send to OCR server in OCRProcess::sendWaitingPDFToOCR
 */
define('OCRPROCESS_SEND_PDF_LIMIT', 20);

/**
 * Defines the max number of files in the TMP directorie of FineReader
 * When limit reached, OCRBot doesn't send new giles anymore
 */
$max_capacity= 0;
switch( $__GLOB__->SITE_ID() ) {
    case 'di':
        $max_capacity= 100;
        break;
    case 'ae':
    case 'ne':
    case 'me':
        $max_capacity= 50;
}
define('OCRPROCESS_TMPDIR_MAX_CAPACITY', $max_capacity);

?>
