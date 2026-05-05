<?php
$nbJourPourRelance = array('1'=>14, '2'=>28, '3'=>42, '4'=>56, '5'=>70 );

//------------------------------------------------------------------------------------------------------------------------
//requetes
//ATTENTION DANGER *** !!! ***  si on touche à ces 4 requetes=>il faut mettre à jour le système de filtre des alertes (chercher cat&£µ%§)
//cette requete sert au calcul du nombre de facture qui doivent subir une relance de niveau 1
$sqlRelanceNiv1 = "
	SELECT *
	FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
	INNER JOIN Facture ON Facture.RefFiche = Annonceurs.RefFiche
	INNER JOIN Facture_Multipaiement ON Facture_Multipaiement.NumPF = Facture.NumPF AND Facture_Multipaiement.NumEcheance = 1
	INNER JOIN common.Country ON Annonceurs.RefPaysMM = common.Country.ID
	WHERE 1
	  and (Facture.NonReabo != 'NonPaiement' or Facture.NonReabo IS NULL)
	  and Facture.NDeFacture > '0'
	  and Facture_Multipaiement.DateButoir < DATE_SUB('".date("Y-m-d",mktime(0, 0, 0, date("m"), date("d")-$nbJourPourRelance['1'], date("Y")))."', INTERVAL DelaiSupplementaire DAY)
      AND Facture.DateEnvoiFacture <= '".date("Y-m-d",strtotime("-14 day"))."'
	  and Facture.DateRapFacture IS NULL
	  and Facture.DateRapFacture_2 IS NULL
	  and Facture.DateRapFacture_3 IS NULL
	  and Facture.DateRapFacture_4 IS NULL
	  and Facture_Multipaiement.DatePayement IS NULL
	  and (Facture.NbProd != 996 or Facture.NbProd IS NULL)";
//ATTENTION DANGER *** !!! ***  si on touche à ces 4 requetes=>il faut mettre à jour le système de filtre des alertes (chercher cat&£µ%§)
//cette requete sert au calcul du nombre de facture qui doivent subir une relance de niveau 1
$sqlRelanceNiv2 = "
	SELECT *
	FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
	INNER JOIN Facture ON Facture.RefFiche = Annonceurs.RefFiche
	INNER JOIN Facture_Multipaiement ON Facture_Multipaiement.NumPF = Facture.NumPF AND Facture_Multipaiement.NumEcheance = 1
	INNER JOIN common.Country ON Annonceurs.RefPaysMM = common.Country.ID
	WHERE 1
	 and (Facture.NonReabo != 'NonPaiement' or Facture.NonReabo IS NULL)
	 and Facture.NDeFacture > '0'
	 and Facture_Multipaiement.DateButoir < DATE_SUB('".date("Y-m-d",mktime(0, 0, 0, date("m"), date("d")-$nbJourPourRelance['2'], date("Y")))."', INTERVAL DelaiSupplementaire DAY)
     AND Facture.DateRapFacture <= '".date("Y-m-d",strtotime("-14 day"))."'
	 and Facture.DateRapFacture IS NOT NULL
	 and Facture.DateRapFacture_2 IS NULL
	 and Facture.DateRapFacture_3 IS NULL
	 and Facture.DateRapFacture_4 IS NULL
	 and Facture_Multipaiement.DatePayement IS NULL
	  and (Facture.NbProd != 996 or Facture.NbProd IS NULL)";
//ATTENTION DANGER *** !!! ***  si on touche à ces 4 requetes=>il faut mettre à jour le système de filtre des alertes (chercher cat&£µ%§)
//cette requete sert au calcul du nombre de facture qui doivent subir une relance de niveau 1
$sqlRelanceNiv3 = "
	SELECT *
	FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
	INNER JOIN Facture ON Facture.RefFiche = Annonceurs.RefFiche
	INNER JOIN Facture_Multipaiement ON Facture_Multipaiement.NumPF = Facture.NumPF AND Facture_Multipaiement.NumEcheance = 1
	INNER JOIN common.Country ON Annonceurs.RefPaysMM = common.Country.ID
	WHERE 1
	  and (Facture.NonReabo != 'NonPaiement' or Facture.NonReabo IS NULL)
	  and Facture.NDeFacture > '0'
	  and Facture_Multipaiement.DateButoir < DATE_SUB('".date("Y-m-d",mktime(0, 0, 0, date("m"), date("d")-$nbJourPourRelance['3'], date("Y")))."', INTERVAL DelaiSupplementaire DAY)
      AND Facture.DateRapFacture_2 <= '".date("Y-m-d",strtotime("-14 day"))."'
	  and Facture.DateRapFacture IS NOT NULL
	  and Facture.DateRapFacture_2 IS NOT NULL
	  and Facture.DateRapFacture_3 IS NULL
	  and Facture.DateRapFacture_4 IS NULL
	  and Facture_Multipaiement.DatePayement IS NULL
	  and (Facture.NbProd != 996 or Facture.NbProd IS NULL)";
