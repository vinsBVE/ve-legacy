<?php

class LibLanguage {

    public static function detectLanguage( $text ) {

        include_once 'Text/LanguageDetect.php';
        $omit_list = array('french' => 'Fr', 'english' => 'En', 'german' => 'De', 'spanish' => 'Es', 'italian' => 'It' );
        $l = new Text_LanguageDetect();
        $result = $l->omitLanguages(array_keys($omit_list),true);
        $result = $l->detect($text);

        if( !is_array( $result ) ) return false;

        $return = array();
        foreach( $result as $lg => $value ) {
        	$return[$omit_list[$lg]]= round($value*100, 2);
        }


        //echo "<hr>LanguageDetect : ".print_r($return, true);
        return $return;
    }


};

?>