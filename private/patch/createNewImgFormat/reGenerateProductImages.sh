#!/bin/bash
################################################################################################################
# On regenere les images produit photo-(pc|p2c|pp|p|m|m2|mg|g) a partir de la version originale
# Si on a l'image VO avec la largeur >= à 700 ou la hauteur >= 600 --> On resize en 700x600
# Si on a l'image VO avec la largeur >= à 400 et < 700 ou la hauteur >= 400 et < 600 --> On resize en taille VO
# $SITE_ID est l'ID du portail => ae, me, ne, di
# $TYPE est le format que l'on veut regenere => p, pp, m, m2, g, mg, pc, p2c
# $PATH_SRC est le repertoire source
# $PATH_ORIGIN est un sous repertoire de PATH_SRC, contenant les images vo
# $PATH_DEST est le repertoire père des répertoires de destination
# $PATH_FINAL est un repertoire de destination qui va contenir l'image --> photo-$TYPE
# $IMG est l'image a traiter
# $NEW_FILENAME Nom du fichier de destination
# $IDENTIFY est le format de l'image VO => lxh
# $W est la largeur de l'image VO
# $H est la hauteur de l'image VO
################################################################################################################
clear
SITE_ID=`echo $1 | egrep -w "ae|di|ne|me"`
TYPE=`echo $2 | egrep -w "pc|p2c|pp|p|m|m2|mg|g"`
if [ -z $SITE_ID ] || [ -z $TYPE ]; then
    echo "Usage $0 < ae | di | n  e | me > < pc | p2c | pp | p | m | m2 | mg | g >"
    exit 1
fi

# Constantes
DB_USER=dieu
DB_PASSWORD=ueid
declare -A DB_HOST=(["di"]="10.80.31.10" ["ae"]="10.80.31.10" ["ne"]="10.80.31.10" ["me"]="10.80.31.10")

PATH_SRC=/home/dirind/www/www/images_$SITE_ID/photo-vo
PATH_DEST=/home/dirind/www/www/images_$SITE_ID/photo-$TYPE

for FOLDER in `ls $PATH_SRC`
do
    PATH_ORIGIN=$PATH_SRC/$FOLDER
    if [[ -d $PATH_ORIGIN ]]; then
        echo "$FOLDER is a directory"

        PATH_FINAL=$PATH_DEST/$FOLDER;
        if [[ ! -d $PATH_FINAL ]]; then
            mkdir $PATH_FINAL
            chmod 755 $PATH_FINAL
            chown www-data:www-data $PATH_FINAL
            echo "Create $PATH_FINAL directory"
        fi

        for IMG in `find $PATH_ORIGIN -maxdepth 1 -iname '*.gif' -o -iname '*.jpg' -o -iname '*.jpeg' -o -iname '*.bmp' -o -iname '*.png' ! \( -name "*_*" \) | sed 's_^./__'`
        do
            echo "Traitement de $IMG"
            EXTENSION='jpg';
            case $TYPE in
                "pc")
                    # On definit le nom du fichier de destination
                        NEW_FILENAME=`basename $IMG | awk -F "." '{print $1 ".jpg"}'`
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
                        NEW_FILENAME=`basename $IMG | awk -F "." '{print $1 ".jpg"}'`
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
                        NEW_FILENAME=`basename $IMG | awk -F "." '{print $1 ".gif"}'`
                    # Si on regenere les pp on resize en 70x70
                        DIM=80x80
                    ;;
                "p")
                    # On definit le nom du fichier de destination
                        NEW_FILENAME=`basename $IMG | awk -F "." '{print $1 ".jpg"}'`
                    # Si on regenere les p on resize en 150x150
                        DIM=150x150
                ;;
                "m")
                    # On definit le nom du fichier de destination
                        NEW_FILENAME=`basename $IMG | awk -F "." '{print $1 ".jpg"}'`
                    # Si on regenere les m on resize en 210x210
                        DIM=210x210
                    ;;
                "m2")
                    # On definit le nom du fichier de destination
                        NEW_FILENAME=`basename $IMG | awk -F "." '{print $1 ".jpg"}'`
                    # Si on regenere les m2 on resize en 300x300
                        DIM=300x300
                    ;;
                "mg")
                    # On definit le nom du fichier de destination
                        NEW_FILENAME=`basename $IMG | awk -F "." '{print $1 ".jpg"}'`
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
                        NEW_FILENAME=`basename $IMG | awk -F "." '{print $1 ".jpg"}'`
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

            # On supprime le fichier existant dans le repertoire de destination
            rm -f $PATH_FINAL/$NEW_FILENAME

           if [ ! -z "$DIM" ]; then
              convert $IMG -resize $DIM -background "#FFFFFF" -quality 80 $PATH_FINAL/$NEW_FILENAME && chown www-data:www-data $PATH_FINAL/$NEW_FILENAME && chmod 666 $PATH_FINAL/$NEW_FILENAME
           fi
        done

    elif [[ -f $PATH_ORIGIN ]]; then
        echo "$FOLDER is a file"
    else
        echo "$FOLDER is not valid"
    fi
done
