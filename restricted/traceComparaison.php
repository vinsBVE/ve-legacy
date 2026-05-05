<?php

/**
 * 
 * Enter description here ...
 * @param unknown_type $idSoc
 * @param unknown_type $msg
 */
function _traceComparaisonMessage($siteId, $idSoc, $msg)
{
    $_debug = true;
    
    if ($_debug) {
        $tmpLogFile = sprintf("/home/dirind/www/logs/%s/www/FicheSocieteComparaison/FicheSocieteComparaison_%s_%s.log",
                              $siteId, date('Ymd'), $idSoc);
        if (FALSE === is_dir(dirname($tmpLogFile))) {
            mkdir(dirname($tmpLogFile), 0755, TRUE);
        }

        file_put_contents($tmpLogFile, "\n" . date("Y/m/d H:i:s") . " : " . $msg, FILE_APPEND);
    }
}

