#!/bin/bash 
###########################################################################
# RestaurationVideoDelete
# Créé le : 21/10/2011
# _________
#
# Auteur  : Hervé BERAUD
#__________
#
# Description : 
# _____________
#		Script de restauration des vidéo supprimées.
#		Suite à une grand nombre de vidéos dont les entrées en base ont été
#		supprimées de manière inexpilquée pour le moment, ce script pallit à 
#		ce problème temporairement, grace à l'analyse des dumps et 
#		sauvegardes des bases comparée au fichier présent dans les
#		repertoires des vidéos.
#		Ce script s'appuie sur la table <portail>.videoProduit de dev ou 
#		sur un dump	de celle-ci, qui va être comparé au contenu des 
#		des repertoires video-vo, video-flv, video-tlv.
#
# Paramêtres : 
# ____________
#		- ID du portail à traiter
#		- Nom du portail à traiter
#		- Hote SQL sur lequel nous allons recupérer les données à restaurer
#		- Hôte SQL à restaurer (ex : sql.archiexpo.com, 172.16.30.202,...)
#		- (Optionnel) Nom de la table ou sont sauvegarder les données
#		- (Optionnel) -> Execution en mode debug
#
# Execution : 
# ___________
#		AnalyseLogCheck.sh <SITE_ID> <SITE_NAME> <hote sql sauvegarde> <sql.portail.com> [<nom de la table sauvegarde>] [<DEV>]
###########################################################################

############################ FONCTIONS ####################################
# Déclarer les fonctions necessaires à l'execution du script
###########################################################################

###########################################################################
#	ExtraireBaseDonnees
# Extraire les données perdu de la sauvegarde
###########################################################################
function ExtraireBaseDonnees
{
	# Définir la requete
	REQUETE="SELECT id FROM $TABLE_OLD"
	# Jouer la requete sur la base de sauvegarde
	mysql -u dieu -pueid -D $SITE_ID -h $SQL_SAVE -e "$REQUETE" > $TMP/$SQL_EXTRACT_FILE
	if [ $? = 1 ]
	then
		return 1
	fi
	return 0
}

###########################################################################
# TraiterVideoBaseSauvegarde
# Traiter tous les id precedemment recupérer et tester leurs existance
# dans la table à restaurer.
# Si l'id n'existe pas on verifie l'existance du fichier video dans les
# répertoires définis, si le fichier existe on insere la ligne dans la
# table à restaurer
###########################################################################
function TraiterVideoBaseSauvegarde
{
	# Effectuer toute une batterie de tests pour chaques id recupéré
	# Récupérer que les lignes au format numérique de notre fichier tmp
	id=`cat $TMP/$SQL_EXTRACT_FILE | awk '{if($1 !~ /^[a-zA-Z]/){print $1}}'`
	# Pour chaque ID
	for Element in $id 
	do
		echo -e "\n____________________________________________________" >> $LOG
		echo "Traitement sur : $Element" >> $LOG
		# Définir la requete de tri des doublons (présent en prod et dump)
		REQUETE_VERIF="SELECT COUNT(id) AS nb FROM videoProduit WHERE id=$Element"
		# executer la requete sur la base de prod et recupérer son retour
		nbResult=`mysql -u dieu -pueid -D $SITE_ID -h $SQL -e "$REQUETE_VERIF" | egrep -w "0|1"`
		# Tester si l'id de dump est présent dans la prod
		if [ "$nbResult" = "0" ]
		then
			# Controler si un fichier flv existe avec cet ID
			TesterExistanceFichierVideo $Element
			# Si le fichier existe et qu'il est absent en prod on restaure
			if [ $? = 0 ]
			then
				echo "Id absent de la prod -> $Element" >> $LOG
				# Restaurer l'id de dump dans la table de prod
				CopierSauvegardeToProd $Element
				if [ $? = 0 ]
				then
					# Compter le nombre d'éléments restauré
					TOTAL_MAJ=$(($TOTAL_MAJ + 1))
				else
					TOTAL_ERREUR=$(($TOTAL_ERREUR + 1))
				fi
			fi
		fi
		echo -e "____________________________________________________" >> $LOG
	done
}

###########################################################################
# TesterExistanceFichierVideo
# Verifier l'existance d'un fichier dans les repertoires contenant de la
# video
###########################################################################
function TesterExistanceFichierVideo
{
	echo "Controle existance $1.flv" >> $LOG
	# Controler l'existance du fichier
	if [ -f /home/dirind/www/$SITE_NAME/video_$SITE_ID/video-flv/$1.flv ]
	then
		return 0
	fi
	return 1
}

###########################################################################
# CopierSauvegardeToProd
# Copier les entrées presente dans la sauvegarde et absentes dans le dev
###########################################################################
function CopierSauvegardeToProd
{
	echo "Restauration de l'id $1" >> $LOG
	# Faire un dump de la l'insertion correspondant à l'id cible
	REQUETE_RESTAURE=`mysqldump -u dieu -pueid  -h $SQL_SAVE -e -t $SITE_ID $TABLE_OLD --where="id=$1" | grep "INSERT"`
	echo $REQUETE_RESTAURE >> $LOG
	# Inserer le dump dans la base de prod
	mysql -u dieu -pueid -D $SITE_ID -h $SQL -e "$REQUETE_RESTAURE"
	if [ $? = 1 ]
	then
		return 1
	fi
	return 0
}
############################ MAIN #########################################
# Demarrer l'execution du script
###########################################################################

clear
# Controler les paramêtre passé au script
SITE_ID=`echo $1 | egrep -w "ae|di|ne|me"`
SITE_NAME=`echo $2 | egrep -w "www|devve|dev"`
SQL_SAVE=`echo $3`
SQL=`echo $4`
if [ -z $SITE_ID ] || [ -z $SITE_NAME ] || [ -z $SQL_SAVE ] || [ -z $SQL ] 
then
	echo "Usage AnalyseLogCheck.sh <SITE_ID> <SITE_NAME> <hote sql sauvegarde> <sql.portail.com> [<nom de la table sauvegarde>] [<DEV>]"
	exit 1
fi

# Controler la présence de paramêtres optionnels
case $# in
	# Associer la table utile à l'execution du script par défaut
	4)
		TABLE_OLD="videoProduit"
		;;
	# Associer la table définit par l'utilisateur
	5)
		TABLE_OLD=$5
		;;
	# Associer la table définit par l'utilisateur pour l'execution du script
	# Mettre le script en mode debug
	6)
		TABLE_OLD=$5
		set -xv
		;;
esac
# Initialiser les variables globales 
TMP=/tmp
SQL_EXTRACT_FILE=sqlExtractID
TOTAL_MAJ=0
TOTAL_ERREUR=0
LOG=/home/dev/RestaurationVideoDelete.log

# Extraire les données de la table
echo "Extraction des données de la sauvegarde"
ExtraireBaseDonnees
if [ $? = 1 ]
then	
	echo "Erreur durant l'extraction des données dans la base 'ExtraireBaseDonnees'"
	exit 1
fi

# Traiter les données extraites
echo "Traitement des données extraites"
TraiterVideoBaseSauvegarde
if [ $? = 1 ]
then	
	echo "Erreur durant le traitement des données 'TraiterVideoBaseSauvegarde'"
	exit 1
fi

echo -e "\n\nNombre de ligne restaurées : $TOTAL_MAJ"
echo -e "\n\nNombre d'erreurs : $TOTAL_ERREUR"
exit 0

