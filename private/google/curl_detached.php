<?php

/**
 * curl_detached
 * Executer une requete curl en asynchrone et logger le temps d'execution.
 *
 * @param string $url Url à requeter
 */
function curl_detached($url) {
    $script_name = '/home/dirind/www/' . Application::getSiteName() . '/private/google/asynchronous_curl.php';
    $commande_line_parameters = ' --url="' . $url . '"';
    $detach = ' > /dev/null &';
    $cli = '/usr/bin/php ' . $script_name . $commande_line_parameters . $detach;
    exec($cli);
}

?>
