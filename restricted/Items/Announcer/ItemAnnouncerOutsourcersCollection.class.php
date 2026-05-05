<?php
include_once(Application::getPathBeginning() . '/restricted/Items/Abstract/AbstractItemCollection.class.php');
include_once(Application::getPathBeginning() . '/restricted/listeOutSourceursRequete.inc.php');
include_once(Application::getPathBeginning() . '/restricted/Items/Announcer/ItemAnnouncer.class.php');
include_once(Application::getPathBeginning() . '/restricted/Items/Cat/ItemCatCollection.class.php');

/**
 * @author Pop-dev-7
 * @addtotheme ItemAnnouncerOutsourcersCollection
 */
class ItemAnnouncerOutsourcersCollection extends AbstractItemCollection
{

    /**
     *
     * load the IDs of all announcers whose association with outsoucers has expired
     *
     * 	@return true on success, mysql error info on failure
     *
     * THIS METHOD IS NO MORE USED !
     * We have decided to rebuild outsourcer asso for each announcer
     * (Ticket #4713  Modify outsourcers association rules)
     */
    public function getAnnouncersNeedingOutsourcerRemoval() {
        $sql = "
				SELECT
					a.RefFiche
				FROM
					" . $this->getOutsourcersContentInterfaceFromSQL() . "
				WHERE
					NOT (" . $this->getOutsourcersContentInterfaceFromWhereSQL() . ")
					AND (l.IdSignatureVE is NOT NULL )
				GROUP BY a.RefFiche
				";

        $res = self::query($sql);
        while ($row = mysql_fetch_assoc($res)) {
            $this->addItem(new ItemAnnouncer($row));
        }
        return true;
    }

    /**
     * allow you to remove the associations for all IDs loaded
     * @return true on success, mysql error info on failure
     *
     * THIS METHOD IS NO MORE USED !
     * We have decided to rebuild outsourcer asso for each announcer
     * (Ticket #4713  Modify outsourcers association rules)
     */
    public function removeOutsourcers() {
        global $SITE_ID;
        $IDs = array_keys($this->getItems());
        $in = implode(",", $IDs);

        $sql = "DELETE FROM AssoAnnonceursSignatureVE  WHERE idAnnonceurs IN (" . $in . ")";
        $res = self::query($sql);
        return (true);
    }

    /**
     * remove the associations for ALL annouceurs
     * Ticket #4713  Modify outsourcers association rules)
     *
     * @return true on success, mysql error info on failure
     */
    public function removeAllOutsourcers() {
        $sql = "DELETE FROM AssoAnnonceursSignatureVE";
        $res = self::query($sql);
        return ($res);
    }

	/**
	 * Retourne la requete concernant les Contenu (outsourcingWorkType = Contenu)
		- Fiche online (publicationWeb = -1)
		- ET DerniereMAJContenu est plus récente que 01/01/2010
		- ET au moins 1 service pas OK, cad :
		o    Nombre de IDPLienEn < NbDeProd ET (ServiceImpossibleIDPLien nulle OU supérieure à 1 an)
		- ET fiche pas en cours de modification par ON/STAG/COMMERCIAL/CLIENT
		- On trie par StatuCom (Abonné > Essai > EssaiPayant > Dégradé > DégradéDefinitif)
		- Type de travail affiché sera "Contenu"
	*/
	protected function getOutsourcersContentInterfaceQuery_Contenu($filters) {

        $query = "SELECT
						" . $this->getOutsourcersContentInterfaceSelectClauseSQL() . ",
				        DATE_FORMAT(a.DerniereMAJContenu,'%Y-%m-%d') AS MAJ,
				        'Contenu' as outsourcingWorkType
					FROM
						"  . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs a
					LEFT JOIN " . Application::getSiteId() . ".Cat ON a.CatDefSite = Cat.ID
				    LEFT JOIN " . Application::getSiteId() . ".ModifProduitStand MPS ON a.RefFiche=MPS.RefSociete
				    LEFT JOIN " . Application::getSiteId() . ".ModifSocieteStand MSS ON a.RefFiche=MSS.ID
				    INNER JOIN " . Application::getSiteId() . ".Societe s ON a.RefFiche = s.ID
				    LEFT JOIN " . Application::getSiteId() . ".AssoAnnonceursSignatureVE l ON a.RefFiche = l.IdAnnonceurs
					LEFT JOIN " . Application::getSiteId() . ".OutsourcersConsolidatedData ocd ON a.RefFiche = ocd.AnnouncerID
					WHERE
					MPS.ID is NULL
					AND MSS.ID is NULL
					AND a.PublicationWeb = '-1'
					AND a.DerniereMAJContenu > '2010-01-01 00:00:00'
					AND (
							a.NbDeIDP < (0.95 * a.NbDeProd) AND
							(
								a.ServiceImpossibleIDPLien IS NULL
								OR a.ServiceImpossibleIDPLien = \"0000-00-00 00:00:00\"
								OR DATE_ADD( a.ServiceImpossibleIDPLien, INTERVAL 1 YEAR) < CURDATE()
							)
						)
						" . $filters['OutSourceur'] . "
						" . $filters['StatuCom'] . "
						" . $filters['StatuTech'] . "
						" . $filters['AssoTech'] . "
						" . $filters['CatDefSite'] . "
						" . $filters['Dossier'] . "
						" . $filters['IVPN'] . "
			   		GROUP BY a.RefFiche
			   		ORDER BY FIELD(a.StatuCom, 'Abonné', 'Essai', 'EssaiPayant', 'Dégradé', 'DégradéDéfinitif')
			   		";
        return $query;
    }

    /**
     * Retourne la requete concernant les Crea et les MAJ manuelles( à Outsourcer) (outsourcingWorkType = Créa, MAJ2010 ou MAJ2011)
      - Fiche dont le statuTech est "A outsourcer"
      - ET HistoDemandeMAJ.date plus récente que date de dernière validation en profil STAG (DateClient ?)
      - On trie par HistoDemandeMAJ.Prioritaire (Y > N) puis HistoDemandeMAJ.date croissante (à l'intérieur de chaque groupe)
      - Si NbdeProd = 0, type de travail affiché sera Créa
      - Si NbdeProd > 0 ET MAJ2010=0, type de travail affiché sera "MAJ2010"
      - Si NbdeProd > 0 ET MAJ2010=1, type de travail affiché sera "MAJ2011"

      ET HistoDemandeMAJ.date EXISTE ET (plus récente que date de dernière validation en profil STAG OU pas de modif en cours)
     */
    protected function getOutsourcersContentQuery_CreaMAjManuel($filters) {
        $query = "SELECT
                        " . $this->getOutsourcersContentInterfaceSelectClauseSQL() . ",
                        DATE_FORMAT(a.DerniereMAJContenu,'%Y-%m-%d') AS MAJ,
                        IF(a.NbDeProd > 0, IF(a.MAJ2010=1,'MAJ','MAJ Full'),'Créa') as outsourcingWorkType
                    FROM
                        "  . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs a
                    INNER JOIN " . Application::getSiteId() . ".Cat ON a.CatDefSite = Cat.ID
                    LEFT JOIN "  . Application::getContextBean()->getPrefixDatabaseData() . ".HistoDemandeMAJ h ON a.RefFiche=h.RefFiche AND (a.DerniereMAJContenu IS NULL OR h.date > a.DerniereMAJContenu)
                    LEFT JOIN " . Application::getSiteId() . ".ModifProduitStand MPS ON a.RefFiche=MPS.RefSociete
                    LEFT JOIN " . Application::getSiteId() . ".ModifSocieteStand MSS ON a.RefFiche=MSS.ID
                    INNER JOIN " . Application::getSiteId() . ".Societe s ON a.RefFiche = s.ID
                    LEFT JOIN " . Application::getSiteId() . ".AssoAnnonceursSignatureVE l ON a.RefFiche = l.IdAnnonceurs
                    LEFT JOIN " . Application::getSiteId() . ".OutsourcersConsolidatedData ocd ON a.RefFiche = ocd.AnnouncerID
                    WHERE a.StatuTech = 'A outsourcer'
                        AND h.date IS NOT NULL
                        AND MPS.ID is NULL
                        AND MSS.ID is NULL
                        AND (
                                (a.StatuCom IS NULL OR a.StatuCom <> 'Retiré')
                                OR
                                (a.StatuCom = 'Retiré' AND a.dossier IS NOT NULL AND a.dossier <> '')
                            )
                        " . $filters['OutSourceur'] . "
                        " . $filters['StatuCom'] . "
                        " . $filters['StatuTech'] . "
                        " . $filters['AssoTech'] . "
                        " . $filters['CatDefSite'] . "
                        " . $filters['Dossier'] . "
                        " . $filters['IVPN'] . "
                    GROUP BY a.RefFiche
                    ORDER BY FIELD(h.Prioritaire,'Y','N'), h.date ASC
                    ";
        return $query;
    }

