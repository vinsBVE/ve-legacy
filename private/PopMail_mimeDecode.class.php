<?php
include_once('Mail/mimeDecode.php');

/**
 * Classe héritant de Mail_mimeDecode destinée à surcharger des méthodes ayants
 * des problèmes pour detecter les différentes parties du mail
 * (bug connu qui sera corrigé dans une futur version de Mail_mimeDecode)
 */
class PopMail_mimeDecode extends Mail_mimeDecode{

    function PopMail_mimeDecode($input = null) {
        parent::Mail_mimeDecode($input);
    }

    function _boundarySplit($input, $boundary)  {
        $parts = array();

        $bs_possible = mb_substr($boundary, 2, -2, PROJECT_CHARSET);
        $bs_check = '\"' . $bs_possible . '\"';

        if ($boundary == $bs_check) {
            $boundary = $bs_possible;
        }

        $tmp = explode('--' . $boundary, $input);

        //for ($i = 1; $i < count($tmp) - 1; $i++) {
        //@popmodif TCC 2008-04-03 when last boundary is missing (truncated message)
        // on perdait le body
        for ($i = 1; $i < count($tmp); $i++) {
            $parts[] = $tmp[$i];
        }

        return $parts;
    }
}
?>
