#!/bin/sh
if (( "$#" < "2" ))
then
	echo "Syntax: $0 (di|ne|ae) (annonces-b|...)"
	exit
else
	SITE_ID=$1
	IMG_SRC=$2
fi

IMG_TGT=${IMG_SRC}.new

cd /home/dirind/www/www/images_$SITE_ID/
echo "Resizing $IMG_SRC on site $SITE_ID"

#List all images
listImages=`ls $IMG_SRC`
total=`ls $IMG_SRC | wc -l`
echo "Total Images: $total"

#Do looping and resize images
count=0
for IMG in $listImages
do
	count=$(expr $count + 1)
	width=`identify -format %w "$IMG_SRC/$IMG"`
	height=`identify -format %h "$IMG_SRC/$IMG"`
	
	if (("$width" <= "700" & "$height" <= "600"))
	then
		echo "$count / $total - No conversion needed"
	else
		echo "$count / $total - Image resized"
		convert $IMG_SRC/$IMG -resize 700x600 -gamma 1.2 -sharpen +5x1 -background \"#FFFFFF\" -flatten -strip -quality 80 $IMG_TGT/$IMG
		chown apache:apache $IMG_TGT/$IMG
		chmod 666 $IMG_TGT/$IMG
	fi
	
done