    /**
     * Retourne la requete concernant les MAJ Retiré
     */
    protected function getOutsourcersContentInterfaceQuery_MajRetired($filters) {
        $query = "SELECT
                    " . $this->getOutsourcersContentInterfaceSelectClauseSQL() . ",
                        DATE_FORMAT(a.DerniereMAJContenu,'%Y-%m-%d') AS MAJ,
                        IF(a.NbDeProd > 0, IF(a.MAJ2010=1,'MAJ','MAJ Full'),'Créa') as outsourcingWorkType
                    FROM
                        "  . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs a
                    INNER JOIN " . Application::getSiteId() . ".Cat ON a.CatDefSite = Cat.ID
                    LEFT JOIN "  . Application::getContextBean()->getPrefixDatabaseData() . ".HistoDemandeMAJ h ON a.RefFiche=h.RefFiche AND (a.DerniereMAJContenu IS NULL OR h.date > a.DerniereMAJContenu)
                    LEFT JOIN " . Application::getSiteId() . ".ModifProduitStand MPS ON a.RefFiche=MPS.RefSociete
                    LEFT JOIN " . Application::getSiteId() . ".ModifSocieteStand MSS ON a.RefFiche=MSS.ID
                    INNER JOIN " . Application::getSiteId() . ".Societe s ON a.RefFiche = s.ID
                    LEFT JOIN " . Application::getSiteId() . ".AssoAnnonceursSignatureVE l ON a.RefFiche = l.IdAnnonceurs
                    LEFT JOIN " . Application::getSiteId() . ".OutsourcersConsolidatedData ocd ON a.RefFiche = ocd.AnnouncerID
                    WHERE a.StatuTech = 'A outsourcer'
                        AND h.date IS NOT NULL
                        AND MPS.ID is NULL
                        AND MSS.ID is NULL
                        AND IF(a.NbDeProd > 0,IF(a.MAJ2010=1,'MAJ','MAJ Full'),'Créa') <> 'Créa'
                        AND a.StatuCom = 'Retiré' AND (a.dossier is NULL OR a.dossier = '')
                        " . $filters['OutSourceur'] . "
                        " . $filters['StatuCom'] . "
                        " . $filters['StatuTech'] . "
                        " . $filters['AssoTech'] . "
                        " . $filters['CatDefSite'] . "
                        " . $filters['Dossier'] . "
                        " . $filters['IVPN'] . "
                    GROUP BY a.RefFiche
                    ORDER BY FIELD(a.SocPrioritaire,'I','V','P','N'), h.date ASC
                    ";
        return $query;
    }

    /**
     * Retourne la requete concernant les Crea (outsourcingWorkType = Créa, MAJ2010 ou MAJ2011) pour les outsourceurs secondaire.
      - Fiche dont le statuTech est "A outsourcer"
      - ET HistoDemandeMAJ.date plus récente que date de dernière validation en profil STAG (DateClient ?)
      - On trie par HistoDemandeMAJ.Prioritaire (Y > N) puis HistoDemandeMAJ.date croissante (à l'intérieur de chaque groupe)
      - Si NbdeProd = 0, type de travail affiché sera Créa
      - Si NbdeProd > 0 ET MAJ2010=0, type de travail affiché sera "MAJ2010"
      - Si NbdeProd > 0 ET MAJ2010=1, type de travail affiché sera "MAJ2011"

      ET HistoDemandeMAJ.date EXISTE ET (plus récente que date de dernière validation en profil STAG OU pas de modif en cours)
     */
    protected function getOutsourcersContentInterfaceQuery_CreaS($filters) {
        if ('1' == $_GET['interfaceAdmin']) {
            $flagMaj = "IF(a.NbDeProd > 0, IF(a.MAJ2010=1,'MAJ Scdr','MAJ Full Scdr'),'Créa Scdr')";
        } else {
            $flagMaj = "IF(a.NbDeProd > 0, IF(a.MAJ2010=1,'MAJ','MAJ Full'),'Créa')";
        }

        $query = "SELECT
                        " . $this->getOutsourcersContentInterfaceSelectClauseSQL() . ",
                        DATE_FORMAT(a.DerniereMAJContenu,'%Y-%m-%d') AS MAJ," .
                $flagMaj . " as outsourcingWorkType,
                        Cat.IdSignatureVEParDefaut
                        FROM
                            "  . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs a
                        INNER JOIN " . Application::getSiteId() . ".Cat ON a.CatDefSite = Cat.ID
                        LEFT JOIN "  . Application::getContextBean()->getPrefixDatabaseData() . ".HistoDemandeMAJ h ON a.RefFiche=h.RefFiche AND (a.DerniereMAJContenu IS NULL OR h.date > a.DerniereMAJContenu)
                        LEFT JOIN " . Application::getSiteId() . ".ModifProduitStand MPS ON a.RefFiche=MPS.RefSociete
                        LEFT JOIN " . Application::getSiteId() . ".ModifSocieteStand MSS ON a.RefFiche=MSS.ID
                        INNER JOIN " . Application::getSiteId() . ".Societe s ON a.RefFiche = s.ID
                        LEFT JOIN " . Application::getSiteId() . ".AssoAnnonceursSignatureVE l ON a.RefFiche = l.IdAnnonceurs
                        LEFT JOIN " . Application::getSiteId() . ".OutsourcersConsolidatedData ocd ON a.RefFiche = ocd.AnnouncerID
                        WHERE a.StatuTech = 'A outsourcer'
                            AND h.date IS NOT NULL
                            AND MPS.ID is NULL
                            AND MSS.ID is NULL
                            " . $filters['OutSourceurSecondaire'] . "
                            " . $filters['StatuCom'] . "
                            " . $filters['StatuTech'] . "
                            " . $filters['AssoTech'] . "
                            " . $filters['CatDefSite'] . "
                            " . $filters['Dossier'] . "
                            " . $filters['IVPN'] . "
                        GROUP BY a.RefFiche
                        ORDER BY FIELD(h.Prioritaire,'Y','N'), h.date ASC";
        return $query;
    }

