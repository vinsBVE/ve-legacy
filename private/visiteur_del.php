<?php
// L'authentification via LDAP / apache est requise pour identifier les personnes qui suppriment des visiteurs (RGPD)
if (!isset($_SERVER['PHP_AUTH_USER'])) {
    die("Vous devez être authentifié pour utiliser cette interface ! Le visiteur $ID n'a pas été supprimé !");
}

include_once Application::getPathBeginning().'/scripts/load_balancer.php';
require_once Application::getPathBeginning().'/private/GestionLog.class.php';
require_once Application::getPathBeginning().'/restricted/lib/LibVisiteur.php';
require_once VE_COMMONS_PATH . 'configs/enums/VeApplicationEnum.class.php';

$query = "select * from DDPOnLine where Visiteur=".$ID;
$sql = mysql_load_balanced_query($query,"www");
$dem = mysql_num_rows($sql);
?>
<html>
<head>
</head>
<body>
<?php
echo "Le visiteur ($ID) ayant effectué $dem demande(s) ";
$err = new GestionLog();
$err->init('Visiteur/del.err', 'Weekly', 'a');
$err->write('==============================='.date('d/m/Y H:i:s').'==============================='."\n");
$log = new GestionLog();
$log->init('Visiteur/del.log', 'Weekly', 'a');
$log->write('==============================='.date('d/m/Y H:i:s').'==============================='."\n");
$erreurs = array();
$logs = array();

try {
    /* @var $visitorService VisitorService */
    $visitorService = Application::getIocComponent('VisitorService');
    $visitorId = TypeCaster::toInteger($ID);
    $visitorService->deleteRegisteredVisitorBeanById(
        Application::getContextBean(),
        $visitorId,
        $_SERVER['PHP_AUTH_USER'],
        VeApplicationEnum::getApplicationName(VeApplicationEnum::PHP_ADMIN)
    );
    echo "vient d'être supprimé...<br><br>";

} catch (AbstractException $exception) {
    // Il y a eu une erreur lors de la suppression du visiteur.
    echo "n'a pas pu être supprimé, à cause de l'erreur suivante :<br><br>" . htmlspecialchars($exception->__toString(),
                                                                                               ENT_COMPAT | ENT_HTML401,
                                                                                               PROJECT_CHARSET);
}

echo "<br><a href=\"javascript:window.close();\">Fermer la fenetre</a>";
?>
</body>
</html>
