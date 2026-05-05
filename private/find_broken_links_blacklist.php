<?php
/**
 * Fichier appelé en ajax pour blacklister des urls pour la détection
 * des liens cassés. L'appel doit être fait en post en contenir une array
 * encodé en json dans la variable 'urls'.
 */


// On récupère les urls envoyées en POST dans un objet json
// et on en fait une chaine de valeurs à passer à un INSERT.
$urls = json_decode(stripslashes($_POST['urls']), true);

if (!empty($urls)) {
    $urlAddClause = '("';
    foreach($urls as $key => $url) {
        $urlAddClause .= addslashes(rawurldecode($url)) . '"), ("';
    }
    $urlAddClause = mb_substr($urlAddClause, 0, -4, PROJECT_CHARSET);
}
else {
    $urlAddClause = false;
}

// On envoie la requête et on récupère le résultat dans un object standard
// qu'on outpute en json.
$addResult = new stdClass();
if ($urlAddClause) {
    $queryResult = mysql_load_balanced_query('INSERT IGNORE INTO BrokenLinksBlackList (url) VALUES ' . $urlAddClause);
    if ($queryResult) {
        $addResult->state = true;
        $addResult->error = '';
    }
    else {
        $addResult->state = false;
        $addResult->error = mysql_error();
    }
}
else {
    $addResult->state = false;
    $addResult->error = 'Aucune url à blacklister';
}

// On encode l'erreur en utf8 pour pouvoir la passer correctement à json_encode.
$addResult->error = $addResult->error;
echo json_encode($addResult);
?>
