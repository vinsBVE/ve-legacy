#!/bin/bash
#################################################################################
# On regénère les images produits photo-g pour la taille maximum soit de 700x600
# $SITE est l'ID du portail => ae, me, ne, di
# $IMG est l'image à traiter
# $IDENTIFY est le format de l'image => lxh
# $W est la largeur de l'image à traiter
# $H est la hauteur de l'image à traiter
#################################################################################

if [ "$1" != "" ]
then
        SITE=$1
else
        echo "usage $0 (di|ae|ne|me)"
        exit
fi

cd /home/dirind/www/www/images_$SITE/photo-g
for IMG in `ls | egrep -w "gif|jpg|jpeg|bmp|png"`
do
   echo $IMG
   # On récupère la taille de l'image
   IDENTIFY=`identify -format "%wx%h" $IMG`
   # On récupère la largeur de l'image
   W=`echo $IDENTIFY | sed -e "s/x[0-9]*//"`
   # On récupère la hauteur de l'image
   H=`echo $IDENTIFY | sed -e "s/[0-9]*x//"`
   # Si la largeur est >= 700 ou la hauteur est >= 600 on resize en 700x600
   if [ 700 -lt $W ] || [ 600 -lt $H ]
   then
       echo "On convertie $IMG"
       convert $IMG -resize 700x600 $IMG && chown apache:apache $IMG && chmod 666 $IMG
   fi    
done