    /**
     * Retourne la requete concernant les MAJ (outsourcingWorkType = MAJ2010 ou MAJ2011)
      - Fiche online (publicationWeb = -1)
      - ET statuTech = "------"
      - ET (SocPrioritaire = I ET DerniereMAJContenu antérieure à 6 mois) OU (SocPrioritaire = V ET DerniereMAJContenu antérieure à 9 mois) OU (SocPrioritaire = P ET DerniereMAJContenu antérieure à 12 mois) OU (SocPrioritaire = N ET DerniereMAJContenu antérieure à 24 mois)
      - On trie par SocPrioritaire (I > V > P > N) puis par DerniereMAJContenu croissante (à l'intérieur de chaque groupe)
      - MAJ2010=0, type de travail affiché sera "MAJ2010"
      - MAJ2010=1, type de travail affiché sera "MAJ2011"
     */
    protected function getOutsourcersContentInterfaceQuery_MAJ($filters, $NFileNbMonths = NULL) {

        if ($NFileNbMonths === NULL) {
            $NFileNbMonths = 24;
        }
        $NFileNbMonths = intval($NFileNbMonths);
        if (!($NFileNbMonths > 0)) {
            $NFileNbMonths = 24;
        }

        $query = "SELECT
                        " . $this->getOutsourcersContentInterfaceSelectClauseSQL() . ",
                            DATE_FORMAT(a.DerniereMAJContenu,'%Y-%m-%d') AS MAJ,
                            IF(a.MAJ2010=1,'MAJ','MAJ Full') as outsourcingWorkType
                    FROM
                        "  . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs a
                    INNER JOIN " . Application::getSiteId() . ".Cat ON a.CatDefSite = Cat.ID
                    INNER JOIN " . Application::getSiteId() . ".Societe s ON a.RefFiche = s.ID
                    LEFT JOIN " . Application::getSiteId() . ".ModifProduitStand MPS ON a.RefFiche=MPS.RefSociete
                    LEFT JOIN " . Application::getSiteId() . ".ModifSocieteStand MSS ON a.RefFiche=MSS.ID
                    LEFT JOIN " . Application::getSiteId() . ".AssoAnnonceursSignatureVE l ON a.RefFiche = l.IdAnnonceurs
                    LEFT JOIN " . Application::getSiteId() . ".OutsourcersConsolidatedData ocd ON a.RefFiche = ocd.AnnouncerID
                    WHERE
                        MPS.ID is NULL
                        AND MSS.ID is NULL
                        AND a.PublicationWeb = '-1'
                        AND a.ExclusMAJAutomatique = '0'
                        AND a.StatuTech = '------'
                        AND (
                                (a.SocPrioritaire = 'I' AND DATE_ADD( a.DerniereMAJContenu, INTERVAL 11 MONTH ) < CURDATE() )
                                OR (a.SocPrioritaire = 'V' AND DATE_ADD( a.DerniereMAJContenu, INTERVAL 11 MONTH ) < CURDATE() )
                                OR (a.SocPrioritaire = 'P' AND DATE_ADD( a.DerniereMAJContenu, INTERVAL 1 YEAR ) < CURDATE() )
                                OR (a.SocPrioritaire = 'N' AND DATE_ADD( a.DerniereMAJContenu, INTERVAL " . $NFileNbMonths . " MONTH ) < CURDATE() )
                            )
                        AND (
                                (a.StatuCom IN ('Abonné','EssaiPayant','Essai') AND a.SocPrioritaire IN ('P','N'))
                                OR
                                (a.SocPrioritaire IN ('I','V'))
                            )
                        " . $filters['OutSourceur'] . "
                        " . $filters['StatuCom'] . "
                        " . $filters['StatuTech'] . "
                        " . $filters['AssoTech'] . "
                        " . $filters['CatDefSite'] . "
                        " . $filters['Dossier'] . "
                        " . $filters['IVPN'] . "
                    GROUP BY a.RefFiche
                    ORDER BY
                        FIELD(a.SocPrioritaire,'I','V','P','N'),
                        FIELD(a.StatuCom,'Abonné','EssaiPayant','Essai','Dégradé', 'DégradéDéfinitif', 'Abandon', 'Retiré', '---'),
                        a.DerniereMAJContenu ASC";

        return $query;
    }

    /**
     * Retourne la requete concernant les MAJ (outsourcingWorkType = MAJ2010 ou MAJ2011) pour l'oursourceur secondaire
      - Fiche online (publicationWeb = -1)
      - ET StatuTech = '------'
      - ET (SocPrioritaire = I ET DerniereMAJContenu antérieure à 6 mois) OU (SocPrioritaire = V ET DerniereMAJContenu antérieure à 9 mois) OU (SocPrioritaire = P ET DerniereMAJContenu antérieure à 12 mois) OU (SocPrioritaire = N ET DerniereMAJContenu antérieure à 24 mois)
      - On trie par SocPrioritaire (I > V > P > N) puis par DerniereMAJContenu croissante (à l'intérieur de chaque groupe)
      - MAJ2010=0, type de travail affiché sera "MAJ2010"
      - MAJ2010=1, type de travail affiché sera "MAJ2011"
     */
    protected function getOutsourcersContentInterfaceQuery_MAJS($filters, $NFileNbMonths = NULL) {

        if ($NFileNbMonths === NULL) {
            $NFileNbMonths = 24;
        }
        $NFileNbMonths = intval($NFileNbMonths);
        if (!($NFileNbMonths > 0)) {
            $NFileNbMonths = 24;
        }

        if ('1' == $_GET['interfaceAdmin']) {
            $flagMaj = "IF(a.MAJ2010=1,'MAJ Scdr','MAJ Scdr Full')";
        } else {
            $flagMaj = "IF(a.MAJ2010=1,'MAJ','MAJ Full')";
        }

        $query = "SELECT
                                " . $this->getOutsourcersContentInterfaceSelectClauseSQL() . ",
                        DATE_FORMAT(a.DerniereMAJContenu,'%Y-%m-%d') AS MAJ,
                        " . $flagMaj . " as outsourcingWorkType,
                        '1' as Priority,
        Cat.IdSignatureVEParDefaut
                        FROM
                                "  . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs a
                    INNER JOIN " . Application::getSiteId() . ".Cat ON a.CatDefSite = Cat.ID
                    INNER JOIN " . Application::getSiteId() . ".Societe s ON a.RefFiche = s.ID
                    LEFT JOIN " . Application::getSiteId() . ".ModifProduitStand MPS ON a.RefFiche=MPS.RefSociete
                    LEFT JOIN " . Application::getSiteId() . ".ModifSocieteStand MSS ON a.RefFiche=MSS.ID
                    LEFT JOIN " . Application::getSiteId() . ".AssoAnnonceursSignatureVE l ON a.RefFiche = l.IdAnnonceurs
                        LEFT JOIN " . Application::getSiteId() . ".OutsourcersConsolidatedData ocd ON a.RefFiche = ocd.AnnouncerID
                        WHERE
                        MPS.ID is NULL
                        AND MSS.ID is NULL
                        AND a.PublicationWeb = '-1'
                        AND a.StatuTech = '------'
                        AND a.ExclusMAJAutomatique = '0'
                        AND (
                                        (a.SocPrioritaire = 'I' AND DATE_ADD( a.DerniereMAJContenu, INTERVAL 11 MONTH ) < CURDATE() )
                                        OR (a.SocPrioritaire = 'V' AND DATE_ADD( a.DerniereMAJContenu, INTERVAL 11 MONTH ) < CURDATE() )
                                        OR (a.SocPrioritaire = 'P' AND DATE_ADD( a.DerniereMAJContenu, INTERVAL 1 YEAR ) < CURDATE() )
                                        OR (a.SocPrioritaire = 'N' AND DATE_ADD( a.DerniereMAJContenu, INTERVAL " . $NFileNbMonths . " MONTH ) < CURDATE() )
        )
                                " . $filters['OutSourceurSecondaire'] . "
                                " . $filters['StatuCom'] . "
                                " . $filters['StatuTech'] . "
                                " . $filters['AssoTech'] . "
                                " . $filters['CatDefSite'] . "
                                " . $filters['Dossier'] . "
                                " . $filters['IVPN'] . "
                        GROUP BY
                                a.RefFiche
                        ORDER BY
                                FIELD(a.SocPrioritaire,'I','V','P','N'),
                                FIELD(a.StatuCom,'Abonné','EssaiPayant','Essai','Dégradé', 'DégradéDéfinitif', 'Abandon', 'Retiré', '---'),
                                a.DerniereMAJContenu ASC
                        ";
        return $query;
    }

