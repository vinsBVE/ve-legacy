#!/bin/bash
################################################################################################################
# On regenere les images news press-(pp|p|m|m2|g|mg) a partir de la version originale
# Si on a l'image VO avec la largeur >= à 700 ou la hauteur >= 600 --> On resize en 700x600
# Si on a l'image VO avec la largeur >= à 400 et < 700 ou la hauteur >= 400 et < 600 --> On resize en taille VO
# $SITE est l'ID du portail => ae, me, ne, di
# $SIZE est la dimension que l'on veut regenere => p,pp,m,m2,g,mg
# $PATHSRC est le repertoire source contenant les VO --> press-vo
# $PATHDEST est le repertoire de destination qui va contenir l'image --> press-$SIZE
# $IMG est l'image a traiter
# $NEWFILENAME Nom du fichier de destination
# $IDENTIFY est le format de l'image VO => lxh
# $W est la largeur de l'image VO
# $H est la hauteur de l'image VO
################################################################################################################
clear
SITE=`echo $1 | egrep -w "ae|di|ne|me"`
SIZE=`echo $2 | egrep -w "p|pp|m|m2|m3|g|mg|pc|p2c"`
if [ -z $SITE ] || [ -z $SIZE ]
then
  echo "Usage $0 < ae | di | ne | me > < p | pp | m | m2 | m3 | g | mg | pc | p2c>"
  exit 1
fi

# Constantes
DB_USER=dieu
DB_PASSWORD=ueid
declare -A DB_HOST=(["di"]="10.80.31.10" ["ae"]="10.80.31.10" ["ne"]="10.80.31.10" ["me"]="10.80.31.10")

