#!/bin/bash
if [ "$1" == "" ]
then
	echo "Syntax : $0 SITE_ID"
	exit
else
	SITE_ID=$1
	echo "Resizing photo-g product on site $SITE_ID"

	#List all photo-g
	listImages=`ls /home/dirind/www/www/images_$SITE_ID/photo-g/`
	total=`ls /home/dirind/www/www/images_$SITE_ID/photo-g/ | wc -l`
	echo "Total product images: $total"

	#do looping and resize image
	cpt=0
	for p in $listImages
	do
		cpt=$(expr $cpt + 1)
		echo "$cpt / $total"
		convert $p -resize 700x600  -gamma 1.2  -sharpen +5x1  -background "#FFFFFF" -flatten -strip -quality 80 $p
		chown dirind:users $p
		chmod 666 $p
	done
fi