//ATTENTION DANGER *** !!! *** , si on touche à ces 4 requetes=>il faut mettre à jour le système de filtre des alertes (chercher cat&£µ%§)
//cette requete sert au calcul du nombre de facture qui doivent subir une relance de niveau 1
$sqlRelanceNiv4 = "
	SELECT *
	FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
	INNER JOIN Facture ON Facture.RefFiche = Annonceurs.RefFiche
	INNER JOIN Facture_Multipaiement ON Facture_Multipaiement.NumPF = Facture.NumPF AND Facture_Multipaiement.NumEcheance = 1
	INNER JOIN common.Country ON Annonceurs.RefPaysMM = common.Country.ID
	WHERE 1
	  and (Facture.NonReabo != 'NonPaiement' or Facture.NonReabo IS NULL)
	  and Facture.NDeFacture > '0'
	  and Facture_Multipaiement.DateButoir < DATE_SUB('".date("Y-m-d",mktime(0, 0, 0, date("m"), date("d")-$nbJourPourRelance['4'], date("Y")))."', INTERVAL DelaiSupplementaire DAY)
      AND Facture.DateRapFacture_3 <= '".date("Y-m-d",strtotime("-14 day"))."'
	  and Facture.DateRapFacture IS NOT NULL
	  and Facture.DateRapFacture_2 IS NOT NULL
	  and Facture.DateRapFacture_3 IS NOT NULL
	  and Facture.DateRapFacture_4 IS NULL
	  and Facture_Multipaiement.DatePayement IS NULL
	  and (Facture.NbProd != 996 or Facture.NbProd IS NULL)";


$sqlRelancesApresNiveau4 = "
	SELECT *
	FROM Annonceurs
	INNER JOIN Facture ON Facture.RefFiche = Annonceurs.RefFiche
	INNER JOIN Facture_Multipaiement ON Facture_Multipaiement.NumPF = Facture.NumPF AND Facture_Multipaiement.NumEcheance = 1
	INNER JOIN common.Country ON Annonceurs.RefPaysMM = common.Country.ID
	WHERE 1
	  and (Facture.NonReabo != 'NonPaiement' or Facture.NonReabo IS NULL)
	  and Facture.NDeFacture > '0'
	  and Facture_Multipaiement.DateButoir IS NOT NULL
	  and Facture.DateRapFacture IS NOT NULL
	  and Facture.DateRapFacture_2 IS NOT NULL
	  and Facture.DateRapFacture_3 IS NOT NULL
	  and Facture.DateRapFacture_4 IS NOT NULL
      and DATE_ADD(DateButoir, INTERVAL DelaiSupplementaire DAY)<'".date("Y-m-d",mktime(0, 0, 0, date("m"), date("d")-$nbJourPourRelance['5'], date("Y")))."'
	  and Facture_Multipaiement.DatePayement IS NULL
	  and (Facture.NbProd != 996 or Facture.NbProd IS NULL)";

$sqlNonReaboAbonnes = "
	SELECT 	Annonceurs.*,
			Facture.*
	FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
	INNER JOIN Facture ON Annonceurs.RefFiche = Facture.RefFiche
	INNER JOIN Facture_Multipaiement ON Facture_Multipaiement.NumPF = Facture.NumPF AND Facture_Multipaiement.NumEcheance = 1
	WHERE Facture.DateFA > '0000-00-00 00:00:00'
	  AND Facture.Prix<>0
	  AND (	Facture.NonReabo Is Null
		  Or 	Facture.NonReabo Like \"RetardPaiement\"
		  )
	GROUP BY Annonceurs.RefFiche, Annonceurs.NomSociete, Annonceurs.AssoComFr, Annonceurs.StatuCom
	HAVING 	( 	NumPF = max( NumPF )
			AND	Annonceurs.StatuCom LIKE \"Abonné\"
	       	AND (	DateFinAbon<= DATE_SUB( NOW( ) , INTERVAL 30 DAY )
				And DateFinAbon>=DATE_SUB( NOW( ) , INTERVAL 90 DAY )
			   	)
	       	)
	ORDER BY Annonceurs.RefFiche;";


