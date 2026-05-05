<?php
/**
 * Fichier appelé en ajax pour la modification de contact de modification de fiche Société
 */

/**
 * Répertoire de base dans lequel on travaille (serverRoot...)
 */
define('BASEDIR', Application::getPathBeginning().'/');

/**
 * Version debug ou non selon le contexte
 * i.e. on renvoit simplement le contenu de l'erreur en
 * echo. C'est la fonction de callback ajax sur la page d'appel
 * (voir FicheSociete.js.php fonction valide_contact_fiche())
 * qui est chargé d'afficher le résultat de l'erreur. En gros, soit on
 * retourne un objet json avec les coordonnées mise à jour, soit un retourne
 * n'importe quel texte qui s'affiche en alert javascript.
 *
 */
define('DEBUG', $CONTEXT == 'DEV');

/**
 * Inclusion des librairies.
 */
include_once(Application::getPathBeginning(). '/restricted/restricted_auth.fun.php');
include_once(Application::getPathBeginning(). '/restricted/FSProperty.php');

/**
 * Requête de suppression du contact technique (à passer à sprintf(DELETE_QUERY, $idSociete))
 * @popmodif OCL 07.09.2007 On met les infos à null lors de la suppression du contact
 * (et pas à '') comme cela se passe quand on fait supprimer un contact depuis access.
 * (voir ticket #1174)
 */
define('DELETE_QUERY', '
UPDATE
    ' . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs
SET
    ContactTechniqueMrMme = NULL,
    ContactTechniquePrenom = NULL,
    ContactTechniqueNom = NULL,
    ContactTechniqueEmail = NULL,
    ContactTechniqueMAJ = NULL
WHERE
    RefFiche = "%1$s"');

/**
 * Requête pour mettre à jour le contact technique...
 * à passer à sprintf(UPDATE_QUERY, $mrMme, $prenom, $nom, $email, $idSociete)
 */
define('UPDATE_QUERY', '
UPDATE
    ' . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs
SET
    ContactTechniqueMrMme = "%1$s",
    ContactTechniquePrenom = "%2$s",
    ContactTechniqueNom = "%3$s",
    ContactTechniqueEmail = "%4$s",
    ContactTechniqueMAJ = NOW()
WHERE
    RefFiche = "%5$s"');

/**
 * Requête de sélection du contact par défaut
 * à passer à sprintf(DEFAULT_CONTACT_QUERY, $idSociete)
 *
 */
define('DEFAULT_CONTACT_QUERY', '
SELECT
    Nom4 AS Nom,
    Prenom4 AS Prenom,
    Email AS Email
FROM
    ' . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs
WHERE
    RefFiche = "%1$s"');

/**
 * Fonction pour interompre le script
 * avec retour d'info de debug le cas échéant.
 *
 * @param string $msg Message de debug
 */
function dieDebug($msg) {
    if (DEBUG) {
		header('ERROR:error');
        echo $msg;
    }
    die();
}

/**
 * Supprime un contact technique specifique de la table annonceur
 *
 * @param int $idSociete Identifiant de la société
 * @param string $reason Raison de la suppression (pour le debug uniquement)
 */
function deleteSpecificTechnicalContact($idSociete, $reason) {
    $deleteQuery = sprintf(DELETE_QUERY, $idSociete);
    $testExecution = mysql_load_balanced_query($deleteQuery);
    if (!$testExecution) {
        dieDebug($reason . ' => ' . $deleteQuery . ' => ' . mysql_error());
    }
}

// On ne lance le traitement que si on a bien le paramêtre correct en GET.
if (isset($_REQUEST['contactInfo'])) {
    // On essaye de décoder l'objet JSON envoyé
	$contactInfo = json_decode(stripslashes(rawurldecode($_REQUEST['contactInfo'])));
	// L'objet a pu être décodé correctement.
    if (is_a($contactInfo, 'StdClass')) {
        // On récupére l'id société et le pass pour vérifier les droits.
        $idSociete = $contactInfo->idSociete;
        $passSociete = $contactInfo->passSociete;
        // Si les droits sont bons...
        // @popmodif OCL 02.08.2007: La fonction has_right() ne fonctionne apparamment pas correctement
        // si le mot de passe est différent du Joker ($w2ai) et qu'on ne donne pas de 3eme paramètre ($pageid).
        // d'après ce que j'ai compris (voir commentaires dans restricted_auth.fun.php) $pageid correspond
        // à l'index du menu de l'interface client. J'ai donc rajouté le paramètre 1 en troisième position.
        if (has_right($idSociete, $passSociete, 1)) {
            // Récupération des autres infos.
            $mrMme = $contactInfo->mrMme;
            $prenom = $contactInfo->prenom;
            $nom = $contactInfo->nom;
            $email = $contactInfo->email;

            // Si le nom, le prenom et l'email sont vides, on supprime le contact technique
            if ($nom == '' and $prenom == '' and $email == '') {
                deleteSpecificTechnicalContact($idSociete, 'Nom+Email vides');
            }

            // Si l'email est vide, on attend d'avoir plus d'info: on ne fait rien
            elseif ($email == '') {
                dieDebug('Pas d\'email dans le formulaire: je ne fais rien.');
            }

            // Sinon on vérifie les infos.
            else {
                // On récupère les infos du contact par défaut
                $defaultContact = getDefaultContactInfo($idSociete);
                // On vérifie si les infos transmises sont spécifiques pour le
                // Nom, le Prenom et l'Email. Si c'est pas le cas on supprime le contact spécifique.
                $infoToCheck = array('Nom' => $nom, 'Prenom' => $prenom, 'Email' => $email);
                if (!contactIsSpecific($infoToCheck, $defaultContact)) {
                	deleteSpecificTechnicalContact($idSociete, 'Mail+Email = defaut');
                }
                // Si les infos sont différentes, on met à jour.
                else {
                    $updateQuery = sprintf(UPDATE_QUERY, $mrMme, $prenom, $nom, $email, $idSociete);
                    $testExecution = mysql_load_balanced_query($updateQuery);
                    if (!$testExecution) {
                        dieDebug('Mise à jour => ' . $updateQuery . ' => ' . mysql_error());
                    }
                }
            }

            // Une fois qu'on a tout mis à jour, on récupère les infos du contact technique
            // et on les renvoit pour mise à jour à la page qui a appellé le script en ajax.
            $technicalContactInfo = getTechnicalContactInfo($idSociete);
            echo escape(json_encode($technicalContactInfo));
        }
        else {
            dieDebug('Accès non autorisé');
        }
    }
    else {
        dieDebug('Je n\'ai pas réussi à décoder l\'objet envoyé en paramètre: ' . $_REQUEST['contactInfo']);
    }
}
else {
    dieDebug('Aucune info pour le contact dans l\'url d\'appel');
}

?>
