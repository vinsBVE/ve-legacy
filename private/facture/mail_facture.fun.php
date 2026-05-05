<?php
/**
 * @TODO move functions into Invoicing class.
 * Fichier definissant les fonction insertActionCoRelance()
 * utilisé dans le script mail_facture.php
 */
include_once "/home/dirind/www/www/private/MessageMail.class.php";

/**
 * Soustraire le nombre de jours passé en parametre, à la date passé
 * passé en parametre
 * @return String
 */
function subDateButNotWeekEnd($date, $dayDeduction)
{
    $dateOk = new DateTime($date);
    // Retirer le nombre de jours désiré
    $dateOk->sub(new DateInterval($dayDeduction));

    return formatDateWithoutWeekend($dateOk, 'Y-m-d H:i:s');
}

/**
 * Ajoute le nombre de jours passé en parametre, à la date passée en parametre
 *
 * @param string $date      Date courante.
 * @param string $daysAdded Nb de jour ajoutés.
 *
 * @return String
 */
function addDateButNotWeekEnd($date, $daysAdded)
{
    $dateTime = new DateTime($date);

    // Ajoute le nombre de jours désiré
    $dateTime->add(new DateInterval($daysAdded));

    return formatDateWithoutWeekend($dateTime, 'Y-m-d H:i:s');
}

/**
 * Formatte la date sans le weekend.
 *
 * Si la date tombe un samedi, on enlève un jour (au vendredi).
 * Si la date tombe un dimande, on ajoute un jour (au lundi).
 *
 * @param DateTime $dateTime     Date à formatter.
 * @param string   $outputFormat Format de sortie.
 *
 * @return string
 */
function formatDateWithoutWeekend(DateTime $dateTime, $outputFormat)
{
    // Contrôler le jour de la semaine
    switch($dateTime->format("N")) {
        // Traiter le cas du SAMEDI
        case '6' :
            // Enlever un jour supplémentaire
            $dateTime->sub(new DateInterval("P1D"));
            break;
        // Traiter le cas du DIMANCHE
        case '7' :
            // Ajouter un jour supplémentaire
            $dateTime->add(new DateInterval("P1D"));
            break;
    }
    return $dateTime->format($outputFormat);
}

/**
 * Insérer dans la table Action co, le tableau
 * clé/valeurs passé en paramêtre
 *
 */
function insert($actionCo)
{
    $tables   = "";
    $valeurs  = "";
    // Formater les données pour construire la requete
    foreach($actionCo as $key => $value) {
        $tables   .= "" . mysql_real_escape_string($key) . ", ";
        $valeurs  .= "'" . mysql_real_escape_string($value) . "', ";
    }
    $query = sprintf(
        'INSERT INTO `Action co` (%s) VALUES (%s)',
        mb_substr($tables, 0, -2, PROJECT_CHARSET),
        mb_substr($valeurs, 0, -2, PROJECT_CHARSET)
    );
    mysql_load_balanced_query($query);
}

/**
 * Insère les données dans la table CR_CompteRendu.
 *
 * @param array $datas Données à insérer (champ => valeur).
 *
 * @return void
 */
function insertCR($datas)
{
    $fields = "";
    $values = "";
    // Formater les données pour construire la requete
    foreach($datas as $field => $value) {
        $fields   .= "" . mysql_real_escape_string($field) . ", ";
        $values  .= "'" . mysql_real_escape_string($value) . "', ";
    }
    $query = sprintf(
        'INSERT INTO `CR_CompteRendu` (%s) VALUES (%s)',
        mb_substr($fields, 0, -2, PROJECT_CHARSET),
        mb_substr($values, 0, -2, PROJECT_CHARSET)
    );
    mysql_load_balanced_query($query);
}

/**
 * Insère les actionsCo lorsqu'on envoi la facture
 */