//------------------------------------------------------------------------------------------------------------------------
//couleurs + divers
$couleur_probleme="#FF00FF";//utilisé pour repérer les lignes défectueuses ROSES
$couleur_probleme2="#FF0000";//utilisé pour repérer les lignes défectueuses ROUGES
$couleurBouton="#AF191F";//"#D73E42";
$widthGrandePage = 8400;
$hauteurEnTete = 155;
$nbColones = 43;
$widthCols = '
	<colgroup>
		<col width="100px"/>		<!-- première -->
		<col width="250px"/> 		<!-- Sélectionner/Envoyer -->
        <col width="100px"/>          <!-- RefFiche -->
        <col width="150px"/>        <!-- NomSocieteAbon -->
        <col width="150px"/>        <!-- AssoCommFR -->
        <col width="150px"/>        <!-- AssoComm -->
        <col width="200px"/>        <!-- Fa du -->
        <col width="200px"/>        <!-- A facturer au -->
        <col width="200px"/>        <!-- Echéance paiement -->
        <col width="150px"/>        <!-- Délai Supplémentaire -->
        <col width="100px"/>		<!-- Réf Propal -->
        <col width="150px"/>        <!-- Abo<br />Réabo -->
        <col width="200px"/>        <!-- ZoneGeoAbo -->
        <col width="100px"/>        <!-- NbProd -->
        <col width="100px"/>        <!-- NbProdOffert -->
        <col width="200px"/>        <!-- Début Abonnement -->
        <col width="200px"/>        <!-- Fin Abonnement -->
        <col width="200px"/>        <!-- RemarqueAbo -->
        <col width="100px"/>        <!-- Prix -->
        <col width="100px"/>        <!-- remise -->
        <col width="200px"/>        <!-- total et devise -->
        <col width="200px"/>        <!-- CASupp -->
        <col width="100px"/>        <!-- Réf Propal -->
        <col width="150px"/>        <!-- Pub</b><br />NbAffich<br />RemisePub<br />PrixPub -->
        <col width="150px"/>        <!-- EmplacePub -->
        <col width="150px"/>        <!-- RubriquePub -->
        <col width="200px"/>        <!-- Remarques -->
        <col width="150px"/>        <!-- Autre -->
        <col width="200px"/>		<!-- Num. Facture -->
		<col width="200px"/>		<!-- Validation Dir Com -->
        <col width="200px"/>        <!-- Date Facture -->
        <col width="200px"/>        <!-- Date Envoi -->
        <col width="200px"/>        <!-- Date paiement -->
        <col width="100px"/>        <!-- C R 1 -->
        <col width="150px"/>        <!-- C R 2 -->
        <col width="200px"/>        <!-- Réglement -->
        <col width="200px"/>        <!-- Société à facturer -->
        <col width="200px"/>        <!-- Pays -->
        <col width="100px"/>        <!-- Sans TVA -->
        <col width="150px"/>        <!-- N° TVA -->
        <col width="150px"/>        <!-- Langue -->
        <col width="200px"/>        <!-- Date du premier rappel -->
        <col width="200px"/>        <!-- Date du second rappel -->
        <col width="200px"/>        <!-- Date du troisieme rappel -->
        <col width="200px"/>        <!-- Date du quatrieme rappel -->
		<col width="250px"/> 		<!-- Non Réabo -->
		<col width="150px"/>		<!-- Non Réabo Assocom -->
		<col width="200px"/>		<!-- DateNonReabo -->
		<col width="*"/>			<!-- sans libellé  -->
	</colgroup>';

//------------------------------------------------------------------------------------------------------------------------
//variables globales
$pays_europe_24=array('Allemagne','Autriche','Belgique','Espagne','Grèce','Irlande','Italie','Luxembourg','Portugal',
					  'Royaume-Uni','Danemark','Finlande','Pays-bas','Suède', 'Slovénie','Slovaquie','Pologne','Malte',
					  'Lituanie','Estonie','Hongrie','Lettonie','République Tchèque','Chypre','Bulgarie','Roumanie');
$pays_europe_25=array('Allemagne','Autriche','Belgique','Espagne','Grèce','Irlande','Italie','Luxembourg','Portugal',
					  'Royaume-Uni','Danemark','Finlande','Pays-bas','Suède', 'Slovénie','Slovaquie','Pologne','Malte',
					  'Lituanie','Estonie','Hongrie','Lettonie','République Tchèque','Chypre','Bulgarie','Roumanie','France');
