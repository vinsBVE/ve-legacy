<?php
/**
 * Patch de récupération des produits sans groupes.
 *
 * @author Nicolas Surian <nicolas.surian@virtual-expo.com>
 *
 * @example php -q -f /home/dirind/www/www/private/patch/bugfix-17431/recoverProductWithoutGroup.php di [companyId]
 */
if(FALSE === isset($SITE_ID) && TRUE === isset($argv[1])) {
    $SITE_ID = $argv[1];
}

$companyId = NULL;
if (TRUE === isset($argv[2])) {
    $companyId = $argv[2];
}

if (TRUE === empty($SITE_ID) || '-h' === $SITE_ID) {
    $help = <<<EOF
        Description: Script qui déplace des produits de sociétés sans groupe dans un groupe dédié à l'exploitation (suppression ou reprise).
        Les produits sans groupe sont passés offline au préalable.

        Un groupe temporaire du nom de "EXPLOITATION_GROUP" est créé pour y stocker les produits.
        Ce groupe doit être supprimé après le traitement de la fiche par le contenu.

        Une fois que le batch a été lancé on peut supprimer les produits depuis le bo produit.
        /!\ Attention !! si un produit était en cours de modification par un client ou un outsourceur il faudra le supprimer depuis leurs interfaces.

        Usage: php /home/dirind/www/www/private/patch/bugfix-17431/recoverProductWithoutGroup.php di [companyId]

        Paramètres:
            * siteId: Nom du site courant (di, ne, ae, me) => Obligatoire.
            * companyId: Spécifie l'identifiant de la société à traité => facultatif.

        Pour afficher l'aide contextuelle il suffit de ne pas mettre de paramètre ou ajouter l'option "-h" en premier paramètre.

EOF;

    echo $help;
    die();
}

// Initialisation de la variable globale de l'application.
$SITE_NAME = 'www';

include_once '/home/dirind/www/' . $SITE_NAME . '/scripts/CronEnvironnement.php';
require_once Application::getPathBeginning() . '/private/patch/bugfix-17431/dao/ProductDao.php';
require_once Application::getPathBeginning() . '/private/patch/bugfix-17431/dao/ProductGroupDao.php';
require_once Application::getPathBeginning() . '/private/patch/bugfix-17431/dao/ProductGroupOrderDao.php';

try {
    mysql_load_balanced_query('SET AUTOCOMMIT=0');
    mysql_load_balanced_query('START TRANSACTION');

    // Initialisation des composants nécessaires.
    $productDao = new ProductDao();
    $productGroupDao = new ProductGroupDao();
    $productGroupOrderDao = new ProductGroupOrderDao();

    // Initialisation du rapport final.
    $report  = '######################################' . "\n";
    $report .= '##### Rapport pour le site : ' . $SITE_ID . ' ######' . "\n";
    $report .= '######################################' . "\n";
    $totalProductWihoutGroup = 0;

    // Passage offline des produits sans groupe.
    $productDao->updateProductWithoutGroupOffline();

    // Récupération de la liste des sociétés avec des produits sans groupe.
    $arrCompanyList = $productDao->findCompanyListWithProductsWithoutGroup($companyId);

    foreach ($arrCompanyList as $companyDatas) {
        // Récupération du groupe temporaire pour la récupération des produits.
        $intCompanyId = TypeCaster::toInteger($companyDatas['companyId']);
        $temporaryGroupId = $productGroupDao->findTemporaryGroupForCompanyId($intCompanyId);

        if (NULL === $temporaryGroupId) {
            // Si le groupe n'existe pas, on le crée.
            $temporaryGroupId = $productGroupDao->insertTemporaryGroupForCompanyId($intCompanyId);
        }

        // Récupération de la liste des ID de produit sans groupe de la société courante.
        $arrProductIdList = $productDao->findProductIdListWithoutGroupForCompanyId($intCompanyId);

        foreach ($arrProductIdList as $productId) {
            // Affectation des produits sans groupe de la société au groupe temporaire de travail.
            $productGroupOrderDao->insertProductGroupOrderForProductWihoutGroup($productId, $temporaryGroupId);
        }

        // Ajout du nb de produits dans le rapport.
        $report .= 'Societe: ' . $companyDatas['companyId'] . ', nombre de produits: ' . $companyDatas['nbProducts'] . "\n";
        $totalProductWihoutGroup += $companyDatas['nbProducts'];
    }

    $report .= 'Nb. total de produits sans groupe: ' . $totalProductWihoutGroup . "\n";
    echo $report;

    // On commit la transaction.
    mysql_load_balanced_query('COMMIT');
} catch (Exception $exc) {
    // En cas d'erreur lors des requêtes.
    $message = "[FATAL] Une erreur est survenue :\n
      Site: " . Application::getSiteId() . "\n
      Exception reçue : " . $exc->getMessage() . "\n
      StackTrace : " . $exc->getTraceAsString() . "\n";

    // On rollback la transaction.
    mysql_load_balanced_query('ROLLBACK');

    echo $message;
}

// On rétablie l'auto commit.
mysql_load_balanced_query('SET AUTOCOMMIT=1');
?>
