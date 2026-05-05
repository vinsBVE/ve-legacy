#!/bin/bash 
###########################################################################
# CheckLock
# Créé le : 04/10/2011
# _________
#
# Auteur  : Hervé BERAUD
#__________
#
# Description : 
# _____________
# 	Script de verification des logs d'erreurs apache.
# 	Suite à un grand nombre d'erreurs provenant du CDM sur des photos ou
# 	des logos, nous mettons en place un script d'analyse de ces fichier
# 	qui va extraire le nom des principaux fichiers en erreur, et permettra
# 	ainsi une comparaison avec les analyses remontées par le cron 
# 	find_broken_links.php et ainsi verifier la veracité de ses résultats 
# 	qui semble douteuse...
# 	Le script va donc extraire les lignes correspondantes à notre recherche
# 	puis les enregistrer dans un fichier dit "doublonné"
#
# Paramêtres : 
# ____________
#		- Nom du portail à traiter
#		- Hôte SQL (ex : sql.archiexpo.com, 172.16.30.202,...)
#		- (Optionnel) -> Chemin du fichier à analyser
#		Si ce paramêtre est absent on utilise le log d'erreur apache par 
#		defaut
#
# Execution : 
# ___________
#		AnalyseLogCheck.sh <portail> [<chemin du fichier à analyser>]
###########################################################################

############################ FONCTIONS ####################################
# Déclarer les fonctions necessaires à l'execution du script
###########################################################################

###########################################################################
# ExtraireDonnees
# Lire le contenu d'un fichier de log et écrire les lignes extraites 
# de celui-ci dans le fichier /tmp/extract_error_log
###########################################################################
function ExtraireDonnees
{
	# Recupérer le contenu du fichier
	cat $LOG | 
	# Extraire uniquement les lignes contenant la phrase "File does not exist"
	grep "File does not exist: " | 
	# Extraire uniquement les lignes ou il s'agit de fichier images
	egrep -w "gif|jpg|jpeg|bmp|png" | 
	# Nettoyer les lignes concernées (suppression des informations inutiles)
	awk -F "]" '{$1 = ""; $2 = ""; $3 =""; print $0}' | 
	awk -F " " '{$1 = ""; $2 = ""; $3 = ""; $4 = ""; print $0}' | 
	awk -F "," '{$2 = ""; print $0}' | 
	# Supprimer les caractères blanc en début de ligne (espaces)
	sed "s/ //g" | 
	# Ordonner le fichier par ordre alphabétique 
	sort | 
	# Trier toutes les occurence pour rechercher l'unicité des résultats
	# et sauvegarder notre traitement dans un fichier temporaire
	uniq > $TMP
	if [ $? = 1 ]
	then
		return 1
	fi
}

###########################################################################
# AffinerNettoyageLog
# Lire le contenu du fichier temporaire "/tmp/extract_error_log" pour
# permettre une deuxième couche de nettoyage qui nous retournera 
# uniquement les fichiers réellement à traiter
###########################################################################
function AffinerNettoyageLog
{
	# Lister chaque du fichier générer grace à la fonction ExtraireDonnees
	# et formater ça sortie pour traitement dans la base de données
	cat $TMP | 
	# Ignorer les fichier de type css, images y compris
	grep -v "css" |
	# Formater la ligne courante afin de générer une requete SQL à
	# executer au travers de MySql
	awk -F "/" '{
		for(i = 1; i < 6; i++) {
			$i = ""
		}
		print $0
	}' | 
	# Supprimer les caractères blanc en début de ligne (espaces)
	sed "s/     //g" | 
	# Verifier que le format de l'image soit bien verifiable dans la base
	# de données ex : "/home/dirind/www/www/image_test.jpg" = non verifiable
	# car ne possède pas d'info de type "pdf|press|logo..."
	grep "_$PORTAIL" |
	# Ignorer les résultats provenant surement d'erreur de syntaxe
	# et dont le chemin n'est pas valide
	awk -F " " '{
		if(NF > 2) {
			print $0
		}
	}' | 
	# Ignorer les lignes contenant le mot "layout"
	grep -v "layout" |
	# Ignorer les lignes contenant le mot "helpzone"
	grep -v "helpzone" |
	# Ignorer les lignes contenant le mot "cat"
	grep -v "cat" |
	# Ignorer les lignes contenant le mot "annonce"
	grep -v "annonce" |
	# Ignorer les lignes contenant le mot "2ai"
	grep -v "2ai" |
	# Homogénéiser la liste des résultats
	awk -F " " '{
		if(NF > 3) {
			$2 = ""
		}
		print $0
	}' |
	awk -F " " '{
		if($2 !~ /^_/) {
			print $0
		}
	}' |
	#
	sed "s/  / /g" |
	# Garder uniquement les lignes ce terminant par une extension valide
	egrep -w "gif|jpg|jpeg|bmp|png"$ > $TMP_PREPA_SQL

	# Controler le bon fonctionnement
	if [ $? = 1 ]
	then
		exit 1
	fi
	# Compter le nombre de fichier à traiter une fois les logs nettoyés
	NOMBRE_FICHIER_INTERRESSANT=`wc -l $TMP_PREPA_SQL | 
		awk -F " " '{print $1 " fichiers à traiter"}'`

	# Controler le bon fonctionnement
	if [ $? = 1 ]
	then
		exit 1
	fi 
}