function insertActionCo($RefFiche, $assocom, $endSubscribingDate, $NbAfich, $NbProd, $dateEnvoiFacture)
{
    if($NbProd==996){
        // Définir les différentes action co à insérer en base
        $arrActionCo = array(
            // Action co de type APPEL DECOUVERTE
            array(
                "RefFiche"      => $RefFiche,
                "Titre"         => "SUIVI ESSAI PAYANT",
                "Comentaires"   => "Début essai gratuit/payant. Identifier besoins, adapter argumentaire, impliquer client",
                "DateActionCo"  => date('Y-m-d',strtotime('+7 days')),
                "IdentifCom"    => $assocom,
                "Validation"    => "0",
                "priority"      => "0",
                "Action"        => "MAIL Cf Découverte",
                "DoMail"        => "T"
            ),
            // Action co de type MAIL RDV BILAN
            array(
                "RefFiche"      => $RefFiche,
                "Titre"         => "MAIL RDV BILAN",
                "Comentaires"   => "",
                "DateActionCo"  => date('Y-m-d',strtotime('+105 days')),
                "IdentifCom"    => $assocom,
                "Validation"    => "0",
                "priority"      => "0",
                "DoMail"        => "M"
            )
        );
    }
    else{
        // Récupérer les dates à inserer, le second argument est une interval
        // de temps, le "P" correspond à "Period", le "D" correspond à "Day"
        // "P270D" = une période de 270 jours
        $firstFollowUp  = addDateButNotWeekEnd(date('Y-m-d H:i:s'), "P14D");
        $secondFollowUp = subDateButNotWeekEnd($endSubscribingDate, "P180D");
        $thirdFollowUp  = subDateButNotWeekEnd($endSubscribingDate, "P90D");
        $lastFollowUp   = subDateButNotWeekEnd($endSubscribingDate, "P44D");
        $newFollowUp    = subDateButNotWeekEnd($endSubscribingDate, "P5D");
        // Définir les différentes action co à insérer en base
        $arrActionCo = array(
            // Action co de type MAIL SUIVI ABO
            array(
                "RefFiche"      => $RefFiche,
                "IdentifCom"    => $assocom,
                "Titre"         => 'SUIVI ABO',
                "Comentaires"   => '',
                "DateActionCo"  => $firstFollowUp,
                "Validation"    => 0,
                "priority"      => 0,
                "DoMail"        => 'M',
                "Action"        => 'MAIL Sv Abo'
            ),
            // Action co de type MAIL RDV RENEWAL
            array(
                "RefFiche"      => $RefFiche,
                "IdentifCom"    => $assocom,
                "Titre"         => 'MAIL RDV RENEWAL',
                "Comentaires"   => 'préparer différentes propals',
                "DateActionCo"  => $thirdFollowUp,
                "Validation"    => 0,
                "priority"      => 0,
                "DoMail"        => 'T',
                "Action"        => 'MAIL RDV Renewal'
            ),
        );
    }
    foreach($arrActionCo as $actionCo) {
        // Insérer en base
        insert($actionCo);
    }
}
/**
 * Insère les CR lorsqu'on utilise le nouveau système de relance.
 *
 * @param integer $RefFiche      ID de la fiche Société.
 * @param integer $numRapFacture Type de relance.
 * @param integer $assocom       Nom du commercial associé.
 *
 */
function insertCRForCommercialRelaunch($RefFiche, $numRapFacture, $assocom)
{
    $message = array(
        1 => 'Mail relance n°1 '.date("d/m/Y").' - Facture impayée',
        2 => 'Mail relance n°2 '.date("d/m/Y").' - Facture impayée',
        3 => 'Mail Mise en Demeure le '.date("d/m/Y").' - Facture impayée',
        4 => 'Envoi du mail de 4eme relance le '.date("d/m/Y").' : Injonction au tribunal - Facture impayée'
    );

    // created an array for comments (for future updates/mofifications)
    $comment = array(
        1 => '',
        2 => '',
        3 => 'La fiche reste en statut Retiré en attendant paiement',
        4 => ''
    );

    $date = date('Y-m-d');

    $strComment = $message[$numRapFacture];
    if (FALSE === empty($comment[$numRapFacture])) {
        $strComment .= ' - ' . $comment[$numRapFacture];
    }

    $arrCr = array(
        "RefFiche"    => $RefFiche,
        "Titre"       => 13,
        "Commentaire" => $strComment,
        "DateCR"      => $date . " 00:00:00",
        "User"        => $assocom,
        "ModeId"      => 8
    );
    insertCR($arrCr);
}

/**
 * Insertion d'une action co en cas d'abonnement de moins d'un an.
 */
function insertActionCoAbonnementMoinsDunAn($RefFiche, $assocom)
{
    insert(
        array(
            "RefFiche"      => $RefFiche,
            "Titre"         => 'VERIF PERTINENCE ACTIONCO < 12mois',
            "Comentaires"   => "vérifier la pertinence des lignes co générées par l'envoi ce jour de la facture pour un abo inférieur à 12 mois",
            "DateActionCo"  => date("Y-m-d")." 00:00:00",
            "IdentifCom"    => $assocom,
            "Validation"    => "0",
            "priority"      => "0",
            "DoMail"        => "T"
        )
    );
}

