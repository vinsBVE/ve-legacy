#!/bin/bash

if (( "$#" < "1" ))
then
 echo "Syntaxe : $0 SITE_ID NB_DAYS"
else
  SITE_ID=$1
  NB_DAYS=$2

  echo "Compilation d'image produit pour $SITE_ID sur $NB_DAYS jours"

  #Total des vo a (re)compiler
  #Note, une boucle car ce con de find arrive pas a bosser quand trop de resultat
  echo "Boucle sur les derniers caracteres:"
  for i in 0 1 2 3 4 5 6 7 8 9 a b c d e f g h i j k l m n o p q r s t u v w x y z ; do
    echo "[*$i.*]"
    total=`find /home/dirind/www/www/images_$SITE_ID/photo-vo/*$i.* -type f -mtime -$NB_DAYS | wc -l`
    echo "Total: $total images produit en *$i.*"

    lastModified=`find /home/dirind/www/www/images_$SITE_ID/photo-vo/*$i.* -type f -mtime -$NB_DAYS`

    #Boucle
    cpt=0
    for p in $lastModified;do
      cpt=$(expr $cpt + 1)
      echo "$cpt / $total"
      tmp=${p%.*}
      photo_m=${tmp/photo-vo/photo-m2}.jpg
      convert $p -resize 300x300  -gamma 1.2  -sharpen +5x1  -background "#FFFFFF" -flatten -strip -profile "/home/dirind/www/www/pdf/icc_profile/RGB.icc" -quality 80 $photo_m
      chown dirind:users $photo_m
      chmod 666 $photo_m
    done
  done
fi