    /**
     * Retourne la requete concernant les MAJ P et N degradé et degradé_definitif
     */
    protected function getOutsourcersContentInterfaceQuery_MAJDegradePN($filters, $NFileNbMonths = NULL) {

        if ($NFileNbMonths === NULL) {
            $NFileNbMonths = 24;
        }
        $NFileNbMonths = intval($NFileNbMonths);
        if (!($NFileNbMonths > 0)) {
            $NFileNbMonths = 24;
        }

        $query = "SELECT
                        " . $this->getOutsourcersContentInterfaceSelectClauseSQL() . ",
                            DATE_FORMAT(a.DerniereMAJContenu,'%Y-%m-%d') AS MAJ,
                            IF(a.MAJ2010=1,'MAJ','MAJ Full') as outsourcingWorkType
                    FROM
                        "  . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs a
                    INNER JOIN " . Application::getSiteId() . ".Cat ON a.CatDefSite = Cat.ID
                    INNER JOIN " . Application::getSiteId() . ".Societe s ON a.RefFiche = s.ID
                    LEFT JOIN " . Application::getSiteId() . ".ModifProduitStand MPS ON a.RefFiche=MPS.RefSociete
                    LEFT JOIN " . Application::getSiteId() . ".ModifSocieteStand MSS ON a.RefFiche=MSS.ID
                    LEFT JOIN " . Application::getSiteId() . ".AssoAnnonceursSignatureVE l ON a.RefFiche = l.IdAnnonceurs
                    LEFT JOIN " . Application::getSiteId() . ".OutsourcersConsolidatedData ocd ON a.RefFiche = ocd.AnnouncerID
                    LEFT JOIN " . Application::getSiteId() . ".DS_CompanyConfiguration companyConfiguration on a.RefFiche = companyConfiguration.idCompany
                    LEFT JOIN " . Application::getSiteId() . ".DS_SiteConf sc on companyConfiguration.clientId = sc.clientId
                    WHERE
                        MPS.ID is NULL
                        AND MSS.ID is NULL
                        AND a.PublicationWeb = '-1'
                        AND a.ExclusMAJAutomatique = '0'
                        AND a.StatuTech = '------'
                        AND (
                                (a.SocPrioritaire = 'I' AND DATE_ADD( a.DerniereMAJContenu, INTERVAL 6 MONTH ) < CURDATE() )
                                OR (a.SocPrioritaire = 'V' AND DATE_ADD( a.DerniereMAJContenu, INTERVAL 9 MONTH ) < CURDATE() )
                                OR (a.SocPrioritaire = 'P' AND DATE_ADD( a.DerniereMAJContenu, INTERVAL 1 YEAR ) < CURDATE() )
                                OR (a.SocPrioritaire = 'N' AND DATE_ADD( a.DerniereMAJContenu, INTERVAL " . $NFileNbMonths . " MONTH ) < CURDATE() )
                            )
                        AND a.SocPrioritaire IN ('P','N')
                        AND a.StatuCom IN ('Dégradé', 'DégradéDéfinitif')
                        " . $filters['OutSourceur'] . "
                        " . $filters['StatuCom'] . "
                        " . $filters['StatuTech'] . "
                        " . $filters['AssoTech'] . "
                        " . $filters['CatDefSite'] . "
                        " . $filters['Dossier'] . "
                        " . $filters['IVPN'] . "
                    GROUP BY a.RefFiche
                    ORDER BY
                        FIELD(sc.state, 'subscribed') DESC,
                        FIELD(a.SocPrioritaire,'p','N'),
                        FIELD(a.StatuCom,'Dégradé', 'DégradéDéfinitif'),
                        a.DerniereMAJContenu ASC";
        return $query;
    }