$tab_langues=array('Fr','De','En','Es','It');


//------------------------------------------------------------------------------------------------------------------------
//variables du scripts
//bloc 1
$lib_propal_rouge_a_valider = 'Liste tous les FA qui sont défectueux ';
$lib_propal_a_valider = 'Liste tous les FA à valider';
//bloc 2
$lib_identification_non_reabo = 'Identification NonRéabo';
$lib_identification_non_reabo_abonnes = 'Identification NonRéabo (Abonné)';
//bloc 3
$lib_FADeffectueux = 'Liste tous les FA qui sont défectueux';

$lib_mail = 'Liste tous les FA à facturer par mail';
$lib_poste = 'Filtrer les propositions à Facturer par la poste';

$lib_relance_niveau_1 = 'Filtrer toutes les relances niveau 1';
$lib_relance_niveau_2 = 'Filtrer toutes les relances niveau 2';
$lib_relance_niveau_3 = 'Filtrer toutes les relances niveau 3';
$lib_relance_niveau_4 = 'Filtrer toutes les relances niveau 4';
$lib_relance_apres_niveau_4 = 'Filtrer toutes les relances, tous niveaux confondus';




//------------------------------------------------------------------------------------------------------------------------
//message d'erreurs rouge complémentaires
$aide_TVA_bien_formatee = '<br><b>Bon format:</b>
		<li>1 à 3 lettres</li>
		<li>suivi des caractères alphanumériques</li>
	';



//div "FA à valider par le directeur commercial"
$aide_propal_a_valider='
	<span style="color:black">
		<b>Liste les lignes:</b><br/>
		<ul>
			<li>dont la date de facture est vide</li>
			<li>dont la date "A facturer au" est comprise entre le 01-01-2000 et aujourd\'hui (compris)</li>
			<li>dont le numéro de facture = 0</li>
			<li>dont le champs ValideDirCom est vide</li>
			<li>dont aucun champs n\'est en erreur rouge</li>
		</ul>
	</span>
';

$aide_propal_rouge_a_valider='
	<span style="color:black">
		<b>Liste les lignes:</b><br/>
		<ul>
			<li>dont la date de facture est vide</li>
			<li>dont la date "A facturer au" est comprise entre le 01-01-2000 et aujourd\'hui (compris)</li>
			<li>dont le numéro de facture = 0</li>
			<li>dont le champs ValideDirCom est vide</li>
			<li>dont un des champs provoque une erreur de type "Rouges" (cf. légende en haut de page)</li>
		</ul>
	</span>
';

$aide_propal_CASupp_a_saisir='
    <span style="color:black">
        <b>Liste les lignes dont CASuppReaboRem n\'est pas vide</b><br/>
    </span>
';

$aide_valideFA='
	<div style="color:black; background-color:#FF9900; padding-bottom:20px;">
		<b>Actions:</b><br/>
		<ul>
			<li>Mise à jour par le directeur commercial (Mise à jour en base du champs ValideDirCom)</li>
		</ul>
	</div>
';






//div "Transformer les factures"
$aide_fa_defectueux_a_valider='
	<span style="color:black">
		<b>Liste les lignes:</b><br/>
		<ul>
			<li>dont le numéro de facture = 0</li>
			<li>dont la date de facture est vide</li>
			<li>dont la date de validation par un commercial existe et est posterieur au 01-01-1999</li>
			<li>dont la date "A facturer au" est comprise entre le 01-01-2000 et aujourd\'hui (compris)</li>
			<li>qui ne correspond pas aux critères de sélèction "Roses" (cf. légende en haut de page)</li>
		</ul>
	</span>
';

$aide_fa_a_valider='
	<span style="color:black">
		<b>Liste les lignes:</b><br/>
		<ul>
			<li>dont le champs "Facture Papier" est à "non"</li>
			<li>dont le numéro de facture = 0</li>
			<li>dont la date de facture est vide</li>
			<li>dont la date de validation par un commercial existe et est posterieur au 01-01-1999</li>
			<li>dont la date "A facturer au" est comprise entre le 01-01-2000 et aujourd\'hui (compris)</li>
		</ul>
	</span>
