<?php

/**
 * Script chargé d'executer le bon header location pour le cadre principal
 * de la page d'accueil de l'admin.
 *
 */
include_once(Application::getPathBeginning() . '/restricted/restricted_auth.fun.php');
include_once(Application::getPathBeginning() . '/private/adminRedirectFrame.inc.php');

// Recalculer le cache d'une société ?
if (isset($_GET['cache']) && !empty($_GET['cache'])) {
    makeCache($_GET['cache'], $_GET['prod'], $_GET['pdf'], $_GET['press']);
}
// Choix des droits
$droit = '';
if ($profil == 'on') {
    $droit = '&droit=ON';
} elseif ($profil == 'comm') {
    $droit = '&droit=commercial';
}
// Selection d'un id par statut
// recup du pwd d'après l'id
$res = null;
if (!$idSoc && $statut) {
    $res = pickSocByStatus($statut, $rowAction);
    $idSoc = $res->idSoc;
} elseif ($idSoc) {
    $res = getPwdByIdSoc($idSoc);
}


$k = null;
$url = getDestinationUrl($rowAction, $profil);


// si on a un souci avec les récup des infos on réaffiche la page d'accueil
if (empty($res) || !$res->state) {
    $url = "https://" . make_url_site($l) . '/private/admin.php';
}
// password w2ai ou normal (password client)
$pwd = $droit ? $res->pwd2ai : $res->pwd;
// On remplace les param qui doivent être présents dans l'url
$url = str_replace('§§s§§', $res->idSoc, $url);
$url = str_replace('§§w§§', $pwd, $url);
$url = str_replace('§§droit§§', $droit, $url);
$url = str_replace('§§filtre§§', $profil, $url);

header("Location: $url"); /* Redirect browser */
/* Make sure that code below does not get executed when we redirect. */
exit;
?>