    public function loadAnnouncersNeedingOutsourcing(&$resultingDataRows, &$extradedData, $where, $orderBy, $filterOnWorkType, $pageActuelle = false, $resultPerPage = false, $NFileNbMonths = NULL) {
        global $SITE_LABEL, $SITE_ID;

        $itemCol = new ItemCatCollection();
        $itemCol->loadAllCategories();

        $listQuery = array();

        /**
         * If there is a filter on work type, we can skip some parts of the main query
         * Example : Contenu filter will execute only getOutsourcersContentInterfaceQuery_Contenu query, MAJ2010 filter will need both Crea and AMJ queries
         */
        if (empty($filterOnWorkType) || $filterOnWorkType == 'Contenu') {
            $listQuery['Contenu'] = $this->getOutsourcersContentInterfaceQuery_Contenu($where);
        }
        if ($filterOnWorkType != 'Contenu') {
            $listQuery['Crea'] = $this->getOutsourcersContentQuery_CreaMAjManuel($where);
            $listQuery['CreaS'] = $this->getOutsourcersContentInterfaceQuery_CreaS($where);
            if ($filterOnWorkType != 'Créa') {
                $listQuery['MAJ'] = $this->getOutsourcersContentInterfaceQuery_MAJ($where, $NFileNbMonths);
                // On ajoute les fiches ['MAJS'], de type N, où l'outsourceur est nommé comme secondaire.
                $listQuery['MAJS'] = $this->getOutsourcersContentInterfaceQuery_MAJS($where, $NFileNbMonths);
                $listQuery['MAJRetired'] = $this->getOutsourcersContentInterfaceQuery_MajRetired($where);
                $listQuery['MAJDegradePN'] = $this->getOutsourcersContentInterfaceQuery_MAJDegradePN($where, $NFileNbMonths);
            }
        }

        $listResultSorted = array();
        $listResultSortedMaj = array();
        if (empty($filterOnWorkType) || $filterOnWorkType == 'Contenu') {
            $res = mysql_load_balanced_query($listQuery['Contenu']);
            while ($ligne = mysql_fetch_assoc($res)) {
                $listResultSorted[] = $ligne;
            }
        }
        if (empty($filterOnWorkType) || $filterOnWorkType == 'Créa' || $filterOnWorkType == 'MAJ Full' || $filterOnWorkType == 'MAJ') {
            $res = mysql_load_balanced_query($listQuery['Crea']);
            while ($ligne = mysql_fetch_assoc($res)) {
                $listResultSorted[] = $ligne;
            }
        }
        if (empty($filterOnWorkType) || $filterOnWorkType == 'MAJ Full' || $filterOnWorkType == 'MAJ') {
            $res = mysql_load_balanced_query($listQuery['MAJ']);
            if ($res) {
                while ($ligne = mysql_fetch_assoc($res)) {
                    $listResultSorted[] = $ligne;
                }
            }
        }
        if (empty($filterOnWorkType) || $filterOnWorkType === 'Créa' || $filterOnWorkType === 'MAJ Full' || $filterOnWorkType === 'MAJ') {
            $res = mysql_load_balanced_query($listQuery['MAJRetired']);
            if ($res) {
                while ($ligne = mysql_fetch_assoc($res)) {
                    $listResultSorted[] = $ligne;
                }
            }
        }

        if (empty($filterOnWorkType) || $filterOnWorkType === 'Créa' || $filterOnWorkType === 'MAJ Full' || $filterOnWorkType === 'MAJ') {
            $res = mysql_load_balanced_query($listQuery['MAJDegradePN']);
            if ($res) {
                while ($ligne = mysql_fetch_assoc($res)) {
                    $listResultSorted[] = $ligne;
                }
            }
        }

        if (empty($filterOnWorkType) || $filterOnWorkType == 'Créa' || $filterOnWorkType == 'MAJ') {
            // Initialisation du compteur de fiche des outsourceurs principaux.
            $arrPrimaryOutsourceurNbFiche = array();

            // On récupère les Créa de l'outsourceur secondaire.
            $res = mysql_load_balanced_query($listQuery['CreaS']);
            if ($res) {
                // On ne prend qu'à partir de la 16ème fiche de l'outsourceur principal.
                while ($ligne = mysql_fetch_assoc($res)) {
                    // On initialise le compteur de fiche de l'outsourceur principal.
                    if (FALSE === isset($arrPrimaryOutsourceurNbFiche[$ligne['IdSignatureVEParDefaut']])) {
                        $arrPrimaryOutsourceurNbFiche[$ligne['IdSignatureVEParDefaut']] = 0;
                    }

                    $arrPrimaryOutsourceurNbFiche[$ligne['IdSignatureVEParDefaut']] ++;
                    // Tant que l'on est sur les 15 premières fiches de l'outsourceur principal, on saute la ligne.
                    if ($arrPrimaryOutsourceurNbFiche[$ligne['IdSignatureVEParDefaut']] <= 15) {
                        continue;
                    }

                    if ('1' == $_GET['interfaceAdmin']) {
                        $listResultSortedMaj[] = $ligne;
                    } else {
                        $listResultSorted[] = $ligne;
                    }
                }
            }

            // On récupère les MAJ de l'outsourceur secondaire.
            $res = mysql_load_balanced_query($listQuery['MAJS']);
            if ($res) {
                // On ne prend qu'à partir de la 16ème fiche de l'outsourceur principal.
                while ($ligne = mysql_fetch_assoc($res)) {
                    // On initialise le compteur de fiche de l'outsourceur principal.
                    if (FALSE === isset($arrPrimaryOutsourceurNbFiche[$ligne['IdSignatureVEParDefaut']])) {
                        $arrPrimaryOutsourceurNbFiche[$ligne['IdSignatureVEParDefaut']] = 0;
                    }

                    $arrPrimaryOutsourceurNbFiche[$ligne['IdSignatureVEParDefaut']] ++;
                    // Tant que l'on est sur les 15 premières fiches de l'outsourceur principal, on saute la ligne.
                    if ($arrPrimaryOutsourceurNbFiche[$ligne['IdSignatureVEParDefaut']] <= 15) {
                        continue;
                    }

                    if ('1' == $_GET['interfaceAdmin']) {
                        $listResultSortedMaj[] = $ligne;
                    } else {
                        $listResultSorted[] = $ligne;
                    }
                }
   			}
		}

		/**
		 * We had to change order by behavior by sorting results in PHP instead of SQL because of the UNION MySQL behavior (no order in sub queries when UNION is used)
		 * So we check for ordering variable, and construct an ordering array to be able to use array_multisort on the final result.
		 */
		if( !empty( $orderBy ) ) {
			$tmp=explode(' ',$orderBy );
			$orderBy_Field= $tmp[0];
			if( isset($tmp[1]) && $tmp[1] == 'DESC' )
				$orderBy_Flag= SORT_DESC;
            else
                $orderBy_Flag = SORT_ASC;
			$orderColumn = array();
		}
		 foreach( $listResultSorted as $key => $ligne ) { //while($ligne = mysql_fetch_assoc($res)) {
			$itemCatInfo    	  = $itemCol->getItemByUniqueID($ligne['CatDefSite']);
			if($itemCatInfo) {
				$ligne['AssoTech']	  = $itemCatInfo->getAssoTech();
            } else {
				$ligne['AssoTech']	  = "";
			}

			$ligne['95NbDeProd']  = number_format((.95 * $ligne['NbDeProd']), 2, ".", "");

			// Check Service impossible Pdf
			if( ( empty($ligne['NbDePDF']) ) AND !$this->_checkDateUnavailableService($ligne['ServiceImpossiblePDF']) ) {
			    $ligne['problemePDF']  = 2;
            } else if (( empty($ligne['NbDePDF']) ) AND $this->_checkDateUnavailableService($ligne['ServiceImpossiblePDF'])) {
			    $ligne['problemePDF']  = 1;
            } else {
			    $ligne['problemePDF']  = 0;
			}

		 	// Check Service impossible Gima
			if( ( $ligne['NbGrandePhoto'] < (.5 * $ligne['NbDeProd']) ) AND !$this->_checkDateUnavailableService($ligne['ServiceImpossibleGima']) ) {
			    $ligne['problemeGrandePhoto']  = 2;
            } else if (( $ligne['NbGrandePhoto'] < (.5 * $ligne['NbDeProd']) ) AND $this->_checkDateUnavailableService($ligne['ServiceImpossibleGima'])) {
			    $ligne['problemeGrandePhoto']  = 1;
            } else {
			    $ligne['problemeGrandePhoto']  = 0;
			}

		 	// Check Service impossible Video
			if( ( empty($ligne['NbDeVideo']) ) AND !$this->_checkDateUnavailableService($ligne['ServiceImpossibleVideo']) ) {
			    $ligne['problemeVIDEO']  = 2;
            } else if (( empty($ligne['NbDeVideo']) ) AND $this->_checkDateUnavailableService($ligne['ServiceImpossibleVideo'])) {
			    $ligne['problemeVIDEO']  = 1;
            } else {
			    $ligne['problemeVIDEO']  = 0;
			}

		 	// Check Service impossible IDP Texte
			if( ( empty($ligne['NbDeIDPTxt']) OR $ligne['NbDeIDPTxt'] < $ligne['95NbDeProd'] ) AND !$this->_checkDateUnavailableService($ligne['ServiceImpossibleIDPTexte']) ) {
			    $ligne['problemeIDPTexte']  = 2;
            } else if (( empty($ligne['NbDeIDPTxt']) OR $ligne['NbDeIDPTxt'] < $ligne['95NbDeProd'] ) AND $this->_checkDateUnavailableService($ligne['ServiceImpossibleIDPTexte'])) {
			    $ligne['problemeIDPTexte']  = 1;
            } else {
			    $ligne['problemeIDPTexte']  = 0;
			}

		 	// Check Service impossible IDP Lien
			if( ( empty($ligne['NbDeIDP']) OR $ligne['NbDeIDP'] < $ligne['95NbDeProd'] ) AND !$this->_checkDateUnavailableService($ligne['ServiceImpossibleIDPLien']) ) {
			    $ligne['problemeIDPLien']  = 2;
            } else if (( empty($ligne['NbDeIDPTxt']) OR $ligne['NbDeIDP'] < $ligne['95NbDeProd'] ) AND $this->_checkDateUnavailableService($ligne['ServiceImpossibleIDPLien'])) {
			    $ligne['problemeIDPLien']  = 1;
            } else {
			    $ligne['problemeIDPLien']  = 0;
			}


			if($ligne['NbDePresse']==NULL) {
				$ligne['myNbDePresse']  = 0;
            } else {
				$ligne['myNbDePresse']  = $ligne['NbDePresse'];
			}

			// Dans la page outsourceur, on va afficher :
			// - les fiches de l'outsourceur quand celui ci est en IdSignatureVE
			// - les fiches de l'outsourceur quand celui ci est en IdSignatureVESecondaire.
			// Lorsqu'on clique sur le lien d'une fiche pour laquelle l'outsourceur est secondaire, pour rester sur le filtre du user courant, il faut donc aller chercher la signatureVESecondaire.
		    if($ligne['outsourcingWorkType'] !== 'MAJ Scdr' || $ligne['outsourcingWorkType'] !== 'MAJ Scdr Full' || $ligne['outsourcingWorkType'] !== 'Créa Scdr') {
		        $signatureName = 'IdSignatureVE';
		    } else {
		    	$signatureName = 'IdSignatureVESecondaire';
		    }

		    if(isset($_GET['filtreOutsourceur'])) {
                $user = $_GET['filtreOutsourceur'];
		    } else {
		    	$user = $ligne[$signatureName];
		    }

			$ligne['urlFiche'] = "https://".make_url_site()."/r/FicheSociete.php?s=".$ligne['RefFiche'].'&w='.$ligne['PWD'].'fs!RiGhtOwtSrCing&droit=stag&user='.$user;

			$ligne['urlDemande'] = "https://".make_url_site()."/r/ContactList.php?s=".$ligne['RefFiche'].'&w='.$ligne['PWD'].'fs!RiGhtOwtSrCing&droit=stag&user='.$user;

			$ligne['urlSalon'] = "https://".make_url_site()."/r/ExhibitionList.php?s=".$ligne['RefFiche'].'&w='.$ligne['PWD'].'fs!RiGhtOwtSrCing&droit=stag&user='.$user;

			if(( strtotime($ligne['ServiceImpossibleIDPLien']) < strtotime("-1 year") AND $ligne['ServiceImpossibleIDPLien']!='0000-00-00 00:00:00'  AND $ligne['ServiceImpossibleIDPLien']!='' )
				OR ( strtotime($ligne['ServiceImpossibleIDPTexte']) < strtotime("-1 year") AND $ligne['ServiceImpossibleIDPTexte']!='0000-00-00 00:00:00'  AND $ligne['ServiceImpossibleIDPTexte']!='' )
				OR ( strtotime($ligne['ServiceImpossiblePDF']) < strtotime("-1 year") AND $ligne['ServiceImpossiblePDF']!='0000-00-00 00:00:00' AND $ligne['ServiceImpossiblePDF']!='' )
				OR ( strtotime($ligne['ServiceImpossibleGima']) < strtotime("-1 year") AND $ligne['ServiceImpossibleGima']!='0000-00-00 00:00:00'  AND $ligne['ServiceImpossibleGima']!='' )
				OR ( strtotime($ligne['ServiceImpossibleVideo']) < strtotime("-1 year") AND $ligne['ServiceImpossibleVideo']!='0000-00-00 00:00:00' AND $ligne['ServiceImpossibleVideo']!='' )) {
				$ligne['serviceImpossiblePlusDunAn']  = 1;
            } else {
				$ligne['serviceImpossiblePlusDunAn']  = 0;
			}


			if((($ligne['StatuCom']=='Dégradé' OR $ligne['StatuCom']=='DégradéDéfinitif')?1:0) AND $ligne['serviceImpossiblePlusDunAn']) {
				$ligne['DegradeAvecServiceImpossiblePlusDunAn']  = 1;
            } else {
				$ligne['DegradeAvecServiceImpossiblePlusDunAn']  = 0;
			}


		    if($ligne['outsourcingWorkType'] != 'MAJ Full' && $ligne['outsourcingWorkType'] != 'MAJ') {
			    list($ligne['Travail'],$ligne['flags']) = getTypeTravailInfos($ligne['IVPN'],$ligne['MAJ'],$ligne['StatuTech'],$ligne['StatuCom'],$ligne['PublicationWeb']);
            } else {
		    	$ligne['flags']['showLine']=true;
		    	$ligne['flags']['showDateMAJ']=true;
		    	$ligne['flags']['deactivateClick']=false;
		    }
		    $ligne['Travail'] = $ligne['outsourcingWorkType'];
		    if($ligne['flags']['showLine']===true){

		        //ADMIN interface only: calculation of work type total per outsourcer
		        if($_GET['interfaceAdmin'] && $signatureName != '' ){
		    	    if( !isset($extradedData['tabTravailParOutsourceur'][$ligne[$signatureName]][$ligne['Travail']]) ) {
		    		    $extradedData['tabTravailParOutsourceur'][$ligne[$signatureName]][$ligne['Travail']]=1;
		    	    } else {
		    		    $extradedData['tabTravailParOutsourceur'][$ligne[$signatureName]][$ligne['Travail']]++;
		    	    }
		        }

		        if(!$filterOnWorkType || ($ligne['Travail'] == $filterOnWorkType)){
		            $resultingDataRows[] = $ligne;
		            $orderColumn[$key]= $ligne[$orderBy_Field];
		            //là j'accumule les StatuCom et StatuTech concernés par la requete (et au passage, je les compte, pourquoi pas
                    if ($ligne['StatuCom'])
                        $extradedData['tabStatuCom'][$ligne['StatuCom']] = (isset($extradedData['tabStatuCom'][$ligne['StatuCom']]) ? $extradedData['tabStatuCom'][$ligne['StatuCom']] + 1 : 1);
                    if ($ligne['StatuTech'])
                        $extradedData['tabStatuTech'][$ligne['StatuTech']] = (isset($extradedData['tabStatuTech'][$ligne['StatuTech']]) ? $extradedData['tabStatuTech'][$ligne['StatuTech']] + 1 : 1);
                    if (isSignificatif($ligne['AssoTech']))
                        $extradedData['tabAssoTech'][$ligne['AssoTech']] = (isset($extradedData['tabAssoTech'][$ligne['AssoTech']]) ? $extradedData['tabAssoTech'][$ligne['AssoTech']] + 1 : 1);
                    if (isSignificatif($ligne['CatDefSite']))
                        $extradedData['tabCatDefSite'][$ligne['CatDefSite']] = (isset($extradedData['tabCatDefSite'][$ligne['CatDefSite']]) ? $extradedData['tabCatDefSite'][$ligne['CatDefSite']] + 1 : 1);
                    if (isSignificatif($ligne['dossier']))
                        $extradedData['tabdossier'][$ligne['dossier']] = (isset($extradedData['tabdossier'][$ligne['dossier']]) ? $extradedData['tabdossier'][$ligne['dossier']] + 1 : 1);
                    if (isSignificatif($ligne['Travail']))
                        $extradedData['tabTravail'][$ligne['Travail']] = (isset($extradedData['tabTravail'][$ligne['Travail']]) ? $extradedData['tabTravail'][$ligne['Travail']] + 1 : 1);
                    if (isSignificatif($ligne['IVPN']))
                        $extradedData['tabIVPN'][$ligne['IVPN']] = (isset($extradedData['tabIVPN'][$ligne['IVPN']]) ? $extradedData['tabIVPN'][$ligne['IVPN']] + 1 : 1);

		            //là j'accumule les outsourceurs concernés par la requete (et au passage, je les compte, pourquoi pas
		            if($ligne['IdSignatureVE']!=''){
		              	$extradedData['tabOutsourceur'][$ligne['IdSignatureVE']] = (isset($extradedData['tabOutsourceur'][$ligne['IdSignatureVE']]) ? $extradedData['tabOutsourceur'][$ligne['IdSignatureVE']]+1 : 1);
                    } else {
		              	$extradedData['tabOutsourceur'][SELECT_VIDE] = (isset($extradedData['tabOutsourceur'][SELECT_VIDE]) ? $extradedData['tabOutsourceur'][SELECT_VIDE]+1 : 1);
		            }
		        }
		    }
		}

		foreach( $listResultSortedMaj as $key => $ligne ) { //while($ligne = mysql_fetch_assoc($res)) {
		    if('MAJ Scdr' == $ligne['outsourcingWorkType'] || 'MAJ Scdr Full' == $ligne['outsourcingWorkType']) {
		        $signatureName = 'IdSignatureVESecondaire';
		    }

		    list($ligne['Travail'],$ligne['flags']) = getTypeTravailInfos($ligne['IVPN'],$ligne['MAJ'],$ligne['StatuTech'],$ligne['StatuCom'],$ligne['PublicationWeb']);

		    $ligne['Travail'] = $ligne['outsourcingWorkType'];
		    if($ligne['flags']['showLine']){

		        //ADMIN interface only: calculation of work type total per outsourcer
		        if($_GET['interfaceAdmin'] &&  '' != $signatureName  ){
		    	    if( !isset($extradedData['tabTravailParOutsourceur'][$ligne[$signatureName]][$ligne['Travail']]) ) {
		    		    $extradedData['tabTravailParOutsourceur'][$ligne[$signatureName]][$ligne['Travail']]=1;
		    	    } else {
		    		    $extradedData['tabTravailParOutsourceur'][$ligne[$signatureName]][$ligne['Travail']]++;
		    	    }
		        }
		    }
		}


		if( !empty( $orderBy ) ) {
			array_multisort($orderColumn, $orderBy_Flag, $resultingDataRows);
		}
	}

