<?php
/*
la variable print_cookie sert de debug a afficher apres header pour ne pas couper la gestion cookie !
*/
include_once(Application::getPathBeginning().'/private/GestionLog.class.php'); // @popmodif PBL logs pour le bug
include_once(Application::getPathBeginning().'/scripts/load_balancer.php');

if (! function_exists('idv_encode')) {

    /* si le idv comporte une lettre alors le truc est encode et nah ! */
    function is_encoded($idv_p){
        return !is_numeric($idv_p);
    }

    function idv_encode($idv_p){
            return $idv_p;
    }

    function idv_decode($idv_p){
        if(!is_encoded($idv_p)){
            return $idv_p;
        }

        $idv_decoded = "";
        $idv_str = "" . $idv_p;
        $i=0;

        $head = mb_substr($idv_str, 0, 1, PROJECT_CHARSET);
        $tail = mb_substr($idv_str, mb_strlen($idv_str, PROJECT_CHARSET)-1, 1, PROJECT_CHARSET);

        $body = mb_substr($idv_str, 1, mb_strlen($idv_str, PROJECT_CHARSET)-2, PROJECT_CHARSET);

        while($i < mb_strlen($body, PROJECT_CHARSET)){
            if(($i%2)==1) $idv_decoded .= mb_substr($body, $i, 1, PROJECT_CHARSET);
            $i++;
        }

        return 0;
    }

    function check_idv($idv_p){
        return $idv_p;
    }
}
?>