PATHSRC=/home/dirind/www/www/images_$SITE/press-vo
PATHDEST=/home/dirind/www/www/images_$SITE/press-$SIZE
for IMG in `find $PATHSRC/ -maxdepth 1 -iname 'P*.gif' -o -iname 'P*.jpg' -o -iname 'P*.jpeg' -o -iname 'P*.bmp' -o -iname 'P*.png' ! \( -name "*_*" \) | sed 's_^./__'`
#for IMG in "/home/dirind/www/www/images_me/press-vo/P157926.jpg"
do
   echo "Traitement de  $IMG"
   EXTENSION='jpg';
   case $SIZE in
	"pc")
	    # On definit le nom du fichier de destination
	    NEWFILENAME=`basename $IMG | awk -F "." '{print $1 ".jpg"}'`

	    # On recupere l'id de Communiqué.
	    PRESS_ID=`basename $IMG | sed 's/P\([0-9]\+\).jpg/\1/'`

	    # On recupere la taille de la VO
	    IDENTIFY=`identify -format "%wx%h" $IMG`
	    # On recupere la largeur de l'image
	    W_ORIGINAL=`echo $IDENTIFY | sed -e "s/x[0-9]*//"`
	    # On recupere la hauteur de l'image
	    H_ORIGINAL=`echo $IDENTIFY | sed -e "s/[0-9]*x//"`

            TEST_W=`echo $W_ORIGINAL | grep "x"`
	    TEST_H=`echo $H_ORIGINAL | grep "x"`

	    if [ $TEST_W ] || [ $TEST_H ] || [ -z $W_ORIGINAL ] || [ -z $H_ORIGINAL ]
	    then
		echo "Erreur sur la taille de la vo"
	        continue
	    fi

	    if [ $W_ORIGINAL -le $H_ORIGINAL ]
	    then
                W=60
		H=$H_ORIGINAL
	    else
		W=$W_ORIGINAL
		H=60
	    fi

            DIM="$W"x"$H -gravity center -crop 60x60+0+0! -gamma 1.2  -sharpen +5x1 -background #FFFFFF -flatten -strip "
	    ;;
        "p2c")
	    # On definit le nom du fichier de destination
	    NEWFILENAME=`basename $IMG | awk -F "." '{print $1 ".jpg"}'`

	    # On recupere l'id de Communiqué.
	    PRESS_ID=`basename $IMG | sed 's/P\([0-9]\+\).jpg/\1/'`

	    # On recupere la taille de la VO
	    IDENTIFY=`identify -format "%wx%h" $IMG`
	    # On recupere la largeur de l'image
	    W_ORIGINAL=`echo $IDENTIFY | sed -e "s/x[0-9]*//"`
	    # On recupere la hauteur de l'image
	    H_ORIGINAL=`echo $IDENTIFY | sed -e "s/[0-9]*x//"`

            TEST_W=`echo $W_ORIGINAL | grep "x"`
	    TEST_H=`echo $H_ORIGINAL | grep "x"`

	    if [ $TEST_W ] || [ $TEST_H ] || [ -z $W_ORIGINAL ] || [ -z $H_ORIGINAL ]
	    then
		echo "Erreur sur la taille de la vo"
	        continue
	    fi

	    if [ $W_ORIGINAL -le $H_ORIGINAL ]
	    then
                W=120
		H=$H_ORIGINAL
	    else
		W=$W_ORIGINAL
		H=120
	    fi

	    DIM="$W"x"$H -gravity center -crop 120x120+0+0! -gamma 1.2  -sharpen +5x1 -background #FFFFFF -flatten -strip "
	    ;;
	"pp")
            EXTENSION='gif';
	    # On definit le nom du fichier de destination
	    NEWFILENAME=`basename $IMG | awk -F "." '{print $1 ".gif"}'`

	    # On recupere l'id de Communiqué.
	    PRESS_ID=`basename $IMG | sed 's/P\([0-9]\+\).gif/\1/'`

	    # Si on regenere les pp on resize en 70x70
	    DIM=70x70
	    ;;
	"p")
	    # On definit le nom du fichier de destination
	    NEWFILENAME=`basename $IMG | awk -F "." '{print $1 ".jpg"}'`

	    # On recupere l'id de Communiqué.
	    PRESS_ID=`basename $IMG | sed 's/P\([0-9]\+\).jpg/\1/'`

	    # Si on regenere les p on resize en 130x130
	    DIM=130x130
	    ;;
	"m")
	    # On definit le nom du fichier de destination
	    NEWFILENAME=`basename $IMG | awk -F "." '{print $1 ".jpg"}'`

	    # On recupere l'id de Communiqué.
	    PRESS_ID=`basename $IMG | sed 's/P\([0-9]\+\).jpg/\1/'`

	    # Si on regenere les m on resize en 210x210
	    DIM=210x210
	    ;;
	"m2")
	    # On definit le nom du fichier de destination
	    NEWFILENAME=`basename $IMG | awk -F "." '{print $1 ".jpg"}'`

	    # On récupère l'id de Communiqué.
	    PRESS_ID=`basename $IMG | sed 's/P\([0-9]\+\).jpg/\1/'`

	    # Si on regenere les m2 on resize en 300x300
	    DIM=300x300
	    ;;
     "m3")
	    # On definit le nom du fichier de destination
	    NEWFILENAME=`basename $IMG | awk -F "." '{print $1 ".jpg"}'`

	    # On récupère l'id de Communiqué.
	    PRESS_ID=`basename $IMG | sed 's/P\([0-9]\+\).jpg/\1/'`

        DIM=340x400
	    ;;
     "mg")
	    # On definit le nom du fichier de destination
	    NEWFILENAME=`basename $IMG | awk -F "." '{print $1 ".jpg"}'`

	    # On récupère l'id de Communiqué.
	    PRESS_ID=`basename $IMG | sed 's/P\([0-9]\+\).jpg/\1/'`

            # Si on regenere les p on resize en fonction de la taille de la VO
	    # On recupere la taille de la VO
	    IDENTIFY=`identify -format "%wx%h" $IMG`
	    # On recupere la largeur de l'image
	    W=`echo $IDENTIFY | sed -e "s/x[0-9]*//"`
	    # On recupere la hauteur de l'image
	    H=`echo $IDENTIFY | sed -e "s/[0-9]*x//"`

            TEST_W=`echo $W | grep "x"`
	    TEST_H=`echo $H | grep "x"`
	    if [ $TEST_W ] || [ $TEST_H ] || [ -z $W ] || [ -z $H ]
	    then
		echo "Erreur sur la taille de la vo"
	        continue
	    fi

	    # Si on a l'image VO avec la hauteur < 500 et la largeur < 500 --> On resize en taille VO
	    if [ 500 -gt $H ] && [ 500 -gt $W ]
	    then
		DIM="$W"x"$H"
	    # Si on a l'image VO avec la hauteur > 500 --> On resize en 500
	    elif [ 500 -le $H ] || [ 500 -le $W ]
	    then
		DIM=500x500
	    fi
	    ;;
	"g")
	    # On definit le nom du fichier de destination
	    NEWFILENAME=`basename $IMG | awk -F "." '{print $1 ".jpg"}'`

	    # On récupère l'id de Communiqué.
	    PRESS_ID=`basename $IMG | sed 's/P\([0-9]\+\).jpg/\1/'`

	    # Si on regenere les p on resize en fonction de la taille de la VO
	    # On recupere la taille de la VO
	    IDENTIFY=`identify -format "%wx%h" $IMG`
	    # On recupere la largeur de l'image
	    W=`echo $IDENTIFY | sed -e "s/x[0-9]*//"`
	    # On recupere la hauteur de l'image
	    H=`echo $IDENTIFY | sed -e "s/[0-9]*x//"`

            TEST_W=`echo $W | grep "x"`
	    TEST_H=`echo $H | grep "x"`
	    if [ $TEST_W ] || [ $TEST_H ] || [ -z $W ] || [ -z $H ]
	    then
		echo "Erreur sur la taille de la vo"
	        continue
	    fi

	    # Si on a l'image VO avec la hauteur < 900 --> On resize en taille VO
	    if [ 900 -gt $H ]
	    then
		DIM="$W"x"$H"
	    # Si on a l'image VO avec la hauteur > 900 --> On resize en 900
	    elif [ 900 -le $H ]
	    then
		DIM=x900
	    fi
	    ;;
	*)
	    echo "Erreur taille non prise en charge !!!"
	    ;;
   esac

   # On supprime le fichier dans le repertoire de destination
   rm -f $PATHDEST/$NEWFILENAME

   if [ ! -z "$DIM" ]
   then
      convert $IMG -resize $DIM -background "#FFFFFF" -quality 80 $PATHDEST/$NEWFILENAME && chown apache:apache $PATHDEST/$NEWFILENAME && chmod 666 $PATHDEST/$NEWFILENAME
      if [ -f $PATHDEST/$NEWFILENAME ]
      then
          # On recupere la taille de l'image
          IDENTIFY_NEWIMAGE=`identify -format "%wx%h" $PATHDEST/$NEWFILENAME`
          # On recupere la largeur de l'image'
          W_NEWIMAGE=`echo $IDENTIFY_NEWIMAGE | sed -e "s/x[0-9]*//"`
          # On recupere la hauteur de l'image
          H_NEWIMAGE=`echo $IDENTIFY_NEWIMAGE | sed -e "s/[0-9]*x//"`
          # On insere les nouvelles informations sur l'image dans la base de donnees.
          QUERY="REPLACE INTO $SITE.ImageInfos (type, langue, filename, extension, W, H, ValidCrop, RefElement , DEBUG )
                                        VALUES ('press-$SIZE', '--', '$NEWFILENAME', '$EXTENSION', $W_NEWIMAGE, $H_NEWIMAGE, '1', '$PRESS_ID' ,'')";
          mysql -u$DB_USER -p$DB_PASSWORD -h${DB_HOST[$SITE]} --batch -N -e "$QUERY";

	  echo "Fin de traitement de l'image !!!"
      else
          echo "Erreur sur le traitement de l'image !!!"
      fi
   fi
done
