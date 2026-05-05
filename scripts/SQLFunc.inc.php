<?php
/**
 * Prepare le libellé d'un champ pour une clause select pour l'obtenir sans
 * accents, ni tirets, ni ".", ni "ß" ou "&#39;".
 * Correspondances :
 * àáâãäåæçèéêëìíîïðñòóôõöøùúûüýÿ ß  &#39
 * aaaaaaaceeeeiiiionoooooouuuuyy ss   '
 * le tiret et le point sont supprimé.
 * Execption pour la langue De : ä ö ü => ae oe ue
 * Fonction utilisée par exemple depuis le script SearchResult.fun.php
 * sur les tables KeyWord, Synonyme
 *
 * @param string $fName le nom du champ à selectionner ex: KWRef.DeSing
 * @param string $lg langue de présentation
 * @param string $sfx suffixe à ajouter au nom du champ pour l'alias ( si ===0 pas d'alias )
 */
//function getSelectField($fName,$lg,$sfx='_sans_accent'){
function getSelectField($fName,$lg,$sfx=''){
    if($sfx===0){
        $alias = ' ';
    }else{
        $sfx = $sfx=='' ? $fName : $sfx;
        $alias = mb_strpos($fName, '.', 0, PROJECT_CHARSET) ? mb_substr($fName, mb_strpos($fName, '.', 0, PROJECT_CHARSET)+1, NULL, PROJECT_CHARSET) . $sfx : $fName.$sfx;
        $alias = ' AS '.$alias.' ';
    }
    if($lg != 'De'){
        $q = '
        replace(
            replace(
                replace(
                    replace(
                        replace(
                            replace(
                                replace(
                                    replace(
                                        replace(
                                            replace(
                                                replace(
                                                        replace(
                                                            replace(
                                                                replace(
                                                                    replace(
                                                                        replace(
                                                                            replace(
                                                                                replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                        lcase('.$fName.'), "à", "a"
                                                                                    )
                                                                                    , "-", "")
                                                                                    , "§", "")
                                                                                    , ".", "")
                                                                                    , UNHEX(27), "\'")
                                                                                    , "ß", "ss")
                                                                                    , "á", "a")
                                                                                    , "â", "a")
                                                                                    , "ã", "a")
                                                                                    , "ä", "a")
                                                                                    , "å", "a")
                                                                                    , "æ", "a")
                                                                                    , "ç", "c")
                                                                                    , "è", "e")
                                                                                    , "é", "e")
                                                                                , "ê", "e")
                                                                            , "ë", "e")
                                                                        , "ì", "i")
                                                                    , "í", "i")
                                                                , "î", "i")
                                                            , "ï", "i")
                                                        , "ð", "o")
                                                    , "ñ", "n")
                                                , "ó", "o")
                                            , "ò", "o")
                                        , "ô", "o")
                                    , "ö", "o")
                                , "ø", "o")
                            , "ù", "u")
                        , "ú", "u")
                    , "û", "u")
                , "ü", "u")
            , "ý", "y")
        , "ÿ", "y")'.$alias;
    }
    else{

    $q = '
        replace(
            replace(
                replace(
                    replace(
                        replace(
                            replace(
                                replace(
                                    replace(
                                        replace(
                                            replace(
                                                replace(
                                                        replace(
                                                            replace(
                                                                replace(
                                                                    replace(
                                                                        replace(
                                                                            replace(
                                                                                replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                    replace(
                                                                                        lcase('.$fName.'), "à", "a"
                                                                                    )
                                                                                    , "-", "")
                                                                                    , "§", "")
                                                                                    , ".", "")
                                                                                    , UNHEX(27), "\'")
                                                                                    , "ß", "ss")
                                                                                    , "á", "a")
                                                                                    , "â", "a")
                                                                                    , "ã", "a")
                                                                                    , "ä", "ae")
                                                                                    , "å", "a")
                                                                                    , "æ", "a")
                                                                                    , "ç", "c")
                                                                                    , "è", "e")
                                                                                    , "é", "e")
                                                                                , "ê", "e")
                                                                            , "ë", "e")
                                                                        , "ì", "i")
                                                                    , "í", "i")
                                                                , "î", "i")
                                                            , "ï", "i")
                                                        , "ð", "o")
                                                    , "ñ", "n")
                                                , "ó", "o")
                                            , "ò", "o")
                                        , "ô", "o")
                                    , "ö", "oe")
                                , "ø", "o")
                            , "ù", "u")
                        , "ú", "u")
                    , "û", "u")
                , "ü", "ue")
            , "ý", "y")
        , "ÿ", "y")'.$alias;
    }
    return str_replace("\n", "", $q);

}// getSelectField
?>
