<?php
/**
* @theme Fiche Societe
* @theme Suppression d'une societe
*
* @param $s : ID de la societe à supprimer
*
* ICI on ne supprime que les entrées dans les tables
* c'est ailleurs qu'on fera le menage au niveau des fichiers plus utilisés
*
* Suppression dans les tables :
* -> 1. Contact (RefSociete) (di7)
* -> 2. AssoContactPays (RefContact de Contact) (di7)
* => 37. mailerror_demande (demID de Demande) (di7)
* -> 3. Demande (Societe) (di7)
* -> 4. ContactParDefaut (RefSociete) (di7)
* -> 5. InfosSociete (IDFiche) (di7)
* -> 7. PressContact (RefSociete) (di7)
* -> 9. ProdDetailRecap (IDSociete) (di7)
* -> 12. StatCoord (ID = idsociete) (di7)
* -> 13. StatProd (IDSociete) (di7)
* -> 16. StatSocieteRecap (IDSociete) (di7)
* -> 18. StatWeb (ID = IDsociete) (di7)
* -> 23. ProdDetail (RefProduit de Produit) (di5 / di7)
* -> 24a. IdpTextRewritingSource (productId de Produit) (di5 / di7)
* -> 24b. IdpTextRewritingHistory (productId de Produit) (di5 / di7)
* -> 24c. Produit (RefSociete) (di5 / di7)
* -> 25. ModifProduitStand (RefSociete)(di5)
* -> 26a. BusinessActionLogModifiedField
* -> 26b. BusinessActionLog
* -> 26c. Societe (ID) (di5 / di7)
* -> 27. ModifSocieteStand (ID) (di5)
* -> 28. AvalaibleGeolocByCompany
* -> 30. PDFDetails (IDPDF de PDF) (di7)
* -> 31. PDF (IDSociete) (di7)
* -> 32. Viste_XX (Societe) (XX = 2 derniers chiffres de l'id societe )(di7)
* -> 33. SocieteBilanMensuel (IDSociete) (di7)
* -> 34. SocieteBrokenLinks (RefSociete) (di7)
*/

if (!isset($SITE_ID)) {
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
	$s = (int)$argv[3];

	if(!isset($pas_suppr_soc) && isset($argv[4]) ){
		$pas_suppr_soc = $argv[4];
	}

	include '/home/dirind/www/' . $SITE_NAME . '/scripts/CronEnvironnement.php';
}

include '/home/dirind/www/' . $SITE_NAME . '/restricted/FicheSociete_TabLangues.php';
include_once '/home/dirind/www/' . $SITE_NAME . '/private/GestionLog.class.php';


// $pas_suppr_soc = 1 || true  => Ne pas supprimer toute la fiche société (que les produits en fait).
// $pas_suppr_soc = 0 || false => Supprimer toute la fiche société.

mysql_load_balanced_query('START TRANSACTION');

