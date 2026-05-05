<?php
$s          = (int)Application::getRequestParameterValue('s');
$w          = Application::getRequestParameterValue('w');
$droit      = BackOffice::getPermission();
$profil     = BackOffice::getProfil();

$pageClass  = 'BPage';
$pageDir    = 'Product';

if ($subdir = BackOffice::parameter('subdir')) {
	$pageDir = $subdir;
}
// Si on a le paramètre popup et qu'il est différent de "1" (mis à "1" en Javascript lorsque l'interface n'est pas spécifié), on ouvre l'linterface demandé
// Sinon on ouvre l'interface en fonction du droit de la personne
$popup = BackOffice::parameter('popup');
if ($popup && '1' != $popup) {
	$pageClass .= $popup;
	switch ($popup) {
		default:
			$pageDir = 'Product';
			break;
	}
} else {
	$pageClass .= 'Product_';
	switch( BackOffice::getPermission() ) {
	    case 'STAG': 		$pageClass .= 'Stag'; break;
	    case 'COMMERCIAL': 	$pageClass .= 'Commercial'; break;
	    case 'ON': 			$pageClass .= 'DroitOn'; break;
	    default: 			$pageClass .= 'Customer'; break;
	}
}

$bClassPath = 'BPage/' . $pageDir . '/' . $pageClass . '.class.php';
if (file_exists(Application::getPathBeginning() . '/restricted/BackOffice/' . $bClassPath)) {
    BackOffice::includeBFile($bClassPath);
    $page = new $pageClass($s);
    echo $page->getRenderedContent();
}

?>