###########################################################################
# TraiterImage
# Lire le contenu du fichier temporaire "/tmp/extract_prepa_sql" pour
# générer les requêtes d'insertion en base des fichiers defaillants
###########################################################################
function TraiterImage
{
	# Récupérer les informations precedement recupérée grace à AffinerNettoyageLog
	cat $TMP_PREPA_SQL |
	awk -v portail=$PORTAIL -F " " 'BEGIN {
		print "/* __ AnalyseLogCheck.sh __ */"
		print "/* Fichier généré le " strftime("%d/%m/%Y-%H:%M:%S",systime()) " */"
		print "USE `" portail "`;"
	}
	{
		#======================================
		# Traiter le cas des images
		#======================================
		if($1 ~ /images/) {
			#======================================
			# Déclarer variables communes
			#======================================
			Table = "Image"
			FinTable = "BrokenLinks"
			ClePrimaire = "ID"
			#======================================
			# Identifier les fichiers de type logo
			# extraire les éléments interressants
			# et mettre en forme la requete
			#======================================
			if($2 ~ /logo/) {
				Table = Table "Soc" FinTable
				gsub(/logo-/,"",$2)
				gsub(/2/,"",$2)
				gsub(/\..*/,"",$3)
				gsub(/^[a-zA-Z]*/,"",$3)
			}
			#======================================
			# Identifier les fichiers de type 
			# produit extraire les 
			# éléments interressants
			# et mettre en forme la requete
			#======================================
			else if($2 ~ /photo/) {
				Table = Table "Prod" FinTable
				gsub(/photo-/,"",$2)
				gsub(/2/,"",$2)
				gsub(/\..*/,"",$3)
				gsub(/^[a-zA-Z]*/,"",$3) 
				ClePrimaire = "RefProduit"
			}
			#======================================
			# Identifier les fichiers de type press
			# extraire les éléments interressants
			# et mettre en forme la requete
			#======================================
			else if($2 ~ /press/) {
				Table = Table "Press" FinTable
				gsub(/press-/,"",$2)
				gsub(/2/,"",$2)
				gsub(/\..*/,"",$3)
				gsub(/^[a-zA-Z]*/,"",$3) 
				ClePrimaire = "RefProduit"
				if($2 == "press") {
					$3 = ""
				}
			}
			#======================================
			# Identifier les fichiers de type salon
			# extraire les éléments interressants
			# et mettre en forme la requete
			#======================================
			else if($2 ~ /salon/) {
				Table = Table "Salon" FinTable
				gsub(/salon-/,"",$2)
				gsub(/2/,"",$2)
				gsub(/\..*/,"",$3)
				gsub(/^[a-zA-Z]*/,"",$3) 
				ClePrimaire = "IDSalon"
			}
			else {
				$3 = ""
			}
			#======================================
			# Eliminer les derniers residus
			# et former la requête SQL
			#====================================== 
			if($3 !~ /^[0\-]/) {
				if($3 != "") {
					print "INSERT INTO `" Table "` (`" ClePrimaire "`,`" $2 "`) VALUES (\"" $3 "\",\"1\") ON DUPLICATE KEY UPDATE `" $2 "`=\"1\";"
				}
			}
		}
		#======================================
		# Traiter les vidéos
		#====================================== 
		else if($1 ~ /pdf/) {
			Table = "PDF"
			if($3 ~ /_/) {
				gsub(/_.*/,"",$3)
				print "INSERT INTO `" Table "` (`ID`,`IDSociete`,`PDFStatus`) VALUES (\"" $3 "\",\"" $2 "\",\"AwaitingProcess\") ON DUPLICATE KEY UPDATE `PDFStatus`=\"AwaitingProcess\";" 
			}
		}
	}' > $TMP_SQL
	# Controler le bon fonctionnement
	if [ $? = 1 ]
	then
		exit 1
	fi 
}