/**
 * Formater une date en fonction de la langue et de la devise
 * US/EN  = mois-jour-année
 * Autres = jour-mois-année
 * Non valides = xx/xx/xxxx
 * return String
 */
function dateFormat($date, $langue, $devise)
{
    try {
        $dateOk = new DateTime($date);
    }
    catch (Exception $e) {
        return 'xx/xx/xxxx';
    }
    if(("En" == $langue) && ("USD" == $devise)) {
        return $dateOk->format('m-d-Y');
    }
    else {
        return $dateOk->format('d-m-Y');
    }
}

/**
 * Ouvrir une connection IMAP avec la boite GMAIL
 *
 */
function ouvreBoiteMailRelance(){
    return imap_open (
        "{imap.gmail.com:993/ssl}",
        "relance-facture@virtual-expo.com",
        "rholmovaipayeur"
    );
}

/*
 * Generation of the injunction.
 * This function loads the RTF file containing the injunction and translates predefined keywords into whats is expected to be displayed when using them.
 * It then saves the obtained RTF data into a file
 * @param string $relancesPath path to where all previous files and data files are stored
 * @param int $numPF
 * @param int $num_facture Facture number
 * @param string $l_fact 'Fr', 'En', 'De', 'Es' or 'It'
 * @return bool true on success, false on creation failure
 */

function generateInjunction($relancesPath, $numPF,$num_facture, $l_fact, $invoiceTool=null){
    // Charger les outils de facturation
    if(!is_null($invoiceTool)) {
        $outilFacture = $invoiceTool;
    }
    else {
        global $outilFacture;
    }
    // Déterminer la langue, seul exception => Français
    if('Fr' != $l_fact) {
        $l_fact = 'En';
    }
    else {
        $l_fact = 'Fr';
    }

    // Charger le fichier RTF
    $lawyerFile = $relancesPath."/injonctions/avocat-".$l_fact.".rtf";
    $injFile = file_get_contents($lawyerFile);
    // Controler si le chargement a échoué
    if(false === $injFile) {
        // Logger l'erreur
        $outilFacture->sendFeedback(
            'Lecture impossible: fichier '.$lawyerFile.' (NumPF='.$numPF.')',
            'logErreur',
            true
        );
    }

    // Préparer le mail avec le corp du fichier RTF
    $injunctionMessage = new MessageMail();
    $result = $injunctionMessage->loadMessageMail('FactRelance4PJ');
    // Controler le chargement du message
    if(true !== $result) {
        // Logger en cas d'erreur
        $outilFacture->sendFeedback($result, 'logErreur', true);
        return(false);
    }
    $rtfObject = $injunctionMessage->getObjet($l_fact);
    $rtfBody = $injunctionMessage->getTexteHtm($l_fact);

    // Remplacer l'objet
    $injFile=str_replace(
        array(
            '§objetInjonction§',
            '\\\'a7\hich\af39\dbch\af31505\loch\f39 \hich\f39 objetInjonction\\\'a7'
        ),
        $rtfObject,
        $injFile
    );
    // Remplacer le contenu
    $injFile=str_replace(
        array(
            '§contenuInjonction§',
            '\\\'a7\loch\f39 \hich\f39 contenuInjonction\\\'a7'
        ),
        $rtfBody,
        $injFile
    );

    // Remplacer certains mot clé
    $injFile = remplaceMotclefsParValeur($numPF, $injFile, $l_fact, true);

    // Ecrire le résultat de la génération dans un fichier
    $urlDest = $relancesPath."/niveau4/".Application::getSiteId().'-'.$numPF.'-'.$num_facture.'.rtf';
    $f = fopen($urlDest, 'w');
    fwrite($f, $injFile);
    fclose($f);
    return file_exists($urlDest);
}


/**
 * remplacerMotClefsParValeur
 * Remplacer les occurences de mots clefs RTF par leurs valeurs réelles
 * @param string $numPF 	-> le numéro de la facture ProFormat
 * @param string $txt 		-> le contenu du fichier RTF
 * @param string $l_fact 	-> la langue de la facture
 * @return string
 */