try {
    if (!isset($pas_suppr_soc)) {
        //2. Delete dans AssoContactPays
        $sql2 = "DELETE AssoContactPays.* FROM AssoContactPays INNER JOIN Contact ON AssoContactPays.RefContact = Contact.ID WHERE Contact.RefSociete = '".$s."'";
        $res2 = mysql_load_balanced_query($sql2, '', TRUE);
        if( !$pas_echo ) echo " <br> Delete dans AssoContactPays: ".$sql2." <br> ";
        flush();

        //1. DELETE dans Contact
        $sql1 = "DELETE FROM Contact WHERE RefSociete = '".$s."'";
        $res1 = mysql_load_balanced_query($sql1, '', TRUE);
        if( !$pas_echo ) echo " <br> Delete dans Contact: ".$sql1." <br>";
        flush();

        //13. Delete dans statProd
        $sql13 = "DELETE FROM StatProd WHERE IDSociete = '".$s."'";
        $res13 = mysql_load_balanced_query($sql13, '', TRUE);
        if( !$pas_echo ) echo " <br> Delete dans StatProd: ".$sql13." <br>";
        flush();
    }

    //24a. Delete Dans IdpTextRewritingSource
    $sql24 = "DELETE itrs FROM IdpTextRewritingSource itrs
                INNER JOIN Produit p ON p.ID = itrs.productId
                WHERE p.RefSociete = '".$s."'";
    $res24 = mysql_load_balanced_ALL_query($sql24, '', TRUE);
    if( !$pas_echo ) echo " <br> Delete dans IdpTextRewritingSource: ".$sql24." <br>";
    flush();

    //24b. Delete Dans IdpTextRewritingHistory
    $sql24 = "DELETE hitr FROM IdpTextRewritingHistory hitr
                INNER JOIN Produit p ON p.ID = hitr.productId
                WHERE p.RefSociete = '".$s."'";
    $res24 = mysql_load_balanced_ALL_query($sql24, '', TRUE);
    if( !$pas_echo ) echo " <br> Delete dans IdpTextRewritingHistory: ".$sql24." <br>";
    flush();

    //24c. Delete Dans ProductGroupOrder
    $sql24 = "DELETE pgo
              FROM ProductGroupOrder pgo
              INNER JOIN Produit p ON pgo.ProductID = p.ID
              WHERE p.RefSociete = '".$s."'";
    $res24 = mysql_load_balanced_ALL_query($sql24, '', TRUE);
    if( !$pas_echo ) echo " <br> Delete dans ProductGroupOrder: ".$sql24." <br>";
    flush();

    //24d. Delete Dans ProductSuggestion
    $sql24 = "DELETE ProductSuggestion
              FROM ProductSuggestion
              INNER JOIN Produit ON ProductSuggestion.productId = Produit.ID
              WHERE Produit.RefSociete = '".$s."'";
    $res24 = mysql_load_balanced_ALL_query($sql24, '', TRUE);
    if( !$pas_echo ) echo " <br> Delete dans ProductSuggestion: ".$sql24." <br>";
    flush();

    //24e. Delete Dans ProjectProduct
    $sql24 = "DELETE pp
              FROM ProjectProduct pp
              INNER JOIN Produit p ON pp.productId = p.ID
              WHERE p.RefSociete = '".$s."'";
    $res24 = mysql_load_balanced_ALL_query($sql24, '', TRUE);
    if( !$pas_echo ) echo " <br> Delete dans ProjectProduct: ".$sql24." <br>";
    flush();

    //24f. Delete Dans ProductPrice
    $sql24 = "DELETE pp
              FROM ProductPrice pp
              INNER JOIN Produit p ON pp.productId = p.ID
              WHERE p.RefSociete = '".$s."'";
    $res24 = mysql_load_balanced_ALL_query($sql24, '', TRUE);
    if( !$pas_echo ) echo " <br> Delete dans ProductPrice: ".$sql24." <br>";
    flush();

    //24g. Delete Dans produit
    $sql24 = "DELETE FROM Produit WHERE RefSociete = '".$s."'";
    $res24 = mysql_load_balanced_ALL_query($sql24, '', TRUE);
    if( !$pas_echo ) echo " <br> Delete dans produit: ".$sql24." <br>";
    flush();

    //on met le compteur nbProd à 0 sur access
    $sqlAnnonceurs = "UPDATE " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs SET NbDeProd = '0' WHERE RefFiche = '".$s."'";
    $resAnnonceurs = mysql_load_balanced_query($sqlAnnonceurs, '', TRUE);

    //25. Delete dans ModifProduitStand
    $sql25 = "DELETE FROM ModifProduitStand WHERE RefSociete = '".$s."'";
    $res25 = mysql_load_balanced_cache_query($sql25, '', TRUE);
    if( !$pas_echo ) echo " <br> Delete dans ModifProduitStand: ".$sql25." <br>";
    flush();

    if (!isset($pas_suppr_soc)) {

        // Delete dans RequestByBusinessSectorCounter
        $sql = "DELETE FROM RequestByBusinessSectorCounter WHERE companyId = '".$s."'";
        $res = mysql_load_balanced_cache_query($sql, '', TRUE);
        if( !$pas_echo ) echo " <br> Delete dans RequestByBusinessSectorCounter: ".$sql." <br>";
        flush();

        //$sql26c. Delete dans Societe
        $sql26c = "DELETE FROM Societe WHERE ID = '".$s."'";
        $sql26c = mysql_load_balanced_ALL_query($sql26c, '', TRUE);

        if( $sql26c ) {
            $log = new GestionLog();
            $log->init('SuppSoc/'.$s.'.log', 'Monthly');
            $log->write(date('d/m/Y H:i:s')."\n\t".'Suppression de la societe '.$s."\n");
        } else {
            $err = new GestionLog();
            $err->init('SuppSoc/'.$s.'.err', 'Monthly');
            $err->write(date('d/m/Y H:i:s')."\n".'Echec de la suppression de la societe '.$s."\n".'ERROR '.mysql_errno().' : '.mysql_error()."\n".$sql26c."\n\n");
            echo " <br> Delete dans Societe: ".$sql26c." <br>";
        }
        if(!$pas_echo) echo '<br/>Suppression de la societe '.$s."<br/>\n";
        flush();

        //27. Delete dans ModifSocieteStand
        $sql27 = "DELETE FROM ModifSocieteStand WHERE ID = '".$s."'";
        $res27 = mysql_load_balanced_cache_query($sql27, '', TRUE);
        if( !$pas_echo ) echo " <br> Delete dans ModifSocieteStand: ".$sql27." <br>";
        flush();

        //28. Delete dans AvalaibleGeolocByCompany
        $sql28 = "DELETE FROM AvailableGeolocByCompany WHERE companyId = '".$s."'";
        $res28 = mysql_load_balanced_cache_query($sql28, '', TRUE);
        if( !$pas_echo ) echo " <br> Delete dans AvalaibleGeolocByCompany: ".$sql28." <br>";
        flush();

        //30. Delete dans PDFDetails
        $sql30 = "DELETE PDFDetails.* FROM PDFDetails INNER JOIN PDF ON PDFDetails.IDPDF = PDF.ID WHERE PDF.IDSociete = '".$s."'";
        $res30 = mysql_load_balanced_query($sql30, '', TRUE);
        if( !$pas_echo ) echo " <br> Delete dans PDFDeatils : ".$sql30." <br>";
        flush();

        //31. Delete dans PDF
        $sql31 = "DELETE FROM PDF WHERE IDSociete = '".$s."'";
        $res31 = mysql_load_balanced_query($sql31, '', TRUE);
        if( !$pas_echo ) echo " <br> Delete dans PDF : ".$sql31." <br>";
        flush();

        //33. Delete Dans SocieteBilanMensuel
        $sql33 = "DELETE FROM SocieteBilanMensuel WHERE IDSociete = '".$s."'";
        $res33 = mysql_load_balanced_query($sql33, '', TRUE);
        if( !$pas_echo ) echo " <br> Delete dans SocieteBilanMensuel : ".$sql33." <br>";
        flush();

        //34. Delete dans SocieteBrokenLinks
        $sql34 = "DELETE FROM SocieteBrokenLinks WHERE RefSociete = '".$s."'";
        $res34 = mysql_load_balanced_query($sql34, '', TRUE);
        if( !$pas_echo ) echo " <br> Delete dans SocieteBrokenLinks : ".$sql34." <br>";
        flush();
    }

        if( !$pas_echo ) { ?>
            <SCRIPT language="javascript">
                window.close();
            </SCRIPT>
    <?php
        } else {
            echo "Fiche Société ".$s." supprimée";
        }
        mysql_load_balanced_query('COMMIT');
} catch (Exception $ex) {
    $logManager = Application::getLogManagerInstance();
    $logManager->logAndSendEmail(LogLevels::ERROR, $ex->getMessage().' ERROR '.mysql_errno().' : '.mysql_error());
    mysql_load_balanced_query('ROLLBACK');
}



?>
