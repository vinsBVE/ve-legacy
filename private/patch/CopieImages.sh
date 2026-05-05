#!/bin/bash 
###########################################################################
# CopieImage
# Créé le : 12/10/2011
# _________
#
# Auteur  : Hervé BERAUD
#__________
#
# Description : 
# _____________
#		Script de sauvegarde du contenu et de suppression des repertoires
#		"vosvg","vo-old","g.new","b.new" de type "logo","photo","pa"
#		Pour chaque portails cette verification aura lieu...
# 	En 1er verification des fichiers à conserver avant suppression, 
# 	ensuite copie des éléments, puis suppression des repertoires
#
# Paramêtres : 
# ____________
#		- (optionnel) Contexte d'execution, si non définit, mis sur prod
#   (www) par defaut
#
# Execution : 
# ___________
#		AnalyseLogCheck.sh <portail> [<chemin du fichier à analyser>]
###########################################################################

############################ MAIN #########################################
# Demarrer l'execution du script
###########################################################################
echo "Demarrage du script"

# Verifier le contexte d'execution (dev, prod)
if [ $# -gt 0 ]
then
	echo "Execution en contexte DEV"
	DEV=devve
else
	echo "Execution en contexte PROD"
	DEV=www
fi

# définir la syntaxe du repertoire commun à tous les sites
REPERTOIRE=/home/dirind/www/$DEV/images_
# Traiter tous les portails
for portail in "ae" "ne" "di" "me"
do
	echo -e "\n____________________________________________"
	echo -e "Traitement du repertoire $REPERTOIRE$portail"
	echo -e "____________________________________________"
	# Verifier l'existance du repertoire d'execution
	if [ ! -d $REPERTOIRE$portail ]
	then
		echo "Repertoire inexistant"
		# Si le repertoire n'existe pas stopper l'execution pour ce portail
		continue
	fi
	# Changer le repertoire d'execution
	cd $REPERTOIRE$portail/
	# Definir les 3 types de repertoires à controler
	for debutNomRepertoire in "logo" "photo" "pa"
	do
		# Verifier les fichiers dans tous les repertoires à supprimer
		for repertoireAControler in "vosvg" "vo-old" "g.new" "b.new" 
		do 
			echo -n -e "Verification de $REPERTOIRE$portail/$debutNomRepertoire-$repertoireAControler\t\t"
			# Verifier si le repertoire des sources existe
			if [ ! -d $REPERTOIRE$portail/$debutNomRepertoire-$repertoireAControler ]
			then
				echo "Repertoire inexistant"	
				continue
			fi
			echo -e "\n"
			# Attriber un repertoire de destination en fonction du 
			# repertoire source
			case $repertoireAControler in
				"vosvg")
					destination="vo"
					;;
				"vo-old")
					destination="vo"
					;;
				"g.new")
					destination="g"
					;;
				"b.new")
					destination="b"
					;;
				*)
					echo "Erreur...choix inconnue $repertoireAControler"
					continue
					;;
			esac
			# Raccourcir les chemin
			DEST=$debutNomRepertoire-$destination
			SRC=$debutNomRepertoire-$repertoireAControler
			# Verifier que le repertoire de destination existe bien
			if [ ! -d $DEST ]
			then
				echo "Repertoire de destination inexistant : $DEST"	
				continue
			fi

			# Demarrer la comparaison des repertoire
			diff $DEST $SRC  | 
			# Garder uniquement les fichiers absent dans le repertoire dest
			grep "$SRC" | 
			grep "Seulement" |
			# Mettre en forme la commande de copie des fichiers
			awk -v folderSRC=$SRC -F ":" '{
				print folderSRC "/" $2;
			}' | 
			sed "s/ //g" |
			# Copier les fichier de source vers destination
			awk -v folderDest=$DEST '{
				system("mv " $0 " " folderDest);
			}'
			
			# Controler le bon fonctionnement de la commande precedente
			if [ $? = 1 ]
			then
				echo "Une erreur est survenue lors de la copie des fichiers..."
				exit 1
			fi

			# Supprimer le repertoire des sources maintenant obsolète
			rm -rf $SRC
			# Controler le bon fonctionnement de la commande precedente
			if [ $? = 1 ]
			then
				echo "Une erreur est survenue lors de la suppression du rep : $SRC"
				exit 1
			fi
		done
	done
done

echo "Execution terminé"