###########################################################################
# InsererDonneesEnBase
# Jouer les requetes generées grace à la fonction TraiterImage sur la base 
# de données définit en début de fonction
###########################################################################
function InsererDonneesEnBase
{
	mysql -u dieu -pueid -h $HOST -e "source $TMP_SQL"
	# Controler le bon fonctionnement
	if [ $? = 1 ]
	then
		exit 1
	fi 
}

###########################################################################
# NettoyerFichiersTemporaires
# Supprimer les fichiers créés durant l'execution de ce script
###########################################################################
function NettoyerFichiersTemporaires
{
	rm -f $TMP_SQL $TMP_PREPA_SQL $TMP
	# Controler le bon fonctionnement
	if [ $? = 1 ]
	then
		exit 1
	fi 
}

############################ MAIN #########################################
# Demarrer l'execution du script
########################################################################### 
clear
echo "==================================="
echo "|   Analyse des logs d'erreurs    |"
echo -e "===================================\n"

# Verifier si l'on doit analyser un fichier passé en parametre 
# ou bien un fichier système par défaut
if [ $# -gt 2 ]
then
	# Définir le fichier passé en argument au script
	LOG=$3
elif [ $# -eq 2 ]
then
	# Définir le fichier des logs apache par défaut
	LOG=/var/log/httpd/error_log
else
	echo -e "Paramêtres manquants, analyse impossible...\n\n"
	echo -e "Usage : $0 <(di|ae|ne)> <(sql.archiexpo.com|sql.nauticexpo.com|...)> [</path/error_log>]\n\n"
	exit 1
fi

TMP=/tmp/extract_error_log
TMP_PREPA_SQL=/tmp/extract_prepa_sql
TMP_SQL=/tmp/extract_exec_sql.sql
PORTAIL=$1
HOST=$2
NOMBRE_FICHIER_INTERRESSANT=0
echo -e "Portail \t   : $PORTAIL\n"
echo -e "Hôte SQL \t   : $HOST\n"
echo -e "Fichier à analyser : $LOG\n"
echo -e "Fichier temporaire : $TMP\n"
echo -e "Fichier temporaire SQL preparation : $TMP_PREPA_SQL\n"
echo "==================================="
echo "|            Execution            |"
echo -e "===================================\n"

# Verifier si le fichier à analyser existe bien et possède bien les droits
# en lecture
if [ ! -f $LOG ] || [ ! -r $LOG ]
then
	echo -e "Pas de fichier de log disponible...\nDone\n"
	exit 1
fi

echo -n -e "Démarrage de l'analyse...\t\t\t\t"
ExtraireDonnees
# Controler le bon fonctionnement de la fonction
if [ $? = 1 ]
then
	echo "Erreur durant l'execution de la fonction ExtraireDonnees"
	exit 1
fi
echo "Done"

echo -n -e "Affinage des nettoyage des logs...\t\t\t"
AffinerNettoyageLog
# Controler le bon fonctionnement de la fonction
if [ $? = 1 ]
then
	echo "Erreur durant l'execution de la fonction AffinerNettoyageLog"
	exit 1
fi
# Afficher le nombre de resultats
echo $NOMBRE_FICHIER_INTERRESSANT

echo -n -e "Génération des requêtes d'insertion en base...\t\t"
TraiterImage
# Controler le bon fonctionnement de la fonction
if [ $? = 1 ]
then
	echo "Erreur durant l'execution de la fonction TraiterImage"
	exit 1
fi
echo -e "Done"

echo -n -e "Insertion des données dans la base...\t\t\t"
InsererDonneesEnBase
# Controler le bon fonctionnement de la fonction
if [ $? = 1 ]
then
	echo "Erreur durant l'execution de la fonction InsererDonneesEnBase"
	echo "Veuillez verifier le fichier suivant : $TMP_SQL"
	exit 1
fi
echo -e "Done"

echo -n -e "Nettoyage des fichiers temporaires...\t\t\t"
NettoyerFichiersTemporaires
# Controler le bon fonctionnement de la fonction
if [ $? = 1 ]
then
	echo "Erreur durant l'execution de la fonction NettoyerFichiersTemporaires"
	exit 1
fi
echo -e "Done\n"

echo -e "==================================="
echo -e "|  Execution terminé avec succès  |"
echo -e "===================================\n\n"

