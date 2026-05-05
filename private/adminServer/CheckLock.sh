#!/bin/sh

########################################################################################################## 
# CheckLock
# Créé le : 29/07/2011
# Auteur  : Hervé BERAUD
# Description : 
#	Cron de vérification de fichiers de lock actif
#	Si un lock à une date de création supérieur ou égale à 3 jour
#	un message sera aussitôt émis à l'équipe de developpement
#	pour éviter le blocage des cron de type traitement de vidéo, etc...
# 	dont le vérrou est resté actif suite à une erreur durant l'execution 
# 	du script
#
# Paramêtres : 
#	1/ la plateforme (ae, di, ne, me, ag, ar)
# 	2/ le sous répertoire (en local => devve, en prod => www)
#	3/ le nombre de jours minimal d'existance à vérifier
# Périodicité : 1/jour
# Execution : CheckLock <nom du portail> <repertoire de travail> <nombre de jours antérieurs>
##########################################################################################################
clear
# Vérifier la présence du parametre indiquant le portail à analyser (ae, ne, di)
if [ $# -lt 3 ] 
then
	echo -e "\033[0;31mERREUR !!!\033[0m"
	echo "Vous devez obligatoirement specifier le nom du portail a traiter"
	echo -e "Exemple : \033[0;31mCheckLock <nom du portail> <repertoire de travail> <nombre de jours antérieurs>\033[0m\n"
	echo "Arret du script !!!"
	exit 1
fi

# Définir les variables utilisée durant l'execution du script
REPERTOIRE=/home/dirind/www/logs/$1/$2/Lock
JOUR=$3

# Aller dans le répertoire des lock du portail
cd $REPERTOIRE

# Verifier que le changement de répertoire est fonctionné...
if [ $? = 1 ]
then
	echo -e "\033[0;31mERREUR !!!\033[0m"
	echo -e "Erreur durant le changement de répertoire\nRépertoire introuvable..."
	echo "Veuillez vérifier les paramêtres fournits"
	echo -e "Nom du portail : \033[0;31m$1\033[0m"
	echo -e "Repertoire de travail : \033[0;31m$2\033[0m"
	echo -e "Nombre de jour anterieur : \022[0;31m$3\033[0m\n"
	exit 1
fi

# Trouver des locks dont la date de création est supérieur ou égale à trois jours
RESULTAT=`find . -type f -mtime +$JOUR ! -name "*crawler*" -print | 
	 awk 'BEGIN {
		i=0
	      }
		i==0{print "Liste des fichiers trouvés : \n"}
		{print "Nom du fichier : " $0 "\n";i++} 
	      END  {
		if(i>0) 
		{print "Nombre de fichier(s) suspect(s) : " i}
	      }'`

# Vérifier si l'utilisation de la commande find a fonctionné correctement...
if [ $? = 1 ]
then 
	echo -e "\033[0;31mERREUR !!!\033[0m"
	echo -e "Erreur durant la recherche de locks suspects..."
	exit 1
fi

# Si pas de fichier suspecté on quitte
if [ -z "$RESULTAT" ]
then
	echo -e "Pas de locks suspect... ;-)"
	exit 0
fi

# Envoyer un mail d'avertissement à l'équipe de dev en cas de présence de fichiers trouvés
mail -s "Analyse des fichiers de locks" exploitation@virtual-expo.com << FINMAIL
Des locks suspect ont ete trouve...

$RESULTAT

Certains locks non supprimes peuvent compromettre le fonctionnement normal du systeme.
Verification necessaire !
FINMAIL

exit 0