	private function getOutsourcersContentInterfaceSelectClauseSQL() {
		$urlBase = 'https://'.make_url_site().'/r';

		$selectContent = "
				a.NbDePresse,
				a.PWD,

		        a.RefFiche as RefFiche,
				a.StatuCom,
				a.StatuTech,

				a.CatDefSite,
				a.dossier,
				ocd.ProductsNumberIncludingModifs as NbDeProd,

		        a.NbDeIDPTxt,
				a.ServiceImpossibleIDPTexte,

		        a.NbDeIDP,
				a.ServiceImpossibleIDPLien,

		        a.NbDePDF,
				a.ServiceImpossiblePDF,

		        a.NbDeVideo,
				a.ServiceImpossibleVideo,

		        a.NbGrandePhoto,
		        a.ServiceImpossibleGima,

		        a.PublicationWeb,
		        l.IdSignatureVE,
		        Cat.IdSignatureVESecondaire,
		        a.SocPrioritaire AS IVPN,
		        a.ListeZoneGeo,
		        a.FabriRevend,
		        a.ExclusMAJAutomatique,
		        a.RefPaysMM
			";
        return($selectContent);
    }

    private function getSelectWorkTypeDetermination() {
        global $SITE_ID;

        $workTypeInSelect = "
	        IF(
				0,
		        'MAJ',
		        IF(
		            a.StatuTech = 'A outsourcer',
		            'crea',
		            'contenu'
		        )
	    	)
		";
        return($workTypeInSelect);
    }

    /*
     * Loads a list of annoncers according to OutsourceursRecupContact interface criteria, also fills an array with the count of some fields
     * @param $orderBy string parameter setting ORDER BY criterium
     * @param $countNotEmptyDataTab array keys contain fields that we want to count, value is the count of empty fields
     * @return TRUE on success, string with error message on failure
     */