';
$aide = '
	<span style="color:black">
		<b>Actions:</b><br/>
		<ul>
			<li>Attribution du numéro de facture (NDeFacture)</li>
			<li>Mise a jour de la date d\'envoi de la Facture (DateEnvoiFacture) avec la date du jour</li>
			<li>Mise à jour de la date de la facture (DateFacture) avec la date du jour
			<li>Le delai de paiement est calculé (Delaie_de_paiement = DateButoir - DateFA)</li>
			<li>On mets à jour la date butoir (DateButoir = Date_du_jour + Delaie_de_paiement)</li>
			<li>Mise a jour du champs AssoCom de la facture avec l\'AssoCom de la fiche commercial</li>
			<li>Si le Prix est supérieur à 0: mise à jour => Annonceurs.CoeficientImportance = 50</li>
		</ul>
	</span>
';

$aide2test='
	<div style="color:black; padding-bottom:20px;">
		<b>Actions:</b><br/>
		<ul>
			<li>Envoi <b>EN MODE TEST</b> par mail des factures valides aux societes qui ne veulent pas une facture papier</li>
		</ul>
	</div>
';
$aide2='
	<div style="color:black; background-color:#FF9900; padding-bottom:20px;">
		<b>Actions:</b><br/>
		<ul>
			<li>Envoi par mail des factures valides aux societes qui ne veulent pas une facture papier</li>
			<li>Création des 5 lignes d\'<b>action-co</b> pour suivi abonnement</li>
		</ul>
	</div>
';
$aide3='
	<div style="color:black; background-color:#FF9900; padding-bottom:20px;">
		<b>Actions:</b><br/>
		<ul>
			<li>Impresion pdf des factures des societes cochees qui demandent une facture papier</li>
			<li>Création des 5 lignes d\'<b>action-co</b> pour suivi abonnement</li>
		</ul>
	</div>
';


