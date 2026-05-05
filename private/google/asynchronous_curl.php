<?php
/**
 * asynchronous_curl
 * Jouer une requete web
 * @param string $url Url à requeter
 */
function asynchronous_curl($url) {
    $cu = curl_init();
    curl_setopt($cu, CURLOPT_URL, $url);
    curl_setopt($cu, CURLOPT_FRESH_CONNECT, true);
    $response_code = curl_exec($cu);
    curl_close($cu);
}

// HELP.
$help = "
Usage: php -f asynchronous_curl.php [OPTIONS]
DESCRIPTION :
Jouer une requete HTTP.
OPTIONS :
    -h             					Aide contextuelle
    -url=http://www.google.fr    	L'url à requeter
    -params=test=test&essai=essai	Les parametres à transmettre à l'url distante
    -method=POST					La methode HTTP à utiliser par défaut GET

";

$url = '';

// Boucle sur le tableau d'arguments.
foreach ($argv as $arguments) {
    if (FALSE !== strpos($arguments, '--url=')) {
        $url = str_replace('--url=', '', $arguments);
        continue;
    }
}

// Demande d'aide grâce à l'argument dédié.
if (TRUE === in_array('-h', $argv) || $argc < 1 || '' === $url) {
    echo $help;
    exit();
}

asynchronous_curl($url);
?>
