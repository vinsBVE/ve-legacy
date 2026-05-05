#!/bin/bash

#
# Script de comparaison du MD5 des CSS
# L'objectif est de comparer le md5 des fichiers CSS
# genere avec le md5 identifié comme etant ok
#

# param
CSSMD5_FILE="/home/dirind/www/www/static/css/md5sum_ok.txt"
JSMD5_FILE="/home/dirind/www/www/static/js/md5sum_ok.txt"
CSSDIR="/home/dirind/www/www/static/css"
JSDIR="/home/dirind/www/www/static/js"
RM="/bin/rm"
MD5SUM=`which md5sum`
CUT=`which cut`

#
# Traitement des CSS
#

# Verification de la presence du fichier de somme des md5 des css
# et regeneration si il n'est pas present
echo "= Traitement des CSS"
echo "== Verification du fichier de somme des MD5"
if [ -e $CSSMD5_FILE ]
then
	echo "=== Fichier md5 : "$CSSMD5_FILE" present."
else
	echo "=== Fichier md5 non present."
	echo "=== Generation du fichier : "$CSSMD5_FILE
	for css_file in `ls $CSSDIR/*.css` 
	do 
		echo "==== Recuperation du MD5 du fichier : "$css_file
		md5sum $css_file >> $CSSMD5_FILE 
	done
fi

# Comparaison des md5
echo "== Verification des md5"
while read saved_md5 fichier
do
	CURRENT_MD5=`$MD5SUM $fichier | $CUT -d" " -f1`
	if [ $CURRENT_MD5 != $saved_md5 ]
	then
		echo "=== MD5 Different pour le fichier $fichier"
	fi
done < $CSSMD5_FILE

echo "=========================================================================="
#
# Traitement des JS
#

# Verification de la presence du fichier de somme des md5 des js
# et regeneration si il n'est pas present
echo "= Traitement des JS"
echo "== Verification du fichier de somme des MD5"
if [ -e $JSMD5_FILE ]
then
        echo "=== Fichier md5 : "$JSMD5_FILE" present."
else
        echo "=== Fichier md5 non present."
        echo "=== Generation du fichier : "$JSMD5_FILE
        for js_file in `ls $JSDIR/*.js` 
        do 
                echo "==== Recuperation du MD5 du fichier : "$js_file
                md5sum $js_file >> $JSMD5_FILE 
        done
fi

# Comparaison des md5
echo "== Verification des md5 des JS"
while read saved_md5 fichier
do
        CURRENT_MD5=`$MD5SUM $fichier | $CUT -d" " -f1`
        if [ $CURRENT_MD5 != $saved_md5 ]
        then
                echo "=== MD5 Different pour le fichier $fichier"
        fi
done < $JSMD5_FILE

