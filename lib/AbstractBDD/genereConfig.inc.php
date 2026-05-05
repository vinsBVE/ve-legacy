<?php

/**
 * @addtotheme : abstractBDD
 *
 * on fait ici la declaration de la configuration
 * pour chaque table en lecture / en ecriture sur quel serveur doit aller chercher l'information
 * configuration stockée sous forme de tableau
 * $tabConfig[NomTable]["serveurs"] = array("W"=>"sqlEcriture","R"=>"sqlLecture","D"=>"sqlDebug");
 * $tabConfig[NomTable]["bdd"] = "base contenant la table";
 * $tabConfig[NomTable]["priorite"] = "niveau d'importance de la table"
 *
 * repartir entre site / admin
 *
 * Premiere etape de la mise en place:
 * Toutes les ecritures sur SQLSite (le principal)
 * et on reparti les lectures entre SQLSite et SQLAdmin
 * SQLSite etant reservé aux lectures du site public
 * et SQLAdmin pour les lectures de la partie back-office
 * Une replication en live est faite entre SQLSite et SQLAdmin
 *
 * Après avoir modifié la configuration à ce niveau, penser à lancer la génération du fichier XML sinon
 * les modifications ne seront pas prises en compte
 */

$tabConfig = array();

/*
 * table AbonnementProduit
 * table enregistrant les demandes d'abonnement aux services de virtualexpo depuis le formulaire en ligne
 * cette table est du domaine du site www
 * Master = SQLSite
 */
$tabConfig["AbonnementProduit"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
	);
$tabConfig["AbonnementProduit"]["BDD"] = $SITE_ID;
$tabConfig["AbonnementProduit"]["PRIORITY"] = "1";



/*
 * Aide
 * table contenant les informations sur l'aide en ligne des interfaces d'admin
 * cette table est du domaine de l'admin
 * la partie publique n'a meme rien a aller lire/ecrire dedans
 * Master = SQLAdmin
 */
