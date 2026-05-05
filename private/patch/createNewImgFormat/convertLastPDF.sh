#!/bin/bash
SITE_ID=$1
NB_DAYS=$2

if (( "$#" < "2" ))
then
	echo "Syntaxe : $0 SITE_ID NB_DAYS"
else
        SITE_ID=$1
        NB_DAYS=$2

        echo "Compilation d'image pdf pour $SITE_ID sur $NB_DAYS jours"

	#Racine des pdf
	cd /home/dirind/www/www/pdf/repository_$SITE_ID/

	#Total des sociétés
	total=`ls | wc -l`
	echo "Total: $total dossiers société"

	#Boucle
	cpt=0
	for i in *;do

  		cpt=$(expr $cpt + 1)
  		echo "$cpt / $total"

		#On cherche les derniers PDF modifiés dans la société
  		lastModified=`find /home/dirind/www/www/pdf/repository_$SITE_ID/$i/*b.jpg -type f -mtime -$NB_DAYS`
		echo "find /home/dirind/www/www/pdf/repository_$SITE_ID/$i/*b.jpg -type f -mtime -$NB_DAYS"

		#On convert les derniers
		for p in $lastModified;do
			#page a convert
			idpage=${p%b.*}m.jpg
   			echo $idpage

			#convert the file
			convert $p -resize 130x130 -gamma 1.2 -sharpen +5x1 -background "#FFFFFF" -flatten -strip -profile '/home/dirind/www/www/pdf/icc_profile/RGB.icc' -quality 100 $idpage
			chown dirind:users $idpage
			chmod 666 $idpage
		done

	done
fi
