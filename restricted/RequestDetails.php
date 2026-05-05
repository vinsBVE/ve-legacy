<?php

include_once Application::getPathBeginning() . '/restricted/restricted_auth.fun.php';

// Securité, Vérification que l'IDSociété et le mot de passe transmis dans l'url correspondent effectivement :
if (FALSE === isset($w) || FALSE === has_right($s, $w, 5)) {
    header("Location: /");
    die("");
}

// Vérification des paramètres.
if (FALSE === Application::isSetRequestParameter('Dem')) {
    die("No request ID");
}

$requestId = (integer) Application::getRequestParameterValue('Dem');
$requestTokenId = NULL;

// Récupération du tokenId à partir de l'identifiant demande et de la société pour sécuriser.
$sql = '
        SELECT
            tokenId
        FROM
            Request
        WHERE
            id = ' . $requestId . '
            AND companyId = ' . $s;

$result = mysql_load_balanced_query($sql);

// Si problème dans le résultat on affiche un message d'erreur.
if (!$result) {
    echo Translate(2421);
    die;
}

while ($row = mysql_fetch_assoc($result)) {
    $requestTokenId = $row['tokenId'];
}

$applicationProfil = BackOffice::getProfil();
$applicationLanguage = ucfirst(strtolower(Application::getLanguage()));
$siteName = strtolower(Application::getSiteId());

// Ouverture en optimiste nécessaire car les "notices" générées ne sont pas catchable sur le front.
$restResult = json_decode(@file_get_contents('http://10.80.36.11/request-management-ws/rest/request/' . $siteName . '/' . $applicationLanguage . '/' . $applicationProfil . '/' . $requestTokenId));

// Si aucun résultat ou impossible de décoder le JSON ou le code retour du webservice est différent de 200 on affiche un message d'erreur.
if (NULL === $restResult || TRUE === empty($restResult) || 200 != $restResult->responseStatus) {
    echo Translate(2421);
    exit;
}

header('Content-Type: text/html; charset=utf-8');
echo $restResult->content;