function remplaceMotclefsParValeur($numPF, $txt, $l_fact, $ed=false) {
    // Déterminer le nom du service en fonction de la langue
    $serviceName = "Service comptabilité";
    if("En" == $l_fact) {
        "Accounting Dept";
    }
    // Remplir le tableau de chaines à remplacer
    $tabRemplace = array(
        'Adresse'                 => array('§adresse§',                 '\\\'a7\loch\f39 \hich\f39 adresse\\\'a7'),
        'EnvoiFactureNomContact'  => array('§EnvoiFactureNomContact§',  '\\\'a7\loch\f39 \hich\f39 EnvoiFactureNomContact\\\'a7'),
        'DateDuJour'              => array('§DateDuJour§',              '\\\'a7\loch\f39 \hich\f39 DateDuJour\\\'a7'),
        'DateRapFacture'          => array('§DateRapFacture_3§',        '\\\'a7\loch\f0 \hich\f0 DateRapFacture_3\\\'a7'),
        'SocieteFact'             => array('§SociétéFact§',             '\\\'a7\loch\f39 \hich\f39 Soci\\\'e9\loch\f39 \hich\f39 t\\\'e9\loch\f39 \hich\f39 Fact\\\'a7'),
        'NdeFacture'              => array('§NdeFacture§',              '\\\'a7\loch\f0 \hich\f0 NdeFacture\\\'a7'),
        'SiteName'                => array('§?SiteName?§',              '\\\'a7\loch\f0 \hich\f0 ?SiteName?\\\'a7')
    );
    // Préparer la requete de récupération à jouer
    $query="
        SELECT
          EnvoiFactureNomContact,
          Facture.SociétéFact,
          Facture.adressefact1,
          Facture.adressefact2,
          Facture.adressefact3,
          Facture.VILLESFact,
          Facture.DateRapFacture_3,
          Facture.PaysFact,
          Facture.NdeFacture
        FROM
          Facture
          INNER JOIN " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
          ON Annonceurs.RefFiche=Facture.RefFiche
          INNER JOIN Facture_Multipaiement
          ON Facture_Multipaiement.NumPF = Facture.NumPF
          AND Facture_Multipaiement.NumEcheance = 1
        WHERE
          Facture.NumPF='".$numPF."';
    ";
    // Jouer la requete
    $requete = mysql_load_balanced_query($query);
    // Tester la validitée des résultats de la requete
    if($requete && mysql_num_rows($requete) == 0) {
        $outilFacture->sendFeedback(
          "Echec, la requete : \n".$query."\n n'a rien retournée",
          'logErreur',
          true
        );
        die('');
    }
    $ligne = mysql_fetch_assoc($requete);

    // Construire l'adresse en fonction des champs fournits
    $adressage = $ligne ['adressefact1'];
    if(!empty($ligne['adressefact2'])) {
        $adressage .= "\n" . $ligne['adressefact2'];
    }
    if(!empty($ligne['adressefact3'])) {
        $adressage .= "\n" . $ligne['adressefact3'];
    }
    $phrase = $serviceName . " \par " . $adressage . " \par " . $ligne['VILLESFact'] . " \par " . $ligne['PaysFact'];
    // Remplacer les autres occurences RTF par leurs correspondances
    // Adresse
    $txt=str_replace(
        $tabRemplace['Adresse'],
        $phrase,
        $txt
    );
    // Nom du contact
    $txt=str_replace(
        $tabRemplace['EnvoiFactureNomContact'] ,
        $ligne['EnvoiFactureNomContact'],
        $txt
    );
    // Date du jour
    $txt=str_replace(
        $tabRemplace['DateDuJour'],
        date("d/m/Y"),
        $txt
    );
    // Date de rapport facture
    $txt=str_replace(
        $tabRemplace['DateRapFacture'],
        dateFormat($ligne['DateRapFacture_3'], $l_fact, $ed),
        $txt
    );
    // Societe à facturer
    $txt=str_replace(
        $tabRemplace['SocieteFact'],
        $ligne['SociétéFact'],
        $txt
    );
    // Numéro de facture
    $txt=str_replace(
        $tabRemplace['NdeFacture'],
        $ligne['NdeFacture'],
        $txt
    );
    // Nom du portail
    $txt=str_replace(
        $tabRemplace['SiteName'],
        Application::getSiteLabel(),
        $txt
    );

    return $txt;
}
?>