//------------------------------------------------------------------------------------------------------------------------
//rappel Niveau 1
$docRelNiv1 = '
	<span style="color:black">
		<b>Liste les lignes:</b><br/>
		<ul>
			<li>dont le numéro de facture est superieur à 0</li>
			<li>dont la date de paiement est vide</li>
			<li>dont la dernière relance 4 est passée de '.$nbJourPourRelance['1'].' jours (En prennant en compte le delai ('.$nbJourPourRelance['1'].'+DelaiSupplementaire) accordé à l\'annonceur) </li>
			<li>ne possédant aucune date de rappel</li>
		</ul>
	</span>
';

$docEnvNiv1 = '
	<div style="color:black; background-color:#FF9900; padding-bottom:20px;">
		<b>Actions: Envoi des mails de relance à chaque société dont la facture est sélectionnée</b><br/>
		<ul>
			<li>Mise à jour de la premiere date de rappel (à la date du jour)</li>
			<li>Ajoute une ligne action-co.</li>
			<li>Mise à jour du champs NonReabo à "RetardPaiement"</li>
		</ul>
	</div>
';

//rappel Niveau 2
$docRelNiv2 = '
	<span style="color:black">
		<b>Liste les lignes:</b><br/>
		<ul>
			<li>dont le numéro de facture est superieur à 0</li>
			<li>dont la date de paiement est vide</li>
			<li>dont l\'échéance du paiement est passée de '.$nbJourPourRelance['2'].' jours  (En prennant en compte le delai ('.$nbJourPourRelance['2'].'+DelaiSupplementaire) accordé à l\'annonceur)  </li>
			<li>possédant une unique date de rappel</li>
		</ul>
	</span>
';

$docEnvNiv2 = '
	<div style="color:black; background-color:#FF9900; padding-bottom:20px;">
		<b>Actions: Envoi des mails de relance à chaque société dont la facture est sélectionnée</b><br/>
		<ul>
			<li>Mise à jour de la deuxième date de rappel (à la date du jour)</li>
			<li>Ajoute une ligne action-co.</li>
			<li>Mise à jour du champs NonReabo à "RetardPaiement"</li>
		</ul>
	</div>
';

//rappel Niveau 3
$docRelNiv3 = '
	<span style="color:black">
		<b>Liste les lignes:</b><br/>
		<ul>
			<li>dont le numéro de facture est superieur à 0</li>
			<li>dont la date de paiement est vide</li>
			<li>dont l\'échéance du paiement est passée de '.$nbJourPourRelance['3'].' jours  (En prennant en compte le delai ('.$nbJourPourRelance['3'].'+DelaiSupplementaire) accordé à l\'annonceur)  </li>
			<li>possédant deux dates de rappel</li>
		</ul>
	</span>
';

$docEnvNiv3 = '
	<div style="color:black; background-color:#FF9900; padding-bottom:20px;">
		<b>Actions: Envoi des mails de relance à chaque société dont la facture est sélectionnée</b><br/>
		<ul>
			<li>Mise à jour de la troisieme date de rappel (à la date du jour)</li>
			<li>Ajoute une ligne action-co.</li>
			<li>Mise à jour du champs NonReabo à "RetardPaiement"</li>
		</ul>
	</div>
';

//rappel Niveau 4
$docRelNiv4 = '
	<span style="color:black">
		<b>Liste les lignes:</b><br/>
		<ul>
			<li>dont le numéro de facture est superieur à 0</li>
			<li>dont la date de paiement est vide</li>
			<li>dont l\'échéance du paiement est passée de '.$nbJourPourRelance['4'].' jours  (En prennant en compte le delai ('.$nbJourPourRelance['4'].'+DelaiSupplementaire) accordé à l\'annonceur)  </li>
			<li>possédant trois dates de rappel</li>
		</ul>
	</span>
';

$docRelNivTous = '
	<span style="color:black">
		<b>Liste les lignes:</b><br/>
		<ul>
			<li>dont le numéro de facture est superieur à 0</li>
			<li>dont la date de paiement est vide</li>
			<li>dont l\'échéance du paiement est passée de '.$nbJourPourRelance['5'].' jours  (En prennant en compte le delai ('.$nbJourPourRelance['5'].'+DelaiSupplementaire) accordé à l\'annonceur)  </li>
			<li>possédant quatre dates de rappel</li>
		</ul>
	</span>
';

$docEnvNiv4 = '
	<div style="color:black; background-color:#FF9900; padding-bottom:20px;">
		<b>Actions: Envoi des mails de relance à chaque société dont la facture est sélectionnée</b><br/>
		<ul>
			<li>Mise à jour de la quatrième date de rappel (à la date du jour)</li>
			<li>Ajoute une ligne action-co.</li>
			<li>Mise à jour du champs NonReabo à "RetardPaiement"</li>
		</ul>
	</div>
';

$docRose = '
	<b align="center">Elements pris en comtpe lors de la verification des lignes defectueuses <span style="color:'.$couleur_probleme.'">(ROSE)</span></b>
	<ul>
		<li>Les societes de l\'Europe des 25 ne doivent pas etre facturees en USD</li>
		<li>N° de TVA que pour les 24 pays (sauf France)</li>
		<li>Seul la France doit etre facturee avec TVA</li>
		<li>Si le pays n\'est pas la France la case STVA doit etre cochee</li>
		<li>Le contact facture doit etre rempli : Nom + mail</li>
		<li>GMBH ou AG ou CO.KG pour les societes Allemandes</li>
		<li>Verifier la langue Facture / au champ pays</li>
		<li>Verifier que le champ echeance paiement est rempli</li>
		<li>Verifier que les champs "remise" et "remisePub" doivent etre >= a 0</li>
	</ul>
';

$docRouge = '
	<b align="center">Elements pris en comtpe lors de la verification des lignes defectueuses <span style="color:'.$couleur_probleme2.'">(ROUGE)</span></b>
	<ul>
		<li>Les societes de l\'Europe des 25 DOIVENT avoir un numero de TVA</li>
		<li>Le Numero de TVA DOIVENT etre formatte correctement</li>
		<li>Les remises:
			<ul>
				<li>pour ME, NE et AE les remises DOIVENT etre inferieur a 30%</li>
				<li>pour DI la remise max depend de la priorite de la societe
					<ul>
						<li>< 15% pour les societes de statut est "I", "V"</li>
						<li>< 20% pour les societes de statut est "P"</li>
						<li>< 30% pour les societes de statut est "N"</li>
					</ul>
				</li>
			</ul>
		</li>
		<li>La date \'à facturer au\' ne doit pas être plus de 32 jours après la date de début d\'abonnement</li>
		<li>La durée de l\'abonnement doit être égale à 12 mois</li>
		<li>La date d\'envoi NE DOIT PAS être vide</li>
		<li>Le prix de la facture NE DOIT PAS être négatif</li>
		<li>Les fiches "Abonnées"  NE DOIVENT PAS avoir de factures \'abo\' précédente (pas de facture pour \'abo\' de 1an OU pas plus de 1 facture \'abo\' de moins de 1an)</li>
		<li>Le commercial sur la facture DOIT être le meme que celui de la fiche</li>
	</ul>
';

$docTotale = '<br>'.$docRose.'<br><hr><br><br>'.$docRouge;
?>