$tabConfig["Aide"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["Aide"]["BDD"] = $SITE_ID;
$tabConfig["Aide"]["PRIORITY"] = "1";

/**
 * AlarmApacheRobots
 * svg en base des resultats de l'analyse des log apache
 * pour la detection des robots
 *
 * Master = SQLAdmin
 *
 */
$tabConfig["AlarmApacheRobots"]["SERV"] = array(
    "W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["AlarmApacheRobots"]["BDD"] = "AlarmApache_".$SITE_ID;
$tabConfig["AlarmApacheRobots"]["PRIORITY"] = "1";



/**
 * AlarmApacheStatus301OnNews
 * svg en base des resultats de l'analyse des log apache
 * pour la detection des 301 sur le domaine news
 *
 * Master = SQLAdmin
 *
 */
$tabConfig["AlarmApacheStatus301OnNews"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["AlarmApacheStatus301OnNews"]["BDD"] = "AlarmApache_".$SITE_ID;
$tabConfig["AlarmApacheStatus301OnNews"]["PRIORITY"] = "1";

/**
 * AlarmApacheStatus301OnPdf
 * svg en base des resultats de l'analyse des log apache
 * pour la detection des 301 sur le domaine pdf
 *
 * Master = SQLAdmin
 *
 */
$tabConfig["AlarmApacheStatus301OnPdf"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["AlarmApacheStatus301OnPdf"]["BDD"] = "AlarmApache_".$SITE_ID;
$tabConfig["AlarmApacheStatus301OnPdf"]["PRIORITY"] = "1";

/**
 * AlarmApacheResponseTooSmall
 * svg en base des resultats de l'analyse des log apache
 * pour la detection des pages trop petites
 *
 * Master = SQLAdmin
 *
 */
$tabConfig["AlarmApacheResponseTooSmall"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["AlarmApacheResponseTooSmall"]["BDD"] = "AlarmApache_".$SITE_ID;
$tabConfig["AlarmApacheResponseTooSmall"]["PRIORITY"] = "1";

/**
 * AntiFlooding
 * table utilisée pour détecter les floodeurs
 * Master = SQLAdmin
 */
$tabConfig["AntiFlooding"]["SERV"] = array(
    "W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["AntiFlooding"]["BDD"] = $SITE_ID;
$tabConfig["AntiFlooding"]["PRIORITY"] = "1";

/*
 * AssoAnnonceursSignatureVE
 * table de liaison entre les outsourceurs et les société
 * administré dans l'admin et lu en ligne
 * Master = SQLAdmin
 */
$tabConfig["AssoAnnonceursSignatureVE"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["AssoAnnonceursSignatureVE"]["BDD"] = $SITE_ID;
$tabConfig["AssoAnnonceursSignatureVE"]["PRIORITY"] = "1";

/* AssoContactPays
 * pour modifier l'etat de cette table il faut utiliser des interfaces restricted
 * => ContactList
 * pourtant l'info qu'elle contient est plutot du domaine du site puisqu'il s'agit des contacts
 * de reroutage des demandes par zone geographique
 * l'information doit donc etre pour le site a jour / et pour la partie Admin aussi
 * donc quand on ecrit depuis l'interface restricted il faut mettre a jour les deux serveurs
 * Master = SQLAdmin
 */
$tabConfig["AssoContactPays"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["AssoContactPays"]["BDD"] = $SITE_ID;
$tabConfig["AssoContactPays"]["PRIORITY"] = "1";

/**
 * Table AssoContactVisiteur
 * lien entre la table contact et la table visiteur pour l'abonnement
 * des annonceurs a la newsletter
 *
 * Master SQLAdmin
 */
$tabConfig["AssoContactVisiteur"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["AssoContactVisiteur"]["BDD"] = $SITE_ID;
$tabConfig["AssoContactVisiteur"]["PRIORITY"] = "1";


/**
 * AssoFormulaireClientType
 * table utile pour la partie pré-remplissage des formulaires
 * clients (redirection des demandes)
 * Master = SQLAdmin
 */
$tabConfig["AssoFormulaireClientType"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["AssoFormulaireClientType"]["BDD"] = $SITE_ID;
$tabConfig["AssoFormulaireClientType"]["PRIORITY"] = "1";

/**
 * AssoFormulaireClientTypeChamp
 * table utile pour la partie pré-remplissage des formulaires
 * clients (redirection des demandes)
 * Master = SQLAdmin
 */
$tabConfig["AssoFormulaireClientTypeChamp"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["AssoFormulaireClientTypeChamp"]["BDD"] = $SITE_ID;
$tabConfig["AssoFormulaireClientTypeChamp"]["PRIORITY"] = "1";





/**
 * AssoSocieteConcurrente
 * liaison entre les sociétés qui ont le meme secteur d'activité
 *
 * Master = SQLAdmin
 */
$tabConfig["AssoSocieteConcurrente"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["AssoSocieteConcurrente"]["BDD"] = $SITE_ID;
$tabConfig["AssoSocieteConcurrente"]["PRIORITY"] = "1";

/**
 * AvailableGeolocByCompany
 * liaison entre les sociétés et les pays
 * pour definir la zone geo d'une societe
 *
 * mis a jour depuis access et FS_MAJSociete
 *
 * Master = SQLAdmin
 */
$tabConfig["AvailableGeolocByCompany"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["AvailableGeolocByCompany"]["BDD"] = $SITE_ID;
$tabConfig["AvailableGeolocByCompany"]["PRIORITY"] = "1";

/**
 * table BrokenLinksBlackList
 *
 * gestion des url blacklistées pour la partie liens cassés
 * en general des url qu'on repere comme etant incorrecte mais qui ne le sont
 * pas vraiment
 * On l'utilise pour l'affichage ou non des liens idp dans le stand client
 * sur le site
 *
 * MASTER = SQLAdmin
 *
 */
$tabConfig["BrokenLinksBlackList"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["BrokenLinksBlackList"]["BDD"] = $SITE_ID;
$tabConfig["BrokenLinksBlackList"]["PRIORITY"] = "1";

/**
 * CrawlerBuffer
 * tablea temporaire du crawler
 *
 * MASTER = SQLAdmin
 */
$tabConfig["CrawlerBuffer"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["CrawlerBuffer"]["BDD"] = $SITE_ID;
$tabConfig["CrawlerBuffer"]["PRIORITY"] = "1";

/**
 * CrawlerGoogle0710
 * tablea temporaire du crawler
 *
 * MASTER = SQLAdmin
 */
$tabConfig["CrawlerGoogle0710"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["CrawlerGoogle0710"]["BDD"] = $SITE_ID;
$tabConfig["CrawlerGoogle0710"]["PRIORITY"] = "1";

/**
 * CrawlerUrlSAV071108
 * tablea temporaire du crawler
 *
 * MASTER = SQLAdmin
 */
$tabConfig["CrawlerUrlSAV071108"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["CrawlerUrlSAV071108"]["BDD"] = $SITE_ID;
$tabConfig["CrawlerUrlSAV071108"]["PRIORITY"] = "1";

/**
 * Cat
 * Liste des categories de rangement des produits / keyword
 * elles sont gérées dans l'admin (restricted)
 * et lues par le site public
 *
 * MASTER = SQLAdmin
 *
 */
$tabConfig["Cat"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["Cat"]["BDD"] = $SITE_ID;
$tabConfig["Cat"]["PRIORITY"] = "1";

/**
 * Contact
 *
 * table regroupant la liste des contacts de reroutage pour les demandes
 * comme pour AssoContactPays cette table est gérée dans la partie restricted mais les données
 * sont importantes pour le site public donc quand on les modifie on fait la modif sur les deux serveurs
 *
 * MASTER = SQLAdmin
 */
$tabConfig["Contact"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["Contact"]["BDD"] = $SITE_ID;
$tabConfig["Contact"]["PRIORITY"] = "1";

/**
 * Cookie
 *
 * table qui stocke les cookies des visiteurs en ligne
 * au cas ou ils n'acceptent pas les cookies sur leur navigateur
 *
 * MASTER = SQLSite
 */
$tabConfig["Cookie"]["SERV"] = array(
    "W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["Cookie"]["BDD"] = $SITE_ID;
$tabConfig["Cookie"]["PRIORITY"] = "1";


/**
 * Country
 *
 * table contenant la liste des pays / continents / zone geo
 * avec niveau et liaison entre les différents niveaux
 * mise a jour depuis access via la synchro
 *
 * MASTER = SQLAdmin
 */
$tabConfig["Country"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["Country"]["BDD"] = 'common';
$tabConfig["Country"]["PRIORITY"] = "1";

/**
 * CronLog
 *
 * Register cron task detail
 * MASTER = SQLSite
 */
$tabConfig["CronLog"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["CronLog"]["BDD"] = $SITE_ID;
$tabConfig["CronLog"]["PRIORITY"] = "1";

/**
 * CronLogParameter
 *
 * Register cron task parameters
 * MASTER = SQLSite
 */
$tabConfig["CronLogParameter"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["CronLogParameter"]["BDD"] = $SITE_ID;
$tabConfig["CronLogParameter"]["PRIORITY"] = "1";

/**
 * CSM
 *
 * Table de stats d'utilisation de JS / CSS
 *
 * MASTER = SQLAdmin
 */
$tabConfig["CSM"]["SERV"] = array(
    "W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite")
);
$tabConfig["CSM"]["BDD"] = $SITE_ID;
$tabConfig["CSM"]["PRIORITY"] = "1";



/**
 * DDPOnLine
 * demande de documentation sur les services de virtual expo via le formulaire en ligne
 *
 * Attention le script makeInfosSociete gere l'import des FA maintenant
 * et donc touche a cette table en ecriture et a besoin de la table a jour
 *
 * MASTER = SQLSite
 */
$tabConfig["DDPOnLine"]["SERV"] = array(
    "W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite")
);
$tabConfig["DDPOnLine"]["BDD"] = $SITE_ID;
$tabConfig["DDPOnLine"]["PRIORITY"] = "1";

/**
 * DetecterDerives
 *
 * informations sur la detection des derives
 * demande de modif , requetes effectuees, statut ...
 *
 * MASTER = SQLAdmin
 */
$tabConfig["DetecterDerives"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["DetecterDerives"]["BDD"] = $SITE_ID;
$tabConfig["DetecterDerives"]["PRIORITY"] = "1";

/**
 * Dico
 *
 * traduction des textes du site
 *
 * gérés depuis l'admin et utilisé partout
 * si on n'ecrit que sur le master chaque mise en ligne impliquant un dico devra attendre le lendemain de la creation du dico
 * quand la validation sera en place de toutes facon toute mise en ligne attendra le lendemain
 * donc a ce moment la arreter d'ecrire partout
 * TODO ne plus synchroniser apres mise en place de VALIDATION
 *
 * MASTER = SQLAdmin
 */
$tabConfig["Dico"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["Dico"]["BDD"] = $SITE_ID;
$tabConfig["Dico"]["PRIORITY"] = "1";

/**
 * EtiquetteBrokenLinks
 *
 * Liste des url cassé sur les étiquette des catégories et sous catégories
 */
$tabConfig["EtiquetteBrokenLinks"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["EtiquetteBrokenLinks"]["BDD"] = $SITE_ID;
$tabConfig["EtiquetteBrokenLinks"]["PRIORITY"] = "1";


/**
 * EuropeanUnion
 *
 * Countries members of european union
 * MASTER  = SQLAdmin
 */
$tabConfig["EuropeanUnion"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLAdmin"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["EuropeanUnion"]["BDD"] = 'common';
$tabConfig["EuropeanUnion"]["PRIORITY"] = "1";

/**
 * ExpressionRechercheApache
 *
 * mot recherchés sur google avant acces au site
 * généré a partir de transformLogHisto
 *
 * MASTER = SQLAdmin
 */
$tabConfig["ExpressionRechercheApache"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["ExpressionRechercheApache"]["BDD"] = $SITE_ID;
$tabConfig["ExpressionRechercheApache"]["PRIORITY"] = "1";

$tabConfig["ExpressionRechercheApacheTest"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["ExpressionRechercheApacheTest"]["BDD"] = $SITE_ID;
$tabConfig["ExpressionRechercheApacheTest"]["PRIORITY"] = "1";

/**
 * Facturation
 * @deprecated
 * pas mise a jour depuis le 20/07/2006
 * Je met aucun serveur pour voir si on s'en sert
 *
 * MASTER = SQLAdmin
 */
$tabConfig["Facturation"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>""),
    "R"=>array("WWW"=>"","ADMIN"=>"")
);
$tabConfig["Facturation"]["BDD"] = $SITE_ID;
$tabConfig["Facturation"]["PRIORITY"] = "1";

/**
 * GroupeCat
 */
$tabConfig["GroupeCat"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["GroupeCat"]["BDD"] = $SITE_ID;
$tabConfig["GroupeCat"]["PRIORITY"] = "1";

/**
 * IDPDF
 *
 * table d'attribution d'un IDPDF
 * comme il y a plusieurs scripts qui peuvent creer des pdf
 * on se sert de cette table temporaire pour nous delivrer un ID libre
 *
 * MASTER = SQLAdmin
 */
$tabConfig["IDPDF"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["IDPDF"]["BDD"] = $SITE_ID;
$tabConfig["IDPDF"]["PRIORITY"] = "1";


/**
 * IDProd
 *
 * table d'attribution d'un ID Produit libre
 *
 * MASTER = SQLAdmin
 */
$tabConfig["IDProd"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["IDProd"]["BDD"] = $SITE_ID;
$tabConfig["IDProd"]["PRIORITY"] = "1";

/**
 * IDV
 *
 * table d'attribution des ID Visiteur
 *
 * MASTER = SQLSite
 */
$tabConfig["IDV"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["IDV"]["BDD"] = $SITE_ID;
$tabConfig["IDV"]["PRIORITY"] = "1";

/**
 * gestion des tailles des images
 * pour analyse et derives
 *
 * MASTER = SQLAdmin
 */
$tabConfig["ImageInfos"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["ImageInfos"]["BDD"] = $SITE_ID;
$tabConfig["ImageInfos"]["PRIORITY"] = "1";

/**
 * ImagePartBrokenLinks
 *
 * liens cassés sur les images partenaires
 * MASTER = SQLAdmin
 */
$tabConfig["ImagePartBrokenLinks"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["ImagePartBrokenLinks"]["BDD"] = $SITE_ID;
$tabConfig["ImagePartBrokenLinks"]["PRIORITY"] = "1";

/**
 * ImagePubBrokenLinks
 *
 * liens cassés sur les bannieres de pub
 * MASTER = SQLAdmin
 */
$tabConfig["ImagePubBrokenLinks"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["ImagePubBrokenLinks"]["BDD"] = $SITE_ID;
$tabConfig["ImagePubBrokenLinks"]["PRIORITY"] = "1";

/**
 * ImageSocBrokenLinks
 *
 * liens cassés sur les logos de societes
 * MASTER = SQLAdmin
 */
$tabConfig["ImageSocBrokenLinks"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["ImageSocBrokenLinks"]["BDD"] = $SITE_ID;
$tabConfig["ImageSocBrokenLinks"]["PRIORITY"] = "1";



/**
 * IndexKeyWord
 * table d'indexation des KeyWords
 *
 * MASTER = SQLAdmin
 */
$tabConfig["IndexKeyWord"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["IndexKeyWord"]["BDD"] = $SITE_ID;
$tabConfig["IndexKeyWord"]["PRIORITY"] = "1";



/**
 * IndexPDF
 * table d'indexation des PDFs
 *
 * MASTER = SQLAdmin
 */
$tabConfig["IndexPDF"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["IndexPDF"]["BDD"] = $SITE_ID;
$tabConfig["IndexPDF"]["PRIORITY"] = "1";

/**
 * IndexPDFDetails_POST
 * table d'indexation de la table PDFDetails (uniquement en POST indexation)
 *
 * MASTER = SQLAdmin
 */
$tabConfig["IndexPDFDetails_POST"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["IndexPDFDetails_POST"]["BDD"] = $SITE_ID;
$tabConfig["IndexPDFDetails_POST"]["PRIORITY"] = "1";


/**
 * IndexRecherche
 *
 * index des mots que l'on peut trouver sur le site
 * pour faciliter la recherche depuis le site
 *
 * MASTER = SQLAdmin
 */
$tabConfig["IndexRecherche"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["IndexRecherche"]["BDD"] = $SITE_ID;
$tabConfig["IndexRecherche"]["PRIORITY"] = "1";


/**
 * IndexRecherche2
 *
 * index des mots que l'on peut trouver sur le site
 * pour faciliter la recherche depuis le site
 *
 * MASTER = SQLAdmin
 */
$tabConfig["IndexRecherche2"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["IndexRecherche2"]["BDD"] = $SITE_ID;
$tabConfig["IndexRecherche2"]["PRIORITY"] = "1";

/**
 * IndexRechercheHier
 *
 * sauvegarde de IndexRecherche de la veille
 *
 * TODO : a priori inutile maintenant avec le decalage qu'il y aura entre SQLAdmin et SQLSite
 *
 * MASTER = SQLAdmin
 */
$tabConfig["IndexRechercheHier"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["IndexRechercheHier"]["BDD"] = $SITE_ID;
$tabConfig["IndexRechercheHier"]["PRIORITY"] = "1";


/**
 * IndexUnitTestMotCle
 * liste des mots clés indexés pour les tables de test du moteur d'indexation
 *
 * MASTER = SQLAdmin
 */
$tabConfig["IndexUnitTestMotCle"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["IndexUnitTestMotCle"]["BDD"] = $SITE_ID;
$tabConfig["IndexUnitTestMotCle"]["PRIORITY"] = "1";

/**
 * IndexUnitTestMotCle_UnitTestTablePDFDetails_POST
 * liste des mots clés indexés pour la POST indexation de UnitTestTablePDFDetails
 *
 * MASTER = SQLAdmin
 */
$tabConfig["IndexUnitTestMotCle_UnitTestTablePDFDetails_POST"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["IndexUnitTestMotCle_UnitTestTablePDFDetails_POST"]["BDD"] = $SITE_ID;
$tabConfig["IndexUnitTestMotCle_UnitTestTablePDFDetails_POST"]["PRIORITY"] = "1";

/**
 * IndexUnitTestTablePDF
 * table d'indexation de la table de test => UnitTestTablePDF (uniquement pour les tests unitaires du moteur d'indexation)
 *
 * MASTER = SQLAdmin
 */
$tabConfig["IndexUnitTestTablePDF"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["IndexUnitTestTablePDF"]["BDD"] = $SITE_ID;
$tabConfig["IndexUnitTestTablePDF"]["PRIORITY"] = "1";

/**
 * IndexUnitTestTablePDFDetails_POST
 * table d'indexation de la table de test => UnitTestTablePDFDetails (uniquement pour les tests unitaires du moteur d'indexation)
 *
 * MASTER = SQLAdmin
 */
$tabConfig["IndexUnitTestTablePDFDetails_POST"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["IndexUnitTestTablePDFDetails_POST"]["BDD"] = $SITE_ID;
$tabConfig["IndexUnitTestTablePDFDetails_POST"]["PRIORITY"] = "1";

/**
 * IndexUnitTestTableProduit
 * table d'indexation de la table de test => UnitTestTableProduit (uniquement pour les tests unitaires du moteur d'indexation)
 *
 * MASTER = SQLAdmin
 */
$tabConfig["IndexUnitTestTableProduit"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["IndexUnitTestTableProduit"]["BDD"] = $SITE_ID;
$tabConfig["IndexUnitTestTableProduit"]["PRIORITY"] = "1";

/**
 * IndexUnitTestTableSociete
 * table d'indexation de la table de test => UnitTestTableSociete (uniquement pour les tests unitaires du moteur d'indexation)
 *
 * MASTER = SQLAdmin
 */
$tabConfig["IndexUnitTestTableSociete"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["IndexUnitTestTableSociete"]["BDD"] = $SITE_ID;
$tabConfig["IndexUnitTestTableSociete"]["PRIORITY"] = "1";

/**
 * IndexUnitTestTableSynonyme
 * table de tests de Synonymes (uniquement pour les tests unitaires du moteur d'indexation)
 *
 * MASTER = SQLAdmin
 */
$tabConfig["IndexUnitTestTableSynonyme"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["IndexUnitTestTableSynonyme"]["BDD"] = $SITE_ID;
$tabConfig["IndexUnitTestTableSynonyme"]["PRIORITY"] = "1";

/**
 * InsertionBanniere
 * demande de creation d'une banniere via le formulaire fp
 *
 * MASTER = SQLAdmin
 */
$tabConfig["InsertionBanniere"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["InsertionBanniere"]["BDD"] = $SITE_ID;
$tabConfig["InsertionBanniere"]["PRIORITY"] = "1";

/**
 * KWRef
 *
 * mot-clés fort contenus dans les keyword
 * mots-clés a référencer
 *
 * MASTER = SQLAdmin
 */
$tabConfig["KWRef"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["KWRef"]["BDD"] = $SITE_ID;
$tabConfig["KWRef"]["PRIORITY"] = "1";

/**
 * KWRefClean_tmp
 *
 * pour gestion des doublons sur KWRef Connexe
 *
 * MASTER = SQLAdmin
 */
$tabConfig["KWRefClean_tmp"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["KWRefClean_tmp"]["BDD"] = $SITE_ID;
$tabConfig["KWRefClean_tmp"]["PRIORITY"] = "1";

/**
 * CrawlerLiaisonUrlToUrl
 *
 * table utilisée par le crawler pour lier deux url entre elles
 *
 * MASTER = SQLAdmin
 */
$tabConfig["CrawlerLiaisonUrlToUrl"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["CrawlerLiaisonUrlToUrl"]["BDD"] = $SITE_ID;
$tabConfig["CrawlerLiaisonUrlToUrl"]["PRIORITY"] = "1";

/**
 * LienCatSousCat
 *
 * liaison entre Cat et SousCat
 *
 * MASTER = SQLAdmin
 */
$tabConfig["LienCatSousCat"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["LienCatSousCat"]["BDD"] = $SITE_ID;
$tabConfig["LienCatSousCat"]["PRIORITY"] = "1";

/**
 * LienVisiteur
 *
 * gestion des changement d'idv pour un visiteur
 *
 * MASTER = SQLSite
 */
$tabConfig["LienVisiteur"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["LienVisiteur"]["BDD"] = $SITE_ID;
$tabConfig["LienVisiteur"]["PRIORITY"] = "1";

/**
 * LocationVisiteur
 *
 * Resumé des infos visiteurs pour la vente des infos sur le site
 * /restricted/fl.php
 *
 * MASTER = SQLAdmin
 */
$tabConfig["LocationVisiteur"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["LocationVisiteur"]["BDD"] = $SITE_ID;
$tabConfig["LocationVisiteur"]["PRIORITY"] = "1";

/**
 * LogActionAnnonceur
 *
 * enregistrement des operations faites par les
 * clients / techniciens sur les interfaces techniques
 * pour suivre l'activité d'une fiche
 *
 * MASTER = SQLAdmin
 */
$tabConfig["LogActionAnnonceur"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["LogActionAnnonceur"]["BDD"] = $SITE_ID;
$tabConfig["LogActionAnnonceur"]["PRIORITY"] = "1";

/**
 * LogFatalError
 *
 * Save Fatal error catched on website.
 * MASTER = SQLSite
 */
$tabConfig["LogFatalError"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["LogFatalError"]["BDD"] = $SITE_ID;
$tabConfig["LogFatalError"]["PRIORITY"] = "1";

/**
 * LogVisualisationStat
 *
 * log de visualisaion des pages de stats par les clients
 * pour voir leur activité sur leur stand
 *
 * MASTER = SQLAdmin
 */
$tabConfig["LogVisualisationStat"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["LogVisualisationStat"]["BDD"] = $SITE_ID;
$tabConfig["LogVisualisationStat"]["PRIORITY"] = "1";


/**
 * LotTraduction
 *
 * gestion des mots a traduire par lot et par langue
 * MASTER = SQLAdmin
 *
 */
$tabConfig["LotTraduction"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["LotTraduction"]["BDD"] = $SITE_ID;
$tabConfig["LotTraduction"]["PRIORITY"] = "1";

/**
 * mailerror_divers
 *
 * mail en erreur divers (non classables)
 * MASTER = SQLAdmin
 */
$tabConfig["mailerror_divers"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["mailerror_divers"]["BDD"] = $SITE_ID;
$tabConfig["mailerror_divers"]["PRIORITY"] = "1";

/**
 * mailerror_visiteur
 *
 * mail en erreur concernant les mails envoyés aux visiteurs
 * MASTER = SQLAdmin
 */
$tabConfig["mailerror_visiteur"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["mailerror_visiteur"]["BDD"] = $SITE_ID;
$tabConfig["mailerror_visiteur"]["PRIORITY"] = "1";

/**
 * MailingConf
 *
 * Configuration des mailings "manuels"
 *
 * MASTER = SQLAdmin
 */
$tabConfig["MailingConf"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["MailingConf"]["BDD"] = $SITE_ID;
$tabConfig["MailingConf"]["PRIORITY"] = "1";


/**
 * ModifProduitStand
 *
 * stocke les informations en cours de modification pour les produits
 * des stands
 *
 * MASTER = SQLAdmin
 */
$tabConfig["ModifProduitStand"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["ModifProduitStand"]["BDD"] = $SITE_ID;
$tabConfig["ModifProduitStand"]["PRIORITY"] = "1";

/**
 * ModifSocieteStand
 *
 * stocke les informations en cours de modification pour les sociétés
 *
 * MASTER = SQLAdmin
 */
$tabConfig["ModifSocieteStand"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["ModifSocieteStand"]["BDD"] = $SITE_ID;
$tabConfig["ModifSocieteStand"]["PRIORITY"] = "1";

/**
 * MostConsultedCatalog
 *
 * stocke le le nombre de visite par jour de PDF
 *
 * MASTER = SQLAdmin
 */
$tabConfig["MostConsultedCatalog"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["MostConsultedCatalog"]["BDD"] = $SITE_ID;
$tabConfig["MostConsultedCatalog"]["PRIORITY"] = "1";

/**
 * OutsourcersConsolidatedData
 *
 * table used for precalculating data in order to avoid heavy jointures in queries of outsourcers interface
 *
 * MASTER = SQLAdmin
 */
$tabConfig["OutsourcersConsolidatedData"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["OutsourcersConsolidatedData"]["BDD"] = $SITE_ID;
$tabConfig["OutsourcersConsolidatedData"]["PRIORITY"] = "1";

/**
 * PDF
 *
 * infos sur les catalogues PDF
 * les PDF sont gérés dans les interfaces restricted et affichées en ligne
 *
 * MASTER = SQLAdmin
 */
$tabConfig["PDF"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["PDF"]["BDD"] = $SITE_ID;
$tabConfig["PDF"]["PRIORITY"] = "1";

/**
 * PDFDetails
 *
 * infos detaillées sur les catalogues PDF
 * les PDF sont gérés dans les interfaces restricted et affichées en ligne
 *
 * MASTER = SQLAdmin
 */
$tabConfig["PDFDetails"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["PDFDetails"]["BDD"] = $SITE_ID;
$tabConfig["PDFDetails"]["PRIORITY"] = "1";


/**
 * ProdDetailBrokenLinks
 *
 * liens cassés sur les liens IDP
 * On s'en sert maintenant sur le site public pour empecher d'afficher
 * des IDP liens qui sont cassés
 *
 * MASTER = SQLAdmin
 */
$tabConfig["ProdDetailBrokenLinks"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["ProdDetailBrokenLinks"]["BDD"] = $SITE_ID;
$tabConfig["ProdDetailBrokenLinks"]["PRIORITY"] = "1";

/**
 * ProductDeleted
 *
 * produits supprimés dont on garde quelques info.
 *
 * MASTER = SQLAdmin
 */
$tabConfig["ProductDeleted"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["ProductDeleted"]["BDD"] = $SITE_ID;
$tabConfig["ProductDeleted"]["PRIORITY"] = "1";

/**
 * ProductPertinance
 *
 * Statisticals datas to add points at product when user do a search.
 *
 * MASTER = SQLAdmin
 */
$tabConfig["ProductPertinance"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["ProductPertinance"]["BDD"] = $SITE_ID;
$tabConfig["ProductPertinance"]["PRIORITY"] = "1";


/**
 * Produit
 *
 * produits présentés sur le site
 *
 * MASTER = SQLAdmin
 */
$tabConfig["Produit"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["Produit"]["BDD"] = $SITE_ID;
$tabConfig["Produit"]["PRIORITY"] = "1";

/**
 * Pub
 *
 * infos sur les bannieres de pub
 *
 * MASTER = SQLAdmin
 */
$tabConfig["Pub"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["Pub"]["BDD"] = $SITE_ID;
$tabConfig["Pub"]["PRIORITY"] = "1";

/**
 * Recherche
 *
 * @deprecated
 * elle est vide et ne semble plus etre remplie nulle part
 *
 * MASTER = SQLAdmin
 *
 */
$tabConfig["Recherche"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>""),
    "R"=>array("WWW"=>"","ADMIN"=>"")
);
$tabConfig["Recherche"]["BDD"] = $SITE_ID;
$tabConfig["Recherche"]["PRIORITY"] = "1";

/**
 * RechercheLog
 *
 * pages de recherches sur les PDF affichées
 *
 * MASTER = SQLSite
 */
$tabConfig["RechercheLog"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["RechercheLog"]["BDD"] = $SITE_ID;
$tabConfig["RechercheLog"]["PRIORITY"] = "1";

/**
 * pour rotation RechercheLog
 *
 * MASTER = SQLSite
 */
$tabConfig["RechercheLog1"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["RechercheLog1"]["BDD"] = $SITE_ID;
$tabConfig["RechercheLog1"]["PRIORITY"] = "1";

/**
 * pour rotation RechercheLog
 *
 * MASTER = SQLSite
 */
$tabConfig["RechercheLog2"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["RechercheLog2"]["BDD"] = $SITE_ID;
$tabConfig["RechercheLog2"]["PRIORITY"] = "1";


/**
 * Referencement
 *
 * gestion des mots a referencer / suivre les resultats de referencement
 *
 * MASTER = SQLAdmin
 */
$tabConfig["Referencement"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["Referencement"]["BDD"] = $SITE_ID;
$tabConfig["Referencement"]["PRIORITY"] = "1";

/**
 * ReferencementTampon
 * etape intermediaire avant insertion dans Referencement
 * on y met plus de chose mais on verifie que ca peut etre interessant avant d'aller dans Referencement
 * (nb produit suffisants, resultats google suffisants etc..)
 *
 *
 * MASTER = SQLAdmin
 */
$tabConfig["ReferencementTampon"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["ReferencementTampon"]["BDD"] = $SITE_ID;
$tabConfig["ReferencementTampon"]["PRIORITY"] = "1";


/**
 * Referencement_tmp
 * pour rotation des tables Referencement
 *
 *
 * MASTER = SQLAdmin
 */
$tabConfig["Referencement_tmp"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["Referencement_tmp"]["BDD"] = $SITE_ID;
$tabConfig["Referencement_tmp"]["PRIORITY"] = "1";

/**
 * ReferencementTest
 *
 * table de test sur Referencement
 *
 * MASTER = SQLAdmin
 */
$tabConfig["ReferencementTest"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["ReferencementTest"]["BDD"] = $SITE_ID;
$tabConfig["ReferencementTest"]["PRIORITY"] = "1";

/**
 * ReponseDemande
 *
 * Logs des réponses aux demandes
 *
 */
$tabConfig["ReponseDemande"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["ReponseDemande"]["BDD"] = $SITE_ID;
$tabConfig["ReponseDemande"]["PRIORITY"] = "1";

/**
 * ReponseDemandeMailAttachmentLog
 *
 * Log sur les pieces jointes aux mails
 *
 */
$tabConfig["ReponseDemandeMailAttachmentLog"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["ReponseDemandeMailAttachmentLog"]["BDD"] = $SITE_ID;
$tabConfig["ReponseDemandeMailAttachmentLog"]["PRIORITY"] = "1";

/**
 * SaisieMoteur
 *
 * enregistre les mot-clés tapés dans les moteurs de recherche
 * enrgistré d'abord dans TabResultLog puis transféré via une tache cron de private
 * dans SaisieMoteur
 *
 * MASTER = SQLAdmin
 */
$tabConfig["SaisieMoteur"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["SaisieMoteur"]["BDD"] = $SITE_ID;
$tabConfig["SaisieMoteur"]["PRIORITY"] = "1";

/**
 * SaisieReponseDemande
 *
 * table permettant l'enregistrement des reponse types aux demandes pour les
 * annonceurs
 *
 */
$tabConfig["SaisieReponseDemande"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["SaisieReponseDemande"]["BDD"] = $SITE_ID;
$tabConfig["SaisieReponseDemande"]["PRIORITY"] = "1";

/**
 * SaveRapportMensuel
 *
 * @deprecated
 * semble pas utilisée
 * une SVG a un instant t??
 *
 * MASTER =
 */
$tabConfig["SaveRapportMensuel"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>""),
    "R"=>array("WWW"=>"","ADMIN"=>"")
);
$tabConfig["SaveRapportMensuel"]["BDD"] = $SITE_ID;
$tabConfig["SaveRapportMensuel"]["PRIORITY"] = "1";

/**
 * Sessions
 *
 * To use sessions with database
 */
$tabConfig["Sessions"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["Sessions"]["BDD"] = $SITE_ID;
$tabConfig["Sessions"]["PRIORITY"] = "1";

/**
 * SignatureVE
 *
 * signature des Commerciaux et techniciens de VE
 *
 * MASTER = SQLAdmin
 */
$tabConfig["SignatureVE"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["SignatureVE"]["BDD"] = 'common';
$tabConfig["SignatureVE"]["PRIORITY"] = "1";


/**
 * Societe
 *
 * informations sur les sociétés presente sur le site
 *
 * MASTER = SQLAdmin
 */
$tabConfig["Societe"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["Societe"]["BDD"] = $SITE_ID;
$tabConfig["Societe"]["PRIORITY"] = "1";

/**
 * SocieteBilanMensuel
 *
 * historique des informations envoyés dans les rapports mensuel
 * aux différentes sociétés
 *
 * MASTER = SQLAdmin
 *
 */
$tabConfig["SocieteBilanMensuel"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["SocieteBilanMensuel"]["BDD"] = $SITE_ID;
$tabConfig["SocieteBilanMensuel"]["PRIORITY"] = "1";

/**
 * SocieteBrokenLinks
 *
 * liens cassés sur les adresses web des societes
 *
 * MASTER = SQLAdmin
 */
$tabConfig["SocieteBrokenLinks"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["SocieteBrokenLinks"]["BDD"] = $SITE_ID;
$tabConfig["SocieteBrokenLinks"]["PRIORITY"] = "1";

/**
 * SousCat
 *
 * liste des sous-categories de rangements des keyword / produits
 *
 * MASTER = SQLAdmin
 *
 */
$tabConfig["SousCat"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["SousCat"]["BDD"] = $SITE_ID;
$tabConfig["SousCat"]["PRIORITY"] = "1";
/**
 * StatCompanyByCountry
 *
 * merge stats of company by country
 *
 * MASTER = SQLAdmin
 */
$tabConfig["StatCompanyByCountry"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatCompanyByCountry"]["BDD"] = $SITE_ID;
$tabConfig["StatCompanyByCountry"]["PRIORITY"] = "1";
/**
 * StatCoord
 *
 * enregistre les clics sur le lien coordonnées
 * A priori encore utilisé
 * mis e ajour quand on clique sur lien coordonnées sur stand client
 *
 * Master = SQLSite
 *
 *
 */
$tabConfig["StatCoord"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite")
);
$tabConfig["StatCoord"]["BDD"] = $SITE_ID;
$tabConfig["StatCoord"]["PRIORITY"] = "1";

/**
 * StatsClickthroughsExhibition
 *
 * to store clickthrough on exhibition stand.
 *
 * MASTER = SQLSite
 */
$tabConfig["StatsClickthroughsExhibition"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>""),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatsClickthroughsExhibition"]["BDD"] = $SITE_ID;
$tabConfig["StatsClickthroughsExhibition"]["PRIORITY"] = "1";



/**
 * StatProd
 *
 * stats de visibilité d'un produit
 * enregistré en live a chaque fois qu'on selectionne un produit a mettre en avant sur un stand
 *
 * MASTER = SQLSite
 */
$tabConfig["StatProd"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatProd"]["BDD"] = $SITE_ID;
$tabConfig["StatProd"]["PRIORITY"] = "1";

/**
 * StatProduitRecap
 *
 * @deprecated
 * plus d'entree depuis longtemps
 */
$tabConfig["StatProduitRecap"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>""),
    "R"=>array("WWW"=>"","ADMIN"=>"")
);
$tabConfig["StatProduitRecap"]["BDD"] = $SITE_ID;
$tabConfig["StatProduitRecap"]["PRIORITY"] = "1";

/**
 * StatsDemandeParCat
 *
 * nombre de demandes par categorie
 *
 * MASTER = SQLAdmin
 */
$tabConfig["StatsDemandeParCat"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatsDemandeParCat"]["BDD"] = $SITE_ID;
$tabConfig["StatsDemandeParCat"]["PRIORITY"] = "1";


/**
 * StatsDemandeParSousCat
 *
 * nombre de demandes par sous-categorie
 *
 * MASTER = SQLAdmin
 */
$tabConfig["StatsDemandeParSousCat"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatsDemandeParSousCat"]["BDD"] = $SITE_ID;
$tabConfig["StatsDemandeParSousCat"]["PRIORITY"] = "1";

/**
 * StatsDemandeParPays
 *
 * nombre de demandes par pays du visiteur
 *
 * MASTER = SQLAdmin
 */
$tabConfig["StatsDemandeParPays"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatsDemandeParPays"]["BDD"] = $SITE_ID;
$tabConfig["StatsDemandeParPays"]["PRIORITY"] = "1";

/**
 * StatsDemandeParProvenance
 *
 * nombre de demande par provenance du visiteur
 * en terme de moteur de recherche...
 *
 * MASTER = SQLAdmin
 */
$tabConfig["StatsDemandeParProvenance"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatsDemandeParProvenance"]["BDD"] = $SITE_ID;
$tabConfig["StatsDemandeParProvenance"]["PRIORITY"] = "1";

/**
 * StatsDemandeParProvenanceJour
 *
 * nombre de demande par provenance du visiteur
 * en terme de moteur de recherche...
 * par jour
 *
 * MASTER = SQLAdmin
 */
$tabConfig["StatsDemandeParProvenanceJour"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatsDemandeParProvenanceJour"]["BDD"] = $SITE_ID;
$tabConfig["StatsDemandeParProvenanceJour"]["PRIORITY"] = "1";

/**
 * StatsFicheSocieteParPays
 *
 * stats sur le nombre de fiches vues par pays du visiteur
 *
 * MASTER = SQLAdmin
 */
$tabConfig["StatsFicheSocieteParPays"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatsFicheSocieteParPays"]["BDD"] = $SITE_ID;
$tabConfig["StatsFicheSocieteParPays"]["PRIORITY"] = "1";

/**
 * StatSocieteRecap
 *
 * @deprecated
 * plus d'entree depuis 25/10/2006
 *
 */
$tabConfig["StatSocieteRecap"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>""),
    "R"=>array("WWW"=>"","ADMIN"=>"")
);
$tabConfig["StatSocieteRecap"]["BDD"] = $SITE_ID;
$tabConfig["StatSocieteRecap"]["PRIORITY"] = "1";



/**
 * StatsStatutComParSousCat
 *
 * Table qui regroupe les repartition de StatutCom par mois et par souscat
 */
$tabConfig["StatsStatutComParSousCat"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatsStatutComParSousCat"]["BDD"] = $SITE_ID;
$tabConfig["StatsStatutComParSousCat"]["PRIORITY"] = "1";



/**
 * StatsStatutTechParCat
 *
 * Table qui regroupe les repartition de StatutTech par mois et par souscat
 */
$tabConfig["StatsStatutTechParCat"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatsStatutTechParCat"]["BDD"] = $SITE_ID;
$tabConfig["StatsStatutTechParCat"]["PRIORITY"] = "1";

/**
 * StatsProvenanceConf
 *
 * configuration des moteurs pour determiner la provenance des visiteurs
 *
 * MASTER = SQLAdmin
 */
$tabConfig["StatsProvenanceConf"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatsProvenanceConf"]["BDD"] = $SITE_ID;
$tabConfig["StatsProvenanceConf"]["PRIORITY"] = "1";

/**
 * StatsProvenanceCout
 *
 * @deprecated
 * pas d'entree depuis 06/2002
 */
$tabConfig["StatsProvenanceCout"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>""),
    "R"=>array("WWW"=>"","ADMIN"=>"")
);
$tabConfig["StatsProvenanceCout"]["BDD"] = $SITE_ID;
$tabConfig["StatsProvenanceCout"]["PRIORITY"] = "1";

/**
 * StatsPubliques
 *
 * base de calcul des courbes de stats publiques (dans about)
 * tables remplies a la main chaque debut d'année
 *
 * MASTER = SQLSite
 */
$tabConfig["StatsPubliques"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>""),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"")
);
$tabConfig["StatsPubliques"]["BDD"] = $SITE_ID;
$tabConfig["StatsPubliques"]["PRIORITY"] = "1";

/**
 * StatsRefLp
 *
 * stats sur les visiteurs qui viennent en cliquant sur un lien sur un autre site
 *
 * MASTER = SQLSite
 */
$tabConfig["StatsRefLp"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>""),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatsRefLp"]["BDD"] = $SITE_ID;
$tabConfig["StatsRefLp"]["PRIORITY"] = "1";

/**
 * StatsRefLu
 *
 * MASTER = SQLAdmin
 */
$tabConfig["StatsRefLu"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatsRefLu"]["BDD"] = $SITE_ID;
$tabConfig["StatsRefLu"]["PRIORITY"] = "1";


/**
 * StatsVisibiliteJour
 *
 * stats de visibilite sur les 3 derniers jours
 * tire des LogApaches (anciennement à partir des log lighttpd)
 *
 * MASTER = SQLAdmin
 */
$tabConfig["StatsVisibiliteJour"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatsVisibiliteJour"]["BDD"] = $SITE_ID;
$tabConfig["StatsVisibiliteJour"]["PRIORITY"] = "1";

/**
 * StatsVisitesDemandes
 *
 * table de stats sur les visites et les demande
 * par pays / langue
 * pour nouveau / ancien visiteur
 * pour gratuit / payant
 * pour type de demande
 *
 * MASTER = SQLAdmin
 */
$tabConfig["StatsVisitesDemandes"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatsVisitesDemandes"]["BDD"] = $SITE_ID;
$tabConfig["StatsVisitesDemandes"]["PRIORITY"] = "1";

/**
 * StatsVisiteurParCat
 *
 * stats nombre de visiteur par cat / par mois
 *
 * MASTER = SQLSite
 *
 */
$tabConfig["StatsVisiteurParCat"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatsVisiteurParCat"]["BDD"] = $SITE_ID;
$tabConfig["StatsVisiteurParCat"]["PRIORITY"] = "1";

/**
 * StatsVisiteurParSousCat
 *
 * stats nombre de visiteur par souscat / par mois
 *
 * MASTER = SQLSite
 *
 */

$tabConfig["StatsVisiteurParSousCat"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatsVisiteurParSousCat"]["BDD"] = $SITE_ID;
$tabConfig["StatsVisiteurParSousCat"]["PRIORITY"] = "1";

/**
 * StatsVisiteurParLangueJour
 *
 * stats sur la langue des visiteurs par jour
 *
 * MASTER = SQLAdmin
 */
$tabConfig["StatsVisiteurParLangueJour"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatsVisiteurParLangueJour"]["BDD"] = $SITE_ID;
$tabConfig["StatsVisiteurParLangueJour"]["PRIORITY"] = "1";


/**
 * StatsVisiteurParPays
 *
 * stats sur la localisation des visiteurs
 *
 * MASTER = SQLAdmin
 */
$tabConfig["StatsVisiteurParPays"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatsVisiteurParPays"]["BDD"] = $SITE_ID;
$tabConfig["StatsVisiteurParPays"]["PRIORITY"] = "1";

/**
 * StatsVisiteurParProvenance
 *
 * stats sur la provenance des visiteurs gratuit / payant
 *
 * MASTER = SQLAdmin
 */
$tabConfig["StatsVisiteurParProvenance"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatsVisiteurParProvenance"]["BDD"] = $SITE_ID;
$tabConfig["StatsVisiteurParProvenance"]["PRIORITY"] = "1";

/**
 * StatsVisiteurParProvenanceJour
 *
 * stats sur la provenance des visiteurs gratuit / payant
 * par jour
 *
 * MASTER = SQLAdmin
 */
$tabConfig["StatsVisiteurParProvenanceJour"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatsVisiteurParProvenanceJour"]["BDD"] = $SITE_ID;
$tabConfig["StatsVisiteurParProvenanceJour"]["PRIORITY"] = "1";

/**
 * StatVisitCompany
 *
 * Merge Stats of company in this table
 * MASTER = SQLSite
 *
 */
$tabConfig["StatVisitCompany"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatVisitCompany"]["BDD"] = $SITE_ID;
$tabConfig["StatVisitCompany"]["PRIORITY"] = "1";
/**
 * StatWeb
 *
 * stats de clic sur les liens des annonceurs
 * click-through
 *
 * MASTER = SQLSite
 */
$tabConfig["StatWeb"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["StatWeb"]["BDD"] = $SITE_ID;
$tabConfig["StatWeb"]["PRIORITY"] = "1";

/**
 * SubCatDeleted
 *
 * Stockage des sous catégories supprimées.
 *
 * MASTER = SQLSite
 */
$tabConfig["SubCatDeleted"]["SERV"] = array(
    "W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["SubCatDeleted"]["BDD"] = $SITE_ID;
$tabConfig["SubCatDeleted"]["PRIORITY"] = "1";

/**
 * SuiviDemande
 *
 * infos de suivi des demandes pour les visiteurs
 *
 * MASTER = SQLSite
 */
$tabConfig["SuiviDemande"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>""),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["SuiviDemande"]["BDD"] = $SITE_ID;
$tabConfig["SuiviDemande"]["PRIORITY"] = "1";

/**
 * TabResultLog
 *
 * Logue chaque passage dans une page tableau de resultat
 * /tab
 * /industrial-manufacturer ...
 *
 * en W pour l'admin on met les 2 sites parce que c'est pour faire la rotation et vider la table...
 * MASTER = SQLSite
 *
 */
$tabConfig["TabResultLog"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["TabResultLog"]["BDD"] = $SITE_ID;
$tabConfig["TabResultLog"]["PRIORITY"] = "1";


/**
 * pour rotation TabResultLog
 *
 * MASTER = SQLSite
 */
$tabConfig["TabResultLog1"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["TabResultLog1"]["BDD"] = $SITE_ID;
$tabConfig["TabResultLog1"]["PRIORITY"] = "1";

/**
 * pour rotation TabResultLog
 *
 * MASTER = SQLSite
 */
$tabConfig["TabResultLog2"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["TabResultLog2"]["BDD"] = $SITE_ID;
$tabConfig["TabResultLog2"]["PRIORITY"] = "1";

/**
 * TopPage
 *
 * infos sur les pages les plus vues pour creation du cache HTML
 *
 * MASTER = SQLAdmin
 */
$tabConfig["TopPage"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["TopPage"]["BDD"] = $SITE_ID;
$tabConfig["TopPage"]["PRIORITY"] = "1";

/**
 * UnitTestTablePDF
 * Utilisée dans les tests unitaires du moteur d'indexation
 * MASTER = SQLAdmin
 */
$tabConfig["UnitTestTablePDF"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["UnitTestTablePDF"]["BDD"] = $SITE_ID;
$tabConfig["UnitTestTablePDF"]["PRIORITY"] = "1";

/**
 * UnitTestTablePDFDetails
 * Utilisée dans les tests unitaires du moteur d'indexation
 * MASTER = SQLAdmin
 */
$tabConfig["UnitTestTablePDFDetails"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["UnitTestTablePDFDetails"]["BDD"] = $SITE_ID;
$tabConfig["UnitTestTablePDFDetails"]["PRIORITY"] = "1";

/**
 * UnitTestTableProduit
 * Utilisée dans les tests unitaires du moteur d'indexation
 * MASTER = SQLAdmin
 */
$tabConfig["UnitTestTableProduit"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["UnitTestTableProduit"]["BDD"] = $SITE_ID;
$tabConfig["UnitTestTableProduit"]["PRIORITY"] = "1";

/**
 * UnitTestTableSociete
 * Utilisée dans les tests unitaires du moteur d'indexation
 * MASTER = SQLAdmin
 */
$tabConfig["UnitTestTableSociete"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["UnitTestTableSociete"]["BDD"] = $SITE_ID;
$tabConfig["UnitTestTableSociete"]["PRIORITY"] = "1";

/**
 * CrawlerUrl
 *
 * table utilisee par le crawler pour lister les url vues
 *
 * MASTER = SQLAdmin
 */
$tabConfig["CrawlerUrl"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["CrawlerUrl"]["BDD"] = $SITE_ID;
$tabConfig["CrawlerUrl"]["PRIORITY"] = "1";

/**
 * CrawlerWrongUrl
 *
 * table utilisee par le crawler pour lister les url vues
 *
 * MASTER = SQLAdmin
 */
$tabConfig["CrawlerWrongUrl"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["CrawlerWrongUrl"]["BDD"] = $SITE_ID;
$tabConfig["CrawlerWrongUrl"]["PRIORITY"] = "1";

/**
 * Visiteur
 *
 * infos sur les visiteurs identifiés
 * les interfaces d'admin qui mette a jour des infos sur cette table
 * doivent le faire sur les dexu sites sinon c'est perdu
 *
 * MASTER = SQLSite
 */
$tabConfig["Visiteur"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["Visiteur"]["BDD"] = $SITE_ID;
$tabConfig["Visiteur"]["PRIORITY"] = "1";

/**
 * VisitorInformation
 *
 * infos sur les visiteurs identifiés
 * IP et User agent
 *
 * MASTER = SQLSite
 */
$tabConfig["VisitorInformation"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["VisitorInformation"]["BDD"] = $SITE_ID;
$tabConfig["VisitorInformation"]["PRIORITY"] = "1";

/**
 * VisiteurOnline
 *
 * infos sur les visiteurs encours de connexion sur le site
 *
 * nettoyé par la tache d'envoi des demandes en attente pour savoir
 * a qui on peut envoyer les demandes
 *
 * MASTER = SQLSite
 */
$tabConfig["VisiteurOnline"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["VisiteurOnline"]["BDD"] = $SITE_ID;
$tabConfig["VisiteurOnline"]["PRIORITY"] = "1";


/**
 * videoProduit
 *
 * gestion des vidéos associées aux produits
 *
 * MASTER = SQLAdmin
 */
$tabConfig["videoProduit"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["videoProduit"]["BDD"] = $SITE_ID;
$tabConfig["videoProduit"]["PRIORITY"] = "1";


/**
 * DirectindustryDonnees
 */

if($SITE_ID == "di"){
    $base = "DirectIndustryDonnees";
}
elseif($SITE_ID == "ne"){
    $base = "NauticExpoDonnees";
}
elseif($SITE_ID == "ae"){
    $base = "ArchiExpoDonnees";
}
elseif($SITE_ID == "me"){
    $base = "MedicalExpoDonnees";
}
elseif($SITE_ID == "ag"){
    $base = "AgriExpoDonnees";
}
elseif($SITE_ID == "ar"){
    $base = "AeroExpoDonnees";
}

/**
 * Action co
 *
 * action comemrciale
 * MASTER = SQLAdmin
 */
$tabConfig["Action co"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["Action co"]["BDD"] = $base;
$tabConfig["Action co"]["PRIORITY"] = "1";

/**
 * CR_CompteRendu
 *
 * Nouvelle table access (utilisée pour les relances).
 * MASTER = SQLAdmin
 */
$tabConfig["CR_CompteRendu"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["CR_CompteRendu"]["BDD"] = $base;
$tabConfig["CR_CompteRendu"]["PRIORITY"] = "1";

/**
 * AgenceDeCom
 *
 * MASTER = SQLAdmin
 */
$tabConfig["AgenceDeCom"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["AgenceDeCom"]["BDD"] = $base;
$tabConfig["AgenceDeCom"]["PRIORITY"] = "1";

/**
 * Annonceurs
 *
 * MASTER = SQLAdmin
 */
$tabConfig["Annonceurs"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["Annonceurs"]["BDD"] = $base;
$tabConfig["Annonceurs"]["PRIORITY"] = "1";
/**
 * RecapCommerciauxNonReabo_DateFacture
 *
 * MASTER = SQLAdmin
 */
$tabConfig["RecapCommerciauxNonReabo_DateFacture"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["RecapCommerciauxNonReabo_DateFacture"]["BDD"] = $base;
$tabConfig["RecapCommerciauxNonReabo_DateFacture"]["PRIORITY"] = "1";

/**
 * RecapCommerciauxReaboAFaire_DateFacture
 *
 * MASTER = SQLAdmin
 */
$tabConfig["RecapCommerciauxReaboAFaire_DateFacture"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["RecapCommerciauxReaboAFaire_DateFacture"]["BDD"] = $base;
$tabConfig["RecapCommerciauxReaboAFaire_DateFacture"]["PRIORITY"] = "1";

/**
 * RecapCommerciauxReaboNonFacture_DateFacture
 *
 * MASTER = SQLAdmin
 */
$tabConfig["RecapCommerciauxReaboNonFacture_DateFacture"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["RecapCommerciauxReaboNonFacture_DateFacture"]["BDD"] = $base;
$tabConfig["RecapCommerciauxReaboNonFacture_DateFacture"]["PRIORITY"] = "1";
/**
 * RecapCommerciauxAboNonFacture_DateFacture
 *
 * MASTER = SQLAdmin
 */
$tabConfig["RecapCommerciauxAboNonFacture_DateFacture"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["RecapCommerciauxAboNonFacture_DateFacture"]["BDD"] = $base;
$tabConfig["RecapCommerciauxAboNonFacture_DateFacture"]["PRIORITY"] = "1";
/**
 * RecapCommerciauxReabo_DateFacture
 *
 * MASTER = SQLAdmin
 */
$tabConfig["RecapCommerciauxReabo_DateFacture"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["RecapCommerciauxReabo_DateFacture"]["BDD"] = $base;
$tabConfig["RecapCommerciauxReabo_DateFacture"]["PRIORITY"] = "1";
/**
 * RecapCommerciaux_DateFacture
 *
 * MASTER = SQLAdmin
 */
$tabConfig["RecapCommerciaux_DateFacture"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["RecapCommerciaux_DateFacture"]["BDD"] = $base;
$tabConfig["RecapCommerciaux_DateFacture"]["PRIORITY"] = "1";
/**
 * RecapCommerciaux_DateFacture
 *
 * MASTER = SQLAdmin
 */
$tabConfig["RecapCommerciauxAbo_DateFacture"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["RecapCommerciauxAbo_DateFacture"]["BDD"] = $base;
$tabConfig["RecapCommerciauxAbo_DateFacture"]["PRIORITY"] = "1";


/**
 * RecapCommerciauxReaboAFaire_DateFacture
 *
 * MASTER = SQLAdmin
 */
$tabConfig["CoeffPubPack"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["CoeffPubPack"]["BDD"] = $base;
$tabConfig["CoeffPubPack"]["PRIORITY"] = "1";




/**
 * OutsourceurHistory
 *
 * MASTER = SQLAdmin
 */
$tabConfig["OutsourcerHistory"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["OutsourcerHistory"]["BDD"] = 'common';
$tabConfig["OutsourcerHistory"]["PRIORITY"] = "1";

/**
 * LogOutsourcerStat
 *
 * MASTER = SQLAdmin
 */
$tabConfig["LogOutsourcerStat"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["LogOutsourcerStat"]["BDD"] = $base;
$tabConfig["LogOutsourcerStat"]["PRIORITY"] = "1";


/**
 * AssoFichePays
 *
 * MASTER = SQLAdmin
 */
$tabConfig["AssoFichePays"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["AssoFichePays"]["BDD"] = $base;
$tabConfig["AssoFichePays"]["PRIORITY"] = "1";


/**
 * Facture
 *
 * MASTER = SQLAdmin
 */
$tabConfig["Facture"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["Facture"]["BDD"] = $base;
$tabConfig["Facture"]["PRIORITY"] = "1";

/**
 * Facture_Multipaiement
 *
 * MASTER = SQLAdmin
 */
$tabConfig["Facture_Multipaiement"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["Facture_Multipaiement"]["BDD"] = $base;
$tabConfig["Facture_Multipaiement"]["PRIORITY"] = "1";

/**
 * FicheAttenteFacturation
 *
 * MASTER = SQLAdmin
 */
$tabConfig["FicheAttenteFacturation"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["FicheAttenteFacturation"]["BDD"] = $base;
$tabConfig["FicheAttenteFacturation"]["PRIORITY"] = "1";

/**
 * FicheEnAttenteFactureReabo
 *
 * MASTER = SQLAdmin
 */
$tabConfig["FicheEnAttenteFactureReabo"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["FicheEnAttenteFactureReabo"]["BDD"] = $base;
$tabConfig["FicheEnAttenteFactureReabo"]["PRIORITY"] = "1";

/**
 * FicheEnAttenteFactureReabo_1
 *
 * MASTER = SQLAdmin
 */
$tabConfig["FicheEnAttenteFactureReabo_1"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["FicheEnAttenteFactureReabo_1"]["BDD"] = $base;
$tabConfig["FicheEnAttenteFactureReabo_1"]["PRIORITY"] = "1";

/**
 * HistoStatuCom
 *
 * MASTER = SQLAdmin
 */
$tabConfig["HistoStatuCom"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["HistoStatuCom"]["BDD"] = $base;
$tabConfig["HistoStatuCom"]["PRIORITY"] = "1";

/**
 * LogTrigger
 *
 * table containing log from the trigger updating Societe Table when ther is a change
 * on Annonceurs table
 *
 * This table is only used on clean script
 * so need only W access from admin part
 * MASTER = SQLAdmin
 */
$tabConfig["LogTrigger"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLAdmin"),
	"R"=>array("WWW"=>"","ADMIN"=>"")
);
$tabConfig["LogTrigger"]["BDD"] = $base;
$tabConfig["LogTrigger"]["PRIORITY"] = "1";

/**
 * MessageMail
 *
 * MASTER = SQLAdmin
 */
$tabConfig["MessageMail"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["MessageMail"]["BDD"] = 'common';
$tabConfig["MessageMail"]["PRIORITY"] = "1";

/**
 * MessageMailParametres
 *
 * MASTER = SQLAdmin
 */
$tabConfig["MessageMailParametres"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["MessageMailParametres"]["BDD"] = 'common';
$tabConfig["MessageMailParametres"]["PRIORITY"] = "1";

/**
 * Ran
 * temporary table for new_bm_cron
 *
 * MASTER = SQLAdmin
 */
$tabConfig["Ran"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["Ran"]["BDD"] = $base;
$tabConfig["Ran"]["PRIORITY"] = "1";

/**
 * RecapCommerciaux
 *
 * MASTER = SQLAdmin
 */
$tabConfig["RecapCommerciaux"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["RecapCommerciaux"]["BDD"] = $base;
$tabConfig["RecapCommerciaux"]["PRIORITY"] = "1";
/**
 * RecapCommerciauxAbo
 *
 * MASTER = SQLAdmin
 */
$tabConfig["RecapCommerciauxAbo"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["RecapCommerciauxAbo"]["BDD"] = $base;
$tabConfig["RecapCommerciauxAbo"]["PRIORITY"] = "1";
/**
 * RecapCommerciauxNonReabo
 *
 * MASTER = SQLAdmin
 */
$tabConfig["RecapCommerciauxNonReabo"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["RecapCommerciauxNonReabo"]["BDD"] = $base;
$tabConfig["RecapCommerciauxNonReabo"]["PRIORITY"] = "1";
/**
 * RecapCommerciauxNonReaboNC
 *
 * MASTER = SQLAdmin
 */
$tabConfig["RecapCommerciauxNonReaboNC"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["RecapCommerciauxNonReaboNC"]["BDD"] = $base;
$tabConfig["RecapCommerciauxNonReaboNC"]["PRIORITY"] = "1";
/**
 * RecapCommerciauxReabo
 *
 * MASTER = SQLAdmin
 */
$tabConfig["RecapCommerciauxReabo"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["RecapCommerciauxReabo"]["BDD"] = $base;
$tabConfig["RecapCommerciauxReabo"]["PRIORITY"] = "1";
/**
 * RecapCommerciauxReaboAFaire
 *
 * MASTER = SQLAdmin
 */
$tabConfig["RecapCommerciauxReaboAFaire"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["RecapCommerciauxReaboAFaire"]["BDD"] = $base;
$tabConfig["RecapCommerciauxReaboAFaire"]["PRIORITY"] = "1";

/**
 * Salon
 *
 * MASTER = SQLAdmin
 */
$tabConfig["Salon"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["Salon"]["BDD"] = $base;
$tabConfig["Salon"]["PRIORITY"] = "1";


/**
 * VirtualExpoLiaison
 *
 * table listant les sociétés qui sont présentes sur plusieurs portails (di, ne, ae, me, ag, ar)
 *
 * le seul script touchant a cette table est pour le moment la tache cron
 * qui permet de la remplir
 * la lecture se fait sinon sur access
 *
 * MASTER = SQLAdmin
 *
 */
$tabConfig["VirtualExpoLiaison"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["VirtualExpoLiaison"]["BDD"] = "common";
$tabConfig["VirtualExpoLiaison"]["PRIORITY"] = "1";

/**
 * Salon
 * Table de Salon
 * administré dans l'admin et lu en ligne
 * Master = SQLAdmin
 */
$tabConfig["Salon"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["Salon"]["BDD"] = $SITE_ID;
$tabConfig["Salon"]["PRIORITY"] = "1";

/**
 * Salon
 * Table de Salon (données par langue)
 * administré dans l'admin et lu en ligne
 * Master = SQLAdmin
 */
$tabConfig["Salon_Trad"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["Salon_Trad"]["BDD"] = $SITE_ID;
$tabConfig["Salon_Trad"]["PRIORITY"] = "1";

/**
 * SalonParticipation
 * Table de participation aux Salon
 * administré dans l'admin et lu en ligne
 * Master = SQLAdmin
 */
$tabConfig["SalonParticipation"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["SalonParticipation"]["BDD"] = $SITE_ID;
$tabConfig["SalonParticipation"]["PRIORITY"] = "1";

/**
 * SalonRDV
 * Table des RDV Salon
 * administré dans l'admin et lu en ligne
 * Master = SQLAdmin
 */
$tabConfig["SalonRDV"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["SalonRDV"]["BDD"] = $SITE_ID;
$tabConfig["SalonRDV"]["PRIORITY"] = "1";

/**
 * ImageSalonBrokenLinks
 *
 * liens cassés sur les images salon
 * MASTER = SQLAdmin
 */
$tabConfig["ImageSalonBrokenLinks"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["ImageSalonBrokenLinks"]["BDD"] = $SITE_ID;
$tabConfig["ImageSalonBrokenLinks"]["PRIORITY"] = "1";

/**
 * LienSalonBrokenLinks
 *
 * liens cassés sur les liens salon
 *
 * MASTER = SQLAdmin
 */
$tabConfig["LienSalonBrokenLinks"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["LienSalonBrokenLinks"]["BDD"] = $SITE_ID;
$tabConfig["LienSalonBrokenLinks"]["PRIORITY"] = "1";

/**
 * YearRateParameter
 *
 * table de mémorisation des taux de change euro=>dollard
 * cf. Ticket#3744
 */
$tabConfig["YearRateParameter"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["YearRateParameter"]["BDD"] = $SITE_ID;
$tabConfig["YearRateParameter"]["PRIORITY"] = "1";

/**
 * TU_Facture_StatComm_Xx
 *
 * tables créées temporairement par le test unitaire testTradeStatistic.php
 * on marque le site id car le test crée sur les 3 portails,
 * les 3 tests éxécutés sur les 3 portails vont donc créer 9 tables en tout
 * cf. Ticket#3744
 */
//di
$tabConfig["TU_Facture_StatComm_di"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["TU_Facture_StatComm_di"]["BDD"] = $SITE_ID;
$tabConfig["TU_Facture_StatComm_di"]["PRIORITY"] = "1";
//ne
$tabConfig["TU_Facture_StatComm_ne"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["TU_Facture_StatComm_ne"]["BDD"] = $SITE_ID;
$tabConfig["TU_Facture_StatComm_ne"]["PRIORITY"] = "1";
//ae
$tabConfig["TU_Facture_StatComm_ae"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["TU_Facture_StatComm_ae"]["BDD"] = $SITE_ID;
$tabConfig["TU_Facture_StatComm_ae"]["PRIORITY"] = "1";
//me
$tabConfig["TU_Facture_StatComm_me"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["TU_Facture_StatComm_me"]["BDD"] = $SITE_ID;
$tabConfig["TU_Facture_StatComm_me"]["PRIORITY"] = "1";

/**
 * MonthRateParameter
 *
 * table de mémorisation des taux mensuels
 * cf. Ticket#3733
 */
$tabConfig["MonthRateParameter"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["MonthRateParameter"]["BDD"] = $SITE_ID;
$tabConfig["MonthRateParameter"]["PRIORITY"] = "1";

/**
 * AdvertisingLocation
 * Specify url and file name depending on language
 * Related to 'Pub' table in a composition relation
 */
$tabConfig["AdvertisingLocation"]["SERV"] = array(
 "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["AdvertisingLocation"]["BDD"] = $SITE_ID;
$tabConfig["AdvertisingLocation"]["PRIORITY"] = "1";

/**
 * BackOfficeInformation
 *
 * table recueillant infos sur les différentes interfaces du backoffice
 * cf. Ticket#3702
 */
$tabConfig["BackOfficeInformation"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["BackOfficeInformation"]["BDD"] = $SITE_ID;
$tabConfig["BackOfficeInformation"]["PRIORITY"] = "1";

/**
 * FixedTextareaContent
 *
 * table for collecting sniffed data submitted by the visitors
 * reference Improvment#466
 */
$tabConfig["FixedTextareaContent"]["SERV"] = array(
    "W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["FixedTextareaContent"]["BDD"] = $SITE_ID;
$tabConfig["FixedTextareaContent"]["PRIORITY"] = "1";

/**
 * AnnonceursLiensUtiles
 * table with usefuls links
 */
$tabConfig["AnnonceursLiensUtiles"]["SERV"] = array(
    "W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["AnnonceursLiensUtiles"]["BDD"] = 'LiensUtiles-' . mb_strtoupper($SITE_ID, PROJECT_CHARSET) . '-donnees';
$tabConfig["AnnonceursLiensUtiles"]["PRIORITY"] = "1";

/**
 * UnitTestTesteRequeteQueryCommand
 * tables de test
 *
 * MASTER = SQLAdmin
 */
$tabConfig["loadData_TableTest"]["SERV"] = array(
	"W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["loadData_TableTest"]["BDD"] = $SITE_ID;
$tabConfig["loadData_TableTest"]["PRIORITY"] = "1";


/**
 * Robots are invading
 *
 *  we are recording.
 *
 * MASTER = SQLSite
 */
$tabConfig["Robots"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["Robots"]["BDD"] = $SITE_ID;
$tabConfig["Robots"]["PRIORITY"] = "1";

/**
 * ProductGroup
 *
 * A ProductGroup is an entity used on droit=on and outsourcers interfaces
 * to display products in another way than cat/subcats.
 * Development #874
 *
 * MASTER = SQLAdmin
 */
$tabConfig["ProductGroup"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["ProductGroup"]["BDD"] = $SITE_ID;
$tabConfig["ProductGroup"]["PRIORITY"] = "1";

/**
 * ProductGroupOrder
 *
 * A ProductGroupOrder is used with ProductOrder
 * Development #874
 *
 * MASTER = SQLAdmin
 */
$tabConfig["ProductGroupOrder"]["SERV"] = array(
    "W"=>array("WWW"=>"","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"","ADMIN"=>"SQLAdmin")
);
$tabConfig["ProductGroupOrder"]["BDD"] = $SITE_ID;
$tabConfig["ProductGroupOrder"]["PRIORITY"] = "1";

/**
 * deleted Keyword backup
 */
$tabConfig["KeyWordDeleted"]["SERV"] = array(
	"W"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLSite"),
    "R"=>array("WWW"=>"SQLSite","ADMIN"=>"SQLAdmin")
);
$tabConfig["KeyWordDeleted"]["BDD"] = $SITE_ID;
$tabConfig["KeyWordDeleted"]["PRIORITY"] = "1";



$tabConfig['AdsCompany']['SERV'] = array(
    'W' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLSite'),
    'R' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLAdmin')
);
$tabConfig['AdsCompany']['BDD'] = 'common';
$tabConfig['AdsCompany']['PRIORITY'] = '1';
$tabConfig['AdsLineItem']['SERV'] = array(
    'W' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLSite'),
    'R' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLAdmin')
);
$tabConfig['AdsLineItem']['BDD'] = 'common';
$tabConfig['AdsLineItem']['PRIORITY'] = '1';
$tabConfig['AdsLineItem_DfpCategory']['SERV'] = array(
    'W' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLSite'),
    'R' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLAdmin')
);
$tabConfig['AdsLineItem_DfpCategory']['BDD'] = 'common';
$tabConfig['AdsLineItem_DfpCategory']['PRIORITY'] = '1';
$tabConfig['AdsLineItem_Unit']['SERV'] = array(
    'W' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLSite'),
    'R' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLAdmin')
);
$tabConfig['AdsLineItem_Unit']['BDD'] = 'common';
$tabConfig['AdsLineItem_Unit']['PRIORITY'] = '1';
$tabConfig['AdsOrder']['SERV'] = array(
    'W' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLSite'),
    'R' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLAdmin')
);
$tabConfig['AdsOrder']['BDD'] = 'common';
$tabConfig['AdsOrder']['PRIORITY'] = '1';
$tabConfig['AdsOrder_DfpCountry']['SERV'] = array(
    'W' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLSite'),
    'R' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLAdmin')
);
$tabConfig['AdsOrder_DfpCountry']['BDD'] = 'common';
$tabConfig['AdsOrder_DfpCountry']['PRIORITY'] = '1';
$tabConfig['AdsOrder_DfpKwRef']['SERV'] = array(
    'W' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLSite'),
    'R' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLAdmin')
);
$tabConfig['AdsOrder_DfpKwRef']['BDD'] = 'common';
$tabConfig['AdsOrder_DfpKwRef']['PRIORITY'] = '1';
$tabConfig['AdsPack']['SERV'] = array(
    'W' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLSite'),
    'R' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLAdmin')
);
$tabConfig['AdsPack']['BDD'] = 'common';
$tabConfig['AdsPack']['PRIORITY'] = '1';
$tabConfig['AdsPlacement']['SERV'] = array(
    'W' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLSite'),
    'R' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLAdmin')
);
$tabConfig['AdsPlacement']['BDD'] = 'common';
$tabConfig['AdsPlacement']['PRIORITY'] = '1';
$tabConfig['AdsSourceTable']['SERV'] = array(
    'W' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLSite'),
    'R' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLAdmin')
);
$tabConfig['AdsSourceTable']['BDD'] = 'common';
$tabConfig['AdsSourceTable']['PRIORITY'] = '1';
$tabConfig['AdsTraffickingByCountry']['SERV'] = array(
    'W' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLSite'),
    'R' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLAdmin')
);
$tabConfig['AdsTraffickingByCountry']['BDD'] = 'common';
$tabConfig['AdsTraffickingByCountry']['PRIORITY'] = '1';
$tabConfig['AdsTraffickingByPlacement']['SERV'] = array(
    'W' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLSite'),
    'R' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLAdmin')
);
$tabConfig['AdsTraffickingByPlacement']['BDD'] = 'common';
$tabConfig['AdsTraffickingByPlacement']['PRIORITY'] = '1';
$tabConfig['AdsUnit']['SERV'] = array(
    'W' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLSite'),
    'R' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLAdmin')
);
$tabConfig['AdsUnit']['BDD'] = 'common';
$tabConfig['AdsUnit']['PRIORITY'] = '1';
$tabConfig['DfpCategory']['SERV'] = array(
    'W' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLSite'),
    'R' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLAdmin')
);
$tabConfig['DfpCategory']['BDD'] = 'common';
$tabConfig['DfpCategory']['PRIORITY'] = '1';
$tabConfig['DfpCountry']['SERV'] = array(
    'W' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLSite'),
    'R' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLAdmin')
);
$tabConfig['DfpCountry']['BDD'] = 'common';
$tabConfig['DfpCountry']['PRIORITY'] = '1';
$tabConfig['DfpKwRef']['SERV'] = array(
    'W' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLSite'),
    'R' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLAdmin')
);
$tabConfig['DfpKwRef']['BDD'] = 'common';
$tabConfig['DfpKwRef']['PRIORITY'] = '1';
$tabConfig['Site']['SERV'] = array(
    'W' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLSite'),
    'R' => array('WWW' => 'SQLSite', 'ADMIN' => 'SQLAdmin')
);
$tabConfig['Site']['BDD'] = 'common';
$tabConfig['Site']['PRIORITY'] = '1';

?>