    function loadTabForOutsourceursRecupContact($orderBy, & $countNotEmptyDataTab, & $otherData, &$foundRows) {
        global $SITE_ID, $SITE_LABEL;
        $sql = '
			SELECT SQL_CALC_FOUND_ROWS
				A.RefFiche,
				A.NomSociete,
				A.SiteWeb,
				A.MrMme4,
				A.Prenom4,
				A.Nom4,
				A.Fontion4,
				A.ConfirResCom,
				A.Email,
				A.Telephone4,
				A.TelPortable,
				A.TelephoneStandard,
				A.Fax4,
				A.EmailGeneral,
				A.CP,
				A.RefPaysMM,
				A.TZ,
				A.Language,
				A.AssoComFr,
				A.CatDef,
				A.StatutsDappel,
				A.StatuTech,
				A.dossier,
				A.ContactRetrievalNote,
				C.IndicatifTel,
				IF((A.StatuCom = "Dégradé" OR A.StatuCom = "Essai" OR A.StatuCom = "EssaiPayant" OR A.StatuCom = "Abonné") AND (A.SocPrioritaire = "P" OR A.SocPrioritaire = "N" OR A.SocPrioritaire = "I" OR A.SocPrioritaire = "V") AND (A.StatutsDappel != "VERIF_CONTACT" OR A.StatutsDappel IS NULL),1,0) as needsVerifContact
					FROM
				 '  . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs as A ' .
                '   INNER JOIN common.Country as C ON A.RefPaysMM = C.ID
                    WHERE
				(
					(A.StatutsDappel != "OK_QUALIFICATION" OR A.StatutsDappel IS NULL)
					AND
					(
						(
							(Nom4 IS NULL OR Nom4 = \'\') AND (StatuTech = "A mettre en ligne")
						)
						OR
						(
							( ( ConfirResCom < (NOW()- INTERVAL 180 DAY) ) OR (ConfirResCom IS NULL) )
							AND ( StatuTech = "A mettre en ligne" )
						)
						OR(
							( A.StatuCom = \'Dégradé\'  OR A.StatuCom = \'Essai\' OR A.StatuCom = \'EssaiPayant\' OR A.StatuCom = \'Abonné\')
							AND
							(A.SocPrioritaire = "P" OR A.SocPrioritaire = "N" OR A.SocPrioritaire = "I" OR A.SocPrioritaire = "V")
							AND
							(A.StatutsDappel != "VERIF_CONTACT" OR A.StatutsDappel IS NULL)
						)
					)
					AND
					(A.Fontion4 NOT LIKE "%Agence%")
				)
				ORDER BY ' . $orderBy . '
				LIMIT 200 ;
		';
        list($res, $foundRowsRes) = self::query(array($sql, "SELECT FOUND_ROWS()"));
        list($foundRows) = mysql_fetch_array($foundRowsRes);
        while ($row = mysql_fetch_assoc($res)) {
            $otherData[$row['RefFiche']]['IndicatifTel'] = $row['IndicatifTel'];
            $otherData[$row['RefFiche']]['needsVerifContact'] = $row['needsVerifContact'];
            //on unset cette valeur pour qu'elle ne soit pas inclue dans l'initialisation de l'objet qui suit.
            unset($row['IndicatifTel']);
            unset($row['needsVerifContact']);
            $myAnnonceurs = new ItemAnnouncer($row);
            foreach ($countNotEmptyDataTab as $key => $val) {
                if ($row[$key] != null && $row[$key] != "") {
                    $countNotEmptyDataTab[$key] ++;
                }
            }
            $this->addItem($myAnnonceurs);
        }
    }

    public static function getOutsourcersContentInterfaceFromSQL() {
        global $SITE_LABEL, $SITE_ID;
        $fromContent = "
	       "  . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs a
	    INNER JOIN
	       " . $SITE_ID . ".Societe s ON a.RefFiche = s.ID
	    LEFT JOIN
	       " . $SITE_ID . ".AssoAnnonceursSignatureVE l ON a.RefFiche = l.IdAnnonceurs
	    LEFT JOIN
			" . $SITE_ID . ".PDF ON a.RefFiche = PDF.IDSociete
		LEFT JOIN
			" . $SITE_ID . ".OutsourcersConsolidatedData ocd ON a.RefFiche = ocd.AnnouncerID
	";
        return($fromContent);
    }

    /*
     * For each field in 'Annonceurs' table whose CatDefSite is equal to $IDCatDefSite, an association will be inserted in the
     * 'AssoAnnonceursSignatureVE' table where IdSignatureVE field will be set with the content of $IDSignatureVEParDefaut
     * @param $IDSignatureVEParDefaut string ID of the outsourcer to set
     * @param $IDCatDefSite string category to select societies with
     * @return string with log
     */

    function updateSignatureVEAccordingToCatDefSite($IDSignatureVEParDefaut, $IDCatDefSite) {
        global $SITE_ID, $SITE_LABEL;

        $myLog = " ------- Cat(" . $IDCatDefSite . ") : " . $IDSignatureVEParDefaut . "\n";

        //Dans un premier temps on cherche les fiches dont CatDefSite == $IDCatDefSite et qui n'ont pas d'outsourceur associé

        $sql = '
                SELECT A.RefFiche
                FROM '  . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs A
                LEFT JOIN ' . $SITE_ID . '.AssoAnnonceursSignatureVE ASS ON A.RefFiche = ASS.idAnnonceurs
                WHERE ( A.CatDefSite = \'' . $IDCatDefSite . '\' ) AND ( ASS.idAnnonceurs IS NULL )
                AND ( A.PublicationWeb = \'-1\'
                      OR ( A.StatuTech = \'A mettre en ligne\' OR A.StatuTech = \'En attente\' OR A.StatuTech = \'A outsourcer\' )
                    )
        ';

        $res = self::query($sql);

        $counter = 0;
        while ($row = mysql_fetch_assoc($res)) {

            //Ensuite, pour chacune de ces fiches, on crée une association avec un outsourceur

            $sql2 = '
        	      INSERT INTO ' . $SITE_ID . '.AssoAnnonceursSignatureVE
        	      ( idAnnonceurs , IdSignatureVE )
        	      VALUES
        	      ( \'' . $row['RefFiche'] . '\' , \'' . $IDSignatureVEParDefaut . '\' ) ;
        	';
            $res2 = self::query($sql2);
            $myLog.=$counter . " - INSERT " . $row['RefFiche'] . " , " . $IDSignatureVEParDefaut . "\n";
            $counter++;
        }
        return($myLog);
    }

    /*
     * Method that will compute the number of announcers that still needs MAJ 2010 update associated by Outsourcer.
     * @return array of Outsourceur and number of Announcers
     */

    function getMAJ2010AnnouncerCountPerOutsourcer() {
        global $SITE_ID, $SITE_LABEL;

        $sql = "
    			SELECT
			      aas.idSignatureVE AS Outsourceur,
			      COUNT(a.RefFiche) AS MAJ
			    FROM
			      "  . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs a
			      INNER JOIN  " . $SITE_ID . ".AssoAnnonceursSignatureVE aas ON idAnnonceurs =  a.RefFiche
			      LEFT JOIN " . $SITE_ID . ".OutsourcersConsolidatedData ocd ON a.RefFiche =  ocd.AnnouncerID
			    WHERE
			      a.MAJ2010 = 0
			      AND PublicationWeb = -1
			      AND ( (a.StatuCom='Abonné' AND ocd.LastRegistrationEndDate  >= '" . date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") - 31)) . " 00:00:00') OR a.StatuCom='Essai' OR  a.StatuCom='EssaiPayant' OR a.StatuCom='Dégradé' OR  a.StatuCom='DégradéDéfinitif'  )
			    GROUP BY
			      aas.idSignatureVE ";

        $sqlQuery = self::query($sql);
        $arrayAnnouncerCountPerOutsourcer[] = array();
        while ($row = mysql_fetch_assoc($sqlQuery)) {
            $arrayAnnouncerCountPerOutsourcer[$row['Outsourceur']]['MAJ'] = (int) $row['MAJ'];
        }

        return $arrayAnnouncerCountPerOutsourcer;
    }

    private function getMAJ2010WhereClause() {
        $sql = "
						a.MAJ2010 = 0
 						AND PublicationWeb = -1
						AND ( (a.StatuCom='Abonné' AND ocd.LastRegistrationEndDate >= '" . date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") - 31)) . " 00:00:00') OR a.StatuCom='Essai' OR a.StatuCom='EssaiPayant' OR a.StatuCom='Dégradé' OR a.StatuCom='DégradéDéfinitif'  )
				";
        return($sql);
    }

    /**
     * Load list of Annoncers for OutsourcerContactQualification interface
     * @param string $language language of Annoucer that must be
     * @param string $groupName user group
     */
    public function loadDataOutsourceursRecupContactQualification($language) {
        global $SITE_ID, $SITE_LABEL;
        // @see ticket #2581 on vérifie qu'il y ait des données pour les statuts tech ('A mettre en ligne', 'En Attente', 'A outsourcer')
        //                   sinon on charge les données avec le statut tech 'Interessant'
        $whereClause = $this->_buildOperatorWhere($language);
        $countSql = "SELECT COUNT(A.RefFiche) as 'TOTAL'
        FROM
             "  . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs as A
             INNER JOIN common.Country as C ON A.RefPaysMM = C.ID
        ";
        $resCount = self::query($countSql . $whereClause);
        $dataCount = mysql_fetch_array($resCount);

        // libère les ressources
        unset($resCount);

        if (0 == $dataCount['TOTAL']) {
            $whereClause = $this->_buildOperatorWhere($language, true);
        }

        $sql = "SELECT
						A.RefFiche,
						A.NomSociete,
						A.SiteWeb,
						A.MrMme4,
						A.Prenom4,
						A.Nom4,
						A.Fontion4,
						A.ConfirResCom,
						A.Email,
						A.Telephone4,
						A.TelephoneStandard,
						A.Fax4,
						A.EmailGeneral,
						A.RefPaysMM,
						A.TZ,
						A.Language,
						A.AssoTech,
						A.AssoComFr,
						A.StatutsDappel,
						A.Remark,
						A.LockStatus,
						A.OldContactDetail,
						A.NewContactDetail,
						A.Outsourcer,
						C.IndicatifTel,
						C.TimeZone,
						A.StatuTech
				FROM
				 		" . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs as A
				 		INNER JOIN common.Country as C ON A.RefPaysMM = C.ID
				".$whereClause;

		$res = self::query($sql);
		while( $row = mysql_fetch_assoc($res) ){
			$myAnn = new ItemAnnouncer($row);
			$myAnn->setTrueTimeZone($row["TimeZone"]);
			$myAnn->setIndicatifTel($row["IndicatifTel"]);
			$this->addItem($myAnn);
		}
	}
	/**
	 * Load list of Annoncers for OutsourcerContactVerification interface
	 * @param string $language language of Annoucer that must be
	 * @param string $groupName user group
	 */
	public function loadDataOutsourceursRecupContactVerification($language) {
		global $SITE_ID,$SITE_LABEL;
		$limit=300;

		$whereClause = "
		WHERE
			A.Language = '" . $language . "'
			AND A.ConfirResCom IS NOT NULL
			AND A.ConfirResCom < (NOW()- INTERVAL 6 MONTH)
			AND A.RefFiche > 3
			AND A.Fontion4<>'Agence'
		    AND ((((A.StatuCom)='abonné' Or (A.StatuCom) Like 'essai*' Or (A.StatuCom) Like 'dégradé*' Or (A.StatuCom) Like 'Retiré')
            	AND ((A.StatuTech)<>'Pas à faire'))
        	OR
                	(((A.StatuCom)='---')
            		AND ((A.StatuTech)='A mettre en ligne' Or (A.StatuTech)='A outsourcer' Or (A.StatuTech)='En attente')
            		AND ((A.MrMme4)<>'' And (A.MrMme4) Is Not Null)
            		AND ((A.Nom4)<>'' And (A.Nom4) Is Not Null) )
	 		)
            AND StatutsDappel != 'RAPPEL'
		ORDER BY
			StatuTech ASC
		LIMIT $limit;";

        $sql = "SELECT
						A.RefFiche,
						A.NomSociete,
						A.SiteWeb,
						A.MrMme4,
						A.Prenom4,
						A.Nom4,
						A.Fontion4,
						A.ConfirResCom,
						A.Email,
						A.Telephone4,
						A.TelephoneStandard,
						A.Fax4,
						A.EmailGeneral,
						A.RefPaysMM,
						A.TZ,
						A.Language,
						A.AssoTech,
						A.AssoComFr,
						A.StatutsDappel,
						A.Remark,
						A.LockStatus,
						A.OldContactDetail,
						A.NewContactDetail,
						A.Outsourcer,
						C.IndicatifTel,
						C.TimeZone
				FROM
				 		" . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs as A
				 		INNER JOIN common.Country as C ON A.RefPaysMM = C.ID
							".$whereClause;
		$res = self::query($sql);
		while( $row = mysql_fetch_assoc($res) ){
			$myAnn = new ItemAnnouncer($row);
			$myAnn->setTrueTimeZone($row["TimeZone"]);
			$myAnn->setIndicatifTel($row["IndicatifTel"]);
			$this->addItem($myAnn);
		}
	}
	function loadDataOutsourcerStatistic($startDate,$endDate,$outsourcer=''){
		global $SITE_LABEL;
		$dataStatistic = array();
		$sql = "SELECT
						COUNT(IF(ContactStatus='OkQualif',IDLog,NULL)) as NbOkQualif,
						COUNT(IF(ContactStatus='QualifDept',IDLog,NULL)) as NbQualifDept,
						COUNT(IF(ContactStatus='EchecQualif',IDLog,NULL)) as NbEchecQualif,
						COUNT(IF(ContactStatus='ConfirmContact',IDLog,NULL)) as NbConfirmContact,
						COUNT(IF(ContactStatus='UpdateContact',IDLog,NULL)) as NbUpdateContact,
						COUNT(IF(ContactStatus='NewContact',IDLog,NULL)) as NbNewContact,
						COUNT(IF(ContactStatus='EchecVerif',IDLog,NULL)) as NbEchecVerif
				FROM
						"  . Application::getContextBean()->getPrefixDatabaseData() . ".LogOutsourcerStat as L
				WHERE
						StatusValidated = '1'
						AND ( StatusChangedDate >= '" . $startDate . "' AND StatusChangedDate <= '" . $endDate . "' )";
        $outsourcer = trim($outsourcer);
        if (mb_strlen($outsourcer, PROJECT_CHARSET) != 0) {
            $sql .= "
						AND IDOutsourcer = '" . $outsourcer . "' ";
        }
        $result = self::query($sql);
        while ($row = mysql_fetch_assoc($result)) {
            $dataStatistic['NbOkQualif'] = $row['NbOkQualif'];
            $dataStatistic['NbQualifDept'] = $row['NbQualifDept'];
            $dataStatistic['NbEchecQualif'] = $row['NbEchecQualif'];
            $dataStatistic['TotalQualif'] = $row['NbOkQualif'] + $row['NbQualifDept'] + $row['NbEchecQualif'];
            $dataStatistic['NbConfirmContact'] = $row['NbConfirmContact'];
            $dataStatistic['NbUpdateContact'] = $row['NbUpdateContact'];
            $dataStatistic['NbNewContact'] = $row['NbNewContact'];
            $dataStatistic['NbEchecVerif'] = $row['NbEchecVerif'];
            $dataStatistic['TotalVerif'] = $row['NbConfirmContact'] + $row['NbUpdateContact'] + $row['NbNewContact'] + $row['NbEchecVerif'];
            $dataStatistic['TotalProduction'] = $dataStatistic['TotalQualif'] + $dataStatistic['TotalVerif'];
        }
        return $dataStatistic;
    }

    /**
     * Unlock all line in outsourcer interface for an user that log out
     */
    public function unlockAllLines($username) {
        global $SITE_LABEL;
        $query = "UPDATE "  . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs SET LockStatus='0' WHERE LockStatus='" . $username . "';";

        $result = self::query($query);
    }

    /**
     * Construit condition where pour les opérateurs
     *
     * @param string  $language  Définit la langue des fiches
     * @param boolean $empty     Définit si on veut des status tech particuliers
     * @return string
     */
    private function _buildOperatorWhere($language, $empty = false) {
        return "
        WHERE
            A.Language = '" . $language . "' AND " . $this->_buildStatusTech($empty) . "
            AND (
                    ( A.Nom4 IS NULL OR A.Nom4 = '' )
                 OR ( A.Email IS NULL OR A.Email = '' )
                 OR ( A.Telephone4 IS NULL OR A.Telephone4 = '' )
                 OR ( A.MrMme4 IS NULL OR A.MrMme4 = '' )
            	 OR  ConfirResCom IS NULL
            	)
            AND (StatutsDappel IS NULL OR StatutsDappel = '' OR StatutsDappel = 'Atraiter')
            AND (A.RefFiche > 3 )
        ORDER BY
        	FIELD('StatuTech', 'A mettre en ligne')
        LIMIT 100;";
        /* AND StatutsDappel != 'RAPPEL' */
    }

    /**
     * Construit la condition du champ StatuTech en fonction du résultat recherché
     *
     * @param boolean $empty Définit si on veut des statut tech particuliers
     *                         (si on n'a pas eu de résultats avec ceux recherchés on cherche sur le statutech 'Interessant')
     * @return string
     */
    private function _buildStatusTech($empty = false) {
        if (false === $empty) {
            return "( A.StatuTech = 'A mettre en ligne' OR A.StatuTech = 'En Attente' OR A.StatuTech = 'A outsourcer')";
        } else {
            return "( A.StatuTech = 'Interessant')";
        }
    }

    /**
     * Retourne true si la date du service est inférieure à un an, retourne false si la date de service est supérieuré à un an ou null
     * @param date $dateUnavailableService La date du service
     * @return boolean
     */
    private function _checkDateUnavailableService($dateUnavailableService) {
        $return = false;
        if (NULL == $dateUnavailableService OR '0000-00-00 00:00:00' == $dateUnavailableService OR strtotime($dateUnavailableService) < strtotime("-1 year")) {
            $return = false;
        } else if (strtotime($dateUnavailableService) > strtotime("-1 year")) {
            $return = true;
        }
        return $return;
    }

}
?>
